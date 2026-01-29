<?php
require_once 'config/db.php';

echo "Updating database schema...\n";

try {
    // List of columns to add
    $columns = [
        "melanger_questions" => "BOOLEAN DEFAULT 0",
        "feedback_mode" => "ENUM('immediat', 'differe') DEFAULT 'differe'",
        "seuil_certificat" => "INT DEFAULT 70"
    ];

    foreach ($columns as $column => $definition) {
        try {
            $pdo->exec("ALTER TABLE quiz ADD COLUMN $column $definition");
            echo "[OK] Column '$column' added to 'quiz' table.\n";
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
                echo "[INFO] Column '$column' already exists.\n";
            } else {
                echo "[ERROR] Could not add '$column': " . $e->getMessage() . "\n";
            }
        }
    }
} catch (Exception $e) {
    echo "[CRITICAL ERROR] " . $e->getMessage() . "\n";
}

echo "Database update completed.\n";
?>
