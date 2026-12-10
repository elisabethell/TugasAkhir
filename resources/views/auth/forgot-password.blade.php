<!DOCTYPE html>
<html lang="id" class="theme-dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - MetaScout: Land of Dawn</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #FAF8F8;
            color: #18181B;
            -webkit-font-smoothing: antialiased;
        }
        #draftDarkBackdrop { display: none; }
        html.theme-dark #draftDarkBackdrop { display: block !important; }
        html.theme-dark header.login-header {
            background-color: rgba(19, 22, 32, 0.88) !important;
            border-color: #242A3B !important;
            backdrop-filter: blur(12px);
        }
        html.theme-dark .login-card {
            background-color: rgba(19, 22, 32, 0.93) !important;
            border-color: #242A3B !important;
            backdrop-filter: blur(12px);
            box-shadow: 0 20px 50px -15px rgba(0, 0, 0, 0.65) !important;
        }
        html.theme-dark .login-admin-badge {
            background-color: #1C2130 !important;
            border-color: #2E364D !important;
            color: #E5E7EB !important;
        }
        html.theme-dark .login-submit-btn {
            background-color: #9F1239 !important;
            color: #FFFFFF !important;
        }
        html.theme-dark .login-submit-btn:hover {
            background-color: #BE123C !important;
        }
    </style>
    <x-theme-styles />
</head>
<body class="min-h-screen flex flex-col justify-between relative overflow-x-hidden">

    <div id="draftDarkBackdrop" class="fixed inset-0 z-0 pointer-events-none select-none overflow-hidden bg-[#0B0D13]" aria-hidden="true">
        <img src="/images/backgrounds/draft-arena-bg.jpg" alt="" class="w-full h-full object-cover object-center" style="opacity: 0.72; filter: brightness(0.62) contrast(1.06) saturate(0.92);">
        <div class="absolute inset-0" style="background: radial-gradient(ellipse at 50% 44%, rgba(11, 13, 19, 0.18) 0%, rgba(11, 13, 19, 0.54) 62%, rgba(11, 13, 19, 0.88) 100%);"></div>
    </div>

    <header class="login-header relative z-10 bg-[#F8EEF0] border-b border-[#F3E8E8] px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <span class="w-3 h-3 rounded-full bg-[#700B1A] inline-block shadow-[0_0_8px_rgba(112,11,26,0.5)]"></span>
            <span class="font-black text-sm tracking-widest text-[#18181B] uppercase">METASCOUT</span>
            <span class="login-admin-badge bg-white border border-[#E5E7EB] text-gray-700 text-[10px] font-extrabold px-2 py-0.5 rounded uppercase tracking-wider">ADMIN</span>
        </div>
        <a href="{{ route('login') }}" class="text-xs font-bold text-gray-700 hover:text-[#700B1A] flex items-center gap-1.5 transition">
            <span>←</span>
            <span>Kembali ke Login</span>
        </a>
    </header>

    <main class="relative z-10 flex-1 flex items-center justify-center p-4 sm:p-6">
        <div class="login-card w-full max-w-[440px] bg-white border border-[#F3E8E8] rounded-3xl p-7 sm:p-9 shadow-sm space-y-5">
            <div class="w-12 h-12 rounded-2xl bg-[#FCECEE] text-[#700B1A] flex items-center justify-center mx-auto shadow-2xs">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                </svg>
            </div>

            <div class="text-center space-y-1.5">
                <h1 class="text-2xl font-black text-[#18181B] tracking-tight">Reset Password</h1>
                <p class="text-xs text-gray-500">Masukkan ID / Email akun, Recovery Key Admin, lalu buat password baru.</p>
            </div>

            @if($errors->any())
                <div class="bg-[#FCECEE] border border-[#F8B4BD] text-[#700B1A] text-xs font-bold rounded-xl px-3.5 py-2.5">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-[#FCECEE] border border-[#F8B4BD] text-[#700B1A] text-xs font-bold rounded-xl px-3.5 py-2.5">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('password.recovery') }}" method="POST" autocomplete="off" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">ID / Email Akun</label>
                    <input type="text"
                           name="login_id"
                           value="{{ old('login_id') }}"
                           required
                           autocomplete="off"
                           placeholder="Masukkan ID atau Email"
                           class="w-full bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl py-2.5 px-3.5 text-xs font-medium text-[#18181B] placeholder-gray-400 focus:outline-none focus:border-[#700B1A] transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Recovery Key Admin</label>
                    <input type="password"
                           name="recovery_key"
                           required
                           autocomplete="off"
                           placeholder="Masukkan Recovery Key"
                           class="w-full bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl py-2.5 px-3.5 text-xs font-medium text-[#18181B] placeholder-gray-400 focus:outline-none focus:border-[#700B1A] transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Password Baru</label>
                    <input type="password"
                           name="password"
                           required
                           autocomplete="new-password"
                           placeholder="Masukkan Password Baru"
                           class="w-full bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl py-2.5 px-3.5 text-xs font-medium text-[#18181B] placeholder-gray-400 focus:outline-none focus:border-[#700B1A] transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password"
                           name="password_confirmation"
                           required
                           autocomplete="new-password"
                           placeholder="Ulangi Password Baru"
                           class="w-full bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl py-2.5 px-3.5 text-xs font-medium text-[#18181B] placeholder-gray-400 focus:outline-none focus:border-[#700B1A] transition">
                </div>

                <button type="submit"
                        class="login-submit-btn w-full bg-[#521018] hover:bg-[#3D0A11] text-white font-extrabold text-xs py-3 rounded-xl flex items-center justify-center gap-2 shadow-sm transition tracking-wider cursor-pointer">
                    <span>Simpan Password Baru</span>
                    <span class="text-sm">→</span>
                </button>
            </form>
        </div>
    </main>

    <footer class="relative z-10 py-4 text-center text-[10px] font-bold text-gray-400 uppercase tracking-widest border-t border-[#F3E8E8]">
        METASCOUT : LAND OF DAWN • ADMIN PORTAL
    </footer>
    <x-page-loader />
</body>
</html>
