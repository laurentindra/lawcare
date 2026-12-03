<?php

namespace App\Http\Controllers;

use App\Models\LawyerProfile;
use App\Models\LegalNews;
use App\Models\LegalRegulation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    private function ensureClient(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'client') {
            abort(403, 'Unauthorized access.');
        }
    }

    private function makeInitials(string $name): string
    {
        return collect(explode(' ', trim($name)))
            ->filter()
            ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->take(2)
            ->implode('') ?: 'CL';
    }

    private function parseFlexibleDate(?string $rawDate, ?string $rawTime = null): ?Carbon
    {
        if (!$rawDate) {
            return null;
        }

        $combined = trim($rawDate);
        if ($rawTime && !str_contains($combined, ':')) {
            $combined .= ' ' . trim($rawTime);
        }

        try {
            return Carbon::parse($combined);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function getClientConsultations(int $userId)
    {
        if (!Schema::hasTable('consultations')) {
            return collect();
        }

        $clientCol = Schema::hasColumn('consultations', 'client_id')
            ? 'client_id'
            : (Schema::hasColumn('consultations', 'user_id') ? 'user_id' : null);

        if (!$clientCol) {
            return collect();
        }

        $lawyersByProfile = Schema::hasTable('lawyer_profiles')
            ? LawyerProfile::with('user')->get()->keyBy('id')
            : collect();
        $lawyersByUser = Schema::hasTable('lawyer_profiles')
            ? LawyerProfile::with('user')->get()->keyBy('user_id')
            : collect();

        return DB::table('consultations')
            ->where($clientCol, $userId)
            ->orderByDesc('id')
            ->get()
            ->map(function ($row) use ($lawyersByProfile, $lawyersByUser) {
                $lp = null;
                if (!empty($row->lawyer_profile_id)) {
                    $lp = $lawyersByProfile->get($row->lawyer_profile_id);
                } elseif (!empty($row->lawyer_id)) {
                    $lp = $lawyersByUser->get($row->lawyer_id) ?? $lawyersByProfile->get($row->lawyer_id);
                }

                $rawStatus = strtolower((string) ($row->status ?? 'pending'));
                $status = match ($rawStatus) {
                    'confirmed', 'approved', 'accepted', 'active', 'in_progress' => 'active',
                    'completed', 'done', 'finished'                              => 'completed',
                    'cancelled', 'canceled', 'rejected'                          => 'cancelled',
                    default                                                      => 'pending',
                };

                $scheduledRaw = $row->scheduled_at
                    ?? $row->consultation_date
                    ?? $row->date
                    ?? $row->created_at
                    ?? null;
                $carbon     = $this->parseFlexibleDate($scheduledRaw ? (string) $scheduledRaw : null);
                $lawyerName = $lp?->user?->name ?? 'Unassigned Lawyer';

                return (object) [
                    'id'              => (int) $row->id,
                    'code'            => 'LC-' . (2000 + (int) $row->id),
                    'consult_code'    => 'CN-' . (9000 + (int) $row->id),
                    'has_lawyer'      => $lp !== null,
                    'lawyer_name'     => $lawyerName,
                    'lawyer_initials' => $this->makeInitials($lawyerName),
                    'lawyer_spec'     => $lp?->specialty ?? ($row->category ?? 'General Law'),
                    'topic'           => $row->topic ?? $row->subject ?? $row->category ?? 'Legal Consultation',
                    'description'     => $row->description ?? $row->notes ?? $row->message ?? '',
                    'meeting_type'    => ucfirst((string) ($row->meeting_type ?? $row->consultation_type ?? 'Online')),
                    'fee'             => (int) ($row->fee ?? $row->amount ?? $lp?->consultation_fee ?? $lp?->hourly_rate ?? 0),
                    'status'          => $status,
                    'progress'        => $status === 'completed' ? 100 : ($status === 'active' ? 60 : 25),
                    'next_step'       => $status === 'completed'
                        ? 'Case completed'
                        : ($status === 'active' ? 'Attend scheduled consultation session' : 'Awaiting lawyer confirmation'),
                    'scheduled_label' => $carbon ? $carbon->format('D, d M Y, H:i') : 'Flexible schedule',
                    'created_at'      => $row->created_at ?? null,
                    'created_ago'     => !empty($row->created_at) ? Carbon::parse($row->created_at)->diffForHumans() : 'Recently',
                ];
            });
    }

    private function getClientAppointments(int $userId)
    {
        if (!Schema::hasTable('appointments')) {
            return collect();
        }

        $clientCol = Schema::hasColumn('appointments', 'client_id')
            ? 'client_id'
            : (Schema::hasColumn('appointments', 'user_id') ? 'user_id' : null);

        if (!$clientCol) {
            return collect();
        }

        $orderCol = collect(['scheduled_at', 'appointment_date', 'scheduled_date', 'schedule_date', 'date', 'created_at', 'id'])
            ->first(fn($col) => Schema::hasColumn('appointments', $col)) ?? 'id';

        $lawyersByProfile = Schema::hasTable('lawyer_profiles')
            ? LawyerProfile::with('user')->get()->keyBy('id')
            : collect();
        $lawyersByUser = Schema::hasTable('lawyer_profiles')
            ? LawyerProfile::with('user')->get()->keyBy('user_id')
            : collect();

        return DB::table('appointments')
            ->where($clientCol, $userId)
            ->orderBy($orderCol)
            ->get()
            ->map(function ($row) use ($lawyersByProfile, $lawyersByUser) {
                $lp = null;
                if (!empty($row->lawyer_profile_id)) {
                    $lp = $lawyersByProfile->get($row->lawyer_profile_id);
                } elseif (!empty($row->lawyer_id)) {
                    $lp = $lawyersByUser->get($row->lawyer_id) ?? $lawyersByProfile->get($row->lawyer_id);
                }

                $scheduledRaw = $row->scheduled_at
                    ?? $row->appointment_date
                    ?? $row->scheduled_date
                    ?? $row->schedule_date
                    ?? $row->date
                    ?? $row->created_at
                    ?? null;
                $timeRaw = $row->appointment_time ?? $row->scheduled_time ?? $row->time ?? null;
                $carbon  = $this->parseFlexibleDate(
                    $scheduledRaw ? (string) $scheduledRaw : null,
                    $timeRaw ? (string) $timeRaw : null
                );

                return (object) [
                    'id'              => (int) $row->id,
                    'code'            => 'AP-' . (3300 + (int) $row->id),
                    'lawyer_name'     => $lp?->user?->name ?? 'Advocate',
                    'lawyer_spec'     => $lp?->specialty ?? 'Legal Counsel',
                    'topic'           => $row->topic ?? $row->notes ?? 'Scheduled Session',
                    'meeting_type'    => ucfirst((string) ($row->meeting_type ?? 'Online')),
                    'status'          => strtolower((string) ($row->status ?? 'confirmed')),
                    'scheduled_raw'   => $scheduledRaw,
                    'scheduled_label' => $carbon ? $carbon->format('D, d M Y, H:i') : 'TBD',
                    'hero_label'      => $carbon ? $carbon->format('D, d M Y \a\t H:i') : 'upcoming',
                ];
            });
    }

    private function getClientPayments(int $userId)
    {
        if (!Schema::hasTable('payments')) {
            return collect();
        }

        $userCol = Schema::hasColumn('payments', 'user_id')
            ? 'user_id'
            : (Schema::hasColumn('payments', 'client_id') ? 'client_id' : null);

        if (!$userCol) {
            return collect();
        }

        return DB::table('payments')
            ->where($userCol, $userId)
            ->orderByDesc('id')
            ->get()
            ->map(function ($row) {
                $rawStatus = strtolower((string) ($row->status ?? 'pending'));
                $status = match ($rawStatus) {
                    'paid', 'success', 'successful', 'settled', 'completed' => 'paid',
                    'failed', 'cancelled', 'expired'                        => 'failed',
                    default                                                 => 'pending',
                };

                return (object) [
                    'id'            => (int) $row->id,
                    'invoice_code'  => $row->invoice_number ?? $row->reference ?? 'TX-' . (70400 + (int) $row->id),
                    'description'   => $row->description ?? $row->notes ?? 'Legal Consultation Fee',
                    'method'        => strtoupper((string) ($row->payment_method ?? $row->method ?? 'Virtual Account')),
                    'amount'        => (int) ($row->amount ?? 0),
                    'status'        => $status,
                    'created_ago'   => !empty($row->created_at) ? Carbon::parse($row->created_at)->diffForHumans() : 'Recently',
                    'created_label' => !empty($row->created_at) ? Carbon::parse($row->created_at)->format('d M Y, H:i') : '-',
                ];
            });
    }

    public function dashboard()
    {
        $this->ensureClient();

        $userId        = (int) Auth::id();
        $consultations = $this->getClientConsultations($userId);
        $appointments  = $this->getClientAppointments($userId);
        $payments      = $this->getClientPayments($userId);

        $cases = $consultations->map(fn($c) => (object) [
            'id'        => $c->id,
            'code'      => $c->code,
            'category'  => $c->lawyer_spec,
            'title'     => $c->topic,
            'status'    => $c->status,
            'progress'  => $c->progress,
            'next_step' => $c->next_step,
        ]);

        $activeCasesCount         = $cases->whereIn('status', ['active', 'pending'])->count();
        $totalCasesCount          = $cases->count();
        $activeConsultations      = $consultations->whereIn('status', ['active', 'pending'])->values();
        $activeConsultationsCount = $activeConsultations->count();

        $upcomingAppointments = $appointments
            ->whereIn('status', ['confirmed', 'scheduled', 'pending'])
            ->values();
        $nextAppointment = $upcomingAppointments->first();

        $waitingCase = $consultations->first(fn($c) => !$c->has_lawyer && in_array($c->status, ['pending', 'active'], true));

        $unreadNotificationsCount = 0;
        if (Schema::hasTable('notifications')) {
            if (Schema::hasColumn('notifications', 'notifiable_id')) {
                $unreadNotificationsCount = DB::table('notifications')
                    ->where('notifiable_id', $userId)
                    ->whereNull('read_at')
                    ->count();
            } elseif (Schema::hasColumn('notifications', 'user_id')) {
                $q = DB::table('notifications')->where('user_id', $userId);
                if (Schema::hasColumn('notifications', 'is_read')) {
                    $q->where('is_read', false);
                }
                $unreadNotificationsCount = $q->count();
            }
        }

        $reviewedIds     = session('client_reviewed_consultations', []);
        $pendingFeedback = $consultations->first(fn($c) => $c->status === 'completed' && !in_array($c->id, $reviewedIds, true));

        $recentActivities = collect();
        foreach ($consultations->take(3) as $c) {
            $recentActivities->push((object) [
                'title' => 'Consultation requested: ' . $c->topic,
                'meta'  => $c->code . ' · ' . $c->created_ago,
            ]);
        }
        foreach ($payments->where('status', 'paid')->take(2) as $p) {
            $recentActivities->push((object) [
                'title' => 'Payment ' . $p->invoice_code . ' successful',
                'meta'  => 'Rp ' . number_format($p->amount, 0, ',', '.') . ' · ' . $p->created_ago,
            ]);
        }

        return view('client.dashboard', compact(
            'cases',
            'activeCasesCount',
            'totalCasesCount',
            'activeConsultations',
            'activeConsultationsCount',
            'upcomingAppointments',
            'nextAppointment',
            'waitingCase',
            'unreadNotificationsCount',
            'pendingFeedback',
            'recentActivities'
        ));
    }

    public function cases()
    {
        $this->ensureClient();
        $userId = (int) Auth::id();
        return view('client.consultations', [
            'tab'             => 'consultations',
            'consultations'   => $this->getClientConsultations($userId),
            'appointments'    => $this->getClientAppointments($userId),
            'verifiedLawyers' => Schema::hasTable('lawyer_profiles') ? LawyerProfile::with('user')->where('is_verified', true)->get() : collect(),
        ]);
    }

    public function lawyers(Request $request)
    {
        $this->ensureClient();

        $q    = trim((string) $request->query('q', ''));
        $spec = trim((string) $request->query('specialty', ''));

        if (!Schema::hasTable('lawyer_profiles')) {
            return view('client.lawyers', [
                'lawyers'     => collect(),
                'specialties' => collect(),
                'q'           => $q,
                'spec'        => $spec,
            ]);
        }

        $query = LawyerProfile::with('user')->where('is_verified', true);

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('specialty', 'like', "%{$q}%")
                    ->orWhere('firm_name', 'like', "%{$q}%")
                    ->orWhere('city', 'like', "%{$q}%")
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%"));
            });
        }

        if ($spec !== '') {
            $query->where('specialty', $spec);
        }

        $lawyers = $query->orderByDesc('rating')->get();
        $specialties = LawyerProfile::where('is_verified', true)
            ->whereNotNull('specialty')
            ->where('specialty', '!=', '')
            ->distinct()
            ->pluck('specialty');

        return view('client.lawyers', compact('lawyers', 'specialties', 'q', 'spec'));
    }

    public function consultations(Request $request)
    {
        $this->ensureClient();

        $tab             = in_array($request->query('tab'), ['consultations', 'appointments'], true) ? $request->query('tab') : 'consultations';
        $userId          = (int) Auth::id();
        $consultations   = $this->getClientConsultations($userId);
        $appointments    = $this->getClientAppointments($userId);
        $verifiedLawyers = Schema::hasTable('lawyer_profiles') ? LawyerProfile::with('user')->where('is_verified', true)->get() : collect();

        return view('client.consultations', compact('tab', 'consultations', 'appointments', 'verifiedLawyers'));
    }

    public function appointments()
    {
        $this->ensureClient();
        $userId = (int) Auth::id();
        return view('client.consultations', [
            'tab'             => 'appointments',
            'consultations'   => $this->getClientConsultations($userId),
            'appointments'    => $this->getClientAppointments($userId),
            'verifiedLawyers' => Schema::hasTable('lawyer_profiles') ? LawyerProfile::with('user')->where('is_verified', true)->get() : collect(),
        ]);
    }

    public function bookConsultation(Request $request)
    {
        $this->ensureClient();

        $validated = $request->validate([
            'lawyer_profile_id' => ['required', 'integer', 'exists:lawyer_profiles,id'],
            'topic'             => ['required', 'string', 'max:180'],
            'meeting_type'      => ['required', 'in:Online,Offline'],
            'scheduled_at'      => ['required', 'date'],
            'description'       => ['required', 'string', 'max:2000'],
        ]);

        $userId = (int) Auth::id();
        $lawyer = LawyerProfile::with('user')->findOrFail($validated['lawyer_profile_id']);
        $fee    = (int) ($lawyer->consultation_fee ?? $lawyer->hourly_rate ?? 350000);
        $sched  = Carbon::parse($validated['scheduled_at']);

        $consultationId = null;

        if (Schema::hasTable('consultations')) {
            $data = [
                'status'     => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('consultations', 'client_id')) {
                $data['client_id'] = $userId;
            } elseif (Schema::hasColumn('consultations', 'user_id')) {
                $data['user_id'] = $userId;
            }

            if (Schema::hasColumn('consultations', 'lawyer_profile_id')) {
                $data['lawyer_profile_id'] = $lawyer->id;
            }
            if (Schema::hasColumn('consultations', 'lawyer_id') && $lawyer->user_id) {
                $data['lawyer_id'] = $lawyer->user_id;
            }

            foreach (['topic', 'subject', 'category'] as $col) {
                if (Schema::hasColumn('consultations', $col)) {
                    $data[$col] = $validated['topic'];
                }
            }
            foreach (['description', 'notes', 'message'] as $col) {
                if (Schema::hasColumn('consultations', $col)) {
                    $data[$col] = $validated['description'];
                }
            }
            if (Schema::hasColumn('consultations', 'meeting_type')) {
                $data['meeting_type'] = strtolower($validated['meeting_type']);
            }
            foreach (['scheduled_at', 'consultation_date', 'date'] as $col) {
                if (Schema::hasColumn('consultations', $col)) {
                    $data[$col] = $sched;
                    break;
                }
            }
            if (Schema::hasColumn('consultations', 'fee')) {
                $data['fee'] = $fee;
            } elseif (Schema::hasColumn('consultations', 'amount')) {
                $data['amount'] = $fee;
            }

            $consultationId = DB::table('consultations')->insertGetId($data);
        }

        if (Schema::hasTable('appointments')) {
            $aptData = [
                'status'     => 'confirmed',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('appointments', 'client_id')) {
                $aptData['client_id'] = $userId;
            } elseif (Schema::hasColumn('appointments', 'user_id')) {
                $aptData['user_id'] = $userId;
            }
            if (Schema::hasColumn('appointments', 'lawyer_profile_id')) {
                $aptData['lawyer_profile_id'] = $lawyer->id;
            }
            if (Schema::hasColumn('appointments', 'lawyer_id') && $lawyer->user_id) {
                $aptData['lawyer_id'] = $lawyer->user_id;
            }
            if ($consultationId && Schema::hasColumn('appointments', 'consultation_id')) {
                $aptData['consultation_id'] = $consultationId;
            }

            $hasSeparateTime = Schema::hasColumn('appointments', 'appointment_time') || Schema::hasColumn('appointments', 'time');
            foreach (['scheduled_at', 'appointment_date', 'scheduled_date', 'schedule_date', 'date'] as $col) {
                if (Schema::hasColumn('appointments', $col)) {
                    $aptData[$col] = ($hasSeparateTime && in_array($col, ['appointment_date', 'date'], true))
                        ? $sched->toDateString()
                        : $sched;
                    break;
                }
            }
            if (Schema::hasColumn('appointments', 'appointment_time')) {
                $aptData['appointment_time'] = $sched->format('H:i:s');
            } elseif (Schema::hasColumn('appointments', 'time')) {
                $aptData['time'] = $sched->format('H:i:s');
            }

            if (Schema::hasColumn('appointments', 'meeting_type')) {
                $aptData['meeting_type'] = strtolower($validated['meeting_type']);
            }
            if (Schema::hasColumn('appointments', 'notes')) {
                $aptData['notes'] = $validated['topic'];
            }

            DB::table('appointments')->insert($aptData);
        }

        if (Schema::hasTable('payments')) {
            $payData = [
                'amount'     => $fee,
                'status'     => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('payments', 'user_id')) {
                $payData['user_id'] = $userId;
            } elseif (Schema::hasColumn('payments', 'client_id')) {
                $payData['client_id'] = $userId;
            }
            if ($consultationId && Schema::hasColumn('payments', 'consultation_id')) {
                $payData['consultation_id'] = $consultationId;
            }
            if (Schema::hasColumn('payments', 'invoice_number')) {
                $payData['invoice_number'] = 'TX-' . rand(70500, 79999);
            }
            if (Schema::hasColumn('payments', 'description')) {
                $payData['description'] = 'Consultation: ' . $validated['topic'];
            }

            DB::table('payments')->insert($payData);
        }

        return redirect()->route('client.dashboard')
            ->with('success', 'Consultation booked successfully!');
    }

    public function cancelConsultation(int $id)
    {
        $this->ensureClient();

        if (Schema::hasTable('consultations')) {
            $clientCol = Schema::hasColumn('consultations', 'client_id') ? 'client_id' : 'user_id';
            DB::table('consultations')
                ->where('id', $id)
                ->where($clientCol, Auth::id())
                ->update(['status' => 'cancelled', 'updated_at' => now()]);
        }

        return back()->with('success', 'Consultation cancelled.');
    }

    public function documents()
    {
        $this->ensureClient();
        $documents = collect(session('client_uploaded_documents', []));
        return view('client.documents', compact('documents'));
    }

    public function storeDocument(Request $request)
    {
        $this->ensureClient();
        $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'file'  => ['required', 'file', 'max:10240'],
        ]);

        $path = $request->file('file')->store('client-documents', 'public');
        $docs = session('client_uploaded_documents', []);
        array_unshift($docs, (object) [
            'title'       => $request->input('title'),
            'filename'    => $request->file('file')->getClientOriginalName(),
            'url'         => asset('storage/' . $path),
            'uploaded_at' => now()->format('d M Y, H:i'),
        ]);
        session()->put('client_uploaded_documents', $docs);

        return back()->with('success', 'Document uploaded.');
    }

    public function legalCheck()
    {
        $this->ensureClient();
        return view('client.legal-check', ['result' => session('client_legal_check_result')]);
    }

    public function runLegalCheck(Request $request)
    {
        $this->ensureClient();
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'summary'  => ['required', 'string', 'max:2000'],
        ]);

        session()->put('client_legal_check_result', [
            'category' => $validated['category'],
            'summary'  => $validated['summary'],
            'advice'   => 'Your issue falls under Indonesian ' . $validated['category'] . ' regulations. Keep written proof and consider consulting a verified specialist.',
        ]);

        return back()->with('success', 'Legal check completed.');
    }

    public function library()
    {
        $this->ensureClient();
        $regulations = Schema::hasTable('legal_regulations') ? LegalRegulation::latest()->get() : collect();
        return view('client.library', compact('regulations'));
    }

    public function news()
    {
        $this->ensureClient();
        $articles = Schema::hasTable('legal_news') ? LegalNews::latest()->get() : collect();
        return view('client.news', compact('articles'));
    }

    public function notifications()
    {
        $this->ensureClient();
        $notifications = collect();
        if (Schema::hasTable('notifications')) {
            $userId = Auth::id();
            if (Schema::hasColumn('notifications', 'notifiable_id')) {
                $notifications = DB::table('notifications')->where('notifiable_id', $userId)->orderByDesc('created_at')->get();
            } elseif (Schema::hasColumn('notifications', 'user_id')) {
                $notifications = DB::table('notifications')->where('user_id', $userId)->orderByDesc('id')->get();
            }
        }
        return view('client.notifications', compact('notifications'));
    }

    public function markAllNotificationsRead()
    {
        $this->ensureClient();
        if (Schema::hasTable('notifications')) {
            $userId = Auth::id();
            if (Schema::hasColumn('notifications', 'notifiable_id')) {
                DB::table('notifications')->where('notifiable_id', $userId)->whereNull('read_at')->update(['read_at' => now()]);
            } elseif (Schema::hasColumn('notifications', 'user_id') && Schema::hasColumn('notifications', 'is_read')) {
                DB::table('notifications')->where('user_id', $userId)->update(['is_read' => true]);
            }
        }
        return back()->with('success', 'All notifications marked as read.');
    }

    public function payments()
    {
        $this->ensureClient();

        $payments     = $this->getClientPayments((int) Auth::id());
        $pendingTotal = (int) $payments->where('status', 'pending')->sum('amount');
        $paidTotal    = (int) $payments->where('status', 'paid')->sum('amount');

        return view('client.payments', compact('payments', 'pendingTotal', 'paidTotal'));
    }

    public function payInvoice(int $id)
    {
        $this->ensureClient();

        if (Schema::hasTable('payments')) {
            $userCol = Schema::hasColumn('payments', 'user_id') ? 'user_id' : 'client_id';
            $update  = ['status' => 'paid', 'updated_at' => now()];
            if (Schema::hasColumn('payments', 'payment_method')) {
                $update['payment_method'] = 'Virtual Account';
            }

            DB::table('payments')
                ->where('id', $id)
                ->where($userCol, Auth::id())
                ->update($update);
        }

        return back()->with('success', 'Invoice paid.');
    }

    public function saved()
    {
        $this->ensureClient();
        return view('client.saved', ['savedItems' => collect(session('client_saved_items', []))]);
    }

    public function toggleSaved(Request $request)
    {
        $this->ensureClient();
        $items = session('client_saved_items', []);
        $items[] = [
            'title' => $request->input('title', 'Saved Legal Reference'),
            'type'  => $request->input('type', 'Regulation'),
            'date'  => now()->format('d M Y'),
        ];
        session()->put('client_saved_items', $items);
        return back()->with('success', 'Item saved.');
    }

    public function reviews()
    {
        $this->ensureClient();
        $consultations = $this->getClientConsultations((int) Auth::id());
        $reviews       = collect(session('client_submitted_reviews', []));
        return view('client.reviews', compact('consultations', 'reviews'));
    }

    public function storeReview(Request $request)
    {
        $this->ensureClient();
        $validated = $request->validate([
            'consultation_id' => ['required', 'integer'],
            'rating'          => ['required', 'integer', 'min:1', 'max:5'],
            'comment'         => ['required', 'string', 'max:1000'],
        ]);

        $reviewedIds   = session('client_reviewed_consultations', []);
        $reviewedIds[] = (int) $validated['consultation_id'];
        session()->put('client_reviewed_consultations', array_unique($reviewedIds));

        $reviews   = session('client_submitted_reviews', []);
        $reviews[] = [
            'consultation_id' => $validated['consultation_id'],
            'rating'          => $validated['rating'],
            'comment'         => $validated['comment'],
            'created_at'      => now()->format('d M Y'),
        ];
        session()->put('client_submitted_reviews', $reviews);

        return back()->with('success', 'Thank you for your feedback!');
    }

    public function aiAssistant()
    {
        $this->ensureClient();

        $messages         = session('client_ai_messages', []);
        $regulationsCount = Schema::hasTable('legal_regulations') ? LegalRegulation::count() : 0;

        return view('client.ai-assistant', compact('messages', 'regulationsCount'));
    }

    public function askAiAssistant(Request $request)
    {
        $this->ensureClient();

        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:1500'],
        ]);

        $question = trim($validated['prompt']);
        $messages = session('client_ai_messages', []);

        $messages[] = [
            'role' => 'user',
            'body' => $question,
            'time' => now()->format('H:i'),
        ];

        $matchedRegulations = collect();
        if (Schema::hasTable('legal_regulations')) {
            $keywords = collect(preg_split('/\s+/', mb_strtolower($question)))
                ->filter(fn($w) => mb_strlen($w) >= 4)
                ->take(4);

            if ($keywords->isNotEmpty()) {
                $matchedRegulations = LegalRegulation::where(function ($q) use ($keywords) {
                    foreach ($keywords as $kw) {
                        $q->orWhere('title', 'like', "%{$kw}%")
                          ->orWhere('category', 'like', "%{$kw}%")
                          ->orWhere('summary', 'like', "%{$kw}%");
                    }
                })->take(3)->get();
            }
        }

        $citations = $matchedRegulations->map(fn($r) => "{$r->regulation_number} — {$r->title}")->values()->all();

        $answer = "Based on Indonesian legal principles and LawyerCare's indexed legal knowledge:\n\n"
            . "1. Gather Documentation: Keep copies of contracts, receipts, and written correspondence related to \"{$question}\".\n"
            . "2. Legal Assessment: Rights and obligations are governed by explicit agreement clauses and applicable Indonesian statutory law.\n"
            . "3. Next Step: For formal legal representation or drafting a somasi/contract, book a session with a verified LawyerCare advocate.";

        $messages[] = [
            'role'      => 'assistant',
            'body'      => $answer,
            'citations' => $citations,
            'time'      => now()->format('H:i'),
        ];

        session()->put('client_ai_messages', $messages);

        return redirect()->route('client.ai-assistant');
    }

    public function clearAiChat()
    {
        $this->ensureClient();
        session()->forget('client_ai_messages');
        return redirect()->route('client.ai-assistant');
    }

    public function support(Request $request)
    {
        $this->ensureClient();

        $userId    = (int) Auth::id();
        $ticketId  = (int) $request->query('ticket', 0);
        $overrides = session('admin_ticket_overrides', []);
        $tickets   = collect();

        if (Schema::hasTable('support_tickets')) {
            $tCol = Schema::hasColumn('support_tickets', 'user_id')
                ? 'user_id'
                : (Schema::hasColumn('support_tickets', 'client_id') ? 'client_id' : null);

            if ($tCol) {
                $rows = DB::table('support_tickets')
                    ->where($tCol, $userId)
                    ->orderByDesc('id')
                    ->get();

                $tickets = $rows->map(function ($row) use ($overrides) {
                    $ov = $overrides[$row->id] ?? [];
                    $rawStatus = strtolower((string) ($ov['status'] ?? $row->status ?? 'open'));
                    $status = match ($rawStatus) {
                        'in_progress', 'in progress', 'processing' => 'in_progress',
                        'waiting_for_user', 'waiting', 'answered'  => 'waiting_for_user',
                        'resolved', 'done', 'solved'               => 'resolved',
                        'closed'                                   => 'closed',
                        default                                    => 'open',
                    };

                    return (object) [
                        'id'            => (int) $row->id,
                        'code'          => !empty($row->ticket_code) ? $row->ticket_code : 'T-' . (4390 + (int) $row->id),
                        'subject'       => $row->subject ?? $row->title ?? 'Support Ticket',
                        'category'      => $row->category ?? 'General',
                        'status'        => $status,
                        'priority'      => strtolower((string) ($ov['priority'] ?? $row->priority ?? 'medium')),
                        'message'       => $row->message ?? $row->description ?? '',
                        'created_label' => !empty($row->created_at) ? Carbon::parse($row->created_at)->format('d M Y, H:i') : 'Recently',
                    ];
                });
            }
        }

        $activeTicket = $ticketId > 0
            ? $tickets->firstWhere('id', $ticketId)
            : $tickets->first();

        $replies = collect();
        if ($activeTicket) {
            if (trim((string) $activeTicket->message) !== '') {
                $replies->push((object) [
                    'sender_role' => 'user',
                    'sender_name' => Auth::user()->name,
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
                        $isAdmin = ($rep->sender_role ?? 'admin') === 'admin';
                        $replies->push((object) [
                            'sender_role' => $isAdmin ? 'admin' : 'user',
                            'sender_name' => $rep->sender_name ?? ($isAdmin ? 'Admin Support' : Auth::user()->name),
                            'body'        => $rep->message ?? $rep->body ?? '',
                            'time_label'  => isset($rep->created_at) ? Carbon::parse($rep->created_at)->format('d M Y, H:i') : 'Recently',
                        ]);
                    }
                }
            }

            foreach (session("admin_ticket_replies.{$activeTicket->id}", []) as $sRep) {
                $replies->push((object) $sRep);
            }
        }

        return view('client.support', compact('tickets', 'activeTicket', 'replies'));
    }

    public function storeSupportTicket(Request $request)
    {
        $this->ensureClient();

        $validated = $request->validate([
            'subject'  => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'priority' => ['required', 'in:low,medium,high'],
            'message'  => ['required', 'string', 'max:3000'],
        ]);

        if (Schema::hasTable('support_tickets')) {
            $data = [
                'subject'    => $validated['subject'],
                'status'     => 'open',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('support_tickets', 'user_id')) {
                $data['user_id'] = Auth::id();
            } elseif (Schema::hasColumn('support_tickets', 'client_id')) {
                $data['client_id'] = Auth::id();
            }
            if (Schema::hasColumn('support_tickets', 'category')) {
                $data['category'] = $validated['category'];
            }
            if (Schema::hasColumn('support_tickets', 'priority')) {
                $data['priority'] = $validated['priority'];
            }
            if (Schema::hasColumn('support_tickets', 'message')) {
                $data['message'] = $validated['message'];
            } elseif (Schema::hasColumn('support_tickets', 'description')) {
                $data['description'] = $validated['message'];
            }

            $newId = DB::table('support_tickets')->insertGetId($data);

            return redirect()->route('client.support', ['ticket' => $newId])
                ->with('success', 'Support ticket created.');
        }

        return back()->with('success', 'Ticket submitted.');
    }

    public function replySupportTicket(Request $request, int $id)
    {
        $this->ensureClient();

        $validated = $request->validate([
            'reply_message' => ['required', 'string', 'max:3000'],
        ]);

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
                    $insertData['sender_role'] = 'user';
                }
                if (Schema::hasColumn($replyTable, 'sender_name')) {
                    $insertData['sender_name'] = Auth::user()->name;
                }
                if (Schema::hasColumn($replyTable, 'message')) {
                    $insertData['message'] = $validated['reply_message'];
                } elseif (Schema::hasColumn($replyTable, 'body')) {
                    $insertData['body'] = $validated['reply_message'];
                }
                if (Schema::hasColumn($replyTable, 'created_at')) {
                    $insertData['created_at'] = now();
                }
                DB::table($replyTable)->insert($insertData);
                $savedToDb = true;
            }
        }

        if (!$savedToDb) {
            $sessionReplies = session("admin_ticket_replies.{$id}", []);
            $sessionReplies[] = [
                'sender_role' => 'user',
                'sender_name' => Auth::user()->name,
                'body'        => $validated['reply_message'],
                'time_label'  => now()->format('d M Y, H:i'),
            ];
            session()->put("admin_ticket_replies.{$id}", $sessionReplies);
        }

        if (Schema::hasTable('support_tickets')) {
            DB::table('support_tickets')->where('id', $id)->update(['status' => 'open', 'updated_at' => now()]);
        }

        $ov = session("admin_ticket_overrides.{$id}", []);
        $ov['status'] = 'open';
        session()->put("admin_ticket_overrides.{$id}", $ov);

        return redirect()->route('client.support', ['ticket' => $id])
            ->with('success', 'Reply sent.');
    }

    public function settings(Request $request)
    {
        $this->ensureClient();

        $tab  = in_array($request->query('tab'), ['profile', 'security', 'notifications'], true) ? $request->query('tab') : 'profile';
        $user = Auth::user();
        $meta = session('client_profile_meta', []);

        $profile = [
            'name'        => $user->name ?? '',
            'email'       => $user->email ?? '',
            'language'    => $user->language ?? ($meta['language'] ?? 'English'),
            'phone'       => $user->phone ?? ($meta['phone'] ?? ''),
            'address'     => $user->address ?? ($meta['address'] ?? ''),
            'city'        => $user->city ?? ($meta['city'] ?? ''),
            'province'    => $user->province ?? ($meta['province'] ?? ''),
            'postal_code' => $user->postal_code ?? ($meta['postal_code'] ?? ''),
        ];

        $initials = $this->makeInitials($profile['name']);

        $notifications = session('client_notification_settings', [
            'email_notifications'        => true,
            'in_app_notifications'       => true,
            'appointment_reminders'      => true,
            'consultation_notifications' => true,
            'marketing_communications'   => false,
        ]);

        return view('client.settings', compact('tab', 'profile', 'initials', 'notifications'));
    }

    public function updateSettingsProfile(Request $request)
    {
        $this->ensureClient();

        $user = Auth::user();
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'email'       => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'language'    => ['required', 'in:English,Bahasa Indonesia'],
            'phone'       => ['nullable', 'string', 'max:40'],
            'address'     => ['nullable', 'string', 'max:255'],
            'city'        => ['nullable', 'string', 'max:100'],
            'province'    => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
        ]);

        $update = ['name' => $validated['name'], 'email' => $validated['email']];
        foreach (['language', 'phone', 'address', 'city', 'province', 'postal_code'] as $col) {
            if (Schema::hasColumn('users', $col)) {
                $update[$col] = $validated[$col] ?? null;
            }
        }
        DB::table('users')->where('id', $user->id)->update($update);
        session()->put('client_profile_meta', $validated);

        return redirect()->route('client.settings', ['tab' => 'profile'])->with('success', 'Profile updated.');
    }

    public function updateSettingsSecurity(Request $request)
    {
        $this->ensureClient();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();
        if (!Hash::check($request->input('current_password'), $user->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match our records.']);
        }

        DB::table('users')->where('id', $user->id)->update([
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()->route('client.settings', ['tab' => 'security'])->with('success', 'Password updated.');
    }

    public function updateSettingsNotifications(Request $request)
    {
        $this->ensureClient();

        $notifications = session('client_notification_settings', [
            'email_notifications'        => true,
            'in_app_notifications'       => true,
            'appointment_reminders'      => true,
            'consultation_notifications' => true,
            'marketing_communications'   => false,
        ]);

        $field = $request->input('toggle_field');
        if ($field && array_key_exists($field, $notifications)) {
            $notifications[$field] = !((bool) $notifications[$field]);
            session()->put('client_notification_settings', $notifications);
        }

        return redirect()->route('client.settings', ['tab' => 'notifications'])->with('success', 'Notification preference updated.');
    }
}