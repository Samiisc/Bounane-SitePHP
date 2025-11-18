<?php
// employer_dashboard.php
session_start();
require_once 'config.php';
require_once 'functions.php';

restrictAccess('employer');

$employer_id = $_SESSION['user_id'];

// Gestion de la suppression d'une offre
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_job'])) {
    $job_id = (int)$_POST['job_id'];
    // Vérifier que l'offre appartient bien à l'employeur
    $sql = "SELECT id FROM jobs WHERE id = :id AND employer_id = :employer_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $job_id, 'employer_id' => $employer_id]);
    if ($stmt->fetch()) {
        // Supprimer les candidatures associées
        $sql = "DELETE FROM applications WHERE job_id = :job_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['job_id' => $job_id]);

        // Supprimer le paiement associé (s'il existe)
        $sql = "DELETE FROM payments WHERE job_id = :job_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['job_id' => $job_id]);

        // Supprimer l'offre
        $sql = "DELETE FROM jobs WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $job_id]);

        $_SESSION['success'] = "Offre supprimée avec succès.";
    } else {
        $_SESSION['error'] = "Offre introuvable ou non autorisée.";
    }
    header("Location: employer_dashboard.php");
    exit;
}

// Gestion du formulaire "Publier une nouvelle offre"
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['post_job'])) {
    // Stocker les données du formulaire dans la session
    $_SESSION['pending_job'] = [
        'employer_id' => $employer_id,
        'title' => sanitizeInput($_POST['title']),
        'description' => sanitizeInput($_POST['description']),
        'location' => sanitizeInput($_POST['location']),
        'company' => sanitizeInput($_POST['company']),
        'contract_type' => sanitizeInput($_POST['contract_type']),
        'salary' => !empty($_POST['salary']) ? (float)$_POST['salary'] : null
    ];
    // Rediriger vers payment.php pour afficher les instructions de paiement
    header("Location: payment.php");
    exit;
}

// Filtres pour les offres
$job_status_filter = isset($_GET['job_status']) ? $_GET['job_status'] : '';
$sql = "SELECT * FROM jobs WHERE employer_id = :employer_id";
if ($job_status_filter) {
    $sql .= " AND status = :status";
}
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$params = ['employer_id' => $employer_id];
if ($job_status_filter) {
    $params['status'] = $job_status_filter;
}
$stmt->execute($params);
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer toutes les offres pour le menu déroulant des candidatures
$sql = "SELECT id, title FROM jobs WHERE employer_id = :employer_id AND status = 'published'";
$stmt = $pdo->prepare($sql);
$stmt->execute(['employer_id' => $employer_id]);
$all_jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Filtres pour les candidatures
$job_id_filter = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;
$application_sort_by = isset($_GET['application_sort_by']) ? $_GET['application_sort_by'] : 'created_at DESC';

$sql = "SELECT a.*, j.title, u.username, u.email 
        FROM applications a 
        JOIN jobs j ON a.job_id = j.id 
        JOIN users u ON a.candidate_id = u.id 
        WHERE j.employer_id = :employer_id AND j.status = 'published'";
$params = ['employer_id' => $employer_id];

if ($job_id_filter) {
    $sql .= " AND a.job_id = :job_id";
    $params['job_id'] = $job_id_filter;
}

$sql .= " ORDER BY a." . ($application_sort_by === 'created_at ASC' ? 'created_at ASC' : 'created_at DESC');
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les messages de succès ou d'erreur
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

if (isset($_SESSION['payment_success'])) {
    $success = $_SESSION['payment_success'];
    unset($_SESSION['payment_success']);
}

if (isset($_SESSION['payment_error'])) {
    $error = $_SESSION['payment_error'];
    unset($_SESSION['payment_error']);
}

// Construire l'URL de redirection pour la connexion
$redirect_url = "employer_dashboard.php";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Employeur</title>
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
        <h2>Tableau de bord - Employeur</h2>

        <?php if (isset($success)): ?>
            <p class="text-success"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <p class="text-danger"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-body">
                <h3>Publier une nouvelle offre (Paiement requis : 1000 FCFA)</h3>
                <form method="POST" action="payment.php">
                    <input type="hidden" name="post_job" value="1">
                    <input type="hidden" name="employer_id" value="<?php echo $employer_id; ?>">
                    <div class="form-group">
                        <label for="title">Titre</label>
                        <input type="text" name="title" id="title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="location">Lieu</label>
                        <input type="text" name="location" id="location" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="company">Entreprise</label>
                        <input type="text" name="company" id="company" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="salary">Salaire (FCFA)</label>
                        <input type="number" name="salary" id="salary" class="form-control" step="0.01" min="0" placeholder="Ex. 500000.00">
                    </div>
                    <div class="form-group">
                        <label for="contract_type">Type de contrat</label>
                        <select name="contract_type" id="contract_type" class="form-control" required>
                            <option value="CDI">CDI</option>
                            <option value="CDD">CDD</option>
                            <option value="Stage">Stage</option>
                            <option value="Freelance">Freelance</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Payer et publier</button>
                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h3>Vos offres</h3>
                <form method="GET" class="mb-3">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <select name="job_status" class="form-control">
                                    <option value="">Tous les statuts</option>
                                    <option value="pending" <?php echo $job_status_filter === 'pending' ? 'selected' : ''; ?>>En attente</option>
                                    <option value="published" <?php echo $job_status_filter === 'published' ? 'selected' : ''; ?>>Publiée</option>
                                    <option value="rejected" <?php echo $job_status_filter === 'rejected' ? 'selected' : ''; ?>>Rejetée</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary btn-block">Filtrer</button>
                        </div>
                    </div>
                </form>
                <?php if (empty($jobs)): ?>
                    <p>Aucune offre pour le moment.</p>
                <?php else: ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Entreprise</th>
                                <th>Lieu</th>
                                <th>Salaire (FCFA)</th>
                                <th>Type de contrat</th>
                                <th>Date de publication</th>
                                <th>Statut de l'offre</th>
                                <th>Statut du paiement</th>
                                <th>Candidatures</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jobs as $job): ?>
                                <?php
                                $sql = "SELECT COUNT(*) FROM applications WHERE job_id = :job_id";
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute(['job_id' => $job['id']]);
                                $application_count = $stmt->fetchColumn();

                                $sql = "SELECT id FROM payments WHERE job_id = :job_id";
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute(['job_id' => $job['id']]);
                                $payment = $stmt->fetch(PDO::FETCH_ASSOC);
                                $payment_status = $payment ? getPaymentConfirmationStatus($pdo, $payment['id']) : 'N/A';

                                $payment_status_text = $payment_status === 'pending' ? 'En attente de confirmation' : ($payment_status === 'confirmed' ? 'Confirmé' : 'Rejeté');
                                $job_status_text = $job['status'] === 'pending' ? 'En attente' : ($job['status'] === 'published' ? 'Publiée' : 'Rejetée');
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($job['title']); ?></td>
                                    <td><?php echo htmlspecialchars($job['company']); ?></td>
                                    <td><?php echo htmlspecialchars($job['location']); ?></td>
                                    <td><?php echo $job['salary'] ? number_format($job['salary'], 2, ',', ' ') : 'Non spécifié'; ?></td>
                                    <td><?php echo htmlspecialchars($job['contract_type']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($job['created_at'])); ?></td>
                                    <td><?php echo $job_status_text; ?></td>
                                    <td><?php echo $payment_status_text; ?></td>
                                    <td><?php echo $application_count; ?> candidature(s)</td>
                                    <td>
                                        <a href="edit_job.php?id=<?php echo $job['id']; ?>" class="btn btn-sm btn-warning">Modifier</a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette offre ?');">
                                            <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                                            <input type="hidden" name="delete_job" value="1">
                                            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h3>Candidatures reçues</h3>
                <form method="GET" class="mb-3">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <select name="job_id" class="form-control">
                                    <option value="">Toutes les offres</option>
                                    <?php foreach ($all_jobs as $job): ?>
                                        <option value="<?php echo $job['id']; ?>" <?php echo $job_id_filter == $job['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($job['title']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <select name="application_sort_by" class="form-control">
                                    <option value="created_at DESC" <?php echo $application_sort_by === 'created_at DESC' ? 'selected' : ''; ?>>Plus récent</option>
                                    <option value="created_at ASC" <?php echo $application_sort_by === 'created_at ASC' ? 'selected' : ''; ?>>Plus ancien</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary btn-block">Filtrer</button>
                        </div>
                    </div>
                </form>
                <?php if (empty($applications)): ?>
                    <p>Aucune candidature reçue pour le moment.</p>
                <?php else: ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Offre</th>
                                <th>Candidat</th>
                                <th>Email</th>
                                <th>Numéro de téléphone</th>
                                <th>Lettre de motivation</th>
                                <th>CV</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($app['title']); ?></td>
                                    <td><?php echo htmlspecialchars($app['username']); ?></td>
                                    <td><?php echo htmlspecialchars($app['email']); ?></td>
                                    <td><?php echo htmlspecialchars($app['phone_number']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($app['cover_letter'], 0, 50)) . '...'; ?></td>
                                    <td>
                                        <?php if ($app['cv_path']): ?>
                                            <a href="<?php echo htmlspecialchars($app['cv_path']); ?>" download class="btn btn-sm btn-primary">Télécharger CV</a>
                                        <?php else: ?>
                                            Aucun CV
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($app['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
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