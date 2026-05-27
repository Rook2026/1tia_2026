@extends('frontend.layout.master')
@section('title') Services @endsection
@section('content')
	<!-- Start Page Title Section -->
	<div class="page-title-area item-bg3">
		<div class="d-table">
			<div class="d-table-cell">
				<div class="container">
					<div class="page-title-content">
						<h2>Services</h2>
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a></li>
							<li>Services</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Page Title Section -->

	<!-- Start Services Three Section -->
    <section class="services-section-three section-padding">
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

                                <div class="services-btn">
                                    <a href="{{ route('domain.details', ['domain' => $domain]) }}" class="read-more">
                                        <i class="bi bi-arrow-right-short"></i> Lire Plus
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


	{{-- <section class="services-section-three section-padding">
		<div class="container">
			<div class="row">
				<div class="col-lg-4 col-md-6">
					<div class="single-services-three-item">
						<div class="services-icon">
							<img src="{{ asset('assets/front/img/icon/services-three-icon-3.svg')  }}" alt="svg icon">
						</div>
						<div class="services-three-content">
							<h3>Intelligence économique</h3>
							<p>La veille concurrentielle est l'activité continue et en grande partie itérative qui vise à une surveillance active de l'environnement.</p>
							<ul class="features-list">
								<li><span>Service 1</span></li>
								<li><span>Service 2</span></li>
                                <li><span>Service 3</span></li>
							</ul>
							<div class="services-btn">
								<a href="{{ route('service.details') }}" class="read-more"><i class="bi bi-arrow-right-short"></i> Lire Plus</a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="single-services-three-item">
						<div class="services-icon">
							<img src="{{ asset('assets/front/img/icon/services-three-icon-2.svg')  }}" alt="svg icon">
						</div>
						<div class="services-three-content">
							<h3>Cloud Hosting</h3>
							<p>La veille concurrentielle est l'activité continue et en grande partie itérative qui vise à une surveillance active de l'environnement.</p>
							<ul class="features-list">
								<li><span>Service 1</span></li>
								<li><span>Service 2</span></li>
                                <li><span>Service 3</span></li>
							</ul>
							<div class="services-btn">
								<a href="{{ route('service.details') }}" class="read-more"><i class="bi bi-arrow-right-short"></i> Lire Plus</a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="single-services-three-item">
						<div class="services-icon">
							<img src="{{ asset('assets/front/img/icon/services-three-icon-6.svg')  }}" alt="svg icon">
						</div>
						<div class="services-three-content">
							<h3>Infrastructure et construction</h3>
							<p>Un impératif pour un avenir plus vert. Apprenez les meilleures pratiques pour intégrer l’éco-conception</p>
							<ul class="features-list">
								<li><span>Service 1</span></li>
								<li><span>Service 2</span></li>
                                <li><span>Service 3</span></li>
							</ul>
							<div class="services-btn">
								<a href="{{ route('service.details') }}" class="read-more"><i class="bi bi-arrow-right-short"></i> Lire Plus</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section> --}}
	<!-- End Services Three Section -->

	<!-- Start Hire Section -->
	{{-- <section class="hire-section">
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
	</section> --}}
	<!-- End Hire Section -->



	<!-- Start Overview Section -->
	<section class="overview-section pt-50 pb-100">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<div class="overview-content">
						<h6 class="sub-title">Pourquoi nous faire confiance ?</h6>
						<h2>Accélérez la digitalisation de vos services commerciaux</h2>
						<p>Nous modernisons vos services commerciaux avec des solutions digitales sur mesure,
                            optimisant vos processus pour répondre aux évolutions du marché et stimuler la croissance de votre entreprise.</p>
						<ul class="features-list">
                            @foreach ($services as $service)
                            <li> <span>{{ $service->name }}</span></li>
                            @endforeach
						</ul>
					</div>
				</div>
				<div class="col-lg-6">
					<div class="overview-image-2">
						<img src="{{ asset('assets/front/img/choose-2.png')  }}" alt="image">
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End Overview Section -->
@endsection
