@extends('backend.admin.layout.master')
@section('title') Réseaux Sociaux @endsection
@section('content')


    <div class="row">
        <!-- Total réseaux sociaux -->
        <div class="col-xl-3 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-2">
                                <span class="p-2 br-10 bg-primary-transparent border border-primary d-flex align-items-center justify-content-center">
                                    <i class="ti ti-world text-primary fs-18"></i>
                                </span>
                            </div>
                            <div>
                                <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Total</p>
                                <h4>{{ $total }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Réseaux activés -->
        <div class="col-xl-3 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-2">
                                <span class="p-2 br-10 bg-success-transparent border border-success d-flex align-items-center justify-content-center">
                                    <i class="ti ti-circle-check text-success fs-18"></i>
                                </span>
                            </div>
                            <div>
                                <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Activés</p>
                                <h4>{{ $active }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Réseaux désactivés -->
        <div class="col-xl-3 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-2">
                                <span class="p-2 br-10 bg-danger-transparent border border-danger d-flex align-items-center justify-content-center">
                                    <i class="ti ti-circle-x text-danger fs-18"></i>
                                </span>
                            </div>
                            <div>
                                <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">Désactivés</p>
                                <h4>{{ $inactive }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bouton d'ajout -->
        <div class="col-xl-3 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_interest" class="btn btn-primary d-flex align-items-center">
                                <i class="ti ti-circle-plus me-2"></i>Ajouter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12 d-flex">
            <div class="card flex-fill">
                <div class="card-body">
                    <div>
                        @if($interests->isEmpty())
                            @include('partials.empty')
                        @else
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Centre d'interet</th>
                                        {{-- <th>Icone</th> --}}
                                        <th>Ajouté le</th>
                                        {{-- <th>Statut</th> --}}
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($interests as $interest)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><i class="ti ti-{{ $interest->icon ?? '' }}"></i> {{ $interest->name ?? 'N/A' }}</td>
                                            {{-- <td>{{ $interest->icon ?? 'N/A' }}</td> --}}

                                            <td>{{ \Carbon\Carbon::parse($interest->created_at)->format('d/m/Y') }}</td>
                                            <td>
                                                <div class="form-check form-switch">
                                                    <!-- Champ caché pour envoyer la valeur '0' si décoché -->
                                                    <input type="hidden" name="status[{{ $interest->id }}]" value="0">
                                                    <!-- Case à cocher avec la valeur '1' si cochée -->
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                        name="status[{{ $interest->id }}]" value="1" {{ $interest->status ? 'checked' : '' }}
                                                        id="status-switch-{{ $interest->id }}">
                                                    <a href="javascript:void(0);" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#delete_modal" onclick="setDeleteLink({{ $interest->id }})">
                                                        <i class="ti ti-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Modal d'ajout -->
<div class="modal fade" id="add_interest">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Ajouter nouveau</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x"></i>
                </button>
            </div>
            <form action="{{ route('admin.interest.add') }}" method="POST">
                @csrf
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nom du centre d’intérêt <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Ex: Photographie, Lecture, Sport..." required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="icon" class="form-label">Icône <span class="text-danger">*</span></label>
                            <select name="icon" id="icon" class="form-control" required>
                                <option value="">-- Sélectionner une icône --</option>
                                <option value="camera">📷 Photographie</option>
                                <option value="book">📚 Lecture</option>
                                <option value="music">🎵 Musique</option>
                                <option value="run">🏃 Sport</option>
                                <option value="world">🌍 Voyage</option>
                                <option value="brush">🎨 Art & Design</option>
                                <option value="code">💻 Programmation</option>
                                <option value="heart">❤️ Bénévolat</option>
                                <option value="microphone">🎤 Podcasts</option>
                                <option value="movie">🎬 Cinéma</option>
                                <option value="chart-bar">📊 Business</option>
                                <option value="building-store">🏬 Shopping</option>
                                <option value="plant">🪴 Nature & Jardinage</option>
                                <option value="gamepad">🎮 Jeux vidéo</option>
                                <option value="cooking-pot">🍳 Cuisine</option>
                                <option value="currency-bitcoin">🪙 Crypto</option>
                                <option value="brain">🧠 Développement personnel</option>
                                <option value="school">🎓 Éducation</option>
                                <option value="language">🌐 Langues</option>
                                <option value="health-recognition">💪 Santé & Fitness</option>
                                <option value="tree">🌲 Environnement</option>
                                <option value="chart-dots-3">📈 Finance perso</option>
                                <option value="photo">🖼️ Graphisme</option>
                                <option value="news">📰 Actualités</option>
                                <option value="mood-smile">😄 Bien-être</option>
                            </select>
                        </div>

                        <div class="col-12 text-end mt-4 mb-4">
                            <button type="submit" class="btn btn-primary">Ajouter</button>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- Modal pour confirmation de suppression -->
<div class="modal fade" id="delete_modal">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center">
                <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
                    <i class="ti ti-trash-x fs-36"></i>
                </span>
                <h4 class="mb-1">Confirmer la suppression</h4>
                <p class="mb-3 text-danger">
                    Attention : En confirmant la suppression, toutes les informations associées seront définitivement perdues.
                </p>
                <div class="d-flex justify-content-center">
                    <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Annuler</a>

                    <!-- Formulaire de suppression dynamique -->
                    <form id="deleteForm" action="{{ route('admin.interest.delete', ':id') }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Oui, supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.form-check-input').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            var interestId = this.name.match(/\[(\d+)\]/)[1];
            var status = this.checked ? 1 : 0;

            // Send the update request via AJAX
            fetch(`/fpanel/interest/status-update/${interestId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    toastr.success('Statut mis à jour avec succès !');
                } else {
                    toastr.error('Échec de la mise à jour du statut.');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                toastr.error('Erreur lors de la mise à jour du statut.');
            });

        });
    });
</script>

<script>
    function setDeleteLink(interestId) {
        var formAction = document.getElementById('deleteForm');
        formAction.action = formAction.action.replace(':id', interestId);
    }
</script>

<script>
    function showMessage(message, type) {
        toastr[type](message);
    }
</script>
@endsection
