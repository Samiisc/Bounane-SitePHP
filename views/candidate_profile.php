<?php
// candidate_profile.php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Restreindre l'accès aux candidats
restrictAccess('candidate');

// Récupérer les informations de l'utilisateur
$user = getUserById($pdo, $_SESSION['user_id']);
if (!$user) {
    die("Utilisateur introuvable.");
}

// Récupérer les candidatures de l'utilisateur
$sql = "SELECT a.*, j.title, j.company, j.location, j.status AS job_status 
        FROM applications a 
        JOIN jobs j ON a.job_id = j.id 
        WHERE a.candidate_id = :candidate_id 
        ORDER BY a.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(['candidate_id' => $user['id']]);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// URL de redirection pour la page actuelle
$redirect_url = "candidate_profile.php";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Candidat</title>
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
        <h2>Mon Profil</h2>

        <div class="card">
            <div class="card-body">
                <h3>Mes Candidatures</h3>
                <?php if (empty($applications)): ?>
                    <p>Vous n'avez postulé à aucune offre pour le moment.</p>
                <?php else: ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Offre</th>
                                <th>Entreprise</th>
                                <th>Lieu</th>
                                <th>Date de candidature</th>
                                <th>Statut de l'offre</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($app['title']); ?></td>
                                    <td><?php echo htmlspecialchars($app['company']); ?></td>
                                    <td><?php echo htmlspecialchars($app['location']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($app['created_at'])); ?></td>
                                    <td>
                                        <?php
                                        $job_status = $app['job_status'];
                                        echo $job_status === 'pending' ? 'En attente' : ($job_status === 'published' ? 'Publiée' : 'Rejetée');
                                        ?>
                                    </td>
                                    <td>
                                        <a href="job_details.php?id=<?php echo $app['job_id']; ?>" class="btn btn-sm btn-primary">Voir l'offre</a>
                                    </td>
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