@php use App\Content\Ramadan; @endphp
<div x-data="ramCount({{ Js::from(['start' => Ramadan::START, 'eid' => Ramadan::EID, 'sure' => Ramadan::CONFIRMED]) }})" class="mt-6">
    <div class="rounded-3xl bg-navy-900 p-8 text-center text-white">
        <p class="font-urdu text-3xl leading-loose text-sun-400" dir="rtl" lang="ur" x-text="phase === 1 ? 'عید مبارک' : 'رمضان مبارک'">رمضان مبارک</p>
        <p class="mt-2 text-lg font-semibold" x-text="['Time left until Ramadan', 'Time left until Eid', 'Eid Mubarak!'][phase]">Time left until Ramadan</p>
        <div x-show="phase < 2" class="mx-auto mt-4 grid max-w-xl grid-cols-4 gap-3">
            <template x-for="u in [['d','days'],['h','hours'],['m','minutes'],['s','seconds']]" :key="u[0]"><div><p class="text-4xl font-bold tabular-nums sm:text-6xl" x-text="String(left[u[0]]).padStart(2, '0')"></p><p class="mt-1 text-xs text-white/70 sm:text-sm" x-text="u[1]"></p></div></template>
        </div>
        <p class="mt-5 text-sm text-white/80" x-show="!cfg.sure">Counting to {{ \Carbon\Carbon::parse(Ramadan::START)->format('j F Y') }} in Pakistan. It may start one day earlier if the moon is seen on 7 February.</p>
    </div>
</div>
<script>
    window.ramCount = (cfg) => ({
        cfg, phase: 0, left: { d: 0, h: 0, m: 0, s: 0 },
        init() { this.tick(); setInterval(() => this.tick(), 500); },
        tick() {
            const a = Date.parse(cfg.start + 'T00:00:00+05:00'), b = Date.parse(cfg.eid + 'T00:00:00+05:00'), now = Date.now();
            this.phase = now < a ? 0 : now < b ? 1 : 2; const s = Math.max(0, Math.floor(((this.phase ? b : a) - now) / 1000));
            this.left = { d: Math.floor(s / 86400), h: Math.floor(s / 3600) % 24, m: Math.floor(s / 60) % 60, s: s % 60 };
        },
    });
</script>
