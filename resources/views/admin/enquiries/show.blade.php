<x-layouts.admin :title="'Enquiry '.$enquiry->reference">
    <x-slot:actions><a class="btn btn-sm btn-outline" href="{{ route('admin.enquiries.index') }}">All enquiries</a></x-slot:actions>
    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <article class="admin-card">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="text-xl tracking-tight">{{ $enquiry->subject }}</h2>
                        <p class="mt-1 text-sm text-muted">Received {{ $enquiry->created_at->format('j F Y, H:i') }} · {{ $area }}</p>
                    </div>
                    <x-admin.status :value="$enquiry->status" :label="$enquiry->statusLabel()" />
                </div>
                <dl class="mt-6 grid gap-4 border-y border-stone py-5 text-sm sm:grid-cols-3">
                    <div><dt class="text-muted">Name</dt><dd class="mt-1">{{ $enquiry->full_name }}</dd></div>
                    <div><dt class="text-muted">Company</dt><dd class="mt-1">{{ $enquiry->company ?: '—' }}</dd></div>
                    <div><dt class="text-muted">Email</dt><dd class="mt-1 break-all">{{ $enquiry->email }}</dd></div>
                </dl>
                <div class="mt-6 whitespace-pre-line leading-relaxed">{{ $enquiry->message }}</div>
                <p class="mt-6 text-xs text-muted">Privacy Policy confirmed {{ $enquiry->consent_at->format('Y-m-d H:i') }} (version {{ $enquiry->privacy_version }}).</p>
            </article>

            <section class="admin-card" aria-labelledby="notes-title">
                <h2 id="notes-title" class="text-lg tracking-tight">Internal notes</h2>
                @can('enquiries.manage')
                    <form method="POST" action="{{ route('admin.enquiries.notes.store', $enquiry) }}" class="mt-4 space-y-3">
                        @csrf
                        <x-admin.textarea name="note" label="Add a note" rows="3" maxlength="5000" required />
                        <button class="btn btn-sm" type="submit">Add note</button>
                    </form>
                @endcan
                <ol class="mt-6 space-y-4">
                    @forelse ($enquiry->notes as $note)
                        <li class="rounded-xl bg-stone-light p-4">
                            <p class="whitespace-pre-line">{{ $note->note }}</p>
                            <p class="mt-2 text-xs text-muted">{{ $note->author?->name ?? 'Former administrator' }} · {{ $note->created_at->format('Y-m-d H:i') }}</p>
                        </li>
                    @empty
                        <li class="text-sm text-muted">No notes yet.</li>
                    @endforelse
                </ol>
            </section>
        </div>

        <aside class="space-y-6">
            @can('enquiries.manage')
                <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="admin-card space-y-4">
                    @csrf @method('PUT')
                    <x-admin.select name="status" label="Status" :options="\App\Models\Enquiry::STATUSES" :value="$enquiry->status" />
                    <x-admin.select name="assigned_to" label="Assigned to" :options="$assignees" :value="$enquiry->assigned_to" placeholder="Unassigned" />
                    <button class="btn btn-sm" type="submit">Update</button>
                </form>
                <div class="admin-card text-sm">
                    <p class="text-muted">Reply from the company mailbox to {{ $enquiry->email }}, quoting reference {{ $enquiry->reference }}.</p>
                </div>
                <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" class="admin-card text-sm" x-on:submit="confirmSubmit($event, 'Permanently delete this enquiry and its notes?')">
                    @csrf @method('DELETE')
                    <p class="text-muted">Delete on an erasure request or when the retention period ends.</p>
                    <button class="btn btn-danger btn-sm mt-3" type="submit">Delete enquiry</button>
                </form>
            @endcan
        </aside>
    </div>
</x-layouts.admin>
