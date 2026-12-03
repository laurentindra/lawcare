<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\LegalCheck;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LegalCheckController extends Controller
{
    public function index()
    {
        $history = Auth::check()
            ? LegalCheck::where('user_id', Auth::id())->latest()->get()
            : collect();

        $guestResult = session('guest_legal_check');

        return view('client.legal-check.index', compact('history', 'guestResult'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'area'                 => 'required|in:employment,property,business,family,consumer',
            'title'                => 'required|string|max:180',
            'has_written_contract' => 'required|in:yes,no',
            'has_evidence'         => 'required|in:yes,partial,no',
            'financial_impact'     => 'required|in:low,medium,high',
            'deadline_urgent'      => 'required|in:yes,no',
            'other_party_lawyer'   => 'required|in:yes,no',
        ]);

        $score = 20;
        if ($data['has_written_contract'] === 'no') $score += 20;
        if ($data['has_evidence'] === 'no') $score += 20;
        elseif ($data['has_evidence'] === 'partial') $score += 10;
        if ($data['financial_impact'] === 'high') $score += 20;
        elseif ($data['financial_impact'] === 'medium') $score += 10;
        if ($data['deadline_urgent'] === 'yes') $score += 10;
        if ($data['other_party_lawyer'] === 'yes') $score += 10;
        $score = min(100, $score);

        $riskLevel = $score >= 70 ? 'high' : ($score >= 45 ? 'medium' : 'low');

        $recommendation = match ($riskLevel) {
            'high'   => 'Risiko hukum tergolong TINGGI. Disarankan segera konsultasi dengan advokat spesialis, amankan seluruh bukti tertulis/digital, dan hindari menandatangani dokumen apa pun sebelum ditinjau kuasa hukum.',
            'medium' => 'Risiko hukum MENENGAH. Lengkapi kronologi dan bukti pendukung, lalu gunakan AI Assistant atau konsultasi awal untuk menyusun langkah negosiasi/somasi.',
            default  => 'Risiko hukum relatif RENDAH. Kamu dapat mulai dengan mempelajari panduan terkait di Legal Library dan mendokumentasikan komunikasi secara tertulis.',
        };

        $payload = [
            'area'           => $data['area'],
            'title'          => $data['title'],
            'answers'        => $data,
            'score'          => $score,
            'risk_level'     => $riskLevel,
            'recommendation' => $recommendation,
        ];

        if (Auth::check()) {
            LegalCheck::create(['user_id' => Auth::id(), ...$payload]);
            return back()->with('success', 'Analisis Legal Check selesai dan tersimpan di riwayat akun kamu.');
        }

        return back()->with('guest_legal_check', $payload)
            ->with('success', 'Analisis Legal Check selesai! Masuk ke akun jika ingin menyimpan hasil ini atau membuat kasus.');
    }

    public function destroy(LegalCheck $legalCheck)
    {
        abort_unless($legalCheck->user_id === Auth::id(), 403);
        $legalCheck->delete();

        return back()->with('success', 'Riwayat Legal Check dihapus.');
    }
}