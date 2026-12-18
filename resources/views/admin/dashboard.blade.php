<x-layouts.admin title="Dashboard">
    @unless (auth()->user()->hasTwoFactorEnabled())
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-xl bg-sand-soft p-4 text-sm">
            <p>Two-factor authentication is off for your account. Turn it on to protect the administration area.</p>
            <a class="btn btn-sm" href="{{ route('admin.account.security') }}">Set up</a>
        </div>
    @endunless

    @if ($stats)
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
            @foreach ($stats as [$label, $value, $routeName, $query])
                @php $href = Route::has($routeName) ? route($routeName, $query) : null; @endphp
                <{{ $href ? 'a' : 'div' }} @if ($href) href="{{ $href }}" @endif class="admin-card block transition-colors {{ $href ? 'hover:bg-lime-pale' : '' }}">
                    <p class="font-mono text-[0.6875rem] uppercase tracking-[0.08em] text-muted">{{ $label }}</p>
                    <p class="mt-3 font-[family-name:var(--font-grotesk)] text-4xl tracking-[-0.04em]">{{ number_format($value) }}</p>
                </{{ $href ? 'a' : 'div' }}>
            @endforeach
        </div>
    @endif

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        @if (auth()->user()->hasPermission('enquiries.view'))
            <section class="admin-card" aria-labelledby="recent-enq">
                <h2 id="recent-enq" class="text-lg tracking-tight">Latest enquiries</h2>
                @if ($recentEnquiries->isEmpty())
                    <p class="mt-4 text-sm text-muted">No enquiries yet.</p>
                @else
                    <ul class="mt-4 divide-y divide-stone">
                        @foreach ($recentEnquiries as $e)
                            <li class="flex items-center justify-between gap-4 py-3">
                                <div class="min-w-0">
                                    @if (Route::has('admin.enquiries.show'))<a class="link-u-static" href="{{ route('admin.enquiries.show', $e) }}">{{ $e->subject }}</a>@else<span>{{ $e->subject }}</span>@endif
                                    <p class="truncate text-sm text-muted">{{ $e->reference }} · {{ $e->full_name }} · {{ $e->created_at->diffForHumans() }}</p>
                                </div>
                                <x-admin.status :value="$e->status" :label="$e->statusLabel()" />
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endif

        @if (auth()->user()->hasPermission('articles.manage'))
            <section class="admin-card" aria-labelledby="drafts">
                <h2 id="drafts" class="text-lg tracking-tight">Unpublished articles</h2>
                @if ($drafts->isEmpty())
                    <p class="mt-4 text-sm text-muted">No drafts.</p>
                @else
                    <ul class="mt-4 divide-y divide-stone">
                        @foreach ($drafts as $d)
                            <li class="flex justify-between gap-4 py-3"><span>{{ $d->title }}</span><x-admin.status :value="$d->status" :label="ucfirst($d->status)" /></li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endif

        @if (auth()->user()->hasPermission('audit.view'))
            <section class="admin-card xl:col-span-2" aria-labelledby="activity">
                <div class="flex items-center justify-between"><h2 id="activity" class="text-lg tracking-tight">Recent activity</h2><a class="link-u-static text-sm" href="{{ route('admin.audit.index') }}">Full audit log</a></div>
                <ul class="mt-4 divide-y divide-stone text-sm">
                    @foreach ($recentActivity as $log)
                        <li class="flex flex-wrap justify-between gap-2 py-2.5"><span><span class="font-mono">{{ $log->action }}</span> · {{ $log->user?->name ?? 'System or visitor' }}</span><time class="text-muted" datetime="{{ $log->created_at->toIso8601String() }}">{{ $log->created_at->diffForHumans() }}</time></li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-layouts.admin>
