<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité SUIVI_REPARATION.
 * Chaque changement de statut (et chaque note ajoutée) génère une
 * ligne d'historique, rédigée uniquement par un administrateur.
 */
class SuiviReparation
{
    public static function creer(int $idReparation, string $statut, string $note, int $idAuteur)
    {
        global $pdo;

        $sql = "INSERT INTO SUIVI_REPARATION (date_suivi, statut, note, id_reparation, id_auteur)
                VALUES (NOW(), ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$statut, $note, $idReparation, $idAuteur]);

        return (int) $pdo->lastInsertId();
    }

    public static function listerParReparation(int $idReparation)
    {
        global $pdo;

        $sql = "SELECT s.id_suivi, s.date_suivi, s.statut, s.note, u.nom AS auteur_nom, u.prenom AS auteur_prenom
                FROM SUIVI_REPARATION s
                JOIN UTILISATEUR u ON u.id_utilisateur = s.id_auteur
                WHERE s.id_reparation = ?
                ORDER BY s.date_suivi DESC, s.id_suivi DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idReparation]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
