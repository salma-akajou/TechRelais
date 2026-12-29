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

require_once __DIR__ . '/../../controleurs/admin/GestionClientsControleur.php';

$controleur = new GestionClientsControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'clients';
$titrePage = 'Gestion des clients';
$sousTitrePage = 'Retrouvez les coordonnées des clients et leurs appareils.';
$classeContenu = 'tr-clients-content';
$classePage = 'tr-clients-page';

$nombre = count($donnees['clients']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Gestion des clients — TechRelais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

      <?php if (($_GET['action'] ?? '') === 'ajoute'): ?>
        <p class="tr-admin-banner tr-admin-banner-success">Le client a été créé.</p>
      <?php elseif (($_GET['action'] ?? '') === 'modifie'): ?>
        <p class="tr-admin-banner tr-admin-banner-success">Les coordonnées du client ont été mises à jour.</p>
      <?php elseif (($_GET['action'] ?? '') === 'supprime'): ?>
        <p class="tr-admin-banner tr-admin-banner-success">Le client a été supprimé.</p>
      <?php elseif (($_GET['action'] ?? '') === 'utilise'): ?>
        <p class="tr-admin-banner tr-admin-banner-error">Impossible de supprimer : ce client a encore des appareils enregistrés.</p>
      <?php endif; ?>

      <div class="tr-clients-toolbar">

        <div class="tr-clients-search">
          <label for="recherche-client" class="visually-hidden">
            Rechercher un client par nom, e-mail ou téléphone
          </label>

          <i class="bi bi-search" aria-hidden="true"></i>

          <input type="search" id="recherche-client" class="form-control"
                 placeholder="Rechercher un nom, un e-mail ou un téléphone…">
        </div>

        <a href="ajouter-client.php" class="tr-admin-button tr-admin-button-primary">
          <i class="bi bi-plus-lg" aria-hidden="true"></i>
          Ajouter un client
        </a>

      </div>

      <section class="tr-admin-panel tr-clients-panel" aria-labelledby="titre-clients">

        <div class="tr-admin-panel-header">
          <div class="tr-clients-title">
            <h2 id="titre-clients">Liste des clients</h2>

            <span class="tr-clients-count" id="nombre-clients" aria-live="polite">
              <?= $nombre ?> client<?= $nombre > 1 ? 's' : '' ?>
            </span>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table tr-admin-table tr-clients-table">
            <caption class="visually-hidden">Liste des clients, coordonnées et nombre d'appareils.</caption>

            <thead>
              <tr>
                <th scope="col">Client</th>
                <th scope="col">Adresse e-mail</th>
                <th scope="col">Téléphone</th>
                <th scope="col" class="text-center">Appareils</th>
                <th scope="col" class="text-center">Actions</th>
              </tr>
            </thead>

            <tbody>

              <?php foreach ($donnees['clients'] as $client): ?>
                <?php $initiales = strtoupper(mb_substr($client['prenom'], 0, 1) . mb_substr($client['nom'], 0, 1)); ?>
                <tr class="tr-client-row">
                  <th scope="row">
                    <div class="tr-clients-person">
                      <span class="tr-clients-initials" aria-hidden="true"><?= htmlspecialchars($initiales) ?></span>
                      <span class="tr-client-name"><?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?></span>
                    </div>
                  </th>

                  <td class="tr-client-email"><?= htmlspecialchars($client['email']) ?></td>
                  <td class="tr-client-phone"><?= htmlspecialchars($client['telephone']) ?></td>
                  <td class="text-center"><?= (int) $client['nombre_appareils'] ?></td>

                  <td>
                    <div class="tr-clients-row-actions">
                      <a href="detail-client.php?id=<?= (int) $client['id_utilisateur'] ?>"
                         class="tr-admin-icon-button"
                         aria-label="Consulter le client <?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?>"
                         title="Consulter">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                      </a>

                      <a href="modifier-client.php?id=<?= (int) $client['id_utilisateur'] ?>"
                         class="tr-admin-icon-button"
                         aria-label="Modifier le client <?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?>"
                         title="Modifier">
                        <i class="bi bi-pencil" aria-hidden="true"></i>
                      </a>

                      <form method="post" action="clients.php" onsubmit="return confirm('Supprimer le client « <?= htmlspecialchars($client['prenom'] . ' ' . $client['nom'], ENT_QUOTES) ?> » ?');">
                        <input type="hidden" name="action" value="supprimer">
                        <input type="hidden" name="id_utilisateur" value="<?= (int) $client['id_utilisateur'] ?>">

                        <button
                          type="submit"
                          class="tr-admin-icon-button"
                          aria-label="Supprimer le client <?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?>"
                          title="<?= $client['nombre_appareils'] > 0 ? 'Impossible de supprimer : des appareils sont enregistrés à son nom' : 'Supprimer' ?>"
                          <?= $client['nombre_appareils'] > 0 ? 'disabled' : '' ?>>
                          <i class="bi bi-trash" aria-hidden="true"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>

              <tr id="aucun-client" hidden>
                <td colspan="5" class="tr-clients-empty">
                  <i class="bi bi-search" aria-hidden="true"></i>
                  <p>Aucun client ne correspond à votre recherche.</p>
                </td>
              </tr>

            </tbody>
          </table>
        </div>

      </section>

<?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Recherche instantanée sur les lignes déjà affichées par PHP.
    const recherche = document.getElementById("recherche-client");
    const lignesClients = document.querySelectorAll(".tr-client-row");
    const compteurClients = document.getElementById("nombre-clients");
    const messageVide = document.getElementById("aucun-client");

    function normaliser(texte) {
      return texte.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
    }

    recherche.addEventListener("input", function () {
      const terme = normaliser(recherche.value.trim());
      const chiffres = terme.replace(/\D/g, "");
      const rechercheTelephone = chiffres !== "" && /^[\d\s()+.-]+$/.test(terme);

      let nombreVisible = 0;

      lignesClients.forEach(function (ligne) {
        const nom = normaliser(ligne.querySelector(".tr-client-name").textContent);
        const email = normaliser(ligne.querySelector(".tr-client-email").textContent);
        const telephone = ligne.querySelector(".tr-client-phone").textContent;

        const correspond = terme === ""
          || nom.includes(terme)
          || email.includes(terme)
          || (rechercheTelephone && telephone.replace(/\D/g, "").includes(chiffres));

        ligne.hidden = !correspond;

        if (correspond) {
          nombreVisible++;
        }
      });

      compteurClients.textContent = nombreVisible + (nombreVisible > 1 ? " clients" : " client");
      messageVide.hidden = nombreVisible !== 0;
    });
  </script>

</body>
</html>
