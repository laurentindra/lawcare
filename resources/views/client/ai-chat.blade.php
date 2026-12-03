@extends('layouts.client')

@section('title', $conversation->title ?? 'AI Legal Assistant')
@section('breadcrumb', 'AI Assistant / Chat')

@section('content')
@php
    $checklistDefinitions = [
        'issue_category'  => 'Legal issue category',
        'chronology'      => 'Chronology of events',
        'dates'           => 'Important dates',
        'location'        => 'Location and jurisdiction',
        'parties'         => 'Parties involved',
        'circumstances'   => 'Relevant circumstances',
        'evidence'        => 'Supporting evidence',
        'documents'       => 'Documents',
        'actions_taken'   => 'Actions already taken',
        'desired_outcome' => 'Desired outcome',
    ];

    $collected = is_array($conversation->collected_items) ? $conversation->collected_items : [];
    $collectedCount = count($collected);
    $totalChecklist = count($checklistDefinitions);
    $progressPercent = min(100, (int) round(($collectedCount / max(1, $totalChecklist)) * 100));
    $summary = is_array($conversation->summary_data) ? $conversation->summary_data : [];
    $userMessagesCount = $conversation->messages->where('sender', 'user')->count();
    $isEnded = ($conversation->status ?? 'in_progress') === 'ended';
    $activeTab = !empty($openSummaryTab) ? 'summary' : 'checklist';

    $starterPrompts = [
        'Gaji saya belum dibayar perusahaan selama 2 bulan.',
        'Saya di-PHK sepihak tanpa surat peringatan dan tanpa pesangon.',
        'Pemilik kos/apartemen menolak mengembalikan uang deposit sewa saya.',
        'Tolong bantu jelaskan risiko dalam perjanjian kerja sama bisnis ini.',
    ];
@endphp

<div class="pb-16">
    {{-- Top Header --}}
    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <a href="{{ route('client.ai') }}" class="inline-flex items-center gap-1 text-[13px] font-semibold text-mute transition hover:text-navy-900">
                ← Kembali ke Daftar Percakapan
            </a>
            <div class="mt-1.5 flex flex-wrap items-center gap-2.5">
                <h1 id="chatTitle" class="t-page">{{ $conversation->title }}</h1>
                <span id="chatCategoryBadge" class="rounded-full bg-gold-50 px-3 py-1 text-xs font-bold text-gold-600 border border-gold-300">
                    {{ $conversation->category ?? 'Umum' }}
                </span>
                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $isEnded ? 'bg-navy-100 text-navy-700' : 'bg-green-50 text-green-700' }}">
                    {{ $isEnded ? 'Ended' : 'Active' }}
                </span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if(!$isEnded)
                <form method="POST" action="{{ route('client.ai.endConversation', $conversation->id) }}" class="m-0">
                    @csrf
                    <button type="submit" class="inline-flex h-9 items-center rounded-xl border border-line bg-white px-3.5 text-xs font-semibold text-navy-900 transition hover:border-navy-300 hover:bg-navy-50">
                        End &amp; Review Summary
                    </button>
                </form>
            @endif
            <a href="{{ auth()->check() ? route('client.lawyers') : route('lawyers.index') }}" class="inline-flex h-9 items-center rounded-xl bg-navy-900 px-3.5 text-xs font-semibold text-white shadow-sm transition hover:bg-navy-700">
                Find a Lawyer →
            </a>
        </div>
    </div>

    {{-- Main 2-Column Layout --}}
    <div class="grid gap-6 lg:grid-cols-[1.55fr_1fr]">
        {{-- LEFT: Chat Box --}}
        <div class="flex flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-card" style="min-height: 560px;">
            {{-- Messages Feed --}}
            <div id="messagesContainer" class="flex-1 space-y-4 overflow-y-auto p-5" style="max-height: 540px;">
                @foreach($conversation->messages as $msg)
                    @php
                        $isUser = $msg->sender === 'user';
                        $citations = is_array($msg->citations) ? $msg->citations : [];
                    @endphp
                    <div class="flex {{ $isUser ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[85%] rounded-2xl px-4 py-3 text-sm leading-relaxed {{ $isUser ? 'bg-navy-900 text-white' : 'border border-line bg-paper text-navy-900' }}">
                            <div class="mb-1 flex items-center justify-between gap-4 text-[11px] {{ $isUser ? 'text-navy-200' : 'text-mute' }}">
                                <span class="font-bold">{{ $isUser ? 'You' : 'LawyerCare AI Assistant' }}</span>
                                <span>{{ optional($msg->created_at)->format('H:i') }}</span>
                            </div>

                            <div class="whitespace-pre-line">{{ $msg->content }}</div>

                            @if(!empty($msg->attachment_name))
                                <div class="mt-2 inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-semibold {{ $isUser ? 'bg-white/15 text-white' : 'bg-white text-navy-900 border border-line' }}">
                                    📎 {{ $msg->attachment_name }}
                                </div>
                            @endif

                            @if(!$isUser && !empty($citations))
                                <div class="mt-3 space-y-1.5 border-t border-line pt-2.5">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-gold-600">Dasar Hukum Relevan</p>
                                    @foreach($citations as $cite)
                                        <div class="rounded-lg border border-line bg-white px-2.5 py-1.5 text-xs">
                                            <p class="font-bold text-navy-900">{{ $cite['code'] ?? '' }}</p>
                                            <p class="text-[11px] text-mute">{{ $cite['article'] ?? '' }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Starter Prompts (Jika belum ada pesan dari user) --}}
            @if($userMessagesCount === 0 && !$isEnded)
                <div id="starterPromptsBox" class="border-t border-line bg-paper/70 px-5 py-3">
                    <p class="mb-2 text-[11px] font-bold uppercase tracking-wider text-mute">Contoh Pertanyaan Cepat:</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($starterPrompts as $prompt)
                            <button type="button" onclick="useStarterPrompt(@js($prompt))"
                                class="rounded-xl border border-line bg-white px-3 py-1.5 text-left text-xs font-semibold text-navy-900 transition hover:border-gold-500 hover:bg-gold-50">
                                {{ $prompt }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Input Form --}}
            @if(!$isEnded)
                <form id="chatForm" method="POST" action="{{ route('client.ai.sendMessage', $conversation->id) }}" enctype="multipart/form-data" class="border-t border-line bg-white p-4">
                    @csrf
                    <div id="attachmentPreview" class="mb-2 hidden items-center justify-between rounded-lg border border-line bg-paper px-3 py-1.5 text-xs">
                        <span id="attachmentFileName" class="font-semibold text-navy-900"></span>
                        <button type="button" onclick="clearAttachment()" class="font-bold text-red-600 hover:underline">Hapus</button>
                    </div>

                    <div class="flex items-end gap-2">
                        <label for="attachmentInput" title="Lampirkan dokumen (PDF/JPG/PNG)" class="inline-flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-line bg-paper text-navy-900 transition hover:border-navy-300 hover:bg-navy-50">
                            📎
                            <input id="attachmentInput" type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" class="hidden" onchange="handleAttachmentChange(this)">
                        </label>

                        <textarea id="messageInput" name="message" rows="2" placeholder="Ceritakan kronologi masalah hukum Anda secara singkat..."
                            class="flex-1 resize-none rounded-xl border border-line bg-paper px-3.5 py-2 text-sm text-navy-900 placeholder:text-mute focus:border-navy-900 focus:bg-white focus:outline-none"></textarea>

                        <button id="sendBtn" type="submit" class="inline-flex h-10 shrink-0 items-center justify-center rounded-xl bg-gold-500 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-gold-600">
                            Kirim
                        </button>
                    </div>
                    <p class="mt-2 text-[11px] text-mute">Informasi dari AI bersifat edukasi hukum awal dan bukan nasihat hukum resmi dari advokat.</p>
                </form>
            @else
                <div class="border-t border-line bg-paper px-5 py-4 text-center text-xs text-mute">
                    Percakapan ini telah diakhiri. Anda dapat meninjau <strong>Case Summary</strong> di panel kanan atau <a href="{{ route('client.ai') }}" class="font-bold text-gold-600 underline">memulai sesi baru</a>.
                </div>
            @endif
        </div>

        {{-- RIGHT: Checklist & Case Summary Panel --}}
        <div class="space-y-4">
            <div class="overflow-hidden rounded-2xl border border-line bg-white shadow-card">
                {{-- Tab Switcher --}}
                <div class="grid grid-cols-2 border-b border-line bg-paper/60 p-1.5">
                    <button type="button" id="tabBtnChecklist" onclick="switchRightTab('checklist')"
                        class="rounded-xl py-2 text-xs font-bold transition {{ $activeTab === 'checklist' ? 'bg-navy-900 text-white shadow-sm' : 'text-mute hover:text-navy-900' }}">
                        Fact Checklist (<span id="checklistCount">{{ $collectedCount }}</span>/{{ $totalChecklist }})
                    </button>
                    <button type="button" id="tabBtnSummary" onclick="switchRightTab('summary')"
                        class="rounded-xl py-2 text-xs font-bold transition {{ $activeTab === 'summary' ? 'bg-navy-900 text-white shadow-sm' : 'text-mute hover:text-navy-900' }}">
                        Case Summary
                    </button>
                </div>

                {{-- TAB 1: Checklist --}}
                <div id="tabPanelChecklist" class="p-5 {{ $activeTab === 'checklist' ? '' : 'hidden' }}">
                    <div class="mb-4">
                        <div class="mb-1.5 flex items-center justify-between text-xs font-semibold">
                            <span class="text-mute">Kelengkapan Informasi Kasus</span>
                            <span id="progressText" class="font-bold text-navy-900">{{ $progressPercent }}%</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-line">
                            <div id="progressBar" class="h-full rounded-full bg-gold-500 transition-all duration-300" style="width: {{ $progressPercent }}%"></div>
                        </div>
                    </div>

                    <ul id="checklistList" class="space-y-2 text-xs">
                        @foreach($checklistDefinitions as $key => $label)
                            @php $done = in_array($key, $collected, true); @endphp
                            <li data-key="{{ $key }}" class="flex items-center gap-2.5 rounded-xl border px-3 py-2 {{ $done ? 'border-green-200 bg-green-50/70 text-navy-900' : 'border-line bg-paper/50 text-mute' }}">
                                <span class="check-icon flex h-4 w-4 shrink-0 items-center justify-center rounded-full text-[10px] font-bold {{ $done ? 'bg-green-600 text-white' : 'border border-line bg-white text-transparent' }}">
                                    ✓
                                </span>
                                <span class="font-semibold">{{ $label }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- TAB 2: Case Summary --}}
                <div id="tabPanelSummary" class="space-y-4 p-5 {{ $activeTab === 'summary' ? '' : 'hidden' }}">
                    <div class="space-y-3 text-xs">
                        <div class="rounded-xl border border-line bg-paper/60 p-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-mute">Kategori Masalah</p>
                            <p id="sumCategory" class="mt-0.5 font-bold text-navy-900">{{ $summary['issue_category'] ?? ($conversation->category ?? 'Umum') }}</p>
                        </div>

                        <div class="rounded-xl border border-line bg-paper/60 p-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-mute">Judul Perkara</p>
                            <p id="sumTitle" class="mt-0.5 font-bold text-navy-900">{{ $summary['matter_title'] ?? $conversation->title }}</p>
                        </div>

                        <div class="rounded-xl border border-line bg-paper/60 p-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-mute">Ringkasan Kronologi</p>
                            <p id="sumFacts" class="mt-0.5 leading-relaxed text-navy-900">{{ $summary['facts_summary'] ?? 'Belum ada detail kronologi.' }}</p>
                        </div>

                        <div class="rounded-xl border border-line bg-paper/60 p-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-mute">Yurisdiksi &amp; Langkah Lanjut</p>
                            <p id="sumNextStep" class="mt-0.5 leading-relaxed text-navy-900">{{ $summary['next_step'] ?? 'Konsultasikan ringkasan ini dengan advokat terverifikasi.' }}</p>
                        </div>
                    </div>

                    <div class="space-y-2 pt-1">
                        @if(!$conversation->summary_confirmed_at)
                            <form method="POST" action="{{ route('client.ai.confirmSummary', $conversation->id) }}" class="m-0">
                                @csrf
                                <button type="submit" class="inline-flex h-10 w-full items-center justify-center rounded-xl bg-gold-500 px-4 text-xs font-bold text-white shadow-sm transition hover:bg-gold-600">
                                    Confirm Case Summary
                                </button>
                            </form>
                        @else
                            <div class="rounded-xl border border-green-200 bg-green-50 px-3.5 py-2.5 text-center text-xs font-semibold text-green-700">
                                ✓ Summary terkonfirmasi pada {{ \Carbon\Carbon::parse($conversation->summary_confirmed_at)->format('d M Y, H:i') }}
                            </div>
                        @endif

                        <a href="{{ auth()->check() ? route('client.lawyers') : route('lawyers.index') }}" class="inline-flex h-10 w-full items-center justify-center rounded-xl bg-navy-900 px-4 text-xs font-bold text-white transition hover:bg-navy-700">
                            Konsultasikan ke Advokat →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const messagesContainer = document.getElementById('messagesContainer');
    if (messagesContainer) {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    function switchRightTab(tab) {
        const isChecklist = tab === 'checklist';
        document.getElementById('tabPanelChecklist').classList.toggle('hidden', !isChecklist);
        document.getElementById('tabPanelSummary').classList.toggle('hidden', isChecklist);

        const btnCheck = document.getElementById('tabBtnChecklist');
        const btnSum = document.getElementById('tabBtnSummary');
        btnCheck.className = isChecklist
            ? 'rounded-xl py-2 text-xs font-bold transition bg-navy-900 text-white shadow-sm'
            : 'rounded-xl py-2 text-xs font-bold transition text-mute hover:text-navy-900';
        btnSum.className = !isChecklist
            ? 'rounded-xl py-2 text-xs font-bold transition bg-navy-900 text-white shadow-sm'
            : 'rounded-xl py-2 text-xs font-bold transition text-mute hover:text-navy-900';
    }

    function useStarterPrompt(text) {
        const input = document.getElementById('messageInput');
        if (input) {
            input.value = text;
            input.focus();
        }
    }

    function handleAttachmentChange(input) {
        const preview = document.getElementById('attachmentPreview');
        const nameEl = document.getElementById('attachmentFileName');
        if (input.files && input.files[0]) {
            nameEl.textContent = '📎 ' + input.files[0].name;
            preview.classList.remove('hidden');
            preview.classList.add('flex');
        }
    }

    function clearAttachment() {
        const input = document.getElementById('attachmentInput');
        const preview = document.getElementById('attachmentPreview');
        if (input) input.value = '';
        if (preview) {
            preview.classList.add('hidden');
            preview.classList.remove('flex');
        }
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }

    function appendMessageBubble(msg) {
        const isUser = msg.sender === 'user';
        const wrapper = document.createElement('div');
        wrapper.className = 'flex ' + (isUser ? 'justify-end' : 'justify-start');

        let citationsHtml = '';
        if (!isUser && Array.isArray(msg.citations) && msg.citations.length > 0) {
            citationsHtml = '<div class="mt-3 space-y-1.5 border-t border-line pt-2.5"><p class="text-[10px] font-bold uppercase tracking-wider text-gold-600">Dasar Hukum Relevan</p>';
            msg.citations.forEach(c => {
                citationsHtml += `<div class="rounded-lg border border-line bg-white px-2.5 py-1.5 text-xs"><p class="font-bold text-navy-900">${escapeHtml(c.code)}</p><p class="text-[11px] text-mute">${escapeHtml(c.article)}</p></div>`;
            });
            citationsHtml += '</div>';
        }

        const attachHtml = msg.attachment_name
            ? `<div class="mt-2 inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-semibold ${isUser ? 'bg-white/15 text-white' : 'bg-white text-navy-900 border border-line'}">📎 ${escapeHtml(msg.attachment_name)}</div>`
            : '';

        wrapper.innerHTML = `
            <div class="max-w-[85%] rounded-2xl px-4 py-3 text-sm leading-relaxed ${isUser ? 'bg-navy-900 text-white' : 'border border-line bg-paper text-navy-900'}">
                <div class="mb-1 flex items-center justify-between gap-4 text-[11px] ${isUser ? 'text-navy-200' : 'text-mute'}">
                    <span class="font-bold">${isUser ? 'You' : 'LawyerCare AI Assistant'}</span>
                    <span>Just now</span>
                </div>
                <div class="whitespace-pre-line">${escapeHtml(msg.content)}</div>
                ${attachHtml}
                ${citationsHtml}
            </div>
        `;
        messagesContainer.appendChild(wrapper);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    const chatForm = document.getElementById('chatForm');
    if (chatForm) {
        chatForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const messageInput = document.getElementById('messageInput');
            const attachmentInput = document.getElementById('attachmentInput');
            const sendBtn = document.getElementById('sendBtn');

            const text = messageInput.value.trim();
            const hasFile = attachmentInput && attachmentInput.files && attachmentInput.files.length > 0;
            if (!text && !hasFile) return;

            const formData = new FormData(chatForm);
            sendBtn.disabled = true;
            sendBtn.textContent = 'Mengirim...';

            const starterBox = document.getElementById('starterPromptsBox');
            if (starterBox) starterBox.remove();

            try {
                const response = await fetch(chatForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                const data = await response.json();
                if (!response.ok) {
                    alert(data.message || 'Gagal mengirim pesan.');
                    return;
                }

                if (data.user_message) appendMessageBubble(data.user_message);
                if (data.ai_message) appendMessageBubble(data.ai_message);

                if (data.title) document.getElementById('chatTitle').textContent = data.title;
                if (data.category) document.getElementById('chatCategoryBadge').textContent = data.category;

                if (Array.isArray(data.collected_items)) {
                    const total = {{ $totalChecklist }};
                    const count = data.collected_items.length;
                    const pct = Math.min(100, Math.round((count / total) * 100));
                    document.getElementById('checklistCount').textContent = count;
                    document.getElementById('progressText').textContent = pct + '%';
                    document.getElementById('progressBar').style.width = pct + '%';

                    document.querySelectorAll('#checklistList li').forEach(li => {
                        const done = data.collected_items.includes(li.dataset.key);
                        li.className = 'flex items-center gap-2.5 rounded-xl border px-3 py-2 ' +
                            (done ? 'border-green-200 bg-green-50/70 text-navy-900' : 'border-line bg-paper/50 text-mute');
                        const icon = li.querySelector('.check-icon');
                        icon.className = 'check-icon flex h-4 w-4 shrink-0 items-center justify-center rounded-full text-[10px] font-bold ' +
                            (done ? 'bg-green-600 text-white' : 'border border-line bg-white text-transparent');
                    });
                }

                if (data.summary_data) {
                    if (data.summary_data.issue_category) document.getElementById('sumCategory').textContent = data.summary_data.issue_category;
                    if (data.summary_data.matter_title) document.getElementById('sumTitle').textContent = data.summary_data.matter_title;
                    if (data.summary_data.facts_summary) document.getElementById('sumFacts').textContent = data.summary_data.facts_summary;
                    if (data.summary_data.next_step) document.getElementById('sumNextStep').textContent = data.summary_data.next_step;
                }

                messageInput.value = '';
                clearAttachment();
            } catch (err) {
                chatForm.submit();
            } finally {
                sendBtn.disabled = false;
                sendBtn.textContent = 'Kirim';
            }
        });
    }
</script>
@endpush