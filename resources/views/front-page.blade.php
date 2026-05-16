@extends('layouts.app')

@section('content')
  @while(have_posts())
    @php(the_post())
    @include('partials.hero')
    @include('partials.featured-products')
    @include('partials.why-choose-us')
    @include('sections.home-products')
    @include('partials.testimonials')
  @endwhile
@endsection
