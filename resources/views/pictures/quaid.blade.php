{{-- Extra sections of /pictures/quaid-e-azam-quotes. $items = every picture on the page. --}}
<section class="mt-12 max-w-3xl">
    <h2 class="text-xl font-bold">Copy a quote</h2>
    <ul class="mt-4 space-y-3">
        @foreach ($items as $i)
            <li class="rounded-xl border border-slate-200 bg-white p-4" x-data="{ copied: false }">
                <p class="text-slate-800">“{{ $i[4] }}”</p>
                <p class="mt-1 text-sm text-slate-500">{{ $i[5] }}{{ $i[6] ? ' · checked in the full speech' : '' }}</p>
                <button type="button" @click="BF.copy(@js('“'.$i[4].'” Quaid-e-Azam Muhammad Ali Jinnah, '.$i[5])).then(ok => { copied = ok; setTimeout(() => copied = false, 1500) })" class="mt-2 rounded-full border border-slate-300 px-3 py-1.5 text-sm font-semibold hover:bg-slate-50"><span x-show="!copied">Copy</span><span x-show="copied" x-cloak>Copied!</span></button>
            </li>
        @endforeach
    </ul>
</section>
<section class="prose-page mt-12 max-w-3xl" id="ten-lines">
    <h2>10 lines on Quaid-e-Azam for a school speech</h2>
    <ol>
        <li>Quaid-e-Azam Muhammad Ali Jinnah is the founder of Pakistan.</li>
        <li>He was born in Karachi on 25 December 1876.</li>
        <li>His father, Jinnah Poonja, was a merchant.</li>
        <li>He studied law at Lincoln's Inn in London and became a barrister while he was still very young.</li>
        <li>He worked as a lawyer in Bombay and was known for his careful preparation.</li>
        <li>He joined the All-India Muslim League in 1913 and later led it.</li>
        <li>The Lahore Resolution was passed at the League's session in March 1940, where he presided.</li>
        <li>Pakistan became independent in August 1947, and he was its first Governor-General.</li>
        <li>He died in Karachi on 11 September 1948. His tomb there is called Mazar-e-Quaid.</li>
        <li>We remember him every year on 25 December, and in 2026 it is 150 years since his birth.</li>
    </ol>
    <h2>Lines we left out, and why</h2>
    <p>Some famous lines are shared every year without a speech or a date. We looked for one and did not find it, so these are not on our pictures:</p>
    <ul>
        <li>“Failure is a word unknown to me.”</li>
        <li>“I do not believe in taking the right decision, I take a decision and make it right.”</li>
        <li>“With faith, discipline and selfless devotion to duty, there is nothing worthwhile that you cannot achieve.” This one is printed in many newspapers, but we could not find the date.</li>
    </ul>
    <p>He may have said them. If you know the speech, please <a href="{{ route('pages.contact') }}">tell us</a> and we will add it.</p>
    <h2>Is it “Unity, Faith, Discipline” or “Unity, Discipline and Faith”?</h2>
    <p>The order changed from speech to speech. In Delhi in October 1941 he is recorded as saying “faith, unity and discipline”, and on Radio Pakistan in October 1947 “Unity, Discipline and Faith”. The three words are the same each time.</p>
    <h2>Where these quotes come from</h2>
    <p>Five of them we read in the full speech: the <a href="https://franpritchett.com/00islamlinks/txt_jinnah_assembly_1947.html" rel="noopener" target="_blank">11 August 1947 address</a> and the <a href="https://franpritchett.com/00islamlinks/txt_jinnah_dacca_1948.html" rel="noopener" target="_blank">Dacca speech of 21 March 1948</a>. The others are listed with their place and date on <a href="https://en.wikiquote.org/wiki/Muhammad_Ali_Jinnah" rel="noopener" target="_blank">Wikiquote</a>. For those we have not seen the full text.</p>
    <p class="text-sm text-slate-500">Photos: public domain, by way of Wikimedia Commons. The photo of the young Jinnah is from an album of the Government of Pakistan. The other two are from 1945, one of them printed in a book by M. H. Saiyid. We cropped and toned them for the designs and did not change his face.</p>
</section>
