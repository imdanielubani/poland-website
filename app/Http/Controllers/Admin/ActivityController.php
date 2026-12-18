<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesSeo;
use App\Http\Controllers\Controller;
use App\Models\BusinessActivity;
use App\Support\ImageRegister;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Business activity areas. The set of areas mirrors the registered PKD codes,
 * so areas are edited and hidden but not created or deleted here.
 */
final class ActivityController extends Controller
{
    use ManagesSeo;

    public function index(): View
    {
        return view('admin.activities.index', ['activities' => BusinessActivity::orderBy('sort_order')->get()]);
    }

    public function edit(BusinessActivity $activity): View
    {
        return view('admin.activities.edit', [
            'activity' => $activity->load('seo'),
            'json' => json_encode($activity->content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'images' => ImageRegister::slugs(),
            'pkd' => config('company.pkd'),
        ]);
    }

    public function update(Request $request, BusinessActivity $activity): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'short' => ['required', 'string', 'max:500'],
            'status' => ['required', 'in:principal,registered'],
            'image' => ['required', Rule::in(ImageRegister::slugs())],
            'pkd_codes' => ['required', 'array', 'min:1'],
            'pkd_codes.*' => [Rule::in(array_keys(config('company.pkd')))],
            'sort_order' => ['required', 'integer', 'between:0,999'],
            'is_published' => ['nullable', 'boolean'],
            'content' => ['required', 'string', 'max:200000'],
        ] + $this->seoRules());

        $activity->fill([
            'name' => $data['name'], 'short' => $data['short'], 'status' => $data['status'], 'image' => $data['image'],
            'pkd_codes' => array_values($data['pkd_codes']), 'sort_order' => $data['sort_order'],
            'is_published' => $request->boolean('is_published'),
            'content' => $this->decodeJsonField($request, 'content'),
        ])->save();
        $this->saveSeo($activity, $request);

        return redirect()->route('admin.activities.index')->with('status', "“{$activity->name}” saved.");
    }
}
