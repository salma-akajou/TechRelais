# Dictionnaire des données

Ce dictionnaire décrit, pour chaque entité de l'application (Utilisateur, Appareil, Réparation, Devis, Suivi de réparation), la liste des champs avec leur type, leur taille, leurs contraintes et leur description.

## UTILISATEUR

| Champ | Type | Taille | Contraintes | Description |
|---|---|---|---|---|
| id_utilisateur | Entier | - | Clé primaire, auto-incrément | Identifiant unique de l'utilisateur |
| nom | Texte | 50 | Non nul | Nom de l'utilisateur |
| prenom | Texte | 50 | Non nul | Prénom de l'utilisateur |
| email | Texte | 100 | Non nul, unique | Adresse e-mail, utilisée pour la connexion |
| telephone | Texte | 20 | Non nul | Numéro de téléphone |
| mot_de_passe | Texte | 255 | Non nul | Mot de passe haché |
| role | Enuméré | - | Non nul (administrateur / client) | Rôle de l'utilisateur dans l'application |
| date_creation | Date/heure | - | Non nul | Date de création du compte |

## APPAREIL

| Champ | Type | Taille | Contraintes | Description |
|---|---|---|---|---|
| id_appareil | Entier | - | Clé primaire, auto-incrément | Identifiant unique de l'appareil |
| type | Texte | 50 | Non nul | Type d'appareil (ex. « Ordinateur portable », « Smartphone ») |
| marque | Texte | 50 | Non nul | Marque de l'appareil |
| modele | Texte | 100 | Non nul | Modèle de l'appareil |
| numero_serie | Texte | 100 | Nul | Numéro de série, lorsqu'il est disponible |
| photo | Texte | 255 | Nul | Nom du fichier image envoyé pour l'appareil ; à défaut, une photo générique est utilisée selon le type/la marque |
| id_proprietaire | Entier | - | Clé étrangère → UTILISATEUR, non nul | Client propriétaire de l'appareil |

Règle de gestion : id_proprietaire doit référencer un utilisateur de rôle client.

## REPARATION

| Champ | Type | Taille | Contraintes | Description |
|---|---|---|---|---|
| id_reparation | Entier | - | Clé primaire, auto-incrément | Identifiant unique du dossier de réparation |
| panne_signalee | Texte long | - | Non nul | Panne décrite par le client lors du dépôt |
| accessoires_confies | Texte | 255 | Nul | Accessoires confiés avec l'appareil |
| diagnostic | Texte long | - | Nul | Problème identifié par l'atelier |
| statut | Enuméré | - | Non nul (déposé / en diagnostic / en attente de décision / en réparation / prêt à récupérer / restitué) | Statut d'avancement du dossier |
| date_depot | Date/heure | - | Non nul | Date et heure de dépôt de l'appareil |
| date_restitution | Date | - | Nul ; obligatoire si statut = restitué, et ≥ date_depot ; absente sinon | Date de restitution de l'appareil |
| id_appareil | Entier | - | Clé étrangère → APPAREIL, non nul | Appareil concerné par le dossier |

Règles de gestion :
- Le statut initial d'un dossier est « déposé ».
- La création du dossier génère automatiquement une première entrée de suivi, au statut « déposé ».
- Un dossier au statut « restitué » reste consultable mais n'est plus modifié.

## DEVIS

| Champ | Type | Taille | Contraintes | Description |
|---|---|---|---|---|
| id_devis | Entier | - | Clé primaire, auto-incrément | Identifiant unique du devis |
| travaux_proposes | Texte long | - | Non nul | Description des travaux proposés |
| montant | Décimal | - | Non nul, > 0 | Montant total du devis, en euros |
| statut | Enuméré | - | Non nul (en attente / accepté / refusé) | Statut de la décision du client |
| date_creation | Date/heure | - | Non nul | Date de création du devis |
| date_reponse | Date/heure | - | Nul ; obligatoire si statut ≠ en attente, nul sinon | Date de la réponse du client |
| id_reparation | Entier | - | Clé étrangère → REPARATION, non nul, unique | Réparation concernée par le devis |

Règles de gestion :
- Une réparation possède au maximum un devis (id_reparation unique dans DEVIS).
- Un devis ne peut être créé qu'après renseignement du diagnostic de la réparation.
- Seul le client propriétaire de la réparation peut accepter ou refuser un devis au statut « en attente ».
- Un devis ayant reçu une réponse (accepté ou refusé) ne peut plus être modifié.
- Le passage du dossier au statut « en réparation » n'est autorisé que si le devis est accepté.
- Un devis refusé n'entraîne aucun travail de réparation.

## SUIVI_REPARATION

| Champ | Type | Taille | Contraintes | Description |
|---|---|---|---|---|
| id_suivi | Entier | - | Clé primaire, auto-incrément | Identifiant unique de l'entrée de suivi |
| date_suivi | Date/heure | - | Non nul | Date de l'entrée de suivi |
| statut | Enuméré | - | Non nul (mêmes valeurs que REPARATION.statut) | Statut du dossier à cette étape |
| note | Texte long | - | Nul | Note explicative rédigée par l'administrateur |
| id_reparation | Entier | - | Clé étrangère → REPARATION, non nul | Réparation concernée par l'entrée de suivi |
| id_auteur | Entier | - | Clé étrangère → UTILISATEUR, non nul | Administrateur ayant rédigé l'entrée |

Règles de gestion :
- id_auteur doit référencer un utilisateur de rôle administrateur.
- Chaque changement de statut de la réparation génère une entrée de suivi reprenant le nouveau statut.
- Une note peut être ajoutée sans changer le statut : l'entrée reprend alors le statut actuel du dossier.
- Les entrées de suivi d'une réparation sont ordonnées par date_suivi.
