<?php

namespace App\Http\Controllers;

use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ClientAiController extends Controller
{
    public function index(Request $request)
    {
        $conversations = Auth::check()
            ? AiConversation::where('user_id', Auth::id())->latest('updated_at')->get()
            : AiConversation::whereIn('id', session('guest_ai_conversations', []))->latest('updated_at')->get();

        return view('client.ai', compact('conversations'));
    }

    public function start(Request $request)
    {
        $request->validate([
            'prompt'   => 'nullable|string|max:2000',
            'category' => 'nullable|string|max:100',
            'title'    => 'nullable|string|max:180',
        ]);

        $initialPrompt = trim((string) $request->input('prompt'));
        $category      = $request->input('category') ?: $this->detectCategory($initialPrompt);
        $title         = $request->input('title')
            ?: ($initialPrompt !== '' ? Str::limit($initialPrompt, 60) : 'New conversation');

        $payload = [
            'user_id'         => Auth::id(),
            'title'           => $title,
            'category'        => $category,
            'status'          => 'in_progress',
            'collected_items' => $category !== 'Umum' ? ['issue_category'] : [],
            'summary_data'    => $this->buildSummary([], $category, $title),
        ];

        try {
            $conversation = AiConversation::create($payload);
        } catch (\Illuminate\Database\QueryException $e) {
            $guestUser = User::firstOrCreate(
                ['email' => 'guest@lawyercare.local'],
                [
                    'name'     => 'Guest Visitor',
                    'password' => bcrypt(Str::random(32)),
                    'role'     => 'client',
                ]
            );
            $payload['user_id'] = $guestUser->id;
            $conversation = AiConversation::create($payload);
        }

        if (!Auth::check()) {
            $guestIds = session('guest_ai_conversations', []);
            $guestIds[] = $conversation->id;
            session(['guest_ai_conversations' => array_values(array_unique($guestIds))]);
        }

        // Pesan pembuka dari AI Assistant
        $firstName = explode(' ', trim((string) (Auth::user()?->name ?? 'Guest')))[0] ?: 'Guest';
        AiMessage::create([
            'ai_conversation_id' => $conversation->id,
            'sender'             => 'ai',
            'content'            => "Hello {$firstName}. I am the LawyerCare Assistant. Tell me what is happening in your own words. I will ask a few follow-up questions and explain your situation with sources. I provide preliminary legal information, not legal advice.",
        ]);

        // Jika user langsung mengirim situasi dari halaman utama atau mengklik topic card
        if ($initialPrompt !== '') {
            AiMessage::create([
                'ai_conversation_id' => $conversation->id,
                'sender'             => 'user',
                'content'            => $initialPrompt,
            ]);

            $this->processAiTurn($conversation, $initialPrompt);
        }

        return redirect()->route('client.ai.chat', $conversation->id);
    }

    public function show(Request $request, AiConversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $conversation->load('messages');
        $openSummaryTab = $request->boolean('summary');

        return view('client.ai-chat', compact('conversation', 'openSummaryTab'));
    }

    public function sendMessage(Request $request, AiConversation $conversation)
    {
        $this->authorizeConversation($conversation);

        if ($conversation->status === 'ended') {
            return response()->json(['message' => 'This conversation has ended.'], 422);
        }

        $request->validate([
            'message'    => 'nullable|string|max:3000',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $text = trim((string) $request->input('message'));
        $attachmentPath = null;
        $attachmentName = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentName = $file->getClientOriginalName();
            $attachmentPath = $file->store('ai-attachments', 'public');
        }

        if ($text === '' && !$attachmentPath) {
            return response()->json(['message' => 'Please enter a message or attach a file.'], 422);
        }

        $userMsg = AiMessage::create([
            'ai_conversation_id' => $conversation->id,
            'sender'             => 'user',
            'content'            => $text !== '' ? $text : "Attached document: {$attachmentName}",
            'attachment_path'    => $attachmentPath,
            'attachment_name'    => $attachmentName,
        ]);

        if ($conversation->title === 'New conversation' && $text !== '') {
            $conversation->title = Str::limit($text, 60);
        }

        $aiMsg = $this->processAiTurn($conversation, $text, (bool) $attachmentPath);
        $conversation->refresh();

        if ($request->expectsJson()) {
            return response()->json([
                'user_message'    => $userMsg,
                'ai_message'      => $aiMsg,
                'collected_items' => $conversation->collected_items ?? [],
                'summary_data'    => $conversation->summary_data ?? [],
                'category'        => $conversation->category,
                'title'           => $conversation->title,
            ]);
        }

        return redirect()->route('client.ai.chat', $conversation->id);
    }

    public function endConversation(AiConversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $conversation->update([
            'status' => 'ended',
        ]);

        return redirect()->route('client.ai.chat', ['conversation' => $conversation->id, 'summary' => 1])
            ->with('success', 'Conversation ended. You can now review and confirm your Case Summary.');
    }

    public function confirmSummary(AiConversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $conversation->update([
            'summary_confirmed_at' => now(),
        ]);

        return redirect()->route('client.ai.chat', ['conversation' => $conversation->id, 'summary' => 1])
            ->with('success', 'Case Summary confirmed! You can now share this summary when consulting a verified lawyer.');
    }

    private function authorizeConversation(AiConversation $conversation): void
    {
        if (Auth::check()) {
            abort_if($conversation->user_id !== Auth::id(), 403);
            return;
        }

        abort_if(!in_array($conversation->id, session('guest_ai_conversations', []), true), 403);
    }

    private function processAiTurn(AiConversation $conversation, string $latestText, bool $hasAttachment = false): AiMessage
    {
        $historyMessages = $conversation->messages()->orderBy('id')->get();
        $userMessages    = $historyMessages->where('sender', 'user')->pluck('content')->all();
        $fullText        = implode("\n", $userMessages);

        // Deteksi kategori dari pesan terbaru jika user berganti topik, atau dari keseluruhan chat
        $latestCategory = $this->detectCategory($latestText);
        $category = $latestCategory !== 'Umum'
            ? $latestCategory
            : ($conversation->category === 'Umum' ? $this->detectCategory($fullText) : $conversation->category);

        $collected = $this->detectCollectedItems($fullText, $category, $hasAttachment || $historyMessages->whereNotNull('attachment_path')->isNotEmpty());
        $summary   = $this->buildSummary($userMessages, $category, $conversation->title);

        $conversation->update([
            'category'        => $category,
            'collected_items' => $collected,
            'summary_data'    => $summary,
        ]);

        $replyData = $this->generateLegalResponse($historyMessages, $latestText, $category, $collected);

        return AiMessage::create([
            'ai_conversation_id' => $conversation->id,
            'sender'             => 'ai',
            'content'            => $replyData['content'],
            'citations'          => $replyData['citations'],
        ]);
    }

    private function detectCategory(string $text): string
    {
        $t = mb_strtolower($text);
        if (preg_match('/(gaji|salary|upah|phk|terminat|severance|pesangon|lembur|kontrak kerja|pkwt|pkwtt|karyawan|employer)/', $t)) {
            return 'Ketenagakerjaan';
        }
        if (preg_match('/(deposit|sewa|apartemen|landlord|tanah|rumah|properti|sertifikat|shm|kontrakan)/', $t)) {
            return 'Properti & Agraria';
        }
        if (preg_match('/(contract|perjanjian|agreement|freelance|invoice|wanprestasi|bisnis|vendor|mitra)/', $t)) {
            return 'Bisnis & Perjanjian';
        }
        if (preg_match('/(cerai|divorce|custody|hak asuh|nafkah|waris|nikah|keluarga)/', $t)) {
            return 'Hukum Keluarga';
        }
        if (preg_match('/(belanja|online|refund|penipuan|konsumen|barang rusak|marketplace|toko)/', $t)) {
            return 'Perlindungan Konsumen';
        }
        if (preg_match('/(visa|kitas|kitap|imigrasi|residence permit|paspor|dependant|wni|wna)/', $t)) {
            return 'Keimigrasian';
        }
        if (preg_match('/(merek|trademark|hak cipta|copyright|paten|plagiat|logo|desain)/', $t)) {
            return 'Kekayaan Intelektual';
        }
        return 'Umum';
    }

    private function detectCollectedItems(string $fullText, string $category, bool $hasAttachment): array
    {
        $t = mb_strtolower($fullText);
        $items = [];

        if ($category !== 'Umum' || mb_strlen($t) > 15) {
            $items[] = 'issue_category';
        }
        if (mb_strlen($t) > 35) {
            $items[] = 'chronology';
        }
        if (preg_match('/(\d{1,2}\s*(jan|feb|mar|apr|mei|may|jun|jul|agu|aug|sep|okt|oct|nov|des|dec)|\d{4}|bulan|minggu|hari|kemarin|tahun|month|week|day|since|sejak)/', $t)) {
            $items[] = 'dates';
        }
        if (preg_match('/(jakarta|bandung|surabaya|medan|bali|denpasar|yogyakarta|semarang|makassar|kota|kabupaten|indonesia|kantor|office)/', $t)) {
            $items[] = 'location';
        }
        if (preg_match('/(pt\s|cv\s|perusahaan|employer|landlord|pemilik|klien|client|suami|istri|seller|penjual|pihak|boss|atasan)/', $t)) {
            $items[] = 'parties';
        }
        if (mb_strlen($t) > 70) {
            $items[] = 'circumstances';
        }
        if (preg_match('/(bukti|chat|whatsapp|email|transfer|mutasi|foto|rekaman|saksi|evidence|receipt|struk)/', $t)) {
            $items[] = 'evidence';
        }
        if ($hasAttachment || preg_match('/(dokumen|kontrak|surat|perjanjian|pdf|invoice|slip|akta|sertifikat|agreement|contract)/', $t)) {
            $items[] = 'documents';
        }
        if (preg_match('/(sudah|telah|menghubungi|melapor|somasi|mediasi|bertanya|chat|minta|tried|asked|contacted|reported)/', $t)) {
            $items[] = 'actions_taken';
        }
        if (preg_match('/(ingin|mau|berharap|tujuan|target|ganti rugi|dikembalikan|dibayar|selesai|want|hope|refund|paid|settle)/', $t)) {
            $items[] = 'desired_outcome';
        }

        return array_values(array_unique($items));
    }

    private function buildSummary(array $userMessages, string $category, string $title): array
    {
        $combined = trim(implode(' ', $userMessages));

        return [
            'issue_category' => $category,
            'matter_title'   => $title,
            'facts_summary'  => $combined !== '' ? Str::limit($combined, 450) : 'Waiting for client details.',
            'parties'        => 'Client & Counterparty (as described in conversation)',
            'jurisdiction'   => 'Republik Indonesia',
            'next_step'      => 'Review preliminary statutory references and consult a verified ' . $category . ' advocate.',
        ];
    }

    private function generateLegalResponse($historyMessages, string $latestText, string $category, array $collected): array
    {
        $knowledgeBase = [
            'Ketenagakerjaan' => [
                'explanation' => "Berdasarkan regulasi ketenagakerjaan di Indonesia, pengusaha wajib membayar upah tepat waktu dan mengikuti prosedur perundingan bipartit sebelum melakukan PHK atau menahan hak pekerja.",
                'citations'   => [
                    ['code' => 'UU No. 13 Tahun 2003 jo. UU No. 6 Tahun 2023 (Cipta Kerja)', 'article' => 'Pasal 88A & Pasal 151–156 (Hak Upah & Mekanisme PHK)', 'status' => 'Berlaku'],
                    ['code' => 'PP No. 36 Tahun 2021 tentang Pengupahan', 'article' => 'Pasal 53 & Pasal 61 (Denda Keterlambatan Pembayaran Upah)', 'status' => 'Berlaku'],
                ],
            ],
            'Properti & Agraria' => [
                'explanation' => "Dalam perjanjian sewa-menyewa properti di Indonesia, pengembalian uang jaminan (security deposit) dan serah terima unit tunduk pada perjanjian sewa serta ketentuan hukum perdata.",
                'citations'   => [
                    ['code' => 'Kitab Undang-Undang Hukum Perdata (KUHPerdata)', 'article' => 'Pasal 1338 & Pasal 1548–1560 (Perjanjian Sewa-Menyewa)', 'status' => 'Berlaku'],
                ],
            ],
            'Bisnis & Perjanjian' => [
                'explanation' => "Perjanjian kerja sama atau freelance yang memenuhi syarat sah perjanjian mengikat kedua belah pihak. Kelalaian pembayaran atau pelanggaran isi kontrak dapat dikategorikan sebagai wanprestasi.",
                'citations'   => [
                    ['code' => 'Kitab Undang-Undang Hukum Perdata (KUHPerdata)', 'article' => 'Pasal 1320 (Syarat Sah Perjanjian) & Pasal 1243 (Wanprestasi)', 'status' => 'Berlaku'],
                ],
            ],
            'Hukum Keluarga' => [
                'explanation' => "Perkara hukum keluarga seperti perceraian, hak asuh anak (hadhanah), dan nafkah diproses melalui Pengadilan Agama atau Pengadilan Negeri sesuai pencatatan perkawinan.",
                'citations'   => [
                    ['code' => 'UU No. 1 Tahun 1974 jo. UU No. 16 Tahun 2019', 'article' => 'Pasal 38–41 (Putusnya Perkawinan & Pemeliharaan Anak)', 'status' => 'Berlaku'],
                ],
            ],
            'Perlindungan Konsumen' => [
                'explanation' => "Konsumen berhak menerima barang sesuai kondisi yang dijanjikan serta berhak menuntut pengembalian dana (refund) atau ganti rugi apabila barang rusak/cacat tersembunyi.",
                'citations'   => [
                    ['code' => 'UU No. 8 Tahun 1999 tentang Perlindungan Konsumen', 'article' => 'Pasal 4 & Pasal 19 (Hak Konsumen & Tanggung Jawab Pelaku Usaha)', 'status' => 'Berlaku'],
                ],
            ],
            'Keimigrasian' => [
                'explanation' => "Izin tinggal (ITAS/ITAP) dan penjaminan keluarga diatur oleh hukum keimigrasian Indonesia dan wajib diperpanjang sebelum masa berlaku habis.",
                'citations'   => [
                    ['code' => 'UU No. 6 Tahun 2011 tentang Keimigrasian', 'article' => 'Pasal 48–62 (Izin Tinggal & Penjaminan)', 'status' => 'Berlaku'],
                ],
            ],
            'Kekayaan Intelektual' => [
                'explanation' => "Perlindungan merek di Indonesia menganut sistem pendaftar pertama (first-to-file), sedangkan hak cipta timbul otomatis sejak karya diwujudkan.",
                'citations'   => [
                    ['code' => 'UU No. 20 Tahun 2016 (Merek) & UU No. 28 Tahun 2014 (Hak Cipta)', 'article' => 'Pasal 3 & Pasal 40', 'status' => 'Berlaku'],
                ],
            ],
            'Umum' => [
                'explanation' => "Terima kasih atas informasi yang disampaikan. Untuk memetakan situasi Anda ke dasar hukum Indonesia yang tepat, silakan lengkapi beberapa detail berikut.",
                'citations'   => [
                    ['code' => 'KUHPerdata / Peraturan Perundang-undangan Terkait', 'article' => 'Prinsip Umum Hukum Perdata & Acara', 'status' => 'Berlaku'],
                ],
            ],
        ];

        $followUpMap = [
            'dates'           => 'Kapan peristiwa ini terjadi atau kapan tanggal perjanjian/jatuh temponya?',
            'location'        => 'Di kota/wilayah mana kejadian atau domisili pihak terkait berada?',
            'parties'         => 'Siapa saja pihak lain yang terlibat (nama perusahaan, penjual, atau pemilik)?',
            'documents'       => 'Apakah Anda memiliki bukti tertulis seperti kontrak, invoice, atau bukti transfer (bisa dilampirkan lewat ikon klip kertas)?',
            'actions_taken'   => 'Apakah Anda sudah menghubungi pihak terkait atau mengirimkan teguran/somasi?',
            'desired_outcome' => 'Hasil akhir seperti apa yang Anda harapkan (misalnya pengembalian dana penuh atau pembayaran hak)?',
        ];

        $questions = [];
        foreach ($followUpMap as $key => $question) {
            if (!in_array($key, $collected, true)) {
                $questions[] = $question;
            }
            if (count($questions) >= 2) {
                break;
            }
        }

        $info   = $knowledgeBase[$category] ?? $knowledgeBase['Umum'];
        $apiKey = trim((string) env('GEMINI_API_KEY'));
        $model  = trim((string) env('GEMINI_MODEL', 'gemini-3.5-flash-lite'));
        $lastApiError = null;

        if ($apiKey !== '') {
            $systemInstruction = "Kamu adalah LawyerCare Assistant, asisten informasi hukum awal berbasis hukum Indonesia (BUKAN advokat berlisensi). "
                . "Kategori terdeteksi: {$category}. "
                . "Jawab dalam bahasa yang sama dengan pengguna (Bahasa Indonesia jika pengguna memakai Bahasa Indonesia, atau English jika pengguna memakai Bahasa Inggris). "
                . "Jelaskan langkah hukum praktis dan pasal yang relevan di Indonesia secara jelas dan ringkas, ingatkan bahwa ini merupakan informasi hukum awal (bukan nasihat hukum resmi), "
                . "dan ajukan 1–2 pertanyaan lanjutan yang relevan jika masih diperlukan: " . implode(' | ', $questions);

            $contents = [];
            $started  = false;
            foreach ($historyMessages as $m) {
                if (!$started && $m->sender !== 'user') {
                    continue;
                }
                $started = true;
                $contents[] = [
                    'role'  => $m->sender === 'user' ? 'user' : 'model',
                    'parts' => [['text' => (string) $m->content]],
                ];
            }

            if (empty($contents) && $latestText !== '') {
                $contents[] = [
                    'role'  => 'user',
                    'parts' => [['text' => $latestText]],
                ];
            }

            // Urutkan endpoint berdasarkan jenis key (AQ. -> Vertex AI Express dulu, AIza -> AI Studio dulu)
            $endpoints = str_starts_with($apiKey, 'AQ.')
                ? [
                    "https://aiplatform.googleapis.com/v1/publishers/google/models/{$model}:generateContent?key={$apiKey}",
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                ]
                : [
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                    "https://aiplatform.googleapis.com/v1/publishers/google/models/{$model}:generateContent?key={$apiKey}",
                ];

            $payload = [
                'systemInstruction' => [
                    'parts' => [['text' => $systemInstruction]],
                ],
                'contents' => $contents,
            ];

            foreach ($endpoints as $url) {
                try {
                    $res = Http::withoutVerifying()->timeout(25)->post($url, $payload);

                    if ($res->successful() && ($aiText = data_get($res->json(), 'candidates.0.content.parts.0.text'))) {
                        return [
                            'content'   => trim((string) $aiText),
                            'citations' => $info['citations'],
                        ];
                    }

                    $errMsg = data_get($res->json(), 'error.message') ?: ('HTTP ' . $res->status());
                    $lastApiError = $errMsg;
                    \Illuminate\Support\Facades\Log::warning('Gemini API failed', ['url' => $url, 'error' => $errMsg]);
                } catch (\Throwable $e) {
                    $lastApiError = $e->getMessage();
                    \Illuminate\Support\Facades\Log::warning('Gemini API exception: ' . $e->getMessage());
                }
            }
        }

        // Fallback jika API belum berhasil dipanggil
        $content = $info['explanation'];
        if (!empty($questions)) {
            $content .= "\n\nUntuk melengkapi Case Summary Anda:\n• " . implode("\n• ", $questions);
        }

        if (config('app.debug') && $lastApiError) {
            $content .= "\n\n[Info Debug API: {$lastApiError}]";
        }

        return [
            'content'   => $content,
            'citations' => $info['citations'],
        ];
    }
}