@extends('theme.nanosoft.layouts.app')
@section('content')
    <!-- Banner Product -->
    @if ($categories->isNotEmpty())
        @php $main = $categories->first(); @endphp
        <section class="has-bg-img" data-bg-img="{{ asset('theme/nanosoft/assets/images/banner/banner-6.jpg') }}">
            <div class="container">
                <div class="banner-product flex-xl-nowrap justify-content-center">
                    <div class="product-wrap hover-img flex-md-nowrap justify-content-center">
                        <a href="{{ $main->link }}" class="d-inline-flex item-product img-style">
                            <img src="{{ $main->image ? asset('storage/' . $main->image) : asset('theme/nanosoft/assets/images/collection/placeholder.jpg') }}" data-src="{{ $main->image ? asset('storage/' . $main->image) : asset('theme/nanosoft/assets/images/collection/placeholder.jpg') }}" alt="{{ $main->translation->name }}"
                                class="lazyload">
                        </a>
                        <div class="info-product text-center text-md-start">
                            <div class="box-title">
                                <p class="tag-new text-white text-uppercase title-sidebar">New arrival</p>
                                <h1 class="name">
                                    <a href="{{ $main->link }}" class=" text-white text-uppercase link">
                                        {{ $main->translation->name }}
                                    </a>
                                </h1>
                            </div>
                            <div class="box-price">
                                <p class="start text-white">Starting</p>
                                <h1 class="price text-primary">
                                    {{ active_currency() }}
                                    {{ number_format($main->products->first()->variants->first()->price) }}
                                </h1>
                            </div>
                        </div>
                    </div>


                    <div class="other-item flex-xl-column flex-md-row">

                        @foreach ($highlightedVariants as $variant)
                            <div class="card-product style-row row-small-2 bg-white radius-8">
                                <div class="card-product-wrapper">
                                    <a href="{{ $variant->link }}" class="product-img">
                                        <img class="img-product lazyload" src="{{ $variant->image }}"
                                            data-src="{{ $variant->image }}" alt="image-product">
                                        <img class="img-hover lazyload" src="{{ $variant->image }}"
                                            data-src="{{ $variant->image }}" alt="image-product">
                                    </a>
                                </div>
                                <div class="card-product-info">
                                    <div class="box-title">
                                        <div class="bg-white relative z-5">
                                            <p class="caption text-main-2 font-2">
                                                {{ $variant->category_name }}
                                            </p>
                                            <a href="{{ $variant->link }}"
                                                class="name-product body-md-2 fw-semibold text-secondary link">
                                                {{ $variant->name }}
                                            </a>
                                        </div>
                                        <div class="group-btn">
                                            <p class="price-wrap fw-medium">
                                                <span class="new-price price-text fw-medium">
                                                    {{ $variant->currency }}
                                                    {{ number_format($variant->offer_data['discounted_price'] ?? $variant->price, 2) }}
                                                </span>
                                                @if ($variant->offer_data['has_offer'])
                                                    <span class="old-price body-md-2 text-main-2">{{ $variant->currency }}
                                                        {{ number_format($variant->price, 2) }}</span>
                                                @endif
                                            </p>
                                            <ul class="list-product-btn flex-row">
                                                <li>
                                                    <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                        class="box-icon add-to-cart btn-icon-action hover-tooltip">
                                                        <span class="icon icon-cart2"></span>
                                                        <span class="tooltip">Add to Cart</span>
                                                    </a>
                                                </li>
                                                <li class="wishlist">
                                                    <a href="#;" class="box-icon btn-icon-action hover-tooltip">
                                                        <span class="icon icon-heart2"></span>
                                                        <span class="tooltip">Add to Wishlist</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#quickView" data-bs-toggle="modal"
                                                        class="box-icon quickview btn-icon-action hover-tooltip">
                                                        <span class="icon icon-view"></span>
                                                        <span class="tooltip">Quick View</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#compare" data-bs-toggle="offcanvas"
                                                        class="box-icon btn-icon-action hover-tooltip">
                                                        <span class="icon icon-compare1"></span>
                                                        <span class="tooltip">Compare</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- /Banner Product -->
    <!-- Iconbox -->
    <div class="tf-sp-2">
        <div class="container">
            <div class="swiper tf-sw-iconbox" data-preview="5" data-tablet="3" data-mobile-sm="2" data-mobile="1"
                data-space-lg="20" data-space-md="20" data-space="15">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="tf-icon-box wow fadeInLeft" data-wow-delay="0s">
                            <div class="icon-box">
                                <i class="icon icon-delivery-2"></i>
                            </div>
                            <div class="content">
                                <p class="body-text fw-semibold">Free delivery</p>
                                <p class="body-text-3">Free Shipping for orders over $20</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="tf-icon-box wow fadeInLeft" data-wow-delay="0.1s">
                            <div class="icon-box">
                                <i class="icon icon-support-2"></i>
                            </div>
                            <div class="content">
                                <p class="body-text fw-semibold">Support 24/7</p>
                                <p class="body-text-3">24 hours a day, 7 days a week</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="tf-icon-box wow fadeInLeft" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <i class="icon icon-payment"></i>
                            </div>
                            <div class="content">
                                <p class="body-text fw-semibold">Payment</p>
                                <p class="body-text-3">Pay with Multiple Credit Cards</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="tf-icon-box wow fadeInLeft" data-wow-delay="0.3s">
                            <div class="icon-box">
                                <i class="icon icon-reliable"></i>
                            </div>
                            <div class="content">
                                <p class="body-text fw-semibold">Reliable</p>
                                <p class="body-text-3">Trusted by 2000+ major brands</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="tf-icon-box wow fadeInLeft" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <i class="icon icon-check-3"></i>
                            </div>
                            <div class="content">
                                <p class="body-text fw-semibold">Guarantee</p>
                                <p class="body-text-3">Within 30 days for an exchange</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sw-pagination-iconbox sw-dot-default justify-content-center"></div>
            </div>
        </div>
    </div>
    <!-- /Iconbox -->
    <!-- Category -->
    <section class="tf-sp-2 pt-0">
        <div class="container">
            <div class="swiper tf-sw-products" data-preview="4" data-tablet="3" data-mobile-sm="2" data-mobile="1"
                data-space-lg="30" data-space-md="20" data-space="15" data-pagination="1" data-pagination-sm="2"
                data-pagination-md="3" data-pagination-lg="4" data-grid="2">
                <div class="swiper-wrapper">
                    @foreach (categories() as $category)
                        <div class="swiper-slide">
                            <div class="wg-cls hover-img type-abs wow fadeInUp" data-wow-delay="0s">
                                <a href="{{ route('products', ['category' => $category->slug]) }}"
                                    class="img-style d-block">
                                    <img src="{{ $category->icon ? asset('storage/' . $category->icon) : asset('theme/nanosoft/assets/images/collection/placeholder.jpg') }}"
                                        alt="{{ $category->translation->name }}">
                                </a>
                                <div class="content">
                                    <h6 class="fw-normal">
                                        <a href="{{ route('products', ['category' => $category->slug]) }}"
                                            class="link">
                                            {{ $category->translation->name }}
                                        </a>
                                    </h6>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="sw-dot-default sw-pagination-products justify-content-center"></div>
            </div>
        </div>
    </section>
    <!-- /Category -->
    <!-- Deal Today -->
    <section class="tf-sp-2 pt-0">
        <div class="container">
            <div class="flat-title pb-8 wow fadeInUp" data-wow-delay="0s">
                <h5 class="fw-semibold text-primary flat-title-has-icon">
                    <span class="icon"><i class=" icon-fire tf-ani-tada"></i></span>Deal Of The Day
                </h5>
                <div class="box-btn-slide relative">
                    <div class="swiper-button-prev nav-swiper nav-prev-products">
                        <i class="icon-arrow-left-lg"></i>
                    </div>
                    <div class="swiper-button-next nav-swiper nav-next-products">
                        <i class="icon-arrow-right-lg"></i>
                    </div>
                </div>
            </div>
            <div class="box-btn-slide-2 sw-nav-effect">
                <div class="swiper tf-sw-products" data-preview="5" data-tablet="4" data-mobile-sm="3" data-mobile="2"
                    data-space-lg="30" data-space-md="20" data-space="15" data-pagination="2" data-pagination-sm="3"
                    data-pagination-md="4" data-pagination-lg="5">
                    <div class="swiper-wrapper">
                        <!-- item 1 -->

                        @foreach ($dealProducts as $variant)
                            @include('theme.nanosoft.components._product-card', ['variant' => $variant])
                        @endforeach

                        <div class="sw-dot-default sw-pagination-products justify-content-center">
                        </div>
                    </div>
                </div>
            </div>
    </section>
    <!-- /Deal Today -->
    <!-- Banner Product -->

    {{-- <section>
        <div class="container">
            <div class=" swiper tf-sw-categories overflow-xxl-visible" data-preview="2" data-tablet="2"
                data-mobile-sm="1" data-mobile="1" data-space-lg="30" data-space-md="20" data-space="15"
                data-pagination="1" data-pagination-sm="2" data-pagination-md="2" data-pagination-lg="2">
                <div class="swiper-wrapper">
                    <!-- item 1 -->
                    <div class="swiper-slide">
                        <a href="product-detail.html" class="banner-image-product-2 style-2 type-sp-2 hover-img d-block">
                            <div class="item-image img-style overflow-visible position3">
                                <img src="{{ asset('theme/nanosoft/assets/images/item/camera-1.webp') }}"
                                    data-src="{{ asset('theme/nanosoft/assets/images/item/camera-1.webp') }}"
                                    alt="" class="lazyload">
                            </div>
                            <div class=" item-banner has-bg-img "
                                data-bg-img="{{ asset('theme/nanosoft/assets/images/banner/banner-4.jpg') }}"
                                data-bg-size="cover" data-bg-repeat="no-repeat">
                                <div class="inner">
                                    <div class="box-sale-wrap box-price type-3 relative">
                                        <p class="small-text sub-price">From</p>
                                        <p class="main-title-2 num-price">$1.399</p>
                                    </div>
                                    <h4 class="name fw-normal text-white lh-lg-38 text-xxl-center text-line-clamp-2">
                                        ThinkPad X1 Carbon Gen 9
                                        <br class="d-none d-sm-block">
                                        <span class="fw-bold">
                                            4K HDR-Core i7 32GB
                                        </span>
                                    </h4>

                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- item 2 -->
                    <div class="swiper-slide">
                        <a href="product-detail.html" class="banner-image-product-2 type-sp-2 hover-img d-block">
                            <div class="item-image img-style overflow-visible position2">
                                <img src="{{ asset('theme/nanosoft/assets/images/item/laptop.webp') }}"
                                    data-src="{{ asset('theme/nanosoft/assets/images/item/laptop.webp') }}"
                                    alt="" class="lazyload">
                            </div>
                            <div class=" item-banner has-bg-img "
                                data-bg-img="{{ asset('theme/nanosoft/assets/images/banner/banner-3.jpg') }}"
                                data-bg-size="cover" data-bg-repeat="no-repeat">
                                <div class="inner justify-content-xl-end">
                                    <div class="box-sale-wrap type-3 relative">
                                        <p class="small-text">From</p>
                                        <p class="main-title-2">$399</p>
                                    </div>
                                    <h4 class="name fw-normal text-white lh-lg-38 text-xl-end">
                                        Lenovo ThinkBook
                                        <br>
                                        <span class="fw-bold">
                                            8GB/MX450 2GB
                                        </span>
                                    </h4>

                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="sw-dot-default sw-pagination-categories justify-content-center"></div>
            </div>
        </div>
    </section> --}}
    <!-- /Banner Product -->
    <!-- Tab Product -->
    <div class="tf-sp-2 flat-animate-tab">
        <div class="container">
            <div class="flat-title">
                <div class="flat-title-tab-default">
                    <ul class="menu-tab-line" role="tablist">
                        <li class="nav-tab-item d-flex" role="presentation">
                            <a href="#feature" class="tab-link main-title link fw-semibold active"
                                data-bs-toggle="tab">Featured</a>
                        </li>
                        <li class="nav-tab-item d-flex" role="presentation">
                            <a href="#on-sale" class="tab-link main-title link fw-semibold" data-bs-toggle="tab">On
                                sale</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="tab-content">
                <div class="tab-pane active show" id="feature" role="tabpanel">
                    <div class="swiper tf-sw-products" data-preview="5" data-tablet="4" data-mobile-sm="3"
                        data-mobile="2" data-space-lg="30" data-space-md="20" data-space="15" data-pagination="2"
                        data-pagination-sm="3" data-pagination-md="4" data-pagination-lg="5">
                        <div class="swiper-wrapper">
                            @foreach ($featuredProducts as $variant)
                            @include('theme.nanosoft.components._product-card', ['variant' => $variant])
                            @endforeach

                        </div>
                        <div class="sw-dot-default sw-pagination-products justify-content-center"></div>
                    </div>
                </div>
                <div class="tab-pane" id="on-sale" role="tabpanel">
                    <div class="swiper tf-sw-products" data-preview="5" data-tablet="4" data-mobile-sm="3"
                    data-mobile="2" data-space-lg="30" data-space-md="20" data-space="15" data-pagination="2"
                    data-pagination-sm="3" data-pagination-md="4" data-pagination-lg="5">
                    <div class="swiper-wrapper">
                        @foreach ($onSaleProducts as $variant)

                        @include('theme.nanosoft.components._product-card', ['variant' => $variant])
                        @endforeach
                        </div>
                        <div class="sw-dot-default sw-pagination-products justify-content-center"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- /Tab Product -->
    <!-- Product Trend -->
    @if ($trendingProducts->isNotEmpty())
    <section class="tf-sp-2 pt-0">
        <div class="container">
            <div class="flat-title wow fadeInUp" data-wow-delay="0s">
                <h5 class="fw-semibold">Trending Products</h5>
                <div class="box-btn-slide relative">
                    <div class="swiper-button-prev nav-swiper nav-prev-products">
                        <i class="icon-arrow-left-lg"></i>
                    </div>
                    <div class="swiper-button-next nav-swiper nav-next-products">
                        <i class="icon-arrow-right-lg"></i>
                    </div>
                </div>
            </div>
            <div class="swiper tf-sw-products" data-preview="5" data-tablet="4" data-mobile-sm="3" data-mobile="2"
                data-space-lg="30" data-space-md="20" data-space="15" data-pagination="2" data-pagination-sm="3"
                data-pagination-md="4" data-pagination-lg="5">
                <div class="swiper-wrapper">
                    @foreach ($trendingProducts as $item)
                    @include('theme.nanosoft.components._product-card', ['variant' => $variant])
                    @endforeach

                </div>
                <div class="d-flex d-lg-none sw-dot-default sw-pagination-products justify-content-center"></div>
            </div>
        </div>
    </section>
    @endif
    <!-- /Product Trend -->
    <!-- Banner Product -->
    <section>
        <div class="container">
            <a href="product-detail.html" class="banner-image-product-2 hover-img d-block">
                <div class="item-image item-1 img-style overflow-visible">
                    <img src="{{ asset('theme/nanosoft/assets/images/item/camera-2.webp') }}"
                        data-src="{{ asset('theme/nanosoft/assets/images/item/camera-2.webp') }}" alt=""
                        class="lazyload">
                </div>
                <div class="item-image item-2 img-style overflow-visible d-none d-lg-block">
                    <img src="{{ asset('theme/nanosoft/assets/images/item/camera-3.webp') }}"
                        data-src="{{ asset('theme/nanosoft/assets/images/item/camera-3.webp') }}" alt=""
                        class="lazyload">
                </div>
                <div class=" item-banner has-bg-img"
                    data-bg-img="{{ asset('theme/nanosoft/assets/images/banner/banner-2.jpg') }}" data-bg-size="cover"
                    data-bg-repeat="no-repeat">
                    <div class="inner">
                        <h3 class="fw-normal text-white lh-lg-50 font-2">Shop and <span class="fw-bold">SAVE
                                BIG</span>
                            <br>
                            on hottest camera
                        </h3>
                        <div class="box-sale-wrap type-3 relative">
                            <p class="small-text">Save</p>
                            <p class="price-text-2 ">$67.700</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </section>
    <!-- /Banner Product -->
    <!-- Best Seller -->
    <section class="tf-sp-2">
        <div class="container">
            <div class="flat-title wow fadeInUp" data-wow-delay="0s">
                <h5 class="fw-semibold">Best Sellers</h5>
                <div class="box-btn-slide relative">
                    <div class="swiper-button-prev nav-swiper nav-prev-products">
                        <i class="icon-arrow-left-lg"></i>
                    </div>
                    <div class="swiper-button-next nav-swiper nav-next-products">
                        <i class="icon-arrow-right-lg"></i>
                    </div>
                </div>
            </div>
            <div class="slider-wrap">
                <div class="banner-image-product-3 hover-img d-none d-xl-block wow fadeInUp" data-wow-delay="0s">
                    <div class="wrap">
                        <div class="image">
                            <img src="{{ asset('theme/nanosoft/assets/images/banner/banner-7.jpg') }}"
                                data-src="{{ asset('theme/nanosoft/assets/images/banner/banner-7.jpg') }}"
                                alt="" class="lazyload">
                        </div>
                        <div class="content">
                            <div class="box-title">
                                <h2 class="name fw-light lh-lg-50 ">
                                    <a href="#" class="text-white link">
                                        Samsung <br>
                                        8K TV
                                    </a>
                                </h2>
                                <p class="sub-name h1 mb-0 text-white">70”</p>
                            </div>
                            <p class="caption text-white font-2">
                                For a limited time, get a free 4k TV when you join t- <br> Mobile and buy an
                                eligible Samsung smartphone.
                            </p>
                        </div>
                    </div>
                    <a href="product-detail.html" class="img-item img-style overflow-visible">
                        <img src="{{ asset('theme/nanosoft/assets/images/item/tivi-2.webp') }}"
                            data-src="{{ asset('theme/nanosoft/assets/images/item/tivi-2.webp') }}" alt=""
                            class="lazyload">
                    </a>
                </div>
                <div class="swiper tf-sw-products" data-preview="3" data-tablet="3" data-mobile-sm="2"
                    data-mobile="2" data-space-lg="30" data-space-md="20" data-space="15" data-pagination="2"
                    data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="3">
                    <div class="swiper-wrapper">
                        <!-- item 1 -->
                        <div class="swiper-slide">
                            <div class="card-product style-img-border wow fadeInUp" data-wow-delay="0s">
                                <div class="card-product-wrapper">
                                    <a href="product-detail.html" class="product-img">
                                        <img class="img-product lazyload"
                                            src="{{ asset('theme/nanosoft/assets/images/product/product-48.jpg') }}"
                                            data-src="{{ asset('theme/nanosoft/assets/images/product/product-48.jpg') }}"
                                            alt="image-product">
                                        <img class="img-hover lazyload"
                                            src="{{ asset('theme/nanosoft/assets/images/product/product-83.jpg') }}"
                                            data-src="{{ asset('theme/nanosoft/assets/images/product/product-83.jpg') }}"
                                            alt="image-product">
                                    </a>
                                    <ul class="list-product-btn">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="box-icon add-to-cart btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-cart2"></span>
                                                <span class="tooltip">Add to Cart</span>
                                            </a>
                                        </li>
                                        <li class="d-none d-sm-block wishlist">
                                            <a href="#;"
                                                class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-heart2"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="box-icon quickview btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick View</span>
                                            </a>
                                        </li>
                                        <li class="d-none d-sm-block">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-compare1"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-product-info">
                                    <div class="box-title">
                                        <div class="d-flex flex-column">
                                            <p class="caption text-main-2 font-2">Electronics</p>
                                            <a href="product-detail.html"
                                                class="name-product body-md-2 fw-semibold text-secondary link">
                                                B&O Beoplay A1 – Premium Portable Bluetooth Speaker with Superior
                                                Sound Quality
                                            </a>
                                        </div>
                                        <p class="price-wrap fw-medium">
                                            <span class="new-price price-text fw-medium mb-0">$43.500</span>
                                            <span class="old-price body-md-2 text-main-2 fw-normal">$54.600</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- item 2 -->
                        <div class="swiper-slide">
                            <div class="card-product style-img-border wow fadeInUp" data-wow-delay="0.1s">
                                <div class="card-product-wrapper">
                                    <a href="product-detail.html" class="product-img">
                                        <img class="img-product lazyload"
                                            src="{{ asset('theme/nanosoft/assets/images/product/product-30.jpg') }}"
                                            data-src="{{ asset('theme/nanosoft/assets/images/product/product-30.jpg') }}"
                                            alt="image-product">
                                        <img class="img-hover lazyload"
                                            src="{{ asset('theme/nanosoft/assets/images/product/product-14.jpg') }}"
                                            data-src="{{ asset('theme/nanosoft/assets/images/product/product-14.jpg') }}"
                                            alt="image-product">
                                    </a>
                                    <ul class="list-product-btn">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="box-icon add-to-cart btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-cart2"></span>
                                                <span class="tooltip">Add to Cart</span>
                                            </a>
                                        </li>
                                        <li class="d-none d-sm-block wishlist">
                                            <a href="#;"
                                                class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-heart2"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="box-icon quickview btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick View</span>
                                            </a>
                                        </li>
                                        <li class="d-none d-sm-block">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-compare1"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-product-info">
                                    <div class="box-title">
                                        <div class="d-flex flex-column">
                                            <p class="caption text-main-2 font-2">Wireless Earbuds</p>
                                            <a href="product-detail.html"
                                                class="name-product body-md-2 fw-semibold text-secondary link">
                                                Sony WF-SP700N – Bluetooth Noise-Canceling Earbuds with Secure Fit
                                                for Sports
                                            </a>
                                        </div>
                                        <p class="price-wrap fw-medium">
                                            <span class="new-price price-text fw-medium mb-0">$24.400</span>
                                            <span class="old-price body-md-2 text-main-2 fw-normal">$30.999</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- item 3 -->
                        <div class="swiper-slide">
                            <div class="card-product style-img-border wow fadeInUp" data-wow-delay="0.2s">
                                <div class="card-product-wrapper">
                                    <a href="product-detail.html" class="product-img">
                                        <img class="img-product lazyload"
                                            src="{{ asset('theme/nanosoft/assets/images/product/product-12.jpg') }}"
                                            data-src="{{ asset('theme/nanosoft/assets/images/product/product-12.jpg') }}"
                                            alt="image-product">
                                        <img class="img-hover lazyload"
                                            src="{{ asset('theme/nanosoft/assets/images/product/product-122.jpg') }}"
                                            data-src="{{ asset('theme/nanosoft/assets/images/product/product-122.jpg') }}"
                                            alt="image-product">
                                    </a>
                                    <ul class="list-product-btn">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="box-icon add-to-cart btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-cart2"></span>
                                                <span class="tooltip">Add to Cart</span>
                                            </a>
                                        </li>
                                        <li class="d-none d-sm-block wishlist">
                                            <a href="#;"
                                                class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-heart2"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="box-icon quickview btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick View</span>
                                            </a>
                                        </li>
                                        <li class="d-none d-sm-block">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-compare1"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-product-info">
                                    <div class="box-title">
                                        <div class="d-flex flex-column">
                                            <p class="caption text-main-2 font-2">Smart TVs</p>
                                            <a href="product-detail.html"
                                                class="name-product body-md-2 fw-semibold text-secondary link">
                                                TCL 32-inch 3-Series 720p Roku Smart TV - 32S335, 2021 Model
                                            </a>
                                        </div>
                                        <p class="price-wrap fw-medium">
                                            <span class="new-price price-text fw-medium mb-0">$71.000</span>
                                            <span class="old-price body-md-2 text-main-2 fw-normal">$88.750</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- item 4 -->
                        <div class="swiper-slide">
                            <div class="card-product style-img-border wow fadeInUp" data-wow-delay="0s">
                                <div class="card-product-wrapper">
                                    <a href="product-detail.html" class="product-img">
                                        <img class="img-product lazyload"
                                            src="{{ asset('theme/nanosoft/assets/images/product/product-48.jpg') }}"
                                            data-src="{{ asset('theme/nanosoft/assets/images/product/product-48.jpg') }}"
                                            alt="image-product">
                                        <img class="img-hover lazyload"
                                            src="{{ asset('theme/nanosoft/assets/images/product/product-83.jpg') }}"
                                            data-src="{{ asset('theme/nanosoft/assets/images/product/product-83.jpg') }}"
                                            alt="image-product">
                                    </a>
                                    <ul class="list-product-btn">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="box-icon add-to-cart btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-cart2"></span>
                                                <span class="tooltip">Add to Cart</span>
                                            </a>
                                        </li>
                                        <li class="d-none d-sm-block wishlist">
                                            <a href="#;"
                                                class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-heart2"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="box-icon quickview btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick View</span>
                                            </a>
                                        </li>
                                        <li class="d-none d-sm-block">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                                <span class="icon icon-compare1"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-product-info">
                                    <div class="box-title">
                                        <div class="d-flex flex-column">
                                            <p class="caption text-main-2 font-2">Electronics</p>
                                            <a href="product-detail.html"
                                                class="name-product body-md-2 fw-semibold text-secondary link">
                                                B&O Beoplay A1 – Premium Portable Bluetooth Speaker with Superior
                                                Sound Quality
                                            </a>
                                        </div>
                                        <p class="price-wrap fw-medium">
                                            <span class="new-price price-text fw-medium mb-0">$43.500</span>
                                            <span class="old-price body-md-2 text-main-2 fw-normal">$54.600</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex d-lg-none sw-dot-default sw-pagination-products justify-content-center">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Best Seller -->
    <!-- Application -->
    <section class="tf-sp-2 pt-0">
        <div class="container">
            <div class="flat-title wow fadeInUp" data-wow-delay="0s">
                <h5 class="fw-semibold">Smart Home Appliances</h5>
                <div class="box-btn-slide relative">
                    <div class="swiper-button-prev nav-swiper nav-prev-products">
                        <i class="icon-arrow-left-lg"></i>
                    </div>
                    <div class="swiper-button-next nav-swiper nav-next-products">
                        <i class="icon-arrow-right-lg"></i>
                    </div>
                </div>
            </div>
            <div class="swiper tf-sw-products" data-preview="4" data-tablet="3" data-mobile-sm="2" data-mobile="1"
                data-space-lg="30" data-space-md="20" data-space="15" data-pagination="1" data-pagination-sm="2"
                data-pagination-md="3" data-pagination-lg="4">
                <div class="swiper-wrapper">
                    <!-- item 1 -->
                    <div class="swiper-slide">
                        <ul class="product-list-wrap wow fadeInUp" data-wow-delay="0s">
                            <li>
                                <div class="card-product style-row row-small-2 ">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="img-product lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-50.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-50.jpg') }}"
                                                alt="image-product">
                                            <img class="img-hover lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-50.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-50.jpg') }}"
                                                alt="image-product">
                                        </a>
                                    </div>
                                    <div class="card-product-info">
                                        <div class="box-title">
                                            <div class="bg-white relative z-5">
                                                <p class="caption text-main-2 font-2">
                                                    Electronics
                                                </p>
                                                <a href="product-detail.html"
                                                    class="name-product body-md-2 fw-semibold text-secondary link">
                                                    TOKERSE Firestick Remote Cover Case 3rd Gen – Anti-Slip
                                                    Protection for Alexa Voice Remote FireTV Stick 3rd Gen
                                                </a>
                                            </div>

                                            <div class="group-btn">
                                                <p class="price-wrap fw-medium">
                                                    <span class="new-price price-text fw-medium">$14.500</span>
                                                    <span class="old-price body-md-2 text-main-2">$18.600</span>
                                                </p>
                                                <ul class="list-product-btn flex-row">
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="box-icon add-to-cart btn-icon-action hover-tooltip">
                                                            <span class="icon icon-cart2"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li class=" wishlist">
                                                        <a href="#;"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-heart2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="box-icon quickview btn-icon-action hover-tooltip">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#compare" data-bs-toggle="offcanvas"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-compare1"></span>
                                                            <span class="tooltip">Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="card-product style-row row-small-2 ">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="img-product lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-53.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-53.jpg') }}"
                                                alt="image-product">
                                            <img class="img-hover lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-detail-2.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-detail-2.jpg') }}"
                                                alt="image-product">
                                        </a>
                                    </div>
                                    <div class="card-product-info">
                                        <div class="box-title">
                                            <div class="bg-white relative z-5">
                                                <p class="caption text-main-2 font-2">
                                                    Smartphone
                                                </p>
                                                <a href="product-detail.html"
                                                    class="name-product body-md-2 fw-semibold text-secondary link">
                                                    HTC Desire 20+ – Mid-Range Chipset with Long-Lasting Battery
                                                    Life
                                                </a>
                                            </div>
                                            <div class="group-btn">
                                                <p class="price-wrap fw-medium">
                                                    <span class="new-price price-text fw-medium">$49.900</span>
                                                    <span class="old-price body-md-2 text-main-2">$62.300</span>
                                                </p>
                                                <ul class="list-product-btn flex-row">
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="box-icon add-to-cart btn-icon-action hover-tooltip">
                                                            <span class="icon icon-cart2"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li class=" wishlist">
                                                        <a href="#;"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-heart2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="box-icon quickview btn-icon-action hover-tooltip">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#compare" data-bs-toggle="offcanvas"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-compare1"></span>
                                                            <span class="tooltip">Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <!-- item 2 -->
                    <div class="swiper-slide">
                        <ul class="product-list-wrap wow fadeInUp" data-wow-delay="0.1s">
                            <li>
                                <div class="card-product style-row row-small-2 ">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="img-product lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-51.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-51.jpg') }}"
                                                alt="image-product">
                                            <img class="img-hover lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-19.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-19.jpg') }}"
                                                alt="image-product">
                                        </a>
                                    </div>
                                    <div class="card-product-info">
                                        <div class="box-title">
                                            <div class="bg-white relative z-5">
                                                <p class="caption text-main-2 font-2">
                                                    Laptop & Computer
                                                </p>
                                                <a href="product-detail.html"
                                                    class="name-product body-md-2 fw-semibold text-secondary link">
                                                    ASUS ZenBook Flip 13 – Ultra-Slim Convertible Laptop with 13.3"
                                                    OLED FHD Touch Display & Intel Core i7-1165G7 Processor
                                                </a>
                                            </div>

                                            <div class="group-btn">
                                                <p class="price-wrap fw-medium">
                                                    <span class="new-price price-text fw-medium">$60.200</span>
                                                    <span class="old-price body-md-2 text-main-2">$76.900</span>
                                                </p>
                                                <ul class="list-product-btn flex-row">
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="box-icon add-to-cart btn-icon-action hover-tooltip">
                                                            <span class="icon icon-cart2"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li class=" wishlist">
                                                        <a href="#;"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-heart2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="box-icon quickview btn-icon-action hover-tooltip">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#compare" data-bs-toggle="offcanvas"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-compare1"></span>
                                                            <span class="tooltip">Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="card-product style-row row-small-2 ">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="img-product lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-54.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-54.jpg') }}"
                                                alt="image-product">
                                            <img class="img-hover lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-30.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-30.jpg') }}"
                                                alt="image-product">
                                        </a>
                                    </div>
                                    <div class="card-product-info">
                                        <div class="box-title">
                                            <div class="bg-white relative z-5">
                                                <p class="caption text-main-2 font-2">
                                                    Wireless Earbuds
                                                </p>
                                                <a href="product-detail.html"
                                                    class="name-product body-md-2 fw-semibold text-secondary link">
                                                    Apple AirPods Pro (1st Gen) – Select Right, Left, or Both
                                                    AirPods Pro for Optimal Sound Quality
                                                </a>
                                            </div>
                                            <div class="group-btn">
                                                <p class="price-wrap fw-medium">
                                                    <span class="new-price price-text fw-medium">$33.000</span>
                                                    <span class="old-price body-md-2 text-main-2">$41.600</span>
                                                </p>
                                                <ul class="list-product-btn flex-row">
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="box-icon add-to-cart btn-icon-action hover-tooltip">
                                                            <span class="icon icon-cart2"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li class=" wishlist">
                                                        <a href="#;"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-heart2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="box-icon quickview btn-icon-action hover-tooltip">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#compare" data-bs-toggle="offcanvas"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-compare1"></span>
                                                            <span class="tooltip">Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <!-- item 3 -->
                    <div class="swiper-slide">
                        <ul class="product-list-wrap wow fadeInUp" data-wow-delay="0.2s">
                            <li>
                                <div class="card-product style-row row-small-2 ">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="img-product lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-39.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-39.jpg') }}"
                                                alt="image-product">
                                            <img class="img-hover lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-56.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-56.jpg') }}"
                                                alt="image-product">
                                        </a>
                                    </div>
                                    <div class="card-product-info">
                                        <div class="box-title">
                                            <div class="bg-white relative z-5">
                                                <p class="caption text-main-2 font-2">
                                                    Smartphone
                                                </p>
                                                <a href="product-detail.html"
                                                    class="name-product body-md-2 fw-semibold text-secondary link">
                                                    SAMSUNG Galaxy Z Flip Factory Unlocked Cell Phone
                                                </a>
                                            </div>

                                            <div class="group-btn">
                                                <p class="price-wrap fw-medium">
                                                    <span class="new-price price-text fw-medium">$73.200</span>
                                                    <span class="old-price body-md-2 text-main-2">$91.450</span>
                                                </p>
                                                <ul class="list-product-btn flex-row">
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="box-icon add-to-cart btn-icon-action hover-tooltip">
                                                            <span class="icon icon-cart2"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li class=" wishlist">
                                                        <a href="#;"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-heart2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="box-icon quickview btn-icon-action hover-tooltip">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#compare" data-bs-toggle="offcanvas"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-compare1"></span>
                                                            <span class="tooltip">Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="card-product style-row row-small-2 ">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="img-product lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-75.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-75.jpg') }}"
                                                alt="image-product">
                                            <img class="img-hover lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-20.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-20.jpg') }}"
                                                alt="image-product">
                                        </a>
                                    </div>
                                    <div class="card-product-info">
                                        <div class="box-title">
                                            <div class="bg-white relative z-5">
                                                <p class="caption text-main-2 font-2">
                                                    Headphone
                                                </p>
                                                <a href="product-detail.html"
                                                    class="name-product body-md-2 fw-semibold text-secondary link">
                                                    Beats Studio3 Wireless On-Ear Headphones – Apple W1 Chip, Class
                                                    1 Bluetooth, Noise Cancelling
                                                </a>
                                            </div>
                                            <div class="group-btn">
                                                <p class="price-wrap fw-medium">
                                                    <span class="new-price price-text fw-medium">$47.500</span>
                                                    <span class="old-price body-md-2 text-main-2">$59.300</span>
                                                </p>
                                                <ul class="list-product-btn flex-row">
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="box-icon add-to-cart btn-icon-action hover-tooltip">
                                                            <span class="icon icon-cart2"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li class=" wishlist">
                                                        <a href="#;"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-heart2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="box-icon quickview btn-icon-action hover-tooltip">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#compare" data-bs-toggle="offcanvas"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-compare1"></span>
                                                            <span class="tooltip">Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <!-- item 4 -->
                    <div class="swiper-slide">
                        <ul class="product-list-wrap wow fadeInUp" data-wow-delay="0.3s">
                            <li>
                                <div class="card-product style-row row-small-2 ">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="img-product lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-52.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-52.jpg') }}"
                                                alt="image-product">
                                            <img class="img-hover lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-19.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-19.jpg') }}"
                                                alt="image-product">
                                        </a>
                                    </div>
                                    <div class="card-product-info">
                                        <div class="box-title">
                                            <div class="bg-white relative z-5">
                                                <p class="caption text-main-2 font-2">
                                                    Laptop & Computer
                                                </p>
                                                <a href="product-detail.html"
                                                    class="name-product body-md-2 fw-semibold text-secondary link">
                                                    Acer Chromebook Spin 713 CP713-3W-72KV- 13.5 Inches...
                                                </a>
                                            </div>

                                            <div class="group-btn">
                                                <p class="price-wrap fw-medium">
                                                    <span class="new-price price-text fw-medium">$65.800</span>
                                                    <span class="old-price body-md-2 text-main-2">$82.600</span>
                                                </p>
                                                <ul class="list-product-btn flex-row">
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="box-icon add-to-cart btn-icon-action hover-tooltip">
                                                            <span class="icon icon-cart2"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li class=" wishlist">
                                                        <a href="#;"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-heart2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="box-icon quickview btn-icon-action hover-tooltip">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#compare" data-bs-toggle="offcanvas"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-compare1"></span>
                                                            <span class="tooltip">Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="card-product style-row row-small-2 ">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="img-product lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-55.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-55.jpg') }}"
                                                alt="image-product">
                                            <img class="img-hover lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-25.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-25.jpg') }}"
                                                alt="image-product">
                                        </a>
                                    </div>
                                    <div class="card-product-info">
                                        <div class="box-title">
                                            <div class="bg-white relative z-5">
                                                <p class="caption text-main-2 font-2">
                                                    Smartphone
                                                </p>
                                                <a href="product-detail.html"
                                                    class="name-product body-md-2 fw-semibold text-secondary link">
                                                    Apple iPhone 11 Pro Max, 256GB, Space Gray
                                                </a>
                                            </div>
                                            <div class="group-btn">
                                                <p class="price-wrap fw-medium">
                                                    <span class="new-price price-text fw-medium">$29.100</span>
                                                    <span class="old-price body-md-2 text-main-2">$36.450</span>
                                                </p>
                                                <ul class="list-product-btn flex-row">
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="box-icon add-to-cart btn-icon-action hover-tooltip">
                                                            <span class="icon icon-cart2"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li class=" wishlist">
                                                        <a href="#;"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-heart2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="box-icon quickview btn-icon-action hover-tooltip">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#compare" data-bs-toggle="offcanvas"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-compare1"></span>
                                                            <span class="tooltip">Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <!-- item 5 -->
                    <div class="swiper-slide">
                        <ul class="product-list-wrap">
                            <li>
                                <div class="card-product style-row row-small-2 ">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="img-product lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-50.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-50.jpg') }}"
                                                alt="image-product">
                                            <img class="img-hover lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-50.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-50.jpg') }}"
                                                alt="image-product">
                                        </a>
                                    </div>
                                    <div class="card-product-info">
                                        <div class="box-title">
                                            <div class="bg-white relative z-5">
                                                <p class="caption text-main-2 font-2">
                                                    Electronics
                                                </p>
                                                <a href="product-detail.html"
                                                    class="name-product body-md-2 fw-semibold text-secondary link">
                                                    TOKERSE Firestick Remote Cover Case 3rd Gen – Anti-Slip
                                                    Protection for Alexa Voice Remote FireTV Stick 3rd Gen
                                                </a>
                                            </div>

                                            <div class="group-btn">
                                                <p class="price-wrap fw-medium">
                                                    <span class="new-price price-text fw-medium">$14.500</span>
                                                    <span class="old-price body-md-2 text-main-2">$18.600</span>
                                                </p>
                                                <ul class="list-product-btn flex-row">
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="box-icon add-to-cart btn-icon-action hover-tooltip">
                                                            <span class="icon icon-cart2"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li class=" wishlist">
                                                        <a href="#;"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-heart2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="box-icon quickview btn-icon-action hover-tooltip">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#compare" data-bs-toggle="offcanvas"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-compare1"></span>
                                                            <span class="tooltip">Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="card-product style-row row-small-2 ">
                                    <div class="card-product-wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="img-product lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-53.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-53.jpg') }}"
                                                alt="image-product">
                                            <img class="img-hover lazyload"
                                                src="{{ asset('theme/nanosoft/assets/images/product/product-detail-2.jpg') }}"
                                                data-src="{{ asset('theme/nanosoft/assets/images/product/product-detail-2.jpg') }}"
                                                alt="image-product">
                                        </a>
                                    </div>
                                    <div class="card-product-info">
                                        <div class="box-title">
                                            <div class="bg-white relative z-5">
                                                <p class="caption text-main-2 font-2">
                                                    Smartphone
                                                </p>
                                                <a href="product-detail.html"
                                                    class="name-product body-md-2 fw-semibold text-secondary link">
                                                    HTC Desire 20+ – Mid-Range Chipset with Long-Lasting Battery
                                                    Life
                                                </a>
                                            </div>
                                            <div class="group-btn">
                                                <p class="price-wrap fw-medium">
                                                    <span class="new-price price-text fw-medium">$49.900</span>
                                                    <span class="old-price body-md-2 text-main-2">$62.300</span>
                                                </p>
                                                <ul class="list-product-btn flex-row">
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="box-icon add-to-cart btn-icon-action hover-tooltip">
                                                            <span class="icon icon-cart2"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li class=" wishlist">
                                                        <a href="#;"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-heart2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="box-icon quickview btn-icon-action hover-tooltip">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#compare" data-bs-toggle="offcanvas"
                                                            class="box-icon btn-icon-action hover-tooltip">
                                                            <span class="icon icon-compare1"></span>
                                                            <span class="tooltip">Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="sw-dot-default sw-pagination-products justify-content-center"></div>

            </div>
        </div>
    </section>
    <!-- /Application -->
    <!-- Collection -->
    <div class="themesFlat">
        <div class="container">
            <div class=" swiper tf-sw-categories" data-preview="4" data-tablet="3" data-mobile-sm="2"
                data-mobile="1" data-space-lg="30" data-space-md="20" data-space="15" data-pagination="1"
                data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
                <div class="swiper-wrapper">
                    <!-- item 1 -->
                    <div class="swiper-slide">
                        <div class="cls-category style-abs hover-img wow fadeInLeft" data-wow-delay="0">
                            <a href="product-detail.html" class="img-box img-style d-block">
                                <img src="{{ asset('theme/nanosoft/assets/images/collection/cls-category-1.webp') }}"
                                    data-src="{{ asset('theme/nanosoft/assets/images/collection/cls-category-1.webp') }}"
                                    alt="" class="lazyload">
                            </a>
                            <div class="content">
                                <div class="box-title font-2 text-white text-uppercase">
                                    <p class="product-title-2">catch big</p>
                                    <p class="main-title-2 fw-bold">deals</p>
                                    <p class="product-title-2">on the headphones</p>
                                </div>
                                <a href="product-detail.html" class="tf-btn-icon style-white">
                                    <i class="icon-circle-chevron-right"></i>
                                    <span class="font-2">Shop now</span>
                                </a>
                            </div>
                            <div class="box-sale-wrap">
                                <p class="small-text">Sale</p>
                                <p class="title-sidebar-2">20%</p>
                            </div>
                        </div>
                    </div>
                    <!-- item 2 -->
                    <div class="swiper-slide">
                        <div class="cls-category style-abs hover-img wow fadeInLeft" data-wow-delay="0.1s">
                            <a href="product-detail.html" class="img-box img-style d-block">
                                <img src="{{ asset('theme/nanosoft/assets/images/collection/cls-category-2.webp') }}"
                                    data-src="{{ asset('theme/nanosoft/assets/images/collection/cls-category-2.webp') }}"
                                    alt="" class="lazyload">
                            </a>
                            <div class="content">
                                <div class="box-title font-2 text-white text-uppercase">
                                    <p class="product-title-2">catch big</p>
                                    <p class="main-title-2 fw-bold">deals</p>
                                    <p class="product-title-2">on the cameras</p>
                                </div>
                                <a href="product-detail.html" class="tf-btn-icon style-white">
                                    <i class="icon-circle-chevron-right"></i>
                                    <span class="font-2">Shop now</span>
                                </a>
                            </div>
                            <div class="box-sale-wrap">
                                <p class="small-text">Sale</p>
                                <p class="title-sidebar-2">15%</p>
                            </div>
                        </div>
                    </div>
                    <!-- item 3 -->
                    <div class="swiper-slide">
                        <div class="cls-category style-abs hover-img wow fadeInLeft" data-wow-delay="0.2s">
                            <a href="product-detail.html" class="img-box img-style d-block">
                                <img src="{{ asset('theme/nanosoft/assets/images/collection/cls-category-3.jpg') }}"
                                    data-src="{{ asset('theme/nanosoft/assets/images/collection/cls-category-3.jpg') }}"
                                    alt="" class="lazyload">
                            </a>
                            <div class="content">
                                <div class="box-title font-2 text-white text-uppercase">
                                    <p class="product-title-2">catch big</p>
                                    <p class="main-title-2 fw-bold">deals</p>
                                    <p class="product-title-2">on the phones</p>
                                </div>
                                <a href="product-detail.html" class="tf-btn-icon style-white">
                                    <i class="icon-circle-chevron-right"></i>
                                    <span class="font-2">Shop now</span>
                                </a>
                            </div>
                            <div class="box-sale-wrap">
                                <p class="small-text">Sale</p>
                                <p class="title-sidebar-2">28%</p>
                            </div>
                        </div>
                    </div>
                    <!-- item 4 -->
                    <div class="swiper-slide">
                        <div class="cls-category style-abs hover-img wow fadeInLeft" data-wow-delay="0.3s">
                            <a href="product-detail.html" class="img-box img-style d-block">
                                <img src="{{ asset('theme/nanosoft/assets/images/collection/cls-category-4.webp') }}"
                                    data-src="{{ asset('theme/nanosoft/assets/images/collection/cls-category-4.webp') }}"
                                    alt="" class="lazyload">
                            </a>
                            <div class="content">
                                <div class="box-title">
                                    <p class="text-black product-title-2 text-uppercase">catch big</p>
                                    <p class="text-black main-title-2 text-uppercase fw-bold">deals</p>
                                    <p class="text-black product-title-2 text-uppercase">on the watchs</p>
                                </div>
                                <a href="product-detail.html" class="tf-btn-icon">
                                    <i class="icon-circle-chevron-right"></i>
                                    <span>Shop now</span>
                                </a>
                            </div>
                            <div class="box-sale-wrap">
                                <p class="small-text">Sale</p>
                                <p class="title-sidebar-2">22%</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sw-dot-default sw-pagination-categories justify-content-center"></div>

            </div>
        </div>
    </div>
    <!-- /Collection -->
    <!-- Recently -->
    <section class="tf-sp-2">
        <div class="container">
            <div class="flat-title wow fadeInUp" data-wow-delay="0s">
                <h5 class="fw-semibold">Recently Viewed</h5>
                <div class="box-btn-slide relative">
                    <div class="swiper-button-prev nav-swiper nav-prev-products">
                        <i class="icon-arrow-left-lg"></i>
                    </div>
                    <div class="swiper-button-next nav-swiper nav-next-products">
                        <i class="icon-arrow-right-lg"></i>
                    </div>
                </div>
            </div>
            <div class="swiper tf-sw-products" data-preview="5" data-tablet="4" data-mobile-sm="3" data-mobile="2"
                data-space-lg="30" data-space-md="20" data-space="15" data-pagination="2" data-pagination-sm="3"
                data-pagination-md="4" data-pagination-lg="5">
                <div class="swiper-wrapper">
                    <!-- item 1 -->
                    <div class="swiper-slide">
                        <div class="card-product style-img-border wow fadeInLeft" data-wow-delay="0s">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="img-product lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-134.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-134.jpg') }}"
                                        alt="image-product">
                                    <img class="img-hover lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-detail-12.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-detail-12.jpg') }}"
                                        alt="image-product">
                                </a>
                                <ul class="list-product-btn">
                                    <li>
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                            class="box-icon add-to-cart btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-cart2"></span>
                                            <span class="tooltip">Add to Cart</span>
                                        </a>
                                    </li>
                                    <li class="d-none d-sm-block wishlist">
                                        <a href="#;" class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-heart2"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="modal"
                                            class="box-icon quickview btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-view"></span>
                                            <span class="tooltip">Quick View</span>
                                        </a>
                                    </li>
                                    <li class="d-none d-sm-block">
                                        <a href="#compare" data-bs-toggle="offcanvas"
                                            class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-compare1"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-product-info">
                                <div class="box-title">
                                    <div class="d-flex flex-column">
                                        <p class="caption text-main-2 font-2">Headphone</p>
                                        <a href="product-detail.html"
                                            class="name-product body-md-2 fw-semibold text-secondary link">
                                            Urbanears Pampas – Wireless Over-Ear Headphones with Immersive Sound
                                            (Almond Beige)
                                        </a>
                                    </div>
                                    <p class="price-wrap fw-medium">
                                        <span class="new-price price-text fw-medium">$48.990</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- item 2 -->
                    <div class="swiper-slide">
                        <div class="card-product style-img-border wow fadeInLeft" data-wow-delay="0.1s">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="img-product lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-2.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-2.jpg') }}"
                                        alt="image-product">
                                    <img class="img-hover lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-detail-9.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-detail-9.jpg') }}"
                                        alt="image-product">
                                </a>
                                <ul class="list-product-btn">
                                    <li>
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                            class="box-icon add-to-cart btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-cart2"></span>
                                            <span class="tooltip">Add to Cart</span>
                                        </a>
                                    </li>
                                    <li class="d-none d-sm-block wishlist">
                                        <a href="#;" class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-heart2"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="modal"
                                            class="box-icon quickview btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-view"></span>
                                            <span class="tooltip">Quick View</span>
                                        </a>
                                    </li>
                                    <li class="d-none d-sm-block">
                                        <a href="#compare" data-bs-toggle="offcanvas"
                                            class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-compare1"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-product-info">
                                <div class="box-title">
                                    <div class="d-flex flex-column">
                                        <p class="caption text-main-2 font-2">Headphone</p>
                                        <a href="product-detail.html"
                                            class="name-product body-md-2 fw-semibold text-secondary link">
                                            Upgrader Headphones – Altec Lansing by ECCO Design, Premium Sound &
                                            Comfort
                                        </a>
                                    </div>
                                    <p class="price-wrap fw-medium">
                                        <span class="new-price price-text fw-medium">$27.500</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- item 3 -->
                    <div class="swiper-slide">
                        <div class="card-product style-img-border wow fadeInLeft" data-wow-delay="0.2s">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="img-product lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-3.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-3.jpg') }}"
                                        alt="image-product">
                                    <img class="img-hover lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-10.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-10.jpg') }}"
                                        alt="image-product">
                                </a>
                                <ul class="list-product-btn">
                                    <li>
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                            class="box-icon add-to-cart btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-cart2"></span>
                                            <span class="tooltip">Add to Cart</span>
                                        </a>
                                    </li>
                                    <li class="d-none d-sm-block wishlist">
                                        <a href="#;" class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-heart2"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="modal"
                                            class="box-icon quickview btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-view"></span>
                                            <span class="tooltip">Quick View</span>
                                        </a>
                                    </li>
                                    <li class="d-none d-sm-block">
                                        <a href="#compare" data-bs-toggle="offcanvas"
                                            class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-compare1"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-product-info">
                                <div class="box-title">
                                    <div class="d-flex flex-column">
                                        <p class="caption text-main-2 font-2">Smartwatch</p>
                                        <a href="product-detail.html"
                                            class="name-product body-md-2 fw-semibold text-secondary link">
                                            Apple Watch Series 6 (GPS) – 40mm Aluminum Case with Sport Band,
                                            Official Warranty
                                        </a>
                                    </div>
                                    <p class="price-wrap fw-medium">
                                        <span class="new-price price-text fw-medium">$63.999</span>
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- item 4 -->
                    <div class="swiper-slide">
                        <div class="card-product style-img-border wow fadeInLeft" data-wow-delay="0.3s">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="img-product lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-4.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-4.jpg') }}"
                                        alt="image-product">
                                    <img class="img-hover lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-19.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-19.jpg') }}"
                                        alt="image-product">
                                </a>
                                <ul class="list-product-btn">
                                    <li>
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                            class="box-icon add-to-cart btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-cart2"></span>
                                            <span class="tooltip">Add to Cart</span>
                                        </a>
                                    </li>
                                    <li class="d-none d-sm-block wishlist">
                                        <a href="#;" class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-heart2"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="modal"
                                            class="box-icon quickview btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-view"></span>
                                            <span class="tooltip">Quick View</span>
                                        </a>
                                    </li>
                                    <li class="d-none d-sm-block">
                                        <a href="#compare" data-bs-toggle="offcanvas"
                                            class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-compare1"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-product-info">
                                <div class="box-title">
                                    <div class="d-flex flex-column">
                                        <p class="caption text-main-2 font-2">Laptop & Computer</p>
                                        <a href="product-detail.html"
                                            class="name-product body-md-2 fw-semibold text-secondary link">
                                            Lenovo Yoga 910-13IKB – 2-in-1 Ultrabook with Touchscreen & 360° Hinge
                                        </a>
                                    </div>
                                    <p class="price-wrap fw-medium">
                                        <span class="new-price price-text fw-medium">$39.990</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- item 5 -->
                    <div class="swiper-slide">
                        <div class="card-product style-img-border wow fadeInLeft" data-wow-delay="0.4s">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="img-product lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-5.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-5.jpg') }}"
                                        alt="image-product">
                                    <img class="img-hover lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-153.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-153.jpg') }}"
                                        alt="image-product">
                                </a>
                                <ul class="list-product-btn">
                                    <li>
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                            class="box-icon add-to-cart btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-cart2"></span>
                                            <span class="tooltip">Add to Cart</span>
                                        </a>
                                    </li>
                                    <li class="d-none d-sm-block wishlist">
                                        <a href="#;" class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-heart2"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="modal"
                                            class="box-icon quickview btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-view"></span>
                                            <span class="tooltip">Quick View</span>
                                        </a>
                                    </li>
                                    <li class="d-none d-sm-block">
                                        <a href="#compare" data-bs-toggle="offcanvas"
                                            class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-compare1"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-product-info">
                                <div class="box-title">
                                    <div class="d-flex flex-column">
                                        <p class="caption text-main-2 font-2">Wireless Earphones</p>
                                        <a href="product-detail.html"
                                            class="name-product body-md-2 fw-semibold text-secondary link">
                                            JBL LIVE200BT – Wireless Neckband Earphones with Premium Sound & Comfort
                                        </a>
                                    </div>
                                    <p class="price-wrap fw-medium">
                                        <span class="new-price price-text fw-medium">$14.999</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- item 6 -->
                    <div class="swiper-slide">
                        <div class="card-product style-img-border">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="img-product lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-6.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-6.jpg') }}"
                                        alt="image-product">
                                    <img class="img-hover lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-43.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-43.jpg') }}"
                                        alt="image-product">
                                </a>
                                <ul class="list-product-btn">
                                    <li>
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                            class="box-icon add-to-cart btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-cart2"></span>
                                            <span class="tooltip">Add to Cart</span>
                                        </a>
                                    </li>
                                    <li class="d-none d-sm-block wishlist">
                                        <a href="#;" class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-heart2"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="modal"
                                            class="box-icon quickview btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-view"></span>
                                            <span class="tooltip">Quick View</span>
                                        </a>
                                    </li>
                                    <li class="d-none d-sm-block">
                                        <a href="#compare" data-bs-toggle="offcanvas"
                                            class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-compare1"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-product-info">
                                <div class="box-title">
                                    <div class="d-flex flex-column">
                                        <p class="caption text-main-2 font-2">Electronics</p>
                                        <a href="product-detail.html"
                                            class="name-product body-md-2 fw-semibold text-secondary link">
                                            SteelSeries Aerox 9 Wireless – Ultra-Lightweight Gaming Mouse with 12
                                            Programmable Buttons
                                        </a>
                                    </div>
                                    <p class="price-wrap fw-medium">
                                        <span class="new-price price-text fw-medium">$87.500</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- item 7 -->
                    <div class="swiper-slide">
                        <div class="card-product style-img-border">
                            <div class="card-product-wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="img-product lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-7.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-7.jpg') }}"
                                        alt="image-product">
                                    <img class="img-hover lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-7.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-7.jpg') }}"
                                        alt="image-product">
                                </a>
                                <ul class="list-product-btn">
                                    <li>
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                            class="box-icon add-to-cart btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-cart2"></span>
                                            <span class="tooltip">Add to Cart</span>
                                        </a>
                                    </li>
                                    <li class="d-none d-sm-block wishlist">
                                        <a href="#;" class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-heart2"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="modal"
                                            class="box-icon quickview btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-view"></span>
                                            <span class="tooltip">Quick View</span>
                                        </a>
                                    </li>
                                    <li class="d-none d-sm-block">
                                        <a href="#compare" data-bs-toggle="offcanvas"
                                            class="box-icon btn-icon-action hover-tooltip tooltip-left">
                                            <span class="icon icon-compare1"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-product-info">
                                <div class="box-title">
                                    <div class="d-flex flex-column">
                                        <p class="caption text-main-2 font-2">Wired Earphones</p>
                                        <a href="product-detail.html"
                                            class="name-product body-md-2 fw-semibold text-secondary link">
                                            3.5mm Stereo Earphones - HiFi Bass Headphones with Microphone for Music
                                            & Calls
                                        </a>
                                    </div>
                                    <p class="price-wrap fw-medium">
                                        <span class="new-price price-text fw-medium">$74.600</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex d-lg-none sw-dot-default sw-pagination-products justify-content-center"></div>
            </div>
        </div>
    </section>
    <!-- /Recently -->
@endsection
