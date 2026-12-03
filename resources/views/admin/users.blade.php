@extends('layouts.admin')

@section('title', 'User Management — Admin Console')
@section('breadcrumb', 'User Management')

@section('content')
@php
    $tab    = $tab ?? request('tab', 'clients');
    $status = $status ?? request('status', 'all');
    $q      = $q ?? request('q', '');

    $statusMeta = [
        'active'    => ['label' => 'Active',    'badge' => 'bg-green-50 text-green-700'],
        'pending'   => ['label' => 'Pending',   'badge' => 'bg-orange-50 text-orange-700'],
        'suspended' => ['label' => 'Suspended', 'badge' => 'bg-red-50 text-red-700'],
    ];

    $avatarColors = [
        '#991b1b',
        '#881337',
        '#475569',
        '#78350f',
        '#1e293b',
        '#064e3b',
    ];
@endphp

<div>
    <!-- Page Header -->
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="t-page">User Management</h1>
            <p class="mt-1 max-w-2xl text-sm text-mute">Search, review and manage client and lawyer accounts.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button"
                    onclick="openInviteUserModal()"
                    class="inline-flex h-10 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"></path>
                    <path d="M12 5v14"></path>
                </svg>
                Invite user
            </button>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="rounded-2xl border border-line bg-white shadow-card">
        <!-- Tabs: Clients / Lawyers -->
        <div role="tablist" class="scroll-thin flex gap-1 overflow-x-auto border-b border-line px-3">
            <a href="{{ route('admin.users', ['tab' => 'clients', 'status' => $status, 'q' => $q]) }}"
               role="tab"
               aria-selected="{{ $tab === 'clients' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'clients' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Clients
                @if ($tab === 'clients')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>

            <a href="{{ route('admin.users', ['tab' => 'lawyers', 'status' => $status, 'q' => $q]) }}"
               role="tab"
               aria-selected="{{ $tab === 'lawyers' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'lawyers' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Lawyers
                @if ($tab === 'lawyers')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>
        </div>

        <!-- Search & Status Filter Bar -->
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 0.875rem 1rem;"
             class="border-b border-line">
            <form method="GET" action="{{ route('admin.users') }}" style="width: 100%; max-width: 22rem;">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input type="hidden" name="status" value="{{ $status }}">

                <div style="display: flex; align-items: center; gap: 0.625rem; height: 2.375rem; padding: 0 0.875rem; background-color: #f8fafc;"
                     class="rounded-xl border border-line transition focus-within:border-navy-400 focus-within:bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;" class="text-mute">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                    <input type="search"
                           name="q"
                           value="{{ $q }}"
                           placeholder="Search by name or email..."
                           style="width: 100%; border: 0; background: transparent; padding: 0; outline: none;"
                           class="text-sm text-navy-900 placeholder:text-mute">
                </div>
            </form>

            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.375rem;">
                @foreach (['all' => 'All', 'active' => 'Active', 'pending' => 'Pending', 'suspended' => 'Suspended'] as $key => $label)
                    <a href="{{ route('admin.users', ['tab' => $tab, 'status' => $key, 'q' => $q]) }}"
                       style="padding: 0.35rem 0.75rem; {{ $status === $key ? '' : 'background-color: #f1f5f9;' }}"
                       class="rounded-full text-xs font-semibold transition {{ $status === $key ? 'bg-navy-900 text-white' : 'text-mute hover:text-navy-900' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Users Table -->
        <div class="scroll-thin overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-sm">
                <thead>
                    <tr class="border-b border-line text-xs font-semibold uppercase tracking-wide text-mute">
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">User</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">{{ $tab === 'lawyers' ? 'Specialty & City' : 'City' }}</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Registered</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Status</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $index => $u)
                        @php
                            $words    = preg_split('/\s+/', trim($u->name));
                            $initials = strtoupper(mb_substr($words[0] ?? 'U', 0, 1) . mb_substr($words[1] ?? ($words[0] ?? 'U'), 0, 1));
                            if (count($words) === 1 && mb_strlen($words[0]) >= 2) {
                                $initials = strtoupper(mb_substr($words[0], 0, 2));
                            }
                            $efStatus   = $u->effective_status ?? 'active';
                            $meta       = $statusMeta[$efStatus] ?? $statusMeta['active'];
                            $userCode   = 'U-' . (1000 + (int) $u->id);
                            $roleLabel  = ucfirst($u->role);
                            $avatarHex  = $avatarColors[$index % count($avatarColors)];
                            $registered = $u->created_at ? $u->created_at->format('d M Y') : '-';
                        @endphp
                        <tr class="border-b border-line/70 last:border-0 hover:bg-navy-50/40">
                            <td class="px-4 py-3.5 align-middle">
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <span style="width: 2.25rem; height: 2.25rem; background-color: {{ $avatarHex }}; flex-shrink: 0;"
                                          class="grid place-items-center rounded-full text-xs font-bold text-white">
                                        {{ $initials }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate font-bold text-navy-900">{{ $u->name }}</p>
                                        <p class="truncate text-xs text-mute">{{ $u->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 align-middle text-navy-900">
                                @if ($tab === 'lawyers')
                                    <span class="font-medium">{{ $u->lawyerProfile?->specialty ?? 'General Practice' }}</span>
                                    @if (!empty($u->city))
                                        <span class="text-xs text-mute"> · {{ $u->city }}</span>
                                    @endif
                                @else
                                    {{ $u->city ?: '-' }}
                                @endif
                            </td>
                            <td class="px-4 py-3.5 align-middle text-navy-900">{{ $registered }}</td>
                            <td class="px-4 py-3.5 align-middle">
                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $meta['badge'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                    {{ $meta['label'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right align-middle">
                                <button type="button"
                                        onclick="openManageAccountModal({{ Js::from([
                                            'id'            => $u->id,
                                            'initials'      => $initials,
                                            'avatarHex'     => $avatarHex,
                                            'name'          => $u->name,
                                            'subtitle'      => "{$u->email} · {$roleLabel} · {$userCode}",
                                            'status'        => $efStatus,
                                            'cases'         => $u->cases_count > 0 ? (string) $u->cases_count : '-',
                                            'consultations' => $u->consultations_count > 0 ? (string) $u->consultations_count : '-',
                                            'appointments'  => $u->appointments_count > 0 ? (string) $u->appointments_count : '-',
                                            'updateUrl'     => route('admin.users.update', $u->id),
                                        ]) }})"
                                        class="inline-flex h-8 shrink-0 items-center justify-center whitespace-nowrap rounded-xl px-3 text-[13px] font-semibold text-navy-800 transition hover:bg-navy-50">
                                    Manage
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 3rem 1rem; text-align: center;" class="text-sm text-mute">
                                No {{ $tab }} found matching your filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal 1: Manage account -->
<div id="manage-account-modal"
     onclick="if (event.target === this) closeManageAccountModal()"
     style="display: none; position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 9999; align-items: center; justify-content: center; background-color: rgba(15, 23, 42, 0.55); padding: 1rem;">
    <div style="width: 100%; max-width: 39rem; max-height: calc(100vh - 2rem); overflow-y: auto; padding: 1.5rem;"
         class="rounded-2xl border border-line bg-white shadow-xl">
        <!-- Modal Header -->
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <h2 class="text-lg font-bold text-navy-900">Manage account</h2>
            <button type="button" onclick="closeManageAccountModal()" aria-label="Close" class="grid h-8 w-8 place-items-center rounded-lg text-mute transition hover:bg-navy-50 hover:text-navy-900">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Account Identity & Status Badge -->
        <div style="margin-top: 1.25rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
            <div style="display: flex; align-items: center; gap: 0.875rem;">
                <div id="ma-avatar"
                     style="width: 3.5rem; height: 3.5rem; background-color: #475569; flex-shrink: 0;"
                     class="grid place-items-center rounded-full text-lg font-bold text-white">
                    AS
                </div>
                <div>
                    <h3 id="ma-name" class="text-base font-bold text-navy-900">Agus Salim</h3>
                    <p id="ma-subtitle" class="mt-0.5 text-sm text-mute">agus.s@mail.com · Client · U-1007</p>
                </div>
            </div>

            <span id="ma-status-badge" class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                <span id="ma-status-label">Active</span>
            </span>
        </div>

        <!-- Metadata Counters -->
        <div style="margin-top: 1.25rem; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.75rem;">
            <div style="background-color: #f8fafc; padding: 0.875rem 1rem;" class="rounded-xl">
                <p class="text-xs font-medium text-mute">Cases</p>
                <p id="ma-cases" class="mt-1.5 text-base font-bold text-navy-900">-</p>
            </div>
            <div style="background-color: #f8fafc; padding: 0.875rem 1rem;" class="rounded-xl">
                <p class="text-xs font-medium text-mute">Consultations</p>
                <p id="ma-consultations" class="mt-1.5 text-base font-bold text-navy-900">-</p>
            </div>
            <div style="background-color: #f8fafc; padding: 0.875rem 1rem;" class="rounded-xl">
                <p class="text-xs font-medium text-mute">Appointments</p>
                <p id="ma-appointments" class="mt-1.5 text-base font-bold text-navy-900">-</p>
            </div>
        </div>

        <!-- Privacy Notice Banner -->
        <div style="margin-top: 1rem; display: flex; align-items: center; gap: 0.625rem; padding: 0.75rem 1rem;"
             class="rounded-xl bg-orange-50 text-xs font-medium text-orange-700">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
            <span>Admins see account metadata only. Case content, messages and documents are not visible here.</span>
        </div>

        <!-- Footer Actions -->
        <div style="margin-top: 1.5rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 0.625rem;">
            <form id="ma-status-form" method="POST" class="inline-flex">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" id="ma-next-status" value="suspended">
                <input type="hidden" name="action_type" id="ma-action-type" value="suspend">
                <button type="submit"
                        id="ma-primary-btn"
                        class="h-10 rounded-xl bg-red-600 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700">
                    Suspend account
                </button>
            </form>

            <form id="ma-reset-form" method="POST" class="inline-flex">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" id="ma-keep-status" value="active">
                <input type="hidden" name="action_type" value="reset_password">
                <button type="submit"
                        class="h-10 rounded-xl border border-line bg-white px-4 text-sm font-semibold text-navy-900 transition hover:bg-navy-50">
                    Send password reset
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal 2: Invite user (+ Invite user button) -->
<div id="invite-user-modal"
     onclick="if (event.target === this) closeInviteUserModal()"
     style="display: none; position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 9999; align-items: center; justify-content: center; background-color: rgba(15, 23, 42, 0.55); padding: 1rem;">
    <div style="display: flex; flex-direction: column; width: 100%; max-width: 34rem; max-height: calc(100vh - 2rem); overflow: hidden;"
         class="rounded-2xl border border-line bg-white shadow-xl">
        <div style="flex: 0 0 auto;" class="flex items-center justify-between border-b border-line px-6 py-4">
            <h2 class="text-lg font-bold text-navy-900">Invite user</h2>
            <button type="button" onclick="closeInviteUserModal()" aria-label="Close" class="grid h-8 w-8 place-items-center rounded-lg text-mute transition hover:bg-navy-50 hover:text-navy-900">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" style="display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; overflow: hidden;">
            @csrf
            <div style="flex: 1 1 auto; min-height: 0; overflow-y: auto;" class="scroll-thin space-y-4 px-6 py-5">
                <div>
                    <label class="block text-xs font-semibold text-navy-900">Full name</label>
                    <input type="text" name="name" required placeholder="e.g. Agus Salim" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-navy-900">Email address</label>
                    <input type="email" name="email" required placeholder="e.g. agus.s@mail.com" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Account role</label>
                        <select name="role" id="iu-role" onchange="toggleLawyerFields(this.value)" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                            <option value="client" {{ $tab === 'clients' ? 'selected' : '' }}>Client</option>
                            <option value="lawyer" {{ $tab === 'lawyers' ? 'selected' : '' }}>Lawyer</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Initial status</label>
                        <select name="status" class="mt-1.5 h-10 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                            <option value="active" selected>Active</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">City</label>
                        <input type="text" name="city" placeholder="e.g. Yogyakarta" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Temporary password</label>
                        <input type="text" name="password" value="Lawyercare2026!" required minlength="8" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                </div>

                <div id="iu-lawyer-fields" class="{{ $tab === 'lawyers' ? 'grid' : 'hidden' }} grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">Specialty</label>
                        <input type="text" name="specialty" placeholder="e.g. Corporate & Commercial Law" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-navy-900">PERADI / Bar number</label>
                        <input type="text" name="bar_number" placeholder="e.g. 18.04921" class="mt-1.5 h-10 w-full rounded-xl border border-line px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                    </div>
                </div>
            </div>

            <div style="flex: 0 0 auto;" class="flex items-center justify-end gap-2.5 border-t border-line bg-white px-6 py-4">
                <button type="button" onclick="closeInviteUserModal()" class="h-10 rounded-xl border border-line bg-white px-4 text-sm font-semibold text-navy-900 transition hover:bg-navy-50">Cancel</button>
                <button type="submit" class="h-10 rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700">Send invitation</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function mountUserModalsToBody() {
    ['manage-account-modal', 'invite-user-modal'].forEach(function (id) {
        const el = document.getElementById(id);
        if (el && el.parentElement !== document.body) {
            document.body.appendChild(el);
        }
    });
}

document.addEventListener('DOMContentLoaded', mountUserModalsToBody);

function openManageAccountModal(data) {
    mountUserModalsToBody();

    const avatar = document.getElementById('ma-avatar');
    avatar.textContent           = data.initials;
    avatar.style.backgroundColor = data.avatarHex || '#475569';

    document.getElementById('ma-name').textContent          = data.name;
    document.getElementById('ma-subtitle').textContent      = data.subtitle;
    document.getElementById('ma-cases').textContent         = data.cases;
    document.getElementById('ma-consultations').textContent = data.consultations;
    document.getElementById('ma-appointments').textContent  = data.appointments;

    document.getElementById('ma-status-form').action = data.updateUrl;
    document.getElementById('ma-reset-form').action  = data.updateUrl;
    document.getElementById('ma-keep-status').value  = data.status;

    const badge       = document.getElementById('ma-status-badge');
    const statusLabel = document.getElementById('ma-status-label');
    const primaryBtn  = document.getElementById('ma-primary-btn');
    const nextStatus  = document.getElementById('ma-next-status');
    const actionType  = document.getElementById('ma-action-type');

    badge.className = 'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold';

    if (data.status === 'suspended') {
        badge.classList.add('bg-red-50', 'text-red-700');
        statusLabel.textContent = 'Suspended';

        primaryBtn.textContent = 'Reinstate account';
        primaryBtn.className   = 'h-10 rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700';
        nextStatus.value       = 'active';
        actionType.value       = 'reinstate';
    } else if (data.status === 'pending') {
        badge.classList.add('bg-orange-50', 'text-orange-700');
        statusLabel.textContent = 'Pending';

        primaryBtn.textContent = 'Suspend account';
        primaryBtn.className   = 'h-10 rounded-xl bg-red-600 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700';
        nextStatus.value       = 'suspended';
        actionType.value       = 'suspend';
    } else {
        badge.classList.add('bg-green-50', 'text-green-700');
        statusLabel.textContent = 'Active';

        primaryBtn.textContent = 'Suspend account';
        primaryBtn.className   = 'h-10 rounded-xl bg-red-600 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700';
        nextStatus.value       = 'suspended';
        actionType.value       = 'suspend';
    }

    document.getElementById('manage-account-modal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeManageAccountModal() {
    document.getElementById('manage-account-modal').style.display = 'none';
    document.body.style.overflow = '';
}

function openInviteUserModal() {
    mountUserModalsToBody();
    document.getElementById('invite-user-modal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeInviteUserModal() {
    document.getElementById('invite-user-modal').style.display = 'none';
    document.body.style.overflow = '';
}

function toggleLawyerFields(role) {
    const box = document.getElementById('iu-lawyer-fields');
    if (role === 'lawyer') {
        box.classList.remove('hidden');
        box.classList.add('grid');
    } else {
        box.classList.add('hidden');
        box.classList.remove('grid');
    }
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeManageAccountModal();
        closeInviteUserModal();
    }
});
</script>
@endpush