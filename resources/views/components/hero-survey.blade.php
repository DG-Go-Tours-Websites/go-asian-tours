{{-- Hero survey, styled like goasiantours.com: white card with a thick copper bottom border, question, bordered tiles
     (flag images when the option icon is an image path). Same Alpine logic (heroQuiz) and the same <x-enquiry-form> as
     <x-hero-quiz>, so every answer still posts to POST /enquiry. --}}
@php $steps = \App\Models\QuizStep::forQuiz(); $first = $steps[0] ?? null; @endphp
<section id="quote" aria-labelledby="quiz-title" class="scroll-mt-28 border-b-8 border-brand-copper-dark bg-white text-ink shadow-2xl"
         x-data="heroQuiz(@js($steps))" x-ref="card">
    <h2 id="quiz-title" class="sr-only">Plan your Asia journey: quick survey</h2>
    <div class="px-4 py-4 sm:px-10 sm:pb-12 sm:pt-6">
        <noscript>
            <p class="text-center text-sm font-bold">Tell us about your trip and we will send a quote.</p>
            <div class="mt-3"><x-enquiry-form form-id="hero-plain" form-name="hero_quiz" :extras="true" :in-noscript="true"/></div>
        </noscript>

        {{-- First question rendered on the server (fast first paint); Alpine swaps in the live version, which looks the same --}}
        @if($first)
            <div x-show="!ready" x-ref="ssr" inert aria-hidden="true">
                <p class="text-center text-[0.95rem] font-bold sm:text-left sm:text-xl sm:font-medium">{{ $first['question'] }}</p>
                @if($first['type'] === 'tiles')
                    <div class="mx-auto mt-3 grid max-w-md gap-2 sm:mx-0 sm:mt-5 sm:max-w-[37rem] sm:gap-2.5 grid-cols-[repeat(var(--cols),minmax(0,1fr))] {{ count($first['options']) === 4 ? 'max-sm:!grid-cols-2' : '' }}" style="--cols: {{ min(4, count($first['options'])) }}">
                        @foreach($first['options'] as $o)
                            <span class="flex min-h-[4.75rem] flex-col items-center justify-center gap-1.5 sm:min-h-[7.8rem] sm:gap-2 sm:text-base border border-gray-300 bg-white p-2 text-center text-sm">
                                @if($o['img'])<img src="{{ $o['img'] }}" alt="" width="36" height="36" class="size-9">@elseif($o['svg'])<span class="text-brand-teal">{!! $o['svg'] !!}</span>@else<span class="text-3xl">{{ $o['icon'] }}</span>@endif
                                {{ $o['label'] }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <div x-cloak :style="!touched && holdH ? 'min-height:' + holdH + 'px' : ''">
            <template x-if="!onForm && step">
                <fieldset :class="touched && 'animate-fade-up'" :key="i">
                    <legend class="w-full text-center text-[0.95rem] font-bold sm:text-left sm:text-xl sm:font-medium" x-text="step.question"></legend>
                    <p class="mt-0.5 text-center text-[0.65rem] font-bold uppercase tracking-[0.16em] text-ink-soft" x-show="i > 0" x-text="'Question ' + (i + 1) + ' of ' + total"></p>
                    <div x-show="step.type === 'tiles'" class="mx-auto mt-3 grid max-w-md gap-2 sm:mx-0 sm:mt-5 sm:max-w-[37rem] sm:gap-2.5 grid-cols-[repeat(var(--cols),minmax(0,1fr))]" :class="step.options.length === 4 && 'max-sm:!grid-cols-2'" :style="{ '--cols': Math.min(4, step.options.length) }">
                        <template x-for="(o, idx) in step.options" :key="o.label">
                            <button type="button" @click="pick(o.label)" :data-autofocus="idx === 0 ? '' : null"
                                    class="flex min-h-[4.75rem] flex-col items-center justify-center gap-1.5 sm:min-h-[7.8rem] sm:gap-2 sm:text-base border bg-white p-2 text-center text-sm transition hover:border-brand-teal hover:shadow-md"
                                    :class="answers[step.key] === o.label ? 'border-brand-teal ring-2 ring-brand-teal/30' : 'border-gray-300'" :aria-pressed="answers[step.key] === o.label">
                                <img x-show="o.img" :src="o.img" alt="" width="36" height="36" class="size-9">
                                <span x-show="!o.img && o.svg" class="text-brand-teal" x-html="o.svg" aria-hidden="true"></span>
                                <span x-show="!o.img && !o.svg" class="text-3xl" x-text="o.icon" aria-hidden="true"></span>
                                <span x-text="o.label"></span>
                            </button>
                        </template>
                    </div>
                    <div x-show="step.type === 'dropdown'" class="mx-auto mt-3 max-w-md">
                        <label class="sr-only" :for="'q-' + step.key" x-text="step.question"></label>
                        <select :id="'q-' + step.key" class="field-input" x-model="answers[step.key]" @change="$nextTick(() => next())" data-autofocus>
                            <option value="">Select...</option>
                            <template x-for="o in step.options" :key="o.label"><option :value="o.label" x-text="o.label"></option></template>
                        </select>
                        <button type="button" x-show="answers[step.key]" class="btn btn-primary mt-3 w-full" @click="next()">Next</button>
                    </div>
                    <p class="mt-3 text-center"><button type="button" x-show="i > 0" @click="back()" class="text-sm font-bold text-brand-teal underline underline-offset-2">&larr; Back</button></p>
                </fieldset>
            </template>
            <template x-if="onForm">
                <div :class="touched && 'animate-fade-up'" class="mx-auto max-w-lg">
                    <p class="text-center text-lg font-bold">Where should we send your exclusive package deals?</p>
                    <div class="mt-3"><x-enquiry-form form-id="hero-quiz" form-name="hero_quiz" :quiz="true" :eager="true" submit-label="Send My Free Quote"/></div>
                    <p class="mt-2 text-center"><button type="button" @click="back()" class="text-sm font-bold text-brand-teal underline underline-offset-2">&larr; Back</button></p>
                </div>
            </template>
        </div>
    </div>
</section>
