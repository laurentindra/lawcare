@extends('layouts.admin')

@section('title', 'Platform Settings — Admin Console')
@section('breadcrumb', 'Platform Settings')

@section('content')
@php
    $tab = $tab ?? request('tab', 'profile');
@endphp

<div>
    <!-- Page Header -->
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="t-page">Profile &amp; Settings</h1>
            <p class="mt-1 max-w-2xl text-sm text-mute">Manage your account, security, privacy and notifications.</p>
        </div>
    </div>

    <!-- Main Card -->
    <div class="rounded-2xl border border-line bg-white shadow-card">
        <!-- Tabs: Profile, Security, Notifications -->
        <div role="tablist" class="scroll-thin flex gap-1 overflow-x-auto border-b border-line px-3">
            <a href="{{ route('admin.settings', ['tab' => 'profile']) }}"
               role="tab"
               aria-selected="{{ $tab === 'profile' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'profile' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Profile
                @if ($tab === 'profile')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>

            <a href="{{ route('admin.settings', ['tab' => 'security']) }}"
               role="tab"
               aria-selected="{{ $tab === 'security' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'security' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Security
                @if ($tab === 'security')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>

            <a href="{{ route('admin.settings', ['tab' => 'notifications']) }}"
               role="tab"
               aria-selected="{{ $tab === 'notifications' ? 'true' : 'false' }}"
               class="relative whitespace-nowrap px-4 py-2.5 text-sm font-semibold transition {{ $tab === 'notifications' ? 'text-navy-900' : 'text-mute hover:text-navy-800' }}">
                Notifications
                @if ($tab === 'notifications')
                    <span class="absolute inset-x-3 -bottom-px h-0.5 rounded-full bg-gold-500"></span>
                @endif
            </a>
        </div>

        <div class="p-6">
            @if ($tab === 'profile')
                <!-- Tab 1: Profile -->
                <form action="{{ route('admin.settings.profile') }}" method="POST" enctype="multipart/form-data" class="max-w-2xl space-y-6">
                    @csrf
                    @method('PATCH')

                    <!-- Avatar & Change Photo -->
                    <div class="flex items-center gap-4">
                        <div id="settings-avatar-wrap" class="shrink-0">
                            @if (!empty($profile['avatar_url']))
                                <img id="settings-avatar-img"
                                     src="{{ $profile['avatar_url'] }}"
                                     alt="{{ $profile['name'] }}"
                                     style="width: 72px; height: 72px; object-fit: cover;"
                                     class="rounded-full border border-line">
                            @else
                                <span id="settings-avatar-initials"
                                      class="grid shrink-0 place-items-center rounded-full bg-navy-800 font-bold text-white"
                                      style="width: 72px; height: 72px; font-size: 25.92px;">
                                    {{ $initials }}
                                </span>
                            @endif
                        </div>

                        <div>
                            <input type="file"
                                   id="settings-photo-input"
                                   name="photo"
                                   accept="image/png,image/jpeg"
                                   class="hidden"
                                   onchange="previewAdminAvatar(this)">
                            <button type="button"
                                    onclick="document.getElementById('settings-photo-input').click()"
                                    class="inline-flex h-8 shrink-0 items-center justify-center gap-1.5 whitespace-nowrap rounded-xl border border-line bg-white px-3 text-[13px] font-semibold text-navy-900 transition hover:border-navy-300 hover:bg-navy-50">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M13.997 4a2 2 0 0 1 1.76 1.05l.486.9A2 2 0 0 0 18.003 7H20a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h1.997a2 2 0 0 0 1.759-1.048l.489-.904A2 2 0 0 1 10.004 4z"></path>
                                    <circle cx="12" cy="13" r="3"></circle>
                                </svg>
                                Change photo
                            </button>
                            <p class="mt-1 text-xs text-mute">JPG or PNG, up to 5 MB.</p>
                        </div>
                    </div>

                    <!-- Personal information -->
                    <section>
                        <h3 class="mb-3 font-bold text-navy-900">Personal information</h3>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block">
                                    <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Full name</span>
                                    <input type="text"
                                           name="name"
                                           required
                                           placeholder="Enter full name"
                                           value="{{ old('name', $profile['name']) }}"
                                           class="h-11 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100">
                                </label>
                            </div>

                            <label class="block">
                                <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Language</span>
                                <select name="language"
                                        class="h-11 w-full appearance-none rounded-xl border border-line bg-white bg-[url(&quot;data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2716%27 height=%2716%27 fill=%27none%27 stroke=%27%235d6678%27 stroke-width=%272%27%3E%3Cpath d=%27m4 6 4 4 4-4%27/%3E%3C/svg%3E&quot;)] bg-[length:16px] bg-[right_12px_center] bg-no-repeat px-3.5 pr-9 text-sm text-ink transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100">
                                    <option value="English" {{ old('language', $profile['language']) === 'English' ? 'selected' : '' }}>English</option>
                                    <option value="Bahasa Indonesia" {{ old('language', $profile['language']) === 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                                </select>
                            </label>
                        </div>
                    </section>

                    <!-- Contact information -->
                    <section>
                        <h3 class="mb-3 font-bold text-navy-900">Contact information</h3>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block">
                                    <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Email</span>
                                    <input type="email"
                                           name="email"
                                           required
                                           placeholder="admin@lawyercare.id"
                                           value="{{ old('email', $profile['email']) }}"
                                           class="h-11 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100">
                                </label>
                            </div>

                            <label class="block">
                                <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Phone</span>
                                <input type="text"
                                       name="phone"
                                       placeholder="e.g. 0812 3456 7890"
                                       value="{{ old('phone', $profile['phone']) }}"
                                       class="h-11 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100">
                            </label>
                        </div>
                    </section>

                    <!-- Address -->
                    <section>
                        <h3 class="mb-3 font-bold text-navy-900">Address</h3>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="block sm:col-span-2">
                                <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Street address</span>
                                <input type="text"
                                       name="address"
                                       placeholder="Enter street address"
                                       value="{{ old('address', $profile['address']) }}"
                                       class="h-11 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100">
                            </label>

                            <label class="block">
                                <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">City</span>
                                <input type="text"
                                       name="city"
                                       placeholder="Enter city"
                                       value="{{ old('city', $profile['city']) }}"
                                       class="h-11 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100">
                            </label>

                            <label class="block">
                                <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Province</span>
                                <input type="text"
                                       name="province"
                                       placeholder="Enter province"
                                       value="{{ old('province', $profile['province']) }}"
                                       class="h-11 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100">
                            </label>

                            <label class="block">
                                <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Postal code</span>
                                <input type="text"
                                       name="postal_code"
                                       placeholder="Enter postal code"
                                       value="{{ old('postal_code', $profile['postal_code']) }}"
                                       class="h-11 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink placeholder:text-slate-400 transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100">
                            </label>
                        </div>
                    </section>

                    <button type="submit"
                            class="inline-flex h-10 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700">
                        Save changes
                    </button>
                </form>

            @elseif ($tab === 'security')
                <!-- Tab 2: Security -->
                @php
                    $twoFactorOn  = !empty($security['two_factor_enabled']);
                    $loginAlertOn = !empty($security['login_alerts']);
                @endphp

                <div class="max-w-2xl">
                    <!-- Change Password -->
                    <form action="{{ route('admin.settings.security') }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <h3 class="font-bold text-navy-900">Change password</h3>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="block sm:col-span-2">
                                <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Current password</span>
                                <input type="password"
                                       name="current_password"
                                       required
                                       autocomplete="current-password"
                                       class="h-11 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100">
                            </label>

                            <label class="block">
                                <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">New password</span>
                                <input type="password"
                                       name="password"
                                       required
                                       autocomplete="new-password"
                                       placeholder="Minimum 8 characters"
                                       class="h-11 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100">
                            </label>

                            <label class="block">
                                <span class="mb-1.5 block text-[13px] font-semibold text-navy-900">Confirm new password</span>
                                <input type="password"
                                       name="password_confirmation"
                                       required
                                       autocomplete="new-password"
                                       class="h-11 w-full rounded-xl border border-line bg-white px-3.5 text-sm text-ink transition focus:border-navy-400 focus:outline-none focus:ring-4 focus:ring-azure-100">
                            </label>
                        </div>

                        <div style="padding-top: 0.25rem;">
                            <button type="submit"
                                    class="inline-flex h-10 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-navy-900 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-700">
                                Update password
                            </button>
                        </div>
                    </form>

                    <hr style="margin: 1.75rem 0; border: 0; border-top: 1px solid #e5e7eb;">

                    <!-- Two-factor authentication & Account security notifications -->
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 0.5rem 1rem;">
                            <div>
                                <h3 class="text-sm font-bold text-navy-900">Two-factor authentication</h3>
                                <p class="mt-0.5 text-xs text-mute">Add a one-time code when signing in. Supported with authenticator apps.</p>
                            </div>

                            <form action="{{ route('admin.settings.security') }}" method="POST" class="shrink-0">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="toggle_field" value="two_factor_enabled">
                                <button type="submit"
                                        role="switch"
                                        aria-checked="{{ $twoFactorOn ? 'true' : 'false' }}"
                                        aria-label="Two-factor authentication"
                                        style="position: relative; width: 44px; height: 24px; border-radius: 9999px; background-color: {{ $twoFactorOn ? '#0f172a' : '#cbd5e1' }}; border: none; cursor: pointer; flex-shrink: 0;">
                                    <span style="position: absolute; top: 2px; left: {{ $twoFactorOn ? '22px' : '2px' }}; width: 20px; height: 20px; border-radius: 9999px; background-color: #ffffff; transition: left 0.15s ease;"></span>
                                </button>
                            </form>
                        </div>

                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; background-color: #f8f6f4; padding: 1rem;"
                             class="rounded-xl">
                            <div>
                                <h4 class="text-sm font-bold text-navy-900">Account security notifications</h4>
                                <p class="mt-0.5 text-xs text-mute">Email me about new sign-ins and password changes.</p>
                            </div>

                            <form action="{{ route('admin.settings.security') }}" method="POST" class="shrink-0">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="toggle_field" value="login_alerts">
                                <button type="submit"
                                        role="switch"
                                        aria-checked="{{ $loginAlertOn ? 'true' : 'false' }}"
                                        aria-label="Account security notifications"
                                        style="position: relative; width: 44px; height: 24px; border-radius: 9999px; background-color: {{ $loginAlertOn ? '#0f172a' : '#cbd5e1' }}; border: none; cursor: pointer; flex-shrink: 0;">
                                    <span style="position: absolute; top: 2px; left: {{ $loginAlertOn ? '22px' : '2px' }}; width: 20px; height: 20px; border-radius: 9999px; background-color: #ffffff; transition: left 0.15s ease;"></span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <hr style="margin: 1.75rem 0; border: 0; border-top: 1px solid #e5e7eb;">

                    <!-- Active sessions -->
                    <section>
                        <h3 style="margin-bottom: 0.875rem;" class="font-bold text-navy-900">Active sessions</h3>

                        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                            @foreach ($activeSessions as $session)
                                <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;"
                                     class="rounded-xl border border-line bg-white p-4">
                                    <div style="display: flex; align-items: center; gap: 0.875rem;">
                                        <span class="text-navy-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M18 8V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h8"></path>
                                                <path d="M10 19v-3.96 3.15"></path>
                                                <path d="M7 19h5"></path>
                                                <rect width="6" height="10" x="16" y="12" rx="2"></rect>
                                            </svg>
                                        </span>

                                        <div>
                                            <p class="text-sm font-bold text-navy-900">{{ $session['device'] }}</p>
                                            <p class="mt-0.5 text-xs text-mute">{{ $session['location'] }} · {{ $session['last_seen'] }}</p>
                                        </div>
                                    </div>

                                    @if (!empty($session['is_current']))
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                            This device
                                        </span>
                                    @else
                                        <form action="{{ route('admin.settings.sessions.destroy', $session['id']) }}" method="POST" class="shrink-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="h-8 rounded-xl border border-line bg-white px-3.5 text-xs font-semibold text-navy-900 transition hover:bg-navy-50">
                                                Sign out
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <hr style="margin: 1.75rem 0; border: 0; border-top: 1px solid #e5e7eb;">

                    <!-- Login history -->
                    <section>
                        <h3 style="margin-bottom: 0.875rem;" class="flex items-center gap-2 font-bold text-navy-900">
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-navy-700" aria-hidden="true">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                                <path d="M3 3v5h5"></path>
                                <path d="M12 7v5l4 2"></path>
                            </svg>
                            Login history
                        </h3>

                        @if (!empty($loginHistory))
                            <div class="overflow-hidden rounded-xl border border-line bg-white divide-y divide-line">
                                @foreach ($loginHistory as $item)
                                    @php
                                        $isSuccess = strtolower($item['status']) === 'successful';
                                    @endphp
                                    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;"
                                         class="px-4 py-3 text-xs sm:text-sm">
                                        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 1rem;">
                                            <span style="min-width: 145px;" class="whitespace-nowrap text-xs text-mute">{{ $item['timestamp'] }}</span>
                                            <span class="font-medium text-navy-900">{{ $item['device'] }} · {{ $item['location'] }}</span>
                                        </div>

                                        @if ($isSuccess)
                                            <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-semibold text-green-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                                Successful
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                                Failed
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-xl border border-dashed border-line bg-paper px-4 py-8 text-center text-xs text-mute">
                                No login history recorded yet.
                            </div>
                        @endif
                    </section>
                </div>

            @else
                <!-- Tab 3: Notifications (Sesuai Prototype) -->
                @php
                    $notifRows = [
                        [
                            'key'   => 'email_notifications',
                            'title' => 'Email notifications',
                            'desc'  => 'Case updates, receipts and security alerts',
                        ],
                        [
                            'key'   => 'in_app_notifications',
                            'title' => 'In-app notifications',
                            'desc'  => 'Show updates in the Notification Center',
                        ],
                        [
                            'key'   => 'appointment_reminders',
                            'title' => 'Appointment reminders',
                            'desc'  => '24 hours and 2 hours before each appointment',
                        ],
                        [
                            'key'   => 'consultation_notifications',
                            'title' => 'Consultation notifications',
                            'desc'  => 'Requests, new messages and published summaries',
                        ],
                        [
                            'key'   => 'marketing_communications',
                            'title' => 'Marketing communications',
                            'desc'  => 'Tips, news and product updates. Off by default.',
                        ],
                    ];
                @endphp

                <div class="max-w-2xl divide-y divide-line">
                    @foreach ($notifRows as $row)
                        @php
                            $isOn = !empty($notifications[$row['key']]);
                        @endphp
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 1.5rem; padding: 1rem 0;"
                             class="first:pt-1 last:pb-1">
                            <div>
                                <p class="text-sm font-bold text-navy-900">{{ $row['title'] }}</p>
                                <p class="mt-0.5 text-xs text-mute">{{ $row['desc'] }}</p>
                            </div>

                            <form action="{{ route('admin.settings.notifications') }}" method="POST" class="shrink-0">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="toggle_field" value="{{ $row['key'] }}">
                                <button type="submit"
                                        role="switch"
                                        aria-checked="{{ $isOn ? 'true' : 'false' }}"
                                        aria-label="{{ $row['title'] }}"
                                        style="position: relative; width: 44px; height: 24px; border-radius: 9999px; background-color: {{ $isOn ? '#0f172a' : '#cbd5e1' }}; border: none; cursor: pointer; flex-shrink: 0;">
                                    <span style="position: absolute; top: 2px; left: {{ $isOn ? '22px' : '2px' }}; width: 20px; height: 20px; border-radius: 9999px; background-color: #ffffff; transition: left 0.15s ease;"></span>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewAdminAvatar(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = function (e) {
        const wrap = document.getElementById('settings-avatar-wrap');
        if (!wrap) return;
        wrap.innerHTML = `<img src="${e.target.result}" alt="Preview" style="width: 72px; height: 72px; object-fit: cover;" class="rounded-full border border-line">`;
    };
    reader.readAsDataURL(input.files[0]);
}
</script>
@endpush