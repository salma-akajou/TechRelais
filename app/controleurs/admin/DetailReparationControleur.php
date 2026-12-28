<?php

require_once __DIR__ . '/../../modeles/Reparation.php';
require_once __DIR__ . '/../../modeles/Devis.php';
require_once __DIR__ . '/../../modeles/SuiviReparation.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur du détail/gestion d'un dossier de réparation : diagnostic,
 * devis, mise à jour du statut et historique. Trois formulaires
 * distincts, distingués par le champ caché "formulaire".
 */
class DetailReparationControleur
{
    public function afficher()
    {
        $id = (int) ($_GET['id'] ?? $_POST['id_reparation'] ?? 0);
        $reparation = Reparation::trouverParId($id);

        if ($reparation === null) {
            return null;
        }

        $erreurs = [];
        $idAuteur = (int) $_SESSION['utilisateur_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formulaire = $_POST['formulaire'] ?? '';

            if ($formulaire === 'diagnostic') {
                $diagnostic = trim($_POST['diagnostic'] ?? '');

                if ($diagnostic === '') {
                    $erreurs[] = 'Veuillez renseigner le diagnostic.';
                } else {
                    Reparation::enregistrerDiagnostic($id, $diagnostic);
                    header('Location: detail-reparation.php?id=' . $id . '&action=diagnostic#section-diagnostic');
                    exit;
                }
            } elseif ($formulaire === 'devis') {
                $travaux = trim($_POST['travaux_proposes'] ?? '');
                $montant = (float) ($_POST['montant'] ?? 0);

                if ($reparation['diagnostic'] === null || $reparation['diagnostic'] === '') {
                    $erreurs[] = "Renseignez d'abord le diagnostic avant de créer un devis.";
                } elseif ($travaux === '' || $montant <= 0) {
                    $erreurs[] = 'Veuillez renseigner les travaux proposés et un montant supérieur à 0.';
                } elseif (Devis::trouverParReparation($id) !== null) {
                    $erreurs[] = 'Un devis existe déjà pour ce dossier.';
                } else {
                    Devis::creer($id, $travaux, $montant);
                    Reparation::changerStatut($id, 'en attente de décision', 'Devis préparé, en attente de la décision du client.', $idAuteur);

                    header('Location: detail-reparation.php?id=' . $id . '&action=devis#section-devis');
                    exit;
                }
            } elseif ($formulaire === 'suivi') {
                $statut = $_POST['statut'] ?? '';
                $note = trim($_POST['note'] ?? '');
                $dateRestitution = trim($_POST['date_restitution'] ?? '');

                if ($note === '') {
                    $erreurs[] = 'Veuillez renseigner une note de suivi.';
                } elseif ($statut === $reparation['statut']) {
                    Reparation::ajouterNote($id, $note, $idAuteur);
                    header('Location: detail-reparation.php?id=' . $id . '&action=suivi#section-suivi');
                    exit;
                } else {
                    $ok = Reparation::changerStatut($id, $statut, $note, $idAuteur, $dateRestitution !== '' ? $dateRestitution : null);

                    if ($ok) {
                        header('Location: detail-reparation.php?id=' . $id . '&action=suivi#section-suivi');
                        exit;
                    }

                    $erreurs[] = $statut === 'restitué'
                        ? 'La date de restitution est obligatoire et ne peut pas précéder la date de dépôt.'
                        : 'Cette transition de statut n\'est pas autorisée.';
                }
            }

            $reparation = Reparation::trouverParId($id);
        }

        return [
            'reparation' => $reparation,
            'devis' => Devis::trouverParReparation($id),
            'historique' => SuiviReparation::listerParReparation($id),
            'proprietaire' => Utilisateur::trouverParId((int) $reparation['id_proprietaire']),
            'statutsAutorises' => Reparation::statutsAutorises($reparation, Devis::trouverParReparation($id)),
            'erreurs' => $erreurs,
        ];
    }
}
