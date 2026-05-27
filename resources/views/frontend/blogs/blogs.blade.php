@extends('frontend.layout.master')
@section('title') Blog @endsection
@section('content')

	<!-- Start Page Title Section -->
	<div class="page-title-area item-bg1">
		<div class="d-table">
			<div class="d-table-cell">
				<div class="container">
					<div class="page-title-content">
						<h2>Blog</h2>
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a>
							</li>
							<li>Blog</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Page Title Section -->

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
										{{ Str::limit($article->title, 60, '...') }}

                                    </a>
                                </h3>
								<p>{{ Str::limit($article->content, 150, '...') }}</p>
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
@endsection
