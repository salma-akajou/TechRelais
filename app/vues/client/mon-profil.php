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

require_once __DIR__ . '/../../controleurs/client/ProfilControleur.php';

$controleur = new ProfilControleur();
$donnees = $controleur->afficher();
$utilisateur = $donnees['utilisateur'];

$pageActuelle = 'profil';
$titrePage = 'Mon profil';
$sousTitrePage = 'Gérez les informations de votre compte.';
$classeContenu = 'tr-profile-content';
$classePage = 'tr-profile-page';

$initiales = strtoupper(mb_substr($utilisateur['prenom'], 0, 1) . mb_substr($utilisateur['nom'], 0, 1));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Mon profil — TechRelais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<?php require __DIR__ . '/../../layouts/client/header.php'; ?>

      <?php if ($donnees['succes'] === 'coordonnees'): ?>
        <p class="tr-profile-message tr-profile-message-success" role="status">Vos coordonnées ont été mises à jour.</p>
      <?php elseif ($donnees['succes'] === 'motdepasse'): ?>
        <p class="tr-profile-message tr-profile-message-success" role="status">Votre mot de passe a été modifié.</p>
      <?php endif; ?>

      <!-- Bandeau d'identité -->
      <section class="tr-profile-banner" aria-label="Votre compte">

        <span class="tr-profile-avatar" aria-hidden="true"><?= htmlspecialchars($initiales) ?></span>

        <div class="tr-profile-identity">

          <div class="tr-profile-name-row">
            <h2><?= htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']) ?></h2>
            <span class="tr-profile-role">Client</span>
          </div>

          <div class="tr-profile-contact">

            <span>
              <i class="bi bi-envelope" aria-hidden="true"></i>
              <span><?= htmlspecialchars($utilisateur['email']) ?></span>
            </span>

            <span>
              <i class="bi bi-telephone-fill" aria-hidden="true"></i>
              <span><?= htmlspecialchars($utilisateur['telephone']) ?></span>
            </span>

          </div>

        </div>

        <div class="tr-profile-decoration" aria-hidden="true">
          <span></span>
          <span></span>
          <span></span>
          <span></span>
        </div>

      </section>

      <!-- Formulaire à onglets -->
      <section class="tr-profile-card" aria-label="Paramètres du profil">

        <ul class="nav tr-profile-tabs" id="profil-onglets" role="tablist">

          <li class="nav-item" role="presentation">
            <button
              class="nav-link<?= $donnees['ongletActif'] === 'coordonnees' ? ' active' : '' ?>"
              id="coordonnees-tab"
              data-bs-toggle="tab"
              data-bs-target="#coordonnees-panel"
              type="button"
              role="tab"
              aria-controls="coordonnees-panel"
              aria-selected="<?= $donnees['ongletActif'] === 'coordonnees' ? 'true' : 'false' ?>">

              <i class="bi bi-person-fill" aria-hidden="true"></i>
              Mes coordonnées
            </button>
          </li>

          <li class="nav-item" role="presentation">
            <button
              class="nav-link<?= $donnees['ongletActif'] === 'motdepasse' ? ' active' : '' ?>"
              id="motdepasse-tab"
              data-bs-toggle="tab"
              data-bs-target="#motdepasse-panel"
              type="button"
              role="tab"
              aria-controls="motdepasse-panel"
              aria-selected="<?= $donnees['ongletActif'] === 'motdepasse' ? 'true' : 'false' ?>">

              <i class="bi bi-lock" aria-hidden="true"></i>
              Mot de passe
            </button>
          </li>

        </ul>

        <div class="tab-content">

          <!-- Onglet coordonnées -->
          <div class="tab-pane fade<?= $donnees['ongletActif'] === 'coordonnees' ? ' show active' : '' ?>" id="coordonnees-panel" role="tabpanel" aria-labelledby="coordonnees-tab" tabindex="0">

            <form method="post" action="mon-profil.php" novalidate>
              <input type="hidden" name="formulaire" value="coordonnees">

              <div class="tr-profile-form-body">

                <div class="tr-profile-section-heading">
                  <h2>Vos coordonnées</h2>
                  <p>Ces informations permettent à l'atelier de vous contacter.</p>
                </div>

                <div class="tr-profile-form-row">
                  <label for="nom">Nom</label>
                  <div>
                    <input type="text" class="form-control<?= isset($donnees['erreursCoordonnees']['nom']) ? ' is-invalid' : '' ?>" id="nom" name="nom"
                           value="<?= htmlspecialchars($utilisateur['nom']) ?>"
                           autocomplete="family-name" maxlength="50">
                    <?php if (isset($donnees['erreursCoordonnees']['nom'])): ?>
                      <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursCoordonnees']['nom']) ?></div>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="tr-profile-form-row">
                  <label for="prenom">Prénom</label>
                  <div>
                    <input type="text" class="form-control<?= isset($donnees['erreursCoordonnees']['prenom']) ? ' is-invalid' : '' ?>" id="prenom" name="prenom"
                           value="<?= htmlspecialchars($utilisateur['prenom']) ?>"
                           autocomplete="given-name" maxlength="50">
                    <?php if (isset($donnees['erreursCoordonnees']['prenom'])): ?>
                      <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursCoordonnees']['prenom']) ?></div>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="tr-profile-form-row">
                  <label for="email">Adresse e-mail</label>
                  <div>
                    <input type="email" class="form-control<?= isset($donnees['erreursCoordonnees']['email']) ? ' is-invalid' : '' ?>" id="email" name="email"
                           value="<?= htmlspecialchars($utilisateur['email']) ?>"
                           autocomplete="email" maxlength="100">
                    <?php if (isset($donnees['erreursCoordonnees']['email'])): ?>
                      <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursCoordonnees']['email']) ?></div>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="tr-profile-form-row">
                  <label for="telephone">Téléphone</label>
                  <div>
                    <input type="tel" class="form-control<?= isset($donnees['erreursCoordonnees']['telephone']) ? ' is-invalid' : '' ?>" id="telephone" name="telephone"
                           value="<?= htmlspecialchars($utilisateur['telephone']) ?>"
                           autocomplete="tel" maxlength="25">
                    <?php if (isset($donnees['erreursCoordonnees']['telephone'])): ?>
                      <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursCoordonnees']['telephone']) ?></div>
                    <?php endif; ?>
                  </div>
                </div>

              </div>

              <div class="tr-profile-form-footer">
                <p>Vérifiez vos coordonnées avant de les enregistrer.</p>

                <button type="submit" class="tr-profile-submit">
                  Enregistrer les modifications
                </button>
              </div>

            </form>

          </div>

          <!-- Onglet mot de passe -->
          <div class="tab-pane fade<?= $donnees['ongletActif'] === 'motdepasse' ? ' show active' : '' ?>" id="motdepasse-panel" role="tabpanel" aria-labelledby="motdepasse-tab" tabindex="0">

            <form method="post" action="mon-profil.php" novalidate>
              <input type="hidden" name="formulaire" value="motdepasse">

              <div class="tr-profile-form-body">

                <div class="tr-profile-section-heading">
                  <h2>Modifier votre mot de passe</h2>
                  <p>Saisissez votre mot de passe actuel, puis choisissez le nouveau.</p>
                </div>

                <div class="tr-profile-form-row">
                  <label for="motdepasse-actuel">Mot de passe actuel</label>

                  <div class="tr-profile-password">
                    <input type="password" class="form-control<?= isset($donnees['erreursMotDePasse']['motdepasse_actuel']) ? ' is-invalid' : '' ?>" id="motdepasse-actuel"
                           name="motdepasse_actuel" autocomplete="current-password">

                    <button type="button" class="tr-profile-eye" data-password="motdepasse-actuel"
                            aria-label="Afficher le mot de passe actuel" aria-pressed="false">
                      <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>

                    <?php if (isset($donnees['erreursMotDePasse']['motdepasse_actuel'])): ?>
                      <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreursMotDePasse']['motdepasse_actuel']) ?></div>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="tr-profile-form-row">
                  <label for="nouveau-motdepasse">Nouveau mot de passe</label>

                  <div>
                    <div class="tr-profile-password">
                      <input type="password" class="form-control<?= isset($donnees['erreursMotDePasse']['nouveau_motdepasse']) ? ' is-invalid' : '' ?>" id="nouveau-motdepasse"
                             name="nouveau_motdepasse" autocomplete="new-password"
                             aria-describedby="aide-motdepasse">

                      <button type="button" class="tr-profile-eye" data-password="nouveau-motdepasse"
                              aria-label="Afficher le nouveau mot de passe" aria-pressed="false">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                      </button>
                    </div>

                    <p class="tr-profile-hint" id="aide-motdepasse">Au moins 8 caractères.</p>
                    <?php if (isset($donnees['erreursMotDePasse']['nouveau_motdepasse'])): ?>
                      <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreursMotDePasse']['nouveau_motdepasse']) ?></div>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="tr-profile-form-row">
                  <label for="confirmation-motdepasse">Confirmer le mot de passe</label>

                  <div class="tr-profile-password">
                    <input type="password" class="form-control<?= isset($donnees['erreursMotDePasse']['confirmation_motdepasse']) ? ' is-invalid' : '' ?>" id="confirmation-motdepasse"
                           name="confirmation_motdepasse" autocomplete="new-password">

                    <button type="button" class="tr-profile-eye" data-password="confirmation-motdepasse"
                            aria-label="Afficher la confirmation du mot de passe" aria-pressed="false">
                      <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>

                    <?php if (isset($donnees['erreursMotDePasse']['confirmation_motdepasse'])): ?>
                      <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreursMotDePasse']['confirmation_motdepasse']) ?></div>
                    <?php endif; ?>
                  </div>
                </div>

              </div>

              <div class="tr-profile-form-footer">
                <p>Votre nouveau mot de passe restera confidentiel.</p>

                <button type="submit" class="tr-profile-submit">
                  Modifier le mot de passe
                </button>
              </div>

            </form>

          </div>

        </div>

      </section>

<?php require __DIR__ . '/../../layouts/client/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Afficher ou masquer un mot de passe.
    document.querySelectorAll(".tr-profile-eye").forEach(function (bouton) {
      const libelleInitial = bouton.getAttribute("aria-label");

      bouton.addEventListener("click", function () {
        const champ = document.getElementById(bouton.dataset.password);
        const afficher = champ.type === "password";

        champ.type = afficher ? "text" : "password";

        bouton.setAttribute("aria-pressed", String(afficher));
        bouton.setAttribute(
          "aria-label",
          afficher ? libelleInitial.replace("Afficher", "Masquer") : libelleInitial
        );

        bouton.querySelector("i").className = afficher ? "bi bi-eye-slash" : "bi bi-eye";
      });
    });
  </script>

</body>
</html>
