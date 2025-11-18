<?php
require 'functions.php';

if (!isLoggedIn() || !isPartner()) {
    header("Location: partner_login.php");
    exit;
}

$hotel_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$partner_email = getCurrentUser()['email'];

// Récupérer l'hôtel
global $pdo;
$stmt = $pdo->prepare("SELECT * FROM hotels WHERE id = ? AND partner_email = ?");
$stmt->execute([$hotel_id, $partner_email]);
$hotel = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$hotel) {
    echo "<script>alert('Hôtel non trouvé ou accès non autorisé.'); window.location.href = 'profile.php';</script>";
    exit;
}

$hotel['images'] = json_decode($hotel['images'], true) ?: [];
$hotel['amenities'] = explode(',', $hotel['amenities']) ?: [];

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $city = trim($_POST['city']);
    $address = trim($_POST['address']);
    $description = trim($_POST['description']);
    $price_per_night = (float)$_POST['price_per_night'];
    $amenities = isset($_POST['amenities']) ? $_POST['amenities'] : [];
    $new_images = [];
    $existing_images = isset($_POST['existing_images']) ? $_POST['existing_images'] : [];

    // Validation
    if (empty($name) || empty($city) || empty($address) || $price_per_night <= 0) {
        $error = 'Veuillez remplir tous les champs obligatoires.';
    } else {
        try {
            // Gérer les nouvelles images
            if (!empty($_FILES['images']['name'][0])) {
                $new_images = uploadHotelImages($_FILES['images']);
            }

            // Combiner les images existantes et nouvelles
            $images = array_merge($existing_images, $new_images);

            // Supprimer les images non sélectionnées
            $images_to_delete = array_diff($hotel['images'], $existing_images);
            deleteHotelImages($images_to_delete);

            // Mettre à jour l'hôtel
            if (updateHotel(
                $hotel_id,
                $partner_email,
                $name,
                $city,
                $address,
                $description,
                $price_per_night,
                $images,
                $amenities
            )) {
                echo "<script>alert('Établissement modifié avec succès. En attente de validation.'); window.location.href = 'profile.php';</script>";
            } else {
                $error = 'Erreur lors de la modification.';
            }
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un établissement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center mb-4">Modifier un établissement</h1>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label">Nom de l’établissement</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($hotel['name']); ?>" required>
            </div>
            <div class="col-md-6">
                <label for="city" class="form-label">Ville</label>
                <input type="text" class="form-control" id="city" name="city" value="<?php echo htmlspecialchars($hotel['city']); ?>" required>
            </div>
            <div class="col-md-12">
                <label for="address" class="form-label">Adresse</label>
                <input type="text" class="form-control" id="address" name="address" value="<?php echo htmlspecialchars($hotel['address']); ?>" required>
            </div>
            <div class="col-md-12">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($hotel['description']); ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="price_per_night" class="form-label">Prix par nuit (€)</label>
                <input type="number" step="0.01" class="form-control" id="price_per_night" name="price_per_night" value="<?php echo htmlspecialchars($hotel['price_per_night']); ?>" required>
            </div>
            <div class="col-md-12">
                <label class="form-label">Images actuelles</label>
                <div class="mb-3">
                    <?php if (!empty($hotel['images'])): ?>
                        <?php foreach ($hotel['images'] as $image): ?>
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="existing_images[]" value="<?php echo htmlspecialchars($image); ?>" checked>
                                <label class="form-check-label">
                                    <img src="<?php echo htmlspecialchars($image); ?>" alt="Image" style="width: 100px; height: auto;">
                                </label>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Aucune image actuellement.</p>
                    <?php endif; ?>
                </div>
                <label for="images" class="form-label">Ajouter de nouvelles images (JPG, PNG, max 5 Mo)</label>
                <input type="file" class="form-control" id="images" name="images[]" accept="image/jpeg,image/png" multiple>
            </div>
            <div class="col-md-12">
                <label class="form-label">Commodités</label>
                <div>
                    <?php
                    $available_amenities = ['Wi-Fi', 'Piscine', 'Parking', 'Climatisation'];
                    foreach ($available_amenities as $amenity): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="amenities[]" value="<?php echo $amenity; ?>" id="<?php echo strtolower($amenity); ?>" <?php echo in_array($amenity, $hotel['amenities']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="<?php echo strtolower($amenity); ?>"><?php echo $amenity; ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                <a href="profile.php" class="btn btn-secondary">Retour au profil</a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>