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

require_once __DIR__ . '/../../controleurs/admin/GestionReparationsControleur.php';
require_once __DIR__ . '/../../modeles/Reparation.php';

$controleur = new GestionReparationsControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'reparations';
$titrePage = 'Gestion des réparations';
$sousTitrePage = "Consultez les dossiers et suivez les interventions de l'atelier.";
$classeContenu = 'tr-repairs-admin-content';
$classePage = 'tr-repairs-admin-page';

$badges = [
    'déposé' => ['Déposé', 'tr-admin-status-deposited'],
    'en diagnostic' => ['En diagnostic', 'tr-admin-status-diagnostic'],
    'en attente de décision' => ['En attente de décision', 'tr-admin-status-waiting'],
    'en réparation' => ['En réparation', 'tr-admin-status-progress'],
    'prêt à récupérer' => ['Prêt à récupérer', 'tr-admin-status-ready'],
    'restitué' => ['Restitué', 'tr-admin-status-returned'],
];

$nombre = count($donnees['reparations']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Gestion des réparations — TechRelais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

      <div class="tr-repairs-admin-toolbar">
        <a href="ajouter-reparation.php" class="tr-admin-button tr-admin-button-primary">
          <i class="bi bi-plus-lg" aria-hidden="true"></i>
          Enregistrer une réparation
        </a>
      </div>

      <section class="tr-repairs-admin-filters" aria-label="Rechercher et filtrer les réparations">

        <div class="tr-repairs-admin-search">
          <label for="recherche-reparation" class="visually-hidden">Rechercher une référence ou un client</label>

          <i class="bi bi-search" aria-hidden="true"></i>

          <input type="search" class="form-control" id="recherche-reparation"
                 placeholder="Rechercher une référence ou un client…">
        </div>

        <div>
          <label for="filtre-statut" class="form-label">Statut</label>

          <select class="form-select" id="filtre-statut">
            <option value="">Tous les statuts</option>
            <?php foreach ($badges as $valeur => $libelle): ?>
              <option value="<?= htmlspecialchars($valeur) ?>"><?= $libelle[0] ?></option>
            <?php endforeach; ?>
          </select>
        </div>

      </section>

      <section class="tr-admin-panel tr-repairs-admin-panel" aria-labelledby="titre-reparations">

        <div class="tr-admin-panel-header">
          <div class="tr-repairs-admin-heading">
            <h2 id="titre-reparations">Liste des réparations</h2>

            <span class="tr-repairs-admin-count" id="nombre-dossiers" aria-live="polite">
              <?= $nombre ?> dossier<?= $nombre > 1 ? 's' : '' ?>
            </span>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table tr-admin-table tr-repairs-admin-table">
            <caption class="visually-hidden">Liste des dossiers de réparation de l'atelier.</caption>

            <thead>
              <tr>
                <th scope="col">Référence</th>
                <th scope="col">Client</th>
                <th scope="col">Appareil</th>
                <th scope="col">Date de dépôt</th>
                <th scope="col">Statut</th>
                <th scope="col" class="text-center">Action</th>
              </tr>
            </thead>

            <tbody>

              <?php foreach ($donnees['reparations'] as $r): ?>
                <tr class="tr-repair-admin-row" data-statut="<?= htmlspecialchars($r['statut']) ?>">

                  <th scope="row" class="tr-admin-reference">
                    <?= Reparation::reference((int) $r['id_reparation']) ?>
                  </th>

                  <td class="tr-repair-admin-client"><?= htmlspecialchars($r['client_prenom'] . ' ' . $r['client_nom']) ?></td>
                  <td><?= htmlspecialchars($r['marque'] . ' ' . $r['modele']) ?></td>

                  <td>
                    <time datetime="<?= date('Y-m-d', strtotime($r['date_depot'])) ?>">
                      <?= date('d/m/Y', strtotime($r['date_depot'])) ?>
                    </time>
                  </td>

                  <td>
                    <span class="tr-admin-badge <?= $badges[$r['statut']][1] ?>">
                      <?= $badges[$r['statut']][0] ?>
                    </span>
                  </td>

                  <td class="text-center">
                    <a href="detail-reparation.php?id=<?= (int) $r['id_reparation'] ?>"
                       class="tr-admin-icon-button"
                       aria-label="Consulter le dossier"
                       title="Consulter">
                      <i class="bi bi-eye" aria-hidden="true"></i>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>

              <tr id="aucun-dossier" hidden>
                <td colspan="6" class="tr-repairs-admin-empty">
                  <i class="bi bi-search" aria-hidden="true"></i>
                  <p>Aucun dossier ne correspond à ces critères.</p>
                </td>
              </tr>

            </tbody>
          </table>
        </div>

      </section>

<?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const recherche = document.getElementById("recherche-reparation");
    const filtreStatut = document.getElementById("filtre-statut");

    const lignes = document.querySelectorAll(".tr-repair-admin-row");
    const compteur = document.getElementById("nombre-dossiers");
    const messageVide = document.getElementById("aucun-dossier");

    function normaliser(texte) {
      return texte.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/\s+/g, " ").trim();
    }

    function filtrerDossiers() {
      const terme = normaliser(recherche.value);
      let nombreVisible = 0;

      lignes.forEach(function (ligne) {
        const reference = ligne.querySelector(".tr-admin-reference").textContent;
        const client = ligne.querySelector(".tr-repair-admin-client").textContent;

        const rechercheCorrespond = normaliser(reference + " " + client).includes(terme);
        const statutCorrespond = filtreStatut.value === "" || ligne.dataset.statut === filtreStatut.value;

        const afficher = rechercheCorrespond && statutCorrespond;

        ligne.hidden = !afficher;

        if (afficher) {
          nombreVisible++;
        }
      });

      compteur.textContent = nombreVisible + (nombreVisible > 1 ? " dossiers" : " dossier");
      messageVide.hidden = nombreVisible !== 0;
    }

    // Présélection du statut transmis par un lien (ex. depuis le tableau de bord).
    const parametres = new URLSearchParams(window.location.search);
    const statutTransmis = parametres.get("statut");

    if (statutTransmis !== null) {
      const existe = Array.from(filtreStatut.options).some((option) => option.value === statutTransmis);

      if (existe) {
        filtreStatut.value = statutTransmis;
      }
    }

    recherche.addEventListener("input", filtrerDossiers);
    filtreStatut.addEventListener("change", filtrerDossiers);

    filtrerDossiers();
  </script>

</body>
</html>
