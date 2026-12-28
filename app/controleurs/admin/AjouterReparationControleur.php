<?php

require_once __DIR__ . '/../../modeles/Reparation.php';
require_once __DIR__ . '/../../modeles/Appareil.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur d'ouverture d'un dossier de réparation (dépôt d'un appareil).
 */
class AjouterReparationControleur
{
    public function afficher()
    {
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idAppareil = (int) ($_POST['id_appareil'] ?? 0);
            $dateDepot = str_replace('T', ' ', trim($_POST['date_depot'] ?? ''));
            $panneSignalee = trim($_POST['panne_signalee'] ?? '');
            $accessoiresConfies = trim($_POST['accessoires_confies'] ?? '');

            $appareil = $idAppareil !== 0 ? Appareil::trouverParId($idAppareil) : null;

            if ($appareil === null || $dateDepot === '' || $panneSignalee === '') {
                $erreurs[] = "Sélectionnez un appareil du client et renseignez la date de dépôt et la panne signalée.";
            } else {
                $id = Reparation::creer(
                    $panneSignalee,
                    $accessoiresConfies !== '' ? $accessoiresConfies : null,
                    $dateDepot,
                    $idAppareil,
                    (int) $_SESSION['utilisateur_id']
                );

                header('Location: detail-reparation.php?id=' . $id . '&action=ajoutee');
                exit;
            }
        }

        return [
            'clients' => Utilisateur::listerClients(),
            'appareils' => Appareil::rechercherPourAdmin(''),
            'erreurs' => $erreurs,
        ];
    }
}
