# TechRelais

TechRelais est une application web dédiée à la gestion et au suivi des réparations informatiques dans un atelier.

Elle permet d’enregistrer les clients et leurs appareils, de réaliser un diagnostic, de proposer un devis et de suivre l’avancement des réparations jusqu’à la restitution de l’appareil.

Le client dispose d’un espace personnel pour consulter ses dossiers, accepter ou refuser un devis et suivre les interventions.

## Objectifs du projet

- Centraliser les informations des clients et de leurs appareils.
- Organiser les dossiers de réparation.
- Présenter clairement les diagnostics et les devis.
- Permettre aux clients d’accepter ou de refuser les devis.
- Faciliter le suivi de l’avancement des interventions.
- Conserver l’historique des réparations et des mises à jour.
- Identifier les appareils prêts à être récupérés.

## Technologies utilisées

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des pages |
| CSS3 | Personnalisation de l’interface |
| Bootstrap | Mise en page responsive et composants |
| JavaScript | Interactions simples et aide à la saisie |
| PHP | Traitements côté serveur |
| MySQL | Stockage des données |
| PDO | Accès à la base de données |

L’application est organisée selon une architecture **MVC (Modèle - Vue - Contrôleur)**.

## Profils utilisateurs

### Visiteur

Le visiteur peut :

- Consulter la présentation de l’atelier.
- Découvrir les services proposés.
- Consulter les coordonnées et les horaires.
- Accéder à la page de connexion.

Le dépôt d’un appareil s’effectue directement à l’atelier. L’application ne propose pas d’inscription publique ni de demande de réparation en ligne.

### Client connecté

Le client peut :

- Se connecter et se déconnecter.
- Consulter son tableau de bord.
- Consulter ses appareils.
- Consulter ses dossiers de réparation et leur historique.
- Lire la panne signalée et le diagnostic.
- Consulter les travaux proposés et le montant du devis.
- Accepter ou refuser un devis en attente de réponse.
- Consulter le statut de sa réparation.
- Lire les notes de suivi publiées par l’atelier.
- Voir si son appareil est prêt à être récupéré.
- Modifier ses coordonnées et son mot de passe.

Le client accède uniquement à ses propres appareils et dossiers. Il ne modifie pas les diagnostics, les montants des devis ou l’avancement des réparations.

### Administrateur

L’administrateur représente le responsable de l’atelier. Il peut :

- Se connecter et se déconnecter.
- Consulter un tableau de bord.
- Créer les comptes clients et modifier leurs coordonnées.
- Enregistrer les appareils et les associer à leur propriétaire.
- Modifier les informations d’un appareil.
- Ouvrir un dossier de réparation.
- Renseigner la panne signalée et les accessoires confiés.
- Saisir le diagnostic.
- Préparer un devis avec les travaux proposés et le montant total.
- Consulter la décision du client.
- Mettre à jour le statut de la réparation.
- Ajouter des notes de suivi datées.
- Enregistrer la restitution de l’appareil.
- Rechercher et filtrer les dossiers par client, date de dépôt et statut.

Aucun espace technicien distinct n’est prévu. Les opérations de gestion sont réalisées depuis l’espace administrateur.

## Fonctionnalités principales

### Gestion des comptes clients

Le compte client est créé par l’administrateur lors du premier dépôt d’un appareil.

Il comporte notamment :

- Un nom.
- Un prénom.
- Une adresse e-mail unique.
- Un numéro de téléphone.
- Un mot de passe haché.
- Un rôle.

Les rôles prévus sont :

- Administrateur.
- Client.

L’administrateur communique directement au client ses identifiants et un mot de passe initial. Le client peut ensuite modifier ce mot de passe depuis son profil.

Aucun envoi automatique d’identifiants n’est prévu.

### Enregistrement des appareils

Chaque appareil est associé à un client.

Les informations enregistrées sont :

- Le type d’appareil.
- La marque.
- Le modèle.
- Le numéro de série, lorsqu’il est disponible.
- Le propriétaire.

Un client peut posséder plusieurs appareils.

Un même appareil peut faire l’objet de plusieurs réparations au fil du temps. Chaque nouveau dépôt donne lieu à un dossier distinct.

Un appareil peut être supprimé par l’administrateur uniquement si aucun dossier de réparation n’y est rattaché.

### Ouverture d’un dossier de réparation

Lors du dépôt, l’administrateur sélectionne l’appareil concerné et renseigne :

- La panne signalée par le client.
- Les accessoires confiés, si nécessaire.
- La date de dépôt.

Le dossier reçoit un identifiant et le statut initial **Déposé**.

Les informations du dossier sont ensuite complétées avec le diagnostic, le devis et les mises à jour de l’intervention.

### Diagnostic

L’administrateur examine l’appareil et renseigne le problème constaté.

Le diagnostic est distinct de la panne signalée :

- **Panne signalée** : ce que le client constate.
- **Diagnostic** : le problème identifié par l’atelier.

Exemple :

- Panne signalée : « L’ordinateur ne s’allume plus. »
- Diagnostic : « Le chargeur est défectueux. »

### Devis et décision du client

Une réparation peut posséder au maximum un devis dans cette version.

Le devis contient :

- La description des travaux proposés.
- Le montant total.
- La date de création.
- Le statut du devis.
- La date de réponse du client, lorsqu’il a répondu.

| Statut du devis | Signification |
|---|---|
| En attente de réponse | Le client n’a pas encore accepté ou refusé le devis. |
| Accepté | Le client autorise les travaux proposés. |
| Refusé | Le client n’autorise pas les travaux proposés. |

Le client consulte le devis depuis le détail de sa réparation et confirme son choix.

Une fois sa réponse enregistrée, il ne peut plus la modifier depuis son espace.

Si le devis est refusé, les travaux proposés ne sont pas effectués. L’administrateur prépare l’appareil pour sa récupération, puis enregistre sa restitution.

### Avancement des réparations

Le statut de la réparation indique l’étape actuelle du dossier.

| Statut de la réparation | Signification |
|---|---|
| Déposé | L’appareil a été enregistré à l’atelier. |
| En diagnostic | L’atelier examine l’appareil. |
| En attente de décision | Le devis a été préparé et attend la réponse du client. |
| En réparation | Les travaux sont en cours après acceptation du devis. |
| Prêt à récupérer | L’appareil peut être récupéré par le client. |
| Restitué | L’appareil a été rendu au client et le dossier est clôturé. |

Le statut de la réparation et celui du devis sont deux informations distinctes.

Un appareil peut être **Prêt à récupérer** après une réparation ou après un refus du devis. La décision enregistrée et les notes de suivi permettent de comprendre la situation.

### Historique du suivi

L’administrateur peut ajouter des notes datées pour expliquer l’avancement du dossier.

Chaque entrée de suivi comprend :

- La réparation concernée.
- La date de la mise à jour.
- Le statut à cette étape.
- Une note de suivi.

Exemples :

- « Diagnostic terminé, devis disponible. »
- « Devis accepté, intervention commencée. »
- « Remplacement effectué, tests en cours. »
- « Appareil prêt à être récupéré. »

Chaque changement de statut est conservé dans l’historique. Une note peut également être ajoutée sans changer le statut.

Les notes de suivi sont visibles par le client concerné.

### Restitution de l’appareil

Lorsque le client récupère son appareil, l’administrateur :

- Passe la réparation au statut **Restitué**.
- Enregistre la date de restitution.
- Conserve le dossier dans l’historique.

L’appareil reste associé au client et pourra être sélectionné lors d’un futur dépôt.

### Tableau de bord administrateur

Le tableau de bord présente notamment :

- Le nombre de réparations non restituées.
- Le nombre de devis en attente de réponse.
- Le nombre de réparations en cours.
- Le nombre d’appareils prêts à récupérer.
- Les derniers dossiers enregistrés.

### Tableau de bord client

Le tableau de bord du client présente notamment :

- Ses réparations en cours.
- Les devis auxquels il doit répondre.
- Les appareils prêts à être récupérés.
- Un accès aux détails de ses dossiers.

## Organisation des données

L’application repose sur cinq tables principales.

| Table | Rôle |
|---|---|
| UTILISATEUR | Comptes des clients et de l’administrateur |
| APPAREIL | Appareils enregistrés et leur propriétaire |
| REPARATION | Dossiers, pannes signalées, diagnostics, statuts et dates |
| DEVIS | Travaux proposés, montant et décision du client |
| SUIVI_REPARATION | Historique daté des mises à jour d’une réparation |

Les relations principales sont les suivantes :

- Un client peut posséder plusieurs appareils.
- Un appareil appartient à un seul client.
- Un appareil peut avoir plusieurs dossiers de réparation.
- Une réparation concerne un seul appareil.
- Une réparation peut posséder au maximum un devis.
- Un devis concerne une seule réparation.
- Une réparation peut posséder plusieurs entrées de suivi.
- Une entrée de suivi appartient à une seule réparation.

Les services présentés sur l’accueil constituent du contenu fixe et ne nécessitent pas de table dédiée.

## Pages de l’application

### Partie publique

| Page | Contenu |
|---|---|
| Accueil | Présentation de l’atelier, services, fonctionnement, coordonnées et horaires |
| Connexion | Authentification des clients et de l’administrateur |

Les services et les informations pratiques peuvent être présentés dans des sections de l’accueil.

Une seule page de connexion est prévue. Après authentification, chaque utilisateur est dirigé vers l’espace correspondant à son rôle.

### Espace client

| Page | Contenu |
|---|---|
| Tableau de bord | Résumé des réparations, devis en attente et appareils disponibles |
| Mes appareils | Liste des appareils du client et accès à leurs dossiers |
| Mes réparations | Liste et historique des réparations avec filtres |
| Détail d’une réparation | Appareil, panne, diagnostic, devis, décision et historique du suivi |
| Mon profil | Modification des coordonnées et du mot de passe |

L’acceptation ou le refus du devis s’effectue directement dans le détail de la réparation.

### Espace administrateur

| Page | Contenu |
|---|---|
| Tableau de bord | Indicateurs et derniers dossiers enregistrés |
| Gestion des clients | Liste des clients (du plus récent au plus ancien), recherche et accès à leurs informations, avec suppression possible uniquement si aucun appareil n'est enregistré à leur nom |
| Ajouter / modifier un client | Coordonnées et création du compte lors de l’ajout |
| Gestion des appareils | Liste des appareils et recherche par propriétaire, avec suppression possible uniquement si aucun dossier de réparation n'y est rattaché |
| Ajouter / modifier un appareil | Type, marque, modèle, numéro de série et propriétaire |
| Gestion des réparations | Liste des dossiers et filtres |
| Ajouter une réparation | Sélection de l’appareil, panne signalée et informations de dépôt |
| Détail / gestion d’une réparation | Diagnostic, préparation du devis, décision du client, statut, suivi et restitution |

Les opérations liées au diagnostic, au devis et au suivi sont regroupées dans le détail de la réparation.

Les formulaires de modification reprennent la structure des formulaires d’ajout avec les informations préremplies.

## Règles de fonctionnement

- Les fonctionnalités de gestion nécessitent une authentification.
- Les droits d’accès dépendent du rôle de l’utilisateur connecté.
- L’adresse e-mail d’un compte doit être unique.
- L’administrateur crée les comptes clients ; aucune inscription publique n’est proposée.
- Le client consulte uniquement ses propres appareils, devis et réparations.
- Un appareil appartient à un seul client.
- Chaque nouveau dépôt d’un appareil correspond à un nouveau dossier de réparation.
- Une réparation commence au statut « Déposé ».
- Une réparation possède au maximum un devis.
- Le montant du devis doit être strictement positif.
- Un devis ne peut être soumis au client qu’après renseignement du diagnostic et des travaux proposés.
- Le client peut répondre uniquement à un devis en attente associé à sa propre réparation.
- L’acceptation ou le refus nécessite une confirmation du client.
- La réponse au devis est enregistrée avec sa date.
- Un devis ayant reçu une réponse ne peut plus être modifié dans cette version.
- Les travaux commencent uniquement après acceptation du devis.
- Le refus du devis n’entraîne pas la suppression du dossier.
- Chaque changement de statut est enregistré dans l’historique du suivi.
- Le statut « Restitué » nécessite une date de restitution.
- La date de restitution ne peut pas précéder la date de dépôt.
- Un dossier restitué reste consultable et n’est plus modifié dans le fonctionnement courant.
- Le paiement s’effectue à l’atelier et n’est pas géré dans l’application.

## Interface et sécurité

- Interface responsive adaptée aux ordinateurs, tablettes et téléphones.
- Navigation et formulaires cohérents entre les pages.
- Validation des données côté client et côté serveur.
- Stockage des mots de passe par hachage.
- Authentification avec sessions PHP.
- Requêtes préparées avec PDO.
- Contrôle des rôles et des droits d’accès.
- Vérification du propriétaire avant tout accès à un dossier client.
- Protection des formulaires contre les requêtes non autorisées (CSRF).
- Échappement des contenus affichés pour prévenir les injections de scripts (XSS).
- Vérification des statuts et des transitions autorisées côté serveur.
- Messages de confirmation pour les décisions concernant les devis.

## Exemple de parcours utilisateur

1. Lina apporte un ordinateur portable qui ne s’allume plus.
2. L’administrateur crée son compte client et lui communique ses identifiants.
3. Il enregistre l’ordinateur et ouvre un dossier de réparation.
4. Après examen, il renseigne le diagnostic : « Chargeur défectueux ».
5. Il prépare un devis de 45 € pour le remplacement du chargeur.
6. Lina se connecte, consulte le devis et l’accepte.
7. L’administrateur passe le dossier au statut « En réparation ».
8. Il ajoute une note de suivi après le remplacement et les tests.
9. Il indique que l’appareil est « Prêt à récupérer ».
10. Lina consulte cette information et se présente à l’atelier.
11. L’administrateur restitue l’appareil et clôture le dossier au statut « Restitué ».

## Périmètre de cette version

Cette version couvre la gestion des clients, des appareils, des réparations, des devis et du suivi.

Les fonctionnalités suivantes ne sont pas incluses :

- Inscription publique et demande de réparation en ligne.
- Espace technicien distinct.
- Paiement en ligne.
- Facturation comptable.
- Gestion du stock et des achats de pièces.
- Messagerie entre le client et l’atelier.
- Notifications automatiques par e-mail ou SMS.
- Génération de devis en PDF.
- Gestion de plusieurs versions d’un devis pour une même réparation.

## Méthodologie de travail

Le projet a été développé en suivant les phases ci-dessous, dans l’ordre.

Chaque phase produit un ou plusieurs livrables, rangés dans le dossier correspondant.

| Phase | Livrable | Dossier | Statut |
|---|---|---|---|
| 1. Analyse des besoins | Tableau des besoins priorisés selon la méthode MoSCoW | `Analyse/` | Fait |
| 2. Conception des données | Dictionnaire de données, MCD et MLD en notation Merise | `Conception/` | Fait |
| 3. Maquettage | Maquettes statiques HTML/CSS/Bootstrap des pages principales | `Conception/maquettes/` | Fait |
| 4. Création de la base de données | Scripts SQL de création des tables et d’insertion des données de test | `app/base_de_donnees/` | Fait |
| 5. Développement | Code PHP MVC, accès aux données avec PDO et interfaces | `app/` | Fait |
| 6. Tests | Scénarios de test manuels et vérification des règles de gestion | `Tests/` | Fait |
| 7. Déploiement | Procédure de mise en ligne et plan de retour arrière | `Deploiement/` | Fait |
| 8. Documentation et soutenance | Support de présentation finale | `Documentation/` | À venir |

Chaque phase s’appuie sur la précédente :

- Le tableau MoSCoW définit les besoins et leurs priorités.
- Le dictionnaire de données précise les informations et leurs contraintes.
- Le MCD décrit les entités et leurs associations.
- Le MLD sert de base aux scripts SQL.
- Les maquettes préparent les interfaces de l’application.
- Les tests vérifient les fonctionnalités, les droits d’accès et les règles de gestion.

## Structure du projet

```text
TechRelais/
├── Analyse/
│   └── tableau_besoins_moscow.md
│
├── Maquettes/
│   ├── public/
│   ├── client/
│   └── admin/
│
├── Conception/
│   ├── dictionnaire_donnees.md
│   ├── MCD.md
│   ├── MLD.md
│   └── maquettes/
│       ├── public/
│       ├── client/
│       ├── admin/
│       └── assets/
│
├── app/
│   ├── base_de_donnees/
│   │   ├── script_creation.sql
│   │   └── script_insertion.sql
│   ├── config/
│   │   └── connexion.php
│   ├── controleurs/
│   ├── modeles/
│   ├── layouts/
│   ├── assets/
│   └── vues/
│       ├── public/
│       ├── client/
│       └── admin/
│
├── Tests/
│   └── scenarios_de_test.md
│
├── Deploiement/
│   ├── procedure_deploiement.md
│   └── plan_rollback.md
│
├── Documentation/
│   └── presentation_soutenance.pptx
│
└── README.md
```

### Rôle des dossiers

| Dossier ou fichier | Contenu |
|---|---|
| `Analyse/` | Besoins fonctionnels et priorités MoSCoW |
| `Maquettes/` | Visuels des maquettes classés par espace |
| `Conception/` | Dictionnaire de données, MCD et MLD |
| `Conception/maquettes/` | Code des maquettes statiques |
| `app/base_de_donnees/` | Scripts SQL de création et données de test |
| `app/config/` | Configuration et connexion PDO |
| `app/controleurs/` | Traitement des demandes et des actions |
| `app/modeles/` | Accès aux données et traitements associés |
| `app/layouts/` | Éléments communs aux vues |
| `app/assets/` | CSS, JavaScript et images de l’application |
| `app/vues/` | Pages des espaces public, client et administrateur |
| `Tests/` | Scénarios et résultats des tests manuels |
| `Deploiement/` | Mise en ligne et procédure de retour arrière |
| `Documentation/` | Support de présentation du projet |

## État du projet

Les fonctionnalités présentées dans ce document sont implémentées et fonctionnelles (phases 1 à 7, voir le tableau des phases ci-dessus). Reste à produire le support de présentation de la phase 8.