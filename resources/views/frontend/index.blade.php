@extends('frontend.layouts.app')

@section('title', 'Home')

@section('content')
<!-- start of wpo-hero-section -->
<div class="wpo-hero-slider">
    <div class="container-fluid-sm container">
        <div class="hero-slider">

            @forelse($sliders as $slider)
            <div class="hero-slider-item">
                <a class="toy-hero-link" href="{{ url('/shop') }}" aria-label="Shop toys at Ashrittoys">
                    <img src="{{ $slider->thumbnail }}" alt="{{ $slider->title ?: 'Shop toys at Ashrittoys' }}">
                </a>
            </div>
            @empty
            <div class="hero-slider-item">
                <a class="toy-hero-link" href="{{ url('/shop') }}" aria-label="Shop toys at Ashrittoys">
                    <img src="{{ asset('frontend/assets/images/slider/ashrittoys-slide-1.svg') }}" alt="Play big, dream big at Ashrittoys">
                </a>
            </div>
            @endforelse

        </div>
    </div>

    <ul class="hero-social">
        @if(get_setting('facebook_url'))
        <li><a href="{{ get_setting('facebook_url') }}"><i class="ti-facebook"></i></a></li>
        @endif

        @if(get_setting('instagram_url'))
        <li><a href="{{ get_setting('instagram_url') }}"><i class="ti-instagram"></i></a></li>
        @endif

        @if(get_setting('whatsapp_url'))
        <li>
            <a href="{{ get_setting('whatsapp_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Chat with Ashrittoys on WhatsApp">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M20.52 3.48A11.8 11.8 0 0 0 12.08 0C5.54 0 .22 5.32.22 11.86c0 2.09.55 4.13 1.6 5.92L.12 24l6.37-1.67a11.8 11.8 0 0 0 5.59 1.42h.01c6.54 0 11.86-5.32 11.86-11.86a11.8 11.8 0 0 0-3.43-8.41ZM12.09 21.73a9.86 9.86 0 0 1-5.03-1.38l-.36-.21-3.78.99 1.01-3.68-.23-.38a9.85 9.85 0 1 1 8.39 4.66Zm5.41-7.38c-.3-.15-1.78-.88-2.06-.98-.28-.1-.48-.15-.69.15-.2.31-.79.99-.97 1.19-.18.2-.36.23-.66.08-.3-.15-1.27-.47-2.42-1.49-.9-.8-1.5-1.78-1.68-2.08-.18-.3-.02-.46.13-.61.13-.13.3-.36.45-.54.15-.18.2-.3.3-.51.1-.2.05-.38-.02-.54-.08-.15-.69-1.66-.94-2.27-.25-.59-.5-.51-.69-.52h-.58c-.2 0-.53.08-.81.38-.28.3-1.07 1.04-1.07 2.55s1.1 2.96 1.25 3.16c.15.2 2.16 3.3 5.23 4.63.73.31 1.3.5 1.75.64.74.23 1.41.2 1.94.12.59-.09 1.78-.73 2.03-1.43.25-.71.25-1.32.18-1.44-.08-.13-.28-.2-.58-.36Z"/>
                </svg>
            </a>
        </li>
        @endif

        @if(get_setting('youtube_url'))
        <li><a href="{{ get_setting('youtube_url') }}"><i class="ti-youtube"></i></a></li>
        @endif
    </ul>
</div>
<!-- end of wpo-hero-section -->

<!-- start of themart-featured-section -->
<section class="themart-featured-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="wpo-section-title">
                    <h2>Featured Categories</h2>
                </div>
            </div>
        </div>
        <div class="featured-categorie-slider owl-carousel">
            @foreach($categories ?? [] as $category)

            <div class="featured-item">
                <div class="images">
                    <a href="{{ route('shop', ['category' => $category->slug]) }}">
                        @if($category->media && \Illuminate\Support\Facades\Storage::exists($category->media->src))
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($category->media->src) }}" alt="{{ $category->name }}" class="w-100 h-100 object-fit-contain">
                        @else
                        <x-toy-placeholder :category="$category->slug" :label="$category->name" />
                        @endif
                    </a>
                </div>
                <div class="text">
                    <h2><a href="{{ route('shop', ['category' => $category->slug]) }}">{{$category?->name}}</a></h2>
                </div>
            </div>

            @endforeach
        </div>
    </div>
</section>
<!-- end of themart-featured-section -->

<!-- Brands Section Start -->
<section class="brands-section mt-3 mt-md-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="wpo-section-title">
                    <h2>Our Brands</h2>
                </div>
            </div>
        </div>

        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-3 justify-content-center">
            @foreach($brands as $brand)
            <div class="col">
                <div class="brand-item border rounded px-3 py-4 text-center">
                    <a href="{{ route('shop', ['brand' => $brand->slug]) }}">
                        @if($brand->media && \Illuminate\Support\Facades\Storage::exists($brand->media->src))
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($brand->media->src) }}" alt="{{ $brand->name }}" class="img-fluid brand-logo" loading="lazy">
                        @else
                        <span class="brand-wordmark">{{ $brand->name }}</span>
                        @endif
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Brands Section End -->

<!-- start of themart-offer-section -->
<section class="themart-offer-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="wpo-section-title">
                    <h2>Exciting Offers</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- Banner 1 (Timer Banner) -->
            <div class="col-lg-6 col-md-12">
                <div class="offer-wrap">
                    <svg class="offer-toy-art" viewBox="0 0 180 140" aria-hidden="true">
                        <path d="M25 72h130l-15-31a16 16 0 0 0-15-9H64a17 17 0 0 0-13 7L25 72z" fill="#f7ad38"/>
                        <path d="m64 35-18 34h40V35zm30 0v34h41l-12-28a10 10 0 0 0-9-6z" fill="#a8e8ee"/>
                        <rect x="18" y="68" width="145" height="28" rx="12" fill="#e75c55"/><circle cx="55" cy="98" r="16" fill="#26384b"/><circle cx="130" cy="98" r="16" fill="#26384b"/>
                    </svg>
                    <div class="content">
                        <h2>{{ get_setting('promo_1_title', 'Turbo 4x4 RC Stunt Car') }}</h2>
                        <span class="offer-price">{{ get_setting('promo_1_price', '₹999') }}</span>
                        <del>{{ get_setting('promo_1_old_price', '₹1,799') }}</del>

                        <div class="count-up">
                            @php
                            $timerDate = get_setting('promo_1_timer') ? \Carbon\Carbon::parse(get_setting('promo_1_timer'))->format('Y/m/d H:i:s') : '2026/12/31 23:59:59';
                            @endphp

                            <div id="clock" data-date="{{ $timerDate }}"></div>
                        </div>
                        <a class="theme-btn-s2" href="{{ get_setting('promo_1_link') }}">Shop Now</a>
                    </div>
                </div>
            </div>

            {{-- Banner 2 --}}
            <div class="col-lg-6 col-md-12">
                <div class="banner-two-wrap">
                    <svg class="offer-toy-art" viewBox="0 0 180 140" aria-hidden="true">
                        <rect x="30" y="65" width="48" height="48" rx="9" fill="#6c82e8"/><rect x="82" y="45" width="56" height="68" rx="9" fill="#65c6a9"/>
                        <circle cx="54" cy="82" r="8" fill="#fff"/><circle cx="110" cy="65" r="8" fill="#fff"/><circle cx="110" cy="93" r="8" fill="#fff"/>
                        <path d="m146 36 15 25-15 26-15-26z" fill="#f26f5c"/><circle cx="146" cy="61" r="5" fill="#fff1bd"/>
                    </svg>
                    <div class="text">
                        <h2>{{ get_setting('promo_2_title', 'New Toy Arrivals') }}</h2>
                        <h4>{{ get_setting('promo_2_offer_text', 'Up To 50% Off') }}</h4>
                        <a class="theme-btn-s2" href="{{ get_setting('promo_2_link') }}">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end of themart-offer-section -->

<!-- start of themart-interestproduct-section -->
<section class="themart-interestproduct-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="wpo-section-title">
                    <h2>Products Of Your Interest</h2>
                </div>
            </div>
        </div>

        <div class="product-wrap">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 row-cols-xl-3 row-cols-xxl-4">
                @foreach($interestedProducts as $product)
                <div class="col">
                    <x-product-card :product="$product" />
                </div >
                @endforeach
            </div>

            <div class="more-btn">
                <a class="theme-btn-s2" href="{{ route('shop') }}">View All</a>
            </div>   
        </div>
    </div>
</section>
<!-- end of themart-interestproduct-section -->

<!-- start of themart-upcoming-offer-section -->
@if(get_setting('show_mega_new_year_sale', '1') == '1')
<section class="themart-upcoming-offer-section section-padding">
    <div class="container">
        <div class="upcoming-offer">
            <div class="left-shape">
                <svg width="448" height="448" viewBox="0 0 448 448" fill="none">
                    <path d="M448 224C448 347.712 347.712 448 224 448C100.288 448 0 347.712 0 224C0 100.288 100.288 0 224 0C347.712 0 448 100.288 448 224ZM13.8949 224C13.8949 340.038 107.962 434.105 224 434.105C340.038 434.105 434.105 340.038 434.105 224C434.105 107.962 340.038 13.8949 224 13.8949C107.962 13.8949 13.8949 107.962 13.8949 224Z" fill="#F1E2CC" />
                    <path d="M405 224C405 323.964 323.964 405 224 405C124.036 405 43 323.964 43 224C43 124.036 124.036 43 224 43C323.964 43 405 124.036 405 224ZM56.2246 224C56.2246 316.66 131.34 391.775 224 391.775C316.66 391.775 391.775 316.66 391.775 224C391.775 131.34 316.66 56.2246 224 56.2246C131.34 56.2246 56.2246 131.34 56.2246 224Z" fill="#F1E2CC" />
                    <path d="M360 224C360 299.111 299.111 360 224 360C148.889 360 88 299.111 88 224C88 148.889 148.889 88 224 88C299.111 88 360 148.889 360 224ZM100.433 224C100.433 292.244 155.756 347.567 224 347.567C292.244 347.567 347.567 292.244 347.567 224C347.567 155.756 292.244 100.433 224 100.433C155.756 100.433 100.433 155.756 100.433 224Z" fill="#F1E2CC" />
                </svg>
            </div>
            <div class="left-image toy-sale-art">
                <svg viewBox="0 0 180 180" aria-hidden="true"><rect x="28" y="66" width="124" height="82" rx="18" fill="#f26f5c"/><path d="M43 66 65 37h50l23 29z" fill="#65c6a9"/><circle cx="61" cy="148" r="19" fill="#26384b"/><circle cx="125" cy="148" r="19" fill="#26384b"/></svg>
            </div>
            <div class="right-shape">
                <svg width="448" height="448" viewBox="0 0 448 448" fill="none">
                    <path d="M448 224C448 347.712 347.712 448 224 448C100.288 448 0 347.712 0 224C0 100.288 100.288 0 224 0C347.712 0 448 100.288 448 224ZM13.8949 224C13.8949 340.038 107.962 434.105 224 434.105C340.038 434.105 434.105 340.038 434.105 224C434.105 107.962 340.038 13.8949 224 13.8949C107.962 13.8949 13.8949 107.962 13.8949 224Z" fill="#F1E2CC" />
                    <path d="M405 224C405 323.964 323.964 405 224 405C124.036 405 43 323.964 43 224C43 124.036 124.036 43 224 43C323.964 43 405 124.036 405 224ZM56.2246 224C56.2246 316.66 131.34 391.775 224 391.775C316.66 391.775 391.775 316.66 391.775 224C391.775 131.34 316.66 56.2246 224 56.2246C131.34 56.2246 56.2246 131.34 56.2246 224Z" fill="#F1E2CC" />
                    <path d="M360 224C360 299.111 299.111 360 224 360C148.889 360 88 299.111 88 224C88 148.889 148.889 88 224 88C299.111 88 360 148.889 360 224ZM100.433 224C100.433 292.244 155.756 347.567 224 347.567C292.244 347.567 347.567 292.244 347.567 224C347.567 155.756 292.244 100.433 224 100.433C155.756 100.433 100.433 155.756 100.433 224Z" fill="#F1E2CC" />
                </svg>
            </div>
            <div class="right-image toy-sale-art">
                <svg viewBox="0 0 180 180" aria-hidden="true"><rect x="36" y="37" width="108" height="108" rx="18" fill="#6c82e8"/><rect x="58" y="59" width="64" height="64" rx="12" fill="#fff1bd"/><path d="M90 67v48m-24-24h48" stroke="#f26f5c" stroke-width="12" stroke-linecap="round"/></svg>
            </div>
            <div class="section-title-text">
            <h2>New Year Sale</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="text">
                        <div class="shape-text">Up To <div class="shape-single">
                                <div class="shape">
                                    <svg width="158" height="159" viewBox="0 0 158 159" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M156.059 58C146.681 24.5386 115.956 0 79.5 0C35.5934 0 0 35.5934 0 79.5C0 123.407 35.5934 159 79.5 159C117.749 159 149.689 131.988 157.285 96H147.228C139.817 126.526 112.306 149.193 79.5 149.193C41.0096 149.193 9.80698 117.99 9.80698 79.5C9.80698 41.0096 41.0096 9.80698 79.5 9.80698C110.488 9.80698 136.752 30.031 145.814 58H156.059Z" fill="url(#paint0_linear_62_180)" />

                                        <defs>
                                            <linearGradient id="paint0_linear_62_180" x1="78.6428" y1="0" x2="78.6428" y2="159" gradientUnits="userSpaceOnUse">
                                                <stop offset="0" stop-color="#95CD2F" />
                                                <stop offset="1" stop-color="#63911F" />
                                            </linearGradient>
                                        </defs>
                                    </svg>
                                </div>
                                50
                            </div>% Off</div>
                        <a class="upcoming-btn" href="{{ route('shop') }}">Shop Now</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endif
<!-- end of themart-upcoming-offer-section -->

<!-- start of themart-special-product-section -->
@if($dealsOfTheDay->count() > 0)
<section class="themart-special-product-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-12">
                <div class="wpo-section-title">
                    <h2>Deals Of The Day</h2>
                </div>
            </div>
        </div>
        <div class="row g-0">
            @foreach($dealsOfTheDay as $product)
            <div class="col-12 col-md-6">
                <ul class="special-product">
                    <li>
                        <div class="product-item d-flex flex-column flex-lg-row">

                            <div class="image deals-of-the-day w-100">
                                @if($product->media && \Illuminate\Support\Facades\Storage::exists($product->media->src))
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->media->src) }}" alt="{{ $product->name }}">
                                @else
                                <x-toy-placeholder :category="$product->details?->category?->slug ?? ''" :label="$product->name" />
                                @endif
                            </div>

                            <div class="text w-100 p-2 p-md-4">
                                <h2>
                                    <a href="{{ route('productDetails', $product->slug) }}">
                                        {{ $product->name }}
                                    </a>
                                </h2>

                                <div class="rating-product">
                                    @for($i = 1; $i <= 5; $i++) 
                                        @if($i <=$product->rating)
                                        <i class="fi flaticon-star"></i>
                                        @else
                                        <i class="fi flaticon-star empty-star"></i>
                                        @endif
                                    @endfor
                                        <span class="text-muted ms-1">({{ $product->reviews }})</span>
                                </div>

                                <div class="price">
                                    @if($product->discount_price > 0)
                                        <span class="present-price">
                                            {{ format_price($product->discount_price) }}
                                        </span>

                                        <del class="old-price">
                                            {{ format_price($product->selling_price) }}
                                        </del>
                                    @else
                                        <span class="present-price">
                                            {{ format_price($product->selling_price) }}
                                        </span>
                                    @endif
                                </div>

                                <div class="shop-btn">
                                    <a class="theme-btn-s2"
                                    href="{{ route('productDetails', $product->slug) }}">
                                        Shop Now
                                    </a>
                                </div>
                            </div>

                        </div>
                    </li>
                </ul>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
<!-- end of themart-special-product-section -->

<!-- start of themart-trendingproduct-section -->
@if($trendingProducts->count() > 0)
<section class="themart-trendingproduct-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="wpo-section-title">
                    <h2>Trending Products</h2>
                </div>
            </div>
        </div>

        <div class="trendin-slider owl-carousel">
            @foreach($trendingProducts as $product)
            <x-product-card :product="$product" />
            @endforeach
        </div>
    </div>
</section>
@endif
<!-- end of themart-trendingproduct-section -->

<!-- start of themart-highlight-product-section -->
<section class="themart-highlight-product-section mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-12">
                <div class="highlight-wrap">
                    <h2>Top Selling</h2>
                    @foreach($topSellingProducts ?? [] as $product)
                    <div class="product-card">
                        <div class="card-image">
                            <div class="image overflow-hidden">
                                @if($product->media && \Illuminate\Support\Facades\Storage::exists($product->media->src))
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->media->src) }}" alt="{{ $product->name }}" class="w-100 h-100" style="object-fit: cover;">
                                @else
                                <x-toy-placeholder :category="$product->details?->category?->slug ?? ''" :label="$product->name" />
                                @endif
                            </div>
                        </div>

                        <div class="content">
                            <h3><a href="{{route('productDetails', $product->slug)}}" class="text-truncate" style="max-width:180px">{{$product?->name}}</a></h3>

                            {{-- Rating --}}
                            <div class="rating-product">
                                @for($i = 1; $i <= 5; $i++) 
                                    @if($i <=$product->rating)
                                    <i class="fi flaticon-star"></i>
                                    @else
                                    <i class="fi flaticon-star empty-star"></i>
                                    @endif
                                @endfor
                                    <span class="text-muted ms-1">({{ $product->reviews }})</span>
                            </div>

                            <div class="price">
                                @if($product->discount_price > 0)
                                <span class="present-price">{{ format_price($product->discount_price) }}</span>
                                <del class="old-price">{{ format_price($product->selling_price) }}</del>
                                @else
                                <span class="present-price">{{ format_price($product->selling_price) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="highlight-wrap">
                    <h2>Recently added</h2>
                    @foreach($recentlyAdded ?? [] as $product)
                    <div class="product-card">
                        <div class="card-image">
                            <div class="image overflow-hidden">
                                @if($product->media && \Illuminate\Support\Facades\Storage::exists($product->media->src))
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->media->src) }}" alt="{{ $product->name }}" class="w-100 h-100" style="object-fit: cover;">
                                @else
                                <x-toy-placeholder :category="$product->details?->category?->slug ?? ''" :label="$product->name" />
                                @endif
                            </div>
                        </div>

                        <div class="content">
                            <h3><a href="{{route('productDetails', $product->slug)}}" class="text-truncate" style="max-width:180px">{{$product?->name}}</a></h3>

                            {{-- Rating --}}
                            <div class="rating-product">
                                @for($i = 1; $i <= 5; $i++) 
                                    @if($i <=$product->rating)
                                    <i class="fi flaticon-star"></i>
                                    @else
                                    <i class="fi flaticon-star empty-star"></i>
                                    @endif
                                @endfor
                                    <span class="text-muted ms-1">({{ $product->reviews }})</span>
                            </div>

                            <div class="price">
                                @if($product->discount_price > 0)
                                <span class="present-price">{{ format_price($product->discount_price) }}</span>
                                <del class="old-price">{{ format_price($product->selling_price) }}</del>
                                @else
                                <span class="present-price">{{ format_price($product->selling_price) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="highlight-wrap">
                    <h2>Top Rated</h2>
                    @foreach($topRatedProducts ?? [] as $product)
                    <div class="product-card">
                        <div class="card-image">
                            <div class="image overflow-hidden">
                                @if($product->media && \Illuminate\Support\Facades\Storage::exists($product->media->src))
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->media->src) }}" alt="{{ $product->name }}" class="w-100 h-100" style="object-fit: cover;">
                                @else
                                <x-toy-placeholder :category="$product->details?->category?->slug ?? ''" :label="$product->name" />
                                @endif
                            </div>
                        </div>

                        <div class="content">
                            <h3><a href="{{route('productDetails', $product->slug)}}" class="text-truncate" style="max-width:180px">{{$product?->name}}</a></h3>

                            {{-- Rating --}}
                            <div class="rating-product">
                                @for($i = 1; $i <= 5; $i++) 
                                    @if($i <=$product->rating)
                                    <i class="fi flaticon-star"></i>
                                    @else
                                    <i class="fi flaticon-star empty-star"></i>
                                    @endif
                                @endfor
                                    <span class="text-muted ms-1">({{ $product->reviews }})</span>
                            </div>

                            <div class="price">
                                @if($product->discount_price > 0)
                                <span class="present-price">{{ format_price($product->discount_price) }}</span>
                                <del class="old-price">{{ format_price($product->selling_price) }}</del>
                                @else
                                <span class="present-price">{{ format_price($product->selling_price) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end of themart-highlight-product-section -->

<!-- start of themart-cta-section -->
<section class="themart-cta-section section-padding">
    <div class="container">
        <div class="cta-wrap">
            <div class="row">
                <div class="col-lg-6 col-md-4 d-none d-md-flex align-items-center justify-content-center">
                    <svg class="newsletter-toy-art" viewBox="0 0 220 180" aria-hidden="true">
                        <rect x="34" y="80" width="142" height="74" rx="18" fill="#f26f5c"/>
                        <path d="m57 80 26-38h49l28 38z" fill="#65c6a9"/>
                        <circle cx="72" cy="153" r="20" fill="#20384d"/><circle cx="144" cy="153" r="20" fill="#20384d"/>
                        <rect x="16" y="23" width="36" height="36" rx="8" fill="#f7ad38"/><rect x="166" y="28" width="34" height="34" rx="8" fill="#6c82e8"/>
                    </svg>
                </div>
                <div class="col-lg-6 col-md-8 col-12">
                    <div class="cta-content">
                        <h2>Subscribe Our Newsletter & <br>
                            Get 30% Discounts For Next Order</h2>

                        {{-- Newsletter Form --}}
                        <form id="newsletter-form">
                            <div class="input-1">
                                <input type="email" name="email" id="newsletter-email" placeholder="Enter your email address" class="form-control" required>
                                <div class="submit clearfix">
                                    <button class="theme-btn-s2" type="submit" id="newsletter-btn">Subscribe</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end of themart-cta-section -->

{{-- Custom Brand Style --}}
<style>
    /* Base styles */
    .brand-item {
        background-color: #ffffff;
        transition: all 0.3s ease-in-out;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 80px;
    }

    .brand-logo {
        max-height: 50px;
        opacity: 0.7;
        transition: all 0.3s ease;
    }

    /* Hover Effects */
    .brand-item:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border-color: #F1E2CC !important;
    }

    .brand-item:hover .brand-logo {
        opacity: 1;
        transform: scale(1.1);
    }

    /* Desktop Styles (Media Query) */
    @media (min-width: 768px) {
        .brand-item {
            min-height: 110px;
        }

        .brand-logo {
            max-height: 70px;
        }
    }

</style>

@endsection

@push('script')
<script>
    $(document).ready(function() {
        $('#newsletter-form').on('submit', function(e) {
            e.preventDefault();

            let email = $('#newsletter-email').val();
            let btn = $('#newsletter-btn');
            let originalText = btn.text();

            btn.text('Wait...').prop('disabled', true);

            // Send AJAX request to server
            $.ajax({
                url: "{{ route('newsletter.store') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    email: email
                },

                success: function(response) {
                    if (response.status === 'success') {

                        Toast.fire({
                            icon: "success",
                            title: response.message
                        });
                        $('#newsletter-form')[0].reset();
                    } else {

                        Toast.fire({
                            icon: "info",
                            title: response.message
                        });
                    }
                },

                error: function(xhr) {
                    // Handle error
                    let errorMessage = 'Something went wrong!';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMessage = xhr.responseJSON.errors.email[0];
                    }
                    Toast.fire({
                        icon: "error",
                        title: errorMessage
                    });
                },

                complete: function() {
                    // Reset button text and enable button
                    btn.text(originalText).prop('disabled', false);
                }
            });
        });
    });

</script>
@endpush
