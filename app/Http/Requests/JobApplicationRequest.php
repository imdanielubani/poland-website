<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Vacancy;
use App\Support\FormGuard;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

final class JobApplicationRequest extends FormRequest
{
    public const MAX_CV_KB = 5 * 1024;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'full_name' => is_string($this->input('full_name')) ? trim($this->input('full_name')) : $this->input('full_name'),
            'email' => is_string($this->input('email')) ? mb_strtolower(trim($this->input('email'))) : $this->input('email'),
            'phone' => is_string($this->input('phone')) ? trim($this->input('phone')) : $this->input('phone'),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'vacancy_id' => ['nullable', 'integer', Rule::exists('vacancies', 'id')->where(fn ($q) => $q->where('status', 'published'))],
            'category' => ['nullable', Rule::in(array_keys(Vacancy::CATEGORIES))],
            'full_name' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[\pL\pM\s\'’.\-]+$/u'],
            'email' => ['required', 'string', 'max:190', 'email:rfc,strict'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\s\-]{6,40}$/'],
            'message' => ['nullable', 'string', 'max:3000'],
            // MIME sniffing labels many valid .docx files as generic ZIP, so the type is
            // established by extension plus a structural check (see hasExpectedSignature).
            'cv' => ['required', 'file', 'extensions:pdf,docx', 'max:'.self::MAX_CV_KB],
            'privacy_consent' => ['accepted'],
            'future_recruitment_consent' => ['nullable', 'boolean'],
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
                if (! $this->filled('vacancy_id') && ! $this->filled('category')) {
                    $validator->errors()->add('category', 'Please choose the position or the area you are interested in.');
                }
                $file = $this->file('cv');
                if ($file && $file->isValid() && ! self::hasExpectedSignature($file->getRealPath(), strtolower($file->getClientOriginalExtension()))) {
                    $validator->errors()->add('cv', 'The CV must be a genuine PDF or Word (.docx) document.');
                }
            },
        ];
    }

    /**
     * Checks the file's content, independent of its name or client-declared type:
     * PDFs must start with the PDF header; .docx files must be ZIP packages that
     * contain a Word document part and no macro project.
     */
    public static function hasExpectedSignature(string $path, string $extension): bool
    {
        $head = (string) @file_get_contents($path, false, null, 0, 8);

        return match ($extension) {
            'pdf' => str_starts_with($head, '%PDF-'),
            'docx' => str_starts_with($head, "PK\x03\x04") && self::isWordPackage($path),
            default => false,
        };
    }

    private static function isWordPackage(string $path): bool
    {
        $zip = new \ZipArchive;
        if ($zip->open($path, \ZipArchive::RDONLY) !== true) {
            return false;
        }
        $valid = $zip->locateName('[Content_Types].xml') !== false
            && $zip->locateName('word/document.xml') !== false
            && $zip->locateName('word/vbaProject.bin') === false;
        $zip->close();

        return $valid;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'full_name.regex' => 'Please enter your name using letters only.',
            'phone.regex' => 'Please enter a valid phone number.',
            'privacy_consent.accepted' => 'Please confirm that you have read the recruitment privacy information.',
            'cv.max' => 'The CV must be smaller than 5 MB.',
            'cv.extensions' => 'The CV must be a PDF or Word (.docx) file.',
        ];
    }
}
