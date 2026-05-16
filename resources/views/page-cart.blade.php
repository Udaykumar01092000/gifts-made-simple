@extends('layouts.app')

@section('content')
  @once
    @push('head')
      <style>
        /* ── Custom Calendar ── */
        .gms-cal-popup {
          position: absolute;
          top: calc(100% + 8px);
          left: 0;
          z-index: 9999;
          background: #fff;
          border: 1.5px solid #f1d6de;
          border-radius: 16px;
          padding: 16px;
          width: 280px;
          box-sizing: border-box;
          box-shadow: 0 10px 30px rgba(233,124,157,0.13);
          font-family: 'DM Sans', sans-serif;
          display: none;
        }
        .gms-cal-popup.open { display: block; }

        .gms-cal-header {
          display: flex;
          align-items: center;
          justify-content: space-between;
          margin-bottom: 12px;
        }
        .gms-cal-header span {
          font-size: 14px;
          font-weight: 600;
          color: #2a2a2a;
        }
        .gms-cal-nav {
          background: none;
          border: none;
          cursor: pointer;
          padding: 4px 8px;
          border-radius: 8px;
          color: #E97C9D;
          font-size: 18px;
          line-height: 1;
          transition: background 0.15s;
        }
        .gms-cal-nav:hover { background: #fff0f3; }

        /* Single 7-column grid used for BOTH weekday labels and day cells */
        .gms-cal-grid {
          display: grid;
          grid-template-columns: repeat(7, 1fr);
          gap: 2px;
          width: 100%;
        }

        .gms-cal-wd {
          text-align: center;
          font-size: 11px;
          font-weight: 700;
          color: #E97C9D;
          padding: 4px 0 6px;
          text-transform: uppercase;
          letter-spacing: 0.03em;
        }

        .gms-cal-day {
          aspect-ratio: 1 / 1;
          display: flex;
          align-items: center;
          justify-content: center;
          border-radius: 8px;
          font-size: 13px;
          font-weight: 500;
          color: #2a2a2a;
          cursor: pointer;
          transition: background 0.12s, color 0.12s;
          user-select: none;
        }
        .gms-cal-day.other-month  { color: #ccc; cursor: default; }
        .gms-cal-day.today        { border: 1.5px solid #E97C9D; color: #E97C9D; }
        .gms-cal-day.selected     { background: #E97C9D !important; color: #fff !important; border: none; }
        .gms-cal-day.disabled     { color: #ddd; cursor: not-allowed; pointer-events: none; }
        .gms-cal-day.empty        { pointer-events: none; cursor: default; }
        .gms-cal-day:hover:not(.disabled):not(.empty):not(.selected) {
          background: #fff0f3;
          color: #E97C9D;
        }

        /* The input wrapper must be relative so popup positions correctly */
        .gms-cal-wrapper { position: relative; }
      </style>
    @endpush
  @endonce

  @php
    $cart_empty = WC()->cart->is_empty();
    $whatsapp_number = '916300910562';
    $whatsapp_message = "Hello Gifts Made Simple,\n\nI am interested in purchasing the following items:\n\n";
    $counter = 1;
    $total_amount = WC()->cart->get_total();
  @endphp

  <section class="py-12 md:py-20 bg-[#FFF8F6] min-h-[70vh]">
    <div class="max-w-6xl mx-auto px-4 md:px-6" id="cart-page-wrapper">

      <div class="text-center mb-12">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#FFF0F3] mb-6 shadow-sm border border-[#f1d6de]">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-[#E97C9D]">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
          </svg>
        </div>
        <h1 class="text-3xl md:text-5xl font-serif text-[#2a2a2a] mb-4">Your Enquiry Bag</h1>
        <p class="text-gray-500 font-serif text-lg">Review your divine selection before sending an enquiry.</p>
      </div>

      @if($cart_empty)
        <div class="max-w-2xl mx-auto bg-white rounded-[30px] p-12 text-center shadow-lg border border-[#f1d6de]/50">
          <div class="mb-6 flex justify-center text-[#E97C9D]/30">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-24 h-24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
          </div>
          <h2 class="text-2xl font-serif text-gray-800 mb-4">Your list is empty</h2>
          <p class="text-gray-500 mb-8 font-serif">Explore our collection of handcrafted idols and spiritual decor.</p>
          <a href="{{ home_url('/shop') }}" class="inline-block bg-[#E97C9D] text-white px-10 py-4 rounded-full text-lg font-medium hover:bg-[#d86889] transition-all transform hover:-translate-y-1 shadow-xl shadow-[#E97C9D]/20 !no-underline">
            Explore Collection
          </a>
        </div>
      @else
        <form class="cart-form" id="cart-form" action="{{ wc_get_cart_url() }}" method="post">
          <div class="grid lg:grid-cols-3 gap-8 items-start">

            {{-- Cart Items --}}
            <div class="lg:col-span-2 space-y-4" id="cart-items-wrapper">
              @foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item)
                @php
                  $product        = $cart_item['data'];
                  $quantity       = $cart_item['quantity'];
                  $subtotal       = WC()->cart->get_product_subtotal($product, $quantity);
                  $link           = $product->get_permalink();
                  $stock_quantity = $product->managing_stock() ? $product->get_stock_quantity() : null;
                  $image_id       = $product->get_image_id();
                  $image_url      = wp_get_attachment_image_url($image_id, 'woocommerce_thumbnail') ?: wc_placeholder_img_src();

                  $whatsapp_message .= $counter . ". *" . html_entity_decode($product->get_name(), ENT_QUOTES, 'UTF-8') . "*\n";
                  $whatsapp_message .= "   Qty: " . $quantity . "\n";
                  $whatsapp_message .= "   Price: " . html_entity_decode(strip_tags($subtotal), ENT_QUOTES, 'UTF-8') . "\n";
                  $whatsapp_message .= "   Link: " . $link . "\n\n";
                  $counter++;
                @endphp

                <div class="group bg-white rounded-[20px] shadow-sm border border-[#f1d6de] transition-all hover:shadow-md cart-item-row overflow-hidden" data-cart-item-key="{{ $cart_item_key }}">
                  <div class="flex flex-row gap-0">
                    <a href="{{ $link }}" class="flex flex-col shrink-0 self-stretch !no-underline">
                      <div class="w-[110px] sm:w-[140px] lg:w-[150px] flex-1 bg-[#FFF8F6] border-r border-[#f3dfe5] overflow-hidden">
                        <img src="{{ $image_url }}" alt="{{ html_entity_decode($product->get_name(), ENT_QUOTES, 'UTF-8') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                      </div>
                    </a>
                    <div class="flex-grow flex flex-col justify-between p-3 sm:p-4 min-w-0">
                      <div class="flex justify-between items-start gap-2">
                        <div class="min-w-0">
                          <h3 class="text-sm sm:text-base md:text-lg font-serif font-medium text-[#2a2a2a] leading-tight mb-1 line-clamp-2">
                            <a href="{{ $link }}" class="!no-underline text-[#2a2a2a] hover:text-[#E97C9D] transition">{!! $product->get_name() !!}</a>
                          </h3>
                          <p class="text-xs text-gray-400 mt-1">Available: <span class="font-medium text-[#2a2a2a]">{{ $stock_quantity !== null ? $stock_quantity . ' pcs' : 'In Stock' }}</span></p>
                        </div>
                        <button type="button" class="remove-cart-item shrink-0 text-red-500 lg:text-gray-500 lg:hover:text-red-500 transition p-1.5 rounded-full lg:hover:bg-red-50 cursor-pointer" aria-label="Remove item" data-item-key="{{ $cart_item_key }}">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 sm:w-5 sm:h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.108 0 00-7.5 0" />
                          </svg>
                        </button>
                      </div>
                      <div class="flex justify-between items-end mt-2 pt-2 border-t border-gray-100">
                        <div class="flex items-center gap-1.5">
                          <label for="quantity_{{ $cart_item_key }}" class="text-xs text-gray-400 font-medium">Qty:</label>
                          <input type="number" id="quantity_{{ $cart_item_key }}" name="cart[{{ $cart_item_key }}][qty]" value="{{ $quantity }}" min="1" step="1" @if($stock_quantity !== null) max="{{ $stock_quantity }}" @endif class="qty-input w-16 sm:w-20 px-2 py-1.5 border border-gray-200 rounded-lg text-center text-sm text-[#2a2a2a] focus:ring-2 focus:ring-[#E97C9D] focus:border-[#E97C9D] outline-none" data-product-name="{{ html_entity_decode($product->get_name(), ENT_QUOTES, 'UTF-8') }}" data-stock="{{ $stock_quantity !== null ? $stock_quantity : '' }}">
                        </div>
                        <div class="text-right">
                          <div class="text-base sm:text-lg font-semibold text-[#E97C9D] [&_bdi]:text-[#E97C9D]">{!! $subtotal !!}</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach

              <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between mt-4 gap-3">
                <button type="button" id="clear-cart-btn" class="text-gray-500 hover:text-red-500 px-5 py-2.5 rounded-xl hover:bg-red-50 transition duration-300 text-sm font-medium cursor-pointer w-full sm:w-auto text-center border border-gray-200 hover:border-red-200 flex items-center justify-center gap-2">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.108 0 00-7.5 0" />
                  </svg>
                  Clear Bag
                </button>
                <button type="submit" class="bg-gray-800 text-white px-7 py-2.5 rounded-xl hover:bg-gray-700 transition duration-300 text-sm font-medium shadow-md hover:shadow-lg cursor-pointer w-full sm:w-auto text-center" name="update_cart" value="Update cart" id="update-cart-btn">
                  Update Bag
                </button>
                @php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); @endphp
              </div>
            </div>

            {{-- Cart Summary --}}
            <div class="lg:col-span-1">
              <div class="bg-white rounded-[24px] p-5 md:p-8 shadow-lg border border-[#f1d6de] lg:sticky lg:top-8">
                <h3 class="text-lg sm:text-xl font-serif font-medium text-[#2a2a2a] mb-5 pb-4 border-b border-gray-100">Enquiry Summary</h3>

                <div class="flex justify-between items-center mb-3 text-gray-600 font-serif text-sm sm:text-base">
                  <span>Total Items</span>
                  <span class="font-medium text-[#2a2a2a]" id="cart-total-count">{{ WC()->cart->get_cart_contents_count() }}</span>
                </div>
                <div class="flex justify-between items-center mb-6 text-lg sm:text-xl font-semibold text-[#2a2a2a]">
                  <span>Total Value</span>
                  <span class="text-[#E97C9D] [&_bdi]:text-[#E97C9D]" id="cart-total-value">{!! $total_amount !!}</span>
                </div>

                <div class="space-y-5">

                  {{-- Custom Deadline Picker --}}
                  <div>
                    <label class="block text-sm font-serif font-medium text-[#2a2a2a] mb-2">
                      When do you need these? (Deadline) <span class="text-red-500">*</span>
                    </label>
                    <input type="hidden" id="deadline_date" name="deadline_date">
                    <div class="gms-cal-wrapper">
                      <input
                        type="text"
                        id="deadline_display"
                        placeholder="Select a date"
                        readonly
                        class="w-full px-4 pr-10 py-3 border border-[#f1d6de] rounded-xl text-[#2a2a2a] outline-none focus:ring-2 focus:ring-[#E97C9D] focus:border-[#E97C9D] transition-all bg-gray-50 text-sm cursor-pointer"
                      >
                      <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                      </div>

                      {{-- Calendar popup --}}
                      <div class="gms-cal-popup" id="gms-calendar">
                        <div class="gms-cal-header">
                          <button type="button" class="gms-cal-nav" id="cal-prev">&#8249;</button>
                          <span id="cal-month-label"></span>
                          <button type="button" class="gms-cal-nav" id="cal-next">&#8250;</button>
                        </div>
                        {{-- Weekday row --}}
                        <div class="gms-cal-grid" id="cal-weekdays"></div>
                        {{-- Day cells --}}
                        <div class="gms-cal-grid" id="cal-days"></div>
                      </div>
                    </div>
                  </div>

                  <div class="bg-[#FFF8F6] border border-[#f3dfe5] rounded-xl p-4 text-center">
                    <p class="text-xs sm:text-sm text-[#6b6b6b] font-serif leading-relaxed">
                      <span class="font-medium text-[#E97C9D]">Note:</span> For bulk orders or further negotiation on the price, please feel free to ask us directly on WhatsApp!
                    </p>
                  </div>

                  @php
                    $whatsapp_message .= "Total Price: " . html_entity_decode(strip_tags($total_amount), ENT_QUOTES, 'UTF-8');
                  @endphp

                  <a id="whatsapp-checkout-btn"
                     href="https://wa.me/{{ $whatsapp_number }}?text={{ urlencode($whatsapp_message) }}"
                     data-base-url="https://wa.me/{{ $whatsapp_number }}?text={{ urlencode($whatsapp_message) }}"
                     target="_blank"
                     class="w-full flex items-center justify-center gap-3 rounded-xl bg-[#25D366] px-6 py-4 text-base sm:text-lg font-semibold text-white !no-underline hover:bg-[#20bd5a] shadow-lg shadow-[#25D366]/20 transition-all transform hover:-translate-y-1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 sm:w-6 sm:h-6 shrink-0">
                      <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.536 0 1.52 1.115 2.988 1.264 3.186.149.198 2.19 3.349 5.306 4.695.742.32 1.32.51 1.77.654.75.24 1.432.206 1.97.126.596-.087 1.758-.718 2.006-1.412.248-.694.248-1.332.173-1.457-.075-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                    </svg>
                    Checkout on WhatsApp
                  </a>

                  <p class="text-xs text-center text-gray-400 font-serif leading-relaxed">
                    We will confirm availability and shipping details via WhatsApp.
                  </p>
                </div>
              </div>
            </div>

          </div>
        </form>
      @endif
    </div>

    {{-- Toast --}}
    <div id="toast-notification" class="fixed bottom-6 right-6 z-50 transform transition-all duration-300 translate-y-24 opacity-0">
      <div id="toast-border" class="bg-white border-l-4 border-[#E97C9D] shadow-lg rounded-r-lg px-6 py-4 flex items-center gap-4 transition-colors">
        <div id="toast-icon" class="text-[#E97C9D] transition-colors">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div>
          <h4 id="toast-title" class="font-serif font-medium text-[#2a2a2a] text-sm">Success</h4>
          <p class="text-gray-500 text-xs mt-0.5" id="toast-message">Updated successfully</p>
        </div>
      </div>
    </div>

    {{-- Warning Modal --}}
    <div id="whatsapp-warning-modal" class="fixed inset-0 z-[100] flex items-center justify-center hidden bg-black/50 backdrop-blur-sm transition-opacity duration-300 opacity-0">
      <div class="bg-white rounded-[30px] p-8 max-w-md w-[90%] mx-auto shadow-2xl transform scale-95 transition-transform duration-300">
        <div class="flex flex-col items-center text-center">
          <div class="w-16 h-16 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </div>
          <h3 class="text-2xl font-serif font-medium text-[#2a2a2a] mb-3">Please Check Details</h3>
          <p class="text-gray-500 mb-8 font-serif leading-relaxed">Before proceeding, please take a moment to review your cart to ensure all product details and quantities are correct.</p>
          <div class="flex flex-col sm:flex-row gap-4 w-full">
            <button type="button" id="cancel-whatsapp-btn" class="flex-1 py-3.5 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-xl transition-colors">Review Bag</button>
            <button type="button" id="confirm-whatsapp-btn" class="flex-1 py-3.5 px-4 bg-[#25D366] hover:bg-[#20bd5a] text-white font-medium rounded-xl transition-colors shadow-lg shadow-[#25D366]/20">Proceed</button>
          </div>
        </div>
      </div>
    </div>

    @if(!$cart_empty)
    <script>
    (() => {

      /* ─── TOAST ─── */
      const toast       = document.getElementById('toast-notification');
      const toastMsg    = document.getElementById('toast-message');
      const toastTitle  = document.getElementById('toast-title');
      const toastBorder = document.getElementById('toast-border');
      const toastIcon   = document.getElementById('toast-icon');

      function showToast(message, type = 'success') {
        if (!toast) return;
        const isErr = type === 'error' || type === 'warning';
        toastMsg.textContent   = message;
        toastTitle.textContent = isErr ? 'Attention' : 'Success';
        toastBorder.classList.toggle('border-red-500',    isErr);
        toastBorder.classList.toggle('border-[#E97C9D]', !isErr);
        toastIcon.classList.toggle('text-red-500',    isErr);
        toastIcon.classList.toggle('text-[#E97C9D]', !isErr);
        toastIcon.innerHTML = isErr
          ? '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>'
          : '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
        toast.classList.remove('translate-y-24', 'opacity-0');
        setTimeout(() => toast.classList.add('translate-y-24', 'opacity-0'), 2500);
      }

      /* ─── CUSTOM CALENDAR ─── */
      const hiddenInput   = document.getElementById('deadline_date');
      const displayInput  = document.getElementById('deadline_display');
      const calPopup      = document.getElementById('gms-calendar');
      const calMonthLabel = document.getElementById('cal-month-label');
      const calWeekdays   = document.getElementById('cal-weekdays');
      const calDays       = document.getElementById('cal-days');
      const btnPrev       = document.getElementById('cal-prev');
      const btnNext       = document.getElementById('cal-next');

      const MONTHS     = ['January','February','March','April','May','June','July','August','September','October','November','December'];
      const WD_LABELS  = ['Su','Mo','Tu','We','Th','Fr','Sa'];

      const today = new Date();
      today.setHours(0, 0, 0, 0);

      let viewYear     = today.getFullYear();
      let viewMonth    = today.getMonth();
      let selectedDate = null;

      /* Build weekday header row once — always 7 items, always aligned */
      WD_LABELS.forEach(d => {
        const el = document.createElement('div');
        el.className   = 'gms-cal-wd';
        el.textContent = d;
        calWeekdays.appendChild(el);
      });

      function pad(n) { return String(n).padStart(2, '0'); }

      function renderMonth() {
        calMonthLabel.textContent = MONTHS[viewMonth] + ' ' + viewYear;
        calDays.innerHTML = '';

        /* Day of week the 1st falls on (0 = Sun) */
        const firstDow    = new Date(viewYear, viewMonth, 1).getDay();
        const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

        /* Leading empty cells to align day 1 under its weekday column */
        for (let i = 0; i < firstDow; i++) {
          const blank = document.createElement('div');
          blank.className = 'gms-cal-day empty';
          calDays.appendChild(blank);
        }

        /* One div per day — grid handles the 7-per-row wrapping automatically */
        for (let d = 1; d <= daysInMonth; d++) {
          const cellDate = new Date(viewYear, viewMonth, d);
          const el       = document.createElement('div');
          el.className   = 'gms-cal-day';
          el.textContent = d;

          const isPast     = cellDate < today;
          const isToday    = cellDate.getTime() === today.getTime();
          const isSelected = selectedDate && cellDate.getTime() === selectedDate.getTime();

          if (isPast)     el.classList.add('disabled');
          if (isToday)    el.classList.add('today');
          if (isSelected) el.classList.add('selected');

          if (!isPast) {
            el.addEventListener('click', () => {
              selectedDate = cellDate;
              const yyyy = cellDate.getFullYear();
              const mm   = pad(cellDate.getMonth() + 1);
              const dd   = pad(cellDate.getDate());
              hiddenInput.value  = `${yyyy}-${mm}-${dd}`;
              displayInput.value = cellDate.toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' });
              closeCalendar();
            });
          }

          calDays.appendChild(el);
        }
      }

      function openCalendar()  { calPopup.classList.add('open');    renderMonth(); }
      function closeCalendar() { calPopup.classList.remove('open'); }

      displayInput.addEventListener('click', e => {
        e.stopPropagation();
        calPopup.classList.contains('open') ? closeCalendar() : openCalendar();
      });

      btnPrev.addEventListener('click', e => {
        e.stopPropagation();
        if (--viewMonth < 0) { viewMonth = 11; viewYear--; }
        renderMonth();
      });

      btnNext.addEventListener('click', e => {
        e.stopPropagation();
        if (++viewMonth > 11) { viewMonth = 0; viewYear++; }
        renderMonth();
      });

      calPopup.addEventListener('click',    e => e.stopPropagation());
      document.addEventListener('click',    () => closeCalendar());

      /* ─── QTY VALIDATION ─── */
      document.querySelectorAll('.qty-input').forEach(input => {
        input.addEventListener('change', function () {
          let value     = parseInt(this.value, 10) || 1;
          const stock   = parseInt(this.dataset.stock, 10);
          if (value < 1) value = 1;
          if (!isNaN(stock) && value > stock) {
            value = stock;
            showToast(`Only ${stock} pcs available in stock.`, 'error');
          }
          this.value = value;
        });
      });

      /* ─── UPDATE CART ─── */
      const form      = document.getElementById('cart-form');
      const updateBtn = document.getElementById('update-cart-btn');
      if (updateBtn && form) {
        updateBtn.addEventListener('click', e => {
          e.preventDefault();
          const fd = new FormData(form);
          fd.append('update_cart', 'Update cart');
          fetch(form.action, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => { if (!r.ok) throw new Error(); return r.text(); })
            .then(() => { showToast('Quantity updated successfully'); setTimeout(() => location.reload(), 500); })
            .catch(console.error);
        });
      }

      /* ─── WHATSAPP CHECKOUT ─── */
      const whatsappBtn  = document.getElementById('whatsapp-checkout-btn');
      const warningModal = document.getElementById('whatsapp-warning-modal');
      const cancelBtn    = document.getElementById('cancel-whatsapp-btn');
      const confirmBtn   = document.getElementById('confirm-whatsapp-btn');

      const modalInner = () => warningModal.querySelector('div');

      function openModal() {
        warningModal.classList.remove('hidden');
        requestAnimationFrame(() => {
          warningModal.classList.remove('opacity-0');
          modalInner().classList.replace('scale-95', 'scale-100');
        });
      }
      function closeModal() {
        warningModal.classList.add('opacity-0');
        modalInner().classList.replace('scale-100', 'scale-95');
        setTimeout(() => warningModal.classList.add('hidden'), 300);
      }

      whatsappBtn.addEventListener('click', e => {
        e.preventDefault();
        if (!hiddenInput.value) {
          showToast('Please select a deadline before checking out.', 'error');
          displayInput.click();
          return;
        }
        openModal();
      });

      cancelBtn.addEventListener('click',  closeModal);

      confirmBtn.addEventListener('click', () => {
        const baseUrl    = whatsappBtn.dataset.baseUrl;
        const dateObj    = new Date(hiddenInput.value);
        const formatted  = !isNaN(dateObj)
          ? dateObj.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' })
          : hiddenInput.value;
        closeModal();
        window.open(baseUrl + encodeURIComponent('\n\nDeadline: ' + formatted), '_blank');
      });

      /* ─── REMOVE ITEM ─── */
      document.querySelectorAll('.remove-cart-item').forEach(btn => {
        btn.addEventListener('click', function () {
          const itemKey = this.dataset.itemKey;
          const row     = this.closest('.cart-item-row');
          if (row) { row.style.opacity = '0.5'; row.style.pointerEvents = 'none'; }
          const fd = new FormData();
          fd.append('action',        'gms_remove_cart_item');
          fd.append('cart_item_key', itemKey);
          fd.append('nonce',         '{{ wp_create_nonce('gms_cart_nonce') }}');
          fetch('{{ admin_url('admin-ajax.php') }}', { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(r => r.json())
            .then(result => {
              if (!result.success) {
                if (row) { row.style.opacity = '1'; row.style.pointerEvents = 'auto'; }
                showToast(result.data?.message || 'Failed to remove product.', 'error');
                return;
              }
              showToast('Product removed successfully');
              setTimeout(() => location.reload(), 400);
            })
            .catch(err => {
              console.error(err);
              if (row) { row.style.opacity = '1'; row.style.pointerEvents = 'auto'; }
            });
        });
      });

      /* ─── CLEAR CART ─── */
      const clearBtn = document.getElementById('clear-cart-btn');
      if (clearBtn) {
        clearBtn.addEventListener('click', () => {
          if (!confirm('Are you sure you want to clear your entire bag?')) return;
          const fd = new FormData();
          fd.append('action', 'gms_clear_cart');
          fd.append('nonce',  '{{ wp_create_nonce('gms_cart_nonce') }}');
          fetch('{{ admin_url('admin-ajax.php') }}', { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(r => r.json())
            .then(result => {
              if (!result.success) { showToast(result.data?.message || 'Failed to clear bag.', 'error'); return; }
              showToast('Bag cleared successfully');
              setTimeout(() => location.reload(), 400);
            })
            .catch(console.error);
        });
      }

    })();
    </script>
    @endif
  </section>
@endsection

<style>
  .woocommerce-page img { height: 100% !important; }
</style>