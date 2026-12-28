<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur de la liste des clients. Tous les clients sont transmis
 * à la vue ; la recherche est filtrée côté JavaScript (comme la maquette).
 */
class GestionClientsControleur
{
    public function afficher()
    {
        return [
            'clients' => Utilisateur::rechercherClients(''),
        ];
    }
}
