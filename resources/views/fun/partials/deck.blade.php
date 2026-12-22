@php $pair = $p['type'] === 'pair'; $lead = $p['lead'] ?? null; $groups = array_map(fn ($g) => $g[0], reset($p['decks'])); @endphp
<div x-data="funDeck({{ Js::from($p['decks']) }}, {{ Js::from($lead) }})" class="mt-6">
    <div class="flex flex-wrap gap-2 text-sm" role="group" aria-label="Choose a set">
        <button type="button" @click="setGroup('all')" :class="group === 'all' ? 'bg-navy-700 text-white' : 'bg-white text-slate-700'" :aria-pressed="group === 'all'" class="rounded-full border border-slate-300 px-3 py-1.5">All</button>
        @foreach ($groups as $k => $label)
            <button type="button" @click="setGroup('{{ $k }}')" :class="group === '{{ $k }}' ? 'bg-navy-700 text-white' : 'bg-white text-slate-700'" :aria-pressed="group === '{{ $k }}'" class="rounded-full border border-slate-300 px-3 py-1.5">{{ $label }}</button>
        @endforeach
    </div>
    <div class="mt-4 flex min-h-64 flex-col items-center justify-center rounded-3xl bg-navy-700 p-6 text-center text-white shadow-lg" aria-live="polite">
        <p class="text-sm font-semibold text-sun-400" x-text="card ? (deck === lead ? lead + '…' : deck) : 'Ready?'">Ready?</p>
        @if ($pair)
            <div class="mt-4 grid w-full max-w-xl gap-3 sm:grid-cols-2" x-show="card" x-cloak>
                <button type="button" @click="next(deck)" class="min-h-24 rounded-2xl bg-brand-500 p-4 text-lg font-semibold text-navy-900 hover:bg-brand-400" x-text="card && card[0]"></button>
                <button type="button" @click="next(deck)" class="min-h-24 rounded-2xl bg-sea-500 p-4 text-lg font-semibold text-navy-900 hover:opacity-90" x-text="card && card[1]"></button>
            </div>
            <p x-show="!card" class="mt-3 text-xl font-semibold">Tap the button for your first question</p>
        @else
            <p class="mt-3 max-w-xl text-xl font-semibold leading-snug sm:text-2xl" x-text="card || 'Tap a button for your first card'">Tap a button for your first card</p>
        @endif
        <p class="mt-4 text-xs text-white/70" x-show="card" x-cloak x-text="seen + ' of ' + total + ' in this set'"></p>
    </div>
    <div class="mt-4 flex flex-wrap justify-center gap-3">
        @foreach (array_keys($p['decks']) as $d)
            <button type="button" @click="next('{{ $d }}')" class="rounded-full bg-brand-600 px-6 py-3 font-semibold text-white hover:bg-brand-700">{{ count($p['decks']) > 1 ? $d : 'Next question' }}</button>
        @endforeach
        <a x-show="card" x-cloak :href="'https://wa.me/?text=' + encodeURIComponent(line() + '\n' + location.origin + location.pathname)" target="_blank" rel="noopener" class="rounded-full border border-slate-300 bg-white px-6 py-3 font-semibold text-slate-700 hover:bg-slate-50">Ask on WhatsApp</a>
    </div>
</div>
@foreach ($p['decks'] as $deck => $sets)
    @foreach ($sets as $k => [$label, $items])
        <section class="mt-10">
            <h2 class="text-xl font-bold">{{ $deck }}: {{ Str::lower($label) }}</h2>
            <ul class="mt-3 list-disc space-y-1.5 pl-5 text-slate-700">
                @foreach ($items as $it)
                    <li>{{ is_array($it) ? $it[0].' or '.$it[1].($lead ? '?' : '') : $it }}</li>
                @endforeach
            </ul>
        </section>
    @endforeach
@endforeach
<script>
    window.funDeck = (decks, lead) => ({
        group: 'all', deck: '', card: null, seen: 0, total: 0, bags: {}, lead,
        pool(d) { const s = decks[d]; return Object.keys(s).filter((k) => this.group === 'all' || k === this.group).flatMap((k) => s[k][1]); },
        setGroup(g) { this.group = g; this.bags = {}; this.card = null; },
        next(d) {
            const all = this.pool(d);
            if (!this.bags[d] || !this.bags[d].length) this.bags[d] = all.map((x) => [Math.random(), x]).sort((a, b) => a[0] - b[0]).map((x) => x[1]);
            this.deck = d; this.card = this.bags[d].pop(); this.total = all.length; this.seen = all.length - this.bags[d].length;
            BF.track('fun_card', { page_path: location.pathname });
        },
        line() { const t = Array.isArray(this.card) ? this.card[0] + ' or ' + this.card[1] + '?' : this.card; return (this.lead ? this.lead + ' ' : this.deck + ': ') + t; },
    });
</script>
