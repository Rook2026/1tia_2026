@extends('backend.expert.layout.master')
@section('title') Projet Détails @endsection
@section('content')
    <div class="row align-items-center mb-4">
        <div class="d-md-flex d-sm-block justify-content-between align-items-center flex-wrap">
            <h6 class="fw-medium d-inline-flex align-items-center mb-3 mb-sm-0"><a href="{{ route('expert.projects') }}">
                <i class="ti ti-arrow-left me-2"></i>Retour</a>
            </h6>
            <div class="d-flex">
                <div class="text-end">
                    {{-- <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#edit_project"><i class="ti ti-edit me-1"></i>Modifier</a> --}}
                </div>
                <div class="head-icons ms-2 text-end">
                    <a href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
                        <i class="ti ti-chevrons-up"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xxl-3 col-xl-4 theiaStickySidebar">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3">Détails du projet</h5>
                    <div class="list-group details-list-group mb-4">
                        {{-- <div class="list-group-item">
                            <span>Porteur de projet: </span>
                            <p class="text-gray-9">
                                {{ $project->client ? $project->client->firstname . ' ' . $project->client->lastname : 'Créé par Admin' }}
                            </p>
                        </div> --}}
                        <div class="list-group-item">
                            <div class="d-flex align-items-center justify-content-between">
                                <span>Créé le:</span>
                                <p class="text-gray-9">{{ \Carbon\Carbon::parse($project->created_at)->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="list-group-item">
                            <div class="d-flex align-items-center justify-content-between">
                                <span>Attribué le: </span>
                                <p class="text-gray-9">{{ \Carbon\Carbon::parse($project->created_at)->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="list-group-item">
                            <div class="d-flex align-items-center justify-content-between">
                                <span>Délai:</span>
                                <div class="d-flex align-items-center">
                                    <p class="text-gray-9 mb-0">{{ \Carbon\Carbon::parse($project->deadline)->format('d M Y') }} </p>
                                    <span class="badge badge-danger d-inline-flex align-items-center ms-2"><i class="ti ti-clock-stop"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-9 col-xl-8">
            <div class="card">
                <div class="card-body">
                    <div class="bg-light rounded p-3 mb-3">
                        <div class="d-flex align-items-center bg-secondary-transparent">
                            <a class="flex-shrink-0 me-2"><i class="ti ti-folder text-primary fs-30"></i></a>
                            <div>
                                <h6 class="mb-1">{{ $project->title }}</h6>
                                <p>Project ID : <span class="text-primary"> PR{{ str_pad($project->id, 3, '0', STR_PAD_LEFT) }}</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-sm-3">
                            <p class="d-flex align-items-center mb-3"><i class="ti ti-square-rounded me-2"></i>Status</p>
                        </div>
                        <div class="col-sm-9">
                            <span class="badge {{ $project->status_label['class'] }} d-inline-flex align-items-center mb-3">
                                <i class="{{ $project->status_label['icon'] }} me-1"></i> {{ $project->status_label['text'] }}
                            </span>
                        </div>
                        @if ($project->teams->isNotEmpty())
                        <div class="col-sm-3">
                            <p class="d-flex align-items-center mb-3"><i class="ti ti-users-group me-2"></i>Équipe</p>
                        </div>
                        <div class="col-sm-9">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-gray-100 p-1 rounded d-flex align-items-center me-2">
                                    @foreach ($project->teams as $team)
                                        <a href="#" style="padding-right: 10px">{{ $team->name }}: </a>
                                        @if ($team->experts->count() > 0)
                                            @foreach ($team->experts as $expert)
                                                {{-- @if ($expert->id !== $team->leader_id) --}}
                                                    <a href="#" class="avatar avatar-sm avatar-rounded border border-white flex-shrink-0">
                                                        <img src="{{ asset('assets/images/dev.png') }}" alt="Img">
                                                    </a>
                                                    <h6 class="fs-12"><a href="#">
                                                        {{ $expert->firstname }} {{ substr($expert->lastname, 0, 1) }}.</a>
                                                    </h6>
                                                {{-- @endif --}}
                                            @endforeach
                                        @else
                                            <span>Équipe vide</span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <p class="d-flex align-items-center mb-3"><i class="ti ti-user-star me-2"></i>Chef d'Équipe</p>
                        </div>
                        <div class="col-sm-9">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-gray-100 p-1 rounded d-flex align-items-center me-2">
                                    <a href="#" class="avatar avatar-sm avatar-rounded border border-white flex-shrink-0 me-2">
                                        <img src="{{ asset('/assets/images/senior.png') }}" alt="Img">
                                    </a>
                                    <h6 class="fs-12"><a href="#">
                                        {{ $project->leader->firstname }} {{ substr($project->leader->lastname, 0, 1) }}.</a>
                                    </h6>
                                </div>
                            </div>
                        </div>
                        @elseif ($project->teams->isEmpty() && $project->leader)
                        <div class="col-sm-3">
                            <p class="d-flex align-items-center mb-3"><i class="ti ti-user-shield me-2"></i>Chef Projet</p>
                        </div>
                        <div class="col-sm-9">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-gray-100 p-1 rounded d-flex align-items-center me-2">
                                    <a href="#" class="avatar avatar-sm avatar-rounded border border-white flex-shrink-0 me-2">
                                        <img src="{{ asset('assets/images/dev.png') }}" alt="Img">
                                    </a>
                                    <h6 class="fs-12"><a href="#">
                                        {{ $project->leader->firstname }} {{ substr($project->leader->lastname, 0, 1) }}.</a>
                                    </h6>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="col-sm-3">
                            <p class="d-flex align-items-center mb-3"><i class="ti ti-folder me-2"></i>Nouveau Projet</p>
                        </div>
                        <div class="col-sm-9">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-gray-100 p-1 rounded d-flex align-items-center me-2">
                                    <p class="d-flex align-items-center"></i>Non Attribué</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="col-sm-3">
                            <p class="d-flex align-items-center mb-3"><i class="ti ti-bookmark me-2"></i>Catégorie</p>
                        </div>
                        <div class="col-sm-9">
                            <div class="d-flex align-items-center mb-3">
                                {{-- <a href="#" class="badge task-tag bg-pink rounded-pill me-2">{{ $project->category->name }}</a> --}}
                                <a class="badge task-tag badge-info rounded-pill">{{ $project->category->name ?? "Non définie" }}</a>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="mb-3">
                                <h6 class="mb-1">Description</h6>
                                <p>{!! $project->description !!}</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="bg-soft-secondary p-3 rounded d-flex align-items-center justify-content-between">
                                <p class="text-secondary mb-0">Note: </p>
                                <span class="text-secondary fs-16">{{ $project->latestStatus->comment ?? 'Pas d\'info supplémentaire' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
