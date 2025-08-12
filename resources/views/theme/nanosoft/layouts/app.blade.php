<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">

<head>
    <meta charset="utf-8">
    <title>Onsus - Multipurpose eCommerce</title>
    <meta name="author" content="themesflat.com">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description" content="Themesflat Onsus, Multipurpose eCommerce Template">

    <!-- font -->
    <link rel="stylesheet" href="{{ asset('theme/nanosoft/assets/fonts/font.css') }}">
    <link rel="stylesheet" href="{{ asset('theme/nanosoft/assets/icons/style.css') }}">
    <!-- css -->
    <link rel="stylesheet" href="{{ asset('theme/nanosoft/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('theme/nanosoft/assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('theme/nanosoft/assets/css/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('theme/nanosoft/assets/css/style.css') }}">

    <!-- Favicon and Touch Icons  -->
    <link rel="shortcut icon" href="{{ asset('theme/nanosoft/assets/images/logo/short-logo.svg') }}">
    <link rel="apple-touch-icon-precomposed" href="{{ asset('theme/nanosoft/assets/images/logo/short-logo.svg') }}">

</head>

<body class="preload-wrapper popup-loader">

    <!-- Scroll Top -->
    <button id="goTop">
        <span class="border-progress"></span>
        <i class="icon icon-arrow-right"></i>
    </button>

    <!-- preload -->
    <div class="preload preload-container" id="preload">
        <div class="preload-logo">
            <div class="spinner"></div>
        </div>
    </div>
    <!-- /preload -->

    <div id="wrapper">
        <!-- Top Bar-->
        {{-- @include('theme.nanosoft.layouts.topbar') --}}
        <!-- /Top Bar -->
        <!-- Header -->
        @include('theme.nanosoft.layouts.header')
        <!-- /Header -->

        @yield('content')

        <!-- Footer -->
        @include('theme.nanosoft.layouts.footer')
        <!-- /Footer -->

    </div>

    <!-- Product Compare -->
    <div class="offcanvas offcanvas-bottom offcanvas-compare" id="compare">
        <div class="offcanvas-content">
            <div class="header">
                <span class="icon-close icon-close-popup link" data-bs-dismiss="offcanvas"></span>
            </div>
            <div class="wrap">
                <div class="container">
                    <div class="tf-compare-list">
                        <h5 class="title fw-semibold">
                            Compare <br class="d-none d-md-block">
                            Products
                        </h5>
                        <div class="mini-compare-empty w-100 text-center">
                            <h6>
                                Your compare is curently empty
                            </h6>
                        </div>
                        <div class="tf-compare-wrap">
                            <div class="tf-compare-item">
                                <span class="btns-repeat">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_5628_27)">
                                            <path d="M11.334 1.33301L14.0007 3.99967L11.334 6.66634" stroke="#181818"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            </path>
                                            <path
                                                d="M2 7.99951V6.66618C2 5.95893 2.28095 5.28066 2.78105 4.78056C3.28115 4.28046 3.95942 3.99951 4.66667 3.99951H14"
                                                stroke="#181818" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path d="M4.66667 15.9996L2 13.3329L4.66667 10.6663" stroke="#181818"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            </path>
                                            <path
                                                d="M14 9.33301V10.6663C14 11.3736 13.719 12.0519 13.219 12.552C12.7189 13.0521 12.0406 13.333 11.3333 13.333H2"
                                                stroke="#181818" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </g>
                                        <defs>
                                            <clipPath>
                                                <rect width=" 16" height="16" fill="white"
                                                    transform="translate(0 0.66626)">
                                                </rect>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </span>
                                <span class="icon-close remove"></span>
                                <a href="product-detail.html" class="image">
                                    <img class=" lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-165.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-165.jpg') }}"
                                        alt="">
                                </a>
                                <div class="content">
                                    <a class="text-line-clamp-2 body-md-2 fw-semibold text-secondary link"
                                        href="product-detail.html">
                                        Samsung Galaxy S10+, 128GB, Ceramic Black - Unlocked
                                    </a>
                                    <p class="price-wrap fw-medium">
                                        <span class="new-price price-text fw-medium">$80.000</span>
                                    </p>
                                </div>
                            </div>
                            <div class="tf-compare-item">
                                <span class="btns-repeat">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_5628_27)">
                                            <path d="M11.334 1.33301L14.0007 3.99967L11.334 6.66634" stroke="#181818"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            </path>
                                            <path
                                                d="M2 7.99951V6.66618C2 5.95893 2.28095 5.28066 2.78105 4.78056C3.28115 4.28046 3.95942 3.99951 4.66667 3.99951H14"
                                                stroke="#181818" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path d="M4.66667 15.9996L2 13.3329L4.66667 10.6663" stroke="#181818"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            </path>
                                            <path
                                                d="M14 9.33301V10.6663C14 11.3736 13.719 12.0519 13.219 12.552C12.7189 13.0521 12.0406 13.333 11.3333 13.333H2"
                                                stroke="#181818" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </g>
                                        <defs>
                                            <clipPath>
                                                <rect width=" 16" height="16" fill="white"
                                                    transform="translate(0 0.66626)">
                                                </rect>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </span>
                                <span class="icon-close remove"></span>
                                <a href="product-detail.html" class="image">
                                    <img class=" lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-43.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-43.jpg') }}"
                                        alt="">
                                </a>
                                <div class="content">
                                    <a class="text-line-clamp-2 body-md-2 fw-semibold text-secondary link"
                                        href="product-detail.html">
                                        TCL 32-inch 3-Series 720p Roku Smart TV - 32S335, 2021 Model
                                    </a>
                                    <p class="price-wrap fw-medium">
                                        <span class="new-price price-text fw-medium">$80.000</span>
                                    </p>
                                </div>
                            </div>
                            <div class="tf-compare-item">
                                <span class="btns-repeat">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_5628_27)">
                                            <path d="M11.334 1.33301L14.0007 3.99967L11.334 6.66634" stroke="#181818"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            </path>
                                            <path
                                                d="M2 7.99951V6.66618C2 5.95893 2.28095 5.28066 2.78105 4.78056C3.28115 4.28046 3.95942 3.99951 4.66667 3.99951H14"
                                                stroke="#181818" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path d="M4.66667 15.9996L2 13.3329L4.66667 10.6663" stroke="#181818"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            </path>
                                            <path
                                                d="M14 9.33301V10.6663C14 11.3736 13.719 12.0519 13.219 12.552C12.7189 13.0521 12.0406 13.333 11.3333 13.333H2"
                                                stroke="#181818" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </g>
                                        <defs>
                                            <clipPath>
                                                <rect width=" 16" height="16" fill="white"
                                                    transform="translate(0 0.66626)">
                                                </rect>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </span>
                                <span class="icon-close remove"></span>
                                <a href="product-detail.html" class="image">
                                    <img class=" lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-137.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-137.jpg') }}"
                                        alt="">
                                </a>
                                <div class="content">
                                    <a class="text-line-clamp-2 body-md-2 fw-semibold text-secondary link"
                                        href="product-detail.html">
                                        NEW Microsoft Surface Mobile Mouse - Ice Blue
                                    </a>
                                    <p class="price-wrap fw-medium">
                                        <span class="new-price price-text fw-medium">$80.000</span>
                                    </p>
                                </div>
                            </div>
                            <div class="tf-compare-item">
                                <span class="btns-repeat">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_5628_27)">
                                            <path d="M11.334 1.33301L14.0007 3.99967L11.334 6.66634" stroke="#181818"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            </path>
                                            <path
                                                d="M2 7.99951V6.66618C2 5.95893 2.28095 5.28066 2.78105 4.78056C3.28115 4.28046 3.95942 3.99951 4.66667 3.99951H14"
                                                stroke="#181818" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path d="M4.66667 15.9996L2 13.3329L4.66667 10.6663" stroke="#181818"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            </path>
                                            <path
                                                d="M14 9.33301V10.6663C14 11.3736 13.719 12.0519 13.219 12.552C12.7189 13.0521 12.0406 13.333 11.3333 13.333H2"
                                                stroke="#181818" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </g>
                                        <defs>
                                            <clipPath>
                                                <rect width=" 16" height="16" fill="white"
                                                    transform="translate(0 0.66626)">
                                                </rect>
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </span>
                                <span class="icon-close remove"></span>
                                <a href="product-detail.html" class="image">
                                    <img class=" lazyload"
                                        src="{{ asset('theme/nanosoft/assets/images/product/product-86.jpg') }}"
                                        data-src="{{ asset('theme/nanosoft/assets/images/product/product-86.jpg') }}"
                                        alt="">
                                </a>
                                <div class="content">
                                    <a class="text-line-clamp-2 body-md-2 fw-semibold text-secondary link"
                                        href="product-detail.html">
                                        YSSOA FNGAMECHAIR01 Gaming Office High Back Computer
                                    </a>
                                    <p class="price-wrap fw-medium">
                                        <span class="new-price price-text fw-medium">$80.000</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="tf-compare-buttons">
                            <div class="tf-compare-btn">
                                <a href="compare.html" class="tf-btn btn-gray btn-large-3">
                                    <span class="text-white">Compare Products</span>
                                </a>
                                <div class="tf-btn tf-compapre-button-clear-all clear-file-delete link btn-large-3">
                                    <span class="text-white">Clear All Products</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Product Compare -->

    <!-- Shoping Cart -->
    @include('theme.nanosoft.components._cart')
    <!-- /Shoping Cart -->


    <!-- Login -->
    @include('theme.nanosoft.components._login')
    <!-- /Login -->
    <!-- Register -->
    @include('theme.nanosoft.components._signup')
    <!-- /Register -->


    <!-- Javascript -->
    <script src="{{ asset('theme/nanosoft/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('theme/nanosoft/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('theme/nanosoft/assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('theme/nanosoft/assets/js/carousel.js') }}"></script>
    <script src="{{ asset('theme/nanosoft/assets/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('theme/nanosoft/assets/js/lazysize.min.js') }}"></script>
    <script src="{{ asset('theme/nanosoft/assets/js/count-down.js') }}"></script>
    <script src="{{ asset('theme/nanosoft/assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('theme/nanosoft/assets/js/multiple-modal.js') }}"></script>
    <script src="{{ asset('theme/nanosoft/assets/js/infinityslide.js') }}"></script>
    <script src="{{ asset('theme/nanosoft/assets/js/main.js') }}"></script>
</body>

</html>
