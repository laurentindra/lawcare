<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return match (Auth::user()->role) {
                'admin'  => redirect()->intended(route('admin.dashboard')),
                'lawyer' => redirect()->intended(route('lawyer.dashboard')),
                default  => redirect()->intended(route('client.dashboard')),
            };
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:150'],
            'email'            => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone'            => ['required', 'string', 'max:35'],
            'role'             => ['nullable', 'in:client,lawyer'],
            'specialty'        => ['nullable', 'string', 'max:120'],
            'firm_name'        => ['nullable', 'string', 'max:150'],
            'city'             => ['nullable', 'string', 'max:100'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:60'],
            'consultation_fee' => ['nullable', 'integer', 'min:0'],
            'bio'              => ['nullable', 'string', 'max:2000'],
            'bar_organization' => ['nullable', 'string', 'max:80'],
            'license_number'   => ['nullable', 'string', 'max:100'],
            'credential_file'  => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'password'         => [
                'required',
                'confirmed',
                Password::min(8)->mixedCase()->numbers()->symbols(),
            ],
            'terms'            => ['accepted'],
        ], [
            'terms.accepted' => 'You must agree to the Terms and Privacy Policy.',
        ]);

        $role = $validated['role'] ?? 'client';

        $userData = [
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $role,
        ];

        if (Schema::hasColumn('users', 'phone')) {
            $userData['phone'] = $validated['phone'];
        }

        $user = User::create($userData);

        if ($role === 'lawyer' && Schema::hasTable('lawyer_profiles')) {
            $credentialPath = null;
            if ($request->hasFile('credential_file')) {
                $credentialPath = $request->file('credential_file')->store('lawyer-credentials', 'public');
            }

            $profileData = [
                'user_id'    => $user->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('lawyer_profiles', 'specialty')) {
                $profileData['specialty'] = $validated['specialty'] ?: 'Civil & Commercial Law';
            }
            if (Schema::hasColumn('lawyer_profiles', 'firm_name')) {
                $profileData['firm_name'] = $validated['firm_name'] ?? null;
            }
            if (Schema::hasColumn('lawyer_profiles', 'city')) {
                $profileData['city'] = $validated['city'] ?? 'Jakarta';
            }
            if (Schema::hasColumn('lawyer_profiles', 'experience_years')) {
                $profileData['experience_years'] = (int) ($validated['experience_years'] ?? 1);
            }
            if (Schema::hasColumn('lawyer_profiles', 'consultation_fee')) {
                $profileData['consultation_fee'] = (int) ($validated['consultation_fee'] ?? 350000);
            } elseif (Schema::hasColumn('lawyer_profiles', 'hourly_rate')) {
                $profileData['hourly_rate'] = (int) ($validated['consultation_fee'] ?? 350000);
            }
            if (Schema::hasColumn('lawyer_profiles', 'bio')) {
                $profileData['bio'] = $validated['bio'] ?? null;
            }
            if (Schema::hasColumn('lawyer_profiles', 'bar_organization')) {
                $profileData['bar_organization'] = $validated['bar_organization'] ?? 'PERADI';
            }
            if (Schema::hasColumn('lawyer_profiles', 'license_number')) {
                $profileData['license_number'] = $validated['license_number'] ?? null;
            } elseif (Schema::hasColumn('lawyer_profiles', 'nia_number')) {
                $profileData['nia_number'] = $validated['license_number'] ?? null;
            }
            if ($credentialPath && Schema::hasColumn('lawyer_profiles', 'credential_document')) {
                $profileData['credential_document'] = $credentialPath;
            }
            if (Schema::hasColumn('lawyer_profiles', 'is_verified')) {
                $profileData['is_verified'] = false;
            }

            DB::table('lawyer_profiles')->insert($profileData);
        }

        session()->put('client_profile_meta', [
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $role === 'lawyer'
            ? redirect()->route('lawyer.dashboard')
            : redirect()->route('client.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}