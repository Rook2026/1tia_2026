

		<!-- Sidebar -->
		<div class="sidebar" id="sidebar">
			<!-- Logo -->
			{{-- <div class="sidebar-logo">
				<a href="{{ route('expert.dashboard') }}" class="logo logo-normal">
					<img src="{{ asset('assets/back/img/logo.svg') }}" alt="Logo">
				</a>
				<a href="{{ route('expert.dashboard') }}" class="logo-small">
					<img src="{{ asset('assets/back/img/logo-small.svg') }}" alt="Logo">
				</a>
				<a href="{{ route('expert.dashboard') }}" class="dark-logo">
					<img src="{{ asset('assets/back/img/logo-white.svg') }}" alt="Logo">
				</a>
			</div> --}}
            <div class="sidebar-logo">
                <a href="{{ route('expert.dashboard') }}" class="logo-text dark-logo1">FIRST TIA</a>
                <a href="{{ route('expert.dashboard') }}" class="logo-small">
					<img src="{{ asset('assets/images/favicon.png') }}" alt="Logo">
				</a>
                {{-- <a href="{{ route('expert.dashboard') }}" class="logo-text logo dark-logo">FIRST TIA</a> --}}
            </div>
			<!-- /Logo -->
			<div class="sidebar-inner slimscroll">
				<div id="sidebar-menu" class="sidebar-menu">
					<ul>
						<li class="menu-title"><span>ESPACE EXPERT</span></li>
						<li>
							<ul>
								<li class="{{ request()->routeIs('expert.dashboard') ? 'active' : '' }}">
									<a href="{{ route('expert.dashboard') }}">
										<i class="ti ti-smart-home"></i><span>Tableau de bord</span>
										{{-- <span class="badge badge-warning fs-10 fw-medium text-white p-1"><i class="ti ti-shield-lock text-white"></i></span> --}}
									</a>
								</li>
                                {{-- <li class="submenu">
									<a href="{{ route('expert.experts') }}" class="{{ request()->routeIs(['expert.experts', 'expert.expert.details']) ? 'active subdrop' : '' }}">
										<i class="ti ti-brain"></i><span>Gestion Experts</span>
										<span class="menu-arrow"></span>
									</a>
									<ul>
										<li><a href="{{ route('expert.experts') }}" class="{{ request()->routeIs(['expert.experts', 'expert.expert.details']) ? 'active' : '' }}">Experts</a></li>
									</ul>
								</li>

                                <li class="submenu">
									<a href="{{ route('expert.clients') }}" class="{{ request()->routeIs(['expert.clients', 'expert.client.details']) ? 'active subdrop' : '' }}">
										<i class="ti ti-box"></i><span>Gestion Clients</span>
										<span class="menu-arrow"></span>
									</a>
									<ul>
                                        <li><a href="{{ route('expert.clients') }}" class="{{ request()->routeIs(['expert.clients', 'expert.client.details']) ? 'active' : '' }}">Clients</a></li>
									</ul>
								</li>

                               --}}



                                {{-- <li class="{{ request()->routeIs('expert.clients') ? 'active' : '' }}">
									<a href="{{ route('expert.clients') }}">
										<i class="ti ti-users-group"></i><span>Gestion Clients</span>
									</a>
								</li> --}}

                                <li class="submenu">
									<a href="{{ route('expert.projects') }}" class="{{ request()->routeIs('expert.projects', 'expert.project.details') ? 'active subdrop' : '' }}">
										<i class="ti ti-box"></i><span>Gestion Projets</span>
										<span class="menu-arrow"></span>
									</a>
									<ul>
                                        <li><a href="{{ route('expert.projects') }}" class="{{ request()->routeIs('expert.projects', 'expert.project.details') ? 'active' : '' }}">Mes Projets</a></li>
									</ul>
								</li>


                                <li class="submenu">
                                    <a href="{{ route('expert.articles') }}" class="{{ request()->routeIs('expert.articles') || request()->routeIs('expert.article.edit.form') ? 'active subdrop' : '' }}">
                                        <i class="ti ti-news"></i><span>Publications</span><span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="{{ route('expert.articles') }}" class="{{ request()->routeIs('expert.articles') ? 'active' : '' }}">Mes articles</a></li>
                                        <li><a href="{{ route('expert.article.create.form') }}" class="{{ request()->routeIs('expert.article.create.form') ? 'active' : '' }}">Publier un article</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
									<a class="{{ request()->routeIs('expert.teams', 'expert.collaborators', 'expert.collaborator.details') ? 'active subdrop' : '' }}">
                                        <i class="ti ti-users"></i><span>Équipes & Collaborateurs</span>
                                        <span class="menu-arrow"></span>
                                    </a>
									<ul>
										<li><a href="{{ route('expert.teams') }}" class="{{ request()->routeIs('expert.teams') ? 'active' : '' }}">
                                            Mes Équipes</a>
                                        </li>
                                        <li><a href="{{ route('expert.collaborators') }}" class="{{ request()->routeIs('expert.collaborators', 'expert.collaborator.details') ? 'active' : '' }}">
                                            Mes Collaborateurs</a>
                                        </li>
									</ul>
								</li>


                                {{-- <li class="submenu">

									<a href="{{ route('expert.articles') }}" class="{{ request()->routeIs('expert.articles') || request()->routeIs('expert.article.create.form') ? 'active subdrop' : '' }}">
										<i class="ti ti-news"></i><span>Publications</span><span class="menu-arrow"></span>
									</a>
									<ul>
										<li><a href="{{ route('expert.articles') }}" class="{{ request()->routeIs('expert.articles') ? 'active' : '' }}">Mes articles</a></li>
                                        <li><a href="{{ route('expert.article.create.form') }}" class="{{ request()->routeIs('expert.article.create.form') ? 'active' : '' }}">Publier un article</a></li>
									</ul>
								</li> --}}


                                {{-- <li class="submenu">
									<a href="{{ route('expert.tickets') }}" class="{{ request()->routeIs('expert.tickets') ? 'active subdrop' : '' }}">
										<i class="ti ti-ticket"></i><span>Gestion Tickets</span>
										<span class="menu-arrow"></span>
									</a>
									<ul>
										<li><a href="{{ route('expert.tickets') }}" class="{{ request()->routeIs('expert.tickets') ? 'active' : '' }}">Tickets</a></li>
									</ul>
								</li> --}}

							</ul>
						</li>

						{{-- <li class="menu-title"><span>ADMINISTRATION</span></li>
						<li>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="{{ request()->routeIs('expert.settings.email') || request()->routeIs('expert.settings.maintenance') ? 'active subdrop' : '' }}">
                                        <i class="ti ti-settings"></i><span>Paramètres</span><span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="{{ route('expert.settings.email') }}" class="{{ request()->routeIs('expert.settings.email') ? 'active' : '' }}">Email</a></li>
                                        <li><a href="{{ route('expert.settings.maintenance') }}" class="{{ request()->routeIs('expert.settings.maintenance') ? 'active' : '' }}">Mode Maintenance</a></li>
                                    </ul>
                                </li>
                            </ul>
						</li>

                        --}}

                        <li class="menu-title"><span>MON COMPTE</span></li>
                        <li>
                            <ul>
                                <li class="{{ request()->routeIs('expert.myprofile') ? 'active' : '' }}">
                                    <a href="{{ route('expert.myprofile') }}">
                                        <i class="ti ti-circle-arrow-up"></i><span>Mon Profil</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('expert.parameters') ? 'active' : '' }}">
                                    <a href="{{ route('expert.parameters') }}">
                                        <i class="ti ti-settings"></i><span>Paramètres</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- <li class="menu-title"><span>FRONTEND</span></li>
						<li>
                            <ul>
                                <li class="{{ request()->routeIs('expert.services') ? 'active' : '' }}">
									<a href="{{ route('expert.services') }}">
										<i class="ti ti-smart-home"></i><span>Services</span>
									</a>
								</li>
                                <li class="{{ request()->routeIs('expert.services') ? 'active' : '' }}">
									<a href="{{ route('expert.services') }}">
										<i class="ti ti-smart-home"></i><span>Emplacements</span>
									</a>
								</li>

                            </ul>
						</li> --}}

						{{-- <li class="menu-title"><span>CONTENT</span></li>
						<li>
							<ul>
								<li>
									<a href="pages.html">
										<i class="ti ti-box-multiple"></i><span>Pages</span>
									</a>
								</li>
								<li class="submenu">
									<a href="javascript:void(0);">
										<i class="ti ti-brand-blogger"></i><span>Blogs</span>
										<span class="menu-arrow"></span>
									</a>
									<ul>
										<li><a href="blogs.html">All Blogs</a></li>
										<li><a href="blog-categories.html">Categories</a></li>
										<li><a href="blog-comments.html">Comments</a></li>
										<li><a href="blog-tags.html">Blog Tags</a></li>
									</ul>
								</li>
								<li>
									<a href="testimonials.html">
										<i class="ti ti-message-2"></i><span>Testimonials</span>
									</a>
								</li>
								<li>
									<a href="faq.html">
										<i class="ti ti-question-mark"></i><span>FAQ’S</span>
									</a>
								</li>
							</ul>
						</li> --}}
					</ul>
				</div>
			</div>
		</div>
		<!-- /Sidebar -->


        <style>
            @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@700&display=swap');
            .logo-text {
                font-size: 26px;
                font-weight: 900;
                text-transform: uppercase;
                letter-spacing: 1px;
                display: block;
                font-family: "Roboto", sans-serif;
            }

            .logo-normal {
                color: #2C3E50; /* Couleur principale */
            }

            .logo-small {
                font-size: 20px;
                color: #3498DB; /* Bleu */
            }

            .dark-logo1 {
                color: white;
                padding: 5px 10px 30px 5px;
                text-shadow: 1px 1px 3px rgba(247, 74, 0, 0.9);
            }
        </style>
