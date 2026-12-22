<x-layout title="Sehri and Iftar Dua in Arabic, English & Urdu with Source | BuntyFun"
          description="The iftar dua with its hadith source, the words people say at sehri, and an honest note on which of them are reported from the Prophet ﷺ."
          :meta="$meta" :urdu-font="true" :quran-font="true" :og-image="asset('images/pictures/ramadan-mubarak-images/iftar-dua.jpg')" :breadcrumbs="['Ramadan Calendar' => route('ramadan.index'), 'Sehri and iftar dua' => null]">
    <div class="mx-auto max-w-3xl px-4 py-8">
        <h1 class="text-3xl font-bold">Sehri and Iftar Dua</h1>
        <p class="mt-3 leading-relaxed text-slate-700">Two moments of the fast, and the words that go with them. For each one we say where the words come from.</p>

        <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="text-xl font-bold">Iftar dua</h2>
            @if ($iftar)
                <p class="mt-4 text-center text-3xl leading-loose" dir="rtl" lang="ar">{{ $iftar->arabic }}</p>
            @else
                <p class="mt-4 text-center text-3xl leading-loose" dir="rtl" lang="ar">ذَهَبَ الظَّمَأُ وَابْتَلَّتِ الْعُرُوقُ وَثَبَتَ الْأَجْرُ إِنْ شَاءَ اللَّهُ</p>
            @endif
            <p class="mt-3 italic text-slate-600">Dhahabaz-zama'u wabtallatil-'uruqu wa thabatal-ajru in sha' Allah</p>
            <p class="mt-2 text-slate-800">The thirst is gone, the veins are moistened and the reward is certain, if Allah wills.</p>
            <p class="mt-2 text-sm text-slate-600">Source: Sunan Abi Dawud 2357, graded hasan. <a href="{{ url('/duas/breaking-fast') }}" class="text-navy-600 underline">Listen and see the Urdu translation</a></p>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="text-xl font-bold">The other well-known iftar dua</h2>
            <p class="mt-4 text-center text-3xl leading-loose" dir="rtl" lang="ar">اللَّهُمَّ لَكَ صُمْتُ وَعَلَى رِزْقِكَ أَفْطَرْتُ</p>
            <p class="mt-3 italic text-slate-600">Allahumma laka sumtu wa 'ala rizqika aftartu</p>
            <p class="mt-2 text-slate-800">O Allah, for You I fasted, and with Your provision I break my fast.</p>
            <p class="mt-2 text-sm text-slate-600">Source: Sunan Abi Dawud, through a chain with a missing link (mursal). Many scholars still accept saying it. The longer version printed on many calendars adds words from other narrations.</p>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="text-xl font-bold">Sehri: the intention for the fast</h2>
            <p class="mt-4 text-center text-3xl leading-loose" dir="rtl" lang="ar">وَبِصَوْمِ غَدٍ نَوَيْتُ مِنْ شَهْرِ رَمَضَانَ</p>
            <p class="mt-3 italic text-slate-600">Wa bi-sawmi ghadin nawaytu min shahri Ramadan</p>
            <p class="mt-2 text-slate-800">I intend to fast tomorrow in the month of Ramadan.</p>
            <p class="mt-2 text-sm text-slate-600">This sentence is popular in South Asia, but we did not find it reported in hadith. The intention is in the heart: getting up for sehri in order to fast is already an intention.</p>
        </section>

        <h2 class="mt-10 text-lg font-bold">Good next</h2>
        <x-link-chips class="mt-3" :links="[[route('ramadan.index'), 'Sehri and iftar times by city'], [route('duas.index'), 'All duas with sources'], [route('pictures.show', 'ramadan-mubarak-images'), 'Ramadan images with dua'], [route('zakat'), 'Zakat calculator']]" />
    </div>
</x-layout>
