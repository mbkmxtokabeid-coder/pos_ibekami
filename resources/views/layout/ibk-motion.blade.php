{{-- =========================================================================
     IBEKAMI MOTION SYSTEM — Pure Ibekami Brand Identity (Zero Space/Astronaut)
     1. Welcome Split-Door  : Ibekami Orange split doors + diagonal amber/dark seam
                              "IKHTIAR BERKAH / WELCOME TO" | "ACCESS GRANTED / POS IBEKAMI"
     2. Logout Split-Door   : Split doors closing + Ibekami Printed Invoice Emblem
                              "IKHTIAR BERKAH / GOODBYE" | "LOGOUT • SEALED / POS IBEKAMI"
     3. Light / Dark Switch : Concentric arcs + Ibekami Logo Badge paired with
                              Sun (Light) or Crescent Moon (Dark)
     100% Responsive (320px–4K) • Pure CSS + real Ibekami logo • Zero libs
     ========================================================================= --}}
@php
    $ibkShowWelcome = (bool) session('ibk_welcome_anim');
@endphp

<style>
    html.ibk-motion-lock,
    body.ibk-motion-lock {
        overflow: hidden !important;
    }

    /* -------------------------------------------------------------------------
       1 & 2. SPLIT-DOOR OVERLAYS (WELCOME & LOGOUT)
       ------------------------------------------------------------------------- */
    .ibk-door-overlay {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100vh;
        height: 100dvh;
        z-index: 99999;
        display: flex;
        pointer-events: none;
        visibility: hidden;
        opacity: 0;
        overflow: hidden;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        -webkit-font-smoothing: antialiased;
    }

    .ibk-door-overlay.is-visible {
        visibility: visible;
        opacity: 1;
        pointer-events: auto;
    }

    .ibk-door-panel {
        position: relative;
        width: 50%;
        height: 100%;
        display: flex;
        align-items: center;
        overflow: hidden;
        will-change: transform;
        transition: transform 0.68s cubic-bezier(0.76, 0, 0.24, 1);
    }

    /* Rich Ibekami Orange gradient with calm outer vignette */
    .ibk-door-left {
        justify-content: flex-end;
        background:
            radial-gradient(circle at 95% 50%, rgba(251, 146, 60, 0.24) 0%, transparent 60%),
            linear-gradient(135deg, #7C2D12 0%, #B8420E 42%, #D95314 100%);
        box-shadow: inset -18px 0 38px rgba(12, 10, 9, 0.26);
    }

    .ibk-door-right {
        justify-content: flex-start;
        background:
            radial-gradient(circle at 5% 50%, rgba(251, 146, 60, 0.24) 0%, transparent 60%),
            linear-gradient(225deg, #7C2D12 0%, #B8420E 42%, #D95314 100%);
        box-shadow: inset 18px 0 38px rgba(12, 10, 9, 0.26);
    }

    .ibk-door-panel::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at center, transparent 48%, rgba(12, 10, 9, 0.32) 100%);
        pointer-events: none;
    }

    /* Diagonal Amber / Obsidian Seam Ribbon */
    .ibk-door-seam {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 11px;
        z-index: 4;
        background: repeating-linear-gradient(
            -45deg,
            #F59E0B 0px,
            #F59E0B 8px,
            #1C1917 8px,
            #1C1917 16px
        );
        box-shadow: 0 0 18px rgba(12, 10, 9, 0.42);
        pointer-events: none;
    }

    .ibk-door-left .ibk-door-seam {
        right: 0;
        border-left: 1.5px solid #1C1917;
    }

    .ibk-door-right .ibk-door-seam {
        left: 0;
        border-right: 1.5px solid #1C1917;
    }

    /* Typography */
    .ibk-door-copy {
        position: relative;
        z-index: 3;
        color: #FFFFFF;
        user-select: none;
        max-width: calc(100% - 22px);
    }

    .ibk-door-left .ibk-door-copy {
        text-align: right;
        padding-right: clamp(20px, 3.8vw, 54px);
        padding-left: clamp(8px, 1.8vw, 20px);
    }

    .ibk-door-right .ibk-door-copy {
        text-align: left;
        padding-left: clamp(20px, 3.8vw, 54px);
        padding-right: clamp(8px, 1.8vw, 20px);
    }

    .ibk-door-eyebrow {
        display: block;
        font-size: clamp(8.5px, 0.95vw, 12.5px);
        font-weight: 600;
        letter-spacing: clamp(0.12em, 0.22vw, 0.24em);
        text-transform: uppercase;
        color: rgba(255, 247, 237, 0.9);
        margin-bottom: clamp(4px, 0.6vw, 7px);
        line-height: 1.25;
        white-space: nowrap;
    }

    .ibk-door-title {
        display: block;
        font-size: clamp(14px, 2.7vw, 36px);
        font-weight: 900;
        letter-spacing: clamp(0.01em, 0.06vw, 0.05em);
        text-transform: uppercase;
        color: #FFFFFF;
        line-height: 1.08;
        text-shadow: 0 3px 14px rgba(12, 10, 9, 0.28);
        white-space: nowrap;
    }

    /* Subtle sparkles near center seam on Logout */
    .ibk-seam-sparks {
        position: absolute;
        top: 50%;
        left: 50%;
        width: min(300px, 76vw);
        height: min(220px, 46vh);
        transform: translate(-50%, -50%);
        z-index: 5;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.28s ease;
    }

    .ibk-door-overlay.is-sealed .ibk-seam-sparks {
        opacity: 1;
    }

    .ibk-spark-dot {
        position: absolute;
        border-radius: 50%;
        background: #FFFBEB;
        box-shadow: 0 0 6px rgba(254, 243, 199, 0.9);
        animation: ibkSparkBlink 1.8s ease-in-out infinite alternate;
    }

    @keyframes ibkSparkBlink {
        0% { opacity: 0.25; transform: scale(0.8); }
        100% { opacity: 0.9; transform: scale(1.2); }
    }

    /* Sleek Ibekami Glass Emblem on Logout Left Panel (no chunky black box) */
    .ibk-logout-card-wrap {
        position: absolute;
        left: clamp(28px, 7.5vw, 128px);
        top: 50%;
        transform: translateY(-50%);
        z-index: 3;
        pointer-events: none;
    }

    .ibk-logout-emblem {
        position: relative;
        width: clamp(92px, 10.5vw, 128px);
        height: clamp(92px, 10.5vw, 128px);
        display: flex;
        align-items: center;
        justify-content: center;
        animation: ibkEmblemFloat 2.8s ease-in-out infinite;
    }

    @keyframes ibkEmblemFloat {
        0%, 100% { transform: translateY(-4px); }
        50% { transform: translateY(5px); }
    }

    .ibk-logout-ripple {
        position: absolute;
        inset: -12px;
        border-radius: 50%;
        border: 1.5px solid rgba(255, 247, 237, 0.28);
        background: rgba(255, 247, 237, 0.06);
        animation: ibkLogoutPulse 2.4s ease-in-out infinite;
    }

    .ibk-logout-ripple.is-outer {
        inset: -26px;
        border-color: rgba(254, 243, 199, 0.16);
        background: transparent;
        animation-delay: 0.45s;
    }

    @keyframes ibkLogoutPulse {
        0%, 100% { transform: scale(0.95); opacity: 0.55; }
        50% { transform: scale(1.05); opacity: 1; }
    }

    .ibk-logout-ring-svg {
        position: absolute;
        inset: -6px;
        width: calc(100% + 12px);
        height: calc(100% + 12px);
        transform: rotate(-90deg);
    }

    .ibk-logout-ring-arc {
        stroke-dasharray: 340;
        stroke-dashoffset: 340;
        transition: stroke-dashoffset 0.72s cubic-bezier(0.22, 1, 0.36, 1) 0.12s;
    }

    .ibk-door-overlay.is-sealed .ibk-logout-ring-arc {
        stroke-dashoffset: 0;
    }

    .ibk-logout-disc {
        position: relative;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: linear-gradient(145deg, #FFFFFF 0%, #FFF7ED 72%, #FFEDD5 100%);
        border: 1.5px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 18px 36px rgba(12, 10, 9, 0.32),
            0 0 28px rgba(254, 243, 199, 0.28),
            inset 0 2px 0 rgba(255, 255, 255, 1);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .ibk-logout-disc img {
        width: 56%;
        height: 56%;
        object-fit: contain;
        display: block;
    }

    .ibk-logout-badge {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: clamp(26px, 3vw, 32px);
        height: clamp(26px, 3vw, 32px);
        border-radius: 50%;
        background: linear-gradient(135deg, #10B981, #059669);
        border: 2.5px solid #FFFFFF;
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(13px, 1.5vw, 16px);
        box-shadow: 0 6px 14px rgba(12, 10, 9, 0.28);
    }

    #ibkWelcomeOverlay .ibk-door-panel {
        transition: transform 0.46s cubic-bezier(0.76, 0, 0.24, 1);
    }
    #ibkWelcomeOverlay .ibk-logout-ring-arc {
        transition: stroke-dashoffset 0.38s cubic-bezier(0.22, 1, 0.36, 1) 0.04s;
    }

    /* WELCOME states (starts closed, opens left/right) */
    #ibkWelcomeOverlay { cursor: pointer; }
    #ibkWelcomeOverlay .ibk-door-left { transform: translate3d(0, 0, 0); }
    #ibkWelcomeOverlay .ibk-door-right { transform: translate3d(0, 0, 0); }
    #ibkWelcomeOverlay.is-opening .ibk-door-left { transform: translate3d(-102%, 0, 0); }
    #ibkWelcomeOverlay.is-opening .ibk-door-right { transform: translate3d(102%, 0, 0); }

    /* LOGOUT states (starts open, closes to center) */
    #ibkLogoutOverlay .ibk-door-left { transform: translate3d(-102%, 0, 0); }
    #ibkLogoutOverlay .ibk-door-right { transform: translate3d(102%, 0, 0); }
    #ibkLogoutOverlay.is-closing .ibk-door-left { transform: translate3d(0, 0, 0); }
    #ibkLogoutOverlay.is-closing .ibk-door-right { transform: translate3d(0, 0, 0); }
    #ibkLogoutOverlay .ibk-door-panel {
        transition: transform 0.36s cubic-bezier(0.22, 1, 0.36, 1);
    }
    #ibkLogoutOverlay .ibk-logout-ring-arc {
        transition: stroke-dashoffset 0.34s cubic-bezier(0.22, 1, 0.36, 1) 0.02s;
    }

    /* Responsive Mobile/Tablet Adjustments */
    @media (max-width: 991.98px) {
        .ibk-logout-card-wrap {
            left: clamp(16px, 4.5vw, 48px);
        }
    }

    @media (max-width: 767.98px) {
        .ibk-door-seam {
            width: 8px;
        }
        .ibk-door-left .ibk-door-copy {
            padding-right: 16px;
            padding-left: 8px;
        }
        .ibk-door-right .ibk-door-copy {
            padding-left: 16px;
            padding-right: 8px;
        }
        /* Place Ibekami glass emblem neatly above text on narrow phones */
        .ibk-logout-card-wrap {
            left: 50%;
            top: 28%;
            transform: translate(-50%, -50%);
        }
        .ibk-logout-emblem {
            width: 82px;
            height: 82px;
        }
        .ibk-logout-badge {
            width: 24px;
            height: 24px;
            font-size: 12px;
            border-width: 2px;
        }
    }

    @media (max-width: 480px) {
        .ibk-door-eyebrow {
            font-size: 7.5px;
            letter-spacing: 0.1em;
            white-space: normal;
        }
        .ibk-door-title {
            font-size: clamp(13px, 4.3vw, 18px);
            white-space: normal;
        }
        .ibk-door-left .ibk-door-copy {
            padding-right: 14px;
            padding-left: 6px;
        }
        .ibk-door-right .ibk-door-copy {
            padding-left: 14px;
            padding-right: 6px;
        }
    }

    @media (max-width: 360px) {
        .ibk-door-title {
            font-size: 12.5px;
        }
        .ibk-logout-emblem {
            width: 72px;
            height: 72px;
        }
    }

    /* -------------------------------------------------------------------------
       3. LIGHT / DARK THEME TRANSITION — FLUID SINGLE MORPH ORB & RIPPLES
       ------------------------------------------------------------------------- */
    .ibk-theme-overlay {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100vh;
        height: 100dvh;
        z-index: 99998;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
        visibility: hidden;
        opacity: 0;
        overflow: hidden;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        transition: opacity 0.28s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.28s ease;
    }

    .ibk-theme-overlay.is-visible {
        visibility: visible;
        opacity: 1;
        pointer-events: auto;
    }

    .ibk-theme-overlay[data-target="light"] {
        background: radial-gradient(circle at 50% 48%, #FFFFFF 0%, #FFF7ED 55%, #FFEDD5 100%);
    }

    .ibk-theme-overlay[data-target="dark"] {
        background: radial-gradient(circle at 50% 48%, #1C1510 0%, #100E0C 52%, #070606 100%);
    }

    /* Smooth expanding concentric wave rings */
    .ibk-mode-ripple {
        position: absolute;
        top: 50%;
        left: 50%;
        border-radius: 50%;
        transform: translate(-50%, -50%) scale(0.35);
        opacity: 0;
        pointer-events: none;
    }

    .ibk-theme-overlay[data-target="light"] .ibk-mode-ripple {
        border: 1.5px solid rgba(234, 88, 12, 0.18);
        background: radial-gradient(circle, rgba(251, 191, 36, 0.08) 0%, transparent 72%);
    }

    .ibk-theme-overlay[data-target="dark"] .ibk-mode-ripple {
        border: 1.5px solid rgba(251, 191, 36, 0.16);
        background: radial-gradient(circle, rgba(234, 88, 12, 0.09) 0%, transparent 72%);
    }

    .ibk-mode-ripple.r1 { width: min(260px, 68vw); height: min(260px, 68vw); }
    .ibk-mode-ripple.r2 { width: min(460px, 112vw); height: min(460px, 112vw); }
    .ibk-mode-ripple.r3 { width: min(700px, 156vw); height: min(700px, 156vw); }

    .ibk-theme-overlay.is-launching .ibk-mode-ripple.r1 {
        animation: ibkRippleWave 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    .ibk-theme-overlay.is-launching .ibk-mode-ripple.r2 {
        animation: ibkRippleWave 0.95s cubic-bezier(0.22, 1, 0.36, 1) 0.07s forwards;
    }
    .ibk-theme-overlay.is-launching .ibk-mode-ripple.r3 {
        animation: ibkRippleWave 1s cubic-bezier(0.22, 1, 0.36, 1) 0.14s forwards;
    }

    @keyframes ibkRippleWave {
        0% { transform: translate(-50%, -50%) scale(0.42); opacity: 0; }
        32% { opacity: 0.9; }
        100% { transform: translate(-50%, -50%) scale(1.18); opacity: 0; }
    }

    /* Single Sculpted Center Stage */
    .ibk-theme-stage {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: clamp(16px, 3vh, 22px);
        opacity: 0;
        transform: scale(0.84);
    }

    .ibk-theme-overlay.is-launching .ibk-theme-stage {
        animation: ibkOrbSequence 0.92s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    @keyframes ibkOrbSequence {
        0% {
            opacity: 0;
            transform: scale(0.8) translateY(14px);
        }
        28% {
            opacity: 1;
            transform: scale(1.03) translateY(0);
        }
        68% {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
        100% {
            opacity: 0;
            transform: scale(0.95) translateY(-10px);
        }
    }

    .ibk-mode-orb {
        position: relative;
        width: clamp(92px, 18vw, 118px);
        height: clamp(92px, 18vw, 118px);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .ibk-theme-overlay[data-target="light"] .ibk-mode-orb {
        background: linear-gradient(145deg, #FFFFFF 0%, #FFF7ED 100%);
        box-shadow:
            0 20px 50px rgba(234, 88, 12, 0.18),
            0 0 0 10px rgba(251, 191, 36, 0.12),
            inset 0 2px 0 #FFFFFF;
    }

    .ibk-theme-overlay[data-target="dark"] .ibk-mode-orb {
        background: linear-gradient(145deg, #241D18 0%, #14110F 100%);
        box-shadow:
            0 22px 54px rgba(0, 0, 0, 0.62),
            0 0 0 10px rgba(245, 158, 11, 0.1),
            0 0 42px rgba(245, 158, 11, 0.24),
            inset 0 1.5px 0 rgba(254, 243, 199, 0.18);
    }

    .ibk-mode-svg {
        width: 62%;
        height: 62%;
        display: none;
    }

    .ibk-theme-overlay[data-target="light"] .ibk-mode-sun {
        display: block;
        animation: ibkSunBloom 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .ibk-theme-overlay[data-target="dark"] .ibk-mode-moon {
        display: block;
        animation: ibkMoonGlide 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    @keyframes ibkSunBloom {
        0% { transform: rotate(-45deg) scale(0.76); }
        45% { transform: rotate(8deg) scale(1.06); }
        100% { transform: rotate(28deg) scale(1); }
    }

    @keyframes ibkMoonGlide {
        0% { transform: rotate(28deg) scale(0.78); }
        45% { transform: rotate(-6deg) scale(1.05); }
        100% { transform: rotate(-12deg) scale(1); }
    }

    .ibk-sparkle-4pt {
        transform-box: fill-box;
        transform-origin: center;
        animation: ibkStarTwinkle4 0.85s ease-in-out infinite alternate;
    }

    @keyframes ibkStarTwinkle4 {
        0% { transform: scale(0.65); opacity: 0.45; }
        100% { transform: scale(1.18); opacity: 1; }
    }

    .ibk-orb-meta {
        text-align: center;
    }

    .ibk-orb-brand {
        display: block;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .ibk-orb-title {
        display: block;
        font-size: clamp(16px, 3.6vw, 20px);
        font-weight: 700;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }

    .ibk-theme-overlay[data-target="light"] .ibk-orb-brand { color: #EA580C; }
    .ibk-theme-overlay[data-target="light"] .ibk-orb-title { color: #1C1917; }

    .ibk-theme-overlay[data-target="dark"] .ibk-orb-brand { color: #FBBF24; }
    .ibk-theme-overlay[data-target="dark"] .ibk-orb-title { color: #FAFAF9; }

    @media (prefers-reduced-motion: reduce) {
        .ibk-door-overlay,
        .ibk-theme-overlay {
            display: none !important;
        }
    }
</style>

{{-- 1. WELCOME SPLIT-DOOR (same sleek glass medallion style as Logout) --}}
<div id="ibkWelcomeOverlay"
     class="ibk-door-overlay {{ $ibkShowWelcome ? 'is-visible is-sealed' : '' }}"
     aria-hidden="{{ $ibkShowWelcome ? 'false' : 'true' }}"
     role="presentation"
     onclick="if (typeof window.ibkSkipWelcome === 'function') window.ibkSkipWelcome();">
    <div class="ibk-door-panel ibk-door-left">
        <div class="ibk-logout-card-wrap" aria-hidden="true">
            <div class="ibk-logout-emblem">
                <span class="ibk-logout-ripple is-outer"></span>
                <span class="ibk-logout-ripple"></span>
                <svg class="ibk-logout-ring-svg" viewBox="0 0 116 116" fill="none">
                    <circle cx="58" cy="58" r="54" stroke="rgba(255,247,237,0.18)" stroke-width="2"/>
                    <circle class="ibk-logout-ring-arc" cx="58" cy="58" r="54" stroke="#FEF3C7" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
                <div class="ibk-logout-disc">
                    <img src="{{ asset('images/Ibekami.png') }}"
                         alt="Ibekami"
                         onerror="this.onerror=null;this.src='{{ asset('images/ibekamiputih.png') }}';">
                </div>
                <span class="ibk-logout-badge"><i class="ri-check-line"></i></span>
            </div>
        </div>

        <div class="ibk-door-copy">
            <span class="ibk-door-eyebrow">Ikhtiar Berkah</span>
            <span class="ibk-door-title">Welcome To</span>
        </div>
        <span class="ibk-door-seam"></span>
    </div>
    <div class="ibk-door-panel ibk-door-right">
        <span class="ibk-door-seam"></span>
        <div class="ibk-door-copy">
            <span class="ibk-door-eyebrow">Access Granted</span>
            <span class="ibk-door-title">POS Ibekami</span>
        </div>
    </div>

    <div class="ibk-seam-sparks" aria-hidden="true">
        <span class="ibk-spark-dot" style="width:4px;height:4px;top:24%;left:43%;animation-delay:.0s;"></span>
        <span class="ibk-spark-dot" style="width:3px;height:3px;top:36%;left:56%;animation-delay:.25s;"></span>
        <span class="ibk-spark-dot" style="width:5px;height:5px;top:52%;left:40%;animation-delay:.5s;"></span>
        <span class="ibk-spark-dot" style="width:3px;height:3px;top:64%;left:59%;animation-delay:.15s;"></span>
        <span class="ibk-spark-dot" style="width:4px;height:4px;top:74%;left:47%;animation-delay:.4s;"></span>
        <span class="ibk-spark-dot" style="width:3px;height:3px;top:30%;left:63%;animation-delay:.6s;"></span>
    </div>
</div>

{{-- 2. LOGOUT SPLIT-DOOR (with Sleek Ibekami Glass Emblem) --}}
<div id="ibkLogoutOverlay"
     class="ibk-door-overlay"
     aria-hidden="true"
     role="presentation">
    <div class="ibk-door-panel ibk-door-left">
        <div class="ibk-logout-card-wrap" aria-hidden="true">
            <div class="ibk-logout-emblem">
                <span class="ibk-logout-ripple is-outer"></span>
                <span class="ibk-logout-ripple"></span>
                <svg class="ibk-logout-ring-svg" viewBox="0 0 116 116" fill="none">
                    <circle cx="58" cy="58" r="54" stroke="rgba(255,247,237,0.18)" stroke-width="2"/>
                    <circle class="ibk-logout-ring-arc" cx="58" cy="58" r="54" stroke="#FEF3C7" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
                <div class="ibk-logout-disc">
                    <img src="{{ asset('images/Ibekami.png') }}"
                         alt="Ibekami"
                         onerror="this.onerror=null;this.src='{{ asset('images/ibekamiputih.png') }}';">
                </div>
                <span class="ibk-logout-badge"><i class="ri-check-line"></i></span>
            </div>
        </div>

        <div class="ibk-door-copy">
            <span class="ibk-door-eyebrow">Ikhtiar Berkah</span>
            <span class="ibk-door-title">Goodbye</span>
        </div>
        <span class="ibk-door-seam"></span>
    </div>
    <div class="ibk-door-panel ibk-door-right">
        <span class="ibk-door-seam"></span>
        <div class="ibk-door-copy">
            <span class="ibk-door-eyebrow">Logout • Sealed</span>
            <span class="ibk-door-title">POS Ibekami</span>
        </div>
    </div>

    <div class="ibk-seam-sparks" aria-hidden="true">
        <span class="ibk-spark-dot" style="width:4px;height:4px;top:24%;left:43%;animation-delay:.0s;"></span>
        <span class="ibk-spark-dot" style="width:3px;height:3px;top:36%;left:56%;animation-delay:.25s;"></span>
        <span class="ibk-spark-dot" style="width:5px;height:5px;top:52%;left:40%;animation-delay:.5s;"></span>
        <span class="ibk-spark-dot" style="width:3px;height:3px;top:64%;left:59%;animation-delay:.15s;"></span>
        <span class="ibk-spark-dot" style="width:4px;height:4px;top:74%;left:47%;animation-delay:.4s;"></span>
        <span class="ibk-spark-dot" style="width:3px;height:3px;top:30%;left:63%;animation-delay:.6s;"></span>
    </div>
</div>

{{-- 3. LIGHT / DARK TRANSITION (Fluid Single Morph Orb + Concentric Ripples) --}}
<div id="ibkThemeOverlay"
     class="ibk-theme-overlay"
     data-target="light"
     aria-hidden="true"
     role="presentation">
    <span class="ibk-mode-ripple r1" aria-hidden="true"></span>
    <span class="ibk-mode-ripple r2" aria-hidden="true"></span>
    <span class="ibk-mode-ripple r3" aria-hidden="true"></span>

    <div class="ibk-theme-stage" aria-hidden="true">
        <div class="ibk-mode-orb">
            {{-- Refined Gradient Sun (Light Mode) --}}
            <svg class="ibk-mode-svg ibk-mode-sun" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g stroke="url(#ibkRayGrad)" stroke-width="4" stroke-linecap="round">
                    <line x1="32" y1="6" x2="32" y2="12"/>
                    <line x1="32" y1="52" x2="32" y2="58"/>
                    <line x1="6" y1="32" x2="12" y2="32"/>
                    <line x1="52" y1="32" x2="58" y2="32"/>
                    <line x1="13.6" y1="13.6" x2="17.8" y2="17.8"/>
                    <line x1="46.2" y1="46.2" x2="50.4" y2="50.4"/>
                    <line x1="50.4" y1="13.6" x2="46.2" y2="17.8"/>
                    <line x1="17.8" y1="46.2" x2="13.6" y2="50.4"/>
                </g>
                <circle cx="32" cy="32" r="14" fill="url(#ibkOrbSunGrad)"/>
                <circle cx="27.5" cy="27.5" r="4" fill="rgba(255,255,255,0.45)"/>
                <defs>
                    <linearGradient id="ibkOrbSunGrad" x1="18" y1="18" x2="46" y2="46" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#FDE047"/>
                        <stop offset="0.58" stop-color="#F59E0B"/>
                        <stop offset="1" stop-color="#EA580C"/>
                    </linearGradient>
                    <linearGradient id="ibkRayGrad" x1="6" y1="6" x2="58" y2="58" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#F59E0B"/>
                        <stop offset="1" stop-color="#EA580C"/>
                    </linearGradient>
                </defs>
            </svg>

            {{-- Refined Luminous Crescent Moon + 4-pt Sparkles (Dark Mode) --}}
            <svg class="ibk-mode-svg ibk-mode-moon" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M40.5 41.5C29.8 41.5 21.2 32.9 21.2 22.2C21.2 18 22.5 14.2 24.8 11C16.1 13.8 9.8 21.9 9.8 31.5C9.8 43.5 19.5 53.2 31.5 53.2C40.2 53.2 47.7 48.1 51.1 40.7C47.8 41.2 44.2 41.5 40.5 41.5Z"
                      fill="url(#ibkOrbMoonGrad)"/>
                <path class="ibk-sparkle-4pt" d="M45 12L46.4 16.6L51 18L46.4 19.4L45 24L43.6 19.4L39 18L43.6 16.6L45 12Z" fill="#FEF3C7"/>
                <path class="ibk-sparkle-4pt" d="M53 26L53.8 28.7L56.5 29.5L53.8 30.3L53 33L52.2 30.3L49.5 29.5L52.2 28.7L53 26Z" fill="#FBBF24" style="animation-delay:.25s;"/>
                <defs>
                    <linearGradient id="ibkOrbMoonGrad" x1="14" y1="12" x2="48" y2="52" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#FFFBEB"/>
                        <stop offset="0.52" stop-color="#FDE047"/>
                        <stop offset="1" stop-color="#EA580C"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>

        <div class="ibk-orb-meta">
            <span class="ibk-orb-brand">Ibekami</span>
            <span class="ibk-orb-title" id="ibkPairCaption">Mode Terang</span>
        </div>
    </div>
</div>

<script>
(function () {
    var prefersReduced = function () {
        return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    };

    var lockScroll = function (lock) {
        document.documentElement.classList.toggle('ibk-motion-lock', !!lock);
        if (document.body) {
            document.body.classList.toggle('ibk-motion-lock', !!lock);
        }
    };

    var welcomeTimer = null;
    window.ibkSkipWelcome = function () {
        var overlay = document.getElementById('ibkWelcomeOverlay');
        if (!overlay) return;
        if (welcomeTimer) {
            clearTimeout(welcomeTimer);
            welcomeTimer = null;
        }
        overlay.classList.remove('is-sealed');
        overlay.classList.add('is-opening');
        welcomeTimer = setTimeout(function () {
            overlay.classList.remove('is-visible', 'is-opening');
            overlay.setAttribute('aria-hidden', 'true');
            lockScroll(false);
            welcomeTimer = null;
        }, 480);
    };

    window.ibkPlayWelcome = function () {
        var overlay = document.getElementById('ibkWelcomeOverlay');
        if (!overlay || prefersReduced()) {
            if (overlay) {
                overlay.classList.remove('is-visible', 'is-sealed', 'is-opening');
                overlay.setAttribute('aria-hidden', 'true');
            }
            lockScroll(false);
            return;
        }

        if (welcomeTimer) {
            clearTimeout(welcomeTimer);
            welcomeTimer = null;
        }

        lockScroll(true);
        overlay.classList.remove('is-opening', 'is-sealed');
        overlay.classList.add('is-visible');
        overlay.setAttribute('aria-hidden', 'false');

        void overlay.offsetWidth;
        requestAnimationFrame(function () {
            overlay.classList.add('is-sealed');
        });

        welcomeTimer = setTimeout(function () {
            window.ibkSkipWelcome();
        }, 480);
    };

    var logoutSubmitted = false;
    window.ibkPlayLogout = function (event) {
        if (event && typeof event.preventDefault === 'function') {
            event.preventDefault();
        }
        if (logoutSubmitted) return;
        logoutSubmitted = true;

        var form = document.getElementById('logout-form');
        var overlay = document.getElementById('ibkLogoutOverlay');

        if (!form) return;
        if (!overlay || prefersReduced()) {
            form.submit();
            return;
        }

        try {
            document.querySelectorAll('.dropdown-menu.show').forEach(function (el) {
                el.classList.remove('show');
            });
        } catch (e) {}

        lockScroll(true);
        overlay.classList.remove('is-closing', 'is-sealed');
        overlay.classList.add('is-visible');
        overlay.setAttribute('aria-hidden', 'false');

        void overlay.offsetWidth;
        requestAnimationFrame(function () {
            overlay.classList.add('is-closing');
            setTimeout(function () {
                overlay.classList.add('is-sealed');
            }, 180);
        });

        setTimeout(function () {
            form.submit();
        }, 580);
    };

    var themeTimer1 = null;
    var themeTimer2 = null;
    window.ibkPlayThemeTransition = function (targetTheme, applyCallback, doneCallback) {
        var overlay = document.getElementById('ibkThemeOverlay');
        var caption = document.getElementById('ibkPairCaption');
        var mode = (targetTheme === 'light') ? 'light' : 'dark';

        if (!overlay || prefersReduced()) {
            if (typeof applyCallback === 'function') applyCallback();
            if (typeof doneCallback === 'function') doneCallback();
            return;
        }

        if (themeTimer1) clearTimeout(themeTimer1);
        if (themeTimer2) clearTimeout(themeTimer2);

        overlay.setAttribute('data-target', mode);
        if (caption) caption.textContent = (mode === 'light') ? 'Mode Terang' : 'Mode Gelap';

        overlay.classList.remove('is-launching');
        overlay.classList.add('is-visible');
        overlay.setAttribute('aria-hidden', 'false');

        void overlay.offsetWidth;
        overlay.classList.add('is-launching');

        themeTimer1 = setTimeout(function () {
            if (typeof applyCallback === 'function') applyCallback();
        }, 360);

        themeTimer2 = setTimeout(function () {
            overlay.classList.remove('is-visible', 'is-launching');
            overlay.setAttribute('aria-hidden', 'true');
            if (typeof doneCallback === 'function') doneCallback();
        }, 920);
    };

    @if ($ibkShowWelcome)
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            window.ibkPlayWelcome();
        });
    } else {
        window.ibkPlayWelcome();
    }
    @endif
})();
</script>
