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

require_once __DIR__ . '/../../controleurs/client/MesAppareilsControleur.php';
require_once __DIR__ . '/../../modeles/Appareil.php';

$controleur = new MesAppareilsControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'appareils';
$titrePage = 'Mes appareils';
$sousTitrePage = 'Retrouvez les appareils enregistrés à votre nom par l’atelier.';
$classeContenu = 'tr-devices-content';
$classePage = 'tr-devices-page';

$nombre = count($donnees['appareils']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Mes appareils — TechRelais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<?php require __DIR__ . '/../../layouts/client/header.php'; ?>

      <div class="tr-devices-toolbar">
        <span class="tr-devices-count">
          <?= $nombre ?> appareil<?= $nombre > 1 ? 's' : '' ?> enregistré<?= $nombre > 1 ? 's' : '' ?>
        </span>
      </div>

      <?php if ($nombre === 0): ?>
        <p>Aucun appareil n’est encore enregistré à votre nom.</p>
      <?php else: ?>
        <div class="tr-devices-list">

          <?php foreach ($donnees['appareils'] as $appareil): ?>
            <article class="tr-device-card">

              <div class="tr-device-photo">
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

              <div class="tr-device-information">
                <h2><?= htmlspecialchars($appareil['marque'] . ' ' . $appareil['modele']) ?></h2>

                <dl class="tr-device-fields">
                  <div>
                    <dt>Type :</dt>
                    <dd><?= htmlspecialchars($appareil['type']) ?></dd>
                  </div>

                  <div>
                    <dt>Marque :</dt>
                    <dd><?= htmlspecialchars($appareil['marque']) ?></dd>
                  </div>

                  <div>
                    <dt>Modèle :</dt>
                    <dd><?= htmlspecialchars($appareil['modele']) ?></dd>
                  </div>

                  <div>
                    <dt>Numéro de série :</dt>
                    <?php if ($appareil['numero_serie']): ?>
                      <dd><?= htmlspecialchars($appareil['numero_serie']) ?></dd>
                    <?php else: ?>
                      <dd class="tr-device-empty">Non renseigné</dd>
                    <?php endif; ?>
                  </div>
                </dl>
              </div>

              <div class="tr-device-action">
                <a href="mes-reparations.php?appareil=<?= (int) $appareil['id_appareil'] ?>"
                   class="tr-device-button"
                   aria-label="Voir les réparations de <?= htmlspecialchars($appareil['marque'] . ' ' . $appareil['modele']) ?>">
                  Voir les réparations
                  <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
              </div>

            </article>
          <?php endforeach; ?>

        </div>
      <?php endif; ?>

      <div class="tr-devices-notice">
        <i class="bi bi-info-circle" aria-hidden="true"></i>
        <p>Pour corriger les informations d’un appareil, contactez l’atelier.</p>
      </div>

<?php require __DIR__ . '/../../layouts/client/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
