{{-- Prints only our sheets: the HTML goes in a direct child of body, everything else is hidden on paper. --}}
<style>
    #sheet { display: none; }
    @media print {
        body > *:not(#sheet) { display: none !important; }
        #sheet { display: block !important; width: calc(100% - 3px); color: #000; font: 12px/1.35 Arial, sans-serif; }
        #sheet .page { break-after: page; } #sheet .page:last-child { break-after: auto; }
        #sheet h2 { font-size: 24px; margin: 0; font-weight: bold; } #sheet table { width: 100%; border-collapse: collapse; } #sheet td, #sheet th { border: 1px solid #333; }
        #sheet .foot { margin-top: 8px; font-size: 11px; text-align: center; }
        @page { size: A4; margin: 12mm; }
    }
</style>
<script>
    window.printSheet = (html) => {
        let s = document.getElementById('sheet');
        if (!s) { s = document.createElement('div'); s.id = 'sheet'; s.setAttribute('aria-hidden', 'true'); document.body.appendChild(s); }
        s.innerHTML = html;
        BF.track('print', { page_path: location.pathname }); window.print();
    };
</script>
