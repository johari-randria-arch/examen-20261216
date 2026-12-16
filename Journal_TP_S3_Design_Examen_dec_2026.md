# Journal de travail – TP Préparation Examen (sujet B : coopérative de tracteurs)

> Fichier à remplir **en parallèle** du travail et à rendre avec le projet.
> Renseigner chaque section au fur et à mesure, sans attendre la fin. Les heures sont notées au moment réel de l'action.

---

## 1. Identification du groupe

| Champ | Valeur |
|---|---|
| Promotion | DSP6 |
| Groupe (numéro ou nom) | ETU004686-004684 |
| Lien du dépôt Git | https://github.com/johari-randria-arch/examen-20261216.git |
| SGBD choisi (MySQL ou PostgreSQL) | SQLite |
| Heure de début du TP | 8:55 |
| Heure de fin du TP | 12:00 |

### Membres du binôme

| Nom et prénom | Numéro d'étudiant | Adresse e-mail | Compte Git |
|---|---|---|---|
| Étudiant 1 | 004686 | johari.randria@gmail.com | johari-randria-arch |
| Étudiant 2 | 004684 | yoanoswalds@gmail.com |YoanOswalds |

---

## 2. Répartition du travail

Indiquer pour chaque étape le responsable principal, l'heure de début et l'heure de fin.

| Étape | Responsable (E1, E2 ou les deux) | Début | Fin | Terminée (oui, non, partielle) |
|---|---|---|---|---|
| 1. Conception et base de données | E1 | 9:07 | 10:09 | oui |
| 2. Requêtes SQL : activité et bénéfices | E2 |10:15  |11:02|oui|
| 3. Pannes et disponibilité | E1 | 11:21 | 11:49 | oui |
| 4. Salaire et pourcentages modifiables |E2 |11:10 | 11:45| oui|
| 5. Application web (3 pages) | E2, E1 |  | | non |
| Bonus : interventions les plus rentables | E2 | | | non |
| Bonus : taux de pannes mensuel | E1 | | | non |
>>>>>>> dfdbb7d (ajout des principals commits)

### Commits principaux

| Heure | Auteur | Message du commit | Étape concernée |
|---|---|---|---|
| 10:42 | E1 | Etape 1 : creation de la base de donnée | Creation des tables, insertion des données |
| 11:35 | E2 | etape 2 | Execution des requettes demandees dans l'étape 2|
| 12:00 | E1 | Etape 3 : Panne et dispo. note : raha tsy azonla ilay :date dia manome androany na date ao @ ordianla| Execution de requete demande dans l'étape 3|
| 12:07 | E2 | Etape 4 | Execution des requetes sur les taux de pourcentage en rapport avec la recette obtenue|

---

## 3. Étape 1 – Conception et base de données

### 3.1 Tables identifiées

| Table | Rôle | Colonnes principales |
|---|---|---|
| tracteur | Liste des tracteurs | id_tracteur, model_tracteur, recette_min |
| chauffeur | Liste des chauffeurs | id_chauffeur, nom |
| parcelle | Parcelles des clients | id_parcelle, nom, client, surface_ha |
| tract_chauff | Quel chauffeur conduit quel tracteur chaque jour | id_tract_chauff, id_tracteur, id_chauffeur, jour |
| intervention | Travaux réalisés sur les parcelles | id_intervention, id_tract_chauff, id_parcelle, date_heure_debut, date_heure_fin, recette, gasoil |
| panne | Périodes de panne des tracteurs | id_panne, id_tracteur, date_debut, date_fin |
| taux_salaire | Historique des taux de salaire | id_taux, taux_bas, taux_haut, date_debut, date_fin |

### 3.2 Schéma (MCD ou MLD)

Coller ici le schéma (image ou texte) :

```text
tracteur (id_tracteur PK, model_tracteur, recette_min)
chauffeur (id_chauffeur PK, nom)
parcelle (id_parcelle PK, nom, client, surface_ha)
tract_chauff (id_tract_chauff PK, #id_tracteur, #id_chauffeur, jour)
    UNIQUE (id_tracteur, jour), UNIQUE (id_chauffeur, jour)
intervention (id_intervention PK, #id_tract_chauff, #id_parcelle, date_heure_debut, date_heure_fin, recette, gasoil)
panne (id_panne PK, #id_tracteur, date_debut, date_fin)
taux_salaire (id_taux PK, taux_bas, taux_haut, date_debut, date_fin)
```

### 3.3 Choix de conception à justifier

- Où est enregistré le couple chauffeur et tracteur pour une journée ?
  Réponse : Dans la table tract_chauff (tracteur, chauffeur, jour). Deux contraintes UNIQUE empêchent un chauffeur d'avoir deux tracteurs, ou un tracteur deux chauffeurs, le même jour. Chaque intervention est liée à une ligne de cette table.
- Comment est modélisée la panne (période avec date de début et date de fin) ?
  Réponse : Dans la table panne, liée au tracteur, avec date_debut et date_fin. Si date_fin est NULL, la panne est encore en cours.
- Où est stocké le montant de recette minimum par tracteur ?
  Réponse : Dans la colonne recette_min de la table tracteur.
- Où sont stockés les pourcentages de salaire (6 % et 20 %) ?
  Réponse : Dans la table taux_salaire (taux_bas, taux_haut) avec une période de validité. Pour modifier les taux, on ferme l'ancienne ligne (date_fin) et on en ajoute une nouvelle, afin de conserver les anciens salaires.

### 3.4 Script de création et données de test

Fichiers du dépôt : `flight_mvc/database/init.php` (création des tables et données de test), et on génère `flight_mvc/database/app.sqlite` à l'aide de `init.php`(execution).

```sql
CREATE TABLE tracteur (
    id_tracteur INTEGER PRIMARY KEY AUTOINCREMENT,
    model_tracteur TEXT NOT NULL,
    recette_min INTEGER NOT NULL CHECK (recette_min >= 0)
);

CREATE TABLE chauffeur (
    id_chauffeur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE parcelle (
    id_parcelle INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    client TEXT NOT NULL,
    surface_ha REAL NOT NULL CHECK (surface_ha > 0)
);

CREATE TABLE tract_chauff (
    id_tract_chauff INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER NOT NULL REFERENCES tracteur(id_tracteur),
    id_chauffeur INTEGER NOT NULL REFERENCES chauffeur(id_chauffeur),
    jour TEXT NOT NULL,
    UNIQUE (id_tracteur, jour),
    UNIQUE (id_chauffeur, jour)
);

CREATE TABLE intervention (
    id_intervention INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tract_chauff INTEGER NOT NULL REFERENCES tract_chauff(id_tract_chauff),
    id_parcelle INTEGER NOT NULL REFERENCES parcelle(id_parcelle),
    date_heure_debut TEXT NOT NULL,
    date_heure_fin TEXT NOT NULL,
    recette INTEGER NOT NULL CHECK (recette >= 0),
    gasoil INTEGER NOT NULL CHECK (gasoil >= 0),
    CHECK (date_heure_fin > date_heure_debut),
    CHECK (date(date_heure_debut) = date(date_heure_fin))
);

CREATE TABLE panne (
    id_panne INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER NOT NULL REFERENCES tracteur(id_tracteur),
    date_debut TEXT NOT NULL,
    date_fin TEXT,
    CHECK (date_fin IS NULL OR date_fin >= date_debut)
);

CREATE TABLE taux_salaire (
    id_taux INTEGER PRIMARY KEY AUTOINCREMENT,
    taux_bas REAL NOT NULL,
    taux_haut REAL NOT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT,
    CHECK (date_fin IS NULL OR date_fin >= date_debut)
);
```

Jeu de données : 3 tracteurs, 3 chauffeurs, 4 parcelles, 12 interventions sur 3 jours (du 07/12/2026 au 09/12/2026), 9 affectations, 3 pannes et 1 ligne de taux (6 % et 20 %).

---

## 4. Étape 2 – Requêtes SQL : activité et bénéfices

### Demande 1 – Liste par jour des tracteurs et du chauffeur (hectares, recette, gasoil)

```sql
SELECT tc.jour, t.model_tracteur AS tracteur, ch.nom AS chauffeur,
       SUM(p.surface_ha) AS hectares,
       SUM(i.recette) AS recette,
       SUM(i.gasoil) AS gasoil
FROM tract_chauff tc
JOIN tracteur t     ON t.id_tracteur = tc.id_tracteur
JOIN chauffeur ch   ON ch.id_chauffeur = tc.id_chauffeur
JOIN intervention i ON i.id_tract_chauff = tc.id_tract_chauff
JOIN parcelle p     ON p.id_parcelle = i.id_parcelle
GROUP BY tc.id_tract_chauff
ORDER BY tc.jour, t.model_tracteur;

```

Résultat obtenu (copie du tableau ou capture) :

```text
jour       | tracteur            | chauffeur | hectares | recette | gasoil
2026-12-07 | John Deere 5050D    | Randria   | 3.0      | 360000  | 110000
2026-12-07 | Kubota L5018        | Rabe      | 1.5      | 180000  | 60000
2026-12-07 | Massey Ferguson 375 | Rakoto    | 6.5      | 750000  | 230000
2026-12-08 | John Deere 5050D    | Rakoto    | 4.0      | 480000  | 150000
2026-12-08 | Kubota L5018        | Randria   | 4.0      | 480000  | 150000
2026-12-08 | Massey Ferguson 375 | Rabe      | 3.0      | 350000  | 100000
2026-12-09 | John Deere 5050D    | Rabe      | 3.0      | 340000  | 105000
2026-12-09 | Kubota L5018        | Rakoto    | 4.0      | 430000  | 130000
2026-12-09 | Massey Ferguson 375 | Randria   | 4.0      | 520000  | 160000

```

Difficultés rencontrées : le choix du table sur le from et les approches utiliser comme groupe by

### Demande 2 – Total du bénéfice par tracteur

```sql
SELECT t.model_tracteur AS tracteur,
       SUM(i.recette - i.gasoil) AS benefice
FROM intervention i
JOIN tract_chauff tc ON tc.id_tract_chauff = i.id_tract_chauff
JOIN tracteur t      ON t.id_tracteur = tc.id_tracteur
GROUP BY t.id_tracteur
ORDER BY t.id_tracteur;
```

Résultat obtenu :

```text
tracteur            | benefice
Massey Ferguson 375 | 1130000
Kubota L5018        | 750000
John Deere 5050D    | 815000
```

Vérification manuelle d'au moins un total (calcul à la main) :

### Demande 3 – Total du bénéfice par jour

```sql
SELECT tc.jour,
       SUM(i.recette - i.gasoil) AS benefice
FROM intervention i
JOIN tract_chauff tc ON tc.id_tract_chauff = i.id_tract_chauff
GROUP BY tc.jour
ORDER BY tc.jour;
```

Résultat obtenu :

```text
jour       | benefice
2026-12-07 | 890000
2026-12-08 | 910000
2026-12-09 | 895000
```

---

## 5. Étape 3 – Pannes et disponibilité

### Demande 4 – Tracteurs disponibles à une date donnée

Dates testées (au moins une date avec panne, une date sans panne, une date en limite de période) :

| Date testée | Tracteurs attendus | Tracteurs obtenus | Conforme |
|---|---|---|---|
| 2026-12-02 (panne tracteur 2) | Tracteur 1(Massey Ferguson 375), Tracteur 3(John Deere 5050D) | Massey Ferguson 375, John Deere 5050D | oui |
| 2026-12-08 (sans panne) | Tracteur 1(Massey Ferguson 375), Tracteur 2(Kubota L5018), Tracteur 3(John Deere 5050D) | Massey Ferguson 375, Kubota L5018, John Deere 5050D | oui |
| 2026-12-03 (limite : dernier jour de panne) | Tracteur 1(Massey Ferguson 375), Tracteur 3(John Deere 5050D) | Massey Ferguson 375, John Deere 5050D | oui |
| 2026-12-04 (limite : lendemain de la panne) | Tracteur 1(Massey Ferguson 375), Tracteur 2(Kubota L5018), Tracteur 3(John Deere 5050D) | Massey Ferguson 375, Kubota L5018, John Deere 5050D | oui |
| 2026-12-16 (panne en cours (tracteur 3)) | Tracteur 1(Massey Ferguson 375), Tracteur 2(Kubota L5018) | Massey Ferguson 375, Kubota L5018 | oui |

```sql
SELECT t.id_tracteur, t.model_tracteur
FROM tracteur t
WHERE NOT EXISTS (
    SELECT p.id_tracteur
    FROM panne p
    WHERE p.id_tracteur = t.id_tracteur
      AND p.date_debut <= :date
      AND (p.date_fin IS NULL OR p.date_fin >= :date)
)
ORDER BY t.id_tracteur;
```

---

## 6. Étape 4 – Salaire des chauffeurs

### Demande 5 – Salaire journalier de chaque chauffeur

Règle appliquée : 20 % si recette journalière ≥ recette minimum, 6 % sinon.

```sql
SELECT tc.jour, ch.nom AS chauffeur, t.model_tracteur AS tracteur,
       SUM(i.recette) AS recette_jour, t.recette_min,
       CASE WHEN SUM(i.recette) >= t.recette_min
            THEN s.taux_haut ELSE s.taux_bas END AS taux,
       SUM(i.recette) * CASE WHEN SUM(i.recette) >= t.recette_min
            THEN s.taux_haut ELSE s.taux_bas END / 100 AS salaire
FROM tract_chauff tc
JOIN chauffeur ch   ON ch.id_chauffeur = tc.id_chauffeur
JOIN tracteur t     ON t.id_tracteur = tc.id_tracteur
JOIN intervention i ON i.id_tract_chauff = tc.id_tract_chauff
JOIN taux_salaire s ON tc.jour >= s.date_debut
                   AND (s.date_fin IS NULL OR tc.jour <= s.date_fin)
GROUP BY tc.id_tract_chauff
ORDER BY tc.jour, ch.nom;
```

Résultat obtenu :

```text
jour       | chauffeur | tracteur            | recette_jour | recette_min | taux | salaire
2026-12-07 | Rabe      | Kubota L5018        | 180000       | 400000      | 6.0  | 10800.0
2026-12-07 | Rakoto    | Massey Ferguson 375 | 750000       | 500000      | 20.0 | 150000.0
2026-12-07 | Randria   | John Deere 5050D    | 360000       | 450000      | 6.0  | 21600.0
2026-12-08 | Rabe      | Massey Ferguson 375 | 350000       | 500000      | 6.0  | 21000.0
2026-12-08 | Rakoto    | John Deere 5050D    | 480000       | 450000      | 20.0 | 96000.0
2026-12-08 | Randria   | Kubota L5018        | 480000       | 400000      | 20.0 | 96000.0
2026-12-09 | Rabe      | John Deere 5050D    | 340000       | 450000      | 6.0  | 20400.0
2026-12-09 | Rakoto    | Kubota L5018        | 430000       | 400000      | 20.0 | 86000.0
2026-12-09 | Randria   | Massey Ferguson 375 | 520000       | 500000      | 20.0 | 104000.0

```

### Modification des pourcentages

Méthode choisie pour conserver les anciens salaires corrects (historique, date d'effet, autre) :

Schéma de la table des pourcentages :

```sql
CREATE TABLE taux_salaire (
    id_taux INTEGER PRIMARY KEY AUTOINCREMENT,
    taux_bas REAL NOT NULL,
    taux_haut REAL NOT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT,
    CHECK (date_fin IS NULL OR date_fin >= date_debut)
);

```

Test réalisé (avant et après modification) :

| Chauffeur | Jour | Salaire avant modification | Salaire après modification | Identique pour les anciens jours |
|---|---|---|---|---|
| | | | | |
| | | | | |

---

## 7. Étape 5 – Application web (PHP Flight MVC)

### 7.1 Structure du projet

| Élément | Fichier ou dossier |
|---|---|
| Fichier de routes | |
| Contrôleurs | |
| Modèles ou accès base de données | |
| Vues | |
| Configuration de la base | |

### 7.2 Pages réalisées

| Page | Route | Contrôleur et méthode | Réalisée (oui, non, partielle) | Responsable |
|---|---|---|---|---|
| Saisie d'une intervention | | | | |
| Liste par jour avec filtre sur la date | | | | |
| Salaire journalier et modification des pourcentages | | | | |

### 7.3 Captures d'écran

Ajouter les images dans le dossier `captures/` du dépôt et les référencer :

- Saisie d'une intervention : `![saisie](captures/saisie.png)`
- Liste par jour : `![liste](captures/liste.png)`
- Salaire : `![salaire](captures/salaire.png)`

### 7.4 Fonctionnalités non terminées ou limites connues

-
-

---

## 8. Bonus (si le temps le permet)

### Interventions les plus rentables par jour

```sql

```

### Taux de pannes par mois (en pourcentage, 22 jours de travail par mois)

```sql

```

---

## 9. Usage de l'IA

Lister **chaque** prompt utilisé (assistant IA, moteur de recherche, forum), sans en omettre.

| N° | Heure | Étudiant | Outil | Prompt envoyé (copie intégrale) | Utilisation de la réponse (reprise telle quelle, adaptée, rejetée) |
|---|---|---|---|---|---|
| 1 | | | | | |
| 2 | | | | | |
| 3 | | | | | |

### Exemple de réponse de l'IA corrigée ou rejetée

Décrire un cas où la réponse proposée était fausse ou inadaptée, et la correction apportée :

---

## 10. Bilan

### Fonctionnalités opérationnelles

-

### Points bloquants restants

-

### Apprentissages principaux (3 lignes maximum par étudiant)

- Étudiant 1 :
- Étudiant 2 :

### Déclaration

Nous déclarons que chaque membre du binôme peut expliquer l'ensemble du code et des requêtes rendus.

Signatures (noms) : 
