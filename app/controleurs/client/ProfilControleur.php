<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur du profil client : modification des coordonnées
 * et changement de mot de passe (deux formulaires distincts,
 * distingués par le champ caché "formulaire").
 */
class ProfilControleur
{
    public function afficher()
    {
        $idUtilisateur = (int) $_SESSION['utilisateur_id'];

        $erreursCoordonnees = [];
        $messageCoordonnees = '';
        $erreursMotDePasse = [];
        $messageMotDePasse = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formulaire'] ?? '') === 'coordonnees') {
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');

            if ($nom === '' || $prenom === '' || $email === '' || $telephone === '') {
                $erreursCoordonnees[] = 'Veuillez renseigner tous les champs.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreursCoordonnees[] = 'Adresse e-mail invalide.';
            } elseif (Utilisateur::emailExistePourUnAutreCompte($email, $idUtilisateur)) {
                $erreursCoordonnees[] = 'Cette adresse e-mail est déjà utilisée par un autre compte.';
            } else {
                Utilisateur::modifierInfos($idUtilisateur, $nom, $prenom, $email, $telephone);

                $_SESSION['utilisateur_nom'] = $nom;
                $_SESSION['utilisateur_prenom'] = $prenom;

                $messageCoordonnees = 'Vos coordonnées ont été mises à jour.';
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formulaire'] ?? '') === 'motdepasse') {
            $motDePasseActuel = $_POST['motdepasse_actuel'] ?? '';
            $nouveauMotDePasse = $_POST['nouveau_motdepasse'] ?? '';
            $confirmation = $_POST['confirmation_motdepasse'] ?? '';

            $utilisateur = Utilisateur::trouverParId($idUtilisateur);

            if (!password_verify($motDePasseActuel, $utilisateur['mot_de_passe'])) {
                $erreursMotDePasse[] = 'Le mot de passe actuel est incorrect.';
            } elseif (mb_strlen($nouveauMotDePasse) < 8) {
                $erreursMotDePasse[] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
            } elseif ($nouveauMotDePasse !== $confirmation) {
                $erreursMotDePasse[] = 'Les deux mots de passe doivent être identiques.';
            } else {
                Utilisateur::modifierMotDePasse($idUtilisateur, $nouveauMotDePasse);

                $messageMotDePasse = 'Votre mot de passe a été modifié.';
            }
        }

        $utilisateur = Utilisateur::trouverParId($idUtilisateur);

        return [
            'utilisateur' => $utilisateur,
            'erreursCoordonnees' => $erreursCoordonnees,
            'messageCoordonnees' => $messageCoordonnees,
            'erreursMotDePasse' => $erreursMotDePasse,
            'messageMotDePasse' => $messageMotDePasse,
        ];
    }
}
