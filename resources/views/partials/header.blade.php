<!-- Header Start -->
<header class="header-01 inner-header fix-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-2 col-md-2">
                <div class="logo">
                    <a href="/">
                        <img style="width: 150px;" src="/assets/images/logo.png" alt="Goru"/>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <nav class="mainmenu mobile-menu">
                    <div class="mobile-btn">
                        <a href="javascript: void(0);"><span>Menu</span><i class="twi-bars"></i></a>
                    </div>
                    <ul>
                        <li class="active menu-item-has-children">
                            <a href="/">Home</a>

                        </li>
                        <li class="menu-item-has-children">
                            <a href="/category">Categories</a>

                            <ul class="sub-menu">
                                @foreach($categories as $category)
                                    <li class="{{ $category->children->count() ? 'menu-item-has-children' : '' }}">

                                        {{-- Родительская категория --}}
                                        <a href="{{ route('category.show', $category->slug) }}">
                                            {{ $category->name }}
                                        </a>

                                        {{-- Подкатегории --}}
                                        @if($category->children->count())
                                            <ul class="sub-menu">
                                                @foreach($category->children as $child)
                                                    <li>
                                                        <a href="{{ route('category.show', $child->slug) }}">
                                                            {{ $child->name }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif

                                    </li>
                                @endforeach
                            </ul>
                        </li>

                        <li class="menu-item-has-children">
                            <a href="javascript:void(0);">Pages</a>
                            <ul class="sub-menu">
                                <li><a href="/category">Categories</a></li>
                                <li><a href="/contacts">Contact</a></li>

                            </ul>
                        </li>

                        <li><a href="/contacts">Contact</a></li>
                    </ul>
                </nav>
            </div>
            <div class="col-lg-4 col-md-4">
                <div class="header-cogs">

                    <a class="select-country" href="javascript:void(0);"><img src="/assets/images/flag.png" alt=""/>Eng</a>

                </div>
            </div>
        </div>
    </div>
</header>
<!-- Header End -->
