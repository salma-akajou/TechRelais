<?php

/*
 * Barre latérale et en-tête, communs à toutes les pages admin.
 * Variables à définir avant d'inclure ce fichier :
 * - $pageActuelle : 'dashboard', 'clients', 'appareils' ou 'reparations'
 * - $titrePage : titre affiché dans l'en-tête (h1)
 * - $sousTitrePage : phrase sous le titre
 * - $classeContenu : classe de la balise <main> qui suit cet include
 * - $classePage (optionnelle) : classe supplémentaire sur <body>, propre à la page
 *
 * La page qui inclut ce fichier doit avoir démarré la session et
 * déjà vérifié que la personne connectée est bien l'administrateur.
 */
?>
<body class="tr-admin-page<?= isset($classePage) ? ' ' . htmlspecialchars($classePage) : '' ?>">

  <aside class="tr-admin-sidebar">

    <div class="tr-admin-brand-wrap">
      <a href="tableau-de-bord.php" class="tr-admin-brand">
        <span class="tr-admin-logo-icon" aria-hidden="true">
          <i class="bi bi-laptop"></i>
          <i class="bi bi-wrench"></i>
        </span>

        <span>TechRelais</span>
      </a>

      <p>Espace administrateur</p>
    </div>

    <nav class="tr-admin-navigation" aria-label="Navigation administrateur">

      <a href="tableau-de-bord.php"
         class="tr-admin-nav-link <?= $pageActuelle === 'dashboard' ? 'active' : '' ?>"
         <?= $pageActuelle === 'dashboard' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-house-door" aria-hidden="true"></i>
        <span>Tableau de bord</span>
      </a>

      <a href="clients.php"
         class="tr-admin-nav-link <?= $pageActuelle === 'clients' ? 'active' : '' ?>"
         <?= $pageActuelle === 'clients' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-people" aria-hidden="true"></i>
        <span>Clients</span>
      </a>

      <a href="appareils.php"
         class="tr-admin-nav-link <?= $pageActuelle === 'appareils' ? 'active' : '' ?>"
         <?= $pageActuelle === 'appareils' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-laptop" aria-hidden="true"></i>
        <span>Appareils</span>
      </a>

      <a href="reparations.php"
         class="tr-admin-nav-link <?= $pageActuelle === 'reparations' ? 'active' : '' ?>"
         <?= $pageActuelle === 'reparations' ? 'aria-current="page"' : '' ?>>
        <i class="bi bi-wrench" aria-hidden="true"></i>
        <span>Réparations</span>
      </a>

    </nav>

    <div class="tr-admin-sidebar-bottom">
      <a href="../public/accueil.php" class="tr-admin-nav-link">
        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
        <span>Retour au site</span>
      </a>

      <a href="../public/deconnexion.php" class="tr-admin-nav-link">
        <i class="bi bi-power" aria-hidden="true"></i>
        <span>Déconnexion</span>
      </a>
    </div>

  </aside>

  <div class="tr-admin-main">

    <header class="tr-admin-header">
      <div>
        <h1><?= htmlspecialchars($titrePage) ?></h1>
        <p><?= htmlspecialchars($sousTitrePage) ?></p>
      </div>

      <div class="tr-admin-user">
        <span class="tr-admin-avatar" aria-hidden="true">
          <?= strtoupper(mb_substr($_SESSION['utilisateur_prenom'], 0, 1) . mb_substr($_SESSION['utilisateur_nom'], 0, 1)) ?>
        </span>

        <div class="tr-admin-user-info">
          <strong><?= htmlspecialchars($_SESSION['utilisateur_prenom'] . ' ' . $_SESSION['utilisateur_nom']) ?></strong>
          <span>Administrateur</span>
        </div>
      </div>
    </header>

    <main class="<?= htmlspecialchars($classeContenu) ?>">
