<x-layout title="Free Pictures to Share: New Year, Ramadan, Eid & Birthday | BuntyFun"
          description="Free pictures for WhatsApp and status: New Year 2027, Ramadan Mubarak, Jumma, Eid, Shab e Barat and birthdays. Download or add your own name."
          :breadcrumbs="['Pictures' => null]"
          :schema="\App\Support\Schema::itemList('Pictures to share', collect(\App\Content\PictureSets::SETS)->map(fn ($s, $k) => [route('pictures.show', $k), $s['name']])->values())">
    <div class="mx-auto max-w-5xl px-4 py-8">
        <h1 class="text-3xl font-bold">Pictures to Share</h1>
        <p class="mb-6 mt-3 max-w-3xl leading-relaxed text-slate-700">Every picture here has its own design, drawn by us. Pick an occasion, download what you like, or put your name on it before you send it.</p>
        @include('pictures.tiles')
        <section class="mt-10">
            <h2 class="text-lg font-bold">Make your own</h2>
            <x-link-chips class="mt-3" :links="[[route('fun.show', 'new-year-card-maker'), 'New Year card maker'], [route('fun.show', 'birthday-cake-with-name'), 'Birthday cake with name'], [route('fun.show', 'greeting-card-maker'), 'Greeting card maker'], [route('wallpapers.index'), 'HD wallpapers']]" />
        </section>
    </div>
</x-layout>
