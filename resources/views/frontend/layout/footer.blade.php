<!-- Start Footer & Subscribe Section -->
<section class="footer-subscribe-wrapper">
    <!-- Start Subscribe Section -->
    {{-- <div class="subscribe-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6">
                    <div class="subscribe-content">
                        <h2>Inscrivez-Vous À Notre Newsletter</h2>
                        <p>Nous Proposons Une Newsletter Mensuelle Informative Sur La Technologie</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <form class="newsletter-form">
                        <input type="email" class="input-newsletter" name="email" placeholder="Enter Your Email" required autocomplete="off">
                        <button type="submit">Subscribe Now</button>
                    </form>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- End Subscribe Section -->
    <!-- Start Footer Section -->
    <div class="footer-area pt-50 pb-50">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-footer-widget">
                        <a class="footer-logo" href="{{ route('home') }}">
                            <div class="logo-text-1st white-logo-1st">TOTAL IMPROVEMENT AND ADVISORS </div>
                        </a>
                        <p>
                            {{ $text?->url }}
                        </p>
                        <ul class="footer-social">
                            @if($facebook)
                                <a href="{{ $facebook->url }}" target="_blank">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            @endif

                            @if($twitter)
                                <a href="{{ $twitter->url }}" target="_blank">
                                    <i class="fa-brands fa-x-twitter"></i>
                                </a>
                            @endif

                            @if($tiktok)
                                <a href="{{ $tiktok->url }}" target="_blank">
                                    <i class="fab fa-tiktok"></i>
                                </a>
                            @endif

                            @if($instagram)
                                <a href="{{ $instagram->url }}" target="_blank">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            @endif

                            @if($youtube)
                                <a href="{{ $youtube->url }}" target="_blank">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            @endif

                            @if($linkedin)
                                <a href="{{ $linkedin->url }}" target="_blank">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                            @endif
                        </ul>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 col-sm-6">
                    <div class="single-footer-widget">
                        <div class="footer-heading">
                            <h3>Nos Services</h3>
                        </div>
                        <ul class="footer-quick-links">
                            <li><a href="#">Startup Solutions</a></li>
                            {{-- <li><a href="#">Développement Web</a></li> --}}
                            <li><a href="#">Networking Services</a></li>
                            <li><a href="#">SEO Optimization</a></li>
                            <li><a href="#">Développement Apps</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 col-sm-6">
                    <div class="single-footer-widget">
                        <div class="footer-heading">
                            <h3>Liens Rapides</h3>
                        </div>
                        <ul class="footer-quick-links">
                            <li><a href="{{ route('about') }}">À Propos</a></li>
                            <li><a href="{{ route('experts') }}">Nos Experts</a></li>
                            <li><a href="{{ route('contact') }}">Contactez-nous</a></li>
                            <li><a href="{{ route('expert.login') }}">Espace expert</a></li>
                            {{-- <li><a href="{{ route('terms-conditons') }}">Termes & Conditions</a></li> --}}
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-footer-widget">
                        <div class="footer-heading">
                            <h3>Contact Info</h3>
                        </div>

                        @foreach($footerContacts as $contact)
                            @if($contact->name == 'email' || $contact->name == 'Email')
                             <div class="footer-info-contact">
                                <i class="flaticon-envelope"></i>
                                <h3>Email</h3>
                                <span><a href="mailto:{{ $contact->value }}">{{ $contact->value }}</a></span>
                            </div>

                            @elseif($contact->name == 'phone' || $contact->name == 'Téléphone')
                            <div class="footer-info-contact">
                                <i class="flaticon-phone-call"></i>
                                <h3>Téléphone</h3>
                                <span><a href="tel:{{ $contact->value }}">{{ $contact->value }}</a></span>
                            </div>

                            @elseif($contact->name == 'address' || $contact->name == 'Adresse')
                            <div class="footer-info-contact">
                                <i class="flaticon-placeholder"></i>
                                <h3>Adresse</h3>
                                <span>{{ $contact->value }}</span>
                            </div>
                            @endif
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Footer Section -->

</section>
<!-- End Footer & Subscribe Section -->

<!-- Start Copy Right Section -->
<div class="copyright-area">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-6">
                <p><i class="far fa-copyright"></i> 2025 First TIA | Tous droits réservés.</p>
            </div>
            <div class="col-lg-6 col-md-6">
                <ul>
                    <li><a href="{{ route('terms-conditons') }}">Termes & Conditions</a></li>
                    <li><a href="{{ route('privacy-policy') }}">Politique de Confidentialité</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>



<!-- End Copy Right Section -->
