<?php

require_once __DIR__ . '/../../modeles/Appareil.php';

/*
 * Contrôleur de la liste des appareils. Tous les appareils sont transmis
 * à la vue ; la recherche est filtrée côté JavaScript (comme la maquette).
 */
class GestionAppareilsControleur
{
    public function afficher()
    {
        return [
            'appareils' => Appareil::rechercherPourAdmin(''),
        ];
    }
}
