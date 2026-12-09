# Tableau des besoins — Méthode MoSCoW

Ce tableau recense, pour chaque acteur (Visiteur, Client, Administrateur), les besoins fonctionnels de l'application, priorisés selon la méthode **MoSCoW** :

- **Must have** : indispensable, le projet ne fonctionne pas sans.
- **Should have** : important, mais le projet peut fonctionner sans dans un premier temps.
- **Could have** : confort, amélioration de l'expérience utilisateur.
- **Won't have** : hors périmètre pour cette version du projet.

## Visiteur

| Besoin / Fonctionnalité | Priorité |
|---|---|
| Consulter la présentation de l'atelier | Must have |
| Découvrir les services proposés | Must have |
| Consulter les coordonnées et les horaires | Must have |
| Accéder à la page de connexion | Must have |

## Client

| Besoin / Fonctionnalité | Priorité |
|---|---|
| Se connecter | Must have |
| Consulter un tableau de bord personnel | Should have |
| Consulter ses appareils | Must have |
| Consulter ses dossiers de réparation et leur historique | Must have |
| Lire la panne signalée et le diagnostic | Must have |
| Consulter les travaux proposés et le montant du devis | Must have |
| Accepter ou refuser un devis en attente de réponse | Must have |
| Consulter le statut de sa réparation | Must have |
| Lire les notes de suivi publiées par l'atelier | Must have |
| Voir si son appareil est prêt à être récupéré | Should have |
| Modifier ses coordonnées et son mot de passe | Could have |
| Se déconnecter | Must have |

## Administrateur

| Besoin / Fonctionnalité | Priorité |
|---|---|
| Se connecter | Must have |
| Consulter un tableau de bord (réparations non restituées, devis en attente, appareils prêts à récupérer) | Should have |
| Créer les comptes clients | Must have |
| Modifier les coordonnées d'un client | Should have |
| Enregistrer un appareil et l'associer à son propriétaire | Must have |
| Modifier les informations d'un appareil | Should have |
| Ouvrir un dossier de réparation | Must have |
| Renseigner la panne signalée et les accessoires confiés | Must have |
| Saisir le diagnostic | Must have |
| Préparer un devis avec les travaux proposés et le montant | Must have |
| Consulter la décision du client sur un devis | Must have |
| Mettre à jour le statut de la réparation | Must have |
| Ajouter des notes de suivi datées | Must have |
| Enregistrer la restitution de l'appareil | Must have |
| Rechercher et filtrer les dossiers par client, date de dépôt et statut | Should have |
| Se déconnecter | Must have |

## Hors périmètre (Won't have)

| Besoin écarté | Raison |
|---|---|
| Inscription publique et demande de réparation en ligne | Le dépôt d'un appareil s'effectue uniquement à l'atelier |
| Espace technicien distinct | Les opérations de gestion sont toutes réalisées depuis l'espace administrateur |
| Paiement en ligne | Le règlement s'effectue à l'atelier, hors de l'application |
| Facturation comptable | Hors périmètre de cette version |
| Gestion du stock et des achats de pièces | Hors périmètre de cette version |
| Messagerie entre le client et l'atelier | Hors périmètre de cette version |
| Notifications automatiques par e-mail ou SMS | Hors périmètre de cette version |
| Génération de devis en PDF | Hors périmètre de cette version |
| Plusieurs devis pour une même réparation | Une réparation ne possède qu'un seul devis dans cette version |

## Règles de gestion associées

- Les fonctionnalités de gestion nécessitent une authentification ; les droits d'accès dépendent du rôle de l'utilisateur connecté.
- L'adresse e-mail d'un compte doit être unique.
- Les comptes clients sont créés uniquement par l'administrateur ; aucune inscription publique n'est proposée.
- Le client consulte uniquement ses propres appareils, devis et réparations.
- Un appareil appartient à un seul client ; chaque nouveau dépôt d'un appareil correspond à un nouveau dossier de réparation.
- Une réparation commence au statut « Déposé ».
- Une réparation possède au maximum un devis ; le montant du devis doit être strictement positif.
- Un devis ne peut être soumis au client qu'après renseignement du diagnostic et des travaux proposés.
- Le client peut répondre uniquement à un devis en attente associé à sa propre réparation ; l'acceptation ou le refus nécessite une confirmation.
- La réponse au devis est enregistrée avec sa date ; un devis ayant reçu une réponse ne peut plus être modifié.
- Les travaux commencent uniquement après acceptation du devis ; le refus du devis n'entraîne pas la suppression du dossier, et aucun travail de réparation n'est alors effectué.
- Chaque changement de statut de la réparation est enregistré dans l'historique du suivi, avec une date.
- Le statut « Restitué » nécessite une date de restitution ; cette date ne peut pas précéder la date de dépôt.
- Un dossier restitué reste consultable et n'est plus modifié dans le fonctionnement courant.
- Le paiement s'effectue à l'atelier et n'est pas géré dans l'application.
