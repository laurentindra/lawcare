@extends('layouts.admin')

@section('title', 'Support Tickets — Admin Console')
@section('breadcrumb', 'Support Tickets')

@section('content')
@php
    $tab    = $tab ?? request('tab', 'incoming');
    $status = $status ?? request('status', 'all');

    $statusMeta = [
        'open'             => ['label' => 'Open',             'badge' => 'bg-orange-50 text-orange-700'],
        'in_progress'      => ['label' => 'In Progress',      'badge' => 'bg-azure-100 text-navy-700'],
        'waiting_for_user' => ['label' => 'Waiting for User', 'badge' => 'bg-orange-50 text-orange-700'],
        'resolved'         => ['label' => 'Resolved',         'badge' => 'bg-green-50 text-green-700'],
        'closed'           => ['label' => 'Closed',           'badge' => 'bg-slate-100 text-slate-600'],
    ];

    $priorityMeta = [
        'high'   => ['label' => 'High',   'badge' => 'bg-red-50 text-red-700'],
        'medium' => ['label' => 'Medium', 'badge' => 'bg-orange-50 text-orange-700'],
        'low'    => ['label' => 'Low',    'badge' => 'bg-slate-100 text-slate-600'],
    ];

    $filterOptions = $tab === 'history'
        ? ['all' => 'All', 'resolved' => 'Resolved', 'closed' => 'Closed']
        : ['all' => 'All', 'open' => 'Open', 'in_progress' => 'In Progress', 'waiting_for_user' => 'Waiting for User'];

    $getInitials = function (string $name): string {
        $words = preg_split('/\s+/', trim($name));
        if (count($words) >= 2) {
            return strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
        }
        return strtoupper(mb_substr($words[0] ?? 'U', 0, 2));
    };
@endphp

<style>
    .support-split-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.5rem;
    }
    @media (min-width: 1280px) {
        .support-split-grid {
            grid-template-columns: 400px minmax(0, 1fr);
        }
    }
</style>

<div>
    <!-- Page Header -->
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="t-page">Support Tickets</h1>
            <p class="mt-1 max-w-2xl text-sm text-mute">Incoming tickets from clients and lawyers. Replies appear in their Help Center.</p>
        </div>
    </div>

    <!-- Split Layout -->
    <div class="support-split-grid">
        <!-- Left Panel: Ticket Queue -->
        <div class="self-start rounded-2xl border border-line bg-white shadow-card">
            <!-- Tabs: Incoming / Resolution history -->
            <div role="tablist" class="scroll-thin flex gap-1 overflow-x-auto border-b border-line px-2">
                <a href="{{ route('admin.support', ['tab' => 'incoming']) }}"
                   role="tab"
                   aria-selected="{{ $tab === 'incoming' ? 'true' : 'false' }}"
                   class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'incoming' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                    Incoming
                    @if ($tab === 'incoming')
                        <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                    @endif
                </a>

                <a href="{{ route('admin.support', ['tab' => 'history']) }}"
                   role="tab"
                   aria-selected="{{ $tab === 'history' ? 'true' : 'false' }}"
                   class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'history' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                    Resolution history
                    @if ($tab === 'history')
                        <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                    @endif
                </a>
            </div>

            <!-- Status Filter Pills (Incoming tab) -->
            @if ($tab === 'incoming')
                <div class="border-b border-line p-3">
                    <div class="scroll-thin flex gap-2 overflow-x-auto pb-1">
                        @foreach ($filterOptions as $key => $label)
                            <a href="{{ route('admin.support', ['tab' => $tab, 'status' => $key, 'ticket' => $activeTicket?->id]) }}"
                               aria-pressed="{{ $status === $key ? 'true' : 'false' }}"
                               class="whitespace-nowrap rounded-full border px-3.5 py-1.5 text-[13px] font-semibold transition {{ $status === $key ? 'border-navy-900 bg-navy-900 text-white' : 'border-line bg-white text-mute hover:border-navy-300' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Ticket List -->
            @if ($tickets->isNotEmpty())
                <ul class="divide-y divide-line">
                    @foreach ($tickets as $t)
                        @php
                            $sMeta    = $statusMeta[$t->status] ?? $statusMeta['open'];
                            $pMeta    = $priorityMeta[$t->priority] ?? $priorityMeta['medium'];
                            $isActive = $activeTicket && $activeTicket->id === $t->id;
                        @endphp
                        <li>
                            <a href="{{ route('admin.support', ['tab' => $tab, 'status' => $status, 'ticket' => $t->id]) }}"
                               style="{{ $isActive ? 'background-color: #faf6f4;' : '' }}"
                               class="block w-full px-4 py-4 text-left transition hover:bg-navy-50/60">
                                <div class="flex items-center justify-between">
                                    <b class="text-sm text-navy-900">{{ $t->code }}</b>
                                    <span class="text-xs text-mute">{{ $t->time_ago }}</span>
                                </div>
                                <p class="mt-1 text-sm font-semibold text-navy-900">{{ $t->subject }}</p>
                                <p class="mt-0.5 text-xs text-mute">{{ $t->user_name }} · {{ $t->category }} · {{ $t->assignee }}</p>
                                <div class="mt-2 flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $sMeta['badge'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        {{ $sMeta['label'] }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $pMeta['badge'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        {{ $pMeta['label'] }}
                                    </span>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="px-4 py-12 text-center text-sm text-mute">
                    No support tickets found in {{ $tab === 'history' ? 'resolution history' : 'this queue' }}.
                </div>
            @endif
        </div>

        <!-- Right Panel: Ticket Detail & Conversation -->
        @if ($activeTicket)
            @php
                $activeStatusMeta = $statusMeta[$activeTicket->status] ?? $statusMeta['open'];
                $updateAction = Route::has('admin.support.update')
                    ? route('admin.support.update', $activeTicket->id)
                    : url('/admin/support/' . $activeTicket->id);
                $replyAction = Route::has('admin.support.reply')
                    ? route('admin.support.reply', $activeTicket->id)
                    : url('/admin/support/' . $activeTicket->id . '/reply');
            @endphp

            <div class="space-y-4">
                <!-- Top Control Card: Assigned staff, Status, Priority -->
                <div class="rounded-2xl border border-line bg-white p-5 shadow-card">
                    <form action="{{ $updateAction }}" method="POST"
                          style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem;">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-xs font-bold text-navy-900">Assigned staff</label>
                            <select name="assignee"
                                    onchange="this.form.submit()"
                                    class="mt-1.5 h-11 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                                @foreach ($staffOptions as $staffName)
                                    <option value="{{ $staffName }}" {{ $activeTicket->assignee === $staffName ? 'selected' : '' }}>{{ $staffName }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-navy-900">Status</label>
                            <select name="status"
                                    onchange="this.form.submit()"
                                    class="mt-1.5 h-11 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                                <option value="open" {{ $activeTicket->status === 'open' ? 'selected' : '' }}>Open</option>
                                <option value="in_progress" {{ $activeTicket->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="waiting_for_user" {{ $activeTicket->status === 'waiting_for_user' ? 'selected' : '' }}>Waiting for User</option>
                                <option value="resolved" {{ $activeTicket->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                <option value="closed" {{ $activeTicket->status === 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-navy-900">Priority</label>
                            <select name="priority"
                                    onchange="this.form.submit()"
                                    class="mt-1.5 h-11 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-navy-900 focus:border-navy-400 focus:outline-none">
                                <option value="low" {{ $activeTicket->priority === 'low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ $activeTicket->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ $activeTicket->priority === 'high' ? 'selected' : '' }}>High</option>
                            </select>
                        </div>
                    </form>
                </div>

                <!-- Back Link -->
                <div>
                    <a href="{{ route('admin.support', ['tab' => $tab, 'status' => $status]) }}"
                       class="inline-flex items-center gap-1.5 text-xs font-semibold text-navy-900 hover:underline">
                        <span aria-hidden="true">←</span> Support tickets
                    </a>
                </div>

                <!-- Main Conversation Card -->
                <div class="rounded-2xl border border-line bg-white p-6 shadow-card">
                    <!-- Ticket Header -->
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p style="color: #9a3412;" class="text-xs font-semibold">
                                {{ $activeTicket->code }} · {{ $activeTicket->category }}
                            </p>
                            <h2 class="mt-1 text-xl font-bold text-navy-900">{{ $activeTicket->subject }}</h2>
                            <p class="mt-1 text-xs text-mute">
                                Opened {{ $activeTicket->created_label }} · Assigned to {{ $activeTicket->assignee }}
                            </p>
                        </div>

                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $activeStatusMeta['badge'] }}">
                            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                            {{ $activeStatusMeta['label'] }}
                        </span>
                    </div>

                    <!-- Resolved Banner -->
                    @if ($activeTicket->status === 'resolved')
                        <div style="margin-top: 1.25rem; display: flex; align-items: flex-start; gap: 0.75rem; padding: 0.875rem 1rem; background-color: #f0fdf4; border: 1px solid #bbf7d0;"
                             class="rounded-xl text-green-800">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; margin-top: 0.1rem;" class="text-green-600">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <div>
                                <p class="text-xs font-bold text-green-800">Resolved</p>
                                <p class="mt-0.5 text-xs text-green-700">Marked as resolved. Reply to reopen if the problem continues.</p>
                            </div>
                        </div>
                    @endif

                    <!-- Conversation Messages -->
                    <div class="mt-6 space-y-4">
                        @forelse ($replies as $msg)
                            @php
                                $initials = $getInitials($msg->sender_name);
                                $isSupport = $msg->sender_role === 'admin';
                                $avatarBg = $isSupport && str_contains(strtolower($msg->sender_name), 'bima')
                                    ? '#111827'
                                    : '#7f1d1d';
                            @endphp

                            <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                                <span style="width: 2.25rem; height: 2.25rem; background-color: {{ $avatarBg }}; flex-shrink: 0;"
                                      class="grid place-items-center rounded-full text-xs font-bold text-white">
                                    {{ $initials }}
                                </span>

                                <div style="background-color: {{ $isSupport ? '#faf6f4' : '#f8fafc' }}; padding: 0.875rem 1rem; flex: 1 1 auto;"
                                     class="rounded-2xl">
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        <b class="font-bold text-navy-900">{{ $msg->sender_name }}</b>
                                        @if ($isSupport)
                                            <span class="rounded-full border border-line bg-white px-2 py-0.5 text-[11px] font-semibold text-navy-800">Support</span>
                                        @endif
                                        <span class="text-mute">· {{ $msg->time_label }}</span>
                                    </div>
                                    <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-navy-900">{{ $msg->body }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="py-6 text-center text-xs text-mute">No messages recorded for this ticket yet.</p>
                        @endforelse
                    </div>

                    <!-- Footer: Closed Notice vs Reply Form -->
                    @if ($activeTicket->status === 'closed')
                        <div class="mt-6 border-t border-line pt-4 text-xs text-mute">
                            This ticket is closed. Open a new ticket if you need more help.
                        </div>
                    @else
                        <form action="{{ $replyAction }}" method="POST" class="mt-6">
                            @csrf
                            <input type="hidden" name="next_status" value="{{ $activeTicket->status === 'resolved' ? 'in_progress' : 'waiting_for_user' }}">
                            <textarea name="reply_message"
                                      rows="3"
                                      required
                                      placeholder="Write a reply"
                                      class="w-full rounded-2xl border border-line p-4 text-sm text-navy-900 placeholder:text-mute focus:border-navy-400 focus:outline-none"></textarea>

                            <div class="mt-3">
                                <button type="submit"
                                        class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path>
                                        <path d="m21.854 2.147-10.94 10.939"></path>
                                    </svg>
                                    Send reply
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="grid place-items-center rounded-2xl border border-dashed border-navy-200 bg-navy-50/40 px-6 py-14 text-center">
                <span class="mb-3 grid h-12 w-12 place-items-center rounded-2xl bg-white text-navy-500 shadow-card">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path>
                        <path d="m21.854 2.147-10.94 10.939"></path>
                    </svg>
                </span>
                <h4 class="font-bold text-navy-900">Select a ticket</h4>
                <p class="mt-1 max-w-sm text-sm text-mute">Choose a ticket to read the conversation, assign staff and reply.</p>
            </div>
        @endif
    </div>
</div>
@endsection