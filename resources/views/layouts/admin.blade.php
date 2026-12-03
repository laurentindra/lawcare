<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Console — LawyerCare')</title>
    <link rel="icon" href="{{ asset('assets/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="bg-paper text-navy-900 antialiased">
@php
    $pendingLawyersBadge = \Illuminate\Support\Facades\Schema::hasTable('lawyer_profiles')
        ? \App\Models\LawyerProfile::where('is_verified', false)->count()
        : 0;

    $openTicketsBadge = \Illuminate\Support\Facades\Schema::hasTable('support_tickets')
        ? \Illuminate\Support\Facades\DB::table('support_tickets')->whereIn('status', ['open', 'pending'])->count()
        : 0;

    $adminName = auth()->user()->name ?? 'Admin';
    $adminInitials = collect(explode(' ', $adminName))
        ->filter()
        ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->take(2)
        ->implode('');

    $navItems = [
        [
            'label'  => 'Overview',
            'href'   => route('admin.dashboard'),
            'active' => request()->routeIs('admin.dashboard'),
            'badge'  => null,
            'icon'   => '<rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect>',
        ],
        [
            'label'  => 'User Management',
            'href'   => route('admin.users'),
            'active' => request()->routeIs('admin.users*'),
            'badge'  => null,
            'icon'   => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><path d="M16 3.128a4 4 0 0 1 0 7.744"></path><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><circle cx="9" cy="7" r="4"></circle>',
        ],
        [
            'label'  => 'Lawyer Verification',
            'href'   => route('admin.verification'),
            'active' => request()->routeIs('admin.verification*') || request()->routeIs('admin.lawyers.*'),
            'badge'  => $pendingLawyersBadge > 0 ? $pendingLawyersBadge : null,
            'icon'   => '<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"></path><path d="m16 9-5.5 5.5L8 12"></path>',
        ],
        [
            'label'  => 'Consultation Monitoring',
            'href'   => \Illuminate\Support\Facades\Route::has('admin.consultations') ? route('admin.consultations') : route('admin.dashboard') . '#consultations',
            'active' => request()->routeIs('admin.consultations*'),
            'badge'  => null,
            'icon'   => '<path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"></path>',
        ],
        [
            'label'  => 'Appointment Management',
            'href'   => \Illuminate\Support\Facades\Route::has('admin.appointments') ? route('admin.appointments') : route('admin.dashboard') . '#appointments',
            'active' => request()->routeIs('admin.appointments*'),
            'badge'  => null,
            'icon'   => '<path d="M8 2v3"></path><path d="M16 2v3"></path><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18"></path>',
        ],
        [
            'label'  => 'Payment Management',
            'href'   => \Illuminate\Support\Facades\Route::has('admin.payments') ? route('admin.payments') : route('admin.dashboard') . '#payments',
            'active' => request()->routeIs('admin.payments*'),
            'badge'  => null,
            'icon'   => '<path d="M12 17V7"></path><path d="M16 8h-6a2 2 0 0 0 0 4h4a2 2 0 0 1 0 4H8"></path><path d="M4 3a1 1 0 0 1 1-1 1.3 1.3 0 0 1 .7.2l.933.6a1.3 1.3 0 0 0 1.4 0l.934-.6a1.3 1.3 0 0 1 1.4 0l.933.6a1.3 1.3 0 0 0 1.4 0l.933-.6a1.3 1.3 0 0 1 1.4 0l.934.6a1.3 1.3 0 0 0 1.4 0l.933-.6A1.3 1.3 0 0 1 19 2a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1 1.3 1.3 0 0 1-.7-.2l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.934.6a1.3 1.3 0 0 1-1.4 0l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-1.4 0l-.934-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-.7.2 1 1 0 0 1-1-1z"></path>',
        ],
        [
            'label'  => 'Legal Library Management',
            'href'   => route('admin.library'),
            'active' => request()->routeIs('admin.library*') || request()->routeIs('admin.regulations.*'),
            'badge'  => null,
            'icon'   => '<path d="M15 12h-5"></path><path d="M15 8h-5"></path><path d="M19 17V5a2 2 0 0 0-2-2H4"></path><path d="M8 21h12a2 2 0 0 0 2-2v-1a1 1 0 0 0-1-1H11a1 1 0 0 0-1 1v1a2 2 0 1 1-4 0V5a2 2 0 1 0-4 0v2a1 1 0 0 0 1 1h3"></path>',
        ],
        [
            'label'  => 'News Management',
            'href'   => route('admin.news'),
            'active' => request()->routeIs('admin.news*') || request()->routeIs('admin.guides.*') || request()->routeIs('admin.testimonials.*'),
            'badge'  => null,
            'icon'   => '<path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"></path><path d="M14 2v5a1 1 0 0 0 1 1h5"></path><path d="M10 9H8"></path><path d="M16 13H8"></path><path d="M16 17H8"></path>',
        ],
        [
            'label'  => 'Support Tickets',
            'href'   => \Illuminate\Support\Facades\Route::has('admin.support') ? route('admin.support') : route('admin.dashboard') . '#support',
            'active' => request()->routeIs('admin.support*'),
            'badge'  => $openTicketsBadge > 0 ? $openTicketsBadge : null,
            'icon'   => '<path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"></path>',
        ],
        [
            'label'  => 'AI Knowledge Management',
            'href'   => \Illuminate\Support\Facades\Route::has('admin.ai-knowledge') ? route('admin.ai-knowledge') : route('admin.library'),
            'active' => request()->routeIs('admin.ai-knowledge*'),
            'badge'  => null,
            'icon'   => '<ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M3 5V19A9 3 0 0 0 21 19V5"></path><path d="M3 12A9 3 0 0 0 21 12"></path>',
        ],
        [
            'label'  => 'Reports & Analytics',
            'href'   => \Illuminate\Support\Facades\Route::has('admin.reports') ? route('admin.reports') : route('admin.export'),
            'active' => request()->routeIs('admin.reports*'),
            'badge'  => null,
            'icon'   => '<path d="M3 3v16a2 2 0 0 0 2 2h16"></path><path d="M18 17V9"></path><path d="M13 17V5"></path><path d="M8 17v-3"></path>',
        ],
        [
            'label'  => 'Platform Settings',
            'href'   => \Illuminate\Support\Facades\Route::has('admin.settings') ? route('admin.settings') : route('admin.users'),
            'active' => request()->routeIs('admin.settings*'),
            'badge'  => null,
            'icon'   => '<path d="M10 15H6a4 4 0 0 0-4 4v2"></path><path d="m14.305 16.53.923-.382"></path><path d="m15.228 13.852-.923-.383"></path><path d="m16.852 12.228-.383-.923"></path><path d="m16.852 17.772-.383.924"></path><path d="m19.148 12.228.383-.923"></path><path d="m19.53 18.696-.382-.924"></path><path d="m20.772 13.852.924-.383"></path><path d="m20.772 16.148.924.383"></path><circle cx="18" cy="15" r="3"></circle><circle cx="9" cy="7" r="4"></circle>',
        ],
    ];
@endphp

<div id="root">
    <div class="min-h-screen bg-paper">
        <!-- Mobile Backdrop -->
        <div id="mobile-sidebar-backdrop" onclick="toggleMobileAdminSidebar(false)" class="fixed inset-0 z-40 hidden bg-navy-950/60 backdrop-blur-xs lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 hidden w-64 transition-[width] duration-200 lg:z-40 lg:block">
            <div class="flex h-full flex-col bg-navy-900 text-navy-100">
                <!-- Logo Header (Expanded vs Collapsed Gavel Icon) -->
                <div id="sidebar-brand" class="flex h-16 shrink-0 items-center justify-between border-b border-white/10 px-5">
                    <a href="{{ route('home') }}" aria-label="LawyerCare home" class="sidebar-expanded-only">
                        <img alt="LawyerCare" class="block h-14 w-auto select-none" draggable="false" src="{{ asset('assets/logo-light.png') }}">
                    </a>

                    <a href="{{ route('home') }}" aria-label="LawyerCare home" title="LawyerCare Home"
                       class="sidebar-collapsed-only hidden h-10 w-10 place-items-center rounded-xl bg-white text-navy-900 shadow-xs transition hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m14.5 12.5-8 8a2.119 2.119 0 1 1-3-3l8-8"></path>
                            <path d="m16 16 6-6"></path>
                            <path d="m8 8 6-6"></path>
                            <path d="m9 7 8 8"></path>
                            <path d="m21 11-8-8"></path>
                        </svg>
                    </a>

                    <button type="button" onclick="toggleMobileAdminSidebar(false)" class="grid h-8 w-8 place-items-center rounded-lg text-navy-200 hover:bg-white/10 lg:hidden" aria-label="Close menu">&times;</button>
                </div>

                <!-- Admin Console Pill -->
                <div class="sidebar-expanded-only mx-4 mt-4 flex items-center gap-2.5 rounded-xl bg-white/5 px-3 py-2.5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-gold-300" aria-hidden="true">
                        <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                    <span class="truncate text-[13px] font-semibold text-white">Admin Console</span>
                </div>

                <!-- Navigation -->
                <nav class="scroll-thin mt-3 flex-1 space-y-0.5 overflow-y-auto px-3 pb-4" aria-label="Admin Console navigation">
                    @foreach ($navItems as $item)
                        <a href="{{ $item['href'] }}"
                           title="{{ $item['label'] }}"
                           @if($item['active']) aria-current="page" @endif
                           class="sidebar-nav-link relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13.5px] font-medium transition {{ $item['active'] ? 'bg-white/10 text-white' : 'text-navy-200 hover:bg-white/5 hover:text-white' }}">
                            @if ($item['active'])
                                <span class="absolute -left-3 top-2 h-6 w-1 rounded-r-full bg-gold-400"></span>
                            @endif
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 {{ $item['active'] ? 'text-gold-300' : '' }}" aria-hidden="true">
                                {!! $item['icon'] !!}
                            </svg>
                            <span class="sidebar-expanded-only flex-1 truncate">{{ $item['label'] }}</span>
                            @if ($item['badge'])
                                <span class="sidebar-expanded-only grid h-5 min-w-5 place-items-center rounded-full bg-gold-500 px-1.5 text-[11px] font-bold text-white">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                <!-- Sign Out -->
                <div class="border-t border-white/10 p-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Sign out" class="sidebar-nav-link flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-[13.5px] font-medium text-navy-200 transition hover:bg-white/5 hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0" aria-hidden="true">
                                <path d="m16 17 5-5-5-5"></path>
                                <path d="M21 12H9"></path>
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            </svg>
                            <span class="sidebar-expanded-only">Sign out</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Wrapper -->
        <div id="admin-main-wrapper" class="transition-[padding] duration-200 lg:pl-64">
            <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-white/90 px-4 backdrop-blur sm:px-6">
                <!-- Mobile Menu Button -->
                <button type="button" onclick="toggleMobileAdminSidebar(true)" aria-label="Open menu" class="grid h-9 w-9 place-items-center rounded-lg text-navy-800 hover:bg-navy-50 lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16"></path><path d="M4 12h16"></path><path d="M4 19h16"></path></svg>
                </button>

                <!-- Desktop Collapse/Expand Sidebar Button -->
                <button type="button" id="sidebar-toggle-btn" onclick="toggleDesktopSidebar()" aria-label="Toggle sidebar"
                        class="hidden h-9 w-9 place-items-center rounded-lg text-mute transition hover:bg-navy-50 hover:text-navy-900 lg:grid">
                    <svg id="icon-sidebar-close" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="18" x="3" y="3" rx="2"></rect>
                        <path d="M9 3v18"></path>
                        <path d="m16 15-3-3 3-3"></path>
                    </svg>
                    <svg id="icon-sidebar-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="hidden" aria-hidden="true">
                        <rect width="18" height="18" x="3" y="3" rx="2"></rect>
                        <path d="M9 3v18"></path>
                        <path d="m14 9 3 3-3 3"></path>
                    </svg>
                </button>

                <!-- Search -->
                <form action="{{ route('admin.users') }}" method="GET" class="relative hidden max-w-md flex-1 md:block">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true"><path d="m21 21-4.34-4.34"></path><circle cx="11" cy="11" r="8"></circle></svg>
                    <input name="q" value="{{ request('q') }}" aria-label="Search" placeholder="Search users, tickets, transactions" class="h-10 w-full rounded-xl border border-transparent bg-paper pl-10 pr-3 text-sm placeholder:text-slate-400 focus:border-navy-300 focus:bg-white focus:outline-none">
                </form>

                <!-- Right Controls -->
                <div class="ml-auto flex items-center gap-3">
                    <a href="{{ route('home') }}" class="rounded-xl border border-line bg-white px-3 py-1.5 text-xs font-semibold text-navy-800 transition hover:bg-navy-50">
                        Public Homepage
                    </a>

                    <a href="{{ \Illuminate\Support\Facades\Route::has('admin.settings') ? route('admin.settings') : route('admin.users') }}" class="flex items-center gap-2.5 rounded-xl py-1 pl-1 pr-2 hover:bg-navy-50">
                        <span class="grid shrink-0 place-items-center rounded-full bg-navy-800 font-bold text-white" style="width: 36px; height: 36px; font-size: 12.96px;">
                            {{ $adminInitials ?: 'AD' }}
                        </span>
                        <span class="hidden text-left leading-tight md:block">
                            <span class="block text-[13px] font-bold text-navy-900">{{ $adminName }}</span>
                            <span class="block text-[11px] text-mute">Platform admin</span>
                        </span>
                    </a>
                </div>
            </header>

            <main class="mx-auto max-w-[1280px] px-4 py-6 sm:px-6 lg:px-8">
                <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-1.5 text-[13px] text-mute">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-navy-800 hover:underline">Admin Console</a>
                    <span>/</span>
                    <span class="font-semibold text-navy-800">@yield('breadcrumb', 'Overview')</span>
                </nav>

                @if (session('success'))
                    <div class="mb-5 rounded-2xl border border-green-200 bg-green-50 px-5 py-3.5 text-sm font-semibold text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm text-red-700">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="anim-up">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</div>

<script>
function toggleMobileAdminSidebar(open) {
    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('mobile-sidebar-backdrop');
    sidebar.classList.toggle('hidden', !open);
    backdrop.classList.toggle('hidden', !open);
}

function applySidebarState(collapsed) {
    const sidebar = document.getElementById('admin-sidebar');
    const wrapper = document.getElementById('admin-main-wrapper');
    const brand = document.getElementById('sidebar-brand');
    const iconClose = document.getElementById('icon-sidebar-close');
    const iconOpen = document.getElementById('icon-sidebar-open');

    if (!sidebar || !wrapper) return;

    if (collapsed) {
        sidebar.classList.remove('w-64');
        sidebar.classList.add('w-[72px]');
        wrapper.classList.remove('lg:pl-64');
        wrapper.classList.add('lg:pl-[72px]');
        brand.classList.remove('justify-between', 'px-5');
        brand.classList.add('justify-center', 'px-2');

        document.querySelectorAll('.sidebar-expanded-only').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.sidebar-collapsed-only').forEach(el => {
            el.classList.remove('hidden');
            el.classList.add('grid');
        });
        document.querySelectorAll('.sidebar-nav-link').forEach(el => {
            el.classList.remove('px-3');
            el.classList.add('justify-center', 'px-0');
        });

        if (iconClose) iconClose.classList.add('hidden');
        if (iconOpen) iconOpen.classList.remove('hidden');
    } else {
        sidebar.classList.add('w-64');
        sidebar.classList.remove('w-[72px]');
        wrapper.classList.add('lg:pl-64');
        wrapper.classList.remove('lg:pl-[72px]');
        brand.classList.add('justify-between', 'px-5');
        brand.classList.remove('justify-center', 'px-2');

        document.querySelectorAll('.sidebar-expanded-only').forEach(el => el.classList.remove('hidden'));
        document.querySelectorAll('.sidebar-collapsed-only').forEach(el => {
            el.classList.add('hidden');
            el.classList.remove('grid');
        });
        document.querySelectorAll('.sidebar-nav-link').forEach(el => {
            el.classList.add('px-3');
            el.classList.remove('justify-center', 'px-0');
        });

        if (iconClose) iconClose.classList.remove('hidden');
        if (iconOpen) iconOpen.classList.add('hidden');
    }
}

function toggleDesktopSidebar() {
    const isCollapsed = localStorage.getItem('lc_admin_sidebar_collapsed') === '1';
    const nextState = !isCollapsed;
    localStorage.setItem('lc_admin_sidebar_collapsed', nextState ? '1' : '0');
    applySidebarState(nextState);
}

document.addEventListener('DOMContentLoaded', () => {
    if (localStorage.getItem('lc_admin_sidebar_collapsed') === '1') {
        applySidebarState(true);
    }
});
</script>
@stack('scripts')
</body>
</html>