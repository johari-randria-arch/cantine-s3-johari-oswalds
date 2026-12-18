<?php
// Crée la base SQLite et les données de démonstration : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON;');

$pdo->exec('DROP TABLE IF EXISTS reservations');
$pdo->exec('DROP TABLE IF EXISTS menus');

$pdo->exec('CREATE TABLE menus (
    code    TEXT PRIMARY KEY,
    libelle TEXT NOT NULL,
    prix    INTEGER NOT NULL
)');

$pdo->exec('CREATE TABLE reservations (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    client           TEXT    NOT NULL,
    menu             TEXT    NOT NULL REFERENCES menus(code),
    couverts         INTEGER NOT NULL,
    date_debut       TEXT    NOT NULL,
    date_fin         TEXT    NOT NULL,
    montant          INTEGER NOT NULL,
    statut           TEXT    NOT NULL DEFAULT \'confirmee\'
                     CHECK (statut IN (\'confirmee\', \'annulee\')),
    date_reservation TEXT    NOT NULL,
    date_annulation  TEXT,
    remboursement    INTEGER NOT NULL DEFAULT 0
)');

$st = $pdo->prepare('INSERT INTO menus (code, libelle, prix) VALUES (?,?,?)');
foreach ([
    ['classique', 'Menu classique : riz, légumes et laoka', 3000],
    ['zebu', 'Menu zébu : riz et romazava de zébu', 4500],
] as $row) {
    $st->execute($row);
}

$st = $pdo->prepare('INSERT INTO reservations (
    id, client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, date_annulation, remboursement
) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
foreach ([
    [1, 'Collège Andohalo', 'classique', 80, '2026-03-10', '2026-03-12', 648000, 'confirmee', '2026-02-20', null, 0],
    [2, 'Association Fihavanana', 'zebu', 30, '2026-03-11', '2026-03-13', 405000, 'confirmee', '2026-02-25', null, 0],
    [3, 'Société Mahasoa', 'classique', 25, '2026-03-04', '2026-03-04', 82500, 'confirmee', '2026-03-01', null, 0],
    [4, 'Rasoa Hanta', 'classique', 50, '2026-03-10', '2026-03-11', 270000, 'annulee', '2026-02-15', '2026-02-28', 270000],
    [5, 'Rakoto Jean', 'zebu', 10, '2026-02-26', '2026-02-28', 135000, 'confirmee', '2026-02-20', null, 0],
    [6, 'Famille Randria', 'classique', 40, '2026-03-09', '2026-03-09', 120000, 'confirmee', '2026-02-20', null, 0],
    [7, 'Atelier Soa', 'classique', 20, '2026-03-08', '2026-03-08', 60000, 'confirmee', '2026-02-22', null, 0],
    [8, 'Madame Razafy', 'zebu', 12, '2026-03-05', '2026-03-05', 54000, 'confirmee', '2026-02-24', null, 0],
    [9, 'Cabinet Ravo', 'classique', 15, '2026-03-02', '2026-03-02', 45000, 'confirmee', '2026-02-25', null, 0],
    [10, 'Lycée Ambohijatovo', 'classique', 10, '2026-03-16', '2026-03-16', 30000, 'annulee', '2026-02-18', '2026-03-01', 30000],
] as $row) {
    $st->execute($row);
}

echo "Base créée : database/app.sqlite\n";
