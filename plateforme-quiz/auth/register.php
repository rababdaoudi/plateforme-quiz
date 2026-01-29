<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (empty($username) || empty($email) || empty($password)) {
        $error = "Tous les champs sont obligatoires.";
    } else {
        // Check if username exists
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = "Ce nom d'utilisateur est déjà pris.";
        } else {
            // Check if email exists
            $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = "Cet email est déjà utilisé.";
            } else {
            // Insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO utilisateurs (username, email, password, role) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$username, $email, $hashed_password, $role])) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Une erreur est survenue.";
            }
        }
    }
}
}
require_once '../includes/header.php'; 
?>

<div class="d-flex align-items-center justify-content-center min-vh-100 bg-light py-5">
    <div class="card shadow-lg border-0" style="max-width: 500px; width: 100%;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary">Inscription</h2>
                <p class="text-muted">Rejoignez la communauté FlexiReplica</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <div><?php echo htmlspecialchars($error); ?></div>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                
                <div class="mb-3">
                    <label for="username" class="form-label fw-bold">Nom d'utilisateur</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Votre nom" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-bold">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="exemple@email.com" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-bold">Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="mb-4">
                    <label for="role" class="form-label fw-bold">Je suis un(e)</label>
                    <select id="role" name="role" class="form-select">
                        <option value="user">Étudiant</option>
                        <option value="teacher">Enseignant / Formateur</option>
                        <option value="admin">Administrateur</option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">S'inscrire</button>
                </div>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted">Déjà un compte ? <a href="login.php" class="text-decoration-none fw-bold">Se connecter</a></p>
                <a href="../index.php" class="text-muted small text-decoration-none"><i class="fas fa-arrow-left me-1"></i> Retour à l'accueil</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
