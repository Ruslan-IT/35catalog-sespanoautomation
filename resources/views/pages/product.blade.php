@extends('layouts.app')

@section('title', 'Home')

@section('content')

    @include('partials.header')


    <style>
        .product-slider {
            margin-bottom: 110px;
        }

        .product-slider .carousel-indicators li {
            height: 60px;
            width: 80px;
        }

        /* фиксируем высоту слайдера */
        .ps-img img {
            height: 300px !important;
        }

        /* делаем картинки одинаковыми */
        .rev-slidebg img,
        .slider-image img {
            width: 100%;
            height: 100%;
            object-fit: contain; /* или cover */
        }
    </style>



    <!-- Popup Search -->
    <section class="popup-search-sec">
        <div class="popup-search-overlay"></div>
        <div class="overlay-popup">
            <a href="javascript:void(0);" class="search-closer">x</a><!-- Close Popup Btn -->
            <div class="middle-search">
                <div class="popup-search-form"><!-- Search Form Start -->
                    <form method="get" action="#">
                        <input type="search" name="s" id="s" placeholder="Search...">
                        <button type="submit"><i class="twi-search"></i></button>
                    </form><!-- Search Form End -->
                </div>
            </div>
        </div>
    </section>
    <!-- Popup Search -->

    <!-- Banner Start -->
    <section class="page-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <span class="round-shape"></span>
                    <h2 class="banner-title">Shop</h2>
                    <div class="bread-crumb"><a href="/">Home</a> / <a href="/category">Categories</a> / {{ $product->title }}</div>
                </div>
            </div>
        </div>
    </section>
    <!-- Banner End -->

    <!-- Shop Section Start -->
    <section class="single-product-section">
        <div class="container">
            <div class="row">

                {{-- SLIDER --}}
                <div class="col-lg-7 col-md-12">
                    <div id="product-slider" class="carousel slide product-slider" data-ride="carousel">
                        <div class="carousel-inner">

                            {{-- MAIN IMAGE --}}
                            <div class="carousel-item active">
                                <div class="ps-img">
                                    <img src="{{ asset('storage/' . $product->main_image) }}"
                                         alt="{{ $product->title }}"
                                         class="img-fluid">
                                </div>
                            </div>

                            {{-- GALLERY --}}
                            @foreach($product->gallery ?? [] as $image)
                                @if($image !== $product->main_image)
                                    <div class="carousel-item">
                                        <div class="ps-img">
                                            <img src="{{ asset('storage/' . $image) }}"
                                                 alt="{{ $product->title }}"
                                                 class="img-fluid">
                                        </div>
                                    </div>
                                @endif
                            @endforeach

                        </div>

                        {{-- THUMBNAILS --}}
                        <ol class="carousel-indicators clearfix">
                            <li data-target="#product-slider" data-slide-to="0" class="active">
                                <img src="{{ asset('storage/' . $product->main_image) }}" alt="">
                            </li>

                            @foreach($product->gallery ?? [] as $index => $image)
                                @if($image !== $product->main_image)
                                    <li data-target="#product-slider" data-slide-to="{{ $index + 1 }}">
                                        <img src="{{ asset('storage/' . $image) }}" alt="">
                                    </li>
                                @endif
                            @endforeach
                        </ol>
                    </div>
                </div>

                {{-- PRODUCT INFO --}}
                <div class="col-lg-5 col-md-12">
                    <div class="sin-product-details">

                        <h3>{{ $product->title }}</h3>

                        <div class="product-price clearfix">
                            <span class="price"></span>
                        </div>

                        @if($product->description)
                            <div class="pro-excerp">
                                <p>{{ $product->description }}</p>
                            </div>
                        @endif

                        <div class="product-cart-qty">
                            <a href="#" class="add-to-cart-btn open-modal">
                                Buy now
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            {{-- DIVIDER --}}
            <div class="row">
                <div class="col-lg-12">
                    <div class="divider"></div>
                </div>
            </div>

            {{-- DESCRIPTION TABS --}}
            <div class="row">
                <div class="col-lg-8 col-md-12">
                    <div class="product-tabarea">

                        <ul class="nav nav-tabs productTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#descriptions">
                                    Description
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="descriptions">
                                <div class="descriptionContent">

                                    @if($product->desc1)
                                        <p>{{ $product->desc1 }}</p>
                                    @endif

                                    @if($product->desc2)
                                        <p>{{ $product->desc2 }}</p>
                                    @endif

                                    @if($product->desc3)
                                        <p>{{ $product->desc3 }}</p>
                                    @endif

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- Shop Section End -->













    @include('partials.modal')
@include('partials.footer')

@endsection
