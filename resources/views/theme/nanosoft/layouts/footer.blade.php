        <footer class="tf-footer">
            <div class="ft-body-wrap">
                <div class="ft-body-inner">
                    <div class="container">
                        <div class="ft-inner flex-wrap flex-xl-nowrap">
                            <div class="ft-logo">
                                <a href="/index.html" class="logo-site">
                                    <img src="{{ asset('theme/nanosoft/assets/images/logo/logo.svg') }}"
                                        alt="Logo">
                                </a>
                                <div class="method-payment">
                                    <p>We accept:</p>
                                    <ul class="method-list">
                                        <li><img src="{{ asset('theme/nanosoft/assets/images/payment/visa.svg') }}"
                                                alt="Payment"></li>
                                        <li><img src="{{ asset('theme/nanosoft/assets/images/payment/paypal.svg') }}"
                                                alt="Payment"></li>
                                        <li><img src="{{ asset('theme/nanosoft/assets/images/payment/discover.svg') }}"
                                                alt="Payment"></li>
                                        <li><img src="{{ asset('theme/nanosoft/assets/images/payment/master.svg') }}"
                                                alt="Payment"></li>
                                    </ul>
                                </div>
                            </div>
                            <ul class="ft-link-wrap w-100 tf-grid-layout md-col-2 lg-col-4">
                                <li class="footer-col-block">
                                    <h6 class="ft-heading footer-heading-mobile fw-semibold">Get help</h6>
                                    <div class="tf-collapse-content">
                                        <ul class="ft-menu-list">
                                            <li><a href="privacy.html" class="link">Delivery Information</a></li>
                                            <li><a href="faq.html" class="link">Sale Terms & Conditions</a></li>
                                            <li><a href="privacy.html" class="link">Returns & Refunds</a></li>
                                            <li><a href="privacy.html" class="link">Privacy Notice</a></li>
                                            <li><a href="faq.html" class="link">Shopping FAQs</a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="footer-col-block">
                                    <h6 class="ft-heading footer-heading-mobile fw-semibold">Popular categories</h6>
                                    <div class="tf-collapse-content">
                                        <ul class="ft-menu-list">
                                            @foreach (categories() as $category)
                                                <li><a href="#" class="link">
                                                        {{ $category->translation->name }} </a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </li>
                                <li class="footer-col-block">
                                    <h6 class="ft-heading footer-heading-mobile fw-semibold">Customer Care</h6>
                                    <div class="tf-collapse-content">
                                        <ul class="ft-menu-list">
                                            <li><a href="my-account.html" class="link">My Account</a></li>
                                            <li><a href="track-your-order.html" class="link">Track your Order</a>
                                            </li>
                                            <li><a href="contact.html" class="link">Customer Service</a></li>
                                            <li><a href="privacy.html" class="link">Returns/Exchange</a></li>
                                            <li><a href="faq.html" class="link">FAQs</a></li>
                                            <li><a href="contact.html" class="link">Product Support</a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="footer-col-block type-sp-2">
                                    <h6 class="ft-heading footer-heading-mobile fw-semibold">Contact</h6>
                                    <div class="tf-collapse-content">
                                        <ul class="ft-menu-list ft-contact-list">
                                            <li>
                                                <span class="icon">
                                                    <i class="icon-location"></i>
                                                </span>
                                                <a href="#" class="link">
                                                    {{ setting('address') }}
                                                </a>
                                            </li>
                                            <li>
                                                <span class="icon">
                                                    <i class="icon-phone"></i>
                                                </span>
                                                <a href="#" class="product-title">
                                                    <span class="product-title text-primary">
                                                        {{ setting('contact_phone') }}
                                                    </span>
                                                </a>
                                            </li>
                                            <li>
                                                <span class="icon">
                                                    <i class="icon-direction"></i>
                                                </span>
                                                <a href="#" class="">
                                                    <span class="text-primary">
                                                        {{ setting('contact_email') }}
                                                    </span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="ft-body-center bg-gray">
                    <div class="container">
                        <div class="ft-center justify-content-xxl-between">
                            <p class="notice text-white justify-content-xxl-between">
                                <span class="main-title fw-semibold ">
                                    <img src="{{ asset('theme/nanosoft/assets/images/mail.svg') }}" alt="">
                                    10% Off Your First Order
                                </span>
                                <span class="body-text-3">
                                    Be the first to know about offers, new products and discounted products
                                </span>
                            </p>
                            <form class="form-newsletter" method="post" accept-charset="utf-8"
                                data-mailchimp="true">
                                <div class="subscribe-content">
                                    <fieldset class="email">
                                        <input type="email" name="email-form" class="subscribe-email type-fs-2"
                                            placeholder="Enter your email address" tabindex="0"
                                            aria-required="true" required="">
                                    </fieldset>
                                    <div class="button-submit">
                                        <button class="subscribe-button tf-btn btn-large hover-shine" type="submit">
                                            <span class="body-md-2 fw-semibold text-white">
                                                Subscribe
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="ft-body-bottom">
                    <div class="container">
                        <div class="ft-bottom">
                            <ul class="social-list">
                                <li><a href="https://www.facebook.com"><i class="icon-facebook"></i></a></li>
                                <li><a href="https://x.com/"><i class="icon-x"></i></a></li>
                                <li><a href="https://www.instagram.com/"><i class="icon-instagram"></i></a></li>
                                <li><a href="https://www.linkedin.com/"><i class="icon-linkin"></i></a></li>
                                <li><a href="https://web.whatsapp.com/"><i class="icon-whatapp"></i></a></li>
                            </ul>
                            <ul class="ft-menu-list-2 body-text-3">
                                <li><a href="blog-grid.html" class="title-sidebar link fw-bold">New arrivals</a></li>
                                <li><a href="blog-grid.html" class="title-sidebar link fw-bold">Best sale</a></li>
                                <li><a href="blog-grid.html" class="title-sidebar link fw-bold">Value of the day</a>
                                </li>
                                <li><a href="blog-grid.html" class="title-sidebar link fw-bold">Top 100 offers</a>
                                </li>
                                <li><a href="blog-grid.html" class="title-sidebar link fw-bold">Blog</a></li>
                                <li><a href="blog-grid.html" class="title-sidebar link fw-bold"><i
                                            class="icon-fire"></i> 50% OFF</a>
                                </li>
                            </ul>
                            <p class="nocopy caption text-center">
                                <span class="fw-medium">Onsus.</span>© 2025. All right reserved - Designed by
                                ThemesFlat
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
