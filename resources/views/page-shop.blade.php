@extends('layouts.app')

@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap');

  :root {
    --cream:          #FBF7F8;
    --ivory:          #F5EEF1;
    --warm-white:     #FDF9FA;
    --charcoal:       #000000;
    --slate:          #1a1a1a;
    --mid:            #6B6068;
    --primary:        #e97c9d;
    --primary-light:  #f0a3bb;
    --primary-dim:    #c45a7a;
    --primary-soft:   #fce8ef;
    --border:         #E5D5DB;
    --card-bg:        #FFFFFF;
    --display-font:   'Cormorant Garamond', serif;
    --body-font:      'DM Sans', sans-serif;
  }

  .shop-page {
    background-color: var(--cream);
    font-family: var(--body-font);
    color: var(--charcoal);
  }

  /* ── PAGE HEADER ── */
  .shop-header {
    background-color: var(--charcoal);
    padding: 64px 32px 56px;
    text-align: center;
    position: relative;
    overflow: hidden;
  }

  .shop-header::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
      repeating-linear-gradient(
        90deg,
        transparent,
        transparent 59px,
        rgba(233,124,157,0.08) 60px
      ),
      repeating-linear-gradient(
        0deg,
        transparent,
        transparent 59px,
        rgba(233,124,157,0.08) 60px
      );
    pointer-events: none;
  }

  .shop-header-tag {
    display: inline-block;
    font-family: var(--body-font);
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--primary);
    border: 1px solid var(--primary-dim);
    padding: 6px 18px;
    margin-bottom: 20px;
  }

  .shop-header h1 {
    font-family: var(--display-font);
    font-size: clamp(36px, 5vw, 60px);
    font-weight: 300;
    color: #FFFFFF;
    letter-spacing: 0.04em;
    line-height: 1.1;
  }

  .shop-header h1 em {
    font-style: italic;
    color: var(--primary-light);
  }

  .shop-header-divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-top: 22px;
  }

  .shop-header-divider span {
    display: block;
    width: 60px;
    height: 1px;
    background: var(--primary-dim);
  }

  .shop-header-divider i {
    color: var(--primary-light);
    font-size: 10px;
    letter-spacing: 0.2em;
    font-style: normal;
    font-family: var(--body-font);
    font-weight: 300;
  }

  /* ── FILTER BAR ── */
  .filter-bar {
    background: var(--warm-white);
    border-bottom: 1px solid var(--border);
    padding: 0 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 56px;
    position: sticky;
    top: 0;
    z-index: 50;
  }

  .filter-count {
    font-family: var(--body-font);
    font-size: 12px;
    font-weight: 400;
    color: var(--mid);
    letter-spacing: 0.08em;
  }

  .filter-count strong {
    color: var(--charcoal);
    font-weight: 500;
  }

  .filter-sort {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: var(--mid);
    letter-spacing: 0.05em;
  }

  .filter-select-wrap {
    position: relative;
  }

  .filter-select-wrap::after {
    content: '';
    position: absolute;
    right: 11px;
    top: 50%;
    transform: translateY(-50%);
    width: 0; height: 0;
    border-left: 3.5px solid transparent;
    border-right: 3.5px solid transparent;
    border-top: 4px solid var(--primary);
    pointer-events: none;
  }

  .filter-sort select {
    appearance: none;
    -webkit-appearance: none;
    background: var(--primary-soft);
    border: 1px solid var(--border);
    color: var(--charcoal);
    padding: 7px 30px 7px 14px;
    font-size: 10px;
    font-family: var(--body-font);
    font-weight: 500;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    outline: none;
    cursor: pointer;
    min-width: 158px;
    transition: border-color 0.2s, background 0.2s;
  }

  .filter-sort select:hover {
    border-color: var(--primary);
    background: #f7d8e4;
  }

  .filter-sort select:focus {
    border-color: var(--primary-dim);
  }

  /* ── GRID ── */
  .shop-grid-wrapper {
    max-width: 1280px;
    margin: 0 auto;
    padding: 48px 32px 80px;
  }

  .shop-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1px;
    border: 1px solid var(--border);
  }

  @media (max-width: 1100px) { .shop-grid { grid-template-columns: repeat(3, 1fr); } }
  @media (max-width: 750px)  { .shop-grid { grid-template-columns: repeat(2, 1fr); } }
  @media (max-width: 480px)  { .shop-grid { grid-template-columns: 1fr; } }

  /* ── PRODUCT CARD ── */
  .product-card {
    background: var(--card-bg);
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: inherit;
    position: relative;
    overflow: hidden;
    transition: background 0.25s;
  }

  .product-card:hover {
    background: var(--warm-white);
  }

  .product-card::after {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 3px;
    background: var(--primary);
    transform: scaleY(0);
    transform-origin: bottom;
    transition: transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  }

  .product-card:hover::after {
    transform: scaleY(1);
  }

  /* Image container — tall rectangle, 4:5 ratio */
  .product-card__image {
    position: relative;
    width: 100%;
    aspect-ratio: 4 / 5;
    background: var(--ivory);
    overflow: hidden;
    flex-shrink: 0;
  }

  .product-card__image img,
  .product-card__image .wp-post-image {
    width: 100% !important;
    height: 100% !important;
    object-fit: contain !important;
    object-position: center !important;
    padding: 24px;
    mix-blend-mode: multiply;
    transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  }

  .product-card:hover .product-card__image img,
  .product-card:hover .product-card__image .wp-post-image {
    transform: scale(1.04);
  }

  /* Primary corner accent on hover */
  .product-card__corner {
    position: absolute;
    top: 0; right: 0;
    width: 0; height: 0;
    border-style: solid;
    border-width: 0 36px 36px 0;
    border-color: transparent var(--primary) transparent transparent;
    opacity: 0;
    transition: opacity 0.2s;
  }

  .product-card:hover .product-card__corner {
    opacity: 1;
  }

  /* Text section */
  .product-card__body {
    padding: 20px 22px 22px;
    border-top: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    gap: 8px;
    flex: 1;
  }

  .product-card__category {
    font-size: 9px;
    font-weight: 500;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    color: var(--primary);
  }

  .shop-page .shop-grid .product-card__title {
    font-family: var(--display-font) !important;
    font-size: 19px;
    font-weight: 500 !important;
    color: var(--charcoal);
    line-height: 1.24;
    letter-spacing: 0.02em;
    text-rendering: optimizeLegibility;
    font-kerning: normal;
    word-break: normal;
    overflow-wrap: normal;
    hyphens: none;
    transition: color 0.2s;
  }

  .product-card:hover .product-card__title {
    color: var(--primary-dim);
  }

  .product-card__price {
    font-family: var(--body-font);
    font-size: 16px;
    font-weight: 500;
    color: var(--primary);
  }
  .product-card__price del {
    opacity: 0.6;
    font-weight: 400;
    color: var(--mid);
    margin-right: 4px;
  }
  .product-card__price ins {
    text-decoration: none;
  }

  .product-card__cta {
    margin-top: auto;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 10px;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--mid);
    transition: color 0.2s;
  }

  .product-card__cta::after {
    content: '→';
    transition: transform 0.2s;
  }

  .product-card:hover .product-card__cta {
    color: var(--charcoal);
  }

  .product-card:hover .product-card__cta::after {
    transform: translateX(4px);
  }

  /* ── RATING ── */
  .product-card__rating {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 2px;
  }
  .product-card__rating-value {
    font-family: var(--body-font);
    font-size: 12px;
    font-weight: 500;
    color: var(--charcoal);
    padding-top: 1px;
  }
  .product-card__stars {
    position: relative;
    display: inline-block;
  }
  .product-card__stars-base {
    display: flex;
    gap: 2px;
    color: var(--border);
  }
  .product-card__stars-filled {
    display: flex;
    gap: 2px;
    color: #f59e0b;
    position: absolute;
    top: 0;
    left: 0;
    overflow: hidden;
    white-space: nowrap;
  }
  .product-card__stars-base svg,
  .product-card__stars-filled svg {
    display: block;
    width: 14px;
    height: 14px;
    flex-shrink: 0;
  }
  .product-card__rating-count {
    font-family: var(--body-font);
    font-size: 11px;
    color: var(--mid);
    padding-top: 1px;
  }

  /* ── EMPTY STATE ── */
  .shop-empty {
    text-align: center;
    padding: 120px 32px;
    background: var(--card-bg);
  }

  .shop-empty p {
    font-family: var(--display-font);
    font-size: 24px;
    font-weight: 300;
    color: var(--mid);
  }

  /* ── PAGINATION ── */
  .shop-pagination {
    margin-top: 56px;
  }

  .shop-pagination ul {
    display: flex;
    justify-content: center;
    gap: 4px;
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .shop-pagination a,
  .shop-pagination span {
    width: 38px;
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid var(--border);
    font-size: 12px;
    font-family: var(--body-font);
    color: var(--mid);
    text-decoration: none;
    transition: all 0.2s;
    background: white;
  }

  .shop-pagination a:hover,
  .shop-pagination .current {
    background: var(--charcoal);
    color: var(--primary);
    border-color: var(--charcoal);
  }
</style>

<div class="shop-page">

  {{-- ── HEADER ── --}}
  <header class="shop-header">
    <div class="shop-header-tag">Sacred Gifting Collection</div>
    <h1>The <em>Divine</em> Catalog</h1>
    <div class="shop-header-divider">
      <span></span>
      <i>Handcrafted · Temple-Grade · Timeless</i>
      <span></span>
    </div>
  </header>

  {{-- ── QUERY SETUP ── --}}
  @php
    $paged         = get_query_var('paged') ? get_query_var('paged') : (get_query_var('page') ? get_query_var('page') : (isset($_GET['paged']) ? (int)$_GET['paged'] : 1));
    $orderby_param = isset($_GET['orderby']) ? sanitize_text_field($_GET['orderby']) : 'menu_order';

    $args = [
      'post_type'           => 'product',
      'posts_per_page'      => 8,
      'post_status'         => 'publish',
      'paged'               => $paged,
      'ignore_sticky_posts' => true,
    ];

    switch ($orderby_param) {
      case 'price':
        $args['meta_key'] = '_price';
        $args['orderby']  = 'meta_value_num';
        $args['order']    = 'ASC';
        break;
      case 'price-desc':
        $args['meta_key'] = '_price';
        $args['orderby']  = 'meta_value_num';
        $args['order']    = 'DESC';
        break;
      case 'newest':
        $args['orderby'] = 'date';
        $args['order']   = 'DESC';
        break;
      case 'menu_order':
      default:
        $args['orderby'] = 'menu_order title';
        $args['order']   = 'ASC';
        break;
    }

    // Force exactly 8 posts per page in case another plugin/theme filter is overriding it
    $force_pagination = function($query) {
        $query->set('posts_per_page', 8);
    };
    add_action('pre_get_posts', $force_pagination, 9999);

    $products = new \WP_Query($args);

    remove_action('pre_get_posts', $force_pagination, 9999);

    $total    = $products->found_posts;
    $shop_url = get_permalink();
  @endphp

  {{-- ── FILTER BAR ── --}}
  <div class="filter-bar">
    <span class="filter-count">
      Showing <strong>{{ $total }}</strong> piece{{ $total !== 1 ? 's' : '' }}
    </span>
    <form method="GET" action="{{ $shop_url }}" class="filter-sort">
      <span>Sort by</span>
      <div class="filter-select-wrap">
        <select name="orderby" onchange="this.form.submit()">
          <option value="menu_order" {{ $orderby_param === 'menu_order' ? 'selected' : '' }}>Featured</option>
          <option value="newest"     {{ $orderby_param === 'newest'     ? 'selected' : '' }}>Newest</option>
          <option value="price"      {{ $orderby_param === 'price'      ? 'selected' : '' }}>Price: Low to High</option>
          <option value="price-desc" {{ $orderby_param === 'price-desc' ? 'selected' : '' }}>Price: High to Low</option>
        </select>
      </div>
    </form>
  </div>

  {{-- ── GRID ── --}}
  <div class="shop-grid-wrapper">

    @if($products->have_posts())
      <div class="shop-grid">

        @while($products->have_posts())
          @php
            $products->the_post();
            $product = wc_get_product(get_the_ID());

            /*
            |------------------------------------------------------------------
            | DYNAMIC CATEGORY — zero code changes needed when you add,
            | rename, or remove categories from the WP dashboard.
            |
            | Logic:
            |  1. Pull all category IDs from the WooCommerce product object.
            |  2. Loop through and pick the first term whose slug is NOT
            |     'uncategorized' — that is the real category to display.
            |  3. If every term is 'uncategorized' (edge case), fall back to
            |     the first term so something always renders.
            |  4. If no categories are assigned at all, the span is hidden.
            |------------------------------------------------------------------
            */
            $_cat_name     = null;
            $_cat_fallback = null;
            $rating        = 0.0;
            $rating_count  = 0;
            $review_count  = 0;
            $has_rating    = false;

            if ($product && function_exists('wc_get_product')) {
              $terms = wc_get_product_terms($product->get_id(), 'product_cat');
              if (!empty($terms) && !is_wp_error($terms)) {
                foreach ($terms as $_term) {
                  if ($_cat_fallback === null) {
                    $_cat_fallback = $_term->name;
                  }
                  if ($_term->slug !== 'uncategorized') {
                    $_cat_name = $_term->name;
                    break;
                  }
                }
                if ($_cat_name === null) {
                  $_cat_name = $_cat_fallback;
                }
              }

              $rating = (float) $product->get_average_rating();
              $rating_count = (int) $product->get_rating_count();
              $review_count = (int) $product->get_review_count();
              $ratings_enabled = !function_exists('wc_review_ratings_enabled') || wc_review_ratings_enabled();
            }
          @endphp

          <a href="{{ get_permalink() }}" class="product-card">

            <div class="product-card__image">
              {!! woocommerce_get_product_thumbnail('large', ['class' => 'wp-post-image']) !!}
              <div class="product-card__corner"></div>
            </div>

            <div class="product-card__body">

              {{--
                Category label — automatically reflects whatever category name
                you set in WooCommerce > Products > Categories. No code change needed.
              --}}
              @if($_cat_name)
                <span class="product-card__category">{{ $_cat_name }}</span>
              @endif

              <h2 class="product-card__title">{!! get_the_title() !!}</h2>

              {{--
              @if($ratings_enabled)
              <div class="product-card__rating">
                <span class="product-card__rating-value">{{ number_format($rating, 1) }}/5</span>
                <div class="product-card__stars" aria-label="Rated {{ $rating }} out of 5">
                  <div class="product-card__stars-base">
                    @for($i = 0; $i < 5; $i++)
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="14" height="14"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" /></svg>
                    @endfor
                  </div>
                  <div class="product-card__stars-filled" style="width: {{ max(0, min(100, ($rating / 5) * 100)) }}%;">
                    @for($i = 0; $i < 5; $i++)
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="14" height="14"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" /></svg>
                    @endfor
                  </div>
                </div>
                @if($rating_count > 0)
                  <span class="product-card__rating-count">({{ $rating_count }} {{ $rating_count === 1 ? 'rating' : 'ratings' }})</span>
                @elseif($review_count > 0)
                  <span class="product-card__rating-count">({{ $review_count }} {{ $review_count === 1 ? 'review' : 'reviews' }})</span>
                @else
                  <span class="product-card__rating-count">(0 reviews)</span>
                @endif
              </div>
              @endif
              --}}

              @if($product && $product->get_price_html())
                <div class="product-card__price">
                  {!! $product->get_price_html() !!}
                </div>
              @endif

              <span class="product-card__cta">View Details</span>

            </div>
          </a>

        @endwhile
        @php(wp_reset_postdata())

      </div>

      {{-- ── PAGINATION ── --}}
      <div class="shop-pagination">
        @php
          // Force query parameters for pagination to prevent canonical redirect loops on static pages
          $base_url = esc_url_raw(add_query_arg('paged', '%#%', $shop_url));
        @endphp
        {!! paginate_links([
          'base'      => $base_url,
          'format'    => '?paged=%#%',
          'total'     => $products->max_num_pages,
          'current'   => max(1, $paged),
          'prev_text' => '‹',
          'next_text' => '›',
          'type'      => 'list',
          'add_args'  => isset($_GET['orderby']) ? ['orderby' => $_GET['orderby']] : false,
        ]) !!}
      </div>

    @else

      <div class="shop-empty">
        <p>No pieces available at this time. Please check back soon.</p>
      </div>

    @endif

  </div>{{-- /.shop-grid-wrapper --}}

</div>{{-- /.shop-page --}}
@endsection
