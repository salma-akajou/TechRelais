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

require_once __DIR__ . '/../../controleurs/admin/ModifierClientControleur.php';

$controleur = new ModifierClientControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'clients';
$titrePage = 'Modifier un client';
$sousTitrePage = 'Mettez à jour les coordonnées du client.';
$classeContenu = 'tr-add-client-content';
$classePage = 'tr-add-client-page';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Modifier un client — TechRelais</title>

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

      <?php if ($donnees === null): ?>

        <p class="tr-admin-banner tr-admin-banner-error">Ce client est introuvable.</p>

      <?php else: ?>

        <?php $client = $donnees['client']; ?>

        <form class="tr-add-client-form" method="post" action="modifier-client.php?id=<?= (int) $client['id_utilisateur'] ?>">
          <input type="hidden" name="id_utilisateur" value="<?= (int) $client['id_utilisateur'] ?>">

          <div class="tr-add-client-body">

            <h2>Coordonnées du client</h2>

            <div class="row g-4">

              <div class="col-md-6">
                <label for="nom" class="form-label">
                  Nom <span class="tr-required" aria-hidden="true">*</span>
                </label>
                <input type="text" class="form-control" id="nom" name="nom"
                       value="<?= htmlspecialchars($client['nom']) ?>"
                       autocomplete="family-name" maxlength="50" required>
              </div>

              <div class="col-md-6">
                <label for="prenom" class="form-label">
                  Prénom <span class="tr-required" aria-hidden="true">*</span>
                </label>
                <input type="text" class="form-control" id="prenom" name="prenom"
                       value="<?= htmlspecialchars($client['prenom']) ?>"
                       autocomplete="given-name" maxlength="50" required>
              </div>

              <div class="col-md-6">
                <label for="email" class="form-label">
                  Adresse e-mail <span class="tr-required" aria-hidden="true">*</span>
                </label>
                <input type="email" class="form-control" id="email" name="email"
                       value="<?= htmlspecialchars($client['email']) ?>"
                       autocomplete="email" maxlength="100" required>
              </div>

              <div class="col-md-6">
                <label for="telephone" class="form-label">
                  Téléphone <span class="tr-required" aria-hidden="true">*</span>
                </label>
                <input type="tel" class="form-control" id="telephone" name="telephone"
                       value="<?= htmlspecialchars($client['telephone']) ?>"
                       autocomplete="tel" maxlength="25" required>
              </div>

            </div>

            <?php foreach ($donnees['erreurs'] as $erreur): ?>
              <p class="tr-add-client-message tr-add-client-message-error" role="status">
                <?= htmlspecialchars($erreur) ?>
              </p>
            <?php endforeach; ?>

          </div>

          <div class="tr-add-client-footer">
            <p><span class="tr-required" aria-hidden="true">*</span> Champs obligatoires</p>

            <div class="tr-add-client-actions">
              <a href="clients.php" class="tr-admin-button tr-add-client-cancel">Annuler</a>

              <button type="submit" class="tr-admin-button tr-admin-button-primary">
                Enregistrer les modifications
              </button>
            </div>
          </div>

        </form>

      <?php endif; ?>

<?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
