<footer class="bg-white border-t border-[#FFF8F6] pt-16 pb-8">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
      
      {{-- Brand --}}
      <div class="flex flex-col items-start">
        <a href="{{ home_url('/') }}" class="flex justify-center !no-underline">
          <!-- <img 
          src="@asset('resources/images/logo.png')" 
          alt="Gifts Made Simple"
          class="h-20 w-auto object-contain transition duration-300 hover:scale-105"
          > -->
          <img 
          src="@asset('resources/images/gifts_logo.png')" 
          alt="Gifts Made Simple"
          class="mix-blend-multiply w-40 md:w-48 h-auto object-contain transition duration-300 hover:scale-105"
          >
          </a>
        <p class="text-gray-600 text-sm leading-relaxed font-serif">
          Beautiful handcrafted idols and spiritual decor perfect for your home and gifting needs. Bringing divinity closer to you.
        </p>
      </div>

      {{-- Quick Links --}}
      <div>
        <h3 class="font-serif font-medium text-lg text-[#2a2a2a] mb-6">Quick Links</h3>
        <ul class="space-y-3 list-none p-0 m-0">
          <li><a href="{{ home_url('/') }}" class="text-gray-600 hover:text-[#E97C9D] transition-colors text-sm font-serif !no-underline">Home</a></li>
          <li><a href="{{ home_url('/shop') }}" class="text-gray-600 hover:text-[#E97C9D] transition-colors text-sm font-serif !no-underline">Shop Collection</a></li>
          <li><a href="{{ home_url('/contact-us') }}" class="text-gray-600 hover:text-[#E97C9D] transition-colors text-sm font-serif !no-underline">Contact Us</a></li>
        </ul>
      </div>

      {{-- Collections --}}
      <div>
        <h3 class="font-serif font-medium text-lg text-[#2a2a2a] mb-6">Shop</h3>
        <ul class="space-y-3 list-none p-0 m-0">
          <li><a href="{{ home_url('/product-category/divine-collection') }}" class="text-gray-600 hover:text-[#E97C9D] transition-colors text-sm font-serif !no-underline">Divine Collections</a></li>
          <li><a href="{{ home_url('/product-category/featured-idols/') }}" class="text-gray-600 hover:text-[#E97C9D] transition-colors text-sm font-serif !no-underline">Featured Collections</a></li> 
        </ul>
      </div>

      {{-- Contact --}}
      <div>
        <h3 class="font-serif font-medium text-lg text-[#2a2a2a] mb-6">Get in Touch</h3>
        <div class="flex flex-col gap-4">
          <a href="tel:+911234567890" class="text-gray-600 hover:text-[#E97C9D] transition-colors text-sm font-serif !no-underline flex items-center gap-2 group">
            <span class="w-8 h-8 rounded-full bg-[#FFF8F6] flex items-center justify-center text-[#E97C9D] group-hover:bg-[#E97C9D] group-hover:text-white transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
            </span>
            <span>+91 12345 67890</span>
          </a>
          <a href="mailto:support@giftsmadesimple.com" class="text-gray-600 hover:text-[#E97C9D] transition-colors text-sm font-serif !no-underline flex items-center gap-2 group">
            <span class="w-8 h-8 rounded-full bg-[#FFF8F6] flex items-center justify-center text-[#E97C9D] group-hover:bg-[#E97C9D] group-hover:text-white transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
            </span>
            <span>support@giftsmadesimple.com</span>
          </a>
        </div>
      </div>
    </div>

    <div class="border-t border-gray-100 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
      <p class="text-sm text-gray-500 font-serif m-0">
        &copy; {{ date('Y') }} Gifts Made Simple. All rights reserved.
      </p>
      <div class="flex flex-wrap items-center justify-center gap-4 mt-4 md:mt-0">
        <a href="{{ home_url('/terms-and-conditions') }}" class="text-gray-500 hover:text-[#e97c9d] transition-colors font-serif text-sm !no-underline">Terms & Conditions</a>
        <span class="text-gray-200">•</span>
        <a href="{{ home_url('/privacy-policy') }}" class="text-gray-500 hover:text-[#e97c9d] transition-colors font-serif text-sm !no-underline">Privacy Policy</a>
      </div>
    </div>
  </div>
</footer>