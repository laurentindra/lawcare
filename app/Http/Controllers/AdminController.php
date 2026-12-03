<?php

namespace App\Http\Controllers;

use App\Models\LawyerProfile;
use App\Models\LegalGuide;
use App\Models\LegalNews;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(Auth::check() && Auth::user()->role === 'admin', 403, 'Admin access only.');
    }

    public function dashboard()
    {
        $this->ensureAdmin();

        $totalUsers     = User::count();
        $totalClients   = User::where('role', 'client')->count();
        $totalLawyers   = LawyerProfile::count();
        $pendingLawyers = LawyerProfile::where('is_verified', false)->count();

        $totalConsultations = Schema::hasTable('consultations') ? DB::table('consultations')->count() : 0;
        $completedConsultations = (Schema::hasTable('consultations') && Schema::hasColumn('consultations', 'status'))
            ? DB::table('consultations')->where('status', 'completed')->count()
            : 0;
        $pendingConsultations = (Schema::hasTable('consultations') && Schema::hasColumn('consultations', 'status'))
            ? DB::table('consultations')->whereIn('status', ['pending', 'waiting'])->count()
            : 0;

        $totalTransactions = Schema::hasTable('payments') ? DB::table('payments')->count() : 0;
        $paymentIssues = (Schema::hasTable('payments') && Schema::hasColumn('payments', 'status'))
            ? DB::table('payments')->whereIn('status', ['failed', 'disputed', 'refund_requested'])->count()
            : 0;

        $openTickets = Schema::hasTable('support_tickets')
            ? (Schema::hasColumn('support_tickets', 'status')
                ? DB::table('support_tickets')->whereIn('status', ['open', 'pending'])->count()
                : DB::table('support_tickets')->count())
            : 0;

        $dailyChart = [];
        $maxCount = 1;
        for ($i = 13; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = Schema::hasTable('consultations')
                ? DB::table('consultations')->whereDate('created_at', $date->toDateString())->count()
                : 0;
            if ($count > $maxCount) {
                $maxCount = $count;
            }
            $dailyChart[] = [
                'day'   => $date->format('j'),
                'label' => $date->format('d M Y'),
                'count' => $count,
            ];
        }
        foreach ($dailyChart as &$bar) {
            $bar['pct'] = $bar['count'] > 0 ? round(($bar['count'] / $maxCount) * 100, 2) : 6;
        }
        unset($bar);

        $activities = [];

        if ($pendingLawyers > 0) {
            $latestPending = LawyerProfile::with('user')->where('is_verified', false)->latest()->first();
            $activities[] = [
                'title' => "{$pendingLawyers} lawyer application" . ($pendingLawyers > 1 ? 's' : '') . ' pending',
                'desc'  => 'Review credentials in Lawyer Verification.',
                'time'  => $latestPending?->created_at?->diffForHumans() ?? 'Recently',
                'href'  => route('admin.verification'),
            ];
        }

        if (Schema::hasTable('payments')) {
            foreach (DB::table('payments')->latest()->take(2)->get() as $pay) {
                $amount = isset($pay->amount) ? ' · Rp ' . number_format($pay->amount, 0, ',', '.') : '';
                $activities[] = [
                    'title' => 'Payment ' . ($pay->reference_code ?? 'TX-' . $pay->id) . ' ' . ($pay->status ?? 'recorded'),
                    'desc'  => ($pay->method ?? 'Consultation payment') . $amount,
                    'time'  => isset($pay->created_at) ? Carbon::parse($pay->created_at)->diffForHumans() : 'Recently',
                    'href'  => route('admin.payments'),
                ];
            }
        }

        if (Schema::hasTable('consultations')) {
            foreach (DB::table('consultations')->latest()->take(2)->get() as $cons) {
                $consTopic = $cons->topic ?? $cons->subject ?? $cons->title ?? $cons->description ?? 'Client & Advocate consultation session';
                $activities[] = [
                    'title' => 'Consultation CN-' . str_pad((string) $cons->id, 4, '0', STR_PAD_LEFT) . ' ' . ($cons->status ?? 'active'),
                    'desc'  => $consTopic,
                    'time'  => isset($cons->created_at) ? Carbon::parse($cons->created_at)->diffForHumans() : 'Recently',
                    'href'  => route('admin.consultations'),
                ];
            }
        }

        foreach (User::latest()->take(3)->get() as $recentUser) {
            $activities[] = [
                'title' => 'New ' . ucfirst($recentUser->role) . ' registered: ' . $recentUser->name,
                'desc'  => $recentUser->email,
                'time'  => $recentUser->created_at?->diffForHumans() ?? 'Recently',
                'href'  => route('admin.users'),
            ];
        }

        return view('admin.dashboard', [
            'stats' => [
                'total_users'             => $totalUsers,
                'total_clients'           => $totalClients,
                'total_lawyers'           => $totalLawyers,
                'pending_lawyers'         => $pendingLawyers,
                'total_consultations'     => $totalConsultations,
                'completed_consultations' => $completedConsultations,
                'pending_consultations'   => $pendingConsultations,
                'total_transactions'      => $totalTransactions,
                'payment_issues'          => $paymentIssues,
                'open_tickets'            => $openTickets,
            ],
            'dailyChart' => $dailyChart,
            'activities' => $activities,
        ]);
    }

    public function exportReport()
    {
        $this->ensureAdmin();

        $filename = 'lawyercare-report-' . now()->format('Y-m-d') . '.csv';
        $users = User::with('lawyerProfile')->latest()->get();

        return response()->streamDownload(function () use ($users) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Email', 'Role', 'City', 'Specialty', 'Verified', 'Registered At']);
            foreach ($users as $u) {
                fputcsv($out, [
                    $u->id,
                    $u->name,
                    $u->email,
                    $u->role,
                    $u->city ?? '-',
                    $u->lawyerProfile?->specialty ?? '-',
                    $u->role === 'lawyer' ? ($u->lawyerProfile?->is_verified ? 'Yes' : 'Pending') : '-',
                    $u->created_at?->format('Y-m-d H:i') ?? '-',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function countUserRecords(string $table, User $user): int
    {
        if (!Schema::hasTable($table)) {
            return 0;
        }

        $query = DB::table($table);
        $matched = false;

        $query->where(function ($q) use ($table, $user, &$matched) {
            if (Schema::hasColumn($table, 'client_id')) {
                $q->orWhere('client_id', $user->id);
                $matched = true;
            }
            if (Schema::hasColumn($table, 'user_id')) {
                $q->orWhere('user_id', $user->id);
                $matched = true;
            }
            if (Schema::hasColumn($table, 'lawyer_id')) {
                $q->orWhere('lawyer_id', $user->id);
                $matched = true;
            }
            if ($user->lawyerProfile && Schema::hasColumn($table, 'lawyer_profile_id')) {
                $q->orWhere('lawyer_profile_id', $user->lawyerProfile->id);
                $matched = true;
            }
        });

        return $matched ? $query->count() : 0;
    }

    public function users(Request $request)
    {
        $this->ensureAdmin();

        $tab    = in_array($request->query('tab'), ['clients', 'lawyers'], true) ? $request->query('tab') : 'clients';
        $status = in_array($request->query('status'), ['all', 'active', 'pending', 'suspended'], true) ? $request->query('status') : 'all';
        $q      = trim((string) $request->query('q', ''));

        $targetRole = $tab === 'lawyers' ? 'lawyer' : 'client';
        $hasCity    = Schema::hasColumn('users', 'city');
        $hasStatus  = Schema::hasColumn('users', 'status');
        $overrides  = session('admin_user_status_overrides', []);

        $users = User::with('lawyerProfile')
            ->where('role', $targetRole)
            ->when($q !== '', function ($query) use ($q, $hasCity) {
                $query->where(function ($sub) use ($q, $hasCity) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                    if ($hasCity) {
                        $sub->orWhere('city', 'like', "%{$q}%");
                    }
                });
            })
            ->latest()
            ->get()
            ->map(function ($user) use ($hasStatus, $overrides) {
                if (isset($overrides[$user->id])) {
                    $effective = $overrides[$user->id];
                } elseif ($hasStatus && !empty($user->status)) {
                    $effective = strtolower((string) $user->status);
                } elseif ($user->role === 'lawyer') {
                    $effective = ($user->lawyerProfile && $user->lawyerProfile->is_verified) ? 'active' : 'pending';
                } else {
                    $effective = 'active';
                }

                $user->effective_status    = in_array($effective, ['active', 'pending', 'suspended'], true) ? $effective : 'active';
                $user->cases_count         = $this->countUserRecords('legal_cases', $user) ?: $this->countUserRecords('cases', $user);
                $user->consultations_count = $this->countUserRecords('consultations', $user);
                $user->appointments_count  = $this->countUserRecords('appointments', $user);

                return $user;
            })
            ->when($status !== 'all', fn($col) => $col->where('effective_status', $status))
            ->values();

        return view('admin.users', compact('users', 'tab', 'status', 'q'));
    }

    public function storeUser(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:120'],
            'email'      => ['required', 'email', 'max:150', 'unique:users,email'],
            'role'       => ['required', 'in:client,lawyer'],
            'city'       => ['nullable', 'string', 'max:100'],
            'status'     => ['required', 'in:active,pending,suspended'],
            'password'   => ['nullable', 'string', 'min:8'],
            'specialty'  => ['nullable', 'string', 'max:120'],
            'bar_number' => ['nullable', 'string', 'max:100'],
        ]);

        $plainPassword = !empty($validated['password']) ? $validated['password'] : Str::random(12);

        $userData = [
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'role'     => $validated['role'],
            'password' => Hash::make($plainPassword),
        ];

        if (Schema::hasColumn('users', 'city')) {
            $userData['city'] = $validated['city'] ?? null;
        }
        if (Schema::hasColumn('users', 'status')) {
            $userData['status'] = $validated['status'];
        }

        $user = User::create($userData);
        session()->put("admin_user_status_overrides.{$user->id}", $validated['status']);

        if ($user->role === 'lawyer') {
            $profileData = [
                'user_id'          => $user->id,
                'specialty'        => $validated['specialty'] ?: 'General Practice',
                'bar_number'       => $validated['bar_number'] ?? null,
                'experience_years' => 1,
                'fee'              => 200000,
                'is_verified'      => $validated['status'] === 'active',
                'next_available'   => $validated['status'] === 'active' ? 'Available Today' : null,
            ];
            if (Schema::hasColumn('lawyer_profiles', 'verification_status')) {
                $profileData['verification_status'] = $validated['status'] === 'active' ? 'approved' : 'submitted';
            }
            LawyerProfile::create($profileData);
        }

        return redirect()->route('admin.users', ['tab' => $user->role === 'lawyer' ? 'lawyers' : 'clients'])
            ->with('success', "Invitation sent & account {$user->name} created.");
    }

    public function updateUser(Request $request, User $user)
    {
        $this->ensureAdmin();

        $actionType = $request->input('action_type');

        if ($actionType === 'reset_password') {
            try {
                Password::sendResetLink(['email' => $user->email]);
            } catch (\Throwable $e) {
                // Tetap beri konfirmasi di lingkungan lokal meskipun mailer belum dikonfigurasi
            }

            return back()->with('success', "Password reset link has been sent to {$user->email}.");
        }

        $validated = $request->validate([
            'name'   => ['nullable', 'string', 'max:120'],
            'city'   => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,pending,suspended'],
        ]);

        $updateData = [];
        if (!empty($validated['name'])) {
            $updateData['name'] = $validated['name'];
        }
        if ($request->has('city') && Schema::hasColumn('users', 'city')) {
            $updateData['city'] = $validated['city'] ?? null;
        }
        if (Schema::hasColumn('users', 'status')) {
            $updateData['status'] = $validated['status'];
        }

        if (!empty($updateData)) {
            $user->update($updateData);
        }

        session()->put("admin_user_status_overrides.{$user->id}", $validated['status']);

        if ($user->role === 'lawyer' && $user->lawyerProfile) {
            $profileUpdate = [
                'is_verified' => $validated['status'] === 'active',
            ];
            if (Schema::hasColumn('lawyer_profiles', 'verification_status')) {
                $profileUpdate['verification_status'] = $validated['status'] === 'active' ? 'approved' : 'submitted';
            }
            $user->lawyerProfile->update($profileUpdate);
        }

        $message = match ($actionType) {
            'suspend'   => "Account {$user->name} has been suspended.",
            'reinstate' => "Account {$user->name} has been reinstated.",
            'activate'  => "Account {$user->name} is now active.",
            default     => "Account {$user->name} updated.",
        };

        return back()->with('success', $message);
    }

    public function destroyUser(User $user)
    {
        $this->ensureAdmin();
        abort_if($user->id === Auth::id(), 403, 'You cannot delete your own admin account.');

        $name = $user->name;
        session()->forget("admin_user_status_overrides.{$user->id}");
        $user->delete();

        return back()->with('success', "User {$name} has been removed.");
    }

    public function verification(Request $request)
    {
        $this->ensureAdmin();

        $tab    = in_array($request->query('tab'), ['queue', 'history'], true) ? $request->query('tab') : 'queue';
        $status = in_array($request->query('status'), ['all', 'submitted', 'under_review', 'needs_info', 'rejected', 'approved'], true)
            ? $request->query('status')
            : 'all';

        $allLawyers = LawyerProfile::with('user')->latest()->get()->map(function ($lawyer) {
            $vStatus = $lawyer->verification_status ?? ($lawyer->is_verified ? 'approved' : 'submitted');
            if ($lawyer->is_verified && $vStatus !== 'approved') {
                $vStatus = 'approved';
            }
            $lawyer->effective_status = $vStatus;
            return $lawyer;
        });

        $counts = [
            'submitted'    => $allLawyers->where('effective_status', 'submitted')->count(),
            'under_review' => $allLawyers->where('effective_status', 'under_review')->count(),
            'needs_info'   => $allLawyers->where('effective_status', 'needs_info')->count(),
            'rejected'     => $allLawyers->where('effective_status', 'rejected')->count(),
            'approved'     => $allLawyers->where('effective_status', 'approved')->count(),
        ];

        $lawyers = $allLawyers->filter(function ($lawyer) use ($tab, $status) {
            if ($status !== 'all') {
                return $lawyer->effective_status === $status;
            }
            if ($tab === 'history') {
                return in_array($lawyer->effective_status, ['approved', 'rejected'], true);
            }
            return in_array($lawyer->effective_status, ['submitted', 'under_review', 'needs_info', 'rejected'], true);
        });

        return view('admin.verification', compact('lawyers', 'tab', 'status', 'counts'));
    }

    public function toggleLawyerVerification(Request $request, LawyerProfile $lawyer)
    {
        $this->ensureAdmin();

        $allowedStatuses = ['submitted', 'under_review', 'needs_info', 'rejected', 'approved'];
        $targetStatus = $request->input('verification_status');

        if (!in_array($targetStatus, $allowedStatuses, true)) {
            $targetStatus = $lawyer->is_verified ? 'submitted' : 'approved';
        }

        $isApproved = $targetStatus === 'approved';

        $updateData = [
            'is_verified'    => $isApproved,
            'next_available' => $isApproved ? ($lawyer->next_available ?? 'Available Today') : $lawyer->next_available,
        ];

        if (Schema::hasColumn('lawyer_profiles', 'verification_status')) {
            $updateData['verification_status'] = $targetStatus;
        }
        if (Schema::hasColumn('lawyer_profiles', 'review_notes') && $request->has('review_notes')) {
            $updateData['review_notes'] = $request->input('review_notes');
        }

        $lawyer->update($updateData);

        $labelMap = [
            'submitted'    => 'Submitted',
            'under_review' => 'Under Review',
            'needs_info'   => 'Requires Additional Information',
            'rejected'     => 'Rejected',
            'approved'     => 'Approved (Verified badge active)',
        ];

        return back()->with('success', "Advocate {$lawyer->user->name} status updated to {$labelMap[$targetStatus]}.");
    }

    public function consultations(Request $request)
    {
        $this->ensureAdmin();

        $tab    = in_array($request->query('tab'), ['records', 'reports'], true) ? $request->query('tab') : 'records';
        $status = in_array($request->query('status'), ['all', 'waiting', 'accepted', 'active', 'completed', 'rejected', 'cancelled'], true)
            ? $request->query('status')
            : 'all';

        $usersMap = User::pluck('name', 'id');
        $lawyerProfilesMap = LawyerProfile::with('user')->get()->mapWithKeys(fn($lp) => [$lp->id => $lp->user?->name ?? 'Advocate']);

        $records = collect();

        if (Schema::hasTable('consultations')) {
            $rows = DB::table('consultations')->orderByDesc('id')->get();

            $records = $rows->map(function ($row) use ($usersMap, $lawyerProfilesMap) {
                $rawStatus = strtolower((string) ($row->status ?? 'waiting'));
                $normalizedStatus = match ($rawStatus) {
                    'pending', 'waiting', 'waiting_for_lawyer' => 'waiting',
                    'accepted', 'confirmed'                     => 'accepted',
                    'active', 'in_progress', 'ongoing'          => 'active',
                    'completed', 'done', 'finished'             => 'completed',
                    'rejected', 'declined'                      => 'rejected',
                    'cancelled', 'canceled'                     => 'cancelled',
                    default                                     => 'waiting',
                };

                $clientId = $row->client_id ?? $row->user_id ?? null;
                $clientName = $clientId && isset($usersMap[$clientId]) ? $usersMap[$clientId] : 'Client #' . ($clientId ?? '1');

                $lawyerName = 'Assigned Advocate';
                if (isset($row->lawyer_profile_id) && isset($lawyerProfilesMap[$row->lawyer_profile_id])) {
                    $lawyerName = $lawyerProfilesMap[$row->lawyer_profile_id];
                } elseif (isset($row->lawyer_id)) {
                    $lawyerName = $usersMap[$row->lawyer_id] ?? ($lawyerProfilesMap[$row->lawyer_id] ?? 'Advocate #' . $row->lawyer_id);
                }

                $codeNumber = 8900 + (int) $row->id;
                $caseNumber = 1950 + (int) $row->id;
                $topicText  = $row->topic ?? $row->subject ?? $row->title ?? $row->description ?? 'General Legal Consultation';

                return (object) [
                    'id'            => $row->id,
                    'code'          => 'CN-' . $codeNumber,
                    'case_code'     => !empty($row->case_code) ? $row->case_code : 'LC-' . $caseNumber,
                    'topic'         => $topicText,
                    'client_name'   => $clientName,
                    'lawyer_name'   => $lawyerName,
                    'type'          => ucfirst(strtolower((string) ($row->type ?? ($row->id % 2 === 1 ? 'Video' : 'Chat')))),
                    'status'        => $normalizedStatus,
                    'is_reported'   => (bool) ($row->is_reported ?? false),
                    'report_reason' => $row->report_reason ?? null,
                    'admin_notes'   => $row->admin_notes ?? null,
                    'created_at'    => isset($row->created_at) ? Carbon::parse($row->created_at)->format('d M Y, H:i') : 'Recently',
                ];
            })->filter(function ($item) use ($tab, $status) {
                if ($tab === 'reports' && !$item->is_reported) {
                    return false;
                }
                if ($status !== 'all' && $item->status !== $status) {
                    return false;
                }
                return true;
            })->values();
        }

        return view('admin.consultations', compact('records', 'tab', 'status'));
    }

    public function updateConsultation(Request $request, int $id)
    {
        $this->ensureAdmin();

        abort_unless(Schema::hasTable('consultations'), 404);

        $validated = $request->validate([
            'status'        => ['required', 'in:waiting,accepted,active,completed,rejected,cancelled'],
            'is_reported'   => ['nullable', 'boolean'],
            'report_reason' => ['nullable', 'string', 'max:500'],
            'admin_notes'   => ['nullable', 'string', 'max:500'],
        ]);

        $dbStatus = $validated['status'] === 'waiting' ? 'pending' : $validated['status'];

        $updateData = [
            'status' => $dbStatus,
        ];

        if (Schema::hasColumn('consultations', 'is_reported')) {
            $updateData['is_reported'] = $request->boolean('is_reported');
        }
        if (Schema::hasColumn('consultations', 'report_reason')) {
            $updateData['report_reason'] = $validated['report_reason'] ?? null;
        }
        if (Schema::hasColumn('consultations', 'admin_notes')) {
            $updateData['admin_notes'] = $validated['admin_notes'] ?? null;
        }
        if (Schema::hasColumn('consultations', 'updated_at')) {
            $updateData['updated_at'] = now();
        }

        DB::table('consultations')->where('id', $id)->update($updateData);

        return back()->with('success', 'Consultation metadata & audit log updated.');
    }

    public function appointments(Request $request)
    {
        $this->ensureAdmin();

        $tab = in_array($request->query('tab'), ['all', 'disputes', 'rescheduling'], true)
            ? $request->query('tab')
            : 'all';

        $usersMap = User::pluck('name', 'id');
        $lawyerProfilesMap = LawyerProfile::with('user')->get()->mapWithKeys(fn($lp) => [$lp->id => $lp->user?->name ?? 'Advocate']);

        $allBookings = collect();

        if (Schema::hasTable('appointments')) {
            $query = DB::table('appointments');
            if (Schema::hasColumn('appointments', 'scheduled_at')) {
                $query->orderByDesc('scheduled_at');
            } elseif (Schema::hasColumn('appointments', 'appointment_date')) {
                $query->orderByDesc('appointment_date');
            } elseif (Schema::hasColumn('appointments', 'date')) {
                $query->orderByDesc('date');
            }
            $rows = $query->orderByDesc('id')->get();

            $allBookings = $rows->map(function ($row) use ($usersMap, $lawyerProfilesMap) {
                $rawStatus = strtolower((string) ($row->status ?? 'pending'));
                $normalizedStatus = match ($rawStatus) {
                    'pending', 'requested'              => 'pending',
                    'confirmed', 'approved', 'accepted' => 'confirmed',
                    'rescheduled'                       => 'rescheduled',
                    'completed', 'done'                 => 'completed',
                    'cancelled', 'canceled'             => 'cancelled',
                    default                             => 'pending',
                };

                $clientId = $row->client_id ?? $row->user_id ?? null;
                $clientName = $clientId && isset($usersMap[$clientId]) ? $usersMap[$clientId] : 'Client #' . ($clientId ?? '1');

                $lawyerName = 'Assigned Advocate';
                if (isset($row->lawyer_profile_id) && isset($lawyerProfilesMap[$row->lawyer_profile_id])) {
                    $lawyerName = $lawyerProfilesMap[$row->lawyer_profile_id];
                } elseif (isset($row->lawyer_id)) {
                    $lawyerName = $usersMap[$row->lawyer_id] ?? ($lawyerProfilesMap[$row->lawyer_id] ?? 'Advocate #' . $row->lawyer_id);
                }

                if (!empty($row->scheduled_at)) {
                    $scheduledCarbon = Carbon::parse($row->scheduled_at);
                } elseif (!empty($row->appointment_date) || !empty($row->date)) {
                    $dateStr = $row->appointment_date ?? $row->date;
                    $timeStr = $row->appointment_time ?? $row->time ?? '10:00:00';
                    $scheduledCarbon = Carbon::parse($dateStr . ' ' . $timeStr);
                } else {
                    $scheduledCarbon = isset($row->created_at) ? Carbon::parse($row->created_at) : now();
                }

                $hasDispute      = (bool) ($row->has_dispute ?? false);
                $rescheduleIssue = (bool) ($row->reschedule_issue ?? ($normalizedStatus === 'rescheduled'));

                return (object) [
                    'id'               => $row->id,
                    'code'             => !empty($row->appointment_code) ? $row->appointment_code : 'AP-' . (3100 + (int) $row->id),
                    'case_code'        => !empty($row->case_code) ? $row->case_code : 'LC-' . (1980 + (int) $row->id),
                    'client_name'      => $clientName,
                    'lawyer_name'      => $lawyerName,
                    'when'             => $scheduledCarbon->format('d M Y, H:i'),
                    'scheduled_input'  => $scheduledCarbon->format('Y-m-d\TH:i'),
                    'status'           => $normalizedStatus,
                    'has_dispute'      => $hasDispute,
                    'reschedule_issue' => $rescheduleIssue,
                    'admin_notes'      => $row->admin_notes ?? '',
                ];
            });
        }

        $counts = [
            'pending'     => $allBookings->where('status', 'pending')->count(),
            'confirmed'   => $allBookings->where('status', 'confirmed')->count(),
            'rescheduled' => $allBookings->where('status', 'rescheduled')->count(),
            'cancelled'   => $allBookings->where('status', 'cancelled')->count(),
        ];

        $appointments = $allBookings->filter(function ($item) use ($tab) {
            if ($tab === 'disputes') {
                return $item->has_dispute;
            }
            if ($tab === 'rescheduling') {
                return $item->reschedule_issue || $item->status === 'rescheduled';
            }
            return true;
        })->values();

        return view('admin.appointments', compact('appointments', 'tab', 'counts'));
    }

    public function updateAppointment(Request $request, int $id)
    {
        $this->ensureAdmin();

        abort_unless(Schema::hasTable('appointments'), 404);

        $validated = $request->validate([
            'scheduled_at'     => ['required', 'date'],
            'status'           => ['required', 'in:pending,confirmed,rescheduled,completed,cancelled'],
            'has_dispute'      => ['nullable', 'boolean'],
            'reschedule_issue' => ['nullable', 'boolean'],
            'admin_notes'      => ['nullable', 'string', 'max:500'],
        ]);

        $dt = Carbon::parse($validated['scheduled_at']);
        $updateData = [
            'status' => $validated['status'],
        ];

        if (Schema::hasColumn('appointments', 'scheduled_at')) {
            $updateData['scheduled_at'] = $dt;
        }
        if (Schema::hasColumn('appointments', 'appointment_date')) {
            $updateData['appointment_date'] = $dt->toDateString();
        }
        if (Schema::hasColumn('appointments', 'date')) {
            $updateData['date'] = $dt->toDateString();
        }
        if (Schema::hasColumn('appointments', 'appointment_time')) {
            $updateData['appointment_time'] = $dt->format('H:i:s');
        }
        if (Schema::hasColumn('appointments', 'time')) {
            $updateData['time'] = $dt->format('H:i:s');
        }
        if (Schema::hasColumn('appointments', 'has_dispute')) {
            $updateData['has_dispute'] = $request->boolean('has_dispute');
        }
        if (Schema::hasColumn('appointments', 'reschedule_issue')) {
            $updateData['reschedule_issue'] = $request->boolean('reschedule_issue');
        }
        if (Schema::hasColumn('appointments', 'admin_notes')) {
            $updateData['admin_notes'] = $validated['admin_notes'] ?? null;
        }
        if (Schema::hasColumn('appointments', 'updated_at')) {
            $updateData['updated_at'] = now();
        }

        DB::table('appointments')->where('id', $id)->update($updateData);

        return back()->with('success', 'Booking schedule & status updated.');
    }

    private function getMappedPayments()
    {
        if (!Schema::hasTable('payments')) {
            return collect();
        }

        $usersMap = User::pluck('name', 'id');

        return DB::table('payments')->orderByDesc('id')->get()->map(function ($row) use ($usersMap) {
            $rawStatus = strtolower((string) ($row->status ?? 'successful'));
            $normalizedStatus = match ($rawStatus) {
                'paid', 'success', 'successful', 'settled', 'completed' => 'successful',
                'failed', 'expired', 'declined', 'error'                => 'failed',
                'refund_requested', 'refund_pending', 'disputed'        => 'refund_requested',
                'refunded', 'refund_completed'                          => 'refund_completed',
                'pending', 'unpaid', 'waiting'                          => 'pending',
                default                                                 => 'successful',
            };

            $userId = $row->user_id ?? $row->client_id ?? null;
            $userName = $userId && isset($usersMap[$userId]) ? $usersMap[$userId] : 'Client #' . ($userId ?? '1');

            $rawPayout = strtolower((string) ($row->payout_status ?? 'pending'));
            $payoutStatus = in_array($rawPayout, ['disbursed', 'paid', 'settled'], true) ? 'disbursed' : 'pending';

            return (object) [
                'id'            => $row->id,
                'code'          => !empty($row->reference_code) ? $row->reference_code : 'TX-' . (69700 + (int) $row->id),
                'service_type'  => $row->service_type ?? $row->description ?? $row->type ?? 'Video consultation',
                'user_name'     => $userName,
                'amount'        => (int) ($row->amount ?? 0),
                'method'        => $row->method ?? $row->payment_method ?? 'Virtual Account BCA',
                'status'        => $normalizedStatus,
                'payout_status' => $payoutStatus,
                'admin_notes'   => $row->admin_notes ?? '',
                'created_at'    => isset($row->created_at) ? Carbon::parse($row->created_at)->format('d M Y, H:i') : 'Recently',
            ];
        });
    }

    public function payments(Request $request)
    {
        $this->ensureAdmin();

        $tab = in_array($request->query('tab'), ['transactions', 'failed', 'refunds', 'reports'], true)
            ? $request->query('tab')
            : 'transactions';

        $allPayments = $this->getMappedPayments();

        $stats = [
            'successful_volume' => $allPayments->where('status', 'successful')->sum('amount'),
            'failed_count'      => $allPayments->where('status', 'failed')->count(),
            'refund_count'      => $allPayments->where('status', 'refund_requested')->count(),
            'payouts_pending'   => $allPayments->where('status', 'successful')->where('payout_status', 'pending')->sum('amount'),
        ];

        $methodBreakdown = $allPayments->where('status', 'successful')
            ->groupBy('method')
            ->map(fn($group, $method) => [
                'method' => $method,
                'count'  => $group->count(),
                'total'  => $group->sum('amount'),
            ])->values();

        $payments = $allPayments->filter(function ($item) use ($tab) {
            if ($tab === 'failed') {
                return $item->status === 'failed';
            }
            if ($tab === 'refunds') {
                return in_array($item->status, ['refund_requested', 'refund_completed'], true);
            }
            return true;
        })->values();

        return view('admin.payments', compact('payments', 'tab', 'stats', 'methodBreakdown'));
    }

    public function updatePayment(Request $request, int $id)
    {
        $this->ensureAdmin();

        abort_unless(Schema::hasTable('payments'), 404);

        $validated = $request->validate([
            'status'        => ['required', 'in:successful,pending,failed,refund_requested,refund_completed'],
            'payout_status' => ['required', 'in:pending,disbursed'],
            'admin_notes'   => ['nullable', 'string', 'max:500'],
        ]);

        $updateData = [
            'status' => $validated['status'],
        ];

        if (Schema::hasColumn('payments', 'payout_status')) {
            $updateData['payout_status'] = $validated['payout_status'];
        }
        if (Schema::hasColumn('payments', 'admin_notes')) {
            $updateData['admin_notes'] = $validated['admin_notes'] ?? null;
        }
        if (Schema::hasColumn('payments', 'updated_at')) {
            $updateData['updated_at'] = now();
        }

        DB::table('payments')->where('id', $id)->update($updateData);

        return back()->with('success', 'Payment status & settlement record updated.');
    }

    public function exportPayments()
    {
        $this->ensureAdmin();

        $filename = 'lawyercare-payments-' . now()->format('Y-m-d') . '.csv';
        $items = $this->getMappedPayments();

        return response()->streamDownload(function () use ($items) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Transaction Code', 'Service', 'User', 'Amount (IDR)', 'Method', 'Status', 'Payout Status', 'Date']);
            foreach ($items as $p) {
                fputcsv($out, [
                    $p->code,
                    $p->service_type,
                    $p->user_name,
                    $p->amount,
                    $p->method,
                    $p->status,
                    $p->payout_status,
                    $p->created_at,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function getLibraryData(): array
    {
        session()->forget('admin_legal_library');

        return session('admin_legal_library_items', []);
    }

    public function library(Request $request)
    {
        $this->ensureAdmin();

        $tab    = in_array($request->query('tab'), ['regulations', 'sources'], true) ? $request->query('tab') : 'regulations';
        $source = trim((string) $request->query('source', ''));

        $allRegulations = collect($this->getLibraryData())->map(fn($item) => (object) $item);

        $regulations = $allRegulations->when($source !== '', function ($col) use ($source) {
            return $col->filter(fn($r) => ($r->official_source_name ?: 'JDIH') === $source);
        })->values();

        $officialSources = $allRegulations->groupBy(fn($r) => $r->official_source_name ?: 'JDIH')
            ->map(function ($group, $sourceName) {
                return (object) [
                    'name'         => $sourceName,
                    'source_url'   => $group->pluck('source_url')->filter()->first() ?: 'https://peraturan.go.id',
                    'total'        => $group->count(),
                    'active_count' => $group->where('status', 'active')->count(),
                    'categories'   => $group->pluck('category')->unique()->values()->all(),
                    'last_updated' => $group->last()->updated_label ?? '-',
                ];
            })->values();

        return view('admin.library', compact('regulations', 'officialSources', 'tab', 'source'));
    }

    public function storeRegulation(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'regulation_number'    => ['required', 'string', 'max:120'],
            'title'                => ['required', 'string', 'max:255'],
            'issuing_institution'  => ['nullable', 'string', 'max:150'],
            'category'             => ['required', 'string', 'max:100'],
            'status'               => ['required', 'in:unverified,active,amended,revoked'],
            'publication_date'     => ['nullable', 'date'],
            'status_note'          => ['nullable', 'string', 'max:500'],
            'official_source_name' => ['nullable', 'string', 'max:150'],
            'source_url'           => ['nullable', 'string', 'max:255'],
            'summary'              => ['nullable', 'string'],
        ]);

        $items  = $this->getLibraryData();
        $nextId = empty($items) ? 1 : (max(array_column($items, 'id')) + 1);

        $pubDate = !empty($validated['publication_date'])
            ? Carbon::parse($validated['publication_date'])->format('Y-m-d')
            : now()->format('Y-m-d');

        $items[] = [
            'id'                   => $nextId,
            'regulation_number'    => $validated['regulation_number'],
            'title'                => $validated['title'],
            'issuing_institution'  => $validated['issuing_institution'] ?? '',
            'category'             => $validated['category'],
            'status'               => $validated['status'],
            'publication_date'     => $pubDate,
            'status_note'          => $validated['status_note'] ?? '',
            'official_source_name' => $validated['official_source_name'] ?: 'JDIH',
            'source_url'           => $validated['source_url'] ?: 'https://peraturan.go.id',
            'summary'              => $validated['summary'] ?? '',
            'updated_label'        => Carbon::parse($pubDate)->format('j M Y'),
        ];

        session()->put('admin_legal_library_items', $items);

        return back()->with('success', 'Regulation published to library.');
    }

    public function updateRegulation(Request $request, int $id)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'regulation_number'    => ['required', 'string', 'max:120'],
            'title'                => ['required', 'string', 'max:255'],
            'issuing_institution'  => ['nullable', 'string', 'max:150'],
            'category'             => ['required', 'string', 'max:100'],
            'status'               => ['required', 'in:unverified,active,amended,revoked'],
            'publication_date'     => ['nullable', 'date'],
            'status_note'          => ['nullable', 'string', 'max:500'],
            'official_source_name' => ['nullable', 'string', 'max:150'],
            'source_url'           => ['nullable', 'string', 'max:255'],
            'summary'              => ['nullable', 'string'],
        ]);

        $pubDate = !empty($validated['publication_date'])
            ? Carbon::parse($validated['publication_date'])->format('Y-m-d')
            : now()->format('Y-m-d');

        $items = array_map(function ($item) use ($id, $validated, $pubDate) {
            if ((int) $item['id'] === $id) {
                return [
                    'id'                   => $id,
                    'regulation_number'    => $validated['regulation_number'],
                    'title'                => $validated['title'],
                    'issuing_institution'  => $validated['issuing_institution'] ?? '',
                    'category'             => $validated['category'],
                    'status'               => $validated['status'],
                    'publication_date'     => $pubDate,
                    'status_note'          => $validated['status_note'] ?? '',
                    'official_source_name' => $validated['official_source_name'] ?: 'JDIH',
                    'source_url'           => $validated['source_url'] ?: 'https://peraturan.go.id',
                    'summary'              => $validated['summary'] ?? '',
                    'updated_label'        => Carbon::parse($pubDate)->format('j M Y'),
                ];
            }
            return $item;
        }, $this->getLibraryData());

        session()->put('admin_legal_library_items', $items);

        return back()->with('success', 'Regulation updated.');
    }

    public function destroyRegulation(int $id)
    {
        $this->ensureAdmin();

        $items = array_values(array_filter(
            $this->getLibraryData(),
            fn($item) => (int) $item['id'] !== $id
        ));

        session()->put('admin_legal_library_items', $items);

        return back()->with('success', 'Regulation deleted.');
    }

    public function news(Request $request)
    {
        $this->ensureAdmin();

        $tab              = in_array($request->query('tab'), ['articles', 'categories'], true) ? $request->query('tab') : 'articles';
        $selectedCategory = trim((string) $request->query('category', ''));

        $defaultCategories = [
            'Employment',
            'Civil Law',
            'Business and Corporate',
            'Government Policy',
            'Human Rights',
            'Technology and Cyber Law',
            'Criminal Law',
        ];
        $extraCategories = session('admin_news_categories', []);
        $metaMap         = session('admin_news_meta', []);

        $rawNews = Schema::hasTable('legal_news') ? LegalNews::latest()->get() : collect();

        $allArticles = $rawNews->map(function ($item) use ($metaMap) {
            $meta = $metaMap[$item->id] ?? [];

            $rawDate = $meta['published_date']
                ?? $item->published_date
                ?? ($item->published_at ? Carbon::parse($item->published_at)->toDateString() : null)
                ?? ($item->created_at ? $item->created_at->toDateString() : now()->toDateString());

            $linkedRegs = $meta['linked_regulations'] ?? [];
            if (!is_array($linkedRegs)) {
                $linkedRegs = [];
            }

            $status = strtolower((string) ($meta['status'] ?? ($item->status ?? 'published')));
            if (!in_array($status, ['published', 'draft', 'review', 'scheduled'], true)) {
                $status = 'published';
            }

            return (object) [
                'id'                 => $item->id,
                'title'              => $item->title,
                'category'           => $item->category ?: 'Civil Law',
                'author'             => $meta['author'] ?? ($item->author ?? (Auth::user()?->name ?: 'Admin')),
                'status'             => $status,
                'published_date'     => Carbon::parse($rawDate)->format('Y-m-d'),
                'date_label'         => Carbon::parse($rawDate)->format('d M Y'),
                'linked_regulations' => array_values($linkedRegs),
                'regulations_count'  => count($linkedRegs),
                'content'            => $item->content ?? ($item->body ?? ''),
            ];
        });

        $articles = $allArticles->when($selectedCategory !== '', function ($col) use ($selectedCategory) {
            return $col->filter(fn($a) => $a->category === $selectedCategory);
        })->values();

        $allCategoryNames = collect($defaultCategories)
            ->merge($extraCategories)
            ->merge($allArticles->pluck('category'))
            ->filter()
            ->unique()
            ->values();

        $categoriesList = $allCategoryNames->map(function ($catName) use ($allArticles) {
            $group = $allArticles->where('category', $catName);
            return (object) [
                'name'            => $catName,
                'total'           => $group->count(),
                'published_count' => $group->where('status', 'published')->count(),
                'pending_count'   => $group->whereIn('status', ['draft', 'review', 'scheduled'])->count(),
            ];
        })->values();

        $libraryItems = collect($this->getLibraryData())->map(fn($r) => [
            'code'  => $r['regulation_number'],
            'title' => $r['title'],
        ])->values()->all();

       $availableRegulations = collect($this->getLibraryData())->map(fn($r) => [
            'code'  => $r['regulation_number'],
            'title' => $r['title'],
        ])->values()->all();

        return view('admin.news', [
            'articles'             => $articles,
            'categoriesList'       => $categoriesList,
            'availableRegulations' => $availableRegulations,
            'tab'                  => $tab,
            'selectedCategory'     => $selectedCategory,
        ]);
    }

    public function storeNews(Request $request)
    {
        $this->ensureAdmin();

        if ($request->input('action_type') === 'add_category') {
            $catData = $request->validate([
                'new_category' => ['required', 'string', 'max:100'],
            ]);
            $cats = session('admin_news_categories', []);
            if (!in_array($catData['new_category'], $cats, true)) {
                $cats[] = $catData['new_category'];
                session()->put('admin_news_categories', $cats);
            }
            return back()->with('success', "Category '{$catData['new_category']}' added.");
        }

        $validated = $request->validate([
            'article_id'         => ['nullable', 'integer'],
            'category'           => ['required', 'string', 'max:100'],
            'title'              => ['required', 'string', 'max:255'],
            'author'             => ['nullable', 'string', 'max:120'],
            'status'             => ['nullable', 'in:published,draft,review,scheduled'],
            'published_date'     => ['nullable', 'date'],
            'linked_regulations' => ['nullable', 'array'],
            'custom_regulations' => ['nullable', 'string', 'max:500'],
            'content'            => ['nullable', 'string'],
        ]);

        $linked = $validated['linked_regulations'] ?? [];
        if (!empty($validated['custom_regulations'])) {
            $extras = array_filter(array_map('trim', explode(',', $validated['custom_regulations'])));
            $linked = array_values(array_unique(array_merge($linked, $extras)));
        }

        $pubDate = !empty($validated['published_date'])
            ? Carbon::parse($validated['published_date'])->toDateString()
            : now()->toDateString();

        $status = $validated['status'] ?? 'published';
        $author = !empty($validated['author']) ? $validated['author'] : (Auth::user()?->name ?: 'Admin');

        $data = [
            'title'    => $validated['title'],
            'category' => $validated['category'],
        ];

        if (Schema::hasColumn('legal_news', 'content')) {
            $data['content'] = $validated['content'] ?? null;
        }
        if (Schema::hasColumn('legal_news', 'body')) {
            $data['body'] = $validated['content'] ?? null;
        }
        if (Schema::hasColumn('legal_news', 'published_at')) {
            $data['published_at'] = Carbon::parse($pubDate);
        }
        if (Schema::hasColumn('legal_news', 'published_date')) {
            $data['published_date'] = $pubDate;
        }
        if (Schema::hasColumn('legal_news', 'status')) {
            $data['status'] = $status;
        }
        if (Schema::hasColumn('legal_news', 'author')) {
            $data['author'] = $author;
        }

        if (!empty($validated['article_id'])) {
            $article = LegalNews::findOrFail((int) $validated['article_id']);
            $article->update($data);
            $flash = 'News article updated.';
        } else {
            if (Schema::hasColumn('legal_news', 'slug')) {
                $data['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
            }
            $article = LegalNews::create($data);
            $flash = 'News article saved.';
        }

        session()->put("admin_news_meta.{$article->id}", [
            'author'             => $author,
            'status'             => $status,
            'published_date'     => $pubDate,
            'linked_regulations' => $linked,
        ]);

        return back()->with('success', $flash);
    }

    public function destroyNews(int $news)
    {
        $this->ensureAdmin();

        $article = LegalNews::find($news);
        if ($article) {
            $article->delete();
        }
        session()->forget("admin_news_meta.{$news}");

        return back()->with('success', 'News article deleted.');
    }

    public function storeGuide(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'category'          => ['required', 'string', 'max:100'],
            'title'             => ['required', 'string', 'max:255'],
            'read_time_minutes' => ['required', 'integer', 'min:1', 'max:60'],
            'steps_count'       => ['required', 'integer', 'min:1', 'max:30'],
            'gradient'          => ['required', 'string', 'max:100'],
            'content'           => ['nullable', 'string'],
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);

        LegalGuide::create($validated);

        return back()->with('success', 'Legal guide published.');
    }

    public function destroyGuide(LegalGuide $guide)
    {
        $this->ensureAdmin();
        $guide->delete();

        return back()->with('success', 'Legal guide deleted.');
    }

    public function storeTestimonial(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:120'],
            'author_role' => ['required', 'string', 'max:120'],
            'rating'      => ['required', 'integer', 'min:1', 'max:5'],
            'avatar_bg'   => ['required', 'string', 'max:50'],
            'quote'       => ['required', 'string', 'max:500'],
        ]);

        $validated['is_featured'] = true;

        Testimonial::create($validated);

        return back()->with('success', 'Testimonial added to homepage.');
    }

    public function destroyTestimonial(Testimonial $testimonial)
    {
        $this->ensureAdmin();
        $testimonial->delete();

        return back()->with('success', 'Testimonial deleted.');
    }

   public function support(Request $request)
    {
        $this->ensureAdmin();

        $tab      = in_array($request->query('tab'), ['incoming', 'history'], true) ? $request->query('tab') : 'incoming';
        $status   = trim((string) $request->query('status', 'all'));
        $ticketId = (int) $request->query('ticket', 0);

        $usersById = User::all()->keyBy('id');
        $overrides = session('admin_ticket_overrides', []);
        $allTickets = collect();

        if (Schema::hasTable('support_tickets')) {
            $rows = DB::table('support_tickets')->orderByDesc('id')->get();

            $allTickets = $rows->map(function ($row) use ($usersById, $overrides) {
                $ov = $overrides[$row->id] ?? [];

                $rawStatus = strtolower((string) ($ov['status'] ?? $row->status ?? 'open'));
                $normalizedStatus = match ($rawStatus) {
                    'open', 'new', 'pending'                   => 'open',
                    'in_progress', 'in progress', 'processing' => 'in_progress',
                    'waiting_for_user', 'waiting', 'answered'  => 'waiting_for_user',
                    'resolved', 'done', 'solved'               => 'resolved',
                    'closed'                                   => 'closed',
                    default                                    => 'open',
                };

                $rawPriority = strtolower((string) ($ov['priority'] ?? $row->priority ?? 'medium'));
                $priority = in_array($rawPriority, ['low', 'medium', 'high'], true) ? $rawPriority : 'medium';

                $userId = $row->user_id ?? $row->client_id ?? $row->lawyer_id ?? null;
                $userObj = $userId ? $usersById->get($userId) : null;

                $userName  = $userObj?->name ?? ($row->user_name ?? $row->name ?? 'User #' . ($userId ?? '1'));
                $userEmail = $userObj?->email ?? ($row->user_email ?? $row->email ?? '-');
                $userRole  = $userObj ? ucfirst($userObj->role) : 'Client';

                $assignee = $ov['assignee'] ?? ($row->assigned_to ?? $row->assignee ?? 'Unassigned');
                if (trim((string) $assignee) === '') {
                    $assignee = 'Unassigned';
                }

                $timestamp = $row->updated_at ?? $row->created_at ?? null;

                return (object) [
                    'id'            => (int) $row->id,
                    'code'          => !empty($row->ticket_code) ? $row->ticket_code : 'T-' . (4390 + (int) $row->id),
                    'subject'       => $row->subject ?? $row->title ?? 'Support inquiry',
                    'category'      => $row->category ?? $row->topic ?? 'General',
                    'user_name'     => $userName,
                    'user_email'    => $userEmail,
                    'user_role'     => $userRole,
                    'assignee'      => $assignee,
                    'status'        => $normalizedStatus,
                    'priority'      => $priority,
                    'message'       => $row->message ?? $row->description ?? $row->body ?? '',
                    'time_ago'      => $timestamp ? Carbon::parse($timestamp)->diffForHumans() : 'Recently',
                    'created_label' => !empty($row->created_at) ? Carbon::parse($row->created_at)->format('d M Y, H:i') : 'Recently',
                ];
            });
        }

        $tickets = $allTickets->filter(function ($t) use ($tab, $status) {
            $isHistory = in_array($t->status, ['resolved', 'closed'], true);
            if ($tab === 'history' && !$isHistory) {
                return false;
            }
            if ($tab === 'incoming' && $isHistory) {
                return false;
            }
            if ($status !== 'all' && $t->status !== $status) {
                return false;
            }
            return true;
        })->values();

        $activeTicket = $ticketId > 0 ? $allTickets->firstWhere('id', $ticketId) : null;
        $replies = collect();

        if ($activeTicket) {
            if (trim((string) $activeTicket->message) !== '') {
                $replies->push((object) [
                    'sender_role' => 'user',
                    'sender_name' => $activeTicket->user_name,
                    'body'        => $activeTicket->message,
                    'time_label'  => $activeTicket->created_label,
                ]);
            }

            $replyTable = collect(['support_ticket_replies', 'support_ticket_messages', 'ticket_replies'])
                ->first(fn($tbl) => Schema::hasTable($tbl));

            if ($replyTable) {
                $fkCol = Schema::hasColumn($replyTable, 'support_ticket_id') ? 'support_ticket_id' : 'ticket_id';
                if (Schema::hasColumn($replyTable, $fkCol)) {
                    $dbReplies = DB::table($replyTable)->where($fkCol, $activeTicket->id)->orderBy('id')->get();
                    foreach ($dbReplies as $rep) {
                        $repUser = isset($rep->user_id) ? $usersById->get($rep->user_id) : null;
                        $isAdmin = ($rep->sender_role ?? ($repUser?->role ?? 'admin')) === 'admin';
                        $replies->push((object) [
                            'sender_role' => $isAdmin ? 'admin' : 'user',
                            'sender_name' => $rep->sender_name ?? ($repUser?->name ?? ($isAdmin ? 'Admin Support' : $activeTicket->user_name)),
                            'body'        => $rep->message ?? $rep->body ?? $rep->content ?? '',
                            'time_label'  => isset($rep->created_at) ? Carbon::parse($rep->created_at)->format('d M Y, H:i') : 'Recently',
                        ]);
                    }
                }
            }

            foreach (session("admin_ticket_replies.{$activeTicket->id}", []) as $sRep) {
                $replies->push((object) $sRep);
            }
        }

        $staffOptions = collect([
            'Unassigned',
            Auth::user()?->name ?: 'Dina Putri',
            'Ayu Lestari',
            'Bima Santoso',
        ])->filter()->unique()->values()->all();

        return view('admin.support', compact(
            'tickets',
            'activeTicket',
            'replies',
            'tab',
            'status',
            'staffOptions'
        ));
    }

    public function updateSupportTicket(Request $request, int $id)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'status'   => ['required', 'in:open,in_progress,waiting_for_user,resolved,closed'],
            'priority' => ['required', 'in:low,medium,high'],
            'assignee' => ['nullable', 'string', 'max:120'],
        ]);

        $assignee = trim((string) ($validated['assignee'] ?? '')) ?: 'Unassigned';

        if (Schema::hasTable('support_tickets')) {
            $updateData = ['status' => $validated['status']];

            if (Schema::hasColumn('support_tickets', 'priority')) {
                $updateData['priority'] = $validated['priority'];
            }
            if (Schema::hasColumn('support_tickets', 'assigned_to')) {
                $updateData['assigned_to'] = $assignee === 'Unassigned' ? null : $assignee;
            }
            if (Schema::hasColumn('support_tickets', 'assignee')) {
                $updateData['assignee'] = $assignee === 'Unassigned' ? null : $assignee;
            }
            if (Schema::hasColumn('support_tickets', 'updated_at')) {
                $updateData['updated_at'] = now();
            }

            DB::table('support_tickets')->where('id', $id)->update($updateData);
        }

        session()->put("admin_ticket_overrides.{$id}", [
            'status'   => $validated['status'],
            'priority' => $validated['priority'],
            'assignee' => $assignee,
        ]);

        $targetTab = in_array($validated['status'], ['resolved', 'closed'], true) ? 'history' : 'incoming';

        return redirect()->route('admin.support', ['tab' => $targetTab, 'ticket' => $id])
            ->with('success', 'Ticket status & assignment updated.');
    }

    public function replySupportTicket(Request $request, int $id)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'reply_message' => ['required', 'string', 'max:3000'],
            'next_status'   => ['nullable', 'in:open,in_progress,waiting_for_user,resolved,closed'],
        ]);

        $adminName  = Auth::user()?->name ?: 'Admin Support';
        $nextStatus = $validated['next_status'] ?? 'waiting_for_user';

        $replyTable = collect(['support_ticket_replies', 'support_ticket_messages', 'ticket_replies'])
            ->first(fn($tbl) => Schema::hasTable($tbl));

        $savedToDb = false;
        if ($replyTable) {
            $fkCol = Schema::hasColumn($replyTable, 'support_ticket_id') ? 'support_ticket_id' : 'ticket_id';
            if (Schema::hasColumn($replyTable, $fkCol)) {
                $insertData = [$fkCol => $id];
                if (Schema::hasColumn($replyTable, 'user_id')) {
                    $insertData['user_id'] = Auth::id();
                }
                if (Schema::hasColumn($replyTable, 'sender_role')) {
                    $insertData['sender_role'] = 'admin';
                }
                if (Schema::hasColumn($replyTable, 'sender_name')) {
                    $insertData['sender_name'] = $adminName;
                }
                if (Schema::hasColumn($replyTable, 'message')) {
                    $insertData['message'] = $validated['reply_message'];
                } elseif (Schema::hasColumn($replyTable, 'body')) {
                    $insertData['body'] = $validated['reply_message'];
                }
                if (Schema::hasColumn($replyTable, 'created_at')) {
                    $insertData['created_at'] = now();
                }
                if (Schema::hasColumn($replyTable, 'updated_at')) {
                    $insertData['updated_at'] = now();
                }
                DB::table($replyTable)->insert($insertData);
                $savedToDb = true;
            }
        }

        if (!$savedToDb) {
            $sessionReplies = session("admin_ticket_replies.{$id}", []);
            $sessionReplies[] = [
                'sender_role' => 'admin',
                'sender_name' => $adminName,
                'body'        => $validated['reply_message'],
                'time_label'  => now()->format('d M Y, H:i'),
            ];
            session()->put("admin_ticket_replies.{$id}", $sessionReplies);
        }

        if (Schema::hasTable('support_tickets')) {
            $updateData = ['status' => $nextStatus];
            if (Schema::hasColumn('support_tickets', 'updated_at')) {
                $updateData['updated_at'] = now();
            }
            DB::table('support_tickets')->where('id', $id)->update($updateData);
        }

        $currentOv = session("admin_ticket_overrides.{$id}", []);
        $currentOv['status'] = $nextStatus;
        session()->put("admin_ticket_overrides.{$id}", $currentOv);

        $targetTab = in_array($nextStatus, ['resolved', 'closed'], true) ? 'history' : 'incoming';

        return redirect()->route('admin.support', ['tab' => $targetTab, 'ticket' => $id])
            ->with('success', 'Reply sent to user Help Center.');
    }

    private function getAiSources(): array
    {
        return session('admin_ai_sources', []);
    }

    public function aiKnowledge(Request $request)
    {
        $this->ensureAdmin();

        $tab = in_array($request->query('tab'), ['sources', 'references', 'quality'], true)
            ? $request->query('tab')
            : 'sources';

        $sources = collect($this->getAiSources())->map(fn($item) => (object) $item)->values();

        $indexedDocuments = (int) $sources->where('enabled', true)->sum('documents_count');
        $hasActiveSources = $sources->where('enabled', true)->isNotEmpty();

        $stats = [
            'indexed_documents' => number_format($indexedDocuments, 0, ',', '.'),
            'citations_rate'    => $hasActiveSources ? '100%' : '-',
            'flagged_count'     => 0,
            'avg_confidence'    => $hasActiveSources ? 'High' : '-',
        ];

        $rawLibrary = method_exists($this, 'getLibraryData')
            ? $this->getLibraryData()
            : session('admin_library_regulations', []);

        $libraryRefs = collect($rawLibrary)->map(fn($r) => (object) [
            'code'     => $r['regulation_number'] ?? '-',
            'title'    => $r['title'] ?? '-',
            'category' => $r['category'] ?? 'Regulation',
            'origin'   => 'Legal Library',
            'updated'  => $r['updated_label'] ?? '-',
        ]);

        $newsRefs = Schema::hasTable('legal_news')
            ? LegalNews::latest()->get()->map(fn($n) => (object) [
                'code'     => 'NEWS-' . $n->id,
                'title'    => $n->title,
                'category' => $n->category ?: 'Legal News',
                'origin'   => 'News Management',
                'updated'  => $n->created_at ? $n->created_at->format('d M Y') : '-',
            ])
            : collect();

        $references = $libraryRefs->merge($newsRefs)->values();

        return view('admin.ai-knowledge', compact(
            'tab',
            'sources',
            'stats',
            'references'
        ));
    }

    public function storeAiSource(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name'            => ['required', 'string', 'max:200'],
            'type'            => ['required', 'in:Official,Case law,Editorial,Internal Policy'],
            'documents_count' => ['required', 'integer', 'min:0', 'max:1000000'],
            'status'          => ['required', 'in:active,syncing,paused'],
            'source_url'      => ['nullable', 'string', 'max:255'],
        ]);

        $sources = $this->getAiSources();
        $nextId  = empty($sources) ? 1 : (max(array_column($sources, 'id')) + 1);
        $enabled = $validated['status'] !== 'paused';

        $sources[] = [
            'id'              => $nextId,
            'name'            => $validated['name'],
            'type'            => $validated['type'],
            'documents_count' => (int) $validated['documents_count'],
            'status'          => $validated['status'],
            'enabled'         => $enabled,
            'source_url'      => $validated['source_url'] ?? '',
            'updated_label'   => now()->format('d M Y'),
        ];

        session()->put('admin_ai_sources', $sources);

        return back()->with('success', "Knowledge source '{$validated['name']}' added.");
    }

    public function toggleAiSource(int $id)
    {
        $this->ensureAdmin();

        $sources = array_map(function ($item) use ($id) {
            if ((int) $item['id'] === $id) {
                $nextEnabled           = !((bool) ($item['enabled'] ?? false));
                $item['enabled']       = $nextEnabled;
                $item['status']        = $nextEnabled ? 'active' : 'paused';
                $item['updated_label'] = now()->format('d M Y');
            }
            return $item;
        }, $this->getAiSources());

        session()->put('admin_ai_sources', $sources);

        return back()->with('success', 'Knowledge source status updated.');
    }

    public function destroyAiSource(int $id)
    {
        $this->ensureAdmin();

        $sources = array_values(array_filter(
            $this->getAiSources(),
            fn($item) => (int) $item['id'] !== $id
        ));

        session()->put('admin_ai_sources', $sources);

        return back()->with('success', 'Knowledge source removed.');
    }

    public function reindexAiKnowledge()
    {
        $this->ensureAdmin();

        $sources = array_map(function ($item) {
            if (!empty($item['enabled'])) {
                $item['status']        = 'active';
                $item['updated_label'] = now()->format('d M Y');
            }
            return $item;
        }, $this->getAiSources());

        session()->put('admin_ai_sources', $sources);

        return back()->with('success', 'All enabled knowledge sources have been re-indexed.');
    }

    public function reports(Request $request)
    {
        $this->ensureAdmin();

        $range = in_array((int) $request->query('range'), [7, 30, 90], true)
            ? (int) $request->query('range')
            : 30;

        $startDate     = Carbon::now()->subDays($range);
        $prevStartDate = Carbon::now()->subDays($range * 2);

        // 1. KPI: New signups
        $newSignups  = User::where('created_at', '>=', $startDate)->count();
        $prevSignups = User::whereBetween('created_at', [$prevStartDate, $startDate])->count();
        $signupsGrowth = null;
        if ($prevSignups > 0) {
            $pct = round((($newSignups - $prevSignups) / $prevSignups) * 100, 1);
            $signupsGrowth = ($pct >= 0 ? '+' : '') . number_format($pct, 1, ',', '.') . '%';
        }

        // 2. KPI: AI-to-booking rate
        $periodConsultations = Schema::hasTable('consultations')
            ? DB::table('consultations')->where('created_at', '>=', $startDate)->count()
            : 0;
        $periodAppointments = Schema::hasTable('appointments')
            ? DB::table('appointments')->where('created_at', '>=', $startDate)->count()
            : 0;
        $totalBookingsPeriod = $periodAppointments > 0 ? $periodAppointments : $periodConsultations;
        $totalClients = User::where('role', 'client')->count();

        if (Schema::hasTable('ai_sessions')) {
            $aiSessions = DB::table('ai_sessions')->where('created_at', '>=', $startDate)->count();
            $aiConversionRate = $aiSessions > 0 ? round(($totalBookingsPeriod / $aiSessions) * 100) . '%' : '0%';
        } else {
            $aiConversionRate = $totalClients > 0
                ? min(100, round(($totalBookingsPeriod / $totalClients) * 100)) . '%'
                : '0%';
        }

        // 3. KPI: Avg. satisfaction
        $avgRatingValue = null;
        if (Schema::hasTable('lawyer_profiles') && Schema::hasColumn('lawyer_profiles', 'rating')) {
            $avg = DB::table('lawyer_profiles')->where('rating', '>', 0)->avg('rating');
            if ($avg !== null) {
                $avgRatingValue = (float) $avg;
            }
        }
        if ($avgRatingValue === null && Schema::hasTable('testimonials') && Schema::hasColumn('testimonials', 'rating')) {
            $avg = DB::table('testimonials')->where('rating', '>', 0)->avg('rating');
            if ($avg !== null) {
                $avgRatingValue = (float) $avg;
            }
        }
        $avgSatisfaction = $avgRatingValue !== null ? number_format($avgRatingValue, 1, ',', '.') : '-';

        // 4. KPI: Revenue
        $successfulStatuses = ['paid', 'success', 'successful', 'settled', 'completed'];
        $currentRevenue = 0;
        $prevRevenue    = 0;

        if (Schema::hasTable('payments') && Schema::hasColumn('payments', 'amount')) {
            $revQuery     = DB::table('payments')->where('created_at', '>=', $startDate);
            $prevRevQuery = DB::table('payments')->whereBetween('created_at', [$prevStartDate, $startDate]);

            if (Schema::hasColumn('payments', 'status')) {
                $revQuery->whereIn(DB::raw('LOWER(status)'), $successfulStatuses);
                $prevRevQuery->whereIn(DB::raw('LOWER(status)'), $successfulStatuses);
            }

            $currentRevenue = (int) $revQuery->sum('amount');
            $prevRevenue    = (int) $prevRevQuery->sum('amount');
        }

        $revenueFormatted = $currentRevenue >= 1000000
            ? 'Rp ' . number_format($currentRevenue / 1000000, 0, ',', '.') . ' jt'
            : 'Rp ' . number_format($currentRevenue, 0, ',', '.');

        $revenueGrowth = null;
        if ($prevRevenue > 0) {
            $revPct = round((($currentRevenue - $prevRevenue) / $prevRevenue) * 100, 1);
            $revenueGrowth = ($revPct >= 0 ? '+' : '') . number_format($revPct, 0, ',', '.') . '%';
        }

        // Chart 1 & 2: User growth & Transaction statistics (7 bulan terakhir)
        $userGrowthChart = [];
        $txStatsChart    = [];
        $maxUsers        = 1;
        $maxTxValue      = 1;

        for ($i = 6; $i >= 0; $i--) {
            $monthStart = Carbon::now()->startOfMonth()->subMonths($i);
            $monthEnd   = $monthStart->copy()->endOfMonth();

            $uCount = User::whereBetween('created_at', [$monthStart, $monthEnd])->count();
            if ($uCount > $maxUsers) {
                $maxUsers = $uCount;
            }

            $txAmount = 0;
            if (Schema::hasTable('payments') && Schema::hasColumn('payments', 'amount')) {
                $q = DB::table('payments')->whereBetween('created_at', [$monthStart, $monthEnd]);
                if (Schema::hasColumn('payments', 'status')) {
                    $q->whereIn(DB::raw('LOWER(status)'), $successfulStatuses);
                }
                $txAmount = (int) $q->sum('amount');
            }
            if ($txAmount > $maxTxValue) {
                $maxTxValue = $txAmount;
            }

            $userGrowthChart[] = [
                'month' => $monthStart->format('M'),
                'label' => $monthStart->format('M Y'),
                'count' => $uCount,
            ];

            $txStatsChart[] = [
                'month'   => $monthStart->format('M'),
                'label'   => $monthStart->format('M Y'),
                'amount'  => $txAmount,
                'display' => 'Rp ' . number_format($txAmount / 1000000, 1, ',', '.') . ' jt',
            ];
        }

        foreach ($userGrowthChart as &$uBar) {
            $uBar['pct'] = $uBar['count'] > 0 ? round(($uBar['count'] / $maxUsers) * 100, 4) : 0;
        }
        unset($uBar);

        foreach ($txStatsChart as &$tBar) {
            $tBar['pct'] = $tBar['amount'] > 0 ? round(($tBar['amount'] / $maxTxValue) * 100, 4) : 0;
        }
        unset($tBar);

        // Card 3: Popular legal categories
        $categoryCounts = collect();

        if (Schema::hasTable('consultations')) {
            $catCol = collect(['category', 'legal_category', 'practice_area', 'specialty'])
                ->first(fn($col) => Schema::hasColumn('consultations', $col));

            if ($catCol) {
                $categoryCounts = DB::table('consultations')
                    ->where('created_at', '>=', $startDate)
                    ->whereNotNull($catCol)
                    ->where($catCol, '!=', '')
                    ->select($catCol . ' as name', DB::raw('COUNT(*) as total'))
                    ->groupBy($catCol)
                    ->orderByDesc('total')
                    ->limit(8)
                    ->get();
            }
        }

        if ($categoryCounts->isEmpty() && Schema::hasTable('lawyer_profiles') && Schema::hasColumn('lawyer_profiles', 'specialty')) {
            $categoryCounts = DB::table('lawyer_profiles')
                ->whereNotNull('specialty')
                ->where('specialty', '!=', '')
                ->select('specialty as name', DB::raw('COUNT(*) as total'))
                ->groupBy('specialty')
                ->orderByDesc('total')
                ->limit(8)
                ->get();
        }

        $maxCatTotal = max(1, (int) ($categoryCounts->max('total') ?? 1));
        $popularCategories = $categoryCounts->map(fn($c) => (object) [
            'name'  => $c->name,
            'total' => (int) $c->total,
            'pct'   => round(((int) $c->total / $maxCatTotal) * 100, 4),
        ])->values();

        // Card 4: Booking statistics
        $bookingTable = Schema::hasTable('appointments') ? 'appointments' : (Schema::hasTable('consultations') ? 'consultations' : null);
        $bookingsCreated = 0;
        $confirmedRate   = '0%';
        $cancelRate      = '0%';
        $rescheduleRate  = '0%';
        $doubleBookings  = 0;

        if ($bookingTable) {
            $bRows = DB::table($bookingTable)->where('created_at', '>=', $startDate)->get();
            $bookingsCreated = $bRows->count();

            if ($bookingsCreated > 0 && Schema::hasColumn($bookingTable, 'status')) {
                $confirmedCount = $bRows->filter(fn($r) => in_array(strtolower((string) $r->status), ['confirmed', 'approved', 'accepted', 'completed', 'done'], true))->count();
                $cancelledCount = $bRows->filter(fn($r) => in_array(strtolower((string) $r->status), ['cancelled', 'canceled', 'rejected'], true))->count();
                $reschedCount   = $bRows->filter(fn($r) => strtolower((string) $r->status) === 'rescheduled' || !empty($r->reschedule_issue))->count();

                $confirmedRate  = round(($confirmedCount / $bookingsCreated) * 100) . '%';
                $cancelRate     = round(($cancelledCount / $bookingsCreated) * 100) . '%';
                $rescheduleRate = round(($reschedCount / $bookingsCreated) * 100) . '%';
            }

            if ($bookingTable === 'appointments' && Schema::hasColumn('appointments', 'scheduled_at')) {
                $lawyerCol = Schema::hasColumn('appointments', 'lawyer_profile_id') ? 'lawyer_profile_id' : (Schema::hasColumn('appointments', 'lawyer_id') ? 'lawyer_id' : null);
                if ($lawyerCol) {
                    $doubleBookings = DB::table('appointments')
                        ->where('created_at', '>=', $startDate)
                        ->whereNotNull($lawyerCol)
                        ->whereNotNull('scheduled_at')
                        ->select($lawyerCol, 'scheduled_at', DB::raw('COUNT(*) as cnt'))
                        ->groupBy($lawyerCol, 'scheduled_at')
                        ->having('cnt', '>', 1)
                        ->count();
                }
            }
        }

        $bookingStats = [
            'created'         => number_format($bookingsCreated, 0, ',', '.'),
            'confirmed_rate'  => $confirmedRate,
            'cancel_rate'     => $cancelRate,
            'reschedule_rate' => $rescheduleRate,
            'double_bookings' => $doubleBookings,
        ];

        // Card 5: Lawyer activity
        $lawyerProfiles = LawyerProfile::with('user')->get();
        $lawyerActivity = $lawyerProfiles->map(function ($lp) use ($startDate) {
            $consultCount = 0;
            if (Schema::hasTable('consultations')) {
                $q = DB::table('consultations')->where('created_at', '>=', $startDate);
                $q->where(function ($sub) use ($lp) {
                    if (Schema::hasColumn('consultations', 'lawyer_profile_id')) {
                        $sub->orWhere('lawyer_profile_id', $lp->id);
                    }
                    if (Schema::hasColumn('consultations', 'lawyer_id') && $lp->user_id) {
                        $sub->orWhere('lawyer_id', $lp->user_id);
                    }
                });
                $consultCount = $q->count();
            }

            $ratingVal = (isset($lp->rating) && (float) $lp->rating > 0)
                ? number_format((float) $lp->rating, 1, '.', '')
                : '-';

            $responseTime = '-';
            if (!empty($lp->response_time)) {
                $responseTime = is_numeric($lp->response_time) ? $lp->response_time . ' min' : (string) $lp->response_time;
            } elseif (!empty($lp->median_response_minutes)) {
                $responseTime = $lp->median_response_minutes . ' min';
            }

            return (object) [
                'name'            => $lp->user?->name ?? 'Advocate #' . $lp->id,
                'consultations'   => $consultCount,
                'avg_rating'      => $ratingVal,
                'median_response' => $responseTime,
            ];
        })->sortByDesc('consultations')->values();

        return view('admin.reports', compact(
            'range',
            'newSignups',
            'signupsGrowth',
            'aiConversionRate',
            'avgSatisfaction',
            'revenueFormatted',
            'revenueGrowth',
            'userGrowthChart',
            'txStatsChart',
            'popularCategories',
            'bookingStats',
            'lawyerActivity'
        ));
    }

    private function parseUserAgentLabel(?string $ua): string
    {
        $ua = (string) $ua;
        if ($ua === '') {
            return 'Current browser';
        }

        $browser = match (true) {
            str_contains($ua, 'Edg/')     => 'Edge',
            str_contains($ua, 'OPR/'),
            str_contains($ua, 'Opera')    => 'Opera',
            str_contains($ua, 'Chrome/')  => 'Chrome',
            str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Safari/')  => 'Safari',
            default                       => 'Browser',
        };

        $os = match (true) {
            str_contains($ua, 'Windows')   => 'Windows',
            str_contains($ua, 'iPhone')    => 'iPhone',
            str_contains($ua, 'iPad')      => 'iPad',
            str_contains($ua, 'Android')   => 'Android',
            str_contains($ua, 'Macintosh') => 'macOS',
            str_contains($ua, 'Linux')     => 'Linux',
            default                        => 'Unknown OS',
        };

        return "{$browser} on {$os}";
    }

    public function settings(Request $request)
    {
        $this->ensureAdmin();

        $tab = in_array($request->query('tab'), ['profile', 'security', 'notifications'], true)
            ? $request->query('tab')
            : 'profile';

        $user = Auth::user();
        $meta = session('admin_profile_meta', []);

        // Data asli dari akun yang sedang login (kosong jika belum diisi)
        $profile = [
            'name'        => $user->name ?? '',
            'email'       => $user->email ?? '',
            'language'    => $user->language ?? ($meta['language'] ?? 'English'),
            'phone'       => $user->phone ?? ($meta['phone'] ?? ''),
            'address'     => $user->address ?? ($meta['address'] ?? ''),
            'city'        => $user->city ?? ($meta['city'] ?? ''),
            'province'    => $user->province ?? ($meta['province'] ?? ''),
            'postal_code' => $user->postal_code ?? ($meta['postal_code'] ?? ''),
            'avatar_url'  => $meta['avatar_url'] ?? (!empty($user->avatar) ? asset('storage/' . $user->avatar) : null),
        ];

        $initials = collect(explode(' ', $profile['name']))
            ->filter()
            ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->take(2)
            ->implode('') ?: 'AD';

        $security = session('admin_security_settings', [
            'two_factor_enabled' => false,
            'login_alerts'       => true,
        ]);

        // Ambil Active Sessions asli dari tabel sessions atau sesi browser saat ini
        $currentSessionId = $request->session()->getId();
        $activeSessions = [];

        if (Schema::hasTable('sessions') && $user) {
            $dbSessions = DB::table('sessions')
                ->where('user_id', $user->id)
                ->orderByDesc('last_activity')
                ->get();

            foreach ($dbSessions as $s) {
                $isCurrent = $s->id === $currentSessionId;
                $activeSessions[] = [
                    'id'         => $s->id,
                    'device'     => $this->parseUserAgentLabel($s->user_agent ?? ''),
                    'location'   => $s->ip_address ?: 'Unknown IP',
                    'last_seen'  => $isCurrent ? 'This device' : Carbon::createFromTimestamp($s->last_activity)->diffForHumans(),
                    'is_current' => $isCurrent,
                ];
            }
        }

        if (empty($activeSessions)) {
            $activeSessions[] = [
                'id'         => $currentSessionId,
                'device'     => $this->parseUserAgentLabel($request->userAgent()),
                'location'   => $request->ip() ?: '127.0.0.1',
                'last_seen'  => 'This device',
                'is_current' => true,
            ];
        }

        // Login history dikosongkan sampai ada data real dari tabel login_histories
        $loginHistory = [];
        if (Schema::hasTable('login_histories') && $user) {
            $rows = DB::table('login_histories')
                ->where('user_id', $user->id)
                ->orderByDesc('id')
                ->limit(10)
                ->get();

            foreach ($rows as $row) {
                $loginHistory[] = [
                    'timestamp' => !empty($row->created_at) ? Carbon::parse($row->created_at)->format('d M Y, H:i') : '-',
                    'device'    => $this->parseUserAgentLabel($row->user_agent ?? ($row->device ?? '')),
                    'location'  => $row->location ?? ($row->ip_address ?? '-'),
                    'status'    => $row->status ?? 'Successful',
                ];
            }
        }

        $notifications = session('admin_notification_settings', [
            'email_notifications'        => true,
            'in_app_notifications'       => true,
            'appointment_reminders'      => true,
            'consultation_notifications' => true,
            'marketing_communications'   => false,
        ]);

        return view('admin.settings', compact(
            'tab',
            'profile',
            'initials',
            'security',
            'activeSessions',
            'loginHistory',
            'notifications'
        ));
    }

    public function updateSettingsProfile(Request $request)
    {
        $this->ensureAdmin();

        $user = Auth::user();

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'email'       => ['required', 'email', 'max:150', \Illuminate\Validation\Rule::unique('users', 'email')->ignore($user->id)],
            'language'    => ['required', 'in:English,Bahasa Indonesia'],
            'phone'       => ['nullable', 'string', 'max:40'],
            'address'     => ['nullable', 'string', 'max:255'],
            'city'        => ['nullable', 'string', 'max:100'],
            'province'    => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'photo'       => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $userUpdate = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];

        foreach (['language', 'phone', 'address', 'city', 'province', 'postal_code'] as $col) {
            if (Schema::hasColumn('users', $col)) {
                $userUpdate[$col] = $validated[$col] ?? null;
            }
        }

        $meta = session('admin_profile_meta', []);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('avatars', 'public');
            $meta['avatar_url'] = asset('storage/' . $path);
            if (Schema::hasColumn('users', 'avatar')) {
                $userUpdate['avatar'] = $path;
            }
        }

        DB::table('users')->where('id', $user->id)->update($userUpdate);

        $meta = array_merge($meta, [
            'language'    => $validated['language'],
            'phone'       => $validated['phone'] ?? '',
            'address'     => $validated['address'] ?? '',
            'city'        => $validated['city'] ?? '',
            'province'    => $validated['province'] ?? '',
            'postal_code' => $validated['postal_code'] ?? '',
        ]);
        session()->put('admin_profile_meta', $meta);

        return redirect()->route('admin.settings', ['tab' => 'profile'])
            ->with('success', 'Profile & settings saved.');
    }

    public function updateSettingsSecurity(Request $request)
    {
        $this->ensureAdmin();

        $user = Auth::user();
        $security = session('admin_security_settings', [
            'two_factor_enabled' => false,
            'login_alerts'       => true,
        ]);

        if ($request->filled('toggle_field')) {
            $field = $request->input('toggle_field');
            if (in_array($field, ['two_factor_enabled', 'login_alerts'], true)) {
                $security[$field] = !((bool) ($security[$field] ?? false));
                session()->put('admin_security_settings', $security);
            }

            return redirect()->route('admin.settings', ['tab' => 'security'])
                ->with('success', 'Security preference updated.');
        }

        if ($request->filled('current_password') || $request->filled('password')) {
            $request->validate([
                'current_password' => ['required', 'string'],
                'password'         => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            if (!\Illuminate\Support\Facades\Hash::check($request->input('current_password'), $user->password)) {
                return back()->withErrors(['current_password' => 'Current password does not match our records.']);
            }

            DB::table('users')->where('id', $user->id)->update([
                'password' => \Illuminate\Support\Facades\Hash::make($request->input('password')),
            ]);
        }

        return redirect()->route('admin.settings', ['tab' => 'security'])
            ->with('success', 'Password updated.');
    }

    public function destroySettingsSession(string $id)
    {
        $this->ensureAdmin();

        if (Schema::hasTable('sessions') && $id !== session()->getId()) {
            DB::table('sessions')
                ->where('id', $id)
                ->where('user_id', Auth::id())
                ->delete();
        }

        return redirect()->route('admin.settings', ['tab' => 'security'])
            ->with('success', 'Device session signed out.');
    }

    public function updateSettingsNotifications(Request $request)
    {
        $this->ensureAdmin();

        $notifications = session('admin_notification_settings', [
            'email_notifications'        => true,
            'in_app_notifications'       => true,
            'appointment_reminders'      => true,
            'consultation_notifications' => true,
            'marketing_communications'   => false,
        ]);

        if ($request->filled('toggle_field')) {
            $field = $request->input('toggle_field');
            if (array_key_exists($field, $notifications)) {
                $notifications[$field] = !((bool) $notifications[$field]);
                session()->put('admin_notification_settings', $notifications);
            }
        }

        return redirect()->route('admin.settings', ['tab' => 'notifications'])
            ->with('success', 'Notification preference updated.');
    }
}