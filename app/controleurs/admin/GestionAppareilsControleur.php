<?php

require_once __DIR__ . '/../../modeles/Appareil.php';
require_once __DIR__ . '/../../modeles/Reparation.php';

/*
 * Contrôleur de la liste des appareils. Tous les appareils sont transmis
 * à la vue ; la recherche est filtrée côté JavaScript (comme la maquette).
 */
class GestionAppareilsControleur
{
    public function afficher()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
            $this->supprimer();
        }

        return [
            'appareils' => Appareil::rechercherPourAdmin(''),
        ];
    }

    // Suppression possible uniquement si aucun dossier de réparation
    // n'est rattaché à l'appareil (le bouton est déjà désactivé dans ce
    // cas, cette vérification est une sécurité supplémentaire côté serveur).
    private function supprimer()
    {
        $id = (int) ($_POST['id_appareil'] ?? 0);

        if (Reparation::compterParAppareil($id) > 0) {
            header('Location: appareils.php?action=utilise');
            exit;
        }

        Appareil::supprimer($id);

        header('Location: appareils.php?action=supprime');
        exit;
    }
}
