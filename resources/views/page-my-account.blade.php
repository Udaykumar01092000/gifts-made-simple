@extends('layouts.app')

@section('content')
  @php
    $accountUser = wp_get_current_user();
    $fullName = '';
    $memberSince = '';
    $logoutRedirectUrl = add_query_arg('review_login_notice', '1', home_url('/my-account/'));
    $logoutUrl = wp_logout_url($logoutRedirectUrl);
    $showReviewLoginNotice = isset($_GET['review_login_notice']);

    if (is_user_logged_in()) {
      $fullName = trim($accountUser->first_name . ' ' . $accountUser->last_name);
      $fullName = $fullName ?: ($accountUser->display_name ?: $accountUser->user_login);
      $memberSince = $accountUser->user_registered
        ? wp_date('F j, Y', strtotime($accountUser->user_registered))
        : '';
    }
  @endphp

  <section class="bg-[#fff8f6] px-4 py-12 md:px-6 md:py-16">
    <div class="mx-auto max-w-6xl">
      @if(is_user_logged_in())
        <div class="mb-8 rounded-[32px] border border-[#f0d6df] bg-white p-8 shadow-[0_18px_60px_rgba(233,124,157,0.12)] md:p-10">
          <p class="font-dm text-[11px] font-medium uppercase tracking-[0.28em] text-[#d19aac]">My Profile</p>
          <div class="mt-4 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="min-w-0 md:flex-1">
              <h1 class="font-cormorant text-[30px] leading-[0.96] text-[#2c1821] break-words [overflow-wrap:anywhere] sm:text-[38px] md:text-[52px] lg:text-[60px]">
                {{ $fullName }}
              </h1>
            </div>

            <div class="flex flex-wrap gap-3">
              <a href="{{ home_url('/shop/') }}"
                 class="inline-flex items-center justify-center rounded-full border border-[#f0d6df] bg-[#fff8f6] px-6 py-3 font-dm text-[11px] font-medium uppercase tracking-[0.22em] text-[#3a2830] !no-underline transition-all duration-300 hover:border-[#e97c9d] hover:text-[#e97c9d]">
                Continue Shopping
              </a>
              <a href="{{ $logoutUrl }}"
                 data-logout-redirect="{{ $logoutRedirectUrl }}"
                 class="gms-logout-trigger inline-flex items-center justify-center rounded-full bg-[#e97c9d] px-6 py-3 font-dm text-[11px] font-medium uppercase tracking-[0.22em] text-white !no-underline transition-all duration-300 hover:bg-[#d86a8b] hover:shadow-[0_10px_24px_rgba(233,124,157,0.24)]">
                Log Out
              </a>
            </div>
          </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.25fr,0.75fr]">
          <div class="rounded-[32px] border border-[#f0d6df] bg-white p-8 shadow-[0_14px_40px_rgba(233,124,157,0.09)]">
            <h2 class="font-cormorant text-[28px] leading-[0.98] text-[#2c1821] sm:text-[31px] md:text-[34px]">Profile Details</h2>
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
              <div class="rounded-[24px] border border-[#f7e1e7] bg-[#fff8f6] p-5">
                <p class="font-dm text-[10px] font-medium uppercase tracking-[0.24em] text-[#c495a5]">Name</p>
                <p class="mt-3 font-dm text-[16px] text-[#3a2830]">{{ $fullName }}</p>
              </div>
              <div class="rounded-[24px] border border-[#f7e1e7] bg-[#fff8f6] p-5">
                <p class="font-dm text-[10px] font-medium uppercase tracking-[0.24em] text-[#c495a5]">Username</p>
                <p class="mt-3 font-dm text-[16px] text-[#3a2830]">{{ $accountUser->user_login }}</p>
              </div>
              <div class="rounded-[24px] border border-[#f7e1e7] bg-[#fff8f6] p-5">
                <p class="font-dm text-[10px] font-medium uppercase tracking-[0.24em] text-[#c495a5]">Email</p>
                <p class="mt-3 break-all font-dm text-[16px] text-[#3a2830]">{{ $accountUser->user_email }}</p>
              </div>
              <div class="rounded-[24px] border border-[#f7e1e7] bg-[#fff8f6] p-5">
                <p class="font-dm text-[10px] font-medium uppercase tracking-[0.24em] text-[#c495a5]">Member Since</p>
                <p class="mt-3 font-dm text-[16px] text-[#3a2830]">{{ $memberSince }}</p>
              </div>
            </div>
          </div>

          <!-- <div class="rounded-[32px] border border-[#f0d6df] bg-[#2c1821] p-8 text-white shadow-[0_18px_40px_rgba(44,24,33,0.18)]">
            <p class="font-dm text-[11px] font-medium uppercase tracking-[0.26em] text-[#f6cad7]">Account Notes</p>
            <h2 class="mt-4 font-cormorant text-[34px] leading-none">What changed?</h2>
            <div class="mt-6 space-y-4 font-dm text-[14px] leading-7 text-[#f8e9ee]">
              <p>The old WooCommerce account screen has been replaced with this custom profile page.</p>
              <p>Every sign up here creates a normal WordPress user, so you can manage those people from the WordPress Users screen.</p>
              @if(current_user_can('list_users'))
                <a href="{{ admin_url('users.php') }}"
                   class="inline-flex items-center justify-center rounded-full border border-white/20 px-5 py-3 font-dm text-[11px] font-medium uppercase tracking-[0.22em] text-white !no-underline transition-all duration-300 hover:border-[#f6cad7] hover:text-[#f6cad7]">
                  Open Users Dashboard
                </a>
              @endif
            </div>
          </div> -->
        </div>
      @else
        <div class="mx-auto max-w-3xl rounded-[32px] border border-[#f0d6df] bg-white p-8 text-center shadow-[0_18px_60px_rgba(233,124,157,0.12)] md:p-12">
          <p class="font-dm text-[11px] font-medium uppercase tracking-[0.28em] text-[#d19aac]">My Profile</p>
          <h1 class="mt-4 font-cormorant text-[32px] leading-[0.96] text-[#2c1821] sm:text-[40px] md:text-[58px]">
            Login or create your account
          </h1>
          <p class="mx-auto mt-4 max-w-2xl font-dm text-[14px] leading-7 text-[#6f5963] sm:text-[15px]">
            Use the popup form to sign in or register. Once you are logged in, this page will show your name, username, email, and account details.
          </p>

          <div class="mt-8 flex flex-col items-center justify-center gap-4 sm:flex-row">
            <button class="open-auth-modal inline-flex cursor-pointer items-center justify-center rounded-full bg-[#e97c9d] px-8 py-3.5 font-dm text-[11px] font-medium uppercase tracking-[0.22em] text-white transition-all duration-300 hover:bg-[#d86a8b] hover:shadow-[0_10px_24px_rgba(233,124,157,0.24)]">
              Login / Sign Up
            </button>
            <a href="{{ home_url('/shop/') }}"
               class="inline-flex items-center justify-center rounded-full border border-[#f0d6df] bg-[#fff8f6] px-8 py-3.5 font-dm text-[11px] font-medium uppercase tracking-[0.22em] text-[#3a2830] !no-underline transition-all duration-300 hover:border-[#e97c9d] hover:text-[#e97c9d]">
              Continue Shopping
            </a>
          </div>
        </div>
      @endif
    </div>
  </section>

  @if(! is_user_logged_in() && $showReviewLoginNotice)
    <div id="gms-account-toast"
         class="pointer-events-none fixed bottom-6 right-6 z-[220] max-w-sm translate-y-5 opacity-0 transition-all duration-300">
      <div class="rounded-[22px] bg-[#2c1821] px-5 py-4 text-white shadow-[0_18px_44px_rgba(44,24,33,0.28)]">
        <p class="font-dm text-[10px] font-medium uppercase tracking-[0.22em] text-[#f6cad7]">Login Required</p>
        <p class="mt-2 font-dm text-[13px] leading-6 text-white">
          To give a rating or write a review, please login or sign up again.
        </p>
      </div>
    </div>

    <script>
      // Wrapped in IIFE to run instantly on Turbo navigation without global scope leaks
      (() => {
        var toast = document.getElementById('gms-account-toast');
        if (!toast) return;

        requestAnimationFrame(function () {
          toast.classList.remove('translate-y-5', 'opacity-0');
        });

        setTimeout(function () {
          toast.classList.add('translate-y-5', 'opacity-0');
        }, 3600);

        var url = new URL(window.location.href);
        url.searchParams.delete('review_login_notice');
        window.history.replaceState({}, document.title, url.toString());
      })();
    </script>
  @endif
@endsection
