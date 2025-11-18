<?php
// login.php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Activer le débogage
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Récupérer l'URL de redirection depuis l'URL
$redirect_url = isset($_GET['redirect']) ? urldecode($_GET['redirect']) : 'index.php';
error_log("Redirect URL reçue dans login.php : " . $redirect_url);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];

    // Récupérer la redirection depuis le champ caché ou l'URL
    $redirect_url = isset($_POST['redirect']) ? $_POST['redirect'] : $redirect_url;

    if (!isValidEmail($email)) {
        $error = "Veuillez entrer un email valide.";
    } else {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            // Débogage : Vérifier les valeurs de la session
            error_log("Utilisateur connecté - ID : " . $_SESSION['user_id'] . ", Rôle : " . $_SESSION['role']);

            // Définir la redirection en fonction du rôle, sauf si une redirection spécifique est demandée
            $final_redirect = $redirect_url;
            if (hasRole('employer') && strpos($redirect_url, 'employer_dashboard.php') === false) {
                $final_redirect = 'employer_dashboard.php';
            }

            error_log("Redirection finale après connexion : " . $final_redirect);
            header("Location: " . $final_redirect);
            exit;
        } else {
            $error = "Email ou mot de passe incorrect.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="index.php">Job Board</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <?php if (isLoggedIn()): ?>
                    <?php if (hasRole('candidate')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Offres</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="candidate_profile.php">Mon Profil</a>
                        </li>
                    <?php elseif (hasRole('employer')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="employer_dashboard.php">Tableau de bord</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Déconnexion</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Offres</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php?redirect=<?php echo urlencode('employer_dashboard.php'); ?>">Ajouter une offre</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php?redirect=<?php echo urlencode($redirect_url); ?>">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Inscription</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Connexion</h2>
        <?php if (isset($error)): ?>
            <p class="text-danger"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="POST" action="login.php">
            <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect_url); ?>">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
        <p class="mt-3">Pas de compte ? <a href="register.php">Inscrivez-vous</a>.</p>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="scripts.js"></script>
</body>
</html>