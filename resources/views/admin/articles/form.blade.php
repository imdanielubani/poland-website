<x-layouts.admin :title="$article->exists ? 'Edit article' : 'New article'">
    <form method="POST" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" class="grid gap-6 xl:grid-cols-3"
          x-data="{ tab: 'write', html: '', async preview() { this.tab = 'preview'; const r = await fetch(@js(route('admin.articles.preview')), { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body: JSON.stringify({ body: this.$refs.body.value }) }); this.html = r.ok ? (await r.json()).html : '<p>Preview unavailable.</p>'; } }">
        @csrf
        @if ($article->exists) @method('PUT') @endif
        <div class="space-y-6 xl:col-span-2">
            <div class="admin-card space-y-5">
                <x-admin.input name="title" label="Title" :value="$article->title" required maxlength="160" />
                <x-admin.input name="slug" label="Address (slug)" :value="$article->slug" maxlength="160" help="Leave empty to generate from the title. Lower-case letters, numbers and hyphens." />
                <x-admin.textarea name="excerpt" label="Summary" :value="$article->excerpt" rows="3" required maxlength="300" />
                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <span class="field-label !mb-0">Body (Markdown)</span>
                        <div class="flex gap-1 text-sm" role="tablist">
                            <button type="button" role="tab" class="rounded-full px-3 py-1" :class="tab === 'write' && 'bg-ink text-stone-light'" :aria-selected="tab === 'write'" @click="tab = 'write'">Write</button>
                            <button type="button" role="tab" class="rounded-full px-3 py-1" :class="tab === 'preview' && 'bg-ink text-stone-light'" :aria-selected="tab === 'preview'" @click="preview()">Preview</button>
                        </div>
                    </div>
                    <div x-show="tab === 'write'">
                        <label for="body" class="sr-only">Body</label>
                        <textarea x-ref="body" class="field font-mono text-sm" id="body" name="body" rows="24" required maxlength="100000" @error('body') aria-invalid="true" @enderror>{{ old('body', $article->body) }}</textarea>
                        <p class="mt-1.5 text-xs text-muted">Use ## and ### for headings. Raw HTML is removed. Cite sources for factual statements.</p>
                        @error('body')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div x-show="tab === 'preview'" x-cloak class="prose-rh max-w-none rounded-xl border border-stone-mid bg-white p-6" x-html="html"></div>
                </div>
            </div>
            <x-admin.seo-fields :model="$article" />
        </div>
        <aside class="space-y-6">
            <div class="admin-card space-y-5">
                <x-admin.select name="status" label="Status" :options="$canPublish ? ['draft' => 'Draft', 'published' => 'Published'] : ['draft' => 'Draft']" :value="$article->status" />
                <x-admin.input name="published_at" label="Publication date" type="datetime-local" :value="$article->published_at?->format('Y-m-d\TH:i')" help="A future date schedules publication." />
                <x-admin.select name="type" label="Type" :options="\App\Models\Article::TYPES" :value="$article->type" />
                <p class="-mt-3 text-xs text-muted">Use “Company announcement” only for official, approved company news.</p>
                <x-admin.select name="article_category_id" label="Category" :options="$categories" :value="$article->article_category_id" placeholder="None" />
                <x-admin.select name="image" label="Cover image" :options="array_combine($images, $images)" :value="$article->image" placeholder="Default" />
                <label class="flex items-center gap-3"><input type="hidden" name="is_featured" value="0"><input type="checkbox" name="is_featured" value="1" class="size-4 accent-moss" @checked(old('is_featured', $article->is_featured))> Feature on the Insights page</label>
                <div class="flex flex-wrap gap-3"><x-ui.button type="submit">Save</x-ui.button><a class="btn btn-outline" href="{{ route('admin.articles.index') }}">Cancel</a></div>
            </div>
            @if ($article->exists)
                <div class="admin-card text-sm text-muted">
                    <p>Reading time: {{ $article->reading_minutes }} min</p>
                    <p>Last saved {{ $article->updated_at->diffForHumans() }}</p>
                </div>
            @endif
        </aside>
    </form>
    @if ($article->exists)
        <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="mt-6" x-data x-on:submit="confirmSubmit($event, 'Delete this article permanently?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Delete article</button>
        </form>
    @endif
</x-layouts.admin>
