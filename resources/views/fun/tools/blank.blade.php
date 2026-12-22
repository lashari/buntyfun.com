{{-- Fill the blank: verses (Urdu) or proverbs (English). Three a day. --}}
@php
    $verse = $cfg['set'] === 'verses';
    $items = $verse
        ? array_map(fn ($v) => ['t' => [$v[1], $v[2]], 'a' => $v[3], 'o' => $v[4], 'n' => \App\Content\DailyGames::POETS[strtok($v[0], '/')], 'u' => '/urdu-poetry/'.$v[0]], \App\Content\DailyGames::VERSES)
        : array_map(fn ($v) => ['t' => [$v[0]], 'a' => $v[1], 'o' => $v[2], 'm' => $v[3]], \App\Content\DailyGames::PROVERBS);
@endphp
@include('fun.tools._daily')
<div x-data="funBlank('{{ base64_encode(json_encode($items)) }}', '{{ \App\Content\DailyGames::START }}', {{ Js::from($verse) }})" class="mx-auto mt-6 max-w-xl">
    <p class="text-center text-sm font-semibold text-navy-700"><span x-text="mode === 'daily' ? 'Puzzle no. ' + (day + 1) : 'Practice round'"></span> · <span x-text="Math.min(at + 1, 3)"></span> of 3</p>
    <div x-show="!done" class="mt-3">
        <div class="rounded-3xl bg-navy-700 px-5 py-8 text-center text-white" @if ($verse) dir="rtl" lang="ur" @endif>
            <template x-for="(l, i) in lines" :key="at + '-' + i"><p class="{{ $verse ? 'font-urdu text-xl leading-[2.4] sm:text-2xl sm:leading-[2.4]' : 'text-2xl font-semibold leading-relaxed' }}"><template x-for="(p, j) in l" :key="j"><span :class="p.b && 'text-amber-300 ' + (chosen === null ? 'mx-1 rounded-lg px-2 border-b-2 border-dashed border-amber-300' : '')" x-text="p.b ? (chosen === null ? '\u2003\u2003' : q.a) : p.s"></span></template></p></template>
        </div>
        <div class="mt-4 grid grid-cols-2 gap-2" @if ($verse) dir="rtl" lang="ur" @endif>
            <template x-for="o in options" :key="at + o"><button type="button" @click="choose(o)" :disabled="chosen !== null" class="{{ $verse ? 'font-urdu text-lg leading-[2.2]' : 'text-lg font-semibold' }} rounded-2xl border-2 px-3 py-2.5" :class="chosen === null ? 'border-slate-200 bg-white hover:border-brand-400' : o === q.a ? 'border-green-700 bg-green-700 text-white' : o === chosen ? 'border-red-600 bg-red-50 text-red-700' : 'border-slate-200 bg-white opacity-60'" x-text="o"></button></template>
        </div>
        <div x-show="chosen !== null" x-cloak class="mt-4 text-center" aria-live="polite">
            <p class="font-semibold" x-text="chosen === q.a ? 'Correct!' : 'Not this time. The right word is shown in green.'"></p>
            @if ($verse)
                <p class="mt-1 text-sm">Poet: <strong x-text="q.n[0]"></strong> · <a :href="q.u" target="_blank" class="font-semibold text-brand-600 underline">Read the full poem</a></p>
            @else
                <p class="mt-1 text-sm">Meaning: <span x-text="q.m"></span></p>
            @endif
            <button type="button" @click="next()" class="mt-3 rounded-full bg-brand-600 px-6 py-2.5 font-semibold text-white" x-text="at < 2 ? 'Next' : 'See my score'"></button>
        </div>
    </div>
    <div x-show="done" x-cloak class="mt-3 rounded-2xl border border-slate-200 bg-white p-6 text-center">
        <p class="text-4xl font-bold text-brand-600"><span x-text="score"></span>/3</p>
        <p class="mt-2 text-2xl" x-text="squares()"></p>
        <p class="mt-1 text-slate-600" x-text="['Tomorrow is a new day.', 'One right. Keep going.', 'Very good. Almost perfect.', 'Perfect round!'][score]"></p>
        @include('fun.tools._after')
    </div>
</div>
<script>
    window.funBlank = (data, start, verse) => ({
        ...funDaily(verse ? 'verse_day' : 'proverb_day', start), all: funData(data), set: [], at: 0, res: [], chosen: null, options: [],
        init() { this.boot(); this.today(); },
        get q() { return this.set[this.at] ?? this.set[2] ?? this.all[0]; },
        get done() { return this.at >= 3; },
        get score() { return this.res.filter(Boolean).length; },
        get lines() {
            const mark = verse ? this.q.a : '___';
            return this.q.t.map((t) => { const m = verse ? t.match(new RegExp('(^|[\\s،؟!])' + mark + '(?=$|[\\s،؟!])')) : t.match(/___/); if (!m) return [{ s: t }]; const i = m.index + (verse ? m[1].length : 0); return [{ s: t.slice(0, i) }, { b: 1 }, { s: t.slice(i + mark.length) }]; });
        },
        today() { this.mode = 'daily'; const n = this.day * 3 % this.all.length; this.set = this.all.slice(n, n + 3); const s = this.load(); this.res = s ? s.res : []; this.at = this.res.length; this.ready(); },
        again() { this.mode = 'practice'; this.set = BF.shuffle(this.all).slice(0, 3); this.res = []; this.at = 0; this.ready(); },
        ready() { this.chosen = null; this.options = BF.shuffle([this.q.a, ...this.q.o]); },
        choose(o) { if (this.chosen !== null) return; this.chosen = o; this.res = [...this.res, o === this.q.a]; this.save({ res: this.res }); if (this.res.length === 3) this.finish(this.score); },
        next() { this.at++; if (!this.done) this.ready(); },
        squares() { return this.res.map((r) => (r ? '🟩' : '🟥')).join(''); },
        shareText() { return 'BuntyFun ' + (verse ? 'Complete the Verse' : 'Finish the Proverb') + ' #' + (this.day + 1) + ' ' + this.score + '/3\n' + this.squares(); },
    });
</script>
