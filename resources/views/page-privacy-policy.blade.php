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
          --legal-surface: rgba(255, 255, 255, 0.94);
          --legal-surface-strong: #ffffff;
          --legal-heading: #24161d;
          --legal-text: #6b5460;
          --legal-muted: #b09aa2;
          --legal-accent: #e97c9d;
          --legal-accent-deep: #c45a7a;
          --legal-border: rgba(231, 194, 207, 0.82);
          --legal-highlight: #fff1f5;
          --legal-shadow: 0 24px 80px rgba(233, 124, 157, 0.12);
          background-color: var(--legal-bg);
        }

        .font-cormorant { font-family: 'Cormorant Garamond', serif !important; }
        .font-dm { font-family: 'DM Sans', sans-serif !important; }

        .legal-shell {
          position: relative;
          overflow: hidden;
          border: 1px solid rgba(240, 214, 223, 0.85);
          background: linear-gradient(180deg, rgba(255, 249, 251, 0.98) 0%, rgba(255, 255, 255, 0.98) 100%);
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

        .legal-panel {
          position: relative;
          z-index: 1;
          border: 1px solid rgba(255, 255, 255, 0.65);
          border-radius: 26px;
          background: var(--legal-surface);
        }

        .legal-intro {
          display: grid;
          gap: 1rem;
          margin-bottom: 2rem;
          padding-bottom: 2rem;
          border-bottom: 1px solid rgba(231, 194, 207, 0.7);
        }

        .legal-intro-copy {
          max-width: 42rem;
          margin: 0;
          color: var(--legal-text);
        }

        .legal-summary-grid {
          display: grid;
          grid-template-columns: repeat(3, minmax(0, 1fr));
          gap: 1rem;
          margin-top: 1rem;
        }

        .legal-summary-card {
          border: 1px solid var(--legal-border);
          border-radius: 1.2rem;
          background: rgba(255, 255, 255, 0.82);
          padding: 1rem 1rem 1.1rem;
        }

        .legal-summary-card p {
          margin: 0;
        }

        .legal-summary-card-label {
          margin-bottom: 0.45rem !important;
          color: var(--legal-muted) !important;
        }

        .legal-summary-card-text {
          color: var(--legal-heading) !important;
        }

        .legal-anchor-nav {
          display: flex;
          flex-wrap: wrap;
          gap: 0.75rem;
          margin: 0 0 2rem;
        }

        .legal-anchor-nav a {
          display: inline-flex;
          align-items: center;
          border: 1px solid rgba(231, 194, 207, 0.9);
          border-radius: 9999px;
          background: rgba(255, 255, 255, 0.9);
          padding: 0.7rem 1rem;
          color: var(--legal-heading);
          text-decoration: none;
          transition: transform 0.25s ease, border-color 0.25s ease, color 0.25s ease;
        }

        .legal-anchor-nav a:hover {
          transform: translateY(-1px);
          border-color: rgba(233, 124, 157, 0.9);
          color: var(--legal-accent-deep);
        }

        .legal-content {
          position: relative;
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

        .legal-content h2 {
          position: relative;
          font-size: clamp(1.75rem, 3vw, 2.45rem) !important;
          margin-top: 3rem !important;
          margin-bottom: 1rem !important;
          padding-bottom: 0.85rem !important;
          border-bottom: 1px solid var(--legal-border) !important;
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
          font-size: clamp(1.35rem, 2.3vw, 1.8rem) !important;
          margin-top: 2rem !important;
          margin-bottom: 0.85rem !important;
        }

        .legal-content h4 {
          font-size: 1rem !important;
          margin-top: 1.6rem !important;
          margin-bottom: 0.75rem !important;
          text-transform: uppercase;
          letter-spacing: 0.14em;
        }

        .legal-content p {
          margin: 0 0 1.25rem;
          font-size: 1rem;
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

        .legal-content .legal-data-table {
          width: 100%;
          border-collapse: collapse;
          margin: 1.8rem 0;
          overflow: hidden;
          border-radius: 1rem;
          border: 1px solid var(--legal-border);
          background: var(--legal-surface-strong);
        }

        .legal-content .legal-data-table :where(th, td) {
          padding: 0.95rem 1rem;
          border-bottom: 1px solid rgba(240, 214, 223, 0.7);
          text-align: left;
          vertical-align: top;
        }

        .legal-content .legal-data-table th {
          color: var(--legal-heading);
          background: rgba(255, 241, 245, 0.9);
          font-weight: 600;
        }

        .legal-content .legal-data-table tr:last-child td {
          border-bottom: 0;
        }

        .legal-contact-card {
          border: 1px solid var(--legal-border);
          border-radius: 1.3rem;
          background: rgba(255, 255, 255, 0.82);
          padding: 1.2rem 1.25rem;
          margin-top: 1.5rem;
        }

        .legal-contact-card p:last-child {
          margin-bottom: 0;
        }

        @media (max-width: 900px) {
          .legal-summary-grid {
            grid-template-columns: 1fr;
          }
        }

        @media (max-width: 768px) {
          .legal-shell {
            box-shadow: 0 18px 44px rgba(233, 124, 157, 0.1);
          }

          .legal-panel {
            border-radius: 22px;
          }

          .legal-anchor-nav {
            gap: 0.6rem;
          }

          .legal-anchor-nav a {
            padding: 0.65rem 0.9rem;
          }

          .legal-content p,
          .legal-content :where(ul, ol) {
            font-size: 0.95rem;
            line-height: 1.8;
          }

          .legal-content .legal-data-table {
            border: 0;
            border-radius: 0;
            background: transparent;
            margin: 1.6rem 0;
          }

          .legal-content .legal-data-table thead {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
          }

          .legal-content .legal-data-table tbody {
            display: grid;
            gap: 0.9rem;
          }

          .legal-content .legal-data-table tr {
            display: block;
            overflow: hidden;
            border: 1px solid var(--legal-border);
            border-radius: 1.15rem;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 14px 32px rgba(233, 124, 157, 0.08);
          }

          .legal-content .legal-data-table td {
            display: grid;
            grid-template-columns: minmax(0, 92px) 1fr;
            gap: 0.75rem;
            padding: 0.9rem 1rem;
            border-bottom: 1px solid rgba(240, 214, 223, 0.65);
          }

          .legal-content .legal-data-table td:last-child {
            border-bottom: 0;
          }

          .legal-content .legal-data-table td::before {
            content: attr(data-label);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.68rem;
            font-weight: 500;
            line-height: 1.45;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--legal-muted);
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
      <div class="pointer-events-none absolute inset-0 z-0"
           style="background-image:radial-gradient(circle,rgba(233,124,157,0.10) 1px,transparent 1px);background-size:32px 32px;"></div>

      <div class="pointer-events-none absolute -top-32 right-0 z-0 h-[500px] w-[500px] rounded-full"
           style="background:radial-gradient(ellipse,rgba(233,124,157,0.11) 0%,transparent 68%);"></div>

      <div class="pointer-events-none absolute -bottom-40 -left-24 z-0 h-[340px] w-[340px] rounded-full"
           style="background:radial-gradient(circle,rgba(255,214,225,0.72) 0%,transparent 72%);"></div>

      <div class="relative z-10 mx-auto max-w-5xl px-6 lg:px-8">
        <div class="mx-auto mb-14 max-w-3xl text-center">
          <span class="legal-meta-chip font-dm rounded-full text-[11px] font-medium uppercase tracking-[0.28em]">
            Privacy & Data Use
          </span>
          <h1 class="font-cormorant mb-4 text-4xl font-medium leading-snug text-[#1e1118] md:text-5xl">
            {!! get_the_title() !!}
          </h1>
          <p class="font-dm text-sm uppercase tracking-[0.20em] text-[#b09aa2]">
            Last Updated: {{ get_the_modified_date('F j, Y') }}
          </p>
        </div>

        <div class="legal-shell rounded-[32px] p-0 md:p-14">
          <div class="legal-panel p-6 md:p-10">
            <div class="legal-intro">
              <div>
                <p class="font-dm mb-2 text-[11px] font-medium uppercase tracking-[0.24em] text-[#b09aa2]">Privacy Overview</p>
                <p class="font-cormorant text-2xl font-medium leading-tight text-[#24161d]">A clear explanation of what we collect, why we collect it, and how we protect it.</p>
              </div>

              <p class="legal-intro-copy font-dm text-sm leading-7">
                This Privacy Policy explains how Gifts Made Simple collects, uses, stores, and protects information when you browse our catalog, shortlist products in your cart, and continue your enquiry with us on WhatsApp or through direct communication.
              </p>

              <div class="legal-summary-grid">
                <div class="legal-summary-card">
                  <p class="legal-summary-card-label font-dm text-[10px] font-medium uppercase tracking-[0.24em]">What We Collect</p>
                  <p class="legal-summary-card-text font-cormorant text-xl font-medium leading-tight">Contact details, enquiry details, shortlisted products, and basic website usage data.</p>
                </div>
                <div class="legal-summary-card">
                  <p class="legal-summary-card-label font-dm text-[10px] font-medium uppercase tracking-[0.24em]">How We Use It</p>
                  <p class="legal-summary-card-text font-cormorant text-xl font-medium leading-tight">To answer WhatsApp enquiries, understand product interest, improve the catalog, and provide support.</p>
                </div>
                <div class="legal-summary-card">
                  <p class="legal-summary-card-label font-dm text-[10px] font-medium uppercase tracking-[0.24em]">Your Control</p>
                  <p class="legal-summary-card-text font-cormorant text-xl font-medium leading-tight">You can request access, correction, or deletion of your information.</p>
                </div>
              </div>
            </div>

            <div class="legal-anchor-nav font-dm text-[11px] font-medium uppercase tracking-[0.18em]">
              <a href="#information-we-collect">Information</a>
              <a href="#how-we-use-information">Use of Data</a>
              <a href="#sharing-and-disclosure">Sharing</a>
              <a href="#cookies-and-analytics">Cookies</a>
              <a href="#your-rights">Your Rights</a>
              <a href="#contact-us">Contact</a>
            </div>

            <div class="legal-content font-dm text-[16px] font-normal text-[#6b5460]">
              <blockquote>
                We do not sell your personal information, and we do not collect payment details on this website. We use your information only to run the catalog, respond to enquiries, and support customer communication.
              </blockquote>

              <h2 id="information-we-collect">1. Information We Collect</h2>
              <p>We may collect personal and non-personal information when you browse our website, add products to your cart, contact us, or send a product enquiry through WhatsApp or other communication channels.</p>

              <h3>Personal Information</h3>
              <ul>
                <li>Your name, phone number, email address, and any message you submit through forms, WhatsApp, or direct enquiry.</li>
                <li>Details about the products you shortlist, add to cart, or ask about while requesting pricing, availability, bulk quantities, or delivery support.</li>
                <li>Any additional information you choose to share with us during product discussions, customization requests, delivery coordination, or customer support.</li>
              </ul>

              <h3>Technical Information</h3>
              <ul>
                <li>IP address, browser type, device information, pages visited, referring pages, and basic on-site interaction data.</li>
                <li>Cookie and session data used to remember your cart selections, browsing preferences, and basic website functionality.</li>
              </ul>

              <table class="legal-data-table">
                <thead>
                  <tr>
                    <th>Category</th>
                    <th>Examples</th>
                    <th>Why We Collect It</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td data-label="Category">Contact Details</td>
                    <td data-label="Examples">Name, email, phone number, WhatsApp or enquiry message details</td>
                    <td data-label="Why We Collect It">To respond to enquiries, continue conversations on WhatsApp, and provide support</td>
                  </tr>
                  <tr>
                    <td data-label="Category">Enquiry & Cart Information</td>
                    <td data-label="Examples">Products added to cart, requested quantities, product interest, enquiry messages</td>
                    <td data-label="Why We Collect It">To understand what products you are interested in and respond accurately on WhatsApp or direct communication</td>
                  </tr>
                  <tr>
                    <td data-label="Category">Website Usage Data</td>
                    <td data-label="Examples">IP address, browser, pages visited, session data</td>
                    <td data-label="Why We Collect It">To improve performance, security, and overall shopping experience</td>
                  </tr>
                </tbody>
              </table>

              <h2 id="how-we-use-information">2. How We Use Your Information</h2>
              <p>We use collected information for business and service-related purposes, including:</p>
              <ul>
                <li>Responding to WhatsApp enquiries, product questions, and bulk product requests.</li>
                <li>Reviewing the items you added to your cart so we can understand the products you want to discuss with us.</li>
                <li>Sending follow-ups related to your enquiry, product availability, customization, or delivery discussion.</li>
                <li>Improving website performance, product presentation, and user experience.</li>
                <li>Preventing fraud, unauthorized access, misuse of the website, or spam enquiries.</li>
                <li>Complying with legal, tax, accounting, and regulatory requirements.</li>
              </ul>

              <h2 id="sharing-and-disclosure">3. Sharing and Disclosure of Information</h2>
              <p>We may share information only where necessary to operate our business and provide our services.</p>

              <h3>We may share information with</h3>
              <ul>
                <li>WhatsApp or related communication platforms when you choose to contact us through those services.</li>
                <li>Shipping, delivery, or logistics partners only if an enquiry later becomes an offline order that needs fulfilment support.</li>
                <li>Website, hosting, analytics, or technical service providers who support the operation and security of the site.</li>
                <li>Professional advisers or authorities where disclosure is required by law, legal process, or to protect our rights.</li>
              </ul>

              <p>We do not rent or sell your personal information to third parties for their independent marketing use.</p>

              <h2 id="cookies-and-analytics">4. Cookies and Similar Technologies</h2>
              <p>Our website may use cookies, local storage, and similar technologies to keep the site functional and improve your browsing experience.</p>
              <ul>
                <li>Remembering items in your cart or preferences while you browse the catalog.</li>
                <li>Supporting basic website functionality, session handling, and smoother enquiry flow.</li>
                <li>Understanding how visitors use the site so we can improve speed, design, and product discovery.</li>
              </ul>
              <p>You can usually control cookies through your browser settings. Disabling some cookies may affect site functionality.</p>

              <h2>5. WhatsApp Enquiries and Third-Party Services</h2>
              <p>This website works as a catalog. Customers can browse products, add multiple items to the cart, and then move to WhatsApp to send those selected products to us for discussion. Pricing, availability, bulk requirements, customization, delivery details, and final order confirmation are handled directly in that conversation.</p>
              <p>We do not process payments on this website and we do not collect card or bank payment details through the site. If you communicate with us through WhatsApp, Meta or WhatsApp may process information according to their own privacy policies. Our website may also use embedded services, maps, analytics tools, or messaging integrations, and those providers may collect information according to their own policies.</p>

              <h2>6. Data Retention</h2>
              <p>We retain information for as long as reasonably necessary to fulfil the purposes described in this policy, including handling enquiries, maintaining customer communication, legal compliance, record keeping, fraud prevention, and dispute resolution.</p>
              <ul>
                <li>Enquiry records and product discussions may be retained so we can continue customer conversations and respond accurately to future follow-ups.</li>
                <li>Support conversations may be retained to help us handle future questions and improve service quality.</li>
                <li>Technical logs may be stored temporarily for security, debugging, and system monitoring.</li>
              </ul>

              <h2>7. Data Security</h2>
              <p>We use reasonable technical and organizational safeguards to protect personal information from unauthorized access, misuse, loss, disclosure, or alteration. However, no method of transmission over the internet or electronic storage is completely secure, so we cannot guarantee absolute security.</p>

              <h2 id="your-rights">8. Your Rights and Choices</h2>
              <p>Depending on applicable law, you may have the right to request access to, correction of, or deletion of your personal information. You may also request that we limit certain processing or update inaccurate details.</p>
              <ul>
                <li>Request a copy of the personal information we hold about you.</li>
                <li>Ask us to correct incomplete or inaccurate information.</li>
                <li>Ask us to delete information where we no longer need it for legitimate business or legal purposes.</li>
                <li>Opt out of non-essential promotional communications at any time.</li>
              </ul>

              <h2>9. Children's Privacy</h2>
              <p>Our website is not intended for children under the age of 13, and we do not knowingly collect personal information from children. If you believe a child has submitted personal information to us, please contact us so we can review and remove it where appropriate.</p>

              <h2>10. Changes to This Privacy Policy</h2>
              <p>We may update this Privacy Policy from time to time to reflect changes in our website, services, legal obligations, or business practices. Any changes will be posted on this page with the updated revision date shown above.</p>

              <h2 id="contact-us">11. Contact Us</h2>
              <p>If you have any questions about this Privacy Policy or how your information is handled, please contact us using the details below.</p>

              <div class="legal-contact-card">
                <p><strong>Gifts Made Simple</strong></p>
                <p>Email: <a href="mailto:support@giftsmadesimple.com">support@giftsmadesimple.com</a></p>
                <p>Phone: <a href="tel:+911234567890">+91 12345 67890</a></p>
                <p>Website: <a href="{{ home_url('/') }}">{{ home_url('/') }}</a></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  @endwhile
@endsection
