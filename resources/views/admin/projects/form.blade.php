<x-layouts.admin :title="$project->exists ? 'Edit project' : 'New project'">
    <form method="POST" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" class="grid gap-6 xl:grid-cols-3">
        @csrf
        @if ($project->exists) @method('PUT') @endif
        <div class="space-y-6 xl:col-span-2">
            <div class="admin-card space-y-5">
                <x-admin.input name="title" label="Title" :value="$project->title" required maxlength="160" />
                <x-admin.input name="slug" label="Address (slug)" :value="$project->slug" maxlength="160" help="Leave empty to generate from the title." />
                <x-admin.textarea name="summary" label="Summary" :value="$project->summary" rows="3" required maxlength="500" />
                <x-admin.textarea name="body" label="Description (Markdown)" :value="$project->body" rows="16" class="font-mono text-sm" maxlength="100000" />
            </div>
            <x-admin.seo-fields :model="$project" />
        </div>
        <aside class="space-y-6">
            <div class="admin-card space-y-5">
                <x-admin.select name="status" label="Status" :options="['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']" :value="$project->status" />
                <label class="flex items-start gap-3 rounded-xl border border-stone-mid p-3 text-sm">
                    <input type="hidden" name="is_verified" value="0"><input type="checkbox" name="is_verified" value="1" class="mt-0.5 size-4 accent-moss" @checked(old('is_verified', $project->is_verified))>
                    <span>I confirm this project is documented and its publication has been approved by the parties involved.</span>
                </label>
                @error('is_verified')<p class="field-error">{{ $message }}</p>@enderror
                <x-admin.select name="project_category_id" label="Category" :options="$categories" :value="$project->project_category_id" placeholder="None" />
                <x-admin.select name="business_activity_id" label="Business activity" :options="$activities" :value="$project->business_activity_id" placeholder="None" />
                <x-admin.input name="period" label="Period" :value="$project->period" maxlength="60" help="For example 2025–2026." />
                <x-admin.input name="sort_order" label="Order" type="number" min="0" max="999" :value="$project->sort_order ?? 0" />
                <div class="flex flex-wrap gap-3"><x-ui.button type="submit">Save</x-ui.button><a class="btn btn-outline" href="{{ route('admin.projects.index') }}">Cancel</a></div>
            </div>
        </aside>
    </form>
    @if ($project->exists)
        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="mt-6" x-data x-on:submit="confirmSubmit($event, 'Delete this project permanently?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Delete project</button>
        </form>
    @endif
</x-layouts.admin>
