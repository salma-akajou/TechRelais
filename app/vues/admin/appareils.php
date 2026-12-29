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

require_once __DIR__ . '/../../controleurs/admin/GestionAppareilsControleur.php';
require_once __DIR__ . '/../../modeles/Appareil.php';

$controleur = new GestionAppareilsControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'appareils';
$titrePage = 'Gestion des appareils';
$sousTitrePage = 'Retrouvez les appareils enregistrés et leur propriétaire.';
$classeContenu = 'tr-devices-admin-content';
$classePage = 'tr-devices-admin-page';

$nombre = count($donnees['appareils']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Gestion des appareils — TechRelais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

      <?php if (($_GET['action'] ?? '') === 'ajoute'): ?>
        <p class="tr-admin-banner tr-admin-banner-success">L'appareil a été enregistré.</p>
      <?php elseif (($_GET['action'] ?? '') === 'modifie'): ?>
        <p class="tr-admin-banner tr-admin-banner-success">L'appareil a été mis à jour.</p>
      <?php elseif (($_GET['action'] ?? '') === 'supprime'): ?>
        <p class="tr-admin-banner tr-admin-banner-success">L'appareil a été supprimé.</p>
      <?php elseif (($_GET['action'] ?? '') === 'utilise'): ?>
        <p class="tr-admin-banner tr-admin-banner-error">Impossible de supprimer : cet appareil est encore lié à un dossier de réparation.</p>
      <?php endif; ?>

      <div class="tr-devices-admin-toolbar">

        <div class="tr-devices-admin-search">
          <label for="recherche-appareil" class="visually-hidden">
            Rechercher un appareil, un client ou un numéro de série
          </label>

          <i class="bi bi-search" aria-hidden="true"></i>

          <input type="search" class="form-control" id="recherche-appareil"
                 placeholder="Rechercher un appareil, un client ou un numéro de série…">
        </div>

        <a href="ajouter-appareil.php" class="tr-admin-button tr-admin-button-primary">
          <i class="bi bi-plus-lg" aria-hidden="true"></i>
          Ajouter un appareil
        </a>

      </div>

      <section class="tr-admin-panel tr-devices-admin-panel" aria-labelledby="titre-appareils">

        <div class="tr-admin-panel-header">
          <div class="tr-devices-admin-heading">
            <h2 id="titre-appareils">Liste des appareils</h2>

            <span class="tr-devices-admin-count" id="nombre-appareils" aria-live="polite">
              <?= $nombre ?> appareil<?= $nombre > 1 ? 's' : '' ?>
            </span>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table tr-admin-table tr-devices-admin-table">
            <caption class="visually-hidden">Appareils enregistrés, propriétaires et numéros de série.</caption>

            <thead>
              <tr>
                <th scope="col">Appareil</th>
                <th scope="col">Client</th>
                <th scope="col">Numéro de série</th>
                <th scope="col" class="text-center">Actions</th>
              </tr>
            </thead>

            <tbody>

              <?php foreach ($donnees['appareils'] as $appareil): ?>
                <tr class="tr-device-admin-row">
                  <th scope="row">
                    <div class="tr-devices-admin-product">
                      <?php if ($appareil['photo']): ?>
                        <img
                          src="../../assets/images/<?= htmlspecialchars($appareil['photo']) ?>"
                          alt="<?= htmlspecialchars($appareil['marque'] . ' ' . $appareil['modele']) ?>"
                          width="800"
                          height="600">
                      <?php else: ?>
                        <div class="tr-device-photo-placeholder" aria-hidden="true"><i class="bi bi-image"></i></div>
                      <?php endif; ?>

                      <div class="tr-devices-admin-description">
                        <span class="tr-device-admin-name"><?= htmlspecialchars($appareil['marque'] . ' ' . $appareil['modele']) ?></span>
                        <span class="tr-device-admin-type"><?= htmlspecialchars($appareil['type']) ?></span>
                      </div>
                    </div>
                  </th>

                  <td class="tr-device-admin-owner"><?= htmlspecialchars($appareil['proprietaire_prenom'] . ' ' . $appareil['proprietaire_nom']) ?></td>

                  <td class="tr-device-admin-serial <?= $appareil['numero_serie'] ? '' : 'tr-devices-admin-empty-value' ?>">
                    <?= $appareil['numero_serie'] ? htmlspecialchars($appareil['numero_serie']) : 'Non renseigné' ?>
                  </td>

                  <td>
                    <div class="tr-devices-admin-actions">
                      <a href="reparations.php?appareil=<?= (int) $appareil['id_appareil'] ?>"
                         class="tr-devices-admin-repairs"
                         aria-label="Voir les réparations de <?= htmlspecialchars($appareil['marque'] . ' ' . $appareil['modele']) ?>">
                        Réparations
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                      </a>

                      <a href="modifier-appareil.php?id=<?= (int) $appareil['id_appareil'] ?>"
                         class="tr-admin-icon-button"
                         aria-label="Modifier <?= htmlspecialchars($appareil['marque'] . ' ' . $appareil['modele']) ?>"
                         title="Modifier">
                        <i class="bi bi-pencil" aria-hidden="true"></i>
                      </a>

                      <form method="post" action="appareils.php" onsubmit="return confirm('Supprimer l’appareil « <?= htmlspecialchars($appareil['marque'] . ' ' . $appareil['modele']) ?> » ?');">
                        <input type="hidden" name="action" value="supprimer">
                        <input type="hidden" name="id_appareil" value="<?= (int) $appareil['id_appareil'] ?>">

                        <button
                          type="submit"
                          class="tr-admin-icon-button"
                          <?= (int) $appareil['nombre_reparations'] > 0 ? 'disabled' : '' ?>
                          aria-label="Supprimer <?= htmlspecialchars($appareil['marque'] . ' ' . $appareil['modele']) ?>"
                          title="<?= (int) $appareil['nombre_reparations'] > 0 ? 'Cet appareil est lié à un dossier de réparation' : 'Supprimer' ?>">
                          <i class="bi bi-trash" aria-hidden="true"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>

              <tr id="aucun-appareil" hidden>
                <td colspan="4" class="tr-devices-admin-empty">
                  <i class="bi bi-search" aria-hidden="true"></i>
                  <p>Aucun appareil ne correspond à votre recherche.</p>
                </td>
              </tr>

            </tbody>
          </table>
        </div>

      </section>

<?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const rechercheAppareil = document.getElementById("recherche-appareil");
    const lignesAppareils = document.querySelectorAll(".tr-device-admin-row");
    const compteurAppareils = document.getElementById("nombre-appareils");
    const messageVide = document.getElementById("aucun-appareil");

    function normaliser(texte) {
      return texte.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/\s+/g, " ").trim();
    }

    rechercheAppareil.addEventListener("input", function () {
      const terme = normaliser(rechercheAppareil.value);
      let nombreVisible = 0;

      lignesAppareils.forEach(function (ligne) {
        const nom = ligne.querySelector(".tr-device-admin-name").textContent;
        const type = ligne.querySelector(".tr-device-admin-type").textContent;
        const client = ligne.querySelector(".tr-device-admin-owner").textContent;
        const serie = ligne.querySelector(".tr-device-admin-serial").textContent;

        const contenu = normaliser(nom + " " + type + " " + client + " " + serie);
        const correspond = contenu.includes(terme);

        ligne.hidden = !correspond;

        if (correspond) {
          nombreVisible++;
        }
      });

      compteurAppareils.textContent = nombreVisible + (nombreVisible > 1 ? " appareils" : " appareil");
      messageVide.hidden = nombreVisible !== 0;
    });
  </script>

</body>
</html>
