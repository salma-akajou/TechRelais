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

require_once __DIR__ . '/../../controleurs/admin/TableauDeBordControleur.php';
require_once __DIR__ . '/../../modeles/Reparation.php';

$controleur = new TableauDeBordControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'dashboard';
$titrePage = 'Tableau de bord';
$sousTitrePage = 'Une vue d’ensemble de l’activité de votre atelier.';
$classeContenu = 'tr-admin-dashboard';

$badges = [
    'déposé' => ['Déposé', 'tr-admin-status-deposited'],
    'en diagnostic' => ['En diagnostic', 'tr-admin-status-diagnostic'],
    'en attente de décision' => ['En attente de décision', 'tr-admin-status-waiting'],
    'en réparation' => ['En réparation', 'tr-admin-status-progress'],
    'prêt à récupérer' => ['Prêt à récupérer', 'tr-admin-status-ready'],
    'restitué' => ['Restitué', 'tr-admin-status-returned'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Tableau de bord administrateur — TechRelais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

      <div class="tr-admin-actions">

        <a href="ajouter-client.php" class="tr-admin-button tr-admin-button-outline">
          <i class="bi bi-plus-lg" aria-hidden="true"></i>
          Ajouter un client
        </a>

        <a href="ajouter-reparation.php" class="tr-admin-button tr-admin-button-primary">
          <i class="bi bi-plus-lg" aria-hidden="true"></i>
          Enregistrer une réparation
        </a>

      </div>

      <section class="tr-admin-stats" aria-label="Statistiques de l’atelier">

        <article class="tr-admin-stat">
          <div class="tr-admin-stat-top">
            <span class="tr-admin-stat-icon tr-admin-icon-mint">
              <i class="bi bi-wrench" aria-hidden="true"></i>
            </span>

            <p class="tr-admin-stat-value"><?= $donnees['reparationsEnCours'] ?></p>
          </div>

          <h2>Réparations en cours</h2>
          <p class="tr-admin-stat-note">Hors appareils prêts et restitués</p>
        </article>

        <article class="tr-admin-stat">
          <div class="tr-admin-stat-top">
            <span class="tr-admin-stat-icon tr-admin-icon-amber">
              <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
            </span>

            <p class="tr-admin-stat-value"><?= $donnees['devisEnAttente'] ?></p>
          </div>

          <h2>Devis en attente</h2>
          <p class="tr-admin-stat-note">Réponse du client attendue</p>
        </article>

        <article class="tr-admin-stat">
          <div class="tr-admin-stat-top">
            <span class="tr-admin-stat-icon tr-admin-icon-mint">
              <i class="bi bi-box-seam" aria-hidden="true"></i>
            </span>

            <p class="tr-admin-stat-value"><?= $donnees['appareilsPrets'] ?></p>
          </div>

          <h2>Appareils prêts</h2>
          <p class="tr-admin-stat-note">À récupérer à l’atelier</p>
        </article>

        <article class="tr-admin-stat">
          <div class="tr-admin-stat-top">
            <span class="tr-admin-stat-icon tr-admin-icon-teal">
              <i class="bi bi-people" aria-hidden="true"></i>
            </span>

            <p class="tr-admin-stat-value"><?= $donnees['clients'] ?></p>
          </div>

          <h2>Clients</h2>
          <p class="tr-admin-stat-note">Comptes enregistrés</p>
        </article>

      </section>

      <section class="tr-admin-panel" aria-labelledby="titre-dossiers">

        <div class="tr-admin-panel-header">
          <h2 id="titre-dossiers">Derniers dossiers</h2>

          <a href="reparations.php" class="tr-admin-text-link">
            Toutes les réparations
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </a>
        </div>

        <div class="table-responsive">

          <?php if (count($donnees['derniersDossiers']) === 0): ?>
            <p class="tr-admin-empty">Aucun dossier enregistré pour le moment.</p>
          <?php else: ?>
            <table class="table tr-admin-table">
              <caption class="visually-hidden">Les cinq derniers dossiers de réparation de l’atelier.</caption>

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
                <?php foreach ($donnees['derniersDossiers'] as $dossier): ?>
                  <tr>
                    <th scope="row" class="tr-admin-reference">
                      <?= Reparation::reference((int) $dossier['id_reparation']) ?>
                    </th>

                    <td><?= htmlspecialchars($dossier['client_prenom'] . ' ' . $dossier['client_nom']) ?></td>
                    <td><?= htmlspecialchars($dossier['marque'] . ' ' . $dossier['modele']) ?></td>

                    <td>
                      <time datetime="<?= date('Y-m-d', strtotime($dossier['date_depot'])) ?>">
                        <?= date('d/m/Y', strtotime($dossier['date_depot'])) ?>
                      </time>
                    </td>

                    <td>
                      <span class="tr-admin-badge <?= $badges[$dossier['statut']][1] ?>">
                        <?= $badges[$dossier['statut']][0] ?>
                      </span>
                    </td>

                    <td class="text-center">
                      <a href="detail-reparation.php?id=<?= (int) $dossier['id_reparation'] ?>"
                         class="tr-admin-icon-button"
                         aria-label="Consulter le dossier"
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

      </section>

      <?php if ($donnees['appareilsPrets'] > 0): ?>
        <aside class="tr-admin-notice">

          <div class="tr-admin-notice-content">
            <i class="bi bi-box-seam" aria-hidden="true"></i>
            <p>
              <?= $donnees['appareilsPrets'] ?> appareil<?= $donnees['appareilsPrets'] > 1 ? 's sont' : ' est' ?>
              prêt<?= $donnees['appareilsPrets'] > 1 ? 's' : '' ?> à être récupéré<?= $donnees['appareilsPrets'] > 1 ? 's' : '' ?>.
            </p>
          </div>

          <a href="reparations.php?statut=<?= urlencode('prêt à récupérer') ?>" class="tr-admin-text-link">
            Voir les appareils prêts
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </a>

        </aside>
      <?php endif; ?>

<?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
