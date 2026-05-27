@extends('frontend.layout.master')
@section('title') Contact @endsection
@section('content')
	<!-- Start Page Title Section -->
	<div class="page-title-area">
		<div class="d-table">
			<div class="d-table-cell">
				<div class="container">
					<div class="page-title-content">
						<h2>Contact</h2>
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a>
							</li>
							<li>Contact</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Page Title Section -->

	<!-- Start Contact Section -->
	<div class="contact-section section-padding">
		<div class="container">
			<div class="section-title">
				<h6 class="sub-title">Posez vos questions</h6>
				<h2>Contactez-nous</h2>
			</div>
			<div class="row align-items-center">
				<div class="col-lg-10 offset-lg-1">
					<div class="contact-form">
						<p class="form-message"></p>
						<form id="contact-form" class="contact-form form" action="phpmails.php" method="POST">
							<div class="row">
								<div class="col-lg-6 col-md-6">
									<div class="form-group">
										<input type="text" name="name" id="name" class="form-control" required placeholder="Votre Nom">
									</div>
								</div>
								<div class="col-lg-6 col-md-6">
									<div class="form-group">
										<input type="email" name="email" id="email" class="form-control" required placeholder="Votre Email">
									</div>
								</div>
								<div class="col-lg-6 col-md-6">
									<div class="form-group">
										<input type="text" name="phone" id="phone" required class="form-control" placeholder="Votre Téléphone">
									</div>
								</div>
								<div class="col-lg-6 col-md-6">
									<div class="form-group">
										<input type="text" name="subject" id="subject" class="form-control" required placeholder="Le sujet de votre message">
									</div>
								</div>
								<div class="col-lg-12 col-md-12">
									<div class="form-group">
										<textarea name="message" class="form-control" id="message" cols="30" rows="6" required placeholder="Votre Message"></textarea>
									</div>
								</div>
								<div class="col-lg-12 col-md-12">
									<button type="submit" class="default-btn submit-btn">Envoyer <span></span></button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Contact Section -->

	<!-- Start Contact Info Section -->
	<section class="contact-info-wrapper bg-grey">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="section-title">
						<h6 class="sub-title">Nous Trouver</h6>
						<h2>Contact Info</h2>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="contact-info-content">
						<h5>Agence 1</h5>
						<p>Agence 1 Détails: 99327 Cotonou Bénin</p>
						<a href="tel:12345678">+229 01 xxxxxxxx</a>
						<a href="mailto:support@first-tia.com">support@first-tia.com</a>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="contact-info-content">
						<h5>Agence 2</h5>
						<p>Agence 2 Détails: 99327 Cotonou Bénin</p>
						<a href="tel:12345678">+229 01 xxxxxxxx</a>
						<a href="mailto:support@first-tia.com">support@first-tia.com</a>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="contact-info-content">
						<h5>Agence 3</h5>
						<p>Agence 3 Détails: 99327 Cotonou Bénin</p>
						<a href="tel:12345678">+229 01 xxxxxxxx</a>
						<a href="mailto:support@first-tia.com">support@first-tia.com</a>
					</div>
				</div>
			</div>
		</div>
    </section>
	<!-- End Contact Info Section -->
@endsection
