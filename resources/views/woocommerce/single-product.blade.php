@extends('layouts.app')

@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap');

  :root {
    --cream:         #FBF7F8;
    --ivory:         #F5EEF1;
    --warm-white:    #FDF9FA;
    --charcoal:      #000000;
    --slate:         #1a1a1a;
    --mid:           #6B6068;
    --primary:       #e97c9d;
    --primary-light: #f0a3bb;
    --primary-dim:   #c45a7a;
    --primary-soft:  #fce8ef;
    --border:        #E5D5DB;
    --card-bg:       #FFFFFF;
  }

  .sp-page {
    background-color: var(--cream);
    font-family: 'Jost', sans-serif;
    color: var(--slate);
  }

  /* ── BREADCRUMB ── */
  .woocommerce-breadcrumb {
    display: none !important;
  }
  .sp-breadcrumb {
    max-width: 1280px;
    margin: 32px auto 0;
    padding: 0 32px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--mid);
  }
  .sp-breadcrumb a { color: var(--mid); text-decoration: none; transition: color 0.2s; }
  .sp-breadcrumb a:hover { color: var(--primary); }
  .sp-breadcrumb .sep { opacity: 0.4; }
  .sp-breadcrumb .current { color: var(--charcoal); }
  .sp-breadcrumb [class~="product_cat"] a,
  .sp-breadcrumb span a { color: var(--mid) !important; text-decoration: none !important; }
  .sp-breadcrumb span a:hover { color: var(--primary) !important; }
  @media (max-width: 750px) {
    .sp-breadcrumb {
      margin-top: 8px;
      padding: 0 16px;
      gap: 6px;
      flex-wrap: wrap;
      font-size: 8px;
      letter-spacing: 0.14em;
      line-height: 1.5;
    }
  }

  /* ── MAIN LAYOUT ── */
  .sp-body {
    max-width: 1280px;
    margin: 0 auto;
    padding: 32px 32px 80px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 72px;
    align-items: start;
  }
  @media (max-width: 900px) {
    .sp-body { grid-template-columns: 1fr; gap: 40px; padding: 32px 20px 60px; }
  }

  /* ── GALLERY ── */
  .sp-gallery { display: flex; flex-direction: column; gap: 12px; position: sticky; top: 20px; }
  @media (max-width: 900px) {
    .sp-gallery { position: static; }
  }

  .woocommerce-product-gallery { width: 100% !important; float: none !important; margin: 0 !important; opacity: 1 !important; }
  .woocommerce-product-gallery__wrapper { margin: 0; padding: 0; }

  .woocommerce-product-gallery__image {
    overflow: hidden;
    background: var(--ivory);
    border: 1px solid var(--border);
    cursor: crosshair;
  }
  .woocommerce-product-gallery__image a { display: block; cursor: crosshair; }
  .woocommerce-product-gallery__image img {
    width: 100% !important;
    aspect-ratio: 3 / 3.2;
    object-fit: contain !important;
    object-position: center !important;
    background: transparent;
    border: none;
    display: block;
    padding: 24px;
    transition: transform 0.15s ease-out;
    will-change: transform;
  }

  /* Sale flash inside gallery */
  .woocommerce-badge,
  .onsale {
    position: absolute;
    top: 16px;
    left: 16px;
    background: var(--primary) !important;
    color: #fff !important;
    font-family: 'Jost', sans-serif;
    font-size: 9px !important;
    font-weight: 500;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    padding: 5px 12px;
    border-radius: 0 !important;
    min-height: unset !important;
    min-width: unset !important;
    line-height: 1.4 !important;
  }

  /* Thumbnails */
  .flex-control-nav {
    display: grid !important;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    list-style: none;
    padding: 0;
    margin: 0 !important;
  }
  .flex-control-nav li { margin: 0 !important; }
  .flex-control-nav li img {
    width: 100% !important;
    aspect-ratio: 1;
    object-fit: contain !important;
    background: var(--ivory);
    border: 1px solid var(--border) !important;
    padding: 10px;
    cursor: pointer;
    transition: border-color 0.2s, opacity 0.2s;
    opacity: 0.65;
    border-radius: 0 !important;
    display: block;
  }
  .flex-control-nav li img.flex-active,
  .flex-control-nav li img:hover {
    border-color: var(--primary) !important;
    opacity: 1;
  }

  /* ── DETAILS ── */
  .sp-details { display: flex; flex-direction: column; }

  /* Category pill */
  .sp-cat-pill {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 16px;
  }
  .sp-cat-pill-line { width: 20px; height: 1px; background: var(--border); }
  .sp-cat-pill-text {
    font-size: 9px;
    font-weight: 500;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--primary);
  }
  .sp-cat-pill-text a { color: inherit !important; text-decoration: none !important; }

  /* Title */
  .sp-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(32px, 4vw, 50px);
    font-weight: 400;
    color: var(--charcoal);
    line-height: 1.05;
    letter-spacing: 0.01em;
    margin-bottom: 20px;
  }

  /* Price */
  .sp-price-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 24px;
    flex-wrap: wrap;
  }
  .sp-price-wrap .woocommerce-Price-amount { font-family: 'Jost', sans-serif; }
  .sp-price-wrap p.price,
  .sp-price-wrap span.price {
    font-family: 'Jost', sans-serif;
    font-size: 28px;
    font-weight: 500;
    color: var(--primary);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .sp-price-wrap del {
    font-size: 16px;
    font-weight: 300;
    color: var(--mid);
    opacity: 0.7;
  }
  .sp-price-wrap ins { text-decoration: none; }
  .sp-sale-tag {
    font-size: 9px;
    font-weight: 500;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    background: var(--primary-soft);
    border: 1px solid var(--border);
    color: var(--primary-dim);
    padding: 4px 10px;
  }

  /* Divider */
  .sp-divider { width: 100%; height: 1px; background: var(--border); margin-bottom: 24px; }

  /* Short description */
  .sp-short-desc {
    font-size: 14px;
    font-weight: 300;
    color: var(--mid);
    line-height: 1.9;
    margin-bottom: 28px;
  }
  .sp-short-desc p { margin-bottom: 12px; }

  /* Woo Add to Cart overrides */
  .sp-cart-area form.cart {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
  }

  /* Quantity */
  .sp-cart-area .quantity {
    display: flex;
    align-items: center;
    border: 1px solid var(--border);
    background: var(--card-bg);
    border-radius: 6px;
    overflow: hidden;
    flex-direction: row;
    position: relative;
  }
  .sp-cart-area input.qty {
    width: 46px;
    height: 50px;
    border: none;
    border-left: 1px solid var(--border);
    border-right: 1px solid var(--border);
    text-align: center;
    font-family: 'Jost', sans-serif;
    font-size: 15px;
    font-weight: 400;
    color: var(--charcoal);
    background: transparent;
    outline: none;
    -moz-appearance: textfield;
  }
  .sp-cart-area input.qty::-webkit-outer-spin-button,
  .sp-cart-area input.qty::-webkit-inner-spin-button { -webkit-appearance: none; }

  /* Qty up/down arrow buttons */
  .sp-qty-btn {
    width: 32px;
    height: 50px;
    border: none;
    background: var(--ivory);
    cursor: pointer;
    color: var(--mid);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.15s, color 0.15s;
    flex-shrink: 0;
    padding: 0;
  }
  .sp-qty-btn:hover { background: var(--primary-soft); color: var(--primary); }
  .sp-qty-btn svg { width: 10px; height: 10px; stroke: currentColor; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }

  /* Add to Cart button */
  .sp-cart-area button.single_add_to_cart_button,
  .sp-cart-area input[type="submit"],
  .sp-cart-area a.button {
    height: 50px;
    padding: 0 36px;
    background: var(--primary) !important;
    color: #fff !important;
    border: none !important;
    font-family: 'Jost', sans-serif;
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.3s ease;
    border-radius: 6px;
    flex: 1;
    min-width: 160px;
    box-shadow: none !important;
    outline: none !important;
  }
  .sp-cart-area button.single_add_to_cart_button:hover,
  .sp-cart-area input[type="submit"]:hover,
  .sp-cart-area a.button:hover {
    background: var(--primary-dim) !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(233, 124, 157, 0.35) !important;
  }
  .sp-cart-area button.single_add_to_cart_button.loading { opacity: 0.75; cursor: not-allowed; }
  .sp-cart-area button.single_add_to_cart_button.added { background: var(--primary-dim) !important; }

  /* Variation select */
  .sp-cart-area table.variations {
    width: 100%;
    margin-bottom: 20px;
    border: none;
    border-collapse: collapse;
  }
  .sp-cart-area table.variations th,
  .sp-cart-area table.variations td { border: none; padding: 0 0 14px 0; text-align: left; }
  .sp-cart-area table.variations label {
    font-size: 9px;
    font-weight: 500;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--charcoal);
  }
  .sp-cart-area table.variations select {
    width: 100%;
    height: 44px;
    padding: 0 14px;
    border: 1px solid var(--border);
    background: var(--card-bg);
    font-family: 'Jost', sans-serif;
    font-size: 13px;
    color: var(--charcoal);
    outline: none;
    border-radius: 6px;
    cursor: pointer;
    transition: border-color 0.2s;
  }
  .sp-cart-area table.variations select:focus { border-color: var(--primary); }
  .sp-cart-area .reset_variations {
    font-size: 10px;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--mid);
    text-decoration: none;
    display: inline-block;
    margin-top: 4px;
  }
  .sp-cart-area .reset_variations:hover { color: var(--primary); }
  .sp-cart-area .woocommerce-variation-price { margin-bottom: 16px; }

  /* WhatsApp */
  .sp-wa-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    border: 1px solid #25D366;
    color: #25D366;
    background-color: var(--card-bg);
    background-image: linear-gradient(#25D366, #25D366);
    background-position: left center;
    background-repeat: no-repeat;
    background-size: 0% 100%;
    padding: 14px 28px;
    font-family: 'Jost', sans-serif;
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    text-decoration: none;
    cursor: pointer;
    transition: background-size 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94), color 0.4s ease;
    width: 100%;
    margin-bottom: 28px;
    border-radius: 5px;
  }
  .sp-wa-btn:hover { background-size: 100% 100%; color: #fff; }
  .sp-wa-btn svg { width: 16px; height: 16px; fill: currentColor; flex-shrink: 0; }

  /* Trust bar */
  .sp-trust {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    padding: 20px 0;
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    margin-bottom: 24px;
  }
  .sp-trust-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 11px;
    font-weight: 400;
    color: var(--mid);
    letter-spacing: 0.03em;
  }
  .sp-trust-item svg { width: 15px; height: 15px; stroke: var(--primary); fill: none; stroke-width: 1.5; flex-shrink: 0; }

  /* Shipping note */
  .sp-ship-note {
    border-left: 3px solid var(--primary);
    padding: 14px 18px;
    background: var(--card-bg);
    border-top: 1px solid var(--border);
    border-right: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    font-size: 12px;
    font-weight: 300;
    color: var(--mid);
    line-height: 1.75;
  }
  .sp-ship-note strong {
    display: block;
    font-weight: 500;
    font-size: 11px;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--charcoal);
    margin-bottom: 4px;
  }

  /* ── NOTICES ── */
  .woocommerce-notices-wrapper .woocommerce-message {
    background: var(--primary);
    color: #fff;
    padding: 14px 24px;
    font-family: 'Jost', sans-serif;
    font-size: 13px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 32px;
  }
  .woocommerce-notices-wrapper .woocommerce-message a.button {
    background: #fff;
    color: var(--primary);
    padding: 7px 18px;
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    text-decoration: none;
    white-space: nowrap;
  }
  .woocommerce-notices-wrapper .woocommerce-error {
    background: var(--card-bg);
    border-left: 3px solid var(--primary-dim);
    padding: 14px 24px;
    list-style: none;
    font-family: 'Jost', sans-serif;
    font-size: 13px;
    color: var(--primary-dim);
    margin-bottom: 32px;
  }

  /* ── TABS (below product) ── */
  .woocommerce-tabs {
    background: var(--card-bg);
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    margin-top: 56px;
  }
  .sp-tabs-inner { max-width: 1280px; margin: 0 auto; padding: 0 32px 56px; }

  .woocommerce-tabs ul.tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 0;
    list-style: none;
    padding: 0;
    margin: 0 0 40px;
    border-bottom: 1px solid var(--border);
  }
  .woocommerce-tabs ul.tabs::before,
  .woocommerce-tabs ul.tabs::after { display: none; }
  .woocommerce-tabs ul.tabs li {
    padding: 0;
    margin: 0;
    border: none !important;
    background: none !important;
    border-radius: 0 !important;
  }
  .woocommerce-tabs ul.tabs li a {
    display: block;
    font-family: 'Jost', sans-serif;
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--mid);
    text-decoration: none;
    padding: 20px 32px 18px;
    border-bottom: 2px solid transparent;
    margin-bottom: -1px;
    transition: color 0.2s, border-color 0.2s;
  }
  .woocommerce-tabs ul.tabs li.active a,
  .woocommerce-tabs ul.tabs li a:hover {
    color: var(--primary);
    border-bottom-color: var(--primary);
  }
  .woocommerce-Tabs-panel {
    font-family: 'Jost', sans-serif;
    font-size: 14px;
    font-weight: 400;
    color: var(--mid);
    line-height: 1.9;
    max-width: 760px;
  }
  /* Hide only the first auto-generated WooCommerce heading */
  .woocommerce-Tabs-panel > h2:first-child { display: none; }
  
  .woocommerce-Tabs-panel h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 26px;
    font-weight: 500;
    color: var(--charcoal);
    margin-top: 32px;
    margin-bottom: 16px;
  }
  .woocommerce-Tabs-panel h3 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 22px;
    font-weight: 600;
    color: var(--charcoal);
    margin-top: 24px;
    margin-bottom: 12px;
  }
  .woocommerce-Tabs-panel b,
  .woocommerce-Tabs-panel strong {
    font-weight: 500;
    color: var(--charcoal);
  }
  .woocommerce-Tabs-panel a { color: var(--primary); text-decoration: underline; }
  .woocommerce-Tabs-panel a:hover { color: var(--primary-dim); }
  .woocommerce-Tabs-panel p { margin-bottom: 16px; }
  .woocommerce-Tabs-panel ul { margin: 0 0 16px 0; list-style: none; padding: 0; }
  .woocommerce-Tabs-panel ul li { position: relative; padding-left: 20px; margin-bottom: 8px; }
  .woocommerce-Tabs-panel ul li::before {
    content: '->';
    position: absolute;
    left: 0;
    color: var(--primary);
    font-weight: 500;
  }
  .woocommerce-Tabs-panel table { width: 100%; border-collapse: collapse; font-size: 13px; }
  .woocommerce-Tabs-panel table th,
  .woocommerce-Tabs-panel table td { padding: 10px 0; border-bottom: 1px solid var(--border); text-align: left; }
  .woocommerce-Tabs-panel table th { font-weight: 500; color: var(--charcoal); width: 40%; }

  /* Reviews */
  #reviews { max-width: 760px; }
  #reviews h3 { font-family: 'Cormorant Garamond', serif; font-size: 26px; font-weight: 400; color: var(--charcoal); margin-bottom: 24px; }
  #reviews .comment-text { background: var(--card-bg); border: 1px solid var(--border); padding: 20px 24px; margin-bottom: 16px; }
  #reviews .review { list-style: none; }
  #reviews .star-rating { color: var(--primary); font-size: 14px; }
  #reviews #reply-title { font-family: 'Cormorant Garamond', serif; font-size: 24px; font-weight: 400; color: var(--charcoal); margin-bottom: 20px; }
  #reviews textarea,
  #reviews input[type="text"],
  #reviews input[type="email"] {
    width: 100%;
    border: 1px solid var(--border);
    padding: 12px 16px;
    font-family: 'Jost', sans-serif;
    font-size: 13px;
    color: var(--charcoal);
    background: var(--card-bg);
    margin-bottom: 12px;
    outline: none;
    transition: border-color 0.2s;
    border-radius: 0;
  }
  #reviews textarea:focus,
  #reviews input:focus { border-color: var(--primary); }
  #reviews input[type="submit"] {
    background: var(--primary);
    color: #fff;
    border: none;
    padding: 14px 32px;
    font-family: 'Jost', sans-serif;
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.2s;
    border-radius: 0;
  }
  #reviews input[type="submit"]:hover { background: var(--primary-dim); }

  /* ── RELATED PRODUCTS ── */
  .related.products {
    max-width: 1280px;
    margin: 56px auto 0;
    padding: 0 32px 56px;
  }
  @media (max-width: 750px) {
    .related.products { padding: 0; }
  }
  .related.products > h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 30px;
    font-weight: 300;
    color: var(--charcoal);
    letter-spacing: 0.02em;
    text-align: center;
    margin-bottom: 8px;
  }
  .sp-related-sub {
    text-align: center;
    font-size: 10px;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--primary);
    margin-bottom: 32px;
  }

  /* Grid — clean gap, no background bleed */
  .related.products ul.products {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1px;
    border: 1px solid var(--border);
    list-style: none;
    padding: 0;
    margin: 0;
    background: transparent;
  }
  .related.products ul.products::before,
  .related.products ul.products::after {
    display: none !important;
  }
  @media (max-width: 1100px) { .related.products ul.products { grid-template-columns: repeat(3, 1fr); } }
  @media (max-width: 750px)  {
    .related.products ul.products {
      grid-template-columns: repeat(2, 1fr);
      gap: 16px;
      padding: 0 16px;
      border: none;
    }
  }
  @media (max-width: 480px)  { .related.products ul.products { grid-template-columns: 1fr; } }

  /* Card */
  .related.products ul.products li.product {
    background: var(--card-bg);
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
    transition: background 0.25s;
    text-align: left;
    width: 100%;
    margin: 0;
    border: none;
    border-radius: 0;
    box-shadow: none;
  }
  @media (max-width: 750px) {
    .related.products ul.products li.product {
      border: 1px solid var(--border);
    }
  }
  .related.products ul.products li.product:hover {
    background: var(--warm-white);
    transform: none;
    box-shadow: none;
  }
  .related.products ul.products li.product::after { 
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 3px;
    background: var(--primary);
    transform: scaleY(0);
    transform-origin: bottom;
    transition: transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    display: block;
    z-index: 3;
  }
  .related.products ul.products li.product:hover::after {
    transform: scaleY(1);
  }

  /* Image Link */
  .related.products ul.products li.product a.woocommerce-loop-product__link {
    display: flex;
    flex-direction: column;
    text-decoration: none;
    flex: 1;
    border: none;
    border-radius: 0;
    background: transparent;
  }
  .related.products ul.products li.product a img {
    width: 100% !important;
    height: auto !important;
    aspect-ratio: 4 / 5;
    object-fit: contain !important;
    object-position: center !important;
    background: var(--ivory) !important;
    mix-blend-mode: multiply !important;
    padding: 16px !important;
    display: block;
    transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    margin: 0 !important;
    border-radius: 0 !important;
  }
  .related.products ul.products li.product:hover a img {
    transform: scale(1.04);
  }

  /* Corner */
  .related.products ul.products li.product::before {
    content: '';
    position: absolute;
    top: 0; right: 0;
    width: 0; height: 0;
    border-style: solid;
    border-width: 0 36px 36px 0;
    border-color: transparent var(--primary) transparent transparent;
    opacity: 0;
    transition: opacity 0.2s;
    z-index: 2;
    pointer-events: none;
  }
  .related.products ul.products li.product:hover::before {
    opacity: 1;
  }

  /* Title */
  .related.products ul.products li.product .woocommerce-loop-product__title,
  .related.products ul.products li.product h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 18px;
    font-weight: 400;
    color: var(--charcoal);
    line-height: 1.3;
    margin: 0;
    padding: 16px 16px 4px;
    transition: color 0.2s;
    border-top: 1px solid var(--border);
    white-space: normal;
    overflow: visible;
  }
  .related.products ul.products li.product:hover .woocommerce-loop-product__title {
    color: var(--primary-dim);
  }

  /* Star Rating */
  .related.products ul.products li.product .star-rating {
    color: var(--primary);
    font-size: 12px;
    margin: 0 16px 4px;
    float: none;
  }

  /* Price */
  .related.products ul.products li.product .price {
    font-family: 'Jost', sans-serif;
    font-size: 16px;
    font-weight: 500;
    color: var(--primary);
    display: block;
    padding: 0 16px 8px;
    line-height: 1.4;
    margin: 0;
    flex: 1;
  }
  .related.products ul.products li.product .price del {
    font-weight: 300;
    font-size: 16px;
    color: var(--mid);
    opacity: 0.6;
    margin-right: 4px;
  }
  .related.products ul.products li.product .price ins { text-decoration: none; }

  /* Add to Cart button overrides */
  .woocommerce .related.products ul.products li.product .button {
    margin: auto 16px 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 40px;
    padding: 0 24px !important;
    font-family: 'Jost', sans-serif;
    font-size: 10px !important;
    font-weight: 500;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: #fff !important;
    background: var(--primary) !important;
    border: none !important;
    border-radius: 6px !important;
    text-decoration: none;
    box-shadow: none !important;
    outline: none !important;
    cursor: pointer;
    transition: all 0.3s ease;
    align-self: stretch;
    white-space: nowrap;
  }
  .woocommerce .related.products ul.products li.product .button:hover {
    background: var(--primary-dim) !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(233, 124, 157, 0.35) !important;
    color: #fff !important;
  }
  .woocommerce .related.products ul.products li.product .button::after { 
    display: none; 
  }

  /* Sale badge on related card */
  .related.products ul.products li.product .onsale {
    position: absolute;
    top: 12px;
    left: 12px;
    right: auto;
    background: var(--primary) !important;
    color: #fff !important;
    font-family: 'Jost', sans-serif;
    font-size: 9px !important;
    font-weight: 500;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    padding: 4px 10px;
    border-radius: 0 !important;
    min-height: unset !important;
    min-width: unset !important;
    line-height: 1.4 !important;
    z-index: 10;
  }

  /* Related Products Quantity Selector */
  .sp-related-cart-wrap {
    margin: auto 16px 16px;
    display: flex;
    gap: 8px;
    align-self: stretch;
  }
  .woocommerce .related.products ul.products li.product .sp-related-cart-wrap .button {
    margin: 0 !important;
    flex: 1;
    min-width: 0;
  }
  .sp-related-qty {
    display: flex;
    align-items: center;
    border: 1px solid var(--border);
    border-radius: 6px;
    background: var(--card-bg);
    overflow: hidden;
    width: 90px;
    flex-shrink: 0;
  }
  .sp-related-qty input.qty {
    width: 34px;
    height: 40px;
    border: none;
    border-left: 1px solid var(--border);
    border-right: 1px solid var(--border);
    text-align: center;
    font-family: 'Jost', sans-serif;
    font-size: 14px;
    font-weight: 400;
    color: var(--charcoal);
    background: transparent;
    outline: none;
    -moz-appearance: textfield;
    padding: 0;
  }
  .sp-related-qty input.qty::-webkit-outer-spin-button,
  .sp-related-qty input.qty::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
  .sp-related-qty .sp-qty-btn {
    width: 28px;
    height: 40px;
    border: none;
    background: var(--ivory);
    cursor: pointer;
    color: var(--mid);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.15s, color 0.15s;
    padding: 0;
  }
  .sp-related-qty .sp-qty-btn:hover {
    background: var(--primary-soft);
    color: var(--primary);
  }
  .sp-related-qty .sp-qty-btn svg {
    width: 10px;
    height: 10px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
  }

  /* ── TOAST NOTIFICATION ── */
  .sp-toast-container {
    position: fixed;
    bottom: 32px;
    right: 32px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 10px;
    pointer-events: none;
  }
  .sp-toast {
    background: var(--charcoal);
    color: #fff;
    padding: 16px 24px;
    font-family: 'Jost', sans-serif;
    font-size: 14px;
    font-weight: 400;
    border-radius: 6px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    display: flex;
    align-items: center;
    gap: 14px;
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.4s cubic-bezier(0.16, 1, 0.3, 1), transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    pointer-events: auto;
  }
  .sp-toast.show {
    opacity: 1;
    transform: translateY(0);
  }
  .sp-toast-icon {
    color: var(--primary);
    display: flex;
    flex-shrink: 0;
  }
  .sp-toast-icon svg {
    width: 20px; height: 20px;
    stroke: currentColor; stroke-width: 2;
    stroke-linecap: round; stroke-linejoin: round; fill: none;
  }
  @media (max-width: 750px) {
    .sp-toast-container { bottom: 20px; right: 20px; left: 20px; }
    .sp-toast { justify-content: center; }
  }
</style>

@php
  $cart_toast_msg = '';
  $cart_toast_param = '';
  $cart_toast_type = 'success';

  if (function_exists('wc_get_notices') && function_exists('wc_clear_notices')) {
    $woocommerce_notices = wc_get_notices();
    $visible_woocommerce_notices = $woocommerce_notices;

    if (!empty($woocommerce_notices['success'])) {
      $cart_product_id = 0;

      if (isset($_GET['add-to-cart'])) {
        $cart_product_id = absint(wp_unslash($_GET['add-to-cart']));
        $cart_toast_param = 'add-to-cart';
      } elseif (isset($_GET['added-to-cart'])) {
        $cart_product_id = absint(wp_unslash($_GET['added-to-cart']));
        $cart_toast_param = 'added-to-cart';
      }

      $cart_product = $cart_product_id ? wc_get_product($cart_product_id) : null;
      $cart_product_name = $cart_product ? $cart_product->get_name() : '';
      $cart_toast_msg = $cart_product_name
        ? sprintf('%s added to cart successfully.', $cart_product_name)
        : 'Product added to cart successfully.';

      unset($visible_woocommerce_notices['success']);
    }

    if (!empty($woocommerce_notices['error'])) {
      foreach ($woocommerce_notices['error'] as $key => $notice) {
        $msg_raw = is_array($notice) ? ($notice['notice'] ?? '') : $notice;
        $msg_clean = preg_replace('/<a\b[^>]*>(.*?)<\/a>/i', '', $msg_raw);
        $msg_text = trim(strip_tags($msg_clean));
        
        if (stripos($msg_text, 'stock') !== false || stripos($msg_text, 'cart') !== false) {
          $cart_toast_msg = html_entity_decode($msg_text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
          $cart_toast_type = 'error';
          unset($visible_woocommerce_notices['error'][$key]);
          break;
        }
      }
      if (empty($visible_woocommerce_notices['error'])) {
        unset($visible_woocommerce_notices['error']);
      }
    }

    wc_clear_notices();

    foreach ($visible_woocommerce_notices as $notice_type => $notices) {
      foreach ($notices as $notice) {
        $notice_text = is_array($notice) ? ($notice['notice'] ?? '') : $notice;
        $notice_data = is_array($notice) ? ($notice['data'] ?? []) : [];
        if ($notice_text) {
          wc_add_notice($notice_text, $notice_type, $notice_data);
        }
      }
    }
  }
@endphp

<div class="sp-page">

  {{-- NOTICES --}}
  @if(function_exists('wc_notice_count') && (wc_notice_count('error') || wc_notice_count('notice') || wc_notice_count('success')))
    <div class="max-w-[1280px] mx-auto px-8">
      <div class="woocommerce-notices-wrapper">
        @php wc_print_notices(); @endphp
      </div>
    </div>
  @endif

  @php 
    remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
    do_action('woocommerce_before_main_content'); 
  @endphp

  @while(have_posts())
    @php
      the_post();
      global $product;
      remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10);
    @endphp

    {{-- BREADCRUMB --}}
    <div class="sp-breadcrumb">
      <a href="{{ home_url('/') }}">Home</a>
      <span class="sep">/</span>
      <a href="{{ wc_get_page_permalink('shop') }}">Shop</a>
      @php $cats = wc_get_product_category_list($product->get_id(), '<span class="sep">/</span>'); @endphp
      @if($cats)
        <span class="sep">/</span>
        <span>{!! $cats !!}</span>
      @endif
      <span class="sep">/</span>
      <span class="current">{!! get_the_title() !!}</span>
    </div>

    {{-- MAIN GRID --}}
    <div class="sp-body">

      {{-- LEFT: GALLERY --}}
      <div class="sp-gallery">
        @php do_action('woocommerce_before_single_product_summary'); @endphp
      </div>

      {{-- RIGHT: DETAILS --}}
      <div class="sp-details">

        {{-- Category pill --}}
        @php $cat_list = wc_get_product_category_list($product->get_id(), ', '); @endphp
        @if($cat_list)
          <div class="sp-cat-pill">
            <span class="sp-cat-pill-line"></span>
            <span class="sp-cat-pill-text">{!! strip_tags($cat_list) !!}</span>
          </div>
        @endif

        {{-- Title --}}
        <h1 class="sp-title">{!! get_the_title() !!}</h1>

        {{-- Star rating --}}
        @if($product->get_review_count() > 0)
          <div class="flex items-center gap-2 mb-5">
            <div class="text-[#e97c9d] text-sm">
              @php echo wc_get_rating_html($product->get_average_rating()); @endphp
            </div>
            <span style="font-size:11px;color:var(--mid);letter-spacing:0.04em;">
              {{ $product->get_average_rating() }} · {{ $product->get_review_count() }} {{ $product->get_review_count() === 1 ? 'review' : 'reviews' }}
            </span>
          </div>
        @endif

        {{-- Price --}}
        <div class="sp-price-wrap">
          {!! $product->get_price_html() !!}
          @if($product->is_on_sale())
            @php
              $regular = (float) $product->get_regular_price();
              $sale    = (float) $product->get_sale_price();
              $pct     = $regular > 0 ? round((($regular - $sale) / $regular) * 100) : 0;
            @endphp
            @if($pct > 0)
              <span class="sp-sale-tag">{{ $pct }}% off</span>
            @endif
          @endif
        </div>

        <div class="sp-divider"></div>

        {{-- Short description --}}
        @if(has_excerpt())
          <div class="sp-short-desc">{!! get_the_excerpt() !!}</div>
        @endif

        {{-- Add to Cart --}}
        <div class="sp-cart-area">
          @php woocommerce_template_single_add_to_cart(); @endphp
        </div>

        {{-- WhatsApp --}}
        <a href="https://wa.me/918886112328?text={{ urlencode('Hi, I am interested in ' . html_entity_decode(get_the_title(), ENT_QUOTES, 'UTF-8') . ' (' . get_permalink() . ')') }}"
           target="_blank" rel="noopener"
           class="sp-wa-btn">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.405-.883-.733-1.48-1.638-1.653-1.935-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.885-9.885 9.885m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
          </svg>
          Enquire on WhatsApp
        </a>

        {{-- Trust bar --}}
        <div class="sp-trust">
          <div class="sp-trust-item">
            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
            Handcrafted Quality
          </div>
          <div class="sp-trust-item">
            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8V7z"/></svg>
            Secure Checkout
          </div>
          <div class="sp-trust-item">
            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            Free Shipping ₹999+
          </div>
        </div>

        {{-- Shipping note --}}
        <div class="sp-ship-note">
          <strong>Estimated Delivery · 5–8 Business Days</strong>
          Packed securely with protective foam lining and authenticity certificate.
        </div>

      </div>{{-- /.sp-details --}}
    </div>{{-- /.sp-body --}}

    {{-- RELATED hooks (injected before related products are rendered) --}}
    @php
      add_action('woocommerce_before_related_products', function() {
        echo '<p class="sp-related-sub">You May Also Like</p>';
      });
      add_filter('woocommerce_output_related_products_args', function($args) {
        $args['posts_per_page'] = 4; // Ensures exactly 1 row (4 items) is fetched
        $args['columns'] = 4;
        return $args;
      });
      add_filter('woocommerce_loop_add_to_cart_link', '__return_empty_string', 10);
    @endphp

    {{-- TABS + RELATED (Woo hooks handle both) --}}
    <div class="woocommerce-tabs">
      <div class="sp-tabs-inner">
        @php do_action('woocommerce_after_single_product_summary'); @endphp
      </div>
    </div>

  @endwhile

  @php do_action('woocommerce_after_main_content'); @endphp

</div>{{-- /.sp-page --}}

@php
  $toast_msg = '';
  $toast_icon = '';
  $toast_param = '';

  if ($cart_toast_msg) {
      $toast_msg = $cart_toast_msg;
      if (isset($cart_toast_type) && $cart_toast_type === 'error') {
          $toast_icon = '<circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line>';
      } else {
          $toast_icon = '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline>';
      }
      $toast_param = $cart_toast_param;
  } elseif (isset($_GET['review_duplicate'])) {
      $toast_msg = 'Review already taken. You have already submitted a review for this product.';
      $toast_icon = '<circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line>';
      $toast_param = 'review_duplicate';
  } elseif (isset($_GET['review_submitted'])) {
      $toast_msg = 'Review submitted successfully.';
      $toast_icon = '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline>';
      $toast_param = 'review_submitted';
  } elseif (isset($_GET['review_pending'])) {
      $toast_msg = 'Needs moderation: Review submitted successfully. It will appear after approval.';
      $toast_icon = '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline>';
      $toast_param = 'review_pending';
  } elseif (isset($_GET['review_login_required'])) {
      $toast_msg = 'Login to give a review or rating for this product.';
      $toast_icon = '<circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line>';
      $toast_param = 'review_login_required';
  } elseif (isset($_GET['review_error'])) {
      $review_error = sanitize_key(wp_unslash($_GET['review_error']));
      $review_error_messages = [
          'invalid_email' => 'Please enter a valid email address before submitting your review.',
          'required_fields' => 'Please fill in the required review details before submitting.',
          'empty_review' => 'Please write your review before submitting.',
          'duplicate' => 'Review already taken. You have already submitted a review for this product.',
          'rate_limited' => 'You are submitting reviews too quickly. Please wait a moment and try again.',
          'login_required' => 'Login to give a review or rating for this product.',
          'submission_failed' => 'We could not submit your review. Please check the form and try again.',
      ];
      $toast_msg = $review_error_messages[$review_error] ?? $review_error_messages['submission_failed'];
      $toast_icon = '<circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line>';
      $toast_param = 'review_error';
  } elseif (isset($_GET['review_updated'])) {
      $toast_msg = 'Your review has been successfully updated.';
      $toast_icon = '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline>';
      $toast_param = 'review_updated';
  } elseif (isset($_GET['review_deleted'])) {
      $toast_msg = 'Your review has been successfully deleted.';
      $toast_icon = '<path d="M3 6h18"></path><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>';
      $toast_param = 'review_deleted';
  }
@endphp

@if($toast_msg)
  <div class="sp-toast-container">
    <div class="sp-toast" id="sp-toast-msg">
      <span class="sp-toast-icon"><svg viewBox="0 0 24 24">{!! $toast_icon !!}</svg></span>
      {{ $toast_msg }}
    </div>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const toast = document.getElementById('sp-toast-msg');
      if(toast) {
        requestAnimationFrame(() => toast.classList.add('show'));
        setTimeout(() => {
          toast.classList.remove('show');
          setTimeout(() => toast.parentElement.remove(), 400);
        }, 5000);

        const toastParam = @json($toast_param);
        if (toastParam) {
          const url = new URL(window.location.href);
          url.searchParams.delete(toastParam);
          window.history.replaceState({}, document.title, url.toString());
        }
      }
    });
  </script>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
  window.spShowToast = function (message) {
    var existingContainer = document.getElementById('sp-dynamic-toast-container');
    if (existingContainer) {
      existingContainer.remove();
    }

    var container = document.createElement('div');
    container.className = 'sp-toast-container';
    container.id = 'sp-dynamic-toast-container';

    var toast = document.createElement('div');
    toast.className = 'sp-toast';
    toast.id = 'sp-dynamic-toast';

    var iconWrap = document.createElement('span');
    iconWrap.className = 'sp-toast-icon';
    iconWrap.innerHTML = '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>';

    var text = document.createElement('span');
    text.textContent = message;

    toast.appendChild(iconWrap);
    toast.appendChild(text);
    container.appendChild(toast);
    document.body.appendChild(container);

    requestAnimationFrame(function () {
      toast.classList.add('show');
    });

    setTimeout(function () {
      toast.classList.remove('show');
      setTimeout(function () {
        container.remove();
      }, 400);
    }, 3600);
  };

  document.querySelectorAll('.sp-cart-area .quantity').forEach(function (wrap) {
    if (wrap.querySelector('.sp-qty-btn')) return;
    const input = wrap.querySelector('input.qty');
    if (!input) return;

    const btnUp = document.createElement('button');
    btnUp.type = 'button';
    btnUp.className = 'sp-qty-btn';
    btnUp.innerHTML = '<svg viewBox="0 0 10 10"><line x1="5" y1="2" x2="5" y2="8"/><line x1="2" y1="5" x2="8" y2="5"/></svg>';

    const btnDown = document.createElement('button');
    btnDown.type = 'button';
    btnDown.className = 'sp-qty-btn';
    btnDown.innerHTML = '<svg viewBox="0 0 10 10"><line x1="2" y1="5" x2="8" y2="5"/></svg>';

    function updateQtyState() {
      const maxAttr = input.getAttribute('max');
      const max = (maxAttr !== null && maxAttr !== '') ? parseInt(maxAttr) : 9999;
      const minAttr = input.getAttribute('min');
      const min = (minAttr !== null && minAttr !== '') ? parseInt(minAttr) : 1;
      const val = parseInt(input.value) || 1;

      /* Handle + button unclickable state */
      if (val >= max) {
        btnUp.style.opacity = '0.4';
        btnUp.style.cursor = 'not-allowed';
      } else {
        btnUp.style.opacity = '';
        btnUp.style.cursor = '';
      }

      /* Handle - button unclickable state */
      if (val <= min) {
        btnDown.style.opacity = '0.4';
        btnDown.style.cursor = 'not-allowed';
      } else {
        btnDown.style.opacity = '';
        btnDown.style.cursor = '';
      }

      /* Disable Add to Cart if completely out of stock */
      const addToCartBtn = document.querySelector('.sp-cart-area button.single_add_to_cart_button');
      if (addToCartBtn) {
        if (max === 0) {
          addToCartBtn.disabled = true;
          addToCartBtn.style.opacity = '0.4';
          addToCartBtn.style.cursor = 'not-allowed';
        } else if (!addToCartBtn.classList.contains('wc-variation-selection-needed')) {
          addToCartBtn.disabled = false;
          addToCartBtn.style.opacity = '';
          addToCartBtn.style.cursor = '';
        }
      }
    }

    btnUp.addEventListener('click', function () {
      const maxAttr = input.getAttribute('max');
      const max = (maxAttr !== null && maxAttr !== '') ? parseInt(maxAttr) : 9999;
      const val = parseInt(input.value) || 1;
      
      if (val < max) { 
        input.value = val + 1; 
        input.dispatchEvent(new Event('change', { bubbles: true })); 
      } else {
        if (typeof window.spShowToast === 'function') {
          window.spShowToast('Maximum stock limit reached for this item.');
        }
      }
      updateQtyState();
    });

    btnDown.addEventListener('click', function () {
      const minAttr = input.getAttribute('min');
      const min = (minAttr !== null && minAttr !== '') ? parseInt(minAttr) : 1;
      const val = parseInt(input.value) || 1;
      
      if (val > min) { 
        input.value = val - 1; 
        input.dispatchEvent(new Event('change', { bubbles: true })); 
      }
      updateQtyState();
    });

    input.addEventListener('change', function() {
      const maxAttr = input.getAttribute('max');
      const max = (maxAttr !== null && maxAttr !== '') ? parseInt(maxAttr) : 9999;
      let val = parseInt(input.value) || 1;
      
      if (val > max) {
        input.value = max;
        if (typeof window.spShowToast === 'function') {
           window.spShowToast('Only ' + max + ' items available in stock.');
        }
      }
      updateQtyState();
    });

    /* Watch for variation changes (WooCommerce specific) */
    if (typeof jQuery !== 'undefined') {
      jQuery(document.body).on('found_variation reset_data', function() {
        setTimeout(updateQtyState, 10);
      });
    }

    wrap.insertBefore(btnDown, input);
    wrap.appendChild(btnUp);
    
    setTimeout(updateQtyState, 50);
  });

  /* ── RELATED PRODUCTS QTY SELECTOR ── */
  document.querySelectorAll('.sp-related-cart-wrap').forEach(function(wrap) {
    const input = wrap.querySelector('input.qty');
    const btnUp = wrap.querySelector('.sp-qty-btn.plus');
    const btnDown = wrap.querySelector('.sp-qty-btn.minus');
    const addToCartBtn = wrap.querySelector('.button');

    if (!input || !addToCartBtn) return;

    function updateRelatedQtyState() {
      const maxAttr = input.getAttribute('max');
      const max = (maxAttr !== null && maxAttr !== '') ? parseInt(maxAttr) : 9999;
      const minAttr = input.getAttribute('min');
      const min = (minAttr !== null && minAttr !== '') ? parseInt(minAttr) : 1;
      const val = parseInt(input.value) || 1;

      if (val >= max) {
        btnUp.style.opacity = '0.4';
        btnUp.style.cursor = 'not-allowed';
      } else {
        btnUp.style.opacity = '';
        btnUp.style.cursor = '';
      }

      if (val <= min) {
        btnDown.style.opacity = '0.4';
        btnDown.style.cursor = 'not-allowed';
      } else {
        btnDown.style.opacity = '';
        btnDown.style.cursor = '';
      }

      addToCartBtn.setAttribute('data-quantity', val);
      addToCartBtn.dataset.quantity = val;
      if (typeof jQuery !== 'undefined') {
        jQuery(addToCartBtn).data('quantity', val);
      }
      
      let url = new URL(addToCartBtn.href, window.location.origin);
      if (url.searchParams.has('add-to-cart')) {
        url.searchParams.set('quantity', val);
        addToCartBtn.href = url.toString();
      }
    }

    btnUp.addEventListener('click', function (e) {
      e.preventDefault();
      const maxAttr = input.getAttribute('max');
      const max = (maxAttr !== null && maxAttr !== '') ? parseInt(maxAttr) : 9999;
      const val = parseInt(input.value) || 1;
      
      if (val < max) { 
        input.value = val + 1; 
        updateRelatedQtyState();
      } else {
        if (typeof window.spShowToast === 'function') {
          window.spShowToast('Maximum stock limit reached for this item.');
        }
      }
    });

    btnDown.addEventListener('click', function (e) {
      e.preventDefault();
      const minAttr = input.getAttribute('min');
      const min = (minAttr !== null && minAttr !== '') ? parseInt(minAttr) : 1;
      const val = parseInt(input.value) || 1;
      
      if (val > min) { 
        input.value = val - 1; 
        updateRelatedQtyState();
      }
    });

    input.addEventListener('change', function() {
      const maxAttr = input.getAttribute('max');
      const max = (maxAttr !== null && maxAttr !== '') ? parseInt(maxAttr) : 9999;
      let val = parseInt(input.value) || 1;
      
      if (val > max) {
        input.value = max;
        if (typeof window.spShowToast === 'function') {
           window.spShowToast('Only ' + max + ' items available in stock.');
        }
      } else if (val < 1) {
        input.value = 1;
      }
      updateRelatedQtyState();
    });

    updateRelatedQtyState();
  });

  /* ── HIGHLY OPTIMIZED IMAGE ZOOM ── */
  const galleryImages = document.querySelectorAll('.woocommerce-product-gallery__image');
  galleryImages.forEach(function(container) {
    container.addEventListener('mousemove', function(e) {
      const img = container.querySelector('img');
      if (!img) return;
      
      const rect = container.getBoundingClientRect();
      const x = ((e.clientX - rect.left) / rect.width) * 100;
      const y = ((e.clientY - rect.top) / rect.height) * 100;
      
      img.style.transformOrigin = `${x}% ${y}%`;
      img.style.transform = 'scale(2.2)';
    }, { passive: true });

    container.addEventListener('mouseleave', function() {
      const img = container.querySelector('img');
      if (!img) return;
      
      img.style.transformOrigin = 'center center';
      img.style.transform = 'scale(1)';
    }, { passive: true });
  });
});
</script>
@endsection
