@props(['plain' => false])
{{-- Home hero survey as on gogreecetours.com: white rounded card, "Excellent / verified reviews" line, serif question, bordered tiles,
     three feature chips. Same Alpine logic (heroQuiz) and the same <x-enquiry-form> as <x-hero-survey>, so every answer still posts to POST /enquiry. --}}
@php
    $steps = \App\Models\QuizStep::forQuiz(); $first = $steps[0] ?? null;
    $site = $site ?? [];
    $rating = $site['google_reviews_count'] ?? '207+';
@endphp
<section id="quote" aria-labelledby="quiz-title" class="gg-quiz scroll-mt-28 {{ $plain ? 'is-plain' : '' }}" x-data="heroQuiz(@js($steps))" x-ref="card">
    <h2 id="quiz-title" class="sr-only">Find your Greece vacation: quick survey</h2>
    @if(! $plain)<p class="gg-quiz-head"><b>&#9733; Excellent</b>182+ verified reviews</p>@endif
    <div class="gg-quiz-body">
        <noscript>
            <p class="text-center text-sm font-bold">Tell us about your trip and we will send a quote.</p>
            <div class="mt-3"><x-enquiry-form form-id="hero-plain" form-name="hero_quiz" :extras="true" :in-noscript="true"/></div>
        </noscript>

        @if($first)
            <div x-show="!ready" x-ref="ssr" inert aria-hidden="true">
                <p class="gg-quiz-q">{{ $first['question'] }}</p>
                @if($first['type'] === 'tiles')
                    <div class="gg-quiz-tiles">
                        @foreach($first['options'] as $o)
                            <span class="gg-quiz-tile">
                                @if($o['img'])<img src="{{ $o['img'] }}" alt="" width="50" height="50">@elseif($o['svg'])<span class="text-brand-blue">{!! $o['svg'] !!}</span>@else<span class="text-3xl">{{ $o['icon'] }}</span>@endif
                                <span>{{ $o['label'] }}</span>
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <div x-cloak :style="!touched && holdH ? 'min-height:' + holdH + 'px' : ''">
            <template x-if="!onForm && step">
                <fieldset :class="touched && 'animate-fade-up'" :key="i">
                    <legend class="gg-quiz-q w-full" x-text="step.question"></legend>
                    <div x-show="step.type === 'tiles'"><div class="gg-quiz-tiles" :class="step.options.length !== 4 && 'is-flex'" :style="step.options.length !== 4 ? 'grid-template-columns:repeat(' + Math.min(4, step.options.length) + ',1fr);gap:10px' : ''">
                        <template x-for="(o, idx) in step.options" :key="o.label">
                            <button type="button" @click="pick(o.label)" :data-autofocus="idx === 0 ? '' : null" class="gg-quiz-tile" :class="answers[step.key] === o.label && 'is-on'" :aria-pressed="answers[step.key] === o.label">
                                <img x-show="o.img" :src="o.img" alt="" width="50" height="50">
                                <span x-show="!o.img && o.svg" class="text-brand-blue" x-html="o.svg" aria-hidden="true"></span>
                                <span x-show="!o.img && !o.svg" class="text-3xl" x-text="o.icon" aria-hidden="true" style="margin-top:0"></span>
                                <span x-text="o.label"></span>
                            </button>
                        </template>
                    </div></div>
                    <div x-show="step.type === 'dropdown'" class="mx-auto mt-3 max-w-md">
                        <label class="sr-only" :for="'q-' + step.key" x-text="step.question"></label>
                        <select :id="'q-' + step.key" class="field-input" x-model="answers[step.key]" @change="$nextTick(() => next())" data-autofocus>
                            <option value="">Select...</option>
                            <template x-for="o in step.options" :key="o.label"><option :value="o.label" x-text="o.label"></option></template>
                        </select>
                        <button type="button" x-show="answers[step.key]" class="gg-btn mt-3 w-full" @click="next()">Next</button>
                    </div>
                    <p class="mt-3 text-center" x-show="i > 0"><button type="button" @click="back()" class="text-sm font-bold text-brand-blue underline underline-offset-2">&larr; Back</button></p>
                </fieldset>
            </template>
            <template x-if="onForm">
                <div :class="touched && 'animate-fade-up'" class="mx-auto max-w-lg">
                    <p class="gg-quiz-q">Where should we send your exclusive package deals?</p>
                    <div class="mt-3"><x-enquiry-form form-id="hero-quiz" form-name="hero_quiz" :quiz="true" :eager="true" submit-label="Send My Free Quote"/></div>
                    <p class="mt-2 text-center"><button type="button" @click="back()" class="text-sm font-bold text-brand-blue underline underline-offset-2">&larr; Back</button></p>
                </div>
            </template>
        </div>
    </div>
    @if(! $plain)<ul class="gg-quiz-chips">
        <li><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>Greece Locations</li>
        <li><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 11l1.5-4.5A2 2 0 0 1 8.4 5h7.2a2 2 0 0 1 1.9 1.5L19 11a2 2 0 0 1 2 2v4h-2v2h-3v-2H8v2H5v-2H3v-4a2 2 0 0 1 2-2zm2.2 0h9.6l-1-3H8.2zM6.5 15a1.2 1.2 0 1 0 0-2.4 1.2 1.2 0 0 0 0 2.4zm11 0a1.2 1.2 0 1 0 0-2.4 1.2 1.2 0 0 0 0 2.4z"/></svg>Private Tours</li>
        <li><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm-8 9c0-4 3.6-6 8-6s8 2 8 6v1H4z"/></svg>Professional Guides</li>
    </ul>@endif
</section>
