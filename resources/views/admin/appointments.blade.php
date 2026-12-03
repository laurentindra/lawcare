@extends('layouts.admin')

@section('title', 'Appointment Management — Admin Console')
@section('breadcrumb', 'Appointment Management')

@section('content')
@php
    $tab = $tab ?? request('tab', 'all');

    $statusMeta = [
        'pending'     => ['label' => 'Pending',     'badge' => 'bg-orange-50 text-orange-700'],
        'confirmed'   => ['label' => 'Confirmed',   'badge' => 'bg-green-50 text-green-700'],
        'rescheduled' => ['label' => 'Rescheduled', 'badge' => 'bg-azure-100 text-navy-700'],
        'completed'   => ['label' => 'Completed',   'badge' => 'bg-green-50 text-green-700'],
        'cancelled'   => ['label' => 'Cancelled',   'badge' => 'bg-red-50 text-red-700'],
    ];
@endphp

<div>
    <!-- Page Header -->
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="t-page">Appointment Management</h1>
            <p class="mt-1 max-w-2xl text-sm text-mute">All offline bookings, disputes and rescheduling or cancellation issues.</p>
        </div>
    </div>

    <!-- 4 Summary Stat Cards -->
    <div class="mb-5 grid gap-4 sm:grid-cols-4">
        <!-- Pending -->
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold-100 text-gold-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 2v3"></path>
                    <path d="m17 16 5 5"></path>
                    <path d="m17 21 5-5"></path>
                    <path d="M21 12V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h8"></path>
                    <path d="M3 9h18"></path>
                    <path d="M8 2v3"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Pending</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $counts['pending'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Confirmed -->
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold-100 text-gold-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 2v3"></path>
                    <path d="m17 16 5 5"></path>
                    <path d="m17 21 5-5"></path>
                    <path d="M21 12V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h8"></path>
                    <path d="M3 9h18"></path>
                    <path d="M8 2v3"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Confirmed</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $counts['confirmed'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Rescheduled -->
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold-100 text-gold-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 2v3"></path>
                    <path d="m17 16 5 5"></path>
                    <path d="m17 21 5-5"></path>
                    <path d="M21 12V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h8"></path>
                    <path d="M3 9h18"></path>
                    <path d="M8 2v3"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Rescheduled</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $counts['rescheduled'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Cancelled -->
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-azure-100 text-azure-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 2v3"></path>
                    <path d="m17 16 5 5"></path>
                    <path d="m17 21 5-5"></path>
                    <path d="M21 12V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h8"></path>
                    <path d="M3 9h18"></path>
                    <path d="M8 2v3"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Cancelled</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $counts['cancelled'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="rounded-2xl border border-line bg-white shadow-card">
        <!-- Tabs: All bookings / Disputes / Rescheduling issues -->
        <div role="tablist" class="scroll-thin flex gap-1 overflow-x-auto border-b border-line px-3">
            <a href="{{ route('admin.appointments', ['tab' => 'all']) }}"
               role="tab"
               aria-selected="{{ $tab === 'all' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'all' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                All bookings
                @if ($tab === 'all')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>

            <a href="{{ route('admin.appointments', ['tab' => 'disputes']) }}"
               role="tab"
               aria-selected="{{ $tab === 'disputes' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'disputes' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Disputes
                @if ($tab === 'disputes')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>

            <a href="{{ route('admin.appointments', ['tab' => 'rescheduling']) }}"
               role="tab"
               aria-selected="{{ $tab === 'rescheduling' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'rescheduling' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Rescheduling issues
                @if ($tab === 'rescheduling')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>
        </div>

        <!-- Bookings Table -->
        <div class="scroll-thin overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead>
                    <tr class="border-b border-line text-xs font-semibold uppercase tracking-wide text-mute">
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Booking</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Client</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Lawyer</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">When</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Status</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appointments as $item)
                        @php
                            $meta = $statusMeta[$item->status] ?? $statusMeta['pending'];
                        @endphp
                        <tr class="border-b border-line/70 last:border-0 hover:bg-navy-50/40">
                            <td class="px-4 py-3.5 align-middle">
                                <div>
                                    <b>{{ $item->code }}</b>
                                    <p class="text-xs text-mute">{{ $item->case_code }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 align-middle">{{ $item->client_name }}</td>
                            <td class="px-4 py-3.5 align-middle">{{ $item->lawyer_name }}</td>
                            <td class="px-4 py-3.5 align-middle">{{ $item->when }}</td>
                            <td class="px-4 py-3.5 align-middle">
                                <span class="flex flex-wrap items-center gap-1.5">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $meta['badge'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        {{ $meta['label'] }}
                                    </span>
                                    @if ($item->has_dispute)
                                        <span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full bg-red-50 px-2 py-0.5 text-[11px] font-semibold text-red-700">Dispute</span>
                                    @endif
                                    @if ($item->reschedule_issue && $item->status !== 'rescheduled')
                                        <span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full bg-orange-50 px-2 py-0.5 text-[11px] font-semibold text-orange-700">Reschedule issue</span>
                                    @endif
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right align-middle">
                                <button type="button"
                                        onclick="openBookingModal({{ Js::from([
                                            'code'             => $item->code,
                                            'case_code'        => $item->case_code,
                                            'client_name'      => $item->client_name,
                                            'lawyer_name'      => $item->lawyer_name,
                                            'scheduled_input'  => $item->scheduled_input,
                                            'status'           => $item->status,
                                            'has_dispute'      => $item->has_dispute,
                                            'reschedule_issue' => $item->reschedule_issue,
                                            'admin_notes'      => $item->admin_notes,
                                            'updateUrl'        => route('admin.appointments.update', $item->id),
                                        ]) }})"
                                        class="inline-flex h-8 shrink-0 items-center justify-center gap-1.5 whitespace-nowrap rounded-xl border border-line bg-white px-3 text-[13px] font-semibold text-navy-900 transition hover:border-navy-300 hover:bg-navy-50">
                                    Manage
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-mute">
                                @if ($tab === 'disputes')
                                    No offline booking disputes reported.
                                @elseif ($tab === 'rescheduling')
                                    No rescheduling issues found.
                                @else
                                    No offline bookings recorded yet.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Manage Booking / Dispute / Rescheduling -->
<div id="booking-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy-950/60 p-4 backdrop-blur-xs">
    <div class="w-full max-w-lg rounded-2xl border border-line bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-line pb-3">
            <div>
                <h2 id="bm-title" class="text-lg font-bold text-navy-900">Booking Details</h2>
                <p id="bm-subtitle" class="text-xs text-mute"></p>
            </div>
            <button type="button" onclick="closeBookingModal()" class="text-xl leading-none text-mute hover:text-navy-900">&times;</button>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3 rounded-xl bg-paper p-3.5 text-xs">
            <div><span class="text-mute">Client:</span> <strong id="bm-client" class="block text-navy-900"></strong></div>
            <div><span class="text-mute">Lawyer:</span> <strong id="bm-lawyer" class="block text-navy-900"></strong></div>
        </div>

        <form id="booking-form" method="POST" class="mt-4 space-y-3.5">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                    <label class="text-xs font-semibold text-navy-900">Scheduled Date &amp; Time</label>
                    <input type="datetime-local" name="scheduled_at" id="bm-scheduled" required class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-xs font-semibold text-navy-900">Booking Status</label>
                    <select name="status" id="bm-status" class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm">
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="rescheduled">Rescheduled</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="space-y-2 pt-1">
                <label class="flex items-center gap-2 text-xs font-semibold text-navy-900">
                    <input type="checkbox" name="has_dispute" id="bm-dispute" value="1" class="h-4 w-4 rounded border-line text-navy-900">
                    Flag under Disputes tab
                </label>
                <label class="flex items-center gap-2 text-xs font-semibold text-navy-900">
                    <input type="checkbox" name="reschedule_issue" id="bm-reschedule" value="1" class="h-4 w-4 rounded border-line text-navy-900">
                    Flag under Rescheduling issues tab
                </label>
            </div>

            <div>
                <label class="text-xs font-semibold text-navy-900">Resolution / Issue Notes</label>
                <textarea name="admin_notes" id="bm-notes" rows="2" placeholder="Record dispute resolution or rescheduling notes..." class="mt-1 w-full rounded-xl border border-line p-3 text-sm"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeBookingModal()" class="h-10 rounded-xl border border-line px-4 text-sm font-semibold text-mute hover:text-navy-900">Cancel</button>
                <button type="submit" class="h-10 rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white hover:bg-navy-700">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openBookingModal(data) {
    document.getElementById('bm-title').textContent = data.code + ' · ' + data.case_code;
    document.getElementById('bm-subtitle').textContent = 'Offline Booking & Issue Resolution';
    document.getElementById('bm-client').textContent = data.client_name;
    document.getElementById('bm-lawyer').textContent = data.lawyer_name;
    document.getElementById('bm-scheduled').value = data.scheduled_input;
    document.getElementById('bm-status').value = data.status;
    document.getElementById('bm-dispute').checked = !!data.has_dispute;
    document.getElementById('bm-reschedule').checked = !!data.reschedule_issue;
    document.getElementById('bm-notes').value = data.admin_notes || '';
    document.getElementById('booking-form').action = data.updateUrl;

    const modal = document.getElementById('booking-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeBookingModal() {
    const modal = document.getElementById('booking-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
@endpush