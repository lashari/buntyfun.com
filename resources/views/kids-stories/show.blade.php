@php
    $ur = $lang === 'ur';
    $K = \App\Content\KidsStories::class;
    $t = $ur ? ['hub' => 'بچوں کی کہانیاں', 'about' => 'کہانی کا خلاصہ', 'parts' => 'کہانی کے حصے', 'story' => 'پوری کہانی پڑھیے', 'moral' => 'کہانی کا سبق', 'q' => 'بچے سے پوچھیے',
        'more' => 'اور کہانیاں', 'other' => 'Read this story in English', 'yt' => 'یوٹیوب پر دیکھیے', 'by' => 'تنکا نیسٹ کی اینیمیٹڈ کہانی، 5 سے 8 سال کے بچوں کے لیے']
        : ['hub' => 'Kids Stories', 'about' => 'What the story is about', 'parts' => 'Parts of the story', 'story' => 'Read the full story', 'moral' => 'The moral', 'q' => 'Questions to ask your child',
        'more' => 'More stories', 'other' => 'یہ کہانی اردو میں پڑھیے', 'yt' => 'Watch on YouTube', 'by' => 'An animated story from Tinka Nest for children aged 5 to 8'];
    $lead = $ur ? 'text-lg leading-[2.4]' : 'leading-relaxed';
    $otherLang = $ur ? 'en' : 'ur';
    $watch = 'https://www.youtube.com/watch?v='.$s['youtube'];
@endphp
<x-layout :title="$s['title'].' | BuntyFun'" :description="$s['desc']" :lang="$lang" :dir="$ur ? 'rtl' : 'ltr'" :ads="false" :urduFont="true"
          ogType="video.other" :ogImage="$K::image($slug, $lang)" :alternates="$K::alternates($slug)" :schema="[$K::videoSchema($slug, $lang)]"
          :breadcrumbs="[$t['hub'] => $K::hub($lang), $s['name'] => null]">
    <article class="mx-auto max-w-3xl px-4 py-8">
        <h1 class="text-3xl font-bold {{ $ur ? 'leading-loose' : '' }}">{{ $s['name'] }}</h1>
        <p class="mt-2 text-sm text-slate-600 {{ $lead }}">{{ $t['by'] }} · <span dir="ltr">{{ $K::clock($s['seconds']) }}</span></p>
        <div class="mt-5 aspect-video overflow-hidden rounded-2xl bg-black">
            <iframe class="h-full w-full" src="https://www.youtube-nocookie.com/embed/{{ $s['youtube'] }}?rel=0" title="{{ $s['name'] }}"
                    allow="accelerometer; encrypted-media; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>
        <p class="mt-3 flex flex-wrap gap-4 text-sm">
            <a href="{{ $watch }}" target="_blank" rel="noopener" class="font-semibold text-brand-700 underline">{{ $t['yt'] }}</a>
            @if ($K::isLive($slug, $otherLang))
                <a href="{{ $K::url($slug, $otherLang) }}" lang="{{ $otherLang }}" class="font-semibold text-brand-700 underline {{ $ur ? '' : 'font-urdu' }}">{{ $t['other'] }}</a>
            @endif
        </p>

        <h2 class="mt-8 text-xl font-bold text-navy-700">{{ $t['about'] }}</h2>
        <p class="mt-3 text-slate-700 {{ $lead }}">{{ $s['sum'] }}</p>

        <h2 class="mt-8 text-xl font-bold text-navy-700">{{ $t['moral'] }}</h2>
        <p class="mt-3 rounded-2xl bg-sun-50 p-4 font-semibold text-brand-800 {{ $lead }}">{{ $s['moral'] }}</p>

        <h2 class="mt-8 text-xl font-bold text-navy-700">{{ $t['parts'] }}</h2>
        <ol class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
            @foreach ($s['parts'] as $i => [$at, $name])
                <li><a href="#part-{{ $i + 1 }}" class="flex items-center gap-3 rounded-lg border border-slate-200 bg-white px-3 py-2 hover:border-brand-400"><span dir="ltr" class="text-slate-500">{{ $K::clock($at) }}</span> {{ $name }}</a></li>
            @endforeach
        </ol>

        <h2 class="mt-10 text-2xl font-bold text-navy-700 {{ $ur ? 'leading-loose' : '' }}">{{ $t['story'] }}</h2>
        @foreach ($s['parts'] as $i => [$at, $name, $lines])
            <section id="part-{{ $i + 1 }}" class="scroll-mt-20">
                <h3 class="mt-8 text-lg font-bold text-navy-700 {{ $ur ? 'leading-loose' : '' }}">{{ $name }}</h3>
                @foreach ($lines as [$who, $line])
                    @if ($who === '@')
                        <p class="mt-3 italic text-slate-500 {{ $lead }}">{{ $line }}</p>
                    @elseif ($who === '')
                        <p class="mt-3 text-slate-800 {{ $lead }}">{{ $line }}</p>
                    @else
                        <p class="mt-3 text-slate-800 {{ $lead }}"><b class="text-brand-700">{{ $who }}:</b> {{ $line }}</p>
                    @endif
                @endforeach
            </section>
        @endforeach

        <h2 class="mt-10 text-xl font-bold text-navy-700">{{ $t['q'] }}</h2>
        <ul style="padding-inline-start:1.5rem" class="mt-3 list-disc space-y-2 text-slate-700 {{ $lead }}">
            @foreach ($s['questions'] as $question)<li>{{ $question }}</li>@endforeach
        </ul>

        @if (! empty($s['note']))
            <h2 class="mt-10 text-xl font-bold text-navy-700">{{ $ur ? 'والدین کے لیے' : 'For parents' }}</h2>
            <p class="mt-3 text-slate-700 {{ $lead }}">{{ $s['note'] }}</p>
        @endif

        @if ($more->isNotEmpty())
            <h2 class="mb-4 mt-10 text-xl font-bold text-navy-700">{{ $t['more'] }}</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($more as $slug => $s)@include('kids-stories.tile')@endforeach
            </div>
        @endif
        <p class="mt-8"><a href="{{ $K::hub($lang) }}" class="font-semibold text-brand-700 underline">{{ $t['hub'] }}</a></p>
    </article>
</x-layout>
