@php
    $ur = $lang === 'ur';
    $K = \App\Content\KidsStories::class;
    $t = $ur ? [
        'title' => 'بچوں کی کہانیاں اردو میں: ویڈیو اور مکمل متن | BuntyFun',
        'desc' => 'بچوں کے لیے اخلاقی کہانیاں اردو میں۔ ہر کہانی کی ویڈیو دیکھیے، پوری کہانی پڑھیے اور بچوں سے پوچھنے کے سوال پائیے۔',
        'h1' => 'بچوں کی کہانیاں', 'intro' => 'تنکا نیسٹ کی اینیمیٹڈ کہانیاں، 5 سے 8 سال کے بچوں کے لیے۔ ہر صفحے پر ویڈیو ہے، پوری کہانی لکھی ہوئی ہے، اور آخر میں چند سوال ہیں جو آپ اپنے بچے سے پوچھ سکتے ہیں۔',
        'other' => 'Read the stories in English', 'channel' => 'یوٹیوب پر تنکا نیسٹ', 'parents' => 'والدین کے لیے',
        'p' => 'ہر کہانی تقریباً دس منٹ کی ہے۔ کہانی کے بیچ میں کردار بچوں سے ایک سوال پوچھتے ہیں، وہاں ویڈیو روک کر بچے کا جواب سنیے۔ سونے سے پہلے آپ یہ کہانی خود بھی پڑھ کر سنا سکتے ہیں۔ اِن صفحوں پر ہم کوئی اشتہار نہیں لگاتے۔',
        'groups' => ['birds' => 'نوری اور کاکا کی کہانیاں', 'animals' => 'جانوروں کی کہانیاں', 'tales' => 'جادو اور پرانی کہانیاں', 'houses' => 'دو گھر: امیر اور غریب کی کہانیاں', 'lamps' => 'چراغ کے محافظ', 'true' => 'سچے واقعات سے لی گئی کہانیاں'],
    ] : [
        'title' => 'Kids Stories: Videos With the Full Story to Read | BuntyFun',
        'desc' => 'Animated moral stories for kids aged 5 to 8. Watch each video, read the full story at bedtime and find questions to ask your child.',
        'h1' => 'Kids Stories', 'intro' => 'Animated stories from Tinka Nest for children aged 5 to 8. Every page has the video, the full story to read aloud, and a few questions to ask your child afterwards.',
        'other' => 'یہ کہانیاں اردو میں پڑھیے', 'channel' => 'Tinka Nest on YouTube', 'parents' => 'For parents',
        'p' => 'Each story is about ten minutes long. In the middle, a character asks the children a question: pause the video there and listen to what your child says. At bedtime you can read the same story aloud without a screen. We put no ads on these pages.',
        'groups' => ['birds' => 'Noori and Kaka stories', 'animals' => 'Animal stories', 'tales' => 'Magic and old tales', 'houses' => 'Two Houses: rich and poor', 'lamps' => 'The Lamp Guardians', 'true' => 'Stories inspired by true events'],
    ];
    $otherLang = $ur ? 'en' : 'ur';
@endphp
<x-layout :title="$t['title']" :description="$t['desc']" :lang="$lang" :dir="$ur ? 'rtl' : 'ltr'" :ads="false" :urduFont="true"
          :alternates="$K::alternates()" :ogImage="$K::image(array_key_first($stories), $lang)"
          :breadcrumbs="[$t['h1'] => null]"
          :schema="\App\Support\Schema::itemList($t['h1'], collect($stories)->map(fn ($s, $slug) => [$K::url($slug, $lang), $s['name']])->values())">
    <div class="mx-auto max-w-5xl px-4 py-8">
        <h1 class="text-3xl font-bold {{ $ur ? 'leading-loose' : '' }}">{{ $t['h1'] }}</h1>
        <p class="mt-3 max-w-3xl text-slate-700 {{ $ur ? 'text-lg leading-[2.4]' : 'leading-relaxed' }}">{{ $t['intro'] }}</p>
        <p class="mt-4 flex flex-wrap items-center gap-3 text-sm">
            <a href="{{ $K::CHANNEL[$lang] }}" target="_blank" rel="noopener" class="rounded-full bg-brand-600 px-4 py-2 font-semibold text-white hover:bg-brand-700">{{ $t['channel'] }}</a>
            @if ($K::live($otherLang))
                <a href="{{ $K::hub($otherLang) }}" lang="{{ $otherLang }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 font-semibold text-navy-700 hover:border-brand-400 {{ $ur ? '' : 'font-urdu' }}">{{ $t['other'] }}</a>
            @endif
        </p>
        @if (count($stories) > 5)
            @php $new = collect($stories)->sortByDesc(fn ($s, $slug) => $K::start($slug, $lang)->getTimestamp())->take(3); @endphp
            <section class="mt-10">
                <h2 class="mb-4 text-xl font-bold text-navy-700">{{ $ur ? 'نئی کہانیاں' : 'New stories' }}</h2>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($new as $slug => $s)@include('kids-stories.tile')@endforeach
                </div>
            </section>
        @endif
        @foreach ($t['groups'] as $key => $label)
            @if ($list = collect($stories)->where('playlist', $key)->all())
                <section class="mt-10">
                    <h2 class="mb-4 text-xl font-bold text-navy-700">{{ $label }}</h2>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($list as $slug => $s)@include('kids-stories.tile')@endforeach
                    </div>
                </section>
            @endif
        @endforeach
        <section class="mt-10 max-w-3xl">
            <h2 class="text-xl font-bold text-navy-700">{{ $t['parents'] }}</h2>
            <p class="mt-3 text-slate-700 {{ $ur ? 'text-lg leading-[2.4]' : 'leading-relaxed' }}">{{ $t['p'] }}</p>
        </section>
    </div>
</x-layout>
