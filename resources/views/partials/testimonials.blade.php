{{-- Testimonials Section — Sacred Handmade · Premium Editorial · Pure Tailwind + Sage --}}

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

<section class="relative overflow-hidden bg-[#FFF8F6] py-12 md:py-24">

  {{-- Dot-grid atmosphere --}}
  <div class="pointer-events-none absolute inset-0 z-0"
       style="background-image:radial-gradient(circle,rgba(233,124,157,0.11) 1px,transparent 1px);background-size:32px 32px;"></div>

  {{-- Top ambient glow --}}
  <div class="pointer-events-none absolute -top-24 left-1/2 z-0 h-80 w-[700px] -translate-x-1/2 rounded-full"
       style="background:radial-gradient(ellipse,rgba(233,124,157,0.12) 0%,transparent 70%);"></div>

  <div class="relative z-10 mx-auto max-w-7xl px-4 md:px-6 lg:px-14">

    {{-- ── HEADER ── --}}
    <div class="mb-10 md:mb-16 text-center" data-aos="fade-up">

      <div class="mb-3 inline-flex items-center gap-3">
        <span class="block h-px w-7 bg-[#f4c8d6]"></span>
        <span class="font-dm text-[10px] font-medium uppercase tracking-[0.32em] text-[#e97c9d]">Customer Stories</span>
        <span class="block h-px w-7 bg-[#f4c8d6]"></span>
      </div>

      <h2 class="font-cormorant text-[clamp(30px,4.8vw,62px)] font-medium leading-[1.1] tracking-[0.02em] text-[#1e1118]">
        What Our <em class="font-cormorant font-light italic text-[#e97c9d]">Customers Say</em>
      </h2>

      <div class="mx-auto mt-4 flex items-center justify-center gap-3">
        <span class="block h-px w-12 bg-[#f0d6df]"></span>
        <span class="block h-[5px] w-[5px] rounded-full bg-[#e97c9d]"></span>
        <span class="block h-px w-12 bg-[#f0d6df]"></span>
      </div>

      <p class="font-dm mx-auto mt-4 max-w-md text-[13px] font-light leading-[1.8] text-[#6b5460]">
        Don't just take our word for it — read stories from our happy customers
        who carry a little divinity home.
      </p>

    </div>

    {{--
      Three-layer slider architecture:
        1. #tm-outer  — relative, overflow VISIBLE  → anchors the arrow buttons
        2. .tm-clip   — overflow-hidden, mx-14       → clips scrollbar rail only
        3. #tm-slider — overflow-x-auto              → actual scrollable track
      Arrows live in layer 1 so overflow-hidden in layer 2 can't clip them.
    --}}
    <div id="tm-outer" class="relative">

      {{-- LEFT ARROW — inside outer (overflow-visible), hidden on mobile --}}
      <button id="tm-prev" aria-label="Previous"
        class="absolute left-0 top-1/2 z-30 hidden -translate-y-1/2 md:flex
               h-10 w-10 cursor-pointer items-center justify-center rounded-full
               border border-[#f0d6df] bg-white text-[#e97c9d]
               shadow-[0_4px_16px_rgba(233,124,157,0.14)]
               transition-all duration-300 focus:outline-none
               hover:border-[#e97c9d] hover:bg-[#e97c9d] hover:text-white
               hover:shadow-[0_8px_24px_rgba(233,124,157,0.30)]">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
             stroke-width="2.2" stroke="currentColor" class="h-4 w-4">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
        </svg>
      </button>

      {{-- RIGHT ARROW --}}
      <button id="tm-next" aria-label="Next"
        class="absolute right-0 top-1/2 z-30 hidden -translate-y-1/2 md:flex
               h-10 w-10 cursor-pointer items-center justify-center rounded-full
               border border-[#f0d6df] bg-white text-[#e97c9d]
               shadow-[0_4px_16px_rgba(233,124,157,0.14)]
               transition-all duration-300 focus:outline-none
               hover:border-[#e97c9d] hover:bg-[#e97c9d] hover:text-white
               hover:shadow-[0_8px_24px_rgba(233,124,157,0.30)]">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
             stroke-width="2.2" stroke="currentColor" class="h-4 w-4">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
        </svg>
      </button>

      {{-- CLIP LAYER: hides the scrollbar rail, arrows are outside this div --}}
      <div class="tm-clip overflow-hidden md:mx-12">

        {{-- SCROLLABLE TRACK --}}
        <div id="tm-slider"
             class="flex items-stretch gap-4 overflow-x-auto snap-x snap-mandatory
                    [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">

          @php
    $testimonials = [
      [
        'name'    => 'Lakshmi Devi',
        'role'    => 'Verified Buyer',
        'content' => 'The gift hamper was absolutely beautiful! It arrived on time and the presentation was stunning. Will definitely be ordering again for the holidays.',
        'rating'  => 5,
      ],
      [
        'name'    => 'Venkata Ramana',
        'role'    => 'Regular Customer',
        'content' => 'I love the variety of unique products available. Finding the perfect gift for my clients has never been easier. Highly recommended!',
        'rating'  => 5,
      ],
      [
        'name'    => 'Padmavathi Reddy',
        'role'    => 'Verified Buyer',
        'content' => 'Customer service went above and beyond to help me customise my order. The recipient was absolutely thrilled with their surprise.',
        'rating'  => 5,
      ],
      [
        'name'    => 'Srinivas Rao',
        'role'    => 'Corporate Client',
        'content' => 'We used this for our employee appreciation event. The process was seamless and the quality of every piece was truly top-notch.',
        'rating'  => 5,
      ],
      [
        'name'    => 'Annapurna Sharma',
        'role'    => 'Home Maker',
        'content' => 'The divine idols are crafted with such precision. They bring a sense of peace to my home temple. Packaging was excellent.',
        'rating'  => 5,
      ],
    ];
@endphp

          @foreach($testimonials as $index => $t)
            {{--
              KEY FIX: 
              - w-[82vw] on mobile keeps card well within viewport with visible edge peek
              - sm:w-[72vw] gives a bit more breathing room on small tablets
              - md:w-[46%] and lg:w-[31%] for desktop
              - Removed min-h to let content define height naturally
              - Box-sizing is border-box so padding stays inside width
            --}}
            <div class="w-[82vw] flex-none snap-center sm:w-[72vw] md:w-[46%] lg:w-[31%]"
                 data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">

              <div class="group relative flex h-full flex-col overflow-hidden
                          rounded-2xl border border-[#f0d6df] bg-white p-5 md:p-7
                          shadow-[0_8px_32px_rgba(233,124,157,0.06)]
                          transition-all duration-500 ease-[cubic-bezier(.22,1,.36,1)]
                          hover:-translate-y-1 hover:border-[#e97c9d]/40
                          hover:shadow-[0_24px_56px_rgba(233,124,157,0.16)]">

                {{-- Top pink wash --}}
                <div class="pointer-events-none absolute inset-x-0 top-0 h-16 rounded-t-2xl"
                     style="background:linear-gradient(to bottom,rgba(244,200,214,0.18),transparent);"></div>

                {{-- Card index --}}
                <span class="font-cormorant absolute right-5 top-5 text-[11px] font-light tracking-[0.22em] text-[#e0c4cc]">
                  0{{ $index + 1 }}
                </span>

                {{-- Opening quote --}}
                <div class="font-cormorant relative z-10 mb-1 text-[56px] font-light leading-none text-[#f4c8d6]">&ldquo;</div>

                {{-- Review --}}
                <blockquote class="font-cormorant relative z-10 mb-5 text-[15px] font-light italic leading-[1.8] text-[#4a3540]">
                  {{ $t['content'] }}
                </blockquote>

                <div class="mb-4 h-px w-full bg-[#f0d6df]"></div>

                {{-- Stars --}}
                <div class="mb-4 flex items-center gap-1">
                  @for($s = 0; $s < $t['rating']; $s++)
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                         class="h-[13px] w-[13px] text-[#e97c9d]">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd"/>
                    </svg>
                  @endfor
                </div>

                {{-- Avatar + name --}}
                <div class="flex items-center gap-3">
                  <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center
                              rounded-full border border-[#f0d6df] bg-[#fff5f8]
                              font-cormorant text-lg font-medium text-[#e97c9d]">
                    {{ mb_strtoupper(mb_substr($t['name'], 0, 1)) }}
                  </div>
                  <div class="min-w-0">
                    <p class="font-cormorant truncate text-[16px] font-medium leading-tight text-[#1e1118]">
                      {{ $t['name'] }}
                    </p>
                    <p class="font-dm mt-0.5 text-[10px] font-medium uppercase tracking-[0.2em] text-[#b09aa2]">
                      {{ $t['role'] }}
                    </p>
                  </div>
                </div>

              </div>
            </div>
          @endforeach

        </div>{{-- /#tm-slider --}}
      </div>{{-- /.tm-clip --}}
    </div>{{-- /#tm-outer --}}

    {{-- DOTS (Fixed 3-dot relative navigation) --}}
    <div id="tm-dots" class="mt-6 flex items-center justify-center gap-2">
      <button id="tm-dot-prev" class="h-[6px] w-[24px] cursor-pointer rounded-full bg-[#e97c9d] transition-all duration-300 hover:bg-[#e97c9d] focus:outline-none" aria-label="Previous slide"></button>
      <button id="tm-dot-refresh" class="h-[6px] w-[6px] cursor-pointer rounded-full bg-[#f0d6df] transition-all duration-300 hover:bg-[#e97c9d] focus:outline-none" aria-label="Refresh loop"></button>
      <button id="tm-dot-next" class="h-[6px] w-[6px] cursor-pointer rounded-full bg-[#f0d6df] transition-all duration-300 hover:bg-[#e97c9d] focus:outline-none" aria-label="Next slide"></button>
    </div>

  </div>

  <script>
  document.addEventListener('DOMContentLoaded', function () {
    var slider  = document.getElementById('tm-slider');
    var prevBtn = document.getElementById('tm-prev');
    var nextBtn = document.getElementById('tm-next');
    var dotPrev = document.getElementById('tm-dot-prev');
    var dotRefresh = document.getElementById('tm-dot-refresh');
    var dotNext = document.getElementById('tm-dot-next');
    if (!slider) return;

    var origCards = Array.from(slider.children);
    var total     = origCards.length;
    origCards.forEach(function (card) {
      var cl = card.cloneNode(true);
      cl.setAttribute('aria-hidden', 'true');
      slider.appendChild(cl);
    });

    var autoTimer    = null;
    var currentIndex = 0;

    function updateDots(idx) {
      var active = ((idx % 3) + 3) % 3;
      var dots = [dotPrev, dotRefresh, dotNext];
      dots.forEach(function (d, i) {
        if (i === active) {
          d.classList.remove('w-[6px]', 'bg-[#f0d6df]');
          d.classList.add('w-[24px]', 'bg-[#e97c9d]');
        } else {
          d.classList.remove('w-[24px]', 'bg-[#e97c9d]');
          d.classList.add('w-[6px]', 'bg-[#f0d6df]');
        }
      });
    }

    function cardWidth() {
      var c = slider.querySelector('[data-aos]');
      if (!c) return 0;
      var style = getComputedStyle(slider);
      var gap   = parseFloat(style.gap) || 16;
      return c.offsetWidth + gap;
    }

    function scrollTo(idx, animate) {
      slider.scrollTo({ left: cardWidth() * idx, behavior: animate === false ? 'auto' : 'smooth' });
    }

    function goTo(idx) {
      scrollTo(idx);
    }

    function next() {
      var nextIdx = currentIndex + 1;
      goTo(nextIdx);
      
      // If we scroll into the cloned set, wait for smooth scroll to finish and snap back seamlessly
      if (nextIdx >= total) {
        setTimeout(function () {
          var cw = cardWidth();
          if (cw > 0) {
            var activeIdx = Math.round(slider.scrollLeft / cw);
            if (activeIdx >= total) {
              scrollTo(activeIdx % total, false);
            }
          }
        }, 600);
      }
    }

    function prev() {
      var prevIdx = currentIndex - 1;
      if (prevIdx < 0) {
        // Instantly snap to the clone of the first slide, then smooth scroll backwards
        scrollTo(total, false);
        setTimeout(function () { goTo(total - 1); }, 30);
        return;
      }
      goTo(prevIdx);
    }

    function startAuto() { stopAuto(); autoTimer = setInterval(next, 3800); }
    function stopAuto()  { clearInterval(autoTimer); }

    // Sync currentIndex natively via scroll events
    slider.addEventListener('scroll', function () {
      var cw = cardWidth();
      if (cw === 0) return;
      var activeIdx = Math.round(slider.scrollLeft / cw);
      if (currentIndex !== activeIdx) {
        currentIndex = activeIdx;
        updateDots(currentIndex);
      }
    }, { passive: true });

    var handlePrev = function () { prev(); stopAuto(); startAuto(); };
    var handleNext = function () { next(); stopAuto(); startAuto(); };

    prevBtn && prevBtn.addEventListener('click', handlePrev);
    nextBtn && nextBtn.addEventListener('click', handleNext);
    dotPrev && dotPrev.addEventListener('click', handlePrev);
    dotNext && dotNext.addEventListener('click', handleNext);
    dotRefresh && dotRefresh.addEventListener('click', function () { goTo(0); stopAuto(); startAuto(); });

    slider.addEventListener('mouseenter', stopAuto);
    slider.addEventListener('mouseleave', startAuto);
    slider.addEventListener('touchstart', stopAuto,  { passive: true });
    slider.addEventListener('touchend',   startAuto, { passive: true });

    updateDots(currentIndex);
    startAuto();
  });
  </script>

</section>