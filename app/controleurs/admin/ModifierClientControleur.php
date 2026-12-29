<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur de modification des coordonnées d'un client par l'administrateur.
 */
class ModifierClientControleur
{
    public function afficher()
    {
        $id = (int) ($_GET['id'] ?? $_POST['id_utilisateur'] ?? 0);
        $client = Utilisateur::trouverParId($id);

        if ($client === null || $client['role'] !== 'client') {
            return null;
        }

        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');

            if ($nom === '') {
                $erreurs['nom'] = 'Le nom est obligatoire.';
            }

            if ($prenom === '') {
                $erreurs['prenom'] = 'Le prénom est obligatoire.';
            }

            if ($telephone === '') {
                $erreurs['telephone'] = 'Le téléphone est obligatoire.';
            }

            if ($email === '') {
                $erreurs['email'] = 'L’adresse e-mail est obligatoire.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreurs['email'] = 'Adresse e-mail invalide.';
            } elseif (Utilisateur::emailExistePourUnAutreCompte($email, $id)) {
                $erreurs['email'] = 'Cette adresse e-mail est déjà utilisée par un autre compte.';
            }

            if (empty($erreurs)) {
                Utilisateur::modifierInfos($id, $nom, $prenom, $email, $telephone);

                header('Location: clients.php?action=modifie');
                exit;
            }

            $client = ['id_utilisateur' => $id, 'nom' => $nom, 'prenom' => $prenom, 'email' => $email, 'telephone' => $telephone];
        }

        return [
            'client' => $client,
            'erreurs' => $erreurs,
        ];
    }
}
