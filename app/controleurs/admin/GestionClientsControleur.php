<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Appareil.php';

/*
 * Contrôleur de la liste des clients. Tous les clients sont transmis
 * à la vue ; la recherche est filtrée côté JavaScript (comme la maquette).
 */
class GestionClientsControleur
{
    public function afficher()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
            $this->supprimer();
        }

        return [
            'clients' => Utilisateur::rechercherClients(''),
        ];
    }

    // Suppression possible uniquement si aucun appareil n'est enregistré
    // au nom du client (le bouton est déjà désactivé dans ce cas, cette
    // vérification est une sécurité supplémentaire côté serveur).
    private function supprimer()
    {
        $id = (int) ($_POST['id_utilisateur'] ?? 0);

        if (Appareil::compterParProprietaire($id) > 0) {
            header('Location: clients.php?action=utilise');
            exit;
        }

        Utilisateur::supprimer($id);

        header('Location: clients.php?action=supprime');
        exit;
    }
}
