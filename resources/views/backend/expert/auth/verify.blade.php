@extends('backend.expert.auth.layout.master')
@section('title') Vérification Email @endsection
@section('content')
	<!-- Main Wrapper -->
	<div class="main-wrapper">
		<div class="container-fuild">
			<div class="w-100 overflow-hidden position-relative flex-wrap d-block vh-100">
				<div class="row">
					<div class="col-lg-6">
						<div class="login-background position-relative d-lg-flex align-items-center justify-content-center d-none flex-wrap vh-100">
							<div class="bg-overlay-img">
								<img src="{{ asset('assets/back/img/bg/bg-01.png') }}" class="bg-1" alt="Img">
								<img src="{{ asset('assets/back/img/bg/bg-02.png') }}" class="bg-2" alt="Img">
								<img src="{{ asset('assets/back/img/bg/bg-03.png') }}" class="bg-3" alt="Img">
							</div>
							<div class="authentication-card w-100">
								<div class="authen-overlay-item border w-100">
									<h1 class="text-white display-1">Vérification de compte</h1>
									<div class="my-4 mx-auto authen-overlay-img">
										<img src="{{ asset('assets/images/check.png') }}" style="width: 60%; height: 60%" alt="Img">
									</div>
									<div>
										<p class="text-white fs-20 fw-semibold text-center">Activez votre compte et explorez first TIA ! ...</p>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-6 col-md-12 col-sm-12">
						<div class="row justify-content-center align-items-center vh-100 overflow-auto flex-wrap">
							<div class="col-md-7 mx-auto">
								<form method="POST" action="{{ route('expert.verification') }}">
                                    @csrf
									<div class="d-flex flex-column justify-content-between p-4 pb-0">
										<div class=" mx-auto mb-5 text-center">
										</div>
										<div class="">
                                            <div class="text-center mb-3">
                                                <h2 class="mb-2">Vérification Email</h2>
                                                <p class="mb-0">Veuillez entrer l'OTP reçu pour confirmer votre compte. Un code a été envoyé à {{ $email }}</p>
                                            <div class="text-center otp-input">
                                                <div class="d-flex align-items-center mb-3">
                                                    <input type="text" class="rounded w-100 py-sm-3 py-2 text-center fs-26 fw-bold me-2" id="digit-1" name="digit-1" value="{{ old('digit-1') }}" maxlength="1" required>
                                                    <input type="text" class="rounded w-100 py-sm-3 py-2 text-center fs-26 fw-bold me-2" id="digit-2" name="digit-2" value="{{ old('digit-2') }}" maxlength="1" required>
                                                    <input type="text" class="rounded w-100 py-sm-3 py-2 text-center fs-26 fw-bold me-2" id="digit-3" name="digit-3" value="{{ old('digit-3') }}" maxlength="1" required>
                                                    <input type="text" class="rounded w-100 py-sm-3 py-2 text-center fs-26 fw-bold me-2" id="digit-4" name="digit-4" value="{{ old('digit-4') }}" maxlength="1" required>
                                                    <input type="text" class="rounded w-100 py-sm-3 py-2 text-center fs-26 fw-bold me-2" id="digit-5" name="digit-5" value="{{ old('digit-5') }}" maxlength="1" required>
                                                    <input type="text" class="rounded w-100 py-sm-3 py-2 text-center fs-26 fw-bold" id="digit-6" name="digit-6" value="{{ old('digit-6') }}" maxlength="1" required>
                                                    <input type="hidden" name="email" value="{{ $email }}">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <button type="submit" class="btn btn-primary w-100">Vérifier & Procéder</button>
                                            </div>
                                            <div class="text-center mt-3">
                                                <a href="{{ route('expert.resend.verification', ['email' => $email]) }}" class="btn btn-link">Renvoyer le code</a>
                                            </div>
                                        </div>
                                        {{-- <div class="mt-5 pb-4 text-center">
											<p class="mb-0 text-gray-9">Copyright &copy; 2025 | <a href="{{ route('home') }}">first TIA</a></p>
										</div> --}}
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- /Main Wrapper -->
@endsection
