{{-- Featured Idols Section — Sacred Handmade · Premium Editorial Theme --}}

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
<style>
      /* ── TOKENS ── */
      :root {
        --pink:        #e97c9d;
        --pink-deep:   #c45a7a;
        --pink-soft:   #f4c8d6;
        --pink-light:  #fff5f8;
        --pink-line:   #f0d6df;
        --bg:          #FFF8F6;
        --white:       #ffffff;
        --ink:         #1e1118;
        --ink-mid:     #6b5460;
        --ink-soft:    #b09aa2;
        --ink-muted:   #d4c4c8;
      }

      /* ── BASE ── */
      .fi * { box-sizing: border-box; }
      .fi a, .fi a:hover, .fi a:visited { text-decoration: none !important; outline: none; }
      .fi-serif { font-family: 'Cormorant Garamond', serif; }
      .fi-sans  { font-family: 'DM Sans', sans-serif; }

      /* ── SECTION ── */
      .fi {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        padding: 100px 0 110px;
      }

      /* Subtle dot-grid atmosphere */
      .fi::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle, rgba(233,124,157,0.12) 1px, transparent 1px);
        background-size: 32px 32px;
        pointer-events: none;
        z-index: 0;
      }

      /* Top ambient glow */
      .fi-glow {
        position: absolute;
        width: 700px; height: 400px;
        background: radial-gradient(ellipse, rgba(233,124,157,0.10) 0%, transparent 70%);
        top: -100px; left: 50%;
        transform: translateX(-50%);
        pointer-events: none;
        z-index: 0;
      }

      /* ── INNER WRAPPER ── */
      .fi-wrap {
        position: relative;
        z-index: 1;
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 56px;
      }

      /* ── SECTION HEADER ── */
      .fi-header {
        text-align: center;
        margin-bottom: 64px;
      }
      .fi-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 10px;
        font-weight: 500;
        letter-spacing: .3em;
        text-transform: uppercase;
        color: var(--pink);
        margin-bottom: 18px;
      }
      .fi-eyebrow-line {
        display: block;
        width: 28px;
        height: 1px;
        background: var(--pink-soft);
      }
      .fi-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(40px, 4.5vw, 62px);
        font-weight: 500;
        color: var(--ink);
        line-height: 1.06;
        letter-spacing: .02em;
        margin-bottom: 18px;
      }
      .fi-title em {
        font-style: italic;
        color: var(--pink);
        font-weight: 400;
      }
      .fi-desc {
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        font-weight: 300;
        line-height: 1.8;
        color: var(--ink-mid);
        max-width: 520px;
        margin: 0 auto;
        letter-spacing: .01em;
      }

      /* ── GRID ── */
      .fi-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px;
      }

      /* ── CARD ── */
      .fi-card {
        background: var(--white);
        border: 1px solid var(--pink-line);
        border-radius: 28px;
        padding: 22px;
        position: relative;
        overflow: hidden;
        transition: transform .45s cubic-bezier(.22,1,.36,1),
                    box-shadow .45s cubic-bezier(.22,1,.36,1),
                    border-color .35s ease;
        cursor: pointer;
        display: block;
        color: inherit;
      }
      .fi-card::before {
        content: '';
        position: absolute;
        inset-x: 0;
        top: 0;
        height: 80px;
        background: linear-gradient(to bottom, rgba(244,200,214,0.18), transparent);
        border-radius: 28px 28px 0 0;
        pointer-events: none;
        z-index: 0;
      }
      .fi-card:hover {
        transform: translateY(-8px);
        border-color: var(--pink-soft);
        box-shadow:
          0 2px 0 0 var(--pink-soft),
          0 24px 56px rgba(233,124,157,0.16),
          0 8px 20px rgba(233,124,157,0.08);
      }

      /* Card number label */
      .fi-card-num {
        position: absolute;
        top: 24px;
        left: 28px;
        font-family: 'Cormorant Garamond', serif;
        font-size: 11px;
        font-weight: 400;
        letter-spacing: .22em;
        color: var(--ink-muted);
        z-index: 2;
      }

      /* ── IMAGE WRAPPER ── */
      .fi-img-wrap {
        position: relative;
        z-index: 1;
        background: transparent;
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 22px;
        height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .fi-img-wrap img {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
        transition: transform .55s cubic-bezier(.22,1,.36,1);
        will-change: transform;
      }
      .fi-card:hover .fi-img-wrap img {
        transform: scale(1.05);
      }

      /* ── CARD BODY ── */
      .fi-body { position: relative; z-index: 1; }

      /* Name + badge row */
      .fi-name-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
      }
      .fi-name {
        font-family: 'Cormorant Garamond', serif;
        font-size: 22px;
        font-weight: 500;
        color: var(--ink);
        line-height: 1.2;
        letter-spacing: .01em;
      }
      .fi-badge {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-family: 'DM Sans', sans-serif;
        font-size: 10px;
        font-weight: 500;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: #2e8a57;
        background: #f0faf5;
        border: 1px solid #c6e8d4;
        border-radius: 50px;
        padding: 5px 12px;
        margin-top: 3px;
      }
      .fi-badge::before {
        content: '';
        display: block;
        width: 5px; height: 5px;
        border-radius: 50%;
        background: #2e8a57;
        flex-shrink: 0;
      }
      .fi-badge--outofstock {
        color: var(--pink-deep) !important;
        background: var(--pink-light) !important;
        border-color: var(--pink-line) !important;
      }
      .fi-badge--outofstock::before {
        background: var(--pink-deep) !important;
      }

      /* Divider */
      .fi-rule {
        width: 100%;
        height: 1px;
        background: var(--pink-line);
        margin-bottom: 18px;
      }

      /* Price + availability */
      .fi-meta {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 22px;
      }
      .fi-meta-label {
        font-family: 'DM Sans', sans-serif;
        font-size: 9px;
        font-weight: 500;
        letter-spacing: .26em;
        text-transform: uppercase;
        color: var(--ink-soft);
        margin-bottom: 5px;
      }
      .fi-price {
        display: flex;
        align-items: baseline;
        gap: 3px;
      }
      .fi-price-sym {
        font-family: 'DM Sans', sans-serif;
        font-size: 16px;
        font-weight: 500;
        color: var(--pink);
        line-height: 1;
      }
      .fi-price-val {
        font-family: 'Cormorant Garamond', serif;
        font-size: 30px;
        font-weight: 500;
        color: var(--ink);
        line-height: 1;
        letter-spacing: .02em;
      }
      .fi-avail-val {
        font-family: 'Cormorant Garamond', serif;
        font-size: 30px;
        font-weight: 500;
        color: var(--ink);
        line-height: 1;
        letter-spacing: .02em;
        text-align: right;
      }
      .fi-avail-val span {
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
        font-weight: 400;
        color: var(--ink-mid);
      }

      /* ── CTA BUTTON ── */
      .fi-cta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
        background: var(--ink);
        color: var(--white) !important;
        border: none;
        border-radius: 14px;
        padding: 15px 22px;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 500;
        letter-spacing: .16em;
        text-transform: uppercase;
        transition: background .35s ease, transform .3s ease, box-shadow .35s ease;
        box-shadow: 0 8px 20px rgba(30,17,24,.12);
      }
      .fi-cta:hover {
        background: var(--pink);
        transform: translateY(-1px);
        box-shadow: 0 12px 28px rgba(233,124,157,.30);
      }
      .fi-cta svg {
        width: 16px; height: 16px;
        flex-shrink: 0;
        transition: transform .3s ease;
      }
      .fi-cta:hover svg { transform: translateX(4px); }


      /* ── RESPONSIVE ── */
      @media (max-width: 1024px) {
        .fi-grid { grid-template-columns: repeat(2, 1fr); }
        .fi-wrap { padding: 0 32px; }
      }
      @media (max-width: 640px) {
        .fi-grid { grid-template-columns: 1fr; gap: 20px; }
        .fi-wrap { padding: 0 20px; }
        .fi { padding: 64px 0 72px; }
        .fi-header { margin-bottom: 44px; }
      }
    </style>

<section class="fi">

  <div class="fi-glow"></div>

  <div class="fi-wrap">

    {{-- ── HEADER ── --}}
    <div class="fi-header" data-aos="fade-up">
      <div class="fi-eyebrow">
        <span class="fi-eyebrow-line"></span>
        Curated Collection
        <span class="fi-eyebrow-line"></span>
      </div>
      <h2 class="fi-title">
        Featured <em>Idols</em>
      </h2>
      <p class="fi-desc">
        Handpicked divine idols crafted for gifting, festive décor, pooja spaces, and meaningful celebrations.
      </p>
    </div>

    {{-- ── QUERY ── --}}
    @php
      $featured_products = new \WP_Query([
        'post_type'      => 'product',
        'posts_per_page' => 3,
        'post_status'    => 'publish',
        'tax_query'      => [[
          'taxonomy' => 'product_cat',
          'field'    => 'slug',
          'terms'    => 'featured-idols',
        ]],
      ]);
      $card_index = 1;
    @endphp

    @if ($featured_products->have_posts())
      <div class="fi-grid">

        @while ($featured_products->have_posts())
          @php
            $featured_products->the_post();
            $product        = wc_get_product(get_the_ID());
            $product_id     = get_the_ID();
            $product_name   = get_the_title();
            $product_link   = get_permalink();
            $product_image  = get_the_post_thumbnail_url($product_id, 'large');
            $raw_price      = $product ? (float) $product->get_price() : 0;
            $formatted_price = $raw_price > 0 ? number_format($raw_price, 0) : null;
            $is_in_stock    = $product && $product->is_in_stock();
            $stock_qty      = $product ? $product->get_stock_quantity() : null;
            $available_pcs  = $stock_qty !== null ? $stock_qty : '—';
            $delay          = ($card_index - 1) * 120;
          @endphp

          <a
            href="{{ $product_link }}"
            class="fi-card !no-underline text-inherit block"
            data-aos="fade-up"
            @if($delay > 0) data-aos-delay="{{ $delay }}" @endif
          >
            {{-- Card index number --}}
            <span class="fi-card-num">0{{ $card_index }}</span>

            {{-- Product image --}}
            <div class="fi-img-wrap" style="margin-top:18px;">
              <img
                src="{{ $product_image }}"
                alt="{{ $product_name }}"
                loading="lazy"
              >
            </div>

            <div class="fi-body">

              {{-- Name + stock badge --}}
              <div class="fi-name-row">
                <h3 class="fi-name">{{ $product_name }}</h3>
                @if ($is_in_stock)
                  <span class="fi-badge">In Stock</span>
                @else
                  <span class="fi-badge fi-badge--outofstock">Out of Stock</span>
                @endif
              </div>

              <div class="fi-rule"></div>

              {{-- Price + availability --}}
              <div class="fi-meta">
                <div>
                  <p class="fi-meta-label">Price</p>
                  @if ($formatted_price)
                    <div class="fi-price">
                      <span class="fi-price-sym">₹</span>
                      <span class="fi-price-val">{{ $formatted_price }}</span>
                    </div>
                  @else
                    <p class="fi-price-val" style="font-size:18px;">On request</p>
                  @endif
                </div>
                <div>
                  @if ($is_in_stock)
                    <p class="fi-meta-label" style="text-align:right;">Available</p>
                    <p class="fi-avail-val">
                      {{ $available_pcs }}<span> pcs</span>
                    </p>
                  @else
                    <p class="fi-meta-label" style="text-align:right;">Not Available</p>
                    <p class="fi-avail-val" style="font-size: 18px; color: var(--ink-mid);">Out of Stock</p>
                  @endif
                </div>
              </div>

              {{-- CTA --}}
              <div class="fi-cta">
                <span>View Details &amp; Enquire</span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                </svg>
              </div>

            </div>
          </a>

          @php $card_index++; @endphp
        @endwhile

      </div>
      @php wp_reset_postdata(); @endphp

      {{-- ── VIEW ALL BUTTON ── --}}
      <div class="mt-16 flex justify-center" data-aos="fade-up">
        <a href="/product-category/featured-idols" class="group relative inline-flex items-center gap-3 overflow-hidden rounded-full border border-[#f0d6df] bg-white px-8 py-4 shadow-[0_8px_24px_rgba(233,124,157,0.10)] transition-all duration-500 ease-[cubic-bezier(.22,1,.36,1)] hover:-translate-y-1 hover:border-[#e97c9d] hover:shadow-[0_16px_36px_rgba(233,124,157,0.22)] !no-underline">
          <span class="absolute inset-0 -translate-x-full rounded-full bg-[#e97c9d] transition-transform duration-500 ease-[cubic-bezier(.22,1,.36,1)] group-hover:translate-x-0"></span>
          <span class="font-dm relative z-10 text-[11px] font-medium uppercase tracking-[0.24em] text-[#1e1118] transition-colors duration-300 group-hover:text-white">
            View All Featured Idols
          </span>
          <span class="relative z-10 flex h-7 w-7 items-center justify-center rounded-full bg-[#FFF5F8] transition-all duration-300 group-hover:bg-white/20">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                 stroke-width="2.2" stroke="currentColor"
                 class="h-3.5 w-3.5 text-[#e97c9d] transition-all duration-300 group-hover:translate-x-0.5 group-hover:text-white">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
            </svg>
          </span> 
        </a>
      </div>
    @endif

  </div>

</section>