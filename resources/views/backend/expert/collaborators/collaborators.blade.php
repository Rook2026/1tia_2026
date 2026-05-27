@extends('backend.expert.layout.master')
@section('title') Professionnels @endsection
@section('content')
    <div class="row">
        <!-- Total Plans -->
        <div class="col-lg-4 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center overflow-hidden">
                        <div>
                            <span class="avatar avatar-lg bg-dark rounded-circle"><i class="ti ti-users"></i></span>
                        </div>
                        <div class="ms-2 overflow-hidden">
                            <p class="fs-12 fw-medium mb-1 text-truncate">Total Collaborateurs</p>
                            <h4>{{ $totalCollaborators }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Total Plans -->

        <!-- Total Plans -->
        <div class="col-lg-4 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center overflow-hidden">
                        <div>
                            <span class="avatar avatar-lg bg-success rounded-circle"><i class="ti ti-user-share"></i></span>
                        </div>
                        <div class="ms-2 overflow-hidden">
                            <p class="fs-12 fw-medium mb-1 text-truncate">Collaborateurs Actifs</p>
                            <h4>{{ $activeCollaborators }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Total Plans -->

        <!-- Inactive Plans -->
        <div class="col-lg-4 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center overflow-hidden">
                        <div>
                            <span class="avatar avatar-lg bg-danger rounded-circle"><i class="ti ti-user-pause"></i></span>
                        </div>
                        <div class="ms-2 overflow-hidden">
                            <p class="fs-12 fw-medium mb-1 text-truncate">Collaborateurs Inactifs</p>
                            <h4>{{ $inactiveCollaborators }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Inactive Companies -->

        <!-- No of Plans  -->
        {{-- <div class="col-lg-3 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center overflow-hidden">
                        <div class="ms-2 overflow-hidden">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_employee" class="btn btn-primary d-flex align-items-center text-center"><i class="ti ti-circle-plus me-2"></i>Ajouter un expert</a>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
        <!-- /No of Plans -->
    </div>

    <!-- Clients Grid -->
    @if ($collaborators->count() > 0)
        <div class="row">
            @foreach ($collaborators as $expert)
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="form-check form-check-md">
                                </div>
                                <div>
                                    <a href="{{ route('expert.collaborator.details', ['expert' => $expert]) }}" class="avatar avatar-xl avatar-rounded online border p-1 {{ strtolower($expert->level) === 'junior' ? 'border-secondary' : 'border-primary' }} rounded-circle">
                                        <img src="{{ asset(strtolower($expert->level) === 'junior' ? '/assets/images/dev.png' : '/assets/images/senior.png') }}" class="img-fluid h-auto w-auto" alt="img">
                                    </a>
                                </div>
                                <div class="dropdown">
                                </div>
                            </div>
                            <div class="text-center mb-3">
                                <h6 class="mb-1"><a href="{{ route('expert.collaborator.details', ['expert' => $expert]) }}">
                                    {{ $expert->firstname }} {{ $expert->lastname }}</a>
                                </h6>
                                <span class="badge {{ strtolower($expert->level) === 'junior' ? 'badge-secondary-transparent' : 'bg-pink-transparent' }} fs-10 fw-medium">{{ $expert->profession }}</span>
                            </div>
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="mb-3">
                                        <h6 class="fw-medium">{{ $expert->projects_count += $expert->team_projects_count }}</h6>
                                        <span class="fs-10">Projets</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="mb-3">
                                        <h6 class="fw-medium">{{ $expert->teams_count }}</h6>
                                        <span class="fs-10">Équipes</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="mb-3">
                                        <h6 class="fw-medium">{{ $expert->articles_count }}</h6>
                                        <span class="fs-10">Articles</span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                <div>
                                    <p class="mb-1 fs-12">Contactez-moi</p>
                                    {{-- <h6 class="fw-normal text-truncate">Stellar Dynamics</h6> --}}
                                </div>
                                <div class="icons-social d-flex align-items-center">
                                    <a href="mailto:{{ $expert->email }}" class="avatar avatar-rounded avatar-sm bg-light me-2"><i class="ti ti-mail"></i></a>
                                    <a href="tel:{{ $expert->phone }}" class="avatar avatar-rounded avatar-sm bg-light"><i class="ti ti-phone"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center p-4">
            <img src="{{ asset('assets/images/empty.png') }}" alt="Aucun Expert" width="150">
            <p class="text-muted mt-3">Aucun collaborateur.</p>
        </div>
    @endif
    <!-- /Clients Grid -->
@endsection
