{{--
  Template Name: Legal Page
--}}

@extends('layouts.app')

@section('content')
  @once
    @push('head')
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
      <style>
        .legal-page {
          --legal-bg: #fff7f4;
          --legal-surface: rgba(255, 255, 255, 0.92);
          --legal-surface-strong: #ffffff;
          --legal-border: #f0d6df;
          --legal-border-strong: #e7c2cf;
          --legal-heading: #24161d;
          --legal-text: #6b5460;
          --legal-muted: #b09aa2;
          --legal-accent: #e97c9d;
          --legal-accent-deep: #c45a7a;
          --legal-highlight: #fff1f5;
          --legal-shadow: 0 24px 80px rgba(233, 124, 157, 0.12);
          background-color: var(--legal-bg);
        }

        .font-cormorant { font-family: 'Cormorant Garamond', serif !important; }
        .font-dm        { font-family: 'DM Sans', sans-serif !important; }

        .legal-shell {
          position: relative;
          overflow: hidden;
          border: 1px solid rgba(240, 214, 223, 0.85);
          background:
            linear-gradient(180deg, rgba(255, 249, 251, 0.98) 0%, rgba(255, 255, 255, 0.98) 100%);
          box-shadow: var(--legal-shadow);
          backdrop-filter: blur(10px);
        }

        .legal-shell::before {
          content: '';
          position: absolute;
          inset: 0;
          pointer-events: none;
          background:
            radial-gradient(circle at top right, rgba(233, 124, 157, 0.14), transparent 26%),
            linear-gradient(135deg, rgba(255, 255, 255, 0) 0%, rgba(255, 241, 245, 0.35) 100%);
        }

        .legal-meta-chip {
          display: inline-flex;
          align-items: center;
          gap: 0.65rem;
          border: 1px solid rgba(231, 194, 207, 0.9);
          background: rgba(255, 255, 255, 0.75);
          padding: 0.7rem 1rem;
          color: var(--legal-muted);
          box-shadow: 0 14px 32px rgba(233, 124, 157, 0.08);
          backdrop-filter: blur(10px);
        }

        .legal-meta-chip::before {
          content: '';
          display: block;
          width: 0.5rem;
          height: 0.5rem;
          border-radius: 9999px;
          background: var(--legal-accent);
          box-shadow: 0 0 0 6px rgba(233, 124, 157, 0.12);
        }

        .legal-content {
          position: relative;
          color: var(--legal-text);
        }

        .legal-panel {
          position: relative;
          z-index: 1;
          border: 1px solid rgba(255, 255, 255, 0.6);
          border-radius: 26px;
          background: var(--legal-surface);
        }

        .legal-overview {
          display: flex;
          flex-direction: column;
          gap: 1rem;
          margin-bottom: 2rem;
          padding-bottom: 1.5rem;
          border-bottom: 1px solid rgba(231, 194, 207, 0.7);
        }

        .legal-overview-label {
          margin: 0 0 0.5rem;
          color: var(--legal-muted);
        }

        .legal-overview-title {
          margin: 0;
          color: var(--legal-heading);
        }

        .legal-overview-text {
          max-width: 32rem;
          margin: 0;
          color: var(--legal-text);
        }

        .legal-content > :first-child,
        .legal-content .wp-block-group > :first-child {
          margin-top: 0 !important;
        }

        .legal-content > :last-child,
        .legal-content .wp-block-group > :last-child {
          margin-bottom: 0 !important;
        }

        .legal-content :where(h1, h2, h3, h4) {
          font-family: 'Cormorant Garamond', serif !important;
          color: var(--legal-heading) !important;
          font-weight: 600 !important;
          letter-spacing: 0.01em;
          line-height: 1.14 !important;
          text-wrap: balance;
          scroll-margin-top: 7rem;
        }

        .legal-content h1 {
          font-size: clamp(2.25rem, 4vw, 3.4rem) !important;
          margin-top: 2rem !important;
          margin-bottom: 1.25rem !important;
        }

        .legal-content h2 {
          position: relative;
          font-size: clamp(1.75rem, 3vw, 2.45rem) !important;
          margin-top: 3rem !important;
          margin-bottom: 1rem !important;
          padding-bottom: 0.85rem !important;
          border-bottom: 1px solid rgba(231, 194, 207, 0.85) !important;
        }

        .legal-content h2::after {
          content: '';
          position: absolute;
          left: 0;
          bottom: -1px;
          width: 4.5rem;
          height: 2px;
          background: linear-gradient(90deg, var(--legal-accent), rgba(233, 124, 157, 0));
        }

        .legal-content h3 {
          font-size: clamp(1.4rem, 2.5vw, 1.9rem) !important;
          margin-top: 2.25rem !important;
          margin-bottom: 0.9rem !important;
        }

        .legal-content h4 {
          font-size: clamp(1.1rem, 2vw, 1.35rem) !important;
          margin-top: 1.8rem !important;
          margin-bottom: 0.75rem !important;
          text-transform: uppercase;
          letter-spacing: 0.14em;
        }

        .legal-content p {
          margin: 0 0 1.25rem;
          font-size: 1rem;
          font-weight: 400;
          line-height: 1.9;
          color: var(--legal-text);
          letter-spacing: 0.01em;
        }

        .legal-content :where(ul, ol) {
          margin: 0 0 1.6rem;
          padding-left: 1.5rem !important;
          color: var(--legal-text);
          line-height: 1.85;
          letter-spacing: 0.01em;
        }

        .legal-content ul {
          list-style: none !important;
          padding-left: 0 !important;
        }

        .legal-content ul li {
          position: relative;
          padding-left: 1.7rem;
        }

        .legal-content ul li::before {
          content: '';
          position: absolute;
          left: 0;
          top: 0.85rem;
          width: 0.55rem;
          height: 0.55rem;
          border-radius: 9999px;
          background: linear-gradient(135deg, var(--legal-accent), #f2a7be);
          box-shadow: 0 0 0 5px rgba(233, 124, 157, 0.12);
        }

        .legal-content ol {
          list-style: decimal !important;
          padding-left: 1.55rem !important;
        }

        .legal-content li {
          margin-bottom: 0.95rem;
        }

        .legal-content ol li::marker {
          color: var(--legal-accent);
          font-weight: 700;
        }

        .legal-content :where(strong, b) {
          font-weight: 700 !important;
          color: var(--legal-heading);
        }

        .legal-content a {
          color: var(--legal-accent-deep);
          text-decoration: none;
          border-bottom: 1px solid rgba(233, 124, 157, 0.45);
          transition: color 0.25s ease, border-color 0.25s ease, background-size 0.25s ease;
          background-image: linear-gradient(rgba(233, 124, 157, 0.12), rgba(233, 124, 157, 0.12));
          background-repeat: no-repeat;
          background-size: 100% 0;
          background-position: 0 100%;
        }

        .legal-content a:hover {
          color: var(--legal-accent-deep);
          border-bottom-color: rgba(196, 90, 122, 0.65);
          background-size: 100% 100%;
        }

        .legal-content blockquote {
          margin: 1.8rem 0;
          border-left: 3px solid rgba(233, 124, 157, 0.6);
          background: var(--legal-highlight);
          padding: 1rem 1.2rem;
          color: #5b444f;
        }

        .legal-content hr {
          margin: 2rem 0;
          border: 0;
          border-top: 1px solid rgba(231, 194, 207, 0.85);
        }

        .legal-content table {
          width: 100%;
          border-collapse: collapse;
          margin: 1.8rem 0;
          overflow: hidden;
          border-radius: 1rem;
          border: 1px solid rgba(231, 194, 207, 0.85);
          background: var(--legal-surface-strong);
        }

        .legal-content :where(th, td) {
          padding: 0.95rem 1rem;
          border-bottom: 1px solid rgba(240, 214, 223, 0.7);
          text-align: left;
        }

        .legal-content th {
          color: var(--legal-heading);
          background: rgba(255, 241, 245, 0.9);
          font-weight: 600;
        }

        .legal-content tr:last-child td {
          border-bottom: 0;
        }

        .legal-content :where(.wp-block-group, .wp-block-columns) {
          margin-bottom: 1.5rem;
        }

        @media (max-width: 768px) {
          .legal-shell {
            box-shadow: 0 18px 44px rgba(233, 124, 157, 0.1);
          }

          .legal-panel {
            border-radius: 22px;
          }

          .legal-content p,
          .legal-content :where(ul, ol) {
            font-size: 0.95rem;
            line-height: 1.8;
          }
        }

        @media (min-width: 768px) {
          .legal-overview {
            flex-direction: row;
            align-items: flex-end;
            justify-content: space-between;
          }
        }
      </style>
    @endpush
  @endonce

  @while(have_posts())
    @php
      the_post();
    @endphp
    <section class="legal-page relative overflow-hidden py-16 md:py-24 min-h-[70vh]">

      {{-- Dot-grid atmosphere --}}
      <div class="pointer-events-none absolute inset-0 z-0"
           style="background-image:radial-gradient(circle,rgba(233,124,157,0.10) 1px,transparent 1px);background-size:32px 32px;"></div>

      {{-- Ambient glow --}}
      <div class="pointer-events-none absolute -top-32 right-0 z-0 h-[500px] w-[500px] rounded-full"
           style="background:radial-gradient(ellipse,rgba(233,124,157,0.11) 0%,transparent 68%);"></div>
      <div class="pointer-events-none absolute -bottom-40 -left-24 z-0 h-[340px] w-[340px] rounded-full"
           style="background:radial-gradient(circle,rgba(255,214,225,0.72) 0%,transparent 72%);"></div>

      <div class="relative z-10 mx-auto max-w-5xl px-6 lg:px-8">

        <div class="mx-auto mb-14 max-w-3xl text-center">
          <span class="legal-meta-chip font-dm rounded-full text-[11px] font-medium uppercase tracking-[0.28em]">
            Legal Information
          </span>
          <h1 class="font-cormorant text-4xl md:text-5xl font-medium text-[#1e1118] mb-4 leading-snug">
            {!! get_the_title() !!}
          </h1>
          <p class="font-dm text-sm text-[#b09aa2] uppercase tracking-[0.20em]">
            Last Updated: {{ get_the_modified_date('F j, Y') }}
          </p>
        </div>

        <div class="legal-shell rounded-[32px] p-0 md:p-14">
          <div class="legal-panel p-6 md:p-10">
            <div class="legal-overview">
              <div>
                <p class="legal-overview-label font-dm text-[11px] font-medium uppercase tracking-[0.24em]">Document Overview</p>
                <p class="legal-overview-title font-cormorant text-2xl font-medium leading-tight">Clear policies, easy to read.</p>
              </div>
            </div>

          <div class="legal-content font-dm text-[16px] font-normal text-[#6b5460]">

            @php
              $rawContent = get_the_content();
              $hasContent = ! empty(trim(strip_tags((string) $rawContent)));
              $pageTitle  = get_the_title();
            @endphp

            @if ($hasContent)

              {!! apply_filters('the_content', $rawContent) !!}

            @elseif ($pageTitle === 'Terms and Conditions')

              <h2>1. Introduction</h2>
              <p>Welcome to Gifts Made Simple. These terms and conditions outline the rules and regulations for the use of our website. By accessing this website we assume you accept these terms and conditions. Do not continue to use Gifts Made Simple if you do not agree to take all of the terms and conditions stated on this page.</p>

              <h2>2. Intellectual Property Rights</h2>
              <p>Other than the content you own, under these Terms, Gifts Made Simple and/or its licensors own all the intellectual property rights and materials contained in this Website. You are granted limited license only for purposes of viewing the material contained on this Website.</p>

              <h2>3. Restrictions</h2>
              <p>You are specifically restricted from all of the following:</p>
              <ul>
                <li>publishing any Website material in any other media;</li>
                <li>selling, sublicensing and/or otherwise commercializing any Website material;</li>
                <li>publicly performing and/or showing any Website material;</li>
                <li>using this Website in any way that is or may be damaging to this Website;</li>
                <li>using this Website contrary to applicable laws and regulations, or in any way may cause harm to the Website, or to any person or business entity;</li>
              </ul>

              <h2>4. Your Content</h2>
              <p>In these Website Standard Terms and Conditions, "Your Content" shall mean any audio, video text, images or other material you choose to display on this Website. By displaying Your Content, you grant Gifts Made Simple a non-exclusive, worldwide irrevocable, sub licensable license to use, reproduce, adapt, publish, translate and distribute it in any and all media.</p>

              <h2>5. No Warranties</h2>
              <p>This Website is provided "as is," with all faults, and Gifts Made Simple express no representations or warranties, of any kind related to this Website or the materials contained on this Website.</p>

              <h2>6. Limitation of Liability</h2>
              <p>In no event shall Gifts Made Simple, nor any of its officers, directors and employees, be held liable for anything arising out of or in any way connected with your use of this Website.</p>

            @elseif ($pageTitle === 'Privacy Policy')

              <h2>1. Information We Collect</h2>
              <p>We collect information from you when you place an enquiry or fill out a form. The types of personal information collected may include your name, email address, and phone number.</p>

              <h2>2. How We Use Your Information</h2>
              <p>Any of the information we collect from you may be used in one of the following ways:</p>
              <ul>
                <li>To personalize your experience</li>
                <li>To improve our website</li>
                <li>To improve customer service</li>
                <li>To process transactions and enquiries via WhatsApp.</li>
              </ul>

              <h2>3. How We Protect Your Information</h2>
              <p>We implement a variety of security measures to maintain the safety of your personal information. We do not sell, trade, or otherwise transfer to outside parties your personally identifiable information.</p>

              <h2>4. Your Consent</h2>
              <p>By using our site, you consent to our website's privacy policy.</p>

            @endif

          </div>
          </div>
        </div>

      </div>
    </section>
  @endwhile
@endsection
