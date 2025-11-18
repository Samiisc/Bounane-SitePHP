<?php
require 'functions.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$user = getCurrentUser();
$bookings = [];
$hotels = [];

if ($user['role'] === 'customer') {
    // Utilisation de la fonction getUserBookings définie dans functions.php
    $bookings = getUserBookings($user['email']);
} elseif ($user['role'] === 'partner') {
    $hotels = getPartnerHotels($user['email']);
    // Gestion des filtres
    $hotel_id = isset($_GET['hotel_id']) ? (int)$_GET['hotel_id'] : null;
    $start_date = isset($_GET['start_date']) ? trim($_GET['start_date']) : null;
    $end_date = isset($_GET['end_date']) ? trim($_GET['end_date']) : null;
    if ($start_date && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date)) {
        $start_date = null;
    }
    if ($end_date && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date)) {
        $end_date = null;
    }
    if ($start_date && $end_date && $start_date > $end_date) {
        $start_date = null;
        $end_date = null;
    }
    $bookings = getHotelBookings($user['email'], $hotel_id, $start_date, $end_date);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Hôtel Booking</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if ($user['role'] === 'partner'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="add_hotel.php">Ajouter un établissement</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link active" href="profile.php">Mon profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link">Bienvenue, <?php echo htmlspecialchars($user['name']); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Déconnexion</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container my-5">
        <h1>Mon Profil</h1>
        <h3><?php echo $user['role'] === 'partner' ? 'Tableau de bord Partenaire' : 'Mes Réservations'; ?></h3>
        
        <?php if ($user['role'] === 'customer'): ?>
            <?php if (empty($bookings)): ?>
                <p>Vous n'avez aucune réservation pour le moment.</p>
            <?php else: ?>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Hôtel</th>
                            <th>Arrivée</th>
                            <th>Départ</th>
                            <th>Personnes</th>
                            <th>Prix Total (€)</th>
                            <th>Demandes Spéciales</th>
                            <th>Date de réservation</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($booking['hotel_name']); ?></td>
                                <td><?php echo $booking['check_in']; ?></td>
                                <td><?php echo $booking['check_out']; ?></td>
                                <td><?php echo $booking['guests']; ?></td>
                                <td><?php echo $booking['total_price']; ?></td>
                                <td><?php echo htmlspecialchars($booking['special_requests'] ?: 'Aucune'); ?></td>
                                <td><?php echo $booking['created_at']; ?></td>
                                <td>
                                    <?php
                                    $status = $booking['status'];
                                    $badge_class = $status === 'pending' ? 'bg-warning' : ($status === 'confirmed' ? 'bg-success' : 'bg-danger');
                                    ?>
                                    <span class="badge <?php echo $badge_class; ?>">
                                        <?php echo ucfirst($status); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            <a href="index.php" class="btn btn-primary">Faire une nouvelle réservation</a>

        <?php elseif ($user['role'] === 'partner'): ?>
            <!-- Section Établissements -->
            <h4>Vos établissements</h4>
            <a href="add_hotel.php" class="btn btn-primary mb-3">Ajouter un nouvel établissement</a>
            <?php if (empty($hotels)): ?>
                <p>Aucun établissement ajouté pour le moment.</p>
            <?php else: ?>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Nom</th>
                            <th>Ville</th>
                            <th>Prix/nuit (€)</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hotels as $hotel): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($hotel['images'])): ?>
                                        <img src="<?php echo htmlspecialchars($hotel['images'][0]); ?>" alt="<?php echo $hotel['name']; ?>" style="width: 100px; height: auto;">
                                    <?php else: ?>
                                        <img src="https://via.placeholder.com/100x60" alt="Aucune image" style="width: 100px; height: auto;">
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($hotel['name']); ?></td>
                                <td><?php echo htmlspecialchars($hotel['city']); ?></td>
                                <td><?php echo $hotel['price_per_night']; ?></td>
                                <td><?php echo ucfirst($hotel['status']); ?></td>
                                <td>
                                    <a href="edit_hotel.php?id=<?php echo $hotel['id']; ?>" class="btn btn-sm btn-warning">Modifier</a>
                                    <form action="profile.php" method="POST" style="display:inline;" onsubmit="return confirm('Voulez-vous vraiment supprimer cet établissement ?');">
                                        <input type="hidden" name="delete_hotel_id" value="<?php echo $hotel['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <!-- Section Réservations -->
            <h4>Réservations de vos établissements</h4>
            <!-- Filtres -->
            <form method="GET" class="mb-4">
                <div class="row">
                    <div class="col-md-4">
                        <label for="hotel_id" class="form-label">Filtrer par hôtel</label>
                        <select name="hotel_id" id="hotel_id" class="form-select">
                            <option value="">Tous les hôtels</option>
                            <?php foreach ($hotels as $hotel): ?>
                                <option value="<?php echo $hotel['id']; ?>" <?php echo $hotel_id == $hotel['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($hotel['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Date de début</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="<?php echo htmlspecialchars($start_date ?? ''); ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">Date de fin</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="<?php echo htmlspecialchars($end_date ?? ''); ?>">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">Filtrer</button>
                        <a href="profile.php" class="btn btn-secondary ms-2">Réinitialiser</a>
                    </div>
                </div>
            </form>

            <!-- Tableau des réservations -->
            <?php if (empty($bookings)): ?>
                <p>Aucune réservation pour vos établissements pour le moment.</p>
            <?php else: ?>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Hôtel</th>
                            <th>Client</th>
                            <th>Arrivée</th>
                            <th>Départ</th>
                            <th>Personnes</th>
                            <th>Prix Total (€)</th>
                            <th>Demandes Spéciales</th>
                            <th>Date de réservation</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($booking['hotel_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['customer_name'] . ' (' . $booking['user_email'] . ')'); ?></td>
                                <td><?php echo $booking['check_in']; ?></td>
                                <td><?php echo $booking['check_out']; ?></td>
                                <td><?php echo $booking['guests']; ?></td>
                                <td><?php echo $booking['total_price']; ?></td>
                                <td><?php echo htmlspecialchars($booking['special_requests'] ?: 'Aucune'); ?></td>
                                <td><?php echo $booking['created_at']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php endif; ?>

        <?php
        // Gestion de la suppression
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_hotel_id']) && $user['role'] === 'partner') {
            $hotel_id = (int)$_POST['delete_hotel_id'];
            if (deleteHotel($hotel_id, $user['email'])) {
                echo "<script>alert('Établissement supprimé avec succès.'); window.location.href = 'profile.php';</script>";
            } else {
                echo "<script>alert('Erreur lors de la suppression.');</script>";
            }
        }
        ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>