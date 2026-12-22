@php use App\Content\Ramadan; $share = "Ramadan 2027 {$c['name']}: sehri and iftar times ".route('ramadan.city', $city); @endphp
<x-layout :title="'Ramadan Calendar 2027 '.$c['name'].': Sehri & Iftar Time | BuntyFun'"
          :description="'Sehri and iftar time in '.$c['name'].' for all 30 days of Ramadan 2027. First day: sehri ends '.$days[0]['sehri'].', iftar '.$days[0]['iftar'].'. Print or share it free.'"
          :meta="$meta" :urdu-font="true" :og-image="asset('images/pictures/ramadan-mubarak-images/family-ramadan.jpg')" :breadcrumbs="['Ramadan Calendar' => route('ramadan.index'), $c['name'] => null]">
    <style>@media print { header, footer, nav, .no-print, .adsbygoogle, details, section[aria-labelledby], main ~ * { display: none !important; } body { font-size: 13px; } h1 { font-size: 22px !important; } #cal td, #cal th { padding: 1px 10px !important; color: #000 !important; } h2 { display: none !important; } @page { margin: 10mm; } } #cal td { white-space: nowrap; }</style>
    <div class="mx-auto max-w-3xl px-4 py-8" x-data="{ today: new Intl.DateTimeFormat('en-CA', { timeZone: 'Asia/Karachi' }).format(new Date()) }">
        <h1 class="text-3xl font-bold">Ramadan Calendar 2027 {{ $c['name'] }}</h1>
        <p class="mt-2 font-urdu text-2xl leading-loose text-orange-700" dir="rtl" lang="ur">{{ $c['ur'] }}: سحری اور افطار کے اوقات</p>
        <p class="mt-2 leading-relaxed text-slate-700">@unless (Ramadan::CONFIRMED) Counted from {{ $days[0]['date']->format('j F') }}, the expected first fast. If the moon is seen a day earlier or later, the date and its times stay correct; only the roza number moves. @endunless {{ $c['note'] }}</p>
        <div class="no-print mt-4 flex flex-wrap gap-2 text-sm font-semibold">
            <button type="button" onclick="window.print()" class="rounded-full bg-brand-600 px-4 py-2 text-white hover:bg-brand-700">Print or save as PDF</button>
            <a href="https://wa.me/?text={{ rawurlencode($share) }}" target="_blank" rel="noopener" class="rounded-full bg-sea-700 px-4 py-2 text-white">Send on WhatsApp</a>
        </div>
        <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table id="cal" class="w-full text-left">
                <caption class="sr-only">Sehri and iftar times in {{ $c['name'] }}, Ramadan 2027</caption>
                <thead class="bg-navy-700 text-sm text-white"><tr><th class="px-2 py-2 sm:px-3" scope="col">Roza</th><th class="px-2 py-2 sm:px-3" scope="col">Date</th><th class="px-2 py-2 sm:px-3" scope="col">Sehri ends</th><th class="px-2 py-2 sm:px-3" scope="col">Iftar</th></tr></thead>
                <tbody>
                    @foreach ($days as $d)
                        <tr class="border-t border-slate-100" :class="today === '{{ $d['date']->format('Y-m-d') }}' ? 'bg-brand-100 font-bold' : ''"><th class="px-2 py-2 sm:px-3" scope="row">{{ $d['roza'] }}</th><td class="px-2 py-2 sm:px-3">{{ $d['date']->format('D j M') }}</td><td class="px-2 py-2 sm:px-3">{{ $d['sehri'] }}</td><td class="px-2 py-2 sm:px-3">{{ $d['iftar'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-sm text-slate-600">Calculated times: Fajr at 18° (University of Islamic Sciences, Karachi) and sunset. Stop eating a few minutes early to be safe, and follow your local mosque if its timetable differs. Day 30 is needed only if Eid is not announced on the evening of day 29.</p>
        <div class="no-print">
            <h2 class="mt-10 text-lg font-bold">Other cities</h2>
            <x-link-chips class="mt-3" :links="collect(Ramadan::CITIES)->except($city)->map(fn ($x, $k) => [route('ramadan.city', $k), $x['name']])->values()->all()" />
            <h2 class="mt-8 text-lg font-bold">Good next</h2>
            <x-link-chips class="mt-3" :links="[[route('ramadan.dua'), 'Sehri and iftar dua'], [route('pictures.show', 'ramadan-mubarak-images'), 'Ramadan Mubarak images'], [route('fun.show', 'ramadan-countdown'), 'Ramadan countdown'], [route('zakat'), 'Zakat calculator']]" />
        </div>
    </div>
</x-layout>
