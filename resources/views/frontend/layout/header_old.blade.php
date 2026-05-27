<div class="navbar-section">

    <div class="techvio-responsive-nav">
        <div class="container">
            <div class="techvio-responsive-menu">
                <div class="logo">
                    <a href="{{ route('home') }}">
                        <!-- Logo en blanc -->
                        <div class="logo-text-1st white-logo-1st white-logo">TIA</div>
                        <!-- Logo en noir -->
                        <div class="logo-text-1st black-logo-1st black-logo">TIA</div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="techvio-nav">
        <div class="container">
            <nav class="navbar navbar-expand-md navbar-light">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <!-- Logo en blanc -->
                    <div class="logo-text-1st white-logo-1st white-logo">TIA</div>
                    <!-- Logo en noir -->
                    <div class="logo-text-1st black-logo-1st black-logo">TIA</div>
                </a>
                <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a href="{{ route('home') }}" class="nav-link">Accueil</a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('services') }}" class="nav-link">Services</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('blogs') }}" class="nav-link">Blog</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('experts') }}" class="nav-link">Nos Experts</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('about') }}" class="nav-link">À Propos</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('contact') }}" class="nav-link">Contact</a>
                        </li>
                    </ul>
                    <div class="other-option">
                        <a class="default-btn-one" href="#">S'inscrire<span></span></a>
                    </div>
                    <div class="other-option">
                        <a class="default-btn" href="#">Se Connecter<span></span></a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div>
