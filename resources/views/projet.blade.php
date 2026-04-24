<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projets</title>

    <link rel="stylesheet" href="{{ asset('css/projet.css') }}">
</head>

<body>

<div class="container_principale">

    <!-- ========== ETOILES ========== -->

    <div class="etoile star"></div>
    <div class="etoile star2"></div>
    <div class="etoile star3"></div>
    <div class="etoile star4"></div>

    <div class="etoile star5"></div>
    <div class="etoile star6"></div>
    <div class="etoile star7"></div>
    <div class="etoile star8"></div>

    <div class="etoile star9"></div>
    <div class="etoile star10"></div>
    <div class="etoile star11"></div>
    <div class="etoile star12"></div>
    <div class="etoile star13"></div>

    <div class="etoile star14"></div>
    <div class="etoile star15"></div>
    <div class="etoile star16"></div>
    <div class="etoile star17"></div>

    <div class="etoile star18"></div>
    <div class="etoile star19"></div>
    <div class="etoile star20"></div>
    <div class="etoile star21"></div>

    <div class="etoile star22"></div>
    <div class="etoile star23"></div>
    <div class="etoile star24"></div>
    <div class="etoile star25"></div>
    <div class="etoile star26"></div>

    <!-- ========== NAVBAR ========== -->

    <div class="cont_second">

        <nav class="Navigation">

            <div class="nav_box1">
                <button class="btn_tog">
                    <img src="{{ asset('image/hamburger-menu-icon-png-white-10.jpg') }}" width="30px">
                </button>
            </div>

            <div class="nav_box2">
                <a href="/">Accueil</a>
                <a href="/projet">Projects</a>
                <a href="/contact">Contact</a>
            </div>

            <div class="nav_box3">
                <div class="cont_gb">
                    <img src="{{ asset('image/hamburger-menu-icon-png-white-10.jpg') }}" width="30px">
                </div>
            </div>

        </nav>

        <div class="overlay"></div>

        <div class="menu-panel">
            <div class="menu-links">
                <a href="/">Accueil</a>
                <a href="/projet">Projects</a>
                <a href="/contact">Contact</a>
            </div>
        </div>

        <!-- ========== PROJETS ========== -->

        <section class="Projet">

            <h1>Mes Projets</h1>

            <div class="Project_compt">

                @foreach($projects as $project)

                    <div class="card">

                        <!-- IMAGE -->
                        <img src="{{ asset('uploads/' . $project->image_card) }}" width="100%">

                        <div class="card__contenu">

                            <!-- TITRE -->
                            <p class="card__title">{{ $project->title }}</p>

                            <!-- DESCRIPTION -->
                            <p class="card__description">{{ $project->subtitle }}</p>

                            <!-- LIVE DEMO -->
                            @if($project->live_demo)
                                <a href="{{ $project->live_demo }}" target="_blank">
                                    <button class="card__button">Live Demo</button>
                                </a>
                            @endif

                            <!-- PAGE PROJET -->
                            <a href="/projet/{{ $project->slug }}">
                                <a href="/projet/{{ $project->slug }}" class="card__button secondary">
    Savoir Plus
</a>
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

        <!-- ========== FOOTER ========== -->

        <footer>

            <div class="footer_container">

                <div class="footer_box">
                    <h3>Mon Portfolio</h3>
                    <p>
                        Développeur Backend, Web et Créateur de Jeux Vidéo.
                        Je transforme les idées en projets modernes.
                    </p>
                </div>

                <div class="footer_box">
                    <h3>Réseaux</h3>
                </div>

                <div class="footer_box">
                    <h3>Contact</h3>
                    <ul>
                        <li>Email : xxx@email.com</li>
                        <li>Téléphone : +243 xxx xxx xxx</li>
                        <li>Localisation : RDC</li>
                    </ul>
                </div>

            </div>

            <div class="footer_bottom">
                © 2026 Mon Portfolio | Tous droits réservés
            </div>

        </footer>

    </div>

</div>

<!-- SCRIPT MENU -->
<script>
const bouton = document.querySelector(".btn_tog");
const panel = document.querySelector(".menu-panel");
const overlay = document.querySelector(".overlay");

bouton.addEventListener("click", ()=> {
    panel.classList.toggle("active");
    overlay.classList.toggle("active");
});

overlay.addEventListener("click", () => {
    panel.classList.remove("active");
    overlay.classList.remove("active");
});
</script>

</body>
</html>