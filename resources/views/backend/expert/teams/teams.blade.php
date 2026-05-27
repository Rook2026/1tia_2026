@extends('backend.expert.layout.master')
@section('title') Mes Équipes @endsection
@section('content')

<!-- Clients Info -->
<div class="row">
    <div class="col-xl-3 col-md-6 d-flex">
        <div class="card flex-fill">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-2">
                            <span class="p-2 br-10 bg-pink-transparent border border-pink d-flex align-items-center justify-content-center">
                                <i class="ti ti-users-group text-pink fs-18"></i>
                            </span>
                        </div>
                        <div>
                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Mes Équipes</p>
                            <h4>{{ $totalTeams }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 d-flex">
        <div class="card flex-fill">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-2">
                            <span class="p-2 br-10 bg-success-transparent border border-success d-flex align-items-center justify-content-center">
                                <i class="ti ti-briefcase fs-18"></i>
                            </span>
                        </div>
                        <div>
                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Projets d'équipes</p>
                            <h4>{{ array_sum(array_column($teamsData['projects']['teams']->toArray(), 'total')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 d-flex">
        <div class="card flex-fill">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-2">
                            <span class="p-2 br-10 bg-danger-transparent border border-danger d-flex align-items-center justify-content-center">
                                <i class="ti ti-user-plus fs-18"></i>
                            </span>
                        </div>
                        <div>
                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Mes Collaborateurs</p>
                            <h4>{{ $totalMembersAllTeams }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 d-flex">
        <div class="card flex-fill">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-2">
                            <span class="p-2 br-10 bg-info-transparent border border-info d-flex align-items-center justify-content-center">
                                <i class="ti ti-star fs-18"></i>
                            </span>
                        </div>
                        <div>
                            <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Note Moyenne</p>
                            <h4>{{ number_format($teamsData['projects']['teams']->pluck('averageReview')->avg(), 2) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Clients Info -->
@if($teams->count())
    @foreach($teams as $team)
        <div class="row">
            <div class="col-xl-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <h5>Membres de {{ $team->name }}
                                <span class="badge {{ $team->status == 1 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $team->status == 1 ? 'Actif' : 'Inactif' }}
                                </span>
                                <span class="fs-10 fw-medium badge {{ $team->randomColor }}">
                                    <i class="ti ti-point-filled"></i> {{ $team->category ?? 'Catégorie non définie' }}
                                </span>
                            </h5>
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($team->experts->count())
                            @foreach ($team->experts as $expert)
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <div class="d-flex align-items-center">
                                        <a href="javascript:void(0);" class="avatar flex-shrink-0">
                                            <img src="{{ asset('assets/images/dev.png') }}" class="rounded-circle border border-2" alt="img">
                                        </a>
                                        <div class="ms-2">
                                            <h6 class="fs-14 fw-medium text-truncate mb-1">
                                                <a href="#">{{ $expert->firstname }} {{ $expert->lastname }}</a>
                                            </h6>
                                            <p class="fs-13">
                                                {{ $expert->profession ?? 'Non défini' }} -
                                                {{ $team->leader_id == $expert->id ? 'Chef d\'équipe' : 'Membre' }} -
                                                <span class="badge {{ $expert->status == 1 ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $expert->status == 1 ? 'Actif' : 'Inactif' }}
                                                </span>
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
                    </div>
                </div>
            </div>

            <div class="col-xl-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-header">
                        <h5>Statistiques {{ $team->name }}</h5>
                    </div>
                    <div class="card-body">
                        <div>
                            <h6 class="mb-3">Total Projets: {{ $teamsData['projects']['teams'][$team->id]['total'] ?? 0 }}</h6>
                            @if(isset($teamsData['projects']['teams'][$team->id]))
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <p class="f-13 mb-0"><i class="ti ti-circle-filled text-secondary me-1"></i>En Attente</p>
                                        <p class="f-13 fw-medium text-gray-9">{{ $teamsData['projects']['teams'][$team->id]['pendingProjectsPercent'] ?? 0 }}%</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <p class="f-13 mb-0"><i class="ti ti-circle-filled text-warning me-1"></i>En Cours</p>
                                        <p class="f-13 fw-medium text-gray-9">{{ $teamsData['projects']['teams'][$team->id]['inProgressProjectsPercent'] ?? 0 }}%</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <p class="f-13 mb-0"><i class="ti ti-circle-filled text-success me-1"></i>Terminés</p>
                                        <p class="f-13 fw-medium text-gray-9">{{ $teamsData['projects']['teams'][$team->id]['completedProjectsPercent'] ?? 0 }}%</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <p class="f-13 mb-0"><i class="ti ti-circle-filled text-purple me-1"></i>En Retard</p>
                                        <p class="f-13 fw-medium text-gray-9">{{ $teamsData['projects']['teams'][$team->id]['overdueProjectsPercent'] ?? 0 }}%</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <p class="f-13 mb-0"><i class="ti ti-circle-filled text-danger me-1"></i>Rejetés</p>
                                        <p class="f-13 fw-medium text-gray-9">{{ $teamsData['projects']['teams'][$team->id]['rejectedProjectsPercent'] ?? 0 }}%</p>
                                    </div>
                                </div>
                            @else
                                <p>Aucune donnée pour cette équipe</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@else
    <div class="text-center p-4">
        <img src="{{ asset('assets/images/empty.png') }}" alt="Pas d'équipe" width="150">
        <p class="text-muted mt-3">Vous n'appartenez à aucune équipe.</p>
    </div>
@endif
<!-- /Clients Info -->
@endsection

