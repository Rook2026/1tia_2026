@extends('backend.admin.layout.master')
@section('title') Dashboard @endsection
@section('content')

    <!-- Welcome Wrap -->
    <div class="welcome-wrap mb-4">
        <div class=" d-flex align-items-center justify-content-between flex-wrap">
            <div class="mb-3">
                <h2 class="mb-1 text-white">Bienvenue à bord, {{ session('admin.firstname') }} !</h2>
            </div>
            <div class="d-flex align-items-center flex-wrap mb-1">
                <a href="#" data-bs-toggle="modal" data-bs-target="#add_project" class="btn btn-dark btn-md me-2 mb-2"><i class="ti ti-circle-plus me-2"></i>Ajouter un projet</a>
                {{-- <a href="{{ route('admin.clients') }}" class="btn btn-dark btn-md me-2 mb-2">Projets en Cours</a> --}}
                <a href="#" data-bs-toggle="modal" data-bs-target="#assign_project" class="btn btn-light btn-md mb-2"><i class="ti ti-briefcase me-2"></i>Attribuer un projet</a>
                {{-- <a href="{{ route('admin.articles') }}" class="btn btn-light btn-md mb-2">Publications des Experts</a> --}}
            </div>
        </div>
        <div class="welcome-bg">
            <img src="{{ asset('assets/back/img/bg/welcome-bg-02.svg') }}" alt="img" class="welcome-bg-01">
            <img src="{{ asset('assets/back/img/bg/welcome-bg-03.svg') }}" alt="img" class="welcome-bg-02">
            <img src="{{ asset('assets/back/img/bg/welcome-bg-01.svg') }}" alt="img" class="welcome-bg-03">
        </div>
    </div>
    <!-- /Welcome Wrap -->

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card flex-fill">
                <div class="card-body">
                    <span class="avatar rounded-circle bg-secondary mb-2">
                        <i class="ti ti-browser fs-16"></i>
                    </span>
                    <h6 class="fs-13 fw-medium text-default mb-1">Total des Projets</h6>
                    @if ($totalProjects > 0)
                        <h3 class="mb-3">{{ $inProgressProjects }} sur {{ $totalProjects }}
                            <span class="fs-12 fw-medium text-success"><i class="fa-solid fa-check-circle me-1"></i>Terminés</span>
                        </h3>
                        <a href="{{ route('admin.projects') }}" class="link-default">Voir Tout</a>
                    @else
                        <h3 class="mb-3">
                            <span class="fs-12 fw-medium text-danger"><i class="fa-solid fa-ban me-1"></i>0 Projets</span>
                        </h3>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card flex-fill">
                <div class="card-body">
                    <span class="avatar rounded-circle bg-info mb-2">
                        <i class="ti ti-users-group fs-16"></i>
                    </span>
                    <h6 class="fs-13 fw-medium text-default mb-1">Total des Clients</h6>
                    @if ($totalClients > 0)
                    <h3 class="mb-3">{{ $activeClients }} sur {{ $totalClients }}
                        <span class="fs-12 fw-medium text-success"><i class="fa-solid fa-user-check me-1"></i> Actifs</span></h3>
                    <a href="{{ route('admin.clients') }}" class="link-default">Voir Tout</a>
                    @else
                        <h3 class="mb-3">
                            <span class="fs-12 fw-medium text-danger"><i class="fa-solid fa-ban me-1"></i>0 Clients</span>
                        </h3>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card flex-fill">
                <div class="card-body">
                    <span class="avatar rounded-circle bg-pink mb-2">
                        <i class="ti ti-checklist fs-16"></i>
                    </span>
                    <h6 class="fs-13 fw-medium text-default mb-1">Total des Articles</h6>
                    @if ($totalArticles > 0)
                    <h3 class="mb-3">{{ $publishedArticles }} sur {{ $totalArticles }}
                        <span class="fs-12 fw-medium text-success"><i class="ti ti-calendar-share fs-16"></i>Publiés</span></h3>
                    <a href="{{ route('admin.articles') }}" class="link-default">Voir Tout</a>
                    @else
                        <h3 class="mb-3">
                            <span class="fs-12 fw-medium text-danger"><i class="fa-solid fa-ban me-1"></i>0 Articles</span>
                        </h3>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card flex-fill">
                <div class="card-body">
                    <span class="avatar rounded-circle bg-purple mb-2">
                        <i class="ti ti-user-check fs-16"></i>
                    </span>
                    <h6 class="fs-13 fw-medium text-default mb-1">Experts</h6>
                    @if ($totalExperts > 0)
                    <h3 class="mb-3">{{ $activeExperts }} sur {{ $totalExperts }}
                        <span class="fs-12 fw-medium text-success me-1"><i class="fa-solid fa-user-alt me-1"></i> Actifs</span>
                    </h3>
                    <a href="{{ route('admin.experts') }}" class="link-default">Voir Tout</a>
                    @else
                        <h3 class="mb-3">
                            <span class="fs-12 fw-medium text-danger"><i class="fa-solid fa-ban me-1"></i>0 Experts</span>
                        </h3>
                    @endif
                </div>
            </div>
        </div>
        {{-- <div class="col-md-3 d-flex">
            <div class="card flex-fill">
                <div class="card-body">
                    <span class="avatar rounded-circle bg-danger mb-2">
                        <i class="ti ti-browser fs-16"></i>
                    </span>
                    <h6 class="fs-13 fw-medium text-default mb-1">Profit This Week</h6>
                    <h3 class="mb-3">$5,544 <span class="fs-12 fw-medium text-success"><i class="fa-solid fa-caret-up me-1"></i>+2.1%</span></h3>
                    <a href="purchase-transaction.html" class="link-default">Voir Tout</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 d-flex">
            <div class="card flex-fill">
                <div class="card-body">
                    <span class="avatar rounded-circle bg-success mb-2">
                        <i class="ti ti-users-group fs-16"></i>
                    </span>
                    <h6 class="fs-13 fw-medium text-default mb-1">Job Applicants</h6>
                    <h3 class="mb-3">98 <span class="fs-12 fw-medium text-success"><i class="fa-solid fa-caret-up me-1"></i>+2.1%</span></h3>
                    <a href="job-list.html" class="link-default">Voir Tout</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 d-flex">
            <div class="card flex-fill">
                <div class="card-body">
                    <span class="avatar rounded-circle bg-dark mb-2">
                        <i class="ti ti-user-star fs-16"></i>
                    </span>
                    <h6 class="fs-13 fw-medium text-default mb-1">New Hire</h6>
                    <h3 class="mb-3">45/48 <span class="fs-12 fw-medium text-danger"><i class="fa-solid fa-caret-down me-1"></i>-11.2%</span></h3>
                    <a href="candidates.html" class="link-default">Voir Tout</a>
                </div>
            </div>
        </div> --}}
    </div>

    <div class="row">
        @if ($experts->count() > 0)
            <!-- Jobs Applicants -->
            <div class="col-xl-12 d-flex">
                <div class="card flex-fill">
                    <div class="card-header pb-2 d-flex align-items-center justify-content-between flex-wrap">
                        <h5 class="mb-2">Experts</h5>
                        <a href="{{ route('admin.experts') }}" class="btn btn-primary btn-md mb-2">
                             <i class="ti ti-loader-3 me-1"></i>Voir Tout</a>
                    </div>
                    <div class="card-body">
                        <ul class="nav nav-tabs tab-style-1 nav-justified d-sm-flex d-block p-0 mb-4" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link fw-medium" data-bs-toggle="tab" data-bs-target="#openings" aria-current="page" href="#openings" aria-selected="true" role="tab">Juniors</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link fw-medium active" data-bs-toggle="tab" data-bs-target="#applicants" href="#applicants" aria-selected="false" role="tab">Seniors</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade" id="openings">
                                @foreach ($experts as $expert)
                                    @if ($expert->level === 'junior')
                                        <div class="d-flex align-items-center justify-content-between mb-4">
                                            <div class="d-flex align-items-center">
                                                <a href="{{ route('admin.expert.details', ['expert' => $expert]) }}" class="avatar overflow-hidden flex-shrink-0">
                                                    <img src="{{ asset('/assets/images/dev.png') }}" class="img-fluid rounded-circle" alt="img">
                                                </a>
                                                <div class="ms-2 overflow-hidden">
                                                    <p class="text-dark fw-medium text-truncate mb-0">
                                                        <a href="{{ route('admin.expert.details', ['expert' => $expert]) }}">{{ $expert->firstname }} {{ $expert->lastname }}</a>
                                                    </p>
                                                    <span class="fs-13 d-inline-flex align-items-center">
                                                        <i class="ti ti-mail fs-13 mx-2 text-success"></i> {{ $expert->email }}
                                                        {{-- <i class="ti ti-phone fs-13 mx-2 text-primary"></i>{{ $expert->phone }} --}}
                                                    </span>
                                                </div>
                                            </div>
                                            <span class="badge badge-info badge-md">{{ $expert->profession }}</span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            <div class="tab-pane fade show active" id="applicants">
                                @foreach ($experts as $expert)
                                    @if (in_array(strtolower($expert->level), ['expert', 'senior']))
                                        <div class="d-flex align-items-center justify-content-between mb-4">
                                            <div class="d-flex align-items-center">
                                                <a href="{{ route('admin.expert.details', ['expert' => $expert]) }}" class="avatar overflow-hidden flex-shrink-0">
                                                    <img src="{{ asset('/assets/images/dev.png') }}" class="img-fluid rounded-circle" alt="img">
                                                </a>
                                                <div class="ms-2 overflow-hidden">
                                                    <p class="text-dark fw-medium text-truncate mb-0">
                                                        <a href="{{ route('admin.expert.details', ['expert' => $expert]) }}">{{ $expert->firstname }} {{ $expert->lastname }}</a>
                                                    </p>
                                                    <span class="fs-13 d-inline-flex align-items-center">
                                                        <i class="ti ti-mail fs-13 mx-2 text-success"></i> {{ $expert->email }}
                                                        {{-- <i class="ti ti-phone fs-13 mx-2 text-primary"></i>{{ $expert->phone }} --}}
                                                    </span>
                                                </div>
                                            </div>
                                            <span class="badge badge-info badge-md">{{ $expert->profession }}</span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Jobs Applicants -->
        @endif

        @if ($teams->count() > 0)
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Équipes
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table text-nowrap">
                                    <thead>
                                        <tr>

                                            <th scope="col">Nom</th>
                                            <th scope="col">Status</th>
                                            {{-- <th scope="col">Catégorie</th> --}}
                                            <th scope="col">Chef d'équipe</th>
                                            <th scope="col">Gmail</th>
                                            <th scope="col">Membres</th>
                                            {{-- <th scope="col">Productivité</th> --}}
                                            {{-- <th scope="col">Action</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($teams as $team)
                                            <tr>
                                                <td>{{ $team->name }}</td>
                                                <td>
                                                    @if($team->status == 1)
                                                        <span class="badge bg-soft-success">Actif</span>
                                                    @else
                                                        <span class="badge bg-soft-primary">Inactif</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="avatar avatar-xs me-2 online avatar-rounded">
                                                            <img src="{{ asset('/assets/images/dev.png') }}" alt="img">
                                                        </span>{{ $team->leader->firstname }} {{ $team->leader->lastname }}
                                                    </div>
                                                </td>
                                                <td>{{ $team->leader->email }}</td>
                                                <td>
                                                    @if ($team->experts->count() > 0)
                                                    <div class="avatar-list-stacked avatar-group-sm">
                                                        @foreach ($team->experts as $expert)
                                                            @if ($expert->id !== $team->leader_id)
                                                                <span class="avatar avatar-rounded">
                                                                    <img class="border border-white" src="{{ asset('/assets/images/dev.png') }}" alt="img">
                                                                </span>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                    @else
                                                        <span>Équipe vide</span>
                                                    @endif
                                                </td>
                                                {{-- <td>
                                                    <div class="progress progress-xs">
                                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 52%" aria-valuenow="52" aria-valuemin="0" aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                </td> --}}
                                                {{-- <td>
                                                    <div class="hstack gap-2 fs-15">
                                                        <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-success"><i
                                                                class="feather-download"></i></a>
                                                        <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-info"><i
                                                                class="feather-edit"></i></a>
                                                    </div>
                                                </td> --}}
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Projects -->
        @if ($projects->count() > 0)
        <div class="row">
            <div class="col-xl-12 d-flex">
                <div class="card flex-fill">
                    <div class="card-header pb-2 d-flex align-items-center justify-content-between flex-wrap">
                        <h5 class="mb-2">Récents Projets</h5>
                        <a href="{{ route('admin.projects') }}" class="btn btn-primary btn-md mb-2">
                            <i class="ti ti-loader-3 me-1"></i>Voir Tout
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nom</th>
                                        <th>Équipe/Expert</th>
                                        <th>Client</th>
                                        <th>Délai</th>
                                        <th>Priorité</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($projects->display as $project)
                                        <tr>
                                            <td><a href="{{ route('admin.project.details', ['project' => $project]) }}" class="link-default">PR{{ str_pad($project->id, 3, '0', STR_PAD_LEFT) }}</a></td>
                                            <td><h6 class="fw-medium"><a href="{{ route('admin.project.details', ['project' => $project]) }}">{{ Str::limit($project->title, 30) }}</a></h6></td>
                                            <td>
                                                @if ($project->assignments->count() > 0)
                                                    @foreach ($project->assignments as $assignment)
                                                        @if ($assignment->team_id)
                                                                <div class="avatar-list-stacked avatar-group-sm">
                                                                    <span>{{ $assignment->team->name }}:</span>
                                                                    @foreach ($assignment->team->experts as $expert)
                                                                    <span class="avatar avatar-rounded">
                                                                        <img class="border border-white" src="{{ asset('/assets/images/dev.png') }}" alt="img">
                                                                    </span>
                                                                    @endforeach
                                                                </div>
                                                        @elseif ($assignment->expert_id)
                                                            <div class="avatar-list-stacked avatar-group-sm">
                                                                <span>{{ $assignment->expert->firstname }} {{ $assignment->expert->lastname }}</span>
                                                                <span class="avatar avatar-rounded">
                                                                    <img class="border border-white" src="{{ asset('/assets/images/dev.png') }}" alt="img">
                                                                </span>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                @else
                                                <P>Non assigné</P>
                                                @endif
                                            </td>
                                            <td>
                                                <p class="mb-1">{{ $project->client ? $project->client->firstname . ' ' . $project->client->lastname : 'Créé par Admin' }}</p>
                                                {{-- <div class="progress progress-xs w-100" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100">
                                                    <div class="progress-bar bg-primary" style="width: 40%"></div>
                                                </div> --}}

                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($project->deadline)->format('d/m/Y') }}</td>
                                            <td>
                                                <span class="badge {{ $project->priority === 'high' ? 'badge-danger' : ($project->priority === 'low' ? 'badge-success' : 'badge-pink') }} d-inline-flex align-items-center badge-xs">
                                                    <i class="ti ti-point-filled me-1"></i>
                                                    @switch($project->priority)
                                                        @case('high')
                                                            {{ __('Élevée') }}
                                                            @break
                                                        @case('low')
                                                            {{ __('Faible') }}
                                                            @break
                                                        @default
                                                            {{ __('Moyenne') }}
                                                    @endswitch
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Projects -->
        </div>
        @endif
        <!-- Employees -->
        @if ($clients->count() > 0)
            <div class="col-xl-6 d-flex {{ $totalProjects > 0 ? 'col-xl-6' : 'col-xl-12' }} d-flex">
                <div class="card flex-fill">
                    <div class="card-header pb-2 d-flex align-items-center justify-content-between flex-wrap">
                        <h5 class="mb-2">Récents Clients</h5>
                        <a href="{{ route('admin.clients') }}" class="btn btn-primary btn-md mb-2">
                            <i class="ti ti-loader-3 me-1"></i>Voir tout
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        {{-- <th>Projets</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($clients->display as $client)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="javascript:void(0);" class="avatar">
                                                    <img src="{{ asset('/assets/images/client1.png') }}" class="img-fluid rounded-circle" alt="img">
                                                </a>
                                                <div class="ms-2">
                                                    <h6 class="fw-medium"><a href="javascript:void(0);">{{ $client->firstname }} {{ $client->lastname }}</a></h6>
                                                    <span class="fs-12">{{ $client->phone ?? '' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-secondary-transparent badge-md">{{ $client->email }}</span>
                                        </td>
                                        {{-- <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ms-2">
                                                    <h6 class="fw-medium">
                                                        <a href="javascript:void(0);">
                                                            {{ $client->projects->where('status', 2)->count() }}/{{ $client->projects->count() }}
                                                        </a>
                                                    </h6>

                                                </div>
                                            </div>
                                        </td> --}}
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <!-- /Employees -->

        <!-- Statistics -->
        @if ($totalProjects > 0)
            <div class="col-xl-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-header pb-2 d-flex align-items-center justify-content-between flex-wrap">
                        <h5 class="mb-2">Suivi des Projets</h5>
                    </div>
                    <div class="card-body">
                        <div class="chartjs-wrapper-demo position-relative mb-4">
                            <canvas id="mySemiDonutChart" height="190"></canvas>
                            <div class="position-absolute text-center attendance-canvas">
                                <h3>{{ $projects->count() }}</h3>
                                <p class="fs-13 mb-1">Nombre total de projets</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center flex-wrap">
                            <div class="border-end text-center me-2 pe-2 mb-3">
                                <p class="fs-13 d-inline-flex align-items-center mb-1"><i class="ti ti-circle-filled fs-7 me-1 text-warning"></i>En Attente</p>
                                <h5>{{ $pendingProjectsPercent }}%</h5>
                            </div>
                            <div class="border-end text-center me-2 pe-2 mb-3">
                                <p class="fs-13 d-inline-flex align-items-center mb-1"><i class="ti ti-circle-filled fs-7 me-1 text-info"></i>En Cours</p>
                                <h5>{{ $inProgressProjectsPercent }}%</h5>
                            </div>
                            <div class="border-end text-center me-2 pe-2 mb-3">
                                <p class="fs-13 d-inline-flex align-items-center mb-1"><i class="ti ti-circle-filled fs-7 me-1 text-danger"></i>En Retard</p>
                                <h5>{{ $overdueProjectsPercent }}%</h5>
                            </div>
                            <div class="text-center me-2 pe-2 mb-3">
                                <p class="fs-13 d-inline-flex align-items-center mb-1"><i class="ti ti-circle-filled fs-7 me-1 text-success"></i>Terminés</p>
                                <h5>{{ $completedProjectsPercent }}%</h5>
                            </div>
                            <div class="border-end text-center me-2 pe-2 mb-3">
                                <p class="fs-13 d-inline-flex align-items-center mb-1"><i class="ti ti-circle-filled fs-7 me-1 text-pink"></i>Rejetés</p>
                                <h5>{{ $rejectedProjectsPercent }}%</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <!-- /statistics -->
    </div>

    <!-- Add Project -->
<div class="modal fade" id="add_project" role="dialog">
	<div class="modal-dialog modal-dialog-centered modal-lg">
		<div class="modal-content">
			<div class="modal-header header-border align-items-center justify-content-between">
				<div class="d-flex align-items-center">
					<h5 class="modal-title me-2">Ajouter un nouveau projet </h5>
				</div>
				<button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
					<i class="ti ti-x"></i>
				</button>
			</div>
			<div class="add-info-fieldset ">
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="basic-info" role="tabpanel" aria-labelledby="basic-tab" tabindex="0">
                        <form action="{{ route('admin.project.create') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Nom du Projet</label>
                                            <input type="text" class="form-control" name="title" required>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="row">
                                            <!-- Sélection du client -->
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="client_id" class="form-label">Associer à un Client (Optionnel)</label>
                                                    <select class="form-select" name="client_id">
                                                        <option value="">Sélectionner</option>
                                                        @foreach ($clients as $client)
                                                            <option value="{{ $client->id }}">{{ $client->firstname }} {{ $client->lastname }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Date limite -->
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="deadline" class="form-label">Délai</label>
                                                    <input type="date" class="form-control" name="deadline" required>
                                                </div>
                                            </div>

                                            <!-- Priorité -->
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="priority" class="form-label">Priorité</label>
                                                    <select class="form-select" name="priority" required>
                                                        <option value="">Sélectionner</option>
                                                        <option value="high">Élevée</option>
                                                        <option value="medium">Moyenne</option>
                                                        <option value="low">Faible</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="description" class="form-label">Description</label>
                                            <textarea class="form-control summernote" name="description" required></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Boutons -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-light border me-2" data-bs-dismiss="modal">Annuler</button>
                                <button class="btn btn-primary" type="submit">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
		    </div>
	    </div>
	</div>
</div>
<!-- Add Project -->

<!-- Assign Project -->
<div class="modal fade" id="assign_project" role="dialog">
	<div class="modal-dialog modal-dialog-centered modal-lg">
		<div class="modal-content">
			<div class="modal-header header-border align-items-center justify-content-between">
				<div class="d-flex align-items-center">
					<h5 class="modal-title me-2">Attribuer le projet </h5>
				</div>
				<button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
					<i class="ti ti-x"></i>
				</button>
			</div>
			<div class="add-info-fieldset ">
				<div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="basic-info" role="tabpanel" aria-labelledby="basic-tab" tabindex="0">
                        <form action="{{ route('admin.project.assign') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="alert alert-info d-flex align-items-center">
                                    <i class="ti ti-info-circle me-2"></i>
                                    <span>NB : Assigner le projet à un expert ou à une équipe !</span>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="project_id" class="form-label">Projet</label>
                                            <select id="project_id" name="project_id" class="form-control select" required>
                                                <option value="">Sélectionner un projet</option>
                                                @foreach ($notAssignedProjects as $project)
                                                    <option value="{{ $project->id }}">
                                                        {{ $project->title }} |
                                                        {{ $project->client ? $project->client->firstname . ' ' . $project->client->lastname : 'Créé par Admin' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="comment" class="form-label">Commentaire</label>
                                            <textarea class="form-control" id="comment" name="comment" placeholder="Laisser une note sur le projet ..." required></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="team_id" class="form-label">Équipe</label>
                                            <select id="team_id" name="team_id" class="form-control select">
                                                <option value="">Sélectionner une équipe</option>
                                                @foreach ($teams as $team)
                                                    <option value="{{ $team->id }}">{{ $team->name }} | {{ $team->leader->firstname }} {{ $team->leader->lastname }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="expert_id" class="form-label">Expert</label>
                                            <select id="expert_id" name="expert_id" class="form-control select">
                                                <option value="">Sélectionner un expert</option>
                                                @foreach ($experts as $expert)
                                                    <option value="{{ $expert->id }}">{{ $expert->firstname }} {{ $expert->lastname }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Annuler</button>
                                <button class="btn btn-primary" type="submit">Enregistrer</button>
                            </div>
                        </form>
                    </div>
			    </div>
		    </div>
	    </div>
	</div>
</div>
<!-- /Assign Project -->

    <script>
        window.chartLabels = ['En Attente', 'En Cours', 'Terminés', 'En Retard', 'Rejetés'];
        window.chartData = {!! json_encode([$pendingProjects, $inProgressProjects, $completedProjects, $overdueProjects, $rejectedProjects]) !!};
        window.chartDatasetLabel = 'Projets';
    </script>


@endsection

