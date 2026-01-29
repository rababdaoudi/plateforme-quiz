<?php 
require_once 'config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$quiz_id = (int)$_POST['quiz_id'];
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
$answers = $_POST['q'] ?? [];

// Calculate Score
$score = 0;
$total_score_max = 0;
$detailed_results = [];

// Fetch all questions for this quiz to check answers
$stmt = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ?");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll();

foreach ($questions as $q) {
    // Only auto-grade fixed choice questions for now
    $q_max_points = $q['points'];
    $total_score_max += $q_max_points;
    $user_response = isset($answers[$q['id']]) ? $answers[$q['id']] : null;
    $is_correct = false;

    if ($q['type'] === 'qcm' || $q['type'] === 'vrai_faux') {
        if ($user_response) {
            // Check if selected answer ID corresponds to a correct answer in DB
            $check = $pdo->prepare("SELECT est_correcte FROM reponses WHERE id = ? AND question_id = ?");
            $check->execute([$user_response, $q['id']]);
            $res = $check->fetch();
            if ($res && $res['est_correcte']) {
                $score += $q_max_points;
                $is_correct = true;
            }
        }
    } elseif ($q['type'] === 'reponse_courte') {
        // String matching (simple)
        if ($user_response) {
            $check = $pdo->prepare("SELECT reponse FROM reponses WHERE question_id = ? AND est_correcte = 1");
            $check->execute([$q['id']]);
            $correct_answers = $check->fetchAll(PDO::FETCH_COLUMN);
            
            foreach($correct_answers as $ca) {
                if (strtolower(trim($user_response)) === strtolower(trim($ca))) {
                    $score += $q_max_points;
                    $is_correct = true;
                    break;
                }
            }
        }
    }
    // 'texte_libre' is not auto-graded here
}

$percentage = ($total_score_max > 0) ? ($score / $total_score_max) * 100 : 0;

// Save Result
$sql = "INSERT INTO resultats (quiz_id, utilisateur_id, nom_participant, email, score, score_max, pourcentage, date_passage, reponses_json, duree) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?)";
$stmt = $pdo->prepare($sql);

$nom = isset($_SESSION['username']) ? $_SESSION['username'] : 'Anonyme'; // Or ask in form
$email = isset($_SESSION['email']) ? $_SESSION['email'] : NULL;

// Calculate Duration
$duration = 0;
if (isset($_SESSION['quiz_start_time_' . $quiz_id])) {
    $duration = time() - $_SESSION['quiz_start_time_' . $quiz_id];
    // Cap duration if it exceeds limit slightly (optional, but good for data sanity)
    // unset($_SESSION['quiz_start_time_' . $quiz_id]); // Don't unset yet if we want to show it immediately? Actually best to unset to clean up.
}

$stmt->execute([
    $quiz_id,
    $user_id,
    $nom,
    $email,
    $score,
    $total_score_max,
    $percentage,
    json_encode($answers),
    $duration
]);

// Clear timer session
if (isset($_SESSION['quiz_start_time_' . $quiz_id])) {
    unset($_SESSION['quiz_start_time_' . $quiz_id]);
}

$result_id = $pdo->lastInsertId();

// Redirect to results page
header("Location: result_view.php?id=" . $result_id);
exit();
?>
