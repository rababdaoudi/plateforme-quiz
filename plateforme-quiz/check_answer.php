<?php
require_once 'config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit();
}

$question_id = (int)$_POST['question_id'];
$answer_id = $_POST['answer_id'] ?? null;
$text_response = $_POST['text_response'] ?? null;

if (!$question_id) {
    echo json_encode(['status' => 'error', 'message' => 'Missing ID']);
    exit();
}

// Fetch question type
$stmt = $pdo->prepare("SELECT type, points FROM questions WHERE id = ?");
$stmt->execute([$question_id]);
$question = $stmt->fetch();

if (!$question) {
    echo json_encode(['status' => 'error', 'message' => 'Question not found']);
    exit();
}

$is_correct = false;
$correct_answer_text = '';

if ($question['type'] === 'qcm' || $question['type'] === 'vrai_faux') {
    if ($answer_id) {
        $check = $pdo->prepare("SELECT est_correcte FROM reponses WHERE id = ?");
        $check->execute([$answer_id]);
        $res = $check->fetch();
        $is_correct = ($res && $res['est_correcte']);
        
        // Get correct answer text for feedback
        if (!$is_correct) {
            $get_correct = $pdo->prepare("SELECT reponse FROM reponses WHERE question_id = ? AND est_correcte = 1");
            $get_correct->execute([$question_id]);
            $corrects = $get_correct->fetchAll(PDO::FETCH_COLUMN);
            $correct_answer_text = implode(', ', $corrects);
        }
    }
} elseif ($question['type'] === 'reponse_courte') {
    if ($text_response) {
        $check = $pdo->prepare("SELECT reponse FROM reponses WHERE question_id = ? AND est_correcte = 1");
        $check->execute([$question_id]);
        $correct_answers = $check->fetchAll(PDO::FETCH_COLUMN);
        
        foreach($correct_answers as $ca) {
            if (strtolower(trim($text_response)) === strtolower(trim($ca))) {
                $is_correct = true;
                break;
            }
        }
        if (!$is_correct) {
            $correct_answer_text = implode(' ou ', $correct_answers);
        }
    }
}

echo json_encode([
    'status' => 'success', 
    'is_correct' => $is_correct, 
    'correct_answer' => $correct_answer_text
]);
?>
