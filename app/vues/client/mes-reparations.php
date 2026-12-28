<?php

session_start();

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: ../public/connexion.php');
    exit;
}

if ($_SESSION['utilisateur_role'] !== 'client') {
    header('Location: ../admin/tableau-de-bord.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/client/MesReparationsControleur.php';
require_once __DIR__ . '/../../modeles/Reparation.php';

$controleur = new MesReparationsControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'reparations';
$titrePage = 'Mes réparations';
$sousTitrePage = 'Consultez l’avancement de vos réparations et les décisions à prendre.';
$classeContenu = 'tr-repairs-content';
$classePage = 'tr-repairs-page';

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

  <title>Mes réparations — TechRelais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<?php require __DIR__ . '/../../layouts/client/header.php'; ?>

      <section class="tr-repairs-filters" aria-label="Filtrer les réparations">

        <form method="get" class="row g-3 w-100">
          <div class="col-sm-6">
            <label for="filtre-appareil" class="form-label">Appareil</label>

            <select id="filtre-appareil" name="appareil" class="form-select" onchange="this.form.submit()">
              <option value="">Tous les appareils</option>
              <?php foreach ($donnees['appareils'] as $appareil): ?>
                <option value="<?= (int) $appareil['id_appareil'] ?>" <?= $donnees['appareilSelectionne'] === (int) $appareil['id_appareil'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($appareil['marque'] . ' ' . $appareil['modele']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-sm-6">
            <label for="filtre-statut" class="form-label">Statut</label>

            <select id="filtre-statut" name="statut" class="form-select" onchange="this.form.submit()">
              <option value="">Tous les statuts</option>
              <?php foreach ($badges as $valeur => $libelle): ?>
                <option value="<?= htmlspecialchars($valeur) ?>" <?= $donnees['statutSelectionne'] === $valeur ? 'selected' : '' ?>>
                  <?= $libelle[0] ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </form>

      </section>

      <section aria-labelledby="titre-dossiers">

        <div class="tr-repairs-section-heading">
          <h2 id="titre-dossiers">Mes dossiers</h2>

          <span class="tr-repairs-count"><?= $nombre ?> réparation<?= $nombre > 1 ? 's' : '' ?></span>
        </div>

        <div class="tr-repairs-table-card">
          <div class="table-responsive">

            <?php if ($nombre === 0): ?>
              <p class="tr-repairs-empty">
                <i class="bi bi-search" aria-hidden="true"></i>
                Aucune réparation ne correspond à ces filtres.
              </p>
            <?php else: ?>
              <table class="table tr-repairs-table">
                <caption class="visually-hidden">Liste de vos réparations.</caption>

                <thead>
                  <tr>
                    <th scope="col">Référence</th>
                    <th scope="col">Appareil</th>
                    <th scope="col">Date de dépôt</th>
                    <th scope="col">Statut</th>
                    <th scope="col" class="text-center">Action</th>
                  </tr>
                </thead>

                <tbody>
                  <?php foreach ($donnees['reparations'] as $r): ?>
                    <tr>
                      <th scope="row" class="tr-repair-reference"><?= Reparation::reference((int) $r['id_reparation']) ?></th>

                      <td>
                        <div class="tr-repair-device">
                          <strong><?= htmlspecialchars($r['marque'] . ' ' . $r['modele']) ?></strong>
                          <span><?= htmlspecialchars($r['type']) ?></span>
                        </div>
                      </td>

                      <td><time><?= date('d/m/Y', strtotime($r['date_depot'])) ?></time></td>

                      <td>
                        <span class="tr-admin-badge <?= $badges[$r['statut']][1] ?>">
                          <?= $badges[$r['statut']][0] ?>
                        </span>
                      </td>

                      <td class="text-center">
                        <a href="detail-reparation.php?id=<?= (int) $r['id_reparation'] ?>"
                           class="tr-repair-view"
                           aria-label="Consulter la réparation"
                           title="Consulter">
                          <i class="bi bi-eye" aria-hidden="true"></i>
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            <?php endif; ?>

          </div>
        </div>

      </section>

      <?php if ($donnees['devisAlerte'] !== null): ?>
        <aside class="tr-repairs-quote-notice">
          <div>
            <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
            <p>Un devis attend votre réponse.</p>
          </div>

          <a href="detail-reparation.php?id=<?= (int) $donnees['devisAlerte']['id_reparation'] ?>#devis">
            Consulter le devis
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </a>
        </aside>
      <?php endif; ?>

<?php require __DIR__ . '/../../layouts/client/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
