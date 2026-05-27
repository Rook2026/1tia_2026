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
    <div class="contact-section section-padding">
		<div class="container">
			<div class="section-title">
				<h6 class="sub-title">Posez vos questions</h6>
				<h2>Contactez-nous</h2>
			</div>
			<div class="row align-items-center px-1">
                    <div class="col-lg-7">
					<div class="contact-form">
						<p class="form-message"></p>
						<form id="contact-form" class="contact-form form" action="{{ route('contact.send') }}" method="POST">
                            @csrf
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
								<div class="col-lg-12 col-md-12 text-end">
									<button type="submit" class="default-btn submit-btn">Envoyer <span></span></button>
								</div>
							</div>
						</form>
					</div>
				</div>

                <div class="col-lg-5">
                    <div class="row">
                        <div class="contact-info-content">
                            <h5>Nos Coordonnées</h5>
                            @foreach ($footerContacts as $contact)
                                @if ($contact->name === 'address')
                                    <i class="fas fa-map-marker-alt me-2"></i>
                                    <p>{{ $contact->value }}</p>
                                @elseif ($contact->name === 'phone')
                                    <i class="fas fa-phone-alt me-2"></i>
                                    <a href="tel:{{ $contact->value }}">{{ $contact->value }}</a>
                                @elseif ($contact->name === 'email')
                                    <i class="fas fa-envelope me-2"></i>
                                    <a href="mailto:{{ $contact->value }}">{{ $contact->value }}</a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
			</div>
		</div>
	</div>
@endsection
