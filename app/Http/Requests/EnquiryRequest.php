<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Content\ActivityCatalog;
use App\Support\FormGuard;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

final class EnquiryRequest extends FormRequest
{
    public const GENERAL_AREA = 'general';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $clean = fn ($v) => is_string($v) ? trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '') : $v;
        $this->merge([
            'full_name' => $clean($this->input('full_name')),
            'company' => $clean($this->input('company')),
            'email' => is_string($this->input('email')) ? mb_strtolower(trim($this->input('email'))) : $this->input('email'),
            'subject' => $clean($this->input('subject')),
            'message' => $clean($this->input('message')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $areas = app(ActivityCatalog::class)->all()->pluck('slug')->push(self::GENERAL_AREA)->all();

        return [
            'full_name' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[\pL\pM\s\'’.\-]+$/u'],
            'company' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'string', 'max:190', 'email:rfc,strict'],
            'subject' => ['required', 'string', 'min:3', 'max:160', 'not_regex:/[\r\n]/'],
            'business_area' => ['required', 'string', Rule::in($areas)],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
            'privacy_consent' => ['accepted'],
            FormGuard::TOKEN => ['nullable', 'string', 'max:500'],
            FormGuard::HONEYPOT => ['nullable', 'string', 'max:200'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! FormGuard::passes($this->input(FormGuard::TOKEN), $this->input(FormGuard::HONEYPOT))) {
                    $validator->errors()->add('form', 'We could not accept this submission. Please reload the page and try again.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.regex' => 'Please enter your name using letters only.',
            'message.min' => 'Please give us a little more detail (at least 20 characters).',
            'privacy_consent.accepted' => 'Please confirm that you have read the Privacy Policy.',
            'business_area.in' => 'Please choose a business area from the list.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['full_name' => 'full name', 'business_area' => 'business area', 'privacy_consent' => 'privacy confirmation'];
    }
}
