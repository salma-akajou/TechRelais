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

require_once __DIR__ . '/../../controleurs/admin/AjouterReparationControleur.php';

$controleur = new AjouterReparationControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'reparations';
$titrePage = 'Enregistrer une réparation';
$sousTitrePage = "Ouvrez un dossier lors du dépôt d'un appareil à l'atelier.";
$classeContenu = 'tr-add-repair-content';
$classePage = 'tr-add-repair-page';

$appareilsPourJs = array_map(function ($appareil) {
    return [
        'id' => (string) $appareil['id_appareil'],
        'client' => (string) $appareil['id_utilisateur'],
        'nom' => $appareil['marque'] . ' ' . $appareil['modele'],
        'serie' => $appareil['numero_serie'] ?? '',
    ];
}, $donnees['appareils']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Enregistrer une réparation — TechRelais</title>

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

      <form class="tr-add-repair-form" id="form-reparation" method="post" action="ajouter-reparation.php" novalidate>

        <div class="tr-add-repair-body">

          <section aria-labelledby="titre-client-appareil">
            <h2 id="titre-client-appareil">Client et appareil</h2>

            <div class="row g-4">

              <div class="col-md-6">
                <label for="client" class="form-label">
                  Client <span class="tr-repair-required" aria-hidden="true">*</span>
                </label>

                <select class="form-select" id="client">
                  <option value="">Sélectionner un client</option>
                  <?php foreach ($donnees['clients'] as $client): ?>
                    <option value="<?= (int) $client['id_utilisateur'] ?>">
                      <?= htmlspecialchars($client['prenom'] . ' ' . $client['nom'] . ' — ' . $client['email']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-md-6">
                <label for="appareil" class="form-label">
                  Appareil <span class="tr-repair-required" aria-hidden="true">*</span>
                </label>

                <select class="form-select<?= isset($donnees['erreurs']['id_appareil']) ? ' is-invalid' : '' ?>" id="appareil" name="id_appareil" aria-describedby="aide-appareil">
                  <option value="">Sélectionnez d'abord un client</option>
                </select>

                <p class="tr-add-repair-hint" id="aide-appareil" aria-live="polite">
                  Appareils du client sélectionné.
                </p>
                <?php if (isset($donnees['erreurs']['id_appareil'])): ?>
                  <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['id_appareil']) ?></div>
                <?php endif; ?>
              </div>

            </div>
          </section>

          <section class="tr-add-repair-deposit" aria-labelledby="titre-depot">

            <h2 id="titre-depot">Informations du dépôt</h2>

            <div class="row g-4 mb-4">

              <div class="col-md-6">
                <label for="date-depot" class="form-label">
                  Date et heure de dépôt <span class="tr-repair-required" aria-hidden="true">*</span>
                </label>

                <input type="datetime-local" class="form-control<?= isset($donnees['erreurs']['date_depot']) ? ' is-invalid' : '' ?>" id="date-depot" name="date_depot">
                <?php if (isset($donnees['erreurs']['date_depot'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['date_depot']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-6">
                <p class="form-label">Statut initial</p>

                <div class="tr-add-repair-status-wrap">
                  <span class="tr-admin-badge tr-admin-status-deposited">Déposé</span>
                </div>
              </div>

            </div>

            <div class="mb-4">
              <label for="panne" class="form-label">
                Panne signalée <span class="tr-repair-required" aria-hidden="true">*</span>
              </label>

              <textarea class="form-control<?= isset($donnees['erreurs']['panne_signalee']) ? ' is-invalid' : '' ?>" id="panne" name="panne_signalee" rows="4"
                        placeholder="Décrivez le problème indiqué par le client…"></textarea>
              <?php if (isset($donnees['erreurs']['panne_signalee'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['panne_signalee']) ?></div>
              <?php endif; ?>
            </div>

            <div>
              <label for="accessoires" class="form-label">Accessoires confiés</label>

              <textarea class="form-control" id="accessoires" name="accessoires_confies" rows="2"
                        placeholder="Ex. chargeur, câble, sacoche…" aria-describedby="aide-accessoires"></textarea>

              <p class="tr-add-repair-hint" id="aide-accessoires">Facultatif</p>
            </div>

          </section>

        </div>

        <div class="tr-add-repair-footer">
          <p><span class="tr-repair-required" aria-hidden="true">*</span> Champs obligatoires</p>

          <div class="tr-add-repair-actions">
            <a href="reparations.php" class="tr-admin-button tr-add-repair-cancel">Annuler</a>

            <button type="submit" class="tr-admin-button tr-admin-button-primary">
              Enregistrer la réparation
            </button>
          </div>
        </div>

      </form>

<?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Appareils enregistrés, transmis par PHP pour remplir la liste
    // déroulante selon le client sélectionné (pas d'appel AJAX).
    const appareils = <?= json_encode($appareilsPourJs, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    const client = document.getElementById("client");
    const appareil = document.getElementById("appareil");
    const aideAppareil = document.getElementById("aide-appareil");
    const dateDepot = document.getElementById("date-depot");
    const formulaire = document.getElementById("form-reparation");
    const message = document.getElementById("message-reparation");

    function actualiserAppareils() {
      const appareilsClient = appareils.filter(function (element) {
        return element.client === client.value;
      });

      appareil.replaceChildren();

      let libelle = "Sélectionner un appareil";

      if (!client.value) {
        libelle = "Sélectionnez d'abord un client";
      } else if (appareilsClient.length === 0) {
        libelle = "Aucun appareil enregistré";
      }

      appareil.add(new Option(libelle, ""));

      appareilsClient.forEach(function (element) {
        const numeroSerie = element.serie || "N° de série non renseigné";
        appareil.add(new Option(element.nom + " — " + numeroSerie, element.id));
      });

      aideAppareil.textContent = (client.value && appareilsClient.length === 0)
        ? "Ajoutez d'abord un appareil depuis la rubrique Appareils."
        : "Appareils du client sélectionné.";
    }

    client.addEventListener("change", actualiserAppareils);

    // Préremplit la date avec l'heure locale de l'ordinateur.
    const maintenant = new Date();
    const deuxChiffres = (valeur) => String(valeur).padStart(2, "0");

    dateDepot.value = maintenant.getFullYear() + "-" + deuxChiffres(maintenant.getMonth() + 1) + "-"
      + deuxChiffres(maintenant.getDate()) + "T" + deuxChiffres(maintenant.getHours()) + ":" + deuxChiffres(maintenant.getMinutes());

    // Présélection facultative depuis un lien (ex. depuis un appareil ou un client).
    const parametres = new URLSearchParams(window.location.search);
    const idAppareilTransmis = parametres.get("appareil");
    const idClientTransmis = parametres.get("client");

    const appareilSelectionne = appareils.find((element) => element.id === idAppareilTransmis);

    if (appareilSelectionne) {
      client.value = appareilSelectionne.client;
    } else if (idClientTransmis) {
      const clientExiste = Array.from(client.options).some((option) => option.value === idClientTransmis);

      if (clientExiste) {
        client.value = idClientTransmis;
      }
    }

    actualiserAppareils();

    if (appareilSelectionne) {
      appareil.value = appareilSelectionne.id;
    }

    // Vérifie que l'appareil choisi appartient bien au client sélectionné.
    formulaire.addEventListener("submit", function (evenement) {
      const appareilValide = appareils.some((element) => element.id === appareil.value && element.client === client.value);

      if (!appareilValide) {
        evenement.preventDefault();
        appareil.setCustomValidity("Sélectionnez un appareil du client choisi.");
        appareil.reportValidity();
        return;
      }

      appareil.setCustomValidity("");
    });
  </script>

</body>
</html>
