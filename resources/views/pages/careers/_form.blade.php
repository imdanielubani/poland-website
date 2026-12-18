{{-- Job application form. Params: $formToken, $categories, optional $vacancy, optional $vacancies. --}}
@if (session('application_reference'))
    <div class="rounded-[var(--radius-card)] bg-lime p-8 md:p-10" role="status" tabindex="-1" x-data x-init="$el.focus()">
        <p class="eyebrow">Application received</p>
        <h3 class="h3 mt-5">Thank you for your application.</h3>
        <p class="mt-4 text-lg">Your reference is <strong class="font-mono">{{ session('application_reference') }}</strong>. We review every application and will contact you if your profile matches a current or upcoming role.</p>
    </div>
@else
    @if ($errors->any())
        <div class="mb-8 rounded-xl border border-error/40 bg-surface p-5" role="alert" tabindex="-1" x-data x-init="$el.focus()">
            <p class="font-medium text-error">Please check the following:</p>
            <ul class="mt-2 list-disc pl-5 text-sm">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form method="POST" action="{{ route('careers.apply') }}" enctype="multipart/form-data" class="grid gap-6 md:grid-cols-2" novalidate x-data="{ sending: false, file: '' }" @submit="sending = true">
        @csrf
        <input type="hidden" name="{{ \App\Support\FormGuard::TOKEN }}" value="{{ $formToken }}">
        <div class="hidden" aria-hidden="true"><label for="hp-website-apply">Leave this field empty</label><input type="text" id="hp-website-apply" name="{{ \App\Support\FormGuard::HONEYPOT }}" tabindex="-1" autocomplete="off"></div>

        @isset($vacancy)
            <input type="hidden" name="vacancy_id" value="{{ $vacancy->id }}">
            <input type="hidden" name="category" value="{{ $vacancy->category }}">
            <p class="md:col-span-2 rounded-xl bg-surface p-4 text-sm">Applying for <strong>{{ $vacancy->title }}</strong></p>
        @else
            <div class="md:col-span-2">
                <label class="field-label" for="position">Position or area *</label>
                <select class="field" id="position" name="category" required @error('category') aria-invalid="true" @enderror>
                    <option value="" disabled @selected(! old('category'))>Choose an area</option>
                    @foreach ($categories as $key => $label)<option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }} — speculative application</option>@endforeach
                </select>
                @error('category')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        @endisset

        <div>
            <label class="field-label" for="app_full_name">Full name *</label>
            <input class="field" id="app_full_name" name="full_name" type="text" required maxlength="120" autocomplete="name" value="{{ old('full_name') }}" @error('full_name') aria-invalid="true" @enderror>
            @error('full_name')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="field-label" for="app_email">Email address *</label>
            <input class="field" id="app_email" name="email" type="email" required maxlength="190" autocomplete="email" value="{{ old('email') }}" @error('email') aria-invalid="true" @enderror>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="field-label" for="app_phone">Phone (optional)</label>
            <input class="field" id="app_phone" name="phone" type="tel" maxlength="40" autocomplete="tel" value="{{ old('phone') }}" @error('phone') aria-invalid="true" @enderror>
            @error('phone')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="field-label" for="cv">CV (PDF or .docx, max 5 MB) *</label>
            <input class="field !py-2.5 text-sm" id="cv" name="cv" type="file" required accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document" @change="file = $el.files[0]?.name || ''" @error('cv') aria-invalid="true" @enderror>
            @error('cv')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2">
            <label class="field-label" for="app_message">Message (optional)</label>
            <textarea class="field min-h-36" id="app_message" name="message" maxlength="3000" rows="5">{{ old('message') }}</textarea>
        </div>
        <div class="md:col-span-2 space-y-3 text-sm">
            <label class="flex items-start gap-3">
                <input type="checkbox" name="privacy_consent" value="1" required class="mt-0.5 size-5 shrink-0 accent-moss" @checked(old('privacy_consent'))>
                <span>I have read the <a class="link-u-static" href="{{ route('legal.show', 'privacy-policy') }}">Privacy Policy</a> and understand that RAVHOLD will process my data to assess this application. *</span>
            </label>
            @error('privacy_consent')<p class="field-error">{{ $message }}</p>@enderror
            <label class="flex items-start gap-3">
                <input type="hidden" name="future_recruitment_consent" value="0">
                <input type="checkbox" name="future_recruitment_consent" value="1" class="mt-0.5 size-5 shrink-0 accent-moss" @checked(old('future_recruitment_consent'))>
                <span>Optional: I agree that RAVHOLD may keep my application to consider me for future recruitment. I can withdraw this consent at any time.</span>
            </label>
        </div>
        <div class="md:col-span-2"><x-ui.button type="submit" x-bind:disabled="sending">Send application</x-ui.button></div>
    </form>
@endif
