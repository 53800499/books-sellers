@extends('layouts.app1')

@section('title', 'Vente de livres en ligne - Accueil')

@section('content')
    <x-breadcrumb-client title="Contact" home-url="{{ url('/') }}" />

    <!-- Section Contact Début -->
    <section class="contact-section fix section-padding">
        <div class="container">
            <div class="contact-wrapper">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-4">
                        <div class="contact-left-items">
                            <div class="contact-info-area-2">
                                <div class="contact-info-items mb-4">
                                    <div class="icon">
                                        <i class="icon-icon-10"></i>
                                    </div>
                                    <div class="content">
                                        <p>Appelez-nous 7j/7 et 24h/24</p>
                                        <h3>
                                            <a href="tel:+2085550112">+208-555-0112</a>
                                        </h3>
                                    </div>
                                </div>
                                <div class="contact-info-items mb-4">
                                    <div class="icon">
                                        <i class="icon-icon-11"></i>
                                    </div>
                                    <div class="content">
                                        <p>Demander un devis</p>
                                        <h3>
                                            <a href="mailto:example@gmail.com">example@gmail.com</a>
                                        </h3>
                                    </div>
                                </div>
                                <div class="contact-info-items border-none">
                                    <div class="icon">
                                        <i class="icon-icon-12"></i>
                                    </div>
                                    <div class="content">
                                        <p>Adresse</p>
                                        <h3>
                                            4517 avenue Washington.
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="video-image">
                                <img src="assets/img/contact.jpg" alt="img">
                                <div class="video-box">
                                    <a href="https://www.youtube.com/watch?v=Cn4G2lZ_g2I"
                                        class="video-btn ripple video-popup">
                                        <i class="fa-solid fa-play"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="contact-content">
                            <h2>Prêt à commencer ?</h2>
                            <p>
                                Nunc tincidunt cursus lectus ac semper. Aenean ullamcorper quis arcu molestie consequat.
                                Interdum et malesuada fames ac ante ipsum primis in faucibus. Ut nec lobortis elit, eu
                                ultrices justo. Fusce auctor erat est, non fringilla nibh tempus quis. Aenean dignissim
                            </p>
                            <form action="contact.php" id="contact-form2" method="POST" class="contact-form-items">
                                <div class="row g-4">
                                    <div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                                        <div class="form-clt">
                                            <span>Votre nom*</span>
                                            <input type="text" name="name" id="name" placeholder="Votre nom">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 wow fadeInUp" data-wow-delay=".5s">
                                        <div class="form-clt">
                                            <span>Votre email*</span>
                                            <input type="text" name="email" id="email123" placeholder="Votre email">
                                        </div>
                                    </div>
                                    <div class="col-lg-12 wow fadeInUp" data-wow-delay=".7s">
                                        <div class="form-clt">
                                            <span>Votre message*</span>
                                            <textarea name="message" id="message" placeholder="Écrivez votre message"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 wow fadeInUp" data-wow-delay=".9s">
                                        <button type="submit" class="theme-btn style-2">
                                            Envoyer le message <i class="fa-solid fa-arrow-right-long"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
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
