<?php
require 'functions.php';
require 'data.php';

$city = isset($_GET['city']) ? trim($_GET['city']) : '';
$check_in = isset($_GET['check_in']) ? $_GET['check_in'] : '';
$check_out = isset($_GET['check_out']) ? $_GET['check_out'] : '';
$guests = isset($_GET['guests']) ? (int)$_GET['guests'] : 1;

$today = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation d'Hôtels</title>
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
                    <li class="nav-item">
                        <a class="nav-link" href="add_hotel.php">Ajouter un établissement</a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo isPartner() ? 'partner_dashboard.php' : 'profile.php'; ?>">Mon profil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link">Bienvenue, <?php echo htmlspecialchars(getCurrentUser()['name']); ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Déconnexion</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Inscription</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container my-5">
        <h1 class="text-center mb-4">Trouvez votre hôtel parfait</h1>
        <form action="results.php" method="GET" class="row g-3" id="searchForm">
            <div class="col-md-3">
                <label for="city" class="form-label">Ville</label>
                <input type="text" class="form-control" id="city" name="city" value="<?php echo htmlspecialchars($city); ?>" placeholder="Ex : Paris" required>
            </div>
            <div class="col-md-3">
                <label for="check_in" class="form-label">Arrivée</label>
                <input type="date" class="form-control" id="check_in" name="check_in" value="<?php echo htmlspecialchars($check_in); ?>" min="<?php echo $today; ?>" required>
            </div>
            <div class="col-md-3">
                <label for="check_out" class="form-label">Départ</label>
                <input type="date" class="form-control" id="check_out" name="check_out" value="<?php echo htmlspecialchars($check_out); ?>" min="<?php echo $today; ?>" required>
            </div>
            <div class="col-md-2">
                <label for="guests" class="form-label">Personnes</label>
                <input type="number" class="form-control" id="guests" name="guests" min="1" value="<?php echo htmlspecialchars($guests); ?>" required>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Rechercher</button>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            const checkIn = new Date(document.getElementById('check_in').value);
            const checkOut = new Date(document.getElementById('check_out').value);
            const today = new Date('<?php echo $today; ?>');
            if (checkIn < today.setHours(0, 0, 0, 0)) {
                e.preventDefault();
                alert('La date d\'arrivée ne peut pas être antérieure à aujourd\'hui.');
                return;
            }
            if (checkOut <= checkIn) {
                e.preventDefault();
                alert('La date de départ doit être postérieure à la date d\'arrivée.');
                return;
            }
        });

        document.getElementById('check_in').addEventListener('change', function() {
            const checkInDate = new Date(this.value);
            const checkOutInput = document.getElementById('check_out');
            checkInDate.setDate(checkInDate.getDate() + 1);
            const minDate = checkInDate.toISOString().split('T')[0];
            checkOutInput.min = minDate;
            if (new Date(checkOutInput.value) < checkInDate) {
                checkOutInput.value = '';
            }
        });
    </script>
</body>
</html>