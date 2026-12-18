<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Media;
use App\Models\Project;
use App\Services\MediaUploader;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

final class MediaController extends Controller
{
    public const FOLDERS = ['general' => 'General', 'projects' => 'Projects', 'articles' => 'Articles', 'pages' => 'Pages'];

    public function index(Request $request): View
    {
        $folder = array_key_exists($request->string('folder')->toString(), self::FOLDERS) ? $request->string('folder')->toString() : null;
        $search = Str::limit(trim($request->string('q')->toString()), 100, '');

        return view('admin.media.index', [
            'items' => Media::query()
                ->when($folder, fn (Builder $q) => $q->where('folder', $folder))
                ->when($search !== '', fn (Builder $q) => $q->where(fn (Builder $w) => $w->where('alt_text', 'like', '%'.addcslashes($search, '%_\\').'%')->orWhere('original_name', 'like', '%'.addcslashes($search, '%_\\').'%')))
                ->latest()->paginate(24)->withQueryString(),
            'folders' => self::FOLDERS,
            'folder' => $folder,
            'search' => $search,
        ]);
    }

    public function store(Request $request, MediaUploader $uploader): RedirectResponse
    {
        $request->validate([
            'file' => ['required', File::types(['jpg', 'jpeg', 'png', 'webp'])->max(8 * 1024)],
            'alt_text' => ['required', 'string', 'max:255'],
            'folder' => ['required', Rule::in(array_keys(self::FOLDERS))],
            'credit' => ['nullable', 'string', 'max:255'],
            'license' => ['nullable', 'string', 'max:255'],
        ]);

        $media = $uploader->store($request->file('file'), $request->string('alt_text')->toString(), $request->string('folder')->toString(), $request->user()->getKey());
        $media->fill($request->only('credit', 'license'))->save();
        AuditLog::record('media.uploaded', $media, $media->original_name);

        return back()->with('status', 'Image uploaded and optimised.');
    }

    public function update(Request $request, Media $medium): RedirectResponse
    {
        $medium->fill($request->validate([
            'alt_text' => ['required', 'string', 'max:255'],
            'folder' => ['required', Rule::in(array_keys(self::FOLDERS))],
            'credit' => ['nullable', 'string', 'max:255'],
            'license' => ['nullable', 'string', 'max:255'],
        ]))->save();
        AuditLog::record('media.updated', $medium);

        return back()->with('status', 'Image details saved.');
    }

    public function destroy(Media $medium, MediaUploader $uploader): RedirectResponse
    {
        if (Project::where('cover_media_id', $medium->getKey())->exists() || $medium->getConnection()->table('project_images')->where('media_id', $medium->getKey())->exists()) {
            return back()->withErrors(['file' => 'This image is used by a project. Remove it from the project first.']);
        }
        AuditLog::record('media.deleted', $medium, $medium->original_name);
        $uploader->delete($medium);

        return back()->with('status', 'Image deleted.');
    }
}
