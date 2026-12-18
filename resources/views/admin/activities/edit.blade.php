<x-layouts.admin :title="'Edit: '.$activity->name">
    <form method="POST" action="{{ route('admin.activities.update', $activity) }}" class="grid gap-6 xl:grid-cols-3">
        @csrf @method('PUT')
        <div class="space-y-6 xl:col-span-2">
            <div class="admin-card space-y-5">
                <x-admin.input name="name" label="Name" :value="$activity->name" required maxlength="120" />
                <x-admin.textarea name="short" label="Summary" :value="$activity->short" rows="3" required maxlength="500" />
                <x-admin.textarea name="content" label="Page copy (structured)" :value="$json" rows="24" class="font-mono text-sm" spellcheck="false"
                    help="Hero, introduction, scope, approach, context, considerations, FAQ and call to action." />
            </div>
            <x-admin.seo-fields :model="$activity" />
        </div>
        <aside class="space-y-6">
            <div class="admin-card space-y-5">
                <label class="flex items-center gap-3"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" class="size-4 accent-moss" @checked(old('is_published', $activity->is_published))> Visible on the website</label>
                <x-admin.select name="status" label="Type" :options="['principal' => 'Principal activity', 'registered' => 'Registered activity']" :value="$activity->status" />
                <x-admin.select name="image" label="Image" :options="array_combine($images, $images)" :value="$activity->image" />
                <x-admin.input name="sort_order" label="Order" type="number" min="0" max="999" :value="$activity->sort_order" />
                <fieldset>
                    <legend class="field-label">PKD codes</legend>
                    <div class="mt-2 max-h-64 space-y-1.5 overflow-y-auto text-sm">
                        @foreach ($pkd as $code => $info)
                            <label class="flex items-start gap-2"><input type="checkbox" name="pkd_codes[]" value="{{ $code }}" class="mt-1 accent-moss" @checked(in_array($code, old('pkd_codes', $activity->pkd_codes), true))><span><span class="font-mono">{{ $code }}</span> {{ $info['en'] }}</span></label>
                        @endforeach
                    </div>
                    @error('pkd_codes')<p class="field-error">{{ $message }}</p>@enderror
                </fieldset>
                <div class="flex flex-wrap gap-3"><x-ui.button type="submit">Save</x-ui.button><a class="btn btn-outline" href="{{ route('admin.activities.index') }}">Cancel</a></div>
            </div>
        </aside>
    </form>
</x-layouts.admin>
