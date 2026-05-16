{{-- Header — Sacred Handmade · Premium Editorial · Pure Tailwind + Sage --}}

@once
  @push('head')
    <meta name="description" content="Discover beautifully crafted idols and spiritual décor at Gifts Made Simple. Shop our Divine Collection for unique, handcrafted, and personalized gifts perfect for any occasion.">
    <meta name="keywords" content="gifts, handcrafted idols, spiritual decor, custom gifts, personalized gifts, Divine Collection, online gift shop, Gifts Made Simple">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
    <style>
      .font-cormorant { font-family: 'Cormorant Garamond', serif !important; }
      .font-dm        { font-family: 'DM Sans', sans-serif !important; }

      /* Scroll shrink transition */
      #site-header { transition: padding .35s ease, box-shadow .35s ease, background .35s ease; }
      #site-header.hd-scrolled {
        padding-top: 4px !important;
        padding-bottom: 4px !important;
        background: rgba(255,248,246,0.96) !important;
        box-shadow: 0 2px 24px rgba(233,124,157,0.10);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
      }

      /* Mobile menu open: no scroll on body */
      body.hd-locked { overflow: hidden; }

      /* Mobile menu fade-in */
      #hd-mobile-menu {
        transition: opacity .35s ease, transform .35s cubic-bezier(.22,1,.36,1);
        transform: translateY(-12px);
        opacity: 0;
        pointer-events: none;
      }
      #hd-mobile-menu.hd-open {
        transform: translateY(0);
        opacity: 1;
        pointer-events: auto;
      }

      /* Nav link active/hover underline */
      .hd-nav-link {
        position: relative;
      }
      .hd-nav-link::after {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 0; right: 100%;
        height: 1px;
        background: #e97c9d;
        transition: right .3s cubic-bezier(.22,1,.36,1);
      }
      .hd-nav-link:hover::after,
      .hd-nav-link.hd-active::after { right: 0; }
    </style>
  @endpush
@endonce

@php
  $accountUrl = home_url('/my-account/');
  $currentRequestPath = $GLOBALS['wp']->request ?? '';
  $currentPageUrl = $currentRequestPath !== ''
    ? home_url(user_trailingslashit($currentRequestPath))
    : home_url('/');
  $logoutUrl = wp_logout_url($currentPageUrl);
  $headerUser = is_user_logged_in() ? wp_get_current_user() : null;
  $headerAccountName = $headerUser
    ? ($headerUser->display_name ?: $headerUser->user_login)
    : '';
  $isShopPage = (function_exists('is_shop') && is_shop()) || is_page('shop');
  $isAnyProductCategory = function_exists('is_product_category') && is_product_category();
  $isDivineCollectionPage = function_exists('is_product_category') && is_product_category('divine-collection');
  $isFeaturedIdolsPage = function_exists('is_product_category') && is_product_category('featured-idols');
  $isShopMenuActive = $isShopPage || $isAnyProductCategory;
@endphp

{{-- ── MAIN HEADER ── --}}
<header id="site-header"
  class="sticky top-0 z-[100] w-full bg-[#FFF8F6] !py-2 md:!py-1 !m-0 !px-0 !box-border"
  style="border-bottom: 1px solid #f0d6df;">

  <div class="mx-auto !flex w-full max-w-[1600px] !flex-row !items-center !justify-between !px-6 lg:!px-8 !m-0 !box-border">

    {{-- ── LOGO ── --}}
    <div class="!flex flex-1 !justify-start">
      <a href="{{ home_url('/') }}"
         class="group !flex-shrink-0 !no-underline !m-0 !p-0"
         aria-label="Gifts Made Simple — Home">
        <img
          src="@asset('resources/images/gifts_logo.png')"
          alt="Gifts Made Simple"
          class="mix-blend-multiply !w-40 md:!w-48 !h-auto transition-all duration-500 ease-[cubic-bezier(.22,1,.36,1)]
                  !m-0 !p-0"
        >
      </a>
    </div>

    {{-- ── DESKTOP NAV ── --}}
    <nav class="hidden !items-center !justify-center gap-8 md:!flex !m-0 !p-0" aria-label="Primary navigation">

      <a href="{{ home_url('/') }}"
         class="hd-nav-link font-dm text-[11px] font-medium uppercase tracking-[0.24em] text-[#3a2830]
                !no-underline transition-colors duration-200 hover:text-[#e97c9d] !m-0 !p-0 !leading-normal
                {{ is_front_page() ? 'hd-active text-[#e97c9d]' : '' }}">
        Home
      </a>

      <div class="group/shop relative !m-0 !p-0">
        <a href="{{ home_url('/shop') }}"
           class="hd-nav-link font-dm text-[11px] font-medium uppercase tracking-[0.24em] text-[#3a2830]
                  !no-underline transition-colors duration-200 hover:text-[#e97c9d] !m-0 !p-0 !leading-normal flex items-center gap-1.5
                  {{ $isShopMenuActive ? 'hd-active text-[#e97c9d]' : '' }}">
          Shop
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" 
               class="h-3 w-3 transition-transform duration-300 group-hover/shop:rotate-180 group-hover/shop:text-[#e97c9d] {{ $isAnyProductCategory ? 'rotate-180 text-[#e97c9d]' : 'text-[#b09aa2]' }}">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
          </svg>
        </a>

        {{-- Dropdown Menu --}}
        <div class="absolute left-1/2 top-full z-[120] pt-4 w-56 -translate-x-1/2 transform opacity-0 pointer-events-none transition-all duration-300 group-hover/shop:opacity-100 group-hover/shop:pointer-events-auto">
          <div class="rounded-2xl border border-[#f0d6df] bg-white p-2 shadow-[0_12px_40px_rgba(233,124,157,0.12)]">
            <a href="{{ home_url('/product-category/divine-collection') }}"
               class="block rounded-xl px-4 py-3 font-dm text-[10px] font-medium uppercase tracking-[0.2em] !no-underline transition-all hover:bg-[#fff5f8] hover:text-[#e97c9d] {{ $isDivineCollectionPage ? 'bg-[#fff5f8] text-[#e97c9d] shadow-[inset_0_0_0_1px_rgba(233,124,157,0.14)]' : 'text-[#6b5460]' }}"
               aria-current="{{ $isDivineCollectionPage ? 'page' : 'false' }}">
              Divine Collection
            </a>
            <a href="{{ home_url('/product-category/featured-idols') }}"
               class="block rounded-xl px-4 py-3 font-dm text-[10px] font-medium uppercase tracking-[0.2em] !no-underline transition-all hover:bg-[#fff5f8] hover:text-[#e97c9d] {{ $isFeaturedIdolsPage ? 'bg-[#fff5f8] text-[#e97c9d] shadow-[inset_0_0_0_1px_rgba(233,124,157,0.14)]' : 'text-[#6b5460]' }}"
               aria-current="{{ $isFeaturedIdolsPage ? 'page' : 'false' }}">
              Featured Idols
            </a>
          </div>
        </div>
      </div>

      <a href="{{ home_url('/contact-us') }}"
         class="hd-nav-link font-dm text-[11px] font-medium uppercase tracking-[0.24em] text-[#3a2830]
                !no-underline transition-colors duration-200 hover:text-[#e97c9d] !m-0 !p-0 !leading-normal
                {{ is_page('contact-us') ? 'hd-active text-[#e97c9d]' : '' }}">
        Contact
      </a>
    </nav>

    {{-- ── RIGHT ACTIONS ── --}}
    <div class="!flex flex-1 !items-center !justify-end gap-3 md:gap-4 !m-0 !p-0">

      {{-- Account / Login Icon --}}
      @if(is_user_logged_in())
        <div class="group/account relative !flex !items-center !m-0 !p-0">
          <div class="invisible absolute left-1/2 top-full z-10 hidden -translate-x-1/2 translate-y-2 pt-2 opacity-0 transition-all duration-300
                      pointer-events-none md:block group-hover/account:visible group-hover/account:translate-y-0
                      group-hover/account:opacity-100 group-hover/account:pointer-events-auto group-focus-within/account:visible
                      group-focus-within/account:translate-y-0 group-focus-within/account:opacity-100
                      group-focus-within/account:pointer-events-auto">
            <div class="relative">
              <span aria-hidden="true"
                    class="pointer-events-none absolute -top-[9px] left-1/2 -translate-x-1/2 font-dm text-[13px] leading-none text-[#d7a8b7]">^</span>
              <a href="{{ $logoutUrl }}"
                 data-logout-redirect="{{ $currentPageUrl }}"
                 class="gms-logout-trigger flex min-w-[108px] !items-center !justify-center whitespace-nowrap rounded-full border border-[#f0d6df]
                        bg-white px-5 py-2 font-dm text-[10px] font-medium uppercase tracking-[0.2em] text-[#6b5460]
                        shadow-[0_8px_24px_rgba(233,124,157,0.14)]
                        transition-all duration-300 !no-underline hover:border-[#e97c9d] hover:text-[#e97c9d]"
                 aria-label="Log out">
                Log Out
              </a>
            </div>
          </div>

          <a href="{{ $accountUrl }}"
             class="relative z-20 !flex h-10 w-10 items-center justify-center rounded-full
                    border border-[#f0d6df] bg-white text-[#6b5460] shadow-[0_2px_10px_rgba(233,124,157,0.08)]
                    transition-all duration-300 !no-underline !m-0 !p-0 !box-border !leading-none !flex-shrink-0
                    hover:border-[#e97c9d] hover:text-[#e97c9d] hover:shadow-[0_4px_16px_rgba(233,124,157,0.18)]"
             aria-label="My Profile"
             title="{{ $headerAccountName }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-[18px] w-[18px]"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
          </a>
        </div>
      @else
        <div class="group/account relative !flex !items-center !m-0 !p-0">
          <div class="invisible absolute left-1/2 top-full z-10 hidden -translate-x-1/2 translate-y-2 pt-2 opacity-0 transition-all duration-300
                      pointer-events-none md:block group-hover/account:visible group-hover/account:translate-y-0
                      group-hover/account:opacity-100 group-hover/account:pointer-events-auto group-focus-within/account:visible
                      group-focus-within/account:translate-y-0 group-focus-within/account:opacity-100
                      group-focus-within/account:pointer-events-auto">
            <div class="relative">
              <span aria-hidden="true"
                    class="pointer-events-none absolute -top-[9px] left-1/2 -translate-x-1/2 font-dm text-[13px] leading-none text-[#d7a8b7]">^</span>
              <button type="button"
                      class="open-auth-modal flex min-w-[108px] items-center justify-center whitespace-nowrap rounded-full
                             border border-[#f0d6df] bg-white px-5 py-2 font-dm text-[10px] font-medium uppercase
                             tracking-[0.2em] text-[#6b5460]
                             shadow-[0_8px_24px_rgba(233,124,157,0.14)] transition-all duration-300
                             !m-0 !box-border !leading-none hover:border-[#e97c9d] hover:text-[#e97c9d] cursor-pointer"
                      aria-label="Log in">
                Log In
              </button>
            </div>
          </div>

          <button type="button"
                  class="open-auth-modal relative z-20 !flex h-10 w-10 items-center justify-center rounded-full
                         border border-[#f0d6df] bg-white text-[#6b5460] shadow-[0_2px_10px_rgba(233,124,157,0.08)]
                         transition-all duration-300 !no-underline !m-0 !p-0 !box-border !leading-none !flex-shrink-0 cursor-pointer
                         hover:border-[#e97c9d] hover:text-[#e97c9d] hover:shadow-[0_4px_16px_rgba(233,124,157,0.18)]"
                  aria-label="Login / Sign Up">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-[18px] w-[18px]"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
          </button>
        </div>
      @endif

      {{-- Cart icon --}}
      <a href="{{ wc_get_cart_url() }}"
         class="group/cart relative !flex h-10 w-10 items-center justify-center rounded-full
                border border-[#f0d6df] bg-white text-[#6b5460]
                shadow-[0_2px_10px_rgba(233,124,157,0.08)]
                transition-all duration-300 !no-underline !m-0 !p-0 !box-border !leading-none !flex-shrink-0
                hover:border-[#e97c9d] hover:text-[#e97c9d]
                hover:shadow-[0_4px_16px_rgba(233,124,157,0.18)]"
         aria-label="Cart">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
             stroke-width="1.8" stroke="currentColor" class="h-[18px] w-[18px]">
          <path stroke-linecap="round" stroke-linejoin="round"
                d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
        </svg>
        @if(function_exists('WC') && WC()->cart && count(WC()->cart->get_cart()) > 0)
          <span class="absolute -right-1 -top-1 flex h-[18px] w-[18px] items-center justify-center
                       rounded-full bg-[#e97c9d] font-dm text-[9px] font-medium text-white !m-0 !p-0 !leading-none">
            {{ count(WC()->cart->get_cart()) }}
          </span>
        @endif
      </a>

      {{-- WhatsApp CTA (Desktop only) --}}
      <a href="https://wa.me/918886112328"
         target="_blank" rel="noopener"
         class="group/wa hidden md:!inline-flex items-center gap-2 rounded-full border border-[#f0d6df] bg-white
                !px-5 !py-2.5 font-dm text-[10px] font-medium uppercase tracking-[0.22em] text-[#3a2830]
                shadow-[0_2px_10px_rgba(233,124,157,0.08)]
                transition-all duration-300 !no-underline !m-0 !box-border !leading-none !flex-shrink-0
                hover:border-[#25D366] hover:text-[#25D366]
                hover:shadow-[0_4px_16px_rgba(37,211,102,0.14)]">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
             class="h-[14px] w-[14px] transition-transform duration-300 group-hover/wa:scale-110">
          <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.405-.883-.733-1.48-1.638-1.653-1.935-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.885-9.885 9.885m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
        </svg>
        <span>Enquire</span>
      </a>

      {{-- Hamburger --}}
      <button id="hd-hamburger"
        class="!flex md:!hidden !h-10 !w-10 cursor-pointer !items-center !justify-center rounded-full !flex-shrink-0
               border border-[#f0d6df] bg-white text-[#3a2830] transition-all duration-300 !m-0 !p-0 !box-border !leading-none 
               hover:border-[#e97c9d] hover:text-[#e97c9d] focus:outline-none"
        aria-label="Open menu" aria-expanded="false">
        <svg id="hd-icon-open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
             stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/>
        </svg>
      </button>

    </div>
  </div>
</header>

{{-- ── MOBILE FULLSCREEN MENU ── --}}
<div id="hd-mobile-menu"
     class="fixed inset-0 z-[110] hidden flex-col items-center justify-center bg-[#FFF8F6]"
     aria-hidden="true">

  {{-- Dot-grid atmosphere --}}
  <div class="pointer-events-none absolute inset-0"
       style="background-image:radial-gradient(circle,rgba(233,124,157,0.10) 1px,transparent 1px);background-size:32px 32px;"></div>

  {{-- Ambient glow --}}
  <div class="pointer-events-none absolute top-0 left-1/2 h-64 w-64 -translate-x-1/2 -translate-y-1/4 rounded-full"
       style="background:radial-gradient(ellipse,rgba(233,124,157,0.14) 0%,transparent 70%);"></div>

  {{-- Close button --}}
  <button id="hd-close"
    class="absolute right-6 top-6 flex h-11 w-11 cursor-pointer items-center justify-center rounded-full
           border border-[#f0d6df] bg-white text-[#6b5460] shadow-[0_4px_14px_rgba(233,124,157,0.10)]
           transition-all duration-300 hover:border-[#e97c9d] hover:text-[#e97c9d] focus:outline-none !m-0 !p-0 !box-border !leading-none"
    aria-label="Close menu">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
         stroke-width="2" stroke="currentColor" class="h-5 w-5">
      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
    </svg>
  </button>

  {{-- Mobile logo --}}
  <a href="{{ home_url('/') }}" class="relative z-10 !mb-12 !mt-0 !p-0 !no-underline">
    <img
      src="@asset('resources/images/gifts_logo.png')"
      alt="Gifts Made Simple"
      class="!mix-blend-multiply !w-40 md:!w-48 !h-auto !m-0 !p-0"
    >
  </a>

  {{-- Mobile nav links --}}
  <nav class="relative z-10 flex flex-col items-center gap-1 !m-0 !p-0" aria-label="Mobile navigation">

    {{-- Separator label --}}
    <p class="font-dm mb-5 text-[9px] font-medium uppercase tracking-[0.32em] text-[#d4b8c0] !m-0 !p-0 !leading-normal">Navigation</p>

    <a href="{{ home_url('/') }}"
       class="font-cormorant block !py-3 text-[36px] font-medium leading-none tracking-[0.02em] !no-underline !m-0 !px-0
              transition-colors duration-200
              {{ is_front_page() ? 'text-[#e97c9d]' : 'text-[#1e1118] hover:text-[#e97c9d]' }}">
      Home
    </a>

    <div class="flex flex-col items-center !m-0 !p-0">
      <button id="hd-mobile-shop-toggle" class="group flex cursor-pointer items-center justify-center gap-2 border-none bg-transparent !m-0 !p-0 !py-3 focus:outline-none">
        <span class="font-cormorant text-[36px] font-medium leading-none tracking-[0.02em] transition-colors duration-200 {{ $isShopMenuActive ? 'text-[#e97c9d]' : 'text-[#1e1118] group-hover:text-[#e97c9d]' }}">
          Shop
        </span>
        <svg id="hd-mobile-shop-arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-6 w-6 transition-transform duration-300 group-hover:text-[#e97c9d] {{ $isAnyProductCategory ? 'rotate-180 text-[#e97c9d]' : 'text-[#b09aa2]' }}">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
        </svg>
      </button>
      <div id="hd-mobile-shop-submenu" class="{{ $isAnyProductCategory ? 'flex' : 'hidden' }} flex-col items-center gap-3 mt-1 mb-6 rounded-2xl border border-[#f0d6df]/50 bg-white/60 px-6 py-4 shadow-[0_4px_20px_rgba(233,124,157,0.05)] backdrop-blur-sm">
        <a href="{{ home_url('/shop') }}" class="font-dm text-[11px] font-medium uppercase tracking-[0.2em] !no-underline transition-colors hover:text-[#e97c9d] {{ $isShopPage ? 'text-[#e97c9d]' : 'text-[#846b76]' }}" aria-current="{{ $isShopPage ? 'page' : 'false' }}">
          All Idols
        </a>
        <span class="block h-px w-8 bg-[#f0d6df]"></span>
        <a href="{{ home_url('/product-category/divine-collection') }}" class="font-dm text-[11px] font-medium uppercase tracking-[0.2em] !no-underline transition-colors hover:text-[#e97c9d] {{ $isDivineCollectionPage ? 'text-[#e97c9d]' : 'text-[#846b76]' }}" aria-current="{{ $isDivineCollectionPage ? 'page' : 'false' }}">
          Divine Collection
        </a>
        <span class="block h-px w-8 bg-[#f0d6df]"></span>
        <a href="{{ home_url('/product-category/featured-idols') }}" class="font-dm text-[11px] font-medium uppercase tracking-[0.2em] !no-underline transition-colors hover:text-[#e97c9d] {{ $isFeaturedIdolsPage ? 'text-[#e97c9d]' : 'text-[#846b76]' }}" aria-current="{{ $isFeaturedIdolsPage ? 'page' : 'false' }}">
          Featured Idols
        </a>
      </div>
    </div>

    @if(is_user_logged_in())
      <a href="{{ $accountUrl }}"
         class="font-cormorant block !py-3 text-[36px] font-medium leading-none tracking-[0.02em] !no-underline !m-0 !px-0
                transition-colors duration-200 text-[#1e1118] hover:text-[#e97c9d]">
        Profile
      </a>
    @else
      <button class="open-auth-modal font-cormorant block !py-3 text-[36px] font-medium leading-none tracking-[0.02em] !no-underline !m-0 !px-0 border-none bg-transparent cursor-pointer transition-colors duration-200 text-[#1e1118] hover:text-[#e97c9d]">
        Login / Sign Up
      </button>
    @endif

    <a href="{{ wc_get_cart_url() }}"
       class="font-cormorant block !py-3 text-[36px] font-medium leading-none tracking-[0.02em] !no-underline !m-0 !px-0
              transition-colors duration-200
              {{ function_exists('is_cart') && is_cart() ? 'text-[#e97c9d]' : 'text-[#1e1118] hover:text-[#e97c9d]' }}">
      Cart
      @if(function_exists('WC') && WC()->cart && count(WC()->cart->get_cart()) > 0)
        <em class="font-cormorant text-[22px] italic text-[#e97c9d]">({{ count(WC()->cart->get_cart()) }})</em>
      @endif
    </a>

  </nav>

  {{-- WhatsApp mobile CTA --}}
  <a href="https://wa.me/918886112328"
     target="_blank" rel="noopener"
     class="relative z-10 mt-12 inline-flex items-center gap-3 rounded-full
            border border-[#f0d6df] bg-white !px-8 !py-3.5
            font-dm text-[10px] font-medium uppercase tracking-[0.24em] text-[#3a2830]
            shadow-[0_4px_16px_rgba(233,124,157,0.10)]
            transition-all duration-300 !no-underline !m-0 !box-border !leading-none
            hover:border-[#25D366] hover:text-[#25D366]">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
      <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.405-.883-.733-1.48-1.638-1.653-1.935-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.885-9.885 9.885m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
    </svg>
    <span>WhatsApp Enquiry</span>
  </a>

  {{-- Bottom tagline --}}
  <p class="relative z-10 !mt-8 font-cormorant text-[13px] font-light italic tracking-[0.04em] text-[#c4a8b0] !m-0 !p-0 !leading-normal">
    Bringing the joy of gifting
  </p>

</div>

{{-- ── AUTH MODAL (LOGIN & SIGNUP) ── --}}
<div id="gms-auth-modal" class="fixed inset-0 z-[200] hidden items-center justify-center overflow-y-auto bg-[#1e1118]/60 px-4 py-4 backdrop-blur-sm opacity-0 transition-opacity duration-300 sm:px-6" aria-hidden="true">
  <div class="relative w-full max-w-sm transform scale-95 rounded-3xl bg-[#FFF8F6] p-6 shadow-2xl transition-transform duration-300 sm:p-8">
    <button id="gms-auth-close" class="absolute right-5 top-5 flex h-8 w-8 items-center justify-center rounded-full bg-white text-[#6b5460] shadow-[0_2px_10px_rgba(233,124,157,0.08)] hover:text-[#e97c9d] hover:border-[#e97c9d] transition-colors cursor-pointer border border-transparent">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
    </button>
    
    {{-- Tabs --}}
    <div class="mb-6 flex border-b border-[#f0d6df]">
      <button id="tab-login" class="flex-1 pb-3 font-dm text-[13px] font-medium uppercase tracking-[0.15em] text-[#e97c9d] border-b-2 border-[#e97c9d] transition-colors cursor-pointer bg-transparent">Login</button>
      <button id="tab-signup" class="flex-1 pb-3 font-dm text-[13px] font-medium uppercase tracking-[0.15em] text-[#b09aa2] border-b-2 border-transparent hover:text-[#6b5460] transition-colors cursor-pointer bg-transparent">Sign Up</button>
    </div>

    {{-- Forms --}}
    <form id="form-login" class="flex flex-col gap-4">
      <div data-auth-primary class="flex flex-col gap-4">
        <input type="text" name="username" placeholder="Username or Email" required class="w-full rounded-xl border border-[#f0d6df] px-4 py-3 font-dm text-[14px] outline-none focus:border-[#e97c9d] focus:ring-1 focus:ring-[#e97c9d] transition-all bg-white text-[#3a2830]">
        <div class="relative w-full">
  <input type="password" name="password" placeholder="Password" required class="w-full rounded-xl border border-[#f0d6df] px-4 py-3 pr-11 font-dm text-[14px] outline-none focus:border-[#e97c9d] focus:ring-1 focus:ring-[#e97c9d] transition-all bg-white text-[#3a2830]">
  <button type="button" tabindex="-1" aria-label="Toggle password visibility" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;padding:4px;cursor:pointer;color:#b09aa2;display:flex;align-items:center;line-height:0;" onmouseenter="this.style.color='#e97c9d'" onmouseleave="this.style.color='#b09aa2'" onclick="var i=this.previousElementSibling;var s=i.type==='text';i.type=s?'password':'text';this.querySelector('.ey-s').style.display=s?'block':'none';this.querySelector('.ey-h').style.display=s?'none':'block';">
    <svg class="ey-s" style="display:block;width:18px;height:18px;flex-shrink:0;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
    <svg class="ey-h" style="display:none;width:18px;height:18px;flex-shrink:0;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" /></svg>
  </button>
</div>
      </div>
      <div data-otp-group class="hidden flex-col gap-4">
        <input type="text" name="otp" placeholder="6-digit OTP" class="w-full rounded-xl border border-[#f0d6df] px-4 py-3 font-dm text-[14px] outline-none focus:border-[#e97c9d] focus:ring-1 focus:ring-[#e97c9d] transition-all bg-white text-[#3a2830]" maxlength="6">
        <input type="hidden" name="token" value="">
        <input type="hidden" name="user_id" value="">
        <input type="hidden" name="otp_context" value="login">
        <div data-otp-timer class="text-center font-dm text-[12px] text-[#e97c9d] font-medium hidden"></div>
      </div>
      <button type="submit" data-default-label="Log In" class="mt-2 w-full rounded-full bg-[#e97c9d] px-8 py-3.5 font-dm text-[11px] font-medium uppercase tracking-[0.2em] text-white transition-all hover:bg-[#d86a8b] hover:shadow-[0_4px_16px_rgba(233,124,157,0.3)] cursor-pointer">Log In</button>
      <div class="auth-message text-center font-dm text-[12px] mt-2"></div>
    </form>

    <form id="form-signup" class="hidden flex-col gap-4">
      <div data-auth-primary class="flex flex-col gap-4">
        <input type="text" name="full_name" placeholder="Full Name" required class="w-full rounded-xl border border-[#f0d6df] px-4 py-3 font-dm text-[14px] outline-none focus:border-[#e97c9d] focus:ring-1 focus:ring-[#e97c9d] transition-all bg-white text-[#3a2830]">
        <input type="text" name="username" placeholder="Choose a Username" required class="w-full rounded-xl border border-[#f0d6df] px-4 py-3 font-dm text-[14px] outline-none focus:border-[#e97c9d] focus:ring-1 focus:ring-[#e97c9d] transition-all bg-white text-[#3a2830]">
        <input type="email" name="email" placeholder="Email Address" required class="w-full rounded-xl border border-[#f0d6df] px-4 py-3 font-dm text-[14px] outline-none focus:border-[#e97c9d] focus:ring-1 focus:ring-[#e97c9d] transition-all bg-white text-[#3a2830]">
        <div class="relative w-full">
  <input type="password" name="password" placeholder="Choose a Password" required class="w-full rounded-xl border border-[#f0d6df] px-4 py-3 pr-11 font-dm text-[14px] outline-none focus:border-[#e97c9d] focus:ring-1 focus:ring-[#e97c9d] transition-all bg-white text-[#3a2830]">
  <button type="button" tabindex="-1" aria-label="Toggle password visibility" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;padding:4px;cursor:pointer;color:#b09aa2;display:flex;align-items:center;line-height:0;" onmouseenter="this.style.color='#e97c9d'" onmouseleave="this.style.color='#b09aa2'" onclick="var i=this.previousElementSibling;var s=i.type==='text';i.type=s?'password':'text';this.querySelector('.ey-s').style.display=s?'block':'none';this.querySelector('.ey-h').style.display=s?'none':'block';">
    <svg class="ey-s" style="display:block;width:18px;height:18px;flex-shrink:0;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
    <svg class="ey-h" style="display:none;width:18px;height:18px;flex-shrink:0;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" /></svg>
  </button>
</div>
      </div>
      <div data-otp-group class="hidden flex-col gap-4">
        <input type="text" name="otp" placeholder="6-digit OTP" class="w-full rounded-xl border border-[#f0d6df] px-4 py-3 font-dm text-[14px] outline-none focus:border-[#e97c9d] focus:ring-1 focus:ring-[#e97c9d] transition-all bg-white text-[#3a2830]" maxlength="6">
        <input type="hidden" name="token" value="">
        <input type="hidden" name="user_id" value="">
        <input type="hidden" name="otp_context" value="signup">
        <div data-otp-timer class="text-center font-dm text-[12px] text-[#e97c9d] font-medium hidden"></div>
      </div>
      <button type="submit" data-default-label="Sign Up" class="mt-2 w-full rounded-full bg-[#e97c9d] px-8 py-3.5 font-dm text-[11px] font-medium uppercase tracking-[0.2em] text-white transition-all hover:bg-[#d86a8b] hover:shadow-[0_4px_16px_rgba(233,124,157,0.3)] cursor-pointer">Sign Up</button>
      <div class="auth-message text-center font-dm text-[12px] mt-2"></div>
    </form>
  </div>
</div>

{{-- Logout Confirm Modal --}}
<div id="gms-logout-modal" class="fixed inset-0 z-[210] hidden items-center justify-center overflow-y-auto bg-[#1e1118]/60 px-4 py-4 backdrop-blur-sm opacity-0 transition-opacity duration-300 sm:px-6" aria-hidden="true">
  <div class="relative w-full max-w-sm transform scale-95 rounded-3xl bg-[#FFF8F6] p-6 shadow-2xl transition-transform duration-300 sm:p-8">
    <button id="gms-logout-close" type="button" class="absolute right-5 top-5 flex h-8 w-8 items-center justify-center rounded-full border border-transparent bg-white text-[#6b5460] shadow-[0_2px_10px_rgba(233,124,157,0.08)] transition-colors cursor-pointer hover:border-[#e97c9d] hover:text-[#e97c9d]" aria-label="Close logout popup">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
    </button>

    <p class="font-dm text-[11px] font-medium uppercase tracking-[0.22em] text-[#d19aac]">Confirm Logout</p>
    <h3 class="mt-4 font-cormorant text-[34px] leading-[0.96] text-[#2c1821]">Log out now?</h3>
    <p class="mt-4 font-dm text-[14px] leading-7 text-[#6f5963]">
      You will be signed out from your account on this device. You can log back in anytime.
    </p>

    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
      <button id="gms-logout-confirm" type="button" class="inline-flex items-center justify-center rounded-full bg-[#e97c9d] px-6 py-3 font-dm text-[11px] font-medium uppercase tracking-[0.22em] text-white transition-all duration-300 hover:bg-[#d86a8b] hover:shadow-[0_10px_24px_rgba(233,124,157,0.24)] cursor-pointer">
        Log Out
      </button>
      <button id="gms-logout-cancel" type="button" class="inline-flex items-center justify-center rounded-full border border-[#f0d6df] bg-white px-6 py-3 font-dm text-[11px] font-medium uppercase tracking-[0.22em] text-[#3a2830] transition-all duration-300 hover:border-[#e97c9d] hover:text-[#e97c9d] cursor-pointer">
        Cancel
      </button>
    </div>

    <div id="gms-logout-message" class="mt-4 font-dm text-[12px] text-[#b09aa2]"></div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var header    = document.getElementById('site-header');
  var hamburger = document.getElementById('hd-hamburger');
  var closeBtn  = document.getElementById('hd-close');
  var menu      = document.getElementById('hd-mobile-menu');

  // ── Scroll shrink ──
  function onScroll() {
    if (window.scrollY > 40) {
      header.classList.add('hd-scrolled');
    } else {
      header.classList.remove('hd-scrolled');
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // ── Mobile menu open ──
  function openMenu() {
    if (!menu || menu.classList.contains('hd-open')) return;
    menu.classList.remove('hidden');
    menu.classList.add('flex');
    requestAnimationFrame(function () {
      menu.classList.add('hd-open');
    });
    menu.setAttribute('aria-hidden', 'false');
    hamburger.setAttribute('aria-expanded', 'true');
    document.body.classList.add('hd-locked');
  }

  function closeMenu() {
    if (!menu || !menu.classList.contains('hd-open')) return;
    menu.classList.remove('hd-open');
    menu.setAttribute('aria-hidden', 'true');
    hamburger.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('hd-locked');
    menu.addEventListener('transitionend', function handler() {
      menu.classList.remove('flex');
      menu.classList.add('hidden');
      menu.removeEventListener('transitionend', handler);
    });
  }

  hamburger && hamburger.addEventListener('click', openMenu);
  closeBtn  && closeBtn.addEventListener('click', closeMenu);

  // Close on Escape
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeMenu();
    if (e.key === 'Escape' && authModal && !authModal.classList.contains('hidden')) closeAuthModal();
    if (e.key === 'Escape' && logoutModal && !logoutModal.classList.contains('hidden')) closeLogoutModal();
  });

  // Mobile Shop Submenu Toggle
  var mobileShopToggle  = document.getElementById('hd-mobile-shop-toggle');
  var mobileShopSubmenu = document.getElementById('hd-mobile-shop-submenu');
  var mobileShopArrow   = document.getElementById('hd-mobile-shop-arrow');

  if (mobileShopToggle && mobileShopSubmenu && mobileShopArrow) {
    mobileShopToggle.addEventListener('click', function () {
      if (mobileShopSubmenu.classList.contains('hidden')) {
        mobileShopSubmenu.classList.remove('hidden');
        mobileShopSubmenu.classList.add('flex');
        mobileShopArrow.classList.add('rotate-180');
      } else {
        mobileShopSubmenu.classList.add('hidden');
        mobileShopSubmenu.classList.remove('flex');
        mobileShopArrow.classList.remove('rotate-180');
      }
    });
  }

  // ── AUTH MODAL LOGIC ──
  var authModal = document.getElementById('gms-auth-modal');
  var authClose = document.getElementById('gms-auth-close');
  var openAuthBtns = document.querySelectorAll('.open-auth-modal');
  var tabLogin = document.getElementById('tab-login');
  var tabSignup = document.getElementById('tab-signup');
  var formLogin = document.getElementById('form-login');
  var formSignup = document.getElementById('form-signup');
  var logoutModal = document.getElementById('gms-logout-modal');
  var logoutClose = document.getElementById('gms-logout-close');
  var logoutCancel = document.getElementById('gms-logout-cancel');
  var logoutConfirm = document.getElementById('gms-logout-confirm');
  var logoutMessage = document.getElementById('gms-logout-message');
  var logoutTriggers = document.querySelectorAll('.gms-logout-trigger');
  var pendingLogoutUrl = '';
  var pendingLogoutRedirect = '';
  
  function getPrimaryFields(form) {
    return form ? form.querySelector('[data-auth-primary]') : null;
  }

  function getOtpGroup(form) {
    return form ? form.querySelector('[data-otp-group]') : null;
  }

  function getOtpTimer(form) {
    return form ? form.querySelector('[data-otp-timer]') : null;
  }

  function clearOtpTimer(form) {
    if (form && form.gmsOtpTimerInterval) {
      clearInterval(form.gmsOtpTimerInterval);
      form.gmsOtpTimerInterval = null;
    }
  }

  function resetAuthFormState(form) {
    if (!form) return;

    clearOtpTimer(form);

    var primaryFields = getPrimaryFields(form);
    var otpGroup = getOtpGroup(form);
    var otpInput = form.querySelector('input[name="otp"]');
    var tokenInput = form.querySelector('input[name="token"]');
    var userIdInput = form.querySelector('input[name="user_id"]');
    var otpContextInput = form.querySelector('input[name="otp_context"]');
    var btn = form.querySelector('button[type="submit"]');
    var msgDiv = form.querySelector('.auth-message');
    var timerEl = getOtpTimer(form);

    if (primaryFields) primaryFields.classList.remove('hidden');
    if (otpGroup) {
      otpGroup.classList.add('hidden');
      otpGroup.classList.remove('flex');
    }

    if (otpInput) {
      otpInput.required = false;
      otpInput.value = '';
    }
    if (tokenInput) tokenInput.value = '';
    if (userIdInput) userIdInput.value = '';
    if (otpContextInput) otpContextInput.value = form.id === 'form-signup' ? 'signup' : 'login';

    if (btn) {
      btn.textContent = btn.getAttribute('data-default-label') || btn.textContent;
      btn.disabled = false;
      btn.classList.remove('opacity-70');
    }

    if (msgDiv) {
      msgDiv.textContent = '';
      msgDiv.className = 'auth-message text-center font-dm text-[12px] mt-2';
    }

    if (timerEl) {
      timerEl.classList.add('hidden');
      timerEl.classList.replace('text-red-500', 'text-[#e97c9d]');
      timerEl.textContent = '';
    }
  }

  function resendOtp(form, msgDiv, btn, timerEl) {
    if (typeof gms_auth_vars === 'undefined' || !gms_auth_vars.ajax_url) {
      timerEl.textContent = 'Authentication is unavailable right now. Please refresh the page.';
      timerEl.classList.replace('text-[#e97c9d]', 'text-red-500');
      return;
    }

    var tokenInput = form.querySelector('input[name="token"]');
    var userIdInput = form.querySelector('input[name="user_id"]');
    var otpContextInput = form.querySelector('input[name="otp_context"]');

    if (!tokenInput || !userIdInput || !tokenInput.value || !userIdInput.value) {
      timerEl.textContent = 'OTP session invalid or expired. Please start again.';
      timerEl.classList.replace('text-[#e97c9d]', 'text-red-500');
      return;
    }

    var resendData = new FormData();
    resendData.append('action', 'gms_resend_otp');
    resendData.append('token', tokenInput.value);
    resendData.append('user_id', userIdInput.value);

    if (otpContextInput && otpContextInput.value) {
      resendData.append('otp_context', otpContextInput.value);
    }

    if (typeof gms_auth_vars !== 'undefined') {
      resendData.append('nonce', gms_auth_vars.nonce);
    }

    timerEl.textContent = 'Resending...';
    timerEl.classList.replace('text-red-500', 'text-[#e97c9d]');

    fetch(gms_auth_vars.ajax_url, { method: 'POST', body: resendData })
      .then(function(res) { return res.json(); })
      .then(function(resData) {
        if (resData.success && resData.data && resData.data.requires_otp) {
          msgDiv.textContent = resData.data.message;
          msgDiv.className = 'auth-message text-center font-dm text-[12px] mt-2 text-[#25D366]';
          showOtpState(form, resData.data, msgDiv, btn);
          return;
        }

        timerEl.textContent = resData.data && resData.data.message ? resData.data.message : 'Error resending OTP.';
        timerEl.classList.replace('text-[#e97c9d]', 'text-red-500');
      })
      .catch(function() {
        timerEl.textContent = 'An error occurred. Please try again.';
        timerEl.classList.replace('text-[#e97c9d]', 'text-red-500');
      });
  }

  function startOtpTimer(form, otpData, msgDiv, btn) {
    var timerEl = getOtpTimer(form);
    if (!timerEl) return;

    var duration = parseInt(otpData && otpData.otp_expires_in, 10);
    var timeLeft = !isNaN(duration) && duration > 0 ? duration : 300;

    clearOtpTimer(form);
    timerEl.classList.remove('hidden');
    timerEl.classList.replace('text-red-500', 'text-[#e97c9d]');

    var updateTimer = function() {
      var m = Math.floor(timeLeft / 60);
      var s = timeLeft % 60;
      timerEl.textContent = 'Time remaining: ' + m + ':' + (s < 10 ? '0' : '') + s;

      if (timeLeft <= 0) {
        clearOtpTimer(form);
        timerEl.innerHTML = 'OTP expired. <a href="#" class="resend-otp underline hover:text-[#d86a8b] cursor-pointer">Resend OTP</a>';
        timerEl.classList.replace('text-[#e97c9d]', 'text-red-500');
        btn.disabled = true;
        btn.classList.add('opacity-70');

        var resendBtn = timerEl.querySelector('.resend-otp');
        if (resendBtn) {
          resendBtn.addEventListener('click', function(e) {
            e.preventDefault();
            resendOtp(form, msgDiv, btn, timerEl);
          });
        }

        return;
      }

      timeLeft--;
    };

    updateTimer();
    form.gmsOtpTimerInterval = setInterval(updateTimer, 1000);
  }

  function showOtpState(form, otpData, msgDiv, btn) {
    if (!form) return;

    var primaryFields = getPrimaryFields(form);
    var otpGroup = getOtpGroup(form);
    var otpInput = form.querySelector('input[name="otp"]');
    var tokenInput = form.querySelector('input[name="token"]');
    var userIdInput = form.querySelector('input[name="user_id"]');
    var otpContextInput = form.querySelector('input[name="otp_context"]');
    var otherForm = form === formLogin ? formSignup : formLogin;

    if (otherForm) {
      resetAuthFormState(otherForm);
    }

    if (primaryFields) primaryFields.classList.add('hidden');
    if (otpGroup) {
      otpGroup.classList.remove('hidden');
      otpGroup.classList.add('flex');
    }

    if (otpInput) {
      otpInput.required = true;
      otpInput.value = '';
    }
    if (tokenInput) tokenInput.value = otpData && otpData.token ? otpData.token : '';
    if (userIdInput) userIdInput.value = otpData && otpData.user_id ? otpData.user_id : '';
    if (otpContextInput && otpData && otpData.otp_context) otpContextInput.value = otpData.otp_context;

    if (btn) {
      btn.textContent = 'Verify OTP';
      btn.disabled = false;
      btn.classList.remove('opacity-70');
    }

    startOtpTimer(form, otpData, msgDiv, btn);

    if (otpInput) {
      otpInput.focus();
    }
  }

  function openAuthModal(e) {
    if (e) e.preventDefault();
    if (menu && menu.classList.contains('hd-open')) closeMenu();
    if (!authModal) return;
    authModal.classList.remove('hidden');
    authModal.classList.add('flex');
    requestAnimationFrame(function() {
      authModal.classList.remove('opacity-0');
      authModal.firstElementChild.classList.remove('scale-95');
      authModal.firstElementChild.classList.add('scale-100');
    });
  }

  window.gmsOpenAuthModal = openAuthModal;

  function closeAuthModal() {
    authModal.classList.add('opacity-0');
    authModal.firstElementChild.classList.remove('scale-100');
    authModal.firstElementChild.classList.add('scale-95');
    setTimeout(function() {
      authModal.classList.add('hidden');
      authModal.classList.remove('flex');
      resetAuthFormState(formLogin);
      resetAuthFormState(formSignup);
    }, 300);
  }

  function openLogoutModal(trigger) {
    if (!logoutModal || !trigger) return;
    pendingLogoutUrl = trigger.getAttribute('href') || '';
    pendingLogoutRedirect = trigger.dataset.logoutRedirect || window.location.href;
    logoutMessage.textContent = '';
    logoutMessage.className = 'mt-4 font-dm text-[12px] text-[#b09aa2]';
    logoutConfirm.disabled = false;
    logoutConfirm.classList.remove('opacity-70');
    logoutModal.classList.remove('hidden');
    logoutModal.classList.add('flex');
    requestAnimationFrame(function() {
      logoutModal.classList.remove('opacity-0');
      logoutModal.firstElementChild.classList.remove('scale-95');
      logoutModal.firstElementChild.classList.add('scale-100');
    });
  }

  function closeLogoutModal() {
    if (!logoutModal || logoutModal.classList.contains('hidden')) return;
    logoutModal.classList.add('opacity-0');
    logoutModal.firstElementChild.classList.remove('scale-100');
    logoutModal.firstElementChild.classList.add('scale-95');
    setTimeout(function() {
      logoutModal.classList.add('hidden');
      logoutModal.classList.remove('flex');
    }, 300);
  }

  openAuthBtns.forEach(function(btn) {
    btn.addEventListener('click', openAuthModal);
  });
  
  if (authClose) authClose.addEventListener('click', closeAuthModal);
  if (logoutClose) logoutClose.addEventListener('click', closeLogoutModal);
  if (logoutCancel) logoutCancel.addEventListener('click', closeLogoutModal);
  
  // Close modal when clicking outside of it
  if (authModal) {
    authModal.addEventListener('click', function(e) {
      if (e.target === authModal) closeAuthModal();
    });
  }
  if (logoutModal) {
    logoutModal.addEventListener('click', function(e) {
      if (e.target === logoutModal) closeLogoutModal();
    });
  }

  logoutTriggers.forEach(function(trigger) {
    trigger.addEventListener('click', function(e) {
      e.preventDefault();
      if (menu && menu.classList.contains('hd-open')) closeMenu();
      openLogoutModal(trigger);
    });
  });

  // Handle Tabs
  if (tabLogin && tabSignup) {
    var setTabActive = function(activeTab, inactiveTab, activeForm, inactiveForm) {
      inactiveForm.classList.add('hidden');
      inactiveForm.classList.remove('flex');
      activeForm.classList.remove('hidden');
      activeForm.classList.add('flex');
      
      activeTab.classList.replace('text-[#b09aa2]', 'text-[#e97c9d]');
      activeTab.classList.replace('border-transparent', 'border-[#e97c9d]');
      
      inactiveTab.classList.replace('text-[#e97c9d]', 'text-[#b09aa2]');
      inactiveTab.classList.replace('border-[#e97c9d]', 'border-transparent');
    };

    tabLogin.addEventListener('click', function() {
      setTabActive(tabLogin, tabSignup, formLogin, formSignup);
    });
    tabSignup.addEventListener('click', function() { setTabActive(tabSignup, tabLogin, formSignup, formLogin); });
  }

  // Handle AJAX Submissions
  function handleAuthSubmit(form, action) {
    if (!form) return;
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      var formData = new FormData(form);
      var currentAction = action;

      var otpGroup = getOtpGroup(form);
      if (otpGroup && !otpGroup.classList.contains('hidden')) {
          currentAction = 'gms_verify_otp';
      }

      formData.append('action', currentAction);
      if (typeof gms_auth_vars !== 'undefined') formData.append('nonce', gms_auth_vars.nonce);
      
      var msgDiv = form.querySelector('.auth-message');
      var btn = form.querySelector('button[type="submit"]');
      
      msgDiv.textContent = 'Processing...';
      msgDiv.className = 'auth-message text-center font-dm text-[12px] mt-2 text-[#b09aa2]';
      btn.disabled = true;
      btn.classList.add('opacity-70');

      if (typeof gms_auth_vars === 'undefined' || !gms_auth_vars.ajax_url) {
        msgDiv.textContent = 'Authentication is unavailable right now. Please refresh the page.';
        msgDiv.className = 'auth-message text-center font-dm text-[12px] mt-2 text-red-500';
        btn.disabled = false;
        btn.classList.remove('opacity-70');
        return;
      }

      fetch(gms_auth_vars.ajax_url, { method: 'POST', body: formData })
        .then(function(res) { return res.json(); })
        .then(function(data) {
          msgDiv.textContent = data.data && data.data.message ? data.data.message : 'Success';
          msgDiv.className = 'auth-message text-center font-dm text-[12px] mt-2 ' + (data.success ? 'text-[#25D366]' : 'text-red-500');
          
          if (data.success) {
            if (data.data && data.data.requires_otp) {
              showOtpState(form, data.data, msgDiv, btn);
            } else {
                setTimeout(function() {
                  window.location.href = (data.data && data.data.redirect_url) || gms_auth_vars.account_url || window.location.href;
                }, 700);
            }
          }
        })
        .catch(function() {
          msgDiv.textContent = 'An error occurred. Please try again.';
          msgDiv.className = 'auth-message text-center font-dm text-[12px] mt-2 text-red-500';
        })
        .finally(function() { btn.disabled = false; btn.classList.remove('opacity-70'); });
    });
  }

  handleAuthSubmit(formLogin, 'gms_login');
  handleAuthSubmit(formSignup, 'gms_signup');

  if (logoutConfirm) {
    logoutConfirm.addEventListener('click', function () {
      if (typeof gms_auth_vars === 'undefined' || !gms_auth_vars.ajax_url || !gms_auth_vars.nonce) {
        if (pendingLogoutUrl) {
          window.location.href = pendingLogoutUrl;
        }
        return;
      }

      var logoutData = new FormData();
      logoutData.append('action', 'gms_logout');
      logoutData.append('nonce', gms_auth_vars.nonce);
      logoutData.append('redirect_url', pendingLogoutRedirect || window.location.href);

      logoutMessage.textContent = 'Logging you out...';
      logoutMessage.className = 'mt-4 font-dm text-[12px] text-[#b09aa2]';
      logoutConfirm.disabled = true;
      logoutConfirm.classList.add('opacity-70');

      fetch(gms_auth_vars.ajax_url, { method: 'POST', body: logoutData })
        .then(function(res) { return res.json(); })
        .then(function(data) {
          if (!data || !data.success) {
            throw new Error('Logout failed');
          }

          logoutMessage.textContent = data.data && data.data.message ? data.data.message : 'Logout successful.';
          logoutMessage.className = 'mt-4 font-dm text-[12px] text-[#25D366]';

          setTimeout(function() {
            window.location.href = (data.data && data.data.redirect_url) || pendingLogoutRedirect || window.location.href;
          }, 250);
        })
        .catch(function() {
          if (pendingLogoutUrl) {
            window.location.href = pendingLogoutUrl;
            return;
          }

          logoutMessage.textContent = 'We could not log you out right now. Please try again.';
          logoutMessage.className = 'mt-4 font-dm text-[12px] text-red-500';
          logoutConfirm.disabled = false;
          logoutConfirm.classList.remove('opacity-70');
        });
    });
  }
});
</script>
