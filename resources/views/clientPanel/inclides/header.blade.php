<header id="header-sticky" class="header-1">
    <div class="container-fluid">
        <div class="mega-menu-wrapper">
            <div class="header-main">
                <div class="logo">
                    <a href="{{ route('index') }}" class="header-logo">
                        <img src="assets/images/logo_complet.jpg" class="rounded img-fluid"
                            style="width: 80px; height: auto;" alt="logo-img">
                    </a>
                    <a href="{{ route('index') }}" class="header-logo-2 d-none">
                        <img src="assets/images/logo_complet.jpg" class="rounded img-fluid"
                            style="width: 80px; height: auto;" alt="logo-img">
                    </a>
                </div>
                <div class="mean__menu-wrapper">
                    <div class="main-menu">
                        <nav id="mobile-menu" style="display: block;">
                            <ul>
                                <li>
                                    <a href="{{ route('index') }}">Accueil</a>
                                </li>
                                <li>
                                    <a href="{{ route('shop') }}">Catalogue</a>
                                </li>
                                <li>
                                    <a href="{{ route('contact') }}">Contact</a>
                                </li>
                                <li>
                                    <a href="{{ route('about') }}">À propos</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="header-right d-flex justify-content-end align-items-center">
                    <div class="search-widget">
                        <form action="#">
                            <input type="text" placeholder="Rechercher des produits...">
                            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </form>
                    </div>
                    <a href="#0" class="search-trigger search-icon style-2"><i
                            class="fa-regular fa-magnifying-glass"></i></a>
                    <ul class="header-icon">
                        <li>
                            <a href="#"><i class="fa-regular fa-heart"></i><span class="number">4</span></a>
                        </li>
                    </ul>
                    <div class="menu-cart">
                        <div class="cart-box">
                            <ul>
                                <li>
                                    <img src="assets/img/shop-cart/01-1.png" alt="image">
                                    <div class="cart-product">
                                        <div class="cart-ctx">
                                            <a href="#">Liberté du ciel</a>
                                            <span>100€</span>
                                        </div>
                                        <i class="fa-solid fa-xmark"></i>
                                    </div>
                                </li>
                            </ul>
                            <ul>
                                <li class="border-none">
                                    <img src="assets/img/shop-cart/02-1.png" alt="image">
                                    <div class="cart-product">
                                        <div class="cart-ctx">
                                            <a href="#">Le Ciel</a>
                                            <span>98€</span>
                                        </div>
                                        <i class="fa-solid fa-xmark"></i>
                                    </div>
                                </li>
                            </ul>
                            <div class="shopping-items">
                                <span>Total :</span>
                                <span>198€</span>
                            </div>
                            <div class="cart-button mb-4">
                                <a href="shop-cart-1.html" class="theme-btn">
                                    Voir le panier
                                </a>
                            </div>
                        </div>
                        <a href="shop-cart-1.html" class="cart-icon">
                            <i class="fa-sharp fa-regular fa-bag-shopping"></i>
                        </a>
                    </div>
                    <div class="header__hamburger d-xl-none my-auto">
                        <div class="sidebar__toggle">
                            <i class="fas fa-bars"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
