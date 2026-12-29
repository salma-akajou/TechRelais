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

require_once __DIR__ . '/../../controleurs/admin/DetailClientControleur.php';
require_once __DIR__ . '/../../modeles/Appareil.php';

$controleur = new DetailClientControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'clients';
$titrePage = 'Détail du client';
$sousTitrePage = 'Consultez les coordonnées du client et ses appareils.';
$classeContenu = 'tr-client-detail-content';
$classePage = 'tr-client-detail-page';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Détail du client — TechRelais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

      <?php if ($donnees === null): ?>

        <p class="tr-admin-banner tr-admin-banner-error">Ce client est introuvable.</p>

      <?php else: ?>

        <?php $client = $donnees['client']; $initiales = strtoupper(mb_substr($client['prenom'], 0, 1) . mb_substr($client['nom'], 0, 1)); ?>

        <div class="tr-client-detail-toolbar">

          <a href="clients.php" class="tr-admin-button tr-admin-button-outline">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Retour aux clients
          </a>

          <a href="modifier-client.php?id=<?= (int) $client['id_utilisateur'] ?>" class="tr-admin-button tr-admin-button-outline">
            <i class="bi bi-pencil" aria-hidden="true"></i>
            Modifier le client
          </a>

        </div>

        <section class="tr-client-detail-identity" aria-labelledby="nom-client">

          <div class="tr-client-detail-person">
            <span class="tr-client-detail-avatar" aria-hidden="true"><?= htmlspecialchars($initiales) ?></span>

            <div class="tr-client-detail-name">
              <h2 id="nom-client"><?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?></h2>
              <p>Client</p>
            </div>
          </div>

          <dl class="tr-client-detail-contact">

            <div>
              <i class="bi bi-envelope" aria-hidden="true"></i>

              <div>
                <dt>E-mail</dt>
                <dd><a href="mailto:<?= htmlspecialchars($client['email']) ?>"><?= htmlspecialchars($client['email']) ?></a></dd>
              </div>
            </div>

            <div>
              <i class="bi bi-telephone" aria-hidden="true"></i>

              <div>
                <dt>Téléphone</dt>
                <dd><a href="tel:<?= htmlspecialchars(str_replace(' ', '', $client['telephone'])) ?>"><?= htmlspecialchars($client['telephone']) ?></a></dd>
              </div>
            </div>

          </dl>

        </section>

        <section class="tr-admin-panel tr-client-detail-devices" aria-labelledby="titre-appareils">

          <div class="tr-admin-panel-header">

            <div class="tr-client-detail-heading">
              <h2 id="titre-appareils">Appareils du client</h2>
              <span class="tr-client-detail-count">
                <?= count($donnees['appareils']) ?> appareil<?= count($donnees['appareils']) > 1 ? 's' : '' ?>
              </span>
            </div>

            <a href="ajouter-appareil.php?client=<?= (int) $client['id_utilisateur'] ?>" class="tr-admin-button tr-admin-button-primary">
              <i class="bi bi-plus-lg" aria-hidden="true"></i>
              Ajouter un appareil
            </a>

          </div>

          <?php if (count($donnees['appareils']) === 0): ?>
            <p class="tr-admin-empty">Aucun appareil n'est encore enregistré pour ce client.</p>
          <?php else: ?>
            <ul class="tr-client-detail-device-list">

              <?php foreach ($donnees['appareils'] as $appareil): ?>
                <li class="tr-client-detail-device">

                  <div class="tr-client-detail-photo">
                    <?php if ($appareil['photo']): ?>
                      <img
                        src="../../assets/images/<?= htmlspecialchars($appareil['photo']) ?>"
                        alt="<?= htmlspecialchars($appareil['type'] . ' ' . $appareil['marque'] . ' ' . $appareil['modele']) ?>"
                        width="800"
                        height="600">
                    <?php else: ?>
                      <div class="tr-device-photo-placeholder" aria-hidden="true"><i class="bi bi-image"></i></div>
                    <?php endif; ?>
                  </div>

                  <div class="tr-client-detail-device-info">
                    <h3><?= htmlspecialchars($appareil['marque'] . ' ' . $appareil['modele']) ?></h3>
                    <p><?= htmlspecialchars($appareil['type']) ?></p>
                    <p>
                      N° de série :
                      <?php if ($appareil['numero_serie']): ?>
                        <span><?= htmlspecialchars($appareil['numero_serie']) ?></span>
                      <?php else: ?>
                        <span class="tr-client-detail-unfilled">Non renseigné</span>
                      <?php endif; ?>
                    </p>
                  </div>

                  <a href="reparations.php?appareil=<?= (int) $appareil['id_appareil'] ?>"
                     class="tr-admin-button tr-admin-button-outline"
                     aria-label="Voir les réparations de <?= htmlspecialchars($appareil['marque'] . ' ' . $appareil['modele']) ?>">
                    Voir les réparations
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                  </a>

                </li>
              <?php endforeach; ?>

            </ul>
          <?php endif; ?>

        </section>

      <?php endif; ?>

<?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
