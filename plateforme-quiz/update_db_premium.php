<?php
require_once 'config/db.php';

try {
    // Add is_premium column if it doesn't exist
    $sql = "ALTER TABLE utilisateurs ADD COLUMN is_premium TINYINT(1) DEFAULT 0";
    $pdo->exec($sql);
    echo "Column 'is_premium' added successfully to 'utilisateurs' table.\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "Column 'is_premium' already exists.\n";
    } else {
        echo "Error updating database: " . $e->getMessage() . "\n";
    }
}
?>
