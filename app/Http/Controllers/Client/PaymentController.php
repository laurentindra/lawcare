<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ClientNotification;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::where('user_id', Auth::id());

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $payments = $query->latest()->get();

        $summary = [
            'unpaid_total' => Payment::where('user_id', Auth::id())->where('status', 'unpaid')->sum('amount'),
            'paid_total'   => Payment::where('user_id', Auth::id())->where('status', 'paid')->sum('amount'),
            'unpaid_count' => Payment::where('user_id', Auth::id())->where('status', 'unpaid')->count(),
        ];

        return view('client.payments.index', compact('payments', 'summary'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'description'    => 'required|string|max:200',
            'amount'         => 'required|integer|min:10000',
            'payment_method' => 'required|in:virtual_account,qris,bank_transfer,credit_card',
            'due_date'       => 'nullable|date',
        ]);

        Payment::create([
            ...$data,
            'user_id'        => Auth::id(),
            'invoice_number' => 'INV-' . date('Ym') . '-' . strtoupper(substr(uniqid(), -5)),
            'status'         => 'unpaid',
            'due_date'       => $data['due_date'] ?? now()->addDays(3)->toDateString(),
        ]);

        return back()->with('success', 'Invoice baru berhasil dibuat.');
    }

    public function pay(Request $request, Payment $payment)
    {
        abort_unless($payment->user_id === Auth::id(), 403);

        $request->validate([
            'payment_method' => 'nullable|in:virtual_account,qris,bank_transfer,credit_card',
        ]);

        $payment->update([
            'payment_method' => $request->input('payment_method', $payment->payment_method),
            'status'         => 'paid',
            'paid_at'        => now(),
        ]);

        ClientNotification::create([
            'user_id'    => Auth::id(),
            'title'      => 'Payment Received',
            'message'    => "Invoice {$payment->invoice_number} (Rp " . number_format($payment->amount, 0, ',', '.') . ") has been paid.",
            'category'   => 'payment',
            'action_url' => route('client.payments'),
        ]);

        return back()->with('success', "Pembayaran invoice {$payment->invoice_number} berhasil dikonfirmasi.");
    }
}