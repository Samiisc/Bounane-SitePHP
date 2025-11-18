<?php
session_start();
require_once 'app/App.php';
require_once 'controllers/Emplois.php';

// Initialisation de l'application
$app = new \app\App();
$controller = new \controllers\Emplois();
$controller->control($app); // Exécute la logique du contrôleur et définit les données de vue

// Récupérer les variables globales définies par Emplois.php
global $jobs, $all_jobs, $applications, $EtudesFormBillet, $success, $error, $pdo;

// Initialiser $pdo si non défini
if (!isset($pdo)) {
    $pdo = $app->getRoute()->db_get(); // Supposant que db_get() retourne une instance PDO
    if (!$pdo) {
        $app->addLogs('Erreur: db_get() a retourné null dans employer-dashboard.php', \constantes\Constantes::LOG_ERROR, __FILE__);
        $pdo = null; // Placeholder, à ajuster selon votre framework
    }
}

// Créer un objet temporaire pour $this avec EtudesFormBillet
class TempViewObject {
    public $EtudesFormBillet;
}
$tempThis = new TempViewObject();
if (isset($EtudesFormBillet) && is_object($EtudesFormBillet)) {
    $tempThis->EtudesFormBillet = $EtudesFormBillet;
} else {
    $tempThis->EtudesFormBillet = new stdClass();
    $tempThis->EtudesFormBillet->Titre = 'Dashboard Employeur'; // Valeur par défaut
}

// Inclure main.php avec le contexte de $this défini
$oldThis = isset($this) ? $this : null;
$this = $tempThis;
include 'headers/main.php';
$this = $oldThis; // Restaurer l'ancien $this après inclusion

// Fonction pour vérifier le statut de paiement (exemple)
function getPaymentConfirmationStatus($pdo, $paymentId) {
    if (!$pdo) return 'N/A';
    $sql = "SELECT status FROM payments WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $paymentId]);
    $result = $stmt->fetchColumn();
    return $result ?: 'pending';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Le contenu de main.php est déjà inclus ici -->
</head>
<body>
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
                    <input type="hidden" name="employer_id" value="<?php echo htmlspecialchars($_SESSION['user_id'] ?? ''); ?>">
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
                                    <option value="pending" <?php echo isset($job_status_filter) && $job_status_filter === 'pending' ? 'selected' : ''; ?>>En attente</option>
                                    <option value="published" <?php echo isset($job_status_filter) && $job_status_filter === 'published' ? 'selected' : ''; ?>>Publiée</option>
                                    <option value="rejected" <?php echo isset($job_status_filter) && $job_status_filter === 'rejected' ? 'selected' : ''; ?>>Rejetée</option>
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
                                $application_count = $pdo ? $pdo->query("SELECT COUNT(*) FROM applications WHERE job_id = " . $job['id'])->fetchColumn() : 0;
                                $payment = $pdo ? $pdo->query("SELECT id FROM payments WHERE job_id = " . $job['id'])->fetch(PDO::FETCH_ASSOC) : null;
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
                                        <option value="<?php echo $job['id']; ?>" <?php echo isset($job_id_filter) && $job_id_filter == $job['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($job['title']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <select name="application_sort_by" class="form-control">
                                    <option value="created_at DESC" <?php echo isset($application_sort_by) && $application_sort_by === 'created_at DESC' ? 'selected' : ''; ?>>Plus récent</option>
                                    <option value="created_at ASC" <?php echo isset($application_sort_by) && $application_sort_by === 'created_at ASC' ? 'selected' : ''; ?>>Plus ancien</option>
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

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="scripts.js"></script>
</body>
</html>