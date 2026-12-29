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

require_once __DIR__ . '/../../controleurs/admin/ModifierAppareilControleur.php';
require_once __DIR__ . '/../../modeles/Appareil.php';

$controleur = new ModifierAppareilControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'appareils';
$titrePage = 'Modifier un appareil';
$sousTitrePage = 'Mettez à jour les informations de l’appareil.';
$classeContenu = 'tr-add-device-content';
$classePage = 'tr-add-device-page tr-edit-device-page';

$types = ['Ordinateur portable', 'Unité centrale', 'Écran', 'Clavier', 'Souris', 'Casque', 'Autre périphérique'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Modifier un appareil — TechRelais</title>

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

      <?php if ($donnees === null): ?>

        <p class="tr-admin-banner tr-admin-banner-error">Cet appareil est introuvable.</p>

      <?php else: ?>

        <?php $appareil = $donnees['appareil']; $proprietaire = $donnees['proprietaire']; ?>

        <form class="tr-add-device-form" method="post" action="modifier-appareil.php?id=<?= (int) $appareil['id_appareil'] ?>" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="id_appareil" value="<?= (int) $appareil['id_appareil'] ?>">

          <div class="tr-add-device-body">

            <h2>Informations de l’appareil</h2>

            <div class="tr-add-device-owner">
              <label for="proprietaire" class="form-label">Client propriétaire</label>

              <div class="tr-edit-device-owner-field">
                <input type="text" class="form-control" id="proprietaire"
                       value="<?= htmlspecialchars($proprietaire['prenom'] . ' ' . $proprietaire['nom'] . ' — ' . $proprietaire['email']) ?>"
                       readonly>
                <i class="bi bi-lock" aria-hidden="true"></i>
              </div>
            </div>

            <div class="row g-4">

              <div class="col-lg-8">

                <div class="mb-4">
                  <label for="type" class="form-label">
                    Type d’appareil <span class="tr-device-required" aria-hidden="true">*</span>
                  </label>

                  <select class="form-select<?= isset($donnees['erreurs']['type']) ? ' is-invalid' : '' ?>" id="type" name="type">
                    <?php foreach ($types as $type): ?>
                      <option value="<?= htmlspecialchars($type) ?>" <?= $appareil['type'] === $type ? 'selected' : '' ?>>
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
                           value="<?= htmlspecialchars($appareil['marque']) ?>">
                    <?php if (isset($donnees['erreurs']['marque'])): ?>
                      <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['marque']) ?></div>
                    <?php endif; ?>
                  </div>

                  <div class="col-md-6">
                    <label for="modele" class="form-label">
                      Modèle <span class="tr-device-required" aria-hidden="true">*</span>
                    </label>
                    <input type="text" class="form-control<?= isset($donnees['erreurs']['modele']) ? ' is-invalid' : '' ?>" id="modele" name="modele"
                           value="<?= htmlspecialchars($appareil['modele']) ?>">
                    <?php if (isset($donnees['erreurs']['modele'])): ?>
                      <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['modele']) ?></div>
                    <?php endif; ?>
                  </div>

                </div>

                <div>
                  <label for="numero-serie" class="form-label">Numéro de série</label>
                  <input type="text" class="form-control" id="numero-serie" name="numero_serie"
                         value="<?= htmlspecialchars($appareil['numero_serie'] ?? '') ?>" aria-describedby="aide-serie">
                  <p class="tr-add-device-hint" id="aide-serie">Facultatif</p>
                </div>

              </div>

              <div class="col-lg-4">
                <label for="photo" class="form-label">Photo de l’appareil</label>

                <div class="tr-add-device-photo">

                  <div class="tr-add-device-preview">
                    <div id="photo-placeholder" <?= $appareil['photo'] ? 'hidden' : '' ?>>
                      <i class="bi bi-image" aria-hidden="true"></i>
                      <p>Aucune photo sélectionnée</p>
                    </div>

                    <img
                      <?php if ($appareil['photo']): ?>src="../../assets/images/<?= htmlspecialchars($appareil['photo']) ?>"<?php endif; ?>
                      id="photo-apercu"
                      alt="Photo actuelle de l’appareil"
                      <?= $appareil['photo'] ? '' : 'hidden' ?>>
                  </div>

                  <input type="file" id="photo" name="photo" class="visually-hidden tr-add-device-file"
                         accept="image/jpeg,image/png" aria-describedby="aide-photo">

                  <label for="photo" class="tr-add-device-photo-button">Remplacer la photo</label>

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
                Enregistrer les modifications
              </button>
            </div>

          </div>

        </form>

      <?php endif; ?>

<?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Aperçu d'une nouvelle photo choisie.
    const photo = document.getElementById("photo");
    const apercu = document.getElementById("photo-apercu");
    const placeholder = document.getElementById("photo-placeholder");
    const erreurPhoto = document.getElementById("erreur-photo");
    const avaitPhotoActuelle = !apercu.hidden;
    const photoActuelle = avaitPhotoActuelle ? apercu.src : null;

    let adresseApercu = null;

    function reinitialiserApercu() {
      if (adresseApercu) {
        URL.revokeObjectURL(adresseApercu);
        adresseApercu = null;
      }

      if (avaitPhotoActuelle) {
        apercu.src = photoActuelle;
        apercu.hidden = false;
        placeholder.hidden = true;
      } else {
        apercu.hidden = true;
        apercu.removeAttribute("src");
        placeholder.hidden = false;
      }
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
      apercu.alt = "Aperçu de la nouvelle photo";
      apercu.hidden = false;
      placeholder.hidden = true;
    });
  </script>

</body>
</html>
