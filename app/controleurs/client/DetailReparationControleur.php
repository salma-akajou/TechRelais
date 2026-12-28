<?php

require_once __DIR__ . '/../../modeles/Reparation.php';
require_once __DIR__ . '/../../modeles/Devis.php';
require_once __DIR__ . '/../../modeles/SuiviReparation.php';

/*
 * Contrôleur du détail d'une réparation, côté client.
 * Permet au client de répondre à son devis (accepté/refusé),
 * uniquement si le devis est encore en attente et lui appartient.
 */
class DetailReparationControleur
{
    public function afficher()
    {
        $idClient = (int) $_SESSION['utilisateur_id'];
        $id = (int) ($_GET['id'] ?? 0);

        $reparation = Reparation::trouverParIdEtProprietaire($id, $idClient);

        if ($reparation === null) {
            return null;
        }

        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reponse'])) {
            $reponse = $_POST['reponse'] === 'accepter' ? 'accepté' : 'refusé';

            $ok = Devis::repondre($id, $reponse);

            if ($ok) {
                $note = $reponse === 'accepté'
                    ? 'Devis accepté par le client.'
                    : 'Devis refusé par le client.';

                SuiviReparation::creer($id, $reparation['statut'], $note, $this->idAdministrateurReference());

                header('Location: detail-reparation.php?id=' . $id . '#devis');
                exit;
            }

            $erreur = 'Ce devis ne peut plus être modifié.';
        }

        $devis = Devis::trouverParReparation($id);
        $historique = SuiviReparation::listerParReparation($id);

        return [
            'reparation' => $reparation,
            'devis' => $devis,
            'historique' => $historique,
            'erreur' => $erreur,
        ];
    }

    // SUIVI_REPARATION.id_auteur référence toujours un administrateur
    // (règle de gestion) : la réponse du client est donc journalisée
    // au nom de l'administratrice de l'atelier.
    private function idAdministrateurReference()
    {
        global $pdo;

        $stmt = $pdo->query("SELECT id_utilisateur FROM UTILISATEUR WHERE role = 'administrateur' ORDER BY id_utilisateur LIMIT 1");

        return (int) $stmt->fetchColumn();
    }
}
