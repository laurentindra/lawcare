<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account — LawyerCare</title>
    <link rel="icon" href="{{ asset('assets/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="bg-white text-ink antialiased">
@php
    $hasInitialRole = $errors->any() || old('role') !== null || in_array(request('role'), ['client', 'lawyer'], true);
    $selectedRole   = old('role', request('role', 'client'));
    $termsChecked   = (bool) old('terms', false);
@endphp

<div class="grid min-h-screen lg:grid-cols-[1fr_1.05fr]">
    <!-- Left Column -->
    <div class="flex flex-col px-6 py-8 sm:px-12">
        <a href="{{ route('home') }}" aria-label="Home">
            <img alt="LawyerCare" class="block h-14 w-auto select-none" draggable="false" src="{{ asset('assets/logo.png') }}">
        </a>

        <!-- ========================================================= -->
        <!-- STEP 0: ROLE CHOOSER                                      -->
        <!-- ========================================================= -->
        <div id="role-chooser-step" class="mx-auto {{ $hasInitialRole ? 'hidden' : 'flex' }} w-full max-w-md flex-1 flex-col justify-center py-10">
            <h1 class="text-3xl font-extrabold">Create your account</h1>
            <p class="mb-7 mt-2 text-sm text-mute">How will you use LawyerCare?</p>

            <div class="space-y-3">
                <button type="button" onclick="selectAccountRole('client')"
                        class="flex w-full items-center gap-4 rounded-2xl border border-line p-5 text-left transition hover:border-navy-400 hover:bg-navy-50">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-navy-900 text-gold-300">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user" aria-hidden="true">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </span>
                    <span>
                        <span class="block font-bold">I need legal help (Client)</span>
                        <span class="text-sm text-mute">Use the AI Assistant, find advokat and manage your cases.</span>
                    </span>
                </button>

                <button type="button" onclick="selectAccountRole('lawyer')"
                        class="flex w-full items-center gap-4 rounded-2xl border border-line p-5 text-left transition hover:border-navy-400 hover:bg-navy-50">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-navy-900 text-gold-300">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-gavel" aria-hidden="true">
                            <path d="m14 13-8.381 8.38a1 1 0 0 1-3.001-3l8.384-8.381"></path>
                            <path d="m16 16 6-6"></path>
                            <path d="m21.5 10.5-8-8"></path>
                            <path d="m8 8 6-6"></path>
                            <path d="m8.5 7.5 8 8"></path>
                        </svg>
                    </span>
                    <span>
                        <span class="block font-bold">I am an advocate (Lawyer)</span>
                        <span class="text-sm text-mute">Offer konsultasi hukum, manage clients and grow your practice. Credentials are verified before you appear publicly.</span>
                    </span>
                </button>
            </div>

            <button type="button" onclick="selectAccountRole('client')"
                    class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition disabled:opacity-50 disabled:pointer-events-none bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-12 px-6 text-[15px] gap-2 mt-4 w-full">
                Sign up with Google (optional)
            </button>

            <p class="mt-6 text-center text-sm text-mute">
                Already registered? <a href="{{ route('login') }}" class="font-bold text-navy-800 hover:underline">Log in</a>
            </p>
        </div>

        <!-- ========================================================= -->
        <!-- CLIENT REGISTRATION FORM                                  -->
        <!-- ========================================================= -->
        <div id="client-form-step" class="mx-auto {{ ($hasInitialRole && $selectedRole === 'client') ? 'flex' : 'hidden' }} w-full max-w-md flex-1 flex-col justify-center py-10">
            <h1 class="text-3xl font-extrabold">Create client account</h1>
            <p class="mb-7 mt-2 text-sm text-mute">Free to join. No payment needed to ask the AI Assistant.</p>

            @if ($errors->any() && $selectedRole === 'client')
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="role" value="client">

                <div>
                    <label class="block">
                        <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Full name</span>
                        <input name="name" type="text" value="{{ $selectedRole === 'client' ? old('name') : '' }}" required autocomplete="name"
                               class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11"
                               placeholder="As written on your KTP">
                    </label>
                </div>

                <div>
                    <label class="block">
                        <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Email</span>
                        <input name="email" type="email" value="{{ $selectedRole === 'client' ? old('email') : '' }}" required autocomplete="email"
                               class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11"
                               placeholder="you@example.com">
                    </label>
                </div>

                <div>
                    <label class="block">
                        <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Phone number</span>
                        <input name="phone" type="tel" value="{{ $selectedRole === 'client' ? old('phone') : '' }}" required autocomplete="tel"
                               class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11"
                               placeholder="0812 3456 7890">
                    </label>
                </div>

                <div>
                    <label class="block">
                        <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Password</span>
                        <div class="relative">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                            <input id="client-password" name="password" type="password" required autocomplete="new-password"
                                   oninput="evaluatePasswordStrength(this.value, 'client')"
                                   class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11 px-10">
                            <button type="button" onclick="togglePasswordVisibility('client-password', this)" aria-label="Toggle password visibility" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye" aria-hidden="true">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </label>
                    <div class="mt-2">
                        <div class="flex gap-1">
                            <span id="client-pw-bar-1" style="background-color: #e2e8f0;" class="h-1.5 flex-1 rounded-full transition-colors"></span>
                            <span id="client-pw-bar-2" style="background-color: #e2e8f0;" class="h-1.5 flex-1 rounded-full transition-colors"></span>
                            <span id="client-pw-bar-3" style="background-color: #e2e8f0;" class="h-1.5 flex-1 rounded-full transition-colors"></span>
                            <span id="client-pw-bar-4" style="background-color: #e2e8f0;" class="h-1.5 flex-1 rounded-full transition-colors"></span>
                        </div>
                        <ul class="mt-2 grid grid-cols-2 gap-x-3 text-xs text-mute">
                            <li id="client-rule-length" class="flex items-center gap-1.5 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>
                                8+ characters
                            </li>
                            <li id="client-rule-upper" class="flex items-center gap-1.5 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>
                                Uppercase letter
                            </li>
                            <li id="client-rule-number" class="flex items-center gap-1.5 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>
                                A number
                            </li>
                            <li id="client-rule-symbol" class="flex items-center gap-1.5 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>
                                A symbol
                            </li>
                        </ul>
                    </div>
                </div>

                <div>
                    <label class="block">
                        <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Confirm password</span>
                        <div class="relative">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                            <input id="client-password-confirm" name="password_confirmation" type="password" required autocomplete="new-password"
                                   class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11 px-10">
                            <button type="button" onclick="togglePasswordVisibility('client-password-confirm', this)" aria-label="Toggle password visibility" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye" aria-hidden="true">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </label>
                </div>

                <div>
                    <input type="hidden" id="client-terms-input" name="terms" value="{{ ($selectedRole === 'client' && $termsChecked) ? '1' : '0' }}">
                    <button type="button" id="client-terms-btn" role="checkbox" aria-checked="{{ ($selectedRole === 'client' && $termsChecked) ? 'true' : 'false' }}" onclick="toggleCustomCheckbox('client')"
                            class="flex items-center gap-2.5 text-left text-sm">
                        <span id="client-terms-box" class="grid h-5 w-5 shrink-0 place-items-center rounded-md border transition {{ ($selectedRole === 'client' && $termsChecked) ? 'border-navy-900 bg-navy-900 text-white' : 'border-slate-300 bg-white' }}">
                            <svg id="client-terms-icon" xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="{{ ($selectedRole === 'client' && $termsChecked) ? '' : 'hidden' }}"><path d="M20 6 9 17l-5-5"></path></svg>
                        </span>
                        <span>I agree to the <a href="{{ route('home') }}#terms" onclick="event.stopPropagation()" class="font-bold underline">Terms</a> and <a href="{{ route('home') }}#privacy" onclick="event.stopPropagation()" class="font-bold underline">Privacy Policy</a></span>
                    </button>
                </div>

                <div class="flex gap-2 pt-1">
                    <button type="button" onclick="showRoleChooser()"
                            class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition disabled:opacity-50 disabled:pointer-events-none bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-12 px-6 text-[15px] gap-2">
                        Back
                    </button>
                    <button type="submit"
                            class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition disabled:opacity-50 disabled:pointer-events-none bg-navy-900 text-white hover:bg-navy-700 shadow-sm h-12 px-6 text-[15px] gap-2 flex-1">
                        Create account
                    </button>
                </div>
            </form>
        </div>

        <!-- ========================================================= -->
        <!-- ADVOCATE / LAWYER 4-STEP REGISTRATION (Sesuai Prototype)  -->
        <!-- ========================================================= -->
        <div id="lawyer-form-step" class="mx-auto {{ ($hasInitialRole && $selectedRole === 'lawyer') ? 'flex' : 'hidden' }} w-full max-w-md flex-1 flex-col justify-center py-10">
            <h1 class="text-3xl font-extrabold">Register as a lawyer</h1>
            <p class="mb-7 mt-2 text-sm text-mute">Submit your credentials. Our team verifies applications within 2 business days. Only approved lawyers receive the public Verified badge.</p>

            <!-- 4-Step Progress Stepper -->
            <div class="mb-6">
                <ol class="flex items-center gap-2">
                    <li class="flex flex-1 items-center gap-2 last:flex-none">
                        <span id="step-badge-1" class="grid h-7 w-7 shrink-0 place-items-center rounded-full text-xs font-bold bg-navy-900 text-white">1</span>
                        <span id="step-label-1" class="hidden text-[13px] font-semibold sm:block text-navy-900">Account</span>
                        <span class="h-px flex-1 bg-line"></span>
                    </li>
                    <li class="flex flex-1 items-center gap-2 last:flex-none">
                        <span id="step-badge-2" class="grid h-7 w-7 shrink-0 place-items-center rounded-full text-xs font-bold bg-navy-50 text-mute">2</span>
                        <span id="step-label-2" class="hidden text-[13px] font-semibold sm:block text-mute">Professional profile</span>
                        <span class="h-px flex-1 bg-line"></span>
                    </li>
                    <li class="flex flex-1 items-center gap-2 last:flex-none">
                        <span id="step-badge-3" class="grid h-7 w-7 shrink-0 place-items-center rounded-full text-xs font-bold bg-navy-50 text-mute">3</span>
                        <span id="step-label-3" class="hidden text-[13px] font-semibold sm:block text-mute">Credentials</span>
                        <span class="h-px flex-1 bg-line"></span>
                    </li>
                    <li class="flex flex-1 items-center gap-2 last:flex-none">
                        <span id="step-badge-4" class="grid h-7 w-7 shrink-0 place-items-center rounded-full text-xs font-bold bg-navy-50 text-mute">4</span>
                        <span id="step-label-4" class="hidden text-[13px] font-semibold sm:block text-mute">Review</span>
                    </li>
                </ol>
            </div>

            <!-- Client-side Step Warning Box -->
            <div id="lawyer-step-alert" class="mb-4 hidden rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700"></div>

            @if ($errors->any() && $selectedRole === 'lawyer')
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="lawyer-register-form" method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="role" value="lawyer">
                <input id="lawyer-credential-file" name="credential_file" class="hidden" accept=".pdf,.jpg,.jpeg,.png" type="file" onchange="handleCredentialFileChange(this)">

                <!-- STEP 1: ACCOUNT -->
                <div id="lawyer-wizard-1" class="space-y-4">
                    <div>
                        <label class="block">
                            <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Full name</span>
                            <input id="lawyer-name" name="name" type="text" value="{{ $selectedRole === 'lawyer' ? old('name') : '' }}" required autocomplete="name"
                                   class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11"
                                   placeholder="As written on your KTP">
                        </label>
                    </div>

                    <div>
                        <label class="block">
                            <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Email</span>
                            <input id="lawyer-email" name="email" type="email" value="{{ $selectedRole === 'lawyer' ? old('email') : '' }}" required autocomplete="email"
                                   class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11"
                                   placeholder="you@example.com">
                        </label>
                    </div>

                    <div>
                        <label class="block">
                            <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Phone number</span>
                            <input id="lawyer-phone" name="phone" type="tel" value="{{ $selectedRole === 'lawyer' ? old('phone') : '' }}" required autocomplete="tel"
                                   class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11"
                                   placeholder="0812 3456 7890">
                        </label>
                    </div>

                    <div>
                        <label class="block">
                            <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Password</span>
                            <div class="relative">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                <input id="lawyer-password" name="password" type="password" required autocomplete="new-password"
                                       oninput="evaluatePasswordStrength(this.value, 'lawyer')"
                                       class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11 px-10">
                                <button type="button" onclick="togglePasswordVisibility('lawyer-password', this)" aria-label="Toggle password visibility" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye" aria-hidden="true">
                                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </label>
                        <div class="mt-2">
                            <div class="flex gap-1">
                                <span id="lawyer-pw-bar-1" style="background-color: #e2e8f0;" class="h-1.5 flex-1 rounded-full transition-colors"></span>
                                <span id="lawyer-pw-bar-2" style="background-color: #e2e8f0;" class="h-1.5 flex-1 rounded-full transition-colors"></span>
                                <span id="lawyer-pw-bar-3" style="background-color: #e2e8f0;" class="h-1.5 flex-1 rounded-full transition-colors"></span>
                                <span id="lawyer-pw-bar-4" style="background-color: #e2e8f0;" class="h-1.5 flex-1 rounded-full transition-colors"></span>
                            </div>
                            <ul class="mt-2 grid grid-cols-2 gap-x-3 text-xs text-mute">
                                <li id="lawyer-rule-length" class="flex items-center gap-1.5 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>
                                    8+ characters
                                </li>
                                <li id="lawyer-rule-upper" class="flex items-center gap-1.5 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>
                                    Uppercase letter
                                </li>
                                <li id="lawyer-rule-number" class="flex items-center gap-1.5 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>
                                    A number
                                </li>
                                <li id="lawyer-rule-symbol" class="flex items-center gap-1.5 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>
                                    A symbol
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div>
                        <label class="block">
                            <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Confirm password</span>
                            <div class="relative">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                <input id="lawyer-password-confirm" name="password_confirmation" type="password" required autocomplete="new-password"
                                       class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11 px-10">
                                <button type="button" onclick="togglePasswordVisibility('lawyer-password-confirm', this)" aria-label="Toggle password visibility" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye" aria-hidden="true">
                                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </label>
                    </div>

                    <div class="flex gap-2 pt-1">
                        <button type="button" onclick="showRoleChooser()"
                                class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition disabled:opacity-50 disabled:pointer-events-none bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-12 px-6 text-[15px] gap-2">
                            Back
                        </button>
                        <button type="button" onclick="goLawyerStep(2)"
                                class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition disabled:opacity-50 disabled:pointer-events-none bg-navy-900 text-white hover:bg-navy-700 shadow-sm h-12 px-6 text-[15px] gap-2 flex-1">
                            Continue
                        </button>
                    </div>
                </div>

                <!-- STEP 2: PROFESSIONAL PROFILE -->
                <div id="lawyer-wizard-2" class="hidden space-y-4">
                    <div>
                        <label class="block">
                            <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Primary legal specialty</span>
                            <select id="lawyer-specialty" name="specialty"
                                    class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11">
                                <option value="Civil & Commercial Law" {{ old('specialty') === 'Civil & Commercial Law' ? 'selected' : '' }}>Civil &amp; Commercial Law</option>
                                <option value="Corporate & M&A" {{ old('specialty') === 'Corporate & M&A' ? 'selected' : '' }}>Corporate &amp; M&amp;A</option>
                                <option value="Employment & Labor Law" {{ old('specialty') === 'Employment & Labor Law' ? 'selected' : '' }}>Employment &amp; Labor Law</option>
                                <option value="Criminal Defense" {{ old('specialty') === 'Criminal Defense' ? 'selected' : '' }}>Criminal Defense</option>
                                <option value="Family & Inheritance Law" {{ old('specialty') === 'Family & Inheritance Law' ? 'selected' : '' }}>Family &amp; Inheritance Law</option>
                                <option value="Property & Land Disputes" {{ old('specialty') === 'Property & Land Disputes' ? 'selected' : '' }}>Property &amp; Land Disputes</option>
                                <option value="Intellectual Property" {{ old('specialty') === 'Intellectual Property' ? 'selected' : '' }}>Intellectual Property</option>
                            </select>
                        </label>
                    </div>

                    <div>
                        <label class="block">
                            <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Law firm / Practice name</span>
                            <input id="lawyer-firm" name="firm_name" type="text" value="{{ old('firm_name') }}"
                                   class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11"
                                   placeholder="e.g. Santoso & Partners Law Office">
                        </label>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block">
                                <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">City</span>
                                <input id="lawyer-city" name="city" type="text" value="{{ old('city', 'Jakarta') }}"
                                       class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11"
                                       placeholder="Jakarta">
                            </label>
                        </div>
                        <div>
                            <label class="block">
                                <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Experience (years)</span>
                                <input id="lawyer-exp" name="experience_years" type="number" min="0" max="60" value="{{ old('experience_years', 3) }}"
                                       class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11">
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block">
                            <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Consultation fee (IDR / session)</span>
                            <input id="lawyer-fee" name="consultation_fee" type="number" min="0" step="25000" value="{{ old('consultation_fee', 350000) }}"
                                   class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11">
                        </label>
                    </div>

                    <div>
                        <label class="block">
                            <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Professional bio</span>
                            <textarea id="lawyer-bio" name="bio" rows="3"
                                      class="w-full rounded-xl border border-line bg-white p-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100"
                                      placeholder="Briefly describe your legal experience and areas of focus">{{ old('bio') }}</textarea>
                        </label>
                    </div>

                    <div class="flex gap-2 pt-1">
                        <button type="button" onclick="goLawyerStep(1)"
                                class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-12 px-6 text-[15px] gap-2">
                            Back
                        </button>
                        <button type="button" onclick="goLawyerStep(3)"
                                class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-navy-900 text-white hover:bg-navy-700 shadow-sm h-12 px-6 text-[15px] gap-2 flex-1">
                            Continue
                        </button>
                    </div>
                </div>

                <!-- STEP 3: CREDENTIALS -->
                <div id="lawyer-wizard-3" class="hidden space-y-4">
                    <div>
                        <label class="block">
                            <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Advocate organisation</span>
                            <select id="lawyer-org" name="bar_organization"
                                    class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11">
                                <option value="PERADI" {{ old('bar_organization') === 'PERADI' ? 'selected' : '' }}>PERADI (Perhimpunan Advokat Indonesia)</option>
                                <option value="KAI" {{ old('bar_organization') === 'KAI' ? 'selected' : '' }}>KAI (Kongres Advokat Indonesia)</option>
                                <option value="IKADIN" {{ old('bar_organization') === 'IKADIN' ? 'selected' : '' }}>IKADIN (Ikatan Advokat Indonesia)</option>
                                <option value="AAI" {{ old('bar_organization') === 'AAI' ? 'selected' : '' }}>AAI (Asosiasi Advokat Indonesia)</option>
                                <option value="Other" {{ old('bar_organization') === 'Other' ? 'selected' : '' }}>Other registered bar organisation</option>
                            </select>
                        </label>
                    </div>

                    <div>
                        <label class="block">
                            <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Advocate license / NIA number</span>
                            <input id="lawyer-nia" name="license_number" type="text" value="{{ old('license_number') }}"
                                   class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11"
                                   placeholder="e.g. 19.04821">
                        </label>
                    </div>

                    <div>
                        <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">KTPA / Berita Acara Sumpah (BAS)</span>
                        <button type="button" onclick="document.getElementById('lawyer-credential-file').click()"
                                class="flex w-full flex-col items-center justify-center rounded-2xl border border-dashed border-line bg-navy-50/40 px-4 py-6 text-center transition hover:border-navy-400 hover:bg-navy-50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-navy-900 mb-2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="17 8 12 3 7 8"></polyline>
                                <line x1="12" x2="12" y1="3" y2="15"></line>
                            </svg>
                            <span id="credential-file-label" class="text-sm font-semibold text-navy-900">Click to upload PDF, JPG, or PNG</span>
                            <span class="mt-1 text-xs text-mute">Max 10MB · Encrypted &amp; reviewed only by verification team</span>
                        </button>
                    </div>

                    <div class="flex gap-2 pt-1">
                        <button type="button" onclick="goLawyerStep(2)"
                                class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-12 px-6 text-[15px] gap-2">
                            Back
                        </button>
                        <button type="button" onclick="goLawyerStep(4)"
                                class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-navy-900 text-white hover:bg-navy-700 shadow-sm h-12 px-6 text-[15px] gap-2 flex-1">
                            Continue
                        </button>
                    </div>
                </div>

                <!-- STEP 4: REVIEW & SUBMIT -->
                <div id="lawyer-wizard-4" class="hidden space-y-4">
                    <div class="rounded-2xl border border-line bg-navy-50/40 p-4 space-y-2.5 text-xs">
                        <div class="flex justify-between">
                            <span class="text-mute">Full name</span>
                            <span id="review-name" class="font-bold text-navy-900">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-mute">Email</span>
                            <span id="review-email" class="font-semibold text-navy-900">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-mute">Phone</span>
                            <span id="review-phone" class="font-semibold text-navy-900">-</span>
                        </div>
                        <hr class="border-line">
                        <div class="flex justify-between">
                            <span class="text-mute">Specialty</span>
                            <span id="review-specialty" class="font-bold text-navy-900">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-mute">Organisation &amp; NIA</span>
                            <span id="review-org-nia" class="font-semibold text-navy-900">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-mute">Document</span>
                            <span id="review-doc" class="font-semibold text-navy-900">Uploaded / Pending</span>
                        </div>
                    </div>

                    <div>
                        <input type="hidden" id="lawyer-terms-input" name="terms" value="{{ ($selectedRole === 'lawyer' && $termsChecked) ? '1' : '0' }}">
                        <button type="button" id="lawyer-terms-btn" role="checkbox" aria-checked="{{ ($selectedRole === 'lawyer' && $termsChecked) ? 'true' : 'false' }}" onclick="toggleCustomCheckbox('lawyer')"
                                class="flex items-center gap-2.5 text-left text-sm">
                            <span id="lawyer-terms-box" class="grid h-5 w-5 shrink-0 place-items-center rounded-md border transition {{ ($selectedRole === 'lawyer' && $termsChecked) ? 'border-navy-900 bg-navy-900 text-white' : 'border-slate-300 bg-white' }}">
                                <svg id="lawyer-terms-icon" xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="{{ ($selectedRole === 'lawyer' && $termsChecked) ? '' : 'hidden' }}"><path d="M20 6 9 17l-5-5"></path></svg>
                            </span>
                            <span>I agree to the <a href="{{ route('home') }}#terms" onclick="event.stopPropagation()" class="font-bold underline">Terms</a> and <a href="{{ route('home') }}#privacy" onclick="event.stopPropagation()" class="font-bold underline">Privacy Policy</a></span>
                        </button>
                    </div>

                    <div class="flex gap-2 pt-1">
                        <button type="button" onclick="goLawyerStep(3)"
                                class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-12 px-6 text-[15px] gap-2">
                            Back
                        </button>
                        <button type="submit"
                                class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-navy-900 text-white hover:bg-navy-700 shadow-sm h-12 px-6 text-[15px] gap-2 flex-1">
                            Submit application
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm text-mute hover:text-navy-800">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left" aria-hidden="true">
                <path d="m12 19-7-7 7-7"></path>
                <path d="M19 12H5"></path>
            </svg>
            Back to home
        </a>
    </div>

    <!-- Right Column (Sesuai HTML Prototype) -->
    <aside class="relative hidden overflow-hidden bg-navy-900 p-14 text-white lg:flex lg:flex-col lg:justify-between">
        <svg xmlns="http://www.w3.org/2000/svg" width="420" height="420" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-scale absolute -bottom-24 -right-24 text-white/[0.04]" aria-hidden="true">
            <path d="M12 3v18"></path>
            <path d="m19 8 3 8a5 5 0 0 1-6 0zV7"></path>
            <path d="M3 7h1a17 17 0 0 0 8-2 17 17 0 0 0 8 2h1"></path>
            <path d="m5 8 3 8a5 5 0 0 1-6 0zV7"></path>
            <path d="M7 21h10"></path>
        </svg>

        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-check text-gold-300" aria-hidden="true">
            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
            <path d="m9 12 2 2 4-4"></path>
        </svg>

        <div class="relative">
            <p class="text-3xl font-bold leading-snug">From the first legal question to professional consultation, documents and follow-up, in one connected platform.</p>
            <ul class="mt-8 space-y-3 text-sm text-navy-100">
                <li class="flex items-center gap-3">
                    <span class="grid h-6 w-6 place-items-center rounded-full bg-gold-500 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
                    </span>
                    AI-guided Ringkasan Kasus you approve before sharing
                </li>
                <li class="flex items-center gap-3">
                    <span class="grid h-6 w-6 place-items-center rounded-full bg-gold-500 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
                    </span>
                    Advokat verified against organisation registries
                </li>
                <li class="flex items-center gap-3">
                    <span class="grid h-6 w-6 place-items-center rounded-full bg-gold-500 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
                    </span>
                    Secure documents, payments and case tracking
                </li>
            </ul>
        </div>

        <p class="relative text-xs text-navy-300">© 2025 LawyerCare. Sample data is for demonstration only.</p>
    </aside>
</div>

<script>
function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.classList.toggle('text-navy-900', isHidden);
    btn.classList.toggle('text-slate-400', !isHidden);
}

function toggleCustomCheckbox(prefix) {
    const input = document.getElementById(prefix + '-terms-input');
    const btn   = document.getElementById(prefix + '-terms-btn');
    const box   = document.getElementById(prefix + '-terms-box');
    const icon  = document.getElementById(prefix + '-terms-icon');
    if (!input || !btn || !box || !icon) return;

    const checked = input.value !== '1';
    input.value = checked ? '1' : '0';
    btn.setAttribute('aria-checked', checked ? 'true' : 'false');

    if (checked) {
        box.classList.remove('border-slate-300', 'bg-white');
        box.classList.add('border-navy-900', 'bg-navy-900', 'text-white');
        icon.classList.remove('hidden');
    } else {
        box.classList.add('border-slate-300', 'bg-white');
        box.classList.remove('border-navy-900', 'bg-navy-900', 'text-white');
        icon.classList.add('hidden');
    }
}

function evaluatePasswordStrength(val, prefix) {
    const value = String(val || '');
    const checks = [
        [prefix + '-rule-length', value.length >= 8],
        [prefix + '-rule-upper',  /[A-Z]/.test(value)],
        [prefix + '-rule-number', /[0-9]/.test(value)],
        [prefix + '-rule-symbol', /[^A-Za-z0-9]/.test(value)],
    ];

    let score = 0;
    checks.forEach(([id, passed]) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.style.color = passed ? '#15803d' : '#64748b';
        el.style.fontWeight = passed ? '600' : '400';
        if (passed) score++;
    });

    const palette = ['#e2e8f0', '#ef4444', '#f59e0b', '#2563eb', '#16a34a'];
    for (let i = 1; i <= 4; i++) {
        const bar = document.getElementById(prefix + '-pw-bar-' + i);
        if (!bar) continue;
        bar.style.backgroundColor = (score > 0 && i <= score) ? palette[score] : '#e2e8f0';
    }
}

function showRoleChooser() {
    const chooser = document.getElementById('role-chooser-step');
    const client  = document.getElementById('client-form-step');
    const lawyer  = document.getElementById('lawyer-form-step');

    client.classList.add('hidden');
    client.classList.remove('flex');
    lawyer.classList.add('hidden');
    lawyer.classList.remove('flex');

    chooser.classList.remove('hidden');
    chooser.classList.add('flex');
}

function selectAccountRole(role) {
    const chooser = document.getElementById('role-chooser-step');
    const client  = document.getElementById('client-form-step');
    const lawyer  = document.getElementById('lawyer-form-step');

    chooser.classList.add('hidden');
    chooser.classList.remove('flex');

    if (role === 'lawyer') {
        client.classList.add('hidden');
        client.classList.remove('flex');
        lawyer.classList.remove('hidden');
        lawyer.classList.add('flex');
        goLawyerStep(1, true);
    } else {
        lawyer.classList.add('hidden');
        lawyer.classList.remove('flex');
        client.classList.remove('hidden');
        client.classList.add('flex');
    }
}

function showLawyerAlert(msg) {
    const box = document.getElementById('lawyer-step-alert');
    if (!box) return;
    if (!msg) {
        box.classList.add('hidden');
        box.textContent = '';
    } else {
        box.textContent = msg;
        box.classList.remove('hidden');
    }
}

function goLawyerStep(targetStep, skipValidation = false) {
    showLawyerAlert('');

    if (!skipValidation && targetStep > 1) {
        const name  = document.getElementById('lawyer-name').value.trim();
        const email = document.getElementById('lawyer-email').value.trim();
        const phone = document.getElementById('lawyer-phone').value.trim();
        const pw    = document.getElementById('lawyer-password').value;
        const pwc   = document.getElementById('lawyer-password-confirm').value;

        if (!name || !email || !phone) {
            showLawyerAlert('Please complete your full name, email, and phone number first.');
            return;
        }
        if (pw.length < 8 || !/[A-Z]/.test(pw) || !/[0-9]/.test(pw) || !/[^A-Za-z0-9]/.test(pw)) {
            showLawyerAlert('Please make sure your password meets all 4 security requirements.');
            return;
        }
        if (pw !== pwc) {
            showLawyerAlert('Password confirmation does not match.');
            return;
        }
    }

    if (targetStep === 4) {
        document.getElementById('review-name').textContent = document.getElementById('lawyer-name').value.trim() || '-';
        document.getElementById('review-email').textContent = document.getElementById('lawyer-email').value.trim() || '-';
        document.getElementById('review-phone').textContent = document.getElementById('lawyer-phone').value.trim() || '-';
        document.getElementById('review-specialty').textContent = document.getElementById('lawyer-specialty').value || '-';

        const org = document.getElementById('lawyer-org').value || 'PERADI';
        const nia = document.getElementById('lawyer-nia').value.trim() || 'Not provided';
        document.getElementById('review-org-nia').textContent = org + ' · ' + nia;

        const fileInput = document.getElementById('lawyer-credential-file');
        document.getElementById('review-doc').textContent = (fileInput && fileInput.files.length > 0)
            ? fileInput.files[0].name
            : 'No file selected (optional)';
    }

    for (let s = 1; s <= 4; s++) {
        const panel = document.getElementById('lawyer-wizard-' + s);
        const badge = document.getElementById('step-badge-' + s);
        const label = document.getElementById('step-label-' + s);

        if (panel) {
            panel.classList.toggle('hidden', s !== targetStep);
        }
        if (badge) {
            if (s <= targetStep) {
                badge.classList.remove('bg-navy-50', 'text-mute');
                badge.classList.add('bg-navy-900', 'text-white');
            } else {
                badge.classList.add('bg-navy-50', 'text-mute');
                badge.classList.remove('bg-navy-900', 'text-white');
            }
        }
        if (label) {
            if (s === targetStep) {
                label.classList.remove('text-mute');
                label.classList.add('text-navy-900');
            } else {
                label.classList.add('text-mute');
                label.classList.remove('text-navy-900');
            }
        }
    }
}

function handleCredentialFileChange(input) {
    const lbl = document.getElementById('credential-file-label');
    if (!lbl) return;
    lbl.textContent = (input.files && input.files.length > 0)
        ? input.files[0].name
        : 'Click to upload PDF, JPG, or PNG';
}
</script>
</body>
</html>