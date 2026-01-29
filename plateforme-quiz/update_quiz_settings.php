<?php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$quiz_id = (int)$_POST['quiz_id'];
$titre = trim($_POST['titre']);
$description = trim($_POST['description']);
$temps_limite = (int)$_POST['temps_limite'];
$max_questions = (int)$_POST['max_questions'];
$points_par_question = (int)$_POST['points_par_question'];
$melanger_questions = isset($_POST['melanger_questions']) ? 1 : 0;
$feedback_mode = $_POST['feedback_mode'] ?? 'differe';
$statut = $_POST['statut'];

// Verify ownership
$stmt = $pdo->prepare("SELECT id FROM quiz WHERE id = ? AND user_id = ?");
$stmt->execute([$quiz_id, $_SESSION['user_id']]);
if (!$stmt->fetch()) {
    die("Permission refusée.");
}

$sql = "UPDATE quiz SET 
        titre = ?, 
        description = ?, 
        temps_limite = ?, 
        max_questions = ?, 
        points_par_question = ?, 
        melanger_questions = ?,
        feedback_mode = ?,
        statut = ? 
        WHERE id = ?";

$stmt = $pdo->prepare($sql);
if ($stmt->execute([$titre, $description, $temps_limite, $max_questions, $points_par_question, $melanger_questions, $feedback_mode, $statut, $quiz_id])) {
    header("Location: edit_questions.php?quiz_id=" . $quiz_id . "&msg=settings_updated");
} else {
    echo "Erreur lors de la mise à jour.";
}
?>
