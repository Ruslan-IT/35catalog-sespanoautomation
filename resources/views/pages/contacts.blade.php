@extends('layouts.app')

@section('title', 'Contact')

@section('content')

    @include('partials.header')

    <style>
        .contact-thumb{
            max-width: 350px;
        }
    </style>


    <section class="page-banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <span class="round-shape"></span>
                    <h2 class="banner-title">Contact</h2>
                    <div class="bread-crumb"><a href="index.html">Home</a> / Contact</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Breadcrumb area Start -->
    <section class="contact-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-md-7">
                    <h3 class="sec-title">Our Store</h3>
                    <div class="info-contact">
                        <h5>Address: <p> {{ $siteSettings->address }}</p></h5>
                        <h5>Phone: <p> {{ $siteSettings->phone }}</p></h5>
                        <h5>Email: <p> {{ $siteSettings->email }}</p></h5>

                    </div>
                </div>
                <div class="col-lg-5 col-md-5">
                    <div class="contact-thumb">
                        <img src="assets/images/contact.png" alt="">
                    </div>
                </div>
            </div>

            <br>
            <br>
            <br>

            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="sec-title">Get In Touch With Us</h2>
                    <p class="sec-desc">
                        Quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia<br> voluptas sit aspernatur aut
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="contact-form text-center">
                        <form
                            action="{{ route('contact.send') }}"
                            method="POST"
                            id="contact-form"
                            class="row"
                        >
                            @csrf

                            {{-- hidden поля как было --}}
                            <input type="hidden" name="page" value="contact">
                            <input type="hidden" name="subject">

                            {{-- NAME --}}
                            <div class="col-lg-4 col-md-4">
                                <input
                                    type="text"
                                    name="name"
                                    class="required"
                                    placeholder="Enter your name"
                                    required
                                >
                            </div>

                            {{-- EMAIL --}}
                            <div class="col-lg-4 col-md-4">
                                <input
                                    type="email"
                                    name="email"
                                    class="required"
                                    placeholder="Your Email"
                                    required
                                >
                            </div>

                            {{-- PHONE --}}
                            <div class="col-lg-4 col-md-4">
                                <input
                                    type="text"
                                    name="phone"
                                    placeholder="Phone"
                                    required
                                >
                            </div>

                            {{-- MESSAGE --}}
                            <div class="col-lg-12 col-md-12">
                    <textarea
                        name="message"
                        class="required"
                        placeholder="Your message here"
                        rows="5"
                        required
                    ></textarea>
                            </div>

                            {{-- SUBMIT --}}
                            <div class="col-lg-12 col-md-12">
                                <button type="submit" class="goru-btn">
                                    Send Message
                                </button>

                                {{-- loader + message (если JS используется) --}}
                                <img
                                    src="{{ asset('assets/images/ajax.gif') }}"
                                    alt=""
                                    class="goru_loader"
                                    style="display:none;"
                                >
                                <div class="goru_con_message"></div>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>


    @include('partials.footer')

@endsection
