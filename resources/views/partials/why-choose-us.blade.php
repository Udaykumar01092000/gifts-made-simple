{{-- Why Choose Us Section --}}

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">

<section class="relative overflow-hidden bg-[#FFF8F6] pt-[64px] pb-[72px] sm:py-[100px]">
  <div class="absolute inset-0 z-0 pointer-events-none bg-[radial-gradient(circle,rgba(233,124,157,0.12)_1px,transparent_1px)] bg-[size:32px_32px]"></div>

  <div class="relative z-10 mx-auto max-w-[1280px] px-[20px] sm:px-[32px] lg:px-[56px]">

    {{-- ── HEADER ── --}}
    <div class="text-center mb-[44px] sm:mb-[64px]" data-aos="fade-up">
      <div class="inline-flex items-center gap-[10px] font-['DM_Sans',sans-serif] text-[10px] font-medium tracking-[0.3em] uppercase text-[#e97c9d] mb-[18px]">
        <span class="block w-[28px] h-[1px] bg-[#f4c8d6]"></span>
        Our Promise
        <span class="block w-[28px] h-[1px] bg-[#f4c8d6]"></span>
      </div>
      <h2 class="font-['Cormorant_Garamond',serif] text-[clamp(40px,4.5vw,62px)] font-medium text-[#1e1118] leading-[1.06] tracking-[0.02em] m-0">
        Why Choose <em class="italic text-[#e97c9d] font-normal">Gifts Made Simple</em>
      </h2>
    </div>

    {{-- ── GRID ── --}}
    <div class="grid grid-cols-1 gap-[20px] sm:grid-cols-2 sm:gap-[28px] lg:grid-cols-4">

      @php
        $features = [
          [
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-[36px] h-[36px] transition-transform duration-[450ms] ease-[cubic-bezier(.22,1,.36,1)] group-hover:-rotate-[10deg]"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>',
            'title' => 'Handcrafted Idols',
            'desc' => 'Beautiful divine idols crafted with attention to detail.',
          ],
          [
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-[36px] h-[36px] transition-transform duration-[450ms] ease-[cubic-bezier(.22,1,.36,1)] group-hover:-rotate-[10deg]"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H4.5a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 109.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1114.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>',
            'title' => 'Perfect for Gifting',
            'desc' => 'Ideal spiritual gifts for family and loved ones.',
          ],
          [
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-[36px] h-[36px] transition-transform duration-[450ms] ease-[cubic-bezier(.22,1,.36,1)] group-hover:-rotate-[10deg]"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" /></svg>',
            'title' => 'Premium Finish',
            'desc' => 'Elegant designs with high quality finish.',
          ],
          [
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-[36px] h-[36px] transition-transform duration-[450ms] ease-[cubic-bezier(.22,1,.36,1)] group-hover:-rotate-[10deg]"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" /></svg>',
            'title' => 'Direct WhatsApp Support',
            'desc' => 'Quick enquiry and product assistance.',
          ],
        ];
      @endphp

      @foreach ($features as $index => $feature)
        <div class="group bg-white border border-[#f0d6df] rounded-[28px] p-[32px_28px] text-center transition-all duration-[450ms] ease-[cubic-bezier(.22,1,.36,1)] hover:-translate-y-2 hover:border-[#f4c8d6] hover:shadow-[0_2px_0_0_#f4c8d6,0_24px_56px_rgba(233,124,157,0.16),0_8px_20px_rgba(233,124,157,0.08)]" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
          <div class="w-[80px] h-[80px] rounded-full bg-[#fff5f8] border border-[rgba(240,214,223,0.6)] flex items-center justify-center mx-auto mb-[24px] text-[#e97c9d] transition-all duration-[450ms] ease-[cubic-bezier(.22,1,.36,1)] group-hover:bg-[#e97c9d] group-hover:text-white group-hover:scale-[1.08]">
            {!! $feature['icon'] !!}
          </div>
          <h3 class="font-['Cormorant_Garamond',serif] text-[22px] font-medium text-[#1e1118] leading-[1.2] tracking-[0.01em] mb-[12px]">{{ $feature['title'] }}</h3>
          <p class="font-['DM_Sans',sans-serif] text-[14px] font-light leading-[1.8] text-[#6b5460] tracking-[0.01em] m-0">{{ $feature['desc'] }}</p>
        </div>
      @endforeach

    </div>
  </div>
</section>