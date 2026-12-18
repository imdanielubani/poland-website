<x-layouts.auth title="Two-factor verification">
    <div x-data="{ recovery: false }">
        <p class="text-sm text-muted" x-show="!recovery">Enter the 6-digit code from your authenticator app.</p>
        <p class="text-sm text-muted" x-show="recovery" x-cloak>Enter one of your single-use recovery codes.</p>
        <form method="POST" action="{{ route('admin.two-factor.verify') }}" class="mt-6 space-y-5">
            @csrf
            <div x-show="!recovery">
                <label class="field-label" for="code">Authentication code</label>
                <input class="field font-mono tracking-[0.3em]" id="code" name="code" type="text" inputmode="numeric" pattern="[0-9 ]*" maxlength="7" autocomplete="one-time-code" autofocus x-bind:disabled="recovery">
            </div>
            <div x-show="recovery" x-cloak>
                <label class="field-label" for="recovery_code">Recovery code</label>
                <input class="field font-mono" id="recovery_code" name="recovery_code" type="text" maxlength="20" autocomplete="off" x-bind:disabled="!recovery">
            </div>
            <div class="flex items-center justify-between gap-4">
                <x-ui.button type="submit">Verify</x-ui.button>
                <button type="button" class="link-u-static text-sm" @click="recovery = !recovery" x-text="recovery ? 'Use an authentication code' : 'Use a recovery code'">Use a recovery code</button>
            </div>
        </form>
    </div>
</x-layouts.auth>
