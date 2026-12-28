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

require_once __DIR__ . '/../../controleurs/client/TableauDeBordControleur.php';

$controleur = new TableauDeBordControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'dashboard';
$titrePage = 'Tableau de bord';
$sousTitrePage = 'Bonjour ' . $_SESSION['utilisateur_prenom'] . ', retrouvez le suivi de vos appareils.';
$classeContenu = 'tr-client-dashboard';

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

  <title>Tableau de bord client — TechRelais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<?php require __DIR__ . '/../../layouts/client/header.php'; ?>

      <section aria-label="Résumé de vos réparations">
        <div class="row g-3 g-xl-4">

          <div class="col-md-4">
            <article class="tr-client-stat">
              <i class="bi bi-wrench" aria-hidden="true"></i>
              <div>
                <h2>Réparations en cours</h2>
                <p class="tr-client-stat-value"><?= $donnees['enCours'] ?></p>
                <p class="tr-client-stat-note">Hors appareils prêts</p>
              </div>
            </article>
          </div>

          <div class="col-md-4">
            <article class="tr-client-stat">
              <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
              <div>
                <h2>Devis en attente</h2>
                <p class="tr-client-stat-value"><?= $donnees['devisEnAttente'] ?></p>
              </div>
            </article>
          </div>

          <div class="col-md-4">
            <article class="tr-client-stat">
              <i class="bi bi-check-circle" aria-hidden="true"></i>
              <div>
                <h2>Appareils prêts</h2>
                <p class="tr-client-stat-value"><?= $donnees['pretsARecuperer'] ?></p>
              </div>
            </article>
          </div>

        </div>
      </section>

      <section class="tr-client-panel" aria-labelledby="titre-dossiers">

        <div class="tr-client-panel-header">
          <h2 id="titre-dossiers">Mes derniers dossiers</h2>

          <a href="mes-reparations.php" class="tr-client-text-link">
            Toutes mes réparations
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </a>
        </div>

        <?php if (empty($donnees['derniers'])): ?>
          <p class="tr-client-ready-text">Aucun dossier pour le moment.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table tr-client-table">

              <caption class="visually-hidden">Vos derniers dossiers de réparation.</caption>

              <thead>
                <tr>
                  <th scope="col">Dossier</th>
                  <th scope="col">Appareil</th>
                  <th scope="col">Date de dépôt</th>
                  <th scope="col">Statut</th>
                  <th scope="col" class="text-center">Action</th>
                </tr>
              </thead>

              <tbody>
                <?php foreach ($donnees['derniers'] as $r): ?>
                  <tr>
                    <td class="tr-client-reference"><?= Reparation::reference((int) $r['id_reparation']) ?></td>
                    <td><?= htmlspecialchars($r['marque'] . ' ' . $r['modele']) ?></td>
                    <td><time><?= date('d/m/Y', strtotime($r['date_depot'])) ?></time></td>
                    <td>
                      <span class="tr-admin-badge <?= $badges[$r['statut']][1] ?>">
                        <?= $badges[$r['statut']][0] ?>
                      </span>
                    </td>
                    <td class="text-center">
                      <a href="detail-reparation.php?id=<?= (int) $r['id_reparation'] ?>"
                         class="tr-client-view"
                         aria-label="Consulter le dossier"
                         title="Consulter">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>

            </table>
          </div>
        <?php endif; ?>

      </section>

      <div class="row g-4">

        <?php if ($donnees['devisAlerte'] !== null): $d = $donnees['devisAlerte']; ?>
          <div class="col-xl-6">
            <section class="tr-client-panel tr-client-alert-card" aria-labelledby="titre-devis">

              <div class="tr-client-alert-heading">
                <i class="bi bi-file-earmark-text tr-client-quote-icon" aria-hidden="true"></i>

                <div>
                  <h2 id="titre-devis">Un devis attend votre réponse</h2>
                  <p><?= htmlspecialchars($d['marque'] . ' ' . $d['modele']) ?> · Dossier <?= Reparation::reference((int) $d['id_reparation']) ?></p>
                </div>
              </div>

              <div class="tr-client-quote-summary">
                <p><?= htmlspecialchars($d['travaux_proposes']) ?></p>
                <strong><?= number_format((float) $d['montant'], 2, ',', ' ') ?> €</strong>
              </div>

              <a href="detail-reparation.php?id=<?= (int) $d['id_reparation'] ?>#devis"
                 class="tr-client-button tr-client-button-primary">
                Consulter le devis
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
              </a>

            </section>
          </div>
        <?php endif; ?>

        <?php if ($donnees['pretAlerte'] !== null): $p = $donnees['pretAlerte']; ?>
          <div class="col-xl-6">
            <section class="tr-client-panel tr-client-alert-card tr-client-ready-card" aria-labelledby="titre-appareil-pret">

              <div class="tr-client-alert-heading">
                <i class="bi bi-check-circle" aria-hidden="true"></i>

                <div>
                  <h2 id="titre-appareil-pret">Votre appareil est prêt</h2>
                  <p><?= htmlspecialchars($p['marque'] . ' ' . $p['modele']) ?> · Dossier <?= Reparation::reference((int) $p['id_reparation']) ?></p>
                </div>
              </div>

              <p class="tr-client-ready-text">Vous pouvez récupérer votre appareil à l’atelier.</p>

              <a href="detail-reparation.php?id=<?= (int) $p['id_reparation'] ?>" class="tr-client-button tr-client-button-outline">
                Voir le dossier
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
              </a>

            </section>
          </div>
        <?php endif; ?>

      </div>

<?php require __DIR__ . '/../../layouts/client/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
