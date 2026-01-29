<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Simulate processing delay
// sleep(1);

// Update user to premium
try {
    $stmt = $pdo->prepare("UPDATE utilisateurs SET is_premium = 1 WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    
// Update session variable immediately so they can access premium content right away
    $_SESSION['is_premium'] = 1;

    // Redirect with success
    header("Location: ../student-dashboard.php?payment_success=1");
    exit();
} catch (PDOException $e) {
    die("Erreur lors du traitement : " . $e->getMessage());
}
?>
