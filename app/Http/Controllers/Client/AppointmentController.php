<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\LegalCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::where('user_id', Auth::id())->with('legalCase');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $appointments = $query->orderBy('scheduled_at')->get();
        $cases = LegalCase::where('user_id', Auth::id())->orderBy('title')->get();

        return view('client.appointments.index', compact('appointments', 'cases'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:200',
            'type'             => 'required|in:consultation,court_hearing,mediation,document_signing,other',
            'legal_case_id'    => 'nullable|exists:legal_cases,id',
            'with_whom'        => 'nullable|string|max:150',
            'location_or_link' => 'nullable|string|max:255',
            'scheduled_at'     => 'required|date',
            'notes'            => 'nullable|string',
        ]);

        Appointment::create([
            ...$data,
            'user_id' => Auth::id(),
            'status'  => 'upcoming',
        ]);

        return back()->with('success', 'Agenda appointment berhasil ditambahkan.');
    }

    public function update(Request $request, Appointment $appointment)
    {
        abort_unless($appointment->user_id === Auth::id(), 403);

        $data = $request->validate([
            'title'            => 'sometimes|required|string|max:200',
            'scheduled_at'     => 'sometimes|required|date',
            'status'           => 'required|in:upcoming,completed,cancelled',
            'location_or_link' => 'nullable|string|max:255',
            'notes'            => 'nullable|string',
        ]);

        $appointment->update($data);

        return back()->with('success', 'Appointment berhasil diperbarui.');
    }

    public function destroy(Appointment $appointment)
    {
        abort_unless($appointment->user_id === Auth::id(), 403);
        $appointment->delete();

        return back()->with('success', 'Appointment dihapus.');
    }
}