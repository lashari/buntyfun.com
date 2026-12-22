@php
    $have = [['cash', 'Cash at home and in the bank'], ['trade', 'Stock you sell in your business'], ['invest', 'Savings schemes, shares and committee money already paid in'], ['owed', 'Money others owe you and will repay']];
@endphp
<x-layout title="Zakat Calculator Pakistan 2027 in Rupees: Gold, Silver, Cash | BuntyFun"
          description="Work out your zakat in rupees. Enter gold and silver in tola or grams, cash, savings and debts, plus today's price. Nothing you type is saved."
          :meta="$meta" :breadcrumbs="['Ramadan Calendar' => route('ramadan.index'), 'Zakat calculator' => null]">
    <div class="mx-auto max-w-3xl px-4 py-8" x-data="zakat()">
        <h1 class="text-3xl font-bold">Zakat Calculator (Pakistan)</h1>
        <p class="mt-3 leading-relaxed text-slate-700">Fill in what you own today. Ask your jeweller or check a gold rate site for today's price per tola. Everything is worked out on your own device.</p>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div class="space-y-4">
                <fieldset class="rounded-xl border border-slate-200 bg-white p-4"><legend class="px-1 font-semibold">Gold and silver</legend>
                    <label class="block text-sm font-medium">Weights in
                        <select x-model="unit" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base"><option value="tola">Tola</option><option value="gram">Grams</option></select></label>
                    @foreach ([['gold', 'Gold you own'], ['goldRate', 'Gold price per tola today (Rs)'], ['silver', 'Silver you own'], ['silverRate', 'Silver price per tola today (Rs)']] as [$k, $l])
                        <label class="mt-3 block text-sm font-medium">{{ $l }}<input x-model="v.{{ $k }}" inputmode="decimal" autocomplete="off" placeholder="0" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base"></label>
                    @endforeach
                </fieldset>
                <fieldset class="rounded-xl border border-slate-200 bg-white p-4"><legend class="px-1 font-semibold">Money (Rs)</legend>
                    @foreach ($have as [$k, $l])
                        <label class="mt-3 block text-sm font-medium first:mt-0">{{ $l }}<input x-model="v.{{ $k }}" inputmode="decimal" autocomplete="off" placeholder="0" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base"></label>
                    @endforeach
                    <label class="mt-3 block text-sm font-medium">Debts and bills due now (taken off)<input x-model="v.debt" inputmode="decimal" autocomplete="off" placeholder="0" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base"></label>
                </fieldset>
            </div>
            <div>
                <div class="rounded-2xl bg-navy-700 p-6 text-white md:sticky md:top-24" aria-live="polite">
                    <label class="block text-sm">Compare with the nisab of
                        <select x-model="base" class="mt-1 w-full rounded-xl border border-white/30 bg-navy-700 px-3 py-2 text-base text-white"><option value="silver">Silver: 52.5 tola</option><option value="gold">Gold: 7.5 tola</option></select></label>
                    <p class="mt-4 text-sm text-white/80">Nisab today</p><p class="text-xl font-bold" x-text="nisab ? rs(nisab) : 'Enter the ' + base + ' price'"></p>
                    <p class="mt-3 text-sm text-white/80">Your zakatable wealth</p><p class="text-xl font-bold" x-text="rs(total)"></p>
                    <p class="mt-3 text-sm text-white/80">Zakat to pay (2.5%)</p><p class="text-4xl font-bold text-sun-400" x-text="nisab && total >= nisab ? rs(total * 0.025) : 'Rs 0'"></p>
                    <p class="mt-3 text-sm" x-text="message"></p>
                </div>
            </div>
        </div>
        <section class="prose-page mt-10">
            <h2>What to count</h2>
            <ul>
                <li>Count gold, silver, cash, savings and goods you bought to sell.</li>
                <li>Leave out your home, car, furniture, clothes and the tools of your work.</li>
                <li>For jewellery, count the weight of the gold, not the stones. If it is below 24 karat, use the price for its own karat.</li>
                <li>The gold option suits someone who owns only gold. With a mix of gold and cash, many scholars in Pakistan use the silver nisab.</li>
                <li>Zakat is due after your wealth has stayed at or above the nisab across a lunar year.</li>
            </ul>
            <p>This page does the arithmetic. Scholars differ on some items, such as jewellery that is worn, long-term loans and pension funds, so ask one you trust about your own case.</p>
        </section>
        <x-link-chips class="mt-6" :links="[[route('ramadan.index'), 'Ramadan calendar 2027'], [route('ramadan.dua'), 'Sehri and iftar dua'], [route('duas.index'), 'Duas with sources']]" />
    </div>
    <script>
        window.zakat = () => ({
            unit: 'tola', base: 'silver', v: { gold: '', goldRate: '', silver: '', silverRate: '', cash: '', trade: '', invest: '', owed: '', debt: '' },
            n(k) { return Math.max(0, parseFloat(String(this.v[k]).replace(/[,\s]/g, '')) || 0); },
            tola(k) { return this.n(k) / (this.unit === 'gram' ? 11.6638 : 1); },
            rs(x) { return 'Rs ' + Math.round(x).toLocaleString('en-PK'); },
            get nisab() { return this.base === 'silver' ? 52.5 * this.n('silverRate') : 7.5 * this.n('goldRate'); },
            get total() { return Math.max(0, this.tola('gold') * this.n('goldRate') + this.tola('silver') * this.n('silverRate') + this.n('cash') + this.n('trade') + this.n('invest') + this.n('owed') - this.n('debt')); },
            get message() {
                if (this.n('gold') && !this.n('goldRate')) return 'Add the gold price so your gold is counted.';
                if (this.n('silver') && !this.n('silverRate')) return 'Add the silver price so your silver is counted.';
                if (!this.nisab) return 'The nisab needs today\'s price.';
                return this.total >= this.nisab ? 'You are above the nisab. Zakat is due if a lunar year has passed.' : 'You are below the nisab, so no zakat is due today.';
            },
        });
    </script>
</x-layout>
