{{-- Cookie notice and preferences panel (see resources/js/components/consent.js). --}}
<div x-data="cookieConsent" @keydown.escape.window="panelOpen = false">
    <section x-show="bannerOpen" x-cloak
             x-transition:enter="transition duration-500 ease-[var(--ease-brand)]" x-transition:enter-start="translate-y-6 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
             x-transition:leave="transition duration-200" x-transition:leave-end="opacity-0"
             class="fixed bottom-3 left-3 right-3 z-[60] max-w-md rounded-[var(--radius-card)] bg-ink p-6 text-stone-light shadow-2xl sm:left-auto sm:right-5 sm:bottom-5"
             aria-labelledby="consent-title" role="region">
        <p id="consent-title" class="eyebrow text-lime">Cookies</p>
        <p class="mt-3 text-[0.9375rem] text-stone-light/80">
            This website uses only strictly necessary cookies to keep it secure and working. We do not use analytics or marketing cookies.
            <a href="{{ route('legal.show', 'cookie-policy') }}" class="underline underline-offset-2 hover:text-lime">Cookie Policy</a>
        </p>
        <div class="mt-5 flex flex-wrap gap-2">
            <button type="button" class="rounded-full bg-lime px-5 py-2.5 text-sm font-medium text-ink transition-colors hover:bg-surface" @click="acceptNecessary()">Understood</button>
            <button type="button" class="rounded-full px-5 py-2.5 text-sm ring-1 ring-white/30 transition-colors hover:bg-white/10" @click="openPanel()">Preferences</button>
        </div>
    </section>

    <div x-show="panelOpen" x-cloak class="fixed inset-0 z-[70] grid place-items-end bg-ink/50 p-3 backdrop-blur-sm sm:place-items-center"
         x-transition.opacity @click.self="panelOpen = false">
        <section role="dialog" aria-modal="true" aria-labelledby="prefs-title" x-trap.inert.noscroll="panelOpen"
                 class="w-full max-w-lg rounded-[var(--radius-panel)] bg-stone-light p-7 shadow-2xl md:p-9"
                 x-show="panelOpen" x-transition:enter="transition duration-500 ease-[var(--ease-brand)]" x-transition:enter-start="translate-y-6 opacity-0" x-transition:enter-end="translate-y-0 opacity-100">
            <div class="flex items-start justify-between gap-6">
                <h2 id="prefs-title" class="text-2xl tracking-tight">Cookie preferences</h2>
                <button type="button" class="grid size-10 place-items-center rounded-full bg-surface hover:bg-lime" @click="panelOpen = false"><span class="sr-only">Close</span><x-ui.icon name="close" class="size-4" /></button>
            </div>
            <div class="mt-6 divide-y divide-stone-mid rounded-[var(--radius-card)] bg-surface">
                <div class="flex items-start justify-between gap-6 p-5">
                    <div>
                        <p class="font-medium">Strictly necessary</p>
                        <p class="mt-1 text-sm text-muted">Session, security token and your cookie choice. Required for the website to function.</p>
                    </div>
                    <span class="tag shrink-0 text-moss">Always on</span>
                </div>
                <label class="flex cursor-pointer items-start justify-between gap-6 p-5">
                    <span>
                        <span class="block font-medium">Analytics</span>
                        <span class="mt-1 block text-sm text-muted">Not currently used. If introduced, anonymised usage statistics would load only with your consent.</span>
                    </span>
                    <input type="checkbox" class="peer sr-only" x-model="analytics">
                    <span class="relative mt-1 h-6 w-11 shrink-0 rounded-full bg-stone-mid transition-colors peer-checked:bg-moss peer-focus-visible:shadow-[var(--focus-ring)] after:absolute after:left-0.5 after:top-0.5 after:size-5 after:rounded-full after:bg-surface after:transition-transform peer-checked:after:translate-x-5" aria-hidden="true"></span>
                </label>
            </div>
            <div class="mt-6 flex flex-wrap gap-2">
                <button type="button" class="rounded-full bg-ink px-5 py-3 text-sm text-stone-light hover:bg-moss hover:text-lime" @click="save(analytics)">Save preferences</button>
                <button type="button" class="rounded-full px-5 py-3 text-sm ring-1 ring-ink/20 hover:bg-surface" @click="acceptNecessary()">Necessary only</button>
            </div>
        </section>
    </div>
</div>
