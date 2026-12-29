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

require_once __DIR__ . '/../../controleurs/admin/AjouterAppareilControleur.php';

$controleur = new AjouterAppareilControleur();
$donnees = $controleur->afficher();

$clientPreselectionne = (int) ($_GET['client'] ?? 0);

$pageActuelle = 'appareils';
$titrePage = 'Ajouter un appareil';
$sousTitrePage = 'Enregistrez un appareil et associez-le à son propriétaire.';
$classeContenu = 'tr-add-device-content';
$classePage = 'tr-add-device-page';

$types = ['Ordinateur portable', 'Unité centrale', 'Écran', 'Clavier', 'Souris', 'Casque', 'Autre périphérique'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Ajouter un appareil — TechRelais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

      <div>
        <a href="appareils.php" class="tr-admin-button tr-admin-button-outline">
          <i class="bi bi-arrow-left" aria-hidden="true"></i>
          Retour aux appareils
        </a>
      </div>

      <form class="tr-add-device-form" id="form-appareil" method="post" action="ajouter-appareil.php" enctype="multipart/form-data" novalidate>

        <div class="tr-add-device-body">

          <h2>Informations de l'appareil</h2>

          <div class="tr-add-device-owner">
            <label for="client" class="form-label">
              Client propriétaire <span class="tr-device-required" aria-hidden="true">*</span>
            </label>

            <select class="form-select<?= isset($donnees['erreurs']['id_utilisateur']) ? ' is-invalid' : '' ?>" id="client" name="id_utilisateur">
              <option value="">Sélectionner un client</option>
              <?php foreach ($donnees['clients'] as $client): ?>
                <option value="<?= (int) $client['id_utilisateur'] ?>" <?= $clientPreselectionne === (int) $client['id_utilisateur'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($client['prenom'] . ' ' . $client['nom'] . ' — ' . $client['email']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?php if (isset($donnees['erreurs']['id_utilisateur'])): ?>
              <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['id_utilisateur']) ?></div>
            <?php endif; ?>
          </div>

          <div class="row g-4">

            <div class="col-lg-8">

              <div class="mb-4">
                <label for="type" class="form-label">
                  Type d'appareil <span class="tr-device-required" aria-hidden="true">*</span>
                </label>

                <select class="form-select<?= isset($donnees['erreurs']['type']) ? ' is-invalid' : '' ?>" id="type" name="type">
                  <option value="">Sélectionner un type</option>
                  <?php foreach ($types as $type): ?>
                    <option value="<?= htmlspecialchars($type) ?>" <?= ($_POST['type'] ?? '') === $type ? 'selected' : '' ?>>
                      <?= htmlspecialchars($type) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <?php if (isset($donnees['erreurs']['type'])): ?>
                  <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['type']) ?></div>
                <?php endif; ?>
              </div>

              <div class="row g-4 mb-4">

                <div class="col-md-6">
                  <label for="marque" class="form-label">
                    Marque <span class="tr-device-required" aria-hidden="true">*</span>
                  </label>
                  <input type="text" class="form-control<?= isset($donnees['erreurs']['marque']) ? ' is-invalid' : '' ?>" id="marque" name="marque"
                         value="<?= htmlspecialchars($_POST['marque'] ?? '') ?>"
                         placeholder="Ex. HP, Dell, Lenovo">
                  <?php if (isset($donnees['erreurs']['marque'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['marque']) ?></div>
                  <?php endif; ?>
                </div>

                <div class="col-md-6">
                  <label for="modele" class="form-label">
                    Modèle <span class="tr-device-required" aria-hidden="true">*</span>
                  </label>
                  <input type="text" class="form-control<?= isset($donnees['erreurs']['modele']) ? ' is-invalid' : '' ?>" id="modele" name="modele"
                         value="<?= htmlspecialchars($_POST['modele'] ?? '') ?>"
                         placeholder="Ex. Pavilion, OptiPlex">
                  <?php if (isset($donnees['erreurs']['modele'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['modele']) ?></div>
                  <?php endif; ?>
                </div>

              </div>

              <div>
                <label for="numero-serie" class="form-label">Numéro de série</label>
                <input type="text" class="form-control" id="numero-serie" name="numero_serie"
                       value="<?= htmlspecialchars($_POST['numero_serie'] ?? '') ?>"
                       placeholder="Numéro de série de l'appareil" aria-describedby="aide-serie">
                <p class="tr-add-device-hint" id="aide-serie">Facultatif</p>
              </div>

            </div>

            <div class="col-lg-4">
              <label for="photo" class="form-label">Photo de l'appareil</label>

              <div class="tr-add-device-photo">

                <div class="tr-add-device-preview">
                  <div id="photo-placeholder">
                    <i class="bi bi-image" aria-hidden="true"></i>
                    <p>Aucune photo sélectionnée</p>
                  </div>

                  <img id="photo-apercu" alt="Aperçu de la photo sélectionnée" hidden>
                </div>

                <input type="file" id="photo" name="photo" class="visually-hidden tr-add-device-file"
                       accept="image/jpeg,image/png" aria-describedby="aide-photo">

                <label for="photo" class="tr-add-device-photo-button">Choisir une photo</label>

                <p class="tr-add-device-hint" id="aide-photo">JPG ou PNG · Facultatif</p>

                <p id="erreur-photo" class="tr-add-device-photo-error" role="alert" <?= isset($donnees['erreurs']['photo']) ? '' : 'hidden' ?>><?= isset($donnees['erreurs']['photo']) ? htmlspecialchars($donnees['erreurs']['photo']) : '' ?></p>

              </div>
            </div>

          </div>

        </div>

        <div class="tr-add-device-footer">
          <p><span class="tr-device-required" aria-hidden="true">*</span> Champs obligatoires</p>

          <div class="tr-add-device-actions">
            <a href="appareils.php" class="tr-admin-button tr-add-device-cancel">Annuler</a>

            <button type="submit" class="tr-admin-button tr-admin-button-primary">
              Enregistrer l'appareil
            </button>
          </div>
        </div>

      </form>

<?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Aperçu de la photo choisie, avant l'envoi du formulaire.
    const photo = document.getElementById("photo");
    const apercu = document.getElementById("photo-apercu");
    const placeholder = document.getElementById("photo-placeholder");
    const erreurPhoto = document.getElementById("erreur-photo");

    let adresseApercu = null;

    function reinitialiserApercu() {
      if (adresseApercu) {
        URL.revokeObjectURL(adresseApercu);
        adresseApercu = null;
      }

      apercu.hidden = true;
      apercu.removeAttribute("src");
      placeholder.hidden = false;
    }

    photo.addEventListener("change", function () {
      reinitialiserApercu();
      erreurPhoto.hidden = true;

      const fichier = photo.files[0];

      if (!fichier) {
        return;
      }

      if (!["image/jpeg", "image/png"].includes(fichier.type)) {
        photo.value = "";

        erreurPhoto.textContent = "Choisissez une image JPG ou PNG.";
        erreurPhoto.hidden = false;
        return;
      }

      adresseApercu = URL.createObjectURL(fichier);
      apercu.src = adresseApercu;
      apercu.hidden = false;
      placeholder.hidden = true;
    });
  </script>

</body>
</html>
