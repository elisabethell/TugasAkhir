{{-- resources/views/components/theme-styles.blade.php --}}
<script>
(function () {
    document.documentElement.classList.add('theme-dark');
    try {
        localStorage.setItem('metascout_theme', 'dark');
    } catch (e) {}
})();
</script>
<style>
    /* Global MetaScout Dark Mode Palette (mirrors /rekomendasi-draft-preview dark aesthetic) */
    html.theme-dark body {
        background-color: #0B0D13 !important;
        color: #E5E7EB !important;
    }
    html.theme-dark .card-custom,
    html.theme-dark .card-home,
    html.theme-dark .hero-card,
    html.theme-dark #landingRequestModal > div,
    html.theme-dark #requestAccessModal > div {
        background-color: #131620 !important;
        border-color: #242A3B !important;
        box-shadow: 0 8px 28px -8px rgba(0, 0, 0, 0.55) !important;
    }
    html.theme-dark .bg-white:not(.team-logo-well):not([data-motion-cta]):not(.hero-card) {
        background-color: #191D2A !important;
    }
    html.theme-dark .bg-\[\#FAF8F8\],
    html.theme-dark .bg-\[\#FAF8F8\]\/70,
    html.theme-dark .bg-\[\#FCFAFA\]\/40,
    html.theme-dark .bg-gray-50,
    html.theme-dark .bg-gray-100 {
        background-color: #1C2130 !important;
    }
    html.theme-dark .bg-gray-200,
    html.theme-dark .bg-gray-200\/80,
    html.theme-dark .hover\:bg-gray-200:hover {
        background-color: #262E42 !important;
    }
    html.theme-dark .bg-\[\#F4F4F5\] {
        background-color: #1F2536 !important;
        border: 1px solid #2E364D !important;
        color: #E5E7EB !important;
    }
    html.theme-dark .bg-\[\#FDE8EB\] {
        background-color: rgba(190, 18, 60, 0.22) !important;
        border: 1px solid rgba(251, 113, 133, 0.28) !important;
        color: #FDA4AF !important;
    }
    html.theme-dark .bg-\[\#FCECEE\],
    html.theme-dark .bg-maroon-subtle {
        background-color: rgba(190, 18, 60, 0.18) !important;
    }
    html.theme-dark .bg-\[\#F5F8FC\] {
        background-color: #172033 !important;
    }
    html.theme-dark .border-\[\#F3E8E8\],
    html.theme-dark .border-\[\#FAF0F1\],
    html.theme-dark .border-subtle,
    html.theme-dark .border-gray-100,
    html.theme-dark .border-gray-200,
    html.theme-dark .border-\[\#E5E7EB\],
    html.theme-dark .border-\[\#F8B4BD\] {
        border-color: #262D40 !important;
    }
    html.theme-dark .border-\[\#D0E1F5\] {
        border-color: #293654 !important;
    }
    html.theme-dark .text-\[\#18181B\],
    html.theme-dark .text-gray-900,
    html.theme-dark .text-gray-800,
    html.theme-dark .text-gray-700 {
        color: #F3F4F6 !important;
    }
    html.theme-dark .text-gray-600,
    html.theme-dark .text-gray-500 {
        color: #9CA3AF !important;
    }
    html.theme-dark .text-gray-400 {
        color: #6B7280 !important;
    }
    html.theme-dark .text-\[\#700B1A\],
    html.theme-dark .text-maroon {
        color: #FDA4AF !important;
    }
    html.theme-dark .text-amber-900 {
        color: #FCD34D !important;
    }
    html.theme-dark .text-blue-900,
    html.theme-dark .text-blue-800,
    html.theme-dark .text-blue-700 {
        color: #93C5FD !important;
    }
    html.theme-dark .text-red-900,
    html.theme-dark .text-red-800 {
        color: #FDA4AF !important;
    }
    html.theme-dark .text-red-700,
    html.theme-dark .text-red-600 {
        color: #F87171 !important;
    }
    html.theme-dark .text-rose-900,
    html.theme-dark .text-rose-800 {
        color: #FB7185 !important;
    }
    html.theme-dark .text-purple-900,
    html.theme-dark .text-purple-800,
    html.theme-dark .text-purple-700 {
        color: #C4B5FD !important;
    }
    html.theme-dark .text-emerald-700,
    html.theme-dark .text-emerald-600 {
        color: #34D399 !important;
    }
    html.theme-dark .bg-\[\#700B1A\],
    html.theme-dark .bg-maroon {
        background-color: #9F1239 !important;
        color: #FFFFFF !important;
    }
    html.theme-dark .bg-\[\#700B1A\]:hover,
    html.theme-dark .bg-maroon-hover:hover {
        background-color: #BE123C !important;
    }
    html.theme-dark .text-\[\#0A285F\] {
        color: #93C5FD !important;
    }
    /* Hero Statistics & Per-Map Minimalist Dark Table */
    html.theme-dark #statsTable thead tr,
    html.theme-dark #mapStatsTable thead tr {
        background-color: #151A26 !important;
        border-color: #242A3B !important;
    }
    html.theme-dark #statsTable thead tr:first-child th[colspan] {
        background-color: #181E2D !important;
        border-bottom-width: 2px !important;
    }
    html.theme-dark #statsTable thead tr:first-child th[class*="bg-amber-50"] { border-bottom-color: rgba(252, 211, 77, 0.35) !important; }
    html.theme-dark #statsTable thead tr:first-child th[class*="bg-blue-50"] { border-bottom-color: rgba(147, 197, 253, 0.35) !important; }
    html.theme-dark #statsTable thead tr:first-child th[class*="bg-red-50"] { border-bottom-color: rgba(253, 164, 175, 0.35) !important; }
    html.theme-dark #statsTable thead tr:first-child th[class*="bg-rose-50"] { border-bottom-color: rgba(251, 113, 133, 0.35) !important; }
    html.theme-dark #statsTable thead tr:first-child th[class*="bg-purple-50"] { border-bottom-color: rgba(196, 181, 253, 0.35) !important; }
    html.theme-dark #statsTable thead th[class*="bg-amber-50"],
    html.theme-dark #statsTable thead th[class*="bg-blue-50"],
    html.theme-dark #statsTable thead th[class*="bg-red-50"],
    html.theme-dark #statsTable thead th[class*="bg-rose-50"],
    html.theme-dark #statsTable thead th[class*="bg-purple-50"] {
        background-color: #151A26 !important;
    }
    html.theme-dark #statsTable td[class*="bg-amber-50"],
    html.theme-dark #statsTable td[class*="bg-blue-50"],
    html.theme-dark #statsTable td[class*="bg-red-50"],
    html.theme-dark #statsTable td[class*="bg-rose-50"],
    html.theme-dark #statsTable td[class*="bg-purple-50"] {
        background-color: transparent !important;
    }
    html.theme-dark #statsTable tbody tr.stat-table-row,
    html.theme-dark #mapStatsTable tbody tr.stat-table-row {
        background-color: #131620 !important;
        border-color: rgba(255, 255, 255, 0.05) !important;
    }
    html.theme-dark #statsTable tbody tr.stat-table-row.bg-\[\#FCFAFA\]\/40,
    html.theme-dark #mapStatsTable tbody tr.stat-table-row.bg-\[\#FCFAFA\]\/40 {
        background-color: #161A25 !important;
    }
    html.theme-dark #statsTable tbody tr.stat-table-row:hover,
    html.theme-dark #mapStatsTable tbody tr.stat-table-row:hover {
        background-color: #1D2333 !important;
    }
    html.theme-dark #statsTable th,
    html.theme-dark #statsTable td,
    html.theme-dark #mapStatsTable th,
    html.theme-dark #mapStatsTable td {
        border-color: rgba(255, 255, 255, 0.06) !important;
    }
    html.theme-dark #statsTable thead .sticky-hero-col,
    html.theme-dark #mapStatsTable thead .sticky-hero-col {
        background-color: #151A26 !important;
        box-shadow: 4px 0 12px -4px rgba(0, 0, 0, 0.55) !important;
    }
    html.theme-dark #statsTable tbody tr.stat-table-row .sticky-hero-col,
    html.theme-dark #mapStatsTable tbody tr.stat-table-row .sticky-hero-col {
        background-color: #131620 !important;
        box-shadow: 4px 0 12px -4px rgba(0, 0, 0, 0.55) !important;
    }
    html.theme-dark #statsTable tbody tr.stat-table-row.bg-\[\#FCFAFA\]\/40 .sticky-hero-col,
    html.theme-dark #mapStatsTable tbody tr.stat-table-row.bg-\[\#FCFAFA\]\/40 .sticky-hero-col {
        background-color: #161A25 !important;
    }
    html.theme-dark #statsTable tbody tr.stat-table-row:hover .sticky-hero-col,
    html.theme-dark #mapStatsTable tbody tr.stat-table-row:hover .sticky-hero-col {
        background-color: #1D2333 !important;
    }
    html.theme-dark a[href*="liquipedia"] img {
        filter: brightness(0) invert(1);
        opacity: 0.9;
    }
    html.theme-dark input,
    html.theme-dark select,
    html.theme-dark textarea {
        background-color: #10131C !important;
        border-color: #2A3248 !important;
        color: #F3F4F6 !important;
    }
    html.theme-dark table thead tr {
        border-color: rgba(255, 255, 255, 0.07) !important;
    }
    html.theme-dark table tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.03) !important;
    }
    html.theme-dark .divide-gray-50 > :not([hidden]) ~ :not([hidden]),
    html.theme-dark .divide-gray-100 > :not([hidden]) ~ :not([hidden]),
    html.theme-dark .divide-gray-200 > :not([hidden]) ~ :not([hidden]),
    html.theme-dark .divide-\[\#F3E8E8\] > :not([hidden]) ~ :not([hidden]),
    html.theme-dark .divide-\[\#FAF0F1\] > :not([hidden]) ~ :not([hidden]) {
        border-color: rgba(255, 255, 255, 0.05) !important;
    }
    html.theme-dark .team-logo-well {
        background: rgba(255, 255, 255, 0.06) !important;
        border-color: #2E364D !important;
    }
    html.theme-dark img[src*="/images/teams/"] {
        filter: drop-shadow(0 0 1.25px rgba(255, 255, 255, 0.48));
    }
    /* Landing hero veil & ambient blend in dark mode */
    html.theme-dark .landing-hero-surface {
        background: #0B0D13 !important;
    }
    html.theme-dark .landing-hero-veil {
        background: linear-gradient(95deg, rgba(11, 13, 19, 0.92) 0%, rgba(11, 13, 19, 0.68) 48%, rgba(11, 13, 19, 0.24) 100%) !important;
    }
    html.theme-dark #rough-draft-pick {
        color: #FFFFFF !important;
    }
    html.theme-dark svg.rough-annotation {
        mix-blend-mode: lighten !important;
    }
    /* Fix white CTA button contrast inside maroon bento hero card & dark callout banner */
    html.theme-dark [data-motion-card="bento-hero"] [data-motion-cta] {
        background-color: #FFFFFF !important;
        color: #881337 !important;
    }
    html.theme-dark [data-motion-card="callout"] [data-motion-cta].bg-white {
        background-color: #FFFFFF !important;
        color: #18181B !important;
    }
    html.theme-dark [data-motion-card="callout"] [data-motion-cta].bg-white:hover {
        background-color: #F3F4F6 !important;
        color: #18181B !important;
    }
</style>
