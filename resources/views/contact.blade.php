<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
</head>
<body>

<div class="container">

<!-- NAV -->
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
            <img src="{{ asset('image/logo/172473_globe_global_internet_icon.png') }}" width="30px">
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

<!-- SECTION -->
<section class="sect_principale">

    <!-- CUBE -->
    <div class="container_cube">

    <div class="cube">

        <span class="face front"></span>
        <span class="face back"></span>
        <span class="face right"></span>
        <span class="face left"></span>
        <span class="face top"></span>
        <span class="face bottom"></span>

    </div>

</div>

    <!-- FORM -->
    <div class="gauche">
        <div class="contact_card">

            <form method="POST" action="#">
                @csrf

                <h2>Contact</h2>

                <div class="form_group">
                    <label>Nom</label>
                    <input type="text" placeholder="Votre nom">
                </div>

                <div class="form_group">
                    <label>Raison du contact</label>
                    <select>
                        <option>Collaboration</option>
                        <option>Projet Web</option>
                        <option>Backend</option>
                        <option>Jeux Vidéo</option>
                        <option>Autre</option>
                    </select>
                </div>

                <div class="form_group">
                    <label>Adresse</label>
                    <input type="text" placeholder="Votre adresse">
                </div>

                <div class="form_group">
                    <label>Contact</label>
                    <input type="number" placeholder="Votre numéro">
                </div>

                <div class="form_group">
                    <label>Message</label>
                    <textarea placeholder="Votre message"></textarea>
                </div>

                <button type="submit">Envoyer</button>

            </form>

        </div>
    </div>

</section>

<!-- FOOTER -->
<footer>
    <div class="footer_container">

        <div class="footer_box">
            <h3>Mon Portfolio</h3>
            <p>
                Développeur Backend, Web et Créateur de Jeux Vidéo.
            </p>
        </div>

        <div class="footer_box">
            <h3>Réseaux</h3>
        </div>

        <div class="footer_box">
            <h3>Contact</h3>
            <ul>
                <li>Email : Leandrepaar@email.com</li>
                <li>Téléphone : +243 849 772 947</li>
                <li>Localisation : RDC</li>
            </ul>
        </div>

    </div>

    <div class="footer_bottom">
        © 2026 Mon Portfolio | Tous droits réservés
    </div>
</footer>

</div>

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