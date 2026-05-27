@extends('frontend.layout.master')

@section('title') {{ $expert->firstname }} {{ $expert->lastname }} @endsection

@section('content')

<!-- Start Page Title Section -->
<div class="page-title-area item-bg1 text-white">
    <div class="d-table">
        <div class="d-table-cell">
            <div class="container">
                <div class="page-title-content text-center">
                    <h2 class="display-5 fw-bold" data-aos="fade-down">À propos de {{ $expert->firstname }}</h2>
                    <ul class="list-inline mt-2">
                        <li class="list-inline-item"><a href="{{ route('experts') }}" class="text-white-50">Experts</a></li>
                        <li class="list-inline-item">{{ $expert->firstname }} {{ $expert->lastname }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Page Title Section -->

<section class="py-5 bg-light">
    <div class="container">
        <div class="row gy-4 align-items-start">


            <!-- Colonne gauche : Photo & Infos -->
            <div class="col-lg-4" data-aos="fade-right">
                <div class="card border-0 shadow rounded-4 p-4 text-center bg-white">
                    <img src="{{ $expert->image ? asset('storage/' . $expert->image) : asset('assets/images/senior.png') }}"
                         alt="Photo de {{ $expert->firstname }}"
                         class="img-fluid rounded-circle mx-auto mb-3 shadow"
                         style="width: 220px; height: 220px; object-fit: cover;">

                    <h4 class="fw-bold">{{ $expert->firstname }} {{ $expert->lastname }}</h4>
                    <p class="text-muted fst-italic">{{ $expert->profession ?? 'Membre Expert' }}</p>

                    <!-- Statistiques -->
                    <div class="row text-center mb-4">
                        <div class="col-6">
                            <div class="bg-light rounded-3 py-3 shadow-sm">
                                <h5 class="fw-bold mb-0 text-primary">{{ $expert->projects_count ?? 0 }}</h5>
                                <small class="text-muted">Projets réalisés</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light rounded-3 py-3 shadow-sm">
                                <h5 class="fw-bold mb-0 text-primary">{{ $expert->articles_count ?? 0 }}</h5>
                                <small class="text-muted">Articles publiés</small>
                            </div>
                        </div>
                        {{-- <div class="col-12">
                            <div class="bg-light rounded-3 py-3 shadow-sm">
                                <h5 class="fw-bold mb-0 text-primary">{{ $expert->experience_years ?? 4 }}</h5>
                                <small class="text-muted">Années d'experience</small>
                            </div>
                        </div> --}}
                    </div>

                    <!-- Actions -->
                    <div class="d-grid gap-2 mt-3">
                        <a href="mailto:{{ $expert->email }}" class="btn btn-primary shadow-sm">
                            <i class="bi bi-envelope-fill me-1"></i> Envoyer un email
                        </a>

                        <a href="tel:{{ $expert->phone }}" class="btn btn-success shadow-sm">
                            <i class="bi bi-telephone-fill me-1"></i> Appeler
                        </a>
                    </div>

                </div>
            </div>

            <!-- Colonne droite : Infos principales -->
            <div class="col-lg-8" data-aos="fade-left">
                <h2 class="text-primary mb-4">Biographie</h2>
                <p class="lead text-dark">{{ $expert->bio }}</p>

                <hr class="my-4">

                <h4 class="fw-semibold mb-3">Compétences</h4>
                <div class="row g-3">
                    @foreach ([
                        ['label' => 'Développement Web', 'icon' => 'code-slash'],
                        ['label' => 'Ecommerce', 'icon' => 'cart'],
                        ['label' => 'Applications Mobiles', 'icon' => 'phone'],
                        ['label' => 'Analyse de Données', 'icon' => 'bar-chart-line'],
                        ['label' => 'Cloud Computing', 'icon' => 'cloud']
                    ] as $skill)
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded shadow-sm border">
                                <i class="bi bi-{{ $skill['icon'] }} text-primary fs-4 me-3"></i>
                                <span class="fw-semibold text-dark">{{ $skill['label'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <hr class="my-4">

                <h4 class="fw-semibold mb-4">Centres d'intérêt</h4>
                <div class="row g-3">
                    @foreach ([
                        ['label' => 'Travail en équipe', 'icon' => 'people-fill', 'color' => 'bg-info'],
                        ['label' => 'Innovation', 'icon' => 'lightbulb-fill', 'color' => 'bg-warning'],
                        ['label' => 'Musique', 'icon' => 'music-note-beamed', 'color' => 'bg-danger'],
                        ['label' => 'Recherche', 'icon' => 'search', 'color' => 'bg-primary'],
                        ['label' => 'Lecture', 'icon' => 'book', 'color' => 'bg-success'],
                        ['label' => 'Vie associative', 'icon' => 'heart-fill', 'color' => 'bg-pink']
                    ] as $interest)
                        <div class="col-6 col-md-4">
                            <div class="card border-0 shadow-sm h-100 hover-shadow transition rounded-4">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <div class="icon-circle {{ $interest['color'] }} text-white d-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px;">
                                        <i class="bi bi-{{ $interest['icon'] }}"></i>
                                    </div>
                                    <span class="fw-semibold text-dark">{{ $interest['label'] }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <hr class="my-5">
                <h4 class="fw-semibold mb-4">Avis & Témoignages</h4>
                <div class="row g-4">
                    @foreach ([
                        ['name' => 'Marie Diallo', 'text' => 'Un professionnel très compétent, à l’écoute et toujours force de proposition.', 'note' => 5],
                        ['name' => 'Fatou Camara', 'text' => 'Sa maîtrise technique et sa disponibilité font de lui un atout dans toute équipe.', 'note' => 5]
                    ] as $testimonial)
                        <div class="col-md-6" data-aos="fade-up">
                            <div class="card border-0 shadow-sm rounded-3 h-100 p-3 bg-white">
                                <div class="mb-2">
                                    @for ($i = 0; $i < 5; $i++)
                                        <i class="bi {{ $i < $testimonial['note'] ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                                    @endfor
                                </div>
                                <p class="text-secondary fst-italic">“{{ $testimonial['text'] }}”</p>
                                <h6 class="fw-bold text-dark mb-0">{{ $testimonial['name'] }}</h6>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>



        </div>
    </div>

    <style>
    .hover-shadow:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .transition {
        transition: all 0.2s ease-in-out;
    }

    .bg-pink {
        background-color: #e83e8c !important;
    }
</style>
</section>

@endsection
