<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$quiz_id = (int)$_GET['id'];

// Verify ownership
$stmt = $pdo->prepare("SELECT id FROM quiz WHERE id = ? AND user_id = ?");
$stmt->execute([$quiz_id, $_SESSION['user_id']]);
if (!$stmt->fetch()) {
    die("Permission refusée.");
}

try {
    $pdo->beginTransaction();
    
    // Responses are deleted via foreign key CASCADE or manually (Check DB if CASCADE is on, but let's be safe)
    // Assuming we need to delete questions first, then quiz.
    // If questions table has ON DELETE CASCADE for quiz_id, it's easier.
    // If not, we do it manually.
    
    $pdo->prepare("DELETE FROM questions WHERE quiz_id = ?")->execute([$quiz_id]);
    $pdo->prepare("DELETE FROM resultats WHERE quiz_id = ?")->execute([$quiz_id]);
    $pdo->prepare("DELETE FROM quiz WHERE id = ?")->execute([$quiz_id]);
    
    $pdo->commit();
    $redirect = "dashboard.php?msg=quiz_deleted";
    if ($_SESSION['role'] === 'teacher') $redirect = "teacher-quizzes.php?msg=quiz_deleted";
    header("Location: " . $redirect);
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Erreur: " . $e->getMessage();
}
?>
