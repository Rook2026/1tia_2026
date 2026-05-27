<!doctype html>
<html lang="fr">
<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="First TIA est une plateforme innovante qui connecte les experts, les entreprises et les équipes pour collaborer efficacement sur des projets ambitieux. Découvrez un écosystème professionnel performant.">
    <meta name="keywords" content="First TIA, plateforme de collaboration, réseau d'experts, gestion de projets, talents professionnels, entreprises, équipes, innovation, expertise, communauté professionnelle">
    <meta name="author" content="First TIA">
    @yield('meta')


	<!-- Title -->
    <title>@yield('title') | FIRST TIA</title>
	<!-- Google Fonts -->
	<link href="https://fonts.googleapis.com/css2?family=Dosis:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
	<!-- Favicon -->
	<link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">
	<!-- Bootstrap Min CSS -->
	<link rel="stylesheet" href="{{ asset('assets/front/css/bootstrap.min.css') }}">
	<!-- Animate Min CSS -->
	<link rel="stylesheet" href="{{ asset('assets/front/css/animate.min.css') }}">
	<!-- FlatIcon CSS -->
	<link rel="stylesheet" href="{{ asset('assets/front/css/flaticon.css') }}">
	<!-- Font Awesome Min CSS -->
	<link rel="stylesheet" href="{{ asset('assets/front/css/fontawesome.min.css') }}">
	<!-- Bootstrap Icon CSS -->
	<link rel="stylesheet" href="{{ asset('assets/front/css/bootstrap-icons.css') }}">
	<!-- Mean Menu CSS -->
	<link rel="stylesheet" href="{{ asset('assets/front/css/meanmenu.css') }}">
	<!-- Magnific Popup Min CSS -->
	<link rel="stylesheet" href="{{ asset('assets/front/css/magnific-popup.min.css') }}">
	<!-- Swiper Min CSS -->
	<link rel="stylesheet" href="{{ asset('assets/front/css/swiper.min.css') }}">
	<!-- Owl Carousel Min CSS -->
	<link rel="stylesheet" href="{{ asset('assets/front/css/owl.carousel.min.css') }}">
	<!-- Style CSS -->
	<link rel="stylesheet" href="{{ asset('assets/front/css/style.css') }}">
	<!-- Responsive CSS -->
	<link rel="stylesheet" href="{{ asset('assets/front/css/responsive.css') }}">

     <!-- Toastr CSS -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- Tailwind CDN -->
        {{-- <script src="https://cdn.tailwindcss.com"></script> --}}

    <style>
        .highlighted-quote {
            font-size: 2rem;
            font-weight: 500;
            border-left: 4px solid #057404;
            padding-left: 15px;
            text-align: left;
        }
        .expert-box {
            background-color: #f1f1f1;
            padding: 15px 20px;
            border-radius: 8px;
            font-size: 1.1rem;
            color: #333;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            text-align: center;
        }
    </style>
</head>
<body>

	<!-- Start Preloader Section -->
	<div class="preloader">
		<div class="loader">
			<div class="shadow"></div>
			<div class="box"></div>
		</div>
	</div>
	<!-- End Preloader Section -->
    @include('frontend.layout.logo')
    @include('frontend.layout.header1')
    @yield('content')
    @include('frontend.layout.footer')
    <!-- Start Go Top Section -->
	<div class="go-top">
		<i class="fas fa-chevron-up"></i>
		<i class="fas fa-chevron-up"></i>
	</div>
	<!-- End Go Top Section -->
    @include('frontend.layout.scripts')
</body>
</html>

