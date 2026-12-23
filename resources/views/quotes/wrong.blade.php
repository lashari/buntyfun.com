<x-layout title="Who Really Said It? Famous Quotes with the Wrong Name | BuntyFun"
          :description="'Famous quotes credited to the wrong person, such as Franklin, Emerson and Mandela: who said them first, and which lines have no known source.'"
          :noindex="$quotes->count() < 5" :breadcrumbs="['Quotes' => route('quotes.index'), 'Who really said it?' => null]">
    <div class="mx-auto max-w-6xl px-4 py-10">
        <h1 class="text-3xl font-bold">Who Really Said It?</h1>
        <p class="mt-3 max-w-3xl leading-relaxed text-slate-700">A good line travels faster than its author. Somebody shares it without a name, somebody else adds a famous one, and after a few years everyone believes it. We compared our own quotes with Wikiquote and found {{ $quotes->count() }} with a name that is probably wrong. We kept them here with what we learned.</p>

        <h2 class="mt-10 text-xl font-bold">Probably the wrong name</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($quotes as $quote) @include('quotes.partials.card') @endforeach
        </div>

        @if ($unsure->isNotEmpty())
            <h2 class="mt-12 text-xl font-bold">Famous lines with no first source</h2>
            <p class="mt-2 max-w-3xl text-slate-700">These may be real. But nobody has shown the book, letter or speech they come from, or the first known print is many years later.</p>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($unsure as $quote) @include('quotes.partials.card') @endforeach
            </div>
        @endif

        <section class="prose-page mt-12 max-w-3xl">
            <h2>How to check a quote in two minutes</h2>
            <ol>
                <li>Search the exact line in quotation marks, together with the word "source".</li>
                <li>Look for a book and page, a letter with a date, or a speech with a place. A picture on social media is not a source.</li>
                <li>Open the person's page on <a href="https://en.wikiquote.org" rel="noopener" target="_blank">Wikiquote</a>. Near the bottom there is often a list called "Misattributed".</li>
                <li>Think about the language. If a Roman emperor sounds like a gym poster, be careful.</li>
                <li>Still not sure? Write "often credited to". It is honest, and teachers like it.</li>
            </ol>
            <h2>How we checked</h2>
            <p>We compared the words of each quote with the pages on Wikiquote, where volunteers list the book, letter or speech. If they place a line under "Misattributed", we say the name is probably wrong. If they found no first source, we say that too. Most of our quotes are still waiting for a check. We did not open every original book ourselves, so if you know better, please <a href="{{ route('pages.contact') }}">write to us</a>.</p>
            <p>For quotes with a speech and a date, see <a href="{{ route('pictures.show', 'quaid-e-azam-quotes') }}">Quaid-e-Azam quotes with pictures</a>.</p>
        </section>
        <h2 class="mt-12 text-xl font-bold">Quotes by topic</h2>
        @include('quotes.partials.topics')
    </div>
</x-layout>
