<?php
require_once 'config/db.php';

echo "<h2>Debug Questions</h2>";

$stmt = $pdo->query("SELECT * FROM questions");
$questions = $stmt->fetchAll();

foreach ($questions as $q) {
    echo "ID: " . $q['id'] . " | Type: <strong>" . htmlspecialchars($q['type']) . "</strong> | Question: " . htmlspecialchars($q['question']) . "<br>";
    
    $stmt2 = $pdo->prepare("SELECT * FROM reponses WHERE question_id = ?");
    $stmt2->execute([$q['id']]);
    $answers = $stmt2->fetchAll();
    
    echo "Answers count: " . count($answers) . "<br>";
    echo "<ul>";
    foreach($answers as $a) {
        echo "<li>" . htmlspecialchars($a['reponse']) . " (Correct: " . $a['est_correcte'] . ")</li>";
    }
    echo "</ul><hr>";
}
?>
