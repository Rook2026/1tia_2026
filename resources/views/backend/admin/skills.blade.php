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
                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_skill" class="btn btn-primary d-flex align-items-center">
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
                        @if($skills->isEmpty())
                            @include('partials.empty')
                        @else
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Compétence</th>
                                        {{-- <th>Icon</th> --}}
                                        <th>Ajouté le</th>
                                        {{-- <th>Statut</th> --}}
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($skills as $skill)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><i class="ti ti-{{ $skill->icon ?? '' }}"></i> {{ $skill->name ?? 'N/A' }}</td>
                                            {{-- <td> <i class="{{ $skill->icon ?? '' }}"></i></td> --}}
                                            <td>{{ \Carbon\Carbon::parse($skill->created_at)->format('d/m/Y') }}</td>
                                            <td>
                                                <div class="form-check form-switch">
                                                    <!-- Champ caché pour envoyer la valeur '0' si décoché -->
                                                    <input type="hidden" name="status[{{ $skill->id }}]" value="0">
                                                    <!-- Case à cocher avec la valeur '1' si cochée -->
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                        name="status[{{ $skill->id }}]" value="1" {{ $skill->status ? 'checked' : '' }}
                                                        id="status-switch-{{ $skill->id }}">
                                                    <a href="javascript:void(0);" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#delete_modal" onclick="setDeleteLink({{ $skill->id }})">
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
<div class="modal fade" id="add_skill">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Ajouter nouveau</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x"></i>
                </button>
            </div>
            <form action="{{ route('admin.skill.add') }}" method="POST">
                @csrf
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nom de la compétence <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Ex : Rédaction, Marketing digital..." required>
                        </div>

                        <div class="col-md-6">
                            <label for="icon" class="form-label">Icône <span class="text-danger">*</span></label>
                            <select name="icon" id="icon" class="form-control" required>
                                <option value="">-- Sélectionner une icône --</option>
                                <option value="user">👤 Utilisateur</option>
                                <option value="users">👥 Équipe</option>
                                <option value="briefcase">💼 Projet</option>
                                <option value="book">📘 Livre / Article</option>
                                <option value="edit">✏️ Édition</option>
                                <option value="pencil">🖊️ Rédaction</option>
                                <option value="code">💻 Développement</option>
                                <option value="settings">⚙️ Réglages</option>
                                <option value="chart-bar">📊 Statistiques</option>
                                <option value="chart-line">📈 Performance</option>
                                <option value="brush">🎨 Design</option>
                                <option value="camera">📷 Photographie</option>
                                <option value="video">🎥 Vidéo</option>
                                <option value="microphone">🎤 Audio</option>
                                <option value="music">🎵 Musique</option>
                                <option value="world">🌐 Web</option>
                                <option value="device-laptop">💻 Ordinateur</option>
                                <option value="device-mobile">📱 Mobile</option>
                                <option value="database">🗃️ Base de données</option>
                                <option value="cloud">☁️ Cloud</option>
                                <option value="lock">🔒 Sécurité</option>
                                <option value="mail">✉️ Email</option>
                                <option value="message">💬 Message</option>
                                <option value="phone">📞 Téléphone</option>
                                <option value="map">🗺️ Carte</option>
                                <option value="calendar">📅 Calendrier</option>
                                <option value="clock">🕒 Horloge</option>
                                <option value="star">⭐ Favori</option>
                                <option value="heart">❤️ Intérêt</option>
                                <option value="thumb-up">👍 Like</option>
                                <option value="thumb-down">👎 Dislike</option>
                                <option value="alert-circle">⚠️ Alerte</option>
                                <option value="check">✔️ Valider</option>
                                <option value="x">❌ Annuler</option>
                                <option value="upload">⬆️ Upload</option>
                                <option value="download">⬇️ Download</option>
                                <option value="eye">👁️ Voir</option>
                                <option value="search">🔍 Rechercher</option>
                                <option value="folder">📁 Dossier</option>
                                <option value="file">📄 Fichier</option>
                                <option value="building">🏢 Entreprise</option>
                                <option value="school">🎓 Formation</option>
                                <option value="certificate">📜 Certificat</option>
                                <option value="currency-dollar">💵 Finance</option>
                                <option value="shopping-cart">🛒 E-commerce</option>
                                <option value="bank">🏦 Banque</option>
                                <option value="rocket">🚀 Lancement</option>
                                <option value="trophy">🏆 Succès</option>
                                <option value="help-circle">❓ Aide</option>
                                <option value="info-circle">ℹ️ Info</option>
                            </select>
                        </div>
                        <div class="col-md-12 text-end mt-4 mb-4">
                            <button type="submit" class="btn btn-primary">Ajouter la compétence</button>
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
                    <form id="deleteForm" action="{{ route('admin.skill.delete', ':id') }}" method="POST" style="display: inline;">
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
            var skillId = this.name.match(/\[(\d+)\]/)[1];
            var status = this.checked ? 1 : 0;

            // Send the update request via AJAX
            fetch(`/fpanel/skill/status-update/${skillId}`, {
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
    function setDeleteLink(skillId) {
        var formAction = document.getElementById('deleteForm');
        formAction.action = formAction.action.replace(':id', skillId);
    }
</script>

<script>
    function showMessage(message, type) {
        toastr[type](message);
    }
</script>
@endsection
