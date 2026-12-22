<div x-data="funFancy()" class="mt-6">
    <label class="block text-sm font-medium">Your name or text
        <input x-model="t" maxlength="120" placeholder="Type here" class="mt-1 w-full rounded-2xl border-2 border-brand-200 bg-white px-4 py-3 text-lg focus:border-brand-500 focus:outline-none"></label>
    <ul class="mt-4 grid gap-2 sm:grid-cols-2">
        <template x-for="s in rows()" :key="s[0]">
            <li><button type="button" @click="copy(s)" class="flex w-full items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-left hover:border-brand-400">
                <span class="min-w-0"><span class="block text-xs text-slate-500" x-text="s[0]"></span><span class="block break-words text-lg" x-text="s[1]"></span></span>
                <span class="shrink-0 text-sm font-semibold text-brand-600" x-text="copied === s[0] ? 'Copied!' : 'Copy'"></span></button></li>
        </template>
    </ul>
</div>
<script>
    window.funFancy = () => {
        const A = 65, a = 97, map = (U, L, D, fix = {}) => (t) => [...t].map((c) => { const o = c.codePointAt(0);
            if (fix[c]) return fix[c];
            if (U && o >= 65 && o <= 90) return String.fromCodePoint(U + o - A);
            if (L && o >= 97 && o <= 122) return String.fromCodePoint(L + o - a);
            if (D && o >= 48 && o <= 57) return String.fromCodePoint(D + o - 48);
            return c; }).join('');
        const table = (from, to) => { const T = [...to], m = {}; [...from].forEach((c, i) => { m[c] = T[i]; }); return (t) => [...t].map((c) => m[c] || c).join(''); };
        const abc = 'abcdefghijklmnopqrstuvwxyz', comb = (m) => (t) => [...t].map((c) => c === ' ' ? c : c + m).join('');
        const bold = map(0x1D400, 0x1D41A, 0x1D7CE), script = map(0x1D4D0, 0x1D4EA), small = table(abc, 'ᴀʙᴄᴅᴇꜰɢʜɪᴊᴋʟᴍɴᴏᴘǫʀꜱᴛᴜᴠᴡxʏᴢ'), sans = map(0x1D5D4, 0x1D5EE, 0x1D7EC);
        const flip = table(abc, 'ɐqɔpǝɟƃɥᴉɾʞlɯuodbɹsʇnʌʍxʎz');
        const S = [
            ['Bold', bold], ['Cursive bold', script], ['Gothic', map(0x1D56C, 0x1D586)], ['Bold italic', map(0x1D468, 0x1D482)],
            ['Outline', map(0x1D538, 0x1D552, 0x1D7D8, { C: 'ℂ', H: 'ℍ', N: 'ℕ', P: 'ℙ', Q: 'ℚ', R: 'ℝ', Z: 'ℤ' })], ['Clean bold', sans],
            ['Clean italic', map(0x1D63C, 0x1D656)], ['Typewriter', map(0x1D670, 0x1D68A, 0x1D7F6)], ['Small caps', (t) => small(t.toLowerCase())],
            ['Bubbles', map(0x24B6, 0x24D0, 0, { 0: '⓪', 1: '①', 2: '②', 3: '③', 4: '④', 5: '⑤', 6: '⑥', 7: '⑦', 8: '⑧', 9: '⑨' })],
            ['Dark squares', (t) => map(0x1F170, 0)(t.toUpperCase())], ['Wide', map(0xFF21, 0xFF41, 0xFF10)], ['Upside down', (t) => [...flip(t.toLowerCase())].reverse().join('')],
            ['Underline', comb('\u0332')], ['Strike through', comb('\u0336')], ['Spaced', (t) => [...t].join(' ')],
            ['Stars', (t) => '★彡 ' + t + ' 彡★'], ['Royal', (t) => '꧁༺ ' + script(t) + ' ༻꧂'], ['Gamer', (t) => '⟆ ' + sans(t) + ' ⟅'], ['Crown', (t) => '♛ ' + bold(t) + ' ♛'],
            ['Hearts', (t) => '♡ ' + script(t) + ' ♡'], ['Sparkles', (t) => '✦ ' + small(t.toLowerCase()) + ' ✦'], ['Brackets', (t) => '【' + t + '】'], ['Wave', (t) => '〰 ' + t + ' 〰'],
        ];
        return { t: '', copied: '', rows() { const t = this.t.trim() || 'BuntyFun'; return S.map(([n, f]) => [n, f(t)]); },
            copy(s) { navigator.clipboard.writeText(s[1]); this.copied = s[0]; BF.track('fun_fancy_copy', { style: s[0] }); setTimeout(() => { this.copied = ''; }, 1500); } };
    };
</script>
