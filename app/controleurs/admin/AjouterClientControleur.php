<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur de création d'un compte client par l'administrateur
 * (premier dépôt d'un appareil).
 */
class AjouterClientControleur
{
    public function afficher()
    {
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');
            $motDePasse = $_POST['mot_de_passe'] ?? '';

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
            } elseif (Utilisateur::emailExiste($email)) {
                $erreurs['email'] = 'Cette adresse e-mail est déjà utilisée par un autre compte.';
            }

            if ($motDePasse === '') {
                $erreurs['mot_de_passe'] = 'Le mot de passe initial est obligatoire.';
            } elseif (mb_strlen($motDePasse) < 8) {
                $erreurs['mot_de_passe'] = 'Le mot de passe initial doit contenir au moins 8 caractères.';
            }

            if (empty($erreurs)) {
                Utilisateur::creerClient($nom, $prenom, $email, $telephone, $motDePasse);

                header('Location: clients.php?action=ajoute');
                exit;
            }
        }

        return [
            'erreurs' => $erreurs,
        ];
    }
}
