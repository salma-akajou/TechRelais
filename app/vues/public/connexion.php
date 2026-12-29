<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/ConnexionControleur.php';

$controleur = new ConnexionControleur();
$donnees = $controleur->afficher();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Connexion — TechRelais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="tr-public-page tr-login-page">

  <main class="tr-login-layout">
    <div class="container">

      <div class="tr-login-brand-wrap">
        <a class="tr-brand" href="accueil.php" aria-label="TechRelais — Accueil">
          <span class="tr-brand-icon" aria-hidden="true">
            <i class="bi bi-laptop"></i>
            <i class="bi bi-wrench"></i>
          </span>

          <span>TechRelais</span>
        </a>
      </div>

      <div class="tr-login-card">

        <div class="tr-login-visual">
          <img
            src="../../assets/images/reparation-ordinateur.png"
            alt="Un professionnel répare un ordinateur portable à l’atelier"
            width="900"
            height="650"
          >

          <div class="tr-login-caption">
            <h2>Votre réparation, en toute clarté.</h2>
            <p>Retrouvez vos appareils, vos devis et le suivi de vos interventions.</p>
          </div>
        </div>

        <section class="tr-login-content" aria-labelledby="titre-connexion">

          <p class="tr-eyebrow">Espace TechRelais</p>
          <h1 id="titre-connexion">Heureux de vous retrouver.</h1>
          <p class="tr-login-intro">Connectez-vous pour accéder à votre espace.</p>

          <?php if (isset($donnees['erreurs']['general'])): ?>
            <p class="tr-login-message" role="status">
              <?= htmlspecialchars($donnees['erreurs']['general']) ?>
            </p>
          <?php endif; ?>

          <form method="post" novalidate>

            <div class="tr-login-field">
              <label for="email" class="form-label">Adresse e-mail</label>

              <input
                type="email"
                id="email"
                name="email"
                class="form-control<?= isset($donnees['erreurs']['email']) ? ' is-invalid' : '' ?>"
                placeholder="vous@exemple.fr"
                autocomplete="username"
                value="<?= htmlspecialchars($donnees['email']) ?>"
              >
              <?php if (isset($donnees['erreurs']['email'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['email']) ?></div>
              <?php endif; ?>
            </div>

            <div class="tr-login-field">
              <label for="mot_de_passe" class="form-label">Mot de passe</label>

              <div class="tr-login-password">
                <input
                  type="password"
                  id="mot_de_passe"
                  name="mot_de_passe"
                  class="form-control<?= isset($donnees['erreurs']['mot_de_passe']) ? ' is-invalid' : '' ?>"
                  placeholder="Votre mot de passe"
                  autocomplete="current-password"
                >

                <button
                  type="button"
                  id="boutonMotDePasse"
                  class="tr-login-eye"
                  aria-label="Afficher le mot de passe"
                  aria-controls="mot_de_passe"
                  aria-pressed="false"
                >
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
              </div>
              <?php if (isset($donnees['erreurs']['mot_de_passe'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['mot_de_passe']) ?></div>
              <?php endif; ?>
            </div>

            <button type="submit" class="tr-button tr-button-primary tr-login-submit">
              Se connecter
              <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </button>

            <div class="tr-login-info">
              <i class="bi bi-info-circle" aria-hidden="true"></i>
              <p>Votre compte est créé à l’atelier lors du dépôt de votre appareil.</p>
            </div>

          </form>

        </section>

      </div>

      <div class="tr-login-back">
        <a href="accueil.php">
          <i class="bi bi-arrow-left" aria-hidden="true"></i>
          Retour à l’accueil
        </a>
      </div>

    </div>
  </main>

  <script>
    const champMotDePasse = document.getElementById("mot_de_passe");
    const boutonMotDePasse = document.getElementById("boutonMotDePasse");
    const iconeMotDePasse = boutonMotDePasse.querySelector("i");

    boutonMotDePasse.addEventListener("click", function () {
      const afficher = champMotDePasse.type === "password";

      champMotDePasse.type = afficher ? "text" : "password";
      boutonMotDePasse.setAttribute("aria-pressed", String(afficher));
      boutonMotDePasse.setAttribute(
        "aria-label",
        afficher ? "Masquer le mot de passe" : "Afficher le mot de passe"
      );

      iconeMotDePasse.className = afficher ? "bi bi-eye-slash" : "bi bi-eye";
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
