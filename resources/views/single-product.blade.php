@extends('layouts.app')

@section('content')
  @once
    @push('head')
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
      <style>
        .font-cormorant { font-family: 'Cormorant Garamond', serif !important; }
        .font-dm        { font-family: 'DM Sans', sans-serif !important; }

        /* Price HTML override */
        .sp-price .woocommerce-Price-amount,
        .sp-price bdi,
        .sp-price .amount { color: inherit !important; }

        /* Qty input — remove browser spinners */
        .sp-qty::-webkit-inner-spin-button,
        .sp-qty::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        .sp-qty { -moz-appearance: textfield; }

        /* Toast slide-up */
        #sp-toast { transition: transform .35s cubic-bezier(.22,1,.36,1), opacity .35s ease; }

        /* Out of Stock Notice */
        p.stock.out-of-stock {
          display: inline-flex;
          align-items: center;
          gap: 8px;
          border-radius: 9999px;
          border: 1px solid #f4c8d6;
          background: #fff0f3;
          padding: 8px 16px;
          font-family: 'DM Sans', sans-serif;
          font-size: 11px;
          font-weight: 500;
          text-transform: uppercase;
          letter-spacing: 0.20em;
          color: #e2401c;
          margin-bottom: 24px;
        }
        p.stock.out-of-stock::before {
          content: '';
          display: block;
          width: 6px;
          height: 6px;
          border-radius: 50%;
          background-color: #e2401c;
        }

        /* Description Content Formatting */
        .sp-description h1, .sp-description h2, .sp-description h3, .sp-description h4, .sp-description h5, .sp-description h6 {
          font-family: 'Cormorant Garamond', serif;
          color: #1e1118;
          font-weight: 600;
          margin-top: 1.5rem;
          margin-bottom: 0.5rem;
          line-height: 1.3;
        }
        .sp-description h1 { font-size: 1.75rem; }
        .sp-description h2 { font-size: 1.5rem; }
        .sp-description h3 { font-size: 1.25rem; }
        .sp-description h4 { font-size: 1.125rem; }
        .sp-description b, .sp-description strong {
          font-weight: 600;
          color: #1e1118;
        }
        .sp-description ul {
          list-style: none;
          padding-left: 0;
          margin-bottom: 1rem;
        }
        .sp-description ul li {
          position: relative;
          padding-left: 1.5em; /* Space for the icon */
        }
        .sp-description ul li::before {
          content: '';
          position: absolute;
          left: 0;
          top: 0.4em; /* Vertical alignment */
          width: 0.8em;
          height: 0.8em;
          background-color: #e97c9d; /* --primary color */
          -webkit-mask: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='currentColor'%3e%3cpath fill-rule='evenodd' d='M16.28 11.47a.75.75 0 010 1.06l-7.5 7.5a.75.75 0 01-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 011.06-1.06l7.5 7.5z' clip-rule='evenodd'/%3e%3c/svg%3e") center / contain no-repeat;
                  mask: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='currentColor'%3e%3cpath fill-rule='evenodd' d='M16.28 11.47a.75.75 0 010 1.06l-7.5 7.5a.75.75 0 01-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 011.06-1.06l7.5 7.5z' clip-rule='evenodd'/%3e%3c/svg%3e") center / contain no-repeat;
        }
        .sp-description ol { list-style-type: decimal; padding-left: 1.25rem; margin-bottom: 1rem; }
        .sp-description li { margin-bottom: 0.5rem; }
        .sp-description a { color: #e97c9d; text-decoration: underline; }
        .sp-description a:hover { color: #c45a7a; }
      </style>
    @endpush
  @endonce

  @while(have_posts())
    @php
      the_post();
      $product        = wc_get_product(get_the_ID());
    @endphp

    @if($product)
      @php
        $image_url        = get_the_post_thumbnail_url($product->get_id(), 'full');
        $price_html       = $product->get_price_html();
        $description      = $product->get_description();
        $short_desc       = $product->get_short_description();
        $stock_quantity   = $product->get_stock_quantity();
        $product_name     = get_the_title();
        $product_id       = $product->get_id();
        $category_list    = wc_get_product_category_list($product_id);
      @endphp

      {{-- ── SECTION ── --}}
      <section class="relative overflow-hidden bg-[#FFF8F6] py-16 md:py-24">

        {{-- Dot-grid atmosphere --}}
        <div class="pointer-events-none absolute inset-0 z-0"
             style="background-image:radial-gradient(circle,rgba(233,124,157,0.10) 1px,transparent 1px);background-size:32px 32px;"></div>

        {{-- Ambient glow --}}
        <div class="pointer-events-none absolute -top-32 right-0 z-0 h-[500px] w-[500px] rounded-full"
             style="background:radial-gradient(ellipse,rgba(233,124,157,0.11) 0%,transparent 68%);"></div>

        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-14">

          {{-- Breadcrumb --}}
          <nav class="mb-10 flex items-center gap-2" aria-label="Breadcrumb">
            <a href="/" class="font-dm text-[11px] font-medium uppercase tracking-[0.24em] text-[#b09aa2] transition-colors hover:text-[#e97c9d] !no-underline">Home</a>
            <span class="text-[#e0cdd2]">/</span>
            <a href="/shop" class="font-dm text-[11px] font-medium uppercase tracking-[0.24em] text-[#b09aa2] transition-colors hover:text-[#e97c9d] !no-underline">Shop</a>
            <span class="text-[#e0cdd2]">/</span>
            <span class="font-dm text-[11px] font-medium uppercase tracking-[0.24em] text-[#e97c9d]">{!! $product_name !!}</span>
          </nav>

          {{-- Main card --}}
          <div class="rounded-[32px] border border-[#f0d6df] bg-white p-6 md:p-10 lg:p-14
                      shadow-[0_12px_48px_rgba(233,124,157,0.08)]">

            <div class="grid items-start gap-12 lg:grid-cols-2 lg:gap-20">

              {{-- ── LEFT: IMAGE ── --}}
              <div class="group relative">

                {{-- Corner accents --}}
                <div class="pointer-events-none absolute left-3 top-3 z-10 h-10 w-10 border-l-2 border-t-2 border-[#e97c9d] transition-all duration-300 group-hover:h-14 group-hover:w-14"></div>
                <div class="pointer-events-none absolute right-3 top-3 z-10 h-10 w-10 border-r-2 border-t-2 border-[#e97c9d] transition-all duration-300 group-hover:h-14 group-hover:w-14"></div>
                <div class="pointer-events-none absolute bottom-3 left-3 z-10 h-10 w-10 border-b-2 border-l-2 border-[#e97c9d] transition-all duration-300 group-hover:h-14 group-hover:w-14"></div>
                <div class="pointer-events-none absolute bottom-3 right-3 z-10 h-10 w-10 border-b-2 border-r-2 border-[#e97c9d] transition-all duration-300 group-hover:h-14 group-hover:w-14"></div>

                {{-- Image area --}}
                <div class="flex min-h-[400px] items-center justify-center rounded-[24px] border border-[#f3dfe5] bg-[#fff5f8] p-8 md:min-h-[500px]"
                     style="background:radial-gradient(ellipse at center,rgba(233,124,157,0.08) 0%,#fff5f8 70%);">
                  @if($image_url)
                    <img
                      src="{{ $image_url }}"
                      alt="{{ html_entity_decode($product_name, ENT_QUOTES, 'UTF-8') }}"
                      class="max-h-[460px] w-full object-contain transition-transform duration-700 ease-[cubic-bezier(.22,1,.36,1)] group-hover:scale-[1.04]"
                      style="filter:drop-shadow(0 20px 40px rgba(233,124,157,0.22));"
                    >
                  @else
                    <p class="font-cormorant text-lg italic text-[#c4a8b0]">No Image Available</p>
                  @endif
                </div>
              </div>

              {{-- ── RIGHT: DETAILS ── --}}
              <div class="flex flex-col">

                {{-- Eyebrow --}}
                <div class="mb-5 inline-flex items-center gap-2">
                  <span class="block h-[5px] w-[5px] rounded-full bg-[#e97c9d]"></span>
                  <span class="font-dm text-[10px] font-medium uppercase tracking-[0.30em] text-[#e97c9d]">Sacred Handmade Idol</span>
                </div>

                {{-- Product name --}}
                <h1 class="font-cormorant mb-6 text-[clamp(34px,4vw,54px)] font-medium leading-[1.06] tracking-[0.02em] text-[#1e1118]">
                  {!! $product_name !!}
                </h1>

                {{-- Divider --}}
                <div class="mb-6 flex items-center gap-3">
                  <span class="block h-px flex-1 bg-[#f0d6df]"></span>
                  <span class="block h-[4px] w-[4px] rounded-full bg-[#e97c9d]"></span>
                  <span class="block h-px w-8 bg-[#f0d6df]"></span>
                </div>

                {{-- Price --}}
                <div class="sp-price mb-5 font-cormorant text-[clamp(30px,3vw,44px)] font-medium leading-none tracking-[0.02em] text-[#e97c9d]">
                  {!! $price_html !!}
                </div>

                {{-- Stock badge --}}
                @if($stock_quantity)
                  <div class="mb-6 inline-flex w-fit items-center gap-2 rounded-full border border-[#c6e8d4] bg-[#f0faf5] px-4 py-2">
                    <span class="block h-[6px] w-[6px] rounded-full bg-[#2e8a57]"></span>
                    <span class="font-dm text-[11px] font-medium uppercase tracking-[0.20em] text-[#2e8a57]">
                      {{ $stock_quantity }} pieces available
                    </span>
                  </div>
                @endif

                {{-- Short description --}}
                @if($short_desc)
                  <div class="font-cormorant mb-6 text-[17px] font-light italic leading-[1.8] text-[#6b5460]">
                    {!! wpautop(wp_kses_post($short_desc)) !!}
                  </div>
                @endif

                {{-- ── META: CATEGORY ── (single instance, fixed) --}}
                @if($category_list)
                  <div class="border-t border-[#f0d6df] pt-5">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="font-dm text-[9px] font-medium uppercase tracking-[0.28em] text-[#b09aa2]">Category</span>
                      <span class="block h-px w-4 bg-[#f0d6df]"></span>
                      <div class="font-dm text-[12px] text-[#6b5460] [&_a]:font-medium [&_a]:text-[#e97c9d] [&_a:hover]:text-[#c45a7a] [&_a]:no-underline [&_a]:transition-colors">
                        {!! $category_list !!}
                      </div>
                    </div>
                  </div>
                @endif
                <br/>
                {{-- Full description --}}
                @if($description)
                  <div class="mb-8 rounded-2xl border border-[#f5e6eb] bg-[#fff9fb] px-6 py-5">
                    <p class="font-dm mb-3 text-[9px] font-medium uppercase tracking-[0.28em] text-[#b09aa2]">About this piece</p>
                    <div class="sp-description font-dm text-[14px] font-light leading-[1.85] text-[#6b5460] [&_p]:mb-3 [&_p:last-child]:mb-0">
                      {!! wpautop(wp_kses_post($description)) !!}
                    </div>
                  </div>
                @endif

                {{-- ── ADD TO CART ── --}}
                <div class="mb-8">
                  @if($product->is_type('simple'))
                    <form
                      class="cart flex flex-wrap items-center gap-4"
                      action="{{ esc_url(apply_filters('woocommerce_add_to_cart_form_action', $product->get_permalink())) }}"
                      method="post"
                      enctype="multipart/form-data"
                  data-turbo="false"
                    >
                      {{-- Qty stepper --}}
                      <div class="flex items-center overflow-hidden rounded-full border border-[#f0d6df] bg-white">
                        <button type="button" id="sp-qty-minus"
                          class="flex h-12 w-12 items-center justify-center text-[#e97c9d] transition-colors hover:bg-[#fff5f8] focus:outline-none cursor-pointer">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-4 w-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/>
                          </svg>
                        </button>
                        <input
                          type="number"
                          id="quantity_{{ $product_id }}"
                          name="quantity"
                          value="1"
                          min="1"
                          @if($stock_quantity) max="{{ $stock_quantity }}" @endif
                          step="1"
                          inputmode="numeric"
                          autocomplete="off"
                          class="sp-qty input-text qty text h-12 w-12 border-x border-[#f0d6df] bg-white text-center font-dm text-[15px] font-medium text-[#1e1118] focus:outline-none"
                        >
                        <button type="button" id="sp-qty-plus"
                          class="flex h-12 w-12 items-center justify-center text-[#e97c9d] transition-colors hover:bg-[#fff5f8] focus:outline-none cursor-pointer">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-4 w-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                          </svg>
                        </button>
                      </div>

                      {{-- Add to cart button --}}
                      <button
                        type="submit"
                        name="add-to-cart"
                        value="{{ $product_id }}"
                        class="group/btn inline-flex flex-1 items-center justify-between gap-4 rounded-full
                               bg-[#1e1118] px-8 py-4 font-dm text-[12px] font-medium uppercase
                               tracking-[0.18em] text-white shadow-[0_8px_24px_rgba(30,17,24,0.18)]
                               transition-all duration-400 ease-[cubic-bezier(.22,1,.36,1)]
                               hover:bg-[#e97c9d] hover:-translate-y-0.5
                               hover:shadow-[0_12px_32px_rgba(233,124,157,0.35)]
                               focus:outline-none cursor-pointer !no-underline"
                      >
                        <span>Add to Cart</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="2" stroke="currentColor"
                             class="h-4 w-4 transition-transform duration-300 group-hover/btn:translate-x-1">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                        </svg>
                      </button>

                      {{-- WhatsApp enquiry --}}
                      <a href="https://wa.me/918886112328?text={{ urlencode('Hi, I am interested in: ' . html_entity_decode($product_name, ENT_QUOTES, 'UTF-8')) }}"
                         target="_blank" rel="noopener"
                         class="inline-flex h-[52px] w-[52px] flex-shrink-0 items-center justify-center rounded-full
                                border border-[#f0d6df] bg-white text-[#b09aa2]
                                shadow-[0_4px_14px_rgba(233,124,157,0.10)]
                                transition-all duration-300
                                hover:border-[#25D366] hover:text-[#25D366]
                                hover:shadow-[0_6px_20px_rgba(37,211,102,0.18)]
                                !no-underline">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                          <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.405-.883-.733-1.48-1.638-1.653-1.935-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.885-9.885 9.885m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
                        </svg>
                      </a>

                    </form>
                  @else
                    <a
                      href="{{ $product->add_to_cart_url() }}"
                      class="inline-flex w-full items-center justify-between gap-4 rounded-full
                             bg-[#1e1118] px-8 py-4 font-dm text-[12px] font-medium uppercase
                             tracking-[0.18em] text-white shadow-[0_8px_24px_rgba(30,17,24,0.18)]
                             transition-all duration-300 hover:bg-[#e97c9d] hover:-translate-y-0.5
                             hover:shadow-[0_12px_32px_rgba(233,124,157,0.32)]
                             !no-underline"
                    >
                      <span>Select Options</span>
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                      </svg>
                    </a>
                  @endif
                </div>

                {{-- Trust badges --}}
                <div class="mt-6 grid grid-cols-3 gap-3">
                  @foreach([
                    ['icon' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z', 'label' => '100% Handcrafted'],
                    ['icon' => 'M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z', 'label' => 'Gift Ready']
                  ] as $badge)
                    <div class="flex flex-col items-center gap-2 rounded-2xl border border-[#f5e6eb] bg-[#fff9fb] p-3 text-center">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                           stroke-width="1.5" stroke="currentColor" class="h-5 w-5 text-[#e97c9d]">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $badge['icon'] }}"/>
                      </svg>
                      <span class="font-dm text-[9px] font-medium uppercase tracking-[0.18em] text-[#b09aa2]">
                        {{ $badge['label'] }}
                      </span>
                    </div>
                  @endforeach
                </div>

              </div>{{-- end right col --}}
            </div>{{-- end grid --}}
          </div>{{-- end card --}}
        </div>{{-- end wrapper --}}
      </section>

      {{-- ── TOAST ── --}}
      <div id="sp-toast"
           class="pointer-events-none fixed bottom-6 right-6 z-50 translate-y-20 opacity-0">
        <div class="flex items-center gap-4 rounded-2xl border border-[#f5e6eb] bg-white px-5 py-4
                    shadow-[0_16px_40px_rgba(30,17,24,0.12)]">
          <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-[#fff0f3]">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                 stroke-width="2" stroke="currentColor" class="h-4 w-4 text-[#e97c9d]">
              <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
            </svg>
          </div>
          <div>
            <p class="font-cormorant text-[15px] font-medium text-[#1e1118]">Stock Limit</p>
            <p id="sp-toast-msg" class="font-dm mt-0.5 text-[12px] font-light text-[#b09aa2]">
              Quantity exceeds available stock.
            </p>
          </div>
        </div>
      </div>

      <script>
      // IIFE (Immediately Invoked Function Expression) to run securely on Turbo loads
      (() => {
        const qtyInput  = document.querySelector('input.sp-qty');
        const minusBtn  = document.getElementById('sp-qty-minus');
        const plusBtn   = document.getElementById('sp-qty-plus');
        const form      = document.querySelector('form.cart');
        const maxStock  = parseInt('{{ $stock_quantity ?: "NaN" }}', 10);
        const toast     = document.getElementById('sp-toast');
        const toastMsg  = document.getElementById('sp-toast-msg');
        let toastTimer  = null;

        function showToast(msg) {
          if (!toast || !toastMsg) return;
          clearTimeout(toastTimer);
          toastMsg.textContent = msg;
          toast.classList.remove('translate-y-20', 'opacity-0', 'pointer-events-none');
          toast.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto');
          toastTimer = setTimeout(function () {
            toast.classList.add('translate-y-20', 'opacity-0', 'pointer-events-none');
            toast.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
          }, 3200);
        }

        function getVal()    { return parseInt(qtyInput.value, 10) || 1; }
        function setVal(v)   { qtyInput.value = v; }
        function clamp(v)    { return Math.max(1, isNaN(maxStock) ? v : Math.min(v, maxStock)); }

        minusBtn && minusBtn.addEventListener('click', function () {
          var next = clamp(getVal() - 1);
          setVal(next);
        });

        plusBtn && plusBtn.addEventListener('click', function () {
          var next = getVal() + 1;
          if (!isNaN(maxStock) && next > maxStock) {
            showToast('Only ' + maxStock + ' pieces are available.');
            return;
          }
          setVal(clamp(next));
        });

        qtyInput && qtyInput.addEventListener('change', function () {
          var v = clamp(getVal());
          setVal(v);
          if (!isNaN(maxStock) && getVal() > maxStock) {
            showToast('Only ' + maxStock + ' pieces are available.');
          }
        });

        form && form.addEventListener('submit', function (e) {
          if (!isNaN(maxStock) && getVal() > maxStock) {
            e.preventDefault();
            showToast('Cannot add more than ' + maxStock + ' pieces to cart.');
          }
        });
      })();
      </script>

    @endif
  @endwhile
@endsection