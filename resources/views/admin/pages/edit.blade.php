<x-layouts.admin :title="'Edit page: '.$page->title">
    <form method="POST" action="{{ route('admin.pages.update', $page) }}" class="grid gap-6 xl:grid-cols-3">
        @csrf @method('PUT')
        <div class="space-y-6 xl:col-span-2">
            <div class="admin-card space-y-5">
                <x-admin.input name="title" label="Title" :value="$page->title" required maxlength="160" />
                <x-admin.textarea name="content" label="Page copy (structured)" :value="$json" rows="28" class="font-mono text-sm" spellcheck="false"
                    help="Edit the text values only. Section names and structure are used by the page layout; removing a section is not allowed." />
            </div>
            <x-admin.seo-fields :model="$page" />
        </div>
        <aside class="space-y-6">
            <div class="admin-card space-y-5">
                <x-admin.select name="status" label="Status" :options="['published' => 'Published', 'draft' => 'Draft (hidden)']" :value="$page->status" />
                <div class="flex flex-wrap gap-3"><x-ui.button type="submit">Save page</x-ui.button><a class="btn btn-outline" href="{{ route('admin.pages.index') }}">Cancel</a></div>
            </div>
            <div class="admin-card text-sm text-muted">
                <p class="font-medium text-ink">Content rules</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    <li>Publish only verified facts. Do not add clients, figures, awards or people without written approval.</li>
                    <li>Do not add addresses, phone numbers or location details.</li>
                </ul>
            </div>
        </aside>
    </form>
</x-layouts.admin>
