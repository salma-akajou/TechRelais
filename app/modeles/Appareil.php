<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité APPAREIL.
 * Chaque appareil appartient à un seul client (ON DELETE RESTRICT).
 */
class Appareil
{
    public static function trouverParId(int $id)
    {
        global $pdo;

        $sql = "SELECT id_appareil, type, marque, modele, numero_serie, photo, id_proprietaire
                FROM APPAREIL
                WHERE id_appareil = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        $appareil = $stmt->fetch(PDO::FETCH_ASSOC);

        return $appareil !== false ? $appareil : null;
    }

    // Appareil appartenant à ce client (pour l'espace client).
    public static function trouverParIdEtProprietaire(int $id, int $idProprietaire)
    {
        global $pdo;

        $sql = "SELECT id_appareil, type, marque, modele, numero_serie, photo, id_proprietaire
                FROM APPAREIL
                WHERE id_appareil = ? AND id_proprietaire = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id, $idProprietaire]);

        $appareil = $stmt->fetch(PDO::FETCH_ASSOC);

        return $appareil !== false ? $appareil : null;
    }

    public static function listerParProprietaire(int $idProprietaire)
    {
        global $pdo;

        $sql = "SELECT id_appareil, type, marque, modele, numero_serie, photo
                FROM APPAREIL
                WHERE id_proprietaire = ?
                ORDER BY id_appareil DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idProprietaire]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function compterParProprietaire(int $idProprietaire)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM APPAREIL WHERE id_proprietaire = ?');
        $stmt->execute([$idProprietaire]);

        return (int) $stmt->fetchColumn();
    }

    // Recherche pour l'administration : par nom d'appareil, propriétaire
    // ou numéro de série.
    public static function rechercherPourAdmin(string $recherche)
    {
        global $pdo;

        $sql = "SELECT a.id_appareil, a.type, a.marque, a.modele, a.numero_serie, a.photo,
                    u.id_utilisateur, u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom,
                    (SELECT COUNT(*) FROM REPARATION r WHERE r.id_appareil = a.id_appareil) AS nombre_reparations
                FROM APPAREIL a
                JOIN UTILISATEUR u ON u.id_utilisateur = a.id_proprietaire
                WHERE 1 = 1";
        $parametres = [];

        if ($recherche !== '') {
            $sql .= " AND (a.marque LIKE ? OR a.modele LIKE ? OR a.numero_serie LIKE ?
                        OR CONCAT(u.prenom, ' ', u.nom) LIKE ?)";
            $parametres[] = '%' . $recherche . '%';
            $parametres[] = '%' . $recherche . '%';
            $parametres[] = '%' . $recherche . '%';
            $parametres[] = '%' . $recherche . '%';
        }

        $sql .= ' ORDER BY a.id_appareil DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function creer(string $type, string $marque, string $modele, ?string $numeroSerie, ?string $photo, int $idProprietaire)
    {
        global $pdo;

        $sql = "INSERT INTO APPAREIL (type, marque, modele, numero_serie, photo, id_proprietaire)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$type, $marque, $modele, $numeroSerie, $photo, $idProprietaire]);

        return (int) $pdo->lastInsertId();
    }

    public static function modifier(int $id, string $type, string $marque, string $modele, ?string $numeroSerie, ?string $photo)
    {
        global $pdo;

        $sql = "UPDATE APPAREIL SET type = ?, marque = ?, modele = ?, numero_serie = ?, photo = ?
                WHERE id_appareil = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$type, $marque, $modele, $numeroSerie, $photo, $id]);
    }

    // Suppression possible uniquement si aucun dossier de réparation
    // n'est rattaché à l'appareil (vérifié par le contrôleur avant appel,
    // la contrainte ON DELETE RESTRICT protège aussi la base).
    public static function supprimer(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('DELETE FROM APPAREIL WHERE id_appareil = ?');
        $stmt->execute([$id]);
    }
}
