@extends('layouts.client')

@section('title', 'AI Assistant')
@section('breadcrumb', 'AI Assistant')

@section('content')
@php
   $firstName = explode(' ', trim((string) (auth()->user()?->name ?? 'Guest')))[0] ?: 'Guest';

    $suggestedTopics = [
        ['title' => 'Unpaid salary', 'category' => 'Ketenagakerjaan', 'prompt' => 'My employer has not paid my salary on time.'],
        ['title' => 'Termination (PHK)', 'category' => 'Ketenagakerjaan', 'prompt' => 'I was terminated (PHK) without proper notice or severance calculation.'],
        ['title' => 'Deposit refund', 'category' => 'Properti & Agraria', 'prompt' => 'My landlord is refusing to return my apartment security deposit.'],
        ['title' => 'Contract review', 'category' => 'Bisnis & Perjanjian', 'prompt' => 'I need help understanding a business or freelance agreement before I sign it.'],
        ['title' => 'Divorce & custody', 'category' => 'Hukum Keluarga', 'prompt' => 'I need preliminary legal information regarding divorce and child custody procedures.'],
        ['title' => 'Online shopping dispute', 'category' => 'Perlindungan Konsumen', 'prompt' => 'I purchased an item online that arrived defective and the seller refuses a refund.'],
        ['title' => 'Residence permit', 'category' => 'Keimigrasian', 'prompt' => 'I have questions about extending a residence permit (KITAS/KITAP) for dependants.'],
        ['title' => 'Trademark & copyright', 'category' => 'Kekayaan Intelektual', 'prompt' => 'Someone is using my brand name/logo without permission and I want to know my rights.'],
    ];
@endphp

<div class="space-y-8 pb-16">
    <!-- Hero Section -->
    <div class="overflow-hidden rounded-3xl bg-navy-900 p-7 text-white sm:p-10">
        <div class="grid gap-8 lg:grid-cols-[1.3fr_1fr] lg:items-center">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-gold-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"></path>
                        <path d="M20 2v4"></path><path d="M22 4h-4"></path><circle cx="4" cy="20" r="2"></circle>
                    </svg>
                    LawyerCare AI Assistant
                </span>

                <h1 class="mt-4 text-3xl font-extrabold !text-white sm:text-4xl">
                    Selamat datang, {{ $firstName }}. Tell me what is happening.
                </h1>
                <p class="mt-3 max-w-xl text-navy-200">
                    I will ask a few questions, explain your situation in plain language with sources, and prepare a structured Case Summary you can review before sharing with a lawyer. Choosing a lawyer is always optional.
                </p>

                <form method="POST" action="{{ route('client.ai.start') }}" class="mt-6 flex flex-col gap-2 sm:flex-row max-w-xl">
                    @csrf
                    <input type="text"
                           name="prompt"
                           aria-label="Describe your situation"
                           placeholder="Describe your legal situation…"
                           class="h-12 flex-1 rounded-xl border-0 bg-white px-4 text-sm text-ink placeholder:text-slate-400 focus:outline-none focus:ring-4 focus:ring-azure-300/40">
                    <button type="submit"
                            class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-gold-500 text-white hover:bg-gold-600 shadow-sm h-12 px-6 text-[15px] gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 17a2 2 0 0 1-2 2H6.828a2 2 0 0 0-1.414.586l-2.202 2.202A.71.71 0 0 1 2 21.286V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2z"></path>
                            <path d="M12 8v6"></path><path d="M9 11h6"></path>
                        </svg>
                        Start New Conversation
                    </button>
                </form>
            </div>

            <!-- What I can and cannot do -->
            <div class="rounded-2xl bg-white/5 p-5 ring-1 ring-white/10">
                <p class="mb-3 text-sm font-bold text-gold-300">What I can and cannot do</p>
                <ul class="space-y-2.5 text-[13px] text-navy-100">
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 grid h-4 w-4 shrink-0 place-items-center rounded-full bg-green-500/90 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>
                        </span>
                        Explain legal concepts in plain language
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 grid h-4 w-4 shrink-0 place-items-center rounded-full bg-green-500/90 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>
                        </span>
                        Cite laws with dates and status
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 grid h-4 w-4 shrink-0 place-items-center rounded-full bg-green-500/90 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>
                        </span>
                        Prepare a Case Summary for a lawyer
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 grid h-4 w-4 shrink-0 place-items-center rounded-full bg-white/15 text-navy-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                        </span>
                        Give legal advice or guarantee outcomes
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 grid h-4 w-4 shrink-0 place-items-center rounded-full bg-white/15 text-navy-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                        </span>
                        Judge anyone guilty or innocent
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 grid h-4 w-4 shrink-0 place-items-center rounded-full bg-white/15 text-navy-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                        </span>
                        Replace a licensed advokat
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Suggested Legal Topics -->
    <section>
        <div class="mb-4 flex items-end justify-between">
            <div>
                <h2 class="text-xl font-bold">Suggested legal topics</h2>
                <p class="text-sm text-mute">Pick a starting point or describe your own.</p>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($suggestedTopics as $topic)
                <form method="POST" action="{{ route('client.ai.start') }}">
                    @csrf
                    <input type="hidden" name="title" value="{{ $topic['title'] }}">
                    <input type="hidden" name="category" value="{{ $topic['category'] }}">
                    <input type="hidden" name="prompt" value="{{ $topic['prompt'] }}">
                    <button type="submit" class="group flex w-full items-start gap-3 rounded-2xl border border-line bg-white p-4 text-left shadow-card transition hover:-translate-y-0.5 hover:border-navy-300">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-navy-50 text-navy-700">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 12h.01"></path><path d="M16 6V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path><path d="M22 13a18.15 18.15 0 0 1-20 0"></path><rect width="20" height="14" x="2" y="6" rx="2"></rect>
                            </svg>
                        </span>
                        <span>
                            <span class="block text-sm font-bold text-navy-900">{{ $topic['title'] }}</span>
                            <span class="text-xs text-mute">{{ $topic['category'] }}</span>
                        </span>
                    </button>
                </form>
            @endforeach
        </div>
    </section>

    <!-- Previous Conversations -->
    <section>
        <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold">
                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path><path d="M12 7v5l4 2"></path>
                    </svg>
                    Previous conversations
                </h2>
                <p class="text-sm text-mute">Riwayat percakapan. Continue where you left off or open a saved summary.</p>
            </div>

            <div class="relative w-full sm:w-72">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                    <path d="m21 21-4.34-4.34"></path><circle cx="11" cy="11" r="8"></circle>
                </svg>
                <input id="conv-search-input"
                       oninput="filterConversations(this.value)"
                       placeholder="Search conversation history"
                       aria-label="Search conversation history"
                       class="w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100 h-10 pl-10">
            </div>
        </div>

        @if ($conversations->isNotEmpty())
            <div id="conv-list" class="space-y-3">
                @foreach ($conversations as $conv)
                    <div class="conv-item rounded-2xl border border-line bg-white shadow-card p-5 flex flex-col gap-4 md:flex-row md:items-center"
                         data-search="{{ strtolower($conv->title . ' ' . $conv->category) }}">
                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-navy-50 text-navy-700">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 8V4H8"></path><rect width="16" height="12" x="4" y="8" rx="2"></rect><path d="M2 14h2"></path><path d="M20 14h2"></path><path d="M15 13v2"></path><path d="M9 13v2"></path>
                            </svg>
                        </span>

                        <div class="min-w-0 flex-1">
                            <p class="truncate font-bold text-navy-900">{{ $conv->title }}</p>
                            <div class="mt-1.5 flex flex-wrap items-center gap-2 text-xs text-mute">
                                <span>{{ $conv->updated_at->format('d M Y') }}</span>

                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-azure-100 text-navy-700">
                                    {{ $conv->category }}
                                </span>

                                @if ($conv->status === 'in_progress')
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-azure-100 text-navy-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>In progress
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-slate-100 text-slate-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>Ended
                                    </span>
                                @endif

                                @if ($conv->summary_confirmed_at)
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-green-50 text-green-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M10.5 22H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.706.706l3.588 3.588A2.4 2.4 0 0 1 20 8v6"></path><path d="M14 2v5a1 1 0 0 0 1 1h5"></path><path d="m14 20 2 2 4-4"></path>
                                        </svg>
                                        Summary confirmed
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex gap-2">
                            @if ($conv->status === 'ended' || $conv->summary_confirmed_at || count($conv->collected_items ?? []) >= 2)
                                <a href="{{ route('client.ai.chat', ['conversation' => $conv->id, 'summary' => 1]) }}"
                                   class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-white text-navy-900 border border-line hover:border-navy-300 hover:bg-navy-50 h-8 px-3 text-[13px] gap-1.5">
                                    View summary
                                </a>
                            @else
                                <button disabled
                                        class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition disabled:opacity-50 disabled:pointer-events-none bg-white text-navy-900 border border-line h-8 px-3 text-[13px] gap-1.5">
                                    View summary
                                </button>
                            @endif

                            <a href="{{ route('client.ai.chat', $conv->id) }}"
                               class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-xl font-semibold transition bg-navy-900 text-white hover:bg-navy-700 shadow-sm h-8 px-3 text-[13px] gap-1.5">
                                {{ $conv->status === 'in_progress' ? 'Continue conversation' : 'Open' }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-line bg-white p-10 text-center">
                <p class="text-base font-bold text-navy-900">No conversations yet</p>
                <p class="mt-1 text-xs text-mute">Start a new conversation above or click any suggested legal topic to begin.</p>
            </div>
        @endif
    </section>

    <p class="text-xs leading-relaxed text-mute">
        AI assistance provides preliminary legal information based on the sources shown. It is not legal advice, does not predict or guarantee outcomes, and does not replace consultation with a licensed advokat.
    </p>
</div>

<script>
function filterConversations(q) {
    const term = q.toLowerCase().trim();
    document.querySelectorAll('.conv-item').forEach(el => {
        el.style.display = !term || el.dataset.search.includes(term) ? 'flex' : 'none';
    });
}
</script>
@endsection