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

require_once __DIR__ . '/../../controleurs/admin/DetailReparationControleur.php';
require_once __DIR__ . '/../../modeles/Reparation.php';
require_once __DIR__ . '/../../modeles/Appareil.php';

$controleur = new DetailReparationControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'reparations';
$titrePage = 'Détail de la réparation';
$sousTitrePage = "Consultez le dossier et mettez à jour l'intervention.";
$classeContenu = 'tr-rd-content';
$classePage = 'tr-repair-detail-page';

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

  <title>Détail de la réparation — TechRelais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

      <div>
        <a href="reparations.php" class="tr-admin-button tr-admin-button-outline">
          <i class="bi bi-arrow-left" aria-hidden="true"></i>
          Retour aux réparations
        </a>
      </div>

      <?php if ($donnees === null): ?>

        <p class="tr-admin-banner tr-admin-banner-error">Ce dossier est introuvable.</p>

      <?php else: ?>

        <?php
        $reparation = $donnees['reparation'];
        $devis = $donnees['devis'];
        $proprietaire = $donnees['proprietaire'];
        ?>

        <section class="tr-rd-summary" aria-label="Dossier et statut">
          <h2>
            <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
            Dossier <?= Reparation::reference((int) $reparation['id_reparation']) ?>
          </h2>

          <span class="tr-admin-badge <?= $badges[$reparation['statut']][1] ?>">
            <?= $badges[$reparation['statut']][0] ?>
          </span>
        </section>

        <?php if (($_GET['action'] ?? '') === 'ajoutee'): ?>
          <p class="tr-admin-banner tr-admin-banner-success">Le dossier a été créé.</p>
        <?php endif; ?>

        <!-- Informations du dépôt -->
        <section class="tr-rd-card" aria-labelledby="titre-depot">

          <header class="tr-rd-card-header">
            <h2 id="titre-depot">
              <i class="bi bi-person" aria-hidden="true"></i>
              Client, appareil et dépôt
            </h2>
          </header>

          <div class="tr-rd-card-body">

            <div class="tr-rd-device">

              <div class="tr-rd-photo">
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

              <dl class="tr-rd-fields">
                <div>
                  <dt>Client</dt>
                  <dd><a href="detail-client.php?id=<?= (int) $proprietaire['id_utilisateur'] ?>"><?= htmlspecialchars($proprietaire['prenom'] . ' ' . $proprietaire['nom']) ?></a></dd>
                </div>

                <div>
                  <dt>Appareil</dt>
                  <dd><?= htmlspecialchars($reparation['marque'] . ' ' . $reparation['modele']) ?></dd>
                </div>

                <div>
                  <dt>Numéro de série</dt>
                  <dd><?= $reparation['numero_serie'] ? htmlspecialchars($reparation['numero_serie']) : 'Non renseigné' ?></dd>
                </div>

                <div>
                  <dt>Date de dépôt</dt>
                  <dd>
                    <time datetime="<?= date('Y-m-d\TH:i', strtotime($reparation['date_depot'])) ?>">
                      <?= date('d/m/Y \à H:i', strtotime($reparation['date_depot'])) ?>
                    </time>
                  </dd>
                </div>
              </dl>

            </div>

            <dl class="tr-rd-fields tr-rd-deposit-notes">
              <div>
                <dt><i class="bi bi-exclamation-triangle" aria-hidden="true"></i> Panne signalée</dt>
                <dd><?= nl2br(htmlspecialchars($reparation['panne_signalee'])) ?></dd>
              </div>

              <div>
                <dt><i class="bi bi-layers" aria-hidden="true"></i> Accessoires confiés</dt>
                <dd><?= $reparation['accessoires_confies'] ? htmlspecialchars($reparation['accessoires_confies']) : 'Aucun' ?></dd>
              </div>
            </dl>

          </div>
        </section>

        <!-- Diagnostic et devis -->
        <div class="tr-rd-columns">

          <section class="tr-rd-card" id="section-diagnostic" aria-labelledby="titre-diagnostic">

            <header class="tr-rd-card-header">
              <h2 id="titre-diagnostic">
                <i class="bi bi-search" aria-hidden="true"></i>
                Diagnostic
              </h2>
            </header>

            <?php if (($_GET['action'] ?? '') === 'diagnostic'): ?>
              <p class="tr-admin-banner tr-admin-banner-success">Le diagnostic a été enregistré.</p>
            <?php endif; ?>

            <form class="tr-rd-card-body tr-rd-diagnostic-form" method="post" action="detail-reparation.php?id=<?= (int) $reparation['id_reparation'] ?>#section-diagnostic" novalidate>
              <input type="hidden" name="formulaire" value="diagnostic">
              <input type="hidden" name="id_reparation" value="<?= (int) $reparation['id_reparation'] ?>">

              <label for="diagnostic" class="visually-hidden">Diagnostic de l'atelier</label>

              <textarea class="form-control<?= isset($donnees['erreurs']['diagnostic']) ? ' is-invalid' : '' ?>" id="diagnostic" name="diagnostic" rows="6"><?= htmlspecialchars($reparation['diagnostic'] ?? '') ?></textarea>
              <?php if (isset($donnees['erreurs']['diagnostic'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['diagnostic']) ?></div>
              <?php endif; ?>

              <div class="tr-rd-diagnostic-action">
                <button type="submit" class="tr-admin-button tr-admin-button-outline">
                  Enregistrer le diagnostic
                </button>
              </div>
            </form>
          </section>

          <section class="tr-rd-card" id="section-devis" aria-labelledby="titre-devis">

            <header class="tr-rd-card-header">
              <h2 id="titre-devis">
                <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                Devis
              </h2>
            </header>

            <?php if (($_GET['action'] ?? '') === 'devis'): ?>
              <p class="tr-admin-banner tr-admin-banner-success">Le devis a été créé et transmis au client.</p>
            <?php endif; ?>

            <?php if (isset($donnees['erreurs']['devis_general'])): ?>
              <p class="tr-admin-banner tr-admin-banner-error"><?= htmlspecialchars($donnees['erreurs']['devis_general']) ?></p>
            <?php endif; ?>

            <?php if ($devis !== null): ?>

              <div class="tr-rd-card-body">
                <div class="tr-detail-panel-heading">
                  <span class="tr-detail-badge <?= $badgesDevis[$devis['statut']][1] ?>">
                    <?= $badgesDevis[$devis['statut']][0] ?>
                  </span>
                </div>

                <p><?= nl2br(htmlspecialchars($devis['travaux_proposes'])) ?></p>

                <p class="tr-detail-price"><?= number_format((float) $devis['montant'], 2, ',', ' ') ?> €</p>

                <p class="tr-rd-hint">
                  <i class="bi bi-info-circle" aria-hidden="true"></i>
                  Émis le <?= date('d/m/Y', strtotime($devis['date_creation'])) ?>
                  <?php if ($devis['date_reponse']): ?>
                    · Réponse du client le <?= date('d/m/Y', strtotime($devis['date_reponse'])) ?>
                  <?php endif; ?>
                </p>
              </div>

            <?php elseif ($reparation['diagnostic'] === null || $reparation['diagnostic'] === ''): ?>

              <div class="tr-rd-card-body">
                <p class="tr-rd-hint">
                  <i class="bi bi-info-circle" aria-hidden="true"></i>
                  Renseignez d'abord le diagnostic pour pouvoir créer un devis.
                </p>
              </div>

            <?php else: ?>

              <form class="tr-rd-card-body" method="post" action="detail-reparation.php?id=<?= (int) $reparation['id_reparation'] ?>#section-devis" novalidate>
                <input type="hidden" name="formulaire" value="devis">
                <input type="hidden" name="id_reparation" value="<?= (int) $reparation['id_reparation'] ?>">

                <div class="mb-3">
                  <label for="travaux" class="form-label">Travaux proposés</label>
                  <textarea class="form-control<?= isset($donnees['erreurs']['travaux_proposes']) ? ' is-invalid' : '' ?>" id="travaux" name="travaux_proposes" rows="3"></textarea>
                  <?php if (isset($donnees['erreurs']['travaux_proposes'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['travaux_proposes']) ?></div>
                  <?php endif; ?>
                </div>

                <div class="mb-3">
                  <label for="montant" class="form-label">Montant total (€)</label>
                  <input type="number" class="form-control<?= isset($donnees['erreurs']['montant']) ? ' is-invalid' : '' ?>" id="montant" name="montant" min="0.01" step="0.01">
                  <?php if (isset($donnees['erreurs']['montant'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['montant']) ?></div>
                  <?php endif; ?>
                </div>

                <button type="submit" class="tr-admin-button tr-admin-button-primary w-100">
                  Créer le devis
                </button>

                <p class="tr-rd-hint">
                  <i class="bi bi-info-circle" aria-hidden="true"></i>
                  Le client pourra accepter ou refuser le devis depuis son espace.
                </p>
              </form>

            <?php endif; ?>

          </section>

        </div>

        <!-- Mise à jour du suivi -->
        <section class="tr-rd-card" id="section-suivi" aria-labelledby="titre-suivi">

          <header class="tr-rd-card-header">
            <h2 id="titre-suivi">
              <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
              Mettre à jour le suivi
            </h2>
          </header>

          <?php if (($_GET['action'] ?? '') === 'suivi'): ?>
            <p class="tr-admin-banner tr-admin-banner-success">Le suivi a été mis à jour.</p>
          <?php endif; ?>

          <form class="tr-rd-card-body" method="post" action="detail-reparation.php?id=<?= (int) $reparation['id_reparation'] ?>#section-suivi" id="form-suivi" novalidate>
            <input type="hidden" name="formulaire" value="suivi">
            <input type="hidden" name="id_reparation" value="<?= (int) $reparation['id_reparation'] ?>">

            <?php if (isset($donnees['erreurs']['statut'])): ?>
              <p class="tr-admin-banner tr-admin-banner-error"><?= htmlspecialchars($donnees['erreurs']['statut']) ?></p>
            <?php endif; ?>

            <div class="tr-rd-status-row">
              <div>
                <label for="statut" class="form-label">Statut</label>

                <?php $statutSoumis = ($_POST['formulaire'] ?? '') === 'suivi' ? ($_POST['statut'] ?? '') : null; ?>

                <select class="form-select" id="statut" name="statut" aria-describedby="aide-statut">
                  <?php foreach (Reparation::STATUTS as $statut): ?>
                    <?php
                    $estActuel = $statut === $reparation['statut'];
                    $estAutorise = in_array($statut, $donnees['statutsAutorises'], true);
                    $estSelectionne = $statutSoumis !== null ? $statut === $statutSoumis : $estActuel;
                    ?>
                    <option value="<?= htmlspecialchars($statut) ?>"
                            <?= $estSelectionne ? 'selected' : '' ?>
                            <?= ($estActuel || $estAutorise) ? '' : 'disabled' ?>>
                      <?= $badges[$statut][0] ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <p class="tr-rd-current-status" id="aide-statut">
                Statut actuel : <strong><?= $badges[$reparation['statut']][0] ?></strong>
              </p>
            </div>

            <div class="mt-3" id="champ-restitution" <?= $statutSoumis === 'restitué' ? '' : 'hidden' ?>>
              <label for="date-restitution" class="form-label">Date de restitution</label>
              <input type="date" class="form-control<?= isset($donnees['erreurs']['date_restitution']) ? ' is-invalid' : '' ?>" id="date-restitution" name="date_restitution"
                     value="<?= $statutSoumis === 'restitué' ? htmlspecialchars($_POST['date_restitution'] ?? '') : '' ?>"
                     min="<?= date('Y-m-d', strtotime($reparation['date_depot'])) ?>">
              <?php if (isset($donnees['erreurs']['date_restitution'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['date_restitution']) ?></div>
              <?php endif; ?>
            </div>

            <div class="mt-3">
              <label for="note" class="form-label">Note de suivi</label>
              <textarea class="form-control<?= isset($donnees['erreurs']['note']) ? ' is-invalid' : '' ?>" id="note" name="note" rows="3"><?= ($_POST['formulaire'] ?? '') === 'suivi' ? htmlspecialchars($_POST['note'] ?? '') : '' ?></textarea>
              <?php if (isset($donnees['erreurs']['note'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['note']) ?></div>
              <?php endif; ?>
            </div>

            <div class="tr-rd-followup-action">
              <button type="submit" class="tr-admin-button tr-admin-button-primary">
                Enregistrer la mise à jour
              </button>
            </div>
          </form>
        </section>

        <!-- Historique -->
        <section class="tr-rd-card" aria-labelledby="titre-historique">

          <header class="tr-rd-card-header">
            <h2 id="titre-historique">
              <i class="bi bi-clock-history" aria-hidden="true"></i>
              Historique du suivi
            </h2>
          </header>

          <div class="tr-rd-card-body">
            <ol class="tr-rd-timeline">
              <?php foreach ($donnees['historique'] as $entree): ?>
                <li>
                  <div class="tr-rd-timeline-heading">
                    <time datetime="<?= date('Y-m-d\TH:i', strtotime($entree['date_suivi'])) ?>">
                      <?= date('d/m/Y \à H:i', strtotime($entree['date_suivi'])) ?>
                    </time>

                    <span class="tr-admin-badge <?= $badges[$entree['statut']][1] ?>">
                      <?= $badges[$entree['statut']][0] ?>
                    </span>
                  </div>

                  <p><?= htmlspecialchars($entree['note']) ?></p>

                  <span class="tr-rd-author">
                    <i class="bi bi-person" aria-hidden="true"></i>
                    <?= htmlspecialchars($entree['auteur_prenom'] . ' ' . $entree['auteur_nom']) ?>
                  </span>
                </li>
              <?php endforeach; ?>
            </ol>
          </div>

        </section>

      <?php endif; ?>

<?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Affiche le champ de date de restitution seulement si ce statut est choisi.
    const statut = document.getElementById("statut");
    const champRestitution = document.getElementById("champ-restitution");
    const dateRestitution = document.getElementById("date-restitution");

    if (statut) {
      function actualiserChampRestitution() {
        const estRestitue = statut.value === "restitué";
        champRestitution.hidden = !estRestitue;
        dateRestitution.required = estRestitue;
      }

      statut.addEventListener("change", actualiserChampRestitution);
      actualiserChampRestitution();
    }
  </script>

</body>
</html>
