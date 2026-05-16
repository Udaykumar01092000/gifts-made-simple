@if (woocommerce_product_loop())
  <section class="shop-page">
    <div class="container">
      <header class="shop-header">
        <h1>
          {!! woocommerce_page_title(false) !!}
        </h1>

        @if (is_product_category())
          @php
            $term = get_queried_object();
          @endphp

          @if (!empty($term->description))
            <p>{{ $term->description }}</p>
          @endif
        @endif
      </header>

      @php do_action('woocommerce_before_shop_loop') @endphp

      <div class="products-grid">
        @while (have_posts()) @php(the_post())
          @php
            wc_get_template_part('content', 'product');
          @endphp
        @endwhile
      </div>

      @php do_action('woocommerce_after_shop_loop') @endphp
    </div>
  </section>
@else
  @php do_action('woocommerce_no_products_found') @endphp
@endif