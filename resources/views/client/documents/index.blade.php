@extends('layouts.client')

@section('title', 'Documents')
@section('breadcrumb', 'Documents')

@section('content')
<div class="pb-16">
    <div class="mb-5">
        <h1 class="t-page">Documents Vault</h1>
        <p class="text-sm text-mute mt-1">Simpan kontrak, bukti pendukung, dan berkas perkara hukum kamu secara terpusat.</p>
    </div>

    <div class="grid gap-5 lg:grid-cols-[1fr_380px]">
        <div class="space-y-4">
            <div class="flex flex-wrap gap-2">
                @foreach(['all'=>'All','contract'=>'Contract','evidence'=>'Evidence','identity'=>'Identity','court_filing'=>'Court Filing','correspondence'=>'Correspondence','other'=>'Other'] as $k => $lbl)
                    <a href="{{ route('client.documents', ['category' => $k]) }}"
                       class="rounded-full border px-3.5 py-1.5 text-xs font-semibold {{ request('category', 'all') === $k ? 'border-navy-900 bg-navy-900 text-white' : 'border-line bg-white text-navy-900 hover:bg-navy-50' }}">
                        {{ $lbl }}
                    </a>
                @endforeach
            </div>

            <div class="rounded-2xl border border-line bg-white divide-y divide-line shadow-card">
                @forelse($documents as $doc)
                    <div class="p-4 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <span class="rounded bg-paper px-2 py-0.5 text-[10px] font-bold uppercase text-navy-900">{{ str_replace('_', ' ', $doc->category) }}</span>
                            <h3 class="font-bold text-navy-900 mt-1">{{ $doc->title }}</h3>
                            <p class="text-xs text-mute">{{ $doc->file_name }} ({{ $doc->formatted_size }}) @if($doc->legalCase)· {{ $doc->legalCase->title }}@endif</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('client.documents.download', $doc) }}" class="inline-flex h-9 items-center rounded-xl bg-navy-900 px-3.5 text-xs font-semibold text-white hover:bg-navy-700">Download</a>
                            <form method="POST" action="{{ route('client.documents.destroy', $doc) }}" onsubmit="return confirm('Hapus dokumen ini?')">
                                @csrf @method('DELETE')
                                <button class="h-9 rounded-xl border border-red-200 px-3 text-xs font-semibold text-red-600 hover:bg-red-50">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="p-10 text-center text-sm text-mute">Belum ada dokumen di Vault.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-line bg-white p-5 shadow-card h-fit">
            <h2 class="font-bold text-navy-900 mb-4">+ Upload Document</h2>
            <form method="POST" action="{{ route('client.documents.store') }}" enctype="multipart/form-data" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Judul Dokumen *</label>
                    <input type="text" name="title" required class="h-10 w-full rounded-xl border border-line px-3.5 text-sm" placeholder="Perjanjian Kerja 2026">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Kategori *</label>
                    <select name="category" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                        <option value="contract">Contract</option>
                        <option value="evidence">Evidence</option>
                        <option value="identity">Identity</option>
                        <option value="court_filing">Court Filing</option>
                        <option value="correspondence">Correspondence</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Tautkan ke Kasus</label>
                    <select name="legal_case_id" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                        <option value="">-- Umum --</option>
                        @foreach($cases as $c)<option value="{{ $c->id }}">{{ $c->title }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">File (PDF/DOC/JPG/PNG, maks 10MB) *</label>
                    <input type="file" name="file" required class="w-full rounded-xl border border-line p-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Catatan</label>
                    <textarea name="notes" rows="2" class="w-full rounded-xl border border-line p-3 text-sm"></textarea>
                </div>
                <button class="h-10 w-full rounded-xl bg-navy-900 font-semibold text-white hover:bg-navy-700">Upload Document</button>
            </form>
        </div>
    </div>
</div>
@endsection