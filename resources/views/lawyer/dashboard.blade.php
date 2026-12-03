@extends('layouts.app')
@section('title', 'Lawyer Workspace — LawyerCare')
@section('content')
<section class="mx-auto max-w-[1200px] px-5 py-12">
    @php $profile = auth()->user()->lawyerProfile; @endphp
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="t-eyebrow text-gold-600">Lawyer Workspace</p>
            <h1 class="mt-2 text-3xl font-bold text-navy-900">{{ auth()->user()->name }}</h1>
        </div>
        @if($profile?->is_verified)
            <span class="rounded-full bg-green-50 px-3.5 py-1 text-xs font-bold text-green-700">Verified Lawyer</span>
        @else
            <span class="rounded-full bg-orange-50 px-3.5 py-1 text-xs font-bold text-orange-700">Pending Admin Verification</span>
        @endif
    </div>
    <p class="mt-3 text-sm text-mute">
        {{ $profile?->is_verified ? 'Your profile is live on LawyerCare.' : 'Your bar credentials are under review. Once approved by an Admin, your profile will appear on the homepage.' }}
    </p>
</section>
@endsection