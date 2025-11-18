<?php
// payment.php
session_start();
require_once 'config.php';
require_once 'functions.php';

restrictAccess('employer');

$employer_id = $_SESSION['user_id'];
$amount = 1000;

// Gestion de la soumission du formulaire "Publier une nouvelle offre" depuis employer_dashboard.php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['post_job'])) {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $location = sanitizeInput($_POST['location']);
    $company = sanitizeInput($_POST['company']);
    $contract_type = sanitizeInput($_POST['contract_type']);
    $salary = !empty($_POST['salary']) ? (float)$_POST['salary'] : null;

    // Validation des champs
    if (strlen($title) < 5 || strlen($description) < 20 || strlen($location) < 2 || strlen($company) < 2) {
        $_SESSION['payment_error'] = "Veuillez remplir tous les champs correctement.";
        $_SESSION['form_data'] = [
            'title' => $title,
            'description' => $description,
            'location' => $location,
            'company' => $company,
            'contract_type' => $contract_type,
            'salary' => $salary
        ];
        header("Location: employer_dashboard.php");
        exit;
    }

    // Stocker les données de l'offre dans la session au lieu de les enregistrer immédiatement
    $_SESSION['pending_job'] = [
        'employer_id' => $employer_id,
        'title' => $title,
        'description' => $description,
        'location' => $location,
        'company' => $company,
        'contract_type' => $contract_type,
        'salary' => $salary
    ];

    // Pas de redirection ici, la page payment.php va s'afficher directement
}

// Gestion de la confirmation du paiement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_payment'])) {
    if (!isset($_SESSION['pending_job'])) {
        $_SESSION['payment_error'] = "Aucune offre en attente. Veuillez remplir le formulaire à nouveau.";
        header("Location: employer_dashboard.php");
        exit;
    }

    $method = $_POST['method'];
    $pending_job = $_SESSION['pending_job'];

    // Validation de la méthode de paiement
    if (!in_array($method, ['wave', 'orange_money'])) {
        $_SESSION['payment_error'] = "Méthode de paiement invalide.";
        header("Location: payment.php");
        exit;
    }

    // Enregistrer l'offre dans la base de données
    $sql = "INSERT INTO jobs (employer_id, title, description, location, company, contract_type, salary, is_paid, status) 
            VALUES (:employer_id, :title, :description, :location, :company, :contract_type, :salary, 0, 'pending')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'employer_id' => $pending_job['employer_id'],
        'title' => $pending_job['title'],
        'description' => $pending_job['description'],
        'location' => $pending_job['location'],
        'company' => $pending_job['company'],
        'contract_type' => $pending_job['contract_type'],
        'salary' => $pending_job['salary']
    ]);
    $job_id = $pdo->lastInsertId();

    // Enregistrer le paiement
    $sql = "INSERT INTO payments (job_id, employer_id, amount, method, status) 
            VALUES (:job_id, :employer_id, :amount, :method, 'pending')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'job_id' => $job_id,
        'employer_id' => $pending_job['employer_id'],
        'amount' => $amount,
        'method' => $method
    ]);
    $payment_id = $pdo->lastInsertId();

    // Enregistrer la confirmation de paiement
    $sql = "INSERT INTO payment_confirmations (payment_id, status) 
            VALUES (:payment_id, 'pending')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['payment_id' => $payment_id]);

    // Nettoyer la session
    unset($_SESSION['pending_job']);

    // Rediriger avec un message de succès
    $_SESSION['payment_success'] = "Paiement soumis. En attente de confirmation par l'administrateur.";
    header("Location: employer_dashboard.php");
    exit;
}

// Gestion de l'annulation (optionnel, si l'utilisateur veut annuler le paiement)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cancel_payment'])) {
    unset($_SESSION['pending_job']);
    $_SESSION['payment_error'] = "Publication annulée.";
    header("Location: employer_dashboard.php");
    exit;
}

// Si aucune offre n'est en attente et que l'utilisateur accède directement à payment.php
if (!isset($_SESSION['pending_job']) && !isset($_POST['confirm_payment']) && !isset($_POST['cancel_payment'])) {
    $_SESSION['payment_error'] = "Aucune offre à payer. Veuillez créer une offre d'abord.";
    header("Location: employer_dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement</title>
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
                        <a class="nav-link" href="login.php">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Inscription</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Paiement pour publier une offre</h2>
        <?php if (isset($_SESSION['payment_error'])): ?>
            <p class="text-danger"><?php echo htmlspecialchars($_SESSION['payment_error']); ?></p>
            <?php unset($_SESSION['payment_error']); ?>
        <?php endif; ?>
        <p>Montant : 1000 FCFA</p>
        <h3>Choisissez une méthode de paiement :</h3>
        <form method="POST" action="payment.php">
            <input type="hidden" name="confirm_payment" value="1">
            <div class="form-group">
                <label>
                    <input type="radio" name="method" value="orange_money" required>
                    Orange Money
                </label>
                <p>Scannez ce QR code avec Orange Money :</p>
                <img src="orange-money-qr.jpeg" alt="Orange Money QR Code" width="200">
                <p>Code : 504552</p>
                <p>Ou composez : #144#5*504552*CODE SECRET#</p>
            </div>
            <div class="form-group">
                <label>
                    <input type="radio" name="method" value="wave" required>
                    Wave
                </label>
                <p>Scannez ce QR code avec Wave :</p>
                <img src="wave-qr.jpeg" alt="Wave QR Code" width="200">
            </div>
            <button type="submit" class="btn btn-primary">Confirmer le paiement</button>
            <button type="submit" name="cancel_payment" class="btn btn-secondary">Annuler</button>
        </form>
        <p class="mt-3"><strong>Note :</strong> Après soumission, votre paiement sera vérifié par l'administrateur avant publication de l'offre.</p>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="scripts.js"></script>
</body>
</html>