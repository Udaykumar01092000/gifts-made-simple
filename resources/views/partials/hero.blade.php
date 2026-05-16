<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
      /* ── RESET ── */
      .hs *, .hs *::before, .hs *::after { box-sizing: border-box; margin: 0; padding: 0; }
      .hs a, .hs a:hover, .hs a:focus, .hs a:visited { text-decoration: none !important; outline: none; }
      .fc { font-family: 'Cormorant Garamond', serif; }
      .fd { font-family: 'DM Sans', sans-serif; }

      /* ── ROOT COLORS ── */
      :root {
        --pink:       #e97c9d;
        --pink-deep:  #c45a7a;
        --pink-light: #f9eef2;
        --pink-mist:  #fff5f8;
        --pink-line:  #f0d6df;
        --text-dark:  #1e1118;
        --text-mid:   #7a5f69;
        --text-soft:  #b09aa2;
        --white:      #ffffff;
        --bg:         #FFF8F6;
      }

      /* ── SECTION ── */
      .hs {
        background-color: var(--bg);
        position: relative;
        overflow: hidden;
      }

      /* grid lines */
      .hs::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image:
          repeating-linear-gradient(90deg, transparent 0px, transparent 79px, rgba(233,124,157,0.06) 80px),
          repeating-linear-gradient(0deg,  transparent 0px, transparent 79px, rgba(233,124,157,0.06) 80px);
        pointer-events: none;
        z-index: 0;
      }

      /* ── TOP ACCENT BAR ── */
      .hs-topbar {
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, transparent, var(--pink) 30%, var(--pink-deep) 70%, transparent);
        position: relative;
        z-index: 1;
      }

      /* ── AMBIENT ORBS ── */
      .hs-orb {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        filter: blur(90px);
        z-index: 0;
      }
      .hs-orb-1 {
        width: 560px; height: 560px;
        background: rgba(233,124,157,0.13);
        top: -120px; right: -100px;
        animation: orbFloat1 10s ease-in-out infinite;
      }
      .hs-orb-2 {
        width: 320px; height: 320px;
        background: rgba(233,124,157,0.09);
        bottom: -80px; left: -80px;
        animation: orbFloat2 13s ease-in-out infinite;
      }
      @keyframes orbFloat1 { 0%,100%{transform:translate(0,0)} 50%{transform:translate(-28px,20px)} }
      @keyframes orbFloat2 { 0%,100%{transform:translate(0,0)} 50%{transform:translate(20px,-20px)} }

      /* ── REVEAL ANIMATIONS ── */
      @keyframes fadeUp  { from{opacity:0;transform:translateY(28px)} to{opacity:1;transform:translateY(0)} }
      @keyframes fadeIn  { from{opacity:0;transform:scale(0.94)}      to{opacity:1;transform:scale(1)} }
      .r1{opacity:0;animation:fadeUp .7s cubic-bezier(.22,.68,0,1.2) .10s forwards}
      .r2{opacity:0;animation:fadeUp .7s cubic-bezier(.22,.68,0,1.2) .22s forwards}
      .r3{opacity:0;animation:fadeUp .7s cubic-bezier(.22,.68,0,1.2) .34s forwards}
      .r4{opacity:0;animation:fadeUp .7s cubic-bezier(.22,.68,0,1.2) .46s forwards}
      .r5{opacity:0;animation:fadeUp .7s cubic-bezier(.22,.68,0,1.2) .58s forwards}
      .r6{opacity:0;animation:fadeIn .9s cubic-bezier(.22,.68,0,1.2) .18s forwards}

      /* ── IMAGE FLOAT ── */
      @keyframes imgFloat { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-16px)} }
      .hs-idol { animation: imgFloat 6s ease-in-out infinite; }

      /* ── FRAME CORNERS ── */
      .hs-frame { position: relative; }
      .hs-corner {
        position: absolute;
        width: 48px; height: 48px;
        pointer-events: none;
        z-index: 3;
        transition: width .35s ease, height .35s ease;
      }
      .hs-frame:hover .hs-corner { width: 64px; height: 64px; }
      .c-tl { top:0;    left:0;  border-top:2px solid var(--pink); border-left:2px solid var(--pink); }
      .c-tr { top:0;    right:0; border-top:2px solid var(--pink); border-right:2px solid var(--pink); }
      .c-bl { bottom:0; left:0;  border-bottom:2px solid var(--pink); border-left:2px solid var(--pink); }
      .c-br { bottom:0; right:0; border-bottom:2px solid var(--pink); border-right:2px solid var(--pink); }

      /* ── BADGE PILL ── */
      .hs-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: 'DM Sans', sans-serif;
        font-size: 10px;
        font-weight: 500;
        letter-spacing: .28em;
        text-transform: uppercase;
        color: var(--pink);
      }
      .hs-pill-dot {
        width: 6px; height: 6px;
        border-radius: 50%;
        background: var(--pink);
        flex-shrink: 0;
      }

      .hs-tag {
        display: inline-flex;
        align-items: center;
        font-family: 'DM Sans', sans-serif;
        font-size: 10px;
        font-weight: 500;
        letter-spacing: .3em;
        text-transform: uppercase;
        color: var(--pink-deep);
        border: 1px solid var(--pink-line);
        background: var(--pink-mist);
        padding: 6px 18px;
      }

      /* ── CTA BUTTONS ── */
      .hs-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 500;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        padding: 15px 30px;
        border-radius: 50px;
        transition: all .4s cubic-bezier(.22,1,.36,1);
        cursor: pointer;
        white-space: nowrap;
      }
      .hs-btn svg {
        width: 16px; height: 16px;
        flex-shrink: 0;
        transition: transform .3s ease;
      }
      /* Primary */
      .hs-btn-primary {
        background: var(--pink);
        color: #fff !important;
        border: 1.5px solid transparent;
        box-shadow: 0 10px 28px rgba(233,124,157,.30);
      }
      .hs-btn-primary:hover {
        background: var(--pink-deep);
        transform: translateY(-2px);
        box-shadow: 0 16px 36px rgba(196,90,122,.35);
      }
      .hs-btn-primary:hover svg { transform: translateX(4px); }

      /* WhatsApp outline */
      .hs-btn-wa {
        background: var(--white);
        color: #2a2a2a !important;
        border: 1.5px solid var(--pink-line);
        box-shadow: 0 6px 18px rgba(34,25,28,.04);
      }
      .hs-btn-wa:hover {
        border-color: #25D366;
        color: #25D366 !important;
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(37,211,102,.12);
      }
      .hs-btn-wa:hover svg { transform: scale(1.1); }

      /* ── STATS ROW ── */
      .hs-stat-val {
        font-family: 'Cormorant Garamond', serif;
        font-size: 32px;
        font-weight: 500;
        color: var(--text-dark);
        letter-spacing: .03em;
        line-height: 1;
      }
      .hs-stat-val span { color: var(--pink); }
      .hs-stat-lbl {
        font-family: 'DM Sans', sans-serif;
        font-size: 9px;
        font-weight: 400;
        letter-spacing: .22em;
        text-transform: uppercase;
        color: var(--text-soft);
        margin-top: 5px;
      }
      .hs-stat-div {
        width: 1px;
        background: var(--pink-line);
        align-self: stretch;
      }

      /* ── MARQUEE ── */
      .hs-mq-outer {
        border-top: 1px solid var(--pink-line);
        border-bottom: 1px solid var(--pink-line);
        background: var(--white);
        overflow: hidden;
        width: 100%;
      }
      .hs-mq-track {
        display: flex;
        width: max-content;
        animation: marqueeScroll 32s linear infinite;
      }
      .hs-mq-track:hover { animation-play-state: paused; }
      @keyframes marqueeScroll {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-50%); }
      }
      .hs-mq-item {
        display: flex;
        align-items: center;
        height: 48px;
        white-space: nowrap;
        font-family: 'DM Sans', sans-serif;
        font-size: 10px;
        font-weight: 500;
        letter-spacing: .28em;
        text-transform: uppercase;
        color: var(--pink);
        padding: 0 36px;
        gap: 36px;
      }
      .hs-mq-dot {
        width: 5px; height: 5px;
        border-radius: 50%;
        background: var(--pink-line);
        flex-shrink: 0;
      }

      /* ── LAYOUT ── */
      .hs-grid {
        position: relative;
        z-index: 1;
        max-width: 1280px;
        margin: 0 auto;
        padding: 72px 56px 80px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 72px;
        align-items: center;
      }
      .hs-left {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
      }

      /* ── RESPONSIVE ── */
      @media (max-width: 900px) {
        .hs-grid {
          grid-template-columns: 1fr !important;
          gap: 48px !important;
          padding: 48px 24px 56px !important;
        }
        .hs-left { align-items: center !important; text-align: center; }
        .hs-stats { justify-content: center; }
        .hs-stat-div { display: none !important; }
        .hs-btn { width: 100%; justify-content: center; }
        .hs-right { order: -1; }
      }
</style>

<section class="hs">

  <div class="hs-orb hs-orb-1"></div>
  <div class="hs-orb hs-orb-2"></div>

  <div class="hs-topbar"></div>

  {{-- ── MAIN GRID ── --}}
  <div class="hs-grid">

    {{-- ── LEFT COLUMN ── --}}
    <div class="hs-left">

      {{-- Eyebrow pill --}}
      <div class="hs-pill r1" style="margin-bottom:18px;">
        <span class="hs-pill-dot"></span>
        Sacred Gifting Collection
      </div>

      {{-- Tag chip --}}
      <div class="r1" style="margin-bottom:24px;">
        <span class="hs-tag">Handcrafted · Temple-Grade · Timeless</span>
      </div>

      {{-- Headline --}}
      <div class="r2" style="margin-bottom:0;">
        <h1 class="fc" style="font-size:clamp(48px,5.4vw,76px);font-weight:500;color:var(--text-dark);line-height:1.04;letter-spacing:.02em;">Sacred</h1>
        <h1 class="fc" style="font-size:clamp(48px,5.4vw,76px);font-weight:400;font-style:italic;color:var(--pink);line-height:1.04;letter-spacing:.02em;">Handmade</h1>
        <h1 class="fc" style="font-size:clamp(48px,5.4vw,76px);font-weight:500;color:var(--text-dark);line-height:1.04;letter-spacing:.02em;margin-bottom:28px;">Idols</h1>
      </div>

      {{-- Sub-rule --}}
      <div class="r3" style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
        <span style="display:block;width:36px;height:1px;background:var(--pink);"></span>
        <span class="fd" style="font-size:9px;font-weight:400;letter-spacing:.24em;text-transform:uppercase;color:var(--text-mid);">For Home · Temple · Gifting</span>
      </div>

      {{-- Description --}}
      <p class="fc r4" style="font-size:clamp(17px,1.4vw,20px);font-weight:400;line-height:1.78;color:var(--text-mid);margin-bottom:38px;">
        Beautiful handcrafted idols perfect for gifting,<br>
        home temples and spiritual décor.
      </p>

      {{-- CTA BUTTONS --}}
      <div class="r5" style="display:flex;flex-wrap:wrap;gap:16px;margin-bottom:46px;">

        {{-- Explore Collection --}}
        <a href="/shop" class="hs-btn hs-btn-primary">
          <span>Explore Collection</span>
          {{-- Arrow right --}}
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
          </svg>
        </a>

        {{-- WhatsApp Enquiry --}}
        <a href="https://wa.me/918886112328" target="_blank" rel="noopener" class="hs-btn hs-btn-wa">
          {{-- WhatsApp brand icon --}}
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.405-.883-.733-1.48-1.638-1.653-1.935-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.885-9.885 9.885m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
          </svg>
          <span>WhatsApp Enquiry</span>
        </a>
      </div>

      {{-- STATS ROW --}}
      <div class="r5 hs-stats" style="display:flex;align-items:center;gap:28px;padding-top:28px;border-top:1px solid var(--pink-line);">
        <div>
          <p class="hs-stat-val">Quality</p>
          <p class="hs-stat-lbl">Master Artisan Made</p>
        </div>
        <div class="hs-stat-div"></div>
        <div>
          <p class="hs-stat-val">100<span>%</span></p>
          <p class="hs-stat-lbl">Handcrafted</p>
        </div>
        <!-- <div class="hs-stat-div"></div>
        <div>
          <p class="hs-stat-val">PAN<span> IN</span></p>
          <p class="hs-stat-lbl">Delivery</p>
        </div> -->
      </div>

    </div>

    {{-- ── RIGHT COLUMN ── --}}
    <div class="hs-right" style="display:flex;justify-content:center;align-items:center;">
      <div class="hs-frame r6" style="padding:44px;position:relative;">
        <span class="hs-corner c-tl"></span>
        <span class="hs-corner c-tr"></span>
        <span class="hs-corner c-bl"></span>
        <span class="hs-corner c-br"></span>
        <div style="position:absolute;inset:0;background:radial-gradient(ellipse at center,rgba(233,124,157,0.14) 0%,transparent 68%);pointer-events:none;z-index:0;"></div>
        <img
          src="@asset('resources/images/Hero.png')"
          alt="Handmade God Idol"
          class="hs-idol"
          style="position:relative;z-index:1;width:100%;max-width:420px;object-fit:contain;display:block;margin:0 auto;filter:drop-shadow(0 28px 52px rgba(233,124,157,0.30));"
        >
      </div>
    </div>

  </div>

  {{-- ── MARQUEE STRIP ── --}}
  <div class="hs-mq-outer">
    <div class="hs-mq-track">
      {{-- First set --}}
      <div class="hs-mq-item">Sacred Idols <span class="hs-mq-dot"></span></div>
      <div class="hs-mq-item">Handcrafted Gifts <span class="hs-mq-dot"></span></div>
      <div class="hs-mq-item">Temple Décor <span class="hs-mq-dot"></span></div>
      <div class="hs-mq-item">100% Handmade <span class="hs-mq-dot"></span></div>
      <div class="hs-mq-item">Divine Gifting <span class="hs-mq-dot"></span></div>
      <div class="hs-mq-item">Premium Quality <span class="hs-mq-dot"></span></div>
      {{-- Exact clone for seamless loop --}}
      <div class="hs-mq-item">Sacred Idols <span class="hs-mq-dot"></span></div>
      <div class="hs-mq-item">Handcrafted Gifts <span class="hs-mq-dot"></span></div>
      <div class="hs-mq-item">Temple Décor <span class="hs-mq-dot"></span></div>
      <div class="hs-mq-item">100% Handmade <span class="hs-mq-dot"></span></div>
      <div class="hs-mq-item">Divine Gifting <span class="hs-mq-dot"></span></div>
      <div class="hs-mq-item">Premium Quality <span class="hs-mq-dot"></span></div>
    </div>
  </div>

</section>