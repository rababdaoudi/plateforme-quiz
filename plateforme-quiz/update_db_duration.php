<?php
require_once 'config/db.php';

try {
    // Add 'duree' column to 'resultats' table if it doesn't exist
    $sql = "ALTER TABLE resultats ADD COLUMN duree INT NULL DEFAULT 0";
    $pdo->exec($sql);
    echo "Colonne 'duree' ajoutée avec succès à la table 'resultats'.<br>";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "La colonne 'duree' existe déjà.<br>";
    } else {
        echo "Erreur : " . $e->getMessage() . "<br>";
    }
}
?>
