<x-layouts.admin :title="'Application '.$application->reference">
    <x-slot:actions><a class="btn btn-sm btn-outline" href="{{ route('admin.applications.index') }}">All applications</a></x-slot:actions>
    <div class="grid gap-6 xl:grid-cols-3">
        <article class="admin-card space-y-6 xl:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl tracking-tight">{{ $application->full_name }}</h2>
                    <p class="mt-1 text-sm text-muted">{{ $application->vacancy?->title ?? 'Speculative application · '.($categories[$application->category] ?? '—') }} · received {{ $application->created_at->format('j F Y, H:i') }}</p>
                </div>
                <x-admin.status :value="$application->status" :label="$application->statusLabel()" />
            </div>
            <dl class="grid gap-4 border-y border-stone py-5 text-sm sm:grid-cols-3">
                <div><dt class="text-muted">Email</dt><dd class="mt-1 break-all">{{ $application->email }}</dd></div>
                <div><dt class="text-muted">Phone</dt><dd class="mt-1">{{ $application->phone ?: '—' }}</dd></div>
                <div><dt class="text-muted">Future recruitment consent</dt><dd class="mt-1">{{ $application->future_recruitment_consent ? 'Given' : 'Not given' }}</dd></div>
            </dl>
            @if ($application->message)<div class="whitespace-pre-line">{{ $application->message }}</div>@endif
            <a class="btn btn-sm" href="{{ route('admin.applications.cv', $application) }}" data-no-transition>Download CV ({{ strtoupper(pathinfo($application->cv_path, PATHINFO_EXTENSION)) }}, {{ number_format($application->cv_size / 1024) }} KB)</a>
            <p class="text-xs text-muted">Privacy information confirmed {{ $application->consent_at->format('Y-m-d H:i') }}. Downloads are recorded in the audit log.</p>
        </article>
        @can('applications.manage')
            <aside class="space-y-6">
                <form method="POST" action="{{ route('admin.applications.update', $application) }}" class="admin-card space-y-4">
                    @csrf @method('PUT')
                    <x-admin.select name="status" label="Status" :options="\App\Models\JobApplication::STATUSES" :value="$application->status" />
                    <x-admin.textarea name="internal_notes" label="Internal notes" :value="$application->internal_notes" rows="6" maxlength="10000" />
                    <button class="btn btn-sm" type="submit">Save</button>
                </form>
                <form method="POST" action="{{ route('admin.applications.destroy', $application) }}" class="admin-card text-sm" x-on:submit="confirmSubmit($event, 'Permanently delete this application and CV?')">
                    @csrf @method('DELETE')
                    <p class="text-muted">Delete on request or when the retention period ends.</p>
                    <button class="btn btn-danger btn-sm mt-3" type="submit">Delete application</button>
                </form>
            </aside>
        @endcan
    </div>
</x-layouts.admin>
