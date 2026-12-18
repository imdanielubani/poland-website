{{--
    Site footer. Contains only verified legal identifiers — never an address,
    location, telephone number or e-mail address.
--}}
@php($c = config('company'))
<footer class="site-footer panel panel-ink mb-[var(--panel-inset)] mt-[var(--panel-inset)]" aria-labelledby="footer-heading">
    <h2 id="footer-heading" class="sr-only">Site footer</h2>
        <div class="ambient" data-ambient aria-hidden="true"></div>

    <div class="container-site pt-16 md:pt-24">
        {{-- Call to action --}}
        <div class="grid gap-10 border-b border-white/10 pb-14 md:pb-20 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-8">
                <x-ui.eyebrow class="text-lime" data-reveal="fade">Start a conversation</x-ui.eyebrow>
                <p class="h2 mt-6 max-w-3xl" data-reveal="split">Business enquiries are reviewed by the RAVHOLD management office.</p>
            </div>
            <div class="flex lg:col-span-4 lg:justify-end" data-reveal="fade">
                <x-ui.button :href="route('contact')" variant="lime">Make an enquiry</x-ui.button>
            </div>
        </div>

        {{-- Link columns --}}
        <div class="grid gap-12 py-14 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <a href="{{ route('home') }}" aria-label="RAVHOLD — home" class="inline-block text-stone-light [--logo-mark:var(--color-lime)]">
                    <x-brand.logo class="h-9 w-auto" />
                </a>
                <p class="mt-6 max-w-xs text-muted-on-dark">A Polish limited liability company with a diversified portfolio of registered business activities.</p>
            </div>

            <nav class="lg:col-span-3" aria-labelledby="footer-activities">
                <p id="footer-activities" class="eyebrow mb-5 text-muted-on-dark">Business activities</p>
                <ul class="space-y-2.5">
                    @foreach ($navActivities as $a)
                        <li><a href="{{ $a['url'] }}" class="link-u text-[0.9375rem] text-stone-light/90 hover:text-lime">{{ $a['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>

            @foreach ($navFooter as $heading => $links)
                <nav @class(['lg:col-span-3' => $loop->first, 'lg:col-span-2' => ! $loop->first]) aria-labelledby="footer-{{ \Illuminate\Support\Str::slug($heading) }}">
                    <p id="footer-{{ \Illuminate\Support\Str::slug($heading) }}" class="eyebrow mb-5 text-muted-on-dark">{{ $heading }}</p>
                    <ul class="space-y-2.5">
                        @foreach ($links as $link)
                            <li><a href="{{ route($link['route'], $link['params'] ?? []) }}" class="link-u text-[0.9375rem] text-stone-light/90 hover:text-lime">{{ $link['label'] }}</a></li>
                        @endforeach
                        @if ($heading === 'Legal')
                            <li><button type="button" class="link-u text-left text-[0.9375rem] text-stone-light/90 hover:text-lime" x-data @click="$dispatch('consent:open')">Cookie preferences</button></li>
                        @endif
                    </ul>
                </nav>
            @endforeach
        </div>

        {{-- Registry strip --}}
        <dl class="grid grid-cols-2 gap-x-6 gap-y-5 border-y border-white/10 py-7 font-mono text-[0.6875rem] uppercase tracking-[0.1em] md:grid-cols-4">
            <div><dt class="text-muted-on-dark">KRS</dt><dd class="mt-1.5 text-stone-light">{{ $c['identifiers']['krs'] }}</dd></div>
            <div><dt class="text-muted-on-dark">NIP</dt><dd class="mt-1.5 text-stone-light">{{ $c['identifiers']['nip'] }}</dd></div>
            <div><dt class="text-muted-on-dark">REGON</dt><dd class="mt-1.5 text-stone-light">{{ $c['identifiers']['regon'] }}</dd></div>
            <div><dt class="text-muted-on-dark">Share capital</dt><dd class="mt-1.5 text-stone-light">{{ $c['share_capital']['display'] }}</dd></div>
        </dl>
    </div>

    {{-- Oversized wordmark --}}
    <div class="site-footer__wordmark" aria-hidden="true" data-reveal="wordmark">
        <span>RAVHOLD</span>
    </div>

    <div class="container-site flex flex-col gap-4 pb-8 pt-2 text-sm text-muted-on-dark sm:flex-row sm:items-center sm:justify-between">
        <p>&copy; {{ now()->year }} {{ $c['legal_name'] }}</p>
        <a href="#main" class="group inline-flex items-center gap-2 hover:text-lime" data-scroll-top>
            Back to top
            <x-ui.icon name="arrow" class="size-4 -rotate-90 transition-transform duration-300 group-hover:-translate-y-0.5" />
        </a>
    </div>
</footer>
