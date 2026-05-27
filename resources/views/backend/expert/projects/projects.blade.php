@extends('backend.expert.layout.master')
@section('title') Projets @endsection
@section('content')

<div class="row">
    <!-- Total Projects -->
    <div class="col-lg-2 col-md-4 d-flex">
        <div class="card flex-fill">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center overflow-hidden">
                    <span class="avatar avatar-lg bg-primary flex-shrink-0">
                        <i class="ti ti-briefcase fs-14"></i>
                    </span>
                    <div class="ms-2 overflow-hidden">
                        <p class="fs-12 fw-medium mb-1 text-truncate">Total</p>
                        <h4>{{ $data['projects']['data']['total'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Projects -->
    <div class="col-lg-2 col-md-4 d-flex">
        <div class="card flex-fill">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center overflow-hidden">
                    <span class="avatar avatar-lg bg-warning flex-shrink-0">
                        <i class="ti ti-clock fs-14"></i>
                    </span>
                    <div class="ms-2 overflow-hidden">
                        <p class="fs-8 fw-medium mb-1 text-truncate">En Attente</p>
                        <h4>{{ $data['projects']['data']['pendingProjects'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- In Progress Projects -->
    <div class="col-lg-2 col-md-4 d-flex">
        <div class="card flex-fill">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center overflow-hidden">
                    <span class="avatar avatar-lg bg-success flex-shrink-0">
                        <i class="ti ti-arrow-right fs-14"></i>
                    </span>
                    <div class="ms-2 overflow-hidden">
                        <p class="fs-9 fw-medium mb-1 text-truncate">En Cours</p>
                        <h4>{{ $data['projects']['data']['inProgressProjects'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Completed Projects -->
    <div class="col-lg-2 col-md-4 d-flex">
        <div class="card flex-fill">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center overflow-hidden">
                    <span class="avatar avatar-lg bg-success flex-shrink-0">
                        <i class="ti ti-check fs-14"></i>
                    </span>
                    <div class="ms-2 overflow-hidden">
                        <p class="fs-9 fw-medium mb-1 text-truncate">Terminés</p>
                        <h4>{{ $data['projects']['data']['completedProjects'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Overdue Projects -->
    <div class="col-lg-2 col-md-4 d-flex">
        <div class="card flex-fill">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center overflow-hidden">
                    <span class="avatar avatar-lg bg-danger flex-shrink-0">
                        <i class="ti ti-calendar fs-14"></i>
                    </span>
                    <div class="ms-2 overflow-hidden">
                        <p class="fs-9 fw-medium mb-1 text-truncate">En Retard</p>
                        <h4>{{ $data['projects']['data']['overdueProjects'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Rejected Projects -->
    <div class="col-lg-2 col-md-4 d-flex">
        <div class="card flex-fill">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center overflow-hidden">
                    <span class="avatar avatar-lg bg-danger flex-shrink-0">
                        <i class="ti ti-x fs-14"></i>
                    </span>
                    <div class="ms-2 overflow-hidden">
                        <p class="fs-10 fw-medium mb-1 text-truncate">Rejetés</p>
                        <h4>{{ $data['projects']['data']['rejectedProjects'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
        <h5>Mes Projets</h5>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
            <div class="dropdown me-3">
                <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                    Sélectionner le statut
                </a>
                <ul class="dropdown-menu dropdown-menu-end p-3">
                    <li>
                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Terminés</a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" class="dropdown-item rounded-1">En Attente</a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" class="dropdown-item rounded-1">En Retard</a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" class="dropdown-item rounded-1">En Cours</a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Rejetés</a>
                    </li>
                </ul>
            </div>
            <div class="dropdown">
                <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                    Filtrer par
                </a>
                <ul class="dropdown-menu dropdown-menu-end p-3">
                    <li>
                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Dernier Mois</a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" class="dropdown-item rounded-1">Dernière Semaine</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="custom-datatable-filter table-responsive">
            <table class="table datatable">
                <thead class="thead-light">
                    <tr>
                        <th>Assigné à</th>
                        <th>Titre</th>
                        <th>Commentaire</th>
                        {{-- <th>Attribué le</th> --}}
                        <th>Délai</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if($data['projects']['projects']->isEmpty())
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="text-center p-4">
                                    <img src="{{ asset('assets/images/empty.png') }}" alt="Pas d'équipe" width="150">
                                    <p class="text-muted mt-3">Aucun projet disponible.</p>
                                </div>
                            </td>
                        </tr>
                    @else
                        @foreach ($data['projects']['projects'] as $project)
                            @php
                                $project = $project->project;
                            @endphp
                            @foreach ($project->assignments as $assignment)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center file-name-icon">
                                            {{-- <a href="#" class="avatar avatar-md border rounded-circle">
                                                <img src="{{ asset('assets/images/project.png') }}" class="img-fluid" alt="img">
                                            </a> --}}
                                            <div class="ms-2">
                                                <h6 class="fw-medium">
                                                    @if ($assignment->team_id)
                                                        {{ $assignment->team->name }}
                                                    @elseif ($assignment->expert_id)
                                                        <a href="{{ route('expert.collaborator.details', ['expert' => $assignment->expert]) }}">
                                                            {{ $assignment->expert->firstname }} {{ $assignment->expert->lastname }}
                                                        </a>
                                                    @endif
                                                </h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center file-name-icon">
                                            <div class="ms-2">
                                                <h6 class="fw-medium"><a href="{{ route('expert.project.details', ['project' => $project]) }}">{{ Str::limit($project->title, 30) }}</a></h6>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        @php
                                            $lastStatus = $project->latestStatus;
                                        @endphp
                                        {{ $lastStatus ? Str::limit($lastStatus->comment, 20) : 'Pas de commentaire' }}
                                    </td>
                                    {{-- <td>{{ \Carbon\Carbon::parse($assignment->created_at)->format('d/m/Y') }}</td> --}}
                                    <td>{{ \Carbon\Carbon::parse($assignment->deadline)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge d-inline-flex align-items-center {{ $project->statusLabel['class'] }}">
                                            {{ $project->statusLabel['text'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('expert.project.details', ['project' => $project]) }}" class="me-2"><i class="ti ti-eye"></i></a>
                                        @if ($project->assignment?->team_id && $expert->id !== $project->assignment->team->leader_id)
                                            <i class="ti ti-shield-lock"></i> Accès restreint.
                                        @else
                                            @switch($project->latestStatus->status ?? null)
                                                @case(0) <!-- En Attente -->
                                                    <a href="javascript:void(0);" class="btn btn-md btn-success shadow-lg hover:bg-green-600"
                                                    title="Accepter" onclick="showCommentModal('accepter', '{{ route('expert.project.accept', ['project' => $project]) }}')">
                                                        <i class="ti ti-check text-white fs-20"></i> <!-- Icone "check" -->
                                                    </a>
                                                    <a href="javascript:void(0);" class="btn btn-md btn-danger shadow-lg hover:bg-red-600"
                                                    title="Rejeter" onclick="showCommentModal('rejeter', '{{ route('expert.project.reject', ['project' => $project]) }}')">
                                                        <i class="ti ti-x text-white fs-20"></i> <!-- Icone "x" -->
                                                    </a>
                                                    @break
                                                @case(1) <!-- En Cours -->
                                                    <a href="javascript:void(0);" class="btn btn-md btn-secondary shadow-lg hover:bg-blue-600"
                                                    title="Terminer" onclick="showCommentModal('terminer', '{{ route('expert.project.complete', ['project' => $project]) }}')">
                                                        <i class="ti ti-circle-check text-white fs-20"></i> <!-- Icone "check-circle" -->
                                                        Terminer
                                                    </a>
                                                    @break
                                                @case(2)
                                                @case(3)
                                                @case(4) <!-- Projets clôturés -->
                                                    <i class="ti ti-lock"></i> Projet clôturé.
                                                    @break
                                            @endswitch
                                        @endif

                                        {{-- @if ($project->assignment->team_id)
                                            <i class="ti ti-secure"></i> Accès Réservé au chef d'equipe.
                                            @elseif($project->latestStatus && $project->latestStatus->status == 3)
                                                    <i class="ti ti-lock"></i> Projet clôturé.
                                            @elseif($project->latestStatus && $project->latestStatus->status == 2)
                                                    <i class="ti ti-lock"></i> Projet clôturé.
                                            @elseif($project->latestStatus && $project->latestStatus->status == 4)
                                                    <i class="ti ti-lock"></i>  Projet clôturé.
                                            @endif

                                        @else
                                            @if($project->latestStatus && $project->latestStatus->status == 0) <!-- Si statut est "En Attente" -->
                                                <!-- Bouton Accepter -->
                                                <a href="javascript:void(0);" class="btn btn-md btn-success shadow-lg hover:bg-green-600" title="Accepter" onclick="showCommentModal('accepter', '{{ route('expert.project.accept', ['project' => $project]) }}')">
                                                    <i class="ti ti-check text-white fs-20"></i> <!-- Icone "check" pour accepter -->
                                                </a>
                                                <!-- Bouton Rejeter -->
                                                <a href="javascript:void(0);" class="btn btn-md btn-danger shadow-lg hover:bg-red-600" title="Rejeter" onclick="showCommentModal('rejeter', '{{ route('expert.project.reject', ['project' => $project]) }}')">
                                                    <i class="ti ti-x text-white fs-20"></i> <!-- Icone "x" pour rejeter -->
                                                </a>
                                            @elseif($project->latestStatus && $project->latestStatus->status == 1) <!-- Si statut est "En Cours" -->
                                                <!-- Bouton Terminer -->
                                                <a href="javascript:void(0);" class="btn btn-md btn-secondary shadow-lg hover:bg-blue-600" title="Terminer" onclick="showCommentModal('terminer', '{{ route('expert.project.complete', ['project' => $project]) }}')">
                                                    <i class="ti ti-circle-check text-white fs-20"></i> <!-- Icone "check-circle" pour terminer -->
                                                Terminer </a>
                                            @elseif($project->latestStatus && $project->latestStatus->status == 3)
                                                    <i class="ti ti-lock"></i> Projet clôturé.
                                            @elseif($project->latestStatus && $project->latestStatus->status == 2)
                                                    <i class="ti ti-lock"></i> Projet clôturé.
                                            @elseif($project->latestStatus && $project->latestStatus->status == 4)
                                                    <i class="ti ti-lock"></i>  Projet clôturé.
                                            @endif
                                        @endif --}}


                                    </td>

                                </tr>
                            @endforeach
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    {{-- <div class="card-body p-0">
        <div class="custom-datatable-filter table-responsive">
            <table class="table datatable">
                <thead class="thead-light">
                    <tr>
                        <th>Assigné à</th>
                        <th>Titre</th>
                        <th>Status</th>
                        <th>Commentaire</th>
                        <th>Attribué le</th>
                        <th>Délai</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center file-name-icon">
                                <a href="#" class="avatar avatar-md border rounded-circle">
                                    <img src="assets/img/company/company-01.svg" class="img-fluid" alt="img">
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-medium"><a href="#">BrightWave Innovations</a></h6>
                                </div>
                            </div>
                        </td>
                        <td>bwi.example.com</td>
                        <td>Advanced (Monthly)</td>
                        <td>12 Sep 2024</td>
                        <td>
                            <a href="#" class="badge badge-soft-success d-inline-flex align-items-center badge-xs">
                                <i class="ti ti-checks me-1"></i>Approved
                            </a>
                        </td>
                        <td>
                            <div class="action-icon d-inline-flex">
                                <a href="#" class="me-2" data-bs-toggle="modal" data-bs-target="#domain_approved"><i class="ti ti-eye"></i></a>
                                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center file-name-icon">
                                <a href="#" class="avatar avatar-md border rounded-circle">
                                    <img src="assets/img/company/company-02.svg" class="img-fluid" alt="img">
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-medium"><a href="#">Stellar Dynamics</a></h6>
                                </div>
                            </div>
                        </td>
                        <td>sd.example.com</td>
                        <td>Basic (Yearly)</td>
                        <td>24 Oct 2024</td>
                        <td>
                            <a href="#" class="badge badge-soft-skyblue d-inline-flex align-items-center badge-xs">
                                <i class="ti ti-clock me-1"></i>Pending
                            </a>
                        </td>
                        <td>
                            <div class="action-icon d-inline-flex">
                                <a href="#" class="me-2" data-bs-toggle="modal" data-bs-target="#domain_pending"><i class="ti ti-eye"></i></a>
                                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center file-name-icon">
                                <a href="#" class="avatar avatar-md border rounded-circle">
                                    <img src="assets/img/company/company-03.svg" class="img-fluid" alt="img">
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-medium"><a href="#">Quantum Nexus</a></h6>
                                </div>
                            </div>
                        </td>
                        <td>qn.example.com</td>
                        <td>Advanced (Monthly)</td>
                        <td>18 Feb 2024</td>
                        <td>
                            <a href="#" class="badge badge-soft-danger d-inline-flex align-items-center badge-xs">
                                <i class="ti ti-x me-1"></i>Rejected
                            </a>
                        </td>
                        <td>
                            <div class="action-icon d-inline-flex">
                                <a href="#" class="me-2" data-bs-toggle="modal" data-bs-target="#domain_rejected"><i class="ti ti-eye"></i></a>
                                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div> --}}
</div>

{{-- <div class="modal fade" id="commentModal" tabindex="-1" aria-labelledby="commentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="commentModalLabel">Confirmer l'action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="confirmationMessage">Êtes-vous sûr de vouloir accepter ce projet ? <br> Veuillez laisser un commentaire pour votre action:</p>
                <form method="POST" class="comment-form">
                    @csrf
                    <textarea name="comment" class="form-control" rows="2" placeholder="Ajouter un commentaire..."></textarea>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary m-1" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary m-1">Confirmer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> --}}

<div class="modal fade" id="commentModal" tabindex="-1" aria-labelledby="commentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="commentModalLabel">Confirmer l'action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="confirmationMessage">Êtes-vous sûr de vouloir accepter ce projet ? <br> Veuillez laisser un commentaire pour votre action:</p>
                <form method="POST" class="comment-form">
                    @csrf
                    <textarea name="comment" class="form-control" rows="2" placeholder="Ajouter un commentaire..."></textarea>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary m-1" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary m-1">Confirmer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function showCommentModal(action, route) {
    // Afficher le modal
    var modal = $('#commentModal');

    // Définir le message de confirmation dynamiquement
    var confirmationMessage = '';
    if (action === 'accepter') {
        confirmationMessage = 'Êtes-vous sûr de vouloir accepter ce projet ? <br> Veuillez laisser un commentaire :';
    } else if (action === 'rejeter') {
        confirmationMessage = 'Êtes-vous sûr de vouloir rejeter ce projet ? <br> Veuillez laisser un commentaire :';
    } else if (action === 'terminer') {
        confirmationMessage = 'Êtes-vous sûr de vouloir terminer ce projet ? <br> Veuillez laisser un commentaire :';
    }

    // Mettre à jour le message de confirmation dans le modal
    document.getElementById('confirmationMessage').innerHTML = confirmationMessage;

    // Mettre à jour l'action du formulaire avec la route correspondante
    modal.find('.comment-form').attr('action', route);

    // Afficher le modal
    modal.modal('show');
}

</script>


{{-- <script>
    function showCommentModal(action, route) {
        // Afficher le modal
        var modal = $('#commentModal');
        modal.find('.modal-title').text(action === 'accepter' ? 'Accepter le projet' : (action === 'rejeter' ? 'Rejeter le projet' : 'Terminer le projet'));
        modal.find('confirmationMessage').textContent = confirmationMessage;
        modal.find('.comment-form').attr('action', route);
        modal.modal('show');
    }
</script> --}}


@endsection
