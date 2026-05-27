

		<!-- Sidebar -->
		<div class="sidebar" id="sidebar">
			<!-- Logo -->
			{{-- <div class="sidebar-logo">
				<a href="{{ route('admin.dashboard') }}" class="logo logo-normal">
					<img src="{{ asset('assets/back/img/logo.svg') }}" alt="Logo">
				</a>
				<a href="{{ route('admin.dashboard') }}" class="logo-small">
					<img src="{{ asset('assets/back/img/logo-small.svg') }}" alt="Logo">
				</a>
				<a href="{{ route('admin.dashboard') }}" class="dark-logo">
					<img src="{{ asset('assets/back/img/logo-white.svg') }}" alt="Logo">
				</a>
			</div> --}}
            <div class="sidebar-logo">
                <a href="{{ route('admin.dashboard') }}" class="logo-text dark-logo1">First TIA</a>
                <a href="{{ route('admin.dashboard') }}" class="logo-small">
					<img src="{{ asset('assets/images/favicon.png') }}" alt="Logo">
				</a>
            </div>
			<!-- /Logo -->
			<div class="sidebar-inner slimscroll">
				<div id="sidebar-menu" class="sidebar-menu">
					<ul>
						<li class="menu-title"><span>SUPER ADMIN</span></li>
						<li>
							<ul>
								<li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
									<a href="{{ route('admin.dashboard') }}">
										<i class="ti ti-smart-home"></i><span>Tableau de bord</span>
										<span class="badge badge-danger fs-10 fw-medium text-white p-1"><i class="ti ti-shield-lock text-white"></i></span>
									</a>
								</li>
                                <li class="{{ request()->routeIs('admin.categories') ? 'active' : '' }}">
                                    <a href="{{ route('admin.categories') }}">
                                        <i class="ti ti-layout-grid-add"></i><span>Catégories</span>
                                    </a>
                                </li>
                                <li class="submenu">
									<a href="{{ route('admin.experts') }}" class="{{ request()->routeIs('admin.experts', 'admin.expert.details', 'admin.expert.add.form') ? 'active subdrop' : '' }}">
										<i class="ti ti-brain"></i><span>Gestion Experts</span>
										<span class="menu-arrow"></span>
									</a>
									<ul>
										<li><a href="{{ route('admin.experts') }}" class="{{ request()->routeIs('admin.experts', 'admin.expert.details') ? 'active' : '' }}">Tous les experts</a></li>
                                        <li><a href="{{ route('admin.expert.add.form') }}" class="{{ request()->routeIs('admin.expert.add.form') ? 'active' : '' }}">Ajouter un expert</a></li>
									</ul>
								</li>

                                <li class="submenu">
									<a href="{{ route('admin.clients') }}" class="{{ request()->routeIs(['admin.clients', 'admin.client.details']) ? 'active subdrop' : '' }}">
										<i class="ti ti-box"></i><span>Gestion Clients</span>
										<span class="menu-arrow"></span>
									</a>
									<ul>
                                        <li><a href="{{ route('admin.clients') }}" class="{{ request()->routeIs('admin.clients', 'admin.client.details') ? 'active' : '' }}">Tous les clients</a></li>
                                        <li><a href="#" class="{{ request()->routeIs('admin.client.create') ? 'active' : '' }}" data-bs-toggle="modal" data-bs-target="#add_client">Ajouter un Client</a></li>
									</ul>
								</li>

                                <li class="submenu">
									<a href="{{ route('admin.projects') }}" class="{{ request()->routeIs('admin.projects', 'admin.project.details', 'admin.project.create.form', 'admin.project.assign.form') ? 'active subdrop' : '' }}">
										<i class="ti ti-box"></i><span>Gestion Projets</span>
										<span class="menu-arrow"></span>
									</a>
									<ul>
                                        <li><a href="{{ route('admin.projects') }}" class="{{ request()->routeIs('admin.projects', 'admin.project.details') ? 'active' : '' }}">Tous les projets</a></li>
                                        <li><a href="{{ route('admin.project.create.form') }}" class="{{ request()->routeIs('admin.project.create.form') ? 'active' : '' }}">Ajouter un projet</a></li>
                                        <li><a href="{{ route('admin.project.assign.form') }}" class="{{ request()->routeIs('admin.project.assign.form') ? 'active' : '' }}">Attribuer un projet</a></li>
									</ul>
								</li>


                                <li class="submenu">
									<a href="{{ route('admin.teams') }}" class="{{ request()->routeIs('admin.teams', 'admin.team.add.form') ? 'active subdrop' : '' }}">
										<i class="ti ti-users"></i><span>Gestion Équipes</span>
										<span class="menu-arrow"></span>
									</a>
									<ul>
										<li><a href="{{ route('admin.teams') }}" class="{{ request()->routeIs('admin.teams') ? 'active' : '' }}">
                                            Tous les équipes</a>
                                        </li>
                                        <li><a href="{{ route('admin.team.add.form') }}" class="{{ request()->routeIs('admin.team.add.form') ? 'active' : '' }}">
                                            Ajouter une équipe</a>
                                        </li>
									</ul>
								</li>
                                <li class="submenu">
									<a href="{{ route('admin.articles') }}" class="{{ request()->routeIs('admin.articles') ? 'active subdrop' : '' }}">
										<i class="ti ti-news"></i><span>Gestion Articles</span><span class="menu-arrow"></span>
									</a>
									<ul>
										<li><a href="{{ route('admin.articles') }}" class="{{ request()->routeIs('admin.articles') ? 'active' : '' }}">Articles</a></li>
									</ul>
								</li>
                                {{-- <li class="{{ request()->routeIs('admin.galleries') ? 'active' : '' }}">
                                    <a href="{{ route('admin.galleries') }}">
                                        <i class="ti ti-photo"></i><span>Galeries</span>
                                    </a>
                                </li> --}}

                                <li class="menu-title" style="margin-top: 20px" ><span>GESTION ESPACE EXPERT</span></li>
                                <li class="{{ request()->routeIs('admin.skills') ? 'active' : '' }}">
                                    <a href="{{ route('admin.skills') }}">
                                        <i class="ti ti-tools"></i><span>Compétences</span>
                                        <span class="badge badge-success fs-10 fw-medium text-white p-1"> Nouveau</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('admin.interests') ? 'active' : '' }}">
                                    <a href="{{ route('admin.interests') }}">
                                        <i class="ti ti-heart"></i>
                                        <span>Centre d'intérêts </span>
                                    </a>
                                </li>

                                 <li class="menu-title" style="margin-top: 20px" ><span>GESTION DE CONTENU</span></li>
                                <li class="submenu">
									<a href="{{ route('admin.pages') }}" class="{{ request()->routeIs(['admin.pages', 'admin.page.edit', 'admin.page.add.form', 'admin.sections', 'admin.sliders', 'admin.section.edit','admin.slider.edit']) ? 'active subdrop' : '' }}">
                                         <i class="fa fa-book"></i><span>Pages</span>
										<span class="menu-arrow"></span>
									</a>
									<ul>
                                        {{-- <li><a href="{{ route('admin.pages') }}" class="{{ request()->routeIs('admin.pages') ? 'active' : '' }}">Toutes les pages</a></li> --}}
                                        {{-- <li><a href="{{ route('admin.page.add.form') }}" class="{{ request()->routeIs('admin.page.add.form') ? 'active' : '' }}">Nouvelle page</a></li> --}}
                                        <li><a href="{{ route('admin.sections') }}" class="{{ request()->routeIs('admin.sections', 'admin.section.edit') ? 'active' : '' }}">Sections</a></li>
                                        {{-- <li><a href="{{ route('admin.sliders') }}" class="{{ request()->routeIs('admin.sliders') ? 'active' : '' }}">Accueil: Sliders</a></li> --}}
									</ul>
								</li>
                                <li class="{{ request()->routeIs('admin.contacts') ? 'active' : '' }}">
                                    <a href="{{ route('admin.contacts') }}">
                                        <i class="ti ti-phone"></i>
                                        <span>Contacts </span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('admin.socials.*') ? 'active' : '' }}">
                                    <a href="{{ route('admin.socials') }}">
                                        <i class="ti ti-brand-facebook"></i><span>Réseaux Sociaux</span>
                                        <span class="badge badge-primary fs-10 fw-medium text-white p-1"> + Footer</span>
                                    </a>
                                </li>


                                <li class="menu-title" style="margin-top: 20px" ><span>PARAMÈTRES DU SYSTÈME</span></li>

                                <li class="{{ request()->routeIs('admin.domains') ? 'active' : '' }}">
                                    <a href="{{ route('admin.domains') }}">
                                        <i class="ti ti-chart-dots"></i><span>Domaines d'activités</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('admin.services') ? 'active' : '' }}">
                                    <a href="{{ route('admin.services') }}">
                                        <i class="ti ti-target"></i><span>Services Offerts</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('admin.countries') ? 'active' : '' }}">
                                    <a href="{{ route('admin.countries') }}">
                                        <i class="ti ti-world"></i><span>Configurer les Pays</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('admin.locations') ? 'active' : '' }}">
                                    <a href="{{ route('admin.locations') }}">
                                        <i class="ti ti-map-pin"></i><span>Emplacements</span>
                                    </a>
                                </li>

                                {{-- <li class="submenu">
									<a href="{{ route('admin.tickets') }}" class="{{ request()->routeIs('admin.tickets') ? 'active subdrop' : '' }}">
										<i class="ti ti-ticket"></i><span>Gestion Tickets</span>
										<span class="menu-arrow"></span>
									</a>
									<ul>
										<li><a href="{{ route('admin.tickets') }}" class="{{ request()->routeIs('admin.tickets') ? 'active' : '' }}">Tickets</a></li>
									</ul>
								</li> --}}

							</ul>
						</li>

						{{-- <li class="menu-title"><span>ADMINISTRATION</span></li>
						<li>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="{{ request()->routeIs('admin.settings.email') || request()->routeIs('admin.settings.maintenance') ? 'active subdrop' : '' }}">
                                        <i class="ti ti-settings"></i><span>Paramètres</span><span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="{{ route('admin.settings.email') }}" class="{{ request()->routeIs('admin.settings.email') ? 'active' : '' }}">Email</a></li>
                                        <li><a href="{{ route('admin.settings.maintenance') }}" class="{{ request()->routeIs('admin.settings.maintenance') ? 'active' : '' }}">Mode Maintenance</a></li>
                                    </ul>
                                </li>
                            </ul>
						</li> --}}

                        <li class="menu-title"><span>MON COMPTE</span></li>
                        <li>
                            <ul>
                                <li class="{{ request()->routeIs('admin.myprofile') ? 'active' : '' }}">
                                    <a href="{{ route('admin.myprofile') }}">
                                        <i class="ti ti-circle-arrow-up"></i><span>Mon Profil</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- <li class="menu-title"><span>FRONTEND</span></li>
						<li>
                            <ul>
                                <li class="{{ request()->routeIs('admin.services') ? 'active' : '' }}">
									<a href="{{ route('admin.services') }}">
										<i class="ti ti-smart-home"></i><span>Services</span>
									</a>
								</li>
                                <li class="{{ request()->routeIs('admin.services') ? 'active' : '' }}">
									<a href="{{ route('admin.services') }}">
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
                font-size: 30px;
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

