@extends('backend.expert.layout.master')
@section('title') Mes articles @endsection
@section('content')

<div class="row">
    <div class="col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="bg-light rounded p-3 mb-4">
                    <div class="text-center mb-3">
                        <a href="javascript:void(0);" class="avatar avatar-xl online avatar-rounded">
                            <img src="{{ asset('assets/images/dev.png') }}" alt="Img">
                        </a>
                        <h5 class="mb-1"><a >{{ $expert->lastname }} {{ $expert->firstname }}</a></h5>
                        <p class="fs-12">{{ '@' . ($expert->username ?? 'username') }}</p>
                    </div>
                    <div class="row g-1">
                        <div class="col-sm-3">
                            <div class="rounded bg-white text-center py-1">
                                <h4 class="mb-1">{{ $totalViews }}</h4>
                                <p class="fs-12">Vues</p>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="rounded bg-white text-center py-1">
                                <h4 class="mb-1">{{ $totalLikes }}</h4>
                                <p class="fs-10">J'aime</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="rounded bg-white text-center py-1">
                                <h4 class="mb-1">{{ $totalComments }}</h4>
                                <p class="fs-10">Intérations</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#add_article" class="btn btn-primary d-inline-flex align-items-center justify-content-center w-100"><i class="ti ti-circle-plus me-2"></i>Écrire un article</a>
                </div>
                <div class="files-list border-bottom pb-2 mb-4">
                    <a href="javascript:void(0);" class="d-flex align-items-center justify-content-between fw-medium p-2">
                        <span><i class="ti ti-article me-2 text-primary"></i>Mes Articles</span>
                        <span class="badge bg-primary badge-xs rounded-pill">{{ $totalArticles }}</span>
                    </a>

                    <a href="javascript:void(0);" class="d-flex align-items-center justify-content-between fw-medium p-2">
                        <span><i class="ti ti-checks me-2 text-success"></i>Articles Publiés</span>
                        <span class="badge bg-success badge-xs rounded-pill">{{ $articles->where('status', 1)->count() }}</span>
                    </a>

                    <a href="javascript:void(0);" class="d-flex align-items-center justify-content-between fw-medium p-2">
                        <span><i class="ti ti-clock me-2 text-warning"></i>Art. En Attente</span>
                        <span class="badge bg-warning text-dark badge-xs rounded-pill">{{ $articles->where('status', 0)->count() }}</span>
                    </a>

                    <a href="javascript:void(0);" class="d-flex align-items-center justify-content-between fw-medium p-2">
                        <span><i class="ti ti-ban me-2 text-danger"></i>Articles Rejetés</span>
                        <span class="badge bg-danger badge-xs rounded-pill">{{ $articles->where('status', 2)->count() }}</span>
                    </a>

                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6 ">
        @if($articles->isEmpty())
        <div class="card m-5 d-flex flex-column justify-content-center align-items-center text-center p-4">
            <img src="{{ asset('assets/images/empty.png') }}" alt="Pas d'équipe" width="150">
            <p class="text-muted mt-3">Vous n'avez encore publié aucun article.</p>
        </div>
        @else
            @foreach ($articles as $article)
            <div class="card">
                <div class="card-header border-0 pb-0">
                    <div class="d-flex align-items-center justify-content-between border-bottom flex-wrap row-gap-3 pb-3">
                        <div class="d-flex align-items-center">
                            <a href="javascript:void(0);" class="avatar avatar-lg avatar-rounded flex-shrink-0 me-2">
                                <img src="{{ asset('assets/images/news.png') }}" alt="Img">
                            </a>
                            <div>
                                <h5 class="mb-1">
                                    <a href="{{ route('blog.details', ['article' => $article]) }}">
                                        {{-- {{ $article->expert->lastname }} {{ $article->expert->firstname }} --}}
                                        {{ Str::limit($article->title, 50) }}
                                        {{-- <i class="ti ti-circle-check-filled text-success"></i> --}}
                                    </a>
                                </h5>
                                <p class="d-flex align-items-center">
                                    <span class="badge
                                        @if($article->status == \App\Models\Article::PENDING)
                                            badge-info
                                        @elseif($article->status == \App\Models\Article::PUBLISHED)
                                            badge-success
                                        @elseif($article->status == \App\Models\Article::REJECTED)
                                            badge-danger
                                        @elseif($article->status == 3) <!-- Statut 3 -->
                                            badge-success
                                        @elseif($article->status == 4) <!-- Statut 4 -->
                                            badge-secondary
                                        @endif
                                    ">
                                        {{ $article->status_label }}  <!-- Accesseur pour afficher le label -->
                                    </span>
                                    <i class="ti ti-circle-filled fs-5 mx-2"></i>
                                    {{ $article->category->name }}
                                </p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="dropdown">
                                <a href="javascript:void(0);" class="d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                    <i class="ti ti-dots-vertical"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                    <li>
                                        <a href="{{ route('expert.article.edit.form', $article->id) }}" class="dropdown-item rounded-1">
                                            <i class="ti ti-edit me-2"></i>Modifier
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('blog.details', ['article' => $article]) }}" class="dropdown-item rounded-1">
                                            <i class="ti ti-eye me-2"></i>Voir
                                        </a>
                                    </li>

                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item rounded-1" data-bs-toggle="modal" data-bs-target="#delete_modal" onclick="setDeleteLink({{ $article->id }})">
                                            <i class="ti ti-trash-x me-2"></i>Supprimer
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <p class="text-dark fw-medium">
                            "{!! Str::limit($article->content, 500) !!}"
                        </p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-3 mb-3">
                        <div class="d-flex align-items-center flex-wrap row-gap-3">
                            <a href="javascript:void(0);" class="d-inline-flex align-items-center me-3">
                                <i class="ti ti-heart me-2"></i>{{ $article->likes_count }} Likes
                            </a>
                            {{-- <a href="javascript:void(0);" class="d-inline-flex align-items-center me-3">
                                <i class="ti ti-message-dots me-2"></i>{{ $article->comments_count }} Commentaires
                            </a>
                            <a href="javascript:void(0);" class="d-inline-flex align-items-center">
                                <i class="ti ti-share-3 me-2"></i>{{ $article->shares_count }} Partages
                            </a> --}}
                            <a href="javascript:void(0);" class="d-inline-flex align-items-center">
                                <i class="ti ti-eye me-2"></i>{{ $article->views_count }} Vues
                            </a>

                        </div>
                        <div class="d-flex align-items-center">
                            <p class="mb-0 text-dark">
                                <i class="ti ti-calendar text-primary me-1"></i>
                                {{ $article->published_at ? \Carbon\Carbon::parse($article->published_at)->locale('fr')->diffForHumans() : 'Non publié' }}
                            </p>

                            {{-- <a href="javascript:void(0);" class="btn btn-icon btn-sm rounded-circle">
                                <i class="ti ti-heart-filled text-danger"></i>
                            </a>
                            <a href="javascript:void(0);" class="btn btn-icon btn-sm rounded-circle">
                                <i class="ti ti-share"></i>
                            </a>
                            <a href="javascript:void(0);" class="btn btn-icon btn-sm rounded-circle">
                                <i class="ti ti-message-star"></i>
                            </a>
                            <a href="javascript:void(0);" class="btn btn-icon btn-sm rounded-circle">
                                <i class="ti ti-bookmark-filled text-warning"></i>
                            </a> --}}
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
    </div>
    <div class="col-xl-3">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Mes Articles</h5>
                <ul class="nav nav-pills border d-flex p-2 rounded mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link btn active" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-selected="true">
                            Publiés
                        </button>
                    </li>
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link btn" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-selected="false">
                            Non Publiés
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- Articles Publiés -->
                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel">
                        @foreach ($articles as $article)
                            @if ($article->status == 1)
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center">
                                        <a href="javascript:void(0);" class="avatar avatar-rounded flex-shrink-0 me-2">
                                            <img src="{{ asset('assets/images/checked.png') }}" alt="Img">
                                        </a>
                                        <div>
                                            <h6 class="d-inline-flex align-items-center fw-medium mb-1">
                                                <a href="javascript:void(0);">{{ Str::limit($article->title, 50) }}</a>
                                                {{-- <i class="ti ti-circle-check-filled text-success ms-1"></i> --}}
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Articles Non Publiés -->
                    <div class="tab-pane fade" id="pills-profile" role="tabpanel">
                        @foreach ($articles as $article)
                            @if ($article->status != 1)
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center">
                                        <a href="javascript:void(0);" class="avatar avatar-rounded flex-shrink-0 me-2">
                                            <img src="{{ asset('assets/images/desactivate.png') }}" alt="Img">
                                        </a>
                                        <div>
                                            <h6 class="d-inline-flex align-items-center fw-medium mb-1">
                                                <a href="javascript:void(0);">{{ Str::limit($article->title, 50) }}</a>
                                                {{-- <i class="ti ti-circle-x-filled text-danger ms-1"></i> --}}
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<!-- Add Article -->
<div class="modal fade" id="add_article">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Nouvel Article</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x"></i>
                </button>
            </div>
            <form action="{{ route('expert.article.create') }}" method="POST" enctype="multipart/form-data">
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
                                <textarea name="content" id="content" class="summernote form-control" placeholder="Rédigez le contenu complet de l'article ici" required></textarea>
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
                    <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Créer l'article</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /Add Article -->

<!-- Modal pour confirmation de suppression -->
<div class="modal fade" id="delete_modal">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center">
                <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
                    <i class="ti ti-trash-x fs-36"></i>
                </span>
                <h4 class="mb-1">Confirmer la suppression</h4>
                <p class="mb-3">Vous voulez supprimer cet article, cela est irréversible.</p>
                <div class="d-flex justify-content-center">
                    <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Annuler</a>

                    <!-- Formulaire de suppression dynamique -->
                    <form id="deleteForm" action="{{ route('expert.article.delete', ':id') }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Oui, supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

 <style>
    .col-xl-3 {
        position: sticky;
        top: 10px; /* Ajuste selon l’espace nécessaire */
        height: fit-content;
    }
 </style>

 <script>
    function setDeleteLink(articleId) {
        // Dynamiser l'URL de suppression avec l'ID du service
        var deleteUrl = '{{ route("expert.article.delete", ":id") }}';
        deleteUrl = deleteUrl.replace(':id', articleId);

        // Mettre à jour l'URL du formulaire de suppression
        document.getElementById("deleteForm").setAttribute("action", deleteUrl);
    }
 </script>

@endsection
