<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            if ($user['role'] === 'user') {
                header("Location: ../student-dashboard.php");
            } elseif ($user['role'] === 'teacher') {
                header("Location: ../teacher-quizzes.php");
            } else {
                header("Location: ../dashboard.php");
            }
            exit();
        } else {
            $error = "Email ou mot de passe incorrect.";
        }
    }
}
require_once '../includes/header.php'; 
?>

<div class="d-flex align-items-center justify-content-center min-vh-100 bg-light py-5">
    <div class="card shadow-lg border-0" style="max-width: 450px; width: 100%;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary">Connexion</h2>
                <p class="text-muted">Heureux de vous revoir !</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <div><?php echo htmlspecialchars($error); ?></div>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label fw-bold">Email</label>
                    <input type="email" id="email" name="email" class="form-control form-control-lg" placeholder="exemple@email.com" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-bold">Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control form-control-lg" placeholder="••••••••" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">Se connecter</button>
                </div>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted">Pas encore de compte ? <a href="register.php" class="text-decoration-none fw-bold">Créer un compte</a></p>
                <a href="../index.php" class="text-muted small text-decoration-none"><i class="fas fa-arrow-left me-1"></i> Retour à l'accueil</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
