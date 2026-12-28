<?php

/*
 * Barre latérale et en-tête, communs à toutes les pages de l'espace client.
 * Variables à définir avant d'inclure ce fichier :
 * - $pageActuelle : 'dashboard', 'appareils', 'reparations' ou 'profil'
 * - $titrePage : titre affiché dans l'en-tête (h1)
 * - $sousTitrePage : phrase sous le titre
 * - $classeContenu : classe de la balise <main> qui suit cet include
 * - $classePage (optionnelle) : classe supplémentaire sur <body>, propre à la page
 *
 * La page qui inclut ce fichier doit avoir démarré la session et
 * déjà vérifié que la personne connectée est bien un client.
 */
?>
<body class="tr-client-page<?= isset($classePage) ? ' ' . htmlspecialchars($classePage) : '' ?>">

  <aside class="tr-client-sidebar">

    <div class="tr-client-brand-wrap">
      <a href="tableau-de-bord.php" class="tr-client-brand" aria-label="TechRelais — Tableau de bord">
        <span class="tr-client-logo-icon" aria-hidden="true">
          <i class="bi bi-laptop"></i>
          <i class="bi bi-wrench"></i>
        </span>

        <span>TechRelais</span>
      </a>

      <p>Espace client</p>
    </div>

    <nav class="tr-client-navigation" aria-label="Navigation client">

      <a href="tableau-de-bord.php"
         class="tr-client-nav-link <?= $pageActuelle === 'dashboard' ? 'active' : '' ?>"
         <?= $pageActuelle === 'dashboard' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-house-door" aria-hidden="true"></i>
        <span>Tableau de bord</span>
      </a>

      <a href="mes-appareils.php"
         class="tr-client-nav-link <?= $pageActuelle === 'appareils' ? 'active' : '' ?>"
         <?= $pageActuelle === 'appareils' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-laptop" aria-hidden="true"></i>
        <span>Mes appareils</span>
      </a>

      <a href="mes-reparations.php"
         class="tr-client-nav-link <?= $pageActuelle === 'reparations' ? 'active' : '' ?>"
         <?= $pageActuelle === 'reparations' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-wrench" aria-hidden="true"></i>
        <span>Mes réparations</span>
      </a>

      <a href="mon-profil.php"
         class="tr-client-nav-link <?= $pageActuelle === 'profil' ? 'active' : '' ?>"
         <?= $pageActuelle === 'profil' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-person" aria-hidden="true"></i>
        <span>Mon profil</span>
      </a>

    </nav>

    <div class="tr-client-sidebar-bottom">
      <a href="../public/accueil.php" class="tr-client-nav-link">
        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
        <span>Retour au site</span>
      </a>

      <a href="../public/deconnexion.php" class="tr-client-nav-link">
        <i class="bi bi-power" aria-hidden="true"></i>
        <span>Déconnexion</span>
      </a>
    </div>

  </aside>

  <div class="tr-client-main">

    <header class="tr-client-header">
      <div>
        <h1><?= htmlspecialchars($titrePage) ?></h1>
        <p><?= htmlspecialchars($sousTitrePage) ?></p>
      </div>

      <a href="mon-profil.php" class="tr-client-user">
        <span class="tr-client-avatar" aria-hidden="true">
          <?= strtoupper(mb_substr($_SESSION['utilisateur_prenom'], 0, 1) . mb_substr($_SESSION['utilisateur_nom'], 0, 1)) ?>
        </span>

        <span class="tr-client-user-info">
          <strong><?= htmlspecialchars($_SESSION['utilisateur_prenom'] . ' ' . $_SESSION['utilisateur_nom']) ?></strong>
          <span>Client</span>
        </span>
      </a>
    </header>

    <main class="<?= htmlspecialchars($classeContenu) ?>">
