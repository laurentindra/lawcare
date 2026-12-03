@extends('layouts.client')

@section('title', 'Find a Lawyer')
@section('breadcrumb', 'Find a Lawyer')

@section('content')
@php
    $rawLawyers = $lawyers ?? collect();

    $normalizedLawyers = collect($rawLawyers)->map(function ($item) {
        $profile = isset($item->lawyerProfile) ? $item->lawyerProfile : $item;
        $userObj = isset($item->user) ? $item->user : $item;

        $profileId = $profile->id;
        $name      = $userObj->name ?? $profile->name;
        $initials  = collect(explode(' ', trim((string) $name)))
            ->filter()
            ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->take(2)
            ->implode('') ?: 'LC';

        $specialty = $profile->specialty ?? null;
        $title     = $profile->title ?? ($profile->firm_name ?? $specialty);
        $city      = $profile->city ?? ($profile->location ?? null);
        $exp       = $profile->experience_years ?? null;
        $fee       = $profile->consultation_fee ?? ($profile->hourly_rate ?? null);
        $rating    = isset($profile->rating) && (float) $profile->rating > 0 ? number_format((float) $profile->rating, 1) : null;
        $reviews   = $profile->reviews_count ?? 0;
        $bio       = $profile->bio ?? null;
        $barOrg    = $profile->bar_organization ?? null;
        $nia       = $profile->license_number ?? ($profile->nia_number ?? null);
        $avatar    = $profile->avatar ?? ($userObj->avatar ?? null);

        return (object) [
            'id'        => $profileId,
            'name'      => $name,
            'initials'  => $initials,
            'title'     => $title,
            'specialty' => $specialty,
            'city'      => $city,
            'exp'       => $exp,
            'fee'       => $fee,
            'fee_fmt'   => $fee !== null ? 'Rp ' . number_format((int) $fee, 0, ',', '.') : '-',
            'rating'    => $rating,
            'reviews'   => (int) $reviews,
            'bio'       => $bio,
            'bar_org'   => $barOrg,
            'nia'       => $nia,
            'avatar'    => $avatar,
        ];
    });

    $specialties = [
        'All',
        'Family Law',
        'Employment',
        'Property',
        'Business & Contracts',
        'Criminal Defense',
        'Immigration',
        'Consumer Rights',
        'Intellectual Property',
    ];
@endphp

<div class="pb-20">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="t-page">Find a verified lawyer</h1>
        <p class="mt-1 text-sm text-mute">Cari advokat by name, specialization or legal problem. Only advokat approved by LawyerCare carry the Verified badge.</p>
    </div>

    <!-- Search, Sort & Specialty Pills Card -->
    <div class="rounded-2xl border border-line bg-white shadow-card p-5 mb-5 !p-3">
        <div class="flex flex-col gap-3 md:flex-row">
            <div class="relative flex-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true">
                    <path d="m21 21-4.34-4.34"></path>
                    <circle cx="11" cy="11" r="8"></circle>
                </svg>
                <input id="lawyer-search-input"
                       value="{{ $q ?? request('q') }}"
                       oninput="applyLawyerFilters()"
                       placeholder="Name, specialization or problem, e.g. “gaji belum dibayar”"
                       aria-label="Name, specialization or problem"
                       class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-10 pl-10">
            </div>

            <select id="lawyer-sort-select"
                    onchange="applyLawyerFilters()"
                    aria-label="Sort"
                    class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11 appearance-none bg-[url(&quot;data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2716%27 height=%2716%27 fill=%27none%27 stroke=%27%235d6678%27 stroke-width=%272%27%3E%3Cpath d=%27m4 6 4 4 4-4%27/%3E%3C/svg%3E&quot;)] bg-[length:16px] bg-[right_12px_center] bg-no-repeat pr-9 md:w-52">
                <option value="recommended">Recommended</option>
                <option value="rating">Rating</option>
                <option value="price_asc">Price: low to high</option>
                <option value="experience">Experience</option>
                <option value="soonest">Soonest available</option>
            </select>

            <button type="button" onclick="toggleMobileFilterDrawer()"
                    class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-10 px-4 text-sm gap-2 lg:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sliders-horizontal" aria-hidden="true">
                    <path d="M10 5H3"></path><path d="M12 19H3"></path><path d="M14 3v4"></path><path d="M16 17v4"></path><path d="M21 12h-9"></path><path d="M21 19h-5"></path><path d="M21 5h-7"></path><path d="M8 10v4"></path><path d="M8 12H3"></path>
                </svg>
                Filters
            </button>
        </div>

        <!-- Specialty Pills -->
        <div class="mt-3">
            <div id="specialty-pills" class="scroll-thin flex gap-2 overflow-x-auto pb-1">
                @foreach ($specialties as $idx => $specialtyLabel)
                    <button type="button"
                            data-specialty="{{ $specialtyLabel }}"
                            onclick="selectSpecialtyPill(this, '{{ $specialtyLabel }}')"
                            aria-pressed="{{ $idx === 0 ? 'true' : 'false' }}"
                            class="specialty-pill whitespace-nowrap rounded-full border px-3.5 py-1.5 text-[13px] font-semibold transition {{ $idx === 0 ? 'border-navy-900 bg-navy-900 text-white' : 'border-line bg-white text-mute hover:border-navy-300' }}">
                        {{ $specialtyLabel }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Main 2-Column Layout -->
    <div class="grid gap-6 lg:grid-cols-[250px_1fr]">
        <!-- Left Filters Sidebar -->
        <aside id="lawyer-filter-panel" class="hidden lg:block">
            <div class="rounded-2xl border border-line bg-white shadow-card p-5">
                <h3 class="mb-4 font-bold">Filters</h3>
                <div class="space-y-5">
                    <label class="block">
                        <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Consultation type</span>
                        <select id="filter-type" onchange="applyLawyerFilters()"
                                class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11 appearance-none bg-[url(&quot;data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2716%27 height=%2716%27 fill=%27none%27 stroke=%27%235d6678%27 stroke-width=%272%27%3E%3Cpath d=%27m4 6 4 4 4-4%27/%3E%3C/svg%3E&quot;)] bg-[length:16px] bg-[right_12px_center] bg-no-repeat pr-9">
                            <option value="any">Any</option>
                            <option value="online">Online</option>
                            <option value="offline">Offline</option>
                        </select>
                    </label>

                    <label class="block">
                        <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Location</span>
                        <select id="filter-location" onchange="applyLawyerFilters()"
                                class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11 appearance-none bg-[url(&quot;data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2716%27 height=%2716%27 fill=%27none%27 stroke=%27%235d6678%27 stroke-width=%272%27%3E%3Cpath d=%27m4 6 4 4 4-4%27/%3E%3C/svg%3E&quot;)] bg-[length:16px] bg-[right_12px_center] bg-no-repeat pr-9">
                            <option value="any">Any</option>
                            <option value="Jakarta Selatan">Jakarta Selatan</option>
                            <option value="Surabaya">Surabaya</option>
                            <option value="Bandung">Bandung</option>
                            <option value="Jakarta Pusat">Jakarta Pusat</option>
                            <option value="Medan">Medan</option>
                            <option value="Denpasar">Denpasar</option>
                            <option value="Yogyakarta">Yogyakarta</option>
                        </select>
                    </label>

                    <label class="block">
                        <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Minimum experience</span>
                        <select id="filter-exp" onchange="applyLawyerFilters()"
                                class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11 appearance-none bg-[url(&quot;data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2716%27 height=%2716%27 fill=%27none%27 stroke=%27%235d6678%27 stroke-width=%272%27%3E%3Cpath d=%27m4 6 4 4 4-4%27/%3E%3C/svg%3E&quot;)] bg-[length:16px] bg-[right_12px_center] bg-no-repeat pr-9">
                            <option value="0">Any</option>
                            <option value="5">5+ years</option>
                            <option value="10">10+ years</option>
                            <option value="15">15+ years</option>
                        </select>
                    </label>

                    <label class="block">
                        <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Minimum rating</span>
                        <select id="filter-rating" onchange="applyLawyerFilters()"
                                class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11 appearance-none bg-[url(&quot;data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2716%27 height=%2716%27 fill=%27none%27 stroke=%27%235d6678%27 stroke-width=%272%27%3E%3Cpath d=%27m4 6 4 4 4-4%27/%3E%3C/svg%3E&quot;)] bg-[length:16px] bg-[right_12px_center] bg-no-repeat pr-9">
                            <option value="0">Any</option>
                            <option value="4.5">4.5 and up</option>
                            <option value="4.7">4.7 and up</option>
                            <option value="4.8">4.8 and up</option>
                        </select>
                    </label>

                    <label class="block">
                        <span id="filter-fee-label" class="mb-1.5 block text-[13px] font-semibold text-navy-900">Max chat fee: Rp 1.000.000</span>
                        <input id="filter-fee" min="100000" max="1000000" step="25000" value="1000000"
                               oninput="updateFeeLabel(this.value); applyLawyerFilters();"
                               class="w-full accent-navy-800" type="range">
                    </label>

                    <label class="block">
                        <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Availability</span>
                        <select id="filter-avail" onchange="applyLawyerFilters()"
                                class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-11 appearance-none bg-[url(&quot;data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2716%27 height=%2716%27 fill=%27none%27 stroke=%27%235d6678%27 stroke-width=%272%27%3E%3Cpath d=%27m4 6 4 4 4-4%27/%3E%3C/svg%3E&quot;)] bg-[length:16px] bg-[right_12px_center] bg-no-repeat pr-9">
                            <option value="any">Any</option>
                            <option value="today">Today</option>
                            <option value="tomorrow">Tomorrow</option>
                            <option value="week">This week</option>
                        </select>
                    </label>

                    <button type="button" onclick="resetLawyerFilters()"
                            class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition text-navy-800 hover:bg-navy-50 h-8 px-3 text-[13px] gap-1.5">
                        Reset filters
                    </button>
                </div>
            </div>
        </aside>

        <!-- Right Lawyers Grid -->
        <div>
            <p class="mb-3 text-sm text-mute">
                <b id="lawyer-count-number" class="text-navy-900">{{ $normalizedLawyers->count() }}</b> lawyers found
            </p>

            @if ($normalizedLawyers->isNotEmpty())
                <div id="lawyers-grid" class="grid gap-4 md:grid-cols-2">
                    @foreach ($normalizedLawyers as $lawyer)
                        <div class="lawyer-card rounded-2xl border border-line bg-white shadow-card p-5 group flex flex-col transition hover:-translate-y-0.5 hover:border-navy-200"
                             data-id="{{ $lawyer->id }}"
                             data-name="{{ strtolower((string) $lawyer->name) }}"
                             data-specialty="{{ strtolower((string) $lawyer->specialty) }}"
                             data-title="{{ strtolower((string) $lawyer->title) }}"
                             data-city="{{ strtolower((string) $lawyer->city) }}"
                             data-exp="{{ (int) ($lawyer->exp ?? 0) }}"
                             data-fee="{{ (int) ($lawyer->fee ?? 0) }}"
                             data-rating="{{ (float) ($lawyer->rating ?? 0) }}">

                            <div class="flex items-start gap-4">
                                @if ($lawyer->avatar)
                                    <img alt="Portrait of {{ $lawyer->name }}" loading="lazy" class="object-cover h-16 w-16 shrink-0 rounded-2xl" src="{{ asset($lawyer->avatar) }}">
                                @else
                                    <div class="grid h-16 w-16 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-navy-900 to-navy-700 text-lg font-extrabold text-gold-300">
                                        {{ $lawyer->initials }}
                                    </div>
                                @endif

                                <div class="min-w-0 flex-1">
                                    <button type="button"
                                            onclick='openLawyerProfileModal(@json($lawyer))'
                                            class="block truncate text-left text-[16px] font-bold text-navy-900 hover:underline">
                                        {{ $lawyer->name }}
                                    </button>
                                    @if ($lawyer->title)
                                        <p class="truncate text-[13px] text-mute">{{ $lawyer->title }}</p>
                                    @endif
                                    <div class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px]">
                                        @if ($lawyer->rating)
                                            <span class="inline-flex items-center gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-star fill-gold-400 text-gold-400" aria-hidden="true">
                                                    <path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path>
                                                </svg>
                                                <b>{{ $lawyer->rating }}</b>
                                                <span class="text-mute">({{ $lawyer->reviews }})</span>
                                            </span>
                                        @endif

                                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-green-50 text-green-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-check" aria-hidden="true">
                                                <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                                                <path d="m9 12 2 2 4-4"></path>
                                            </svg>
                                            Verified
                                        </span>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('client.saved.toggle') }}">
                                    @csrf
                                    <input type="hidden" name="type" value="Advocate">
                                    <input type="hidden" name="title" value="{{ $lawyer->name }}">
                                    <button type="submit" aria-label="Save advocate" class="grid h-9 w-9 place-items-center rounded-lg text-mute hover:bg-navy-50">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart" aria-hidden="true">
                                            <path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>

                            @if ($lawyer->specialty || $lawyer->bar_org)
                                <div class="mt-4 flex flex-wrap gap-1.5">
                                    @if ($lawyer->specialty)
                                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-azure-100 text-navy-700">{{ $lawyer->specialty }}</span>
                                    @endif
                                    @if ($lawyer->bar_org)
                                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-azure-100 text-navy-700">{{ $lawyer->bar_org }}</span>
                                    @endif
                                </div>
                            @endif

                            <dl class="mt-4 grid grid-cols-3 gap-2 border-y border-line py-3 text-[13px]">
                                <div>
                                    <dt class="text-mute">Experience</dt>
                                    <dd class="font-bold">{{ $lawyer->exp !== null ? $lawyer->exp . ' yrs' : '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-mute">Location</dt>
                                    <dd class="truncate font-bold">{{ $lawyer->city ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-mute">Chat from</dt>
                                    <dd class="font-bold">{{ $lawyer->fee_fmt }}</dd>
                                </div>
                            </dl>

                            <div class="mt-4 grid grid-cols-2 gap-2">
                                <button type="button"
                                        onclick='openLawyerProfileModal(@json($lawyer))'
                                        class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-8 px-3 text-[13px] gap-1.5">
                                    View profile
                                </button>
                                <button type="button"
                                        onclick='openBookingModal(@json($lawyer))'
                                        class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-navy-900 text-white hover:bg-navy-700 shadow-sm h-8 px-3 text-[13px] gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square" aria-hidden="true">
                                        <path d="M22 17a2 2 0 0 1-2 2H6.828a2 2 0 0 0-1.414.586l-2.202 2.202A.71.71 0 0 1 2 21.286V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2z"></path>
                                    </svg>
                                    Consult
                                </button>
                            </div>

                            <label class="mt-3 flex cursor-pointer items-center gap-2 text-xs font-semibold text-mute">
                                <input class="compare-checkbox accent-navy-800"
                                       type="checkbox"
                                       onchange='toggleCompareLawyer(@json($lawyer), this.checked)'>
                                Add to comparison
                            </label>
                        </div>
                    @endforeach
                </div>

                <div id="lawyers-empty-filter" class="hidden rounded-2xl border border-dashed border-line bg-white p-10 text-center">
                    <p class="text-base font-bold text-navy-900">No verified lawyers match your filter</p>
                    <p class="mt-1 text-xs text-mute">Try clearing your search keyword or resetting the sidebar filters.</p>
                    <button type="button" onclick="resetLawyerFilters()" class="mt-4 inline-flex h-9 items-center justify-center rounded-xl bg-navy-900 px-4 text-xs font-semibold text-white hover:bg-navy-700">
                        Reset filters
                    </button>
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-line bg-white p-10 text-center">
                    <p class="text-base font-bold text-navy-900">No verified lawyers available yet</p>
                    <p class="mt-1 text-xs text-mute">Verified advocates approved by the Admin will appear here automatically.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Floating Comparison Bar -->
<div id="compare-floating-bar" style="display: none;" class="fixed inset-x-0 bottom-5 z-40 mx-auto max-w-2xl px-4">
    <div class="flex items-center justify-between gap-3 rounded-2xl border border-line bg-navy-900 px-5 py-3.5 text-white shadow-lg">
        <div class="text-xs">
            <span id="compare-count-text" class="font-bold text-gold-300">0 lawyers</span> selected for comparison
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="clearCompareList()" class="rounded-xl px-3 py-1.5 text-xs font-semibold text-navy-200 hover:bg-white/10">Clear</button>
            <button type="button" onclick="openCompareModal()" class="rounded-xl bg-gold-500 px-4 py-1.5 text-xs font-bold text-white hover:bg-gold-600">Compare now</button>
        </div>
    </div>
</div>

<!-- Modal: View Profile -->
<div id="profile-modal" style="display: none; position: fixed; inset: 0; z-index: 60; background-color: rgba(15, 23, 42, 0.55); align-items: center; justify-content: center; padding: 1rem;">
    <div class="w-full max-w-lg rounded-3xl border border-line bg-white p-6 shadow-xl">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div id="pm-initials" class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-navy-900 text-base font-extrabold text-gold-300">-</div>
                <div>
                    <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2.5 py-0.5 text-[11px] font-semibold text-green-700">Verified Advocate</span>
                    <h3 id="pm-name" class="mt-1 text-lg font-extrabold text-navy-900">-</h3>
                    <p id="pm-title" class="text-xs text-mute">-</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('profile-modal')" class="rounded-lg p-1.5 text-mute hover:bg-navy-50">✕</button>
        </div>

        <div class="mt-4 grid grid-cols-3 gap-2 rounded-2xl bg-paper p-3.5 text-xs">
            <div>
                <p class="text-mute">Organisation</p>
                <p id="pm-org" class="font-bold text-navy-900">-</p>
            </div>
            <div>
                <p class="text-mute">Location</p>
                <p id="pm-city" class="font-bold text-navy-900">-</p>
            </div>
            <div>
                <p class="text-mute">Consultation Fee</p>
                <p id="pm-fee" class="font-bold text-navy-900">-</p>
            </div>
        </div>

        <div class="mt-4">
            <p class="text-xs font-bold uppercase tracking-wider text-mute">About Advocate</p>
            <p id="pm-bio" class="mt-1.5 text-sm leading-relaxed text-ink">-</p>
        </div>

        <div class="mt-6 flex justify-end gap-2">
            <button type="button" onclick="closeModal('profile-modal')" class="h-10 rounded-xl border border-line bg-white px-4 text-xs font-semibold text-navy-900 hover:bg-navy-50">Close</button>
            <button type="button" id="pm-consult-btn" class="h-10 rounded-xl bg-navy-900 px-5 text-xs font-semibold text-white hover:bg-navy-700">Book consultation</button>
        </div>
    </div>
</div>

<!-- Modal: Book Consultation -->
<div id="booking-modal" style="display: none; position: fixed; inset: 0; z-index: 60; background-color: rgba(15, 23, 42, 0.55); align-items: center; justify-content: center; padding: 1rem;">
    <div class="w-full max-w-md rounded-3xl border border-line bg-white p-6 shadow-xl">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gold-600">New Consultation</p>
                <h3 id="bm-lawyer-name" class="mt-0.5 text-lg font-extrabold text-navy-900">Consult Advocate</h3>
                <p id="bm-lawyer-meta" class="text-xs text-mute">-</p>
            </div>
            <button type="button" onclick="closeModal('booking-modal')" class="rounded-lg p-1.5 text-mute hover:bg-navy-50">✕</button>
        </div>

        <form method="POST" action="{{ route('client.consultations.store') }}" class="mt-4 space-y-3.5">
            @csrf
            <input type="hidden" name="lawyer_profile_id" id="bm-lawyer-profile-id">

            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-navy-900">Legal topic / Case title</span>
                <input type="text" name="topic" required maxlength="180" placeholder="e.g. Review of employment termination letter"
                       class="h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink focus:border-navy-400 focus:outline-none">
            </label>

            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-navy-900">Consultation format</span>
                <select name="meeting_type" required class="h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink focus:border-navy-400 focus:outline-none">
                    <option value="Online">Online (Chat &amp; Video)</option>
                    <option value="Offline">Offline (In-person Office Visit)</option>
                </select>
            </label>

            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-navy-900">Preferred date &amp; time</span>
                <input type="datetime-local" name="scheduled_at" required value="{{ now()->addDay()->format('Y-m-d\T10:00') }}"
                       class="h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink focus:border-navy-400 focus:outline-none">
            </label>

            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-navy-900">Case description</span>
                <textarea name="description" rows="3" required maxlength="2000" placeholder="Describe your legal situation, key dates, and questions..."
                          class="w-full rounded-xl border border-line bg-white p-3 text-sm text-ink focus:border-navy-400 focus:outline-none"></textarea>
            </label>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('booking-modal')" class="h-10 rounded-xl border border-line bg-white px-4 text-xs font-semibold text-navy-900 hover:bg-navy-50">Cancel</button>
                <button type="submit" class="h-10 rounded-xl bg-navy-900 px-5 text-xs font-semibold text-white hover:bg-navy-700">Confirm &amp; Consult</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Compare Lawyers -->
<div id="compare-modal" style="display: none; position: fixed; inset: 0; z-index: 60; background-color: rgba(15, 23, 42, 0.55); align-items: center; justify-content: center; padding: 1rem;">
    <div class="w-full max-w-3xl rounded-3xl border border-line bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-navy-900">Compare Verified Advocates</h3>
            <button type="button" onclick="closeModal('compare-modal')" class="rounded-lg p-1.5 text-mute hover:bg-navy-50">✕</button>
        </div>
        <div id="compare-table-body" class="mt-4 overflow-x-auto"></div>
    </div>
</div>

<script>
let selectedSpecialty = 'All';
let comparedLawyers = [];

function updateFeeLabel(val) {
    const lbl = document.getElementById('filter-fee-label');
    if (lbl) lbl.textContent = 'Max chat fee: Rp ' + Number(val).toLocaleString('id-ID');
}

function toggleMobileFilterDrawer() {
    const panel = document.getElementById('lawyer-filter-panel');
    if (panel) panel.classList.toggle('hidden');
}

function selectSpecialtyPill(btn, spec) {
    selectedSpecialty = spec;
    document.querySelectorAll('.specialty-pill').forEach(el => {
        el.setAttribute('aria-pressed', 'false');
        el.classList.remove('border-navy-900', 'bg-navy-900', 'text-white');
        el.classList.add('border-line', 'bg-white', 'text-mute');
    });
    btn.setAttribute('aria-pressed', 'true');
    btn.classList.add('border-navy-900', 'bg-navy-900', 'text-white');
    btn.classList.remove('border-line', 'bg-white', 'text-mute');
    applyLawyerFilters();
}

function applyLawyerFilters() {
    const q       = (document.getElementById('lawyer-search-input')?.value || '').toLowerCase().trim();
    const loc     = (document.getElementById('filter-location')?.value || 'any').toLowerCase();
    const minExp  = Number(document.getElementById('filter-exp')?.value || 0);
    const minRat  = Number(document.getElementById('filter-rating')?.value || 0);
    const maxFee  = Number(document.getElementById('filter-fee')?.value || 1000000);
    const sortBy  = document.getElementById('lawyer-sort-select')?.value || 'recommended';
    const grid    = document.getElementById('lawyers-grid');
    const countEl = document.getElementById('lawyer-count-number');
    const emptyEl = document.getElementById('lawyers-empty-filter');

    if (!grid) return;

    const cards = Array.from(grid.querySelectorAll('.lawyer-card'));
    let visibleCount = 0;

    cards.forEach(card => {
        const name  = card.dataset.name || '';
        const spec  = card.dataset.specialty || '';
        const title = card.dataset.title || '';
        const city  = card.dataset.city || '';
        const exp   = Number(card.dataset.exp || 0);
        const fee   = Number(card.dataset.fee || 0);
        const rat   = Number(card.dataset.rating || 0);

        const matchQuery = !q || name.includes(q) || spec.includes(q) || title.includes(q) || city.includes(q);
        const matchSpec  = selectedSpecialty === 'All' || spec.includes(selectedSpecialty.toLowerCase());
        const matchCity  = loc === 'any' || city.includes(loc);
        const matchExp   = exp >= minExp;
        const matchRat   = rat >= minRat;
        const matchFee   = fee <= maxFee;

        const show = matchQuery && matchSpec && matchCity && matchExp && matchRat && matchFee;
        card.style.display = show ? 'flex' : 'none';
        if (show) visibleCount++;
    });

    cards.sort((a, b) => {
        if (sortBy === 'rating')     return Number(b.dataset.rating) - Number(a.dataset.rating);
        if (sortBy === 'price_asc')  return Number(a.dataset.fee) - Number(b.dataset.fee);
        if (sortBy === 'experience') return Number(b.dataset.exp) - Number(a.dataset.exp);
        return 0;
    }).forEach(card => grid.appendChild(card));

    if (countEl) countEl.textContent = visibleCount;
    if (emptyEl) emptyEl.classList.toggle('hidden', visibleCount > 0);
}

function resetLawyerFilters() {
    const search = document.getElementById('lawyer-search-input');
    if (search) search.value = '';
    ['filter-type', 'filter-location', 'filter-avail'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = 'any';
    });
    ['filter-exp', 'filter-rating'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = '0';
    });
    const fee = document.getElementById('filter-fee');
    if (fee) {
        fee.value = '1000000';
        updateFeeLabel('1000000');
    }
    const firstPill = document.querySelector('.specialty-pill');
    if (firstPill) selectSpecialtyPill(firstPill, 'All');
}

function openLawyerProfileModal(lawyer) {
    document.getElementById('pm-initials').textContent = lawyer.initials || '-';
    document.getElementById('pm-name').textContent = lawyer.name || '-';
    document.getElementById('pm-title').textContent = lawyer.title || '-';
    document.getElementById('pm-org').textContent = [lawyer.bar_org, lawyer.nia].filter(Boolean).join(' · ') || '-';
    document.getElementById('pm-city').textContent = lawyer.city ? (lawyer.city + (lawyer.exp ? ` (${lawyer.exp} yrs)` : '')) : '-';
    document.getElementById('pm-fee').textContent = lawyer.fee_fmt || '-';
    document.getElementById('pm-bio').textContent = lawyer.bio || 'No biography provided.';

    const btn = document.getElementById('pm-consult-btn');
    btn.onclick = () => {
        closeModal('profile-modal');
        openBookingModal(lawyer);
    };

    document.getElementById('profile-modal').style.display = 'flex';
}

function openBookingModal(lawyer) {
    document.getElementById('bm-lawyer-profile-id').value = lawyer.id;
    document.getElementById('bm-lawyer-name').textContent = lawyer.name || 'Consult Advocate';
    document.getElementById('bm-lawyer-meta').textContent = [lawyer.specialty, lawyer.fee_fmt].filter(Boolean).join(' · ') || '-';
    document.getElementById('booking-modal').style.display = 'flex';
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'none';
}

function toggleCompareLawyer(lawyer, checked) {
    if (checked) {
        if (!comparedLawyers.some(l => l.id === lawyer.id)) comparedLawyers.push(lawyer);
    } else {
        comparedLawyers = comparedLawyers.filter(l => l.id !== lawyer.id);
    }
    renderCompareBar();
}

function renderCompareBar() {
    const bar = document.getElementById('compare-floating-bar');
    const txt = document.getElementById('compare-count-text');
    if (!bar || !txt) return;
    bar.style.display = comparedLawyers.length > 0 ? 'block' : 'none';
    txt.textContent = comparedLawyers.length + (comparedLawyers.length === 1 ? ' lawyer' : ' lawyers');
}

function clearCompareList() {
    comparedLawyers = [];
    document.querySelectorAll('.compare-checkbox').forEach(cb => cb.checked = false);
    renderCompareBar();
}

function openCompareModal() {
    const body = document.getElementById('compare-table-body');
    if (!body || comparedLawyers.length === 0) return;

    let html = '<table class="w-full text-left text-xs border-collapse"><thead><tr class="border-b border-line"><th class="py-2 pr-4 text-mute">Attribute</th>';
    comparedLawyers.forEach(l => html += `<th class="py-2 px-3 font-bold text-navy-900">${l.name || '-'}</th>`);
    html += '</tr></thead><tbody class="divide-y divide-line">';

    const rows = [
        ['Specialty', l => l.specialty || '-'],
        ['Experience', l => l.exp !== null ? l.exp + ' years' : '-'],
        ['Location', l => l.city || '-'],
        ['Rating', l => l.rating ? `${l.rating} (${l.reviews})` : '-'],
        ['Consultation Fee', l => l.fee_fmt || '-'],
        ['Organisation', l => l.bar_org || '-'],
    ];

    rows.forEach(([label, fn]) => {
        html += `<tr><td class="py-2.5 pr-4 font-semibold text-mute">${label}</td>`;
        comparedLawyers.forEach(l => html += `<td class="py-2.5 px-3 font-bold text-navy-900">${fn(l)}</td>`);
        html += '</tr>';
    });

    html += '</tbody></table>';
    body.innerHTML = html;
    document.getElementById('compare-modal').style.display = 'flex';
}
</script>
@endsection