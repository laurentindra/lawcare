<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ClientDocument;
use App\Models\ClientNotification;
use App\Models\Consultation;
use App\Models\LegalArticle;
use App\Models\LegalCase;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class OverviewController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $stats = [
            'active_cases'           => LegalCase::where('user_id', $userId)->whereIn('status', ['open', 'in_progress'])->count(),
            'upcoming_consultations' => Consultation::where('user_id', $userId)->whereIn('status', ['pending', 'confirmed'])->where('scheduled_at', '>=', now())->count(),
            'documents_count'        => ClientDocument::where('user_id', $userId)->count(),
            'unpaid_total'           => Payment::where('user_id', $userId)->where('status', 'unpaid')->sum('amount'),
        ];

        $recentCases = LegalCase::where('user_id', $userId)->latest()->take(4)->get();
        $upcomingAppointments = Appointment::where('user_id', $userId)
            ->where('status', 'upcoming')
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->take(4)
            ->get();
        $nextConsultation = Consultation::where('user_id', $userId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->first();
        $notifications = ClientNotification::where('user_id', $userId)->latest()->take(4)->get();
        $latestNews = LegalArticle::where('type', 'news')->latest('published_at')->take(3)->get();

        return view('client.dashboard', compact(
            'stats', 'recentCases', 'upcomingAppointments', 'nextConsultation', 'notifications', 'latestNews'
        ));
    }
}