<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

foreach (['intervention', 'panne', 'tract_chauff', 'taux_salaire', 'parcelle', 'chauffeur', 'tracteur', 'etudiant'] as $t) {
    $pdo->exec("DROP TABLE IF EXISTS $t");
}

$pdo->exec('CREATE TABLE tracteur (
    id_tracteur INTEGER PRIMARY KEY AUTOINCREMENT,
    model_tracteur TEXT NOT NULL,
    recette_min INTEGER NOT NULL CHECK (recette_min >= 0)
)');

$pdo->exec('CREATE TABLE chauffeur (
    id_chauffeur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE parcelle (
    id_parcelle INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    client TEXT NOT NULL,
    surface_ha REAL NOT NULL CHECK (surface_ha > 0)
)');

$pdo->exec('CREATE TABLE tract_chauff (
    id_tract_chauff INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER NOT NULL REFERENCES tracteur(id_tracteur),
    id_chauffeur INTEGER NOT NULL REFERENCES chauffeur(id_chauffeur),
    jour TEXT NOT NULL,
    UNIQUE (id_tracteur, jour),
    UNIQUE (id_chauffeur, jour)
)');

$pdo->exec('CREATE TABLE intervention (
    id_intervention INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tract_chauff INTEGER NOT NULL REFERENCES tract_chauff(id_tract_chauff),
    id_parcelle INTEGER NOT NULL REFERENCES parcelle(id_parcelle),
    date_heure_debut TEXT NOT NULL,
    date_heure_fin TEXT NOT NULL,
    recette INTEGER NOT NULL CHECK (recette >= 0),
    gasoil INTEGER NOT NULL CHECK (gasoil >= 0),
    CHECK (date_heure_fin > date_heure_debut),
    CHECK (date(date_heure_debut) = date(date_heure_fin))
)');

$pdo->exec('CREATE TABLE panne (
    id_panne INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER NOT NULL REFERENCES tracteur(id_tracteur),
    date_debut TEXT NOT NULL,
    date_fin TEXT,
    CHECK (date_fin IS NULL OR date_fin >= date_debut)
)');

$pdo->exec('CREATE TABLE taux_salaire (
    id_taux INTEGER PRIMARY KEY AUTOINCREMENT,
    taux_bas REAL NOT NULL,
    taux_haut REAL NOT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT,
    CHECK (date_fin IS NULL OR date_fin >= date_debut)
)');

function inserer(PDO $pdo, string $sql, array $lignes): void
{
    $st = $pdo->prepare($sql);
    foreach ($lignes as $ligne) {
        $st->execute($ligne);
    }
}

inserer($pdo, 'INSERT INTO tracteur (model_tracteur, recette_min) VALUES (?,?)', [
    ['Massey Ferguson 375', 500000],
    ['Kubota L5018', 400000],
    ['John Deere 5050D', 450000],
]);

inserer($pdo, 'INSERT INTO chauffeur (nom) VALUES (?)', [['Rakoto'], ['Rabe'], ['Randria']]);

inserer($pdo, 'INSERT INTO parcelle (nom, client, surface_ha) VALUES (?,?,?)', [
    ['Antanety', 'Rasoa', 2.5],
    ['Vinaninkarena', 'Ravelo', 4.0],
    ['Ambohimena', 'Razafy', 1.5],
    ['Belazao', 'Rakotomalala', 3.0],
]);

inserer($pdo, 'INSERT INTO tract_chauff (id_tracteur, id_chauffeur, jour) VALUES (?,?,?)', [
    [1, 1, '2026-12-07'], [2, 2, '2026-12-07'], [3, 3, '2026-12-07'],
    [1, 2, '2026-12-08'], [2, 3, '2026-12-08'], [3, 1, '2026-12-08'],
    [1, 3, '2026-12-09'], [2, 1, '2026-12-09'], [3, 2, '2026-12-09'],
]);

inserer($pdo, 'INSERT INTO intervention (id_tract_chauff, id_parcelle, date_heure_debut, date_heure_fin, recette, gasoil) VALUES (?,?,?,?,?,?)', [
    [1, 1, '2026-12-07 07:00', '2026-12-07 10:00', 300000, 90000],
    [1, 2, '2026-12-07 11:00', '2026-12-07 16:00', 450000, 140000],
    [2, 3, '2026-12-07 07:30', '2026-12-07 09:30', 180000, 60000],
    [3, 4, '2026-12-07 08:00', '2026-12-07 12:00', 360000, 110000],
    [4, 4, '2026-12-08 07:00', '2026-12-08 11:00', 350000, 100000],
    [5, 2, '2026-12-08 07:00', '2026-12-08 12:00', 480000, 150000],
    [6, 1, '2026-12-08 08:00', '2026-12-08 11:00', 280000, 85000],
    [6, 3, '2026-12-08 13:00', '2026-12-08 15:00', 200000, 65000],
    [7, 2, '2026-12-09 07:00', '2026-12-09 12:00', 520000, 160000],
    [8, 1, '2026-12-09 07:30', '2026-12-09 10:30', 270000, 80000],
    [8, 3, '2026-12-09 13:00', '2026-12-09 15:00', 160000, 50000],
    [9, 4, '2026-12-09 08:00', '2026-12-09 12:00', 340000, 105000],
]);

inserer($pdo, 'INSERT INTO panne (id_tracteur, date_debut, date_fin) VALUES (?,?,?)', [
    [2, '2026-12-01', '2026-12-03'],
    [1, '2026-12-10', '2026-12-11'],
    [3, '2026-12-14', null],
]);

inserer($pdo, 'INSERT INTO taux_salaire (taux_bas, taux_haut, date_debut, date_fin) VALUES (?,?,?,?)', [
    [6, 20, '2026-01-01', null],
]);

echo "Base créée : database/app.sqlite\n";


echo "\n Demande 1 : liste par jour \n";
$res = $pdo->query('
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
    ORDER BY tc.jour, t.model_tracteur
');
foreach ($res as $l) {
    echo $l['jour'], ' | ', $l['tracteur'], ' | ', $l['chauffeur'], ' | ',
         $l['hectares'], ' | ', $l['recette'], ' | ', $l['gasoil'], "\n";
}

echo "\n Demande 2 : bénéfice par tracteur \n";
$res = $pdo->query('
    SELECT t.model_tracteur AS tracteur,
           SUM(i.recette - i.gasoil) AS benefice
    FROM intervention i
    JOIN tract_chauff tc ON tc.id_tract_chauff = i.id_tract_chauff
    JOIN tracteur t      ON t.id_tracteur = tc.id_tracteur
    GROUP BY t.id_tracteur
    ORDER BY t.id_tracteur
');
foreach ($res as $l) {
    echo $l['tracteur'], ' | ', $l['benefice'], "\n";
}

echo "\n Demande 3 : bénéfice par jour \n";
$res = $pdo->query('
    SELECT tc.jour,
           SUM(i.recette - i.gasoil) AS benefice
    FROM intervention i
    JOIN tract_chauff tc ON tc.id_tract_chauff = i.id_tract_chauff
    GROUP BY tc.jour
    ORDER BY tc.jour
');
foreach ($res as $l) {
    echo $l['jour'], ' | ', $l['benefice'], "\n";
}


echo "\n=== Demande 5 : salaire journalier ===\n";
$res = $pdo->query('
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
    ORDER BY tc.jour, ch.nom
');
foreach ($res as $l) {
    echo $l['jour'], ' | ', $l['chauffeur'], ' | ', $l['tracteur'], ' | ',
         $l['recette_jour'], ' | ', $l['recette_min'], ' | ',
         $l['taux'], ' | ', $l['salaire'], "\n";
}