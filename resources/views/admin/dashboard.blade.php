@extends('layouts.admin')

@section('title', 'Platform Overview — Admin Console')
@section('breadcrumb', 'Overview')

@section('content')
<div class="space-y-6">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="t-page">Platform overview</h1>
            <p class="mt-1 max-w-2xl text-sm text-mute">Health of the LawyerCare marketplace today. Figures marked live reflect real-time database records.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.export') }}" class="inline-flex h-10 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-xl border border-line bg-white px-4 text-sm font-semibold text-navy-900 transition hover:border-navy-300 hover:bg-navy-50">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 15V3"></path><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><path d="m7 10 5 5 5-5"></path></svg>
                Export report
            </a>
        </div>
    </div>

    <!-- KPI Row 1 -->
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-navy-50 text-navy-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><path d="M16 3.128a4 4 0 0 1 0 7.744"></path><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><circle cx="9" cy="7" r="4"></circle></svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Total users</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ number_format($stats['total_users']) }}</p>
                <p class="mt-0.5 text-xs font-semibold text-green-700">Live database count</p>
            </div>
        </div>

        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-azure-100 text-azure-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><path d="M16 3.128a4 4 0 0 1 0 7.744"></path><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><circle cx="9" cy="7" r="4"></circle></svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Total clients</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ number_format($stats['total_clients']) }}</p>
            </div>
        </div>

        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold-100 text-gold-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m14 13-8.381 8.38a1 1 0 0 1-3.001-3l8.384-8.381"></path><path d="m16 16 6-6"></path><path d="m21.5 10.5-8-8"></path><path d="m8 8 6-6"></path><path d="m8.5 7.5 8 8"></path></svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Total lawyers</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ number_format($stats['total_lawyers']) }}</p>
            </div>
        </div>

        <a href="{{ route('admin.verification') }}" class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card transition hover:border-navy-300">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-green-50 text-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"></path><path d="m16 9-5.5 5.5L8 12"></path></svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Pending verifications (live)</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $stats['pending_lawyers'] }}</p>
                <p class="mt-0.5 text-xs font-semibold text-green-700">Review within 2 days</p>
            </div>
        </a>
    </div>

    <!-- KPI Row 2 -->
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-navy-50 text-navy-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 17a2 2 0 0 1-2 2H6.828a2 2 0 0 0-1.414.586l-2.202 2.202A.71.71 0 0 1 2 21.286V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2z"></path></svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Total consultations</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ number_format($stats['total_consultations']) }}</p>
            </div>
        </div>

        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-green-50 text-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Completed consultations</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ number_format($stats['completed_consultations']) }}</p>
            </div>
        </div>

        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold-100 text-gold-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"></path><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"></path></svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Total transactions</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ number_format($stats['total_transactions']) }}</p>
            </div>
        </div>

        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-azure-100 text-azure-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"></path><path d="M12 9v4"></path><path d="M12 17h.01"></path></svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Open tickets / payment issues (live)</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $stats['open_tickets'] }} / {{ $stats['payment_issues'] }}</p>
            </div>
        </div>
    </div>

    <!-- Consultations Chart + Needs Attention -->
    <div class="grid gap-6 lg:grid-cols-[1.5fr_1fr]">
        <div class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <div class="mb-4 flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-[15px] font-bold">Consultations per day</h3>
                    <p class="mt-0.5 text-[13px] text-mute">Last 14 days</p>
                </div>
            </div>
            <div class="flex items-end gap-2" style="height: 182px;">
                @foreach ($dailyChart as $bar)
                    <div class="flex flex-1 flex-col items-center gap-1.5" title="{{ $bar['label'] }}: {{ $bar['count'] }} consultations">
                        <div class="group relative flex w-full flex-1 items-end">
                            <div class="w-full rounded-t-lg {{ $bar['count'] > 0 ? 'bg-navy-700' : 'bg-navy-100' }} transition group-hover:bg-gold-500"
                                 style="height: {{ $bar['pct'] }}%; min-height: 4px;"></div>
                        </div>
                        <span class="text-[11px] text-mute">{{ $bar['day'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <div class="mb-4 flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-[15px] font-bold">Needs attention</h3>
                </div>
            </div>
            <ul class="space-y-3 text-sm">
                <li>
                    <a href="{{ route('admin.verification') }}" class="flex items-center gap-3 rounded-xl border border-line p-3.5 hover:bg-navy-50">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-600" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"></path><path d="m16 9-5.5 5.5L8 12"></path></svg>
                        <span class="font-semibold">{{ $stats['pending_lawyers'] }} lawyer applications pending</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.dashboard') }}#consultations" class="flex items-center gap-3 rounded-xl border border-line p-3.5 hover:bg-navy-50">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-600" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"></path><path d="M12 9v4"></path><path d="M12 17h.01"></path></svg>
                        <span class="font-semibold">{{ $stats['pending_consultations'] }} requests awaiting lawyers</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.dashboard') }}#payments" class="flex items-center gap-3 rounded-xl border border-line p-3.5 hover:bg-navy-50">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-600" aria-hidden="true"><rect width="20" height="12" x="2" y="6" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg>
                        <span class="font-semibold">{{ $stats['payment_issues'] }} payment issues</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.dashboard') }}#support" class="flex items-center gap-3 rounded-xl border border-line p-3.5 hover:bg-navy-50">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gold-600" aria-hidden="true"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path><path d="m21.854 2.147-10.94 10.939"></path></svg>
                        <span class="font-semibold">{{ $stats['open_tickets'] }} open support tickets</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Platform Activity (Part 1 & Part 2) -->
    <div class="rounded-2xl border border-line bg-white shadow-card">
        <div class="border-b border-line px-5 py-4 font-bold">Platform activity</div>
        <ul class="divide-y divide-line">
            @forelse ($activities as $act)
                <li>
                    <a href="{{ $act['href'] }}" class="flex items-center gap-3 px-5 py-3.5 text-sm hover:bg-navy-50/50">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-navy-400" aria-hidden="true"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"></path></svg>
                        <span class="min-w-0 flex-1">
                            <b class="block">{{ $act['title'] }}</b>
                            <span class="text-xs text-mute">{{ $act['desc'] }}</span>
                        </span>
                        <span class="text-xs text-mute">{{ $act['time'] }}</span>
                    </a>
                </li>
            @empty
                <li class="px-5 py-8 text-center text-sm text-mute">No recent platform activity yet.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection