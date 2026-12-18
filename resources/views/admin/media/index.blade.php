<x-layouts.admin title="Media library">
    <div class="grid gap-6 xl:grid-cols-4">
        <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="admin-card space-y-4 xl:col-span-1 xl:self-start">
            @csrf
            <h2 class="text-lg tracking-tight">Upload image</h2>
            <div>
                <label class="field-label" for="file">Image file</label>
                <input class="field !py-2.5 text-sm" id="file" name="file" type="file" accept="image/jpeg,image/png,image/webp" required>
                <p class="mt-1.5 text-xs text-muted">JPEG, PNG or WebP up to 8 MB. Images are converted to WebP, resized to at most {{ \App\Services\MediaUploader::MAX_EDGE }} px and stripped of embedded metadata (including location).</p>
                @error('file')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <x-admin.input name="alt_text" label="Alternative text" required maxlength="255" help="Describe the image for screen-reader users." />
            <x-admin.select name="folder" label="Folder" :options="$folders" value="general" />
            <x-admin.input name="credit" label="Credit (optional)" maxlength="255" />
            <x-admin.input name="license" label="Licence (optional)" maxlength="255" help="Upload only images you own or are licensed to use." />
            <x-ui.button type="submit">Upload</x-ui.button>
        </form>

        <div class="xl:col-span-3">
            <form method="GET" class="mb-5 flex flex-wrap items-end gap-3">
                <div class="grow"><label class="field-label" for="q">Search</label><input class="field" id="q" name="q" type="search" value="{{ $search }}" maxlength="100"></div>
                <div><label class="field-label" for="folder-filter">Folder</label><select class="field" id="folder-filter" name="folder"><option value="">All</option>@foreach ($folders as $k => $v)<option value="{{ $k }}" @selected($folder === $k)>{{ $v }}</option>@endforeach</select></div>
                <button class="btn btn-sm" type="submit">Filter</button>
            </form>
            @if ($items->isEmpty())
                <div class="admin-card text-muted">No images yet. Uploaded images can be used as project covers and galleries.</div>
            @else
                <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($items as $m)
                        <li class="admin-card overflow-hidden p-0" x-data="{ edit: false }">
                            <img src="{{ $m->url() }}" alt="{{ $m->alt_text }}" loading="lazy" width="{{ $m->width }}" height="{{ $m->height }}" class="aspect-[4/3] w-full object-cover">
                            <div class="p-4 text-sm">
                                <p class="truncate font-medium" title="{{ $m->original_name }}">{{ $m->original_name }}</p>
                                <p class="text-muted">{{ $m->width }}×{{ $m->height }} · {{ number_format($m->size / 1024) }} KB · {{ $folders[$m->folder] ?? $m->folder }}</p>
                                <div class="mt-3 flex gap-3">
                                    <button type="button" class="link-u-static" @click="edit = !edit" :aria-expanded="edit">Details</button>
                                    <button type="button" class="link-u-static" x-data="{ c: false }" @click="navigator.clipboard.writeText(@js($m->url())); c = true; setTimeout(() => c = false, 2000)"><span x-text="c ? 'Copied' : 'Copy URL'">Copy URL</span></button>
                                </div>
                                <div x-show="edit" x-collapse x-cloak>
                                    <form method="POST" action="{{ route('admin.media.update', $m) }}" class="mt-4 space-y-3">
                                        @csrf @method('PUT')
                                        <div><label class="field-label" for="alt-{{ $m->id }}">Alternative text</label><input class="field" id="alt-{{ $m->id }}" name="alt_text" value="{{ $m->alt_text }}" required maxlength="255"></div>
                                        <div><label class="field-label" for="folder-{{ $m->id }}">Folder</label><select class="field" id="folder-{{ $m->id }}" name="folder">@foreach ($folders as $k => $v)<option value="{{ $k }}" @selected($m->folder === $k)>{{ $v }}</option>@endforeach</select></div>
                                        <div><label class="field-label" for="credit-{{ $m->id }}">Credit</label><input class="field" id="credit-{{ $m->id }}" name="credit" value="{{ $m->credit }}" maxlength="255"></div>
                                        <div><label class="field-label" for="license-{{ $m->id }}">Licence</label><input class="field" id="license-{{ $m->id }}" name="license" value="{{ $m->license }}" maxlength="255"></div>
                                        <button class="btn btn-sm" type="submit">Save</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.media.destroy', $m) }}" class="mt-3" x-on:submit="confirmSubmit($event, 'Delete this image?')">@csrf @method('DELETE')<button class="text-error hover:underline" type="submit">Delete image</button></form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-6">{{ $items->links('partials.pagination') }}</div>
            @endif
        </div>
    </div>
</x-layouts.admin>
