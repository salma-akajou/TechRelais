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

require_once __DIR__ . '/../../controleurs/client/DetailReparationControleur.php';
require_once __DIR__ . '/../../modeles/Reparation.php';
require_once __DIR__ . '/../../modeles/Appareil.php';

$controleur = new DetailReparationControleur();
$donnees = $controleur->afficher();

if ($donnees === null) {
    header('Location: mes-reparations.php');
    exit;
}

$reparation = $donnees['reparation'];
$devis = $donnees['devis'];

$pageActuelle = 'reparations';
$titrePage = 'Détail de ma réparation';
$sousTitrePage = 'Retrouvez le diagnostic, votre devis et le suivi de votre appareil.';
$classeContenu = 'tr-detail-content';
$classePage = 'tr-detail-page';

$badges = [
    'déposé' => ['Déposé', 'tr-admin-status-deposited'],
    'en diagnostic' => ['En diagnostic', 'tr-admin-status-diagnostic'],
    'en attente de décision' => ['En attente de décision', 'tr-admin-status-waiting'],
    'en réparation' => ['En réparation', 'tr-admin-status-progress'],
    'prêt à récupérer' => ['Prêt à récupérer', 'tr-admin-status-ready'],
    'restitué' => ['Restitué', 'tr-admin-status-returned'],
];

$badgesDevis = [
    'en attente' => ['En attente', 'tr-detail-badge-waiting'],
    'accepté' => ['Accepté', 'tr-detail-badge-success'],
    'refusé' => ['Refusé', 'tr-detail-badge-refused'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Détail de ma réparation — TechRelais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<?php require __DIR__ . '/../../layouts/client/header.php'; ?>

      <div>
        <a href="mes-reparations.php" class="tr-detail-back">
          <i class="bi bi-arrow-left" aria-hidden="true"></i>
          Retour à mes réparations
        </a>
      </div>

      <section class="tr-detail-summary" aria-labelledby="titre-dossier">
        <h2 id="titre-dossier">Dossier <?= Reparation::reference((int) $reparation['id_reparation']) ?></h2>

        <span class="tr-admin-badge <?= $badges[$reparation['statut']][1] ?>">
          <?= $badges[$reparation['statut']][0] ?>
        </span>
      </section>

      <section class="tr-detail-panel" aria-labelledby="titre-appareil">

        <h2 id="titre-appareil">Appareil et dépôt</h2>

        <div class="tr-detail-device">

          <div class="tr-detail-device-photo">
            <?php if ($reparation['photo']): ?>
              <img
                src="../../assets/images/<?= htmlspecialchars($reparation['photo']) ?>"
                alt="<?= htmlspecialchars($reparation['type'] . ' ' . $reparation['marque'] . ' ' . $reparation['modele']) ?>"
                width="800"
                height="600">
            <?php else: ?>
              <div class="tr-device-photo-placeholder" aria-hidden="true"><i class="bi bi-image"></i></div>
            <?php endif; ?>
          </div>

          <dl class="tr-detail-device-fields">
            <div>
              <dt>Appareil</dt>
              <dd><?= htmlspecialchars($reparation['marque'] . ' ' . $reparation['modele']) ?></dd>
            </div>

            <div>
              <dt>Type</dt>
              <dd><?= htmlspecialchars($reparation['type']) ?></dd>
            </div>

            <div>
              <dt>Numéro de série</dt>
              <dd><?= $reparation['numero_serie'] ? htmlspecialchars($reparation['numero_serie']) : 'Non renseigné' ?></dd>
            </div>

            <div>
              <dt>Date de dépôt</dt>
              <dd><time><?= date('d/m/Y \à H:i', strtotime($reparation['date_depot'])) ?></time></dd>
            </div>
          </dl>

        </div>

        <div class="tr-detail-deposit-notes">
          <div>
            <h3>Panne signalée</h3>
            <p><?= nl2br(htmlspecialchars($reparation['panne_signalee'])) ?></p>
          </div>

          <div>
            <h3>Accessoires confiés</h3>
            <p><?= $reparation['accessoires_confies'] ? htmlspecialchars($reparation['accessoires_confies']) : 'Aucun' ?></p>
          </div>
        </div>

      </section>

      <div class="tr-detail-columns">

        <section class="tr-detail-panel" aria-labelledby="titre-diagnostic">
          <h2 id="titre-diagnostic">Diagnostic de l’atelier</h2>

          <?php if ($reparation['diagnostic']): ?>
            <p class="tr-detail-paragraph"><?= nl2br(htmlspecialchars($reparation['diagnostic'])) ?></p>
          <?php else: ?>
            <p class="tr-detail-paragraph">Le diagnostic n’a pas encore été établi.</p>
          <?php endif; ?>
        </section>

        <section class="tr-detail-panel tr-detail-quote" id="devis" aria-labelledby="titre-devis">

          <?php if ($devis === null): ?>

            <h2 id="titre-devis">Votre devis</h2>
            <p class="tr-detail-quote-hint">Aucun devis n’a encore été établi pour ce dossier.</p>

          <?php else: ?>

            <div class="tr-detail-panel-heading">
              <h2 id="titre-devis">Votre devis</h2>

              <span class="tr-detail-badge <?= $badgesDevis[$devis['statut']][1] ?>">
                <?= $badgesDevis[$devis['statut']][0] ?>
              </span>
            </div>

            <div class="tr-detail-quote-description">
              <h3>Travaux proposés</h3>
              <p><?= nl2br(htmlspecialchars($devis['travaux_proposes'])) ?></p>
            </div>

            <p class="tr-detail-price"><?= number_format((float) $devis['montant'], 2, ',', ' ') ?> €</p>

            <p class="tr-detail-quote-date">
              Émis le <time><?= date('d/m/Y', strtotime($devis['date_creation'])) ?></time>
            </p>

            <?php if ($donnees['erreur']): ?>
              <p class="tr-detail-response tr-detail-response-refused"><?= htmlspecialchars($donnees['erreur']) ?></p>
            <?php endif; ?>

            <?php if ($devis['statut'] === 'en attente'): ?>
              <div class="tr-detail-quote-actions">
                <form method="post" onsubmit="return confirm('Confirmez-vous l’acceptation du devis de <?= number_format((float) $devis['montant'], 2, ',', ' ') ?> € ?');">
                  <input type="hidden" name="reponse" value="accepter">
                  <button type="submit" class="tr-detail-button tr-detail-button-primary">
                    Accepter le devis
                  </button>
                </form>

                <form method="post" onsubmit="return confirm('Confirmez-vous le refus du devis ? Aucune réparation ne sera effectuée.');">
                  <input type="hidden" name="reponse" value="refuser">
                  <button type="submit" class="tr-detail-button tr-detail-button-danger">
                    Refuser le devis
                  </button>
                </form>
              </div>

              <p class="tr-detail-quote-hint">La réparation commencera après votre accord.</p>
            <?php else: ?>
              <div class="tr-detail-response <?= $devis['statut'] === 'accepté' ? 'tr-detail-response-success' : 'tr-detail-response-refused' ?>">
                <?= $devis['statut'] === 'accepté'
                      ? 'Vous avez accepté le devis. L’atelier peut commencer la réparation.'
                      : 'Vous avez refusé le devis. Aucune réparation ne sera effectuée.' ?>
              </div>
            <?php endif; ?>

          <?php endif; ?>

        </section>

      </div>

      <section class="tr-detail-panel" aria-labelledby="titre-historique">
        <h2 id="titre-historique">Historique du suivi</h2>

        <ol class="tr-detail-timeline">
          <?php foreach ($donnees['historique'] as $entree): ?>
            <li class="tr-detail-timeline-item">
              <time><?= date('d/m/Y \à H:i', strtotime($entree['date_suivi'])) ?></time>

              <p><?= htmlspecialchars($entree['note']) ?></p>

              <span class="tr-admin-badge <?= $badges[$entree['statut']][1] ?>">
                <?= $badges[$entree['statut']][0] ?>
              </span>
            </li>
          <?php endforeach; ?>
        </ol>

      </section>

<?php require __DIR__ . '/../../layouts/client/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
