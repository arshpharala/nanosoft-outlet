@extends('theme.nanosoft.layouts.app')
@section('content')

        <!-- Breakcrumbs -->
        <div class="tf-sp-3 pb-0">
            <div class="container">
                <ul class="breakcrumbs">
                    <li><a href="/index.html" class="body-small link">Home</a></li>
                    <li class="d-flex align-items-center">
                        <i class="icon icon-arrow-right"></i>
                    </li>
                    <li><span class="body-small">Contact</span></li>
                </ul>
            </div>
        </div>
        <!-- /Breakcrumbs -->
        <!-- Contact -->
        <section class="tf-sp-2">
            <div class="container">
                <div class="wg-map">

                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2470.717409086476!2d0.6754462967895584!3d51.73820390000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47d8e15e93feeab1%3A0xf57e050b2cb45505!2sNanosoft%20Corporation%20Ltd!5e0!3m2!1sen!2sae!4v1753995670840!5m2!1sen!2sae"
                        height="585" style="border-radius:8px; width: 100%;" allowfullscreen=""
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                    <div class="bottom">
                        <div class="contact-wrap">
                            <div class="box-title">
                                <h5 class="fw-semibold">Get A Quote</h5>
                                <p class="body-text-3">
                                    Fill up the form and our Team will get back to you within 24 hours.
                                </p>
                            </div>
                            <form class="form-contact def">
                                <fieldset>
                                    <label>Name</label>
                                    <input type="text" required>
                                </fieldset>
                                <fieldset>
                                    <label>Subject</label>
                                    <input type="text" required>
                                </fieldset>
                                <fieldset class="d-flex flex-column">
                                    <label>Your message</label>
                                    <textarea style="height: 170px;" required></textarea>
                                </fieldset>
                                <div class="box-btn-submit">
                                    <button type="submit" class="tf-btn text-white w-100">
                                        Send message
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="contact-info">
                            <h5 class="fw-semibold">Contact Infomation</h5>
                            <ul class="info-list">
                                <li>
                                    <span class="icon"><i class="icon-location"></i></span>
                                    <a href="https://maps.app.goo.gl/2pkM7mJmfVcDLFTw5" class="link"
                                        target="_blank">
                                        {{ setting('address') }}
                                    </a>
                                </li>
                                <li>
                                    <span class="icon"><i class="icon-phone"></i></span>
                                    <a href="tel:{{ setting('contact_phone') }}" class="product-title fw-semibold link"><span>{{ setting('contact_phone') }}</span></a>
                                </li>
                                <li>
                                    <span class="icon"><i class="icon-direction"></i></span>
                                    <a href="mailto:{{ setting('contact_email') }}" class="link"><span>{{ setting('contact_email') }}</span></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Contact -->

@endsection
