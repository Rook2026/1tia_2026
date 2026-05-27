@extends('frontend.layout.master')
@section('title') Service Détails @endsection
@section('content')
	<!-- Start Page Title Section -->
	<div class="page-title-area item-bg1">
		<div class="d-table">
			<div class="d-table-cell">
				<div class="container">
					<div class="page-title-content">
						<h2>{{ $domain->name }}</h2>
						<ul>
							<li><a href="{{ route('services') }}">Services</a></li>
							<li>Service Détails</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Page Title Section -->

	<!-- Start Services Details Section -->
	<section class="services-details-area section-padding">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 col-md-12">
					<div class="services-details-content">
						{{-- <div class="services-details-image">
							<img src="{{ asset('assets/front/img/services-details-1.jpg') }}" alt="image">
						</div> --}}

						<h3>{{ $domain->name }}</h3>
                        <p>{{ $domain->description }}</p>
                        <div class="features-text">
                            <h4>{{ $domain->latestOpportunity->opportunity }}</h4>
                            @foreach ($domain->experts as $expert)
                                <li><span>{{ $expert->name }}</span></li>
                            @endforeach
                            {{-- <p></p> --}}
                        </div>
					</div>
				</div>
				<div class="col-lg-4 col-md-12">
					<aside class="services-widget">
						<section class="widget widget_categories">
							<h3 class="widget-title">Services Associés</h3>
							<ul>
                                @foreach ($domain->services as $service)
                                    <li> <a >{{ $service->name }}</a></li>
                                    {{-- <li><span>{{ $expert->name }}</span></li> --}}
                                @endforeach
							</ul>
						</section>
						{{-- <section class="widget widget_download_btn">
							<h3 class="widget-title">Profil de la Companie</h3>
							<div class="download-btn-box">
								<a href="#" class="default-btn">Télécharger PDF <span></span></a>
								<a href="#" class="default-btn" >Télécharger Word <span></span></a>
							</div>
						</section> --}}
					</aside>
				</div>
			</div>
		</div>
	</section>
	<!-- End Services Details Section -->
@endsection
