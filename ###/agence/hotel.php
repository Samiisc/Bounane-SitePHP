<?php
require 'functions.php';

$hotel_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$check_in = isset($_GET['check_in']) ? $_GET['check_in'] : '';
$check_out = isset($_GET['check_out']) ? $_GET['check_out'] : '';
$guests = isset($_GET['guests']) ? (int)$_GET['guests'] : 1;

$today = date('Y-m-d');

$hotel = getHotelById($hotel_id);

$total_price = 0;
$nights = 0;
if ($check_in && $check_out && $hotel) {
    $date1 = new DateTime($check_in);
    $date2 = new DateTime($check_out);
    $nights = $date1->diff($date2)->days;
    $total_price = $nights * $hotel['price_per_night'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    // Check if the user is confirming the booking after payment
    if (isset($_POST['confirm_booking'])) {
        $check_in = $_POST['check_in'];
        $check_out = $_POST['check_out'];
        $guests = (int)$_POST['guests'];
        $special_requests = trim($_POST['special_requests']);

        $date1 = new DateTime($check_in);
        $date2 = new DateTime($check_out);
        $nights = $date1->diff($date2)->days;
        $total_price = $nights * $hotel['price_per_night'];

        // Enregistre la réservation avec le statut "pending"
        saveBooking(
            getCurrentUser()['email'],
            $hotel_id,
            $hotel['name'],
            $check_in,
            $check_out,
            $guests,
            $total_price,
            $special_requests,
            'pending' // Statut initial
        );

        // Informe le client que le paiement est en cours de vérification (sans email)
        echo "<script>
            alert('Votre réservation pour {$hotel['name']} du $check_in au $check_out pour $guests personne(s) est en attente. Nous vérifions votre paiement. Prix total : $total_price €.');
            window.location.href = 'index.php';
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $hotel ? $hotel['name'] : 'Hôtel non trouvé'; ?></title>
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
                    <?php if (isLoggedIn() && isPartner()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="add_hotel.php">Ajouter un établissement</a>
                        </li>
                    <?php endif; ?>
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
        <?php if ($hotel): ?>
            <h1><?php echo $hotel['name']; ?></h1>
            <div class="row">
                <div class="col-md-6">
                    <?php if (!empty($hotel['images'])): ?>
                        <div id="hotelCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <?php foreach ($hotel['images'] as $index => $image): ?>
                                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                        <img src="<?php echo htmlspecialchars($image); ?>" class="d-block w-100 rounded" alt="Image de <?php echo $hotel['name']; ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#hotelCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Précédent</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#hotelCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Suivant</span>
                            </button>
                        </div>
                    <?php else: ?>
                        <img src="https://via.placeholder.com/600x400" class="img-fluid rounded" alt="Aucune image">
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <h4><?php echo $hotel['city']; ?></h4>
                    <p><strong>Prix :</strong> <?php echo $hotel['price_per_night']; ?> €/nuit</p>
                    <p><strong>Note :</strong>
                        <?php if ($hotel['rating_count'] > 0): ?>
                            <?php echo $hotel['average_rating']; ?>/5 (basée sur <?php echo $hotel['rating_count']; ?> avis)
                        <?php else: ?>
                            Aucun avis pour le moment.
                        <?php endif; ?>
                    </p>
                    <p><strong>Description :</strong> <?php echo $hotel['description'] ?: 'Aucune description disponible.'; ?></p>
                    <p><strong>Commodités :</strong> <?php echo $hotel['amenities'] ? implode(', ', explode(',', $hotel['amenities'])) : 'Aucune commodité spécifiée.'; ?></p>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reservationModal">
                        Réserver maintenant
                    </button>
                </div>
            </div>
        <?php else: ?>
            <h1>Hôtel non trouvé</h1>
            <p>L’hôtel demandé n’existe pas.</p>
        <?php endif; ?>
        <a href="results.php?city=<?php echo urlencode($hotel['city'] ?? ''); ?>&check_in=<?php echo urlencode($check_in); ?>&check_out=<?php echo urlencode($check_out); ?>&guests=<?php echo $guests; ?>" class="btn btn-secondary mt-3">Retour aux résultats</a>
    </div>

    <!-- Reservation Modal -->
    <div class="modal fade" id="reservationModal" tabindex="-1" aria-labelledby="reservationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <?php if (!isLoggedIn()): ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="reservationModalLabel">Connexion requise</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Vous devez être connecté pour réserver un hôtel.</p>
                        <a href="login.php?redirect=<?php echo urlencode('hotel.php?id=' . $hotel_id . '&check_in=' . urlencode($check_in) . '&check_out=' . urlencode($check_out) . '&guests=' . $guests . '&open_checkout=1'); ?>" class="btn btn-primary">Se connecter</a>
                        <a href="register.php" class="btn btn-secondary">S’inscrire</a>
                    </div>
                <?php elseif (!$check_in || !$check_out): ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="reservationModalLabel">Recherche requise</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Veuillez effectuer une recherche avec des dates d’arrivée et de départ pour réserver.</p>
                        <a href="index.php" class="btn btn-primary">Retour à la recherche</a>
                    </div>
                <?php else: ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="reservationModalLabel">Réserver <?php echo $hotel['name']; ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="checkoutForm" method="POST" action="hotel.php?id=<?php echo $hotel_id; ?>">
                            <div class="mb-3">
                                <label for="check_in" class="form-label">Date d’arrivée</label>
                                <input type="date" class="form-control" id="check_in" name="check_in" value="<?php echo htmlspecialchars($check_in); ?>" min="<?php echo $today; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="check_out" class="form-label">Date de départ</label>
                                <input type="date" class="form-control" id="check_out" name="check_out" value="<?php echo htmlspecialchars($check_out); ?>" min="<?php echo $today; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="guests" class="form-label">Nombre de personnes</label>
                                <input type="number" class="form-control" id="guests" name="guests" min="1" value="<?php echo htmlspecialchars($guests); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="special_requests" class="form-label">Demandes spéciales (facultatif)</label>
                                <textarea class="form-control" id="special_requests" name="special_requests" rows="4" placeholder="Ex : lit bébé, chambre non-fumeur"></textarea>
                            </div>
                            <p><strong>Prix par nuit :</strong> <?php echo $hotel['price_per_night']; ?> €</p>
                            <p><strong>Prix total :</strong> <?php echo $total_price; ?> € pour <?php echo $nights; ?> nuit(s)</p>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#paymentModal">Procéder au paiement</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentModalLabel">Choisir un mode de paiement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="paymentForm" method="POST" action="hotel.php?id=<?php echo $hotel_id; ?>">
                        <input type="hidden" name="check_in" value="<?php echo htmlspecialchars($check_in); ?>">
                        <input type="hidden" name="check_out" value="<?php echo htmlspecialchars($check_out); ?>">
                        <input type="hidden" name="guests" value="<?php echo htmlspecialchars($guests); ?>">
                        <input type="hidden" name="special_requests" value="<?php echo htmlspecialchars($_POST['special_requests'] ?? ''); ?>">
                        <input type="hidden" name="confirm_booking" value="1">

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Méthode de paiement</label>
                            <select class="form-control" id="payment_method" name="payment_method" required>
                                <option value="">Sélectionnez une méthode</option>
                                <option value="orange_money">Orange Money</option>
                                <option value="wave">Wave</option>
                            </select>
                        </div>

                        <!-- Orange Money QR Code -->
                        <div id="orange_money_qr" class="payment-option" style="display: none;">
                            <p>Scannez le QR code pour payer avec Orange Money :</p>
                            <img src="assets/QRCODEOM.jpeg" alt="Orange Money QR Code" class="img-fluid">
                            <p>Ou utilisez le code : <strong>*144#5*504552*code secret#</strong></p>
                        </div>

                        <!-- Wave QR Code -->
                        <div id="wave_qr" class="payment-option" style="display: none;">
                            <p>Scannez le QR code pour payer avec Wave :</p>
                            <img src="assets/QRCODEWAVE.jpeg" alt="Wave QR Code" class="img-fluid">
                        </div>

                        <button type="submit" class="btn btn-success mt-3" id="confirmPaymentBtn" disabled>J’ai effectué le paiement</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('checkoutForm')?.addEventListener('submit', function(e) {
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

        document.getElementById('check_in')?.addEventListener('change', function() {
            const checkInDate = new Date(this.value);
            const checkOutInput = document.getElementById('check_out');
            checkInDate.setDate(checkInDate.getDate() + 1);
            const minDate = checkInDate.toISOString().split('T')[0];
            checkOutInput.min = minDate;
            if (new Date(checkOutInput.value) < checkInDate) {
                checkOutInput.value = '';
            }
        });

        // Payment method selection logic
        document.getElementById('payment_method')?.addEventListener('change', function() {
            const orangeMoneyQr = document.getElementById('orange_money_qr');
            const waveQr = document.getElementById('wave_qr');
            const confirmBtn = document.getElementById('confirmPaymentBtn');

            // Hide all QR codes initially
            orangeMoneyQr.style.display = 'none';
            waveQr.style.display = 'none';
            confirmBtn.disabled = true;

            // Show the selected payment method's QR code
            if (this.value === 'orange_money') {
                orangeMoneyQr.style.display = 'block';
                confirmBtn.disabled = false;
            } else if (this.value === 'wave') {
                waveQr.style.display = 'block';
                confirmBtn.disabled = false;
            }
        });

        <?php if (isset($_GET['open_checkout']) && $_GET['open_checkout'] == '1' && isLoggedIn() && $check_in && $check_out): ?>
            document.addEventListener('DOMContentLoaded', function() {
                var reservationModal = new bootstrap.Modal(document.getElementById('reservationModal'));
                reservationModal.show();
            });
        <?php endif; ?>
    </script>
</body>
</html>