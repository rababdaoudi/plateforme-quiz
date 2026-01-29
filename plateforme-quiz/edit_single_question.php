<?php 
require_once 'config/db.php';

// Ensure session is started for logic checks
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$question_id = isset($_GET['question_id']) ? (int)$_GET['question_id'] : 0;
$quiz_id = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : 0;

// Verify Ownership & Fetch Question
$stmt = $pdo->prepare("
    SELECT q.* FROM questions q 
    JOIN quiz qz ON q.quiz_id = qz.id 
    WHERE q.id = ? AND qz.user_id = ?
");
$stmt->execute([$question_id, $_SESSION['user_id']]);
$question = $stmt->fetch();

if (!$question) {
    die("Question introuvable.");
}

// Fetch Answers
$a_stmt = $pdo->prepare("SELECT * FROM reponses WHERE question_id = ? ORDER BY id ASC");
$a_stmt->execute([$question_id]);
$reponses = $a_stmt->fetchAll();

$message = '';
$error = '';

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question_text = $_POST['question'];
    $type = $_POST['type'];
    $points = (int)$_POST['points'];
    
    $pdo->beginTransaction();
    try {
        // Update Question
        $sql = "UPDATE questions SET question = ?, type = ?, points = ? WHERE id = ?";
        $pdo->prepare($sql)->execute([$question_text, $type, $points, $question_id]);

        // Clear and Re-insert Answers (Simplest way to handle dynamic additions/removals)
        $pdo->prepare("DELETE FROM reponses WHERE question_id = ?")->execute([$question_id]);

        if ($type === 'vrai_faux') {
            $selectedIndex = $_POST['vrai_faux_selection'] ?? 0;
            $answers = [
                ['text' => 'Vrai', 'correct' => ($selectedIndex == 0)],
                ['text' => 'Faux', 'correct' => ($selectedIndex == 1)]
            ];
            foreach ($answers as $ans) {
                $sql = "INSERT INTO reponses (question_id, reponse, est_correcte) VALUES (?, ?, ?)";
                $pdo->prepare($sql)->execute([$question_id, $ans['text'], $ans['correct'] ? 1 : 0]);
            }
        } elseif (isset($_POST['reponses'])) {
            foreach ($_POST['reponses'] as $ans) {
                $is_correct = isset($ans['correct']) ? 1 : 0;
                $sql = "INSERT INTO reponses (question_id, reponse, est_correcte) VALUES (?, ?, ?)";
                $pdo->prepare($sql)->execute([$question_id, $ans['text'], $is_correct]);
            }
        }
        
        $pdo->commit();
        header("Location: edit_questions.php?quiz_id=" . $quiz_id . "&msg=updated");
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Erreur: " . $e->getMessage();
    }
}

require_once 'includes/header.php'; 
?>

<div class="container py-5">
    <div class="mb-4">
        <a href="edit_questions.php?quiz_id=<?php echo $quiz_id; ?>" class="text-decoration-none text-muted">
            <i class="fas fa-arrow-left me-2"></i> Retour aux questions
        </a>
    </div>

    <div class="card border-0 shadow-lg" style="max-width: 800px; margin: 0 auto;">
        <div class="card-header bg-white p-4 border-bottom-0">
            <h2 class="fw-bold text-primary mb-0">Modifier la question</h2>
        </div>
        <div class="card-body p-4">
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="" method="POST" id="edit-question-form">
                <div class="mb-4">
                    <label class="form-label fw-bold">Texte de la question</label>
                    <textarea name="question" class="form-control form-control-lg" rows="3" required><?php echo htmlspecialchars($question['question']); ?></textarea>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Points</label>
                        <input type="number" name="points" class="form-control" value="<?php echo $question['points']; ?>" min="1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Type</label>
                        <select name="type" id="type" class="form-select">
                            <option value="qcm" <?php echo $question['type'] === 'qcm' ? 'selected' : ''; ?>>QCM</option>
                            <option value="vrai_faux" <?php echo $question['type'] === 'vrai_faux' ? 'selected' : ''; ?>>Vrai / Faux</option>
                            <option value="reponse_courte" <?php echo $question['type'] === 'reponse_courte' ? 'selected' : ''; ?>>Réponse Courte</option>
                            <option value="texte_libre" <?php echo $question['type'] === 'texte_libre' ? 'selected' : ''; ?>>Texte Libre</option>
                        </select>
                    </div>
                </div>

                <div id="answers-section" class="mb-5 p-4 bg-light rounded shadow-sm">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                        <h5 class="fw-bold mb-0">Réponses</h5>
                        <button type="button" id="add-answer-btn" class="btn btn-sm btn-outline-primary">+ Ajouter un choix</button>
                    </div>
                    
                    <div id="answers-container" class="vstack gap-3">
                        <!-- JS renders inputs here -->
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="edit_questions.php?quiz_id=<?php echo $quiz_id; ?>" class="btn btn-light px-4">Annuler</a>
                    <button type="submit" class="btn btn-primary btn-lg px-5 shadow">Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Pass existing data to JS
const initialType = "<?php echo $question['type']; ?>";
const initialAnswers = <?php echo json_encode($reponses); ?>;
</script>
<script src="assets/js/quiz-editor.js"></script>

<script>
// Override or extend quiz-editor.js behavior for pre-filling
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const answersContainer = document.getElementById('answers-container');
    const addAnswerBtn = document.getElementById('add-answer-btn');

    // We reuse the functions from quiz-editor.js but we need to pre-fill
    // Since quiz-editor.js might have already initialized, we clear and re-render with data
    
    function prefillAnswers() {
        const type = typeSelect.value;
        answersContainer.innerHTML = '';
        
        if (type === 'vrai_faux') {
            addAnswerBtn.style.display = 'none';
            // Find which one is correct
            let vraiCorrect = initialAnswers.find(a => a.reponse === 'Vrai' && a.est_correcte == 1);
            let fauxCorrect = initialAnswers.find(a => a.reponse === 'Faux' && a.est_correcte == 1);
            
            addFixedAnswer('Vrai', vraiCorrect ? true : false, 0);
            addFixedAnswer('Faux', fauxCorrect ? true : false, 1);
        } else if (type === 'qcm' || type === 'reponse_courte') {
            addAnswerBtn.style.display = 'inline-block';
            if (initialAnswers.length > 0 && initialType === type) {
                initialAnswers.forEach((ans, idx) => {
                    addAnswerFieldWithData(ans.reponse, ans.est_correcte == 1, idx);
                });
            } else {
                // Fallback to defaults if type changed
                addAnswerField();
                addAnswerField();
            }
        } else if (type === 'texte_libre') {
            addAnswerBtn.style.display = 'none';
            answersContainer.innerHTML = '<p class="text-muted">Réponse libre (correction manuelle ou par mot-clé simple).</p>';
        }
    }

    function addAnswerFieldWithData(text, isCorrect, index) {
        const div = document.createElement('div');
        div.className = 'answer-row d-flex gap-2 mb-3 align-items-center bg-white p-2 rounded border';
        
        div.innerHTML = `
            <input type="text" name="reponses[${index}][text]" class="form-control" value="${text.replace(/"/g, '&quot;')}" placeholder="Réponse ${index + 1}" required style="flex: 1;">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="reponses[${index}][correct]" value="1" ${isCorrect ? 'checked' : ''} id="check_${index}">
                <label class="form-check-label small fw-bold text-nowrap" for="check_${index}">Correcte ?</label>
            </div>
            <button type="button" class="btn btn-outline-danger btn-sm remove-answer" style="padding: 4px 8px;"><i class="fas fa-times"></i></button>
        `;
        answersContainer.appendChild(div);
        div.querySelector('.remove-answer').addEventListener('click', () => div.remove());
    }

    function addFixedAnswer(text, isCorrect, index) {
        const div = document.createElement('div');
        div.className = 'answer-row bg-white p-3 rounded border mb-2';
        div.innerHTML = `
            <input type="hidden" name="reponses[${index}][text]" value="${text}">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="vrai_faux_selection" value="${index}" ${isCorrect ? 'checked' : ''} id="radio_${index}" style="transform: scale(1.2);">
                <label class="form-check-label ms-2 fw-bold" for="radio_${index}">${text}</label>
            </div>
        `;
        answersContainer.appendChild(div);
    }

    // Replace the default renderAnswerInputs from quiz-editor.js if we are in edit mode
    // Actually, we'll just run our prefill now
    setTimeout(prefillAnswers, 50); // Small delay to ensure quiz-editor.js is loaded
    
    // Also re-attach the type change listener for manual changes
    typeSelect.addEventListener('change', prefillAnswers);
    
    // Update the add field button for manual additions
    addAnswerBtn.onclick = function() {
        const idx = answersContainer.children.length;
        addAnswerFieldWithData('', false, idx);
    };
});
</script>

<?php require_once 'includes/footer.php'; ?>
