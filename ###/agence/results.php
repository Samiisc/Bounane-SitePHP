<?php
require 'functions.php';

$city = isset($_GET['city']) ? trim($_GET['city']) : '';
$check_in = isset($_GET['check_in']) ? $_GET['check_in'] : '';
$check_out = isset($_GET['check_out']) ? $_GET['check_out'] : '';
$guests = isset($_GET['guests']) ? (int)$_GET['guests'] : 1;

$hotels = getAllHotels($city);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats de recherche</title>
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
                            <a class="nav-link" href="profile.php">Mon profil</a>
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
        <h1>Résultats de recherche</h1>
        <?php if (empty($hotels)): ?>
            <p>Aucun hôtel trouvé pour "<?php echo htmlspecialchars($city); ?>".</p>
        <?php else: ?>
            <div class="row">
                <?php foreach ($hotels as $hotel): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="<?php echo !empty($hotel['images']) ? htmlspecialchars($hotel['images'][0]) : 'https://via.placeholder.com/300x200'; ?>" class="card-img-top" alt="<?php echo $hotel['name']; ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($hotel['name']); ?></h5>
                                <p class="card-text"><strong>Ville :</strong> <?php echo htmlspecialchars($hotel['city']); ?></p>
                                <p class="card-text"><strong>Prix :</strong> <?php echo $hotel['price_per_night']; ?> €/nuit</p>
                                <p class="card-text"><strong>Note :</strong> <?php echo $hotel['rating']; ?>/5</p>
                                <a href="hotel.php?id=<?php echo $hotel['id']; ?>&check_in=<?php echo urlencode($check_in); ?>&check_out=<?php echo urlencode($check_out); ?>&guests=<?php echo $guests; ?>" class="btn btn-primary">Voir les détails</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <a href="index.php" class="btn btn-secondary">Nouvelle recherche</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>