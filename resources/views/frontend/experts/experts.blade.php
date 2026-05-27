@extends('frontend.layout.master')
@section('title') Nos Experts @endsection
@section('content')
	<!-- Start Page Title Section -->
	<div class="page-title-area item-bg1">
		<div class="d-table">
			<div class="d-table-cell">
				<div class="container">
					<div class="page-title-content">
						<h2>Membres de l'Équipe</h2>
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a>
							<li>Équipe d'Experts</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Page Title Section -->

	<section class="team-area section-padding">
		<div class="container">
			<div class="row">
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

                {{-- @foreach ($experts as $expert)
                    <div class="col-lg-3 col-md-4">
                        <div class="single-team-box">
                            <div class="team-image">
                                <img class="mx-auto d-block" style="width: 250px; height: 250px; object-fit: cover;" src="{{ $expert->image ? asset('storage/' . $expert->image) : asset('assets/images/senior.png') }}" alt="team">
                            </div>
                            <div class="team-info">
                                <h3>{{ $expert->firstname }} {{ $expert->lastname }}</h3>
                                <span>{{ $expert->profession ?? 'Membre' }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach --}}
			</div>
		</div>
	</section>
@endsection

