@extends('backend.expert.auth.layout.master')
@section('title') Connexion @endsection

@section('content')
<!-- Main Wrapper -->
<div class="main-wrapper">
    <div class="container-fluid">
        <div class="row g-0 min-vh-100">

            <!-- Colonne formulaire -->
            <div class="d-flex align-items-center justify-content-center p-4">
                <div class="w-100" style="max-width: 480px;">
                    <div class="bg-white p-4 rounded-4 shadow-sm border">
                        {{-- @if(session('pending'))
                            <div class="alert alert-info">
                                {{ session('pending') }}
                            </div>
                        @endif --}}

                        <form method="POST" action="{{ route('expert.access') }}">
                            @csrf
                            <div class="text-center mb-4">
                                <h2 class="mb-2">Connexion</h2>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Adresse Email</label>
                                <div class="input-group">
                                    <input type="email" name="email" class="form-control border-end-0" value="{{ old('email') }}" required>
                                    <span class="input-group-text border-start-0"><i class="ti ti-mail"></i></span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <div class="pass-group">
                                    <input type="password" name="password" class="form-control" required>
                                    <span class="ti toggle-password ti-eye-off"></span>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                                    <label class="form-check-label" for="remember_me">Se rappeler</label>
                                </div>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Mot de passe oublié ?</a>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary">Se Connecter</button>
                            </div>

                            <div class="text-center">
                                <h6 class="fw-normal">
                                    Vous n'avez pas encore de compte ?
                                    <a href="{{ route('expert.register') }}" class="hover-a">S'inscrire</a>
                                </h6>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal mot de passe oublié -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('expert.forgot-password.send') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Réinitialiser le mot de passe</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary w-100">Envoyer le lien de réinitialisation</button>
            </div>
        </form>
    </div>
</div>
<!-- /Main Wrapper -->
@endsection
