@extends('frontend.layout.master')
@section('title') À Propos de nous @endsection
@section('content')
	<!-- Start Page Title Section -->
	<div class="page-title-area">
		<div class="d-table">
			<div class="d-table-cell">
				<div class="container">
					<div class="page-title-content">
						<h2>À Propos</h2>
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a></li>
							<li>À Propos de First TIA</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Page Title Section -->

	<!-- Start Feature Section -->
    <section class="feature-section pt-20">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-single-item">
                        <img src="{{ asset('assets/front/img/icon/feature-icon-1.svg') }}" alt="icon">
                        <h3>Adaptabilité et rapidité d’exécution</h3>
                        <p>Nous garantissons une gestion fluide et efficace des prestations,
                            en s'assurant que chaque mission soit traitée avec le plus grand professionnalisme.</p>
						{{-- <div class="feature-btn-box">
							<a href="#" class="read-more"><i class="bi bi-arrow-right-short"></i> Learn More</a>
						</div> --}}
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-single-item">
                        <img src="{{ asset('assets/front/img/icon/feature-icon-2.svg') }}" alt="icon">
                        <h3>Des experts sélectionnés</h3>
                        <p>Nos experts sont soigneusement sélectionnés pour offrir un service de qualité optimale.
                            Chaque projet est confié à des professionnels qualifiés.</p>
						{{-- <div class="feature-btn-box">
							<a href="#" class="read-more"><i class="bi bi-arrow-right-short"></i> Learn More</a>
						</div> --}}
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-single-item">
                        <img src="{{ asset('assets/front/img/icon/feature-icon-3.svg') }}" alt="icon">
                        <h3>Optimisation et performance</h3>
                        <p>Nous offrons une solution clé en main qui permet aux entreprises de se concentrer
                            sur leur cœur de métier tout en bénéficiant de services de qualité.</p>
						{{-- <div class="feature-btn-box">
							<a href="#" class="read-more"><i class="bi bi-arrow-right-short"></i> Learn More</a>
						</div> --}}
                    </div>
                </div>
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
                            spécifiques. Notre mission est d'offrir des services performants, sécurisés et adaptés à chaque projet, quelle que soit sa complexité.</p>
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
						<img src="{{ asset('assets/front/img/about.jpg') }}" alt="About image">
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
			</div>
		</div>
	</section>
	<!-- End Team Section -->

    <!-- Start Works Process Section -->
    <section class="workprocess-section bg-grey section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h6 class="sub-title">Votre projet en 4 étapes</h6>
                        <h2>Processus de travail</h2>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="workprocess-single-item">
                        <div class="workprocess-icon-box">
							<img src="{{ asset('assets/front/img/icon/workprocess-icon-1.svg') }}" alt="icon">
                        </div>
                        <div class="workprocess-info">
                            <h3>Analyse & Planification</h3>
                            <p>Nous établissons le plan détaillé du projet pour guider les étapes suivantes.</p>
                        </div>
						<div class="workprocess-number-bg"><span>01</span></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="workprocess-single-item">
                        <div class="workprocess-icon-box">
							<img src="{{ asset('assets/front/img/icon/workprocess-icon-2.svg') }}" alt="icon">
                        </div>
                        <div class="workprocess-info">
                            <h3>Design & Développement</h3>
                            <p>Création de la solution sur mesure en fonction des spécifications.</p>
                        </div>
						<div class="workprocess-number-bg"><span>02</span></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="workprocess-single-item">
                        <div class="workprocess-icon-box">
							<img src="{{ asset('assets/front/img/icon/workprocess-icon-3.svg') }}" alt="icon">
                        </div>
                        <div class="workprocess-info">
                            <h3>Installation & Tests</h3>
                            <p>Déploiement et tests rigoureux pour garantir que la solution est stable.</p>
                        </div>
						<div class="workprocess-number-bg"><span>03</span></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="workprocess-single-item">
                        <div class="workprocess-icon-box">
							<img src="{{ asset('assets/front/img/icon/workprocess-icon-4.svg') }}" alt="icon">
                        </div>
                        <div class="workprocess-info">
                            <h3>Livraison & Suivi</h3>
                            <p>Mise en production de la solution, accompagnée d'un support et d'une formation.</p>
                        </div>
						<div class="workprocess-number-bg"><span>04</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Works Process Section -->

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

	<!-- Start Partner section -->
	<section class="partner-section pt-50 pb-30">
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
	</section>
	<!-- End Partner section -->
@endsection
