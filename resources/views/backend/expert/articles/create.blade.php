@extends('backend.expert.layout.master')
@section('title') Nouveau Projet @endsection
@section('content')
<!-- Breadcrumb -->
<div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
    <div class="my-auto mb-2">
        <h2 class="mb-1">Publier un nouvel article</h2>
    </div>
    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
        <div class="mb-2">
            <a href="{{ route('expert.articles') }}" class="btn btn-primary d-flex align-items-center"><i class="ti ti-arrow-left me-2"></i>Retour aux publications</a>
        </div>
        <div class="ms-2 head-icons">
            <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
                <i class="ti ti-chevrons-up"></i>
            </a>
        </div>
    </div>
</div>
<!-- /Breadcrumb -->

<!-- Create Article -->
<form class=" m-auto" action="{{ route('expert.article.create') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="modal-body pb-0">
        <div class="row">
            <!-- Featured Image Section -->
            <div class="col-md-6">
                <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                    <div class="d-flex align-items-center justify-content-center avatar avatar-xxl bg-white rounded border border-dashed me-2 flex-shrink-0 text-dark frames">
                        <i class="ti ti-photo text-gray-2 fs-16"></i>
                    </div>
                    <div class="profile-upload">
                        <div class="mb-2">
                            <h6 class="mb-1">Image en vedette<span class="text-danger"> *</span></h6>
                            <p class="fs-12">L'image doit être inférieure à 2 Mo</p>
                        </div>
                        <div class="profile-uploader d-flex align-items-center">
                            <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                Télécharger
                                <input type="file" class="form-control image-sign" name="featured_image" id="featured_image" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Images supplémentaires -->
            <div class="col-md-6">
                <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                    <div class="d-flex align-items-center justify-content-center avatar avatar-xxl bg-white rounded border border-dashed me-2 flex-shrink-0 text-dark frames">
                        <i class="ti ti-photo text-gray-2 fs-16"></i>
                    </div>
                    <div class="profile-upload">
                        <div class="mb-2">
                            <h6 class="mb-1">Images supplémentaires</h6>
                            <p class="fs-12">Les images doivent être inférieures à 2 Mo</p>
                        </div>
                        <div class="profile-uploader d-flex align-items-center">
                            <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                Télécharger
                                <input type="file" class="form-control" name="images[]" id="images" multiple accept="image/*">
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Article Title -->
            <div class="col-md-12">
                <div class="mb-3">
                    <label class="form-label" for="title">Titre de l'article <span class="text-danger"> *</span></label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" placeholder="Entrez le titre de l'article" required>
                </div>
            </div>

            <!-- Status -->
            {{-- <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label" for="status">Statut</label>
                    <select name="status" id="status" class="select" required>
                        <option value="">Sélectionner</option>
                        <option value="3">Activé</option>
                        <option value="4">Désactivé</option>
                    </select>
                </div>
            </div> --}}

            <!-- Category -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label" for="category_id">Catégorie <span class="text-danger"> *</span></label>

                    <select name="category_id" id="category_id" class="select" required>
                        <option value="">Sélectionner</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>



                </div>
            </div>


            <!-- Tags -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label" for="tags">Tags <span class="text-danger"> *</span></label>


                    <select class="form-select select2" name="tags[]" id="tags" multiple="multiple" required>
                        <option value="" disabled selected>Choisissez des tags</option>
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', [])) ? 'selected' : '' }} >
                                {{ $tag->name }}
                            </option>
                        @endforeach
                    </select>

                </div>
            </div>


            <!-- Description -->
            <div class="col-lg-12">
                <div class="mb-3">
                    <label class="form-label" for="description">Courte Description</label>
                    <textarea name="description" id="description" class="form-control" cols="30" rows="4" placeholder="Brève description de l'article">{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- Article Content -->
            <div class="col-lg-12">
                <div class="mb-3">
                    <label class="form-label" for="content">Contenu de l'article</label>
                    <textarea name="content" id="content" class="summernote form-control" placeholder="Rédigez le contenu complet de l'article ici" required>{{ old('content') }}</textarea>

                    {{-- <label class="form-label" for="content">Contenu de l'article</label>
                    <textarea name="content" id="content" class="summernote form-control" placeholder="Rédigez le contenu complet de l'article ici" required></textarea> --}}
                </div>
            </div>

            <div class="col-md-12">
                <div class="mb-5">
                    <label class="form-label" for="note">Note:
                            <span class="alert alert-info">Visible uniquement l'Administration</span>
                    </label>
                    <input type="text" name="note" id="note" class="form-control" placeholder="Entrez une note ou un commentaire ...">
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Footer -->
    <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Créer l'article</button>
    </div>
</form>
<!-- Create Article -->

@endsection
