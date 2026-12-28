-- ==================================================
-- TECHRELAIS — SCRIPT DE CRÉATION DE LA BASE
-- Ce script crée la base de données et ses 5 tables,
-- à partir du MLD (Conception/MLD.md).
-- ==================================================

CREATE DATABASE IF NOT EXISTS techrelais
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE techrelais;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS SUIVI_REPARATION;
DROP TABLE IF EXISTS DEVIS;
DROP TABLE IF EXISTS REPARATION;
DROP TABLE IF EXISTS APPAREIL;
DROP TABLE IF EXISTS UTILISATEUR;

SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------
-- UTILISATEUR
-- Les clients ET l'administrateur sont stockés dans la même table ;
-- la colonne "role" permet de les distinguer.
-- --------------------------------------------------

CREATE TABLE UTILISATEUR (
  id_utilisateur INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50) NOT NULL,
  prenom VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  telephone VARCHAR(20) NOT NULL,
  mot_de_passe VARCHAR(255) NOT NULL,
  role ENUM('administrateur', 'client') NOT NULL,
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------
-- APPAREIL
-- Chaque appareil appartient à un seul client. Un même appareil peut
-- faire l'objet de plusieurs dossiers de réparation au fil du temps.
-- --------------------------------------------------

CREATE TABLE APPAREIL (
  id_appareil INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  type VARCHAR(50) NOT NULL,
  marque VARCHAR(50) NOT NULL,
  modele VARCHAR(100) NOT NULL,
  numero_serie VARCHAR(100) NULL,
  -- Photo facultative de l'appareil (non présente dans le dictionnaire
  -- de données initial, ajoutée pour correspondre à la maquette
  -- "Ajouter un appareil" qui propose un envoi de photo). À défaut,
  -- une photo générique est utilisée selon le type/la marque.
  photo VARCHAR(255) NULL,
  id_proprietaire INT UNSIGNED NOT NULL,

  CONSTRAINT fk_appareil_proprietaire
    FOREIGN KEY (id_proprietaire) REFERENCES UTILISATEUR(id_utilisateur)
    ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------
-- REPARATION
-- Un dossier de réparation concerne un seul appareil. Le statut initial
-- est toujours "déposé" ; "restitué" nécessite une date de restitution
-- postérieure ou égale à la date de dépôt (vérifié côté application).
-- --------------------------------------------------

CREATE TABLE REPARATION (
  id_reparation INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  panne_signalee TEXT NOT NULL,
  accessoires_confies VARCHAR(255) NULL,
  diagnostic TEXT NULL,
  statut ENUM(
    'déposé', 'en diagnostic', 'en attente de décision',
    'en réparation', 'prêt à récupérer', 'restitué'
  ) NOT NULL DEFAULT 'déposé',
  -- Date ET heure du dépôt (la maquette affiche "09/12/2026 à 09:30").
  date_depot DATETIME NOT NULL,
  date_restitution DATE NULL,
  id_appareil INT UNSIGNED NOT NULL,

  CONSTRAINT fk_reparation_appareil
    FOREIGN KEY (id_appareil) REFERENCES APPAREIL(id_appareil)
    ON DELETE RESTRICT,

  CONSTRAINT chk_reparation_restitution
    CHECK (date_restitution IS NULL OR date_restitution >= date_depot)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------
-- DEVIS
-- Une réparation possède au maximum un devis (id_reparation unique).
-- Un devis ayant reçu une réponse (accepté/refusé) n'est plus modifiable
-- (vérifié côté application).
-- --------------------------------------------------

CREATE TABLE DEVIS (
  id_devis INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  travaux_proposes TEXT NOT NULL,
  montant DECIMAL(8, 2) NOT NULL,
  statut ENUM('en attente', 'accepté', 'refusé') NOT NULL DEFAULT 'en attente',
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_reponse DATETIME NULL,
  id_reparation INT UNSIGNED NOT NULL UNIQUE,

  CONSTRAINT fk_devis_reparation
    FOREIGN KEY (id_reparation) REFERENCES REPARATION(id_reparation)
    ON DELETE CASCADE,

  CONSTRAINT chk_devis_montant CHECK (montant > 0)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------
-- SUIVI_REPARATION
-- Historique daté des mises à jour d'un dossier. La création d'un
-- dossier génère automatiquement une première entrée au statut "déposé".
-- --------------------------------------------------

CREATE TABLE SUIVI_REPARATION (
  id_suivi INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  date_suivi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  statut ENUM(
    'déposé', 'en diagnostic', 'en attente de décision',
    'en réparation', 'prêt à récupérer', 'restitué'
  ) NOT NULL,
  note TEXT NULL,
  id_reparation INT UNSIGNED NOT NULL,
  id_auteur INT UNSIGNED NOT NULL,

  CONSTRAINT fk_suivi_reparation
    FOREIGN KEY (id_reparation) REFERENCES REPARATION(id_reparation)
    ON DELETE CASCADE,

  CONSTRAINT fk_suivi_auteur
    FOREIGN KEY (id_auteur) REFERENCES UTILISATEUR(id_utilisateur)
    ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
