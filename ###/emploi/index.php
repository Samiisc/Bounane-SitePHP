<?php
// index.php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Filtres
$search = isset($_GET['search']) ? $_GET['search'] : '';
$location = isset($_GET['location']) ? $_GET['location'] : '';
$contract_type = isset($_GET['contract_type']) ? $_GET['contract_type'] : '';
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'created_at DESC';

// Récupérer les offres avec les filtres
$jobs = getJobs($pdo, $search, $location, $contract_type, $sort_by);

// Construire l'URL de redirection pour la connexion
$redirect_url = "index.php";
if (!empty($search)) $redirect_url .= "?search=" . urlencode($search);
if (!empty($location)) $redirect_url .= (strpos($redirect_url, '?') !== false ? '&' : '?') . "location=" . urlencode($location);
if (!empty($contract_type)) $redirect_url .= (strpos($redirect_url, '?') !== false ? '&' : '?') . "contract_type=" . urlencode($contract_type);
if (!empty($sort_by)) $redirect_url .= (strpos($redirect_url, '?') !== false ? '&' : '?') . "sort_by=" . urlencode($sort_by);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Board - Offres d'emploi</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="emplois-style.css">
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
        <h2>Offres d'emploi</h2>
        <form method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher une offre..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-3">
                    <input type="text" name="location" class="form-control" placeholder="Lieu..." value="<?php echo htmlspecialchars($location); ?>">
                </div>
                <div class="col-md-2">
                    <select name="contract_type" class="form-control">
                        <option value="">Type de contrat</option>
                        <option value="CDI" <?php echo $contract_type === 'CDI' ? 'selected' : ''; ?>>CDI</option>
                        <option value="CDD" <?php echo $contract_type === 'CDD' ? 'selected' : ''; ?>>CDD</option>
                        <option value="Stage" <?php echo $contract_type === 'Stage' ? 'selected' : ''; ?>>Stage</option>
                        <option value="Freelance" <?php echo $contract_type === 'Freelance' ? 'selected' : ''; ?>>Freelance</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort_by" class="form-control">
                        <option value="created_at DESC" <?php echo $sort_by === 'created_at DESC' ? 'selected' : ''; ?>>Plus récent</option>
                        <option value="created_at ASC" <?php echo $sort_by === 'created_at ASC' ? 'selected' : ''; ?>>Plus ancien</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-block">Filtrer</button>
                </div>
            </div>
        </form>

        <?php if (empty($jobs)): ?>
            <p>Aucune offre d'emploi pour le moment.</p>
        <?php else: ?>
            <div class="row">
                <?php foreach ($jobs as $job): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($job['title']); ?></h5>
                                <p class="card-text">
                                    <strong>Entreprise :</strong> <?php echo htmlspecialchars($job['company']); ?><br>
                                    <strong>Lieu :</strong> <?php echo htmlspecialchars($job['location']); ?><br>
                                    <strong>Salaire :</strong> <?php echo $job['salary'] ? number_format($job['salary'], 2, ',', ' ') . ' FCFA' : 'Non spécifié'; ?><br>
                                    <strong>Type de contrat :</strong> <?php echo htmlspecialchars($job['contract_type']); ?><br>
                                    <strong>Publié le :</strong> <?php echo date('d/m/Y', strtotime($job['created_at'])); ?>
                                </p>
                                <a href="job_details.php?id=<?php echo $job['id']; ?>" class="btn btn-primary">Voir les détails</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="scripts.js"></script>
</body>
</html>