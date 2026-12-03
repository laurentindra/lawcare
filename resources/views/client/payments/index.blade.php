@extends('layouts.client')

@section('title', 'Payments')
@section('breadcrumb', 'Payments')

@section('content')
<div class="pb-16">
    <div class="mb-5">
        <h1 class="t-page">Payments & Invoices</h1>
        <p class="text-sm text-mute mt-1">Kelola tagihan konsultasi, metode pembayaran, dan riwayat transaksi.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
        <div class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <p class="text-xs font-semibold uppercase text-mute">Unpaid Invoices ({{ $summary['unpaid_count'] }})</p>
            <p class="text-2xl font-bold text-red-600 mt-1">Rp {{ number_format($summary['unpaid_total'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-line bg-white p-5 shadow-card">
            <p class="text-xs font-semibold uppercase text-mute">Total Paid</p>
            <p class="text-2xl font-bold text-green-700 mt-1">Rp {{ number_format($summary['paid_total'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-navy-900 bg-navy-900 p-5 text-white shadow-card">
            <p class="text-xs font-bold uppercase text-gold-300">Payment Channels</p>
            <p class="text-xs text-navy-100 mt-1.5">Virtual Account, QRIS, Bank Transfer, Credit Card</p>
        </div>
    </div>

    <div class="grid gap-5 lg:grid-cols-[1fr_380px]">
        <div class="rounded-2xl border border-line bg-white divide-y divide-line shadow-card">
            @forelse($payments as $pay)
                <div class="p-5 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="font-mono text-xs text-mute">{{ $pay->invoice_number }}</span>
                        <h3 class="font-bold text-navy-900">{{ $pay->description }}</h3>
                        <p class="text-sm font-bold text-navy-900 mt-1">Rp {{ number_format($pay->amount, 0, ',', '.') }}</p>
                        <p class="text-xs text-mute">Due: {{ optional($pay->due_date)->format('d M Y') ?? '-' }} @if($pay->paid_at)· Paid {{ $pay->paid_at->format('d M Y, H:i') }}@endif</p>
                    </div>

                    <div>
                        @if($pay->status === 'unpaid')
                            <form method="POST" action="{{ route('client.payments.pay', $pay) }}" class="flex items-center gap-2">
                                @csrf
                                <select name="payment_method" class="h-9 rounded-xl border border-line px-2.5 text-xs">
                                    <option value="virtual_account">Virtual Account</option>
                                    <option value="qris">QRIS</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="credit_card">Credit Card</option>
                                </select>
                                <button class="h-9 rounded-xl bg-navy-900 px-4 text-xs font-semibold text-white hover:bg-navy-700">Pay Now</button>
                            </form>
                        @else
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold uppercase text-green-700">{{ $pay->status }}</span>
                        @endif
                    </div>
                </div>
            @empty
                <p class="p-10 text-center text-sm text-mute">Belum ada invoice.</p>
            @endforelse
        </div>

        <div class="rounded-2xl border border-line bg-white p-5 shadow-card h-fit">
            <h2 class="font-bold text-navy-900 mb-4">+ Create Manual Invoice</h2>
            <form method="POST" action="{{ route('client.payments.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Deskripsi *</label>
                    <input type="text" name="description" required class="h-10 w-full rounded-xl border border-line px-3.5 text-sm" placeholder="Retainer Fee Review Kontrak">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Nominal (Rp) *</label>
                    <input type="number" name="amount" min="10000" required class="h-10 w-full rounded-xl border border-line px-3.5 text-sm" placeholder="500000">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Metode</label>
                    <select name="payment_method" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                        <option value="virtual_account">Virtual Account</option>
                        <option value="qris">QRIS</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="credit_card">Credit Card</option>
                    </select>
                </div>
                <button class="h-10 w-full rounded-xl bg-navy-900 font-semibold text-white hover:bg-navy-700">Create Invoice</button>
            </form>
        </div>
    </div>
</div>
@endsection