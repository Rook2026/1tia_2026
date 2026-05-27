@extends('frontend.layout.master')
@section('title') Références @endsection
@section('content')
	<!-- Start Page Title Section -->
	<div class="page-title-area">
		<div class="d-table">
			<div class="d-table-cell">
				<div class="container">
					<div class="page-title-content">
						<h2>Réalisations</h2>
						<ul>
							<li><a href="{{ route('home') }}">Home</a></li>
							<li>Réalisations</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Page Title Section -->

	<!-- Start Portfolio Section -->
    <section class="portfolio-area section-padding">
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
                            {{-- <li class="filter" data-filter=".photography">photography</li> --}}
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
                    {{-- <div class="col-lg-4 col-md-6 portfolio-grid-item all photography">
                        <div class="portfolio-item">
							<img src="{{ asset('assets/front/img/portfolio/portfolio-2.jpg') }}" alt="image">
                            <div class="portfolio-content-overlay">
								<p>App Store | Social Media</p>
								<h3><a href="{{ route('project.details') }}">Creative Web Design</a></h3>
								<a class="portfolio-link-icon" href="{{ route('project.details') }}"><i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div> --}}
                    <!-- portfolio-item -->
                    <div class="col-lg-4 col-md-6 portfolio-grid-item all branding webdesign">
                        <div class="portfolio-item">
							<img src="{{ asset('assets/front/img/portfolio/portfolio-3.jpg') }}" alt="image">
                            <div class="portfolio-content-overlay">
								<p>App Store | Social Media</p>
								<h3><a href="{{ route('project.details') }}">Creative Web Design</a></h3>
								<a class="portfolio-link-icon" href="{{ route('project.details') }}"><i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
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
                    {{-- <div class="col-lg-4 col-md-6 portfolio-grid-item all application photography">
                        <div class="portfolio-item">
							<img src="{{ asset('assets/front/img/portfolio/portfolio-6.jpg') }}" alt="image">
                            <div class="portfolio-content-overlay">
								<p>App Store | Social Media</p>
								<h3><a href="{{ route('project.details') }}">Creative Web Design</a></h3>
								<a class="portfolio-link-icon" href="{{ route('project.details') }}"><i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </section>
    <!-- End Portfolio Section -->
@endsection
