{{-- Shared by the daily word games: day number, saved progress, streak, countdown, sharing. Everything stays in the browser. --}}
<script>
    window.funDaily = (key, start) => ({
        day: 0, streak: 0, left: '', copied: false, mode: 'daily',
        dayNo() { const n = new Date(), s = start.split('-'); return Math.max(0, Math.round((Date.UTC(n.getFullYear(), n.getMonth(), n.getDate()) - Date.UTC(s[0], s[1] - 1, s[2])) / 864e5)); },
        boot() {
            this.day = this.dayNo(); this.streak = BF.streak(key); this.tick();
            setInterval(() => this.tick(), 1000);
        },
        tick() {
            // A tab left open overnight gets the new puzzle, but never in the middle of a practice round.
            if (this.dayNo() !== this.day && this.mode === 'daily') { location.reload(); return; }
            const n = new Date(), s = Math.max(0, Math.floor((new Date(n.getFullYear(), n.getMonth(), n.getDate() + 1) - n) / 1000));
            this.left = [s / 3600, s / 60 % 60, s % 60].map((x) => String(Math.floor(x)).padStart(2, '0')).join(':');
        },
        load() { const s = BF.store.get(key); return s && s.day === this.day ? s : null; },
        save(s) { if (this.mode === 'daily') BF.store.set(key, { day: this.day, ...s }); },
        finish(score) { if (this.mode === 'daily') { this.streak = BF.markDay(key); } BF.track('game_complete', { game_key: key, score, mode: this.mode }); },
        send(text) { BF.track('whatsapp', { page_path: location.pathname }); window.open('https://wa.me/?text=' + encodeURIComponent(text + '\n' + location.origin + location.pathname), '_blank', 'noopener'); },
        async copyText(text) { this.copied = await BF.copy(text + '\n' + location.origin + location.pathname); setTimeout(() => { this.copied = false; }, 1500); },
    });
    window.funData = (s) => JSON.parse(atob(s));
</script>
