<x-layouts.admin title="Account security">
    <div class="grid gap-6 xl:grid-cols-2">
        {{-- Password --}}
        <section class="admin-card" aria-labelledby="pw-title">
            <h2 id="pw-title" class="text-xl tracking-tight">Password</h2>
            <form method="POST" action="{{ route('admin.account.password') }}" class="mt-6 space-y-4">
                @csrf @method('PUT')
                <div><label class="field-label" for="current_password">Current password</label><input class="field" id="current_password" name="current_password" type="password" required autocomplete="current-password"></div>
                <div><label class="field-label" for="password">New password</label><input class="field" id="password" name="password" type="password" required autocomplete="new-password"><p class="mt-2 text-xs text-muted">At least {{ config('admin.password_min') }} characters, with upper- and lower-case letters, numbers and symbols.</p></div>
                <div><label class="field-label" for="password_confirmation">Confirm new password</label><input class="field" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"></div>
                <x-ui.button type="submit">Update password</x-ui.button>
            </form>
        </section>

        {{-- Two-factor --}}
        <section class="admin-card" aria-labelledby="tfa-title">
            <div class="flex items-center justify-between gap-4">
                <h2 id="tfa-title" class="text-xl tracking-tight">Two-factor authentication</h2>
                @if ($user->hasTwoFactorEnabled())<span class="badge badge-moss">On</span>@else<span class="badge badge-sand">Off</span>@endif
            </div>

            @if ($recoveryCodes)
                <div class="mt-6 rounded-xl bg-lime-pale p-5">
                    <p class="font-medium">Recovery codes — shown once</p>
                    <p class="mt-1 text-sm text-muted">Store these somewhere safe. Each code can be used once if you lose access to your authenticator.</p>
                    <ul class="mt-4 grid grid-cols-2 gap-2 font-mono text-sm">@foreach ($recoveryCodes as $code)<li>{{ $code }}</li>@endforeach</ul>
                </div>
            @endif

            @if ($user->hasTwoFactorEnabled())
                <p class="mt-4 text-muted">Signing in requires a code from your authenticator app. {{ count($user->two_factor_recovery_codes ?? []) }} recovery codes remain.</p>
                <form method="POST" action="{{ route('admin.account.two-factor.disable') }}" class="mt-6 flex flex-wrap items-end gap-3" x-on:submit="confirmSubmit($event, 'Turn off two-factor authentication?')">
                    @csrf @method('DELETE')
                    <div class="grow"><label class="field-label" for="tfa_password">Current password</label><input class="field" id="tfa_password" name="current_password" type="password" required autocomplete="current-password"></div>
                    <x-ui.button type="submit" variant="outline">Turn off</x-ui.button>
                </form>
            @elseif ($pendingSecret)
                <p class="mt-4 text-muted">Scan this QR code with an authenticator app, or enter the key manually, then confirm with the 6-digit code.</p>
                <div class="mt-5 flex flex-wrap items-center gap-6">
                    <div class="rounded-xl bg-white p-3" aria-hidden="true">{!! $qr !!}</div>
                    <p class="break-all font-mono text-sm">{{ trim(chunk_split($pendingSecret, 4, ' ')) }}</p>
                </div>
                <form method="POST" action="{{ route('admin.account.two-factor.confirm') }}" class="mt-6 flex flex-wrap items-end gap-3">
                    @csrf
                    <div class="grow"><label class="field-label" for="code">Code from the app</label><input class="field font-mono" id="code" name="code" inputmode="numeric" autocomplete="one-time-code" required maxlength="7"></div>
                    <x-ui.button type="submit">Confirm</x-ui.button>
                </form>
            @else
                <p class="mt-4 text-muted">Add a second step to sign-in using an authenticator app. Strongly recommended for every administrator.</p>
                <form method="POST" action="{{ route('admin.account.two-factor.start') }}" class="mt-6">@csrf<x-ui.button type="submit">Set up</x-ui.button></form>
            @endif
        </section>

        {{-- Sessions --}}
        <section class="admin-card xl:col-span-2" aria-labelledby="sess-title">
            <h2 id="sess-title" class="text-xl tracking-tight">Active sessions</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="admin-table">
                    <thead><tr><th scope="col">Device</th><th scope="col">IP address</th><th scope="col">Last active</th></tr></thead>
                    <tbody>
                        @forelse ($sessions as $s)
                            <tr>
                                <td>{{ Str::limit((string) $s->user_agent, 80) }} @if ($s->id === $currentSession)<span class="badge badge-lime ml-2">This device</span>@endif</td>
                                <td class="font-mono text-sm">{{ $s->ip_address }}</td>
                                <td>{{ \Illuminate\Support\Carbon::createFromTimestamp($s->last_activity)->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted">Session details are available when the database session driver is used.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <form method="POST" action="{{ route('admin.account.sessions.destroy') }}" class="mt-6 flex flex-wrap items-end gap-3">
                @csrf @method('DELETE')
                <div><label class="field-label" for="sess_password">Current password</label><input class="field" id="sess_password" name="current_password" type="password" required autocomplete="current-password"></div>
                <x-ui.button type="submit" variant="outline">Sign out other sessions</x-ui.button>
            </form>
        </section>
    </div>
</x-layouts.admin>
