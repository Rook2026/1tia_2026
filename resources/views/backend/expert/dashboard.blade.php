@extends('backend.expert.layout.master')
@section('title') Dashboard @endsection
@section('content')
<div class="card border-0 bg-nightblue">
    <div class="card-body d-flex align-items-center justify-content-between flex-wrap pb-1">
        <div class="d-flex align-items-center mb-3">
            <span class="avatar avatar-xl flex-shrink-0">
                <img src="{{ $expert->image ? asset('storage/' . $expert->image) : asset('assets/images/dev.png') }}" class="rounded-circle" alt="img">
            </span>
            <div class="ms-3">
                <h3 class="mb-2 text-white">Bonjour, {{ session('expert.firstname') }} !
                    {{-- <a href="javascript:void(0);" class="edit-icon"><i class="ti ti-edit fs-14"></i></a> --}}
                </h3>
                {{-- <p>You have <span class="text-primary text-decoration-underline">21</span> Pending Approvals & <span class="text-primary text-decoration-underline">14</span> Leave Requests</p> --}}
            </div>
        </div>
        <div class="d-flex align-items-center flex-wrap mb-1">
            <a href="{{ route('expert.projects') }}" class="btn btn-secondary btn-md me-2 mb-2" >
                {{-- <i class="ti ti-square-rounded-plus me-1"></i> --}}
                Mes Projets
            </a>
            <a href="{{ route('expert.articles') }}" class="btn btn-primary btn-md mb-2" >
                {{-- <i class="ti ti-square-rounded-plus me-1"></i> --}}
                Mes Articles
            </a>
        </div>
    </div>
</div>

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card position-relative">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar avatar-md br-10 icon-rotate bg-primary flex-shrink-0">
                            <span class="d-flex align-items-center"><i class="ti ti-folder text-white fs-16"></i></span>
                        </div>
                        <div class="ms-3">
                            <p class="fw-medium text-truncate mb-1">Projets</p>
                            <h5>{{ $dashboardData['projects']['data']['total'] }}</h5>
                        </div>
                    </div>
                    <div class="progress progress-xs mb-2">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $dashboardData['projects']['data']['completedProjectsPercent'] }}%"></div>
                    </div>
                    <span class="position-absolute top-0 end-0"><img src="{{ asset('assets/back/img/bg/card-bg-04.png') }}" alt="Img"></span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card position-relative">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar avatar-md br-10 icon-rotate bg-secondary flex-shrink-0">
                            <span class="d-flex align-items-center"><i class="ti ti-news text-white fs-16"></i></span>
                        </div>
                        <div class="ms-3">
                            <p class="fw-medium text-truncate mb-1">Articles</p>
                            <h5>{{ $dashboardData['articles']['total'] }}</h5>
                        </div>
                    </div>
                    <div class="progress progress-xs mb-2">
                        <div class="progress-bar bg-secondary" role="progressbar" style="width: {{ $dashboardData['articles']['publishedPercent'] }}%"></div>
                    </div>
                    <span class="position-absolute top-0 end-0"><img src="{{ asset('assets/back/img/bg/card-bg-04.png') }}" alt="Img"></span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card position-relative">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar avatar-md br-10 icon-rotate bg-danger flex-shrink-0">
                            <span class="d-flex align-items-center"><i class="ti ti-users-group text-white fs-16"></i></span>
                        </div>
                        <div class="ms-3">
                            <p class="fw-medium text-truncate mb-1">Équipes</p>
                            <h5>{{ $dashboardData['teams']['total'] }}</h5>
                        </div>
                    </div>
                    <div class="progress progress-xs mb-2">
                        <div class="progress-bar bg-pink" role="progressbar" style="width: {{ $dashboardData['teams']['completedTeamsPercentage'] }}%"></div>
                    </div>
                    <span class="position-absolute top-0 end-0"><img src="{{ asset('assets/back/img/bg/card-bg-04.png') }}" alt="Img"></span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card position-relative">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar avatar-md br-10 icon-rotate bg-purple flex-shrink-0">
                            <span class="d-flex align-items-center"><i class="ti ti-star text-white fs-16"></i></span>
                        </div>
                        <div class="ms-3">
                            <p class="fw-medium text-truncate mb-1">Évaluations</p>
                            <h5>{{ $dashboardData['reviews']['combined'] }}</h5>
                        </div>
                    </div>
                    <div class="progress progress-xs mb-2">
                        <div class="progress-bar bg-purple" role="progressbar" style="width: {{ $dashboardData['reviews']['combined'] * 20 }}%"></div>
                    </div>
                    <span class="position-absolute top-0 end-0"><img src="{{ asset('assets/back/img/bg/card-bg-04.png') }}" alt="Img"></span>
                </div>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-xl-12 d-flex">
            <div class="card flex-fill">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                    <h5>Projets Remportés</h5>
                    <div class="d-flex align-items-center">
                        <div>
                            <a href="{{ route('expert.projects') }}" class="btn btn-md btn-primary px-3">Voir tout</a>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-nowrap dashboard-table mb-0">
                            <thead>
                                <tr>
                                    <th>Assigné à</th>
                                    <th>Titre</th>
                                    <th>Status</th>
                                    <th>Commentaire</th>
                                    <th>Attribué le</th>
                                    <th>Délai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($dashboardData['projects']['projects']->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-center">Aucun projet remporté.</td>
                                    </tr>
                                @else
                                    @foreach ($dashboardData['projects']['projects'] as $project)
                                        @php
                                            $project = $project->project;
                                        @endphp
                                        @foreach ($project->assignments as $assignment)
                                            <tr>
                                                <td>
                                                    <h6 class="fw-medium">
                                                            @if ($assignment->team_id)
                                                                {{ $assignment->team->name }}
                                                            @elseif ($assignment->expert_id)
                                                            <a href="{{ route('expert.collaborator.details', ['expert' => $assignment->expert]) }}">
                                                                {{ $assignment->expert->firstname }} {{ $assignment->expert->lastname }}
                                                            </a>
                                                            @endif
                                                    </h6>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <div class="ms-2">
                                                            <h6 class="fw-medium"><a href="{{ route('expert.project.details', ['project' => $project]) }}">{{ Str::limit($project->title, 30) }}</a></h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge d-inline-flex align-items-center {{ $project->statusLabel['class'] }}">
                                                        {{ $project->statusLabel['text'] }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @php
                                                        $lastStatus = $project->latestStatus;
                                                    @endphp
                                                    {{ $lastStatus ? Str::limit($lastStatus->comment, 30) : 'Pas de commentaire' }}
                                                </td>

                                                <td>{{ \Carbon\Carbon::parse($assignment->created_at)->format('d/m/Y') }}</td>
                                                <td>{{ \Carbon\Carbon::parse($assignment->deadline)->format('d/m/Y') }}</td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6 d-flex">
            <div class="card flex-fill">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <h5>Membres d'équipe</h5>
                        <div>
                            <a href="{{ route('expert.teams') }}" class="btn btn-sm btn-primary px-3">Mes Équipes</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if (!empty($dashboardData['teams']['lastTeam']))
                        @if ($dashboardData['teams']['lastTeam']->experts->count())
                            @foreach ($dashboardData['teams']['lastTeam']->experts as $expert)
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <div class="d-flex align-items-center">
                                        <a href="javascript:void(0);" class="avatar flex-shrink-0">
                                            {{-- <img src="{{ asset('assets/images/dev.png') }}" class="rounded-circle border border-2" alt="img"> --}}
                                            <img src="{{ $expert->image ? asset('storage/' . $expert->image) : asset('assets/images/dev.png') }}" alt="team" class="rounded-circle border border-2">

                                        </a>
                                        <div class="ms-2">
                                            <h6 class="fs-14 fw-medium text-truncate mb-1">
                                                <a href="#">{{ $expert->firstname }} {{ $expert->lastname }}</a>
                                            </h6>
                                            <p class="fs-13">{{ $expert->profession ?? 'Non défini' }} -
                                                @if ($dashboardData['teams']['lastTeam']->leader_id == $expert->id)
                                                    Chef d'équipe
                                                @else
                                                    Membre
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <a href="tel:{{ $expert->phone }}" class="btn btn-light btn-icon btn-sm me-2">
                                            <i class="ti ti-phone fs-16"></i>
                                        </a>
                                        <a href="mailto:{{ $expert->email }}" class="btn btn-light btn-icon btn-sm me-2">
                                            <i class="ti ti-mail-bolt fs-16"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-center text-muted">Aucun membre dans cette équipe.</p>
                        @endif
                    @else
                        <div class="text-center p-4">
                            <img src="{{ asset('assets/images/empty.png') }}" alt="Pas d'équipe" width="150">
                            <p class="text-muted mt-3">Vous n'appartenez à aucune équipe.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-6 d-flex">
            <div class="card flex-fill">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                        <h5>Mes Statistiques</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div id="donut-chart-2"></div>
                    <div>
                        <h6 class="mb-3">Mes Projets</h6>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <p class="f-13 mb-0"><i class="ti ti-circle-filled text-secondary me-1"></i>En Attente</p>
                            <p class="f-13 fw-medium text-gray-9">{{ $dashboardData['projects']['data']['pendingProjectsPercent'] }}%</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <p class="f-13 mb-0"><i class="ti ti-circle-filled text-warning me-1"></i>En Cours</p>
                            <p class="f-13 fw-medium text-gray-9">{{ $dashboardData['projects']['data']['inProgressProjectsPercent'] }}%</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <p class="f-13 mb-0"><i class="ti ti-circle-filled text-success me-1"></i>Terminés</p>
                            <p class="f-13 fw-medium text-gray-9">{{ $dashboardData['projects']['data']['completedProjectsPercent'] }}%</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <p class="f-13 mb-0"><i class="ti ti-circle-filled text-purple me-1"></i>En Retard</p>
                            <p class="f-13 fw-medium text-gray-9">{{ $dashboardData['projects']['data']['overdueProjectsPercent'] }}%</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <p class="f-13 mb-0"><i class="ti ti-circle-filled text-danger me-1"></i>Rejetés</p>
                            <p class="f-13 fw-medium text-gray-9">{{ $dashboardData['projects']['data']['rejectedProjectsPercent'] }}%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6 d-flex">
            <div class="card position-relative flex-fill">
                <div class="card-header bg-dark">
                    <div class="d-flex align-items-center">
                        <span class="avatar avatar-lg avatar-rounded border border-white border-2 flex-shrink-0 me-2">
                            <img src="{{ $expert->image ? asset('storage/' . $expert->image) : asset('assets/images/dev.png') }}" alt="Img">
                        </span>
                        <div>
                            <h5 class="text-white mb-1">{{ $expert->firstname }} {{ $expert->lastname }}</h5>
                            <div class="d-flex align-items-center">
                            <p class="text-white fs-12 mb-0">{{ $expert->profession ?? 'Non defini' }}</p>
                            <span class="mx-1"><i class="ti ti-point-filled text-primary"></i></span>
                            <p class="fs-12">{{ strtoupper($expert->level) ?? 'Non defini' }}</p>
                        </div>
                        </div>
                    </div>
                    {{-- <a href="#" class="btn btn-icon btn-sm text-white rounded-circle edit-top"><i class="ti ti-edit"></i></a> --}}
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <span class="d-block mb-1 fs-13">Numéro de téléphone</span>
                        <p class="text-gray-9">{{ $expert->phone }}</p>
                    </div>
                    <div class="mb-3">
                        <span class="d-block mb-1 fs-13">Pays de résidence</span>
                        <p class="text-gray-9">{{ $expert->country ?? 'Pays non renseigné' }}</p>
                    </div>
                    <div class="mb-3">
                        <span class="d-block mb-1 fs-13">Adresse Email</span>
                        <p class="text-gray-9">{{ $expert->email }}</p>
                    </div>
                    {{-- <div class="mb-3">
                        <span class="d-block mb-1 fs-13">Genre</span>
                        <p class="text-gray-9">{{ $expert->gender ?? 'Non defini' }}</p>
                    </div> --}}
                    <div>
                        <span class="d-block mb-1 fs-13">Rejoint le</span>
                        <p class="text-gray-9">
                            {{ $expert->created_at ? $expert->created_at->format('d M Y à H:i') : 'Date non disponible' }}
                        </p>
                    </div>
                    <div class="mb-3">
                        <span class="d-block mb-1 fs-13 mt-3">Status</span>
                        <p class="d-inline-block fs-16 fw-bold
                            @switch($expert->status)
                                @case(0)
                                    bg-light text-muted font-weight-bold px-3 py-1 rounded
                                    @break
                                @case(1)
                                    bg-success text-white font-weight-bold px-3 py-1 rounded
                                    @break
                                @case(2)
                                    bg-danger text-white font-weight-bold px-3 py-1 rounded
                                    @break
                                @default
                                    bg-secondary text-white font-weight-bold px-3 py-1 rounded
                            @endswitch
                        ">
                            @switch($expert->status)
                                @case(0)
                                    Inactif
                                    @break
                                @case(1)
                                    Actif
                                    @break
                                @case(2)
                                    Banni
                                    @break
                                @default
                                    Statut inconnu
                            @endswitch
                        </p>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-xl-6 d-flex">
            <div class="card flex-fill">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                        <h5>Mes Derniers Articles</h5>
                        <div>
                            <a href="{{ route('expert.articles') }}" class="btn btn-sm btn-primary px-3">Voir tout</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div>
                        @php
                            $articles = $dashboardData['articles']['list'];
                        @endphp
                        @if($articles->isEmpty())
                        <div class="text-center p-4">
                            <img src="{{ asset('assets/images/empty.png') }}" alt="Pas d'équipe" width="150">
                            <p>Vous n'avez encore publié aucun article.</p>
                        </div>
                        @else
                            @foreach ($articles as $article)
                                @php
                                    // Tableau des couleurs possibles pour border et background
                                    $borderClasses = ['border-primary', 'border-info', 'border-success', 'border-danger', 'border-dark'];
                                    $bgClasses = ['bg-primary', 'bg-info', 'bg-success', 'bg-danger', 'bg-dark'];

                                    // Choisir un index aléatoire pour appliquer une couleur dynamique
                                    $randomBorder = $borderClasses[array_rand($borderClasses)];
                                    $randomBg = $bgClasses[array_rand($bgClasses)];
                                @endphp

                                <div class="border border-dashed bg-body-secondary rounded p-2 mb-2">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <!-- Bordure dynamique -->
                                            <span class="d-block border border-3 h-12 {{ $randomBorder }} rounded-5 me-2" style="height: 50px;"></span>
                                            <div>
                                                <h6 class="fw-medium mb-1">{{ Str::limit($article->title, 100) }}</h6>
                                                <p>
                                                    Créé le: {{ \Carbon\Carbon::parse($article->created_at)->format('d/m/Y') }} -
                                                    Publié le: {{ \Carbon\Carbon::parse($article->published_at)->format('d/m/Y') }} -
                                                    Mis à jour le: {{ \Carbon\Carbon::parse($article->updated_at)->format('d/m/Y') }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <!-- Cercle plein avec bordure dynamique et nombre à l'intérieur -->
                                            <div class="circle-border {{ $randomBg }} d-flex justify-content-center align-items-center"
                                                style="width: 40px; height: 40px; border-radius: 50%; font-size: 14px;">
                                                <div class=" text-black text-bold circle-border bg-body d-flex justify-content-center align-items-center"
                                                    style="width: 37px; height: 37px; border-radius: 50%; font-size: 14px; font-weight: 600">
                                                    {{ $article->views()->count() }}
                                                </div>
                                            </div>
                                            <span class="ms-2">Vues</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>



    <script>
        window.chartLabels = ['En Attente', 'En Cours', 'Terminés', 'En Retard', 'Rejetés'];
        window.chartData = {!! json_encode([
            $dashboardData['projects']['data']['pendingProjects'] ?? 0,
            $dashboardData['projects']['data']['inProgressProjects'] ?? 0,
            $dashboardData['projects']['data']['completedProjects'] ?? 0,
            $dashboardData['projects']['data']['overdueProjects'] ?? 0,
            $dashboardData['projects']['data']['rejectedProjects'] ?? 0
        ]) !!};
        window.chartDatasetLabel = {!! json_encode($dashboardData['projects']['data']['total'] ?? 0) !!};
    </script>

@endsection

