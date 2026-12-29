@php use App\Content\Ramadan; @endphp
<x-layout :title="'Ramadan Calendar 2027 '.$c['name'].': Sehri & Iftar Time Today | BuntyFun'"
          :description="'Sehri and iftar time today in '.$c['name'].', and all 30 days of Ramadan 2027. First fast: sehri ends '.$days[0]['sehri'].', iftar '.$days[0]['iftar'].'. Free to print.'"
          :meta="$meta" :urdu-font="true" :og-image="asset('images/pictures/ramadan-mubarak-images/family-ramadan.jpg')" :breadcrumbs="['Ramadan Calendar' => route('ramadan.index'), $c['name'] => null]">
    <style>@media print { header, footer, nav, .no-print, .adsbygoogle, details, section[aria-labelledby], main ~ * { display: none !important; } body { font-size: 13px; } h1 { font-size: 22px !important; } #cal td, #cal th { padding: 1px 10px !important; color: #000 !important; } h2 { display: none !important; } @page { margin: 10mm; } } #cal td { white-space: nowrap; }</style>
    <div class="mx-auto max-w-3xl px-4 py-8" x-data="{ f: 'h', today: new Intl.DateTimeFormat('en-CA', { timeZone: 'Asia/Karachi' }).format(new Date()) }" @ram-fiqah.window="f = $event.detail">
        <h1 class="text-3xl font-bold">Ramadan Calendar 2027 {{ $c['name'] }}</h1>
        <p class="mt-2 font-urdu text-2xl leading-loose text-orange-700" dir="rtl" lang="ur">{{ $c['ur'] }}: سحری اور افطار کے اوقات</p>
        <p class="mt-2 leading-relaxed text-slate-700">@unless (Ramadan::CONFIRMED) Counted from {{ $days[0]['date']->format('j F') }}, the expected first fast. If the moon is seen a day earlier or later, the date and its times stay correct; only the roza number moves. @endunless {{ $c['note'] }}</p>
        @include('ramadan.partials.today', ['cities' => [$city => $c]])
        <div class="no-print mt-4 flex flex-wrap justify-center gap-2 text-sm font-semibold">
            <button type="button" onclick="window.print()" class="rounded-full bg-brand-600 px-4 py-2 text-white hover:bg-brand-700">Print or save as PDF</button>
        </div>
        <p x-show="f === 'j'" x-cloak class="mt-5 text-center font-bold">Fiqa Jafria times</p>
        <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table id="cal" class="w-full text-left">
                <caption class="sr-only">Sehri and iftar times in {{ $c['name'] }}, Ramadan 2027</caption>
                <thead class="bg-navy-700 text-sm text-white"><tr><th class="px-2 py-2 sm:px-3" scope="col">Roza</th><th class="px-2 py-2 sm:px-3" scope="col">Date</th><th class="px-2 py-2 sm:px-3" scope="col">Sehri ends</th><th class="px-2 py-2 sm:px-3" scope="col">Iftar</th></tr></thead>
                <tbody>
                    @foreach ($days as $d)
                        @php([$js, $ji] = Ramadan::jafria($city, $d['min']))
                        <tr class="border-t border-slate-100" :class="today === '{{ $d['date']->format('Y-m-d') }}' ? 'bg-brand-100 font-bold' : ''"><th class="px-2 py-2 sm:px-3" scope="row">{{ $d['roza'] }}</th><td class="px-2 py-2 sm:px-3">{{ $d['date']->format('D j M') }}</td><td class="px-2 py-2 sm:px-3" x-text="f === 'j' ? '{{ Ramadan::clock($js) }}' : '{{ $d['sehri'] }}'">{{ $d['sehri'] }}</td><td class="px-2 py-2 sm:px-3" x-text="f === 'j' ? '{{ Ramadan::clock($ji) }}' : '{{ $d['iftar'] }}'">{{ $d['iftar'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-sm text-slate-600">Calculated times: Fajr at 18° (University of Islamic Sciences, Karachi) and sunset. Stop eating a few minutes early to be safe, and follow your local mosque if its timetable differs. Day 30 is needed only if Eid is not announced on the evening of day 29.</p>
        <div class="no-print">
            @php([$js, $ji] = Ramadan::jafria($city, Ramadan::timesOn($city, \Carbon\CarbonImmutable::now('Asia/Karachi')))) @php([$fs, $fi] = Ramadan::jafria($city, $days[0]['min']))
            <h2 class="mt-10 text-lg font-bold">Fiqa Jafria sehri and iftar time in {{ $c['name'] }}</h2>
            <p class="mt-2 font-urdu text-xl leading-loose text-orange-700" dir="rtl" lang="ur">فقہ جعفریہ: {{ $c['ur'] }} میں سحری اور افطار کا وقت</p>
            <p class="mt-2 leading-relaxed text-slate-700">Today sehri ends at <strong>{{ Ramadan::clock($js) }}</strong> and iftar is at <strong>{{ Ramadan::clock($ji) }}</strong>. On the first fast, {{ $days[0]['date']->format('j F') }}, sehri ends at {{ Ramadan::clock($fs) }} and iftar is at {{ Ramadan::clock($fi) }}. Choose “Fiqa Jafria” in the box at the top and the 30-day table, the print and the picture change too.</p>
            <p class="mt-2 text-sm text-slate-600">Sehri is {{ Ramadan::JAFRIA_SEHRI }} minutes before and iftar {{ Ramadan::jafriaIftar($city) }} minutes after the Hanafi time shown on this page. Timetables differ by a few minutes, so follow your imambargah if its time is different.</p>

            <h2 class="mt-10 text-lg font-bold">How the fast changes in {{ $c['name'] }}</h2>
            <p class="mt-2 leading-relaxed text-slate-700">The first fast is about {{ Ramadan::length($compare['first']) }} long, from the end of sehri to iftar. By day 30 it is {{ Ramadan::length($compare['last']) }}, because the days grow longer towards March. Sehri ends earlier and iftar comes later as the month goes on.</p>
            <p class="mt-2 leading-relaxed text-slate-700">Compared with {{ $c['name'] }} on the first day, iftar is @foreach ($compare['far'] as $x){{ $loop->first ? '' : ($loop->last ? ' and ' : ', ') }}{{ $x['di'] === 0 ? 'at the same time' : Ramadan::gap($x['di']) }} in {{ $x['name'] }}@endforeach. Do not use another city's timetable.</p>

            <h2 class="mt-8 text-lg font-bold">Sehri and iftar near {{ $c['name'] }}, first day (Hanafi)</h2>
            <div class="mt-3 overflow-x-auto rounded-xl border border-slate-200 bg-white">
                <table class="w-full text-left text-sm">
                    <caption class="sr-only">First day sehri and iftar in other places, compared with {{ $c['name'] }}</caption>
                    <thead class="bg-navy-700 text-sm text-white"><tr><th class="px-2 py-2 sm:px-3" scope="col">Place</th><th class="px-2 py-2 sm:px-3" scope="col">Sehri ends</th><th class="px-2 py-2 sm:px-3" scope="col">Iftar</th></tr></thead>
                    <tbody>
                        @foreach ($compare['near'] as $x)
                            <tr class="border-t border-slate-100"><th class="px-2 py-2 sm:px-3" scope="row">{{ $x['name'] }}</th><td class="px-2 py-2 sm:px-3">{{ $x['sehri'] }} <span class="text-slate-600">({{ Ramadan::gap($x['ds']) }})</span></td><td class="px-2 py-2 sm:px-3">{{ $x['iftar'] }} <span class="text-slate-600">({{ Ramadan::gap($x['di']) }})</span></td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <h2 class="mt-10 text-lg font-bold">Other cities</h2>
            <x-link-chips class="mt-3" :links="collect(Ramadan::CITIES)->except($city)->map(fn ($x, $k) => [route('ramadan.city', $k), $x['name']])->values()->all()" />
            <h2 class="mt-8 text-lg font-bold">Good next</h2>
            <x-link-chips class="mt-3" :links="[[route('fun.show', 'ramadan-planner'), 'Ramadan planner with these times'], [route('ramadan.dua'), 'Sehri and iftar dua'], [route('pictures.show', 'ramadan-mubarak-images'), 'Ramadan Mubarak images'], [route('fun.show', 'ramadan-countdown'), 'Ramadan countdown'], [route('zakat'), 'Zakat calculator']]" />
        </div>
    </div>
</x-layout>
