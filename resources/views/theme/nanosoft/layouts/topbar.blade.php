        <div class="tf-topbar">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-12">
                        <div class="topbar-left justify-content-xl-start">
                            <p class="body-small text-main-2">
                                <i class="icon-headphone"></i>
                                Call us for free:
                                <a href="tel:{{ setting('contact_phone') }}"
                                    class="text-primary link-secondary fw-semibold">
                                    {{ setting('contact_phone') }}
                                </a>
                            </p>
                            {{-- <p class="body-small text-main-2">
                                Free Shipping on Orders
                                <span class="fw-semibold text-main">$50+</span>
                            </p> --}}
                        </div>
                    </div>
                    <div class="col-xl-6 d-none d-xl-block">
                        <div class="tf-cur justify-content-end bar-lang">
                            {{-- <div class="tf-cur-item tf-currencies gap-0">
                                <i class="icon icon-budget"></i>
                                <div class="tf-curs">
                                    <select class="image-select center style-default type-cur">
                                        <option selected>USD | United States ($)</option>
                                        <option>EUR | France (€)</option>
                                        <option>EUR | Germany (€)</option>
                                        <option>VND | Vietnam (₫)</option>
                                    </select>
                                </div>
                            </div> --}}
                            {{-- <div class="tf-cur-item tf-languages gap-0">
                                <i class="icon icon-global"></i>
                                <div class="tf-lans">
                                    <select class="image-select center style-default type-lan">
                                        <option>English</option>
                                        <option>العربية</option>
                                        <option>简体中文</option>
                                        <option>اردو</option>
                                    </select>
                                </div>
                            </div> --}}
                            <a href="#log" data-bs-toggle="modal" class="tf-cur-item link">
                                <i class="icon-user-3"></i>
                                <span class="body-small">My account:</span>
                                <i class="icon-arrow-down"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
