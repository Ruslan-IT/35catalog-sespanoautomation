@extends('layouts.app')

@section('title', 'Home')

@section('content')

    @include('partials.header')

    <style>
        .tp-loader {
            display: none !important;
        }
        .single-cate {
            display: block;
            text-align: center;
        }

        .cate-img {
            width: 100%;
            height: 220px;           /* одинаковая высота */
            display: flex;
            align-items: center;     /* центр по вертикали */
            justify-content: center; /* центр по горизонтали */

        }

        .cate-img img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;     /* ❗ НЕ обрезает */
            height: 200px;
        }

        .cate-title {
            margin-top: 15px;
            font-size: 18px;
            font-weight: 600;
        }


        .trend-thumb img {
            width: 100%;
            height: 350px;
            object-fit: contain; /* НЕ обрезает */
        }

        .single-slide {
            padding: 15px;
        }

        .tr-pro-detail h3 a {
            color: #000;
            text-decoration: none;
        }

        .tr-atc {
            display: inline-block;
            margin-top: 15px;
        }


        .single-popular-product .sp-thumb {
            width: 100%;
            height: 260px;
            overflow: hidden;
            position: relative;
        }

        .single-popular-product .sp-thumb img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }


        .single-news {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .news-thumb {
            width: 100%;
            height: 220px;
            overflow: hidden;
        }

        .news-thumb img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #f5f5f5;
        }

        .news-details {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
    </style>



    <!-- Slider Start -->
    <section class="slider-01">

        <!-- Scroll Btn -->
        <div class="scroll-down"><a href="/">scroll to explore</a><img src="assets/images/home/scroll.png" alt=""></div>
        <!-- Scroll Btn -->

        <!-- Counting Item -->
        <div class="slider-counter">
            <span class="current-item">02</span>
            <span class="bar"></span>
            <span class="total-item">04</span>
        </div>
        <!-- Counting Item -->

        <div class="rev_slider_wrapper">
            <div id="rev_slider_1" class="rev_slider fullwidthabanner" style="display:none;" data-version="5.4.1">
                <ul>
                    <li class="rev-slidebg">
                        <div class="tp-caption tp-resizeme textRes title-1"
                             data-x="['left','left','center','center']"
                             data-hoffset="['0']"

                             data-y="['middle']"
                             data-voffset="['-132','-110','-60','-70']"

                             data-fontsize="['60','45','40','36']"
                             data-fontweight="700"
                             data-lineheight="['72','50','52','46']"
                             data-width="['570','500','500','100%']"
                             data-height="['auto']"
                             data-whitesapce="['normal']"
                             data-color="['#000000']"

                             data-type="text"
                             data-responsive_offset="on"

                             data-frames='[{"delay":1500,"speed":2000,"frame":"0","from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","to":"o:1;","ease":"Power4.easeInOut"},
                                 {"delay":"wait","speed":300,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]'


                             data-textAlign="['left','left','center','center']"
                             data-paddingtop="[0,0,0,0]"
                             data-paddingright="[0,0,0,20]"
                             data-paddingbottom="[0,0,0,0]"
                             data-paddingleft="[0,0,0,20]"

                             style="z-index: 5;  white-space: normal; text-transform: none;">C-Pro-S Series</div>
                        <div class="tp-caption tp-resizeme textRes"
                             data-x="['left','left','center','center']"
                             data-hoffset="['0']"

                             data-y="['middle']"
                             data-voffset="['17','17','50','40']"

                             data-fontsize="['24','20','18','18']"
                             data-fontweight="400"
                             data-lineheight="['36','32','30','28']"
                             data-width="['570','500','500','100%']"
                             data-height="['auto']"
                             data-whitesapce="['normal']"
                             data-color="['#666666']"

                             data-type="text"
                             data-responsive_offset="off"

                             data-frames='[{"delay":2000,"speed":2000,"frame":"0","from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","to":"o:1;","ease":"Power4.easeInOut"},
                                 {"delay":"wait","speed":300,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]'

                             data-textAlign="['left','left','center','center']"
                             data-paddingtop="[0,0,0,0]"
                             data-paddingright="[0,0,0,20]"
                             data-paddingbottom="[0,0,0,0]"
                             data-paddingleft="[0,0,0,20]"

                             style="z-index: 5; white-space: normal; text-transform: none;">LOW VOLTAGE PANELS
                        </div>
                        <div class="tp-caption tp-resizeme textRes"
                             data-x="['left','left','center','center']"
                             data-hoffset="['0']"

                             data-y="['middle']"
                             data-voffset="['145','145','150','145']"

                             data-fontsize="14"
                             data-fontweight="700"
                             data-lineheight=".8"
                             data-width="['auto']"
                             data-height="['auto']"
                             data-whitesapce="['normal']"
                             data-color="['#FFF']"

                             data-type="text"
                             data-responsive_offset="off"

                             data-frames='[{"delay":2500,"speed":2000,"frame":"0","from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","to":"o:1;","ease":"Power4.easeInOut"},
                                 {"delay":"wait","speed":300,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]'

                             data-textAlign="center"
                             data-paddingtop="[0,0,0,0]"
                             data-paddingright="[0,0,0,20]"
                             data-paddingbottom="[0,0,0,0]"
                             data-paddingleft="[0,0,0,20]"

                             style="z-index: 5;">
                            <a href="#" class="goru-btn open-modal">
                                Talk to an Expert
                            </a>
                        </div>
                        <div class="tp-caption tp-resizeme slider-image"
                             data-x="['right','right','center','center']"
                             data-hoffset="['-50','50','0','0']"

                             data-y="['middle']"
                             data-voffset="['0']"
                             data-width="['auto','350','auto','auto']"
                             data-height="['auto']"


                             data-type="image"
                             data-responsive_offset="off"

                             data-frames='[{"delay":3500,"speed":2500,"frame":"0","from":"z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","to":"o:1;","ease":"Power4.easeOut"},{"delay":"wait","speed":300,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]'


                             data-textAlign="center"
                             data-paddingtop="[0,0,0,0]"
                             data-paddingright="[0,0,0,25]"
                             data-paddingbottom="[0,0,0,0]"
                             data-paddingleft="[0,0,0,25]"

                             style="z-index: 5; max-width:600px; " ><img  src="assets/images/home/layer11.png" alt="">
                        </div>
                    </li>
                    <li class="rev-slidebg">
                        <div class="tp-caption tp-resizeme textRes title-1"
                             data-x="['left','left','center','center']"
                             data-hoffset="['0']"

                             data-y="['middle']"
                             data-voffset="['-132','-110','-60','-70']"

                             data-fontsize="['60','45','40','36']"
                             data-fontweight="700"
                             data-lineheight="['72','50','52','46']"
                             data-width="['570','500','500','100%']"
                             data-height="['auto']"
                             data-whitesapce="['normal']"
                             data-color="['#000000']"

                             data-type="text"
                             data-responsive_offset="on"

                             data-frames='[{"delay":1500,"speed":2000,"frame":"0","from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","to":"o:1;","ease":"Power4.easeInOut"},
                                 {"delay":"wait","speed":300,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]'


                             data-textAlign="['left','left','center','center']"
                             data-paddingtop="[0,0,0,0]"
                             data-paddingright="[0,0,0,20]"
                             data-paddingbottom="[0,0,0,0]"
                             data-paddingleft="[0,0,0,20]"

                             style="z-index: 5;  white-space: normal; text-transform: none;">Air Insulated</div>
                        <div class="tp-caption tp-resizeme textRes"
                             data-x="['left','left','center','center']"
                             data-hoffset="['0']"

                             data-y="['middle']"
                             data-voffset="['17','17','50','40']"

                             data-fontsize="['24','20','18','18']"
                             data-fontweight="400"
                             data-lineheight="['36','32','30','28']"
                             data-width="['570','500','500','100%']"
                             data-height="['auto']"
                             data-whitesapce="['normal']"
                             data-color="['#666666']"

                             data-type="text"
                             data-responsive_offset="off"

                             data-frames='[{"delay":2000,"speed":2000,"frame":"0","from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","to":"o:1;","ease":"Power4.easeInOut"},
                                 {"delay":"wait","speed":300,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]'

                             data-textAlign="['left','left','center','center']"
                             data-paddingtop="[0,0,0,0]"
                             data-paddingright="[0,0,0,20]"
                             data-paddingbottom="[0,0,0,0]"
                             data-paddingleft="[0,0,0,20]"

                             style="z-index: 5; white-space: normal; text-transform: none;">MEDIUM VOLTAGE
                        </div>
                        <div class="tp-caption tp-resizeme textRes"
                             data-x="['left','left','center','center']"
                             data-hoffset="['0']"

                             data-y="['middle']"
                             data-voffset="['145','145','150','145']"

                             data-fontsize="14"
                             data-fontweight="700"
                             data-lineheight=".8"
                             data-width="['auto']"
                             data-height="['auto']"
                             data-whitesapce="['normal']"
                             data-color="['#FFF']"

                             data-type="text"
                             data-responsive_offset="off"

                             data-frames='[{"delay":2500,"speed":2000,"frame":"0","from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","to":"o:1;","ease":"Power4.easeInOut"},
                                 {"delay":"wait","speed":300,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]'

                             data-textAlign="center"
                             data-paddingtop="[0,0,0,0]"
                             data-paddingright="[0,0,0,20]"
                             data-paddingbottom="[0,0,0,0]"
                             data-paddingleft="[0,0,0,20]"

                             style="z-index: 5;"><a href="#" class="goru-btn open-modal">Talk to an Expert </a>
                        </div>
                        <div class="tp-caption tp-resizeme slider-image"
                             data-x="['right','right','center','center']"
                             data-hoffset="['-50','50','0','0']"

                             data-y="['middle']"
                             data-voffset="['0']"
                             data-width="['auto','350','auto','auto']"
                             data-height="['auto']"


                             data-type="image"
                             data-responsive_offset="off"

                             data-frames='[{"delay":3500,"speed":2500,"frame":"0","from":"z:0;rX:0;rY:0;rZ:0;sX:0.8;sY:0.8;skX:0;skY:0;opacity:0;","to":"o:1;","ease":"Power4.easeOut"},{"delay":"wait","speed":300,"frame":"999","to":"auto:auto;","ease":"Power3.easeInOut"}]'


                             data-textAlign="center"
                             data-paddingtop="[0,0,0,0]"
                             data-paddingright="[0,0,0,25]"
                             data-paddingbottom="[0,0,0,0]"
                             data-paddingleft="[0,0,0,25]"

                             style="z-index: 5;"><img src="assets/images/home/layer2.png" alt="">
                        </div>
                    </li>

                </ul>
            </div>
        </div>
    </section>
    <!-- Slider End -->

    <!-- Categories Section Start -->
    <section class="categorie-section">

        <!-- Section Heading -->
        <div class="sec-heading rotate-rl">Product <span> Categories</span></div>
        <!-- Section Heading -->

        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="sec-title">Product Categories</h2>
                    <p class="sec-desc">
                        Sed ut perspiciatis unde omnis iste natus<br> er sit voluptatem accusantium dolore.
                    </p>
                </div>
            </div>
            <div class="row">
                @foreach($categories as $category)
                    <div class="col-lg-4 col-md-4 mb-30">
                        <a href="{{ route('category.show', $category->slug) }}" class="single-cate">
                            <div class="cate-img">
                                <img
                                    src="{{ asset('storage/'.$category->main_image) }}"
                                    alt="{{ $category->name }}"
                                >
                            </div>
                            <h3 class="cate-title">{{ $category->name }}</h3>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- shpage -->
        <div class="cate-shage"><img src="assets/images/home/shape1.png" alt=""></div>
    </section>
    <!-- Categories Section End -->

    <!-- Service Section Start -->
    <section class="service-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-service">
                        <img src="assets/images/home/truck.png" alt="">

                        <h4>
                            100% Free Shipping
                        </h4>

                        <p>
                            We ship all our products for free as long as you buying within the USA.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-service">
                        <img src="assets/images/home/headphone.png" alt="">
                        <h4>24/7 Support</h4>
                        <p>Our support team is extremely active, you will get response within 2 minutes.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-service">
                        <img src="assets/images/home/undo.png" alt="">
                        <h4>30 Day Return</h4>
                        <p>Our 30 day return program is open from customers, just fill up a simple form.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="trending-section" style="background-image: url(assets/images/home/shape2.png);">

        <!-- Section Heading -->
        <div class="sec-heading rotate-tb">Trending <span> Products</span></div>
        <!-- Section Heading -->

        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="sec-title">Trending Products</h2>
                    <p class="sec-desc">
                        Sed ut perspiciatis unde omnis iste natus er<br> sit voluptatem accusantium dolore.
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="trending-slider owl-carousel">

                        @foreach($products->take(24) as $product)
                            <div class="single-slide">
                                <div class="row align-items-center">

                                    {{-- IMAGE --}}
                                    <div class="col-lg-6 col-md-6">
                                        <div class="single-trending-product">
                                            <div class="trend-thumb">
                                                <a href="{{ route('product.show', $product->slug) }}">
                                                    <img
                                                        src="{{ asset('storage/' . $product->main_image) }}"
                                                        alt="{{ $product->title }}"
                                                    >
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- CONTENT --}}
                                    <div class="col-lg-6 col-md-6">
                                        <div class="tr-pro-detail">
                                            <h3>
                                                <a href="{{ route('product.show', $product->slug) }}">
                                                    {{ $product->title }}
                                                </a>
                                            </h3>

                                            @if($product->description)
                                                <p>
                                                    {{ \Illuminate\Support\Str::limit(strip_tags($product->description), 120) }}
                                                </p>
                                            @endif

                                            <a class="tr-atc open-modal" href="#">
                                                Request / Buy
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- Popular Section Start -->
    <section class="popular-section">

        <!-- Shape Round -->
        <div class="shape-round">
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
        </div>
        <!-- Shape Round -->

        <!-- Section Heading -->
        <div class="sec-heading rotate-rl">Most <span>Popular</span></div>
        <!-- Section Heading -->

        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    {{-- Section title --}}
                    <h2 class="sec-title">Most Popular</h2>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="all" role="tabpanel">

                            {{-- Slider --}}
                            <div class="popular-tab-slider owl-carousel">

                                @foreach($products->take(24)->chunk(2) as $chunk)
                                    <div class="pp-single-slider">

                                        @foreach($chunk as $product)
                                            <div class="single-popular-product">

                                                {{-- Image --}}
                                                <div class="sp-thumb">
                                                    <a href="{{ route('product.show', $product->slug) }}">
                                                        <img
                                                            src="{{ asset('storage/' . $product->main_image) }}"
                                                            alt="{{ $product->title }}"
                                                        >
                                                    </a>

                                                    {{-- Badge example --}}
                                                    @if($product->is_new ?? false)
                                                        <div class="pro-badge">
                                                            <p class="hot">New</p>
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- Details --}}
                                                <div class="sp-details">
                                                    <h4>
                                                        <a href="{{ route('product.show', $product->slug) }}">
                                                            {{ $product->title }}
                                                        </a>
                                                    </h4>

                                                    {{-- Actions --}}
                                                    <div class="sp-details-hover">
                                                        <a class="sp-cart" href="{{ route('product.show', $product->slug) }}">
                                                            <i class="twi-cart-plus"></i>
                                                            <span>View product</span>
                                                        </a>
                                                    </div>
                                                </div>

                                            </div>
                                        @endforeach

                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>



    </section>
    <!-- Popular Section End -->

    <!-- Coupon Discount Start -->
    <section class="coupone-discount-sec" id="coupone">

        <!-- Section Heading -->
        <div class="sec-heading rotate-tb">Coupon <span>Deals</span></div>
        <!-- Section Heading -->

        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-5">
                    <div class="dis-product-detail">
                        <h4>Weekly Deal</h4>
                        <div class="product-price clearfix">
                                <span class="price">

                                </span>
                        </div>

                        <a class="goru-btn open-modal" href="/">Shop Now</a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-7">
                    <div class="dis-pro-thumb">
                        <img src="assets/images/home/11.png" alt="">
                    </div>
                </div>
            </div>
        </div>

        <!-- shape -->
        <div class="couple-shape"><img src="assets/images/home/shape3.png" alt=""></div>
    </section>
    <!-- Coupon Discount End -->

    <!-- News Section Start -->
    <section class="news-section">

        <!-- Shape Round -->
        <div class="shape-round">
            <span></span>
            <span></span>
            <span></span>
            <span></span>
        </div>
        <!-- Shape Round -->

        <!-- Section Heading -->
        <div class="sec-heading rotate-tb">Latest <span>News</span></div>
        <!-- Section Heading -->

        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="sec-title">Latest News</h2>
                    <p class="sec-desc">
                        Sed ut perspiciatis unde omnis iste<br> natus er sit voluptatem accusantium dolore.
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="row">

                    @foreach($products->take(3) as $product)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="single-news h-100 d-flex flex-column">

                                {{-- Image --}}
                                <div class="news-thumb">
                                    <a href="{{ route('product.show', $product->slug) }}">
                                        <img
                                            src="{{ asset('storage/' . $product->main_image) }}"
                                            alt="{{ $product->title }}"
                                            class="img-fluid"
                                        >
                                    </a>
                                </div>

                                {{-- Content --}}
                                <div class="news-details d-flex flex-column flex-grow-1">
                    <span class="post-meta">
                        <a href="{{ route('category.show', $product->category->slug ?? '#') }}">
                            {{ $product->category->name ?? 'Product' }}
                        </a>
                    </span>

                                    <h4 class="mt-2">
                                        <a href="{{ route('product.show', $product->slug) }}">
                                            {{ $product->title }}
                                        </a>
                                    </h4>

                                    {{-- Short description --}}
                                    @if(!empty($product->description))
                                        <p class="text-muted mt-2">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($product->description), 90) }}
                                        </p>
                                    @endif

                                    <a class="read-more mt-auto"
                                       href="{{ route('product.show', $product->slug) }}">
                                        View Product
                                    </a>
                                </div>

                            </div>
                        </div>
                    @endforeach

                </div>

            </div>
            <div class="row m-top-45">
                <div class="col-lg-12 text-center">
                    <a href="#" class="goru-btn open-modal">view more</a>
                </div>
            </div>
        </div>
    </section>
    <!-- News Section End -->

    <!-- Client Section Start -->
    <section class="client-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="client-logo owl-carousel">
                        <a href="#"><img src="assets/images/home/client-logo/1.png" alt=""></a>
                        <a href="#"><img src="assets/images/home/client-logo/2.png" alt=""></a>
                        <a href="#"><img src="assets/images/home/client-logo/3.png" alt=""></a>
                        <a href="#"><img src="assets/images/home/client-logo/4.png" alt=""></a>
                        <a href="#"><img src="assets/images/home/client-logo/5.png" alt=""></a>
                        <a href="#"><img src="assets/images/home/client-logo/1.png" alt=""></a>
                        <a href="#"><img src="assets/images/home/client-logo/2.png" alt=""></a>
                        <a href="#"><img src="assets/images/home/client-logo/3.png" alt=""></a>
                        <a href="#"><img src="assets/images/home/client-logo/4.png" alt=""></a>
                        <a href="#"><img src="assets/images/home/client-logo/5.png" alt=""></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Client Section End -->

    <!-- Mailchimp Section Start -->
  {{--  <section class="mailchimp-section">

        <!-- Section Heading -->
        <div class="sec-heading rotate-rl">Newsletter <span>Sign-Up</span></div>
        <!-- Section Heading -->

        <div class="container">
            <div class="row">
                <div class="col-lg-8 text-center mx-auto">
                    <h3 class="sec-title">Get Discount 30% Off</h3>
                    <form class="mailchimp-form" action="#" method="post">




                        <input type="email" name="email" placeholder="your email">
                        <button type="submit">Subscribe</button>
                    </form>

                </div>
            </div>
        </div>

        <!-- shape -->
        <div class="mailchimp-shape"><img src="assets/images/home/shape4.png" alt=""></div>
    </section>--}}
    <!-- Mailchimp Section End -->




    @include('partials.footer')

    @include('partials.modal')

@endsection
