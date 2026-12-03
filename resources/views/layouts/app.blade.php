<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LawyerCare — Legal Help, Made Simple and Accessible')</title>
    <link rel="icon" href="{{ asset('assets/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    @stack('styles')
</head>
<body class="bg-white text-navy-900 antialiased">
    <div id="root">
        <div class="flex min-h-screen flex-col bg-white">
            <!-- Sticky Navbar -->
            <header class="sticky top-0 z-50 border-b border-line bg-white/90 backdrop-blur">
                <div class="mx-auto flex h-[72px] max-w-[1320px] items-center gap-4 px-5">
                    <a href="{{ route('home') }}" aria-label="LawyerCare home">
                        <img alt="LawyerCare" class="block h-14 w-auto select-none" draggable="false" src="{{ asset('assets/logo.png') }}">
                    </a>

                    <nav class="ml-2 hidden items-center xl:flex" aria-label="Main">
                        <a href="{{ route('home') }}" class="relative rounded-lg px-2.5 py-2 text-[13.5px] font-semibold transition {{ request()->routeIs('home') ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                            Home
                            @if(request()->routeIs('home'))
                                <span class="absolute inset-x-2.5 -bottom-[13px] h-0.5 rounded-full bg-gold-500"></span>
                            @endif
                        </a>
                        <a href="{{ route('home') }}#lawyers" class="relative rounded-lg px-2.5 py-2 text-[13.5px] font-semibold transition text-mute hover:text-navy-800">Find a Lawyer</a>
                        <a href="{{ route('home') }}#quick-access" class="relative rounded-lg px-2.5 py-2 text-[13.5px] font-semibold transition text-mute hover:text-navy-800">AI Assistant</a>
                        <a href="{{ route('home') }}#quick-access" class="relative rounded-lg px-2.5 py-2 text-[13.5px] font-semibold transition text-mute hover:text-navy-800">Legal Check</a>
                        <a href="{{ route('home') }}#library-news" class="relative rounded-lg px-2.5 py-2 text-[13.5px] font-semibold transition text-mute hover:text-navy-800">Legal Library</a>
                        <a href="{{ route('home') }}#library-news" class="relative rounded-lg px-2.5 py-2 text-[13.5px] font-semibold transition text-mute hover:text-navy-800">Legal News</a>
                        <a href="{{ route('home') }}#how-it-works" class="relative rounded-lg px-2.5 py-2 text-[13.5px] font-semibold transition text-mute hover:text-navy-800">About Us</a>
                    </nav>

                    <div class="ml-auto hidden items-center gap-2 xl:flex">
                        @auth
                            @php
                                $dashRoute = match(auth()->user()->role) {
                                    'admin' => route('admin.dashboard'),
                                    'lawyer' => route('lawyer.dashboard'),
                                    default => route('client.dashboard'),
                                };
                            @endphp
                            <a href="{{ $dashRoute }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-8 px-3 text-[13px] gap-1.5">
                                Dashboard ({{ ucfirst(auth()->user()->role) }})
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-gold-500 text-white hover:bg-gold-600 shadow-sm h-8 px-3 text-[13px] gap-1.5">
                                    Log out
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition text-navy-800 hover:bg-navy-50 h-8 px-3 text-[13px] gap-1.5">Log in</a>
                            <a href="{{ route('register') }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-8 px-3 text-[13px] gap-1.5">Register</a>
                            <a href="{{ route('register') }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-gold-500 text-white hover:bg-gold-600 shadow-sm h-8 px-3 text-[13px] gap-1.5">Get Legal Help</a>
                        @endauth
                    </div>
                </div>
            </header>

            <!-- Main Page Content -->
            <main class="flex-1">
                @yield('content')
            </main>

            <!-- Full 5-Column Dark Footer -->
            <footer class="bg-navy-950 text-navy-200">
                <div class="mx-auto grid max-w-[1200px] gap-10 px-5 py-14 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr_1fr]">
                    <div>
                        <img alt="LawyerCare" class="block h-14 w-auto select-none" draggable="false" src="{{ asset('assets/logo-light.png') }}">
                        <p class="mt-4 max-w-xs text-sm leading-relaxed text-navy-300">
                            From understanding your legal problem to finding the right lawyer and managing your legal journey, everything in one connected platform.
                        </p>
                        <p class="mt-5 inline-flex items-center gap-2 text-xs text-navy-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-300" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg>
                            End-to-end encrypted. Bar-verified lawyers.
                        </p>
                    </div>

                    <div>
                        <h4 class="t-eyebrow !text-gold-300">Platform</h4>
                        <ul class="mt-4 space-y-2.5 text-sm">
                            <li><a href="{{ route('home') }}#lawyers" class="text-navy-200 hover:text-white">Find a Lawyer</a></li>
                            <li><a href="{{ route('home') }}#quick-access" class="text-navy-200 hover:text-white">AI Assistant</a></li>
                            <li><a href="{{ route('home') }}#quick-access" class="text-navy-200 hover:text-white">Legal Check</a></li>
                            <li><a href="{{ route('home') }}#library-news" class="text-navy-200 hover:text-white">Legal Library</a></li>
                            <li><a href="{{ route('home') }}#library-news" class="text-navy-200 hover:text-white">Legal News</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="t-eyebrow !text-gold-300">Company</h4>
                        <ul class="mt-4 space-y-2.5 text-sm">
                            <li><a href="{{ route('home') }}#how-it-works" class="text-navy-200 hover:text-white">About Us</a></li>
                            <li><a href="{{ route('home') }}#how-it-works" class="text-navy-200 hover:text-white">How It Works</a></li>
                            <li><a href="{{ route('home') }}#faq" class="text-navy-200 hover:text-white">Help Center</a></li>
                            <li><a href="{{ route('home') }}#faq" class="text-navy-200 hover:text-white">Contact Us</a></li>
                            <li><a href="{{ route('home') }}#guides" class="text-navy-200 hover:text-white">Legal Guides</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="t-eyebrow !text-gold-300">Legal</h4>
                        <ul class="mt-4 space-y-2.5 text-sm">
                            <li><a href="{{ route('home') }}#faq" class="text-navy-200 hover:text-white">Privacy Policy</a></li>
                            <li><a href="{{ route('home') }}#faq" class="text-navy-200 hover:text-white">Terms and Conditions</a></li>
                            <li><a href="{{ route('home') }}#faq" class="text-navy-200 hover:text-white">Cookie Policy</a></li>
                            <li><a href="{{ route('home') }}#faq" class="text-navy-200 hover:text-white">Legal Disclaimer</a></li>
                            <li><a href="{{ route('home') }}#faq" class="text-navy-200 hover:text-white">Data Protection</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="t-eyebrow !text-gold-300">Portals</h4>
                        <ul class="mt-4 space-y-2.5 text-sm">
                            <li><a href="{{ route('client.dashboard') }}" class="text-navy-200 hover:text-white">Client portal</a></li>
                            <li><a href="{{ route('lawyer.dashboard') }}" class="text-navy-200 hover:text-white">Lawyer workspace</a></li>
                            <li><a href="{{ route('admin.dashboard') }}" class="text-navy-200 hover:text-white">Admin console</a></li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-white/10">
                    <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-3 px-5 py-5 text-xs text-navy-300">
                        <span>&copy; {{ date('Y') }} LawyerCare. AI responses are legal information, not legal advice. <a href="{{ route('home') }}#faq" class="underline">Disclaimer</a></span>
                        <span class="flex flex-wrap gap-5">
                            <span class="inline-flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path><rect x="2" y="4" width="20" height="16" rx="2"></rect></svg>
                                help@lawyercare.id
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"></path></svg>
                                +62 21 5000 1234
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                Jakarta, Indonesia
                            </span>
                        </span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>