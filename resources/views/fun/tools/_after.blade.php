{{-- Result buttons for the daily games. The component must have shareText(), again() and mode. --}}
<div class="mt-4 flex flex-wrap justify-center gap-2 font-semibold">
    <button type="button" x-show="mode === 'daily'" @click="send(shareText())" class="rounded-full bg-sea-700 px-5 py-2.5 text-white">Share on WhatsApp</button>
    <button type="button" x-show="mode === 'daily'" @click="copyText(shareText())" class="rounded-full border border-slate-300 bg-white px-5 py-2.5" x-text="copied ? 'Copied ✓' : 'Copy result'"></button>
    <button type="button" @click="again()" class="rounded-full bg-brand-600 px-5 py-2.5 text-white" x-text="mode === 'daily' ? 'Practice round' : 'Another round'"></button>
</div>
<p x-show="mode === 'daily'" class="mt-3 text-center text-sm text-slate-600">🔥 Streak: <strong x-text="streak"></strong> · Next puzzle in <strong class="tabular-nums" x-text="left"></strong></p>
<button type="button" x-show="mode !== 'daily'" @click="today()" class="mx-auto mt-3 block text-sm font-semibold text-brand-600">Back to today's puzzle</button>
