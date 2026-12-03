@extends('layouts.client')

@section('title', 'Overview')
@section('breadcrumb', 'Overview')

@section('content')
<div class="space-y-6 pb-16">
    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="t-eyebrow text-gold-600">Client Workspace</p>
            <h1 class="t-page mt-1">Welcome back, {{ auth()->user()->name }}</h1>
            <p class="mt-1 text-sm text-mute">Ringkasan kasus aktif, jadwal konsultasi, dan aktivitas terbaru kamu.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('client.ai') }}" class="inline-flex h-10 items-center rounded-xl border border-line bg-white px-4 text-sm font-semibold text-navy-900 transition hover:border-navy-300 hover:bg-navy-50">
                + Ask AI Assistant
            </a>
            <a href="{{ route('client.lawyers') }}" class="inline-flex h-10 items-center rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700">
                Find a Lawyer
            </a>
        </div>
    </div>

    {{-- Alert / Action Banners --}}
    @if(!empty($waitingCase))
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-gold-300 bg-gold-50 px-5 py-4 text-sm">
            <div>
                <p class="font-bold text-navy-900">Menunggu Penugasan Advokat ({{ $waitingCase->code ?? 'Case' }})</p>
                <p class="text-xs text-mute mt-0.5">Topik: {{ $waitingCase->topic ?? '-' }} — Pilih advokat terverifikasi untuk mempercepat penanganan.</p>
            </div>
            <a href="{{ route('client.lawyers') }}" class="inline-flex h-9 items-center rounded-xl bg-gold-500 px-4 text-xs font-semibold text-white shadow-sm hover:bg-gold-600">
                Pilih Advokat →
            </a>
        </div>
    @endif

    @if(!empty($pendingFeedback))
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-line bg-white px-5 py-4 text-sm shadow-card">
            <div>
                <p class="font-bold text-navy-900">Beri Ulasan Konsultasi Selesai</p>
                <p class="text-xs text-mute mt-0.5">{{ $pendingFeedback->topic ?? 'Konsultasi hukum' }} telah selesai. Bagikan pengalamanmu.</p>
            </div>
            <a href="{{ route('client.reviews') }}" class="inline-flex h-9 items-center rounded-xl border border-line bg-white px-4 text-xs font-semibold text-navy-900 hover:bg-navy-50">
                Tulis Review →
            </a>
        </div>
    @endif

    {{-- 4 Metric Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('client.cases') }}" class="rounded-2xl border border-line bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:border-navy-300">
            <p class="text-xs font-semibold uppercase tracking-wider text-mute">Active Cases</p>
            <p class="mt-1.5 text-3xl font-bold text-navy-900">{{ $activeCasesCount ?? 0 }}</p>
            <p class="mt-2 text-xs font-semibold text-gold-600">Dari total {{ $totalCasesCount ?? 0 }} kasus →</p>
        </a>

        <a href="{{ route('client.consultations') }}" class="rounded-2xl border border-line bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:border-navy-300">
            <p class="text-xs font-semibold uppercase tracking-wider text-mute">Active Consultations</p>
            <p class="mt-1.5 text-3xl font-bold text-navy-900">{{ $activeConsultationsCount ?? 0 }}</p>
            <p class="mt-2 text-xs font-semibold text-gold-600">Lihat sesi konsultasi →</p>
        </a>

        <a href="{{ route('client.appointments') }}" class="rounded-2xl border border-line bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:border-navy-300">
            <p class="text-xs font-semibold uppercase tracking-wider text-mute">Upcoming Appointments</p>
            <p class="mt-1.5 text-3xl font-bold text-navy-900">{{ isset($upcomingAppointments) ? $upcomingAppointments->count() : 0 }}</p>
            <p class="mt-2 text-xs font-semibold text-gold-600">Lihat jadwal temu →</p>
        </a>

        <a href="{{ route('client.notifications') }}" class="rounded-2xl border border-line bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:border-navy-300">
            <p class="text-xs font-semibold uppercase tracking-wider text-mute">Unread Notifications</p>
            <p class="mt-1.5 text-3xl font-bold text-navy-900">{{ $unreadNotificationsCount ?? 0 }}</p>
            <p class="mt-2 text-xs font-semibold text-gold-600">Buka kotak masuk →</p>
        </a>
    </div>

    {{-- Main 2-Column Grid --}}
    <div class="grid gap-6 lg:grid-cols-[1.4fr_1fr]">
        {{-- Left: Active Cases / Consultations --}}
        <div class="rounded-2xl border border-line bg-white p-6 shadow-card">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-navy-900">My Legal Matters</h2>
                    <p class="text-xs text-mute">Progres penanganan kasus &amp; konsultasi kamu</p>
                </div>
                <a href="{{ route('client.cases') }}" class="text-xs font-bold text-gold-600 hover:underline">Lihat semua →</a>
            </div>

            @if(isset($cases) && $cases->isNotEmpty())
                <div class="space-y-3">
                    @foreach($cases->take(4) as $case)
                        <div class="rounded-xl border border-line bg-paper/60 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-bold text-gold-600">{{ $case->code ?? 'CASE' }} · {{ $case->category ?? 'General Law' }}</span>
                                <span class="rounded-full bg-navy-900 px-2.5 py-0.5 text-[11px] font-semibold capitalize text-white">
                                    {{ $case->status ?? 'active' }}
                                </span>
                            </div>
                            <p class="mt-1.5 text-sm font-bold text-navy-900">{{ $case->title ?? 'Untitled Case' }}</p>
                            @if(!empty($case->next_step))
                                <p class="mt-1 text-xs text-mute">Next step: {{ $case->next_step }}</p>
                            @endif
                            @if(isset($case->progress))
                                <div class="mt-3">
                                    <div class="mb-1 flex justify-between text-[11px] font-semibold text-mute">
                                        <span>Progress</span>
                                        <span>{{ (int) $case->progress }}%</span>
                                    </div>
                                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-line">
                                        <div class="h-full rounded-full bg-gold-500" style="width: {{ min(100, max(0, (int) $case->progress)) }}%"></div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl border border-dashed border-line p-8 text-center">
                    <p class="text-sm font-semibold text-navy-900">Belum ada kasus aktif</p>
                    <p class="mt-1 text-xs text-mute">Mulai ceritakan masalah hukummu ke AI Assistant atau langsung cari advokat.</p>
                    <a href="{{ route('client.ai') }}" class="mt-4 inline-flex h-9 items-center rounded-xl bg-navy-900 px-4 text-xs font-semibold text-white hover:bg-navy-700">
                        Mulai dengan AI Assistant
                    </a>
                </div>
            @endif
        </div>

        {{-- Right: Next Appointment & Recent Activity --}}
        <div class="space-y-6">
            {{-- Next Appointment Card --}}
            <div class="rounded-2xl border border-line bg-white p-6 shadow-card">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-base font-bold text-navy-900">Next Appointment</h2>
                    <a href="{{ route('client.appointments') }}" class="text-xs font-bold text-gold-600 hover:underline">Jadwal →</a>
                </div>

                @if(!empty($nextAppointment))
                    <div class="rounded-xl border border-line bg-azure-50/60 p-4">
                        <p class="text-sm font-bold text-navy-900">
                            {{ data_get($nextAppointment, 'lawyer_name') ?? data_get($nextAppointment, 'title') ?? 'Scheduled Consultation' }}
                        </p>
                        <p class="mt-1 text-xs text-mute">
                            {{ data_get($nextAppointment, 'scheduled_label') ?? data_get($nextAppointment, 'date_label') ?? data_get($nextAppointment, 'scheduled_at') ?? 'Confirmed Schedule' }}
                        </p>
                        <span class="mt-3 inline-flex rounded-full bg-green-50 px-2.5 py-0.5 text-[11px] font-semibold capitalize text-green-700">
                            {{ data_get($nextAppointment, 'status', 'confirmed') }}
                        </span>
                    </div>
                @else
                    <p class="text-xs text-mute">Belum ada jadwal pertemuan mendatang.</p>
                    <a href="{{ route('client.consultations') }}" class="mt-3 inline-flex h-9 items-center rounded-xl border border-line bg-white px-3.5 text-xs font-semibold text-navy-900 hover:bg-navy-50">
                        + Jadwalkan Konsultasi
                    </a>
                @endif
            </div>

            {{-- Recent Activity Card --}}
            <div class="rounded-2xl border border-line bg-white p-6 shadow-card">
                <h2 class="mb-3 text-base font-bold text-navy-900">Recent Activity</h2>
                @if(isset($recentActivities) && $recentActivities->isNotEmpty())
                    <ul class="space-y-3">
                        @foreach($recentActivities as $act)
                            <li class="border-b border-line pb-2.5 last:border-b-0 last:pb-0">
                                <p class="text-xs font-bold text-navy-900">{{ $act->title }}</p>
                                <p class="mt-0.5 text-[11px] text-mute">{{ $act->meta }}</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-xs text-mute">Belum ada aktivitas terbaru.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection