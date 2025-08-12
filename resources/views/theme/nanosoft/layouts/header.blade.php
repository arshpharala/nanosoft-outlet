        <!-- Header -->
        <header class="tf-header style-3">
            <div class="inner-header">
                <div class="container">
                    <div class="row">
                        <div class="col-md-3 col-7 d-flex align-items-center">
                            <div class="logo-site">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset(setting('site_logo')) }}" alt="Logo">
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6 d-none d-md-block">
                            <div class="header-center justify-content-end">
                                <form class="form-search-product style-3">
                                    <div class="select-category">
                                        <select name="product_cat" id="product_cat" class="dropdown_product_cat">
                                            <option value="" selected="selected">All categories</option>
                                            @foreach (categories() as $category)
                                                <option class="level-0" value="apple-products">
                                                    {{ $category->translation->name }}</option>
                                            @endforeach
                                        </select>
                                        <ul class="select-options">
                                            <li class="link" rel=""><span>All categories</span></li>
                                            @foreach (categories() as $category)
                                                <li class="link" rel="apple-products">
                                                    <span>{{ $category->translation->name }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <span class="br-line type-vertical bg-line"></span>
                                    <fieldset>
                                        <input type="text" placeholder="Search for products">
                                    </fieldset>
                                    <button type="submit" class="btn-submit-form">
                                        <i class="icon-search"></i>
                                    </button>
                                </form>
                                {{-- <p class="body-small text-main-2 d-none d-xl-block">
                                    Popular search: Ps5 digital edition, fashion sale, macbook m1 pro, zenfone 3 max
                                </p> --}}
                            </div>
                        </div>
                        <div class="col-md-3 col-5 d-flex align-items-center justify-content-end">
                            <div class="header-right">
                                <ul class="nav-icon style-3">
                                    {{-- <li class="d-none d-xl-block">
                                        <a href="/assets/pages/wooPages/wishlist.html" class="nav-icon-item">
                                            <span class="icon position-relative">
                                                <i class="icon-hearth"></i>
                                                <span class="count-box">4</span>
                                            </span>
                                            <div class="infor text-start d-none d-xxl-flex">
                                                <span class="body-text-3 text-main-2">wishlist:</span>
                                                <h6 class="number-item fw-semibold text-main-2">4 item</h6>
                                            </div>
                                        </a>
                                    </li> --}}
                                    <li class="d-none d-xl-block">
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas" class="nav-icon-item">
                                            <span class="icon position-relative">
                                                <i class="icon-cart"></i>
                                                <span class="count-box">{{ cart()['count'] }}</span>
                                            </span>
                                            <div class="infor text-start d-none d-xxl-flex">
                                                <span class="body-text-3 text-main-2">Your cart:</span>
                                                <h6 class="number-item text-primary fw-semibold text-main-2">{{ active_currency() }} {{ cart_items_count() }}
                                                </h6>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="nav-icon justify-content-xl-center d-xl-none">
                                    <li class="nav-account">
                                        <a href="#log" data-bs-toggle="modal" class="link nav-icon-item">
                                            <span>
                                                <svg width="22" height="23" viewBox="0 0 22 23" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10.9998 11.5283C5.20222 11.5283 0.485352 16.2452 0.485352 22.0428C0.485352 22.2952 0.69017 22.5 0.942518 22.5C1.19487 22.5 1.39968 22.2952 1.39968 22.0428C1.39968 16.749 5.70606 12.4426 10.9999 12.4426C16.2937 12.4426 20.6001 16.749 20.6001 22.0428C20.6001 22.2952 20.8049 22.5 21.0572 22.5C21.3096 22.5 21.5144 22.2952 21.5144 22.0428C21.5144 16.2443 16.7975 11.5283 10.9998 11.5283Z"
                                                        fill="#333E48" stroke="#333E48" stroke-width="0.3"></path>
                                                    <path
                                                        d="M10.9999 0.5C8.22767 0.5 5.97119 2.75557 5.97119 5.52866C5.97119 8.30174 8.22771 10.5573 10.9999 10.5573C13.772 10.5573 16.0285 8.30174 16.0285 5.52866C16.0285 2.75557 13.772 0.5 10.9999 0.5ZM10.9999 9.64303C8.73146 9.64303 6.88548 7.79705 6.88548 5.52866C6.88548 3.26027 8.73146 1.41429 10.9999 1.41429C13.2682 1.41429 15.1142 3.26027 15.1142 5.52866C15.1142 7.79705 13.2682 9.64303 10.9999 9.64303Z"
                                                        fill="#333E48" stroke="#333E48" stroke-width="0.3"></path>
                                                </svg>

                                            </span>
                                            <p class="body-small">
                                                Sign in
                                            </p>
                                        </a>
                                    </li>
                                    <li class="nav-cart">
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas" class="link nav-icon-item">
                                            <span>
                                                <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M8.55865 19.1096C6.8483 19.1096 5.46191 20.496 5.46191 22.2064C5.46191 23.9165 6.8483 25.3029 8.55865 25.3029C10.2688 25.3029 11.6552 23.9165 11.6552 22.2064C11.6534 20.4969 10.2681 19.1114 8.55865 19.1096ZM8.55865 24.1644C7.47712 24.1644 6.60037 23.2877 6.60037 22.2064C6.60037 21.1248 7.47712 20.2481 8.55865 20.2481C9.63996 20.2481 10.5167 21.1248 10.5167 22.2064C10.5167 23.2877 9.63996 24.1644 8.55865 24.1644Z"
                                                        fill="#333E48"></path>
                                                    <path
                                                        d="M25.436 6.1144H5.33643L4.92663 3.82036C4.67403 2.40819 3.56715 1.30353 2.15453 1.05382L0.668757 0.792113C0.359017 0.736969 0.0635073 0.943536 0.00836329 1.25305C-0.0465584 1.56279 0.159787 1.8583 0.469527 1.91345L1.96086 2.17516C2.90187 2.34193 3.63853 3.07859 3.80529 4.01959L5.82027 15.387C6.05819 16.7472 7.24001 17.7393 8.62083 17.738H20.5746C21.8305 17.7418 22.9396 16.9197 23.3014 15.7172L25.9767 6.84861C26.0263 6.67562 25.995 6.48929 25.8913 6.34209C25.7831 6.19956 25.6147 6.11551 25.436 6.1144ZM22.214 15.3813C21.9992 16.1035 21.3337 16.5975 20.5804 16.5938H8.62661C7.79745 16.596 7.08769 15.9994 6.94739 15.182L5.54144 7.24707H24.6731L22.214 15.3813Z"
                                                        fill="#333E48"></path>
                                                    <path
                                                        d="M20.512 19.1096C18.8017 19.1096 17.4153 20.496 17.4153 22.2064C17.4153 23.9165 18.8017 25.3029 20.512 25.3029C22.2221 25.3029 23.6085 23.9165 23.6085 22.2064C23.6068 20.4969 22.2215 19.1114 20.512 19.1096ZM20.512 24.1644C19.4305 24.1644 18.5537 23.2877 18.5537 22.2064C18.5537 21.1248 19.4305 20.2481 20.512 20.2481C21.5933 20.2481 22.4701 21.1248 22.4701 22.2064C22.4701 23.2877 21.5933 24.1644 20.512 24.1644Z"
                                                        fill="#333E48"></path>
                                                </svg>
                                            </span>
                                            <p class="body-small">
                                                Your cart:
                                            </p>
                                        </a>
                                    </li>
                                    <li class="d-flex align-items-center d-xl-none">
                                        <a href="#mobileMenu" class="mobile-button" data-bs-toggle="offcanvas"
                                            aria-controls="mobileMenu">
                                            <span></span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header-bottom bg-primary d-none d-xl-block">
                <div class="container">
                    <div class="header-bt-left active-container bg-primary relative">
                        <div class="nav-category-wrap style-2 style-white">
                            <div class="nav-title btn-active">
                                <i class="icon-menu-dots fs-20"></i>
                                <p class="title fw-semibold ">
                                    All Categories
                                </p>
                            </div>
                            <nav class="category-menu active-item">
                                <div class="menu-category-menu-container">
                                    <ul id="primary-menu" class="megamenu">
                                        @foreach (categories() as $category)
                                            <li class="menu-item">
                                                <a href="#">
                                                    {{-- <i class="icon-beauti fs-20"></i> --}}
                                                    <span>{{ $category->translation->name }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                            </nav>
                        </div>
                        <nav class="main-nav-menu style-white">
                            <ul class="nav-list">
                                <li class="nav-item active pst-unset">
                                    <a href="{{ route('home') }}" class="item-link body-md-2 fw-semibold">
                                        <span>Home</span>
                                    </a>
                                </li>
                                {{-- <li class="nav-item">
                                    <a href="#" class="item-link body-md-2 fw-semibold">
                                        <span>Shop</span>
                                        <i class="icon icon-arrow-down"></i>
                                    </a>
                                    <div class="sub-menu-container mega-menu text-nowrap">
                                        <div class="wrapper-sub-menu">
                                            <div class="mega-menu-item">
                                                <p class="menu-heading body-small">SHOP LAYOUT</p>
                                                <ul class="menu-list">
                                                    <li>
                                                        <a href="{{ asset('theme/nanosoft/assets/pages/shop-default.html') }}"
                                                            class="body-md-2 link">
                                                            <span>Shop</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ asset('theme/nanosoft/assets/pages/shop-cart.html') }}"
                                                            class="body-md-2 link">
                                                            <span>Shop Cart</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="mega-menu-item">
                                                <p class="menu-heading body-small">WOO PAGE</p>
                                                <ul class="menu-list">
                                                    <li>
                                                        <a href="{{ asset('theme/nanosoft/assets/pages/wooPages/compare.html') }}"
                                                            class="body-md-2 link">
                                                            <span>Compare</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ asset('theme/nanosoft/assets/pages/wooPages/wishlist.html') }}"
                                                            class="body-md-2 link">
                                                            <span>Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ asset('theme/nanosoft/assets/pages/checkout.html') }}"
                                                            class="body-md-2 link">
                                                            <span>Check Out</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ asset('theme/nanosoft/assets/pages/order-details.html') }}"
                                                            class="body-md-2 link">
                                                            <span>Order Detail</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ asset('theme/nanosoft/assets/pages/wooPages/track-your-order.html') }}"
                                                            class="body-md-2 link">
                                                            <span>Track Your Order</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ asset('theme/nanosoft/assets/pages/wooPages/my-account.html') }}"
                                                            class="body-md-2 link">
                                                            <span>My Account</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </li> --}}
                                <li class="nav-item">
                                    <a href="#" class="item-link body-md-2 fw-semibold">
                                        <span>Blog</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('contact-us') }}" class="item-link body-md-2 fw-semibold">
                                        <span>Contact</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('about-us') }}" class="item-link body-md-2 fw-semibold">
                                        <span>About</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#log" data-bs-toggle="modal" class="item-link body-md-2 fw-semibold">
                                        <span>My Account</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </header>
        <!-- /Header -->


        <!-- Mobile Menu -->
        <div class="offcanvas offcanvas-start canvas-mb" id="mobileMenu">
            <span class="icon-close btn-close-mb link" data-bs-dismiss="offcanvas"></span>
            <div class="logo-site">
                <a href="/index.html">
                    <img src="{{ asset('theme/nanosoft/assets/images/logo/logo.svg') }}" alt="">
                </a>
            </div>
            <div class="mb-canvas-content">
                <div class="mb-body">
                    <div class="flat-animate-tab">
                        <div class="flat-title-tab-nav-mobile">
                            <ul class="menu-tab-line" role="tablist">
                                <li class="nav-tab-item" role="presentation">
                                    <a href="#main-menu" class="tab-link link fw-semibold active"
                                        data-bs-toggle="tab">Menu</a>
                                </li>
                                <li class="br-line type-vertical bg-line h23"></li>
                                <li class="nav-tab-item" role="presentation">
                                    <a href="#category" class="tab-link link fw-semibold"
                                        data-bs-toggle="tab">Categories</a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane active show" id="main-menu" role="tabpanel">
                                <div class="mb-content-top">
                                    <form class="form-search">
                                        <fieldset>
                                            <input class="" type="text" placeholder="Search for anything"
                                                name="text" tabindex="2" value="" aria-required="true"
                                                required="">
                                        </fieldset>
                                        <button type="submit" class="button-submit">
                                            <i class="icon-search"></i>
                                        </button>
                                    </form>
                                    <ul class="nav-ul-mb" id="wrapper-menu-navigation">
                                        <li class="nav-mb-item active">
                                            <a href="#dropdown-menu-home" class="collapsed mb-menu-link"
                                                data-bs-toggle="collapse" aria-expanded="true"
                                                aria-controls="dropdown-menu-home">
                                                <span>Home</span>
                                                <span class="btn-open-sub"></span>
                                            </a>
                                            <div id="dropdown-menu-home" class="collapse">
                                                <ul class="sub-nav-menu">
                                                    <li><a href="/index.html" class="sub-nav-link">Home 1</a></li>
                                                    <li><a href="home-2.html" class="sub-nav-link active">Home 2</a>
                                                    </li>
                                                    <li><a href="home-3.html" class="sub-nav-link">Home 3</a></li>
                                                    <li><a href="home-4.html" class="sub-nav-link">Home 4</a></li>
                                                    <li><a href="home-5.html" class="sub-nav-link">Home 5</a></li>
                                                    <li><a href="home-6.html" class="sub-nav-link">Home 6</a></li>
                                                    <li><a href="home-7.html" class="sub-nav-link">Home 7</a></li>
                                                    <li><a href="home-8.html" class="sub-nav-link">Home 8</a></li>
                                                    <li><a href="home-9.html" class="sub-nav-link">Home 9</a></li>
                                                    <li><a href="home-10.html" class="sub-nav-link">Home 10</a></li>
                                                    <li><a href="home-11.html" class="sub-nav-link">Home 11</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        {{-- <li class="nav-mb-item">
                                            <a href="#dropdown-menu-shop" class="collapsed mb-menu-link"
                                                data-bs-toggle="collapse" aria-expanded="true"
                                                aria-controls="dropdown-menu-shop">
                                                <span>Shop</span>
                                                <span class="btn-open-sub"></span>
                                            </a>
                                            <div id="dropdown-menu-shop" class="collapse">
                                                <ul class="sub-nav-menu">
                                                    <li>
                                                        <a href="#shop_layout" class="sub-nav-link collapsed"
                                                            data-bs-toggle="collapse" aria-expanded="true"
                                                            aria-controls="shop_layout">
                                                            Shop Layout
                                                            <span class="btn-open-sub"></span>
                                                        </a>
                                                        <div id="shop_layout" class="collapse">
                                                            <ul class="sub-nav-menu sub-menu-level-2">
                                                                <li>
                                                                    <a href="/assets/pages/shop-default.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Shop</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="shop-right-sidebar.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Shop Right Sidebar</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="shop-fullwidth.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Shop Full Width</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="shop-cart.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Shop Cart</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                    <li>

                                                        <a href="#woo_page" class="sub-nav-link collapsed"
                                                            data-bs-toggle="collapse" aria-expanded="true"
                                                            aria-controls="woo_page">
                                                            Woo Page
                                                            <span class="btn-open-sub"></span>
                                                        </a>
                                                        <div class="collapse" id="woo_page">
                                                            <ul class="sub-nav-menu sub-menu-level-2">
                                                                <li>
                                                                    <a href="compare.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Compare</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="/assets/pages/wooPages/wishlist.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Wishlist</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="checkout.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Check Out</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="order-details.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Order Detail</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="track-your-order.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Track Your Order</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="my-account.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>My Account</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li> --}}
                                        <li class="nav-mb-item">
                                            <a href="#dropdown-menu-product" class="collapsed mb-menu-link"
                                                data-bs-toggle="collapse" aria-expanded="true"
                                                aria-controls="dropdown-menu-product">
                                                <span>Product</span>
                                                <span class="btn-open-sub"></span>
                                            </a>
                                            <div id="dropdown-menu-product" class="collapse">
                                                <ul class="sub-nav-menu">
                                                    <li>
                                                        <a href="#product_layout" class="sub-nav-link collapsed"
                                                            data-bs-toggle="collapse" aria-expanded="true"
                                                            aria-controls="product_layout">
                                                            Product Layout
                                                            <span class="btn-open-sub"></span>
                                                        </a>
                                                        <div class="collapse" id="product_layout">
                                                            <ul class="sub-nav-menu sub-menu-level-2">
                                                                <li>
                                                                    <a href="product-detail.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Product Detail</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="product-thumbs-right.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Product Right Thumbnail</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="product-thumbs-left.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Product Left Thumbnail</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <a href="#product_detail" class="sub-nav-link collapsed"
                                                            data-bs-toggle="collapse" aria-expanded="true"
                                                            aria-controls="product_detail">
                                                            Product Detail
                                                            <span class="btn-open-sub"></span>
                                                        </a>
                                                        <div class="collapse" id="product_detail">
                                                            <ul class="sub-nav-menu sub-menu-level-2">
                                                                <li>
                                                                    <a href="product-detail-2.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Product Detail Style 2</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="product-detail-3.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Product Detail Style 3</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="product-detail-4.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Product Detail Style 4</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="product-inner-zoom.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Product Inner Zoom</span>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="product-inner-circle-zoom.html"
                                                                        class="sub-nav-link body-md-2">
                                                                        <span>Product Inner Circle Zoom</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-mb-item">
                                            <a href="#dropdown-menu-blog" class="collapsed mb-menu-link"
                                                data-bs-toggle="collapse" aria-expanded="true"
                                                aria-controls="dropdown-menu-blog">
                                                <span>Blog</span>
                                                <span class="btn-open-sub"></span>
                                            </a>
                                            <div id="dropdown-menu-blog" class="collapse">
                                                <ul class="sub-nav-menu">
                                                    <li>
                                                        <a href="blog-list.html" class="sub-nav-link">
                                                            Blog List
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="blog-grid.html" class="sub-nav-link">
                                                            Blog Grid
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="blog-detail.html" class="sub-nav-link">
                                                            Blog Details
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-mb-item">
                                            <a href="#dropdown-menu-page" class="collapsed mb-menu-link"
                                                data-bs-toggle="collapse" aria-expanded="true"
                                                aria-controls="dropdown-menu-page">
                                                <span>Pages</span>
                                                <span class="btn-open-sub"></span>
                                            </a>
                                            <div id="dropdown-menu-page" class="collapse">
                                                <ul class="sub-nav-menu">
                                                    <li>
                                                        <a href="contact.html" class="sub-nav-link body-md-2">
                                                            <span>Contact</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="about.html" class="sub-nav-link body-md-2">
                                                            <span>About</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="privacy.html" class="sub-nav-link body-md-2">
                                                            <span>Privacy</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="faq.html" class="sub-nav-link body-md-2">
                                                            <span>FAQs</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="404.html" class="sub-nav-link body-md-2">
                                                            <span>404</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>

                                    </ul>
                                </div>
                                <div class="mb-other-content">
                                    <ul class="mb-info">
                                        <li>
                                            <p>
                                                Address:
                                                <a target="_blank"
                                                    href="https://www.google.com/maps?q=8500LoremStreetChicago,IL55030Dolorsitamet">
                                                    <span class="fw-medium">
                                                        8500 Lorem Street Chicago, IL 55030 Dolor
                                                    </span>
                                                </a>
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                Phone:
                                                <a href="tel:+88001234567">
                                                    <span class="fw-medium">+8(800) 123 4567</span>
                                                </a>
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                Email:
                                                <a href="mailto:onsus@support.com">
                                                    <span class="fw-medium">onsus@support.com</span>
                                                </a>
                                            </p>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="tab-pane" id="category" role="tabpanel">
                                <div class="mb-content-top">
                                    <ul class="nav-ul-mb">
                                        <li class="nav-mb-item">
                                            <a href="#drd-categories-appearl" class="collapsed mb-menu-link"
                                                data-bs-toggle="collapse" aria-expanded="true"
                                                aria-controls="drd-categories-appearl">
                                                <span>Apparel</span>
                                                <span class="btn-open-sub"></span>
                                            </a>
                                            <div id="drd-categories-appearl" class="collapse">
                                                <ul class="sub-nav-menu">
                                                    <li><a href="#" class="sub-nav-link">New arrival</a></li>
                                                    <li><a href="#" class="sub-nav-link">Steall the deals</a>
                                                    </li>
                                                    <li><a href="#" class="sub-nav-link">Best Sellers</a></li>
                                                    <li><a href="#" class="sub-nav-link">Men</a></li>
                                                    <li><a href="#" class="sub-nav-link">Woman</a></li>
                                                    <li><a href="#" class="sub-nav-link">Season collection</a>
                                                    </li>
                                                    <li><a href="#" class="sub-nav-link">This Week's
                                                            Highlights</a></li>
                                                    <li><a href="#" class="sub-nav-link">Home wear</a></li>
                                                    <li><a href="#" class="sub-nav-link">Underwear</a></li>
                                                    <li><a href="#" class="sub-nav-link">Travel clothes</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-mb-item">
                                            <a href="#" class="mb-menu-link"><span>Automotive Parts</span></a>
                                        </li>
                                        <li class="nav-mb-item">
                                            <a href="#" class="mb-menu-link"><span>Beauty & Personal
                                                    Care</span></a>
                                        </li>
                                        <li class="nav-mb-item">
                                            <a href="#" class="mb-menu-link"><span>Consumer
                                                    Electronics</span></a>
                                        </li>
                                        <li class="nav-mb-item">
                                            <a href="#" class="mb-menu-link"><span>Furniture</span></a>
                                        </li>
                                        <li class="nav-mb-item">
                                            <a href="#" class="mb-menu-link"><span>Home Products</span></a>
                                        </li>
                                        <li class="nav-mb-item">
                                            <a href="#" class="mb-menu-link"><span>Machinery</span></a>
                                        </li>
                                        <li class="nav-mb-item">
                                            <a href="#" class="mb-menu-link"><span>Timepieces, Jewelry &
                                                    Eyewear</span></a>
                                        </li>
                                        <li class="nav-mb-item">
                                            <a href="#" class="mb-menu-link"><span>Tool & Hardware</span></a>
                                        </li>
                                        <li class="nav-mb-item">
                                            <a href="#" class="mb-menu-link"><span>Bestseller</span></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-bottom">
                    <div class="bottom-bar-language bar-lang">
                        <div class="tf-curs">
                            <select class="image-select center style-default type-cur">
                                <option selected>USD | United States</option>
                                <option>EUR | France</option>
                                <option>EUR | Germany</option>
                                <option>VND | Vietnam</option>
                            </select>
                        </div>
                        <div class="tf-lans">
                            <select class="image-select center style-default type-lan">
                                <option>English</option>
                                <option>العربية</option>
                                <option>简体中文</option>
                                <option>اردو</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Mobile Menu -->
