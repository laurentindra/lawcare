<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ClientNotification;
use App\Models\Consultation;
use App\Models\LegalCase;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $query = Consultation::where('user_id', Auth::id())->with('legalCase');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $consultations = $query->orderByDesc('scheduled_at')->get();
        $cases = LegalCase::where('user_id', Auth::id())->orderBy('title')->get();

        return view('client.consultations.index', compact('consultations', 'cases'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lawyer_name'      => 'required|string|max:150',
            'legal_case_id'    => 'nullable|exists:legal_cases,id',
            'topic'            => 'required|string|max:200',
            'mode'             => 'required|in:video,chat,in_person',
            'scheduled_at'     => 'required|date|after:now',
            'duration_minutes' => 'required|integer|in:30,45,60,90',
            'fee'              => 'nullable|integer|min:0',
            'notes'            => 'nullable|string',
        ]);

        $fee = $data['fee'] ?? ($data['duration_minutes'] * 7500);

        $consultation = Consultation::create([
            ...$data,
            'user_id'      => Auth::id(),
            'fee'          => $fee,
            'status'       => 'confirmed',
            'meeting_link' => $data['mode'] === 'video' ? 'https://meet.lawyercare.id/' . strtolower(substr(uniqid(), -6)) : null,
        ]);

        Appointment::create([
            'user_id'          => Auth::id(),
            'legal_case_id'    => $consultation->legal_case_id,
            'title'            => 'Consultation: ' . $consultation->topic,
            'type'             => 'consultation',
            'with_whom'        => $consultation->lawyer_name,
            'location_or_link' => $consultation->meeting_link ?? ucfirst($consultation->mode),
            'scheduled_at'     => $consultation->scheduled_at,
            'status'           => 'upcoming',
            'notes'            => $consultation->notes,
        ]);

        Payment::create([
            'user_id'         => Auth::id(),
            'consultation_id' => $consultation->id,
            'invoice_number'  => 'INV-' . date('Ym') . '-' . strtoupper(substr(uniqid(), -5)),
            'description'     => "Consultation ({$consultation->duration_minutes} min) — {$consultation->lawyer_name}",
            'amount'          => $fee,
            'payment_method'  => 'virtual_account',
            'status'          => 'unpaid',
            'due_date'        => now()->addDays(2)->toDateString(),
        ]);

        ClientNotification::create([
            'user_id'    => Auth::id(),
            'title'      => 'Consultation Booked',
            'message'    => "Session with {$consultation->lawyer_name} scheduled on " . $consultation->scheduled_at->format('d M Y, H:i'),
            'category'   => 'consultation',
            'action_url' => route('client.consultations'),
        ]);

        return back()->with('success', 'Konsultasi berhasil dijadwalkan & invoice otomatis dibuat di menu Payments.');
    }

    public function update(Request $request, Consultation $consultation)
    {
        abort_unless($consultation->user_id === Auth::id(), 403);

        $data = $request->validate([
            'scheduled_at' => 'required|date',
            'mode'         => 'required|in:video,chat,in_person',
            'status'       => 'required|in:pending,confirmed,completed,cancelled',
            'notes'        => 'nullable|string',
        ]);

        $consultation->update($data);

        return back()->with('success', 'Jadwal konsultasi berhasil diperbarui.');
    }

    public function cancel(Consultation $consultation)
    {
        abort_unless($consultation->user_id === Auth::id(), 403);
        $consultation->update(['status' => 'cancelled']);

        return back()->with('success', 'Konsultasi dibatalkan.');
    }

    public function review(Request $request, Consultation $consultation)
    {
        abort_unless($consultation->user_id === Auth::id(), 403);

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        $consultation->update([
            'rating' => $data['rating'],
            'review' => $data['review'],
            'status' => 'completed',
        ]);

        return back()->with('success', 'Terima kasih, ulasan untuk advokat telah disimpan.');
    }

    public function destroy(Consultation $consultation)
    {
        abort_unless($consultation->user_id === Auth::id(), 403);
        $consultation->delete();

        return back()->with('success', 'Riwayat konsultasi dihapus.');
    }
}