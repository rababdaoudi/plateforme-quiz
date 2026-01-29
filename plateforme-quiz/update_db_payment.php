<?php
require_once 'config/db.php';

try {
    // Add is_premium to utilisateurs
    $stmt = $pdo->query("SHOW COLUMNS FROM utilisateurs LIKE 'is_premium'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE utilisateurs ADD COLUMN is_premium TINYINT(1) DEFAULT 0");
        echo "Colonne 'is_premium' ajoutee a la table 'utilisateurs'.<br>";
    } else {
        echo "Colonne 'is_premium' existe deja dans 'utilisateurs'.<br>";
    }

    // Add is_paid to quiz
    $stmt = $pdo->query("SHOW COLUMNS FROM quiz LIKE 'is_paid'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE quiz ADD COLUMN is_paid TINYINT(1) DEFAULT 0");
        echo "Colonne 'is_paid' ajoutee a la table 'quiz'.<br>";
    } else {
        echo "Colonne 'is_paid' existe deja dans 'quiz'.<br>";
    }

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
