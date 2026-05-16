{{-- Divine Collection Section — Sacred Handmade · Pure Tailwind + Sage --}}

@once
  @push('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
    <style>
      .font-cormorant { font-family: 'Cormorant Garamond', serif !important; }
      .font-dm        { font-family: 'DM Sans', sans-serif !important; }
    </style>
  @endpush
@endonce

<section class="relative overflow-hidden bg-[#FFF8F6] py-24 md:py-32">

  {{-- Dot-grid atmosphere --}}
  <div class="pointer-events-none absolute inset-0 z-0"
       style="background-image:radial-gradient(circle,rgba(233,124,157,0.11) 1px,transparent 1px);background-size:32px 32px;"></div>

  {{-- Top ambient glow --}}
  <div class="pointer-events-none absolute -top-24 left-1/2 z-0 h-80 w-[700px] -translate-x-1/2 rounded-full"
       style="background:radial-gradient(ellipse,rgba(233,124,157,0.13) 0%,transparent 70%);"></div>

  <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-14">

    {{-- ── HEADER ── --}}
    <div class="mb-16 text-center" data-aos="fade-up">

      {{-- Eyebrow --}}
      <div class="mb-4 inline-flex items-center gap-3">
        <span class="block h-px w-7 bg-[#f4c8d6]"></span>
        <span class="font-dm text-[10px] font-medium uppercase tracking-[0.32em] text-[#e97c9d]">
          Handcrafted · Sacred · Timeless
        </span>
        <span class="block h-px w-7 bg-[#f4c8d6]"></span>
      </div>

      {{-- Title --}}
      <h2 class="font-cormorant text-[clamp(38px,4.8vw,62px)] font-medium leading-[1.06] tracking-[0.02em] text-[#1e1118]">
        Our Divine
        <em class="font-cormorant font-light italic text-[#e97c9d]">Collection</em>
      </h2>

      {{-- Separator --}}
      <div class="mx-auto mt-5 flex items-center justify-center gap-3">
        <span class="block h-px w-12 bg-[#f0d6df]"></span>
        <span class="block h-[5px] w-[5px] rounded-full bg-[#e97c9d]"></span>
        <span class="block h-px w-12 bg-[#f0d6df]"></span>
      </div>

      {{-- Description --}}
      <p class="font-dm mx-auto mt-5 max-w-xl text-[14px] font-light leading-[1.85] tracking-[0.01em] text-[#6b5460]">
        Discover beautifully crafted idols perfect for gifting and spiritual décor.
        Each piece reflects elegance, devotion and master craftsmanship.
      </p>

    </div>

    {{-- ── PRODUCT GRID ── --}}
    @php
      $divine_products = new \WP_Query([
        'post_type'      => 'product',
        'posts_per_page' => 6,
        'post_status'    => 'publish',
        'tax_query'      => [[
          'taxonomy' => 'product_cat',
          'field'    => 'slug',
          'terms'    => 'divine-collection',
        ]],
        'orderby'        => 'date',
        'order'          => 'DESC',
      ]);
      $dc_card_index = 1;
    @endphp

    @if ($divine_products->have_posts())
      <div class="fi-grid">

        @while ($divine_products->have_posts())
          @php
            $divine_products->the_post();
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
            // Animation delay resets every 3 items so rows animate in cleanly
            $delay          = (($dc_card_index - 1) % 3) * 120;
          @endphp

          <a
            href="{{ $product_link }}"
            class="fi-card !no-underline text-inherit block"
            data-aos="fade-up"
            @if($delay > 0) data-aos-delay="{{ $delay }}" @endif
          >
            {{-- Card index number --}}
            <span class="fi-card-num">0{{ $dc_card_index }}</span>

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
                <h3 class="fi-name">{!! $product_name !!}</h3>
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

          @php $dc_card_index++; @endphp
        @endwhile

      </div>
      @php wp_reset_postdata(); @endphp
    @else
      <p class="font-dm mx-auto text-center text-[14px] text-[#6b5460]">No products found in the Divine Collection.</p>
    @endif

    {{-- ── VIEW ALL CTA ── --}}
    <div class="mt-16 flex justify-center" data-aos="fade-up">

      <a href="/shop"
         class="group relative inline-flex items-center gap-3 overflow-hidden rounded-full border border-[#f0d6df] bg-white px-8 py-4 shadow-[0_8px_24px_rgba(233,124,157,0.10)] transition-all duration-500 ease-[cubic-bezier(.22,1,.36,1)] hover:-translate-y-1 hover:border-[#e97c9d] hover:shadow-[0_16px_36px_rgba(233,124,157,0.22)] !no-underline">

        {{-- Sliding pink fill on hover --}}
        <span class="absolute inset-0 -translate-x-full rounded-full bg-[#e97c9d] transition-transform duration-500 ease-[cubic-bezier(.22,1,.36,1)] group-hover:translate-x-0"></span>

        {{-- Label --}}
        <span class="font-dm relative z-10 text-[11px] font-medium uppercase tracking-[0.24em] text-[#1e1118] transition-colors duration-300 group-hover:text-white">
          View All Idols
        </span>

        {{-- Arrow icon --}}
        <span class="relative z-10 flex h-7 w-7 items-center justify-center rounded-full bg-[#FFF5F8] transition-all duration-300 group-hover:bg-white/20">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
               stroke-width="2.2" stroke="currentColor"
               class="h-3.5 w-3.5 text-[#e97c9d] transition-all duration-300 group-hover:translate-x-0.5 group-hover:text-white">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
          </svg>
        </span>

      </a>

    </div>

  </div>

</section>