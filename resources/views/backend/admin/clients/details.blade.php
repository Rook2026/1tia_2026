@extends('backend.admin.layout.master')
@section('title') Client Détails @endsection
@section('content')
<div class="row justify-content-between align-items-center mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <h6 class="fw-medium d-inline-flex align-items-center mb-3 mb-sm-0"><a href="{{ route('admin.clients') }}">
                <i class="ti ti-arrow-left me-2"></i>Clients</a>
            </h6>
            <div class="ms-2 head-icons">
                <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
                    <i class="ti ti-chevrons-up"></i>
                </a>
            </div>
        </div>
    </div>

</div>
<div class="row">
    <div class="col-xl-4 theiaStickySidebar">
        <div class="card card-bg-3">
            <div class="card-body p-0">
                <span class="avatar avatar-xl avatar-rounded border border-2 border-white m-auto d-flex mb-2">
                    <img src="{{ asset('assets/images/client1.png') }}" class="w-auto h-auto" alt="Img">
                </span>
                <div class="text-center px-3 pb-3 border-bottom">
                    <div class="mb-3">
                        <h5 class="d-flex align-items-center justify-content-center mb-1">
                            {{ $client->firstname }} {{ $client->lastname }}
                            <i class="ti ti-discount-check-filled text-success ms-1"></i>
                        </h5>
                        <p class="text-dark mb-1">{{ $client->company ?? 'Entreprise non spécifiée' }}</p>
                        <span class="badge badge-soft-secondary fw-medium">{{ $client->position ?? 'Poste Non spécifié' }}</span>
                    </div>
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="d-inline-flex align-items-center">
                                <i class="ti ti-id me-2"></i>
                                Client ID
                            </span>
                            <p class="text-dark">CLT{{ str_pad($client->id, 3, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="d-inline-flex align-items-center"><i class="ti ti-calendar-check me-2"></i>
                                Inscrit le:
                            </span>
                            <p class="text-dark">{{ \Carbon\Carbon::parse($client->created_at)->format('d/m/Y') }}</p>
                        </div>
                        <div class="row gx-2 mt-3">
                            @if (!empty($client->phone))
                                <div class="col-6">
                                    <div>
                                        <a href="tel:{{ $client->phone }}" class="btn btn-dark w-100">
                                            <i class="ti ti-phone-call me-1"></i> Appeler
                                        </a>
                                    </div>
                                </div>
                            @endif

                            <div class="{{ empty($client->phone) ? 'col-12' : 'col-6' }}">
                                <div>
                                    <a href="mailto:{{ $client->email }}" class="btn btn-primary w-100">
                                        <i class="ti ti-message-heart me-1"></i> Écrire
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-3 border-bottom">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6>Information Personnelles</h6>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="d-inline-flex align-items-center">
                            <i class="ti ti-phone me-2"></i>
                            Téléphone
                        </span>
                        <p class="text-dark">{{ $client->phone }}</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="d-inline-flex align-items-center">
                            <i class="ti ti-mail-check me-2"></i>
                            Email
                        </span>
                        <a href="mailto:{{ $client->email }}" class="text-info d-inline-flex align-items-center">
                            {{ $client->email }}
                        </a>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="d-inline-flex align-items-center">
                            <i class="ti ti-map-pin-check me-2"></i>
                            Adresse
                        </span>
                        <p class="text-dark text-end fs-10">{{ $client->address ?? 'Adresse non renseignée' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-8">
        <div>
            <div class="bg-white rounded">
                <ul class="nav nav-tabs nav-tabs-bottom nav-justified flex-wrap mb-4" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active fw-medium d-flex align-items-center justify-content-center" href="#bottom-justified-tab1" data-bs-toggle="tab" aria-selected="false" role="tab">
                            <i class="ti ti-star me-1"></i>
                            Aperçu
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link fw-medium d-flex align-items-center justify-content-center" href="#bottom-justified-tab2" data-bs-toggle="tab" aria-selected="false" role="tab">
                            <i class="ti ti-box me-1"></i>
                            Projets
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link fw-medium d-flex align-items-center justify-content-center" href="#bottom-justified-tab6" data-bs-toggle="tab" aria-selected="true" role="tab">
                            <i class="ti ti-folder-open me-1"></i>
                            Documents
                        </a>
                    </li>
                </ul>
            </div>
            <div class="tab-content custom-accordion-items client-accordion">
                <div class="tab-pane active show" id="bottom-justified-tab1" role="tabpanel">
                    <div class="accordion accordions-items-seperate" id="accordionExample">

                        <div class="accordion-item">
                            <div class="accordion-header" id="headingOne">
                                <div class="accordion-button bg-white" data-bs-toggle="collapse" data-bs-target="#primaryBorderOne" aria-expanded="true" aria-controls="primaryBorderOne" role="button">
                                    <h5>Projets</h5>
                                </div>
                            </div>
                            <div id="primaryBorderOne" class="accordion-collapse collapse show border-top" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                <div class="accordion-body pb-0">
                                    <div class="row">
                                        @if ($totalProjects > 0)
                                        @foreach ($client->projects as $project)
                                            <div class="col-xxl-6 col-lg-12 col-md-6">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="d-flex align-items-center pb-3 mb-3 border-bottom">
                                                            <a class="flex-shrink-0 me-2">
                                                                <img src="{{ asset('assets/images/project.png') }}" style="width: 35px; height: 35px" alt="Img">
                                                            </a>
                                                            <div>
                                                                <h6 class="mb-1">
                                                                    <a href="{{ route('admin.project.details', ['project' => $project]) }}">{{ $project->title }}</a>
                                                                </h6>
                                                            </div>
                                                        </div>
                                                        <div class="row border-bottom">
                                                            <div class="col-sm-4">
                                                                <div class="mb-3">
                                                                    <span class="mb-1 d-block">Délai</span>
                                                                    <p class="text-dark">{{ \Carbon\Carbon::parse($project->deadline)->format('d/m/Y') }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                <div class="mb-3">
                                                                    <span class="mb-1 d-block">Chef Projet</span>
                                                                    @if ($project->leader)
                                                                        <h6 class="fw-normal d-flex align-items-center">
                                                                            <img class="avatar avatar-xs rounded-circle me-1" src="{{ asset('assets/images/senior.png') }}" alt="Img">
                                                                            <a href="{{ route('admin.expert.details', ['expert' => $project->leader]) }}">
                                                                                {{ $project->leader->firstname }} {{ $project->leader->lastname }}
                                                                            </a>
                                                                        </h6>
                                                                    @else
                                                                        <span class="text-muted">Projet non attribué</span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="col-4">
                                                                <div class="mb-3">
                                                                    <span class="fw-medium d-flex align-items-center">
                                                                        <i class="{{ $project->status_label['icon'] }} {{ $project->status_label['class'] }} me-2"></i>
                                                                        Status: {{ $project->status_label['text'] }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="bg-light p-2">
                                                            <div class="row align-items-center">
                                                                <div class="col-3">
                                                                    <span class="fw-medium d-flex align-items-center">
                                                                        Statistiques:
                                                                    </span>
                                                                </div>
                                                                <div class="col-9">
                                                                    <div>
                                                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                                                            <small class="text-dark"> <i class="ti ti-circle-filled text-warning"></i> En Cours</small>
                                                                            <small class="text-dark"> <i class="ti ti-circle-filled text-success"></i> Terminés</small>
                                                                            <small class="text-dark"> <i class="ti ti-circle-filled text-danger"></i> En Retard</small>
                                                                            <small class="text-dark"> <i class="ti ti-circle-filled text-secondary"></i> Autres</small>
                                                                        </div>
                                                                        <div class="progress progress-md">
                                                                            <!-- En Cours -->
                                                                            <div class="progress-bar bg-warning" role="progressbar" style="width: {{ floor($inProgressPercentage) }}%" aria-valuenow="{{ floor($inProgressPercentage) }}" aria-valuemin="0" aria-valuemax="100">
                                                                                {{ floor($inProgressPercentage) }}%
                                                                            </div>
                                                                            <!-- Terminés -->
                                                                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ floor($completedPercentage) }}%" aria-valuenow="{{ floor($completedPercentage) }}" aria-valuemin="0" aria-valuemax="100">
                                                                                {{ floor($completedPercentage) }}%
                                                                            </div>
                                                                            <!-- En Retard -->
                                                                            <div class="progress-bar bg-secondary" role="progressbar" style="width: {{ floor($otherPercentage) }}%" aria-valuenow="{{ floor($otherPercentage) }}" aria-valuemin="0" aria-valuemax="100">
                                                                                {{ floor($otherPercentage) }}%
                                                                            </div>
                                                                            <!-- Autres -->
                                                                            <div class="progress-bar bg-danger" role="progressbar" style="width: {{ floor($overduePercentage) }}%" aria-valuenow="{{ floor($overduePercentage) }}" aria-valuemin="0" aria-valuemax="100">
                                                                                {{ floor($overduePercentage) }}%
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        @else
                                            <div class="text-center p-4">
                                                <img src="{{ asset('assets/images/empty.png') }}" alt="Aucun Projet" width="150">
                                                <p class="text-muted mt-3">Aucun projet.</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="accordion-item">
                            <div class="accordion-header" id="headingFive">
                                <div class="accordion-button collapsed" data-bs-toggle="collapse" role="button" data-bs-target="#primaryBorderFive" aria-expanded="false" aria-controls="primaryBorderFive">
                                    <h5>Documents</h5>
                                </div>
                            </div>
                            <div id="primaryBorderFive" class="accordion-collapse collapse border-top" aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <div class="row align-items-center g-3 mb-3">
                                        <div class="col-sm-12">
                                            <h6>Nombre de Documents : {{ $documents->count() }}</h6>
                                        </div>
                                    </div>

                                    @if($documents->isEmpty())
                                            <div class="text-center p-4">
                                                <img src="{{ asset('assets/images/empty.png') }}" alt="Aucun document" width="150">
                                                <p class="text-muted mt-3">Aucun document.</p>
                                            </div>
                                    @else
                                        <div class="custom-datatable-filter table-responsive no-datatable-length border">
                                            <table class="table datatable">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Nom</th>
                                                        <th>Taille</th>
                                                        <th>Type</th>
                                                        <th>Modifié</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($documents as $document)
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center file-name-icon">
                                                                    <a href="{{ asset('storage/documents/' . $document->filename) }}" class="avatar avatar-md bg-light" target="_blank">
                                                                        <img src="{{ asset('assets/img/icons/file-01.svg') }}" class="img-fluid" alt="img">
                                                                    </a>
                                                                    <div class="ms-2">
                                                                        <p class="text-title fw-medium mb-0">
                                                                            <a href="{{ asset('storage/documents/' . $document->filename) }}" target="_blank">{{ $document->name }}</a>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>{{ number_format($document->size / 1024 / 1024, 2) }} MB</td>
                                                            <td>{{ strtoupper($document->type) }}</td>
                                                            <td>
                                                                <p class="text-title mb-0">{{ $document->updated_at->format('M d, Y') }}</p>
                                                                <span>{{ $document->updated_at->format('h:i:s A') }}</span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="bottom-justified-tab2" role="tabpanel">
                    <div class="accordion accordions-items-seperate">
                        <div class="accordion-item">
                            <div class="accordion-header" id="headingOne2">
                                <div class="accordion-button bg-white" data-bs-toggle="collapse" data-bs-target="#primaryBorderOne2" aria-expanded="true" aria-controls="primaryBorderOne2" role="button">
                                    <h5>Projets</h5>
                                </div>
                            </div>
                            <div id="primaryBorderOne2" class="accordion-collapse collapse show border-top" aria-labelledby="headingOne2">
                                <div class="accordion-body pb-0">
                                    <div class="row">
                                        @if ($totalProjects > 0)
                                        @foreach ($client->projects as $project)
                                            <div class="col-xxl-6 col-lg-12 col-md-6">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="d-flex align-items-center pb-3 mb-3 border-bottom">
                                                            <a class="flex-shrink-0 me-2">
                                                                <img src="{{ asset('assets/images/project.png') }}" style="width: 35px; height: 35px" alt="Img">
                                                            </a>
                                                            <div>
                                                                <h6 class="mb-1">
                                                                    <a href="{{ route('admin.project.details', ['project' => $project]) }}">{{ $project->title }}</a>
                                                                </h6>
                                                            </div>
                                                        </div>
                                                        <div class="row border-bottom">
                                                            <div class="col-sm-4">
                                                                <div class="mb-3">
                                                                    <span class="mb-1 d-block">Délai</span>
                                                                    <p class="text-dark">{{ \Carbon\Carbon::parse($project->deadline)->format('d/m/Y') }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                <div class="mb-3">
                                                                    <span class="mb-1 d-block">Chef Projet</span>
                                                                    @if ($project->leader)
                                                                        <h6 class="fw-normal d-flex align-items-center">
                                                                            <img class="avatar avatar-xs rounded-circle me-1" src="{{ asset('assets/images/senior.png') }}" alt="Img">
                                                                            <a href="{{ route('admin.expert.details', ['expert' => $project->leader]) }}">
                                                                                {{ $project->leader->firstname }} {{ $project->leader->lastname }}
                                                                            </a>
                                                                        </h6>
                                                                    @else
                                                                        <span class="text-muted">Projet non attribué</span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="col-4">
                                                                <div class="mb-3">
                                                                    <span class="fw-medium d-flex align-items-center">
                                                                        <i class="{{ $project->status_label['icon'] }} {{ $project->status_label['class'] }} me-2"></i>
                                                                        Status: {{ $project->status_label['text'] }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="bg-light p-2">
                                                            <div class="row align-items-center">
                                                                <div class="col-3">
                                                                    <span class="fw-medium d-flex align-items-center">
                                                                        Statistiques:
                                                                    </span>
                                                                </div>
                                                                <div class="col-9">
                                                                    <div>
                                                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                                                            <small class="text-dark"> <i class="ti ti-circle-filled text-warning"></i> En Cours</small>
                                                                            <small class="text-dark"> <i class="ti ti-circle-filled text-success"></i> Terminés</small>
                                                                            <small class="text-dark"> <i class="ti ti-circle-filled text-danger"></i> En Retard</small>
                                                                            <small class="text-dark"> <i class="ti ti-circle-filled text-secondary"></i> Autres</small>
                                                                        </div>
                                                                        <div class="progress progress-md">
                                                                            <!-- En Cours -->
                                                                            <div class="progress-bar bg-warning" role="progressbar" style="width: {{ floor($inProgressPercentage) }}%" aria-valuenow="{{ floor($inProgressPercentage) }}" aria-valuemin="0" aria-valuemax="100">
                                                                                {{ floor($inProgressPercentage) }}%
                                                                            </div>
                                                                            <!-- Terminés -->
                                                                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ floor($completedPercentage) }}%" aria-valuenow="{{ floor($completedPercentage) }}" aria-valuemin="0" aria-valuemax="100">
                                                                                {{ floor($completedPercentage) }}%
                                                                            </div>
                                                                            <!-- En Retard -->
                                                                            <div class="progress-bar bg-secondary" role="progressbar" style="width: {{ floor($otherPercentage) }}%" aria-valuenow="{{ floor($otherPercentage) }}" aria-valuemin="0" aria-valuemax="100">
                                                                                {{ floor($otherPercentage) }}%
                                                                            </div>
                                                                            <!-- Autres -->
                                                                            <div class="progress-bar bg-danger" role="progressbar" style="width: {{ floor($overduePercentage) }}%" aria-valuenow="{{ floor($overduePercentage) }}" aria-valuemin="0" aria-valuemax="100">
                                                                                {{ floor($overduePercentage) }}%
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach

                                        @else
                                        <div class="text-center p-4">
                                            <img src="{{ asset('assets/images/empty.png') }}" alt="Aucun Projet" width="150">
                                            <p class="text-muted mt-3">Aucun projet.</p>
                                        </div>
                                    @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="bottom-justified-tab6" role="tabpanel">
                    <div class="accordion accordions-items-seperate">
                        <div class="accordion-item">
                            <div class="accordion-header" id="headingFive2">
                                <div class="accordion-button collapsed" data-bs-toggle="collapse" role="button" data-bs-target="#primaryBorderFive2" aria-expanded="true" aria-controls="primaryBorderFive2">
                                    <h5>Documents</h5>
                                </div>
                            </div>
                            <div id="primaryBorderFive2" class="accordion-collapse collapse show border-top" aria-labelledby="headingFive2">
                                <div class="accordion-body">
                                    <div class="row align-items-center g-3 mb-3">
                                        <div class="col-sm-12">
                                            <h6>Nombre de Documents : {{ $documents->count() }}</h6>
                                        </div>
                                    </div>

                                    @if($documents->isEmpty())
                                    @else
                                    <div class="text-center p-4">
                                        <img src="{{ asset('assets/images/empty.png') }}" alt="Aucun document" width="150">
                                        <p class="text-muted mt-3">Aucun Document.</p>
                                    </div>
                                @endif
                                    @else
                                        <div class="custom-datatable-filter table-responsive no-datatable-length border">
                                            <table class="table datatable">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Nom</th>
                                                        <th>Taille</th>
                                                        <th>Type</th>
                                                        <th>Modifié</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($documents as $document)
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center file-name-icon">
                                                                    <a href="{{ asset('storage/documents/' . $document->filename) }}" class="avatar avatar-md bg-light" target="_blank">
                                                                        <img src="{{ asset('assets/img/icons/file-01.svg') }}" class="img-fluid" alt="img">
                                                                    </a>
                                                                    <div class="ms-2">
                                                                        <p class="text-title fw-medium mb-0">
                                                                            <a href="{{ asset('storage/documents/' . $document->filename) }}" target="_blank">{{ $document->name }}</a>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>{{ number_format($document->size / 1024 / 1024, 2) }} MB</td>
                                                            <td>{{ strtoupper($document->type) }}</td>
                                                            <td>
                                                                <p class="text-title mb-0">{{ $document->updated_at->format('M d, Y') }}</p>
                                                                <span>{{ $document->updated_at->format('h:i:s A') }}</span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
