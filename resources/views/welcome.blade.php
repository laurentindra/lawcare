@extends('layouts.app')

@section('title', 'LawyerCare — Legal Help, Made Simple and Accessible')

@section('content')
<div>
    <!-- 1. Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-b from-azure-50 to-white">
        <div class="mx-auto grid max-w-[1200px] items-center gap-12 px-5 pb-16 pt-14 lg:grid-cols-[1.05fr_1fr] lg:pt-20">
            <div class="anim-up">
                <span class="inline-flex items-center gap-2 rounded-full border border-gold-300 bg-gold-50 px-3.5 py-1.5 text-xs font-bold text-gold-600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"></path><path d="M20 2v4"></path><path d="M22 4h-4"></path><circle cx="4" cy="20" r="2"></circle></svg>
                    AI assistance plus verified lawyers
                </span>
                <h1 class="t-display mt-5">Legal Help, Made <span class="text-gold-500">Simple</span> and Accessible.</h1>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-mute">
                    LawyerCare connects you with AI legal assistance to understand your situation, then with professional, bar-verified lawyers to resolve it, all in one connected platform.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'lawyer' ? route('lawyer.dashboard') : route('client.dashboard')) }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-navy-900 text-white hover:bg-navy-700 shadow-sm h-12 px-6 text-[15px] gap-2">
                            Open My Workspace
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-navy-900 text-white hover:bg-navy-700 shadow-sm h-12 px-6 text-[15px] gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 8V4H8"></path><rect width="16" height="12" x="4" y="8" rx="2"></rect><path d="M2 14h2"></path><path d="M20 14h2"></path><path d="M15 13v2"></path><path d="M9 13v2"></path></svg>
                            Start with AI Assistant
                        </a>
                        <a href="#lawyers" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-12 px-6 text-[15px] gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 21-4.34-4.34"></path><circle cx="11" cy="11" r="8"></circle></svg>
                            Find a Lawyer
                        </a>
                    @endauth
                </div>

                <div class="mt-9 flex flex-wrap items-center gap-x-8 gap-y-3 text-sm text-mute">
                    <span class="inline-flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-600" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg>
                        1,200+ verified lawyers
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-600" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg>
                        Average 4.8 rating
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-600" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg>
                        Encrypted and private
                    </span>
                </div>
            </div>

            <div class="relative anim-up" style="animation-delay: 0.1s;">
                <img alt="Illustration of scales of justice, a verified document, a shield and an AI chat bubble" class="aspect-[5/4] w-full rounded-[2rem] border border-line object-cover shadow-pop" src="{{ asset('assets/hero-illustration.png') }}">
                <div class="rounded-2xl border border-line bg-white shadow-card p-5 absolute -bottom-6 -left-4 hidden !p-4 sm:block md:-left-8">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-green-50 text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg>
                        </span>
                        <div>
                            <p class="text-sm font-bold">Verified lawyers only</p>
                            <p class="text-xs text-mute">Credentials checked manually</p>
                        </div>
                    </div>
                </div>
                <div class="rounded-2xl border border-line bg-white shadow-card p-5 absolute -right-2 top-6 hidden !p-3.5 sm:block md:-right-6">
                    <div class="flex items-center gap-3">
                        <span class="grid shrink-0 place-items-center rounded-full font-bold bg-navy-800 text-white" style="width: 38px; height: 38px; font-size: 13.68px;">MW</span>
                        <div>
                            <p class="text-[13px] font-bold">Maria accepted</p>
                            <p class="text-xs text-mute">Video call today, 3:30 PM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Quick Access Section -->
    <section id="quick-access" class="mx-auto max-w-[1200px] px-5 py-16">
        <div class="mb-8 text-center">
            <p class="t-eyebrow text-gold-600">Quick access</p>
            <h2 class="t-section mt-3">Everything you need, one click away</h2>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <a href="{{ route('ai.index') }}" class="group flex items-center gap-4 rounded-2xl border border-line bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:border-navy-300">
                <span class="grid h-13 w-13 shrink-0 place-items-center rounded-2xl bg-navy-900 p-3.5 text-gold-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8"></path><rect width="16" height="12" x="4" y="8" rx="2"></rect><path d="M2 14h2"></path><path d="M20 14h2"></path><path d="M15 13v2"></path><path d="M9 13v2"></path></svg>
                </span>
                <span class="flex-1">
                    <span class="block font-bold">AI Legal Assistant</span>
                    <span class="text-[13px] text-mute">Plain-language answers and a case summary</span>
                </span>
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-mute transition group-hover:translate-x-1 group-hover:text-navy-800"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
            </a>

           <a href="{{ route('lawyers.index') }}" class="group flex items-center gap-4 rounded-2xl border border-line bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:border-navy-300">
    <span class="grid h-13 w-13 shrink-0 place-items-center rounded-2xl bg-navy-900 p-3.5 text-gold-300">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 21-4.34-4.34"></path><circle cx="11" cy="11" r="8"></circle></svg>
    </span>
    <span class="flex-1">
        <span class="block font-bold">Find a Lawyer</span>
        <span class="text-[13px] text-mute">Compare verified lawyers by specialty</span>
    </span>
    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-mute transition group-hover:translate-x-1 group-hover:text-navy-800"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
</a>

            <a href="{{ route('legal-check') }}" class="group flex items-center gap-4 rounded-2xl border border-line bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:border-navy-300">
                <span class="grid h-13 w-13 shrink-0 place-items-center rounded-2xl bg-navy-900 p-3.5 text-gold-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"></path><path d="M14 2v5a1 1 0 0 0 1 1h5"></path><circle cx="11.5" cy="14.5" r="2.5"></circle><path d="M13.3 16.3 15 18"></path></svg>
                </span>
                <span class="flex-1">
                    <span class="block font-bold">Legal Document Review</span>
                    <span class="text-[13px] text-mute">Spot risky clauses before you sign</span>
                </span>
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-mute transition group-hover:translate-x-1 group-hover:text-navy-800"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
            </a>

            <a href="{{ route('legal-check') }}" class="group flex items-center gap-4 rounded-2xl border border-line bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:border-navy-300">
                <span class="grid h-13 w-13 shrink-0 place-items-center rounded-2xl bg-navy-900 p-3.5 text-gold-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"></path><path d="m16 9-5.5 5.5L8 12"></path></svg>
                </span>
                <span class="flex-1">
                    <span class="block font-bold">Legal Verification</span>
                    <span class="text-[13px] text-mute">Verify claims and lawyer licences</span>
                </span>
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-mute transition group-hover:translate-x-1 group-hover:text-navy-800"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
            </a>

            <a href="{{ route('legal-library') }}" class="group flex items-center gap-4 rounded-2xl border border-line bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:border-navy-300">
                <span class="grid h-13 w-13 shrink-0 place-items-center rounded-2xl bg-navy-900 p-3.5 text-gold-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m16 6 4 14"></path><path d="M12 6v14"></path><path d="M8 8v12"></path><path d="M4 4v16"></path></svg>
                </span>
                <span class="flex-1">
                    <span class="block font-bold">Legal Library</span>
                    <span class="text-[13px] text-mute">Official laws with simple summaries</span>
                </span>
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-mute transition group-hover:translate-x-1 group-hover:text-navy-800"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
            </a>

            <a href="{{ route('legal-news') }}" class="group flex items-center gap-4 rounded-2xl border border-line bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:border-navy-300">
                <span class="grid h-13 w-13 shrink-0 place-items-center rounded-2xl bg-navy-900 p-3.5 text-gold-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18h-5"></path><path d="M18 14h-8"></path><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-4 0v-9a2 2 0 0 1 2-2h2"></path><rect width="8" height="4" x="10" y="6" rx="1"></rect></svg>
                </span>
                <span class="flex-1">
                    <span class="block font-bold">Latest Legal News</span>
                    <span class="text-[13px] text-mute">Changes in the law that affect you</span>
                </span>
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-mute transition group-hover:translate-x-1 group-hover:text-navy-800"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
            </a>
        </div>
    </section>

    <!-- 3. Featured Lawyers Section (Database) -->
    <section id="lawyers" class="bg-paper py-20">
        <div class="mx-auto max-w-[1200px] px-5">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="t-eyebrow text-gold-600">Featured lawyers</p>
                    <h2 class="t-section mt-3">Verified professionals clients trust</h2>
                </div>
                <a href="{{ route('register') }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition text-navy-800 hover:bg-navy-50 h-10 px-4 text-sm gap-2">
                    View all lawyers
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                </a>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($featuredLawyers as $lawyer)
                    <div class="rounded-2xl border border-line bg-white shadow-card group overflow-hidden transition hover:-translate-y-0.5 hover:border-navy-200">
                        <div class="relative">
                            @if ($lawyer->avatar)
                                <img alt="Portrait of {{ $lawyer->user->name }}" loading="lazy" class="object-cover aspect-[4/3] w-full" src="{{ asset($lawyer->avatar) }}">
                            @else
                                <div class="grid place-items-center bg-gradient-to-br from-navy-800 to-navy-600 aspect-[4/3] w-full">
                                    <span class="grid shrink-0 place-items-center rounded-full font-bold bg-azure-300 text-navy-900" style="width: 84px; height: 84px; font-size: 30.24px;">
                                        {{ $lawyer->initials }}
                                    </span>
                                </div>
                            @endif
                            <span class="absolute left-3 top-3">
                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-green-50 text-green-700">Verified</span>
                            </span>
                            <span class="absolute bottom-3 right-3 rounded-full bg-white/95 px-2.5 py-1 text-xs font-bold shadow-card">
                                ★ {{ number_format($lawyer->rating, 1) }}
                            </span>
                        </div>
                        <div class="p-5">
                            <h3 class="text-[16px] font-bold">{{ $lawyer->user->name }}</h3>
                            <p class="mt-0.5 text-[13px] text-mute">{{ $lawyer->specialty }}</p>
                            <dl class="mt-4 grid grid-cols-2 gap-y-3 text-[13px]">
                                <div><dt class="text-mute">Experience</dt><dd class="font-bold">{{ $lawyer->experience_years }} years</dd></div>
                                <div><dt class="text-mute">Fee</dt><dd class="font-bold">Rp {{ number_format($lawyer->fee, 0, ',', '.') }} / 30 min</dd></div>
                                <div class="col-span-2">
                                    <dt class="text-mute">Availability</dt>
                                    <dd class="flex items-center gap-1.5 font-bold text-green-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>{{ $lawyer->next_available ?? 'Available' }}
                                    </dd>
                                </div>
                            </dl>
                            <a href="{{ route('register') }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-8 px-3 text-[13px] gap-1.5 mt-5 w-full">View Profile</a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-line bg-white p-10 text-center text-sm text-mute">
                        No verified lawyers listed yet.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4. How It Works Section -->
    <section id="how-it-works" class="mx-auto max-w-[1200px] px-5 py-20">
        <div class="mx-auto max-w-2xl text-center">
            <p class="t-eyebrow text-gold-600">How it works</p>
            <h2 class="t-section mt-3">One connected journey, from question to resolution</h2>
        </div>

        <ol class="relative mt-12 grid gap-5 md:grid-cols-5">
            <span class="absolute left-[10%] right-[10%] top-7 hidden h-px bg-gradient-to-r from-transparent via-navy-200 to-transparent md:block" aria-hidden="true"></span>
            <li class="relative text-center">
                <span class="relative z-10 mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-navy-900 text-gold-300 shadow-card">
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="M12 11h4"></path><path d="M12 16h4"></path><path d="M8 11h.01"></path><path d="M8 16h.01"></path></svg>
                </span>
                <span class="mt-3 block text-xs font-bold text-gold-600">STEP 1</span>
                <h3 class="mt-1 text-[15px] font-bold leading-snug">Describe Your Legal Problem</h3>
                <p class="mt-1.5 text-[13px] leading-relaxed text-mute">Tell us what happened in your own words.</p>
            </li>
            <li class="relative text-center">
                <span class="relative z-10 mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-navy-900 text-gold-300 shadow-card">
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8"></path><rect width="16" height="12" x="4" y="8" rx="2"></rect><path d="M2 14h2"></path><path d="M20 14h2"></path><path d="M15 13v2"></path><path d="M9 13v2"></path></svg>
                </span>
                <span class="mt-3 block text-xs font-bold text-gold-600">STEP 2</span>
                <h3 class="mt-1 text-[15px] font-bold leading-snug">Get AI Legal Assistance</h3>
                <p class="mt-1.5 text-[13px] leading-relaxed text-mute">Receive preliminary information and a structured case summary.</p>
            </li>
            <li class="relative text-center">
                <span class="relative z-10 mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-navy-900 text-gold-300 shadow-card">
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><path d="M16 3.128a4 4 0 0 1 0 7.744"></path><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><circle cx="9" cy="7" r="4"></circle></svg>
                </span>
                <span class="mt-3 block text-xs font-bold text-gold-600">STEP 3</span>
                <h3 class="mt-1 text-[15px] font-bold leading-snug">Find the Right Lawyer</h3>
                <p class="mt-1.5 text-[13px] leading-relaxed text-mute">Get recommendations or search independently.</p>
            </li>
            <li class="relative text-center">
                <span class="relative z-10 mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-navy-900 text-gold-300 shadow-card">
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 10a2 2 0 0 1-2 2H6.828a2 2 0 0 0-1.414.586l-2.202 2.202A.71.71 0 0 1 2 14.286V4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path><path d="M20 9a2 2 0 0 1 2 2v10.286a.71.71 0 0 1-1.212.502l-2.202-2.202A2 2 0 0 0 17.172 19H10a2 2 0 0 1-2-2v-1"></path></svg>
                </span>
                <span class="mt-3 block text-xs font-bold text-gold-600">STEP 4</span>
                <h3 class="mt-1 text-[15px] font-bold leading-snug">Receive Professional Consultation</h3>
                <p class="mt-1.5 text-[13px] leading-relaxed text-mute">Chat, video or meet in person.</p>
            </li>
            <li class="relative text-center">
                <span class="relative z-10 mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-navy-900 text-gold-300 shadow-card">
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v3"></path><path d="M16 2v3"></path><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18"></path><path d="m9 15 2 2 4-4"></path></svg>
                </span>
                <span class="mt-3 block text-xs font-bold text-gold-600">STEP 5</span>
                <h3 class="mt-1 text-[15px] font-bold leading-snug">Manage Your Legal Journey</h3>
                <p class="mt-1.5 text-[13px] leading-relaxed text-mute">Track cases, documents and payments.</p>
            </li>
        </ol>

        <div class="mt-10 text-center">
            <a href="{{ route('register') }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-10 px-4 text-sm gap-2">
                See the full journey
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
            </a>
        </div>
    </section>

    <!-- 5. Popular Legal Categories (Dark Section) -->
    <section class="bg-navy-950 py-20">
        <div class="mx-auto max-w-[1200px] px-5">
            <div class="mb-10 text-center">
                <p class="t-eyebrow !text-gold-300">Popular legal categories</p>
                <h2 class="t-section mt-3 !text-white">Find help for any legal need</h2>
            </div>

            <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                <a href="{{ route('register') }}" class="group rounded-2xl bg-white/5 p-5 ring-1 ring-white/10 transition hover:bg-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-300"><path d="M19.414 14.414C21 12.828 22 11.5 22 9.5a5.5 5.5 0 0 0-9.591-3.676.6.6 0 0 1-.818.001A5.5 5.5 0 0 0 2 9.5c0 2.3 1.5 4 3 5.5l5.535 5.362a2 2 0 0 0 2.879.052 2.12 2.12 0 0 0-.004-3 2.124 2.124 0 1 0 3-3 2.124 2.124 0 0 0 3.004 0 2 2 0 0 0 0-2.828l-1.881-1.882a2.41 2.41 0 0 0-3.409 0l-1.71 1.71a2 2 0 0 1-2.828 0 2 2 0 0 1 0-2.828l2.823-2.762"></path></svg>
                    <p class="mt-4 font-bold text-white">Family Law</p>
                    <p class="mt-0.5 text-xs text-navy-300">190+ lawyers</p>
                </a>

                <a href="{{ route('register') }}" class="group rounded-2xl bg-white/5 p-5 ring-1 ring-white/10 transition hover:bg-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-300"><path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path><rect width="20" height="14" x="2" y="6" rx="2"></rect></svg>
                    <p class="mt-4 font-bold text-white">Employment</p>
                    <p class="mt-0.5 text-xs text-navy-300">190+ lawyers</p>
                </a>

                <a href="{{ route('register') }}" class="group rounded-2xl bg-white/5 p-5 ring-1 ring-white/10 transition hover:bg-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-300"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"></path><path d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
                    <p class="mt-4 font-bold text-white">Property</p>
                    <p class="mt-0.5 text-xs text-navy-300">340+ lawyers</p>
                </a>

                <a href="{{ route('register') }}" class="group rounded-2xl bg-white/5 p-5 ring-1 ring-white/10 transition hover:bg-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-300"><path d="M10 12h4"></path><path d="M10 8h4"></path><path d="M14 21v-3a2 2 0 0 0-4 0v3"></path><path d="M6 10H4a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2"></path><path d="M6 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16"></path></svg>
                    <p class="mt-4 font-bold text-white">Business &amp; Contracts</p>
                    <p class="mt-0.5 text-xs text-navy-300">490+ lawyers</p>
                </a>

                <a href="{{ route('register') }}" class="group rounded-2xl bg-white/5 p-5 ring-1 ring-white/10 transition hover:bg-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-300"><path d="m14 13-8.381 8.38a1 1 0 0 1-3.001-3l8.384-8.381"></path><path d="m16 16 6-6"></path><path d="m21.5 10.5-8-8"></path><path d="m8 8 6-6"></path><path d="m8.5 7.5 8 8"></path></svg>
                    <p class="mt-4 font-bold text-white">Criminal Defense</p>
                    <p class="mt-0.5 text-xs text-navy-300">190+ lawyers</p>
                </a>

                <a href="{{ route('register') }}" class="group rounded-2xl bg-white/5 p-5 ring-1 ring-white/10 transition hover:bg-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-300"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"></path></svg>
                    <p class="mt-4 font-bold text-white">Immigration</p>
                    <p class="mt-0.5 text-xs text-navy-300">190+ lawyers</p>
                </a>

                <a href="{{ route('register') }}" class="group rounded-2xl bg-white/5 p-5 ring-1 ring-white/10 transition hover:bg-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-300"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
                    <p class="mt-4 font-bold text-white">Consumer Rights</p>
                    <p class="mt-0.5 text-xs text-navy-300">340+ lawyers</p>
                </a>

                <a href="{{ route('register') }}" class="group rounded-2xl bg-white/5 p-5 ring-1 ring-white/10 transition hover:bg-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-300"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"></path><path d="M9 18h6"></path><path d="M10 22h4"></path></svg>
                    <p class="mt-4 font-bold text-white">Intellectual Property</p>
                    <p class="mt-0.5 text-xs text-navy-300">340+ lawyers</p>
                </a>
            </div>
        </div>
    </section>

    <!-- 6. Legal Library & Legal News (Database) -->
    <section id="library-news" class="mx-auto grid max-w-[1200px] gap-12 px-5 py-20 lg:grid-cols-2">
        <!-- Legal Library -->
        <div>
            <div class="mb-6 flex items-end justify-between">
                <div>
                    <p class="t-eyebrow text-gold-600">Legal Library</p>
                    <h2 class="mt-2 text-2xl font-bold">Popular legal regulations</h2>
                </div>
                <a href="{{ route('register') }}" class="text-sm font-semibold text-navy-700 hover:underline">View all</a>
            </div>

            <ul class="space-y-3">
                @forelse ($regulations as $reg)
                    @php
                        $statusBadge = match($reg->status_label) {
                            'Berlaku' => 'bg-green-50 text-green-700',
                            'Dicabut' => 'bg-red-50 text-red-700',
                            default   => 'bg-orange-50 text-orange-700',
                        };
                    @endphp
                    <li>
                        <a href="{{ route('register') }}" class="flex items-center gap-4 rounded-2xl border border-line bg-white p-4 shadow-card transition hover:border-navy-300">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-navy-50 text-navy-700">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v16"></path><path d="M20.001 19A2 2 0 0022 17V5a2 2 0 00-1.999-2L16 3.002A5 5 0 0012 5a5 5 0 00-4-2H4a2 2 0 00-2 2v12a2 2 0 001.999 2H8a5 5 0 014 2 5 5 0 014-2z"></path></svg>
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-xs font-semibold text-gold-600">{{ $reg->regulation_number }} ({{ $reg->year }})</span>
                                <span class="block truncate font-bold">{{ $reg->title }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $statusBadge }}">
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ $reg->status_label }}
                            </span>
                        </a>
                    </li>
                @empty
                    <li class="rounded-2xl border border-dashed border-line bg-white p-8 text-center text-sm text-mute">
                        No regulations published yet.
                    </li>
                @endforelse
            </ul>
        </div>

        <!-- Legal News -->
        <div>
            <div class="mb-6 flex items-end justify-between">
                <div>
                    <p class="t-eyebrow text-gold-600">Legal News</p>
                    <h2 class="mt-2 text-2xl font-bold">Latest legal news</h2>
                </div>
                <a href="{{ route('register') }}" class="text-sm font-semibold text-navy-700 hover:underline">View all</a>
            </div>

            <ul class="space-y-3">
                @forelse ($latestNews as $news)
                    @php
                        $newsDate = $news->published_at ?? $news->published_date ?? $news->created_at;
                    @endphp
                    <li>
                        <a href="{{ route('register') }}" class="block rounded-2xl border border-line bg-white p-4 shadow-card transition hover:border-navy-300">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-gold-100 text-gold-600">{{ $news->category ?? 'Legal News' }}</span>
                                @if ($newsDate)
                                    <span class="text-xs text-mute">{{ \Illuminate\Support\Carbon::parse($newsDate)->format('d M Y') }}</span>
                                @endif
                            </div>
                            <p class="mt-2 font-bold leading-snug">{{ $news->title }}</p>
                        </a>
                    </li>
                @empty
                    <li class="rounded-2xl border border-dashed border-line bg-white p-8 text-center text-sm text-mute">
                        No legal news published yet.
                    </li>
                @endforelse
            </ul>
        </div>
    </section>

    <!-- 7. Featured Legal Guides (Database) -->
    <section id="guides" class="bg-paper py-20">
        <div class="mx-auto max-w-[1200px] px-5">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="t-eyebrow text-gold-600">Featured legal guides</p>
                    <h2 class="t-section mt-3">Practical guides in plain language</h2>
                </div>
                <a href="{{ route('register') }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition text-navy-800 hover:bg-navy-50 h-10 px-4 text-sm gap-2">
                    Browse all guides
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                </a>
            </div>

            <div class="grid gap-5 md:grid-cols-3">
                @forelse ($guides as $guide)
                    <a href="{{ route('register') }}" class="group overflow-hidden rounded-2xl border border-line bg-white shadow-card transition hover:-translate-y-0.5">
                        <div class="flex h-32 items-end justify-between bg-gradient-to-br p-5 {{ $guide->gradient }}">
                            <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-gold-100 text-gold-600">{{ $guide->category }}</span>
                            <span class="text-white/30">
                                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="m16.24 7.76-1.804 5.411a2 2 0 0 1-1.265 1.265L7.76 16.24l1.804-5.411a2 2 0 0 1 1.265-1.265z"></path></svg>
                            </span>
                        </div>
                        <div class="p-5">
                            <h3 class="font-bold leading-snug group-hover:underline">{{ $guide->title }}</h3>
                            <p class="mt-3 flex items-center gap-1.5 text-xs text-mute">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M12 6v6l4 2"></path></svg>
                                {{ $guide->read_time_minutes }} min read &middot; {{ $guide->steps_count }} steps
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-line bg-white p-10 text-center text-sm text-mute">
                        No legal guides available yet.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 8. Testimonials Section (Database) -->
    <section class="mx-auto max-w-[1200px] px-5 py-20">
        <div class="mx-auto mb-10 max-w-2xl text-center">
            <p class="t-eyebrow text-gold-600">Testimonials</p>
            <h2 class="t-section mt-3">Trusted by clients and lawyers</h2>
        </div>

        <div class="grid gap-5 md:grid-cols-3">
            @forelse ($testimonials as $item)
                <div class="rounded-2xl border border-line bg-white shadow-card p-5 flex flex-col !p-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-400"><path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path><path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path></svg>
                    <p class="mt-3 flex-1 text-[15px] leading-relaxed">{{ $item->quote }}</p>
                    <div class="mt-5 flex items-center gap-3 border-t border-line pt-4">
                        <span class="grid shrink-0 place-items-center rounded-full font-bold {{ $item->avatar_bg }} text-white" style="width: 40px; height: 40px; font-size: 14.4px;">
                            {{ $item->initials }}
                        </span>
                        <div class="flex-1">
                            <p class="text-sm font-bold">{{ $item->author_name }}</p>
                            <p class="text-xs text-mute">{{ $item->author_role }}</p>
                        </div>
                        <span class="text-xs font-bold text-gold-500">{{ str_repeat('★', $item->rating) }}</span>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-line bg-white p-10 text-center text-sm text-mute">
                    No client testimonials yet.
                </div>
            @endforelse
        </div>
    </section>

    <!-- 9. FAQ Section -->
    <section id="faq" class="bg-paper py-20">
        <div class="mx-auto grid max-w-[1200px] gap-10 px-5 lg:grid-cols-[1fr_1.6fr]">
            <div>
                <p class="t-eyebrow text-gold-600">FAQ</p>
                <h2 class="t-section mt-3">Questions people ask first</h2>
                <p class="mt-4 text-mute">Can't find what you are looking for? Visit the Help Center or talk to our team.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-10 px-4 text-sm gap-2">Help Center</a>
                    <a href="{{ route('register') }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition text-navy-800 hover:bg-navy-50 h-10 px-4 text-sm gap-2">Contact us</a>
                </div>
            </div>

            <ul class="divide-y divide-line rounded-2xl border border-line bg-white shadow-card" id="faq-accordion">
                <li>
                    <button type="button" onclick="toggleFaq(this)" aria-expanded="true" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-navy-900 hover:bg-navy-50/50">
                        Is the AI Assistant legal advice?
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="faq-chevron shrink-0 text-mute transition rotate-180"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                    <div class="faq-body px-5 pb-5 text-sm leading-relaxed text-mute">
                        No. The AI Assistant provides general legal information with cited sources. It helps you understand your situation and prepare a case summary. For advice about your specific circumstances, speak with a lawyer.
                    </div>
                </li>

                <li>
                    <button type="button" onclick="toggleFaq(this)" aria-expanded="false" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-navy-900 hover:bg-navy-50/50">
                        How are lawyers verified?
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="faq-chevron shrink-0 text-mute transition"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                    <div class="faq-body hidden px-5 pb-5 text-sm leading-relaxed text-mute">
                        Every lawyer submits their bar association credentials (PERADI / KAI), oath certificate, and government ID. Our administrative team manually verifies these records before activating their public profile.
                    </div>
                </li>

                <li>
                    <button type="button" onclick="toggleFaq(this)" aria-expanded="false" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-navy-900 hover:bg-navy-50/50">
                        Who can see my AI Case Summary?
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="faq-chevron shrink-0 text-mute transition"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                    <div class="faq-body hidden px-5 pb-5 text-sm leading-relaxed text-mute">
                        Only you can view your AI Case Summary by default. It is shared with a lawyer strictly after you grant explicit consent during booking or consultation.
                    </div>
                </li>

                <li>
                    <button type="button" onclick="toggleFaq(this)" aria-expanded="false" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-navy-900 hover:bg-navy-50/50">
                        Can I reschedule or cancel?
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="faq-chevron shrink-0 text-mute transition"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                    <div class="faq-body hidden px-5 pb-5 text-sm leading-relaxed text-mute">
                        Yes. You can reschedule or cancel an upcoming session from your Client Dashboard up to 12 hours before the scheduled consultation time.
                    </div>
                </li>

                <li>
                    <button type="button" onclick="toggleFaq(this)" aria-expanded="false" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-navy-900 hover:bg-navy-50/50">
                        How do refunds work?
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="faq-chevron shrink-0 text-mute transition"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                    <div class="faq-body hidden px-5 pb-5 text-sm leading-relaxed text-mute">
                        Cancellations made within the eligible window or sessions declined by a lawyer are refunded automatically to your original payment method within 3–5 business days.
                    </div>
                </li>
            </ul>
        </div>
    </section>

    <!-- 10. Bottom CTA Banner -->
    <section class="px-5 py-20">
        <div class="mx-auto grid max-w-[1200px] gap-10 rounded-[2rem] bg-navy-900 p-10 text-white md:p-14 lg:grid-cols-[1.2fr_1fr] lg:items-center">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-300"><path d="M12 3v18"></path><path d="m19 8 3 8a5 5 0 0 1-6 0zV7"></path><path d="M3 7h1a17 17 0 0 0 8-2 17 17 0 0 0 8 2h1"></path><path d="m5 8 3 8a5 5 0 0 1-6 0zV7"></path><path d="M7 21h10"></path></svg>
                <h2 class="t-section mt-4 !text-white">Take the first step toward clarity.</h2>
                <p class="mt-3 max-w-lg text-navy-200">Ask your first question for free. No account needed, and nothing is shared without your approval.</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-gold-500 text-white hover:bg-gold-600 shadow-sm h-12 px-6 text-[15px] gap-2">Start with AI Assistant</a>
                    <a href="{{ route('register') }}" class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-white text-navy-900 hover:bg-navy-50 h-12 px-6 text-[15px] gap-2">Create free account</a>
                </div>
            </div>
            <img alt="A lawyer reviewing a document with a client" loading="lazy" class="hidden aspect-[4/3] w-full rounded-3xl object-cover ring-1 ring-white/10 lg:block" src="{{ asset('assets/hero.png') }}">
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
function toggleFaq(btn) {
    const body = btn.nextElementSibling;
    const icon = btn.querySelector('.faq-chevron');
    const isOpen = btn.getAttribute('aria-expanded') === 'true';
    btn.setAttribute('aria-expanded', !isOpen);
    body.classList.toggle('hidden', isOpen);
    icon.classList.toggle('rotate-180', !isOpen);
}
</script>
@endpush