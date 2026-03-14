<?php
// fix_dates.php

$host = '127.0.0.1';
$db   = 'gsbFrais';
$user = 'root';
$pass = ''; // Empty password as per .env
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "Connected to database successfully.\n";

    // Disable Foreign Key Checks to allow updating Parent and Child keys independently
    $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
    echo "Foreign key checks disabled.\n";

    // 1. Update FicheFrais
    // Only update if mois is 2 characters long
    $sql = "UPDATE FicheFrais SET mois = CONCAT('2023', mois) WHERE CHAR_LENGTH(mois) = 2";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    echo "Updated FicheFrais: " . $stmt->rowCount() . " rows affected.\n";

    // 2. Update LigneFraisForfait
    $sql = "UPDATE LigneFraisForfait SET mois = CONCAT('2023', mois) WHERE CHAR_LENGTH(mois) = 2";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    echo "Updated LigneFraisForfait: " . $stmt->rowCount() . " rows affected.\n";

    // 3. Update LigneFraisHorsForfait
    $sql = "UPDATE LigneFraisHorsForfait SET mois = CONCAT('2023', mois) WHERE CHAR_LENGTH(mois) = 2";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    echo "Updated LigneFraisHorsForfait: " . $stmt->rowCount() . " rows affected.\n";

    // Re-enable Foreign Key Checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS=1");
    echo "Foreign key checks re-enabled.\n";

    echo "Migration completed successfully.\n";

} catch (\PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
    exit(1);
}
