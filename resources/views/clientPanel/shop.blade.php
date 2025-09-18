@extends('layouts.app1')

@section('title', 'Vente de livres en ligne - Catalogue')

@section('content')
    <x-breadcrumb-client title="Catalogue" home-url="{{ url('/') }}" />

    <!-- Shop Section Start -->
    <section class="shop-section fix section-padding pb-0">
        <div class="container">
            <div class="shop-default-wrapper">
                <div class="row">
                    <div class="col-12">
                        <div class="woocommerce-notices-wrapper wow fadeInUp" data-wow-delay=".3s">
                            <p>Affichage 1-3 sur 34 résultats</p>
                            <div class="form-clt">
                                <div class="nice-select" tabindex="0">
                                    <span class="current">
                                        Tri par défaut
                                    </span>
                                    <ul class="list">
                                        <li data-value="1" class="option selected focus">
                                            Tri par défaut
                                        </li>
                                        <li data-value="1" class="option">
                                            Trier par popularité
                                        </li>
                                        <li data-value="1" class="option">
                                            Trier par note moyenne
                                        </li>
                                        <li data-value="1" class="option">
                                            Trier par nouveautés
                                        </li>
                                    </ul>
                                </div>
                                <div class="icon">
                                    <a href="shop-list.html"><i class="fas fa-list"></i></a>
                                </div>
                                <div class="icon-2 active">
                                    <a href="shop.html"><i class="fa-sharp fa-regular fa-grid-2"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 order-2 order-md-1 wow fadeInUp" data-wow-delay=".3s">
                        <div class="main-sidebar">
                            <div class="single-sidebar-widget">
                                <div class="wid-title">
                                    <h5>Recherche</h5>
                                </div>
                                <form action="#" class="search-toggle-box">
                                    <div class="input-area search-container">
                                        <input class="search-input" type="text" placeholder="Rechercher ici">
                                        <button class="cmn-btn search-icon">
                                            <i class="far fa-search"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <div class="single-sidebar-widget">
                                <div class="wid-title">
                                    <h5>Catégories</h5>
                                </div>
                                <div class="categories-list">
                                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="pills-arts-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-arts" type="button" role="tab"
                                                aria-controls="pills-arts" aria-selected="true">Arts & Photographie</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-Biographies-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-Biographies" type="button" role="tab"
                                                aria-controls="pills-Biographies" aria-selected="false">Biographies & Mémoires</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-ChristianBooks-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-ChristianBooks" type="button" role="tab"
                                                aria-controls="pills-ChristianBooks" aria-selected="false">Livres chrétiens & Bibles</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-ResearchPublishing-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-ResearchPublishing" type="button" role="tab"
                                                aria-controls="pills-ResearchPublishing" aria-selected="false">Guides de recherche & publication</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-SportsOutdoors-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-SportsOutdoors" type="button" role="tab"
                                                aria-controls="pills-SportsOutdoors" aria-selected="false">Sports & Plein air</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-FoodDrink-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-FoodDrink" type="button" role="tab"
                                                aria-controls="pills-FoodDrink" aria-selected="false">Cuisine & Boissons</button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="single-sidebar-widget">
                                <div class="wid-title">
                                    <h5>Statut du produit</h5>
                                </div>
                                <div class="product-status">
                                    <div class="product-status_stock  gap-6 d-flex align-items-center">
                                        <div class="nice-select category" tabindex="0"><span class="current">
                                                En stock
                                            </span>
                                            <ul class="list">
                                                <li data-value="1" class="option selected">
                                                    En stock
                                                </li>
                                                <li data-value="1" class="option">
                                                    Château dans le ciel
                                                </li>
                                                <li data-value="1" class="option">
                                                    Le mystère caché derrière
                                                </li>
                                                <li data-value="1" class="option">
                                                    Flovely et Unicom Erna
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="product-status_sale gap-6 d-flex align-items-center">
                                        <div class="nice-select category" tabindex="0">
                                            <span class="current">
                                                En promotion
                                            </span>
                                            <ul class="list">
                                                <li data-value="1" class="option selected">
                                                    En promotion
                                                </li>
                                                <li data-value="1" class="option">
                                                    Flovely et Unicom Erna
                                                </li>
                                                <li data-value="1" class="option">
                                                    Château dans le ciel
                                                </li>
                                                <li data-value="1" class="option">
                                                    Comment gérer un très mauvais LIVRE
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="single-sidebar-widget mb-50">
                                <div class="wid-title">
                                    <h5>Filtrer par prix</h5>
                                </div>
                                <div class="range__barcustom">
                                    <div class="slider">
                                        <div class="progress" style="left: 15.29%; right: 58.9%;"></div>
                                    </div>
                                    <div class="range-input">
                                        <input type="range" class="range-min" min="0" max="10000"
                                            value="2500">
                                        <input type="range" class="range-max" min="100" max="10000"
                                            value="7500">
                                    </div>
                                    <div class="range-items">
                                        <div class="price-input">
                                            <div class="d-flex align-items-center">
                                                <a href="shop-left-sidebar.html" class="filter-btn mt-2 me-3">Filtrer</a>
                                                <div class="field">
                                                    <span>Prix :</span>
                                                </div>
                                                <div class="field">
                                                    <span>€</span>
                                                    <input type="number" class="input-min" value="100">
                                                </div>
                                                <div class="separators">-</div>
                                                <div class="field">
                                                    <span>€</span>
                                                    <input type="number" class="input-max" value="1000">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="single-sidebar-widget mb-0">
                                <div class="wid-title">
                                    <h5>Par avis</h5>
                                </div>
                                <div class="categories-list">
                                    <!-- Les étoiles et chiffres restent inchangés -->
                                    <label class="checkbox-single d-flex align-items-center">
                                        <span class="d-flex gap-xl-3 gap-2 align-items-center">
                                            <span class="checkbox-area d-center">
                                                <input type="checkbox">
                                                <span class="checkmark d-center"></span>
                                            </span>
                                            <span class="text-color">
                                                <span class="star">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                </span>
                                                35
                                            </span>
                                        </span>
                                    </label>
                                    <label class="checkbox-single d-flex align-items-center">
                                        <span class="d-flex gap-xl-3 gap-2 align-items-center">
                                            <span class="checkbox-area d-center">
                                                <input type="checkbox">
                                                <span class="checkmark d-center"></span>
                                            </span>
                                            <span class="text-color">
                                                <span class="star">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-sharp fa-light fa-star"></i>
                                                </span>
                                                24
                                            </span>
                                        </span>
                                    </label>
                                    <label class="checkbox-single d-flex align-items-center">
                                        <span class="d-flex gap-xl-3 gap-2 align-items-center">
                                            <span class="checkbox-area d-center">
                                                <input type="checkbox">
                                                <span class="checkmark d-center"></span>
                                            </span>
                                            <span class="text-color">
                                                <span class="star">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-sharp fa-light fa-star"></i>
                                                    <i class="fa-sharp fa-light fa-star"></i>
                                                </span>
                                                15
                                            </span>
                                        </span>
                                    </label>
                                    <label class="checkbox-single d-flex align-items-center">
                                        <span class="d-flex gap-xl-3 gap-2 align-items-center">
                                            <span class="checkbox-area d-center">
                                                <input type="checkbox">
                                                <span class="checkmark d-center"></span>
                                            </span>
                                            <span class="text-color">
                                                <span class="star">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-sharp fa-light fa-star"></i>
                                                    <i class="fa-sharp fa-light fa-star"></i>
                                                    <i class="fa-sharp fa-light fa-star"></i>
                                                </span>
                                                2
                                            </span>
                                        </span>
                                    </label>
                                    <label class="checkbox-single d-flex align-items-center">
                                        <span class="d-flex gap-xl-3 gap-2 align-items-center">
                                            <span class="checkbox-area d-center">
                                                <input type="checkbox">
                                                <span class="checkmark d-center"></span>
                                            </span>
                                            <span class="text-color">
                                                <span class="star">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-sharp fa-light fa-star"></i>
                                                    <i class="fa-sharp fa-light fa-star"></i>
                                                    <i class="fa-sharp fa-light fa-star"></i>
                                                    <i class="fa-sharp fa-light fa-star"></i>
                                                </span>
                                                1
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-8 order-1 order-md-2">
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-arts" role="tabpanel"
                                aria-labelledby="pills-arts-tab" tabindex="0">
                                <div class="row">
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details.html"><img src="assets/img/book/01.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li>
                                                        Hot
                                                    </li>
                                                    <li>
                                                        -30%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Des choses simples pour économiser un LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>30,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/03.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Le mystère caché derrière</a></h3>
                                                <ul class="price-list">
                                                    <li>
                                                        30,00 €
                                                        <del>39,99 €</del>
                                                    </li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/05.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Flovely et Unicom Erna</a></h3>
                                                <ul class="price-list">
                                                    <li>19,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/06.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Château dans le ciel</a></h3>
                                                <ul class="price-list">
                                                    <li>16,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/06.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Château dans le ciel</a></h3>
                                                <ul class="price-list">
                                                    <li>16,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/03.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Le mystère caché derrière</a></h3>
                                                <ul class="price-list">
                                                    <li>
                                                        30,00 €
                                                        <del>39,99 €</del>
                                                    </li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/05.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Flovely et Unicom Erna</a></h3>
                                                <ul class="price-list">
                                                    <li>19,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/06.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Château dans le ciel</a></h3>
                                                <ul class="price-list">
                                                    <li>16,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/06.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Château dans le ciel</a></h3>
                                                <ul class="price-list">
                                                    <li>16,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/03.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Le mystère caché derrière</a></h3>
                                                <ul class="price-list">
                                                    <li>
                                                        30,00 €
                                                        <del>39,99 €</del>
                                                    </li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/05.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Flovely et Unicom Erna</a></h3>
                                                <ul class="price-list">
                                                    <li>19,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/06.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Château dans le ciel</a></h3>
                                                <ul class="price-list">
                                                    <li>16,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/06.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Château dans le ciel</a></h3>
                                                <ul class="price-list">
                                                    <li>16,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/03.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Le mystère caché derrière</a></h3>
                                                <ul class="price-list">
                                                    <li>
                                                        30,00 €
                                                        <del>39,99 €</del>
                                                    </li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/05.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Flovely et Unicom Erna</a></h3>
                                                <ul class="price-list">
                                                    <li>19,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/06.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Château dans le ciel</a></h3>
                                                <ul class="price-list">
                                                    <li>16,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/06.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Château dans le ciel</a></h3>
                                                <ul class="price-list">
                                                    <li>16,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/03.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Le mystère caché derrière</a></h3>
                                                <ul class="price-list">
                                                    <li>
                                                        30,00 €
                                                        <del>39,99 €</del>
                                                    </li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/05.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Flovely et Unicom Erna</a></h3>
                                                <ul class="price-list">
                                                    <li>19,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/06.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Château dans le ciel</a></h3>
                                                <ul class="price-list">
                                                    <li>16,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-Biographies" role="tabpanel"
                                aria-labelledby="pills-Biographies-tab" tabindex="0">
                                <div class="row">
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/01.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li>
                                                        Hot
                                                    </li>
                                                    <li>
                                                        -30%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Des choses simples pour économiser un LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>30,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/03.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Le mystère caché derrière</a></h3>
                                                <ul class="price-list">
                                                    <li>
                                                        30,00 €
                                                        <del>39,99 €</del>
                                                    </li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/05.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Flovely et Unicom Erna</a></h3>
                                                <ul class="price-list">
                                                    <li>19,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/06.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Château dans le ciel</a></h3>
                                                <ul class="price-list">
                                                    <li>16,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-ChristianBooks" role="tabpanel"
                                aria-labelledby="pills-ChristianBooks-tab" tabindex="0">
                                <div class="row">
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/01.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li>
                                                        Hot
                                                    </li>
                                                    <li>
                                                        -30%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Des choses simples pour économiser un LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>30,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/03.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Le mystère caché derrière</a></h3>
                                                <ul class="price-list">
                                                    <li>
                                                        30,00 €
                                                        <del>39,99 €</del>
                                                    </li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/05.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Flovely et Unicom Erna</a></h3>
                                                <ul class="price-list">
                                                    <li>19,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/06.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Château dans le ciel</a></h3>
                                                <ul class="price-list">
                                                    <li>16,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-ResearchPublishing" role="tabpanel"
                                aria-labelledby="pills-ResearchPublishing-tab" tabindex="0">
                                <div class="row">
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/01.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li>
                                                        Hot
                                                    </li>
                                                    <li>
                                                        -30%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Des choses simples pour économiser un LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>30,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Comment gérer un très mauvais LIVRE</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/03.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Le mystère caché derrière</a></h3>
                                                <ul class="price-list">
                                                    <li>
                                                        30,00 €
                                                        <del>39,99 €</del>
                                                    </li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad avec écran Retina</a></h3>
                                                <ul class="price-list">
                                                    <li>39,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/05.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Flovely et Unicom Erna</a></h3>
                                                <ul class="price-list">
                                                    <li>19,00 €</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Ajouter au panier</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">How Deal With Very Bad BOOK</a></h3>
                                                <ul class="price-list">
                                                    <li>$39.00</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Add To Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/03.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">The Hidden Mystery Behind</a></h3>
                                                <ul class="price-list">
                                                    <li>
                                                        $30.00
                                                        <del>$39.99</del>
                                                    </li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Add To Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad With Retina Sisplay</a></h3>
                                                <ul class="price-list">
                                                    <li>$39.00</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Add To Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/05.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Flovely and Unicom Erna</a></h3>
                                                <ul class="price-list">
                                                    <li>$19.00</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Add To Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/04.png"
                                                        alt="img"></a>
                                                <ul class="post-box">
                                                    <li class="style-2">
                                                        -12%
                                                    </li>
                                                </ul>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Qple GPad With Retina Sisplay</a></h3>
                                                <ul class="price-list">
                                                    <li>$39.00</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Add To Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">How Deal With Very Bad BOOK</a></h3>
                                                <ul class="price-list">
                                                    <li>$39.00</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Add To Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/06.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Castle In The Sky</a></h3>
                                                <ul class="price-list">
                                                    <li>$16.00</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Add To Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/06.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Castle In The Sky</a></h3>
                                                <ul class="price-list">
                                                    <li>$16.00</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Add To Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/02.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">How Deal With Very Bad BOOK</a></h3>
                                                <ul class="price-list">
                                                    <li>$39.00</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Add To Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/03.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">The Hidden Mystery Behind</a></h3>
                                                <ul class="price-list">
                                                    <li>$30.00 <del>$39.99</del></li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Add To Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="shop-details"><img src="assets/img/book/05.png"
                                                        alt="img"></a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-cart.html">
                                                            <img class="icon" src="assets/img/icon/shuffle.svg"
                                                                alt="svg-icon">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h3><a href="shop-details.html">Flovely and Unicom Erna</a></h3>
                                                <ul class="price-list">
                                                    <li>$19.00</li>
                                                    <li>
                                                        <i class="fa-solid fa-star"></i>
                                                        3.4 (25)
                                                    </li>
                                                </ul>
                                                <div class="shop-button">
                                                    <a href="shop-details.html" class="theme-btn">Add To Cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="page-nav-wrap text-center">
                            <ul>
                                <li><a class="previous" href="shop.html">Previous</a></li>
                                <li><a class="page-numbers" href="shop.html">1</a></li>
                                <li><a class="page-numbers" href="shop.html">2</a></li>
                                <li><a class="page-numbers" href="shop.html">3</a></li>
                                <li><a class="page-numbers" href="shop.html">...</a></li>
                                <li><a class="next" href="shop.html">Next</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script></script>
    @endpush


@endsection
