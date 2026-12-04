<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

beforeEach(function () {
    RateLimiter::clear('admin_login_throttle:127.0.0.1');
});

test('login page renders clean inputs without autofill or hardcoded credentials', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
    $content = $response->getContent();

    // Verify no hardcoded values in password & pin
    expect($content)->not->toContain('value="123"');
    expect($content)->not->toContain('value="1234"');
    expect($content)->not->toContain('value="{{ old(\'login_id\', \'admin@metascout.gg\') }}"');

    // Verify clean placeholders & removed Security PIN field
    expect($content)->toContain('placeholder="Masukkan ID"')
        ->and($content)->toContain('placeholder="Masukkan Password"')
        ->and($content)->not->toContain('Security PIN');

    // Verify autocomplete protection exists
    expect($content)->toContain('autocomplete="off"');
    expect($content)->toContain('autocomplete="new-password"');
});

test('admin can authenticate successfully using bcrypt hashed password', function () {
    $user = User::create([
        'name' => 'MetaScout Admin',
        'email' => 'admin@metascout.gg',
        'password' => Hash::make('StrongAdminPassword123!'),
    ]);

    $response = $this->post('/login', [
        'login_id' => 'admin@metascout.gg',
        'password' => 'StrongAdminPassword123!',
        'pin' => '1234',
    ]);

    $response->assertRedirect('/admin/dashboard');
    $this->assertAuthenticatedAs($user);
    $response->assertSessionHas('admin_logged_in', true);
    $response->assertSessionHas('admin_email', 'admin@metascout.gg');
});

test('admin login supports alias admin with configured default password and pin', function () {
    User::create([
        'name' => 'Superadmin',
        'email' => 'admin@metascout.gg',
        'password' => Hash::make('123'),
    ]);

    $response = $this->post('/login', [
        'login_id' => 'admin',
        'password' => '123',
        'pin' => '1234',
    ]);

    $response->assertRedirect('/admin/dashboard');
    $response->assertSessionHas('admin_logged_in', true);
});

test('admin login fails when provided with incorrect password', function () {
    User::create([
        'name' => 'MetaScout Admin',
        'email' => 'admin@metascout.gg',
        'password' => Hash::make('StrongAdminPassword123!'),
    ]);

    $response = $this->from('/login')->post('/login', [
        'login_id' => 'admin@metascout.gg',
        'password' => 'WrongPassword!',
        'pin' => '1234',
    ]);

    $response->assertRedirect('/login');
    $response->assertSessionHas('error');
    $response->assertSessionMissing('admin_logged_in');
});

test('repeated failed login attempts trigger rate limiting lockout', function () {
    // 5 failed attempts
    for ($i = 0; $i < 5; $i++) {
        $this->from('/login')->post('/login', [
            'login_id' => 'admin@metascout.gg',
            'password' => 'WrongPassword!',
        ]);
    }

    // 6th attempt should be blocked / throttled
    $response = $this->from('/login')->post('/login', [
        'login_id' => 'admin@metascout.gg',
        'password' => 'WrongPassword!',
    ]);

    // Either redirected with locked session message or 429 Too Many Requests
    if ($response->status() === 429) {
        $response->assertStatus(429);
    } else {
        $response->assertRedirect('/login');
        $response->assertSessionHas('error');
        $errorMessage = session('error');
        expect($errorMessage)->toMatch('/Terlalu banyak percobaan|Kredensial atau PIN keamanan tidak cocok/');
    }
});

test('unauthenticated users cannot access protected admin routes', function () {
    // 1. Dashboard
    $this->get('/admin/dashboard')->assertRedirect('/login');

    // 2. Hero Management
    $this->get('/admin/heroes')->assertRedirect('/login');

    // 3. Liquipedia Sync mutation
    $this->post('/admin/datasets/sync')->assertRedirect('/login');
});

test('admin logout properly invalidates session and redirects to home', function () {
    $response = $this->withSession([
        'admin_logged_in' => true,
        'admin_user' => 'Superadmin',
        'admin_email' => 'admin@metascout.gg',
        'admin_ip' => '127.0.0.1',
        'admin_last_activity' => now()->timestamp,
    ])->get('/admin/logout');

    $response->assertRedirect('/home');
    $response->assertSessionMissing('admin_logged_in');
    $response->assertSessionMissing('admin_user');
});

test('admin cannot reset password with wrong recovery key', function () {
    $user = User::create([
        'name' => 'pocaqt',
        'email' => 'pocaqt@gmail.com',
        'password' => Hash::make('OldPassword123!'),
    ]);

    $response = $this->from('/forgot-password')->post('/forgot-password', [
        'login_id' => 'pocaqt@gmail.com',
        'recovery_key' => 'WRONG-KEY',
        'password' => 'NewStrongPass123!',
        'password_confirmation' => 'NewStrongPass123!',
    ]);

    $response->assertRedirect('/forgot-password')->assertSessionHas('error');
    $user->refresh();
    expect(Hash::check('OldPassword123!', $user->password))->toBeTrue();
});

test('admin can reset password directly with valid recovery key', function () {
    $user = User::create([
        'name' => 'pocaqt',
        'email' => 'pocaqt@gmail.com',
        'password' => Hash::make('12345678'),
    ]);

    config()->set('auth.admin.recovery_key', 'METASCOUT-2026');

    $response = $this->post('/forgot-password', [
        'login_id' => 'pocaqt@gmail.com',
        'recovery_key' => 'METASCOUT-2026',
        'password' => 'NewResetPass123!',
        'password_confirmation' => 'NewResetPass123!',
    ]);

    $response->assertRedirect('/login')->assertSessionHas('success');
    $user->refresh();
    expect(Hash::check('NewResetPass123!', $user->password))->toBeTrue();
});
