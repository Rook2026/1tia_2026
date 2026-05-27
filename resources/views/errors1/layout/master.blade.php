<!doctype html>
<html lang="fr">
<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Title -->
    <title>@yield('title') | FIRST TIA</title>
	<!-- Google Fonts -->
	<link href="https://fonts.googleapis.com/css2?family=Dosis:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
	<!-- Favicon -->
	<link rel="icon" type="image/png" href="{{ asset('assets/front/img/favicon.png') }}">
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
    @yield('content')
    @include('errors.layout.scripts')
</body>
</html>

