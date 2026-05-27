@extends('frontend.layout.master')
@section('title') Référence Détails @endsection
@section('content')
	<!-- Start Page Title Section -->
	<div class="page-title-area item-bg2">
		<div class="d-table">
			<div class="d-table-cell">
				<div class="container">
					<div class="page-title-content">
						<h2>Référence Détails</h2>
						<ul>
							<li><a href="{{ route('projects') }}">Références</a></li>
							<li>Détails</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Page Title Section -->

	<!-- Start Portfolio Details Section -->
	<section class="portfolio-details-area pt-40 pb-40">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12">
					<div class="portfolio-details-image">
						<img src="{{ asset('assets/front/img/portfolio/portfolio-details-1.jpg') }}" alt="image">
					</div>
				</div>
				<div class="col-lg-12 col-md-12">
					<div class="portfolios-details-desc">
						<h3>Notre Mission est d'établir des Relations de Travail Saines</h3>
						<p>Notre Mission est d'établir des Relations de Travail SainesNotre Mission est d'établir des Relations de Travail SainesNotre Mission est d'établir des Relations de Travail Saines.</p>
						<div class="features-text">
							<h4>Nous travaillons pour créer une meilleure façon</h4>
							<p>Notre Mission est d'établir des Relations de Travail SainesNotre Mission est d'établir des Relations de Travail SainesNotre Mission est d'établir des Relations de Travail Saines.
                                Notre Mission est d'établir des Relations de Travail SainesNotre Mission est d'établir des Relations de Travail SainesNotre Mission est d'établir des Relations de Travail Saines.Notre Mission est d'établir des Relations de Travail SainesNotre Mission est d'établir des Relations de Travail SainesNotre Mission est d'établir des Relations de Travail Saines.
                                Notre Mission est d'établir des Relations de Travail SainesNotre Mission est d'établir des Relations de Travail SainesNotre Mission est d'établir des Relations de Travail Saines.
                            </p>
						</div>
						<p>Notre Mission est d'établir des Relations de Travail SainesNotre Mission est d'établir des Relations de Travail SainesNotre Mission est d'établir des Relations de Travail Saines.</p>
						<div class="portfolio-details-info">
							<div class="single-info-box">
								<h4>Auteur</h4>
								<span>First TIA</span>
							</div>
							<div class="single-info-box">
								<h4>Catégorie</h4>
								<span>Virtual, Technologie</span>
							</div>
							<div class="single-info-box">
								<h4>Date</h4>
								<span>23 Mars 2025</span>
							</div>
							<div class="single-info-box">
								<h4>Partager</h4>
								<ul class="social">
									<li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
									<li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
									<li><a href="#"><i class="fab fa-instagram"></i></a></li>
									<li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
								</ul>
							</div>
							<div class="single-info-box">
								<h4>Aperçu en Direct</h4>
								<a href="#" class="default-btn">Voir<span></span></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End Portfolio Details Section -->
@endsection
