<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité REPARATION.
 * Centralise la référence du dossier (TR-00N) et les règles de
 * transition de statut (Conception/dictionnaire_donnees.md et MLD.md).
 */
class Reparation
{
    public const STATUTS = [
        'déposé', 'en diagnostic', 'en attente de décision',
        'en réparation', 'prêt à récupérer', 'restitué',
    ];

    public static function reference(int $id)
    {
        return 'TR-' . str_pad((string) $id, 3, '0', STR_PAD_LEFT);
    }

    // Crée le dossier (statut "déposé") et génère automatiquement la
    // première entrée de suivi, comme l'exige le dictionnaire de données.
    public static function creer(string $panneSignalee, ?string $accessoiresConfies, string $dateDepot, int $idAppareil, int $idAuteur)
    {
        global $pdo;

        $pdo->beginTransaction();

        $sql = "INSERT INTO REPARATION (panne_signalee, accessoires_confies, statut, date_depot, id_appareil)
                VALUES (?, ?, 'déposé', ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$panneSignalee, $accessoiresConfies, $dateDepot, $idAppareil]);

        $id = (int) $pdo->lastInsertId();

        require_once __DIR__ . '/SuiviReparation.php';
        SuiviReparation::creer($id, 'déposé', 'Appareil déposé à l’atelier.', $idAuteur);

        $pdo->commit();

        return $id;
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $sql = "SELECT r.id_reparation, r.panne_signalee, r.accessoires_confies, r.diagnostic,
                    r.statut, r.date_depot, r.date_restitution, r.id_appareil,
                    a.type, a.marque, a.modele, a.numero_serie, a.photo, a.id_proprietaire,
                    u.nom AS client_nom, u.prenom AS client_prenom
                FROM REPARATION r
                JOIN APPAREIL a ON a.id_appareil = r.id_appareil
                JOIN UTILISATEUR u ON u.id_utilisateur = a.id_proprietaire
                WHERE r.id_reparation = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        $reparation = $stmt->fetch(PDO::FETCH_ASSOC);

        return $reparation !== false ? $reparation : null;
    }

    // Dossier appartenant à ce client (pour l'espace client).
    public static function trouverParIdEtProprietaire(int $id, int $idProprietaire)
    {
        $reparation = self::trouverParId($id);

        if ($reparation === null || (int) $reparation['id_proprietaire'] !== $idProprietaire) {
            return null;
        }

        return $reparation;
    }

    public static function listerParProprietaire(int $idProprietaire, ?int $idAppareil, string $statut)
    {
        global $pdo;

        $sql = "SELECT r.id_reparation, r.statut, r.date_depot, a.id_appareil, a.type, a.marque, a.modele
                FROM REPARATION r
                JOIN APPAREIL a ON a.id_appareil = r.id_appareil
                WHERE a.id_proprietaire = ?";
        $parametres = [$idProprietaire];

        if ($idAppareil !== null) {
            $sql .= ' AND a.id_appareil = ?';
            $parametres[] = $idAppareil;
        }

        if ($statut !== '') {
            $sql .= ' AND r.statut = ?';
            $parametres[] = $statut;
        }

        $sql .= ' ORDER BY r.date_depot DESC, r.id_reparation DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Recherche pour l'administration : par référence ou nom de client,
    // filtrable par statut ou par appareil.
    public static function rechercherPourAdmin(string $recherche, string $statut, ?int $idAppareil)
    {
        global $pdo;

        $sql = "SELECT r.id_reparation, r.statut, r.date_depot, a.id_appareil, a.type, a.marque, a.modele,
                    u.nom AS client_nom, u.prenom AS client_prenom
                FROM REPARATION r
                JOIN APPAREIL a ON a.id_appareil = r.id_appareil
                JOIN UTILISATEUR u ON u.id_utilisateur = a.id_proprietaire
                WHERE 1 = 1";
        $parametres = [];

        if ($statut !== '') {
            $sql .= ' AND r.statut = ?';
            $parametres[] = $statut;
        }

        if ($idAppareil !== null) {
            $sql .= ' AND a.id_appareil = ?';
            $parametres[] = $idAppareil;
        }

        $sql .= ' ORDER BY r.date_depot DESC, r.id_reparation DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametres);

        $reparations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($recherche === '') {
            return $reparations;
        }

        // La référence (TR-00N) est calculée en PHP : on filtre ici.
        $termeNormalise = mb_strtolower($recherche);

        return array_values(array_filter($reparations, function ($reparation) use ($termeNormalise) {
            $reference = mb_strtolower(self::reference((int) $reparation['id_reparation']));
            $client = mb_strtolower($reparation['client_prenom'] . ' ' . $reparation['client_nom']);

            return str_contains($reference, $termeNormalise) || str_contains($client, $termeNormalise);
        }));
    }

    public static function enregistrerDiagnostic(int $id, string $diagnostic)
    {
        global $pdo;

        $stmt = $pdo->prepare('UPDATE REPARATION SET diagnostic = ? WHERE id_reparation = ?');
        $stmt->execute([$diagnostic, $id]);
    }

    // Statuts vers lesquels ce dossier peut passer, compte tenu de son
    // statut actuel et de l'état de son éventuel devis.
    public static function statutsAutorises(array $reparation, ?array $devis)
    {
        switch ($reparation['statut']) {
            case 'déposé':
                return ['en diagnostic'];

            case 'en diagnostic':
                return $devis !== null ? ['en attente de décision'] : [];

            case 'en attente de décision':
                if ($devis === null || $devis['statut'] === 'en attente') {
                    return [];
                }

                return $devis['statut'] === 'accepté' ? ['en réparation'] : ['prêt à récupérer'];

            case 'en réparation':
                return ['prêt à récupérer'];

            case 'prêt à récupérer':
                return ['restitué'];

            default:
                return [];
        }
    }

    // Met à jour le statut si la transition est autorisée, et ajoute
    // systématiquement une entrée de suivi (règle de gestion).
    public static function changerStatut(int $id, string $nouveauStatut, string $note, int $idAuteur, ?string $dateRestitution = null)
    {
        $reparation = self::trouverParId($id);

        if ($reparation === null) {
            return false;
        }

        require_once __DIR__ . '/Devis.php';
        $devis = Devis::trouverParReparation($id);

        if (!in_array($nouveauStatut, self::statutsAutorises($reparation, $devis), true)) {
            return false;
        }

        if ($nouveauStatut === 'restitué' && ($dateRestitution === null || $dateRestitution === '')) {
            return false;
        }

        global $pdo;

        if ($nouveauStatut === 'restitué') {
            $stmt = $pdo->prepare('UPDATE REPARATION SET statut = ?, date_restitution = ? WHERE id_reparation = ?');
            $stmt->execute([$nouveauStatut, $dateRestitution, $id]);
        } else {
            $stmt = $pdo->prepare('UPDATE REPARATION SET statut = ? WHERE id_reparation = ?');
            $stmt->execute([$nouveauStatut, $id]);
        }

        require_once __DIR__ . '/SuiviReparation.php';
        SuiviReparation::creer($id, $nouveauStatut, $note, $idAuteur);

        return true;
    }

    // Ajoute une note de suivi sans changer le statut.
    public static function ajouterNote(int $id, string $note, int $idAuteur)
    {
        $reparation = self::trouverParId($id);

        if ($reparation === null) {
            return false;
        }

        require_once __DIR__ . '/SuiviReparation.php';
        SuiviReparation::creer($id, $reparation['statut'], $note, $idAuteur);

        return true;
    }

    // Nombre de réparations en cours (hors prêtes et restituées).
    public static function compterEnCours()
    {
        global $pdo;

        $sql = "SELECT COUNT(*) FROM REPARATION
                WHERE statut NOT IN ('prêt à récupérer', 'restitué')";

        return (int) $pdo->query($sql)->fetchColumn();
    }

    public static function compterPretsARecuperer()
    {
        global $pdo;

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM REPARATION WHERE statut = 'prêt à récupérer'");
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    // Utilisé avant la suppression d'un appareil : la contrainte
    // ON DELETE RESTRICT l'empêche tant qu'un dossier y est rattaché.
    public static function compterParAppareil(int $idAppareil)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM REPARATION WHERE id_appareil = ?');
        $stmt->execute([$idAppareil]);

        return (int) $stmt->fetchColumn();
    }

    public static function compterEnCoursParProprietaire(int $idProprietaire)
    {
        global $pdo;

        $sql = "SELECT COUNT(*) FROM REPARATION r
                JOIN APPAREIL a ON a.id_appareil = r.id_appareil
                WHERE a.id_proprietaire = ? AND r.statut NOT IN ('prêt à récupérer', 'restitué')";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idProprietaire]);

        return (int) $stmt->fetchColumn();
    }

    public static function compterPretsParProprietaire(int $idProprietaire)
    {
        global $pdo;

        $sql = "SELECT COUNT(*) FROM REPARATION r
                JOIN APPAREIL a ON a.id_appareil = r.id_appareil
                WHERE a.id_proprietaire = ? AND r.statut = 'prêt à récupérer'";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idProprietaire]);

        return (int) $stmt->fetchColumn();
    }

    // Un dossier prêt à récupérer de ce client, pour le bandeau d'alerte
    // du tableau de bord.
    public static function trouverUnPretParProprietaire(int $idProprietaire)
    {
        global $pdo;

        $sql = "SELECT r.id_reparation, a.marque, a.modele
                FROM REPARATION r
                JOIN APPAREIL a ON a.id_appareil = r.id_appareil
                WHERE a.id_proprietaire = ? AND r.statut = 'prêt à récupérer'
                ORDER BY r.id_reparation DESC
                LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idProprietaire]);

        $reparation = $stmt->fetch(PDO::FETCH_ASSOC);

        return $reparation !== false ? $reparation : null;
    }

    // Derniers dossiers enregistrés, pour le tableau de bord administrateur.
    public static function listerDerniers(int $limite)
    {
        global $pdo;

        $sql = "SELECT r.id_reparation, r.statut, r.date_depot, a.marque, a.modele,
                    u.nom AS client_nom, u.prenom AS client_prenom
                FROM REPARATION r
                JOIN APPAREIL a ON a.id_appareil = r.id_appareil
                JOIN UTILISATEUR u ON u.id_utilisateur = a.id_proprietaire
                ORDER BY r.id_reparation DESC
                LIMIT ?";

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(1, $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
