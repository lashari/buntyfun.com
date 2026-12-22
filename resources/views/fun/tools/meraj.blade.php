{{-- Countdown to the evening of Shab e Meraj. Dates come from the page config. --}}
<div x-data="merajCount({{ Js::from($cfg) }})" class="mt-6 rounded-3xl bg-navy-900 p-8 text-center text-white">
    <p class="font-urdu text-3xl leading-loose text-sun-400" dir="rtl" lang="ur">شبِ معراج</p>
    <p class="mt-2 text-lg font-semibold" x-text="['Time left until the evening of Shab e Meraj', 'Tonight is Shab e Meraj in Pakistan', 'Shab e Meraj 2027 was on the night of 5 January'][phase]">Night of Tuesday 5 January 2027</p>
    <div x-show="phase === 0" class="mx-auto mt-4 grid max-w-xl grid-cols-4 gap-3">
        <template x-for="u in [['d','days'],['h','hours'],['m','minutes'],['s','seconds']]" :key="u[0]"><div><p class="text-4xl font-bold tabular-nums sm:text-6xl" x-text="String(left[u[0]]).padStart(2, '0')"></p><p class="mt-1 text-xs text-white/70 sm:text-sm" x-text="u[1]"></p></div></template>
    </div>
    <p class="mt-5 text-sm text-white/80">Tuesday 5 January 2027, after sunset in Pakistan. The clock counts to 5:30 pm; sunset differs by city.</p>
</div>
<script>
    window.merajCount = (cfg) => ({
        phase: 0, left: { d: 0, h: 0, m: 0, s: 0 },
        init() { this.tick(); setInterval(() => this.tick(), 500); },
        tick() {
            const a = Date.parse(cfg.at), now = Date.now(), s = Math.max(0, Math.floor((a - now) / 1000));
            this.phase = now < a ? 0 : now < Date.parse(cfg.end) ? 1 : 2;
            this.left = { d: Math.floor(s / 86400), h: Math.floor(s / 3600) % 24, m: Math.floor(s / 60) % 60, s: s % 60 };
        },
    });
</script>
