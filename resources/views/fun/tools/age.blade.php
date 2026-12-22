<div x-data="funAge()" class="mx-auto mt-6 max-w-xl rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <form @submit.prevent="run()" class="grid gap-3 sm:grid-cols-2">
        <label class="text-sm font-medium">Date of birth<input type="date" x-model="dob" required min="1900-01-01" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-base"></label>
        <label class="text-sm font-medium">Age on this date<input type="date" x-model="on" required class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-base"></label>
        <button class="rounded-full bg-brand-600 px-6 py-3 font-semibold text-white hover:bg-brand-700 sm:col-span-2">Calculate age</button>
    </form>
    <p x-show="err" x-cloak class="mt-4 text-sm font-medium text-red-700" role="alert" x-text="err"></p>
    <div x-show="r" x-cloak class="mt-6 text-center" aria-live="polite">
        <p class="text-3xl font-bold text-navy-700" x-text="r && r.main"></p>
        <dl class="mt-5 grid grid-cols-2 gap-3 text-sm">
            <template x-for="i in (r ? r.items : [])" :key="i[0]"><div class="rounded-xl bg-brand-50 p-3"><dt class="text-slate-600" x-text="i[0]"></dt><dd class="mt-0.5 text-lg font-bold text-navy-700" x-text="i[1]"></dd></div></template>
        </dl>
    </div>
</div>
<script>
    window.funAge = () => ({
        dob: '', on: new Date().toLocaleDateString('en-CA'), r: null, err: '',
        run() {
            const P = (s) => { const [y, m, d] = s.split('-').map(Number); return [y, m - 1, d]; };
            const dim = (y, m) => new Date(Date.UTC(y, m + 1, 0)).getUTCDate(), U = (y, m, d) => Date.UTC(y, m, d), DAY = 864e5;
            this.err = ''; this.r = null;
            const [by, bm, bd] = P(this.dob), [ty, tm, td] = P(this.on), from = U(by, bm, bd), to = U(ty, tm, td);
            if (!(to >= from)) { this.err = 'The second date must be after the date of birth.'; return; }
            // n whole months after birth, with the day capped to the length of that month (31 Jan + 1 month = 28/29 Feb)
            const add = (n) => { const y = by + Math.floor((bm + n) / 12), m = (bm + n) % 12; return U(y, m, Math.min(bd, dim(y, m))); };
            let n = (ty - by) * 12 + (tm - bm); if (add(n) > to) n--;
            const y = Math.floor(n / 12), m = n % 12, d = Math.round((to - add(n)) / DAY), days = Math.round((to - from) / DAY);
            const next = add((y + 1) * 12), left = Math.round((next - to) / DAY), s = (v, w) => v + ' ' + w + (v === 1 ? '' : 's');
            const wd = (t) => new Date(t).toLocaleDateString('en-US', { weekday: 'long', timeZone: 'UTC' });
            const isBirthday = y > 0 && m === 0 && d === 0;
            this.r = { main: [s(y, 'year'), s(m, 'month'), s(d, 'day')].join(', ') + (isBirthday ? ' 🎉' : ''), items: [
                ['Born on a', wd(from)], ['Next birthday in', s(left, 'day')], ['That will be a', wd(next)], ['Turning', y + 1],
                ['Days lived', days.toLocaleString('en-US')], ['Weeks lived', Math.floor(days / 7).toLocaleString('en-US')],
            ] };
            BF.track('fun_age');
        },
    });
</script>
