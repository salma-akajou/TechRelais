-- ==================================================
-- TECHRELAIS — SCRIPT D'INSERTION DES DONNÉES DE TEST
-- Les noms/emails des clients et appareils reprennent exactement
-- les données de démonstration des maquettes (Conception/maquettes).
-- Mot de passe en clair pour tous les comptes : motdepasse123
-- ==================================================

USE techrelais;

-- --------------------------------------------------
-- UTILISATEUR : 1 administratrice + 6 clients
-- --------------------------------------------------

INSERT INTO UTILISATEUR (id_utilisateur, nom, prenom, email, telephone, mot_de_passe, role) VALUES
(1, 'Benali', 'Nadia', 'nadia.benali@techrelais.fr', '0600000001',
 '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'administrateur'),
(2, 'Morel', 'Lina', 'lina.morel@example.com', '0611223344',
 '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'client'),
(3, 'Martin', 'Adam', 'adam.martin@example.com', '0622334455',
 '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'client'),
(4, 'Ali', 'Sarah', 'sarah.ali@example.com', '0633445566',
 '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'client'),
(5, 'Said', 'Karim', 'karim.said@example.com', '0644556677',
 '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'client'),
(6, 'Robert', 'Emma', 'emma.robert@example.com', '0655667788',
 '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'client'),
(7, 'Bernard', 'Yacine', 'yacine.bernard@example.com', '0666778899',
 '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'client');

-- Remarque : dans les maquettes, les identifiants client (1 à 6) ne
-- comptaient pas l'administratrice. Ici, l'administratrice occupe
-- l'id 1 et les clients vont de 2 à 7 (décalage sans incidence,
-- l'application ne se base jamais sur un identifiant fixe).

-- --------------------------------------------------
-- APPAREIL : 8 appareils, repris du formulaire "Enregistrer une
-- réparation" des maquettes (client -> appareil -> série).
-- --------------------------------------------------

INSERT INTO APPAREIL (id_appareil, type, marque, modele, numero_serie, photo, id_proprietaire) VALUES
(1, 'Ordinateur portable', 'HP', 'Pavilion', 'HP-PAV-001', 'hp-pavilion.png', 2),
(2, 'Ordinateur portable', 'Lenovo', 'ThinkPad', NULL, NULL, 2),
(3, 'Unité centrale', 'Dell', 'OptiPlex', 'DELL-OPT-003', 'dell-optiplex.png', 2),
(4, 'Ordinateur portable', 'Acer', 'Aspire', 'AC-ASP-004', NULL, 3),
(5, 'Ordinateur portable', 'Asus', 'VivoBook', 'ASUS-VB-005', NULL, 6),
(6, 'Ordinateur portable', 'HP', 'ProBook', 'HP-PRO-006', NULL, 7),
(7, 'Ordinateur portable', 'Lenovo', 'ThinkPad', 'LEN-TH-007', 'lenovo-thinkpad.png', 4),
(8, 'Unité centrale', 'Dell', 'OptiPlex', 'DELL-OPT-008', NULL, 5);

-- --------------------------------------------------
-- REPARATION : un dossier par statut possible, pour pouvoir
-- tester chaque étape du suivi (TR-008 reprend exactement
-- l'exemple de la maquette "Détail de la réparation").
-- --------------------------------------------------

INSERT INTO REPARATION (id_reparation, panne_signalee, accessoires_confies, diagnostic, statut, date_depot, date_restitution, id_appareil) VALUES
(1, 'L’ordinateur ne s’allume plus du tout.', NULL,
 'Carte mère défaillante, aucun composant ne répond à l’alimentation.',
 'restitué', '2026-11-10 09:00:00', '2026-11-18', 2),

(2, 'L’unité centrale est très lente et se bloque régulièrement.', 'Câble d’alimentation',
 'Disque dur mécanique en fin de vie, nombreux secteurs défectueux.',
 'prêt à récupérer', '2026-11-20 10:00:00', NULL, 3),

(3, 'L’écran affiche des lignes colorées et des zones noires.', 'Chargeur secteur',
 'Dalle LCD fissurée suite à un choc, remplacement nécessaire.',
 'en réparation', '2026-12-01 09:00:00', NULL, 4),

(4, 'L’ordinateur chauffe beaucoup et le ventilateur est très bruyant.', NULL,
 'Accumulation de poussière et pâte thermique asséchée, cause de la surchauffe.',
 'en attente de décision', '2026-12-05 11:00:00', NULL, 7),

(5, 'L’unité centrale ne démarre plus, aucun voyant ne s’allume.', 'Câble d’alimentation, câble VGA',
 'Carte mère grillée suite à une surtension, panne majeure et coûteuse à réparer.',
 'prêt à récupérer', '2026-12-03 09:00:00', NULL, 8),

(6, 'Le clavier ne répond plus sur plusieurs touches.', 'Housse de protection',
 NULL,
 'déposé', '2026-12-20 10:00:00', NULL, 5),

(7, 'La batterie ne tient plus la charge, elle se décharge en moins d’une heure.', NULL,
 'Batterie en fin de vie, remplacement recommandé.',
 'en diagnostic', '2026-12-18 09:00:00', NULL, 6),

(8, 'L’ordinateur ne charge plus et ne démarre pas.', 'Chargeur secteur',
 'Le chargeur est défectueux. Les tests avec un chargeur compatible confirment le bon fonctionnement de l’ordinateur.',
 'en diagnostic', '2026-12-09 09:30:00', NULL, 1);

-- --------------------------------------------------
-- DEVIS : un devis par dossier arrivé au stade "en attente de
-- décision" ou au-delà (une réparation possède au plus un devis).
-- --------------------------------------------------

INSERT INTO DEVIS (id_devis, travaux_proposes, montant, statut, date_creation, date_reponse, id_reparation) VALUES
(1, 'Remplacement de la carte mère et réinstallation du système.', 120.00, 'accepté',
 '2026-11-11 10:05:00', '2026-11-12 09:00:00', 1),
(2, 'Remplacement du disque dur par un SSD et clonage des données.', 85.00, 'accepté',
 '2026-11-21 09:35:00', '2026-11-22 08:00:00', 2),
(3, 'Remplacement de la dalle LCD.', 95.00, 'accepté',
 '2026-12-02 10:10:00', '2026-12-03 09:00:00', 3),
(4, 'Nettoyage interne complet et remplacement de la pâte thermique.', 40.00, 'en attente',
 '2026-12-06 09:05:00', NULL, 4),
(5, 'Remplacement complet de la carte mère (panne majeure).', 180.00, 'refusé',
 '2026-12-04 10:05:00', '2026-12-05 09:00:00', 5);

-- --------------------------------------------------
-- SUIVI_REPARATION : historique complet de chaque dossier,
-- rédigé par l'administratrice (seule autrice autorisée).
-- --------------------------------------------------

INSERT INTO SUIVI_REPARATION (date_suivi, statut, note, id_reparation, id_auteur) VALUES
-- TR-001 (restitué)
('2026-11-10 09:00:00', 'déposé', 'Appareil déposé à l’atelier.', 1, 1),
('2026-11-10 15:00:00', 'en diagnostic', 'Diagnostic en cours : l’ordinateur ne répond à aucune sollicitation.', 1, 1),
('2026-11-11 10:00:00', 'en attente de décision', 'Devis envoyé au client pour le remplacement de la carte mère.', 1, 1),
('2026-11-12 09:00:00', 'en réparation', 'Devis accepté par le client, remplacement de la carte mère en cours.', 1, 1),
('2026-11-15 16:00:00', 'prêt à récupérer', 'Réparation terminée et testée, appareil prêt à être récupéré.', 1, 1),
('2026-11-18 11:00:00', 'restitué', 'Appareil restitué au client.', 1, 1),

-- TR-002 (prêt à récupérer)
('2026-11-20 10:00:00', 'déposé', 'Appareil déposé à l’atelier.', 2, 1),
('2026-11-20 16:00:00', 'en diagnostic', 'Diagnostic en cours : lenteurs et blocages signalés.', 2, 1),
('2026-11-21 09:30:00', 'en attente de décision', 'Devis envoyé au client pour le remplacement du disque dur.', 2, 1),
('2026-11-22 08:00:00', 'en réparation', 'Devis accepté, remplacement du disque dur par un SSD en cours.', 2, 1),
('2026-11-25 14:00:00', 'prêt à récupérer', 'Réparation terminée, appareil prêt à être récupéré.', 2, 1),

-- TR-003 (en réparation)
('2026-12-01 09:00:00', 'déposé', 'Appareil déposé à l’atelier.', 3, 1),
('2026-12-01 14:00:00', 'en diagnostic', 'Diagnostic en cours : écran endommagé.', 3, 1),
('2026-12-02 10:00:00', 'en attente de décision', 'Devis envoyé au client pour le remplacement de la dalle.', 3, 1),
('2026-12-03 09:00:00', 'en réparation', 'Devis accepté, remplacement de la dalle en cours.', 3, 1),

-- TR-004 (en attente de décision)
('2026-12-05 11:00:00', 'déposé', 'Appareil déposé à l’atelier.', 4, 1),
('2026-12-05 17:00:00', 'en diagnostic', 'Diagnostic en cours : surchauffe et bruit du ventilateur.', 4, 1),
('2026-12-06 09:00:00', 'en attente de décision', 'Devis envoyé au client pour le nettoyage interne et la pâte thermique.', 4, 1),

-- TR-005 (prêt à récupérer après refus du devis)
('2026-12-03 09:00:00', 'déposé', 'Appareil déposé à l’atelier.', 5, 1),
('2026-12-03 15:00:00', 'en diagnostic', 'Diagnostic en cours : l’appareil ne démarre plus.', 5, 1),
('2026-12-04 10:00:00', 'en attente de décision', 'Devis envoyé au client pour le remplacement de la carte mère.', 5, 1),
('2026-12-05 09:05:00', 'prêt à récupérer', 'Devis refusé par le client : dossier clos sans réparation, appareil prêt à être récupéré tel quel.', 5, 1),

-- TR-006 (déposé)
('2026-12-20 10:00:00', 'déposé', 'Appareil et housse de protection enregistrés à l’atelier.', 6, 1),

-- TR-007 (en diagnostic)
('2026-12-18 09:00:00', 'déposé', 'Appareil déposé à l’atelier.', 7, 1),
('2026-12-19 11:00:00', 'en diagnostic', 'Batterie en fin de vie, remplacement recommandé.', 7, 1),

-- TR-008 (en diagnostic — reprend l'exemple de la maquette)
('2026-12-09 09:30:00', 'déposé', 'Appareil et chargeur enregistrés à l’atelier.', 8, 1),
('2026-12-09 14:00:00', 'en diagnostic', 'Vérification de l’alimentation en cours.', 8, 1);
