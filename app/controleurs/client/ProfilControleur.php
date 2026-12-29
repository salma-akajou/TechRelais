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
        $erreursMotDePasse = [];
        $ongletActif = 'coordonnees';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formulaire'] ?? '') === 'coordonnees') {
            $ongletActif = 'coordonnees';

            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');

            if ($nom === '') {
                $erreursCoordonnees['nom'] = 'Le nom est obligatoire.';
            }

            if ($prenom === '') {
                $erreursCoordonnees['prenom'] = 'Le prénom est obligatoire.';
            }

            if ($telephone === '') {
                $erreursCoordonnees['telephone'] = 'Le téléphone est obligatoire.';
            }

            if ($email === '') {
                $erreursCoordonnees['email'] = 'L’adresse e-mail est obligatoire.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreursCoordonnees['email'] = 'Adresse e-mail invalide.';
            } elseif (Utilisateur::emailExistePourUnAutreCompte($email, $idUtilisateur)) {
                $erreursCoordonnees['email'] = 'Cette adresse e-mail est déjà utilisée par un autre compte.';
            }

            if (empty($erreursCoordonnees)) {
                Utilisateur::modifierInfos($idUtilisateur, $nom, $prenom, $email, $telephone);

                $_SESSION['utilisateur_nom'] = $nom;
                $_SESSION['utilisateur_prenom'] = $prenom;

                header('Location: mon-profil.php?succes=coordonnees');
                exit;
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['formulaire'] ?? '') === 'motdepasse') {
            $ongletActif = 'motdepasse';

            $motDePasseActuel = $_POST['motdepasse_actuel'] ?? '';
            $nouveauMotDePasse = $_POST['nouveau_motdepasse'] ?? '';
            $confirmation = $_POST['confirmation_motdepasse'] ?? '';

            $utilisateur = Utilisateur::trouverParId($idUtilisateur);

            if ($motDePasseActuel === '') {
                $erreursMotDePasse['motdepasse_actuel'] = 'Le mot de passe actuel est obligatoire.';
            } elseif (!password_verify($motDePasseActuel, $utilisateur['mot_de_passe'])) {
                $erreursMotDePasse['motdepasse_actuel'] = 'Le mot de passe actuel est incorrect.';
            }

            if ($nouveauMotDePasse === '') {
                $erreursMotDePasse['nouveau_motdepasse'] = 'Le nouveau mot de passe est obligatoire.';
            } elseif (mb_strlen($nouveauMotDePasse) < 8) {
                $erreursMotDePasse['nouveau_motdepasse'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
            }

            if ($confirmation === '') {
                $erreursMotDePasse['confirmation_motdepasse'] = 'La confirmation du mot de passe est obligatoire.';
            } elseif ($nouveauMotDePasse !== '' && $nouveauMotDePasse !== $confirmation) {
                $erreursMotDePasse['confirmation_motdepasse'] = 'Les deux mots de passe doivent être identiques.';
            }

            if (empty($erreursMotDePasse)) {
                Utilisateur::modifierMotDePasse($idUtilisateur, $nouveauMotDePasse);

                header('Location: mon-profil.php?succes=motdepasse');
                exit;
            }
        }

        $succes = $_GET['succes'] ?? '';

        if (in_array($succes, ['coordonnees', 'motdepasse'], true)) {
            $ongletActif = $succes;
        }

        $utilisateur = Utilisateur::trouverParId($idUtilisateur);

        return [
            'utilisateur' => $utilisateur,
            'erreursCoordonnees' => $erreursCoordonnees,
            'erreursMotDePasse' => $erreursMotDePasse,
            'succes' => $succes,
            'ongletActif' => $ongletActif,
        ];
    }
}
