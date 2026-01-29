<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$quiz_id = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : 0;

// Verify ownership
$stmt = $pdo->prepare("SELECT * FROM quiz WHERE id = ? AND user_id = ?");
$stmt->execute([$quiz_id, $_SESSION['user_id']]);
$quiz = $stmt->fetch();

if (!$quiz) {
    die("Quiz introuvable.");
}

$message = '';
if (isset($_GET['msg']) && $_GET['msg'] === 'updated') {
    $message = "Question mise à jour !";
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_question'])) {
        $q_id = (int)$_POST['delete_question'];
        $pdo->prepare("DELETE FROM questions WHERE id = ? AND quiz_id = ?")->execute([$q_id, $quiz_id]);
        $message = "Question supprimée.";
    } else {
        $question_text = $_POST['question'];
        $type = $_POST['type'];
        $points = (int)$_POST['points'];
        
        $pdo->beginTransaction();
        try {
            $sql = "INSERT INTO questions (quiz_id, question, type, points) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$quiz_id, $question_text, $type, $points]);
            $question_id = $pdo->lastInsertId();

            if ($type === 'vrai_faux') {
                $selectedIndex = $_POST['vrai_faux_selection'] ?? 0;
                $answers = [['text' => 'Vrai', 'correct' => ($selectedIndex == 0)], ['text' => 'Faux', 'correct' => ($selectedIndex == 1)]];
                foreach ($answers as $ans) {
                    $pdo->prepare("INSERT INTO reponses (question_id, reponse, est_correcte) VALUES (?, ?, ?)")->execute([$question_id, $ans['text'], $ans['correct'] ? 1 : 0]);
                }
            } elseif (isset($_POST['reponses'])) {
                foreach ($_POST['reponses'] as $ans) {
                    $is_correct = isset($ans['correct']) ? 1 : 0;
                    $pdo->prepare("INSERT INTO reponses (question_id, reponse, est_correcte) VALUES (?, ?, ?)")->execute([$question_id, $ans['text'], $is_correct]);
                }
            }
            $pdo->commit();
            $message = "Question ajoutée !";
        } catch (Exception $e) { $pdo->rollBack(); $message = "Erreur: " . $e->getMessage(); }
    }
}

$questions_stmt = $pdo->prepare("SELECT q.*, (SELECT COUNT(*) FROM reponses r WHERE r.question_id = q.id) as num_answers FROM questions q WHERE quiz_id = ? ORDER BY id ASC");
$questions_stmt->execute([$quiz_id]);
$questions = $questions_stmt->fetchAll();
require_once 'includes/header.php'; 
?>

<div class="container py-5">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <?php $back_url = ($_SESSION['role'] === 'teacher') ? "teacher-quizzes.php" : "dashboard.php"; ?>
        <a href="<?php echo $back_url; ?>" class="text-decoration-none text-muted"><i class="fas fa-arrow-left me-1"></i> Retour</a>
        <a href="play_quiz.php?id=<?php echo $quiz_id; ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3"><i class="fas fa-eye me-1"></i> Prévisualiser</a>
    </div>

    <div class="mb-4 pb-3 border-bottom">
        <h2 class="fw-bold h3 mb-0">Quiz : <span class="text-primary"><?php echo htmlspecialchars($quiz['titre']); ?></span></h2>
    </div>

    <?php if($message): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <h5 class="fw-bold mb-3 text-secondary">Questions</h5>
            <?php if (empty($questions)): ?>
                <div class="card p-5 text-center border-0 shadow-sm rounded-4">
                    <p class="text-muted mb-0">Aucune question.</p>
                </div>
            <?php else: ?>
                <div class="vstack gap-3">
                    <?php foreach($questions as $index => $q): ?>
                        <div class="card border-0 shadow-sm rounded-4" id="q_card_<?php echo $q['id']; ?>">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width:30px; height:30px;"><?php echo $index + 1; ?></span>
                                        <h6 class="fw-bold mb-0 text-truncate" style="max-width: 400px;"><?php echo htmlspecialchars($q['question']); ?></h6>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="edit_single_question.php?question_id=<?php echo $q['id']; ?>&quiz_id=<?php echo $quiz_id; ?>" class="btn btn-sm btn-light rounded-circle shadow-sm" style="width:32px; height:32px; padding:0; display:flex; align-items:center; justify-content:center;">
                                            <i class="fas fa-pen text-primary" style="font-size:0.8rem;"></i>
                                        </a>
                                        <form method="POST" onsubmit="return confirm('Supprimer ?');">
                                            <input type="hidden" name="delete_question" value="<?php echo $q['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-light rounded-circle shadow-sm" style="width:32px; height:32px; padding:0; display:flex; align-items:center; justify-content:center;"><i class="fas fa-trash text-danger" style="font-size:0.8rem;"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 text-primary">Ajouter une question</h5>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Libellé</label>
                            <textarea name="question" class="form-control rounded-3" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Type</label>
                            <select name="type" id="type" class="form-select rounded-3">
                                <option value="qcm">QCM</option>
                                <option value="vrai_faux">Vrai / Faux</option>
                                <option value="reponse_courte">Réponse Courte</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Points</label>
                            <input type="number" name="points" class="form-control rounded-3" value="1" min="1" required>
                        </div>
                        <div id="answers-section" class="mb-4 p-3 bg-light rounded-3 bg-opacity-50">
                            <div id="answers-container" class="vstack gap-2"></div>
                            <button type="button" id="add-answer-btn" class="btn btn-sm btn-link text-primary mt-2 p-0">+ Ajouter un choix</button>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold shadow-sm py-2">Enregistrer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Settings (Minimalized) -->
<button class="btn btn-sm btn-link position-fixed bottom-0 end-0 m-3 text-muted" data-bs-toggle="modal" data-bs-target="#quizSettingsModal"><i class="fas fa-cog"></i></button>

<div class="modal fade" id="quizSettingsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="update_quiz_settings.php" method="POST">
                <input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">
                <div class="modal-header border-bottom-0 p-4 pb-0">
                    <h5 class="modal-title fw-bold">Réglages</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3"><label class="form-label fw-bold">Titre</label><input type="text" name="titre" class="form-control rounded-3" value="<?php echo htmlspecialchars($quiz['titre']); ?>" required></div>
                    <div class="row g-2">
                        <div class="col-6"><label class="form-label fw-bold small">Temps (min)</label><input type="number" name="temps_limite" class="form-control rounded-3" value="<?php echo $quiz['temps_limite']; ?>"></div>
                        <div class="col-6"><label class="form-label fw-bold small">Statut</label><select name="statut" class="form-select rounded-3"><option value="brouillon" <?php echo $quiz['statut'] == 'brouillon' ? 'selected' : ''; ?>>Brouillon</option><option value="public" <?php echo $quiz['statut'] == 'public' ? 'selected' : ''; ?>>Public</option></select></div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 p-4 pt-0">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill shadow-sm">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="assets/js/quiz-editor.js"></script>
<?php require_once 'includes/footer.php'; ?>
