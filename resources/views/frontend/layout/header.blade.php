<header class="header-tia">
  <div class="header-tia__container">
    <a href="{{ route('home') }}">
        <img src="{{ asset('assets/images/favicon.png') }}" alt="logo TIA" class="logo-img img-fluid">
    </a>

    {{-- <img src="{{ asset('assets/images/favicon.png') }}" alt="logo TIA" class="logo-img img-fluid"> --}}

    <div class="header-tia__menu-toggle" id="mobile-menu">&#9776;</div>
    <nav class="header-tia__nav" id="navbar">
      <ul class="header-tia__nav-list">
        <li class="has-submenu">
          <a href="#">QUI SOMMES-NOUS ?  <i class="fas fa-chevron-down" style="padding-left: 10px"></i></a>
          <ul class="submenu">
            <li class="has-submenu">
              <a href="#">Notre raison d’être? <i class="fas fa-chevron-right"></i></a>
              <ul class="submenu">
                <li><a href="#">Nos convictions</a></li>
                <li><a href="#">Notre vision</a></li>
              </ul>
            </li>
            <li><a href="#">Notre équipe</a></li>
            <li><a href="{{ route('contact') }}">Nous Contacter</a></li>
          </ul>
        </li>

        <li class="has-submenu">
          <a href="#">POURQUOI NOUS CONSULTER ?  <i class="fas fa-chevron-down" style="padding-left: 10px"></i></a>
          <ul class="submenu">
            <li><a href="#">Sourcing d'expert</a></li>
            <li><a href="#">Gestion de projets</a></li>
            <li><a href="#">Accompagnement stratégique</a></li>
            <li><a href="#">Levée de fonds</a></li>
          </ul>
        </li>

        <li class="has-submenu">
          <a href="#">NOS METIERS  <i class="fas fa-chevron-down" style="padding-left: 10px"></i></a>
          <ul class="submenu">
            <li class="has-submenu">
              <a href="#">FINANCES & INVESTISSEMENTS <i class="fas fa-chevron-right"></i></a>
              <ul class="submenu">
                <li><a href="#">Finances Innovants</a></li>
                <li><a href="#">Levées de fonds</a></li>
                <li><a href="#">Croissance Fintechs</a></li>
                <li><a href="#">Contrôle de Gestion</a></li>
              </ul>
            </li>
            <li class="has-submenu">
              <a href="#">INGÉNIERIE FINANCIÈRE <i class="fas fa-chevron-right"></i></a>
              <ul class="submenu">
                <li><a href="#">Conseils</a></li>
              </ul>
            </li>
            <li class="has-submenu">
              <a href="#">OPTIMISATION ET ACCOMPAGNEMENT EN INTELLIGENCES ECONOMIQUES  <i class="fas fa-chevron-right"></i></a>
              <ul class="submenu">
                <li><a href="#">Fiscalité</a></li>
                <li><a href="#">Accès au marché</a></li>
                <li><a href="#">Stratégie</a></li>
              </ul>
            </li>
            <li><a href="#">ÉDUCATION & FORMATIONS</a></li>
          </ul>
        </li>

        <li class="has-submenu">
          <a href="#">CARRIÈRES  <i class="fas fa-chevron-down" style="padding-left: 10px"></i></a>
          <ul class="submenu">
            <li class="has-submenu">
              <a href="#">Pourquoi nous rejoindre ?</a>
               <a href="#">Accès aux opportunités</a>
                <a href="#">Développement de carrières</a>
                <a href="#">Service de représentation</a>
                <a href="#">Communauté pro</a>
              {{-- <ul class="submenu">
                <li><a href="#">Accès aux opportunités</a></li>
                <li><a href="#">Développement de carrières</a></li>
                <li><a href="#">Service de représentation</a></li>
                <li><a href="#">Communauté pro</a></li>
              </ul> --}}
            </li>
          </ul>
        </li>

        <li class="">
          <a href="{{ route('blogs') }}">BLOGS  </a>
          <ul class="submenu">
            {{-- <li class="has-submenu">
              <a href="#">Pourquoi nous rejoindre ?</a>
               <a href="#">Accès aux opportunités</a>
                <a href="#">Développement de carrières</a>
                <a href="#">Service de représentation</a>
                <a href="#">Communauté pro</a>
            </li> --}}
          </ul>
        </li>
      </ul>

      <div class="header-tia__auth">
        <a href="{{ route('expert.register') }}" class="btn">S'inscrire</a>
        <a href="{{ route('expert.login') }}" class="btn">Se connecter</a>
      </div>
    </nav>
  </div>
</header>

<style>
    .header-tia {
        /* background: linear-gradient(to bottom, #110080, #fff); */
        background: linear-gradient(to bottom, #017019, #fff);
        /* background-color: #017019; */
        padding: 10px 0;
        color: white;
        font-family: 'Catamaran', sans-serif;
    }

    .logo-img {
        width: 120px;
        height: 100px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    @media (max-width: 576px) {
        .logo-img {
            width: 120px;
            height: 80px;
        }
    }

    .header-tia__container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .header-tia__logo a {
        color: #fff;
        text-decoration: none;
        font-size: 26px;
        font-weight: 700;
    }
    .header-tia__menu-toggle {
        display: none;
        font-size: 28px;
        color: #fff;
        cursor: pointer;
    }

    .header-tia__nav {
        display: flex;
        align-items: center;
    }

    .header-tia__nav-list {
        list-style: none;
        display: flex;
        gap: 10px;
        margin: 0;
        padding: 0;
        flex-wrap: wrap;
    }

    .header-tia__nav-list li {
        position: relative;
    }

    .header-tia__nav-list > li > a {
        color: #fff;
        text-decoration: none;
        padding: 5px 6px;
        display: flex;
        align-items: center;
        transition: color 0.3s ease;
    }

        .header-tia__nav-list a {
            font-weight: bold;
        }


    .header-tia__nav-list > li > a:hover {
        color: #cce9ff;
    }

    .arrow {
        font-size: 10px;
        margin-left: 6px;
    }

    /* SOUS-MENUS */
    .submenu {
        display: none;
        position: absolute;
        background-color: #ffffff;
        border-radius: 6px;
        padding: 10px 0;
        top: 100%;
        left: 0;
        min-width: 230px;
        z-index: 999;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        transition: all 0.2s ease-in-out;
    }

    .submenu li a {
        color: #333;
        padding: 10px 16px;
        display: block;
        text-decoration: none;
        font-size: 15px;
    }
        .header-tia__container {
                padding: 10px 15px;
            }

    .submenu li a:hover {
        background-color: #f5f8ff;
        color: #024a11;
        border-radius: 4px;
    }

    .submenu li {
        position: relative;
    }

    .has-submenu:hover > .submenu {
        display: block;
    }

    .submenu .submenu {
        top: 0;
        left: 100%;
    }

    /* AUTH BUTTONS */
    .header-tia__auth {
        margin-left: 30px;
        display: flex;
        gap: 10px;
    }

    .btn {
        /* background-color: #23ace7; */

        background-color: #e51405;

        color: #fff;
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        transition: background 0.3s ease;
    }

    .btn:hover {
        background-color: #f97a0c;
    }

    /* RESPONSIVE */
    @media (max-width: 991px) {
        .header-tia__menu-toggle {
        display: block;
        }

        .header-tia__nav {
        display: none;
        width: 100%;
        flex-direction: column;
        background-color: #ffffff; /* 🌟 fond clair du menu mobile */
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding-bottom: 20px;
        }

        .header-tia__nav.active {
        display: flex;
        }

        .header-tia__nav-list {
        flex-direction: column;
        width: 100%;
        }

        .header-tia__nav-list li {
        width: 100%;
        border-bottom: 1px solid #ececec; /* 🔲 séparateur clair */
        }

        .header-tia__nav-list > li > a {
        padding: 10px 15px;
        font-size: 16px;
        font-weight: 500;
        color: #000501; /* 🖋️ texte bleu foncé */
        background-color: #f9f9f9;
        }

        .header-tia__nav-list > li > a:hover {
        background-color: #eef4ff;
        color: #078a3c;
        }

        .submenu {
        position: static;
        display: none;
        padding: 0;
        background-color: #ffffff;
        box-shadow: none;
        }

        .has-submenu.active > .submenu {
        display: block;
        }

        .submenu li a {
        padding: 12px 30px; /* indentation des sous-menus */
        background-color: #f7faff;
        color: #010703;
        font-size: 15px;
        }

        .submenu li a:hover {
        background-color: #e3efff;
        }

        .submenu .submenu li a {
        padding-left: 45px; /* niveau 3 plus décalé */
        background-color: #f0f8ff;
        }

        .header-tia__auth {
        flex-direction: row;
        justify-content: center;
        flex-wrap: wrap;
        margin: 10px;
        margin-bottom: 0;
        gap: 10px;
        }

        .btn {
        text-align: center;
        padding: 8px 16px;
        white-space: nowrap;
        }

    }
</style>
<script>
  document.getElementById('mobile-menu').addEventListener('click', function () {
    document.getElementById('navbar').classList.toggle('active');
  });

  // Gérer l’ouverture des sous-menus sur mobile
  const submenuParents = document.querySelectorAll('.has-submenu > a');
  submenuParents.forEach(link => {
    link.addEventListener('click', function (e) {
      if (window.innerWidth <= 991) {
        e.preventDefault();
        const parentLi = this.parentElement;
        parentLi.classList.toggle('active');
      }
    });
  });
</script>


