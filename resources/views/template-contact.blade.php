{{--
  Template Name: Contact Us
--}}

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
      </style>
    @endpush
  @endonce

  @while(have_posts())
    @php
      the_post();
    @endphp
    <section class="relative overflow-hidden bg-[#FFF8F6] py-16 md:py-24 min-h-[70vh]">
      
      {{-- Dot-grid atmosphere --}}
      <div class="pointer-events-none absolute inset-0 z-0"
           style="background-image:radial-gradient(circle,rgba(233,124,157,0.10) 1px,transparent 1px);background-size:32px 32px;"></div>

      {{-- Ambient glow --}}
      <div class="pointer-events-none absolute -top-32 right-0 z-0 h-[500px] w-[500px] rounded-full"
           style="background:radial-gradient(ellipse,rgba(233,124,157,0.11) 0%,transparent 68%);"></div>

      <div class="relative z-10 mx-auto max-w-5xl px-6 lg:px-14">
        
        <div class="text-center mb-12">
          <div class="mb-5 inline-flex items-center gap-2 justify-center w-full">
            <span class="block h-[5px] w-[5px] rounded-full bg-[#e97c9d]"></span>
            <span class="font-dm text-[10px] font-medium uppercase tracking-[0.30em] text-[#e97c9d]">Get In Touch</span>
            <span class="block h-[5px] w-[5px] rounded-full bg-[#e97c9d]"></span>
          </div>
          <h1 class="font-cormorant text-4xl md:text-6xl font-medium text-[#1e1118] mb-4 leading-tight">{!! $title ?? get_the_title() !!}</h1>
          <p class="font-dm text-lg font-light text-[#6b5460] max-w-2xl mx-auto leading-relaxed">We'd love to hear from you. Please fill out the form below or reach out using the contact details provided.</p>
        </div>

        <div class="rounded-[32px] border border-[#f0d6df] bg-white shadow-[0_12px_48px_rgba(233,124,157,0.08)] overflow-hidden">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-0">
            
            {{-- Left Column: Contact Info --}}
            <div class="bg-[#fff5f8] p-8 md:p-14 flex flex-col justify-center border-b md:border-b-0 md:border-r border-[#f0d6df] relative group overflow-hidden">
              {{-- Corner accents --}}
              <div class="pointer-events-none absolute left-3 top-3 z-10 h-10 w-10 border-l-2 border-t-2 border-[#e97c9d] transition-all duration-300 group-hover:h-14 group-hover:w-14 opacity-30"></div>
              <div class="pointer-events-none absolute bottom-3 right-3 z-10 h-10 w-10 border-b-2 border-r-2 border-[#e97c9d] transition-all duration-300 group-hover:h-14 group-hover:w-14 opacity-30"></div>

              <h2 class="font-cormorant text-3xl font-medium text-[#1e1118] mb-8">Contact Information</h2>
              
              <div class="space-y-8">
                <a href="https://maps.google.com/?q=123+Gifting+Avenue,+San+Francisco,+CA+94107" target="_blank" rel="noopener" class="group/addr flex items-start space-x-5 !no-underline">
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-white border border-[#f5e6eb] shadow-[0_4px_14px_rgba(233,124,157,0.06)] text-[#e97c9d] transition-colors duration-300 group-hover/addr:bg-[#e97c9d] group-hover/addr:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div>
                    <h3 class="font-cormorant font-medium text-xl text-[#1e1118]">Our Address</h3>
                    <p class="font-dm text-[#6b5460] group-hover/addr:text-[#e97c9d] transition-colors mt-1 text-sm font-light leading-relaxed m-0">Hyderabad</p>
                    </div>
                </a>

                <a href="mailto:udaykumar.77348@gmail.com" class="group/email flex items-start space-x-5 !no-underline">
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-white border border-[#f5e6eb] shadow-[0_4px_14px_rgba(233,124,157,0.06)] text-[#e97c9d] transition-colors duration-300 group-hover/email:bg-[#e97c9d] group-hover/email:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                    <h3 class="font-cormorant font-medium text-xl text-[#1e1118]">Email Us</h3>
                    <p class="font-dm text-[#6b5460] group-hover/email:text-[#e97c9d] transition-colors mt-1 text-sm font-light m-0">hello@giftsmadesimple.com</p>
                    </div>
                </a>

                <a href="tel:+1234567890" class="group/phone flex items-start space-x-5 !no-underline">
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-white border border-[#f5e6eb] shadow-[0_4px_14px_rgba(233,124,157,0.06)] text-[#e97c9d] transition-colors duration-300 group-hover/phone:bg-[#e97c9d] group-hover/phone:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    <div>
                    <h3 class="font-cormorant font-medium text-xl text-[#1e1118]">Call Us</h3>
                    <p class="font-dm text-[#6b5460] group-hover/phone:text-[#e97c9d] transition-colors mt-1 text-sm font-light m-0">+91 12345 67890</p>
                    </div>
                </a>

                <a href="https://wa.me/919704519996" target="_blank" rel="noopener" class="group/wa flex items-start space-x-5 !no-underline">
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-white border border-[#f5e6eb] shadow-[0_4px_14px_rgba(233,124,157,0.06)] text-[#e97c9d] transition-colors duration-300 group-hover/wa:bg-[#25D366] group-hover/wa:border-[#25D366] group-hover/wa:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.405-.883-.733-1.48-1.638-1.653-1.935-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.885-9.885 9.885m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    </div>
                    <div>
                    <h3 class="font-cormorant font-medium text-xl text-[#1e1118]">WhatsApp</h3>
                    <p class="font-dm text-[#6b5460] group-hover/wa:text-[#25D366] transition-colors mt-1 text-sm font-light m-0">Message Us</p>
                    </div>
                </a>
                </div>
            </div>

            {{-- Right Column: Contact Form --}}
            <div class="p-8 md:p-14 bg-white flex flex-col justify-center">
              <form id="contact-form" class="space-y-6 relative">
                <input type="hidden" name="action" value="gms_contact_form">
                <input type="hidden" name="nonce" value="{{ wp_create_nonce('gms_contact_nonce') }}">

                <div>
                  <label for="name" class="block font-dm text-[11px] font-medium uppercase tracking-[0.20em] text-[#b09aa2] mb-2">Full Name</label>
                  <input type="text" id="name" name="name" class="w-full px-4 py-3 border border-[#f0d6df] bg-[#fff9fb] rounded-xl font-dm text-sm text-[#1e1118] focus:ring-2 focus:ring-[#e97c9d] focus:border-[#e97c9d] focus:bg-white outline-none transition-all placeholder-[#d4c3c9]" placeholder="John Doe" required>
                </div>
                <div>
                  <label for="email" class="block font-dm text-[11px] font-medium uppercase tracking-[0.20em] text-[#b09aa2] mb-2">Email Address</label>
                  <input type="email" id="email" name="email" class="w-full px-4 py-3 border border-[#f0d6df] bg-[#fff9fb] rounded-xl font-dm text-sm text-[#1e1118] focus:ring-2 focus:ring-[#e97c9d] focus:border-[#e97c9d] focus:bg-white outline-none transition-all placeholder-[#d4c3c9]" placeholder="john@example.com" required>
                </div>
                <div>
                  <label for="message" class="block font-dm text-[11px] font-medium uppercase tracking-[0.20em] text-[#b09aa2] mb-2">Message</label>
                  <textarea id="message" name="message" rows="4" class="w-full px-4 py-3 border border-[#f0d6df] bg-[#fff9fb] rounded-xl font-dm text-sm text-[#1e1118] focus:ring-2 focus:ring-[#e97c9d] focus:border-[#e97c9d] focus:bg-white outline-none transition-all resize-none placeholder-[#d4c3c9]" placeholder="How can we help you?" required></textarea>
                </div>
                <button type="submit" class="group/btn inline-flex w-full items-center justify-center gap-4 rounded-full bg-[#1e1118] px-8 py-4 font-dm text-[12px] font-medium uppercase tracking-[0.18em] text-white shadow-[0_8px_24px_rgba(30,17,24,0.18)] transition-all duration-400 ease-[cubic-bezier(.22,1,.36,1)] hover:bg-[#e97c9d] hover:-translate-y-0.5 hover:shadow-[0_12px_32px_rgba(233,124,157,0.35)] focus:outline-none cursor-pointer">
                  <span>Send Message</span>
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4 transition-transform duration-300 group-hover/btn:translate-x-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                  </svg>
                </button>
              </form>
            </div>
          </div>
        </div>
        
        {{-- WordPress Editor Content (if any is added) --}}
        <div class="mt-16 prose max-w-none text-[#6b5460] font-dm">
          @php(the_content())
        </div>
        
      </div>
    </section>

    {{-- Toast Notification --}}
    <div id="toast-notification" class="fixed bottom-24 right-6 z-50 transform transition-all duration-300 translate-y-24 opacity-0 pointer-events-none">
      <div id="toast-border" class="bg-white border-l-4 border-[#e97c9d] shadow-lg rounded-r-lg px-6 py-4 flex items-center gap-4 transition-colors">
        <div id="toast-icon" class="text-[#e97c9d] transition-colors">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div>
          <h4 id="toast-title" class="font-cormorant font-medium text-[#1e1118] text-lg">Success</h4>
          <p class="font-dm text-[#6b5460] text-sm mt-0.5" id="toast-message">Message sent successfully</p>
        </div>
      </div>
    </div>

    <script>
      // Wrapped in IIFE to run instantly on Turbo navigation without global scope leaks
      (() => {
        const form = document.getElementById('contact-form');
        const submitBtn = form.querySelector('button[type="submit"]');
        const btnText = submitBtn.querySelector('span');
        
        const toast = document.getElementById('toast-notification');
        const toastMessage = document.getElementById('toast-message');
        const toastTitle = document.getElementById('toast-title');
        const toastBorder = document.getElementById('toast-border');
        const toastIcon = document.getElementById('toast-icon');

        function showToast(message, type = 'success') {
          if (!toast || !toastMessage) return;
          toastMessage.textContent = message;

          if (type === 'error') {
            if (toastTitle) toastTitle.textContent = 'Error';
            if (toastBorder) {
              toastBorder.classList.remove('border-[#e97c9d]');
              toastBorder.classList.add('border-red-500');
            }
            if (toastIcon) {
              toastIcon.classList.remove('text-[#e97c9d]');
              toastIcon.classList.add('text-red-500');
              toastIcon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>';
            }
          } else {
            if (toastTitle) toastTitle.textContent = 'Success';
            if (toastBorder) {
              toastBorder.classList.remove('border-red-500');
              toastBorder.classList.add('border-[#e97c9d]');
            }
            if (toastIcon) {
              toastIcon.classList.remove('text-red-500');
              toastIcon.classList.add('text-[#e97c9d]');
              toastIcon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
            }
          }

          toast.classList.remove('translate-y-24', 'opacity-0');

          setTimeout(() => {
            toast.classList.add('translate-y-24', 'opacity-0');
          }, 3500);
        }

        form.addEventListener('submit', function (e) {
          e.preventDefault();
          
          const formData = new FormData(form);
          const originalText = btnText.textContent;
          btnText.textContent = 'Sending...';
          submitBtn.disabled = true;

          fetch('{{ admin_url('admin-ajax.php') }}', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
          })
          .then(res => res.json())
          .then(data => {
            const message = data.data?.message || (data.success ? 'Message sent!' : 'Failed to send.');
            if (data.success) {
              showToast(message, 'success');
              form.reset();
            } else {
              showToast(message, 'error');
            }
          })
          .catch(error => {
            showToast('An error occurred. Please try again.', 'error');
          })
          .finally(() => {
            btnText.textContent = originalText;
            submitBtn.disabled = false;
          });
        });
      })();
    </script>
  @endwhile
@endsection
