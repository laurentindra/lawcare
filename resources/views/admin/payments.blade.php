@extends('layouts.admin')

@section('title', 'Payment Management — Admin Console')
@section('breadcrumb', 'Payment Management')

@section('content')
@php
    $tab = $tab ?? request('tab', 'transactions');

    $statusMeta = [
        'successful'       => ['label' => 'Successful',       'badge' => 'bg-green-50 text-green-700'],
        'refund_completed' => ['label' => 'Refund Completed', 'badge' => 'bg-green-50 text-green-700'],
        'refund_requested' => ['label' => 'Refund Requested', 'badge' => 'bg-azure-100 text-navy-700'],
        'pending'          => ['label' => 'Pending',          'badge' => 'bg-orange-50 text-orange-700'],
        'failed'           => ['label' => 'Failed',           'badge' => 'bg-red-50 text-red-700'],
    ];
@endphp

<div>
    <!-- Page Header -->
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="t-page">Payment Management</h1>
            <p class="mt-1 max-w-2xl text-sm text-mute">Transactions, failed payments, refund requests and reports.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.payments.export') }}"
               class="inline-flex h-10 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-xl border border-line bg-white px-4 text-sm font-semibold text-navy-900 transition hover:border-navy-300 hover:bg-navy-50">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 15V3"></path>
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <path d="m7 10 5 5 5-5"></path>
                </svg>
                Export report
            </a>
        </div>
    </div>

    <!-- 4 Summary Stat Cards -->
    <div class="mb-5 grid gap-4 sm:grid-cols-4">
        <!-- Successful volume -->
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-green-50 text-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"></path>
                    <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Successful volume</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">Rp {{ number_format($stats['successful_volume'] ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Failed / expired -->
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold-100 text-gold-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"></path>
                    <path d="M12 9v4"></path>
                    <path d="M12 17h.01"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Failed / expired</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $stats['failed_count'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Refund requests -->
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-azure-100 text-azure-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
                    <path d="M21 3v5h-5"></path>
                    <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
                    <path d="M8 16H3v5"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Refund requests</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $stats['refund_count'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Payouts pending -->
        <div class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-navy-50 text-navy-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect width="20" height="12" x="2" y="6" rx="2"></rect>
                    <circle cx="12" cy="12" r="2"></circle>
                    <path d="M6 12h.01M18 12h.01"></path>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Payouts pending</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">Rp {{ number_format($stats['payouts_pending'] ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Main Card -->
    <div class="rounded-2xl border border-line bg-white shadow-card">
        <!-- Tabs: Transactions / Failed payments / Refund requests / Reports -->
        <div role="tablist" class="scroll-thin flex gap-1 overflow-x-auto border-b border-line px-3">
            <a href="{{ route('admin.payments', ['tab' => 'transactions']) }}"
               role="tab"
               aria-selected="{{ $tab === 'transactions' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'transactions' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Transactions
                @if ($tab === 'transactions')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>

            <a href="{{ route('admin.payments', ['tab' => 'failed']) }}"
               role="tab"
               aria-selected="{{ $tab === 'failed' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'failed' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Failed payments
                @if ($tab === 'failed')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>

            <a href="{{ route('admin.payments', ['tab' => 'refunds']) }}"
               role="tab"
               aria-selected="{{ $tab === 'refunds' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'refunds' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Refund requests
                @if ($tab === 'refunds')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>

            <a href="{{ route('admin.payments', ['tab' => 'reports']) }}"
               role="tab"
               aria-selected="{{ $tab === 'reports' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'reports' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Reports
                @if ($tab === 'reports')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>
        </div>

        @if ($tab === 'reports')
            <!-- Financial Reports Breakdown -->
            <div class="p-6">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-navy-900">Settlement &amp; Channel Summary</h2>
                        <p class="text-xs text-mute">Breakdown of successful consultation volume by payment method.</p>
                    </div>
                    <a href="{{ route('admin.payments.export') }}"
                       class="inline-flex h-9 items-center gap-2 rounded-xl bg-navy-900 px-3.5 text-xs font-semibold text-white hover:bg-navy-700">
                        Download CSV Ledger
                    </a>
                </div>

                <div class="overflow-x-auto rounded-xl border border-line">
                    <table class="w-full min-w-[500px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-line bg-paper text-xs font-semibold uppercase tracking-wide text-mute">
                                <th class="px-4 py-3">Payment Channel</th>
                                <th class="px-4 py-3">Transactions</th>
                                <th class="px-4 py-3 text-right">Settled Volume</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($methodBreakdown as $row)
                                <tr class="border-b border-line/70 last:border-0">
                                    <td class="px-4 py-3 font-medium text-navy-900">{{ $row['method'] }}</td>
                                    <td class="px-4 py-3 text-mute">{{ $row['count'] }}</td>
                                    <td class="px-4 py-3 text-right font-bold text-navy-900">Rp {{ number_format($row['total'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-10 text-center text-sm text-mute">No settled payment records available for reporting.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <!-- Transactions / Failed / Refunds Table -->
            <div class="scroll-thin overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold uppercase tracking-wide text-mute">
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Transaction</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">User</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Amount</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Method</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Status</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $item)
                            @php
                                $meta = $statusMeta[$item->status] ?? $statusMeta['successful'];
                            @endphp
                            <tr class="border-b border-line/70 last:border-0 hover:bg-navy-50/40">
                                <td class="px-4 py-3.5 align-middle">
                                    <div>
                                        <b>{{ $item->code }}</b>
                                        <p class="text-xs text-mute">{{ $item->service_type }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 align-middle">{{ $item->user_name }}</td>
                                <td class="px-4 py-3.5 align-middle"><b>Rp {{ number_format($item->amount, 0, ',', '.') }}</b></td>
                                <td class="px-4 py-3.5 align-middle">{{ $item->method }}</td>
                                <td class="px-4 py-3.5 align-middle">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $meta['badge'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        {{ $meta['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right align-middle">
                                    <button type="button"
                                            onclick="openPaymentModal({{ Js::from([
                                                'code'          => $item->code,
                                                'service_type'  => $item->service_type,
                                                'user_name'     => $item->user_name,
                                                'amount_fmt'    => 'Rp ' . number_format($item->amount, 0, ',', '.'),
                                                'method'        => $item->method,
                                                'status'        => $item->status,
                                                'payout_status' => $item->payout_status,
                                                'admin_notes'   => $item->admin_notes,
                                                'updateUrl'     => route('admin.payments.update', $item->id),
                                            ]) }})"
                                            class="inline-flex h-8 shrink-0 items-center justify-center gap-1.5 whitespace-nowrap rounded-xl border border-line bg-white px-3 text-[13px] font-semibold text-navy-900 transition hover:border-navy-300 hover:bg-navy-50">
                                        Manage
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center text-sm text-mute">
                                    @if ($tab === 'failed')
                                        No failed or expired payments found.
                                    @elseif ($tab === 'refunds')
                                        No refund requests found.
                                    @else
                                        No payment transactions recorded yet.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- Modal: Manage Transaction / Refund / Payout -->
<div id="payment-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy-950/60 p-4 backdrop-blur-xs">
    <div class="w-full max-w-lg rounded-2xl border border-line bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-line pb-3">
            <div>
                <h2 id="pm-title" class="text-lg font-bold text-navy-900">Transaction Details</h2>
                <p id="pm-service" class="text-xs text-mute"></p>
            </div>
            <button type="button" onclick="closePaymentModal()" class="text-xl leading-none text-mute hover:text-navy-900">&times;</button>
        </div>

        <div class="mt-4 grid grid-cols-3 gap-3 rounded-xl bg-paper p-3.5 text-xs">
            <div><span class="text-mute">User:</span> <strong id="pm-user" class="block text-navy-900"></strong></div>
            <div><span class="text-mute">Amount:</span> <strong id="pm-amount" class="block text-navy-900"></strong></div>
            <div><span class="text-mute">Method:</span> <strong id="pm-method" class="block text-navy-900"></strong></div>
        </div>

        <form id="payment-form" method="POST" class="mt-4 space-y-3.5">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                    <label class="text-xs font-semibold text-navy-900">Payment Status</label>
                    <select name="status" id="pm-status" class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm">
                        <option value="successful">Successful</option>
                        <option value="pending">Pending</option>
                        <option value="failed">Failed</option>
                        <option value="refund_requested">Refund Requested</option>
                        <option value="refund_completed">Refund Completed</option>
                    </select>
                </div>

                <div>
                    <label class="text-xs font-semibold text-navy-900">Advocate Payout Status</label>
                    <select name="payout_status" id="pm-payout" class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm">
                        <option value="pending">Pending Payout</option>
                        <option value="disbursed">Disbursed</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="text-xs font-semibold text-navy-900">Audit / Refund Notes</label>
                <textarea name="admin_notes" id="pm-notes" rows="2" placeholder="Optional refund reason or settlement reference..." class="mt-1 w-full rounded-xl border border-line p-3 text-sm"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closePaymentModal()" class="h-10 rounded-xl border border-line px-4 text-sm font-semibold text-mute hover:text-navy-900">Cancel</button>
                <button type="submit" class="h-10 rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white hover:bg-navy-700">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openPaymentModal(data) {
    document.getElementById('pm-title').textContent = data.code;
    document.getElementById('pm-service').textContent = data.service_type;
    document.getElementById('pm-user').textContent = data.user_name;
    document.getElementById('pm-amount').textContent = data.amount_fmt;
    document.getElementById('pm-method').textContent = data.method;
    document.getElementById('pm-status').value = data.status;
    document.getElementById('pm-payout').value = data.payout_status;
    document.getElementById('pm-notes').value = data.admin_notes || '';
    document.getElementById('payment-form').action = data.updateUrl;

    const modal = document.getElementById('payment-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closePaymentModal() {
    const modal = document.getElementById('payment-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
@endpush