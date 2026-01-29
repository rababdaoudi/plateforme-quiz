<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

$quiz_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Start Timer Session if not exists
if (!isset($_SESSION['quiz_start_time_' . $quiz_id])) {
    $_SESSION['quiz_start_time_' . $quiz_id] = time();
}

// Fetch Quiz Info
$stmt = $pdo->prepare("SELECT * FROM quiz WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

if (!$quiz) {
    die("Quiz introuvable.");
}

// Fetch Questions
$q_stmt = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ? ORDER BY ordre, id ASC");
$q_stmt->execute([$quiz_id]);
$questions = $q_stmt->fetchAll();

// Group answers by question
$questions_with_answers = [];
foreach ($questions as $q) {
    $a_stmt = $pdo->prepare("SELECT id, reponse FROM reponses WHERE question_id = ? ORDER BY RAND()");
    $a_stmt->execute([$q['id']]);
    $q['answers'] = $a_stmt->fetchAll();
    $questions_with_answers[] = $q;
}

// Shuffle questions if enabled
if (($quiz['melanger_questions'] ?? false)) {
    shuffle($questions_with_answers);
}

// Determine is feedback immediate
$immediate_feedback = (($quiz['feedback_mode'] ?? null) === 'immediat');
?>

<div class="container py-5">
    
    <!-- Quiz Header -->
    <div class="card border-0 shadow-sm mb-5 overflow-hidden rounded-4">
        <div class="card-header border-0 p-4 p-md-5 text-white d-flex justify-content-between align-items-center flex-wrap gap-3" style="background: var(--primary-gradient);">
            <div>
                <h1 class="h3 fw-bold mb-1"><?php echo htmlspecialchars($quiz['titre']); ?></h1>
                <p class="mb-0 opacity-75"><?php echo htmlspecialchars($quiz['description']); ?></p>
            </div>
            <?php if($quiz['temps_limite']): ?>
                <div class="bg-white px-3 py-2 rounded-pill fw-bold shadow-sm d-flex align-items-center gap-2" style="color: #6C5DD3;">
                    <i class="fas fa-stopwatch"></i> <span id="timer">--:--</span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <form action="submit_quiz.php" method="POST" id="quiz-form">
        <input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php foreach($questions_with_answers as $index => $q): ?>
                    <div class="card border-0 shadow-sm mb-4 rounded-4 question-card" id="card_part_<?php echo $q['id']; ?>">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4 d-flex gap-3">
                                <span class="badge bg-light text-primary border">Q<?php echo $index + 1; ?></span>
                                <div><?php echo htmlspecialchars($q['question']); ?></div>
                            </h5>
                            
                            <?php if($q['media_url']): ?>
                                <img src="<?php echo htmlspecialchars($q['media_url']); ?>" class="img-fluid rounded-4 mb-3 w-100" style="max-height: 300px; object-fit: cover;">
                            <?php endif; ?>

                            <div class="vstack gap-2" id="q_container_<?php echo $q['id']; ?>">
                                <?php 
                                $type = strtolower(trim($q['type']));
                                if($type === 'qcm' || $type === 'vrai_faux'): 
                                ?>
                                    <?php if(count($q['answers']) > 0): ?>
                                        <?php foreach($q['answers'] as $ans): ?>
                                            <div class="form-check p-3 border rounded-3 hover-bg-light answer-option transition-all border-light-subtle">
                                                <input class="form-check-input ms-0 me-3 question-input" 
                                                       type="radio" 
                                                       name="q[<?php echo $q['id']; ?>]" 
                                                       value="<?php echo $ans['id']; ?>" 
                                                       id="ans_<?php echo $ans['id']; ?>" 
                                                       data-qid="<?php echo $q['id']; ?>"
                                                       style="transform: scale(1.2);">
                                                <label class="form-check-label w-100 cursor-pointer fw-medium" for="ans_<?php echo $ans['id']; ?>">
                                                    <?php echo htmlspecialchars($ans['reponse']); ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>

                                <?php elseif($type === 'reponse_courte' || $type === 'texte_libre'): ?>
                                    <textarea name="q[<?php echo $q['id']; ?>]" 
                                           class="form-control rounded-3 border-light-subtle question-input" 
                                           placeholder="Votre réponse..."
                                           rows="3"
                                           data-qid="<?php echo $q['id']; ?>"></textarea>
                                <?php endif; ?>
                            </div>

                            <?php if($immediate_feedback): ?>
                                <div class="mt-4 pt-3 border-top feedback-section text-end">
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-4 check-btn" onclick="checkAnswer(<?php echo $q['id']; ?>)">
                                        <i class="fas fa-magic me-1"></i> Vérifier
                                    </button>
                                    <div class="feedback-msg mt-3 text-start" style="display:none;"></div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="text-center mt-5 mb-5">
                    <button type="button" onclick="confirmSubmit()" class="btn btn-primary btn-lg rounded-pill px-5 py-3 fw-bold shadow-lg hover-lift">
                        Finaliser et Envoyer <i class="fas fa-paper-plane ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
const quizId = <?php echo $quiz_id; ?>;
const storageKey = `quiz_${quizId}_answers`;
const timerKey = `quiz_${quizId}_timer`;
const totalTimeMinutes = <?php echo $quiz['temps_limite'] ? $quiz['temps_limite'] : 'null'; ?>;

document.addEventListener('DOMContentLoaded', function() {
    // 1. Restore Answers
    const saved = localStorage.getItem(storageKey);
    if(saved) {
        const answers = JSON.parse(saved);
        for (const [qid, val] of Object.entries(answers)) {
            const inputRadio = document.querySelector(`input[name="q[${qid}]"][value="${val}"]`);
            const inputText = document.querySelector(`textarea[name="q[${qid}]"]`);
            if (inputRadio) inputRadio.checked = true;
            if (inputText) inputText.value = val;
        }
    }

    // 2. Setup Auto-save listeners
    document.querySelectorAll('.question-input').forEach(input => {
        input.addEventListener('change', saveProgress);
        input.addEventListener('input', saveProgress);
    });

    // 3. Timer Logic
    if (totalTimeMinutes) {
        let timeRemaining = localStorage.getItem(timerKey);
        if (!timeRemaining) {
            timeRemaining = totalTimeMinutes * 60;
        } else {
            timeRemaining = parseInt(timeRemaining);
        }
        
        const timerDisplay = document.getElementById('timer');
        const interval = setInterval(() => {
            timeRemaining--;
            localStorage.setItem(timerKey, timeRemaining);
            const minutes = Math.floor(timeRemaining / 60);
            let seconds = timeRemaining % 60;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            timerDisplay.textContent = `${minutes}:${seconds}`;
            if (timeRemaining <= 0) {
                clearInterval(interval);
                alert("Temps écoulé !");
                submitQuiz();
            }
        }, 1000);
    }
});

function saveProgress() {
    const answers = {};
    const formData = new FormData(document.getElementById('quiz-form'));
    for (const [key, value] of formData.entries()) {
        const match = key.match(/q\[(\d+)\]/);
        if (match) answers[match[1]] = value;
    }
    localStorage.setItem(storageKey, JSON.stringify(answers));
}

function confirmSubmit() {
    if(confirm("Confirmer l'envoi de vos réponses ?")) submitQuiz();
}

function submitQuiz() {
    localStorage.removeItem(storageKey);
    localStorage.removeItem(timerKey);
    document.getElementById('quiz-form').submit();
}

function checkAnswer(questionId) {
    const card = document.getElementById(`card_part_${questionId}`);
    const btn = card.querySelector('.check-btn');
    const msgDiv = card.querySelector('.feedback-msg');
    let answerId = null;
    let textResponse = null;
    
    const radio = card.querySelector(`input[name="q[${questionId}]"]:checked`);
    if (radio) answerId = radio.value;
    const textInput = card.querySelector(`textarea[name="q[${questionId}]"]`);
    if (textInput) textResponse = textInput.value;

    if (!answerId && !textResponse) return alert("Répondez d'abord !");

    btn.disabled = true;
    const fd = new FormData();
    fd.append('question_id', questionId);
    if(answerId) fd.append('answer_id', answerId);
    if(textResponse) fd.append('text_response', textResponse);

    fetch('check_answer.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(data => {
        msgDiv.style.display = 'block';
        if (data.is_correct) {
            msgDiv.innerHTML = '<div class="alert alert-success border-0 shadow-sm py-2">Bonne réponse !</div>';
        } else {
            let correctText = data.correct_answer ? `<br>Réponse : ${data.correct_answer}` : '';
            msgDiv.innerHTML = `<div class="alert alert-danger border-0 shadow-sm py-2">Faux ! ${correctText}</div>`;
        }
    })
    .catch(err => { console.error(err); btn.disabled = false; });
}
</script>

<?php require_once 'includes/footer.php'; ?>
