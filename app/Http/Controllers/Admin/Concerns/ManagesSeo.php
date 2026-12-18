<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Shared validation and persistence of the optional per-record SEO overrides.
 */
trait ManagesSeo
{
    /** @return array<string, mixed> */
    protected function seoRules(): array
    {
        return [
            'seo_title' => ['nullable', 'string', 'max:70'],
            'seo_description' => ['nullable', 'string', 'max:170'],
            'seo_noindex' => ['nullable', 'boolean'],
        ];
    }

    protected function saveSeo(Model $model, Request $request): void
    {
        $values = [
            'title' => $request->input('seo_title') ?: null,
            'description' => $request->input('seo_description') ?: null,
            'noindex' => $request->boolean('seo_noindex'),
        ];

        if (! $values['title'] && ! $values['description'] && ! $values['noindex']) {
            $model->seo()?->delete();

            return;
        }
        $model->seo()->updateOrCreate([], $values);
    }

    /** Decodes a JSON textarea into an array or fails validation with a clear message. */
    protected function decodeJsonField(Request $request, string $field): array
    {
        $decoded = json_decode((string) $request->input($field), true);
        if (! is_array($decoded)) {
            throw \Illuminate\Validation\ValidationException::withMessages([$field => 'The structured content is not valid JSON: '.json_last_error_msg().'.']);
        }

        return $decoded;
    }
}
