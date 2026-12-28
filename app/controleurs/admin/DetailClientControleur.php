<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Appareil.php';

/*
 * Contrôleur du détail d'un client : coordonnées et appareils enregistrés.
 */
class DetailClientControleur
{
    public function afficher()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $client = Utilisateur::trouverParId($id);

        if ($client === null || $client['role'] !== 'client') {
            return null;
        }

        return [
            'client' => $client,
            'appareils' => Appareil::listerParProprietaire($id),
        ];
    }
}
