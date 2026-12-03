@extends('layouts.admin')

@section('title', 'Consultation Monitoring — Admin Console')
@section('breadcrumb', 'Consultation Monitoring')

@section('content')
@php
    $tab    = $tab ?? request('tab', 'records');
    $status = $status ?? request('status', 'all');

    $statusMeta = [
        'waiting'   => ['label' => 'Waiting for Lawyer', 'badge' => 'bg-orange-50 text-orange-700'],
        'accepted'  => ['label' => 'Accepted',           'badge' => 'bg-azure-100 text-navy-700'],
        'active'    => ['label' => 'Active',             'badge' => 'bg-green-50 text-green-700'],
        'completed' => ['label' => 'Completed',          'badge' => 'bg-green-50 text-green-700'],
        'rejected'  => ['label' => 'Rejected',           'badge' => 'bg-red-50 text-red-700'],
        'cancelled' => ['label' => 'Cancelled',          'badge' => 'bg-red-50 text-red-700'],
    ];

    $pills = [
        'all'       => 'All',
        'waiting'   => 'Waiting for Lawyer',
        'accepted'  => 'Accepted',
        'active'    => 'Active',
        'completed' => 'Completed',
        'rejected'  => 'Rejected',
        'cancelled' => 'Cancelled',
    ];
@endphp

<div>
    <!-- Page Header -->
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="t-page">Consultation Monitoring</h1>
            <p class="mt-1 max-w-2xl text-sm text-mute">Records, status and reports. Message content is private; metadata only unless an audit is justified and logged.</p>
        </div>
    </div>

    <!-- Main Card -->
    <div class="rounded-2xl border border-line bg-white shadow-card">
        <!-- Tabs: Records / Reports -->
        <div role="tablist" class="scroll-thin flex gap-1 overflow-x-auto border-b border-line px-3">
            <a href="{{ route('admin.consultations', ['tab' => 'records', 'status' => 'all']) }}"
               role="tab"
               aria-selected="{{ $tab === 'records' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'records' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Records
                @if ($tab === 'records')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>

            <a href="{{ route('admin.consultations', ['tab' => 'reports', 'status' => 'all']) }}"
               role="tab"
               aria-selected="{{ $tab === 'reports' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'reports' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Reports
                @if ($tab === 'reports')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>
        </div>

        <!-- Filter Pills -->
        <div class="border-b border-line p-4">
            <div class="scroll-thin flex gap-2 overflow-x-auto pb-1">
                @foreach ($pills as $key => $label)
                    <a href="{{ route('admin.consultations', ['tab' => $tab, 'status' => $key]) }}"
                       aria-pressed="{{ $status === $key ? 'true' : 'false' }}"
                       class="whitespace-nowrap rounded-full border px-3.5 py-1.5 text-[13px] font-semibold transition {{ $status === $key ? 'border-navy-900 bg-navy-900 text-white' : 'border-line bg-white text-mute hover:border-navy-300' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Table -->
        <div class="scroll-thin overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead>
                    <tr class="border-b border-line text-xs font-semibold uppercase tracking-wide text-mute">
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Consultation</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Case</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Client</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Lawyer</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Type</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Status</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $item)
                        @php
                            $meta = $statusMeta[$item->status] ?? $statusMeta['waiting'];
                        @endphp
                        <tr class="border-b border-line/70 last:border-0 hover:bg-navy-50/40">
                            <td class="px-4 py-3.5 align-middle">
                                <div>
                                    <b>{{ $item->code }}</b>
                                    @if ($item->is_reported)
                                        <span class="ml-1.5 inline-flex items-center rounded-md bg-red-50 px-1.5 py-0.5 text-[10px] font-bold text-red-700">Reported</span>
                                    @endif
                                    <p class="text-xs text-mute">{{ $item->topic }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 align-middle">{{ $item->case_code }}</td>
                            <td class="px-4 py-3.5 align-middle">{{ $item->client_name }}</td>
                            <td class="px-4 py-3.5 align-middle">{{ $item->lawyer_name }}</td>
                            <td class="px-4 py-3.5 align-middle">{{ $item->type }}</td>
                            <td class="px-4 py-3.5 align-middle">
                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $meta['badge'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                    {{ $meta['label'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 align-middle">
                                <button type="button"
                                        onclick="openConsultationModal({{ Js::from([
                                            'code'          => $item->code,
                                            'case_code'     => $item->case_code,
                                            'topic'         => $item->topic,
                                            'client_name'   => $item->client_name,
                                            'lawyer_name'   => $item->lawyer_name,
                                            'type'          => $item->type,
                                            'status'        => $item->status,
                                            'is_reported'   => $item->is_reported,
                                            'report_reason' => $item->report_reason ?? '',
                                            'admin_notes'   => $item->admin_notes ?? '',
                                            'created_at'    => $item->created_at,
                                            'actionUrl'     => route('admin.consultations.update', $item->id),
                                        ]) }})"
                                        class="inline-flex h-8 shrink-0 items-center justify-center gap-1.5 whitespace-nowrap rounded-xl border border-line bg-white px-3 text-[13px] font-semibold text-navy-900 transition hover:border-navy-300 hover:bg-navy-50 disabled:pointer-events-none disabled:opacity-50">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    Details
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-sm text-mute">
                                {{ $tab === 'reports' ? 'No consultation reports flagged for review.' : 'No consultation records found for this filter.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Consultation Metadata & Audit -->
<div id="consultation-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy-950/60 p-4 backdrop-blur-xs">
    <div class="w-full max-w-lg rounded-2xl border border-line bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-line pb-3">
            <div>
                <h2 id="cm-title" class="text-lg font-bold text-navy-900">Consultation Metadata</h2>
                <p id="cm-subtitle" class="text-xs text-mute"></p>
            </div>
            <button type="button" onclick="closeConsultationModal()" class="text-xl leading-none text-mute hover:text-navy-900">&times;</button>
        </div>

        <div class="mt-4 space-y-3 rounded-xl bg-paper p-4 text-xs text-navy-800">
            <div class="grid grid-cols-2 gap-3">
                <div><span class="text-mute">Client:</span> <strong id="cm-client" class="block text-navy-900"></strong></div>
                <div><span class="text-mute">Advocate:</span> <strong id="cm-lawyer" class="block text-navy-900"></strong></div>
                <div><span class="text-mute">Session Channel:</span> <strong id="cm-type" class="block text-navy-900"></strong></div>
                <div><span class="text-mute">Created At:</span> <strong id="cm-date" class="block text-navy-900"></strong></div>
            </div>
            <div>
                <span class="text-mute">Topic Summary:</span>
                <p id="cm-topic" class="mt-0.5 font-semibold text-navy-900"></p>
            </div>
            <p class="rounded-lg border border-line bg-white px-3 py-2 text-[11px] text-mute">
                Privacy Policy: Private message transcripts remain encrypted. Any status override or report flag is recorded in the admin audit log.
            </p>
        </div>

        <form id="consultation-form" method="POST" class="mt-4 space-y-3.5">
            @csrf
            @method('PATCH')

            <div>
                <label class="text-xs font-semibold text-navy-900">Session Status</label>
                <select name="status" id="cm-status" class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm">
                    <option value="waiting">Waiting for Lawyer</option>
                    <option value="accepted">Accepted</option>
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                    <option value="rejected">Rejected</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_reported" id="cm-reported" value="1" class="h-4 w-4 rounded border-line text-navy-900">
                <label for="cm-reported" class="text-xs font-semibold text-navy-900">Flag under Reports tab for compliance audit</label>
            </div>

            <div>
                <label class="text-xs font-semibold text-navy-900">Report Reason / Audit Justification</label>
                <textarea name="report_reason" id="cm-report-reason" rows="2" placeholder="Describe incident report or audit justification..." class="mt-1 w-full rounded-xl border border-line p-3 text-sm"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeConsultationModal()" class="h-10 rounded-xl border border-line px-4 text-sm font-semibold text-mute hover:text-navy-900">Cancel</button>
                <button type="submit" class="h-10 rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white hover:bg-navy-700">Save Audit</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openConsultationModal(data) {
    document.getElementById('cm-title').textContent = data.code + ' · Case ' + data.case_code;
    document.getElementById('cm-subtitle').textContent = 'Metadata & Compliance Audit';
    document.getElementById('cm-client').textContent = data.client_name;
    document.getElementById('cm-lawyer').textContent = data.lawyer_name;
    document.getElementById('cm-type').textContent = data.type;
    document.getElementById('cm-date').textContent = data.created_at;
    document.getElementById('cm-topic').textContent = data.topic;
    document.getElementById('cm-status').value = data.status;
    document.getElementById('cm-reported').checked = !!data.is_reported;
    document.getElementById('cm-report-reason').value = data.report_reason || '';
    document.getElementById('consultation-form').action = data.actionUrl;

    const modal = document.getElementById('consultation-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeConsultationModal() {
    const modal = document.getElementById('consultation-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
@endpush