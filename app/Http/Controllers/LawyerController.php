<?php

namespace App\Http\Controllers;

use App\Models\LawyerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LawyerController extends Controller
{
    private function ensureLawyer(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'lawyer') {
            abort(403, 'Unauthorized access.');
        }
    }

    public function dashboard()
    {
        $this->ensureLawyer();

        $user = Auth::user();
        $profile = Schema::hasTable('lawyer_profiles')
            ? LawyerProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'specialty'        => 'General Practice',
                    'experience_years' => 1,
                    'is_verified'      => false,
                ]
            )
            : null;

        $consultations = collect();
        if (Schema::hasTable('consultations')) {
            $query = DB::table('consultations')->orderByDesc('id');
            if (Schema::hasColumn('consultations', 'lawyer_id')) {
                $query->where('lawyer_id', $user->id);
            } elseif ($profile && Schema::hasColumn('consultations', 'lawyer_profile_id')) {
                $query->where('lawyer_profile_id', $profile->id);
            }
            $consultations = $query->get();
        }

        $appointments = collect();
        if (Schema::hasTable('appointments')) {
            $query = DB::table('appointments')->orderByDesc('id');
            if (Schema::hasColumn('appointments', 'lawyer_id')) {
                $query->where('lawyer_id', $user->id);
            } elseif ($profile && Schema::hasColumn('appointments', 'lawyer_profile_id')) {
                $query->where('lawyer_profile_id', $profile->id);
            }
            $appointments = $query->get();
        }

        if (view()->exists('lawyer.dashboard')) {
            return view('lawyer.dashboard', compact('user', 'profile', 'consultations', 'appointments'));
        }

        return redirect()->route('home');
    }

    public function updateConsultationStatus(Request $request, int $consultation)
    {
        $this->ensureLawyer();

        $validated = $request->validate([
            'status' => ['required', 'in:pending,active,confirmed,completed,cancelled'],
        ]);

        if (Schema::hasTable('consultations')) {
            DB::table('consultations')
                ->where('id', $consultation)
                ->update([
                    'status'     => $validated['status'],
                    'updated_at' => now(),
                ]);
        }

        return back()->with('success', 'Consultation status updated.');
    }

    public function updateProfile(Request $request)
    {
        $this->ensureLawyer();

        $validated = $request->validate([
            'specialty'        => ['nullable', 'string', 'max:120'],
            'firm_name'        => ['nullable', 'string', 'max:150'],
            'city'             => ['nullable', 'string', 'max:100'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:60'],
            'consultation_fee' => ['nullable', 'integer', 'min:0'],
            'bio'              => ['nullable', 'string', 'max:2000'],
        ]);

        if (Schema::hasTable('lawyer_profiles')) {
            $update = ['updated_at' => now()];
            foreach (['specialty', 'firm_name', 'city', 'experience_years', 'consultation_fee', 'bio'] as $col) {
                if (array_key_exists($col, $validated) && Schema::hasColumn('lawyer_profiles', $col)) {
                    $update[$col] = $validated[$col];
                }
            }

            DB::table('lawyer_profiles')
                ->updateOrInsert(['user_id' => Auth::id()], $update);
        }

        return back()->with('success', 'Lawyer profile updated.');
    }
}