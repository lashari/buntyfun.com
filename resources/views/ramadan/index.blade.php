@php use App\Content\Ramadan; $first = \Carbon\Carbon::parse(Ramadan::START); $eid = \Carbon\Carbon::parse(Ramadan::EID); @endphp
<x-layout title="Ramadan Calendar 2027 Pakistan: Sehri & Iftar Time by City | BuntyFun"
          description="Ramadan 2027 calendar for Pakistan with sehri and iftar times for Karachi, Lahore, Islamabad and five more cities. Free to print or share."
          :meta="$meta" :urdu-font="true" :og-image="asset('images/pictures/ramadan-mubarak-images/family-ramadan.jpg')" :breadcrumbs="['Ramadan Calendar' => null]">
    <div class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="text-3xl font-bold">Ramadan Calendar 2027 Pakistan</h1>
        <p class="mt-3 leading-relaxed text-slate-700">@if (Ramadan::CONFIRMED) The first fast is on {{ $first->format('l j F Y') }}. @else The first fast is expected on <strong>Monday 8 or Tuesday 9 February 2027</strong>. The Ruet-e-Hilal Committee announces the date after the moon is sighted. This calendar counts from {{ $first->format('j F') }} and will be corrected the same night if needed. @endif Eid ul-Fitr is expected around {{ $eid->format('l j F') }}.</p>

        <h2 class="mt-8 text-xl font-bold">Choose your city</h2>
        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach (Ramadan::CITIES as $slug => $c)
                <a href="{{ route('ramadan.city', $slug) }}" class="rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm transition hover:shadow-md"><span class="block font-semibold">{{ $c['name'] }}</span><span class="block font-urdu text-lg leading-loose text-slate-600" dir="rtl" lang="ur">{{ $c['ur'] }}</span></a>
            @endforeach
        </div>

        <h2 class="mt-10 text-xl font-bold">First day times in every city</h2>
        <p class="mt-1 text-sm text-slate-600">{{ $first->format('l j F Y') }}, 1 Ramadan 1448.</p>
        <div class="mt-3 overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-sm"><tr><th class="px-4 py-2" scope="col">City</th><th class="px-4 py-2" scope="col">Sehri ends</th><th class="px-4 py-2" scope="col">Iftar</th></tr></thead>
                <tbody>
                    @foreach (Ramadan::CITIES as $slug => $c)
                        @php($d = Ramadan::days($slug)[0])
                        <tr class="border-t border-slate-100"><th class="px-4 py-2 font-medium" scope="row"><a href="{{ route('ramadan.city', $slug) }}" class="text-navy-600 underline">{{ $c['name'] }}</a></th><td class="px-4 py-2">{{ $d['sehri'] }}</td><td class="px-4 py-2">{{ $d['iftar'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <section class="prose-page mt-10">
            <h2>Before you use these times</h2>
            <p>The times are calculated for the centre of each city. Sehri ends when Fajr begins and iftar is at sunset. We round sehri down and iftar up to the full minute. Tall buildings, hills and distance can change them slightly, so follow your local mosque if its timetable differs.</p>
            <p>Followers of Fiqh Jafria usually break the fast some minutes after sunset. Please use your own timetable.</p>
        </section>
        <h2 class="mt-10 text-lg font-bold">Good next</h2>
        <x-link-chips class="mt-3" :links="[[route('fun.show', 'ramadan-countdown'), 'Ramadan countdown'], [route('ramadan.dua'), 'Sehri and iftar dua'], [route('pictures.show', 'ramadan-mubarak-images'), 'Ramadan Mubarak images'], [route('messages.page', 'ramadan-mubarak-messages'), 'Ramadan messages'], [route('zakat'), 'Zakat calculator'], [route('islamic.calendar'), 'Islamic calendar']]" />
    </div>
</x-layout>
