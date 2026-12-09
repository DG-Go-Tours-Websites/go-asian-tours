@props([
    'formId',                    // unique per form on the page (error bag + element ids)
    'formName',                  // hero_quiz | header_modal | package_quote | package_question | contact
    'package' => null,           // Package model for package forms
    'extras' => false,           // adds time of year, group size, nights
    'modal' => false,            // modal form: form_name/package are driven by the Alpine modal store
    'quiz' => false,             // inside the hero quiz: answers come from the parent Alpine scope
    'submitLabel' => 'Get My Free Quote',
    'eager' => false,            // render reCAPTCHA immediately (quiz final step, modal)
    'inNoscript' => false,       // true when this form is itself rendered inside a <noscript>
    'newsletter' => false,       // email-only sign-up (form_name newsletter): email + Subscribe, consent and reCAPTCHA; no thank-you page
])
@php
    use App\Services\EnquiryService;
    use App\Services\RecaptchaService;
    use App\Support\Countries;

    $bag = ($errors ?? new \Illuminate\Support\ViewErrorBag)->getBag($formId);
    $siteKey = app(RecaptchaService::class)->siteKey();
    $company = e($site['company_name']);
    $consent = e(EnquiryService::consentText());
    $consent = preg_replace('/Terms and Conditions/', '<a href="'.route('terms').'" target="_blank" rel="noopener" class="underline font-bold">Terms and Conditions</a>', $consent, 1);
    $consent = preg_replace('/Privacy Policy/', '<a href="'.route('privacy').'" target="_blank" rel="noopener" class="underline font-bold">Privacy Policy</a>', $consent, 1);
    $countryOptions = collect(Countries::all())->map(fn ($c, $iso) => "{$c[0]} ({$c[1]})")->all();
    $submitted = old('form_id') === $formId;
    $compact = ($quiz || $modal) && ! $inNoscript;   // shorter layout: tighter spacing, paired fields, optional request box
    // full-size forms (package Enquire Now, contact) look like the goasiantours.com forms: large labels, placeholders, 55px fields
    $big = ! $compact && ! $newsletter && ! $inNoscript;
    $contact = $formName === 'contact';
@endphp
<form method="POST" action="{{ route('enquiry.store') }}" id="{{ $formId }}"
      x-data="enquiryForm({ eager: {{ $eager ? 'true' : 'false' }}, formName: @js($formName) })" data-phones="{{ json_encode(Countries::forScript()) }}" @submit.prevent="submit($event)" class="{{ $big ? ($contact ? 'gat-form ' : 'gat-form gat-form-lg ') : '' }}{{ $compact ? 'space-y-3 [&_.field-input]:!min-h-11 [&_.field-input]:!py-2 [&_.field-label]:!mb-0.5'.($modal ? ' max-sm:!space-y-2 max-sm:[&_.field-input]:!min-h-10 max-sm:[&_.field-input]:!py-1.5' : '') : 'space-y-4' }}" aria-labelledby="{{ $formId }}-legend">
    @csrf
    <span id="{{ $formId }}-legend" class="sr-only">Enquiry form</span>
    <input type="hidden" name="form_id" value="{{ $formId }}">
    @if($modal)
        <input type="hidden" name="form_name" :value="$store.modal.form">
        <input type="hidden" name="package_id" :value="$store.modal.packageId">
    @else
        <input type="hidden" name="form_name" value="{{ $formName }}">
        @if($package)<input type="hidden" name="package_id" value="{{ $package->id }}">@endif
    @endif
    <input type="hidden" name="page_url" value="{{ url()->full() }}">
    @if($quiz)
        <template x-for="(value, key) in answers" :key="key"><input type="hidden" :name="'quiz[' + key + ']'" :value="value"></template>
    @endif

    {{-- Honeypot: real people never see or fill this --}}
    <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden" aria-hidden="true">
        <label>Website <input type="text" name="contact_url" tabindex="-1" autocomplete="off"></label>
    </div>

    @if($submitted && $bag->any())
        <p class="rounded-lg bg-red-50 border border-brand-copper text-brand-copper-dark font-bold p-3" role="alert">Please check the highlighted fields below.</p>
    @endif

    @if($newsletter)
        <div class="flex gap-0 max-sm:flex-col max-sm:gap-3">
            <div class="flex-1"><x-form-field name="email" type="email" label="Email address" :form-id="$formId" :hide-label="true" :bag="$bag" required autocomplete="email" placeholder="Your email address"/></div>
            <button type="submit" class="btn btn-primary btn-sm shrink-0 sm:!min-h-[3.25rem]" :disabled="sending || success"><span x-show="!sending">Subscribe</span><span x-show="sending" x-cloak>Sending...</span></button>
        </div>
    @else
    <div class="grid {{ $compact ? 'gap-3' : 'gap-4' }} sm:grid-cols-2 {{ $modal ? 'max-sm:grid-cols-2 max-sm:gap-2' : '' }}">
        <x-form-field name="first_name" :label="$big ? 'First Name' : 'First name'" :placeholder="$big ? ($contact ? 'Enter your first name' : 'Enter first name') : ''" :form-id="$formId" :hide-label="$compact" :bag="$bag" required autocomplete="given-name"/>
        <x-form-field name="last_name" :label="$big ? 'Last Name' : 'Last name'" :placeholder="$big ? ($contact ? 'Enter your last name' : 'Enter last name') : ''" :form-id="$formId" :hide-label="$compact" :bag="$bag" required autocomplete="family-name"/>
    </div>
    <x-form-field name="email" type="email" :label="$contact ? 'Email Address' : 'Email'" :placeholder="$big ? ($contact ? 'Enter your email address' : 'Enter email address') : ''" :form-id="$formId" :hide-label="$compact" :bag="$bag" required autocomplete="email"/>

    <div class="grid {{ $compact ? 'gap-3' : 'gap-4' }} {{ $big && ! $contact ? 'grid-cols-[minmax(0,14.7rem)_1fr]' : 'grid-cols-[minmax(0,10rem)_1fr]' }}">
        <x-form-field name="phone_country" type="select" :label="$big ? 'Country Code' : 'Country code'" :form-id="$formId" :hide-label="$compact" :bag="$bag" :options="$countryOptions" :value="'US'" required/>
        <x-form-field name="phone" type="tel" :label="$contact ? 'Phone Number' : 'Phone'" :form-id="$formId" :hide-label="$compact" :bag="$bag" required autocomplete="tel-national" placeholder="e.g. 555 123 4567"/>
    </div>

    @if($extras)
        <div class="grid gap-4 sm:grid-cols-3 {{ $modal ? 'max-sm:grid-cols-3 max-sm:gap-2 max-sm:[&_.field-input]:!px-2 max-sm:[&_.field-input]:!text-sm' : '' }}">
            <x-form-field name="time_of_year" type="select" :label="$modal ? 'Season' : 'Time of year'" :form-id="$formId" :hide-label="$compact" :bag="$bag" :options="['Spring' => 'Spring', 'Summer' => 'Summer', 'Autumn' => 'Autumn', 'Winter' => 'Winter']"/>
            <x-form-field name="group_size" type="select" :label="$big ? 'Approx. Group Size' : 'Group size'" :placeholder="$big ? 'How many people?' : ''" :form-id="$formId" :hide-label="$compact" :bag="$bag" :options="array_combine(array_merge(range(1, 8), ['9 or more']), array_merge(range(1, 8), ['9 or more']))"/>
            <x-form-field name="nights" type="select" :label="$big ? 'Number of Nights' : 'Nights'" :placeholder="$big ? 'How many nights?' : ''" :form-id="$formId" :hide-label="$compact" :bag="$bag" :options="collect([...range(1, 20), '21+'])->mapWithKeys(fn ($n) => [(string) $n => (string) $n])->all()"/>
        </div>
    @endif

    {{-- the contact form on the source asks no travel date --}}
    <div class="space-y-4 {{ $contact ? 'hidden' : '' }}">
        <x-form-field name="travel_date" type="date" :min="now()->format('Y-m-d')" :label="$big ? 'Proposed Travel Date' : 'Preferred travel date (approx.)'" :form-id="$formId" :hide-label="$compact" :bag="$bag"/>
    </div>
    @if($compact)
        <div x-data="{ more: {{ $modal ? 'window.innerWidth >= 640' : 'false' }} }">
            <button type="button" x-show="!more" @click="more = true; $nextTick(() => $refs.sr.querySelector('textarea').focus())"
                    class="text-sm font-bold text-brand-copper-dark underline underline-offset-2 hover:text-brand-pine">+ Add a special request (optional)</button>
            <div x-ref="sr" x-show="more" x-cloak>
                <x-form-field name="special_request" type="textarea" label="Special request" :form-id="$formId" :hide-label="$compact" :bag="$bag" :rows="2"
                              :x-value="$modal ? '$store.modal.prefill' : null"/>
            </div>
        </div>
    @else
        <x-form-field name="special_request" type="textarea" :label="$contact ? 'Your Message' : ($big ? 'Any Special Request?' : 'Special request')" :placeholder="$big ? ($contact ? 'How can we help you?' : 'Any special requests?') : ''" :form-id="$formId" :hide-label="$compact" :bag="$bag" :rows="$big ? 7 : 3"
                      :x-value="$modal ? '$store.modal.prefill' : null"/>
    @endif
    @endif

    {{-- Required consent: unticked by default. Wording is fixed in config/goasian.php --}}
    <div>
        <div class="flex items-start gap-3 {{ $modal ? 'max-sm:gap-2' : '' }}">
            <input id="{{ $formId }}-consent" type="checkbox" name="consent" value="1" required class="mt-1 h-5 w-5 shrink-0 accent-brand-copper"
                   aria-describedby="{{ $formId }}-consent-err" @checked($submitted && old('consent'))>
            <label for="{{ $formId }}-consent" class="{{ $compact ? 'text-[0.7rem] leading-snug' : 'text-xs leading-relaxed' }} {{ $modal ? 'max-sm:text-[0.65rem]' : '' }} text-ink-soft">{!! $consent !!} <span class="text-brand-copper font-bold" aria-hidden="true">*</span></label>
        </div>
        <div id="{{ $formId }}-consent-err" aria-live="polite">
            @if($bag->first('consent'))<p class="field-error">{{ $bag->first('consent') }}</p>@endif
            <template x-if="errors.consent"><p class="field-error" x-text="errors.consent[0]"></p></template>
        </div>
    </div>

    {{-- reCAPTCHA v2: rendered lazily so the Google script only loads when a form is used --}}
    <div>
        <div x-ref="captcha" data-sitekey="{{ $siteKey }}" class="min-h-[78px] max-w-full overflow-hidden"></div>
        {{-- No-JavaScript reCAPTCHA fallback (a <noscript> cannot be nested inside another <noscript>) --}}
        @if($inNoscript)
            <iframe src="https://www.google.com/recaptcha/api/fallback?k={{ $siteKey }}" title="reCAPTCHA" width="302" height="422" style="border:0;max-width:100%"></iframe>
            <textarea name="g-recaptcha-response" required class="field-input" placeholder="Paste the code shown above"></textarea>
        @else
            <noscript>
                <iframe src="https://www.google.com/recaptcha/api/fallback?k={{ $siteKey }}" title="reCAPTCHA" width="302" height="422" style="border:0;max-width:100%"></iframe>
                <textarea name="g-recaptcha-response" required class="field-input" placeholder="Paste the code shown above"></textarea>
            </noscript>
        @endif
        <div aria-live="polite">
            @if($bag->first('g-recaptcha-response'))<p class="field-error">{{ $bag->first('g-recaptcha-response') }}</p>@endif
            <template x-if="errors['g-recaptcha-response']"><p class="field-error" x-text="errors['g-recaptcha-response'][0]"></p></template>
        </div>
    </div>

    <p class="field-error" x-show="generalError" x-text="generalError" role="alert" x-cloak></p>

    @if($newsletter)
    <p x-show="success" x-cloak class="font-bold" role="status" x-text="message"></p>
    @if(session('newsletter_done'))<p class="font-bold" role="status">{{ session('newsletter_done') }}</p>@endif
    @else
    <button type="submit" class="btn btn-primary {{ $contact ? 'btn-sm ml-auto flex min-w-[10rem]' : ($big ? 'w-full min-h-[3.4375rem] text-xl' : 'btn-lg w-full') }} {{ $modal ? 'max-sm:!min-h-11 max-sm:!py-2.5' : '' }}" :disabled="sending || success">
        <span x-show="!sending && !success">{{ $submitLabel }}</span>
        <span x-show="sending" x-cloak>Sending...</span>
        <span x-show="success" x-cloak>Thank you!</span>
    </button>
    <p x-show="success" x-cloak class="text-center font-bold text-brand-pine" role="status">Thank you! Your enquiry has been sent. Taking you to the next page...</p>
    @endif
</form>
