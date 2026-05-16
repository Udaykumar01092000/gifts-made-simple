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

  <section class="relative flex items-center justify-center overflow-hidden bg-[#FFF8F6] py-16 md:py-24 min-h-[70vh]">
    {{-- Dot-grid atmosphere --}}
    <div class="pointer-events-none absolute inset-0 z-0"
         style="background-image:radial-gradient(circle,rgba(233,124,157,0.10) 1px,transparent 1px);background-size:32px 32px;"></div>

    {{-- Ambient glow --}}
    <div class="pointer-events-none absolute -top-32 right-0 z-0 h-[500px] w-[500px] rounded-full"
         style="background:radial-gradient(ellipse,rgba(233,124,157,0.11) 0%,transparent 68%);"></div>

    <div class="relative z-10 mx-auto max-w-3xl px-6 lg:px-8 text-center">
      <p class="font-dm text-[11px] font-medium uppercase tracking-[0.30em] text-[#e97c9d] mb-4">Error 404</p>
      
      <h1 class="font-cormorant text-5xl md:text-7xl font-medium text-[#1e1118] mb-6 leading-tight">
        {!! __('Page not found', 'sage') !!}
      </h1>
      
      <p class="font-dm text-lg font-light text-[#6b5460] mb-10 max-w-xl mx-auto leading-relaxed">
        {!! __('Sorry, we couldn\'t find the page you\'re looking for. It might have been moved or no longer exists.', 'sage') !!}
      </p>
      
      <div class="flex items-center justify-center">
        <a href="{{ home_url('/') }}" class="group/btn inline-flex items-center justify-center gap-4 rounded-full bg-[#1e1118] px-8 py-4 font-dm text-[12px] font-medium uppercase tracking-[0.18em] text-white shadow-[0_8px_24px_rgba(30,17,24,0.18)] transition-all duration-400 ease-[cubic-bezier(.22,1,.36,1)] hover:bg-[#e97c9d] hover:-translate-y-0.5 hover:shadow-[0_12px_32px_rgba(233,124,157,0.35)] focus:outline-none !no-underline">
          <span>{!! __('Go back home', 'sage') !!}</span>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4 transition-transform duration-300 group-hover/btn:translate-x-1">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
          </svg>
        </a>
      </div>
    </div>
  </section>
@endsection