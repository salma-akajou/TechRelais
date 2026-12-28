<?php

/*
 * Navigation publique, commune aux pages publiques.
 * Variable à définir avant d'inclure ce fichier : $pageActuelle ('accueil' ou '').
 */
?>
<header class="tr-header">
  <nav class="navbar navbar-expand-lg tr-navbar" aria-label="Navigation principale">
    <div class="container">

      <a class="tr-brand" href="accueil.php">
        <span class="tr-brand-icon" aria-hidden="true">
          <i class="bi bi-laptop"></i>
          <i class="bi bi-wrench"></i>
        </span>

        <span>TechRelais</span>
      </a>

      <button
        class="navbar-toggler tr-menu-toggle"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navigationPublique"
        aria-controls="navigationPublique"
        aria-expanded="false"
        aria-label="Afficher le menu"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navigationPublique">

        <ul class="navbar-nav mx-auto tr-nav-links">
          <li class="nav-item">
            <a class="nav-link <?= $pageActuelle === 'accueil' ? 'active' : '' ?>" href="accueil.php">
              Accueil
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="accueil.php#services">Services</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="accueil.php#apropos">À propos</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="accueil.php#contact">Contact</a>
          </li>
        </ul>

        <a href="connexion.php" class="tr-button tr-button-primary">
          Connexion
        </a>

      </div>
    </div>
  </nav>
</header>
