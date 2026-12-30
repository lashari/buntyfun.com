@php
    $rates = ['gold' => config('zakat.gold_rate'), 'silver' => config('zakat.silver_rate'), 'checked' => config('zakat.rates_checked')];
    $hasRates = $rates['gold'] && $rates['silver'] && $rates['checked'];
    $have = [['cash', 'Cash at home and in the bank', 'گھر اور بینک میں نقد رقم'], ['trade', 'Stock you sell in your business', 'کاروبار میں بیچنے کا مال'], ['invest', 'Savings schemes, shares and committee money already paid in', 'بچت، شیئرز اور کمیٹی کی جمع شدہ رقم'], ['owed', 'Money others owe you and will repay', 'وہ رقم جو دوسروں سے واپس ملنی ہے']];
@endphp
<x-layout title="Zakat Calculator Pakistan 2027: Gold per Tola in Rupees | BuntyFun"
          description="Work out your zakat in rupees. Gold by karat in tola or grams, silver, cash and debts, with help in Urdu and a table for 1 to 10 tola."
          :meta="$meta" :urdu-font="true" :breadcrumbs="['Ramadan Calendar' => route('ramadan.index'), 'Zakat calculator' => null]">
    <div class="mx-auto max-w-3xl px-4 py-8" x-data="zakat(@js($hasRates ? $rates : null))">
        <h1 class="text-3xl font-bold">Zakat Calculator Pakistan 2027</h1>
        <p class="mt-1 text-lg text-slate-600">Gold by tola, silver, cash and savings, in rupees</p>
        @if ($hasRates)
            <p class="mt-3 rounded-xl bg-sun-50 px-4 py-3 leading-relaxed text-slate-800">Prices filled in: 24 karat gold <strong>Rs {{ number_format($rates['gold']) }}</strong> and silver <strong>Rs {{ number_format($rates['silver']) }}</strong> a tola, checked {{ \Carbon\Carbon::parse($rates['checked'])->format('j F Y') }}. Nisab today on silver: <strong>Rs {{ number_format(52.5 * $rates['silver']) }}</strong>. If your jeweller's rate is different, change it below.</p>
        @endif
        <p class="mt-3 leading-relaxed text-slate-700">Fill in what you own today. @unless ($hasRates) Ask your jeweller or check a gold rate site for today's price per tola. @endunless Everything is worked out on your own device.</p>
        <button type="button" @click="example()" class="mt-3 rounded-full border border-slate-300 px-4 py-1.5 text-sm hover:bg-slate-50">Try an example</button>
        <p class="mt-2 font-urdu text-xl leading-loose text-slate-800" dir="rtl" lang="ur">آج کی قیمت لکھیں، پھر اپنا سونا، چاندی اور رقم درج کریں۔ زکوٰۃ خود بخود نکل آئے گی۔</p>
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div class="space-y-4">
                <fieldset class="rounded-xl border border-slate-200 bg-white p-4"><legend class="px-1 font-semibold">Gold and silver</legend>
                    <label class="block text-sm font-medium">Weights in
                        <select x-model="unit" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base"><option value="tola">Tola</option><option value="gram">Grams</option></select></label>
                    <label class="mt-3 block text-sm font-medium">Purity of your gold<span class="block font-urdu text-base leading-loose text-slate-600" dir="rtl" lang="ur">آپ کا سونا کتنے قیراط کا ہے</span>
                        <select x-model="karat" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base"><option value="24">24 karat</option><option value="22">22 karat</option><option value="21">21 karat</option><option value="18">18 karat</option></select></label>
                    @foreach ([['gold', 'Gold you own', 'آپ کا سونا'], ['goldRate', '24 karat gold price per tola today (Rs)', 'آج 24 قیراط سونے کی فی تولہ قیمت'], ['silver', 'Silver you own', 'آپ کی چاندی'], ['silverRate', 'Silver price per tola today (Rs)', 'آج چاندی کی فی تولہ قیمت']] as [$k, $l, $ur])
                        <label class="mt-3 block text-sm font-medium">{{ $l }}<span class="block font-urdu text-base leading-loose text-slate-600" dir="rtl" lang="ur">{{ $ur }}</span><input x-model="v.{{ $k }}" inputmode="decimal" autocomplete="off" placeholder="0" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base"></label>
                    @endforeach
                </fieldset>
                <fieldset class="rounded-xl border border-slate-200 bg-white p-4"><legend class="px-1 font-semibold">Money (Rs)</legend>
                    @foreach ($have as [$k, $l, $ur])
                        <label class="mt-3 block text-sm font-medium first:mt-0">{{ $l }}<span class="block font-urdu text-base leading-loose text-slate-600" dir="rtl" lang="ur">{{ $ur }}</span><input x-model="v.{{ $k }}" inputmode="decimal" autocomplete="off" placeholder="0" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base"></label>
                    @endforeach
                    <label class="mt-3 block text-sm font-medium">Debts and bills due now (taken off)<span class="block font-urdu text-base leading-loose text-slate-600" dir="rtl" lang="ur">ابھی ادا کرنے والے قرض اور بل</span><input x-model="v.debt" inputmode="decimal" autocomplete="off" placeholder="0" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base"></label>
                </fieldset>
            </div>
            <div>
                <div class="rounded-2xl bg-navy-700 p-6 text-white md:sticky md:top-24" aria-live="polite">
                    <label class="block text-sm">Compare with the nisab of
                        <select x-model="base" class="mt-1 w-full rounded-xl border border-white/30 bg-navy-700 px-3 py-2 text-base text-white"><option value="silver">Silver: 52.5 tola</option><option value="gold">Gold: 7.5 tola</option></select></label>
                    <p class="mt-4 text-sm text-white/80">Nisab today <span class="font-urdu" lang="ur" dir="rtl">نصاب</span></p><p class="text-xl font-bold" x-text="nisab ? rs(nisab) : 'Enter the ' + base + ' price'"></p>
                    <p class="mt-3 text-sm text-white/80">Your zakatable wealth</p><p class="text-xl font-bold" x-text="rs(total)"></p>
                    <p class="mt-3 text-sm text-white/80">Zakat to pay (2.5%) <span class="font-urdu" lang="ur" dir="rtl">واجب زکوٰۃ</span></p><p class="text-4xl font-bold text-sun-400" x-text="nisab && total >= nisab ? rs(total * 0.025) : 'Rs 0'"></p>
                    <p class="mt-3 text-sm" x-text="message"></p>
                </div>
            </div>
        </div>
        <h2 class="mt-10 text-xl font-bold">Zakat on 1 to 10 tola of gold</h2>
        <p class="mt-2 leading-relaxed text-slate-700" x-show="!n('goldRate')">The rupee column uses an <strong>example price of Rs 400,000 a tola</strong>, not today's price. Type today's price above and the table changes.</p>
        <p class="mt-2 leading-relaxed text-slate-700" x-show="n('goldRate')" x-cloak>The rupee column uses the price and karat you entered above.</p>
        <div class="mt-3 overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="w-full text-left">
                <caption class="sr-only">Zakat on 1 to 10 tola of gold</caption>
                <thead class="bg-slate-50 text-sm"><tr><th class="px-4 py-2" scope="col">Gold</th><th class="px-4 py-2" scope="col">Zakat in gold</th><th class="px-4 py-2" scope="col">Zakat in rupees</th></tr></thead>
                <tbody>
                    @foreach ([1, 2, 3, 4, 5, 6, 7, 7.5, 8, 9, 10] as $t)
                        <tr class="border-t border-slate-100"><th class="px-4 py-2 font-medium" scope="row">{{ $t }} tola</th><td class="px-4 py-2">{{ number_format($t * 11.6638 * 0.025, 2) }} g</td><td class="px-4 py-2" x-text="rs({{ $t }} * (n('goldRate') || 400000) * (n('goldRate') ? karat / 24 : 1) * 0.025)">Rs {{ number_format($t * 400000 * 0.025) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-3 leading-relaxed text-slate-700">If gold is the only thing you own that zakat is due on, zakat starts at 7.5 tola. If you also have cash, silver or goods to sell, many scholars in Pakistan add them together and use the silver nisab, so zakat can be due on less gold.</p>
        <p class="mt-2 font-urdu text-xl leading-loose text-slate-800" dir="rtl" lang="ur">اگر آپ کے پاس صرف سونا ہے تو زکوٰۃ ساڑھے سات تولہ سے شروع ہوتی ہے۔ اگر ساتھ نقد رقم، چاندی یا تجارت کا مال بھی ہے تو بہت سے علماء سب کو ملا کر چاندی کے نصاب سے حساب کرتے ہیں۔</p>

        <section class="prose-page mt-10" id="bank-deduction">
            <h2>Zakat taken by your bank on 1 Ramadan</h2>
            <p>On the first day of Ramadan, expected on {{ $start->format('l j F Y') }}, banks deduct 2.5% from savings and profit and loss sharing accounts. Only the balance on that one day counts, and only if it is at or above the nisab the federal government announces a few days before Ramadan. For Ramadan {{ config('zakat.bank_nisab_year') }} it was <strong>Rs {{ number_format(config('zakat.bank_nisab')) }}</strong>. The 2027 figure is not out yet.</p>
            <ul>
                <li>The bank takes 2.5% of the whole balance, not only the part above the nisab.</li>
                <li>It covers money in those accounts only. Work out zakat on your gold, silver, cash at home and business stock with the calculator above, and take off what the bank already deducted.</li>
                <li>To stop the deduction, for example if your fiqh does not accept it or you pay zakat yourself, give your branch a signed <strong>Zakat Declaration Form CZ-50</strong>, the original or a copy attested by a notary. Banks ask for it at least 30 days before the deduction date, so for Ramadan 2027 aim for <strong>{{ $cz50->format('j F Y') }}</strong> or earlier. Check the exact date with your branch.</li>
            </ul>
            <p class="font-urdu text-xl leading-loose" dir="rtl" lang="ur">یکم رمضان کو بینک سیونگ اور پی ایل ایس اکاؤنٹس سے ڈھائی فیصد زکوٰۃ کاٹتے ہیں، اگر اس دن رقم حکومت کے اعلان کردہ نصاب کے برابر یا زیادہ ہو۔ کٹوتی روکنے کے لیے زکوٰۃ ڈیکلریشن فارم سی زیڈ-50 کٹوتی کی تاریخ سے کم از کم 30 دن پہلے اپنی برانچ میں جمع کرائیں۔</p>
            <p class="text-sm">Sources: <a href="https://www.geo.tv/latest/651314-ramadan-2026-govt-announces-zakat-nisab-heres-what-you-need-to-know">Geo News on the 2026 nisab</a> and <a href="https://www.abl.com/zakat-on-bank-deposits-pakistan/">Allied Bank's guide to zakat on deposits</a>.</p>

            <h2>A worked example</h2>
            <p>Say you own 5 tola of 22 karat gold, Rs 300,000 in the bank and Rs 50,000 at home, and owe Rs 20,000 on a bill due now. With gold at Rs 400,000 and silver at Rs 5,000 a tola (example prices, not today's), your gold is worth 5 × 22/24 × 400,000 = Rs 1,833,333. Add the cash and take off the bill: Rs 2,163,333. That is above the silver nisab of Rs 262,500, so the zakat is 2.5%, about Rs 54,083. Press <em>Try an example</em> to see it in the calculator.</p>

            <h2>What to count</h2>
            <ul>
                <li>Count gold, silver, cash, savings and goods you bought to sell.</li>
                <li>Leave out your home, car, furniture, clothes and the tools of your work.</li>
                <li>For jewellery, count the weight of the gold, not the stones. Pick its karat above. If you own pieces of different karat, work out each one and add the results.</li>
                <li>The gold option suits someone who owns only gold. With a mix of gold and cash, many scholars in Pakistan use the silver nisab.</li>
                <li>Zakat is due after your wealth has stayed at or above the nisab across a lunar year.</li>
            </ul>
            <p>This page does the arithmetic. Scholars differ on some items, such as jewellery that is worn, long-term loans and pension funds, so ask one you trust about your own case.</p>
        </section>
        <x-link-chips class="mt-6" :links="[[route('ramadan.index'), 'Ramadan calendar 2027'], [route('ramadan.dua'), 'Sehri and iftar dua'], [route('duas.index'), 'Duas with sources']]" />
    </div>
    <script>
        window.zakat = (rates) => ({
            unit: 'tola', base: 'silver', karat: '24', v: { gold: '', goldRate: rates ? String(rates.gold) : '', silver: '', silverRate: rates ? String(rates.silver) : '', cash: '', trade: '', invest: '', owed: '', debt: '' },
            example() { this.unit = 'tola'; this.base = 'silver'; this.karat = '22'; Object.assign(this.v, { gold: '5', goldRate: '400000', silver: '', silverRate: '5000', cash: '350000', trade: '', invest: '', owed: '', debt: '20000' }); },
            n(k) { return Math.max(0, parseFloat(String(this.v[k]).replace(/[,\s]/g, '')) || 0); },
            tola(k) { return this.n(k) / (this.unit === 'gram' ? 11.6638 : 1); },
            rs(x) { return 'Rs ' + Math.round(x).toLocaleString('en-PK'); },
            get nisab() { return this.base === 'silver' ? 52.5 * this.n('silverRate') : 7.5 * this.n('goldRate'); },
            get total() { return Math.max(0, this.tola('gold') * this.karat / 24 * this.n('goldRate') + this.tola('silver') * this.n('silverRate') + this.n('cash') + this.n('trade') + this.n('invest') + this.n('owed') - this.n('debt')); },
            get message() {
                if (this.n('gold') && !this.n('goldRate')) return 'Add the gold price so your gold is counted.';
                if (this.n('silver') && !this.n('silverRate')) return 'Add the silver price so your silver is counted.';
                if (!this.nisab) return 'The nisab needs today\'s price.';
                return this.total >= this.nisab ? 'You are above the nisab. Zakat is due if a lunar year has passed.' : 'You are below the nisab, so no zakat is due today.';
            },
        });
    </script>
</x-layout>
