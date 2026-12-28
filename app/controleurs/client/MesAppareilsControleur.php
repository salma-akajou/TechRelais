<?php

require_once __DIR__ . '/../../modeles/Appareil.php';

class MesAppareilsControleur
{
    public function afficher()
    {
        $idClient = (int) $_SESSION['utilisateur_id'];

        return [
            'appareils' => Appareil::listerParProprietaire($idClient),
        ];
    }
}
