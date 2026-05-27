@extends('errors.layout.master')
@section('title') Page Non Trouvée @endsection
@section('content')
	<!-- Start Error Section -->
	<section class="error-area">
		<div class="d-table">
			<div class="d-table-cell">
				<div class="container">
					<div class="error-content">
						<img src="{{ asset('assets/front/img/404.png') }}" alt="error">
						<h3>Page Non Trouvée</h3>
						<a href="{{ route('home') }}" class="default-btn-one">Retour à l'accueil</a>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End Error Section -->
@endsection
