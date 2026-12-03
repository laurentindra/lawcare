@extends('layouts.admin')

@section('title', 'Reports & Analytics — Admin Console')
@section('breadcrumb', 'Reports & Analytics')

@section('content')
@php
    $range = $range ?? (int) request('range', 30);
@endphp

<style>
    .reports-kpi-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1rem;
    }
    @media (min-width: 640px) {
        .reports-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 1280px) {
        .reports-kpi-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    .reports-charts-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.5rem;
    }
    @media (min-width: 1024px) {
        .reports-charts-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .reports-span-full {
            grid-column: span 2 / span 2;
        }
    }
</style>

<div>
    <!-- Page Header & Range Filter -->
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="t-page">Reports &amp; Analytics</h1>
            <p class="mt-1 max-w-2xl text-sm text-mute">Marketplace performance, bookings, transactions and AI quality.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <form method="GET" action="{{ route('admin.reports') }}">
                <select name="range"
                        aria-label="Range"
                        onchange="this.form.submit()"
                        style="width: 11rem;"
                        class="h-10 appearance-none rounded-xl border border-line bg-white bg-[url(&quot;data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2716%27 height=%2716%27 fill=%27none%27 stroke=%27%235d6678%27 stroke-width=%272%27%3E%3Cpath d=%27m4 6 4 4 4-4%27/%3E%3C/svg%3E&quot;)] bg-[length:16px] bg-[right_12px_center] bg-no-repeat px-3.5 pr-9 text-sm text-ink transition focus:border-navy-400 focus:outline-none">
                    <option value="7" {{ $range === 7 ? 'selected' : '' }}>Last 7 days</option>
                    <option value="30" {{ $range === 30 ? 'selected' : '' }}>Last 30 days</option>
                    <option value="90" {{ $range === 90 ? 'selected' : '' }}>Last 90 days</option>
                </select>
            </form>
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="reports-kpi-grid mb-6">
        <!-- New signups -->
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-navy-50 text-navy-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">New signups</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ number_format($newSignups, 0, ',', '.') }}</p>
                @if (!empty($signupsGrowth))
                    <p class="mt-0.5 text-xs font-semibold text-green-700">{{ $signupsGrowth }}</p>
                @endif
            </div>
        </div>

        <!-- AI-to-booking rate -->
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold-100 text-gold-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 8V4H8"></path>
                    <rect width="16" height="12" x="4" y="8" rx="2"></rect>
                    <path d="M2 14h2"></path>
                    <path d="M20 14h2"></path>
                    <path d="M15 13v2"></path>
                    <path d="M9 13v2"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">AI-to-booking rate</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $aiConversionRate }}</p>
            </div>
        </div>

        <!-- Avg. satisfaction -->
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-green-50 text-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="m16 9-5.5 5.5L8 12"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Avg. satisfaction</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $avgSatisfaction }}</p>
            </div>
        </div>

        <!-- Revenue -->
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-azure-100 text-azure-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"></path>
                    <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Revenue</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $revenueFormatted }}</p>
                @if (!empty($revenueGrowth))
                    <p class="mt-0.5 text-xs font-semibold text-green-700">{{ $revenueGrowth }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Analytics Grid -->
    <div class="reports-charts-grid">
        <!-- Chart 1: User growth -->
        <div class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <div class="mb-4 flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-[15px] font-bold text-navy-900">User growth</h3>
                    <p class="mt-0.5 text-[13px] text-mute">New users per month</p>
                </div>
            </div>

            <div class="flex items-end gap-2" style="height: 162px;">
                @foreach ($userGrowthChart as $bar)
                    <div class="flex flex-1 flex-col items-center gap-1.5" style="height: 100%;" title="{{ $bar['label'] }}: {{ $bar['count'] }} users">
                        <div class="group relative flex w-full flex-1 items-end">
                            <div class="w-full rounded-t-lg bg-navy-700 transition group-hover:bg-gold-500"
                                 style="height: {{ $bar['pct'] }}%; min-height: 4px;"></div>
                        </div>
                        <span class="text-[11px] text-mute">{{ $bar['month'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Chart 2: Transaction statistics -->
        <div class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <div class="mb-4 flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-[15px] font-bold text-navy-900">Transaction statistics</h3>
                    <p class="mt-0.5 text-[13px] text-mute">Value in Rp juta</p>
                </div>
            </div>

            <div class="flex items-end gap-2" style="height: 162px;">
                @foreach ($txStatsChart as $bar)
                    <div class="flex flex-1 flex-col items-center gap-1.5" style="height: 100%;" title="{{ $bar['label'] }}: {{ $bar['display'] }}">
                        <div class="group relative flex w-full flex-1 items-end">
                            <div class="w-full rounded-t-lg bg-navy-700 transition group-hover:bg-gold-500"
                                 style="height: {{ $bar['pct'] }}%; min-height: 4px;"></div>
                        </div>
                        <span class="text-[11px] text-mute">{{ $bar['month'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Card 3: Popular legal categories -->
        <div class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <div class="mb-4 flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-[15px] font-bold text-navy-900">Popular legal categories</h3>
                </div>
            </div>

            @forelse ($popularCategories as $cat)
                <div class="mb-3 last:mb-0">
                    <div class="mb-1 flex justify-between text-sm">
                        <span class="text-navy-900">{{ $cat->name }}</span>
                        <b class="text-navy-900">{{ number_format($cat->total, 0, ',', '.') }}</b>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-navy-50" role="progressbar" aria-valuenow="{{ $cat->pct }}">
                        <div class="h-full rounded-full bg-gold-400 transition-all" style="width: {{ $cat->pct }}%;"></div>
                    </div>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-mute">No consultation or lawyer specialty data recorded yet.</p>
            @endforelse
        </div>

        <!-- Card 4: Booking statistics -->
        <div class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <div class="mb-4 flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-[15px] font-bold text-navy-900">Booking statistics</h3>
                </div>
            </div>

            <dl class="divide-y divide-line">
                <div class="flex justify-between gap-4 py-2 text-sm">
                    <dt class="text-mute">Bookings created</dt>
                    <dd class="text-right font-semibold text-navy-900">{{ $bookingStats['created'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 text-sm">
                    <dt class="text-mute">Confirmed rate</dt>
                    <dd class="text-right font-semibold text-navy-900">{{ $bookingStats['confirmed_rate'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 text-sm">
                    <dt class="text-mute">Cancellation rate</dt>
                    <dd class="text-right font-semibold text-navy-900">{{ $bookingStats['cancel_rate'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 text-sm">
                    <dt class="text-mute">Reschedule rate</dt>
                    <dd class="text-right font-semibold text-navy-900">{{ $bookingStats['reschedule_rate'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 text-sm">
                    <dt class="text-mute">Double-booking incidents</dt>
                    <dd class="text-right font-semibold text-navy-900">{{ $bookingStats['double_bookings'] }}</dd>
                </div>
            </dl>
        </div>

        <!-- Card 5: Lawyer activity -->
        <div class="reports-span-full rounded-2xl border border-line bg-white shadow-card">
            <div class="border-b border-line px-5 py-4 font-bold text-navy-900">Lawyer activity</div>
            <div class="scroll-thin overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold uppercase tracking-wide text-mute">
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Lawyer</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Consultations (period)</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Avg. rating</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Median response</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lawyerActivity as $row)
                            <tr class="border-b border-line/70 last:border-0 hover:bg-navy-50/40">
                                <td class="px-4 py-3.5 align-middle font-medium text-navy-900">{{ $row->name }}</td>
                                <td class="px-4 py-3.5 align-middle text-navy-900">{{ $row->consultations }}</td>
                                <td class="px-4 py-3.5 align-middle text-navy-900">{{ $row->avg_rating }}</td>
                                <td class="px-4 py-3.5 align-middle text-navy-900">{{ $row->median_response }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding: 3rem 1rem; text-align: center;" class="text-sm text-mute">
                                    No registered lawyers found yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection