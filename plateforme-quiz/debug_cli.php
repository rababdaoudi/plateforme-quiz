<?php
require_once 'config/db.php';

$stmt = $pdo->query("SELECT id, type, question FROM questions");
$questions = $stmt->fetchAll();

echo "start_debug\n";
foreach ($questions as $q) {
    echo "ID: " . $q['id'] . " | Type: " . $q['type'] . "\n";
    
    $stmt2 = $pdo->prepare("SELECT COUNT(*) FROM reponses WHERE question_id = ?");
    $stmt2->execute([$q['id']]);
    $count = $stmt2->fetchColumn();
    echo "Answers: " . $count . "\n---\n";
}
echo "end_debug\n";
?>
