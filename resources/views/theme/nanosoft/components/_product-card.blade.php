<div class="swiper-slide">
    <div class="card-product style-img-border wow fadeInLeft" data-wow-delay="0s">
        <div class="card-product-wrapper">
            <a href="{{ $variant->link }}" class="product-img">
                <img class="img-product lazyload" src="{{ $variant->image }}"
                    data-src="{{ $variant->image }}" alt="{{ $variant->name }}">
                <img class="img-hover lazyload" src="{{ $variant->image }}"
                    data-src="{{ $variant->image }}" alt="image-product">
            </a>
            @if ($variant->offer_data['has_offer'])
                <div class="box-sale-wrap pst-default z-5">
                    <p class="small-text">Sale</p>
                    <p class="title-sidebar-2">{{ $variant->offer_data['label'] }}</p>
                </div>
            @endif
            <ul class="list-product-btn">
                <li>
                    <a href="#shoppingCart" data-bs-toggle="offcanvas"
                        class="box-icon add-to-cart btn-icon-action hover-tooltip tooltip-left"
                        data-variant-id="{{ $variant->id }}">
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
                {{-- <li>
                    <a href="#quickView" data-bs-toggle="modal"
                        class="box-icon quickview btn-icon-action hover-tooltip tooltip-left">
                        <span class="icon icon-view"></span>
                        <span class="tooltip">Quick View</span>
                    </a>
                </li> --}}
                {{-- <li class="d-none d-sm-block">
                    <a href="#compare" data-bs-toggle="offcanvas"
                        class="box-icon btn-icon-action hover-tooltip tooltip-left">
                        <span class="icon icon-compare1"></span>
                        <span class="tooltip">Compare</span>
                    </a>
                </li> --}}
            </ul>
        </div>
        <div class="card-product-info">
            <div class="box-title">
                <div class="d-flex flex-column">
                    <p class="caption text-main-2 font-2">{{ $variant->category_name }}</p>
                    <a href="{{ $variant->link }}"
                        class="name-product body-md-2 fw-semibold text-secondary link">
                        {{ $variant->name }}
                    </a>
                </div>
                <p class="price-wrap fw-medium">
                    <span
                        class="new-price price-text fw-medium text-primary mb-0">{{ $variant->currency }}
                        {{ number_format($variant->offer_data['discounted_price'] ?? $variant->price, 2) }}</span>
                    @if ($variant->offer_data['has_offer'])
                        <span class="text-muted text-decoration-line-through ms-2">
                            {{ $variant->currency }}
                            {{ number_format($variant->price, 2) }}
                        </span>
                    @endif
                </p>
            </div>
            <div class="box-infor-detail">
                <div class="product-progress-sale">
                    <div class="progress-sold progress" role="progressbar" aria-valuemin="0"
                        aria-valuemax="100">
                        <div class="progress-bar bg-primary" style="width: 30%"></div>
                    </div>
                    <div class="box-quantity d-flex justify-content-between">
                        {{-- <p class="text-avaiable caption">
                            Sold:
                            <span class="fw-bold">21</span>
                        </p> --}}
                        <p class="text-avaiable caption">
                            Available:
                            <span class="fw-bold">{{ $variant->stock }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
