<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité DEVIS.
 * Une réparation possède au maximum un devis (id_reparation unique).
 */
class Devis
{
    public static function trouverParReparation(int $idReparation)
    {
        global $pdo;

        $sql = "SELECT id_devis, travaux_proposes, montant, statut, date_creation, date_reponse, id_reparation
                FROM DEVIS
                WHERE id_reparation = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idReparation]);

        $devis = $stmt->fetch(PDO::FETCH_ASSOC);

        return $devis !== false ? $devis : null;
    }

    // Un devis ne peut être créé qu'après renseignement du diagnostic,
    // et une réparation ne peut en posséder qu'un seul (vérifié ici
    // en plus de la contrainte UNIQUE de la base).
    public static function creer(int $idReparation, string $travauxProposes, float $montant)
    {
        global $pdo;

        $sql = "INSERT INTO DEVIS (travaux_proposes, montant, id_reparation)
                VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$travauxProposes, $montant, $idReparation]);

        return (int) $pdo->lastInsertId();
    }

    // Réponse du client (accepté/refusé), uniquement si le devis est
    // encore en attente.
    public static function repondre(int $idReparation, string $reponse)
    {
        global $pdo;

        $sql = "UPDATE DEVIS SET statut = ?, date_reponse = NOW()
                WHERE id_reparation = ? AND statut = 'en attente'";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$reponse, $idReparation]);

        return $stmt->rowCount() > 0;
    }

    public static function compterEnAttente()
    {
        global $pdo;

        return (int) $pdo->query("SELECT COUNT(*) FROM DEVIS WHERE statut = 'en attente'")->fetchColumn();
    }

    public static function compterEnAttenteParProprietaire(int $idProprietaire)
    {
        global $pdo;

        $sql = "SELECT COUNT(*) FROM DEVIS d
                JOIN REPARATION r ON r.id_reparation = d.id_reparation
                JOIN APPAREIL a ON a.id_appareil = r.id_appareil
                WHERE a.id_proprietaire = ? AND d.statut = 'en attente'";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idProprietaire]);

        return (int) $stmt->fetchColumn();
    }

    // Un devis en attente de ce client, pour le bandeau d'alerte
    // du tableau de bord.
    public static function trouverUnEnAttenteParProprietaire(int $idProprietaire)
    {
        global $pdo;

        $sql = "SELECT d.id_devis, d.travaux_proposes, d.montant, d.id_reparation,
                    a.marque, a.modele
                FROM DEVIS d
                JOIN REPARATION r ON r.id_reparation = d.id_reparation
                JOIN APPAREIL a ON a.id_appareil = r.id_appareil
                WHERE a.id_proprietaire = ? AND d.statut = 'en attente'
                ORDER BY d.date_creation DESC
                LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idProprietaire]);

        $devis = $stmt->fetch(PDO::FETCH_ASSOC);

        return $devis !== false ? $devis : null;
    }
}
