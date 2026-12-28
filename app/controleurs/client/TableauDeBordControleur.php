<?php

require_once __DIR__ . '/../../modeles/Reparation.php';
require_once __DIR__ . '/../../modeles/Devis.php';

/*
 * Contrôleur du tableau de bord client : indicateurs et derniers dossiers.
 */
class TableauDeBordControleur
{
    public function afficher()
    {
        $idClient = (int) $_SESSION['utilisateur_id'];

        $derniers = Reparation::listerParProprietaire($idClient, null, '');
        $derniers = array_slice($derniers, 0, 3);

        return [
            'enCours' => Reparation::compterEnCoursParProprietaire($idClient),
            'devisEnAttente' => Devis::compterEnAttenteParProprietaire($idClient),
            'pretsARecuperer' => Reparation::compterPretsParProprietaire($idClient),
            'derniers' => $derniers,
            'devisAlerte' => Devis::trouverUnEnAttenteParProprietaire($idClient),
            'pretAlerte' => Reparation::trouverUnPretParProprietaire($idClient),
        ];
    }
}
