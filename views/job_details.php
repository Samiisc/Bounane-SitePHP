<?php
// job_details.php
session_start();
require_once 'config.php';
require_once 'functions.php';

$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$job = getJobById($pdo, $job_id);

if (!$job) {
    header("Location: index.php");
    exit;
}

$has_applied = false;
if (isLoggedIn() && hasRole('candidate')) {
    $candidate_id = $_SESSION['user_id'];
    $has_applied = hasApplied($pdo, $job_id, $candidate_id);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['apply'])) {
    if (!isLoggedIn() || !hasRole('candidate')) {
        header("Location: login.php?redirect=" . urlencode("job_details.php?id=$job_id"));
        exit;
    }

    $candidate_id = $_SESSION['user_id'];
    $cover_letter = sanitizeInput($_POST['cover_letter']);
    $phone_number = sanitizeInput($_POST['phone_number']);
    $cv_path = null;

    // Validation des champs obligatoires
    if (empty($cover_letter)) {
        $error = "La lettre de motivation est obligatoire.";
    } elseif (empty($phone_number) || !preg_match('/^\+?[0-9\s\-]{7,20}$/', $phone_number)) {
        $error = "Un numéro de téléphone valide est obligatoire (ex. +221 77 123 45 67).";
    } elseif (isset($_FILES['cv']) && $_FILES['cv']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload_result = uploadCV($_FILES['cv'], $candidate_id, $job_id);
        if ($upload_result['success']) {
            $cv_path = $upload_result['path'];
        } else {
            $error = $upload_result['message'];
        }
    } else {
        $user = getUserById($pdo, $candidate_id);
        $cv_path = $user['default_cv_path'];
        if (!$cv_path) {
            $error = "Un CV est obligatoire. Veuillez en télécharger un ou définir un CV par défaut dans votre profil.";
        }
    }

    if (!isset($error)) {
        $sql = "INSERT INTO applications (job_id, candidate_id, cover_letter, cv_path, phone_number, created_at) 
                VALUES (:job_id, :candidate_id, :cover_letter, :cv_path, :phone_number, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'job_id' => $job_id,
            'candidate_id' => $candidate_id,
            'cover_letter' => $cover_letter,
            'cv_path' => $cv_path,
            'phone_number' => $phone_number
        ]);
        $success = "Candidature soumise avec succès.";
        $has_applied = true;
    }
}

$redirect_url = "job_details.php?id=$job_id";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'offre - Job Board</title>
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
        <h2><?php echo htmlspecialchars($job['title']); ?></h2>
        <div class="card">
            <div class="card-body">
                <p><strong>Entreprise :</strong> <?php echo htmlspecialchars($job['company']); ?></p>
                <p><strong>Lieu :</strong> <?php echo htmlspecialchars($job['location']); ?></p>
                <p><strong>Salaire :</strong> <?php echo $job['salary'] ? number_format($job['salary'], 2, ',', ' ') . ' FCFA' : 'Non spécifié'; ?></p>
                <p><strong>Type de contrat :</strong> <?php echo htmlspecialchars($job['contract_type']); ?></p>
                <p><strong>Description :</strong></p>
                <p><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
                <p><strong>Publié le :</strong> <?php echo date('d/m/Y', strtotime($job['created_at'])); ?></p>

                <?php if (isLoggedIn() && hasRole('candidate')): ?>
                    <?php if ($has_applied): ?>
                        <p class="text-success">Vous avez déjà postulé à cette offre.</p>
                    <?php else: ?>
                        <h3>Postuler à cette offre</h3>
                        <?php if (isset($success)): ?>
                            <p class="text-success"><?php echo htmlspecialchars($success); ?></p>
                        <?php endif; ?>
                        <?php if (isset($error)): ?>
                            <p class="text-danger"><?php echo htmlspecialchars($error); ?></p>
                        <?php endif; ?>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="cover_letter">Lettre de motivation <span class="text-danger">*</span></label>
                                <textarea name="cover_letter" id="cover_letter" class="form-control" rows="5" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="phone_number">Numéro de téléphone <span class="text-danger">*</span></label>
                                <input type="text" name="phone_number" id="phone_number" class="form-control" placeholder="Ex. +221 77 123 45 67" pattern="\+?[0-9\s\-]{7,20}" title="Entrez un numéro de téléphone valide (ex. +221 77 123 45 67)" required>
                            </div>
                            <div class="form-group">
                                <label for="cv">CV (PDF, DOC, DOCX - Max 5MB) <span class="text-danger">*</span></label>
                                <input type="file" name="cv" id="cv" class="form-control-file" required>
                            </div>
                            <button type="submit" name="apply" class="btn btn-primary">Postuler</button>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <p><a href="login.php?redirect=<?php echo urlencode($redirect_url); ?>" class="btn btn-primary">Connectez-vous pour postuler</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="scripts.js"></script>
</body>
</html>