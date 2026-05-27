@extends('frontend.layout.master')
@section('title') Blog Détails @endsection
@section('content')
	<!-- Start Page Title Section -->
	<div class="page-title-area item-bg1">
		<div class="d-table">
			<div class="d-table-cell">
				<div class="container">
					<div class="page-title-content">
						<h2>Blog Détails</h2>
						<ul>
							<li><a href="{{ route('blogs') }}">Blogs</a>
							</li>
							<li>Blog Détails</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Page Title Section -->

	<!-- Start Blog Details Section -->
	<section class="blog-details-area pt-40 pb-40">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 col-md-12">
					<div class="blog-details-desc">
						<div class="article-image">
							<img src="{{ asset('assets/front/img/blog-details/1.jpg') }}" alt="image">
						</div>
						<div class="article-content">
							<div class="entry-meta">
								<ul>
									<li> <span>Publié le :</span>  <a >{{ \Carbon\Carbon::parse($article->published_at)->locale('fr')->isoFormat('D MMM YYYY') }}</a></li>
									<li> <span>Par:</span>  <a >{{ $article->expert->firstname }} {{ substr($article->expert->lastname, 0, 1) }}.</a></li>
                                    <li> <span>Vues:</span>  <a >{{ $views_count }}</a></li>
								</ul>
							</div>
							<h3>{{ $article->title }}</h3>
							<p>{{ $article->content }}</p>
							<ul class="wp-block-gallery columns-2">
								<li class="blocks-gallery-item">
									<figure>
										<img src="{{ asset('assets/front/img/blog-details/2.jpg') }}" alt="image">
									</figure>
								</li>
								<li class="blocks-gallery-item">
									<figure>
										<img src="{{ asset('assets/front/img/blog-details/3.jpg') }}" alt="image">
									</figure>
								</li>
							</ul>
						</div>
						{{-- <div class="article-footer">
							<div class="article-tags"> <span>Tag:</span>
								<a href="#">Solutions</a>
								<a href="#">Guide</a>
							</div>
							<div class="article-share">
								<ul class="social">
									<li><span>Partager:</span></li>
									<li><a href="#"> <i class="fab fa-facebook-f"></i></a></li>
									<li><a href="#"> <i class="fa-brands fa-x-twitter"></i></a></li>
									<li><a href="#"> <i class="fab fa-instagram"></i></a></li>
								</ul>
							</div>
						</div>
						<div class="post-navigation">
							<div class="navigation-links">
								<div class="nav-previous">
									<a href="#"><i class="fa fa-arrow-left"></i> Précédent</a>
								</div>
								<div class="nav-next">
									<a href="#">Suivant <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
						</div> --}}
						{{-- <div class="comments-area">
							<h3 class="comments-title">3 Comments:</h3>
							<ol class="comment-list">
								<li class="comment">
									<article class="comment-body">
										<footer class="comment-meta">
											<div class="comment-author vcard">
												<img src="{{ asset('assets/front/img/client/1.jpg') }}" class="avatar" alt="image"> <b class="fn">Wilson Swanson</b>
												<span class="says">says:</span>
											</div>
											<div class="comment-metadata">
												<a href="#">
													<span>June 15 - 2024 12:30 PM</span>
												</a>
											</div>
										</footer>
										<div class="comment-content">
											<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. enim ad minim veniam, quis nostrud exercitation.</p>
										</div>
										<div class="reply"> <a href="#" class="comment-reply-link">Reply</a>
										</div>
									</article>
									<ol class="children">
										<li class="comment">
											<article class="comment-body">
												<footer class="comment-meta">
													<div class="comment-author vcard">
														<img src="{{ asset('assets/front/img/client/2.jpg') }}" class="avatar" alt="image"> <b class="fn">Ella Hodges</b>
														<span class="says">says:</span>
													</div>
													<div class="comment-metadata">
														<a href="#">
															<span>June 15 - 2024 12:30 PM</span>
														</a>
													</div>
												</footer>
												<div class="comment-content">
													<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. enim ad minim veniam, quis nostrud exercitation.</p>
												</div>
												<div class="reply"> <a href="#" class="comment-reply-link">Reply</a>
												</div>
											</article>
										</li>
									</ol>
								</li>
								<li class="comment">
									<article class="comment-body">
										<footer class="comment-meta">
											<div class="comment-author vcard">
												<img src="{{ asset('assets/front/img/client/4.jpg') }}" class="avatar" alt="image"> <b class="fn">Melissa Bryant</b>
												<span class="says">says:</span>
											</div>
											<div class="comment-metadata">
												<a href="#">
													<span>June 15 - 2024 12:30 PM</span>
												</a>
											</div>
										</footer>
										<div class="comment-content">
											<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. enim ad minim veniam, quis nostrud exercitation.</p>
										</div>
										<div class="reply"><a href="#" class="comment-reply-link">Reply</a></div>
									</article>
								</li>
							</ol>
							<div class="comment-respond">
								<h3 class="comment-reply-title">Leave a Reply</h3>
								<form class="comment-form">
									<p class="comment-notes"> <span id="email-notes">Your email address will not be published.</span>
										Required fields are marked <span class="required">*</span>
									</p>
									<p class="comment-form-comment">
										<label>Comment</label>
										<textarea name="comment" id="comment" cols="45" rows="5" maxlength="65525" required="required"></textarea>
									</p>
									<p class="comment-form-author">
										<label>Name <span class="required">*</span>
										</label>
										<input type="text" id="author" name="author" required="required">
									</p>
									<p class="comment-form-email">
										<label>Email <span class="required">*</span>
										</label>
										<input type="email" id="email" name="email" required="required">
									</p>
									<p class="comment-form-url">
										<label>Website</label>
										<input type="url" id="url" name="url">
									</p>
									<p class="comment-form-cookies-consent">
										<input type="checkbox" value="yes" name="wp-comment-cookies-consent" id="wp-comment-cookies-consent">
										<label for="wp-comment-cookies-consent">Save my name, email, and website in this browser for the next time I comment.</label>
									</p>
									<p class="form-submit">
										<input type="submit" name="submit" id="submit" class="submit" value="Post Comment">
									</p>
								</form>
							</div>
						</div> --}}
					</div>
				</div>
				<div class="col-lg-4 col-md-12">
					<aside class="widget-area" id="secondary">
						<section class="widget widget_search">
							<form class="search-form search-top">
								<label>
									<input type="search" class="search-field" placeholder="Rechercher...">
								</label>
								<button type="submit"> <i class="fas fa-search"></i></button>
							</form>
						</section>
						<section class="widget widget_techvio_posts_thumb">
							<h3 class="widget-title">Articles Populaires</h3>
                            @foreach ($articles as $article)
                                <article class="item">
                                    <a href="{{ route('blog.details', ['article' => $article]) }}" class="thumb">
                                        <img src="{{ asset('assets/front/img/blog/blog-1.jpg') }}" alt="image">
                                    </a>
                                    <div class="info">
                                        <span>{{ \Carbon\Carbon::parse($article->published_at)->locale('fr')->isoFormat('D MMM YYYY') }}</span>
                                        <h4 class="title usmall">
                                            <a href="{{ route('blog.details', ['article' => $article]) }}">{{ Str::limit($article->title, 40, '...') }}</a>
                                        </h4>
                                    </div>
                                </article>
                            @endforeach




						</section>
						<section class="widget widget_categories">
							<h3 class="widget-title">Catégorie</h3>
							<ul>
								<li><a >{{ $article->category->name }} <span class="categories-link-count"></span></a></li>
							</ul>
						</section>
						{{-- <section class="widget widget_tag_cloud">
							<h3 class="widget-title">Tags</h3>
							<div class="tagcloud">
								<a href="#">Web Design</a>
								<a href="#">Responsive</a>
								<a href="#">Applications</a>
								<a href="#">Solutions</a>
								<a href="#">Industries</a>
								<a href="#">Marketing</a>
							</div>
						</section> --}}
					</aside>
				</div>
			</div>
		</div>
	</section>
	<!-- End Blog Details Section -->
@endsection
