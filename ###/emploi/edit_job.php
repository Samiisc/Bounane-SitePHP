<?php
// edit_job.php
session_start();
require_once 'config.php';
require_once 'functions.php';

restrictAccess('employer');

$employer_id = $_SESSION['user_id'];
$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Récupérer l'offre à modifier
$sql = "SELECT * FROM jobs WHERE id = :id AND employer_id = :employer_id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $job_id, 'employer_id' => $employer_id]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$job) {
    $_SESSION['error'] = "Offre introuvable ou non autorisée.";
    header("Location: employer_dashboard.php");
    exit;
}

// Gestion de la modification
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $location = sanitizeInput($_POST['location']);
    $company = sanitizeInput($_POST['company']);
    $contract_type = sanitizeInput($_POST['contract_type']);
    $salary = !empty($_POST['salary']) ? (float)$_POST['salary'] : null;

    // Validation
    if (empty($title) || empty($description) || empty($location) || empty($company) || empty($contract_type)) {
        $error = "Tous les champs sont requis.";
    } else {
        $sql = "UPDATE jobs SET title = :title, description = :description, location = :location, 
                company = :company, contract_type = :contract_type, salary = :salary 
                WHERE id = :id AND employer_id = :employer_id";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'location' => $location,
                'company' => $company,
                'contract_type' => $contract_type,
                'salary' => $salary,
                'id' => $job_id,
                'employer_id' => $employer_id
            ]);
            $_SESSION['success'] = "Offre mise à jour avec succès.";
            header("Location: employer_dashboard.php");
            exit;
        } catch (PDOException $e) {
            $error = "Erreur lors de la mise à jour : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une offre</title>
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
                <li class="nav-item">
                    <a class="nav-link" href="employer_dashboard.php">Tableau de bord</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Déconnexion</a>
                </li>
            </ul>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Modifier l'offre</h2>

        <?php if (isset($error)): ?>
            <p class="text-danger"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="form-group">
                        <label for="title">Titre</label>
                        <input type="text" name="title" id="title" class="form-control" value="<?php echo htmlspecialchars($job['title']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control" required><?php echo htmlspecialchars($job['description']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="location">Lieu</label>
                        <input type="text" name="location" id="location" class="form-control" value="<?php echo htmlspecialchars($job['location']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="company">Entreprise</label>
                        <input type="text" name="company" id="company" class="form-control" value="<?php echo htmlspecialchars($job['company']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="salary">Salaire (FCFA)</label>
                        <input type="number" name="salary" id="salary" class="form-control" step="0.01" min="0" 
                               value="<?php echo $job['salary'] ? number_format($job['salary'], 2, '.', '') : ''; ?>" 
                               placeholder="Ex. 500000.00">
                    </div>
                    <div class="form-group">
                        <label for="contract_type">Type de contrat</label>
                        <select name="contract_type" id="contract_type" class="form-control" required>
                            <option value="CDI" <?php echo $job['contract_type'] === 'CDI' ? 'selected' : ''; ?>>CDI</option>
                            <option value="CDD" <?php echo $job['contract_type'] === 'CDD' ? 'selected' : ''; ?>>CDD</option>
                            <option value="Stage" <?php echo $job['contract_type'] === 'Stage' ? 'selected' : ''; ?>>Stage</option>
                            <option value="Freelance" <?php echo $job['contract_type'] === 'Freelance' ? 'selected' : ''; ?>>Freelance</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="employer_dashboard.php" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="scripts.js"></script>
</body>
</html>