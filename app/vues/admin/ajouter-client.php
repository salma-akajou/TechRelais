<?php

session_start();

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: ../public/connexion.php');
    exit;
}

if ($_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../client/tableau-de-bord.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/AjouterClientControleur.php';

$controleur = new AjouterClientControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'clients';
$titrePage = 'Ajouter un client';
$sousTitrePage = "Créez le compte du client lors de son premier dépôt à l'atelier.";
$classeContenu = 'tr-add-client-content';
$classePage = 'tr-add-client-page';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Ajouter un client — TechRelais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

      <div>
        <a href="clients.php" class="tr-admin-button tr-admin-button-outline">
          <i class="bi bi-arrow-left" aria-hidden="true"></i>
          Retour aux clients
        </a>
      </div>

      <form class="tr-add-client-form" method="post" action="ajouter-client.php" novalidate>

        <div class="tr-add-client-body">

          <section aria-labelledby="titre-coordonnees">
            <h2 id="titre-coordonnees">Coordonnées du client</h2>

            <div class="row g-4">

              <div class="col-md-6">
                <label for="nom" class="form-label">
                  Nom <span class="tr-required" aria-hidden="true">*</span>
                </label>
                <input type="text" class="form-control<?= isset($donnees['erreurs']['nom']) ? ' is-invalid' : '' ?>" id="nom" name="nom"
                       value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
                       placeholder="Nom du client" autocomplete="family-name" maxlength="50">
                <?php if (isset($donnees['erreurs']['nom'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['nom']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label for="prenom" class="form-label">
                  Prénom <span class="tr-required" aria-hidden="true">*</span>
                </label>
                <input type="text" class="form-control<?= isset($donnees['erreurs']['prenom']) ? ' is-invalid' : '' ?>" id="prenom" name="prenom"
                       value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>"
                       placeholder="Prénom du client" autocomplete="given-name" maxlength="50">
                <?php if (isset($donnees['erreurs']['prenom'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['prenom']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label for="email" class="form-label">
                  Adresse e-mail <span class="tr-required" aria-hidden="true">*</span>
                </label>
                <input type="email" class="form-control<?= isset($donnees['erreurs']['email']) ? ' is-invalid' : '' ?>" id="email" name="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       placeholder="client@exemple.fr" autocomplete="email" maxlength="100">
                <?php if (isset($donnees['erreurs']['email'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['email']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <label for="telephone" class="form-label">
                  Téléphone <span class="tr-required" aria-hidden="true">*</span>
                </label>
                <input type="tel" class="form-control<?= isset($donnees['erreurs']['telephone']) ? ' is-invalid' : '' ?>" id="telephone" name="telephone"
                       value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>"
                       placeholder="06 12 34 56 78" autocomplete="tel" maxlength="25">
                <?php if (isset($donnees['erreurs']['telephone'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['telephone']) ?></div>
                <?php endif; ?>
              </div>

            </div>
          </section>

          <section class="tr-add-client-access" aria-labelledby="titre-acces">

            <h2 id="titre-acces">Accès à l'espace client</h2>

            <label for="motdepasse" class="form-label">
              Mot de passe initial <span class="tr-required" aria-hidden="true">*</span>
            </label>

            <div class="tr-add-client-password">
              <input type="password" class="form-control<?= isset($donnees['erreurs']['mot_de_passe']) ? ' is-invalid' : '' ?>" id="motdepasse" name="mot_de_passe"
                     autocomplete="new-password" aria-describedby="aide-motdepasse">

              <button type="button" class="tr-add-client-eye" id="afficher-motdepasse"
                      aria-label="Afficher le mot de passe initial" aria-controls="motdepasse" aria-pressed="false">
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>

            <p class="tr-add-client-hint" id="aide-motdepasse">Au moins 8 caractères.</p>
            <?php if (isset($donnees['erreurs']['mot_de_passe'])): ?>
              <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['mot_de_passe']) ?></div>
            <?php endif; ?>

          </section>

        </div>

        <div class="tr-add-client-footer">
          <p><span class="tr-required" aria-hidden="true">*</span> Champs obligatoires</p>

          <div class="tr-add-client-actions">
            <a href="clients.php" class="tr-admin-button tr-add-client-cancel">Annuler</a>

            <button type="submit" class="tr-admin-button tr-admin-button-primary">
              Créer le client
            </button>
          </div>
        </div>

      </form>

<?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Afficher ou masquer le mot de passe.
    const champMotdepasse = document.getElementById("motdepasse");
    const boutonAfficher = document.getElementById("afficher-motdepasse");

    boutonAfficher.addEventListener("click", function () {
      const afficher = champMotdepasse.type === "password";

      champMotdepasse.type = afficher ? "text" : "password";

      boutonAfficher.setAttribute("aria-pressed", String(afficher));
      boutonAfficher.setAttribute(
        "aria-label",
        afficher ? "Masquer le mot de passe initial" : "Afficher le mot de passe initial"
      );

      boutonAfficher.querySelector("i").className = afficher ? "bi bi-eye-slash" : "bi bi-eye";
    });
  </script>

</body>
</html>
