@extends('layouts.client')

@section('title', 'Appointments')
@section('breadcrumb', 'Appointments')

@section('content')
<div class="pb-16">
    <div class="mb-5">
        <h1 class="t-page">Appointments</h1>
        <p class="text-sm text-mute mt-1">Jadwal sidang, mediasi, penandatanganan dokumen, dan pertemuan hukum.</p>
    </div>

    <div class="grid gap-5 lg:grid-cols-[1fr_380px]">
        <div class="space-y-3">
            @forelse($appointments as $appt)
                <div class="rounded-2xl border border-line bg-white p-5 shadow-card flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="text-[11px] font-bold uppercase text-mute">{{ str_replace('_', ' ', $appt->type) }}</span>
                        <h3 class="font-bold text-navy-900 mt-0.5">{{ $appt->title }}</h3>
                        <p class="text-xs text-ink mt-1">{{ $appt->scheduled_at->format('d M Y, H:i') }} · {{ $appt->with_whom ?: 'Personal' }}</p>
                        @if($appt->location_or_link)<p class="text-xs text-mute mt-0.5">{{ $appt->location_or_link }}</p>@endif
                    </div>
                    <div class="flex items-center gap-2">
                        <form method="POST" action="{{ route('client.appointments.update', $appt) }}">
                            @csrf @method('PUT')
                            <select name="status" onchange="this.form.submit()" class="h-9 rounded-xl border border-line px-3 text-xs font-semibold">
                                @foreach(['upcoming','completed','cancelled'] as $st)
                                    <option value="{{ $st }}" @selected($appt->status === $st)>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                        </form>
                        <form method="POST" action="{{ route('client.appointments.destroy', $appt) }}" onsubmit="return confirm('Hapus agenda ini?')">
                            @csrf @method('DELETE')
                            <button class="h-9 rounded-xl border border-red-200 px-3 text-xs font-semibold text-red-600 hover:bg-red-50">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-line bg-white p-10 text-center text-sm text-mute shadow-card">Belum ada agenda appointment.</div>
            @endforelse
        </div>

        <div class="rounded-2xl border border-line bg-white p-5 shadow-card h-fit">
            <h2 class="font-bold text-navy-900 mb-4">+ Add Appointment</h2>
            <form method="POST" action="{{ route('client.appointments.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Judul Agenda *</label>
                    <input type="text" name="title" required class="h-10 w-full rounded-xl border border-line px-3.5 text-sm" placeholder="Sidang Mediasi Pertama">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Jenis</label>
                    <select name="type" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                        <option value="consultation">Consultation</option>
                        <option value="court_hearing">Court Hearing</option>
                        <option value="mediation">Mediation</option>
                        <option value="document_signing">Document Signing</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Tautkan Kasus</label>
                    <select name="legal_case_id" class="h-10 w-full rounded-xl border border-line px-3 text-sm">
                        <option value="">-- Opsional --</option>
                        @foreach($cases as $c)<option value="{{ $c->id }}">{{ $c->title }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Bertemu Dengan</label>
                    <input type="text" name="with_whom" class="h-10 w-full rounded-xl border border-line px-3.5 text-sm" placeholder="Advokat / Mediator / Notaris">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Lokasi / Link</label>
                    <input type="text" name="location_or_link" class="h-10 w-full rounded-xl border border-line px-3.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mute mb-1">Tanggal & Jam *</label>
                    <input type="datetime-local" name="scheduled_at" required class="h-10 w-full rounded-xl border border-line px-3.5 text-sm">
                </div>
                <button class="h-10 w-full rounded-xl bg-navy-900 font-semibold text-white hover:bg-navy-700">Save Appointment</button>
            </form>
        </div>
    </div>
</div>
@endsection