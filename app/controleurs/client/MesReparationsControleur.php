<?php

require_once __DIR__ . '/../../modeles/Reparation.php';
require_once __DIR__ . '/../../modeles/Appareil.php';
require_once __DIR__ . '/../../modeles/Devis.php';

/*
 * Contrôleur de la liste des réparations du client,
 * filtrable par appareil et par statut (paramètres GET).
 */
class MesReparationsControleur
{
    public function afficher()
    {
        $idClient = (int) $_SESSION['utilisateur_id'];

        $idAppareil = isset($_GET['appareil']) && $_GET['appareil'] !== '' ? (int) $_GET['appareil'] : null;
        $statut = $_GET['statut'] ?? '';

        return [
            'appareils' => Appareil::listerParProprietaire($idClient),
            'reparations' => Reparation::listerParProprietaire($idClient, $idAppareil, $statut),
            'appareilSelectionne' => $idAppareil,
            'statutSelectionne' => $statut,
            'devisAlerte' => Devis::trouverUnEnAttenteParProprietaire($idClient),
        ];
    }
}
