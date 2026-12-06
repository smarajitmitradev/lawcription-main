@extends('frontend.layout.master')

@section('title', 'Lawcription')

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400;1,600&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="{{ asset('frontend/css/subscription.css') }}">

@section('content')

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire('Success! 🎉', "{{ session('success') }}", 'success')
            .then(function() { location.reload(); });
    });
</script>
@endif

@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire('Payment Error', "{{ session('error') }}", 'error');
    });
</script>
@endif

<div class="subscription-html">

  {{-- ══════════════════════════════════════════
     HERO
  ══════════════════════════════════════════ --}}
  <section style="position:relative; padding: 100px 24px 90px; text-align:center; overflow:hidden;">
    <div class="mesh-bg">
      <div class="orb" style="width:700px;height:700px;background:radial-gradient(var(--green),transparent);top:-250px;left:50%;transform:translateX(-50%);opacity:0.18;"></div>
      <div class="orb" style="width:450px;height:450px;background:radial-gradient(var(--gold),transparent);bottom:-80px;right:-120px;opacity:0.12;"></div>
      <div class="orb" style="width:350px;height:350px;background:radial-gradient(#5a3a0a,transparent);bottom:-60px;left:-60px;opacity:0.25;"></div>
      <div class="grid-overlay"></div>
    </div>

    <div style="position:relative; z-index:2; max-width:800px; margin:0 auto;">

      <div class="reveal d1" style="margin-bottom:22px;">
        <span class="tag" style="background:rgba(61,107,79,0.15);color:var(--greenlit);border:1px solid rgba(61,107,79,0.3);">
          <span style="width:6px;height:6px;border-radius:50%;background:var(--greenlit);animation:pulse 1.5s ease-in-out infinite;display:inline-block;"></span>
          Legal Intelligence for Medical Professionals
        </span>
      </div>

      <h1 class="serif reveal d2" style="font-size:clamp(2.6rem,7vw,5.2rem);font-weight:700;line-height:1.08;letter-spacing:-1.5px;margin-bottom:26px;">
        The Law, Decoded<br />
        <span class="shimmer-text light-serif" style="font-style:italic;font-size:1.08em;font-weight:300;">for Every Doctor.</span>
      </h1>

      <p class="reveal d3" style="font-size:1.05rem;color:var(--muted2);line-height:1.85;max-width:520px;margin:0 auto 44px;font-family:'Cormorant Garamond',serif;font-size:1.2rem;">
        Curated legal commentary, landmark judgements, and regulatory insight — written specifically for physicians navigating India's evolving medico-legal landscape.
      </p>

      <div class="reveal d4" style="display:flex;justify-content:center;gap:44px;flex-wrap:wrap;margin-bottom:64px;">
        <div style="text-align:center;">
          <div class="serif shimmer-text" style="font-size:clamp(1.8rem,4vw,3rem);font-weight:700;line-height:1;">12K+</div>
          <div style="font-size:11px;color:var(--muted);margin-top:5px;letter-spacing:2px;text-transform:uppercase;">Physicians</div>
        </div>
        <div style="width:1px;background:var(--border2);"></div>
        <div style="text-align:center;">
          <div class="serif shimmer-text" style="font-size:clamp(1.8rem,4vw,3rem);font-weight:700;line-height:1;">800+</div>
          <div style="font-size:11px;color:var(--muted);margin-top:5px;letter-spacing:2px;text-transform:uppercase;">Articles</div>
        </div>
        <div style="width:1px;background:var(--border2);"></div>
        <div style="text-align:center;">
          <div class="serif shimmer-text" style="font-size:clamp(1.8rem,4vw,3rem);font-weight:700;line-height:1;">4.9★</div>
          <div style="font-size:11px;color:var(--muted);margin-top:5px;letter-spacing:2px;text-transform:uppercase;">Avg Rating</div>
        </div>
      </div>

      <div class="reveal d5" style="position:relative;height:330px;max-width:720px;margin:0 auto;">
        <div style="position:absolute;left:50%;top:0;transform:translateX(-50%);width:480px;border-radius:20px;overflow:hidden;border:1px solid rgba(201,168,76,0.22);box-shadow:0 40px 100px rgba(0,0,0,0.6);">
          <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?w=900&q=80" alt="Legal books" style="width:100%;height:220px;object-fit:cover;display:block;filter:brightness(0.7) sepia(0.3);" />
          <div class="innovation-panel" style="">
            <div>
              <div style="font-size:11px;color:var(--muted);margin-bottom:4px;letter-spacing:1px;text-transform:uppercase;">Latest Article</div>
              <div style="font-size:13px;font-weight:600;color:var(--cream);">Consumer Protection Act &amp; Medical Negligence</div>
            </div>
            <div class="new_btn" style="">New</div>
          </div>
        </div>
        <div class="float-card" style="position:absolute;left:-10px;top:40px;background:var(--surface2);border:1px solid var(--border2);border-radius:16px;padding:14px 18px;min-width:160px;box-shadow:0 20px 50px rgba(0,0,0,0.6);">
          <div style="font-size:11px;color:var(--muted);margin-bottom:6px;letter-spacing:1px;">This week</div>
          <div class="serif" style="font-size:1.4rem;font-weight:700;color:var(--gold);">6 Cases</div>
          <div style="font-size:11px;color:var(--greenlit);margin-top:2px;">↑ New judgements</div>
        </div>
        <div class="float-card2" style="position:absolute;right:-10px;top:55px;background:var(--surface2);border:1px solid var(--border2);border-radius:16px;padding:14px 18px;min-width:155px;box-shadow:0 20px 50px rgba(0,0,0,0.6);">
          <div style="font-size:11px;color:var(--muted);margin-bottom:8px;letter-spacing:1px;">Reader satisfaction</div>
          <div style="display:flex;gap:2px;"><span style="color:var(--gold);font-size:15px;">★★★★★</span></div>
          <div style="font-size:11px;color:var(--muted);margin-top:4px;">4,280 reviews</div>
        </div>
      </div>
    </div>
  </section>

  {{-- ══════════════════════════════════════════
     TRUST MARQUEE
  ══════════════════════════════════════════ --}}
  <div style="overflow:hidden;padding:28px 0;border-top:1px solid var(--border);border-bottom:1px solid var(--border);background:rgba(255,255,255,0.012);position:relative;z-index:2;">
    <div style="font-size:10px;text-align:center;color:#fff;letter-spacing:4px;text-transform:uppercase;margin-bottom:16px;">Trusted by doctors from</div>
    <div style="overflow:hidden;">
      <div class="marquee-track" style="gap:56px;align-items:center;padding:0 28px;">
        <span class="serif" style="font-size:1rem;font-weight:600;color:#fff;letter-spacing:2px;white-space:nowrap;">AIIMS</span>
        <span style="color:rgba(201,168,76,0.15);">◆</span>
        <span class="serif" style="font-size:1rem;font-weight:600;color:#fff;letter-spacing:2px;white-space:nowrap;">FORTIS</span>
        <span style="color:rgba(201,168,76,0.15);">◆</span>
        <span class="serif" style="font-size:1rem;font-weight:600;color:#fff;letter-spacing:2px;white-space:nowrap;">APOLLO</span>
        <span style="color:rgba(201,168,76,0.15);">◆</span>
        <span class="serif" style="font-size:1rem;font-weight:600;color:#fff;letter-spacing:2px;white-space:nowrap;">NIMHANS</span>
        <span style="color:rgba(201,168,76,0.15);">◆</span>
        <span class="serif" style="font-size:1rem;font-weight:600;color:#fff;letter-spacing:2px;white-space:nowrap;">PGI CHANDIGARH</span>
        <span style="color:rgba(201,168,76,0.15);">◆</span>
        <span class="serif" style="font-size:1rem;font-weight:600;color:#fff;letter-spacing:2px;white-space:nowrap;">MANIPAL</span>
        <span style="color:rgba(201,168,76,0.15);">◆</span>
        <span class="serif" style="font-size:1rem;font-weight:600;color:#fff;letter-spacing:2px;white-space:nowrap;">TATA MEMORIAL</span>
        <span style="color:rgba(201,168,76,0.15);">◆</span>
        <span class="serif" style="font-size:1rem;font-weight:600;color:#fff;letter-spacing:2px;white-space:nowrap;">AIIMS</span>
        <span style="color:rgba(201,168,76,0.15);">◆</span>
        <span class="serif" style="font-size:1rem;font-weight:600;color:rgba(242,234,216,0.2);letter-spacing:2px;white-space:nowrap;">FORTIS</span>
        <span style="color:rgba(201,168,76,0.15);">◆</span>
        <span class="serif" style="font-size:1rem;font-weight:600;color:#fff;letter-spacing:2px;white-space:nowrap;">APOLLO</span>
        <span style="color:rgba(201,168,76,0.15);">◆</span>
        <span class="serif" style="font-size:1rem;font-weight:600;color:#fff;letter-spacing:2px;white-space:nowrap;">NIMHANS</span>
        <span style="color:rgba(201,168,76,0.15);">◆</span>
        <span class="serif" style="font-size:1rem;font-weight:600;color:#fff;letter-spacing:2px;white-space:nowrap;">PGI CHANDIGARH</span>
        <span style="color:rgba(201,168,76,0.15);">◆</span>
        <span class="serif" style="font-size:1rem;font-weight:600;color:#fff;letter-spacing:2px;white-space:nowrap;">MANIPAL</span>
        <span style="color:rgba(201,168,76,0.15);">◆</span>
        <span class="serif" style="font-size:1rem;font-weight:600;color:#fff;letter-spacing:2px;white-space:nowrap;">TATA MEMORIAL</span>
      </div>
    </div>
  </div>

  {{-- ══════════════════════════════════════════
     FEATURES
  ══════════════════════════════════════════ --}}
  <section style="padding:100px 24px;max-width:1100px;margin:0 auto;position:relative;z-index:2;">
    <div style="text-align:center;margin-bottom:70px;">
      <span class="tag reveal d1" style="background:rgba(201,168,76,0.1);color:var(--gold);border:1px solid rgba(201,168,76,0.2);margin-bottom:16px;display:inline-flex;">What You Get</span>
      <h2 class="serif reveal d2" style="font-size:clamp(2rem,4vw,3rem);font-weight:700;letter-spacing:-1px;line-height:1.15;">
        The legal clarity<br /><span class="shimmer-text">every doctor deserves.</span>
      </h2>
    </div>

    <div class="legal-features" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:center;" class="reveal d3">
      <div style="display:flex;flex-direction:column;gap:20px;">
        <div style="display:flex;gap:18px;align-items:flex-start;padding:24px;background:var(--surface);border:1px solid var(--border);border-radius:20px;transition:border-color 0.3s;" onmouseover="this.style.borderColor='rgba(201,168,76,0.3)'" onmouseout="this.style.borderColor='var(--border)'">
          <div class="feat-icon" style="background:rgba(201,168,76,0.1);">⚖️</div>
          <div>
            <h3 class="serif" style="font-size:1rem;font-weight:700;margin-bottom:6px;color:var(--cream);">Landmark Judgement Digests</h3>
            <p style="font-size:14px;color:var(--muted);line-height:1.65;">Supreme Court and High Court rulings affecting doctors, simplified into plain-language summaries with clinical relevance.</p>
          </div>
        </div>
        <div style="display:flex;gap:18px;align-items:flex-start;padding:24px;background:var(--surface);border:1px solid var(--border);border-radius:20px;transition:border-color 0.3s;" onmouseover="this.style.borderColor='rgba(61,107,79,0.4)'" onmouseout="this.style.borderColor='var(--border)'">
          <div class="feat-icon" style="background:rgba(61,107,79,0.12);">📋</div>
          <div>
            <h3 class="serif" style="font-size:1rem;font-weight:700;margin-bottom:6px;color:var(--cream);">Regulatory Compliance Updates</h3>
            <p style="font-size:14px;color:var(--muted);line-height:1.65;">NMC guidelines, MCI amendments, PCPNDT compliance, and drug licensing — tracked and explained as they change.</p>
          </div>
        </div>
        <div style="display:flex;gap:18px;align-items:flex-start;padding:24px;background:var(--surface);border:1px solid var(--border);border-radius:20px;transition:border-color 0.3s;" onmouseover="this.style.borderColor='rgba(201,168,76,0.3)'" onmouseout="this.style.borderColor='var(--border)'">
          <div class="feat-icon" style="background:rgba(201,168,76,0.08);">🛡️</div>
          <div>
            <h3 class="serif" style="font-size:1rem;font-weight:700;margin-bottom:6px;color:var(--cream);">Consent &amp; Negligence Guides</h3>
            <p style="font-size:14px;color:var(--muted);line-height:1.65;">Practical templates and expert commentary on informed consent, duty of care, and defending against negligence claims.</p>
          </div>
        </div>
      </div>

      <div style="position:relative;border-radius:24px;overflow:hidden;border:1px solid rgba(201,168,76,0.18);box-shadow:0 40px 100px rgba(0,0,0,0.5);">
        <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=800&q=80" alt="Legal documents" style="width:100%;height:390px;object-fit:cover;display:block;filter:brightness(0.65) sepia(0.25);" />
        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(10,9,8,0.85),transparent 50%);"></div>
        <div style="position:absolute;bottom:20px;left:20px;right:20px;">
          <div style="font-size:11px;color:var(--gold);font-weight:600;letter-spacing:2px;margin-bottom:6px;text-transform:uppercase;">Expert Analysis</div>
          <div class="serif" style="font-size:1.05rem;font-weight:600;color:var(--cream);">Written by medico-legal consultants</div>
        </div>
      </div>
    </div>

    <div class="weekly-part" style="" class="reveal d4">
      <div style="margin:12px 0px; padding:28px;background:var(--surface);border:1px solid var(--border);border-radius:20px;position:relative;overflow:hidden;">
        <div style="position:absolute;top:-40px;right:-40px;width:120px;height:120px;border-radius:50%;background:radial-gradient(var(--gold),transparent);opacity:0.1;"></div>
        <div style="font-size:2rem;margin-bottom:14px;">📋</div>
        <h3 class="serif" style="font-weight:700;font-size:0.95rem;margin-bottom:8px;color:var(--cream);">Curated Medico-Legal Insights</h3>
        <p style="font-size:13px;color:var(--muted);line-height:1.65;">Timely updates on key medical-legal developments and direct highlights of newly released documents added to the subscriber portal.</p>
      </div>
      <div style="padding:28px;background:var(--surface);border:1px solid var(--border);border-radius:20px;position:relative;overflow:hidden;">
        <div style="position:absolute;top:-40px;right:-40px;width:120px;height:120px;border-radius:50%;background:radial-gradient(var(--green),transparent);opacity:0.14;"></div>
        <div style="font-size:2rem;margin-bottom:14px;">📜</div>
        <h3 class="serif" style="font-weight:700;font-size:0.95rem;margin-bottom:8px;color:var(--cream);">Ready-to-Use Medical Templates</h3>
        <p style="font-size:13px;color:var(--muted);line-height:1.65;">Download NMC-compliant prescription formats, medical certificates, consent forms etc — pre-formatted and ready to customize for your practice.</p>
      </div>
      <div style="padding:28px;background:var(--surface);border:1px solid var(--border);border-radius:20px;position:relative;overflow:hidden;">
        <div style="position:absolute;top:-40px;right:-40px;width:120px;height:120px;border-radius:50%;background:radial-gradient(var(--gold2),transparent);opacity:0.09;"></div>
        <div style="font-size:2rem;margin-bottom:14px;">🔍</div>
        <h3 class="serif" style="font-weight:700;font-size:0.95rem;margin-bottom:8px;color:var(--cream);">Case Search Archive</h3>
        <p style="font-size:13px;color:var(--muted);line-height:1.65;">Full-text search across 800+ articles, judgements, and regulatory notices by specialty or keyword.</p>
      </div>
    </div>
  </section>

  {{-- ══════════════════════════════════════════
     PRICING
  ══════════════════════════════════════════ --}}
  <section id="pricing" style="padding:80px 24px 100px;position:relative;overflow:hidden;z-index:2;">

    <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:800px;height:800px;border-radius:50%;background:radial-gradient(ellipse, rgba(61,107,79,0.07), transparent 70%);pointer-events:none;"></div>

    <div style="max-width:1080px;margin:0 auto;">

      <div style="text-align:center;margin-bottom:20px;" class="reveal d1">
        <span class="tag" style="background:rgba(201,168,76,0.1);color:var(--gold);border:1px solid rgba(201,168,76,0.2);margin-bottom:16px;display:inline-flex;">Lifetime Access</span>
        <h2 class="serif reveal d2" style="font-size:clamp(2rem,4vw,3rem);font-weight:700;letter-spacing:-1px;line-height:1.15;margin-bottom:14px;">
          Pay once,<br /><span class="shimmer-text">read for life.</span>
        </h2>
        <p style="color:var(--muted);font-family:'Cormorant Garamond',serif;font-size:1.1rem;max-width:400px;margin:0 auto 32px;">One payment of ₹2,999. No renewals, no auto-debit.</p>
      </div>

      {{-- ══ WHAT YOU GET — opens payment info modal ══ --}}
      <div style="display:flex;justify-content:center;margin:36px 0;">
        <button
        id="whatYouGetInlineBtn"
        type="button"
        onclick="window.__openSubscribeModal && window.__openSubscribeModal(event)"
        style="display:flex;align-items:center;gap:8px;padding:10px 24px;border-radius:999px;
           background:rgba(201,168,76,0.1);border:1.5px solid rgba(201,168,76,0.35);
           color:var(--gold);font-family:'DM Sans',sans-serif;font-size:12px;font-weight:700;
           letter-spacing:2px;text-transform:uppercase;cursor:pointer;
           animation:wygPulse 2s ease-in-out infinite;"
        >
          ✦ How Payment Process Works ? Read Carefully Before Payment ✦
        </button>
      </div>


      {{-- ── 3 PLAN CARDS ── --}}
      <div class="pricing-cards mx-auto my-10 w-full max-w-4xl" style="display:block !important;">
  <div class="rounded-[28px] bg-gradient-to-br from-[#c9a84c]/70 via-[#c9a84c]/10 to-[#6fa882]/50 p-px shadow-2xl shadow-black/50">
    <div class="grid overflow-hidden rounded-[27px] bg-[#14130f] md:grid-cols-2">

      <!-- Price and button -->
      <div class="flex flex-col justify-center bg-gradient-to-b from-[#c9a84c]/10 to-transparent p-8 text-center sm:p-10">
        <span class="mx-auto rounded-full border border-[#c9a84c]/30 bg-[#c9a84c]/10 px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.25em] text-[#d9bb62]">
          Lifetime
        </span>
        <h3 class="serif mt-5 text-2xl font-bold text-[#f3ead3]">Lifetime Access</h3>

        <div class="mt-5">
          <span class="serif text-6xl font-bold leading-none tracking-tight text-[#f3ead3]">₹2,999</span>
        </div>
        <p class="mt-3 text-sm text-[#a39d8f]">One-time payment · No renewals</p>

        <button id="lifetimeBtn" type="button"
          class="serif mt-8 w-full cursor-pointer rounded-2xl border border-[#c9a84c]/40 bg-gradient-to-r from-[#d9bb62] to-[#b8923a] px-6 py-4 text-sm font-bold uppercase tracking-wider text-[#171409] shadow-lg shadow-[#c9a84c]/20 transition duration-200 hover:-translate-y-0.5 hover:brightness-110 hover:shadow-xl hover:shadow-[#c9a84c]/30 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ead3] active:translate-y-0">
          Get Lifetime Access ✦
        </button>

        <p class="mt-4 text-xs text-[#8d877a]">Secure payment via Razorpay</p>
      </div>

      <!-- Features -->
      <div class="border-t border-white/10 p-8 sm:p-10 md:border-l md:border-t-0">
        <p class="mb-6 text-xs font-bold uppercase tracking-[0.2em] text-[#8fc7a2]">Everything included</p>
        <ul class="m-0 list-none space-y-4 p-0">
          <li class="flex items-center gap-3">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#6fa882]/15 text-[#8fc7a2]">
              <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 10.5l4 4 8-9"/></svg>
            </span>
            <span class="text-sm text-[#e8e2d4]">Unlimited article access</span>
          </li>
          <li class="flex items-center gap-3">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#6fa882]/15 text-[#8fc7a2]">
              <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 10.5l4 4 8-9"/></svg>
            </span>
            <span class="text-sm text-[#e8e2d4]">Daily legal updates</span>
          </li>
          <li class="flex items-center gap-3">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#6fa882]/15 text-[#8fc7a2]">
              <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 10.5l4 4 8-9"/></svg>
            </span>
            <span class="text-sm text-[#e8e2d4]">Ready-to-use tools</span>
          </li>
          <li class="flex items-center gap-3">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#6fa882]/15 text-[#8fc7a2]">
              <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 10.5l4 4 8-9"/></svg>
            </span>
            <span class="text-sm text-[#e8e2d4]">Unlimited case laws &amp; search</span>
          </li>
          <li class="flex items-center gap-3">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#6fa882]/15 text-[#8fc7a2]">
              <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 10.5l4 4 8-9"/></svg>
            </span>
            <span class="text-sm text-[#e8e2d4]">Articles, videos &amp; PDFs</span>
          </li>
          <li class="flex items-center gap-3">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#6fa882]/15 text-[#8fc7a2]">
              <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 10.5l4 4 8-9"/></svg>
            </span>
            <span class="text-sm text-[#e8e2d4]">Everyday Law</span>
          </li>
          <li class="flex items-center gap-3">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#6fa882]/15 text-[#8fc7a2]">
              <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 10.5l4 4 8-9"/></svg>
            </span>
            <span class="text-sm text-[#e8e2d4]">Telemedicine Knowledge</span>
          </li>
          <li class="flex items-center gap-3">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#6fa882]/15 text-[#8fc7a2]">
              <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 10.5l4 4 8-9"/></svg>
            </span>
            <span class="text-sm text-[#e8e2d4]">Priority support</span>
          </li>
        </ul>
      </div>

    </div>
  </div>
</div>


      {{-- Guarantee banner --}}
      <div class="reveal d5" style="margin-top:32px;padding:20px 30px;background:linear-gradient(135deg,rgba(61,107,79,0.08),rgba(201,168,76,0.05));border:1px solid rgba(201,168,76,0.15);border-radius:16px;display:flex;justify-content:center;align-items:center;gap:16px;flex-wrap:wrap;text-align:center;">
        <span style="font-size:1.2rem;">⚖️</span>
        <span style="font-family:'Cormorant Garamond',serif;font-size:1rem;color:var(--muted);">
          <span style="color:var(--cream);font-weight:600;">Join Risk-Free — Access Starts Instantly</span> · One-time payment · Secure payment · No hidden fees
        </span>
        <div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:center;">
          <span style="background:rgba(255,255,255,0.04);border:1px solid var(--border);border-radius:8px;padding:4px 10px;font-size:11px;color:var(--muted);">💳 Visa</span>
          <span style="background:rgba(255,255,255,0.04);border:1px solid var(--border);border-radius:8px;padding:4px 10px;font-size:11px;color:var(--muted);">💳 Mastercard</span>
          <span style="background:rgba(255,255,255,0.04);border:1px solid var(--border);border-radius:8px;padding:4px 10px;font-size:11px;color:var(--muted);">🏦 UPI/Razorpay</span>
        </div>
      </div>

    </div>
  </section>

  {{-- ══════════════════════════════════════════
     TOPIC BENTO
  ══════════════════════════════════════════ --}}
  <section style="padding:80px 24px;max-width:1100px;margin:0 auto;position:relative;z-index:2;">
    <div style="text-align:center;margin-bottom:60px;" class="reveal d1">
      <span class="tag" style="background:rgba(111,168,130,0.08);color:var(--greenlit);border:1px solid rgba(111,168,130,0.15);margin-bottom:16px;display:inline-flex;">Coverage Areas</span>
      <h2 class="serif" style="font-size:clamp(1.8rem,4vw,2.8rem);font-weight:700;letter-spacing:-1px;">Built for every specialty.</h2>
    </div>
    <div class="built-for" style="" class="reveal d2">
      <div style="border-radius:24px;overflow:hidden;border:1px solid var(--border);position:relative;grid-row:span 2;">
        <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=700&q=80" alt="Surgery" style="width:100%;height:100%;object-fit:cover;display:block;min-height:400px;filter:brightness(0.55) sepia(0.3);" />
        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(10,9,8,0.95) 30%,rgba(10,9,8,0.15));"></div>
        <div style="position:absolute;bottom:0;left:0;right:0;padding:32px;">
          <span class="tag" style="background:rgba(201,168,76,0.15);color:var(--gold);font-size:10px;margin-bottom:12px;">ALL SPECIALISTS</span>
          <h3 class="serif" style="font-size:1.4rem;font-weight:700;margin-bottom:10px;color:var(--cream);">Operative risk, consent &amp; liability.</h3>
          <p style="font-size:14px;color:rgba(237,232,222,0.65);line-height:1.6;">Deep-dives into surgical negligence cases, post-operative complications, and theatre consent documentation standards.</p>
        </div>
      </div>
      <div style="border-radius:24px;overflow:hidden;border:1px solid var(--border);position:relative;">
        <img src="{{ asset('frontend/images/menu/5.png') }}" alt="GP" style="width:100%;height:200px;object-fit:cover;display:block;filter:brightness(0.55) sepia(0.25);" />
        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(10,9,8,0.95) 30%,transparent);"></div>
        <div style="position:absolute;bottom:0;left:0;right:0;padding:22px;">
          <span class="tag" style="background:rgba(111,168,130,0.1);color:var(--greenlit);font-size:10px;margin-bottom:8px;">GP &amp; PRIMARY CARE</span>
          <h3 class="serif" style="font-size:1.1rem;font-weight:700;color:var(--cream);">Referral duties &amp; prescription law.</h3>
        </div>
      </div>
      <div style="border-radius:24px;overflow:hidden;border:1px solid var(--border);position:relative;">
        <img src="{{ asset('frontend/images/menu/14.png') }}" alt="Hospital" style="width:100%;height:200px;object-fit:cover;display:block;filter:brightness(0.55) sepia(0.25);" />
        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(10,9,8,0.95) 30%,transparent);"></div>
        <div style="position:absolute;bottom:0;left:0;right:0;padding:22px;">
          <span class="tag" style="background:rgba(201,168,76,0.1);color:var(--gold2);font-size:10px;margin-bottom:8px;">HOSPITAL ADMINISTRATORS</span>
          <h3 class="serif" style="font-size:1.1rem;font-weight:700;color:var(--cream);">Legal Risk Management.</h3>
        </div>
      </div>
    </div>
  </section>

  {{-- ══════════════════════════════════════════
     TESTIMONIALS
  ══════════════════════════════════════════ --}}
  <section style="padding:80px 24px;max-width:1100px;margin:0 auto;position:relative;z-index:2;">
    <div style="text-align:center;margin-bottom:60px;" class="reveal d1">
      <span class="tag" style="background:rgba(201,168,76,0.08);color:var(--gold2);border:1px solid rgba(201,168,76,0.15);margin-bottom:16px;display:inline-flex;">Legal Insights</span>
      <h2 class="serif" style="font-size:clamp(1.8rem,4vw,2.8rem);font-weight:700;letter-spacing:-1px;">Trusted by 12,000+ physicians.</h2>
    </div>
    <div class="trusted-place reveal d2">

      <div class="testi-card" style="border-radius:20px;padding:28px;">
        {{-- Icon: Scales of Justice --}}
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;">
          <div style="width:36px;height:36px;border-radius:10px;background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.25);display:flex;align-items:center;justify-content:center;font-size:18px;">⚖️</div>
          <div style="height:1px;flex:1;background:linear-gradient(to right,rgba(201,168,76,0.3),transparent);"></div>
          <span style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--gold);font-family:'DM Sans',sans-serif;">Landmark Ruling</span>
        </div>
        <p class="light-serif" style="font-size:1.05rem;color:rgba(237,232,222,0.75);line-height:1.7;margin-bottom:20px;font-style:italic;">"A simple lack of care, an error of judgment or an accident is not proof of medical negligence."</p>
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:40px;height:40px;border-radius:50%;background:rgba(201,168,76,0.08);border:2px solid rgba(201,168,76,0.3);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#c9a84c" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="2,10 12,3 22,10"/>
              <rect x="3" y="10" width="18" height="11"/>
              <line x1="7" y1="10" x2="7" y2="21"/>
              <line x1="12" y1="10" x2="12" y2="21"/>
              <line x1="17" y1="10" x2="17" y2="21"/>
              <line x1="1" y1="21" x2="23" y2="21"/>
            </svg>
          </div>
          <div>
            <div style="font-size:13px;font-weight:600;color:var(--cream);">Supreme Court of India</div>
            <div style="font-size:11px;color:var(--muted);">Bombay Hospital &amp; Medical Research Centre v. Asha Jaiswal &amp; Ors. | Civil Appeal Nos. 1658 &amp; 2322 of 2010 | 30 Nov 2021</div>
          </div>
        </div>
      </div>
      
      

      <div class="testi-card" style="border-radius:20px;padding:28px;border-color:rgba(201,168,76,0.18);">
        {{-- Icon: Gavel --}}
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;">
          <div style="width:36px;height:36px;border-radius:10px;background:rgba(61,107,79,0.12);border:1px solid rgba(61,107,79,0.3);display:flex;align-items:center;justify-content:center;font-size:18px;">🔨</div>
          <div style="height:1px;flex:1;background:linear-gradient(to right,rgba(61,107,79,0.4),transparent);"></div>
          <span style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--greenlit);font-family:'DM Sans',sans-serif;">Judicial Precedent</span>
        </div>
        <p class="light-serif" style="font-size:1.05rem;color:rgba(237,232,222,0.75);line-height:1.7;margin-bottom:20px;font-style:italic;">"The medical professionals are entitled to get protection so long as they perform their duties with reasonable skill and competence and in the interest of the patients."</p>
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:40px;height:40px;border-radius:50%;background:rgba(61,107,79,0.08);border:2px solid rgba(61,107,79,0.3);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6fa882" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="2,10 12,3 22,10"/>
              <rect x="3" y="10" width="18" height="11"/>
              <line x1="7" y1="10" x2="7" y2="21"/>
              <line x1="12" y1="10" x2="12" y2="21"/>
              <line x1="17" y1="10" x2="17" y2="21"/>
              <line x1="1" y1="21" x2="23" y2="21"/>
            </svg>
          </div>
          <div>
            <div style="font-size:13px;font-weight:600;color:var(--cream);">Supreme Court of India</div>
            <div style="font-size:11px;color:var(--muted);">Kusum Sharma and Others v. Batra Hospital and Medical Research Centre</div>
          </div>
        </div>
      </div>

      <div class="testi-card" style="border-radius:20px;padding:28px;">
        {{-- Icon: Shield --}}
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;">
          <div style="width:36px;height:36px;border-radius:10px;background:rgba(111,168,130,0.1);border:1px solid rgba(111,168,130,0.25);display:flex;align-items:center;justify-content:center;font-size:18px;">⚡</div>
          <div style="height:1px;flex:1;background:linear-gradient(to right,rgba(111,168,130,0.3),transparent);"></div>
          <span style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--greenlit);font-family:'DM Sans',sans-serif;">Constitutional Order</span>
        </div>
        <p class="light-serif" style="font-size:1.05rem;color:rgba(237,232,222,0.75);line-height:1.7;margin-bottom:20px;font-style:italic;">"The safety and well-being of medical professionals at their workplaces is an issue of high national priority."</p>
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:40px;height:40px;border-radius:50%;background:rgba(111,168,130,0.08);border:2px solid rgba(111,168,130,0.3);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6fa882" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="2,10 12,3 22,10"/>
              <rect x="3" y="10" width="18" height="11"/>
              <line x1="7" y1="10" x2="7" y2="21"/>
              <line x1="12" y1="10" x2="12" y2="21"/>
              <line x1="17" y1="10" x2="17" y2="21"/>
              <line x1="1" y1="21" x2="23" y2="21"/>
            </svg>
          </div>
          <div>
            <div style="font-size:13px;font-weight:600;color:var(--cream);">Supreme Court of India</div>
            <div style="font-size:11px;color:var(--muted);">Suo Motu W.P. (Crl.) No. 2 of 2024 | Order dated 20 August 2024</div>
          </div>
        </div>
      </div>

    </div>
</section>

  {{-- ══════════════════════════════════════════
     FAQ
  ══════════════════════════════════════════ --}}
  <section style="padding:80px 24px;max-width:720px;margin:0 auto;position:relative;z-index:2;">
    <div style="text-align:center;margin-bottom:50px;" class="reveal d1">
      <h2 class="serif" style="font-size:clamp(1.8rem,4vw,2.5rem);font-weight:700;letter-spacing:-1px;color:var(--cream);">Frequently Asked</h2>
    </div>
    <div style="display:flex;flex-direction:column;gap:12px;" class="reveal d2">
      <details style="background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;cursor:pointer;">
        <summary style="padding:20px 24px;font-weight:600;font-size:15px;list-style:none;display:flex;justify-content:space-between;align-items:center;color:var(--cream);">Will I be charged again? <span style="color:var(--gold);font-size:20px;line-height:1;">+</span></summary>
        <div style="padding:0 24px 20px;font-family:'Cormorant Garamond',serif;font-size:1rem;color:var(--muted);line-height:1.7;">No. You pay ₹2,999 once and nothing renews automatically. Access lasts for as long as Lawcription operates. Payments are non-refundable, so please explore the platform before buying.</div>
      </details>
      <details style="background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;cursor:pointer;">
        <summary style="padding:20px 24px;font-weight:600;font-size:15px;list-style:none;display:flex;justify-content:space-between;align-items:center;color:var(--cream);">Is this legal advice? <span style="color:var(--gold);font-size:20px;line-height:1;">+</span></summary>
        <div style="padding:0 24px 20px;font-family:'Cormorant Garamond',serif;font-size:1rem;color:var(--muted);line-height:1.7;">Lawcription publishes legal commentary and educational analysis for informational purposes. It does not constitute formal legal advice, and subscription does not create an attorney-client relationship.</div>
      </details>
      <details style="background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;cursor:pointer;">
        <summary style="padding:20px 24px;font-weight:600;font-size:15px;list-style:none;display:flex;justify-content:space-between;align-items:center;color:var(--cream);">Is there anything to upgrade later? <span style="color:var(--gold);font-size:20px;line-height:1;">+</span></summary>
        <div style="padding:0 24px 20px;font-family:'Cormorant Garamond',serif;font-size:1rem;color:var(--muted);line-height:1.7;">No. There is only one plan, and it includes full access.</div>
      </details>
      <details style="background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;cursor:pointer;">
        <summary style="padding:20px 24px;font-weight:600;font-size:15px;list-style:none;display:flex;justify-content:space-between;align-items:center;color:var(--cream);">Are articles updated regularly? <span style="color:var(--gold);font-size:20px;line-height:1;">+</span></summary>
        <div style="padding:0 24px 20px;font-family:'Cormorant Garamond',serif;font-size:1rem;color:var(--muted);line-height:1.7;">Yes — new articles are published regularly. Breaking judgements and regulatory changes receive early coverage.</div>
      </details>
      <details style="background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;cursor:pointer;">
        <summary style="padding:20px 24px;font-weight:600;font-size:15px;list-style:none;display:flex;justify-content:space-between;align-items:center;color:var(--cream);">Do you offer institutional or hospital licences? <span style="color:var(--gold);font-size:20px;line-height:1;">+</span></summary>
        <div style="padding:0 24px 20px;font-family:'Cormorant Garamond',serif;font-size:1rem;color:var(--muted);line-height:1.7;">Not at the moment — Lawcription currently offers individual access only.
          However, we're actively exploring institutional and group licensing options for the future.
          If you're interested in a hospital-wide or team deployment, feel free to reach out to us — we'd love to hear your requirements
          and keep you updated as these options become available.</div>
      </details>
    </div>
  </section>

  {{-- ══════════════════════════════════════════
     FINAL CTA
  ══════════════════════════════════════════ --}}
  <section style="padding:80px 24px 100px;position:relative;overflow:hidden;z-index:2;text-align:center;">
    <div class="mesh-bg">
      <div class="orb" style="width:550px;height:550px;background:radial-gradient(var(--green),transparent);top:50%;left:50%;transform:translate(-50%,-50%);opacity:0.16;"></div>
    </div>
    <div style="position:relative;z-index:2;max-width:600px;margin:0 auto;">
      <div class="reveal d1" style="font-size:2.5rem;margin-bottom:16px;">⚖️</div>
      <h2 class="serif reveal d2" style="font-size:clamp(2rem,5vw,3.5rem);font-weight:700;letter-spacing:-1.5px;line-height:1.1;margin-bottom:20px;color:var(--cream);">
        Know your rights.<br />
        <span class="shimmer-text light-serif" style="font-style:italic;">Protect your practice.</span>
      </h2>
      <p class="reveal d3" style="color:var(--muted);font-family:'Cormorant Garamond',serif;font-size:1.15rem;line-height:1.75;margin-bottom:36px;">Join 12,000+ doctors already reading Lawcription. Get instant access to trusted legal content built for medical professionals.</p>
      <div class="reveal d4" style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
        <!-- <div class="btn-glow" style="border-radius:14px;">
          <button style="padding:16px 36px;border-radius:14px;background:linear-gradient(135deg,var(--green),var(--greenlit));border:none;cursor:pointer;font-family:'Playfair Display',serif;font-size:14px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--cream);position:relative;z-index:1;">
            Start Free Trial
          </button>
        </div> -->
        <button class="btn-plain" style="padding:16px 36px;border-radius:14px;background:transparent;cursor:pointer;font-family:'Playfair Display',serif;font-size:14px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--text);">
          View Lifetime Access ↓
        </button>
      </div>
    </div>
  </section>

</div>

@endsection

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="{{ asset('frontend/js/subscription.js') }}?v=3"></script>

<script>
  const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
  const loginUrl = "{{ route('login') }}";
</script>

<script>
  function checkLoginAndPay() {
    if (!isLoggedIn) {
      Swal.fire({
        title: 'Unlock Premium Access ✨',
        text: 'Sign in to continue.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sign In',
        confirmButtonColor: '#2d6b4a'
      }).then(function(result) {
        if (result.isConfirmed) window.location.href = loginUrl;
      });
      return;
    }

    if ({{ $isActive ? 'true' : 'false' }}) {
      Swal.fire('You Already Have Lifetime Access', 'No further payment is needed.', 'info');
      return;
    }

    payNow();
  }

  $(document).ready(function() {
    $('#lifetimeBtn').css({ position: 'relative', 'z-index': '99999', 'pointer-events': 'auto' });

    $(document).on('click', '#lifetimeBtn', function(e) {
      e.preventDefault();
      checkLoginAndPay();
    });
  });

  var paymentInProgress = false;

  function payNow() {
    if (paymentInProgress) return;
    paymentInProgress = true;
    $('#lifetimeBtn').prop('disabled', true).css('opacity', '0.6');

    Swal.fire({
      title: 'Processing...',
      html: 'Please wait while we set up your payment.',
      allowOutsideClick: false,
      allowEscapeKey: false,
      showConfirmButton: false,
      didOpen: function() { Swal.showLoading(); }
    });

    $.ajax({
      url: '/create-order',
      type: 'POST',
      dataType: 'json',
      data: { _token: '{{ csrf_token() }}' },
      success: function(res) {
        Swal.close();

        if (!res.success || !res.order_id) {
          resetPaymentState();
          Swal.fire('Error', res.message || 'Could not create order. Try again.', 'error');
          return;
        }

        new Razorpay({
          key: res.key,
          order_id: res.order_id,
          amount: res.amount,
          currency: 'INR',
          name: 'Lawcription',
          description: 'Lifetime access (one-time payment)',
          callback_url: '{{ url("/payment/callback") }}',
          redirect: true,
          prefill: {
            name: @json(optional(Auth::user())->full_name ?? ''),
            email: @json(optional(Auth::user())->email ?? ''),
            contact: @json(optional(Auth::user())->mobile_number ?? '')
          },
          theme: { color: '#2d6b4a' },
          modal: { ondismiss: resetPaymentState }
        }).open();
      },
      error: function(xhr) {
        resetPaymentState();
        Swal.fire('Error', (xhr.responseJSON && xhr.responseJSON.message) || 'Could not reach server. Try again.', 'error');
      }
    });
  }

  function resetPaymentState() {
    paymentInProgress = false;
    $('#lifetimeBtn').prop('disabled', false).css('opacity', '1');
  }
</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {

      // ── Config ──────────────────────────────────────────────
      var TARGET_SELECTOR = '.pricing-cards'; // section to scroll to
      var DURATION_MS      = 2500;             // total scroll time — raise this to go slower, lower to go faster
      var START_DELAY_MS   = 400;              // wait a bit before starting, so the page settles first
      var OFFSET_PX        = 0;                // extra offset from top if you have a fixed navbar, e.g. 80

      // ── Easing (ease-in-out — starts slow, speeds up, ends slow) ──
      function easeInOutQuad(t) {
          return t < 0.5 ? 2 * t * t : -1 + (4 - 2 * t) * t;
      }

      function smoothScrollTo(targetY, duration) {
          var startY = window.pageYOffset;
          var distance = targetY - startY;
          var startTime = null;

          function step(currentTime) {
              if (startTime === null) startTime = currentTime;
              var elapsed = currentTime - startTime;
              var progress = Math.min(elapsed / duration, 1);
              var eased = easeInOutQuad(progress);

              window.scrollTo(0, startY + distance * eased);

              if (elapsed < duration) {
                  window.requestAnimationFrame(step);
              }
          }

          window.requestAnimationFrame(step);
      }

      var target = document.querySelector(TARGET_SELECTOR);
      if (!target) return; // section not on this page, do nothing

      setTimeout(function () {
          var targetY = target.getBoundingClientRect().top + window.pageYOffset - OFFSET_PX;
          smoothScrollTo(targetY, DURATION_MS);
      }, START_DELAY_MS);

  });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var btn    = document.getElementById('whatYouGetBtn');
    var root   = document.getElementById('subscriptionModalRoot');
    var loaded = false;
    if (!btn || !root) return;

    function bindCloseHandlers() {
        var overlay  = document.getElementById('subscriptionModalOverlay');
        var closeBtn = document.getElementById('subscriptionModalClose');

        function closeModal() {
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        }

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (overlay) {
            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) closeModal();
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && overlay && !overlay.classList.contains('hidden')) {
                closeModal();
            }
        });
    }

    function openModal() {
        var overlay = document.getElementById('subscriptionModalOverlay');
        if (loaded && overlay) {
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            return;
        }

        fetch("{{ route('subscription.how-it-works') }}", {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (res) { return res.text(); })
        .then(function (html) {
            root.innerHTML = html;
            loaded = true;
            document.body.style.overflow = 'hidden';
            bindCloseHandlers();
        })
        .catch(function (err) {
            console.error('Failed to load payment info modal:', err);
        });
    }

    btn.addEventListener('click', openModal);
});
</script>