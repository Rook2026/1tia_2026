@extends('backend.expert.layout.master')
@section('title') Paramètres @endsection
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="border-bottom mb-3 pb-3">
                <h4>Paramètres</h4>
            </div>
            <form action="{{ route('expert.parameters.save') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="border-bottom mb-3">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-2">
                                    <label for="bio" class="form-label mb-md-0">Biographie:</label>
                                </div>
                                <div class="col-md-10">
                                    <textarea class="form-control" required id="bio" name="bio" placeholder="Présentez-vous brièvement ..." cols="5">{{ $expert->bio }}</textarea>
                                </div>
                            </div>
                        </div>
                        <!-- Compétences -->
                        <div class="col-md-6">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-4">
                                    <label class="form-label mb-md-0">Compétences</label>
                                </div>
                                <div class="col-md-8">
                                    <select name="skills[]" class="form-select" multiple>
                                        @foreach($skills as $skill)
                                            <option value="{{ $skill->id }}" {{ $expert->skills->contains($skill->id) ? 'selected' : '' }}>
                                                {{ $skill->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <!-- Intérêts -->
                        <div class="col-md-6">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-4">
                                    <label class="form-label mb-md-0">Intérêts</label>
                                </div>
                                <div class="col-md-8">
                                    <select name="interests[]" class="form-select" multiple>
                                        @foreach($interests as $interest)
                                            <option value="{{ $interest->id }}" {{ $expert->interests->contains($interest->id) ? 'selected' : '' }}>
                                                {{ $interest->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-end">
                    <button type="submit" class="btn btn-primary">Sauvegarder</button>
                </div>
            </form>
        </div>
    </div>
@endsection
