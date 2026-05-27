@extends('backend.expert.layout.master')
@section('title') Mon Profil @endsection
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="border-bottom mb-3 pb-3">
                <h4>Mon Profil</h4>
            </div>
            <form action="{{ route('expert.myprofile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="border-bottom mb-3">
                    <div class="row">
                        <div class="col-md-12">
                            <div>
                                <h6 class="mb-3">Informations générales</h6>
                                <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                                    <div class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                        <i class="ti ti-photo text-gray-3 fs-16"></i>
                                    </div>
                                    <div class="profile-upload">
                                        <div class="mb-2">
                                            <h6 class="mb-1">Photo Profil</h6>
                                            <p class="fs-12">Taille recommandée: 40x40</p>
                                        </div>
                                        <div class="profile-uploader d-flex align-items-center">
                                            <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                                Charger
                                                <input type="file" class="form-control image-sign" id="image" name="image">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-4">
                                    <label class="form-label mb-md-0">Prénom</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="firstname" value="{{ $expert->firstname }}" placeholder="Entrez votre prénom">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-4">
                                    <label class="form-label mb-md-0">Nom</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="lastname" value="{{ $expert->lastname }}" placeholder="Entrez votre nom">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-4">
                                    <label class="form-label mb-md-0">Email</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="email" class="form-control" name="email" value="{{ $expert->email }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-4">
                                    <label for="phone" class="form-label mb-md-0">Téléphone</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="phone" name="phone" value="{{ $expert->phone }}" placeholder="Entrez votre numéro de téléphone">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border-bottom mb-3">
                    <h6 class="mb-3">Informations Complémentaires</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-4">
                                    <label class="form-label mb-md-0">Adresse Complète</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="address" value="{{ $expert->address }}" placeholder="Entrez votre adresse">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-4">
                                    <label class="form-label mb-md-0">Pays</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="country" value="{{ $expert->country }}" placeholder="Entrez votre pays">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-4">
                                    <label for="profession" class="form-label mb-md-0">Profession</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="profession" name="profession" value="{{ $expert->profession }}" placeholder="Entrez votre ville">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-4">
                                    <label for="username" class="form-label mb-md-0">Nom d'utilisateur</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="username" value="{{ $expert->username }}" placeholder="Entrez votre code postal">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-4">
                                    <label for="emergency_contact" class="form-label mb-md-0">Contact d'urgence</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="emergency_contact" name="emergency_contact" value="{{ $expert->emergency_contact }}" placeholder="Entrez votre contact d'urgence">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-6">
                                    <label for="experience_years" class="form-label mb-md-0">Nombre d'années expérience:</label>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="experience_years" name="experience_years" value="{{ $expert->experience_years }}" placeholder="Entrez un chiffre">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-6">
                                    <label for="religion" class="form-label mb-md-0">Réligion:</label>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="religion" name="religion" value="{{ $expert->religion }}" placeholder="Entrez votre réligion">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-2">
                                    <label for="bio" class="form-label mb-md-0">Biographie:</label>
                                </div>
                                <div class="col-md-10">
                                    <textarea class="form-control summernote" id="bio" name="bio" placeholder="Présentez-vous brièvement ...">{{ $expert->bio }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border-bottom mb-3">
                    <h6 class="mb-3">Changer le mot de passe</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-6">
                                    <label class="form-label mb-md-0">Mot de passe actuel</label>
                                </div>
                                <div class="col-md-6">
                                    <div class="pass-group">
                                        <input type="password" class="pass-input form-control" name="current_password" placeholder="Entrez votre mot de passe actuel">
                                        <span class="ti toggle-password ti-eye-off"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-6">
                                    <label for="new_password" class="form-label mb-md-0">Nouveau mot de passe</label>
                                </div>
                                <div class="col-md-6">
                                    <div class="pass-group">
                                        <input type="password" class="pass-input form-control" id="new_password" name="new_password" placeholder="Entrez un nouveau mot de passe">
                                        <span class="ti toggle-password ti-eye-off"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-6">
                                    <label class="form-label mb-md-0">Confirmer le mot de passe</label>
                                </div>
                                <div class="col-md-6">
                                    <div class="pass-group">
                                        <input type="password" class="pass-input form-control" id="new_password_confirmation" name="new_password_confirmation" placeholder="Confirmez votre nouveau mot de passe">
                                        <span class="ti toggle-password ti-eye-off"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-end">
                    {{-- <button type="button" class="btn btn-outline-light border me-3">Annuler</button> --}}
                    <button type="submit" class="btn btn-primary">Sauvegarder</button>
                </div>
            </form>
        </div>
    </div>
@endsection
