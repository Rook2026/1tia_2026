@extends('frontend.layout.master')
@section('title') Confiez vos projets à des experts @endsection
@section('content')
    <div class="home-section" style="background: linear-gradient(135deg, #fdfdfd 0%, #f6f6f6 100%);">
    <div class="container">
        <div class="row align-items-center" style="padding-top: 0 !important; margin-top: 0 !important">
            <!-- Colonne gauche -->
            <div class="col-lg-6 col-md-12 text-center text-lg-start">
                <div class="main-banner-content px-lg-4">
                    <ul class="social-icon-list d-flex gap-3 mb-4 justify-content-center justify-content-lg-start">
                        @if($facebook)
                        <li><a href="{{ $facebook->url }}" target="_blank"><i class="fab fa-facebook-f" style="color:#037e0f; font-size: 1.25rem;"></i></a></li>
                        @endif
                        @if($twitter)
                        <li><a href="{{ $twitter->url }}" target="_blank"><i class="fa-brands fa-x-twitter" style="color:#037e0f; font-size: 1.25rem;"></i></a></li>
                        @endif
                        @if($tiktok)
                        <li><a href="{{ $tiktok->url }}" target="_blank"><i class="fab fa-tiktok" style="color:#037e0f; font-size: 1.25rem;"></i></a></li>
                        @endif
                        @if($instagram)
                        <li><a href="{{ $instagram->url }}" target="_blank"><i class="fab fa-instagram" style="color:#037e0f; font-size: 1.25rem;"></i></a></li>
                        @endif
                        @if($youtube)
                        <li><a href="{{ $youtube->url }}" target="_blank"><i class="fab fa-youtube" style="color:#037e0f; font-size: 1.25rem;"></i></a></li>
                        @endif
                        @if($linkedin)
                        <li><a href="{{ $linkedin->url }}" target="_blank"><i class="fab fa-linkedin" style="color:#037e0f; font-size: 1.25rem;"></i></a></li>
                        @endif
                    </ul>

                    {{-- <img src="{{ asset('assets/images/favicon.png') }}" alt="logo TIA"
                    style="width: 150px; height: 150px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);"> --}}

                    {{-- <p class="mt-4 fw-semibold" style="color:#444; font-size: 1.1rem;">
                        Services professionnels sur mesure, livrés avec <span style="color:#036e0d;">excellence</span> et <span style="color:#D93025;">sécurité</span>.
                        <br>Confiez-nous vos besoins, <span style="color:#efb209;">nous nous occupons du reste</span>.
                    </p> --}}

                    @if ($vision)
                        <h2 class="mb-3 fw-bold" style="color:#222;">{{ $vision->title }}</h2>
                        <p class="mb-4" style="color:#555; line-height:1.7;">{{ $vision->content }}</p>

                        <a href="{{ $vision->btn_link }}" class="btn text-white fw-semibold"
                            style="background-color: #3B9A45; border: none; padding: 12px 30px; border-radius: 6px; transition: background-color 0.3s;">
                            {{ $vision->btn_text }}
                        </a>
                    @else
                        <h2 class="mb-3 fw-bold" style="color:#222;">Notre Vision</h2>
                        <p class="mb-4" style="color:#555; line-height:1.7;">
                            Devenir la plateforme de référence en Afrique subsaharienne pour connecter les talents experts aux projets à impact élevé, en favorisant l’innovation, le développement durable, et la création de valeur partagée.
                        </p>

                        <a href="{{ route('contact') }}" class="btn text-white fw-semibold"
                            style="background-color: #3B9A45; border: none; padding: 12px 30px; border-radius: 6px; transition: background-color 0.3s;">
                            Demander un devis
                        </a>
                    @endif
                </div>
            </div>

            <!-- Colonne droite -->
            <div class="col-lg-6 col-md-12">
                <div class="main-banner-content px-lg-4">

                    @if ($commercial)
                    <p class="highlighted-quote fst-italic mb-4" style="font-size: 1.25rem; color:black; font-weight:600;">
                        {{ $commercial->title }}
                    </p>
                    @endif

                    @if ($position)
                        <h2 class="mb-3 fw-bold" style="color:#222;">{{ $position->title }}</h2>
                        <p style="color:#555; line-height:1.7;">{{ $position->content }}</p>
                    @else
                        <h2 class="mb-3 fw-bold" style="color:#222;">Positionnement</h2>
                        <p style="color:#555; line-height:1.7;">
                            Un hub panafricain qui combine expertise multidisciplinaire et capacité de mise en relation, offrant des solutions sur mesure aux projets d’entreprises, d’institutions publiques et d’organisations internationales.
                        </p>
                    @endif
                    @if ($commercial)
                    <p class="fst-italic mt-4" style="color:#3B9A45; font-weight: 900;">
                        {{ $commercial->content }}
                    </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>


	<!-- End Home Section -->

	<!-- Start Feature Section -->
    <section class="feature-section pt-20">
        <div class="container">
            <div class="row">
                @foreach ($services as $service)
                <div class="col-lg-4 col-md-6">
                    <div class="feature-single-item">
                        {{-- <img src="{{ asset('assets/front/img/icon/feature-icon-1.svg') }}" alt="icon"> --}}
                        <h3>{{ $service->name }}</h3>
                        <p>{{ $service->description ?? 'Description non disponible' }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
	<!-- End Feature Section -->

	<!-- Start About Section -->
	<section class="about-area section-padding">
		<div class="container">
			<div class="row d-flex align-items-center">
				<div class="col-lg-6 col-md-12">
					<div class="about-content">
						<h6 class="sub-title" style="text-align: center">Domaines Clés</h6>
						<h2 style="text-align: center">Des solutions innovantes pour propulser vos projets</h2>
						<p>Nous mettons à votre disposition un savoir-faire pointu et des technologies de pointe pour répondre à vos besoins
                            spécifiques. Notre mission est d'offrir des services performants, sécurisés et adaptés à chaque projet.</p>
						<div class="skills">
							<div class="skill-item">
								<h6>Digitalisation <em>99%</em></h6>
								<div class="skill-progress">
									<div class="progres" data-value="99%"></div>
								</div>
							</div>
							<div class="skill-item">
								<h6>Intelligence économique <em>95%</em></h6>
								<div class="skill-progress">
									<div class="progres" data-value="95%"></div>
								</div>
							</div>
							<div class="skill-item">
								<h6>Digitalisation <em>97%</em></h6>
								<div class="skill-progress">
									<div class="progres" data-value="97%"></div>
								</div>
							</div>
						</div>
						<div class="about-btn-box">
							<a class="default-btn" href="about.html">Demander un devis<span></span></a>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-md-12">
					<div class="about-image">
						<img src="{{ asset('assets/front/img/slider-2.jpg') }}" alt="About image">
						<div class="years-design">
							<h2>25</h2>
							<h5>Années D'Expérience</h5>
                        </div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End About Section -->

	<!-- Start Counter Section -->
	<section class="counter-area section-padding">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6 counter-item">
					<div class="single-counter">
						<div class="counter-contents">
							<h2>
								<span class="counter-number">25</span>
								<span>+</span>
							</h2>
							<h3 class="counter-heading">Ans d’Excellence</h3>
						</div>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 counter-item">
					<div class="single-counter">
						<div class="counter-contents">
							<h2>
								<span class="counter-number">17</span>
								<span>+</span>
							</h2>
							<h3 class="counter-heading">Experts Actifs</h3>
						</div>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 counter-item">
					<div class="single-counter">
						<div class="counter-contents">
							<h2>
								<span class="counter-number">206</span>
								<span>+</span>
							</h2>
							<h3 class="counter-heading">Projets Réalisés</h3>
						</div>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 counter-item">
					<div class="single-counter">
						<div class="counter-contents">
							<h2>
								<span class="counter-number">199</span>
								<span>+</span>
							</h2>
							<h3 class="counter-heading">Feedback Positifs</h3>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End Counter Section -->

	<!-- Start Services Section -->
	<section class="services-section section-padding">
		<div class="container">
			<div class="row">
                <div class="col-md-12">
					<div class="section-title">
						<h6 class="sub-title">Nos Prestations</h6>
						<h2>Nos Services</h2>
					</div>
                </div>
                <section class="services-section-three">
                    <div class="container">
                        <div class="row">
                            @foreach ($domains as $domain)
                                <div class="col-lg-4 col-md-6">
                                    <div class="single-services-three-item">
                                        {{-- <div class="services-icon">
                                            <!-- Vous pouvez ajouter une image dynamique pour chaque domaine, si vous en avez -->
                                            <img src="{{ asset('assets/front/img/icon/services-three-icon-3.svg') }}" alt="svg icon">
                                        </div> --}}
                                        <div class="services-three-content">
                                            <h3>{{ $domain->name }}</h3>
                                            <p>{{ $domain->latestOpportunity->opportunity ?? '' }}</p>

                                            <!-- Liste des experts -->
                                            <ul class="features-list">
                                                @foreach ($domain->experts as $expert)
                                                    <li><span>{{ $expert->name }}</span></li>
                                                @endforeach
                                            </ul>

                                            {{-- <div class="services-btn">
                                                <a href="{{ route('service.details', ['domain' => $domain->id]) }}" class="read-more">
                                                    <i class="bi bi-arrow-right-short"></i> Lire Plus
                                                </a>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
				{{-- <div class="col-lg-4 col-md-6">
                    <div class="single-services-item">
                        <div class="services-icon">
                            <i class="flaticon-development"></i>
                        </div>
                        <h3>Développement Web</h3>
                        <p>Nous créons des sites web sur mesure, optimisés pour offrir une expérience utilisateur fluide et responsive. Que ce soit pour un site vitrine, un e-commerce ou une plateforme complexe, nous vous accompagnons.</p>
                        <div class="services-btn">
                            <a href="{{ route('service.details') }}" class="read-more"><i class="bi bi-arrow-right-short"></i> En savoir plus</a>
                        </div>
                    </div>
                </div> --}}

			</div>
		</div>
	</section>
	<!-- End Services Section -->

	<!-- Start Portfolio Section -->
    {{-- <section class="portfolio-area section-padding">
        <div class="container">
            <div class="row">
				<div class="col-md-12">
					<div class="section-title">
						<h6 class="sub-title">Projets Récents</h6>
						<h2>Nos Références</h2>
					</div>
				</div>
                <div class="col-md-12">
                    <div class="portfolio-list">
                        <ul class="nav" id="portfolio-flters">
                            <li class="filter filter-active" data-filter=".all">Tout</li>
                            <li class="filter" data-filter=".branding">Branding</li>
                            <li class="filter" data-filter=".application">Apps</li>
                            <li class="filter" data-filter=".webdesign">Web Sesign</li>
                            <li class="filter" data-filter=".photography">photography</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="portfolio-container">
				<div class="row">
                    <!-- portfolio-item -->
                    <div class="col-lg-4 col-md-6 portfolio-grid-item all branding">
                        <div class="portfolio-item">
							<img src="{{ asset('assets/front/img/portfolio/portfolio-1.jpg') }}" alt="image">
                            <div class="portfolio-content-overlay">
								<p>App Store | Social Media</p>
								<h3><a href="{{ route('project.details') }}">Creative Web Design</a></h3>
								<a class="portfolio-link-icon" href="{{ route('project.details') }}"><i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- portfolio-item -->
                    <div class="col-lg-4 col-md-6 portfolio-grid-item all photography">
                        <div class="portfolio-item">
							<img src="{{ asset('assets/front/img/portfolio/portfolio-2.jpg') }}" alt="image">
                            <div class="portfolio-content-overlay">
								<p>App Store | Social Media</p>
								<h3><a href="{{ route('project.details') }}">Creative Web Design</a></h3>
								<a class="portfolio-link-icon" href="{{ route('project.details') }}"><i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- portfolio-item -->

                    <!-- portfolio-item -->
                    <div class="col-lg-4 col-md-6 portfolio-grid-item all webdesign">
                        <div class="portfolio-item">
							<img src="{{ asset('assets/front/img/portfolio/portfolio-4.jpg') }}" alt="image">
                            <div class="portfolio-content-overlay">
								<p>App Store | Social Media</p>
								<h3><a href="{{ route('project.details') }}">Creative Web Design</a></h3>
								<a class="portfolio-link-icon" href="{{ route('project.details') }}"><i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- portfolio-item -->
                    <div class="col-lg-4 col-md-6 portfolio-grid-item all application">
                        <div class="portfolio-item">
							<img src="{{ asset('assets/front/img/portfolio/portfolio-5.jpg') }}" alt="image">
                            <div class="portfolio-content-overlay">
								<p>App Store | Social Media</p>
								<h3><a href="{{ route('project.details') }}">Creative Web Design</a></h3>
								<a class="portfolio-link-icon" href="{{ route('project.details') }}"><i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- portfolio-item -->
                    <div class="col-lg-4 col-md-6 portfolio-grid-item all application photography">
                        <div class="portfolio-item">
							<img src="{{ asset('assets/front/img/portfolio/portfolio-6.jpg') }}" alt="image">
                            <div class="portfolio-content-overlay">
								<p>App Store | Social Media</p>
								<h3><a href="{{ route('project.details') }}">Creative Web Design</a></h3>
								<a class="portfolio-link-icon" href="{{ route('project.details') }}"><i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    <!-- End Portfolio Section -->

	<!-- Start Pricing Section -->
	{{-- <section class="price-area pt-100 pb-70">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="section-title">
						<h6 class="sub-title">Popular Package</h6>
						<h2>Pricing Plans</h2>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="single-pricing-content">
						<div class="price-tag">
							<h3>Startup</h3>
						</div>
						<div class="price-heading">
							<div class="price-usd">
								<h2>$29.00 <span class="price-small-text">- Per month</span></h2>
							</div>
						</div>
						<div class="price-body">
							<ul>
								<li>Personal Use</li>
								<li>Unlimited Projects</li>
								<li>Project Management</li>
								<li class="offer-list-none"><del>27/7 Support</del></li>
								<li class="offer-list-none"><del>Basic support on Github</del></li>
								<li class="offer-list-none"><del>Help center access</del></li>
							</ul>
						</div>
						<div class="price-btn">
							<a href="#" class="price-btn-one">Get Started</a>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="single-pricing-content">
						<div class="price-tag">
							<h3>Standard</h3>
						</div>
						<div class="price-heading">
							<div class="price-usd">
								<h2>$45.00<span class="price-small-text">- Per month</span></h2>
							</div>
						</div>
						<div class="price-body">
							<ul>
								<li>Personal Use</li>
								<li>Unlimited Projects</li>
								<li>Project Management</li>
								<li>27/7 Support</li>
								<li class="offer-list-none"><del>Basic support on Github</del></li>
								<li class="offer-list-none"><del>Help center access</del></li>
							</ul>
						</div>
						<div class="price-btn">
							<a href="#" class="price-btn-one">Get Started</a>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="single-pricing-content">
						<div class="price-tag">
							<h3>Premium</h3>
						</div>
						<div class="price-heading">
							<div class="price-usd">
								<h2>$75.00<span class="price-small-text">- Per month</span></h2>
							</div>
						</div>
						<div class="price-body">
							<ul>
								<li>Personal Use</li>
								<li>Unlimited Projects</li>
								<li>Project Management</li>
								<li>27/7 Support</li>
								<li>Basic support on Github</li>
								<li>Help center access</li>
							</ul>
						</div>
						<div class="price-btn">
							<a href="#" class="price-btn-one">Get Started</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section> --}}
	<!-- End Pricing Section -->

	<!-- Start Hire Section -->
	<section class="hire-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 col-md-12">
					<div class="hire-content">
						<h6 class="sub-title">Vous souhaitez travailler avec nous ?</h6>
						<h2>Transformez numériquement et développez votre entreprise</h2>
						<p>Nous vous accompagnons dans la transformation numérique de votre activité,
                            en mettant en place des solutions innovantes et sur mesure.
                            Ensemble, donnons vie à vos projets et propulsons votre entreprise vers de nouveaux horizons.</p>
						<div class="hire-btn">
							<a class="default-btn" href="{{ route('contact') }}">Demander un devis<span></span></a>
							<a class="default-btn-one" href="{{ route('contact') }}">Contactez-nous<span></span></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End Hire Section -->

	<!-- Start Testimonial Section -->
	{{-- <section class="testimonial-section pt-30 pb-20">
		<div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h6 class="sub-title">Avis de nos clients</h6>
                        <h2>Retours Clients</h2>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12">
                    <div class="testimonial-slider owl-carousel owl-theme">
                        <!-- témoignage 1 -->
                        <div class="single-testimonial">
                            <div class="rating-box">
                                <ul>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                </ul>
                            </div>
                            <div class="testimonial-content">
                                <p>Le service que j'ai reçu était exceptionnel. L'équipe a compris mes besoins et a livré une solution sur mesure, bien au-delà de mes attentes. Je recommande vivement cette entreprise pour son professionnalisme et son expertise.</p>
                            </div>
                            <div class="avatar">
                                <img src="{{ asset('assets/front/img/client/testimonial-1.jpg') }}" alt="testimonial images">
                            </div>
                            <div class="testimonial-bio">
                                <div class="bio-info">
                                    <h3>Saabir al-Obeid</h3>
                                    <span>Pays</span>
                                </div>
                            </div>
                        </div>
                        <!-- témoignage 2 -->
                        <div class="single-testimonial">
                            <div class="rating-box">
                                <ul>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                </ul>
                            </div>
                            <div class="testimonial-content">
                                <p>Un service de haute qualité. L'équipe a su répondre rapidement à mes demandes et a fourni un produit final qui correspond parfaitement à nos besoins. Très satisfait de cette collaboration et du résultat.</p>
                            </div>
                            <div class="avatar">
                                <img src="{{ asset('assets/front/img/client/testimonial-2.jpg') }}" alt="testimonial images">
                            </div>
                            <div class="testimonial-bio">
                                <div class="bio-info">
                                    <h3>Zahra Burnett</h3>
                                    <span>Pays</span>
                                </div>
                            </div>
                        </div>
                        <!-- témoignage 3 -->
                        <div class="single-testimonial">
                            <div class="rating-box">
                                <ul>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                </ul>
                            </div>
                            <div class="testimonial-content">
                                <p>Un accompagnement exceptionnel tout au long de notre projet. L'équipe a été réactive et a su ajuster la solution en fonction de nos besoins spécifiques. Une expérience très positive.</p>
                            </div>
                            <div class="avatar">
                                <img src="{{ asset('assets/front/img/client/testimonial-3.jpg') }}" alt="testimonial images">
                            </div>
                            <div class="testimonial-bio">
                                <div class="bio-info">
                                    <h3>Stevie Wills</h3>
                                    <span>Pays</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
	</section> --}}
	<!-- End Testimonial Section -->

	<!-- Start Team Section -->
	<section class="team-area section-padding">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="section-title">
						<h6 class="sub-title">Membres de l'Équipe</h6>
						<h2>Équipe d'Experts</h2>
					</div>
				</div>
                @foreach ($experts as $expert)
                    <div class="col-lg-3 col-md-4">
                        <a href="{{ route('expert.details', ['expert' => $expert]) }}" class="text-decoration-none text-dark">
                            <div class="single-team-box">
                                <div class="team-image">
                                    <img class="mx-auto d-block" style="width: 250px; height: 250px; object-fit: cover;" src="{{ $expert->image ? asset('storage/' . $expert->image) : asset('assets/images/senior.png') }}" alt="team">
                                </div>
                                <div class="team-info text-center">
                                    <h3>{{ $expert->firstname }} {{ $expert->lastname }}</h3>
                                    <span>{{ $expert->profession ?? 'Membre' }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach

				{{-- <div class="col-lg-3 col-md-6">
					<div class="single-team-box">
						<div class="team-image">
							<img src="{{ asset('assets/images/dev.png') }}" alt="team">
							<div class="team-social-icon">
								<a href="#"><i class="fab fa-facebook-f"></i></a>
								<a href="#"><i class="fa-brands fa-x-twitter"></i></a>
								<a href="#"><i class="fab fa-linkedin"></i></a>
							</div>
						</div>
						<div class="team-info">
							<h3>Member 1</h3>
							<span>Founder, CEO</span>
						</div>
					</div>
				</div> --}}
			</div>
		</div>
	</section>
	<!-- End Team Section -->

	<!-- Start Blog Section -->
	<section class="blog-section section-padding">
		<div class="container">
			<div class="row">
				@foreach ($articles as $article)
                <div class="col-lg-4 col-md-6">
					<div class="blog-single-item">
						<div class="blog-image">
							<a href="{{ route('blog.details', ['article' => $article]) }}">
								<img src="{{ asset('assets/front/img/blog/blog-2.jpg') }}" alt="image">
							</a>
						</div>
						<div class="blog-description">
							<ul class="blog-info">
								<li>
									<a href="#"><i class="bi bi-person-circle"></i> {{ $article->expert->firstname }} {{ substr($article->expert->lastname, 0, 1) }}.</a>
								</li>
								<li>
									<a href="#"><i class="bi bi-calendar-check"></i> {{ \Carbon\Carbon::parse($article->published_at)->locale('fr')->isoFormat('D MMM YYYY') }}</a>
								</li>
							</ul>
							<div class="blog-text">
								<h3>
                                    <a href="{{ route('blog.details', ['article' => $article]) }}">
										{{ Str::limit($article->title, 25, '...') }}

                                    </a>
                                </h3>
								<p>{{ Str::limit($article->content, 80, '...') }}</p>
								<div class="blog-btn"> <a href="{{ route('blog.details', ['article' => $article]) }}" class="read-more"><i class="bi bi-arrow-right-short"></i> Lire Plus</a>
								</div>
							</div>
						</div>
					</div>
				</div>
                @endforeach
				{{-- <div class="col-lg-12 col-md-12">
					<div class="pagination-area"> <a href="#" class="prev page-numbers"><i class="fas fa-angle-left"></i></a>
						<a href="#" class="page-numbers">1</a>
						<span class="page-numbers current" aria-current="page">2</span>
						<a href="#" class="page-numbers">3</a>
						<a href="#" class="page-numbers">4</a>
						<a href="#" class="next page-numbers"><i class="fas fa-angle-right"></i></a>
					</div>
				</div> --}}
			</div>
		</div>
	</section>
	<!-- End Blog Section -->

	<!-- Start Partner section -->
	{{-- <section class="partner-section pt-20 pb-10">
		<div class="container">
			<div class="partner-title">
				<h6 class="sub-title">Ils nous font confiance</h6>
				<h2>Nos Partenaires</h2>
			</div>
			<div class="partner-list">
				<div class="partner-item">
					<a href="#0">
						<img src="{{ asset('assets/images/logo.png') }}" alt="image">
					</a>
				</div>

                <div class="partner-item">
					<a href="#0">
						<img src="{{ asset('assets/images/logo.png') }}" alt="image">
					</a>
				</div>
                <div class="partner-item">
					<a href="#0">
						<img src="{{ asset('assets/images/logo.png') }}" alt="image">
					</a>
				</div>

			</div>
		</div>
	</section> --}}
	<!-- End Partner section -->
@endsection
