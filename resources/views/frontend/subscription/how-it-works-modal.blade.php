{{-- resources/views/subscription/how-it-works-modal.blade.php --}}
{{-- Rendered as a partial and injected into #subscriptionModalRoot via fetch --}}

<style>
    /* ===== Lawcription :: How It Works — Flowchart Modal ===== */
    .lc-modal-overlay {
        background: rgba(6, 5, 4, 0.82);
        backdrop-filter: blur(6px);
    }

    .lc-modal-panel {
        background:
            radial-gradient(circle at 15% 0%, rgba(201, 168, 76, 0.10), transparent 45%),
            radial-gradient(circle at 85% 100%, rgba(111, 168, 130, 0.10), transparent 45%),
            #100f0d;
        border: 1px solid rgba(201, 168, 76, 0.18);
        scrollbar-width: thin;
        scrollbar-color: #c9a84c33 transparent;
    }

    .lc-modal-panel::-webkit-scrollbar { width: 6px; }
    .lc-modal-panel::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #c9a84c, #6fa882);
        border-radius: 999px;
    }

    .lc-eyebrow {
        letter-spacing: 3px;
        background: linear-gradient(90deg, rgba(201,168,76,0.16), rgba(111,168,130,0.10));
        border: 1px solid rgba(201, 168, 76, 0.35);
    }

    .lc-heading-gradient {
        background: linear-gradient(90deg, #f5f0e1 0%, #e9d9a6 45%, #c9a84c 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    /* ---- Stage wrapper ---- */
    .lc-stage {
        position: relative;
        border-radius: 20px;
        border: 1px solid var(--stage-border, rgba(255,255,255,0.08));
        background: linear-gradient(160deg, var(--stage-glow, rgba(255,255,255,0.02)), rgba(255,255,255,0.01));
        overflow: hidden;
    }
    .lc-stage::before {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: radial-gradient(circle at 0% 0%, var(--stage-glow, transparent), transparent 60%);
        opacity: .6;
    }

    .lc-stage-head {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .lc-stage-num {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 42px;
        width: 42px;
        border-radius: 999px;
        font-weight: 800;
        font-size: 15px;
        color: #0a0908;
        background: var(--stage-accent, #c9a84c);
        box-shadow: 0 0 0 4px #100f0d, 0 0 20px var(--stage-accent-glow, rgba(201,168,76,.45));
        flex-shrink: 0;
    }

    .lc-stage-title {
        font-size: 15px;
        font-weight: 700;
        color: #f5f0e1;
        letter-spacing: .3px;
    }

    .lc-stage-sub {
        font-size: 11px;
        color: #9a9384;
    }

    /* connector arrow BETWEEN stages */
    .lc-stage-connector {
        display: flex;
        justify-content: center;
        padding: 4px 0;
    }
    .lc-stage-connector .lc-chevron {
        width: 30px;
        height: 30px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(180deg, #c9a84c, #6fa882);
        box-shadow: 0 0 14px rgba(201,168,76,.35);
    }
    .lc-stage-connector svg { width: 14px; height: 14px; }

    /* sub-step chip inside a stage */
    .lc-substep {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.07);
        transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
    }
    .lc-substep:hover {
        transform: translateY(-3px);
        border-color: var(--stage-accent, #c9a84c);
        box-shadow: 0 10px 24px -10px var(--stage-accent-glow, rgba(201,168,76,.4));
    }

    .lc-shot-frame {
        background: #05070a;
        border: 1px solid rgba(255,255,255,0.08);
    }
    .lc-shot-frame img { transition: transform .4s ease; display:block; }
    .lc-substep:hover .lc-shot-frame img { transform: scale(1.07); }

    .lc-substep-arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--stage-accent, #c9a84c);
        opacity: .6;
    }

    .lc-mini-badge {
        font-size: 10px;
        letter-spacing: 1px;
        font-weight: 700;
        color: var(--stage-accent, #c9a84c);
    }

    .lc-cta-btn {
        background: linear-gradient(90deg, #c9a84c, #6fa882);
        color: #0a0908;
    }
    .lc-cta-btn:hover { filter: brightness(1.08); }

    .lc-note-strip {
        background: linear-gradient(90deg, rgba(201,168,76,0.08), rgba(111,168,130,0.06));
        border: 1px dashed rgba(201, 168, 76, 0.35);
    }

    /* ---- Clickable thumbnail + zoom hint ---- */
    .lc-shot-frame {
        position: relative;
        cursor: zoom-in;
    }
    .lc-zoom-hint {
        position: absolute;
        top: 6px;
        right: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 26px;
        width: 26px;
        border-radius: 999px;
        background: rgba(16, 15, 13, 0.65);
        border: 1px solid rgba(255,255,255,0.18);
        opacity: 0;
        transform: translateY(-2px);
        transition: opacity .2s ease, transform .2s ease;
        pointer-events: none;
    }
    .lc-shot-frame:hover .lc-zoom-hint {
        opacity: 1;
        transform: translateY(0);
    }
    .lc-zoom-hint svg { height: 13px; width: 13px; color: #f5f0e1; }

    /* ---- Fullscreen lightbox ---- */
    .lc-lightbox {
        position: fixed;
        inset: 0;
        z-index: 60;
        background: rgba(4, 3, 2, 0.92);
        backdrop-filter: blur(8px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 24px;
        opacity: 0;
        transition: opacity .2s ease;
    }
    .lc-lightbox.is-open {
        display: flex;
        opacity: 1;
    }
    .lc-lightbox-img {
        max-height: 90vh;
        max-width: min(92vw, 480px);
        border-radius: 16px;
        border: 1px solid rgba(201, 168, 76, 0.35);
        box-shadow: 0 20px 60px -10px rgba(0,0,0,0.6), 0 0 40px rgba(201,168,76,0.15);
        transform: scale(.96);
        transition: transform .2s ease;
    }
    .lc-lightbox.is-open .lc-lightbox-img {
        transform: scale(1);
    }
    .lc-lightbox-caption {
        position: absolute;
        bottom: 28px;
        left: 0;
        right: 0;
        text-align: center;
        font-size: 12px;
        color: #c9c4b4;
        letter-spacing: .5px;
    }
    .lc-lightbox-close {
        position: absolute;
        top: 20px;
        right: 20px;
        height: 40px;
        width: 40px;
        border-radius: 999px;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #f5f0e1;
        transition: background .2s ease, transform .2s ease;
    }
    .lc-lightbox-close:hover {
        background: rgba(255,255,255,0.14);
        transform: rotate(90deg);
    }

    /* ---- Stage 4: five steps (2 cols on mobile, 3 + 2 on desktop) ---- */
    .lc-grid-5 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }
    .lc-grid-5 > :last-child { grid-column: span 2; }
    @media (min-width: 640px) {
        .lc-grid-5 { grid-template-columns: repeat(6, minmax(0, 1fr)); }
        .lc-grid-5 > * { grid-column: span 2; }
        .lc-grid-5 > :nth-child(4),
        .lc-grid-5 > :nth-child(5) { grid-column: span 3; }
    }
</style>

<div id="subscriptionModalOverlay" class="lc-modal-overlay fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="lc-modal-panel relative w-full max-w-3xl max-h-[92vh] overflow-y-auto rounded-2xl shadow-2xl">

        {{-- Close button --}}
        <button id="subscriptionModalClose" type="button" aria-label="Close" class="absolute top-4 right-4 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-white/5 text-[#e8e2d0] hover:bg-white/10 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        {{-- Header --}}
        <div class="px-6 pt-8 pb-6 sm:px-10 sm:pt-10">
            <span class="lc-eyebrow inline-block rounded-full px-3 py-1 text-[10px] font-bold uppercase text-[#c9a84c]">
                How it works — the full flow
            </span>
            <h2 class="lc-heading-gradient mt-3 font-serif text-2xl sm:text-3xl font-bold">
                Login → Verify → Choose Plan → Pay → Unlocked
            </h2>
            <p class="mt-2 text-sm text-[#9a9384] leading-relaxed max-w-xl">
                Here's exactly what happens on screen, in order — from signing in, to verifying your number,
                choosing a plan, completing payment, and getting instant access.
            </p>
        </div>

        {{-- ===== FLOWCHART ===== --}}
        <div class="px-6 sm:px-10 pb-4 space-y-0">

            {{-- ============ STAGE 1 — LOGIN ============ --}}
            <div class="lc-stage p-5" style="--stage-accent:#7aa7ff; --stage-accent-glow:rgba(122,167,255,.45); --stage-border:rgba(122,167,255,.25); --stage-glow:rgba(122,167,255,.08);">
                <div class="lc-stage-head mb-4">
                    <span class="lc-stage-num">1</span>
                    <div>
                        <p class="lc-stage-title">Login</p>
                        <p class="lc-stage-sub">Sign in securely to start your Lifetime Access purchase</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-44 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/flow/onetime-1a-signin-prompt.jpg') }}" alt="Unlock premium access, sign in prompt" class="h-full w-full object-cover" style="object-position:50% 37%;">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">Sign-in prompt</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">Tap "Sign In" whenever premium content needs unlocking.</p>
                    </div>
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-44 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/flow/Screenshot_20260823-181205_Chrome.png') }}" alt="Enter mobile number" class="h-full w-full object-cover object-top">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">Enter mobile number</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">No passwords — just enter your number and request an OTP.</p>
                    </div>
                </div>
            </div>

            <div class="lc-stage-connector"><span class="lc-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="#0a0908" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0l-6-6m6 6l6-6"/></svg></span></div>

            {{-- ============ STAGE 2 — OTP VERIFY ============ --}}
            <div class="lc-stage p-5" style="--stage-accent:#c084fc; --stage-accent-glow:rgba(192,132,252,.45); --stage-border:rgba(192,132,252,.25); --stage-glow:rgba(192,132,252,.08);">
                <div class="lc-stage-head mb-4">
                    <span class="lc-stage-num">2</span>
                    <div>
                        <p class="lc-stage-title">OTP Verify</p>
                        <p class="lc-stage-sub">A 6-digit code confirms it's really you</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-44 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/flow/Screenshot_20260823-181217_Chrome.png') }}" alt="Verify OTP screen" class="h-full w-full object-cover object-top">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">Verify OTP</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">Enter the 6-digit code sent to your phone and continue.</p>
                    </div>
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-44 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/flow/Screenshot_20260823-181305_Chrome.png') }}" alt="Login successful" class="h-full w-full object-cover object-top">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">Login successful</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">You're verified and signed in — on to choosing a plan.</p>
                    </div>
                </div>
            </div>

            <div class="lc-stage-connector"><span class="lc-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="#0a0908" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0l-6-6m6 6l6-6"/></svg></span></div>

            {{-- ============ STAGE 3 — PLAN SELECTION ============ --}}
            <div class="lc-stage p-5" style="--stage-accent:#c9a84c; --stage-accent-glow:rgba(201,168,76,.45); --stage-border:rgba(201,168,76,.3); --stage-glow:rgba(201,168,76,.10);">
                <div class="lc-stage-head mb-4">
                    <span class="lc-stage-num">3</span>
                    <div>
                        <p class="lc-stage-title">Plan Selection</p>
                        <p class="lc-stage-sub">One lifetime plan — pay once, no renewals</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-44 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/flow/onetime-3a-unlock-app.jpg') }}" alt="Unlock the complete app prompt" class="h-full w-full object-cover" style="object-position:50% 47%;">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">Unlock prompt</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">Tap "Yes, make payment" to see the Lifetime Access plan.</p>
                    </div>
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-44 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/flow/onetime-3b-lifetime-plan.jpg') }}" alt="Lifetime Access plan, one-time payment of 2,999 rupees" class="h-full w-full object-cover" style="object-position:50% 16%;">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">Confirm your pick</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">Review the ₹2,999 one-time price — no renewals — then tap "Get Lifetime Access".</p>
                    </div>
                </div>
            </div>

            <div class="lc-stage-connector"><span class="lc-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="#0a0908" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0l-6-6m6 6l6-6"/></svg></span></div>

            {{-- ============ STAGE 4 — PAYMENT PROCESS ============ --}}
            <div class="lc-stage p-5" style="--stage-accent:#6fa882; --stage-accent-glow:rgba(111,168,130,.45); --stage-border:rgba(111,168,130,.3); --stage-glow:rgba(111,168,130,.10);">
                <div class="lc-stage-head mb-4">
                    <span class="lc-stage-num">4</span>
                    <div>
                        <p class="lc-stage-title">Payment Process</p>
                        <p class="lc-stage-sub">Secure one-time checkout, powered by Razorpay</p>
                    </div>
                </div>

                <div class="lc-grid-5">
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-40 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/flow/onetime-4a-checkout-opens.jpg') }}" alt="Secure checkout begins" class="h-full w-full object-cover object-top">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">4a · Checkout opens</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">Razorpay's secure sheet loads instantly.</p>
                    </div>
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-40 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/flow/onetime-4b-quick-pay.jpg') }}" alt="Pay 2,999 rupees with Google Pay" class="h-full w-full object-contain">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">4b · Quick pay</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">Your UPI app (e.g. Google Pay) is pre-selected. Tap "Pay", or "More Options" to choose another method.</p>
                    </div>
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-40 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/flow/onetime-4c-more-options.jpg') }}" alt="Choose a payment method" class="h-full w-full object-cover object-top">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">4c · Pick method</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">UPI apps, Cards, EMI, Netbanking or Wallets — whichever you prefer.</p>
                    </div>
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-40 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/flow/onetime-4d-upi-pin.jpg') }}" alt="Enter UPI PIN to approve payment" class="h-full w-full object-cover object-top">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">4d · Enter UPI PIN</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">Approve ₹2,999 with your UPI PIN. It's a single payment — nothing recurs.</p>
                    </div>
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-40 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/flow/onetime-4e-confirming.jpg') }}" alt="Confirming payment" class="h-full w-full object-cover object-top">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">4e · Confirming</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">Razorpay confirms your payment in a few seconds — keep the window open.</p>
                    </div>
                </div>
            </div>

            <div class="lc-stage-connector"><span class="lc-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="#0a0908" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0l-6-6m6 6l6-6"/></svg></span></div>

            {{-- ============ STAGE 5 — SUCCESS ============ --}}
            <div class="lc-stage p-5" style="--stage-accent:#f0c94a; --stage-accent-glow:rgba(240,201,74,.5); --stage-border:rgba(240,201,74,.35); --stage-glow:rgba(240,201,74,.12);">
                <div class="lc-stage-head mb-4">
                    <span class="lc-stage-num">5</span>
                    <div>
                        <p class="lc-stage-title">Success</p>
                        <p class="lc-stage-sub">Instant activation, lifetime access</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-44 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/flow/img_100.PNG') }}" alt="Subscription activated success" class="h-full w-full object-cover object-top">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">Subscription activated 🎉</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">You're confirmed — premium content is now unlocked.</p>
                    </div>
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-44 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/flow/onetime-5b-app-refresh.jpg') }}" alt="Lawcription app, I already have access refresh button" class="h-full w-full object-cover" style="object-position:50% 0%;">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">Unlock in the app</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">Back in the app, tap "I already have access · Refresh". Access is linked to your mobile number.</p>
                    </div>
                </div>
            </div>
            

            <div class="lc-stage-connector"><span class="lc-chevron"><svg viewBox="0 0 24 24" fill="none" stroke="#0a0908" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0l-6-6m6 6l6-6"/></svg></span></div>

            {{-- ============ STAGE 6 — RETURN TO APP ============ --}}
            <div class="lc-stage p-5" style="--stage-accent:#6ad1a8; --stage-accent-glow:rgba(106,209,168,.5); --stage-border:rgba(106,209,168,.35); --stage-glow:rgba(106,209,168,.12);">
                <div class="lc-stage-head mb-4">
                    <span class="lc-stage-num">6</span>
                    <div>
                        <p class="lc-stage-title">Return to the App</p>
                        <p class="lc-stage-sub">Wrap up on desktop, continue on mobile</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-44 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/images/app1.svg') }}" alt="LawCription app icon on phone home screen" class="h-full w-full object-cover object-top">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">You're all set 📱</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">Once your payment is successful, please close this window and return to the Lawcription app on your phone to access your account and explore the features.</p>
                    </div>
                    <div class="lc-substep rounded-xl p-3">
                        <div class="lc-shot-frame w-full h-44 rounded-lg overflow-hidden">
                            <img onclick="var lb=document.getElementById('lcLightbox');var im=document.getElementById('lcLightboxImg');var cp=document.getElementById('lcLightboxCaption');im.src=this.src;im.alt=this.alt;cp.textContent=this.alt;lb.classList.add('is-open');document.body.style.overflow='hidden';lb.focus();" src="{{ asset('frontend/images/dashboard.svg') }}" alt="Lawcription dashboard with browse modules" class="h-full w-full object-cover object-top">
                            <span class="lc-zoom-hint"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6"/></svg></span>
                        </div>
                        <p class="lc-mini-badge mt-2 uppercase">🔥 Welcome to the family</p>
                        <p class="text-xs text-[#c9c4b4] mt-1">Boom! You're officially in. Dive into Negligence, High Risk Laws, Telemedicine, and dozens of other modules — all unlocked and ready when you are.</p>
                    </div>
                </div>
                
            </div>

        </div>

        {{-- Payment methods --}}
        <div class="px-6 sm:px-10 py-6 mt-6 border-t border-white/5">
            <p class="text-[11px] font-bold tracking-[2px] uppercase text-[#9a9384] mb-4">Available payment methods</p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                <div class="lc-substep rounded-xl p-4" style="--stage-accent:#c9a84c;">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#6fa882]/10 text-lg mb-3">📱</div>
                    <p class="text-sm font-semibold text-[#f5f0e1]">UPI</p>
                    <p class="text-xs text-[#9a9384] mt-1 leading-relaxed">
                        Google Pay, PhonePe, Paytm, BHIM or any UPI app. Approve with your UPI PIN.
                    </p>
                </div>

                <div class="lc-substep rounded-xl p-4" style="--stage-accent:#c9a84c;">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#6fa882]/10 text-lg mb-3">💳</div>
                    <p class="text-sm font-semibold text-[#f5f0e1]">Cards &amp; EMI</p>
                    <p class="text-xs text-[#9a9384] mt-1 leading-relaxed">
                        Credit or debit cards, plus EMI options where your card or bank offers them.
                    </p>
                </div>

                <div class="lc-substep rounded-xl p-4" style="--stage-accent:#c9a84c;">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#6fa882]/10 text-lg mb-3">🏦</div>
                    <p class="text-sm font-semibold text-[#f5f0e1]">Netbanking &amp; Wallets</p>
                    <p class="text-xs text-[#9a9384] mt-1 leading-relaxed">
                        Pay through your bank's portal or a supported wallet.
                    </p>
                </div>

            </div>
        </div>

        {{-- One-time payment details --}}
        <div class="px-6 sm:px-10 py-6 border-t border-white/5 space-y-6">

            <div>
                <p class="text-[11px] font-bold tracking-[2px] uppercase text-[#9a9384] mb-1">One-time payment details</p>
                <p class="text-xs text-[#7d7768] leading-relaxed max-w-xl">
                    Here's exactly what you pay, what you get, and when your portal access unlocks.
                </p>
            </div>

            <div>
                <p class="lc-mini-badge text-[10px] uppercase mb-3" style="--stage-accent:#c9a84c;">What you get</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                    <div class="lc-substep rounded-xl p-4" style="--stage-accent:#c9a84c;">
                        <p class="text-sm font-semibold text-[#f5f0e1]">Pay once</p>
                        <p class="text-xs text-[#9a9384] mt-1 leading-relaxed">
                            ₹2,999, charged a single time. No subscription, no autopay mandate and no renewals.
                        </p>
                    </div>

                    <div class="lc-substep rounded-xl p-4" style="--stage-accent:#c9a84c;">
                        <p class="text-sm font-semibold text-[#f5f0e1]">Lifetime access</p>
                        <p class="text-xs text-[#9a9384] mt-1 leading-relaxed">
                            Your premium access doesn't expire, so there are no renewal dates to track and no future debits.
                        </p>
                    </div>

                    <div class="lc-substep rounded-xl p-4" style="--stage-accent:#c9a84c;">
                        <p class="text-sm font-semibold text-[#f5f0e1]">Linked to your number</p>
                        <p class="text-xs text-[#9a9384] mt-1 leading-relaxed">
                            Access is tied to the mobile number you signed in with. Use the same number in the Lawcription app.
                        </p>
                    </div>

                </div>
            </div>

            <div>
                <p class="lc-mini-badge text-[10px] uppercase mb-3" style="--stage-accent:#6fa882;">When your payment unlocks access</p>
                <div class="lc-substep rounded-xl p-4" style="--stage-accent:#6fa882;">
                    <div class="flex items-center gap-2">
                        <span class="lc-tag lc-tag-success inline-block rounded-full px-2.5 py-1 font-bold uppercase">Instant</span>
                        <p class="text-sm font-semibold text-[#f5f0e1]">UPI, Cards, Netbanking &amp; Wallets</p>
                    </div>
                    <p class="text-xs text-[#9a9384] mt-2 leading-relaxed">
                        Access unlocks as soon as Razorpay confirms your payment, usually within seconds. If the app
                        still shows a module as locked, tap <span class="text-[#c9b98a]">"I already have access · Refresh"</span>.
                    </p>
                </div>
            </div>

            {{-- Refund note --}}
            <div class="lc-note-strip rounded-xl px-4 py-3 flex items-start gap-3">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#c9a84c]/10 text-base shrink-0">↩️</div>
                <p class="text-xs text-[#c9b98a] leading-relaxed">
                    <span class="font-semibold">Payment failed but amount deducted?</span>
                    If a transaction fails after your account was debited, the amount is automatically reversed
                    and refunded to your original payment source within <span class="font-semibold">7–14 working days</span>
                    — no action needed on your part.
                </p>
            </div>

        </div>

        {{-- Footer CTA --}}
        <div class="px-6 sm:px-10 pb-8 pt-2">
            <button type="button" onclick="handleViewPlansClick()" class="lc-cta-btn w-full py-3.5 rounded-xl text-sm font-bold tracking-wide uppercase">
                View Plans
            </button>
        </div>

    </div>
</div>


{{-- ===== Fullscreen Lightbox (click any screenshot to view full size) ===== --}}
<div id="lcLightbox" class="lc-lightbox" tabindex="-1"
     onclick="this.classList.remove('is-open');document.body.style.overflow='';"
     onkeydown="if(event.key==='Escape'){this.classList.remove('is-open');document.body.style.overflow='';}">
    <button type="button" class="lc-lightbox-close"
            onclick="event.stopPropagation();document.getElementById('lcLightbox').classList.remove('is-open');document.body.style.overflow='';"
            aria-label="Close preview">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
    <img id="lcLightboxImg" src="" alt="" class="lc-lightbox-img" onclick="event.stopPropagation()">
    <p id="lcLightboxCaption" class="lc-lightbox-caption"></p>
</div>

