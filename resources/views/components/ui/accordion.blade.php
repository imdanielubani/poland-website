@props(['items' => [], 'headingLevel' => 'h3'])
{{-- Accessible accordion. $items: list of ['q' => string, 'a' => string (plain text)]. --}}
<div {{ $attributes->merge(['class' => 'rule-list']) }} x-data="{ open: null }">
    @foreach ($items as $i => $item)
        <div>
            <{{ $headingLevel }} class="m-0">
                <button type="button"
                        class="group flex w-full items-start justify-between gap-6 py-6 text-left text-lg tracking-tight md:text-xl"
                        :aria-expanded="open === {{ $i }} ? 'true' : 'false'"
                        aria-controls="acc-{{ $id = 'p'.md5($item['q']) }}"
                        @click="open = open === {{ $i }} ? null : {{ $i }}">
                    <span>{{ $item['q'] }}</span>
                    <span class="mt-1 grid size-8 shrink-0 place-items-center rounded-full border border-current transition-transform duration-500 ease-[var(--ease-brand)]"
                          :class="open === {{ $i }} && 'rotate-45 bg-lime text-ink border-lime'">
                        <x-ui.icon name="plus" class="size-4" />
                    </span>
                </button>
            </{{ $headingLevel }}>
            <div id="acc-{{ $id }}" role="region" x-show="open === {{ $i }}" x-collapse x-cloak>
                <p class="max-w-3xl pb-7 text-muted">{{ $item['a'] }}</p>
            </div>
        </div>
    @endforeach
</div>
