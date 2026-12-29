@php use App\Content\Ramadan; $first = \Carbon\Carbon::parse(Ramadan::START); $eid = \Carbon\Carbon::parse(Ramadan::EID); $groups = Ramadan::provinces(); $all = array_merge(...array_values($groups)); $today = \Carbon\CarbonImmutable::now('Asia/Karachi'); $in = Ramadan::inRamadan(); $firstShort = $first->format('j M'); @endphp
<x-layout :title="'Ramadan Calendar 2027 Pakistan: Sehri & Iftar, '.count($all).' Cities | BuntyFun'"
          :description="'Sehri and iftar time today in '.count($all).' cities of Pakistan, and the full Ramadan 2027 timetable. Pick your city for a countdown and a WhatsApp picture.'"
          :meta="$meta" :urdu-font="true" :og-image="asset('images/pictures/ramadan-mubarak-images/family-ramadan.jpg')" :breadcrumbs="['Ramadan Calendar' => null]">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-3xl font-bold">Ramadan Calendar 2027 Pakistan</h1>
        <p class="mt-3 leading-relaxed text-slate-700">@if (Ramadan::CONFIRMED) The first fast is on {{ $first->format('l j F Y') }}. @else The first fast is expected on <strong>Monday 8 or Tuesday 9 February 2027</strong>. The Ruet-e-Hilal Committee announces the date after the moon is sighted. This calendar counts from {{ $first->format('j F') }} and will be corrected the same night if needed. @endif Eid ul-Fitr is expected around {{ $eid->format('l j F') }}.</p>

        @include('ramadan.partials.today', ['cities' => $all, 'groups' => $groups])

        <h2 class="mt-8 text-xl font-bold">Calendars to print</h2>
        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach (Ramadan::CITIES as $slug => $c)
                <a href="{{ route('ramadan.city', $slug) }}" class="rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm transition hover:shadow-md"><span class="block font-semibold">{{ $c['name'] }}</span><span class="block font-urdu text-lg leading-loose text-slate-600" dir="rtl" lang="ur">{{ $c['ur'] }}</span></a>
            @endforeach
        </div>

        <h2 class="mt-10 text-xl font-bold">Sehri and iftar time today in {{ count($all) }} cities</h2>
        <p class="mt-1 text-sm text-slate-600">{{ $today->format('l j F Y') }}@if ($in), {{ (int) $first->diffInDays($today->startOfDay()->shiftTimezone('UTC')) + 1 }} Ramadan 1448.@else. Use these times for a nafl or qaza fast today. The small line is the first fast of Ramadan 2027, {{ $first->format('j F') }}.@endif</p>
        <div class="mt-3 overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-sm"><tr><th class="px-4 py-2" scope="col">City</th><th class="px-2 py-2 sm:px-3" scope="col">Sehri ends</th><th class="px-2 py-2 sm:px-3" scope="col">Iftar</th></tr></thead>
                @foreach ($groups as $province => $list)
                <tbody>
                    <tr class="border-t border-slate-100 bg-slate-50"><th class="px-4 py-2 text-sm font-bold" colspan="3" scope="rowgroup">{{ $province }}</th></tr>
                    @foreach ($list as $slug => $c)
                        @php([$s, $i] = Ramadan::timesOn($slug, $today)) @php($d = Ramadan::daysFrom($c['times'])[0])
                        <tr class="border-t border-slate-100"><th class="px-4 py-2 font-medium" scope="row">@isset(Ramadan::CITIES[$slug])<a href="{{ route('ramadan.city', $slug) }}" class="text-navy-600 underline">{{ $c['name'] }}</a>@else{{ $c['name'] }}@endisset</th><td class="px-2 py-2 sm:px-3" style="white-space:nowrap">{{ Ramadan::clock($s) }}@unless ($in)<span class="block text-sm text-slate-600">{{ $firstShort }}: {{ substr($d['sehri'], 0, -3) }}</span>@endunless</td><td class="px-2 py-2 sm:px-3" style="white-space:nowrap">{{ Ramadan::clock($i) }}@unless ($in)<span class="block text-sm text-slate-600">{{ $firstShort }}: {{ substr($d['iftar'], 0, -3) }}</span>@endunless</td></tr>
                    @endforeach
                </tbody>
                @endforeach
            </table>
        </div>
        <section class="prose-page mt-10">
            <h2>Before you use these times</h2>
            <p>The times are calculated for the centre of each city. Sehri ends when Fajr begins and iftar is at sunset. We round sehri down and iftar up to the full minute. In mountain valleys the sun can set behind the hills earlier than the time shown, so wait for the time given by your local mosque. Tall buildings and distance can change them slightly, so follow your local mosque if its timetable differs.</p>
            <p>Followers of Fiqh Jafria usually break the fast some minutes after sunset. Please use your own timetable.</p>
        </section>
        <h2 class="mt-10 text-lg font-bold">Good next</h2>
        <x-link-chips class="mt-3" :links="[[route('fun.show', 'ramadan-planner'), 'Ramadan planner'], [route('fun.show', 'ramadan-bingo'), 'Ramadan bingo'], [route('fun.show', 'ramadan-countdown'), 'Ramadan countdown'], [route('ramadan.dua'), 'Sehri and iftar dua'], [route('pictures.show', 'ramadan-mubarak-images'), 'Ramadan Mubarak images'], [route('messages.page', 'ramadan-mubarak-messages'), 'Ramadan messages'], [route('zakat'), 'Zakat calculator'], [route('islamic.calendar'), 'Islamic calendar']]" />
    </div>
</x-layout>
