<x-layout title="Sehri & Iftar Dua: Roza Rakhne aur Kholne ki Dua in Urdu | BuntyFun"
          description="Roza rakhne ki dua and roza kholne ki dua in Arabic, Urdu and English, with the source of each one, and the niyat for nafl and qaza fasts."
          :meta="$meta" :urdu-font="true" :quran-font="true" :og-image="asset('images/pictures/ramadan-mubarak-images/iftar-dua.jpg')" :breadcrumbs="['Ramadan Calendar' => route('ramadan.index'), 'Sehri and iftar dua' => null]">
    <div class="mx-auto max-w-3xl px-4 py-8">
        <h1 class="text-3xl font-bold">Sehri and Iftar Dua</h1>
        <p class="mt-3 leading-relaxed text-slate-700">The words for keeping a fast (roza rakhne ki dua) and for opening it (roza kholne ki dua), in Arabic, Urdu and English. For each one we say where the words come from.</p>
        <p class="mt-2 font-urdu text-xl leading-loose text-orange-700" dir="rtl" lang="ur">روزہ رکھنے اور روزہ کھولنے کی دعا</p>

        <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="text-xl font-bold">Iftar dua (roza kholne ki dua)</h2>
            @if ($iftar)
                <p class="mt-4 text-center text-3xl leading-loose" dir="rtl" lang="ar">{{ $iftar->arabic }}</p>
            @else
                <p class="mt-4 text-center text-3xl leading-loose" dir="rtl" lang="ar">ذَهَبَ الظَّمَأُ وَابْتَلَّتِ الْعُرُوقُ وَثَبَتَ الْأَجْرُ إِنْ شَاءَ اللَّهُ</p>
            @endif
            <p class="mt-3 italic text-slate-600">Dhahabaz-zama'u wabtallatil-'uruqu wa thabatal-ajru in sha' Allah</p>
            <p class="mt-2 text-slate-800">The thirst is gone, the veins are moistened and the reward is certain, if Allah wills.</p>
            <p class="mt-2 text-xl leading-loose font-urdu text-slate-800" dir="rtl" lang="ur">{{ $iftar?->translation_ur ?: 'پیاس بجھ گئی، رگیں تر ہو گئیں اور ان شاء اللہ اجر ثابت ہو گیا۔' }}</p>
            <p class="mt-2 text-sm text-slate-600">Source: Sunan Abi Dawud 2357, graded hasan. <a href="{{ url('/duas/breaking-fast') }}" class="text-navy-600 underline">Listen to this dua</a></p>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="text-xl font-bold">The other well-known iftar dua</h2>
            <p class="mt-4 text-center text-3xl leading-loose" dir="rtl" lang="ar">اللَّهُمَّ لَكَ صُمْتُ وَعَلَى رِزْقِكَ أَفْطَرْتُ</p>
            <p class="mt-3 italic text-slate-600">Allahumma laka sumtu wa 'ala rizqika aftartu</p>
            <p class="mt-2 text-slate-800">O Allah, for You I fasted, and with Your provision I break my fast.</p>
            <p class="mt-2 text-xl leading-loose font-urdu text-slate-800" dir="rtl" lang="ur">اے اللہ! میں نے تیرے ہی لیے روزہ رکھا اور تیرے ہی رزق سے افطار کیا۔</p>
            <p class="mt-2 text-sm text-slate-600">Source: Sunan Abi Dawud, through a chain with a missing link (mursal). Many scholars still accept saying it. The longer version printed on many calendars adds words from other narrations.</p>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="text-xl font-bold">Sehri dua (roza rakhne ki dua)</h2>
            <p class="mt-4 text-center text-3xl leading-loose" dir="rtl" lang="ar">وَبِصَوْمِ غَدٍ نَوَيْتُ مِنْ شَهْرِ رَمَضَانَ</p>
            <p class="mt-3 italic text-slate-600">Wa bi-sawmi ghadin nawaytu min shahri Ramadan</p>
            <p class="mt-2 text-slate-800">I intend to fast tomorrow in the month of Ramadan.</p>
            <p class="mt-2 text-xl leading-loose font-urdu text-slate-800" dir="rtl" lang="ur">میں نے ماہِ رمضان کے کل کے روزے کی نیت کی۔</p>
            <p class="mt-2 text-sm text-slate-600">This sentence is popular in South Asia, but we did not find it reported in hadith. The intention is in the heart: getting up for sehri in order to fast is already an intention.</p>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="text-xl font-bold">Niyat for a nafl or qaza fast (without Ramadan)</h2>
            <p class="mt-3 text-slate-800">The sehri sentence above names Ramadan, so it does not fit a fast in Rajab, Shaban or any other month. No fixed Arabic words are needed. Know in your heart which fast you are keeping.</p>
            <ul class="mt-3 list-disc space-y-2 pl-5 text-slate-800">
                <li><strong>Nafl fast:</strong> you can decide in the morning if you have not eaten or drunk since Fajr. The Prophet (peace be upon him) once asked for food, was told there was none, and said he was fasting (Sahih Muslim 1154).</li>
                <li><strong>Qaza fast:</strong> decide before Fajr that you are making up a missed fast.</li>
            </ul>
            <p class="mt-3 text-xl leading-loose font-urdu text-slate-800" dir="rtl" lang="ur">نیت دل کے ارادے کا نام ہے۔ نفل یا قضا روزے کے لیے زبان سے خاص الفاظ کہنا ضروری نہیں۔</p>
            <p class="mt-2 text-sm text-slate-600">Scholars differ on some details, so ask one you trust. <a href="{{ route('ramadan.index') }}" class="text-navy-600 underline">See today's sehri and iftar time in your city</a></p>
        </section>

        <h2 class="mt-10 text-lg font-bold">Good next</h2>
        <x-link-chips class="mt-3" :links="[[route('ramadan.index'), 'Sehri and iftar times by city'], [route('duas.index'), 'All duas with sources'], [route('pictures.show', 'ramadan-mubarak-images'), 'Ramadan images with dua'], [route('zakat'), 'Zakat calculator']]" />
    </div>
</x-layout>
