<?php

require_once __DIR__ . '/../../modeles/Reparation.php';
require_once __DIR__ . '/../../modeles/Devis.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur du tableau de bord administrateur : indicateurs
 * de l'atelier et derniers dossiers enregistrés.
 */
class TableauDeBordControleur
{
    public function afficher()
    {
        return [
            'reparationsEnCours' => Reparation::compterEnCours(),
            'devisEnAttente' => Devis::compterEnAttente(),
            'appareilsPrets' => Reparation::compterPretsARecuperer(),
            'clients' => Utilisateur::compterClients(),
            'derniersDossiers' => Reparation::listerDerniers(5),
        ];
    }
}
