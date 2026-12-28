# Modèle Logique de Données (MLD)

Convention : clé primaire en **gras**, clé étrangère précédée de `#`.

**UTILISATEUR** (**id_utilisateur**, nom, prenom, email, telephone, mot_de_passe, role, date_creation)

**APPAREIL** (**id_appareil**, type, marque, modele, numero_serie, photo, #id_proprietaire)
- `#id_proprietaire` : non nul, référence vers UTILISATEUR (rôle client)

**REPARATION** (**id_reparation**, panne_signalee, accessoires_confies, diagnostic, statut, date_depot, date_restitution, #id_appareil)
- `#id_appareil` : non nul

**DEVIS** (**id_devis**, travaux_proposes, montant, statut, date_creation, date_reponse, #id_reparation)
- `#id_reparation` : non nul, unique, référence vers REPARATION

**SUIVI_REPARATION** (**id_suivi**, date_suivi, statut, note, #id_reparation, #id_auteur)
- `#id_reparation` : non nul
- `#id_auteur` : non nul, référence vers UTILISATEUR (rôle administrateur)

## Règles de passage appliquées

- L'association **POSSEDE** est de type (0,n)–(1,1) : la clé primaire de l'entité côté (0,n) migre en clé étrangère, non nulle, dans l'entité côté (1,1). → `id_utilisateur` migre dans `APPAREIL`, renommé `id_proprietaire`.
- L'association **CONCERNE** suit le même principe : `id_appareil` migre dans `REPARATION`, non nul.
- L'association **COMPORTE** est de type (0,1)–(1,1) : les deux côtés ont une cardinalité maximale de 1. Le devis ne pouvant exister sans sa réparation, c'est `DEVIS` qui reçoit la clé étrangère : `id_reparation` migre dans `DEVIS`, non nul et **unique** (une réparation ne peut comporter qu'un seul devis).
- L'association **CONSERVE** est de type (1,n)–(1,1) : `id_reparation` migre dans `SUIVI_REPARATION`, non nul.
- L'association **REDIGE** est de type (0,n)–(1,1) : `id_utilisateur` migre dans `SUIVI_REPARATION`, non nul, renommé `id_auteur`.

Règles de gestion associées :
- `APPAREIL.id_proprietaire` doit référencer un utilisateur de rôle client ; `SUIVI_REPARATION.id_auteur` doit référencer un utilisateur de rôle administrateur. Ces contrôles de cohérence sur le rôle ne peuvent pas être exprimés par une simple clé étrangère : ils devront être vérifiés au niveau de l'application.
- Le statut initial de `REPARATION` est « déposé » ; sa création génère automatiquement une première ligne dans `SUIVI_REPARATION` au même statut.
- `DEVIS` ne peut être créé qu'après renseignement de `REPARATION.diagnostic`.
- `DEVIS.statut` = « en attente » ⇒ `date_reponse` nulle. `DEVIS.statut` = « accepté » ou « refusé » ⇒ `date_reponse` obligatoire ; le devis n'est alors plus modifiable.
- `REPARATION.statut` ne peut passer à « en réparation » que si `DEVIS.statut` = « accepté ».
- Chaque changement de `REPARATION.statut` crée une ligne dans `SUIVI_REPARATION` reprenant ce statut ; une note seule conserve le statut actuel.
- `REPARATION.statut` = « restitué » ⇒ `date_restitution` obligatoire et ≥ `date_depot`. Pour tout autre statut, `date_restitution` reste nulle.

## Correspondance avec les tables MySQL

Chaque entité ci-dessus correspond à une table MySQL créée via le script SQL (`app/base_de_donnees/script_creation.sql`), avec les mêmes noms de champs et des contraintes `FOREIGN KEY`. L'`AUTO_INCREMENT` s'applique à toutes les tables, chacune ayant un identifiant simple (`UTILISATEUR`, `APPAREIL`, `REPARATION`, `DEVIS`, `SUIVI_REPARATION`).
