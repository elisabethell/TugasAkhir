{{-- resources/views/components/footer.blade.php --}}
<footer class="w-full border-t border-white/[0.07] py-8 pb-[calc(2.5rem+env(safe-area-inset-bottom,0px))] mt-4">
    <div class="flex flex-col items-center text-center gap-4 md:flex-row md:justify-between md:items-center md:text-left">
        <div class="space-y-1.5">
            <div class="inline-flex items-center justify-center md:justify-start gap-2.5 text-xs tracking-wider">
                <span class="w-2 h-2 rounded-full bg-rose-500 flex-shrink-0"></span>
                <span class="font-extrabold text-white uppercase">METASCOUT</span>
                <span class="text-slate-600">/</span>
                <span class="text-slate-400 font-normal">Land of Dawn</span>
            </div>
            <div class="text-[11px] text-slate-500 tracking-wide">
                All timestamps in UTC+7 &middot; &copy; 2026 MetaScout
            </div>
        </div>

        <div>
            <a href="https://liquipedia.net/mobilelegends"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 text-xs font-medium text-slate-300 hover:text-white transition-colors">
                <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582"/>
                </svg>
                <span>Data powered by Liquipedia MLBB</span>
            </a>
        </div>
    </div>
</footer>
