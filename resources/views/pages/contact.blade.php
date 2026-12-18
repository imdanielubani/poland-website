<x-layouts.site :seo="$seo">
    <x-page.hero eyebrow="Contact" title="Start a conversation with RAVHOLD."
                 lead="Use the form below for business enquiries. Every message is read by the management office and answered by the person best placed to respond."
                 :breadcrumbs="[['label' => 'Contact']]" />

    <section class="container-site pb-24 md:pb-32" aria-labelledby="enquiry-title">
        <div class="grid gap-12 lg:grid-cols-12">
            <aside class="lg:col-span-4" aria-label="How enquiries are handled">
                <div class="lg:sticky lg:top-[calc(var(--header-h)+2rem)]">
                    <x-ui.eyebrow index="01">How it works</x-ui.eyebrow>
                    <ol class="rule-list mt-8">
                        @foreach ([
                            ['Send your enquiry', 'Tell us who you are, which area your enquiry concerns and what you would like to discuss.'],
                            ['Reference issued', 'You receive a reference number on screen. Please quote it in any follow-up.'],
                            ['Review and reply', 'The management office reviews the enquiry and replies by email to the address you provide.'],
                        ] as $i => [$t, $d])
                            <li class="grid grid-cols-[2.5rem_1fr] gap-2 py-6">
                                <span class="font-mono text-xs text-muted">0{{ $i + 1 }}</span>
                                <div>
                                    <h3 class="text-lg tracking-tight">{{ $t }}</h3>
                                    <p class="mt-2 text-muted">{{ $d }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                    <p class="mt-8 rounded-[var(--radius-card)] bg-surface p-6 text-sm text-muted">
                        Please do not send confidential documents, payment details or special-category personal data through this form.
                        Registered activities are listed for transparency; an enquiry about a given area does not mean a service is currently offered on standard terms.
                    </p>
                </div>
            </aside>

            <div class="lg:col-span-7 lg:col-start-6">
                @if (session('enquiry_reference'))
                    <div class="rounded-[var(--radius-card)] bg-lime p-8 md:p-10" role="status" tabindex="-1" id="enquiry-sent" x-data x-init="$el.focus()">
                        <p class="eyebrow">Enquiry received</p>
                        <h2 id="enquiry-title" class="h2 mt-6">Thank you. Your enquiry has been received.</h2>
                        <p class="mt-6 text-lg">Your reference number is <strong class="font-mono">{{ session('enquiry_reference') }}</strong>. Please keep it for any follow-up.</p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <x-ui.button :href="route('home')" variant="dark">Back to home</x-ui.button>
                            <x-ui.button :href="route('activities.index')" variant="outline">Business activities</x-ui.button>
                        </div>
                    </div>
                @else
                    <h2 id="enquiry-title" class="h2">Business enquiry</h2>
                    <p class="mt-4 text-muted">Fields marked <span aria-hidden="true">*</span><span class="sr-only">with an asterisk</span> are required.</p>

                    @if ($errors->any())
                        <div class="mt-8 rounded-xl border border-error/40 bg-surface p-5" role="alert" tabindex="-1" x-data x-init="$el.focus()">
                            <p class="font-medium text-error">Please check the following:</p>
                            <ul class="mt-2 list-disc pl-5 text-sm">
                                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="mt-10 grid gap-6 md:grid-cols-2" novalidate
                          x-data="{ sending: false, count: {{ mb_strlen((string) old('message', '')) }} }" @submit="sending = true">
                        @csrf
                        <input type="hidden" name="{{ \App\Support\FormGuard::TOKEN }}" value="{{ $formToken }}">
                        <div class="hidden" aria-hidden="true">
                            <label for="hp-website">Leave this field empty</label>
                            <input type="text" id="hp-website" name="{{ \App\Support\FormGuard::HONEYPOT }}" tabindex="-1" autocomplete="off">
                        </div>

                        @php
                            $field = fn (string $name) => ['aria-invalid' => $errors->has($name) ? 'true' : 'false', 'aria-describedby' => $errors->has($name) ? "{$name}-error" : null];
                        @endphp

                        <div>
                            <label class="field-label" for="full_name">Full name *</label>
                            <input class="field" id="full_name" name="full_name" type="text" required maxlength="120" autocomplete="name" value="{{ old('full_name') }}" {{ new \Illuminate\View\ComponentAttributeBag($field('full_name')) }}>
                            @error('full_name')<p class="field-error" id="full_name-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="field-label" for="company">Company</label>
                            <input class="field" id="company" name="company" type="text" maxlength="160" autocomplete="organization" value="{{ old('company') }}" {{ new \Illuminate\View\ComponentAttributeBag($field('company')) }}>
                            @error('company')<p class="field-error" id="company-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="field-label" for="email">Email address *</label>
                            <input class="field" id="email" name="email" type="email" required maxlength="190" autocomplete="email" inputmode="email" value="{{ old('email') }}" {{ new \Illuminate\View\ComponentAttributeBag($field('email')) }}>
                            @error('email')<p class="field-error" id="email-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="field-label" for="business_area">Business area *</label>
                            <select class="field" id="business_area" name="business_area" required {{ new \Illuminate\View\ComponentAttributeBag($field('business_area')) }}>
                                <option value="" disabled @selected($selectedArea === '')>Select an area</option>
                                @foreach ($areas as $slug => $name)
                                    <option value="{{ $slug }}" @selected($selectedArea === $slug)>{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('business_area')<p class="field-error" id="business_area-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="field-label" for="subject">Subject *</label>
                            <input class="field" id="subject" name="subject" type="text" required maxlength="160" value="{{ old('subject') }}" {{ new \Illuminate\View\ComponentAttributeBag($field('subject')) }}>
                            @error('subject')<p class="field-error" id="subject-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="md:col-span-2">
                            <div class="flex items-baseline justify-between">
                                <label class="field-label" for="message">Message *</label>
                                <span class="font-mono text-[0.6875rem] text-muted" aria-live="polite"><span x-text="count">0</span> / 5000</span>
                            </div>
                            <textarea class="field min-h-48" id="message" name="message" required minlength="20" maxlength="5000" rows="7" @input="count = $el.value.length" {{ new \Illuminate\View\ComponentAttributeBag($field('message')) }}>{{ old('message') }}</textarea>
                            @error('message')<p class="field-error" id="message-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="flex items-start gap-3 text-sm">
                                <input type="checkbox" name="privacy_consent" value="1" required class="mt-0.5 size-5 shrink-0 accent-moss" @checked(old('privacy_consent')) {{ new \Illuminate\View\ComponentAttributeBag($field('privacy_consent')) }}>
                                <span>I have read the <a class="link-u-static" href="{{ route('legal.show', 'privacy-policy') }}">Privacy Policy</a> and understand that RAVHOLD will process the information I provide in order to respond to this enquiry. *</span>
                            </label>
                            @error('privacy_consent')<p class="field-error" id="privacy_consent-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="md:col-span-2 flex flex-wrap items-center gap-6">
                            <x-ui.button type="submit" x-bind:disabled="sending" x-bind:aria-busy="sending">Send enquiry</x-ui.button>
                            <p class="text-sm text-muted">Sent securely over an encrypted connection.</p>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </section>
</x-layouts.site>
