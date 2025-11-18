<?php
// functions.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Vérifie si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Vérifie si l'utilisateur a un rôle spécifique
function hasRole($role) {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

// Restreint l'accès à une page en fonction du rôle de l'utilisateur
function restrictAccess($requiredRole, $redirectTo = 'login.php') {
    if (!isLoggedIn() || !hasRole($requiredRole)) {
        header("Location: $redirectTo");
        exit;
    }
}

// Nettoie les données d'entrée pour éviter les attaques XSS
function sanitizeInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Valide une adresse email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Récupère les offres d'emploi avec des filtres
function getJobs($pdo, $search = '', $location = '', $contract_type = '', $sort_by = 'created_at DESC') {
    $sql = "SELECT * FROM jobs WHERE status = 'published'";
    $params = [];

    if ($search) {
        $search = '%' . sanitizeInput($search) . '%';
        $sql .= " AND (title LIKE :search OR location LIKE :search OR company LIKE :search)";
        $params['search'] = $search;
    }

    if ($location) {
        $location = '%' . sanitizeInput($location) . '%';
        $sql .= " AND location LIKE :location";
        $params['location'] = $location;
    }

    if ($contract_type) {
        $sql .= " AND contract_type = :contract_type";
        $params['contract_type'] = sanitizeInput($contract_type);
    }

    $sql .= " ORDER BY " . ($sort_by === 'created_at ASC' ? 'created_at ASC' : 'created_at DESC');

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Récupère une offre d'emploi par son ID
function getJobById($pdo, $jobId) {
    $sql = "SELECT * FROM jobs WHERE id = :id AND status = 'published'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $jobId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Vérifie si un candidat a déjà postulé à une offre
function hasApplied($pdo, $jobId, $candidateId) {
    $sql = "SELECT COUNT(*) FROM applications WHERE job_id = :job_id AND candidate_id = :candidate_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['job_id' => $jobId, 'candidate_id' => $candidateId]);
    return $stmt->fetchColumn() > 0;
}

// Affiche un message de succès ou d'erreur
function displayMessage($message, $type = 'success') {
    return "<p class='text-$type'>$message</p>";
}

// Déconnecte l'utilisateur
function logout() {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

// Récupère un utilisateur par son ID, incluant le champ company_name
function getUserById($pdo, $userId) {
    $sql = "SELECT id, username, email, role, phone_number, default_cv_path, company_name FROM users WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $userId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Récupère le statut de confirmation d'un paiement
function getPaymentConfirmationStatus($pdo, $paymentId) {
    $sql = "SELECT status FROM payment_confirmations WHERE payment_id = :payment_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['payment_id' => $paymentId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['status'] : 'pending';
}

// Gère l'upload d'un CV
function uploadCV($file, $candidateId, $jobId = null) {
    $uploadDir = 'uploads/';
    $allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Erreur lors de l\'upload du fichier.'];
    }

    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'Le fichier est trop volumineux. Taille maximale : 5MB.'];
    }

    $fileType = mime_content_type($file['tmp_name']);
    if (!in_array($fileType, $allowedTypes)) {
        return ['success' => false, 'message' => 'Type de fichier non autorisé. Seuls PDF, DOC, et DOCX sont acceptés.'];
    }

    $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = 'cv_' . $candidateId . '_' . ($jobId ? $jobId . '_' : '') . time() . '.' . $fileExt;
    $filePath = $uploadDir . $fileName;

    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        return ['success' => true, 'path' => $filePath];
    } else {
        return ['success' => false, 'message' => 'Erreur lors de l\'enregistrement du fichier.'];
    }
}
?>