<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Log In — LawyerCare</title>
    <link rel="icon" href="{{ asset('assets/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="bg-white text-navy-900 antialiased">
    <div id="root">
        <div class="grid min-h-screen lg:grid-cols-[1fr_1.05fr]">
            <!-- Left Column: Login Form -->
            <div class="flex flex-col px-6 py-8 sm:px-12">
                <a href="{{ route('home') }}" aria-label="Home">
                    <img alt="LawyerCare" class="block h-14 w-auto select-none" draggable="false" src="{{ asset('assets/logo.png') }}">
                </a>

                <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-10">
                    <h1 class="text-3xl font-extrabold">Welcome back</h1>
                    <p class="mb-7 mt-2 text-sm text-mute">Log in to continue your legal journey.</p>

                    @if ($errors->any())
                        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    @if (session('pending_verification'))
                        <div class="mb-5 rounded-xl border border-gold-400 bg-gold-50 px-4 py-3 text-sm text-gold-600">
                            <p class="font-bold">Account pending verification</p>
                            <p class="mt-0.5 text-xs">{{ session('pending_verification') }}</p>
                        </div>
                    @endif

                    @if (session('status'))
                        <div class="mb-5 rounded-xl border border-gold-300 bg-gold-50 px-4 py-3 text-sm text-gold-600">
                            {{ session('status') }}
                        </div>
                    @endif

                    <!-- 3-Role Switcher Tabs -->
                    @php $activeRole = old('role', 'client'); @endphp
                    <div class="mb-6 grid grid-cols-3 gap-2 rounded-2xl bg-paper p-1.5" role="radiogroup" aria-label="Account type">
                        <button type="button" role="radio" data-role="client" onclick="selectLoginRole('client')"
                            aria-checked="{{ $activeRole === 'client' ? 'true' : 'false' }}"
                            class="role-tab flex flex-col items-center gap-1 rounded-xl py-2.5 text-xs font-semibold transition {{ $activeRole === 'client' ? 'bg-white text-navy-900 shadow-card' : 'text-mute hover:text-navy-800' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            Client
                        </button>

                        <button type="button" role="radio" data-role="lawyer" onclick="selectLoginRole('lawyer')"
                            aria-checked="{{ $activeRole === 'lawyer' ? 'true' : 'false' }}"
                            class="role-tab flex flex-col items-center gap-1 rounded-xl py-2.5 text-xs font-semibold transition {{ $activeRole === 'lawyer' ? 'bg-white text-navy-900 shadow-card' : 'text-mute hover:text-navy-800' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m14 13-8.381 8.38a1 1 0 0 1-3.001-3l8.384-8.381"></path><path d="m16 16 6-6"></path><path d="m21.5 10.5-8-8"></path><path d="m8 8 6-6"></path><path d="m8.5 7.5 8 8"></path></svg>
                            Lawyer
                        </button>

                        <button type="button" role="radio" data-role="admin" onclick="selectLoginRole('admin')"
                            aria-checked="{{ $activeRole === 'admin' ? 'true' : 'false' }}"
                            class="role-tab flex flex-col items-center gap-1 rounded-xl py-2.5 text-xs font-semibold transition {{ $activeRole === 'admin' ? 'bg-white text-navy-900 shadow-card' : 'text-mute hover:text-navy-800' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg>
                            Admin
                        </button>
                    </div>

                    <form action="{{ route('login') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="role" id="login-role" value="{{ $activeRole }}">

                        <label class="block">
                            <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Email</span>
                            <div class="relative">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path><rect x="2" y="4" width="20" height="16" rx="2"></rect></svg>
                                <input name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com"
                                    class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11 pl-10">
                            </div>
                        </label>

                        <label class="block">
                            <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Password</span>
                            <div class="relative">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                <input id="password-input" name="password" type="password" required placeholder="Enter your password"
                                    class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11 px-10">
                                <button type="button" onclick="togglePasswordVisibility()" aria-label="Toggle password visibility" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-navy-800">
                                    <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                </button>
                            </div>
                        </label>

                        <div class="flex items-center justify-between text-sm">
                            <span class="flex items-center gap-2">
                                <input class="accent-navy-800" id="rm" name="remember" type="checkbox">
                                <label for="rm">Remember me</label>
                            </span>
                            <a href="{{ route('register') }}" class="font-semibold text-navy-700 hover:underline">Forgot password?</a>
                        </div>

                        <button id="login-submit-btn" type="submit"
                            class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-navy-900 text-white hover:bg-navy-700 shadow-sm h-12 px-6 text-[15px] gap-2 w-full">
                            Log in as {{ $activeRole }}
                        </button>
                    </form>

                    <div class="my-5 flex items-center gap-3 text-xs text-mute">
                        <span class="h-px flex-1 bg-line"></span>or<span class="h-px flex-1 bg-line"></span>
                    </div>

                    <button type="button" onclick="alert('Google OAuth is not configured yet. Please log in using your email and password.')"
                        class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-12 px-6 text-[15px] gap-2 w-full">
                        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M23 12.3c0-.8-.1-1.5-.2-2.2H12v4.3h6.2a5.3 5.3 0 0 1-2.3 3.5v2.9h3.7c2.2-2 3.4-5 3.4-8.5z"></path>
                            <path fill="#34A853" d="M12 24c3.1 0 5.7-1 7.6-2.8l-3.7-2.9c-1 .7-2.3 1.1-3.9 1.1-3 0-5.5-2-6.4-4.7H1.8v3A12 12 0 0 0 12 24z"></path>
                            <path fill="#FBBC05" d="M5.6 14.7a7.2 7.2 0 0 1 0-4.6v-3H1.8a12 12 0 0 0 0 10.6z"></path>
                            <path fill="#EA4335" d="M12 4.8c1.7 0 3.2.6 4.4 1.7l3.3-3.3A11.5 11.5 0 0 0 12 0 12 12 0 0 0 1.8 6.7l3.8 3c.9-2.8 3.4-4.9 6.4-4.9z"></path>
                        </svg>
                        Continue with Google (optional)
                    </button>

                    <p class="mt-6 text-center text-sm text-mute">
                        New to LawyerCare?
                        <a href="{{ route('register') }}" class="font-bold text-navy-800 hover:underline">Create an account</a>
                    </p>
                </div>

                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm text-mute hover:text-navy-800">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path></svg>
                    Back to home
                </a>
            </div>

            <!-- Right Column: Brand & Trust Panel -->
            <aside class="relative hidden overflow-hidden bg-navy-900 p-14 text-white lg:flex lg:flex-col lg:justify-between">
                <svg xmlns="http://www.w3.org/2000/svg" width="420" height="420" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute -bottom-24 -right-24 text-white/[0.04]" aria-hidden="true"><path d="M12 3v18"></path><path d="m19 8 3 8a5 5 0 0 1-6 0zV7"></path><path d="M3 7h1a17 17 0 0 0 8-2 17 17 0 0 0 8 2h1"></path><path d="m5 8 3 8a5 5 0 0 1-6 0zV7"></path><path d="M7 21h10"></path></svg>

                <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-300" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg>

                <div class="relative">
                    <p class="text-3xl font-bold leading-snug">
                        From the first legal question to professional consultation, documents and follow-up, in one connected platform.
                    </p>
                    <ul class="mt-8 space-y-3 text-sm text-navy-100">
                        <li class="flex items-center gap-3">
                            <span class="grid h-6 w-6 place-items-center rounded-full bg-gold-500 text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
                            </span>
                            AI-guided Ringkasan Kasus you approve before sharing
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="grid h-6 w-6 place-items-center rounded-full bg-gold-500 text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
                            </span>
                            Advokat verified against organisation registries
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="grid h-6 w-6 place-items-center rounded-full bg-gold-500 text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
                            </span>
                            Secure documents, payments and case tracking
                        </li>
                    </ul>
                </div>

                <p class="relative text-xs text-navy-300">&copy; {{ date('Y') }} LawyerCare. Encrypted &amp; bar-verified legal platform.</p>
            </aside>
        </div>
    </div>

    <script>
    function selectLoginRole(role) {
        document.getElementById('login-role').value = role;
        document.getElementById('login-submit-btn').textContent = 'Log in as ' + role;

        document.querySelectorAll('.role-tab').forEach(btn => {
            const isSelected = btn.dataset.role === role;
            btn.setAttribute('aria-checked', isSelected ? 'true' : 'false');
            btn.classList.toggle('bg-white', isSelected);
            btn.classList.toggle('text-navy-900', isSelected);
            btn.classList.toggle('shadow-card', isSelected);
            btn.classList.toggle('text-mute', !isSelected);
        });
    }

    function togglePasswordVisibility() {
        const input = document.getElementById('password-input');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
    </script>
</body>
</html>