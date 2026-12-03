@extends('layouts.client')

@section('title', 'Legal Check')
@section('breadcrumb', 'Legal Check')

@section('content')
<div class="pb-16">
    <div class="mb-5">
        <h1 class="t-page">Legal Risk Check</h1>
        <p class="text-sm text-mute mt-1">Evaluasi cepat tingkat risiko masalah hukum dan dapatkan rekomendasi langkah awal.</p>
    </div>

    <div class="grid gap-5 lg:grid-cols-[1fr_380px]">
        <div class="rounded-2xl border border-line bg-white p-6 shadow-card">
            <h2 class="font-bold text-navy-900 text-base mb-1">Assess Your Legal Situation</h2>
            <p class="text-xs text-mute mb-5">Jawab 5 pertanyaan singkat berikut untuk melihat skor urgensi hukum.</p>

            <form method="POST" action="{{ route('legal-check.store') }}" class="space-y-4 text-sm">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-mute mb-1">Bidang Hukum *</label>
                        <select name="area" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                            <option value="employment">Employment / Ketenagakerjaan</option>
                            <option value="property">Property & Tenancy</option>
                            <option value="business">Business & Contracts</option>
                            <option value="family">Family & Inheritance</option>
                            <option value="consumer">Consumer Protection</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-mute mb-1">Judul Singkat Masalah *</label>
                        <input type="text" name="title" required class="h-10 w-full rounded-xl border border-line px-3.5 text-sm" placeholder="Contoh: Gaji terlambat 2 bulan">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-mute mb-1">1. Ada kontrak / perjanjian tertulis?</label>
                        <select name="has_written_contract" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                            <option value="yes">Ya, ada tertulis</option>
                            <option value="no">Tidak ada / hanya lisan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-mute mb-1">2. Bukti pendukung lengkap?</label>
                        <select name="has_evidence" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                            <option value="yes">Lengkap (chat, transfer, surat)</option>
                            <option value="partial">Sebagian saja</option>
                            <option value="no">Belum ada bukti kuat</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-mute mb-1">3. Estimasi dampak finansial?</label>
                        <select name="financial_impact" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                            <option value="low">Rendah (&lt; Rp 5 juta)</option>
                            <option value="medium">Menengah (Rp 5 – 50 juta)</option>
                            <option value="high">Tinggi (&gt; Rp 50 juta)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-mute mb-1">4. Ada tenggat / somasi mendesak?</label>
                        <select name="deadline_urgent" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                            <option value="no">Belum ada tenggat mendesak</option>
                            <option value="yes">Ya, kurang dari 14 hari</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">5. Pihak lawan sudah memakai kuasa hukum?</label>
                    <select name="other_party_lawyer" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                        <option value="no">Belum / Tidak tahu</option>
                        <option value="yes">Ya, sudah ada advokat/somasi</option>
                    </select>
                </div>

                <button class="h-10 rounded-xl bg-navy-900 px-6 text-sm font-semibold text-white hover:bg-navy-700">Analyze Legal Risk</button>
            </form>

            @if($guestResult)
                <div class="mt-6 rounded-2xl border-2 p-5 {{ $guestResult['risk_level'] === 'high' ? 'border-red-300 bg-red-50/60' : ($guestResult['risk_level'] === 'medium' ? 'border-amber-300 bg-amber-50/60' : 'border-green-300 bg-green-50/60') }}">
                    <p class="text-xs font-bold uppercase text-mute">Hasil Analisis — {{ $guestResult['title'] }}</p>
                    <h3 class="mt-1 text-xl font-bold text-navy-900">Risk Score: {{ $guestResult['score'] }}/100 ({{ strtoupper($guestResult['risk_level']) }})</h3>
                    <p class="mt-2 text-sm text-ink leading-relaxed">{{ $guestResult['recommendation'] }}</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="{{ url('/login') }}" class="inline-flex h-9 items-center rounded-xl bg-navy-900 px-4 text-xs font-semibold text-white">Sign In to Save & Open Case</a>
                        <a href="{{ route('legal-library') }}" class="inline-flex h-9 items-center rounded-xl border border-line bg-white px-4 text-xs font-semibold text-navy-900">Browse Legal Library</a>
                    </div>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-line bg-white p-5 shadow-card h-fit">
            <h2 class="font-bold text-navy-900 mb-4">Assessment History</h2>
            @auth
                @forelse($history as $item)
                    <div class="rounded-xl bg-paper p-3.5 mb-3 last:mb-0">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase {{ $item->risk_level === 'high' ? 'text-red-600' : ($item->risk_level === 'medium' ? 'text-amber-600' : 'text-green-700') }}">
                                {{ $item->risk_level }} ({{ $item->score }}/100)
                            </span>
                            <form method="POST" action="{{ route('client.legal-check.destroy', $item) }}">
                                @csrf @method('DELETE')
                                <button class="text-[11px] text-mute hover:text-red-600">Delete</button>
                            </form>
                        </div>
                        <p class="font-bold text-sm text-navy-900 mt-1">{{ $item->title }}</p>
                        <p class="text-xs text-ink mt-1 leading-relaxed">{{ $item->recommendation }}</p>
                    </div>
                @empty
                    <p class="text-xs text-mute">Belum ada riwayat pengecekan.</p>
                @endforelse
            @else
                <p class="text-xs text-mute leading-relaxed">Kamu sedang memakai Legal Check tanpa login. Hasil langsung tampil di layar. Masuk ke akun jika ingin menyimpan riwayat analisis dan membuka kasus baru.</p>
                <a href="{{ url('/login') }}" class="mt-4 inline-flex h-9 items-center rounded-xl bg-navy-900 px-4 text-xs font-semibold text-white">Sign In / Register</a>
            @endauth
        </div>
    </div>
</div>
@endsection