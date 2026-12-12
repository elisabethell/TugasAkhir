@extends('layouts.app')

@section('title', 'Rekomendasi Draft - MetaScout')
@section('hide_footer', true)
@section('disable_lenis', true)

@push('styles')
<style>
    /* Full-Viewport Fit Without Vertical Page Scroll */
    body {
        padding-top: 0.75rem !important;
        padding-bottom: 0.75rem !important;
    }
    body > div > main {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    body > div > main > * + * {
        margin-top: 0 !important;
    }

    /* Professional 3D Coverflow Carousel Stage (Zero Top/Bottom Clipping) */
    .dna-carousel-stage {
        position: relative;
        perspective: 1150px;
        min-height: 515px;
        cursor: grab;
    }
    .dna-carousel-stage.is-dragging {
        cursor: grabbing;
    }
    @media (min-width: 640px) {
        .dna-carousel-stage {
            min-height: 418px;
        }
    }
    .dna-slide-card {
        position: absolute;
        left: 50%;
        top: 50%;
        width: 100%;
        max-width: 540px;
        transform-style: preserve-3d;
        backface-visibility: hidden;
        will-change: transform, opacity, filter;
        transition:
            transform 640ms cubic-bezier(0.16, 1, 0.3, 1),
            opacity 480ms cubic-bezier(0.22, 1, 0.36, 1),
            filter 480ms ease,
            box-shadow 560ms ease,
            border-color 320ms ease;
    }
    .dna-slide-card.no-slide-transition {
        transition: none !important;
    }
    .dna-slide-card[data-offset="0"] {
        transform: translate3d(-50%, -50%, 60px) scale(1) rotateY(0deg);
        opacity: 1;
        z-index: 30;
        filter: saturate(1) blur(0px);
        box-shadow:
            0 28px 60px -15px rgba(112, 11, 26, 0.24),
            0 12px 28px -8px rgba(24, 24, 27, 0.10),
            0 0 0 4px rgba(112, 11, 26, 0.08);
        pointer-events: auto;
    }
    .dna-slide-card[data-offset="-1"] {
        transform: translate3d(calc(-50% - 66%), -50%, -80px) scale(0.83) rotateY(15deg);
        opacity: 0.62;
        z-index: 20;
        filter: saturate(0.75) blur(0.4px);
        box-shadow: 0 18px 36px -12px rgba(24, 24, 27, 0.14);
        cursor: pointer;
        pointer-events: auto;
    }
    .dna-slide-card[data-offset="1"] {
        transform: translate3d(calc(-50% + 66%), -50%, -80px) scale(0.83) rotateY(-15deg);
        opacity: 0.62;
        z-index: 20;
        filter: saturate(0.75) blur(0.4px);
        box-shadow: 0 18px 36px -12px rgba(24, 24, 27, 0.14);
        cursor: pointer;
        pointer-events: auto;
    }
    .dna-slide-card[data-offset="-1"]:hover {
        transform: translate3d(calc(-50% - 64%), -50%, -55px) scale(0.86) rotateY(10deg);
        opacity: 0.88;
        filter: saturate(0.95) blur(0px);
    }
    .dna-slide-card[data-offset="1"]:hover {
        transform: translate3d(calc(-50% + 64%), -50%, -55px) scale(0.86) rotateY(-10deg);
        opacity: 0.88;
        filter: saturate(0.95) blur(0px);
    }
    .dna-slide-card[data-offset="-2"] {
        transform: translate3d(calc(-50% - 104%), -50%, -180px) scale(0.68) rotateY(22deg);
        opacity: 0.18;
        z-index: 10;
        filter: saturate(0.5) blur(1px);
        pointer-events: none;
    }
    .dna-slide-card[data-offset="2"] {
        transform: translate3d(calc(-50% + 104%), -50%, -180px) scale(0.68) rotateY(-22deg);
        opacity: 0.18;
        z-index: 10;
        filter: saturate(0.5) blur(1px);
        pointer-events: none;
    }
    .dna-slide-card[data-offset="hidden-left"] {
        transform: translate3d(calc(-50% - 125%), -50%, -260px) scale(0.58) rotateY(26deg);
        opacity: 0;
        z-index: 5;
        pointer-events: none;
    }
    .dna-slide-card[data-offset="hidden-right"] {
        transform: translate3d(calc(-50% + 125%), -50%, -260px) scale(0.58) rotateY(-26deg);
        opacity: 0;
        z-index: 5;
        pointer-events: none;
    }

    @media (max-width: 1023px) {
        .dna-slide-card[data-offset="-1"] {
            transform: translate3d(calc(-50% - 54%), -50%, -70px) scale(0.80) rotateY(10deg);
            opacity: 0.35;
        }
        .dna-slide-card[data-offset="1"] {
            transform: translate3d(calc(-50% + 54%), -50%, -70px) scale(0.80) rotateY(-10deg);
            opacity: 0.35;
        }
        .dna-slide-card[data-offset="-2"],
        .dna-slide-card[data-offset="2"] {
            opacity: 0;
        }
    }
    @media (max-width: 639px) {
        .dna-carousel-stage {
            min-height: 345px;
        }
        .dna-slide-card {
            width: calc(100% - 2.5rem);
        }
        .dna-slide-card[data-offset="0"] {
            transform: translate3d(-50%, -50%, 0px) scale(1);
        }
        .dna-slide-card[data-offset="-1"] {
            transform: translate3d(calc(-50% - 105%), -50%, -80px) scale(0.86);
            opacity: 0;
            pointer-events: none;
        }
        .dna-slide-card[data-offset="1"] {
            transform: translate3d(calc(-50% + 105%), -50%, -80px) scale(0.86);
            opacity: 0;
            pointer-events: none;
        }
    }

    /* Kinetic Arrival Micro-Animations on Active Slide */
    .dna-sheen-layer {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: linear-gradient(
            110deg,
            transparent 25%,
            rgba(255, 255, 255, 0.35) 45%,
            rgba(255, 255, 255, 0.05) 55%,
            transparent 70%
        );
        transform: translateX(-120%);
        z-index: 25;
    }
    body.preview-dark .dna-sheen-layer {
        background: linear-gradient(
            110deg,
            transparent 25%,
            rgba(251, 113, 133, 0.14) 45%,
            rgba(255, 255, 255, 0.06) 55%,
            transparent 70%
        );
    }
    @keyframes dnaSheenSweep {
        0%   { transform: translateX(-120%); opacity: 0.9; }
        100% { transform: translateX(130%); opacity: 0; }
    }
    .dna-slide-card.is-arriving .dna-sheen-layer {
        animation: dnaSheenSweep 750ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    @keyframes dnaLogoSpring {
        0%   { transform: scale(0.82) rotate(-4deg); }
        60%  { transform: scale(1.06) rotate(1.5deg); }
        100% { transform: scale(1) rotate(0deg); }
    }
    .dna-slide-card.is-arriving .team-logo-well {
        animation: dnaLogoSpring 560ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .dna-accent-bar {
        width: 1.5rem;
        transition: width 520ms cubic-bezier(0.22, 1, 0.36, 1) 120ms;
    }
    .dna-slide-card[data-offset="0"] .dna-accent-bar {
        width: 3rem;
    }
    .dna-win-fill {
        transition: width 680ms cubic-bezier(0.22, 1, 0.36, 1) 140ms;
    }

    /* Elevated Shadow System */
    .preview-card-elevated {
        box-shadow:
            0 12px 32px -8px rgba(112, 11, 26, 0.09),
            0 4px 12px -2px rgba(24, 24, 27, 0.05);
    }

    /* Portal Curtain Intro (Opsi 2) + Arena Step Transitions */
    @keyframes portalCurtainTopOpen {
        0%, 42% { transform: translateY(0%); }
        100%    { transform: translateY(-104%); }
    }
    @keyframes portalCurtainBottomOpen {
        0%, 42% { transform: translateY(0%); }
        100%    { transform: translateY(104%); }
    }
    @keyframes portalBadgePulse {
        0%   { opacity: 0; transform: scale(0.9); }
        22%  { opacity: 1; transform: scale(1); }
        62%  { opacity: 1; transform: scale(1.03); }
        100% { opacity: 0; transform: scale(1.1); }
    }
    @keyframes portalBgSettle {
        0%   { opacity: 0.45; transform: scale(1.09); filter: blur(6px) brightness(0.55); }
        100% { opacity: 0.85; transform: scale(1); filter: blur(0px) brightness(0.82); }
    }
    @keyframes stepStaggerRise {
        0%   { opacity: 0; transform: translateY(18px) scale(0.97); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    #draftPortalCurtain .portal-top {
        animation: portalCurtainTopOpen 1280ms cubic-bezier(0.77, 0, 0.175, 1) forwards;
    }
    #draftPortalCurtain .portal-bottom {
        animation: portalCurtainBottomOpen 1280ms cubic-bezier(0.77, 0, 0.175, 1) forwards;
    }
    #draftPortalCurtain .portal-badge {
        animation: portalBadgePulse 1220ms ease-out forwards;
    }
    #draftDarkBackdropImg.is-entering {
        animation: portalBgSettle 1420ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .step1-rise-1 {
        opacity: 0;
        animation: stepStaggerRise 560ms cubic-bezier(0.16, 1, 0.3, 1) 760ms forwards;
    }
    .step1-rise-2 {
        opacity: 0;
        animation: stepStaggerRise 620ms cubic-bezier(0.16, 1, 0.3, 1) 880ms forwards;
    }
    .step1-rise-3 {
        opacity: 0;
        animation: stepStaggerRise 560ms cubic-bezier(0.16, 1, 0.3, 1) 1000ms forwards;
    }
    @media (prefers-reduced-motion: reduce) {
        #draftPortalCurtain { display: none !important; }
        .step1-rise-1, .step1-rise-2, .step1-rise-3 {
            opacity: 1 !important;
            animation: none !important;
        }
    }

    /* Step View Transition */
    @keyframes fadeSlideUp {
        from { opacity: 0; transform: translateY(12px) scale(0.99); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    .animate-view-enter {
        animation: fadeSlideUp 380ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    /* ========================================================================= */
    /* DARK MODE PREVIEW THEME (SCOPED TO body.preview-dark)                     */
    /* ========================================================================= */
    body.preview-dark {
        background-color: #0B0D13 !important;
        background-image: radial-gradient(ellipse 85% 42% at 50% 0%, rgba(159, 18, 57, 0.16), transparent 70%);
        color: #F4F4F5 !important;
        transition: background-color 280ms ease, color 280ms ease;
    }

    /* Navbar & Footer in Dark Mode */
    body.preview-dark header {
        background-color: #131620 !important;
        border-color: #242A3B !important;
        box-shadow: 0 10px 32px -8px rgba(0, 0, 0, 0.65) !important;
    }
    body.preview-dark header nav a:not(.bg-\[\#700B1A\]) {
        color: #A1A1AA !important;
    }
    body.preview-dark header nav a:not(.bg-\[\#700B1A\]):hover {
        color: #FFFFFF !important;
        background-color: #1E2436 !important;
    }
    body.preview-dark header a[href*="liquipedia"] {
        background-color: #182032 !important;
        border-color: #293654 !important;
    }
    body.preview-dark header a[href*="liquipedia"] img {
        filter: brightness(0) invert(1);
        opacity: 0.9;
    }
    body.preview-dark header a[href*="liquipedia"] span {
        color: #93C5FD !important;
    }
    body.preview-dark footer {
        border-color: #1E2433 !important;
        color: #9CA3AF !important;
    }

    /* Cards & Surfaces */
    body.preview-dark .card-custom,
    body.preview-dark .dna-slide-card,
    body.preview-dark #inferenceTraceModal > div,
    body.preview-dark #mapModalCard {
        background-color: #131620 !important;
        border-color: #242A3B !important;
    }
    body.preview-dark .preview-card-elevated {
        box-shadow:
            0 16px 38px -10px rgba(0, 0, 0, 0.72),
            0 4px 16px -2px rgba(190, 18, 60, 0.08) !important;
    }
    body.preview-dark .dna-slide-card[data-offset="0"] {
        border-color: #BE123C !important;
        box-shadow:
            0 30px 70px -15px rgba(0, 0, 0, 0.90),
            0 12px 34px -6px rgba(225, 29, 72, 0.25),
            0 0 0 3px rgba(225, 29, 72, 0.16) !important;
    }
    body.preview-dark .dna-slide-card[data-offset="-1"],
    body.preview-dark .dna-slide-card[data-offset="1"] {
        box-shadow: 0 20px 44px -12px rgba(0, 0, 0, 0.78) !important;
        filter: saturate(0.75) brightness(0.75) blur(0.4px);
    }
    body.preview-dark .dna-slide-card[data-offset="-1"]:hover,
    body.preview-dark .dna-slide-card[data-offset="1"]:hover {
        filter: saturate(0.95) brightness(0.92) blur(0px);
    }

    /* Inner Surfaces & Muted Fills */
    body.preview-dark .bg-\[\#FAF8F8\],
    body.preview-dark .bg-\[\#FAF8F8\]\/70,
    body.preview-dark .bg-\[\#FAF0F1\],
    body.preview-dark .bg-gray-50,
    body.preview-dark .bg-gray-100 {
        background-color: #191D2A !important;
    }
    body.preview-dark .bg-white:not(.team-logo-well) {
        background-color: #1A1F2E !important;
    }
    body.preview-dark .team-logo-well {
        background: rgba(255, 255, 255, 0.06) !important;
        border-color: #2E364D !important;
        box-shadow: 0 10px 26px -6px rgba(0, 0, 0, 0.65), 0 0 18px -4px rgba(225, 29, 72, 0.28) !important;
    }
    body.preview-dark .bg-\[\#FCECEE\],
    body.preview-dark .bg-\[\#FCECEE\]\/80,
    body.preview-dark .bg-\[\#FCECEE\]\/70,
    body.preview-dark .bg-\[\#FCECEE\]\/35 {
        background-color: rgba(190, 18, 60, 0.16) !important;
    }
    body.preview-dark .bg-\[\#FEE2E2\],
    body.preview-dark .bg-red-50,
    body.preview-dark .bg-red-50\/40 {
        background-color: rgba(220, 38, 38, 0.14) !important;
    }
    body.preview-dark .bg-emerald-50,
    body.preview-dark .bg-emerald-100 {
        background-color: rgba(16, 185, 129, 0.16) !important;
    }
    body.preview-dark .bg-purple-100 {
        background-color: rgba(147, 51, 234, 0.22) !important;
    }
    body.preview-dark .bg-rose-100 {
        background-color: rgba(225, 29, 72, 0.22) !important;
    }
    body.preview-dark .bg-gray-200,
    body.preview-dark .bg-gray-200\/80 {
        background-color: #252B3D !important;
    }
    body.preview-dark .bg-gray-300 {
        background-color: #323A52 !important;
    }

    /* Borders */
    body.preview-dark .border-\[\#F3E8E8\],
    body.preview-dark .border-\[\#FAF0F1\],
    body.preview-dark .border-\[\#E5E7EB\],
    body.preview-dark .border-gray-200,
    body.preview-dark .border-gray-300 {
        border-color: #262C3E !important;
    }
    body.preview-dark .border-\[\#F8B4BD\] {
        border-color: rgba(244, 63, 94, 0.35) !important;
    }
    body.preview-dark .border-\[\#700B1A\]\/20,
    body.preview-dark .border-\[\#700B1A\]\/35 {
        border-color: rgba(225, 29, 72, 0.35) !important;
    }
    body.preview-dark .border-red-200,
    body.preview-dark .border-red-300,
    body.preview-dark .border-\[\#FECACA\] {
        border-color: rgba(239, 68, 68, 0.35) !important;
    }
    body.preview-dark .border-emerald-200 {
        border-color: rgba(16, 185, 129, 0.35) !important;
    }

    /* Typography Contrast in Dark Mode */
    body.preview-dark .text-\[\#18181B\],
    body.preview-dark .text-gray-900,
    body.preview-dark .text-gray-800 {
        color: #F4F4F5 !important;
    }
    body.preview-dark .text-gray-700,
    body.preview-dark .text-gray-600 {
        color: #CBD5E1 !important;
    }
    body.preview-dark .text-gray-500,
    body.preview-dark .text-gray-400 {
        color: #94A3B8 !important;
    }
    body.preview-dark .text-\[\#700B1A\]:not(.bg-\[\#700B1A\]) {
        color: #FB7185 !important;
    }
    body.preview-dark .text-emerald-700,
    body.preview-dark .text-emerald-800 {
        color: #34D399 !important;
    }
    body.preview-dark .text-rose-700,
    body.preview-dark .text-red-600,
    body.preview-dark .text-red-700,
    body.preview-dark .text-red-800 {
        color: #FDA4AF !important;
    }
    body.preview-dark .text-amber-700 {
        color: #FBBF24 !important;
    }
    body.preview-dark .text-purple-700,
    body.preview-dark .text-purple-800 {
        color: #C084FC !important;
    }
    body.preview-dark .text-\[\#0A285F\] {
        color: #93C5FD !important;
    }

    /* Solid Crimson Primary Buttons in Dark Mode */
    body.preview-dark .bg-\[\#700B1A\] {
        background-color: #9F1239 !important;
        color: #FFFFFF !important;
    }
    body.preview-dark .bg-\[\#700B1A\]:hover,
    body.preview-dark #confirmDnaBtn:hover {
        background-color: #BE123C !important;
    }
    body.preview-dark #confirmDnaBtn {
        background: linear-gradient(135deg, #881337 0%, #BE123C 100%) !important;
        box-shadow: 0 14px 32px -6px rgba(225, 29, 72, 0.45) !important;
    }

    /* Inputs & Selects in Dark Mode */
    body.preview-dark input,
    body.preview-dark select {
        background-color: #141824 !important;
        border-color: #2A3145 !important;
        color: #F4F4F5 !important;
    }
    body.preview-dark input::placeholder {
        color: #64748B !important;
    }
    /* Dark Mode Only: Arena Background Backdrop */
    #draftDarkBackdrop {
        display: none;
    }
    html.theme-dark #draftDarkBackdrop,
    body.preview-dark #draftDarkBackdrop {
        display: block !important;
    }
    html.theme-dark .card-custom,
    body.preview-dark .card-custom,
    html.theme-dark .dna-slide-card,
    body.preview-dark .dna-slide-card {
        background-color: rgba(19, 22, 32, 0.93) !important;
        backdrop-filter: blur(12px);
    }

    body.preview-dark .text-white {
        color: #FFFFFF !important;
    }

    /* Specialty Hover Popover on Drafted Slots */
    .slot-specialty-tooltip {
        background-color: #18181B;
        color: #F4F4F5;
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow: 0 12px 28px -6px rgba(0, 0, 0, 0.45);
    }
    html.theme-dark .slot-specialty-tooltip,
    body.preview-dark .slot-specialty-tooltip {
        background-color: #1B2030;
        border-color: #334155;
        box-shadow: 0 14px 32px -6px rgba(0, 0, 0, 0.72);
    }

    /* Modal PILIH MAP: Stage 1 (Horizon Line) -> Stage 2 (GPU Expand Open, Mobile Safari Safe) */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    #mapPickerModal {
        opacity: 0;
        transition: opacity 220ms cubic-bezier(0.32, 0.72, 0, 1);
    }
    #mapPickerModal.is-visible {
        opacity: 1;
    }
    #mapModalScanLine {
        height: 2px;
        opacity: 0;
        transform: scaleX(0);
        -webkit-transform: scaleX(0);
        background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.92) 20%, #FB7185 50%, rgba(255, 255, 255, 0.92) 80%, transparent 100%);
        box-shadow: 0 0 18px rgba(244, 63, 94, 0.75), 0 0 8px rgba(255, 255, 255, 0.55);
        will-change: transform, opacity;
    }
    #mapModalScanLine.is-expanding {
        opacity: 1;
        transform: scaleX(1);
        -webkit-transform: scaleX(1);
        transition:
            transform 180ms cubic-bezier(0.32, 0.72, 0, 1),
            -webkit-transform 180ms cubic-bezier(0.32, 0.72, 0, 1),
            opacity 130ms ease;
    }
    #mapModalScanLine.is-fading {
        opacity: 0;
        transform: scaleX(1);
        -webkit-transform: scaleX(1);
        transition: opacity 160ms ease;
    }
    #mapModalScanLine.is-collapsing {
        opacity: 0;
        transform: scaleX(0);
        -webkit-transform: scaleX(0);
        transition:
            transform 220ms cubic-bezier(0.32, 0.72, 0, 1),
            -webkit-transform 220ms cubic-bezier(0.32, 0.72, 0, 1),
            opacity 200ms ease;
    }
    #mapModalCard {
        opacity: 0;
        transform-origin: center center;
        -webkit-transform-origin: center center;
        transform: scaleY(0.02) scaleX(0.96);
        -webkit-transform: scaleY(0.02) scaleX(0.96);
        will-change: transform, opacity;
    }
    #mapModalCard.is-open {
        opacity: 1;
        transform: scaleY(1) scaleX(1);
        -webkit-transform: scaleY(1) scaleX(1);
        transition:
            transform 270ms cubic-bezier(0.32, 0.72, 0, 1),
            -webkit-transform 270ms cubic-bezier(0.32, 0.72, 0, 1),
            opacity 90ms ease;
    }
    #mapModalCard.is-closing {
        opacity: 0;
        transform: scaleY(0.02) scaleX(0.96);
        -webkit-transform: scaleY(0.02) scaleX(0.96);
        transition:
            transform 200ms cubic-bezier(0.32, 0.72, 0, 1),
            -webkit-transform 200ms cubic-bezier(0.32, 0.72, 0, 1),
            opacity 170ms ease 30ms;
    }
    #mapModalContent {
        opacity: 0;
        transform: translate3d(0, 8px, 0);
        will-change: opacity, transform;
    }
    #mapModalContent.is-ready {
        opacity: 1;
        transform: translate3d(0, 0, 0);
        transition:
            opacity 210ms cubic-bezier(0.32, 0.72, 0, 1),
            transform 210ms cubic-bezier(0.32, 0.72, 0, 1);
    }
    #mapModalContent.is-hiding {
        opacity: 0;
        transform: translate3d(0, 6px, 0);
        transition:
            opacity 100ms ease,
            transform 100ms ease;
    }

    /* Inline Floating Dropdowns (DNA & Map) + Staggered Items */
    .arena-inline-dropdown {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translate3d(0, -8px, 0) scale(0.98);
        transform-origin: top center;
        transition:
            opacity 260ms cubic-bezier(0.32, 0.72, 0, 1),
            transform 260ms cubic-bezier(0.32, 0.72, 0, 1),
            visibility 260ms ease;
        will-change: opacity, transform;
    }
    .arena-inline-dropdown.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translate3d(0, 0, 0) scale(1);
    }
    .arena-inline-dropdown .arena-dd-item {
        opacity: 0;
        transform: translate3d(0, -6px, 0);
        transition:
            opacity 220ms cubic-bezier(0.32, 0.72, 0, 1),
            transform 220ms cubic-bezier(0.32, 0.72, 0, 1),
            background-color 150ms ease,
            border-color 150ms ease;
    }
    .arena-inline-dropdown.is-open .arena-dd-item {
        opacity: 1;
        transform: translate3d(0, 0, 0);
        transition-delay: var(--dd-delay, 0ms);
    }

    /* Fluid Sliding Center Tabs Indicator & Tab Content Transition */
    #centerTabIndicator {
        transition:
            transform 320ms cubic-bezier(0.32, 0.72, 0, 1),
            width 320ms cubic-bezier(0.32, 0.72, 0, 1);
        will-change: transform, width;
    }
    @keyframes centerPaneEnter {
        from { opacity: 0; transform: translate3d(0, 6px, 0); }
        to   { opacity: 1; transform: translate3d(0, 0, 0); }
    }
    .center-pane-enter {
        animation: centerPaneEnter 200ms cubic-bezier(0.32, 0.72, 0, 1) forwards;
    }
</style>
@endpush

@section('content')
<!-- PORTAL CURTAIN INTRO OVERLAY (OPSI 2) -->
<div id="draftPortalCurtain" class="fixed inset-0 z-50 pointer-events-none select-none overflow-hidden" aria-hidden="true">
    <div class="portal-top absolute top-0 left-0 right-0 h-1/2 bg-[#090B10] border-b border-rose-500/40 shadow-[0_8px_32px_rgba(225,29,72,0.25)]"></div>
    <div class="portal-bottom absolute bottom-0 left-0 right-0 h-1/2 bg-[#090B10] border-t border-rose-500/40 shadow-[0_-8px_32px_rgba(225,29,72,0.25)]"></div>
    <div class="portal-badge absolute inset-0 flex items-center justify-center px-4">
        <div class="px-5 py-2 rounded-full bg-[#131620]/95 border border-rose-500/50 text-white text-xs sm:text-sm font-black tracking-[0.2em] uppercase shadow-[0_0_30px_rgba(225,29,72,0.35)] flex items-center gap-2.5">
            <span class="w-2 h-2 rounded-full bg-rose-500 shadow-[0_0_10px_#F43F5E]"></span>
            <span>METASCOUT • DRAFT ARENA</span>
        </div>
    </div>
</div>

<!-- DARK MODE ONLY: ARENA STAGE BACKDROP (GELAPKAN SECUKUPNYA AGAR FOKUS TETAP KE CARD & DRAFT ARENA) -->
<div id="draftDarkBackdrop" class="fixed inset-0 z-0 pointer-events-none select-none overflow-hidden bg-[#0B0D13]" aria-hidden="true">
    <img id="draftDarkBackdropImg"
         src="/images/backgrounds/draft-arena-bg.jpg?v=2"
         alt=""
         class="w-full h-full object-cover object-center is-entering"
         style="opacity: 0.85; filter: brightness(0.82) contrast(1.05) saturate(0.95);">
    <!-- Soft Focus Vignette (arena lebih terang namun fokus tetap ke card) -->
    <div class="absolute inset-0" style="background: radial-gradient(ellipse at 50% 44%, rgba(11, 13, 19, 0.06) 0%, rgba(11, 13, 19, 0.34) 62%, rgba(11, 13, 19, 0.68) 100%);"></div>
    <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(11, 13, 19, 0.34) 0%, rgba(11, 13, 19, 0.02) 30%, rgba(11, 13, 19, 0.06) 72%, rgba(11, 13, 19, 0.48) 100%);"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[720px] h-[420px] rounded-full blur-[120px]" style="background: rgba(159, 18, 57, 0.14);"></div>
</div>

<div class="space-y-3 relative z-10">

    <!-- ========================================================================= -->
    <!-- STEP 1: CAROUSEL PILIH DNA TIM (FULL VIEWPORT CENTERED, NO SCROLLING)     -->
    <!-- ========================================================================= -->
    <section id="stepSelectDnaView" class="min-h-[calc(100vh-7.5rem)] sm:min-h-[calc(100vh-3rem)] flex flex-col justify-center space-y-3 sm:space-y-4 py-2 transition-all duration-300">
        <!-- Header Bar: Judul di Tengah -->
        <div class="relative flex items-center justify-center step1-rise-1">
            <div class="text-center">
                <h1 class="text-2xl sm:text-3xl font-black text-[#18181B] tracking-tight">
                    Pilih DNA Tim
                </h1>
            </div>
        </div>

        <!-- CAROUSEL 3D COVERFLOW STAGE (overflow-x: clip agar bayangan & border atas-bawah tidak terpotong) -->
        <div class="relative flex items-center justify-center px-1 sm:px-6 py-2 step1-rise-2" style="overflow-x: clip; overflow-y: visible;">
            <!-- Tombol Panah Kiri -->
            <button type="button"
                    onclick="shiftCarousel(-1)"
                    title="Tim Sebelumnya (Arrow Left)"
                    class="absolute left-1 sm:left-4 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white hover:bg-[#FCECEE] border border-[#F3E8E8] hover:border-[#700B1A] text-gray-700 hover:text-[#700B1A] flex items-center justify-center shadow-[0_8px_20px_-4px_rgba(24,24,27,0.14)] hover:shadow-[0_10px_24px_-4px_rgba(112,11,26,0.22)] hover:scale-105 active:scale-95 transition-all cursor-pointer z-40">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <!-- 3D Coverflow Stage (All 9 Slides Mounted for Smooth Sliding) -->
            <div id="carouselStage" class="dna-carousel-stage w-full max-w-5xl mx-auto">
                <!-- Slides rendered once & positioned smoothly via JS -->
            </div>

            <!-- Tombol Panah Kanan -->
            <button type="button"
                    onclick="shiftCarousel(1)"
                    title="Tim Berikutnya (Arrow Right)"
                    class="absolute right-1 sm:right-4 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white hover:bg-[#FCECEE] border border-[#F3E8E8] hover:border-[#700B1A] text-gray-700 hover:text-[#700B1A] flex items-center justify-center shadow-[0_8px_20px_-4px_rgba(24,24,27,0.14)] hover:shadow-[0_10px_24px_-4px_rgba(112,11,26,0.22)] hover:scale-105 active:scale-95 transition-all cursor-pointer z-40">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        <!-- Dot Indicators + CTA Button -->
        <div class="flex flex-col items-center gap-3 step1-rise-3">
            <div id="carouselDots" class="flex items-center justify-center gap-2">
                <!-- Populated via JS -->
            </div>

            <button type="button"
                    id="confirmDnaBtn"
                    onclick="openMapPickerModal('enter')"
                    class="bg-[#700B1A] hover:bg-[#550713] text-white font-black text-xs sm:text-sm px-8 py-3 rounded-2xl shadow-[0_14px_30px_-8px_rgba(112,11,26,0.45)] hover:shadow-[0_18px_36px_-8px_rgba(112,11,26,0.55)] flex items-center gap-2.5 transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer">
                <span id="confirmDnaBtnText">Pakai DNA Tim</span>
                <span class="text-base leading-none">&rarr;</span>
                <span>Pilih Map &amp; Draft</span>
            </button>
        </div>
    </section>


    <!-- ========================================================================= -->
    <!-- STEP 2: ARENA DRAFT 3-KOLOM (TIM SEKUTU • REKOMENDASI TENGAH • TIM MUSUH) -->
    <!-- ========================================================================= -->
    <section id="stepDraftArenaView" class="hidden space-y-2.5">

        <!-- 1. COMPACT TOP ARENA PANEL (HEADER + 2 ICON ACTIONS + DNA & MAP DROPDOWNS + COLLAPSIBLE HERO TIM) -->
        <div id="arenaTopBar" class="card-custom preview-card-elevated relative z-40 p-3.5 sm:px-5 sm:py-3.5">
            <!-- Baris 1: Judul Polos + 2 Tombol Ikon Ringkas (pr-12 di mobile agar aman dari burger) -->
            <div class="flex items-center justify-between gap-2 pr-12 lg:pr-0">
                <h2 class="text-sm sm:text-base font-black text-white tracking-tight">
                    Rekomendasi Draft
                </h2>

                <div class="flex items-center gap-1.5 flex-shrink-0">
                    <button type="button"
                            onclick="resetDraft()"
                            title="Draft Baru"
                            aria-label="Draft Baru"
                            class="w-9 h-9 rounded-xl bg-white/[0.05] hover:bg-white/[0.12] border border-white/10 text-slate-300 hover:text-white flex items-center justify-center transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </button>

                    <button type="button"
                            onclick="openInferenceTraceModal()"
                            title="Rumus SAW + Bayesian Shrinkage"
                            aria-label="Rumus"
                            class="w-9 h-9 rounded-xl bg-white/[0.05] hover:bg-white/[0.12] border border-white/10 text-slate-300 hover:text-white flex items-center justify-center transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Baris 2: Pemilih DNA & Map Sejajar (grid-cols-2 gap-2) -->
            <div class="grid grid-cols-2 gap-2 mt-2.5">
                <button type="button"
                        id="arenaDnaDropdownBtn"
                        aria-expanded="false"
                        onclick="toggleArenaDnaDropdown(event)"
                        class="w-full min-w-0 flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-white/[0.05] hover:bg-white/[0.10] border border-white/10 hover:border-white/20 transition cursor-pointer text-left">
                    <span class="flex items-center gap-2 min-w-0">
                        <img id="arenaDnaLogo" src="/images/teams/default.png" alt="Logo" class="team-logo-well w-5 h-5 object-contain rounded-full flex-shrink-0" onerror="this.src='/images/teams/default.png'">
                        <span id="arenaDnaName" class="text-xs font-extrabold text-white truncate">-</span>
                    </span>
                    <svg id="arenaDnaChevron" class="w-3.5 h-3.5 text-slate-400 flex-shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <button type="button"
                        id="arenaMapDropdownBtn"
                        aria-expanded="false"
                        aria-label="Pilih Map Pertandingan"
                        onclick="toggleArenaMapDropdown(event)"
                        class="w-full min-w-0 flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-white/[0.05] hover:bg-white/[0.10] border border-white/10 hover:border-white/20 transition cursor-pointer text-left">
                    <span class="flex items-center gap-2 min-w-0">
                        <span id="arenaMapThumbWrap" class="w-5 h-5 rounded-full overflow-hidden bg-white/10 text-rose-300 flex items-center justify-center flex-shrink-0">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                        </span>
                        <span id="arenaMapBtnLabel" class="text-xs font-extrabold text-white truncate">Map: Auto</span>
                    </span>
                    <svg id="arenaMapChevron" class="w-3.5 h-3.5 text-slate-400 flex-shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>

            <!-- Baris 3: Statistik Tim Collapsible (Default Tertutup) -->
            <div class="border-t border-white/[0.06] pt-2.5 mt-2.5">
                <button type="button"
                        id="arenaTeamStatsToggleBtn"
                        aria-expanded="false"
                        onclick="toggleArenaTeamStats()"
                        class="w-full flex items-center justify-between gap-2 text-[11px] font-bold cursor-pointer group">
                    <span class="flex items-center gap-2 text-slate-300 group-hover:text-white transition-colors tabular-nums">
                        <span>WR <strong id="arenaTeamStatsSummaryWr" class="text-emerald-400">0.0%</strong></span>
                        <span class="text-white/25">&middot;</span>
                        <span>Hero Tim</span>
                    </span>
                    <svg id="arenaTeamStatsChevron" class="w-3.5 h-3.5 text-slate-400 transition-transform duration-[300ms] ease-[cubic-bezier(0.32,0.72,0,1)]" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="arenaTeamStatsCollapse"
                     class="grid grid-rows-[0fr] opacity-0 transition-[grid-template-rows,opacity] duration-[300ms] ease-[cubic-bezier(0.32,0.72,0,1)]">
                    <div class="overflow-hidden">
                        <div class="pt-2.5 flex items-center justify-between flex-wrap gap-3 text-[11px]">
                            <div class="flex items-center gap-2 font-black tabular-nums">
                                <span class="text-emerald-400">W <span id="arenaDnaWinPct">0.0%</span></span>
                                <span class="text-white/25">/</span>
                                <span class="text-rose-400">L <span id="arenaDnaLosePct">0.0%</span></span>
                            </div>

                            <div class="flex items-center gap-4 flex-wrap">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Most Pick</span>
                                    <div id="arenaDnaMostPickHeads" class="flex items-center -space-x-1.5"></div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-rose-400">Most Ban</span>
                                    <div id="arenaDnaMostBanHeads" class="flex items-center -space-x-1.5"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inline Floating Dropdown: DNA Tim -->
            <div id="arenaDnaDropdown"
                 class="arena-inline-dropdown absolute left-0 right-0 sm:right-auto sm:w-80 top-[calc(100%+8px)] z-50 rounded-2xl bg-[#121829]/95 backdrop-blur-xl border border-white/15 shadow-2xl p-2">
                <div id="arenaDnaDropdownList" class="space-y-1 max-h-72 overflow-y-auto no-scrollbar">
                    <!-- Populated via JS -->
                </div>
            </div>

            <!-- Inline Floating Dropdown: Pilih Map -->
            <div id="arenaMapDropdown"
                 class="arena-inline-dropdown absolute left-0 right-0 sm:left-auto sm:w-80 top-[calc(100%+8px)] z-50 rounded-2xl bg-[#121829]/95 backdrop-blur-xl border border-white/15 shadow-2xl p-2">
                <div id="arenaMapDropdownList" class="space-y-1 max-h-72 overflow-y-auto no-scrollbar">
                    <!-- Populated via JS -->
                </div>
            </div>
        </div>

        <!-- 2. MOBILE COMPACT DRAFT FACE STRIP (KIRI SEKUTU • KANAN MUSUH) -->
        <div id="mobileDraftFaceStrip" class="lg:hidden card-custom preview-card-elevated p-2.5 space-y-2 border border-[#F3E8E8]">
            <div class="flex items-center justify-between text-[9.5px] font-black uppercase tracking-wider px-0.5">
                <div class="flex items-center gap-1.5 text-[#700B1A]">
                    <span class="w-2 h-2 rounded-full bg-[#700B1A]"></span>
                    <span>SEKUTU</span>
                    <span id="mobileAllyCountBadge" class="bg-[#FCECEE] border border-[#F8B4BD] px-1.5 py-0.2 rounded-full">0/5</span>
                </div>
                <span class="text-[9px] text-gray-400">TAP SLOT UNTUK ISI</span>
                <div class="flex items-center gap-1.5 text-red-600">
                    <span id="mobileEnemyCountBadge" class="bg-[#FEE2E2] border border-[#FECACA] px-1.5 py-0.2 rounded-full">0/5</span>
                    <span>MUSUH</span>
                    <span class="w-2 h-2 rounded-full bg-[#DC2626]"></span>
                </div>
            </div>

            <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-1">
                <div id="mobileAllyMiniSlots" class="flex items-center justify-start gap-0.5 sm:gap-1"></div>
                <span class="text-[9px] font-black text-gray-400 px-0.5 select-none">VS</span>
                <div id="mobileEnemyMiniSlots" class="flex items-center justify-end gap-0.5 sm:gap-1"></div>
            </div>
        </div>

        <!-- 3. GRID 3 KOLOM UTAMA: TIM SEKUTU (KIRI) • REKOMENDASI TENGAH • TIM MUSUH (KANAN) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

            <!-- KOLOM KIRI (3 cols, Desktop Only): TIM SEKUTU (5 SLOT VERTIKAL) -->
            <div class="hidden lg:block lg:col-span-3 card-custom preview-card-elevated relative hover:z-30 p-4 space-y-3 border-2 border-[#700B1A]/20" id="allyTeamCard">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#700B1A]"></span>
                        <h3 class="text-xs font-black uppercase tracking-wider text-[#18181B]">TIM SEKUTU</h3>
                    </div>
                    <span id="allyCountBadge" class="text-[10px] font-black text-[#700B1A] bg-[#FCECEE] border border-[#F8B4BD] px-2 py-0.5 rounded-full">0/5</span>
                </div>

                <!-- 5 Vertical Slots -->
                <div id="allySlotsContainer" class="space-y-2">
                    <!-- Populated via JS -->
                </div>

                <!-- Damage Ratio -->
                <div class="pt-2.5 border-t border-[#FAF0F1] space-y-1.5">
                    <div class="flex items-center justify-between text-[10px] font-black uppercase">
                        <span class="text-amber-700">PHYSICAL: <strong id="allyPhysPct">0%</strong></span>
                        <span class="text-purple-700">MAGIC: <strong id="allyMagPct">0%</strong></span>
                    </div>
                    <div class="w-full h-1.5 rounded-full overflow-hidden flex bg-gray-100 border border-[#F3E8E8]">
                        <div id="allyPhysBar" class="bg-amber-500 h-full transition-all duration-300" style="width: 0%;"></div>
                        <div id="allyMagBar" class="bg-purple-600 h-full transition-all duration-300" style="width: 0%;"></div>
                    </div>
                </div>

                <!-- Statistik Kontribusi Draft (Auto-hitung tiap pick) -->
                <div id="allyDraftStatsBox" class="pt-2.5 border-t border-[#FAF0F1] space-y-2">
                    <!-- Populated via JS -->
                </div>
            </div>

            <!-- KOLOM TENGAH (6 cols): REKOMENDASI PICK BERIKUTNYA + PICKER MANUAL / BAN / MATCH MIRIP -->
            <div id="centerPanelCard" class="lg:col-span-6 card-custom preview-card-elevated p-3 sm:p-5 space-y-2.5 sm:space-y-3">
                <!-- Header + 4 Tab 1 Baris dengan Fluid Sliding Indicator -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b border-white/[0.07]">
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm sm:text-lg font-black text-white tracking-tight" id="centerPanelTitle">
                            Rekomendasi pick
                        </h3>
                        <span id="recSyncBadge" class="hidden items-center gap-1 px-2 py-0.5 rounded-full bg-rose-500/20 border border-rose-400/35 text-rose-300 text-[9.5px] font-black uppercase tracking-wider">
                            <svg class="w-2.5 h-2.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg>
                            <span>SAW...</span>
                        </span>
                    </div>

                    <div id="centerTabsBar"
                         class="relative flex items-center flex-nowrap overflow-x-auto no-scrollbar max-w-full p-1 rounded-full bg-[#111728] border border-white/10 self-start sm:self-auto">
                        <span id="centerTabIndicator"
                              aria-hidden="true"
                              class="absolute top-1 bottom-1 left-0 rounded-full bg-gradient-to-r from-[#E11D48] to-[#9F1239] shadow-[0_4px_14px_rgba(225,29,72,0.35)] z-0 pointer-events-none"></span>

                        <button type="button" id="centerTab-rec" onclick="switchCenterTab('rec')"
                                class="relative z-10 px-2.5 sm:px-3 py-1.5 rounded-full text-[11px] sm:text-xs font-extrabold whitespace-nowrap flex-shrink-0 text-white transition-colors duration-200 cursor-pointer">
                            Rekomendasi
                        </button>
                        <button type="button" id="centerTab-picker" onclick="switchCenterTab('picker')"
                                class="relative z-10 px-2.5 sm:px-3 py-1.5 rounded-full text-[11px] sm:text-xs font-extrabold whitespace-nowrap flex-shrink-0 text-slate-400 hover:text-white transition-colors duration-200 cursor-pointer">
                            Semua Hero
                        </button>
                        <button type="button" id="centerTab-similar" onclick="switchCenterTab('similar')"
                                class="relative z-10 px-2.5 sm:px-3 py-1.5 rounded-full text-[11px] sm:text-xs font-extrabold whitespace-nowrap flex-shrink-0 text-slate-400 hover:text-white transition-colors duration-200 cursor-pointer">
                            Match Mirip
                        </button>
                        <button type="button" id="centerTab-stats" onclick="switchCenterTab('stats')"
                                class="relative z-10 px-2.5 sm:px-3 py-1.5 rounded-full text-[11px] sm:text-xs font-extrabold whitespace-nowrap flex-shrink-0 text-slate-400 hover:text-white transition-colors duration-200 inline-flex items-center gap-1.5 cursor-pointer">
                            <span>Statistik Draft</span>
                            <span id="statsDirtyDot" class="hidden w-1.5 h-1.5 rounded-full bg-rose-300 flex-shrink-0" title="Ada pembaruan statistik draft"></span>
                        </button>
                    </div>
                </div>

                <div id="recLoadingBar" class="h-0.5 w-full bg-[#700B1A] transition-all duration-300 opacity-0 rounded-full"></div>

                <!-- TAB 1: REKOMENDASI PICK BERIKUTNYA (SAW) -->
                <div id="centerContent-rec" class="space-y-2.5">
                    <!-- Lane Needed & Compact 1-Row Filter Pills -->
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-1 flex-wrap text-[10px]">
                            <span class="font-extrabold text-slate-400 uppercase tracking-wider mr-0.5">Lane:</span>
                            <div id="neededLanesBadgeList" class="flex items-center gap-1 flex-wrap">
                                <!-- Populated via JS -->
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 flex-nowrap overflow-x-auto no-scrollbar pb-0.5">
                            <button type="button" onclick="setRecLaneFilter('all', this)" class="rec-lane-btn px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-[#9F1239] text-white whitespace-nowrap flex-shrink-0 transition-colors cursor-pointer">Semua</button>
                            <button type="button" onclick="setRecLaneFilter('exp', this)" class="rec-lane-btn px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/[0.05] text-slate-300 hover:text-white whitespace-nowrap flex-shrink-0 transition-colors cursor-pointer">EXP</button>
                            <button type="button" onclick="setRecLaneFilter('jungle', this)" class="rec-lane-btn px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/[0.05] text-slate-300 hover:text-white whitespace-nowrap flex-shrink-0 transition-colors cursor-pointer">Jungle</button>
                            <button type="button" onclick="setRecLaneFilter('mid', this)" class="rec-lane-btn px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/[0.05] text-slate-300 hover:text-white whitespace-nowrap flex-shrink-0 transition-colors cursor-pointer">Mid</button>
                            <button type="button" onclick="setRecLaneFilter('gold', this)" class="rec-lane-btn px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/[0.05] text-slate-300 hover:text-white whitespace-nowrap flex-shrink-0 transition-colors cursor-pointer">Gold</button>
                            <button type="button" onclick="setRecLaneFilter('roam', this)" class="rec-lane-btn px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/[0.05] text-slate-300 hover:text-white whitespace-nowrap flex-shrink-0 transition-colors cursor-pointer">Roam</button>
                        </div>
                    </div>

                    <!-- Rekomendasi Map Paling Cocok (Auto / Belum Dipilih) -->
                    <div id="bestFitMapBanner" class="hidden rounded-2xl bg-[#FAF8F8] border border-[#F8B4BD] p-2.5 sm:p-3 space-y-2">
                    </div>

                    <div id="recommendedPicksList" class="space-y-2 sm:space-y-1.5 max-h-[440px] lg:max-h-[calc(100vh-340px)] min-h-[240px] overflow-y-auto pr-0.5">
                    </div>
                </div>

                <!-- TAB 2: PILIH HERO MANUAL (UNTUK ISI MUSUH / BAN / PICK BEBAS) -->
                <div id="centerContent-picker" class="hidden space-y-2.5">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                        <input type="text"
                               id="pickerSearchInput"
                               oninput="renderPickerGrid()"
                               placeholder="Cari hero untuk dimasukkan ke slot aktif..."
                               class="w-full bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl py-2 pl-9 pr-3 text-xs font-medium text-[#18181B] placeholder-gray-400 focus:outline-none focus:border-[#700B1A] transition">
                    </div>

                    <div class="flex items-center gap-1.5 flex-wrap text-xs">
                        <button type="button" onclick="setPickerLane('all', this)" class="picker-lane-btn px-3 py-1 rounded-full text-[11px] font-bold bg-[#700B1A] text-white cursor-pointer">All</button>
                        <button type="button" onclick="setPickerLane('roam', this)" class="picker-lane-btn px-3 py-1 rounded-full text-[11px] font-semibold bg-[#FAF8F8] text-gray-700 border border-[#F3E8E8] hover:bg-[#FCECEE] cursor-pointer">Roam</button>
                        <button type="button" onclick="setPickerLane('jungle', this)" class="picker-lane-btn px-3 py-1 rounded-full text-[11px] font-semibold bg-[#FAF8F8] text-gray-700 border border-[#F3E8E8] hover:bg-[#FCECEE] cursor-pointer">Jungle</button>
                        <button type="button" onclick="setPickerLane('mid', this)" class="picker-lane-btn px-3 py-1 rounded-full text-[11px] font-semibold bg-[#FAF8F8] text-gray-700 border border-[#F3E8E8] hover:bg-[#FCECEE] cursor-pointer">Mid Lane</button>
                        <button type="button" onclick="setPickerLane('exp', this)" class="picker-lane-btn px-3 py-1 rounded-full text-[11px] font-semibold bg-[#FAF8F8] text-gray-700 border border-[#F3E8E8] hover:bg-[#FCECEE] cursor-pointer">Exp Lane</button>
                        <button type="button" onclick="setPickerLane('gold', this)" class="picker-lane-btn px-3 py-1 rounded-full text-[11px] font-semibold bg-[#FAF8F8] text-gray-700 border border-[#F3E8E8] hover:bg-[#FCECEE] cursor-pointer">Gold Lane</button>
                    </div>

                    <div id="heroPickerGrid" class="grid grid-cols-4 sm:grid-cols-6 gap-2 max-h-[calc(100vh-400px)] min-h-[240px] overflow-y-auto pr-1">
                        <!-- Populated via JS -->
                    </div>
                </div>

                <!-- TAB 3: MATCH MIRIP (JACCARD SIMILARITY) -->
                <div id="centerContent-similar" class="hidden space-y-2.5">
                    <div id="similarMatchesContainer" class="space-y-2.5 max-h-[calc(100vh-320px)] min-h-[280px] overflow-y-auto pr-0.5">
                        <!-- Populated via JS -->
                    </div>
                </div>

                <!-- TAB 4: STATISTIK KONTRIBUSI DRAFT (ATRIBUT & SPECIALTY CSV) -->
                <div id="centerContent-stats" class="hidden space-y-3 max-h-[calc(100vh-310px)] min-h-[280px] overflow-y-auto pr-0.5">
                    <!-- Populated via JS -->
                </div>

            </div>

            <!-- KOLOM KANAN (3 cols, Desktop Only): TIM MUSUH (5 SLOT VERTIKAL) -->
            <div class="hidden lg:block lg:col-span-3 card-custom preview-card-elevated relative hover:z-30 p-4 space-y-3 border border-[#F3E8E8]" id="enemyTeamCard">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#DC2626]"></span>
                        <h3 class="text-xs font-black uppercase tracking-wider text-[#18181B]">TIM MUSUH</h3>
                    </div>
                    <span id="enemyCountBadge" class="text-[10px] font-black text-red-700 bg-[#FEE2E2] border border-[#FECACA] px-2 py-0.5 rounded-full">0/5</span>
                </div>

                <!-- 5 Vertical Slots -->
                <div id="enemySlotsContainer" class="space-y-2">
                    <!-- Populated via JS -->
                </div>

                <!-- Damage Ratio -->
                <div class="pt-2.5 border-t border-[#FAF0F1] space-y-1.5">
                    <div class="flex items-center justify-between text-[10px] font-black uppercase">
                        <span class="text-amber-700">PHYSICAL: <strong id="enemyPhysPct">0%</strong></span>
                        <span class="text-purple-700">MAGIC: <strong id="enemyMagPct">0%</strong></span>
                    </div>
                    <div class="w-full h-1.5 rounded-full overflow-hidden flex bg-gray-100 border border-[#F3E8E8]">
                        <div id="enemyPhysBar" class="bg-amber-500 h-full transition-all duration-300" style="width: 0%;"></div>
                        <div id="enemyMagBar" class="bg-purple-600 h-full transition-all duration-300" style="width: 0%;"></div>
                    </div>
                </div>

                <!-- Statistik Kontribusi Draft (Auto-hitung tiap pick) -->
                <div id="enemyDraftStatsBox" class="pt-2.5 border-t border-[#FAF0F1] space-y-2">
                    <!-- Populated via JS -->
                </div>
            </div>

        </div>

    </section>

</div>

<!-- MODAL RUMUS & ATURAN -->
<div id="inferenceTraceModal" class="fixed inset-0 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 z-50 opacity-0 pointer-events-none transition-all duration-300">
    <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[88vh] flex flex-col shadow-2xl overflow-hidden border border-[#F3E8E8]">
        <div class="px-6 py-4 bg-[#FAF8F8] border-b border-[#F3E8E8] flex items-center justify-between">
            <div>
                <h3 class="font-black text-sm text-[#18181B] uppercase tracking-wider">Rumus SAW + Bayesian Shrinkage</h3>
                <p class="text-[11px] text-gray-500 font-medium">Transparansi perhitungan skor rekomendasi draft murni berbasis data MetaScout</p>
            </div>
            <button type="button" onclick="closeInferenceTraceModal()" class="w-8 h-8 rounded-full bg-white hover:bg-gray-100 border border-gray-200 text-gray-500 flex items-center justify-center cursor-pointer">✕</button>
        </div>
        <div class="p-6 overflow-y-auto space-y-3 text-xs text-gray-700 leading-relaxed">
            <div class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-2xl p-4 space-y-2">
                <div class="font-black text-[#700B1A] uppercase text-[11px]">Rumus Utama Hybrid SAW</div>
                <p class="font-mono text-[11px] bg-white border border-[#F3E8E8] rounded-xl p-2.5 text-[#18181B]">
                    Score(h) = w_α · S_dna(h) + w_β · S_comp(h) + w_γ · S_counter(h) + w_δ · S_map(h)
                </p>
                <ul class="list-disc pl-4 space-y-1 text-[11px] text-gray-600">
                    <li><strong>S_dna (w_α = 25%):</strong> Model 3 Bayesian Shrinkage preferensi tim dengan <em>Respect Ban</em> lawan: <code class="font-mono">(picks_tim + 0,25·opp_bans + 5·p_global) / (total_eff_tim + 5)</code>.</li>
                    <li><strong>S_comp (w_β = 25%):</strong> Pengurangan jarak L1 5 Atribut Coach tim sekutu menuju Target Profil pemenang T_k.</li>
                    <li><strong>S_counter (w_γ = 25%):</strong> Bayesian Shrinkage Win Rate head-to-head kandidat terhadap hero musuh (m = 5).</li>
                    <li><strong>S_map (w_δ = 25%):</strong> Varian B <em>Weighted Presence-Affinity</em> pada map aktif terpilih: <code class="font-mono">(picks_map + 0,5·bans_map + 5·p_global) / (total_weighted_map + 5)</code>.</li>
                    <li><strong>Re-Normalisasi Otomatis:</strong> Kriteria yang belum aktif (misal Map <em>Auto</em>, atau Ally/Enemy masih kosong) dilewati sehingga total bobot aktif selalu = 100% (misal 33,3% masing-masing saat Map <em>Auto</em>).</li>
                </ul>
            </div>
            <div id="modalActiveWeightsInfo" class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-2xl p-4 text-[11px]">
            </div>
        </div>
        <div class="px-6 py-3 bg-[#FAF8F8] border-t border-[#F3E8E8] flex justify-end">
            <button type="button" onclick="closeInferenceTraceModal()" class="px-4 py-1.5 bg-[#700B1A] text-white text-xs font-bold rounded-xl cursor-pointer">Tutup</button>
        </div>
    </div>
</div>

<!-- MODAL PILIH MAP (CENTER LINE -> EXPAND CARD + CIRCULAR MAP ICONS & TEAM WR) -->
<div id="mapPickerModal"
     onclick="if (event.target === this) closeMapPickerModal()"
     class="fixed inset-0 bg-black/55 backdrop-blur-[4px] flex items-center justify-center p-3 sm:p-4 z-50 hidden">
    <div class="relative w-full max-w-2xl flex items-center justify-center">
        <!-- Tahap 1: Garis Lurus Bercahaya di Tengah -->
        <div id="mapModalScanLine"
             class="pointer-events-none absolute left-0 right-0 top-1/2 -translate-y-1/2 rounded-full z-20"></div>

        <!-- Tahap 2: Card Modal Melebar dari Tengah -->
        <div id="mapModalCard"
             class="relative w-full bg-[#131620] rounded-3xl max-h-[88vh] flex flex-col shadow-2xl overflow-hidden border border-white/15">
            <div id="mapModalContent" class="flex flex-col min-h-0">
                <div class="px-5 py-3.5 border-b border-white/10 flex items-center justify-between gap-3">
                    <h3 class="font-black text-sm text-white uppercase tracking-wider">PILIH MAP</h3>
                    <button type="button" onclick="closeMapPickerModal()" class="w-8 h-8 rounded-full bg-white/[0.06] hover:bg-white/15 border border-white/15 text-slate-300 hover:text-white flex items-center justify-center cursor-pointer flex-shrink-0 transition-colors">✕</button>
                </div>

                <div class="p-5 sm:p-6 overflow-y-auto">
                    <div id="mapPickerGrid" class="flex flex-wrap items-start justify-center gap-5 sm:gap-6">
                        <!-- Populated via JS: Auto + Active Circular Maps with Team WR -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TOAST NOTIFICATION -->
<div id="toastNotification" class="fixed bottom-6 right-6 bg-[#18181B] text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-xl opacity-0 pointer-events-none translate-y-3 transition-all duration-300 z-50">
    <span id="toastMessage">Notifikasi</span>
</div>

@push('scripts')
<script>
    const allTeamsDnaList = @json($allTeamsDna ?? []);
    const pickerHeroes = @json($pickerHeroes ?? []);
    const defaultPicks = @json($defaultPicks ?? []);
    const initialInferenceData = @json($initialInference ?? null);

    let carouselIndex = 0;
    let selectedTeamName = allTeamsDnaList.length > 0 ? allTeamsDnaList[0].team_name : '';
    let selectedMapType = '';

    let latestInferenceData = initialInferenceData;
    let currentRecommendations = (initialInferenceData && (initialInferenceData.saw_recommendations || initialInferenceData.recommendations))
        ? (initialInferenceData.saw_recommendations || initialInferenceData.recommendations)
        : defaultPicks;

    let allyTeam = [];
    let enemyTeam = [];
    let allyLanes = [];
    let enemyLanes = [];

    // Active target slot
    let activeTarget = { team: 'ally', index: 0, type: 'pick' };
    let centerTab = 'rec';
    let recLaneFilter = 'all';
    let pickerLaneFilter = 'all';
    let expandedRecHeroId = null;

    document.addEventListener('DOMContentLoaded', () => {
        initPreviewTheme();
        mountCarouselSlides();
        renderCarousel();
        initCarouselInteractions();
        renderArena();

        const curtain = document.getElementById('draftPortalCurtain');
        if (curtain) {
            setTimeout(() => {
                curtain.style.display = 'none';
            }, 1450);
        }
    });

    function initPreviewTheme() {
        document.documentElement.classList.add('theme-dark');
        document.body.classList.add('preview-dark');
    }

    // =========================================================================
    // STEP 1: CAROUSEL PILIH DNA TIM (3D COVERFLOW SLIDE STAGE)
    // =========================================================================
    function initCarouselInteractions() {
        const stage = document.getElementById('carouselStage');
        if (stage) {
            let touchStartX = null;
            let mouseDownX = null;
            let wheelCooldown = false;

            stage.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0]?.screenX ?? null;
            }, { passive: true });
            stage.addEventListener('touchend', (e) => {
                if (touchStartX === null) return;
                const touchEndX = e.changedTouches[0]?.screenX ?? touchStartX;
                const dx = touchEndX - touchStartX;
                if (Math.abs(dx) > 36) {
                    shiftCarousel(dx < 0 ? 1 : -1);
                }
                touchStartX = null;
            }, { passive: true });

            // Mouse click-and-drag support on desktop
            stage.addEventListener('mousedown', (e) => {
                if (e.button !== 0) return;
                mouseDownX = e.clientX;
                stage.classList.add('is-dragging');
            });
            window.addEventListener('mouseup', (e) => {
                if (mouseDownX === null) return;
                const dx = e.clientX - mouseDownX;
                stage.classList.remove('is-dragging');
                if (Math.abs(dx) > 45) {
                    shiftCarousel(dx < 0 ? 1 : -1);
                }
                mouseDownX = null;
            });

            // Two-finger horizontal trackpad / wheel swipe
            stage.addEventListener('wheel', (e) => {
                if (Math.abs(e.deltaX) > Math.abs(e.deltaY) && Math.abs(e.deltaX) > 20) {
                    e.preventDefault();
                    if (wheelCooldown) return;
                    wheelCooldown = true;
                    shiftCarousel(e.deltaX > 0 ? 1 : -1);
                    setTimeout(() => { wheelCooldown = false; }, 340);
                }
            }, { passive: false });
        }

        document.addEventListener('keydown', (e) => {
            const tag = (e.target && e.target.tagName) ? e.target.tagName.toUpperCase() : '';
            if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') return;
            const step1 = document.getElementById('stepSelectDnaView');
            if (!step1 || step1.classList.contains('hidden')) return;
            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                shiftCarousel(-1);
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                shiftCarousel(1);
            }
        });
    }

    function mountCarouselSlides() {
        const stage = document.getElementById('carouselStage');
        if (!stage || allTeamsDnaList.length === 0) return;

        stage.innerHTML = allTeamsDnaList.map((team, idx) => {
            const winRate = Number(team.win_rate || 0);
            const loseRate = Math.max(0, 100 - winRate);
            const wrStr = winRate.toFixed(1);
            const lrStr = loseRate.toFixed(1);
            const wins = Number(team.wins || 0);
            const losses = Number(team.losses || 0);
            const teamNameSafe = escHtml(team.team_name);
            const teamLogoSafe = safeImgSrc(team.team_logo, '/images/teams/default.png');

            const top3Picked = (team.top_heroes || []).slice(0, 3);
            const top3Banned = (team.top_bans || []).slice(0, 3);

            const desktopPickedHtml = top3Picked.length > 0 ? top3Picked.map(h => {
                const hName = escHtml(h.hero);
                const hSrc = safeImgSrc(h.portrait, '');
                const hWr = escHtml(h.win_rate_formatted || ((h.win_rate || 0) + '%'));
                return `
                <div class="bg-[#FAF8F8] hover:bg-white border border-[#F3E8E8] rounded-xl p-1.5 flex items-center gap-2 shadow-[0_4px_12px_-4px_rgba(24,24,27,0.07)] transition-all duration-200">
                    <img src="${hSrc}" alt="${hName}" data-hero-name="${hName}" class="w-8 h-8 rounded-full object-cover border border-[#F3E8E8] bg-white shadow-2xs flex-shrink-0" onerror="onHeroImgError(this, '700B1A')">
                    <div class="min-w-0">
                        <div class="font-black text-[11px] text-[#18181B] truncate">${hName}</div>
                        <div class="text-[9px] font-bold text-gray-500">${Number(h.picks || 0)}x • <span class="text-emerald-700">${hWr}</span></div>
                    </div>
                </div>
            `;
            }).join('') : '<div class="col-span-3 text-[11px] text-gray-400 italic">Belum ada data pick</div>';

            const desktopBannedHtml = top3Banned.length > 0 ? top3Banned.map(b => {
                const bName = escHtml(b.hero);
                const bSrc = safeImgSrc(b.portrait, '');
                const bRate = escHtml(b.ban_rate_formatted || ((b.ban_rate || 0) + '%'));
                return `
                <div class="bg-[#FAF8F8] hover:bg-white border border-[#F3E8E8] rounded-xl p-1.5 flex items-center gap-2 shadow-[0_4px_12px_-4px_rgba(24,24,27,0.07)] transition-all duration-200">
                    <img src="${bSrc}" alt="${bName}" data-hero-name="${bName}" class="w-8 h-8 rounded-full object-cover border border-red-200 bg-white shadow-2xs flex-shrink-0" onerror="onHeroImgError(this, 'DC2626')">
                    <div class="min-w-0">
                        <div class="font-black text-[11px] text-[#18181B] truncate">${bName}</div>
                        <div class="text-[9px] font-bold text-red-700">${Number(b.bans || 0)}x • ${bRate}</div>
                    </div>
                </div>
            `;
            }).join('') : '<div class="col-span-3 text-[11px] text-gray-400 italic">Belum ada data ban</div>';

            const mobilePickedHtml = top3Picked.length > 0 ? top3Picked.map(h => {
                const hName = escHtml(h.hero);
                const hSrc = safeImgSrc(h.portrait, '');
                const hWr = escHtml(h.win_rate_formatted || ((h.win_rate || 0) + '%'));
                return `
                <div class="relative group flex-shrink-0" title="${hName} • ${Number(h.picks || 0)}x (${hWr})">
                    <img src="${hSrc}" alt="${hName}" data-hero-name="${hName}" class="w-10 h-10 rounded-full object-cover border-2 border-[#F8B4BD] bg-white shadow-sm" onerror="onHeroImgError(this, '700B1A')">
                </div>
            `;
            }).join('') : '<span class="text-[10.5px] text-gray-400 italic">Belum ada data pick</span>';

            const mobileBannedHtml = top3Banned.length > 0 ? top3Banned.map(b => {
                const bName = escHtml(b.hero);
                const bSrc = safeImgSrc(b.portrait, '');
                const bRate = escHtml(b.ban_rate_formatted || ((b.ban_rate || 0) + '%'));
                return `
                <div class="relative group flex-shrink-0" title="${bName} • ${Number(b.bans || 0)}x (${bRate})">
                    <img src="${bSrc}" alt="${bName}" data-hero-name="${bName}" class="w-10 h-10 rounded-full object-cover border-2 border-red-300 bg-white shadow-sm" onerror="onHeroImgError(this, 'DC2626')">
                </div>
            `;
            }).join('') : '<span class="text-[10.5px] text-gray-400 italic">Belum ada data ban</span>';

            return `
                <div class="dna-slide-card bg-white border-2 border-[#F3E8E8] rounded-3xl p-4 sm:p-5 space-y-3 sm:space-y-3.5 overflow-hidden select-none"
                     data-slide-idx="${idx}"
                     data-win-rate="${winRate}"
                     onclick="handleSlideClick(${idx})">

                    <!-- Specular Light Sheen on Arrival -->
                    <div class="dna-sheen-layer"></div>

                    <!-- AREA ATAS: CLEAN GAME MOOD (LOGO & NAMA TIM) -->
                    <div class="relative flex items-center justify-between gap-3 pb-2.5 sm:pb-3 border-b border-[#FAF0F1]">
                        <div class="flex items-center gap-3.5 relative z-10">
                            <div class="team-logo-well w-11 h-11 sm:w-14 sm:h-14 rounded-2xl bg-gradient-to-br from-white to-[#FAF8F8] border border-[#F3E8E8] p-1.5 flex items-center justify-center shadow-[0_10px_24px_-6px_rgba(112,11,26,0.20)] flex-shrink-0">
                                <img src="${teamLogoSafe}" alt="${teamNameSafe}" class="w-full h-full object-contain" onerror="this.src='/images/teams/default.png'">
                            </div>
                            <div>
                                <h2 class="text-lg sm:text-2xl font-black text-[#18181B] tracking-tight leading-none">${teamNameSafe}</h2>
                                <div class="dna-accent-bar h-1 rounded-full bg-gradient-to-r from-[#700B1A] to-[#F8B4BD] mt-1.5"></div>
                            </div>
                        </div>
                        <img src="${teamLogoSafe}" alt="" aria-hidden="true" class="w-12 h-12 sm:w-14 sm:h-14 object-contain opacity-[0.06] pointer-events-none select-none flex-shrink-0">
                    </div>

                    <!-- AREA TENGAH KE BAWAH: STAT W%/L% + MOST PICKED & MOST BANNED -->
                    <div class="space-y-2.5 sm:space-y-3">
                        <!-- Stat Win & Lose Persentase -->
                        <div class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-2xl p-2.5 sm:p-3 space-y-1.5 shadow-[inset_0_1px_2px_rgba(24,24,27,0.03),0_4px_14px_-6px_rgba(24,24,27,0.06)]">
                            <div class="flex items-baseline justify-between gap-2 flex-wrap">
                                <div>
                                    <div class="text-[9px] font-black uppercase tracking-wider text-gray-400">Win Rate (W)</div>
                                    <div class="text-xl sm:text-2xl font-black text-[#700B1A] leading-none mt-0.5 tabular-nums"><span data-count-pct="${wrStr}" data-count-decimals="1">${wrStr}%</span></div>
                                </div>
                                <div class="text-right">
                                    <div class="text-[9px] font-black uppercase tracking-wider text-gray-400">Lose Rate (L)</div>
                                    <div class="text-xl sm:text-2xl font-black text-gray-400 leading-none mt-0.5 tabular-nums"><span data-count-pct="${lrStr}" data-count-decimals="1">${lrStr}%</span></div>
                                </div>
                            </div>
                            <div class="w-full h-2 rounded-full overflow-hidden flex bg-gray-200/80 shadow-inner">
                                <div class="dna-win-fill bg-gradient-to-r from-[#700B1A] to-[#991B1B] h-full shadow-[0_0_10px_rgba(112,11,26,0.35)]" style="width: ${winRate}%"></div>
                                <div class="bg-gray-300 h-full transition-all duration-500" style="width: ${loseRate}%"></div>
                            </div>
                            <div class="flex items-center justify-between text-[10.5px] font-extrabold tabular-nums">
                                <span class="text-emerald-700"><span data-count-int="${wins}">${wins}</span> Win</span>
                                <span class="text-rose-700"><span data-count-int="${losses}">${losses}</span> Lose</span>
                            </div>
                        </div>

                        <!-- Desktop (>= 640px): Tampilan Lengkap Kartu Most Pick & Most Ban -->
                        <div class="hidden sm:block space-y-3">
                            <div class="space-y-1">
                                <div class="text-[9.5px] font-black uppercase tracking-wider text-gray-500">Most Picked (Top 3)</div>
                                <div class="grid grid-cols-3 gap-2">
                                    ${desktopPickedHtml}
                                </div>
                            </div>

                            <div class="space-y-1">
                                <div class="text-[9.5px] font-black uppercase tracking-wider text-red-600">Most Banned (Top 3)</div>
                                <div class="grid grid-cols-3 gap-2">
                                    ${desktopBannedHtml}
                                </div>
                            </div>
                        </div>

                        <!-- Mobile (< 640px): Ringkas Muka Hero Saja Side-by-Side -->
                        <div class="grid grid-cols-2 gap-2.5 pt-0.5 sm:hidden">
                            <div class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-2xl p-2 flex flex-col items-center justify-center gap-1.5">
                                <div class="text-[9px] font-black uppercase tracking-wider text-gray-500">Most Pick</div>
                                <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                    ${mobilePickedHtml}
                                </div>
                            </div>

                            <div class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-2xl p-2 flex flex-col items-center justify-center gap-1.5">
                                <div class="text-[9px] font-black uppercase tracking-wider text-red-600">Most Banned</div>
                                <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                    ${mobileBannedHtml}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function handleSlideClick(idx) {
        if (idx !== carouselIndex) {
            goToCarouselIndex(idx);
        }
    }

    function shiftCarousel(delta) {
        if (allTeamsDnaList.length === 0) return;
        carouselIndex = (carouselIndex + delta + allTeamsDnaList.length) % allTeamsDnaList.length;
        renderCarousel();
    }

    function goToCarouselIndex(idx) {
        if (allTeamsDnaList.length === 0) return;
        carouselIndex = ((idx % allTeamsDnaList.length) + allTeamsDnaList.length) % allTeamsDnaList.length;
        renderCarousel();
    }

    function renderCarousel() {
        if (allTeamsDnaList.length === 0) return;

        const len = allTeamsDnaList.length;
        const currTeam = allTeamsDnaList[carouselIndex];
        selectedTeamName = currTeam.team_name;

        const slides = document.querySelectorAll('#carouselStage .dna-slide-card');
        slides.forEach((slide) => {
            const idx = Number(slide.getAttribute('data-slide-idx'));
            let diff = idx - carouselIndex;
            if (diff > len / 2) diff -= len;
            if (diff < -len / 2) diff += len;

            const prevOffset = slide.getAttribute('data-offset');
            let nextOffset = '';
            if (diff === 0) {
                nextOffset = '0';
            } else if (diff === -1 || diff === 1 || diff === -2 || diff === 2) {
                nextOffset = String(diff);
            } else {
                nextOffset = diff < 0 ? 'hidden-left' : 'hidden-right';
            }

            // Prevent back-of-circle ghost crossing between far left & far right
            const isWrappingHidden = (
                (prevOffset === 'hidden-left' && (nextOffset === 'hidden-right' || nextOffset === '2')) ||
                (prevOffset === 'hidden-right' && (nextOffset === 'hidden-left' || nextOffset === '-2')) ||
                (prevOffset === '-2' && nextOffset === 'hidden-right') ||
                (prevOffset === '2' && nextOffset === 'hidden-left')
            );

            if (isWrappingHidden) {
                slide.classList.add('no-slide-transition');
                slide.setAttribute('data-offset', nextOffset);
                void slide.offsetWidth;
                slide.classList.remove('no-slide-transition');
            } else {
                slide.setAttribute('data-offset', nextOffset);
            }

            if (diff === 0) {
                slide.classList.add('border-[#700B1A]');
                slide.classList.remove('border-[#F3E8E8]');

                // Trigger arrival sheen + logo pop + win bar fill sweep + number count-up
                if (prevOffset !== '0') {
                    slide.classList.remove('is-arriving');
                    void slide.offsetWidth;
                    slide.classList.add('is-arriving');

                    const winBar = slide.querySelector('.dna-win-fill');
                    const targetWin = slide.getAttribute('data-win-rate') || '0';
                    if (winBar) {
                        winBar.style.transition = 'none';
                        winBar.style.width = '0%';
                        void winBar.offsetWidth;
                        winBar.style.transition = '';
                        winBar.style.width = targetWin + '%';
                    }

                    if (typeof window.__metaCountUp === 'function') {
                        window.__metaCountUp(slide, { duration: 0.72 });
                    } else {
                        setTimeout(() => {
                            if (typeof window.__metaCountUp === 'function') {
                                window.__metaCountUp(slide, { duration: 0.72 });
                            }
                        }, 120);
                    }
                }
            } else {
                slide.classList.remove('border-[#700B1A]', 'is-arriving');
                slide.classList.add('border-[#F3E8E8]');
            }
        });

        // Update Dot Indicators
        const dotsEl = document.getElementById('carouselDots');
        if (dotsEl) {
            dotsEl.innerHTML = allTeamsDnaList.map((t, idx) => `
                <button type="button"
                        onclick="goToCarouselIndex(${idx})"
                        title="${t.team_name}"
                        class="h-2 rounded-full transition-all duration-300 cursor-pointer ${idx === carouselIndex ? 'w-7 bg-[#700B1A] shadow-[0_2px_8px_rgba(112,11,26,0.35)]' : 'w-2 bg-gray-300 hover:bg-[#F8B4BD]'}"></button>
            `).join('');
        }

        // Update CTA Text
        const ctaText = document.getElementById('confirmDnaBtnText');
        if (ctaText && currTeam) {
            ctaText.textContent = `Pakai DNA ${currTeam.team_name}`;
        }
    }

    function enterDraftArena() {
        const currTeam = allTeamsDnaList[carouselIndex];
        if (!currTeam) return;
        selectedTeamName = currTeam.team_name;

        const step1 = document.getElementById('stepSelectDnaView');
        const step2 = document.getElementById('stepDraftArenaView');
        const bgImg = document.getElementById('draftDarkBackdropImg');

        const revealStep2 = () => {
            step1.classList.add('hidden');
            step2.classList.remove('hidden', 'animate-view-enter');

            const logoEl = document.getElementById('arenaDnaLogo');
            const nameEl = document.getElementById('arenaDnaName');
            if (logoEl) logoEl.src = currTeam.team_logo || '/images/teams/default.png';
            if (nameEl) nameEl.textContent = currTeam.team_name;

            updateArenaMapButton();
            updateArenaHeaderDnaSummary(currTeam);
            renderArena();
            positionCenterTabIndicator(false);
            requestAnimationFrame(() => positionCenterTabIndicator(false));
            syncServerDraft();

            if (window.gsap && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                if (bgImg) {
                    bgImg.classList.remove('is-entering');
                    window.gsap.to(bgImg, { scale: 1.045, duration: 0.7, ease: 'power2.out' });
                }
                window.gsap.fromTo('#arenaTopBar',
                    { opacity: 0, y: -14 },
                    { opacity: 1, y: 0, duration: 0.42, ease: 'power3.out', clearProps: 'transform' }
                );
                window.gsap.fromTo('#mobileDraftFaceStrip',
                    { opacity: 0, y: 12 },
                    { opacity: 1, y: 0, duration: 0.42, delay: 0.06, ease: 'power3.out', clearProps: 'transform' }
                );
                window.gsap.fromTo('#allyTeamCard',
                    { opacity: 0, x: -24 },
                    { opacity: 1, x: 0, duration: 0.48, delay: 0.08, ease: 'power3.out', clearProps: 'transform' }
                );
                window.gsap.fromTo('#centerPanelCard',
                    { opacity: 0, y: 20, scale: 0.98 },
                    { opacity: 1, y: 0, scale: 1, duration: 0.5, delay: 0.14, ease: 'power3.out', clearProps: 'transform' }
                );
                window.gsap.fromTo('#enemyTeamCard',
                    { opacity: 0, x: 24 },
                    { opacity: 1, x: 0, duration: 0.48, delay: 0.08, ease: 'power3.out', clearProps: 'transform' }
                );
            } else {
                void step2.offsetWidth;
                step2.classList.add('animate-view-enter');
            }
        };

        if (window.gsap && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            window.gsap.to(step1, {
                opacity: 0,
                scale: 0.97,
                y: -10,
                duration: 0.22,
                ease: 'power2.in',
                onComplete: () => {
                    window.gsap.set(step1, { clearProps: 'opacity,transform' });
                    revealStep2();
                }
            });
        } else {
            revealStep2();
        }
    }

    function updateArenaHeaderDnaSummary(team) {
        if (!team) return;
        const winRate = Number(team.win_rate || 0);
        const loseRate = Math.max(0, 100 - winRate);

        const summaryWrEl = document.getElementById('arenaTeamStatsSummaryWr');
        if (summaryWrEl) {
            summaryWrEl.textContent = winRate.toFixed(1) + '%';
            summaryWrEl.className = winRate >= 50 ? 'text-emerald-400' : 'text-rose-400';
        }

        const winEl = document.getElementById('arenaDnaWinPct');
        const loseEl = document.getElementById('arenaDnaLosePct');
        if (winEl) winEl.textContent = winRate.toFixed(1) + '%';
        if (loseEl) loseEl.textContent = loseRate.toFixed(1) + '%';

        const renderHeadStack = (items, isBan) => {
            if (!items || items.length === 0) {
                return '<span class="text-[9.5px] text-slate-500 px-1">-</span>';
            }
            const borderClass = isBan ? 'border-rose-400/70' : 'border-white/20';
            const fallbackBg = isBan ? 'DC2626' : '700B1A';
            return items.slice(0, 3).map(item => {
                const name = item.hero || '';
                const nameSafe = escHtml(name);
                const statLabel = isBan
                    ? `${Number(item.bans || 0)}x ban (${item.ban_rate_formatted || ((item.ban_rate || 0) + '%')})`
                    : `${Number(item.picks || 0)}x pick (${item.win_rate_formatted || ((item.win_rate || 0) + '%')})`;
                const statLabelSafe = escHtml(statLabel);
                const portrait = safeImgSrc(item.portrait, `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=${fallbackBg}&color=fff`);
                return `
                    <img src="${portrait}"
                         alt="${nameSafe}"
                         title="${nameSafe} • ${statLabelSafe}"
                         data-hero-name="${nameSafe}"
                         class="w-6 h-6 rounded-full object-cover border ${borderClass} bg-[#111728] shadow-xs transition-transform duration-150 hover:scale-125 hover:z-20 cursor-pointer"
                         onerror="onHeroImgError(this, '${fallbackBg}')">
                `;
            }).join('');
        };

        const pickHeadsEl = document.getElementById('arenaDnaMostPickHeads');
        const banHeadsEl = document.getElementById('arenaDnaMostBanHeads');
        if (pickHeadsEl) pickHeadsEl.innerHTML = renderHeadStack(team.top_heroes || [], false);
        if (banHeadsEl) banHeadsEl.innerHTML = renderHeadStack(team.top_bans || [], true);
    }

    let isArenaTeamStatsOpen = false;
    function toggleArenaTeamStats() {
        isArenaTeamStatsOpen = !isArenaTeamStatsOpen;
        const collapse = document.getElementById('arenaTeamStatsCollapse');
        const chevron = document.getElementById('arenaTeamStatsChevron');
        const btn = document.getElementById('arenaTeamStatsToggleBtn');
        if (collapse) {
            collapse.classList.toggle('grid-rows-[1fr]', isArenaTeamStatsOpen);
            collapse.classList.toggle('opacity-100', isArenaTeamStatsOpen);
            collapse.classList.toggle('grid-rows-[0fr]', !isArenaTeamStatsOpen);
            collapse.classList.toggle('opacity-0', !isArenaTeamStatsOpen);
        }
        if (chevron) {
            chevron.style.transform = isArenaTeamStatsOpen ? 'rotate(180deg)' : 'rotate(0deg)';
        }
        if (btn) {
            btn.setAttribute('aria-expanded', isArenaTeamStatsOpen ? 'true' : 'false');
        }
    }

    function renderArenaDnaDropdownList() {
        const list = document.getElementById('arenaDnaDropdownList');
        if (!list) return;
        list.innerHTML = allTeamsDnaList.map((team, idx) => {
            const tName = team.team_name || '';
            const isActive = tName.toLowerCase() === String(selectedTeamName || '').toLowerCase();
            const wr = Number(team.win_rate || 0).toFixed(1);
            const logo = safeImgSrc(team.team_logo, '/images/teams/default.png');
            return `
                <button type="button"
                        style="--dd-delay: ${idx * 26}ms;"
                        onclick="selectDnaTeamFromDropdown(${idx})"
                        class="arena-dd-item w-full flex items-center justify-between gap-2.5 px-3 py-2 rounded-xl border text-left transition cursor-pointer ${isActive ? 'bg-[#9F1239]/25 border-rose-500/45 text-white' : 'bg-transparent border-transparent hover:bg-white/[0.06] text-slate-200'}">
                    <span class="flex items-center gap-2.5 min-w-0">
                        <img src="${logo}" alt="${escHtml(tName)}" class="team-logo-well w-7 h-7 object-contain rounded-full flex-shrink-0" onerror="this.src='/images/teams/default.png'">
                        <span class="text-xs font-extrabold truncate">${escHtml(tName)}</span>
                    </span>
                    <span class="text-[11px] font-black tabular-nums flex-shrink-0 ${Number(team.win_rate || 0) >= 50 ? 'text-emerald-400' : 'text-rose-400'}">${wr}% WR</span>
                </button>
            `;
        }).join('');
    }

    function renderArenaMapDropdownList() {
        const list = document.getElementById('arenaMapDropdownList');
        if (!list) return;

        const activeTeamObj = allTeamsDnaList.find(
            (t) => String(t.team_name || '').toLowerCase() === String(selectedTeamName || '').toLowerCase()
        ) || allTeamsDnaList[carouselIndex] || null;
        const teamMapRates = (activeTeamObj && activeTeamObj.map_win_rates) ? activeTeamObj.map_win_rates : {};
        const isAuto = !selectedMapType;

        const autoRow = `
            <button type="button"
                    style="--dd-delay: 0ms;"
                    onclick="selectMapFromDropdown('')"
                    class="arena-dd-item w-full flex items-center justify-between gap-2.5 px-3 py-2 rounded-xl border text-left transition cursor-pointer ${isAuto ? 'bg-[#9F1239]/25 border-rose-500/45 text-white' : 'bg-transparent border-transparent hover:bg-white/[0.06] text-slate-200'}">
                <span class="flex items-center gap-2.5 min-w-0">
                    <span class="w-8 h-8 rounded-full bg-gradient-to-br from-[#700B1A] to-[#9F1239] text-white flex items-center justify-center flex-shrink-0 border border-white/15">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-xs font-extrabold leading-tight">Auto</span>
                        <span class="block text-[10px] font-bold text-slate-400 leading-tight">Best Fit</span>
                    </span>
                </span>
                ${isAuto ? '<span class="w-5 h-5 rounded-full bg-[#9F1239] text-white text-[10px] font-black flex items-center justify-center">✓</span>' : ''}
            </button>
        `;

        const mapRows = availableMapsList.map((m, idx) => {
            const name = m.name || 'Standard Map';
            const mKey = String(name).toLowerCase().replace(/[^a-z0-9]/g, '');
            const imgUrl = getMapImageUrl(name);
            const isActive = selectedMapType && selectedMapType.toLowerCase() === name.toLowerCase();

            const stat = teamMapRates[mKey] || null;
            const hasGames = Boolean(stat && Number(stat.games) > 0 && stat.win_rate !== null && typeof stat.win_rate === 'number');
            const wrVal = hasGames ? Number(stat.win_rate) : null;
            const wrText = hasGames ? ('WR ' + wrVal.toFixed(1) + '%') : '—';
            const wrCls = hasGames ? (wrVal >= 50 ? 'text-emerald-400' : 'text-rose-400') : 'text-slate-500';

            const thumb = imgUrl
                ? `<img src="${escHtml(imgUrl)}" alt="${escHtml(name)}" class="w-8 h-8 rounded-full object-cover border border-white/15 flex-shrink-0">`
                : `<span class="w-8 h-8 rounded-full bg-[#1E2436] border border-white/15 flex items-center justify-center text-rose-400 flex-shrink-0">M</span>`;

            return `
                <button type="button"
                        style="--dd-delay: ${(idx + 1) * 28}ms;"
                        onclick="selectMapFromDropdown('${escJs(name)}')"
                        class="arena-dd-item w-full flex items-center justify-between gap-2.5 px-3 py-2 rounded-xl border text-left transition cursor-pointer ${isActive ? 'bg-[#9F1239]/25 border-rose-500/45 text-white' : 'bg-transparent border-transparent hover:bg-white/[0.06] text-slate-200'}">
                    <span class="flex items-center gap-2.5 min-w-0">
                        ${thumb}
                        <span class="text-xs font-extrabold truncate">${escHtml(name)}</span>
                    </span>
                    <span class="text-[11px] font-black tabular-nums flex-shrink-0 ${wrCls}">${wrText}</span>
                </button>
            `;
        }).join('');

        list.innerHTML = autoRow + mapRows;
    }

    function closeArenaDropdowns() {
        const dnaDd = document.getElementById('arenaDnaDropdown');
        const mapDd = document.getElementById('arenaMapDropdown');
        const dnaBtn = document.getElementById('arenaDnaDropdownBtn');
        const mapBtn = document.getElementById('arenaMapDropdownBtn');
        const dnaChev = document.getElementById('arenaDnaChevron');
        const mapChev = document.getElementById('arenaMapChevron');

        if (dnaDd) dnaDd.classList.remove('is-open');
        if (mapDd) mapDd.classList.remove('is-open');
        if (dnaBtn) dnaBtn.setAttribute('aria-expanded', 'false');
        if (mapBtn) mapBtn.setAttribute('aria-expanded', 'false');
        if (dnaChev) dnaChev.style.transform = 'rotate(0deg)';
        if (mapChev) mapChev.style.transform = 'rotate(0deg)';
    }

    function toggleArenaDnaDropdown(e) {
        if (e) e.stopPropagation();
        const dnaDd = document.getElementById('arenaDnaDropdown');
        const mapDd = document.getElementById('arenaMapDropdown');
        const dnaBtn = document.getElementById('arenaDnaDropdownBtn');
        const mapBtn = document.getElementById('arenaMapDropdownBtn');
        const dnaChev = document.getElementById('arenaDnaChevron');
        const mapChev = document.getElementById('arenaMapChevron');
        if (!dnaDd) return;

        const willOpen = !dnaDd.classList.contains('is-open');
        if (mapDd) mapDd.classList.remove('is-open');
        if (mapBtn) mapBtn.setAttribute('aria-expanded', 'false');
        if (mapChev) mapChev.style.transform = 'rotate(0deg)';

        if (willOpen) {
            renderArenaDnaDropdownList();
            requestAnimationFrame(() => {
                dnaDd.classList.add('is-open');
            });
            if (dnaBtn) dnaBtn.setAttribute('aria-expanded', 'true');
            if (dnaChev) dnaChev.style.transform = 'rotate(180deg)';
        } else {
            dnaDd.classList.remove('is-open');
            if (dnaBtn) dnaBtn.setAttribute('aria-expanded', 'false');
            if (dnaChev) dnaChev.style.transform = 'rotate(0deg)';
        }
    }

    function toggleArenaMapDropdown(e) {
        if (e) e.stopPropagation();
        const mapDd = document.getElementById('arenaMapDropdown');
        const dnaDd = document.getElementById('arenaDnaDropdown');
        const mapBtn = document.getElementById('arenaMapDropdownBtn');
        const dnaBtn = document.getElementById('arenaDnaDropdownBtn');
        const mapChev = document.getElementById('arenaMapChevron');
        const dnaChev = document.getElementById('arenaDnaChevron');
        if (!mapDd) return;

        const willOpen = !mapDd.classList.contains('is-open');
        if (dnaDd) dnaDd.classList.remove('is-open');
        if (dnaBtn) dnaBtn.setAttribute('aria-expanded', 'false');
        if (dnaChev) dnaChev.style.transform = 'rotate(0deg)';

        if (willOpen) {
            renderArenaMapDropdownList();
            requestAnimationFrame(() => {
                mapDd.classList.add('is-open');
            });
            if (mapBtn) mapBtn.setAttribute('aria-expanded', 'true');
            if (mapChev) mapChev.style.transform = 'rotate(180deg)';
        } else {
            mapDd.classList.remove('is-open');
            if (mapBtn) mapBtn.setAttribute('aria-expanded', 'false');
            if (mapChev) mapChev.style.transform = 'rotate(0deg)';
        }
    }

    function selectDnaTeamFromDropdown(idx) {
        const team = allTeamsDnaList[idx];
        if (!team) return;
        carouselIndex = idx;
        selectedTeamName = team.team_name;
        renderCarousel();

        const logoEl = document.getElementById('arenaDnaLogo');
        const nameEl = document.getElementById('arenaDnaName');
        if (logoEl) logoEl.src = team.team_logo || '/images/teams/default.png';
        if (nameEl) nameEl.textContent = team.team_name;

        updateArenaHeaderDnaSummary(team);
        closeArenaDropdowns();
        syncServerDraft();
        showToast(`Draft DNA diganti ke ${team.team_name}`);
    }

    function selectMapFromDropdown(mapName) {
        selectedMapType = mapName ? String(mapName).trim() : '';
        updateArenaMapButton();
        closeArenaDropdowns();
        syncServerDraft();
        if (selectedMapType) {
            showToast(`Filter Map aktif: ${selectedMapType} (4 Kriteria SAW)`);
        } else {
            showToast('Mode Map Auto (Saran Best Fit aktif setelah pick)');
        }
    }

    document.addEventListener('click', (e) => {
        if (!e.target.closest('#arenaTopBar')) {
            closeArenaDropdowns();
        }
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeArenaDropdowns();
            closeMapPickerModal();
        }
    });

    function backToDnaSelector() {
        const step1 = document.getElementById('stepSelectDnaView');
        const step2 = document.getElementById('stepDraftArenaView');
        const bgImg = document.getElementById('draftDarkBackdropImg');

        step2.classList.add('hidden');
        step1.classList.remove('hidden', 'animate-view-enter');

        if (window.gsap && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            if (bgImg) {
                window.gsap.to(bgImg, { scale: 1, duration: 0.65, ease: 'power2.out' });
            }
            window.gsap.fromTo(step1,
                { opacity: 0, y: 12, scale: 0.985 },
                { opacity: 1, y: 0, scale: 1, duration: 0.36, ease: 'power3.out', clearProps: 'transform,opacity' }
            );
        } else {
            void step1.offsetWidth;
            step1.classList.add('animate-view-enter');
        }
    }

    // =========================================================================
    // STEP 2: ARENA DRAFT 3-KOLOM
    // =========================================================================
    function renderArena() {
        renderSideSlots('ally');
        renderSideSlots('enemy');
        updateDamageBars();
        renderSideDraftStats('ally', allyTeam);
        renderSideDraftStats('enemy', enemyTeam);
        renderCenterDraftStats();
        renderBestFitMapBanner();
        renderRecommendationsList();
        renderPickerGrid();
        renderSimilarMatches(latestInferenceData?.similar_matches || []);
    }

    function resolveSlotLaneCode(laneStr, fallbackHeroObj = null) {
        const str = String(laneStr || '').toLowerCase();
        if (str.includes('roam')) return 'ROAM';
        if (str.includes('mid')) return 'MID';
        if (str.includes('jungle') || str.includes('jgl')) return 'JGL';
        if (str.includes('gold')) return 'GOLD';
        if (str.includes('exp')) return 'EXP';
        return fallbackHeroObj ? resolveSlotLaneCode(fallbackHeroObj.lane, null) : 'EXP';
    }

    function resolveDefaultLane(heroObj) {
        return resolveSlotLaneCode(heroObj?.lane || '', null);
    }

    function selectSpecificSlot(team, index, type) {
        activeTarget = { team, index, type: 'pick' };
        switchCenterTab(team === 'enemy' ? 'picker' : 'rec');
        renderArena();
    }

    function setStatsDirtyDot(visible) {
        const dot = document.getElementById('statsDirtyDot');
        if (!dot) return;
        dot.classList.toggle('hidden', !visible);
    }

    function positionCenterTabIndicator(animate = true) {
        const indicator = document.getElementById('centerTabIndicator');
        const activeBtn = document.getElementById('centerTab-' + centerTab);
        if (!indicator || !activeBtn) return;

        if (!animate) {
            indicator.style.transition = 'none';
        }
        indicator.style.width = activeBtn.offsetWidth + 'px';
        indicator.style.transform = 'translate3d(' + activeBtn.offsetLeft + 'px, 0, 0)';
        if (!animate) {
            void indicator.offsetWidth;
            indicator.style.transition = '';
        }
    }

    function switchCenterTab(tab) {
        centerTab = tab;
        if (tab === 'stats') {
            setStatsDirtyDot(false);
        }
        ['rec', 'picker', 'similar', 'stats'].forEach(t => {
            const contentEl = document.getElementById('centerContent-' + t);
            const btnEl = document.getElementById('centerTab-' + t);
            if (contentEl) {
                if (t === tab) {
                    contentEl.classList.remove('hidden', 'center-pane-enter');
                    void contentEl.offsetWidth;
                    contentEl.classList.add('center-pane-enter');
                } else {
                    contentEl.classList.add('hidden');
                    contentEl.classList.remove('center-pane-enter');
                }
            }
            if (btnEl) {
                const extraCls = (t === 'stats') ? ' inline-flex items-center gap-1.5' : '';
                const textCls = (t === tab) ? 'text-white' : 'text-slate-400 hover:text-white';
                btnEl.className = 'relative z-10 px-2.5 sm:px-3 py-1.5 rounded-full text-[11px] sm:text-xs font-extrabold whitespace-nowrap flex-shrink-0 transition-colors duration-200 cursor-pointer' + extraCls + ' ' + textCls;
            }
        });

        positionCenterTabIndicator(true);

        const titleEl = document.getElementById('centerPanelTitle');
        if (titleEl) {
            const titles = {
                rec: 'Rekomendasi pick',
                picker: 'Pilih hero manual',
                similar: 'Referensi match mirip (MPL ID S18)',
                stats: 'Statistik Kontribusi Draft (Sekutu vs Musuh)'
            };
            titleEl.textContent = titles[tab] || titles.rec;
        }
    }

    window.addEventListener('resize', () => positionCenterTabIndicator(false));

    function renderSideSlots(team) {
        const container = document.getElementById(team + 'SlotsContainer');
        const mobileContainer = document.getElementById(team === 'ally' ? 'mobileAllyMiniSlots' : 'mobileEnemyMiniSlots');
        const countBadge = document.getElementById(team + 'CountBadge');
        const mobileCountBadge = document.getElementById(team === 'ally' ? 'mobileAllyCountBadge' : 'mobileEnemyCountBadge');
        const teamList = team === 'ally' ? allyTeam : enemyTeam;
        const laneList = team === 'ally' ? allyLanes : enemyLanes;
        const prefix = team === 'ally' ? 'S' : 'M';

        if (countBadge) countBadge.textContent = `${teamList.length}/5`;
        if (mobileCountBadge) mobileCountBadge.textContent = `${teamList.length}/5`;
        if (container) container.innerHTML = '';
        if (mobileContainer) mobileContainer.innerHTML = '';

        for (let i = 0; i < 5; i++) {
            const heroName = teamList[i];
            const isActive = (activeTarget.team === team && activeTarget.type === 'pick' && activeTarget.index === i);

            if (mobileContainer) {
                const mini = document.createElement('div');
                if (heroName) {
                    const heroObj = pickerHeroes.find(h => h.name.toLowerCase() === heroName.toLowerCase()) || {};
                    const heroNameSafe = escHtml(heroName);
                    const portraitSafe = safeImgSrc(heroObj.portrait, `https://ui-avatars.com/api/?name=${encodeURIComponent(heroName)}&background=700B1A&color=fff`);
                    const ringCls = team === 'ally' ? 'border-[#700B1A]' : 'border-red-500';
                    mini.className = 'relative flex-shrink-0';
                    mini.innerHTML = `
                        <button type="button" onclick="selectSpecificSlot('${team}', ${i}, 'pick')" title="${heroNameSafe}" class="w-[26px] h-[26px] sm:w-8 sm:h-8 rounded-lg overflow-hidden border-2 ${ringCls} shadow-xs block cursor-pointer">
                            <img src="${portraitSafe}" alt="${heroNameSafe}" class="w-full h-full object-cover" onerror="onHeroImgError(this, '700B1A')">
                        </button>
                        <button type="button" onclick="event.stopPropagation(); removePick('${team}', ${i})" title="Hapus ${heroNameSafe}" class="absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-white text-red-600 border border-red-200 text-[8.5px] font-black leading-none flex items-center justify-center shadow-xs cursor-pointer">×</button>
                    `;
                } else {
                    const activeRing = isActive
                        ? (team === 'ally' ? 'border-2 border-[#700B1A] bg-[#FCECEE] text-[#700B1A]' : 'border-2 border-red-500 bg-red-50 text-red-600')
                        : 'border border-dashed border-gray-300 bg-[#FAF8F8] text-gray-400';
                    mini.className = 'flex-shrink-0';
                    mini.innerHTML = `
                        <button type="button" onclick="selectSpecificSlot('${team}', ${i}, 'pick')" title="Pilih ${team === 'ally' ? 'Sekutu' : 'Musuh'} ${i + 1}" class="w-[26px] h-[26px] sm:w-8 sm:h-8 rounded-lg ${activeRing} text-[9px] font-black flex items-center justify-center transition cursor-pointer">
                            ${prefix}${i + 1}
                        </button>
                    `;
                }
                mobileContainer.appendChild(mini);
            }

            if (!container) continue;
            const row = document.createElement('div');

            if (heroName) {
                const heroObj = pickerHeroes.find(h => h.name.toLowerCase() === heroName.toLowerCase()) || {};
                const portrait = heroObj.portrait || `https://ui-avatars.com/api/?name=${encodeURIComponent(heroName)}&background=700B1A&color=fff`;
                const curLane = laneList[i] || resolveDefaultLane(heroObj);
                const accentBorder = team === 'ally' ? 'border-[#700B1A]/35 bg-[#FCECEE]/35' : 'border-red-200 bg-red-50/40';
                const selectStyle = team === 'ally' ? 'text-[#700B1A] border-[#F3E8E8]' : 'text-red-700 border-red-200';
                const specialties = Array.isArray(heroObj.specialties) && heroObj.specialties.length > 0
                    ? heroObj.specialties
                    : [];
                const heroNameSafe = escHtml(heroName);
                const portraitSafe = safeImgSrc(heroObj.portrait, `https://ui-avatars.com/api/?name=${encodeURIComponent(heroName)}&background=700B1A&color=fff`);
                const roleLabel = heroObj.role ? (heroObj.role.charAt(0).toUpperCase() + heroObj.role.slice(1)) : 'Hero';
                const specBadges = specialties.length > 0
                    ? specialties.map(sp =>
                        `<span class="px-2 py-0.5 rounded-full text-[9.5px] font-extrabold bg-[#9F1239]/25 text-[#FDA4AF] border border-[#FDA4AF]/25 whitespace-nowrap">${escHtml(sp)}</span>`
                    ).join('')
                    : `<span class="text-[9.5px] text-gray-400 italic">Tidak ada data specialty</span>`;

                row.className = `group relative hover:z-30 flex items-center justify-between gap-2 p-2 rounded-xl border ${accentBorder} transition`;
                row.innerHTML = `
                    <!-- Hover Specialty Tooltip -->
                    <div class="slot-specialty-tooltip pointer-events-none opacity-0 translate-y-1 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-150 absolute bottom-full left-2 mb-1.5 z-40 rounded-xl px-2.5 py-2 min-w-[168px] max-w-[230px]">
                        <div class="flex items-center justify-between gap-2 text-[9px] font-bold uppercase tracking-wider text-gray-400 mb-1">
                            <span>Specialty</span>
                            <span class="text-gray-300">${escHtml(roleLabel)}</span>
                        </div>
                        <div class="flex items-center gap-1 flex-wrap">
                            ${specBadges}
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 min-w-0">
                        <img src="${portraitSafe}" alt="${heroNameSafe}" data-hero-name="${heroNameSafe}" class="w-9 h-9 rounded-xl object-cover border border-white shadow-2xs flex-shrink-0" onerror="onHeroImgError(this, '700B1A')">
                        <div class="min-w-0">
                            <div class="font-black text-xs text-[#18181B] truncate">${heroNameSafe}</div>
                            <select onchange="changeSlotLane('${team}', ${i}, this.value)" class="mt-0.5 bg-white border ${selectStyle} text-[9px] font-black rounded px-1.5 py-0.2 focus:outline-none cursor-pointer">
                                <option value="ROAM" ${curLane === 'ROAM' ? 'selected' : ''}>ROAM</option>
                                <option value="JGL" ${curLane === 'JGL' ? 'selected' : ''}>JGL</option>
                                <option value="MID" ${curLane === 'MID' ? 'selected' : ''}>MID</option>
                                <option value="EXP" ${curLane === 'EXP' ? 'selected' : ''}>EXP</option>
                                <option value="GOLD" ${curLane === 'GOLD' ? 'selected' : ''}>GOLD</option>
                            </select>
                        </div>
                    </div>
                    <button type="button" onclick="removePick('${team}', ${i})" title="Hapus ${heroNameSafe}" class="w-6 h-6 rounded-full bg-white hover:bg-red-50 text-gray-400 hover:text-red-600 border border-[#F3E8E8] flex items-center justify-center text-xs font-bold transition cursor-pointer flex-shrink-0">×</button>
                `;
            } else {
                const activeCls = isActive
                    ? (team === 'ally' ? 'border-2 border-[#700B1A] bg-[#FCECEE]/70 ring-2 ring-[#700B1A]/15' : 'border-2 border-[#DC2626] bg-red-50 ring-2 ring-red-200')
                    : 'border border-dashed border-[#E5E7EB] bg-[#FAF8F8] hover:border-[#700B1A]/60';
                const badgeCls = isActive
                    ? (team === 'ally' ? 'bg-[#700B1A] text-white' : 'bg-[#DC2626] text-white')
                    : 'bg-white border border-[#F3E8E8] text-gray-500';

                row.className = `flex items-center justify-between gap-2.5 p-2 rounded-xl ${activeCls} cursor-pointer transition`;
                row.onclick = () => selectSpecificSlot(team, i, 'pick');
                row.innerHTML = `
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-xl ${badgeCls} flex items-center justify-center text-[11px] font-black">${prefix}${i + 1}</span>
                        <span class="text-xs font-bold ${isActive ? 'text-[#18181B]' : 'text-gray-400'}">Pick ${i + 1}</span>
                    </div>
                    ${isActive ? '<span class="text-[9px] font-black uppercase text-[#700B1A] pr-1">Aktif</span>' : ''}
                `;
            }
            container.appendChild(row);
        }
    }

    function computeTeamDamage(teamList) {
        if (!teamList || teamList.length === 0) return { phys: 0, mag: 0 };
        let phys = 0, mag = 0;
        teamList.forEach(name => {
            const h = pickerHeroes.find(item => item.name.toLowerCase() === name.toLowerCase());
            const dmg = h ? (h.damage_type || 'Physical') : 'Physical';
            if (dmg === 'Physical') phys += 1;
            else if (dmg === 'Magic') mag += 1;
            else { phys += 0.5; mag += 0.5; }
        });
        const physPct = Math.round((phys / teamList.length) * 100);
        return { phys: physPct, mag: 100 - physPct };
    }

    function updateDamageBars() {
        const updateSide = (prefix, teamList) => {
            const dist = computeTeamDamage(teamList);
            const pEl = document.getElementById(prefix + 'PhysPct');
            const mEl = document.getElementById(prefix + 'MagPct');
            const pBar = document.getElementById(prefix + 'PhysBar');
            const mBar = document.getElementById(prefix + 'MagBar');
            if (pEl) pEl.textContent = `${dist.phys}%`;
            if (mEl) mEl.textContent = `${dist.mag}%`;
            if (pBar) pBar.style.width = `${dist.phys}%`;
            if (mBar) mBar.style.width = `${dist.mag}%`;
        };
        updateSide('ally', allyTeam);
        updateSide('enemy', enemyTeam);
    }

    const COACH_ATTR_DEFS = [
        { key: 'crowd_control',  short: 'CC',   label: 'Crowd Control',  barColor: 'bg-purple-500',  textColor: 'text-purple-700' },
        { key: 'sustainability', short: 'SUS',  label: 'Sustainability', barColor: 'bg-emerald-500', textColor: 'text-emerald-700' },
        { key: 'attack_power',   short: 'ATK',  label: 'Attack Power',   barColor: 'bg-rose-500',    textColor: 'text-rose-700' },
        { key: 'mobility',       short: 'MOB',  label: 'Mobility',       barColor: 'bg-blue-500',    textColor: 'text-blue-700' },
        { key: 'lane_control',   short: 'LANE', label: 'Lane Control',   barColor: 'bg-amber-500',   textColor: 'text-amber-700' },
    ];

    function cleanSpecialtyLabel(sp) {
        return String(sp ?? '').replace(/[()]/g, '').trim();
    }

    function formatContributorNames(list, includeValue = true) {
        if (!Array.isArray(list) || list.length === 0) return '-';
        const formatted = list.map(item => includeValue
            ? `${escHtml(item.name)} (${Number(item.value)})`
            : escHtml(item.name)
        );
        if (formatted.length === 1) return formatted[0];
        if (formatted.length === 2) return `${formatted[0]} & ${formatted[1]}`;
        return `${formatted.slice(0, -1).join(', ')} & ${formatted[formatted.length - 1]}`;
    }

    function computeTeamDraftStats(teamList) {
        const count = Array.isArray(teamList) ? teamList.length : 0;
        if (count === 0) {
            return {
                count: 0,
                grandTotal: 0,
                attributes: [],
                byKey: {},
                specialties: [],
                heroContributions: [],
                summaryHtml: ''
            };
        }

        const resolvedHeroes = teamList.map(name => {
            const found = pickerHeroes.find(h => (h.name || '').toLowerCase() === String(name).toLowerCase()) || {};
            const attrs = found.coach_attrs || {
                sustainability: 5,
                attack_power: 5,
                crowd_control: 5,
                mobility: 5,
                lane_control: 5
            };
            const cleanSpecs = Array.from(new Set(
                (Array.isArray(found.specialties) ? found.specialties : [])
                    .map(cleanSpecialtyLabel)
                    .filter(Boolean)
            ));
            return {
                name: found.name || name,
                portrait: found.portrait || '',
                role: found.role || '',
                attrs,
                specialties: cleanSpecs
            };
        });

        let grandTotal = 0;
        const attrRaw = {};

        COACH_ATTR_DEFS.forEach(def => {
            let sum = 0;
            const contributors = resolvedHeroes.map(h => {
                const val = Number(h.attrs?.[def.key] ?? 0);
                sum += val;
                return { name: h.name, value: val };
            }).sort((a, b) => (b.value !== a.value) ? (b.value - a.value) : a.name.localeCompare(b.name));

            grandTotal += sum;
            attrRaw[def.key] = { ...def, sum, contributors };
        });

        const attributes = COACH_ATTR_DEFS.map(def => {
            const item = attrRaw[def.key];
            const pct = grandTotal > 0 ? (item.sum / grandTotal) * 100 : 0;
            const avg = count > 0 ? (item.sum / count) : 0;
            const maxVal = item.contributors[0]?.value ?? 0;
            const cutoff = Math.max(1, Math.ceil(maxVal * 0.6));
            const topContributors = maxVal > 0
                ? item.contributors.filter(c => c.value >= cutoff).slice(0, 3)
                : [];
            return {
                ...item,
                pct,
                avg,
                topContributors
            };
        }).sort((a, b) => {
            if (Math.abs(b.pct - a.pct) > 0.001) return b.pct - a.pct;
            if (b.sum !== a.sum) return b.sum - a.sum;
            return a.label.localeCompare(b.label);
        });

        const byKey = {};
        attributes.forEach(a => { byKey[a.key] = a; });

        // Hitung distribusi Specialty CSV + siapa hero penyumbangnya
        const specMap = {};
        let totalSpecTags = 0;
        resolvedHeroes.forEach(h => {
            h.specialties.forEach(sp => {
                totalSpecTags++;
                if (!specMap[sp]) {
                    specMap[sp] = { name: sp, count: 0, heroes: [] };
                }
                specMap[sp].count += 1;
                if (!specMap[sp].heroes.includes(h.name)) {
                    specMap[sp].heroes.push(h.name);
                }
            });
        });

        const specialties = Object.values(specMap).map(s => ({
            ...s,
            heroPct: Math.round((s.count / count) * 100),
            sharePct: totalSpecTags > 0 ? Math.round((s.count / totalSpecTags) * 100) : 0
        })).sort((a, b) => (b.count !== a.count) ? (b.count - a.count) : a.name.localeCompare(b.name));

        // Kalimat faktual berbasis data (tanpa teks statis)
        const top1 = attributes[0];
        const top2 = attributes[1];
        let summaryParts = [];
        if (top1 && top1.sum > 0) {
            let part1 = `Terkuat: <strong class="text-[#18181B]">${escHtml(top1.label)} (${top1.pct.toFixed(1)}%)</strong> dari ${formatContributorNames(top1.topContributors)}`;
            if (top2 && top2.sum > 0) {
                part1 += `, disusul <strong class="text-[#18181B]">${escHtml(top2.label)} (${top2.pct.toFixed(1)}%)</strong> dari ${formatContributorNames(top2.topContributors)}`;
            }
            summaryParts.push(part1 + '.');
        }
        if (specialties.length > 0) {
            const topSpec = specialties[0];
            const specHeroesStr = topSpec.heroes.map(escHtml).join(', ');
            summaryParts.push(`Specialty utama: <strong class="text-[#700B1A]">${escHtml(topSpec.name)} ${topSpec.count}/${count} hero</strong> (${specHeroesStr}).`);
        }

        return {
            count,
            grandTotal,
            attributes,
            byKey,
            specialties,
            summaryHtml: summaryParts.join(' ')
        };
    }

    function renderSideDraftStats(prefix, teamList) {
        const box = document.getElementById(prefix + 'DraftStatsBox');
        if (!box) return;

        const stats = computeTeamDraftStats(teamList);
        if (stats.count === 0) {
            box.innerHTML = `
                <div class="flex items-center justify-between text-[10px] font-black uppercase tracking-wider text-gray-400">
                    <span>Statistik Draft</span>
                    <span>0 pts</span>
                </div>
                <div class="text-[10px] text-gray-400 italic">Pilih minimal 1 hero untuk hitung kontribusi % &amp; specialty.</div>
            `;
            return;
        }

        const barsHtml = stats.attributes.map(attr => {
            const contribText = formatContributorNames(attr.topContributors, true);
            return `
                <div class="space-y-0.5" title="${escHtml(attr.label)}: ${attr.sum} dari ${stats.grandTotal} total value (${attr.pct.toFixed(1)}%) • Disumbang: ${contribText}">
                    <div class="flex items-center justify-between text-[9.5px] leading-tight gap-1">
                        <span class="font-extrabold ${attr.textColor} truncate">${escHtml(attr.label)}</span>
                        <span class="font-mono font-black text-[#18181B] flex-shrink-0">${attr.pct.toFixed(1)}% <span class="text-gray-400 font-semibold">(${attr.sum})</span></span>
                    </div>
                    <div class="w-full h-1.5 rounded-full overflow-hidden bg-gray-100 border border-[#F3E8E8]">
                        <div class="${attr.barColor} h-full rounded-full transition-all duration-300" style="width: ${Math.min(100, Math.round(attr.pct * 2.2))}%"></div>
                    </div>
                    <div class="text-[8.5px] text-gray-500 truncate">${contribText}</div>
                </div>
            `;
        }).join('');

        const specsHtml = stats.specialties.length > 0
            ? stats.specialties.slice(0, 5).map(sp => {
                const heroList = sp.heroes.map(escHtml).join(', ');
                return `<span class="px-1.5 py-0.5 rounded-md bg-[#FAF8F8] border border-[#F3E8E8] text-[9px] font-bold text-[#18181B]" title="${escHtml(sp.name)}: ${sp.count}/${stats.count} hero (${heroList})">${escHtml(sp.name)} <span class="text-[#700B1A] font-black">${sp.count}x</span></span>`;
            }).join('')
            : '<span class="text-[9.5px] text-gray-400 italic">Tidak ada data specialty</span>';

        box.innerHTML = `
            <div class="flex items-center justify-between gap-2">
                <span class="text-[10px] font-black uppercase tracking-wider text-gray-500">Statistik Value (${stats.count}/5)</span>
                <div class="flex items-center gap-1.5">
                    <span class="text-[9.5px] font-mono font-black text-[#18181B]">${stats.grandTotal} pts</span>
                    <button type="button" onclick="switchCenterTab('stats')" class="text-[9px] font-black text-[#700B1A] hover:underline cursor-pointer">Detail &rarr;</button>
                </div>
            </div>
            <div class="space-y-1.5">
                ${barsHtml}
            </div>
            <div class="pt-1 space-y-1">
                <div class="text-[9px] font-black uppercase tracking-wider text-gray-400">Specialty</div>
                <div class="flex items-center gap-1 flex-wrap">
                    ${specsHtml}
                </div>
            </div>
            ${stats.summaryHtml ? `<div class="p-2 rounded-xl bg-[#FAF8F8] border border-[#F3E8E8] text-[9.5px] text-gray-600 leading-relaxed">${stats.summaryHtml}</div>` : ''}
        `;
    }

    function renderCenterDraftStats() {
        const container = document.getElementById('centerContent-stats');
        if (!container) return;

        const allyStats = computeTeamDraftStats(allyTeam);
        const enemyStats = computeTeamDraftStats(enemyTeam);

        if (allyStats.count === 0 && enemyStats.count === 0) {
            container.innerHTML = '<div class="p-6 text-center text-xs text-gray-500 bg-[#FAF8F8] border border-dashed border-[#F3E8E8] rounded-2xl">Pilih minimal 1 hero pada Tim Sekutu atau Tim Musuh untuk melihat perbandingan statistik kontribusi nilai &amp; specialty.</div>';
            return;
        }

        const attrComparisonHtml = COACH_ATTR_DEFS.map(def => {
            const a = allyStats.byKey[def.key] || { sum: 0, pct: 0, topContributors: [] };
            const e = enemyStats.byKey[def.key] || { sum: 0, pct: 0, topContributors: [] };
            const aContrib = a.topContributors.length > 0 ? formatContributorNames(a.topContributors, true) : '-';
            const eContrib = e.topContributors.length > 0 ? formatContributorNames(e.topContributors, true) : '-';

            const allyLeads = allyStats.count > 0 && (enemyStats.count === 0 ? a.sum > 0 : (a.pct - e.pct) > 0.05);
            const enemyLeads = enemyStats.count > 0 && (allyStats.count === 0 ? e.sum > 0 : (e.pct - a.pct) > 0.05);

            const allyOpacity = enemyLeads ? '0.88' : '1';
            const enemyOpacity = allyLeads ? '0.88' : '1';

            const leadBadgeCls = 'px-1.5 py-0.5 rounded-md bg-[#9F1239] text-white shadow-[0_0_10px_rgba(225,29,72,0.45)]';
            const leadBarStyle = 'background-color: #FB7185; box-shadow: 0 0 10px rgba(251, 113, 133, 0.70);';
            const trailBarStyle = 'background-color: rgba(251, 113, 133, 0.38);';

            const allyValueBadge = allyLeads ? leadBadgeCls : 'text-gray-600';
            const enemyValueBadge = enemyLeads ? leadBadgeCls : 'text-gray-600';

            const allyBarStyle = allyLeads ? leadBarStyle : (enemyLeads ? trailBarStyle : 'background-color: #FB7185;');
            const enemyBarStyle = enemyLeads ? leadBarStyle : (allyLeads ? trailBarStyle : 'background-color: #FB7185;');

            return `
                <div class="p-2.5 rounded-xl bg-[#FAF8F8] border border-[#F3E8E8] space-y-1.5">
                    <div class="flex items-center justify-between text-[10.5px] font-black">
                        <span class="font-mono ${allyValueBadge}" style="opacity: ${allyOpacity};">${allyStats.count > 0 ? `${a.pct.toFixed(1)}% (${a.sum})` : '—'}</span>
                        <span class="uppercase tracking-wider ${def.textColor}">${escHtml(def.label)}</span>
                        <span class="font-mono ${enemyValueBadge}" style="opacity: ${enemyOpacity};">${enemyStats.count > 0 ? `${e.pct.toFixed(1)}% (${e.sum})` : '—'}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 items-center">
                        <div class="w-full h-1.5 rounded-full overflow-hidden bg-gray-200 flex justify-end">
                            <div class="h-full rounded-full transition-all duration-300" style="width: ${Math.min(100, Math.round(a.pct * 2.4))}%; ${allyBarStyle}"></div>
                        </div>
                        <div class="w-full h-1.5 rounded-full overflow-hidden bg-gray-200">
                            <div class="h-full rounded-full transition-all duration-300" style="width: ${Math.min(100, Math.round(e.pct * 2.4))}%; ${enemyBarStyle}"></div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-[9.5px] text-gray-600">
                        <div class="truncate ${allyLeads ? 'font-bold text-[#18181B]' : 'font-medium'}" style="opacity: ${allyOpacity};" title="${aContrib}">${aContrib}</div>
                        <div class="text-right truncate ${enemyLeads ? 'font-bold text-[#18181B]' : 'font-medium'}" style="opacity: ${enemyOpacity};" title="${eContrib}">${eContrib}</div>
                    </div>
                </div>
            `;
        }).join('');

        const buildSpecList = (accentClass, stats) => {
            if (stats.count === 0) return '<div class="text-[10px] text-gray-400 italic py-1">Belum ada hero dipilih.</div>';
            if (stats.specialties.length === 0) return '<div class="text-[10px] text-gray-400 italic py-1">Tidak ada data specialty.</div>';
            return stats.specialties.map(sp => `
                <div class="flex items-center justify-between gap-2 text-[10px] py-1 border-b border-[#F3E8E8] last:border-b-0">
                    <div class="min-w-0">
                        <span class="font-black text-[#18181B]">${escHtml(sp.name)}</span>
                        <span class="text-[9px] text-gray-500 ml-1">(${sp.heroes.map(escHtml).join(', ')})</span>
                    </div>
                    <span class="font-mono font-black ${accentClass} flex-shrink-0">${sp.count}/${stats.count} (${sp.heroPct}%)</span>
                </div>
            `).join('');
        };

        container.innerHTML = `
            <div class="space-y-2">
                <div class="flex items-center justify-between text-[10px] font-black uppercase tracking-wider text-gray-400 px-1">
                    <span class="text-[#700B1A]">Sekutu (${allyStats.count}/5 • ${allyStats.grandTotal} pts)</span>
                    <span>Head-to-Head Value</span>
                    <span class="text-red-600">Musuh (${enemyStats.count}/5 • ${enemyStats.grandTotal} pts)</span>
                </div>
                ${attrComparisonHtml}
            </div>

            <div class="p-3 rounded-2xl bg-[#FAF8F8] border border-[#F3E8E8] space-y-2">
                <div class="text-[10.5px] font-black uppercase tracking-wider text-[#18181B]">Specialty</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <div class="text-[9px] font-black uppercase tracking-wider text-[#700B1A] mb-1">Sekutu</div>
                        ${buildSpecList('text-[#700B1A]', allyStats)}
                    </div>
                    <div class="sm:border-l border-[#F3E8E8] sm:pl-3">
                        <div class="text-[9px] font-black uppercase tracking-wider text-red-600 mb-1">Musuh</div>
                        ${buildSpecList('text-red-600', enemyStats)}
                    </div>
                </div>
            </div>
        `;
    }

    function draftHeroAction(heroName, forceTeam = null, forceType = 'pick', preferredLane = null) {
        const targetTeam = forceTeam || activeTarget.team;
        const heroObj = pickerHeroes.find(h => h.name.toLowerCase() === heroName.toLowerCase());
        const low = heroName.toLowerCase();

        const isUsed = [...allyTeam, ...enemyTeam].some(x => x.toLowerCase() === low);
        if (isUsed) {
            showToast(`${heroName} sudah dipilih di draft!`);
            return;
        }

        const arr = targetTeam === 'ally' ? allyTeam : enemyTeam;
        const laneArr = targetTeam === 'ally' ? allyLanes : enemyLanes;
        if (arr.length >= 5) {
            showToast(`Slot ${targetTeam === 'ally' ? 'Tim Sekutu' : 'Tim Musuh'} sudah penuh (5/5)!`);
            return;
        }
        const chosenLane = preferredLane
            ? resolveSlotLaneCode(preferredLane, heroObj)
            : (pickerLaneFilter !== 'all' && heroObj && (heroObj.lane || '').toLowerCase().includes(pickerLaneFilter)
                ? resolveSlotLaneCode(pickerLaneFilter, heroObj)
                : resolveDefaultLane(heroObj));
        arr.push(heroName);
        laneArr.push(chosenLane);
        activeTarget.index = Math.min(4, arr.length);
        if (centerTab !== 'stats') {
            setStatsDirtyDot(true);
        }

        renderArena();
        syncServerDraft();
    }

    function removePick(team, idx) {
        if (team === 'ally') {
            allyTeam.splice(idx, 1);
            allyLanes.splice(idx, 1);
        } else {
            enemyTeam.splice(idx, 1);
            enemyLanes.splice(idx, 1);
        }
        activeTarget = { team, index: idx, type: 'pick' };
        if (allyTeam.length === 0 && enemyTeam.length === 0) {
            setStatsDirtyDot(false);
        } else if (centerTab !== 'stats') {
            setStatsDirtyDot(true);
        }
        renderArena();
        syncServerDraft();
    }

    function changeSlotLane(team, idx, newLane) {
        if (team === 'ally') allyLanes[idx] = newLane;
        else enemyLanes[idx] = newLane;
        renderArena();
        syncServerDraft();
    }

    function setRecLaneFilter(lane, btn) {
        recLaneFilter = lane;
        document.querySelectorAll('.rec-lane-btn').forEach(b => {
            b.className = 'rec-lane-btn px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/[0.05] text-slate-300 hover:text-white whitespace-nowrap flex-shrink-0 transition-colors cursor-pointer';
        });
        btn.className = 'rec-lane-btn px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-[#9F1239] text-white whitespace-nowrap flex-shrink-0 transition-colors cursor-pointer';
        renderRecommendationsList();
    }

    function setPickerLane(lane, btn) {
        pickerLaneFilter = lane;
        document.querySelectorAll('.picker-lane-btn').forEach(b => {
            b.className = 'picker-lane-btn px-3 py-1 rounded-full text-[11px] font-semibold bg-[#FAF8F8] text-gray-700 border border-[#F3E8E8] hover:bg-[#FCECEE] cursor-pointer';
        });
        btn.className = 'picker-lane-btn px-3 py-1 rounded-full text-[11px] font-bold bg-[#700B1A] text-white cursor-pointer';
        renderPickerGrid();
    }

    function escHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function safeImgSrc(url, fallback = '') {
        const s = String(url ?? '').trim();
        if (/^(https?:\/\/|\/images\/)/i.test(s)) {
            return escHtml(s);
        }
        return escHtml(fallback);
    }

    function onHeroImgError(imgEl, bgColor = '700B1A') {
        imgEl.onerror = null;
        const heroName = imgEl.getAttribute('data-hero-name') || imgEl.alt || 'Hero';
        imgEl.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(heroName)}&background=${encodeURIComponent(bgColor)}&color=fff`;
    }

    function escJs(str) {
        return escHtml(String(str ?? '').replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/"/g, '\\"'));
    }

    function toggleRecExpand(key) {
        expandedRecHeroId = (expandedRecHeroId === key) ? null : key;
        renderRecommendationsList();
    }

    function renderRecommendationsList() {
        const neededContainer = document.getElementById('neededLanesBadgeList');
        if (neededContainer) {
            const needed = latestInferenceData?.needed_lanes || ['EXP Lane', 'Jungle', 'Mid Lane', 'Gold Lane', 'Roaming'];
            if (allyTeam.length >= 5 || needed.length === 0) {
                neededContainer.innerHTML = '<span class="bg-emerald-50 text-emerald-800 border border-emerald-200 px-2 py-0.5 rounded text-[9px] font-bold">Semua Lane Terisi</span>';
            } else {
                neededContainer.innerHTML = needed.map(l => `<span class="bg-[#FAF0F1] text-[#700B1A] border border-[#F8B4BD] px-1.5 py-0.5 rounded text-[9px] font-black">${escHtml(l)}</span>`).join('');
            }
        }

        const listEl = document.getElementById('recommendedPicksList');
        if (!listEl) return;

        const sawSource = (latestInferenceData?.saw_recommendations?.length > 0)
            ? latestInferenceData.saw_recommendations
            : (latestInferenceData?.recommendations?.length > 0 ? latestInferenceData.recommendations : currentRecommendations);

        const excluded = new Set([...allyTeam, ...enemyTeam].map(x => x.toLowerCase()));
        let picks = (sawSource || []).filter(rec => !excluded.has((rec.nama || rec.hero || '').toLowerCase()));
        if (picks.length === 0) {
            picks = (defaultPicks || []).filter(rec => !excluded.has((rec.nama || rec.hero || '').toLowerCase()));
        }

        picks = picks.filter(p => {
            if (recLaneFilter === 'all') return true;
            const lf = recLaneFilter.toLowerCase();
            const lanes = [p.matched_lane, p.lane_1, p.lane_2, ...(p.lane_flex || []), p.lane].filter(Boolean);
            return lanes.some(l => String(l).toLowerCase().includes(lf)) || `${p.role || ''} ${p.role_1 || ''} ${p.role_2 || ''}`.toLowerCase().includes(lf);
        });

        const topList = picks.slice(0, 8);
        if (topList.length === 0) {
            listEl.innerHTML = '<div class="p-4 text-center text-xs text-gray-400 bg-[#FAF8F8] rounded-xl border border-[#F3E8E8]">Tidak ada kandidat tersedia untuk filter lane ini.</div>';
            return;
        }

        const sawWeights = latestInferenceData?.saw_meta?.weights || { alpha: 1.0, beta: 0.0, gamma: 0.0, delta: 0.0 };

        listEl.innerHTML = topList.map((p, idx) => {
            const name = p.nama || p.hero;
            const key = p.hero_id || name;
            const isExpanded = (expandedRecHeroId === key);
            const totalScore = (p.total_score != null) ? Number(p.total_score) : (Number(p.saw_score || 0.5) * 100);
            const recMatchedLanes = [p.matched_lane, p.lane_1, p.lane_2, ...(p.lane_flex || []), p.lane].filter(Boolean);
            const filteredLaneLabel = recLaneFilter !== 'all'
                ? recMatchedLanes.find(l => String(l).toLowerCase().includes(recLaneFilter.toLowerCase()))
                : null;
            const laneLabel = (filteredLaneLabel || p.matched_lane || p.lane_1 || (p.lane_flex && p.lane_flex[0]) || p.lane || 'Flex');
            const nameSafe = escHtml(name);
            const laneLabelSafe = escHtml(laneLabel);
            const portraitSafe = safeImgSrc(p.portrait, '');
            const alasanSafe = escHtml(p.alasan_ringkas || 'Rekomendasi Hybrid SAW + Bayesian Shrinkage MPL ID S18.');
            const heroMetaObj = pickerHeroes.find(h => h.name.toLowerCase() === name.toLowerCase()) || null;
            const slotLaneCode = resolveSlotLaneCode(laneLabel, heroMetaObj);
            const sDna = p.s_dna || { norm: 0.5, n_team: 0, weight: sawWeights.alpha };
            const sComp = p.s_comp || { active: false, norm: null, weight: sawWeights.beta };
            const sCounter = p.s_counter || { active: false, norm: null, weight: sawWeights.gamma };
            const sMap = p.s_map || p.map || { active: false, norm: null, weight: sawWeights.delta };
            const coachRaw = p.coach_attributes?.raw || { sustainability: 5, attack_power: 5, crowd_control: 5, mobility: 5, lane_control: 5 };

            const dnaPct = Math.round(Number(sDna.norm ?? 0.5) * 100);
            const compPct = sComp.active && sComp.norm != null ? Math.round(Number(sComp.norm) * 100) : null;
            const ctrPct = sCounter.active && sCounter.norm != null ? Math.round(Number(sCounter.norm) * 100) : null;
            const mapPct = sMap.active && sMap.norm != null ? Math.round(Number(sMap.norm) * 100) : null;
            const mapBadgeHtml = sMap.active
                ? `<span class="bg-sky-50 text-sky-700 border border-sky-200 text-[8.5px] font-black px-1.5 py-0.2 rounded">${escHtml(sMap.map_type || selectedMapType)}: ${Number(sMap.picks_in_map || 0)}x${Number(sMap.bans_in_map || 0) > 0 ? ' + ' + Number(sMap.bans_in_map) + 'B' : ''}${sMap.win_rate_in_map != null ? ' • ' + sMap.win_rate_in_map + '% WR' : ''}</span>`
                : '';

            return `
                <div class="bg-[#FAF8F8]/70 hover:bg-white border ${isExpanded ? 'border-[#700B1A] ring-1 ring-[#700B1A]/15 bg-white' : 'border-[#F3E8E8] hover:border-[#F8B4BD]'} rounded-2xl transition overflow-hidden">
                    <div class="p-3 sm:px-3.5 sm:py-2.5 flex items-center justify-between gap-2.5 cursor-pointer" onclick="toggleRecExpand('${escJs(key)}')">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="relative flex-shrink-0">
                                <img src="${portraitSafe}" alt="${nameSafe}" data-hero-name="${nameSafe}" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full object-cover border border-[#F3E8E8] bg-white" onerror="onHeroImgError(this, '700B1A')">
                                <span class="absolute -top-1 -left-1 w-4 h-4 rounded-full ${idx === 0 ? 'bg-[#700B1A] text-white' : 'bg-white text-[#700B1A] border border-[#F8B4BD]'} text-[8.5px] font-black flex items-center justify-center shadow-2xs">${idx + 1}</span>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="font-black text-xs sm:text-sm text-[#18181B] truncate">${nameSafe}</span>
                                    ${(Number(sDna.n_team || 0) > 0 || Number(sDna.respect_bans_vs_team || 0) > 0) ? `<span class="bg-[#FCECEE] text-[#700B1A] border border-[#F8B4BD] text-[8.5px] font-black px-1.5 py-0.2 rounded">DNA ${Number(sDna.n_team || 0)}x${Number(sDna.respect_bans_vs_team || 0) > 0 ? ' + ' + Number(sDna.respect_bans_vs_team) + 'RB' : ''}</span>` : ''}
                                    ${mapBadgeHtml}
                                </div>
                                <div class="text-[10px] sm:text-[10.5px] font-bold text-[#700B1A] mt-0.5 flex items-center gap-1.5 flex-wrap">
                                    <span>${laneLabelSafe}</span>
                                    <span class="text-gray-300">•</span>
                                    <span class="text-gray-600">SAW ${totalScore.toFixed(1)}%</span>
                                    <span class="text-gray-300 hidden sm:inline">•</span>
                                    <span class="text-[9.5px] text-gray-500 font-semibold hidden sm:inline">DNA ${dnaPct}%${compPct !== null ? ` • Comp ${compPct}%` : ''}${ctrPct !== null ? ` • Ctr ${ctrPct}%` : ''}${mapPct !== null ? ` • Map ${mapPct}%` : ''}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button type="button"
                                    onclick="event.stopPropagation(); draftHeroAction('${escJs(name)}', 'ally', 'pick', '${escJs(slotLaneCode)}')"
                                    class="px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-xl bg-white hover:bg-[#700B1A] text-[#700B1A] hover:text-white border border-[#F8B4BD] hover:border-[#700B1A] text-[11px] sm:text-xs font-black transition cursor-pointer shadow-2xs">
                                Pilih
                            </button>
                        </div>
                    </div>

                    ${isExpanded ? `
                        <div class="px-3.5 pb-3 pt-2 border-t border-[#F3E8E8] bg-white text-[10px] space-y-2">
                            <div class="grid grid-cols-5 gap-1.5 text-center">
                                <div class="p-1.5 rounded-lg bg-[#FAF8F8] border border-[#F3E8E8]"><div class="text-[8px] font-bold text-gray-400">SUS</div><div class="font-black">${Number(coachRaw.sustainability ?? 0)}</div></div>
                                <div class="p-1.5 rounded-lg bg-[#FAF8F8] border border-[#F3E8E8]"><div class="text-[8px] font-bold text-gray-400">ATK</div><div class="font-black">${Number(coachRaw.attack_power ?? 0)}</div></div>
                                <div class="p-1.5 rounded-lg bg-[#FAF8F8] border border-[#F3E8E8]"><div class="text-[8px] font-bold text-gray-400">CC</div><div class="font-black">${Number(coachRaw.crowd_control ?? 0)}</div></div>
                                <div class="p-1.5 rounded-lg bg-[#FAF8F8] border border-[#F3E8E8]"><div class="text-[8px] font-bold text-gray-400">MOB</div><div class="font-black">${Number(coachRaw.mobility ?? 0)}</div></div>
                                <div class="p-1.5 rounded-lg bg-[#FAF8F8] border border-[#F3E8E8]"><div class="text-[8px] font-bold text-gray-400">LANE</div><div class="font-black">${Number(coachRaw.lane_control ?? 0)}</div></div>
                            </div>
                            <div class="text-gray-600 font-medium">${alasanSafe}</div>
                        </div>
                    ` : ''}
                </div>
            `;
        }).join('');
    }

    function renderPickerGrid() {
        const grid = document.getElementById('heroPickerGrid');
        if (!grid) return;
        const search = (document.getElementById('pickerSearchInput')?.value || '').toLowerCase().trim();
        const usedSet = new Set([...allyTeam, ...enemyTeam].map(x => x.toLowerCase()));

        const filtered = pickerHeroes.filter(h => {
            const matchSearch = !search || (h.name || '').toLowerCase().includes(search) || (h.role || '').toLowerCase().includes(search);
            const matchLane = pickerLaneFilter === 'all' || (h.lane || '').includes(pickerLaneFilter);
            return matchSearch && matchLane;
        });

        grid.innerHTML = filtered.map(h => {
            const used = usedSet.has((h.name || '').toLowerCase());
            const specs = Array.isArray(h.specialties) && h.specialties.length > 0 ? h.specialties.join(', ') : (h.role || '');
            const hNameSafe = escHtml(h.name);
            const specsSafe = escHtml(specs);
            const portraitSafe = safeImgSrc(h.portrait, '');
            return `
                <button type="button"
                        title="${hNameSafe}${specsSafe ? ' • ' + specsSafe : ''}"
                        ${used ? 'disabled' : `onclick="draftHeroAction('${escJs(h.name)}')"`}
                        class="flex flex-col items-center p-2 rounded-xl border transition ${used ? 'bg-gray-100 border-gray-200 opacity-45 cursor-not-allowed' : 'bg-[#FAF8F8] border-[#F3E8E8] hover:border-[#700B1A] hover:bg-[#FCECEE]/50 cursor-pointer'}">
                    <img src="${portraitSafe}" alt="${hNameSafe}" data-hero-name="${hNameSafe}" class="w-9 h-9 rounded-full object-cover border border-white bg-white" onerror="onHeroImgError(this, '700B1A')">
                    <span class="font-bold text-[10px] text-[#18181B] mt-1 truncate max-w-full">${hNameSafe}</span>
                </button>
            `;
        }).join('');
    }

    function renderSimilarMatches(matches) {
        const container = document.getElementById('similarMatchesContainer');
        if (!container) return;
        if (allyTeam.length === 0 && enemyTeam.length === 0) {
            container.innerHTML = '<div class="p-6 text-center text-xs text-gray-500 bg-[#FAF8F8] border border-dashed border-[#F3E8E8] rounded-2xl">Pilih minimal 1 hero pada Tim Sekutu atau Tim Musuh terlebih dahulu untuk melihat referensi match mirip.</div>';
            return;
        }
        if (!matches || matches.length === 0) {
            container.innerHTML = '<div class="p-6 text-center text-xs text-gray-400 bg-[#FAF8F8] border border-[#F3E8E8] rounded-2xl">Belum ditemukan referensi match yang cocok untuk komposisi pick saat ini.</div>';
            return;
        }
        container.innerHTML = matches.map(m => {
            const vodUrl = (typeof m.vod_url === 'string' && /^https?:\/\//i.test(m.vod_url))
                ? escHtml(m.vod_url)
                : '';
            const stageSafe = escHtml(m.stage || '-');
            const durationSafe = escHtml(m.duration || '-');
            const matchedLabelSafe = escHtml(m.matched_label || 'Referensi');
            const statusLabelSafe = escHtml(m.status_label || m.team_status || '-');
            const team1Safe = escHtml(m.team_1_name || '');
            const team2Safe = escHtml(m.team_2_name || '');
            const scoreSafe = escHtml(m.score || '');
            const picksHtml = (m.team_picks_with_portraits || []).map(p => {
                const pName = escHtml(p.name || '');
                const pSrc = safeImgSrc(p.portrait, '');
                return `<img src="${pSrc}" title="${pName}" alt="${pName}" data-hero-name="${pName}" class="w-7 h-7 rounded-lg object-cover border border-white" onerror="onHeroImgError(this, '700B1A')">`;
            }).join('');
            return `
            <div class="p-3 bg-[#FAF8F8] border border-[#F3E8E8] rounded-2xl space-y-2">
                <div class="flex items-center justify-between text-[10px] font-black">
                    <span class="text-gray-600">${stageSafe} • ${durationSafe}</span>
                    <div class="flex items-center gap-1.5">
                        <span class="px-2 py-0.5 rounded-full bg-purple-100 text-purple-800">${matchedLabelSafe}</span>
                        <span class="px-2 py-0.5 rounded-full ${m.team_status === 'W' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'}">${statusLabelSafe}</span>
                    </div>
                </div>
                <div class="text-xs font-black text-[#18181B]">${team1Safe} <span class="text-[#700B1A] mx-1">${scoreSafe}</span> ${team2Safe}</div>
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <div class="flex items-center gap-1.5 flex-wrap">
                        ${picksHtml}
                    </div>
                    ${vodUrl ? `
                        <a href="${vodUrl}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-red-500/10 hover:bg-red-500/20 border border-red-500/25 text-red-600 text-[10px] font-black transition flex-shrink-0">
                            <svg class="w-3.5 h-3.5 text-red-500 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                            <span>Tonton YouTube</span>
                        </a>
                    ` : ''}
                </div>
            </div>
        `;
        }).join('');
    }

    const availableMapsList = @json($availableMaps ?? []);
    let mapPickerMode = 'arena';

    function getMapImageUrl(mapName) {
        const clean = String(mapName || '').toLowerCase().trim();
        if (!clean || clean.includes('standard')) return '';
        if (clean.includes('golden') || clean.includes('turret')) return '/images/maps/golden_turret.webp';
        if (clean.includes('healing') || clean.includes('turtle')) return '/images/maps/healing_turtle.webp';
        if (clean.includes('revealing') || clean.includes('wisp')) return '/images/maps/revealing_wisps.webp';
        if (clean.includes('wall')) return '/images/maps/broken_wall.webp';
        if (clean.includes('grass')) return '/images/maps/dangerous_grass.webp';
        if (clean.includes('river')) return '/images/maps/expanding_river.webp';
        if (clean.includes('cloud')) return '/images/maps/flying_cloud.webp';
        return '';
    }

    let mapModalAnimToken = 0;
    let mapModalTimers = [];

    function clearMapModalTimers() {
        mapModalTimers.forEach((id) => clearTimeout(id));
        mapModalTimers = [];
    }

    function renderMapPickerGrid() {
        const grid = document.getElementById('mapPickerGrid');
        if (!grid) return;

        const activeTeamObj = allTeamsDnaList.find(
            (t) => String(t.team_name || '').toLowerCase() === String(selectedTeamName || '').toLowerCase()
        ) || allTeamsDnaList[carouselIndex] || null;
        const teamMapRates = (activeTeamObj && activeTeamObj.map_win_rates) ? activeTeamObj.map_win_rates : {};
        const isAutoActive = !selectedMapType;

        const autoCircleHtml = `
            <button type="button"
                    id="mapModalOptionAuto"
                    onclick="selectMapFromModal('')"
                    class="group w-24 sm:w-[104px] flex flex-col items-center text-center cursor-pointer focus:outline-none">
                <div class="relative w-20 h-20 sm:w-24 sm:h-24 rounded-full p-[3px] transition-all duration-200 ${isAutoActive ? 'ring-2 ring-rose-400 shadow-[0_0_24px_rgba(244,63,94,0.48)]' : 'ring-1 ring-white/15 group-hover:ring-rose-400/75 group-hover:shadow-[0_0_20px_rgba(244,63,94,0.28)] group-hover:scale-105'}">
                    <div class="w-full h-full rounded-full bg-gradient-to-br from-[#700B1A] via-[#9F1239] to-[#1E2436] flex items-center justify-center text-white">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                        </svg>
                    </div>
                    ${isAutoActive ? `<span class="absolute -top-0.5 -right-0.5 w-5 h-5 rounded-full bg-[#9F1239] border border-white/40 text-white text-[10px] font-black flex items-center justify-center shadow">✓</span>` : ''}
                </div>
                <span class="mt-2.5 text-xs font-extrabold text-white leading-tight">Auto</span>
                <span class="mt-0.5 text-[10.5px] font-bold text-slate-400 tabular-nums leading-none">Best Fit</span>
            </button>
        `;

        const mapsHtml = availableMapsList.map((m) => {
            const name = m.name || 'Standard Map';
            const mKey = String(name).toLowerCase().replace(/[^a-z0-9]/g, '');
            const imgUrl = getMapImageUrl(name);
            const isActive = selectedMapType && selectedMapType.toLowerCase() === name.toLowerCase();

            const stat = teamMapRates[mKey] || null;
            const hasGames = Boolean(stat && Number(stat.games) > 0 && stat.win_rate !== null && typeof stat.win_rate === 'number');
            const wrVal = hasGames ? Number(stat.win_rate) : null;
            const wrText = hasGames ? ('WR ' + wrVal.toFixed(1) + '%') : '—';
            const wrColorCls = hasGames
                ? (wrVal >= 50 ? 'text-emerald-400' : 'text-rose-400')
                : 'text-slate-500';

            const circleMedia = imgUrl
                ? `<img src="${escHtml(imgUrl)}" alt="${escHtml(name)}" class="w-full h-full rounded-full object-cover transition-transform duration-300 group-hover:scale-105">`
                : `<div class="w-full h-full rounded-full bg-gradient-to-br from-[#1E2436] via-[#272D3D] to-[#131620] flex items-center justify-center text-white/85">
                        <svg class="w-7 h-7 text-rose-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                   </div>`;

            return `
                <button type="button"
                        onclick="selectMapFromModal('${escJs(name)}')"
                        class="group w-24 sm:w-[104px] flex flex-col items-center text-center cursor-pointer focus:outline-none">
                    <div class="relative w-20 h-20 sm:w-24 sm:h-24 rounded-full p-[3px] transition-all duration-200 ${isActive ? 'ring-2 ring-rose-400 shadow-[0_0_24px_rgba(244,63,94,0.48)]' : 'ring-1 ring-white/15 group-hover:ring-rose-400/75 group-hover:shadow-[0_0_20px_rgba(244,63,94,0.28)] group-hover:scale-105'}">
                        <div class="w-full h-full rounded-full overflow-hidden bg-[#191D2A]">
                            ${circleMedia}
                        </div>
                        ${isActive ? `<span class="absolute -top-0.5 -right-0.5 w-5 h-5 rounded-full bg-[#9F1239] border border-white/40 text-white text-[10px] font-black flex items-center justify-center shadow">✓</span>` : ''}
                    </div>
                    <span class="mt-2.5 text-xs font-extrabold text-white leading-tight">${escHtml(name)}</span>
                    <span class="mt-0.5 text-[11px] font-black tabular-nums leading-none ${wrColorCls}">${wrText}</span>
                </button>
            `;
        }).join('');

        grid.innerHTML = autoCircleHtml + mapsHtml;
    }

    function openMapPickerModal(mode = 'arena') {
        mapPickerMode = mode;
        renderMapPickerGrid();

        const modal = document.getElementById('mapPickerModal');
        const scanLine = document.getElementById('mapModalScanLine');
        const card = document.getElementById('mapModalCard');
        const content = document.getElementById('mapModalContent');
        if (!modal || !scanLine || !card || !content) return;

        clearMapModalTimers();
        const token = ++mapModalAnimToken;

        scanLine.classList.remove('is-expanding', 'is-fading', 'is-collapsing');
        card.classList.remove('is-open', 'is-closing');
        content.classList.remove('is-ready', 'is-hiding');
        modal.classList.remove('is-visible', 'hidden');

        // Commit collapsed initial frame cleanly across mobile Safari & Android before starting transition
        void modal.offsetWidth;
        void card.offsetWidth;

        // Tahap 1 (0ms - 180ms): Garis lurus tipis horizontal bercahaya di tengah layar
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                if (token !== mapModalAnimToken) return;
                modal.classList.add('is-visible');
                scanLine.classList.add('is-expanding');
            });
        });

        // Tahap 2 (190ms - 460ms): Garis melebar ke atas & bawah menjadi card modal penuh
        mapModalTimers.push(window.setTimeout(() => {
            if (token !== mapModalAnimToken) return;
            card.classList.add('is-open');
            scanLine.classList.remove('is-expanding');
            scanLine.classList.add('is-fading');
        }, 190));

        // Konten muncul halus menyusul pembukaan card
        mapModalTimers.push(window.setTimeout(() => {
            if (token !== mapModalAnimToken) return;
            content.classList.add('is-ready');
        }, 280));
    }

    function closeMapPickerModal() {
        const modal = document.getElementById('mapPickerModal');
        const scanLine = document.getElementById('mapModalScanLine');
        const card = document.getElementById('mapModalCard');
        const content = document.getElementById('mapModalContent');
        if (!modal || modal.classList.contains('hidden')) return;

        clearMapModalTimers();
        const token = ++mapModalAnimToken;

        if (content) {
            content.classList.remove('is-ready');
            content.classList.add('is-hiding');
        }
        if (card) {
            card.classList.remove('is-open');
            card.classList.add('is-closing');
        }
        if (scanLine) {
            scanLine.classList.remove('is-fading', 'is-expanding');
            scanLine.style.opacity = '1';
            scanLine.style.transform = 'scaleX(1)';
            void scanLine.offsetWidth;
            scanLine.classList.add('is-collapsing');
            scanLine.style.opacity = '';
            scanLine.style.transform = '';
        }
        modal.classList.remove('is-visible');

        mapModalTimers.push(window.setTimeout(() => {
            if (token !== mapModalAnimToken) return;
            modal.classList.add('hidden');
            if (scanLine) scanLine.classList.remove('is-collapsing');
            if (card) card.classList.remove('is-closing');
            if (content) content.classList.remove('is-hiding');
        }, 230));
    }

    function selectMapFromModal(mapName) {
        selectedMapType = mapName ? String(mapName).trim() : '';
        closeMapPickerModal();
        updateArenaMapButton();

        if (mapPickerMode === 'enter') {
            enterDraftArena();
        } else {
            syncServerDraft();
            if (selectedMapType) {
                showToast(`Filter Map aktif: ${selectedMapType} (4 Kriteria SAW)`);
            } else {
                showToast('Mode Map Auto (Saran Best-Fit Map aktif setelah pick)');
            }
        }
    }

    function updateArenaMapButton() {
        const labelEl = document.getElementById('arenaMapBtnLabel');
        const thumbWrap = document.getElementById('arenaMapThumbWrap');
        if (labelEl) {
            labelEl.textContent = selectedMapType ? selectedMapType : 'Map: Auto';
        }
        if (thumbWrap) {
            const imgUrl = getMapImageUrl(selectedMapType);
            if (imgUrl) {
                thumbWrap.innerHTML = `<img src="${escHtml(imgUrl)}" alt="${escHtml(selectedMapType)}" class="w-full h-full object-cover">`;
            } else {
                thumbWrap.innerHTML = `<svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>`;
            }
        }
    }

    function applyBestFitMap(mapName) {
        selectedMapType = mapName ? String(mapName).trim() : '';
        updateArenaMapButton();
        syncServerDraft();
        if (selectedMapType) {
            showToast(`Filter Map aktif: ${selectedMapType} (4 Kriteria SAW)`);
        }
    }

    function renderBestFitMapBanner() {
        const banner = document.getElementById('bestFitMapBanner');
        if (!banner) return;

        // Sembunyikan saran map bila map sudah dipilih manual ATAU belum ada hero sekutu yang di-pick
        if (selectedMapType || allyTeam.length === 0) {
            banner.classList.add('hidden');
            banner.innerHTML = '';
            return;
        }

        const bestMaps = latestInferenceData?.best_fit_maps || [];
        if (!Array.isArray(bestMaps) || bestMaps.length === 0) {
            banner.classList.add('hidden');
            return;
        }

        const top = bestMaps[0];
        const alts = bestMaps.slice(1, 4);
        const topNameSafe = escHtml(top.map_type);
        const topImg = getMapImageUrl(top.map_type);

        banner.classList.remove('hidden');
        banner.innerHTML = `
            <div class="flex items-center justify-between gap-2.5 flex-wrap">
                <div class="flex items-center gap-2.5 min-w-0">
                    ${topImg ? `<img src="${escHtml(topImg)}" alt="${topNameSafe}" class="w-10 h-10 rounded-full object-cover border border-white/15 flex-shrink-0">` : ''}
                    <div class="min-w-0 space-y-0.5">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#700B1A] text-white">Best-Fit Map #1</span>
                            <span class="text-xs font-black text-[#18181B]">${topNameSafe}</span>
                            <span class="text-[10px] font-black text-emerald-700">${Number(top.fit_score || 0).toFixed(1)}% Fit</span>
                        </div>
                        <div class="text-[10.5px] text-gray-600 font-medium">${escHtml(top.reason || '')}</div>
                    </div>
                </div>
                <button type="button"
                        onclick="applyBestFitMap('${escJs(top.map_type)}')"
                        class="px-3 py-1.5 rounded-xl bg-[#700B1A] hover:bg-[#550713] text-white text-[10.5px] font-black uppercase tracking-wider transition cursor-pointer flex-shrink-0 shadow-2xs">
                    Terapkan Map Ini
                </button>
            </div>
            ${alts.length > 0 ? `
                <div class="flex items-center gap-1.5 flex-wrap pt-1 border-t border-[#F3E8E8] text-[9.5px]">
                    <span class="font-bold text-gray-400 uppercase">Alternatif:</span>
                    ${alts.map(m => {
                        const altImg = getMapImageUrl(m.map_type);
                        return `
                            <button type="button" onclick="applyBestFitMap('${escJs(m.map_type)}')" class="px-2 py-0.5 rounded-full bg-white hover:bg-[#FCECEE] border border-[#F3E8E8] text-gray-700 hover:text-[#700B1A] font-bold transition cursor-pointer inline-flex items-center gap-1">
                                ${altImg ? `<img src="${escHtml(altImg)}" alt="" class="w-3.5 h-3.5 rounded-full object-cover">` : ''}
                                <span>${escHtml(m.map_type)} (${Number(m.fit_score || 0).toFixed(1)}%)</span>
                            </button>
                        `;
                    }).join('')}
                </div>
            ` : ''}
        `;
    }

    function resetDraft() {
        allyTeam = [];
        enemyTeam = [];
        allyLanes = [];
        enemyLanes = [];
        selectedMapType = '';
        updateArenaMapButton();
        activeTarget = { team: 'ally', index: 0, type: 'pick' };
        expandedRecHeroId = null;
        setStatsDirtyDot(false);
        renderArena();
        syncServerDraft();
        showToast('Draft berhasil direset.');
    }

    let draftFetchController = null;

    function syncServerDraft() {
        if (draftFetchController) {
            draftFetchController.abort();
        }
        const controller = new AbortController();
        draftFetchController = controller;

        const loadingBar = document.getElementById('recLoadingBar');
        const syncBadge = document.getElementById('recSyncBadge');
        if (loadingBar) {
            loadingBar.classList.remove('opacity-0');
            loadingBar.classList.add('opacity-100', 'animate-pulse');
        }
        if (syncBadge) {
            syncBadge.classList.remove('hidden');
            syncBadge.classList.add('inline-flex');
        }

        fetch('/api/analyze-draft', {
            method: 'POST',
            signal: controller.signal,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                my_team: allyTeam,
                enemy_team: enemyTeam,
                my_lanes: allyLanes,
                enemy_lanes: enemyLanes,
                banned: [],
                map_type: selectedMapType || null,
                team_name: selectedTeamName
            })
        }).then(res => res.json()).then(data => {
            if (draftFetchController !== controller) return;
            if (data && (data.saw_recommendations || data.recommendations)) {
                currentRecommendations = data.saw_recommendations || data.recommendations;
                latestInferenceData = data.inference || data;
                if (data.needed_lanes) latestInferenceData.needed_lanes = data.needed_lanes;
                if (data.saw_meta && !latestInferenceData.saw_meta) latestInferenceData.saw_meta = data.saw_meta;
                if (data.best_fit_maps && !latestInferenceData.best_fit_maps) latestInferenceData.best_fit_maps = data.best_fit_maps;
                if ('map_type' in data) latestInferenceData.map_type = data.map_type;
            }
            updateWeightsModalInfo();
            renderArena();
        }).catch(err => {
            if (err && err.name === 'AbortError') return;
            console.warn('Sync error:', err);
        }).finally(() => {
            if (draftFetchController !== controller) return;
            if (loadingBar) {
                loadingBar.classList.remove('opacity-100', 'animate-pulse');
                loadingBar.classList.add('opacity-0');
            }
            if (syncBadge) {
                syncBadge.classList.add('hidden');
                syncBadge.classList.remove('inline-flex');
            }
        });
    }

    function updateWeightsModalInfo() {
        const el = document.getElementById('modalActiveWeightsInfo');
        const w = latestInferenceData?.saw_meta?.weights;
        if (!el || !w) return;
        const deltaVal = Number(w.delta || 0);
        const modeLabel = deltaVal > 0 ? '4 Kriteria SAW Aktif (Equal 1/4 : 1/4 : 1/4 : 1/4)' : 'Map Auto (Re-normalisasi Equal Weighting)';
        el.innerHTML = `
            <div class="font-black text-[#18181B] uppercase text-[10px] mb-1">${modeLabel}</div>
            <div class="font-mono text-[#700B1A] leading-relaxed">
                w_α (DNA): ${(Number(w.alpha) * 100).toFixed(1)}% (${Number(w.alpha).toFixed(4)}) •
                w_β (Comp): ${(Number(w.beta) * 100).toFixed(1)}% (${Number(w.beta).toFixed(4)}) •
                w_γ (Counter): ${(Number(w.gamma) * 100).toFixed(1)}% (${Number(w.gamma).toFixed(4)}) •
                w_δ (Map): ${(deltaVal * 100).toFixed(1)}% (${deltaVal.toFixed(4)})
            </div>
        `;
    }

    function openInferenceTraceModal() {
        updateWeightsModalInfo();
        const modal = document.getElementById('inferenceTraceModal');
        if (modal) {
            modal.classList.remove('opacity-0', 'pointer-events-none');
            modal.classList.add('opacity-100');
        }
    }

    function closeInferenceTraceModal() {
        const modal = document.getElementById('inferenceTraceModal');
        if (modal) {
            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0', 'pointer-events-none');
        }
    }

    function showToast(msg) {
        const toast = document.getElementById('toastNotification');
        const text = document.getElementById('toastMessage');
        if (!toast || !text) return;
        text.textContent = msg;
        toast.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-3');
        toast.classList.add('opacity-100', 'translate-y-0');
        setTimeout(() => {
            toast.classList.remove('opacity-100', 'translate-y-0');
            toast.classList.add('opacity-0', 'pointer-events-none', 'translate-y-3');
        }, 2500);
    }
</script>
@endpush
@endsection
