<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Client Portal') — LawyerCare</title>
    <link rel="icon" href="{{ asset('assets/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    @stack('styles')
</head>
<body class="bg-paper text-navy-900 antialiased">
@php
    $unreadCount = 0;
    if (auth()->check() && class_exists(\App\Models\ClientNotification::class)) {
        try {
            $unreadCount = \App\Models\ClientNotification::where('client_id', auth()->id())
                ->whereNull('read_at')
                ->count();
        } catch (\Throwable $e) {
            try {
                $unreadCount = \App\Models\ClientNotification::where('user_id', auth()->id())
                    ->whereNull('read_at')
                    ->count();
            } catch (\Throwable $e2) {
                $unreadCount = 0;
            }
        }
    }
@endphp

@auth
    <div class="flex min-h-screen bg-paper">
        {{-- SIDEBAR CLIENT PORTAL --}}
        <aside id="clientSidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-line bg-white transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 shrink-0">
            <div class="flex h-[72px] items-center justify-between border-b border-line px-5">
                <a href="{{ route('home') }}" aria-label="LawyerCare home">
                    <img alt="LawyerCare" class="block h-12 w-auto select-none" draggable="false" src="{{ asset('assets/logo.png') }}">
                </a>
                <button type="button" onclick="toggleClientSidebar()" class="rounded-lg p-1.5 text-mute hover:bg-navy-50 lg:hidden">✕</button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 text-[13.5px]">
                @php
                    $navGroups = [
                        'Workspace' => [
                            ['label' => 'Overview',      'url' => route('client.dashboard'),      'active' => request()->routeIs('client.dashboard', 'client.overview')],
                            ['label' => 'My Cases',      'url' => route('client.cases'),          'active' => request()->routeIs('client.cases*')],
                            ['label' => 'AI Assistant',  'url' => route('client.ai'),             'active' => request()->routeIs('client.ai*', 'ai.*')],
                            ['label' => 'Find a Lawyer', 'url' => route('client.lawyers'),        'active' => request()->routeIs('client.lawyers', 'lawyers.*')],
                        ],
                        'Sessions & Files' => [
                            ['label' => 'Consultations', 'url' => route('client.consultations'),  'active' => request()->routeIs('client.consultations*')],
                            ['label' => 'Appointments',  'url' => route('client.appointments'),   'active' => request()->routeIs('client.appointments*')],
                            ['label' => 'Documents',     'url' => route('client.documents'),      'active' => request()->routeIs('client.documents*')],
                        ],
                        'Legal Tools' => [
                            ['label' => 'Legal Check',   'url' => route('client.legal-check'),    'active' => request()->routeIs('client.legal-check*', 'legal-check*')],
                            ['label' => 'Legal Library', 'url' => route('client.library'),        'active' => request()->routeIs('client.library', 'legal-library')],
                            ['label' => 'Legal News',    'url' => route('client.news'),           'active' => request()->routeIs('client.news', 'legal-news', 'articles.show')],
                        ],
                        'Account' => [
                            ['label' => 'Notifications', 'url' => route('client.notifications'),  'active' => request()->routeIs('client.notifications*'), 'badge' => $unreadCount],
                            ['label' => 'Payments',      'url' => route('client.payments'),       'active' => request()->routeIs('client.payments*')],
                            ['label' => 'Saved Items',   'url' => route('client.saved'),          'active' => request()->routeIs('client.saved*')],
                            ['label' => 'Reviews',       'url' => route('client.reviews'),        'active' => request()->routeIs('client.reviews*')],
                            ['label' => 'Support',       'url' => route('client.support'),        'active' => request()->routeIs('client.support*')],
                            ['label' => 'Settings',      'url' => route('client.settings'),       'active' => request()->routeIs('client.settings*')],
                        ],
                    ];
                @endphp

                @foreach($navGroups as $groupLabel => $items)
                    <p class="t-eyebrow px-3 pb-1.5 pt-4 !text-[10px] text-mute">{{ $groupLabel }}</p>
                    <div class="space-y-0.5">
                        @foreach($items as $item)
                            <a href="{{ $item['url'] }}"
                               class="flex items-center justify-between rounded-xl px-3 py-2 font-semibold transition {{ $item['active'] ? 'bg-navy-900 text-white shadow-sm' : 'text-mute hover:bg-navy-50 hover:text-navy-900' }}">
                                <span>{{ $item['label'] }}</span>
                                @if(!empty($item['badge']))
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $item['active'] ? 'bg-gold-500 text-white' : 'bg-navy-900 text-white' }}">
                                        {{ $item['badge'] }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>

            <div class="border-t border-line bg-white p-3.5">
                <div class="mb-2.5 px-2">
                    <p class="truncate text-xs font-bold text-navy-900">{{ auth()->user()->name }}</p>
                    <p class="truncate text-[11px] text-mute">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="inline-flex h-8 w-full items-center justify-center rounded-xl border border-line bg-white px-3 text-[13px] font-semibold text-navy-900 transition hover:border-navy-300 hover:bg-navy-50">
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN WORKSPACE --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-[72px] items-center justify-between border-b border-line bg-white/90 px-5 backdrop-blur lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleClientSidebar()" class="flex h-9 w-9 items-center justify-center rounded-xl border border-line bg-white text-navy-900 lg:hidden">
                        ☰
                    </button>
                    <div class="flex items-center gap-2 text-[13px]">
                        <a href="{{ route('home') }}" class="font-semibold text-mute hover:text-navy-900">Home</a>
                        <span class="text-mute">/</span>
                        <span class="font-bold text-navy-900">@yield('breadcrumb', 'Overview')</span>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('client.notifications') }}" class="inline-flex h-8 items-center gap-1.5 rounded-xl border border-line bg-white px-3 text-[13px] font-semibold text-navy-900 transition hover:border-navy-300 hover:bg-navy-50">
                        <span>Alerts</span>
                        @if($unreadCount > 0)
                            <span class="rounded-full bg-gold-500 px-1.5 py-0.5 text-[10px] font-bold text-white">{{ $unreadCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('client.ai') }}" class="inline-flex h-8 items-center rounded-xl bg-gold-500 px-3 text-[13px] font-semibold text-white shadow-sm transition hover:bg-gold-600">
                        + Ask AI
                    </a>
                </div>
            </header>

            <main class="mx-auto w-full max-w-[1200px] flex-1 px-5 pt-7 pb-12 lg:px-8">
                @if(session('success'))
                    <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-xs font-semibold text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                        <ul class="list-inside list-disc space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
@else
    {{-- GUEST-FIRST PUBLIC VIEW --}}
    <div class="flex min-h-screen flex-col bg-white">
        <header class="sticky top-0 z-50 border-b border-line bg-white/90 backdrop-blur">
            <div class="mx-auto flex h-[72px] max-w-[1320px] items-center gap-4 px-5">
                <a href="{{ route('home') }}" aria-label="LawyerCare home">
                    <img alt="LawyerCare" class="block h-14 w-auto select-none" draggable="false" src="{{ asset('assets/logo.png') }}">
                </a>

                <nav class="ml-2 hidden items-center xl:flex" aria-label="Main">
                    <a href="{{ route('home') }}" class="relative rounded-lg px-2.5 py-2 text-[13.5px] font-semibold text-mute transition hover:text-navy-800">Home</a>
                    <a href="{{ route('lawyers.index') }}" class="relative rounded-lg px-2.5 py-2 text-[13.5px] font-semibold transition {{ request()->routeIs('lawyers.*') ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">Find a Lawyer</a>
                    <a href="{{ route('ai.index') }}" class="relative rounded-lg px-2.5 py-2 text-[13.5px] font-semibold transition {{ request()->routeIs('ai.*', 'client.ai*') ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">AI Assistant</a>
                    <a href="{{ route('legal-check') }}" class="relative rounded-lg px-2.5 py-2 text-[13.5px] font-semibold transition {{ request()->routeIs('legal-check*') ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">Legal Check</a>
                    <a href="{{ route('legal-library') }}" class="relative rounded-lg px-2.5 py-2 text-[13.5px] font-semibold transition {{ request()->routeIs('legal-library') ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">Legal Library</a>
                    <a href="{{ route('legal-news') }}" class="relative rounded-lg px-2.5 py-2 text-[13.5px] font-semibold transition {{ request()->routeIs('legal-news', 'articles.show') ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">Legal News</a>
                </nav>

                <div class="ml-auto flex items-center gap-2">
                    <a href="{{ route('login') }}" class="inline-flex h-8 shrink-0 items-center justify-center rounded-xl px-3 text-[13px] font-semibold text-navy-800 transition hover:bg-navy-50">Log in</a>
                    <a href="{{ route('register') }}" class="inline-flex h-8 shrink-0 items-center justify-center rounded-xl border border-line bg-white px-3 text-[13px] font-semibold text-navy-900 transition hover:border-navy-300 hover:bg-navy-50">Register</a>
                    <a href="{{ route('register') }}" class="inline-flex h-8 shrink-0 items-center justify-center rounded-xl bg-gold-500 px-3 text-[13px] font-semibold text-white shadow-sm transition hover:bg-gold-600">Get Legal Help</a>
                </div>
            </div>
        </header>

        <div class="border-b border-gold-300 bg-gold-50 text-xs text-navy-900">
            <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-2 px-5 py-2.5">
                <span>Anda mengakses layanan publik dalam <strong>Guest Mode</strong>. <a href="{{ route('login') }}" class="font-bold text-gold-600 underline">Log in</a> jika ingin menyimpan riwayat atau membuat kasus.</span>
            </div>
        </div>

        <main class="mx-auto w-full max-w-[1200px] flex-1 px-5 pt-8 pb-12">
            @if(session('success'))
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-xs font-semibold text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="mt-16 bg-navy-950 text-navy-200">
            <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-3 px-5 py-6 text-xs text-navy-300">
                <span>&copy; {{ date('Y') }} LawyerCare. AI responses are legal information, not legal advice.</span>
                <a href="{{ route('home') }}" class="text-gold-300 hover:underline">Back to Home</a>
            </div>
        </footer>
    </div>
@endauth

<script>
    function toggleClientSidebar() {
        const el = document.getElementById('clientSidebar');
        if (el) el.classList.toggle('-translate-x-full');
    }
</script>
@stack('scripts')
</body>
</html>