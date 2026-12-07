<?php

/**
 * Script d'initialisation de la base de données
 * Lit schema.sql et seed.sql pour créer database.sqlite
 * Auteur : Ranton1704 (ETU 4242)
 */

$ds = DIRECTORY_SEPARATOR;

// Chemins des fichiers
$projectRoot = __DIR__;
$schemaFile = $projectRoot . $ds . 'database' . $ds . 'schema.sql';
$seedFile = $projectRoot . $ds . 'database' . $ds . 'seed.sql';
$dbFile = $projectRoot . $ds . 'database.sqlite';

echo "=== Initialisation de la base de données ===\n\n";

// Vérifier que les fichiers SQL existent
if (!file_exists($schemaFile)) {
    die("Erreur : Le fichier $schemaFile n'existe pas.\n");
}
if (!file_exists($seedFile)) {
    die("Erreur : Le fichier $seedFile n'existe pas.\n");
}

// Supprimer la base existante si elle existe
if (file_exists($dbFile)) {
    echo "Suppression de l'ancienne base de données...\n";
    unlink($dbFile);
}

// Connexion à SQLite (crée le fichier s'il n'existe pas)
try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connexion à SQLite réussie.\n";
} catch (PDOException $e) {
    die("Erreur de connexion SQLite : " . $e->getMessage() . "\n");
}

// Activer les clés étrangères
$pdo->exec("PRAGMA foreign_keys = ON");
echo "Clés étrangères activées.\n\n";

// Fonction pour exécuter un fichier SQL
function executeSqlFile($pdo, $filePath, $description) {
    global $ds;
    
    echo "--- $description ---\n";
    $sql = file_get_contents($filePath);
    
    if ($sql === false) {
        die("Erreur : Impossible de lire le fichier $filePath\n");
    }
    
    // Utiliser la méthode exec de SQLite pour exécuter tout le fichier
    try {
        $pdo->exec($sql);
        echo "Fichier SQL exécuté avec succès.\n\n";
    } catch (PDOException $e) {
        die("Erreur lors de l'exécution : " . $e->getMessage() . "\n");
    }
}

// Exécuter le schéma
executeSqlFile($pdo, $schemaFile, 'Création du schéma (schema.sql)');

// Exécuter les données de test
executeSqlFile($pdo, $seedFile, 'Insertion des données de test (seed.sql)');

// Vérification
echo "--- Vérification ---\n";
$tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
echo "Tables créées : " . implode(', ', $tables) . "\n";

// Compter les enregistrements
echo "\nNombre d'enregistrements :\n";
foreach (['users', 'categories', 'articles', 'clients', 'commandes', 'lignes_commande'] as $table) {
    $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
    echo "  - $table : $count\n";
}

echo "\n=== Base de données initialisée avec succès ===\n";
echo "Fichier : $dbFile\n";
