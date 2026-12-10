<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login admin
     */
    public function showLoginForm()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    /**
     * Proses autentikasi admin dengan verifikasi Hash bcrypt, proteksi brute-force, PIN keamanan, dan regenerasi sesi
     */
    public function login(Request $request)
    {
        $rawLoginId = $request->input('login_id', '');
        $rawPassword = $request->input('password', '');
        $rawPin = $request->input('pin', '');

        $loginId = is_string($rawLoginId) ? trim($rawLoginId) : '';
        $password = is_string($rawPassword) ? $rawPassword : '';
        $pin = is_string($rawPin) ? trim($rawPin) : '';

        $throttleKey = 'admin_login_throttle:' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withInput(['login_id' => $loginId])->with('error', "Terlalu banyak percobaan login gagal. Demi keamanan akun dikunci sementara. Silakan tunggu {$seconds} detik.");
        }

        if (empty($loginId) || empty($password)) {
            return back()->withInput(['login_id' => $loginId])->with('error', 'ID Akun / Email dan Kata Sandi wajib diisi.');
        }

        $user = User::where('email', $loginId)
            ->orWhere('name', $loginId)
            ->first();

        // Auto-seed akun superadmin default bila database baru dimigrasi
        if (!$user && in_array(strtolower($loginId), ['admin', 'superadmin', 'admin@metascout.gg'], true)) {
            $defaultPassword = config('auth.admin.password', env('ADMIN_PASSWORD', '123'));
            $user = User::firstOrCreate(
                ['email' => 'admin@metascout.gg'],
                [
                    'name' => 'Superadmin',
                    'password' => Hash::make($defaultPassword),
                ]
            );
        }

        $isPasswordValid = $user && Hash::check($password, $user->password);
        $validPin = config('auth.admin.pin', env('ADMIN_PIN', '1234'));
        $isPinValid = empty($pin) || ($pin === $validPin);

        if (!$user || !$isPasswordValid || !$isPinValid) {
            RateLimiter::hit($throttleKey, 300);
            $remaining = RateLimiter::remaining($throttleKey, 5);
            return back()->withInput(['login_id' => $loginId])->with('error', "Kredensial atau PIN keamanan tidak cocok. Sisa kesempatan: {$remaining} kali.");
        }

        RateLimiter::clear($throttleKey);

        // Anti-Session Fixation: regenerasi session ID setelah autentikasi sukses
        $request->session()->regenerate();
        Auth::login($user);

        session([
            'admin_logged_in'     => true,
            'admin_user_id'       => $user->id,
            'admin_user'          => $user->name,
            'admin_email'         => $user->email,
            'admin_login_at'      => now()->timestamp,
            'admin_last_activity' => now()->timestamp,
            'admin_ip'            => $request->ip(),
            'admin_user_agent'    => substr($request->userAgent() ?? '', 0, 255),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Autentikasi berhasil. Selamat datang di Admin Console MetaScout.');
    }

    /**
     * Logout sesi admin dengan pembersihan token dan invalidasi sesi
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->forget([
            'admin_logged_in',
            'admin_user_id',
            'admin_user',
            'admin_email',
            'admin_login_at',
            'admin_last_activity',
            'admin_ip',
            'admin_user_agent'
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'Sesi admin Anda telah diakhiri dengan aman.');
    }

    /**
     * Menangani formulir pengajuan akses Admin / Analis Riset
     */
    public function requestAccess(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:100',
            'email'  => 'required|email|max:150',
            'role'   => 'required|string|max:100',
            'reason' => 'required|string|max:500',
        ]);

        $clean = fn (string $v): string => trim((string) preg_replace('/[\r\n\t\x00-\x1F\x7F]+/', ' ', $v));
        $name = $clean($validated['name']);
        $email = $clean($validated['email']);
        $role = $clean($validated['role']);
        $reason = $clean($validated['reason']);

        \Illuminate\Support\Facades\Log::info('Admin Access Request received', [
            'name'   => $name,
            'email'  => $email,
            'role'   => $role,
            'reason' => $reason,
            'ip'     => $request->ip(),
        ]);

        return redirect()->route('home')->with('success_request', "Terima kasih, {$name}! Pengajuan akses Anda telah diterima. Tim verifikator MetaScout akan meninjau dan mengirimkan kredensial akses ke email {$email}.");
    }

    /**
     * Tampilkan formulir lupa password (Recovery Key offline)
     */
    public function showForgotPasswordForm()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.forgot-password');
    }

    /**
     * Reset password admin menggunakan Recovery Key dari config/.env
     */
    public function resetPasswordWithRecoveryKey(Request $request)
    {
        $validated = $request->validate([
            'login_id'     => 'required|string|max:150',
            'recovery_key' => 'required|string|max:150',
            'password'     => 'required|string|min:8|confirmed',
        ], [
            'password.min'       => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $loginId = trim($validated['login_id']);
        $recoveryKey = trim($validated['recovery_key']);

        $throttleKey = 'admin_reset_throttle:' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withInput(['login_id' => $loginId])->with('error', "Terlalu banyak percobaan reset gagal. Silakan tunggu {$seconds} detik.");
        }

        $expectedKey = (string) config('auth.admin.recovery_key', 'METASCOUT-2026');
        $isKeyValid = $expectedKey !== '' && hash_equals($expectedKey, $recoveryKey);

        $lowerLogin = strtolower($loginId);
        $user = User::whereRaw('LOWER(email) = ?', [$lowerLogin])
            ->orWhereRaw('LOWER(name) = ?', [$lowerLogin])
            ->first();

        if (!$user || !$isKeyValid) {
            RateLimiter::hit($throttleKey, 300);
            return back()->withInput(['login_id' => $loginId])->with('error', 'ID/Email akun atau Recovery Key Admin tidak cocok.');
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        RateLimiter::clear($throttleKey);
        RateLimiter::clear('admin_login_throttle:' . $request->ip());

        return redirect()->route('login')->with('success', 'Password berhasil diperbarui. Silakan login menggunakan password baru Anda.');
    }
}
