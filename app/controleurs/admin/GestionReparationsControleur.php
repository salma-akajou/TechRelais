<?php

require_once __DIR__ . '/../../modeles/Reparation.php';

/*
 * Contrôleur de la liste des réparations. Le filtre par appareil (venant
 * d'un lien "Voir les réparations") est appliqué côté serveur ; la
 * recherche texte et le filtre par statut restent côté JavaScript,
 * comme dans la maquette.
 */
class GestionReparationsControleur
{
    public function afficher()
    {
        $idAppareil = isset($_GET['appareil']) ? (int) $_GET['appareil'] : null;

        return [
            'reparations' => Reparation::rechercherPourAdmin('', '', $idAppareil),
        ];
    }
}
