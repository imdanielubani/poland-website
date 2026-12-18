{{--
    Site header.
    - Transparent over the hero; becomes a solid inset bar once the page scrolls (see resources/js/components/header.js).
    - Hides while scrolling down, reappears when scrolling up.
    - Desktop: inline navigation with a business-activities mega panel.
    - Mobile: full-screen menu with a clip-path wipe and staggered links.
--}}
<header
    x-data="siteHeader"
    class="site-header fixed inset-x-0 top-0 z-50"
    :class="{ 'is-scrolled': scrolled, 'is-hidden': hidden && !menuOpen && !megaOpen, 'menu-open': menuOpen, 'mega-open': megaOpen }"
    @keydown.escape.window="closeAll()"
>
    <div class="site-header__bar">
        <div class="container-site flex h-[var(--header-h)] items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="site-header__logo relative z-10 flex items-center" aria-label="RAVHOLD — home">
                <x-brand.logo class="h-8 w-auto md:h-9" />
            </a>

            <nav aria-label="Primary" class="hidden lg:block">
                <ul class="flex items-center gap-1">
                    @foreach ($navPrimary as $item)
                        @php $active = request()->routeIs(str_replace('.index', '', $item['route']).'*'); @endphp
                        <li class="relative">
                            @if (($item['mega'] ?? null) === 'activities')
                                <button type="button"
                                        class="nav-link"
                                        :aria-expanded="megaOpen.toString()"
                                        aria-controls="mega-activities"
                                        @click="megaOpen = !megaOpen"
                                        @if ($active) data-active @endif>
                                    {{ $item['label'] }}
                                    <x-ui.icon name="plus" class="size-3 transition-transform duration-300" ::class="megaOpen && 'rotate-45'" />
                                </button>
                            @else
                                <a href="{{ route($item['route']) }}" class="nav-link" @if ($active) aria-current="page" @endif>{{ $item['label'] }}</a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="flex items-center gap-3">
                <x-ui.button :href="route($navCta['route'])" variant="lime" class="!hidden sm:!inline-flex">{{ $navCta['label'] }}</x-ui.button>

                <button type="button"
                        class="menu-toggle lg:hidden"
                        :aria-expanded="menuOpen.toString()"
                        aria-controls="mobile-menu"
                        @click="toggleMenu()">
                    <span class="sr-only" x-text="menuOpen ? 'Close menu' : 'Open menu'">Open menu</span>
                    <span class="menu-toggle__lines" aria-hidden="true"><span></span><span></span></span>
                </button>
            </div>
        </div>

        {{-- Desktop mega panel: business activities --}}
        <div id="mega-activities"
             class="mega hidden lg:block"
             x-show="megaOpen"
             x-transition:enter="mega-enter" x-transition:enter-start="mega-enter-start" x-transition:enter-end="mega-enter-end"
             x-transition:leave="mega-leave" x-transition:leave-start="mega-enter-end" x-transition:leave-end="mega-enter-start"
             @click.outside="megaOpen = false"
             x-cloak>
            <div class="container-site grid grid-cols-12 gap-8 pb-10 pt-4">
                <div class="col-span-4 flex flex-col justify-between rounded-[var(--radius-card)] bg-ink p-8 text-stone-light">
                    <div>
                        <x-ui.eyebrow class="text-lime">Business activities</x-ui.eyebrow>
                        <p class="mt-6 text-2xl leading-tight tracking-tight">Nine registered business areas under one corporate structure.</p>
                    </div>
                    <x-ui.link :href="route('activities.index')" static class="mt-10 self-start text-sm">View all activities</x-ui.link>
                </div>
                <ul class="col-span-8 grid grid-cols-3 gap-x-6 gap-y-1">
                    @foreach ($navActivities as $i => $a)
                        <li>
                            <a href="{{ $a['url'] }}" class="mega-item group">
                                <span class="font-mono text-[0.6875rem] opacity-50">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="block text-[1.05rem] leading-snug tracking-tight">{{ $a['label'] }}</span>
                                <x-ui.icon name="arrow-up-right" class="mega-item__icon size-4" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div id="mobile-menu"
         class="mobile-menu lg:hidden"
         :class="menuOpen && 'is-open'"
         x-show="menuOpen"
         x-transition:leave.duration.600ms
         x-trap.inert.noscroll="menuOpen"
         role="dialog" aria-modal="true" aria-label="Site menu"
         x-cloak>
        <div class="container-site flex min-h-full flex-col pb-10 pt-[calc(var(--header-h)+1.5rem)]">
            <nav aria-label="Mobile">
                <ul class="mobile-menu__list">
                    @foreach ($navPrimary as $i => $item)
                        <li style="--i: {{ $i }}">
                            @if (($item['mega'] ?? null) === 'activities')
                                <button type="button" class="mobile-menu__link w-full" @click="activitiesOpen = !activitiesOpen" :aria-expanded="activitiesOpen.toString()">
                                    <span>{{ $item['label'] }}</span>
                                    <x-ui.icon name="plus" class="size-6 transition-transform duration-300" ::class="activitiesOpen && 'rotate-45'" />
                                </button>
                                <ul x-show="activitiesOpen" x-collapse class="mobile-menu__sub">
                                    <li><a href="{{ route('activities.index') }}">All business activities</a></li>
                                    @foreach ($navActivities as $a)
                                        <li><a href="{{ $a['url'] }}">{{ $a['label'] }}</a></li>
                                    @endforeach
                                </ul>
                            @else
                                <a href="{{ route($item['route']) }}" class="mobile-menu__link">{{ $item['label'] }}</a>
                            @endif
                        </li>
                    @endforeach
                    <li style="--i: {{ count($navPrimary) }}"><a href="{{ route('contact') }}" class="mobile-menu__link">Contact</a></li>
                </ul>
            </nav>
            <div class="mobile-menu__foot mt-auto pt-10">
                <x-ui.button :href="route($navCta['route'])" variant="lime">{{ $navCta['label'] }}</x-ui.button>
                <p class="mt-6 font-mono text-[0.6875rem] uppercase tracking-[0.1em] text-muted-on-dark">
                    KRS {{ config('company.identifiers.krs') }} · NIP {{ config('company.identifiers.nip') }}
                </p>
            </div>
        </div>
    </div>
</header>
