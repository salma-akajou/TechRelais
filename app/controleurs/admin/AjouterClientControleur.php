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

            if ($nom === '' || $prenom === '' || $email === '' || $telephone === '' || $motDePasse === '') {
                $erreurs[] = 'Veuillez renseigner tous les champs.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreurs[] = 'Adresse e-mail invalide.';
            } elseif (Utilisateur::emailExiste($email)) {
                $erreurs[] = 'Cette adresse e-mail est déjà utilisée par un autre compte.';
            } elseif (mb_strlen($motDePasse) < 8) {
                $erreurs[] = 'Le mot de passe initial doit contenir au moins 8 caractères.';
            } else {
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
