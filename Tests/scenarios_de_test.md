# Scénarios de test manuels

Ce document liste les scénarios de test de l'application TechRelais, organisés par acteur et par fonctionnalité, ainsi que les règles de gestion définies en phase 1 (`Analyse/tableau_besoins_moscow.md`).

Chaque ligne se teste à la main dans le navigateur : on suit les étapes, on compare avec le résultat attendu, et on note OK ou KO dans la colonne Statut.

- **OK** : testé, fonctionne comme attendu.
- **KO** : testé et problème constaté.

---

## 1. Visiteur (non connecté)

| ID | Scénario | Étapes | Résultat attendu | Statut |
|---|---|---|---|---|
| V1 | Consulter la page d'accueil | Aller sur `accueil.php` | La présentation de l'atelier s'affiche | OK |
| V2 | Accès refusé aux pages réservées | Essayer d'ouvrir une URL `client/...` ou `admin/...` sans être connecté | Redirection vers `connexion.php` | OK |
| V3 | Se connecter (client) | Email + mot de passe corrects d'un compte client | Connexion réussie, redirigé vers le tableau de bord client | OK |
| V4 | Se connecter (administrateur) | Email + mot de passe corrects du compte administrateur | Connexion réussie, redirigé vers le tableau de bord admin | OK |
| V5 | Se connecter avec un mauvais mot de passe | Email correct, mot de passe faux | Message « Adresse e-mail ou mot de passe incorrect », pas de connexion | OK |
| V6 | Se connecter avec un e-mail inconnu | E-mail qui n'existe dans aucun compte | Même message d'erreur générique (pas d'indice sur l'existence du compte) | OK |

## 2. Client connecté

| ID | Scénario | Étapes | Résultat attendu | Statut |
|---|---|---|---|---|
| C1 | Tableau de bord | Se connecter en client | Affiche le nombre de réparations en cours et prêtes à récupérer | OK |
| C2 | Consulter mes appareils | Aller sur « Mes appareils » | Liste uniquement les appareils déposés par ce client | OK |
| C3 | Consulter mes réparations | Aller sur « Mes réparations » | Liste uniquement les dossiers de ce client, avec le statut de chacun | OK |
| C4 | Filtrer mes réparations par statut | Choisir un statut dans le filtre | Seuls les dossiers de ce statut s'affichent | OK |
| C5 | Consulter le détail d'un dossier | Ouvrir une réparation depuis « Mes réparations » | Diagnostic, devis (si établi) et historique de suivi s'affichent | OK |
| C6 | Consulter le dossier d'un autre client | Modifier l'URL pour viser l'id d'une réparation qui n'est pas la sienne | Accès refusé | OK |
| C7 | Accepter un devis en attente | Ouvrir un dossier avec un devis « en attente », cliquer sur « Accepter le devis » | Devis passe à « accepté », statut de la réparation passe à « en réparation », retour direct sur la section du devis avec le message de confirmation | OK |
| C8 | Refuser un devis en attente | Même dossier, cliquer sur « Refuser le devis » | Devis passe à « refusé », statut de la réparation passe à « prêt à récupérer », message de confirmation affiché dans la section du devis | OK |
| C9 | Répondre deux fois au même devis | Recharger la page après avoir déjà répondu, essayer de répondre à nouveau (ex. via le bouton retour du navigateur) | Le devis n'est plus modifiable, message « Ce devis ne peut plus être modifié » | OK |
| C10 | Modifier mes coordonnées | « Mon profil » → onglet coordonnées, changer le téléphone, enregistrer | Modification enregistrée, message de confirmation | OK |
| C11 | Modifier mes coordonnées avec un e-mail déjà utilisé | Saisir l'e-mail d'un autre compte existant | Message d'erreur, aucune modification enregistrée | OK |
| C12 | Changer mon mot de passe | « Mon profil » → onglet mot de passe, mot de passe actuel correct + nouveau mot de passe (8 caractères ou plus) confirmé | Mot de passe modifié, message de confirmation | OK |
| C13 | Changer mon mot de passe avec le mauvais mot de passe actuel | Mot de passe actuel incorrect | Message d'erreur, mot de passe non modifié | OK |
| C14 | Changer mon mot de passe avec une confirmation différente | Nouveau mot de passe et confirmation différents | Message d'erreur, mot de passe non modifié | OK |
| C15 | Accès admin refusé à un client | Un client essaie d'ouvrir une page `admin/...` | Redirection vers son propre tableau de bord | OK |

## 3. Administrateur

| ID | Scénario | Étapes | Résultat attendu | Statut |
|---|---|---|---|---|
| A1 | Tableau de bord | Se connecter en administrateur | Affiche le nombre de réparations en cours, prêtes à récupérer, devis en attente, clients, et les derniers dossiers | OK |
| A2 | Créer un compte client | « Clients » → « Ajouter un client », remplir le formulaire | Compte créé, visible dans la liste | OK |
| A3 | Créer un compte avec un e-mail déjà utilisé | Saisir l'e-mail d'un client déjà enregistré | Message d'erreur, aucun compte créé | OK |
| A4 | Créer un compte avec un mot de passe trop court | Mot de passe de moins de 8 caractères | Message d'erreur, aucun compte créé | OK |
| A5 | Rechercher un client | Taper un nom, prénom ou e-mail dans la recherche | Seuls les clients correspondants s'affichent | OK |
| A6 | Modifier les coordonnées d'un client | « Modifier » depuis la fiche client | Modification enregistrée | OK |
| A7 | Consulter la fiche d'un client | Ouvrir un client depuis la liste | Coordonnées, appareils et historique de ses réparations s'affichent | OK |
| A8 | Enregistrer un appareil | « Appareils » → « Ajouter un appareil », choisir le client, remplir type/marque/modèle | Appareil créé, rattaché au bon client | OK |
| A9 | Enregistrer un appareil avec une photo | Même formulaire, joindre une image JPG ou PNG | Photo enregistrée et affichée sur la fiche de l'appareil | OK |
| A10 | Enregistrer un appareil avec un fichier qui n'est pas une image | Joindre un fichier texte renommé en .jpg | Message d'erreur « La photo doit être une image JPG ou PNG », appareil non créé | OK |
| A11 | Rechercher un appareil | Taper une marque ou un modèle dans la recherche | Seuls les appareils correspondants s'affichent | OK |
| A12 | Ouvrir un dossier de réparation | « Réparations » → « Enregistrer une réparation », choisir le client puis l'appareil (liste liée au client choisi), décrire la panne | Dossier créé avec le statut « déposé » | OK |
| A13 | La liste des appareils suit le client choisi | Changer le client sélectionné dans le formulaire | La liste des appareils proposés se met à jour sur celui du nouveau client (sans rechargement de page) | OK |
| A14 | Filtrer les réparations par statut | Depuis « Réparations », choisir un statut | Seuls les dossiers de ce statut s'affichent | OK |
| A15 | Renseigner le diagnostic | Ouvrir un dossier « déposé », passer en diagnostic, écrire le diagnostic, enregistrer | Diagnostic enregistré, message affiché directement dans la section diagnostic | OK |
| A16 | Créer un devis | Depuis un dossier diagnostiqué, remplir travaux proposés et montant | Devis créé, statut du dossier passe à « en attente de décision », message affiché dans la section devis | OK |
| A17 | Créer un devis sans diagnostic | Essayer de créer un devis sur un dossier sans diagnostic renseigné | Formulaire de devis non disponible (message invitant à renseigner le diagnostic d'abord) | OK |
| A18 | Créer un deuxième devis sur le même dossier | Essayer de soumettre un nouveau devis alors qu'un devis existe déjà | Message d'erreur « Un devis existe déjà pour ce dossier » | OK |
| A19 | Changer le statut vers une valeur interdite | Essayer de forcer un statut non autorisé par l'état actuel (ex. passer directement de « déposé » à « restitué ») | Option désactivée dans la liste déroulante ; si forcée, message d'erreur et statut non modifié | OK |
| A20 | Passer un dossier à « prêt à récupérer » après acceptation du devis | Client a accepté le devis → dossier en « en réparation », changer le statut vers « prêt à récupérer » avec une note | Statut mis à jour, message affiché dans la section suivi | OK |
| A21 | Restituer un appareil sans date de restitution | Choisir le statut « restitué » sans remplir la date | Message d'erreur « La date de restitution est obligatoire… », statut non modifié | OK |
| A22 | Restituer un appareil avec une date antérieure au dépôt | Choisir « restitué » avec une date de restitution avant la date de dépôt | Message d'erreur, statut non modifié | OK |
| A23 | Restituer un appareil correctement | Choisir « restitué » avec une date valide et une note | Statut mis à jour à « restitué », historique complété | OK |
| A24 | Ajouter une note sans changer le statut | Laisser le statut actuel sélectionné, remplir uniquement la note | Note ajoutée à l'historique sans changement de statut | OK |
| A25 | Consulter l'historique d'un dossier | Ouvrir un dossier avec plusieurs mises à jour | Toutes les notes s'affichent du plus récent au plus ancien, avec leur auteur | OK |
| A26 | Accès client refusé à un administrateur | Un administrateur essaie d'ouvrir une page `client/...` | Redirection vers son propre tableau de bord | OK |
| A27 | Liste des clients triée du plus récent au plus ancien | Ajouter un nouveau client | Le nouveau client apparaît en haut de la liste « Clients » | OK |
| A28 | Supprimer un client sans appareil | Depuis la liste des clients, cliquer sur « Supprimer » pour un client sans appareil enregistré | Client supprimé, message de confirmation | OK |
| A29 | Supprimer un client avec des appareils enregistrés | Essayer de supprimer un client qui a des appareils enregistrés | Bouton de suppression désactivé ; si l'action est forcée, message d'erreur et client non supprimé | OK |
| A30 | Supprimer un appareil sans dossier de réparation | Depuis la liste des appareils, cliquer sur « Supprimer » pour un appareil sans réparation | Appareil supprimé, message de confirmation | OK |
| A31 | Supprimer un appareil avec un dossier de réparation | Essayer de supprimer un appareil qui a un dossier de réparation | Bouton de suppression désactivé ; si l'action est forcée, message d'erreur et appareil non supprimé | OK |

## 4. Règles de gestion transversales

| ID | Règle | Vérification | Statut |
|---|---|---|---|
| R1 | Un client ne voit que ses propres appareils et réparations | Voir C2, C3, C6 | OK |
| R2 | Les transitions de statut d'une réparation suivent l'ordre métier défini (`Reparation::statutsAutorises`) | Voir A19 | OK |
| R3 | Une réparation ne peut avoir qu'un seul devis | Voir A18 | OK |
| R4 | Le client ne peut répondre à un devis que tant qu'il est « en attente » | Voir C9 | OK |
| R5 | Le passage au statut « restitué » exige toujours une date de restitution valide | Voir A21, A22 | OK |
| R6 | Les comptes sont créés uniquement par l'administrateur (dépôt physique de l'appareil en atelier, pas d'inscription publique) | Aucune page d'inscription accessible côté public | OK |
| R7 | Les pages d'administration sont réservées à l'administrateur, les pages client au client | Voir C15, A26 | OK |
| R8 | Un client ne peut être supprimé que s'il n'a aucun appareil enregistré à son nom | Voir A28, A29 | OK |
| R9 | Un appareil ne peut être supprimé que s'il n'a aucun dossier de réparation rattaché | Voir A30, A31 | OK |
