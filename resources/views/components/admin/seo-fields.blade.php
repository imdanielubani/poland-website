@props(['model'])
<details class="admin-card" @if ($errors->hasAny(['seo_title', 'seo_description']) || $model->seo) open @endif>
    <summary class="cursor-pointer text-lg tracking-tight">Search engine settings</summary>
    <div class="mt-5 space-y-4">
        <x-admin.input name="seo_title" label="SEO title (optional)" :value="$model->seo?->title" maxlength="70" help="Up to 70 characters. Defaults to the title." />
        <x-admin.textarea name="seo_description" label="Meta description (optional)" :value="$model->seo?->description" maxlength="170" rows="2" help="Up to 170 characters. Defaults to the summary." />
        <label class="flex items-center gap-3 text-sm"><input type="hidden" name="seo_noindex" value="0"><input type="checkbox" name="seo_noindex" value="1" class="size-4 accent-moss" @checked(old('seo_noindex', $model->seo?->noindex))> Hide from search engines (noindex)</label>
    </div>
</details>
