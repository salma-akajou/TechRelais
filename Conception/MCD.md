# Modèle Conceptuel de Données (MCD) — Notation Merise

Ce document décrit les entités de l'application, leurs propriétés, ainsi que les associations entre elles et leurs cardinalités, en notation Merise, à partir du README et du diagramme de classes de TechRelais.

## Entités et identifiants

| Entité | Identifiant | Autres propriétés |
|---|---|---|
| UTILISATEUR | id_utilisateur | nom, prenom, email, telephone, mot_de_passe, role, date_creation |
| APPAREIL | id_appareil | type, marque, modele, numero_serie |
| REPARATION | id_reparation | panne_signalee, accessoires_confies, diagnostic, statut, date_depot, date_restitution |
| DEVIS | id_devis | travaux_proposes, montant, statut, date_creation, date_reponse |
| SUIVI_REPARATION | id_suivi | date_suivi, statut, note |

## Associations et cardinalités

La cardinalité notée à côté d'une entité indique, pour une occurrence de cette entité, le nombre d'occurrences de l'autre entité auxquelles elle peut être liée par l'association.

| Association | Entité 1 (cardinalité) | Entité 2 (cardinalité) | Propriétés portées | Règle de gestion |
|---|---|---|---|---|
| POSSEDE | UTILISATEUR (0,n) | APPAREIL (1,1) | - | Un utilisateur possède 0 à n appareils ; un appareil appartient à exactement 1 utilisateur (son propriétaire). Seuls les utilisateurs de rôle client participent à cette association. |
| CONCERNE | APPAREIL (0,n) | REPARATION (1,1) | - | Un appareil fait l'objet de 0 à n réparations ; une réparation concerne exactement 1 appareil. |
| COMPORTE | REPARATION (0,1) | DEVIS (1,1) | - | Une réparation comporte 0 ou 1 devis ; un devis concerne exactement 1 réparation. |
| CONSERVE | REPARATION (1,n) | SUIVI_REPARATION (1,1) | - | Une réparation conserve 1 à n entrées de suivi ; une entrée de suivi appartient à exactement 1 réparation. |
| REDIGE | UTILISATEUR (0,n) | SUIVI_REPARATION (1,1) | - | Un utilisateur rédige 0 à n entrées de suivi ; une entrée de suivi est rédigée par exactement 1 utilisateur. Seuls les utilisateurs de rôle administrateur participent à cette association. |

## Contraintes d'intégrité

- L'adresse e-mail d'un utilisateur est unique.
- L'association POSSEDE n'est possible qu'avec un UTILISATEUR de rôle client ; un appareil appartient à un seul client.
- Une réparation concerne un seul appareil ; le client associé à la réparation est le propriétaire de cet appareil (via l'appareil).
- Le statut initial d'une réparation est « déposé ».
- La création du dossier de réparation génère automatiquement une première entrée de suivi, au statut « déposé » (association CONSERVE, cardinalité minimale 1 côté REPARATION).
- Un diagnostic doit être renseigné sur la réparation avant la création de son devis.
- Le montant d'un devis doit être strictement positif.
- Une réparation possède au maximum un devis (association COMPORTE à cardinalité maximale 1 des deux côtés).
- Seul le client propriétaire de la réparation peut accepter ou refuser son devis lorsqu'il est au statut « en attente ».
- Statut « en attente » ⇒ date de réponse absente. Statut « accepté » ou « refusé » ⇒ date de réponse obligatoire.
- Un devis ayant reçu une réponse ne peut plus être modifié.
- Le passage d'une réparation au statut « en réparation » n'est autorisé que si son devis est accepté.
- Un devis refusé n'entraîne aucun travail de réparation.
- Chaque changement de statut d'une réparation crée une entrée de suivi datée reprenant le nouveau statut ; une note supplémentaire peut être ajoutée sans changer le statut, auquel cas elle conserve le statut actuel du dossier.
- L'association REDIGE n'est possible qu'avec un UTILISATEUR de rôle administrateur.
- Statut « restitué » ⇒ date de restitution obligatoire, et postérieure ou égale à la date de dépôt. Hors statut « restitué » ⇒ date de restitution absente.
- Un dossier au statut « restitué » reste consultable mais n'est plus modifié.

## Schéma des associations (représentation textuelle)

```
UTILISATEUR (0,n) ──POSSEDE──── (1,1) APPAREIL                          (propriétaire, rôle client uniquement)
APPAREIL    (0,n) ──CONCERNE─── (1,1) REPARATION
REPARATION  (0,1) ──COMPORTE─── (1,1) DEVIS
REPARATION  (1,n) ──CONSERVE─── (1,1) SUIVI_REPARATION
UTILISATEUR (0,n) ──REDIGE───── (1,1) SUIVI_REPARATION                  (auteur, rôle administrateur uniquement)
```
