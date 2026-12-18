<x-layouts.admin :title="$vacancy->exists ? 'Edit vacancy' : 'New vacancy'">
    <form method="POST" action="{{ $vacancy->exists ? route('admin.vacancies.update', $vacancy) : route('admin.vacancies.store') }}" class="grid gap-6 xl:grid-cols-3">
        @csrf
        @if ($vacancy->exists) @method('PUT') @endif
        <div class="admin-card space-y-5 xl:col-span-2">
            <x-admin.input name="title" label="Job title" :value="$vacancy->title" required maxlength="160" />
            <x-admin.input name="slug" label="Address (slug)" :value="$vacancy->slug" maxlength="160" help="Leave empty to generate from the title." />
            <x-admin.textarea name="summary" label="Summary" :value="$vacancy->summary" rows="3" required maxlength="400" />
            <x-admin.textarea name="body" label="Description (Markdown)" :value="$vacancy->body" rows="18" class="font-mono text-sm" required maxlength="50000"
                help="Responsibilities, requirements and what the role offers. Do not include an office address or location details." />
        </div>
        <aside class="admin-card space-y-5 xl:self-start">
            <x-admin.select name="status" label="Status" :options="['draft' => 'Draft', 'published' => 'Published', 'closed' => 'Closed']" :value="$vacancy->status" />
            <x-admin.select name="category" label="Area" :options="\App\Models\Vacancy::CATEGORIES" :value="$vacancy->category" placeholder="Choose" />
            <x-admin.select name="employment_type" label="Employment type" :options="$types" :value="$vacancy->employment_type" placeholder="Not specified" />
            <x-admin.select name="work_mode" label="Work mode" :options="$modes" :value="$vacancy->work_mode" placeholder="Not specified" />
            <x-admin.input name="closes_on" label="Closing date" type="date" :value="$vacancy->closes_on?->format('Y-m-d')" />
            <div class="flex flex-wrap gap-3"><x-ui.button type="submit">Save</x-ui.button><a class="btn btn-outline" href="{{ route('admin.vacancies.index') }}">Cancel</a></div>
        </aside>
    </form>
    @if ($vacancy->exists)
        <form method="POST" action="{{ route('admin.vacancies.destroy', $vacancy) }}" class="mt-6" x-on:submit="confirmSubmit($event, 'Delete this vacancy?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" type="submit">Delete vacancy</button></form>
    @endif
</x-layouts.admin>
