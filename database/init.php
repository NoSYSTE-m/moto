<?php

$dbFile = __DIR__ . '/app.sqlite';

// Repartir de zéro à chaque exécution
if (file_exists($dbFile)) {
    unlink($dbFile);
}

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

// 1. Créer les tables
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));

// 2. Insérer les données de test
$pdo->exec(file_get_contents(__DIR__ . '/data.sql'));

echo "Base créée : database/app.sqlite\n";