<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité UTILISATEUR (clients et administrateur).
 * Aucune inscription publique : les comptes clients sont créés
 * par l'administrateur lors du premier dépôt d'un appareil.
 */
class Utilisateur
{
    public static function trouverParEmail(string $email)
    {
        global $pdo;

        $sql = "SELECT id_utilisateur, nom, prenom, email, telephone, mot_de_passe, role
                FROM UTILISATEUR
                WHERE email = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        return $utilisateur !== false ? $utilisateur : null;
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $sql = "SELECT id_utilisateur, nom, prenom, email, telephone, mot_de_passe, role, date_creation
                FROM UTILISATEUR
                WHERE id_utilisateur = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        return $utilisateur !== false ? $utilisateur : null;
    }

    public static function emailExiste(string $email)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM UTILISATEUR WHERE email = ?');
        $stmt->execute([$email]);

        return $stmt->fetchColumn() > 0;
    }

    public static function emailExistePourUnAutreCompte(string $email, int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM UTILISATEUR WHERE email = ? AND id_utilisateur != ?');
        $stmt->execute([$email, $id]);

        return $stmt->fetchColumn() > 0;
    }

    // Création d'un compte client par l'administrateur, lors du
    // premier dépôt d'un appareil.
    public static function creerClient(string $nom, string $prenom, string $email, string $telephone, string $motDePasse)
    {
        global $pdo;

        $motDePasseHache = password_hash($motDePasse, PASSWORD_DEFAULT);

        $sql = "INSERT INTO UTILISATEUR (nom, prenom, email, telephone, mot_de_passe, role)
                VALUES (?, ?, ?, ?, ?, 'client')";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $email, $telephone, $motDePasseHache]);

        return (int) $pdo->lastInsertId();
    }

    // Modification des coordonnées d'un client par l'administrateur.
    public static function modifierInfos(int $id, string $nom, string $prenom, string $email, string $telephone)
    {
        global $pdo;

        $sql = "UPDATE UTILISATEUR SET nom = ?, prenom = ?, email = ?, telephone = ? WHERE id_utilisateur = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $email, $telephone, $id]);
    }

    public static function modifierMotDePasse(int $id, string $nouveauMotDePasse)
    {
        global $pdo;

        $motDePasseHache = password_hash($nouveauMotDePasse, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare('UPDATE UTILISATEUR SET mot_de_passe = ? WHERE id_utilisateur = ?');
        $stmt->execute([$motDePasseHache, $id]);
    }

    public static function compterClients()
    {
        global $pdo;

        $stmt = $pdo->query("SELECT COUNT(*) FROM UTILISATEUR WHERE role = 'client'");

        return (int) $stmt->fetchColumn();
    }

    // Ne supprime jamais un compte administrateur.
    public static function supprimer(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare("DELETE FROM UTILISATEUR WHERE id_utilisateur = ? AND role = 'client'");
        $stmt->execute([$id]);
    }

    // Liste des clients (jamais l'administrateur), avec nombre
    // d'appareils enregistrés, pour la page "Clients" de l'administration.
    public static function rechercherClients(string $recherche)
    {
        global $pdo;

        $sql = "SELECT u.id_utilisateur, u.nom, u.prenom, u.email, u.telephone,
                    (SELECT COUNT(*) FROM APPAREIL a WHERE a.id_proprietaire = u.id_utilisateur) AS nombre_appareils
                FROM UTILISATEUR u
                WHERE u.role = 'client'";
        $parametres = [];

        if ($recherche !== '') {
            $sql .= " AND (CONCAT(u.prenom, ' ', u.nom) LIKE ? OR u.email LIKE ? OR u.telephone LIKE ?)";
            $parametres[] = '%' . $recherche . '%';
            $parametres[] = '%' . $recherche . '%';
            $parametres[] = '%' . $recherche . '%';
        }

        $sql .= ' ORDER BY u.id_utilisateur DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tous les clients, pour les listes déroulantes (ajout d'appareil,
    // enregistrement d'une réparation).
    public static function listerClients()
    {
        global $pdo;

        $stmt = $pdo->query("SELECT id_utilisateur, nom, prenom, email FROM UTILISATEUR WHERE role = 'client' ORDER BY nom, prenom");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
