@extends('layouts.admin')

@section('title', 'Lawyer Verification — Admin Console')
@section('breadcrumb', 'Lawyer Verification')

@section('content')
@php
    $avatarColors = ['bg-navy-400 text-white', 'bg-azure-500 text-white', 'bg-gold-500 text-white', 'bg-azure-300 text-navy-900'];

    $statusMeta = [
        'submitted'    => ['label' => 'Submitted',                       'badge' => 'bg-azure-100 text-navy-700'],
        'under_review' => ['label' => 'Under Review',                    'badge' => 'bg-orange-50 text-orange-700'],
        'needs_info'   => ['label' => 'Requires Additional Information', 'badge' => 'bg-orange-50 text-orange-700'],
        'rejected'     => ['label' => 'Rejected',                        'badge' => 'bg-red-50 text-red-700'],
        'approved'     => ['label' => 'Approved',                        'badge' => 'bg-green-50 text-green-700'],
    ];
@endphp

<div>
    <!-- Page Header -->
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="t-page">Lawyer Verification</h1>
            <p class="mt-1 max-w-2xl text-sm text-mute">Check licences and credentials before profiles go live. Only approved lawyers receive the public Verified badge.</p>
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="mb-5 grid gap-4 sm:grid-cols-4">
        <a href="{{ route('admin.verification', ['tab' => $tab, 'status' => 'submitted']) }}"
           class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card transition hover:border-navy-300">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold-100 text-gold-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"></path><path d="m16 9-5.5 5.5L8 12"></path></svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Submitted</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $counts['submitted'] }}</p>
            </div>
        </a>

        <a href="{{ route('admin.verification', ['tab' => $tab, 'status' => 'under_review']) }}"
           class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card transition hover:border-navy-300">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold-100 text-gold-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"></path><path d="m16 9-5.5 5.5L8 12"></path></svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Under Review</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $counts['under_review'] }}</p>
            </div>
        </a>

        <a href="{{ route('admin.verification', ['tab' => $tab, 'status' => 'needs_info']) }}"
           class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card transition hover:border-navy-300">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gold-100 text-gold-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"></path><path d="m16 9-5.5 5.5L8 12"></path></svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Requires Additional Information</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $counts['needs_info'] }}</p>
            </div>
        </a>

        <a href="{{ route('admin.verification', ['tab' => $tab, 'status' => 'rejected']) }}"
           class="flex items-start gap-4 rounded-2xl border border-line bg-white p-5 shadow-card transition hover:border-navy-300">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-azure-100 text-azure-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-medium text-mute">Rejected</p>
                <p class="mt-0.5 text-2xl font-bold tracking-tight text-navy-900">{{ $counts['rejected'] }}</p>
            </div>
        </a>
    </div>

    <!-- Main Table Card -->
    <div class="rounded-2xl border border-line bg-white shadow-card">
        <!-- Tablist: Queue / History -->
        <div role="tablist" class="scroll-thin flex gap-1 overflow-x-auto border-b border-line px-3">
            <a href="{{ route('admin.verification', ['tab' => 'queue', 'status' => 'all']) }}"
               role="tab"
               aria-selected="{{ $tab === 'queue' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'queue' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Queue
                @if ($tab === 'queue')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>

            <a href="{{ route('admin.verification', ['tab' => 'history', 'status' => 'all']) }}"
               role="tab"
               aria-selected="{{ $tab === 'history' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'history' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                History
                @if ($tab === 'history')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>
        </div>

        <!-- Status Filter Pills -->
        <div class="border-b border-line p-4">
            <div class="scroll-thin flex gap-2 overflow-x-auto pb-1">
                @php
                    $pills = [
                        'all'          => 'All',
                        'submitted'    => 'Submitted',
                        'under_review' => 'Under Review',
                        'needs_info'   => 'Requires Additional Information',
                        'rejected'     => 'Rejected',
                        'approved'     => 'Approved',
                    ];
                @endphp
                @foreach ($pills as $key => $label)
                    <a href="{{ route('admin.verification', ['tab' => $tab, 'status' => $key]) }}"
                       aria-pressed="{{ $status === $key ? 'true' : 'false' }}"
                       class="whitespace-nowrap rounded-full border px-3.5 py-1.5 text-[13px] font-semibold transition {{ $status === $key ? 'border-navy-900 bg-navy-900 text-white' : 'border-line bg-white text-mute hover:border-navy-300' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Applicants Table -->
        <div class="scroll-thin overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead>
                    <tr class="border-b border-line text-xs font-semibold uppercase tracking-wide text-mute">
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Applicant</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Advocate ID</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Submitted</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Documents</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Status</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lawyers as $index => $lawyer)
                        @php
                            $initials = collect(explode(' ', $lawyer->user->name))
                                ->filter()
                                ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                ->take(2)
                                ->implode('');
                            $avatarClass = $avatarColors[$index % count($avatarColors)];
                            $meta = $statusMeta[$lawyer->effective_status] ?? $statusMeta['submitted'];
                            $cityText = $lawyer->user->city ?: 'Indonesia';
                        @endphp
                        <tr onclick="openReviewModal({{ Js::from([
                                'name'       => $lawyer->user->name,
                                'email'      => $lawyer->user->email,
                                'specialty'  => $lawyer->specialty,
                                'city'       => $cityText,
                                'bar_number' => $lawyer->bar_number ?? 'Not provided',
                                'experience' => $lawyer->experience_years,
                                'fee'        => number_format($lawyer->fee, 0, ',', '.'),
                                'bio'        => $lawyer->bio ?? 'No biography provided.',
                                'status'     => $lawyer->effective_status,
                                'notes'      => $lawyer->review_notes ?? '',
                                'docs'       => $lawyer->documents_count ?? 3,
                                'actionUrl'  => route('admin.lawyers.verify', $lawyer),
                            ]) }})"
                            class="cursor-pointer border-b border-line/70 last:border-0 hover:bg-navy-50/50">
                            <td class="px-4 py-3.5 align-middle">
                                <span class="flex items-center gap-3">
                                    <span class="grid shrink-0 place-items-center rounded-full font-bold {{ $avatarClass }}" style="width: 36px; height: 36px; font-size: 12.96px;">
                                        {{ $initials }}
                                    </span>
                                    <span>
                                        <b class="block">{{ $lawyer->user->name }}</b>
                                        <span class="text-xs text-mute">{{ $lawyer->specialty }} &middot; {{ $cityText }}</span>
                                    </span>
                                </span>
                            </td>
                            <td class="px-4 py-3.5 align-middle">{{ $lawyer->bar_number ?: 'KTPA-PENDING' }}</td>
                            <td class="px-4 py-3.5 align-middle">{{ $lawyer->created_at?->diffForHumans() ?? 'Recently' }}</td>
                            <td class="px-4 py-3.5 align-middle">{{ $lawyer->documents_count ?? 3 }}</td>
                            <td class="px-4 py-3.5 align-middle">
                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $meta['badge'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                    {{ $meta['label'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 align-middle">
                                <span class="text-sm font-semibold text-navy-700">Review</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-mute">
                                No lawyer verification applications found in this view.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Review Advocate Credentials -->
<div id="review-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy-950/60 p-4 backdrop-blur-xs">
    <div class="w-full max-w-lg rounded-2xl border border-line bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-line pb-3">
            <div>
                <h2 id="rev-name" class="text-lg font-bold text-navy-900">Advocate Review</h2>
                <p id="rev-sub" class="text-xs text-mute"></p>
            </div>
            <button type="button" onclick="closeReviewModal()" class="text-xl leading-none text-mute hover:text-navy-900">&times;</button>
        </div>

        <div class="mt-4 space-y-3 rounded-xl bg-paper p-4 text-xs text-navy-800">
            <div class="grid grid-cols-2 gap-2">
                <div><span class="text-mute">Advocate ID (KTPA):</span> <strong id="rev-bar" class="block text-navy-900"></strong></div>
                <div><span class="text-mute">Experience &amp; Fee:</span> <strong id="rev-exp" class="block text-navy-900"></strong></div>
            </div>
            <div>
                <span class="text-mute">Submitted Credentials (<span id="rev-docs">3</span> files):</span>
                <p class="mt-0.5 font-semibold text-navy-900">1. KTPA Card &middot; 2. BAS Oath Certificate &middot; 3. National ID (KTP)</p>
            </div>
            <div>
                <span class="text-mute">Practice Bio:</span>
                <p id="rev-bio" class="mt-0.5 text-navy-800"></p>
            </div>
        </div>

        <form id="review-form" method="POST" class="mt-4 space-y-3.5">
            @csrf
            @method('PATCH')

            <div>
                <label class="text-xs font-semibold text-navy-900">Verification Decision</label>
                <select name="verification_status" id="rev-status" class="mt-1 w-full rounded-xl border border-line px-3 py-2 text-sm">
                    <option value="approved">Approved (Publish Profile &amp; Grant Verified Badge)</option>
                    <option value="under_review">Under Review</option>
                    <option value="needs_info">Requires Additional Information</option>
                    <option value="rejected">Rejected</option>
                    <option value="submitted">Submitted</option>
                </select>
            </div>

            <div>
                <label class="text-xs font-semibold text-navy-900">Reviewer Notes (Optional)</label>
                <textarea name="review_notes" id="rev-notes" rows="2" placeholder="Add verification remarks or requested documents..." class="mt-1 w-full rounded-xl border border-line p-3 text-sm"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeReviewModal()" class="h-10 rounded-xl border border-line px-4 text-sm font-semibold text-mute hover:text-navy-900">Cancel</button>
                <button type="submit" class="h-10 rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white hover:bg-navy-700">Save Decision</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openReviewModal(data) {
    document.getElementById('rev-name').textContent = data.name;
    document.getElementById('rev-sub').textContent = data.specialty + ' · ' + data.city + ' (' + data.email + ')';
    document.getElementById('rev-bar').textContent = data.bar_number;
    document.getElementById('rev-exp').textContent = data.experience + ' yrs · Rp ' + data.fee + ' / 30m';
    document.getElementById('rev-docs').textContent = data.docs;
    document.getElementById('rev-bio').textContent = data.bio;
    document.getElementById('rev-status').value = data.status;
    document.getElementById('rev-notes').value = data.notes || '';
    document.getElementById('review-form').action = data.actionUrl;

    const modal = document.getElementById('review-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeReviewModal() {
    const modal = document.getElementById('review-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
@endpush