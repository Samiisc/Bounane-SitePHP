<?php
require 'functions.php';

if (!isLoggedIn() || !isPartner()) {
    header("Location: partner_login.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $city = trim($_POST['city']);
    $address = trim($_POST['address']);
    $description = trim($_POST['description']);
    $price_per_night = (float)$_POST['price_per_night'];
    $amenities = isset($_POST['amenities']) ? $_POST['amenities'] : [];
    $images = [];

    // Validation des champs
    if (empty($name) || empty($city) || empty($address) || $price_per_night <= 0) {
        $error = 'Veuillez remplir tous les champs obligatoires.';
    } else {
        try {
            // Gérer l'upload des images
            if (!empty($_FILES['images']['name'][0])) {
                $images = uploadHotelImages($_FILES['images']);
            }

            // Ajouter l'hôtel
            addHotel(
                getCurrentUser()['email'],
                $name,
                $city,
                $address,
                $description,
                $price_per_night,
                $images,
                $amenities
            );
            echo "<script>alert('Établissement ajouté avec succès. En attente de validation.'); window.location.href = 'profile.php';</script>";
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
    <title>Ajouter un établissement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center mb-4">Ajouter un établissement</h1>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label">Nom de l’établissement</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
            </div>
            <div class="col-md-6">
                <label for="city" class="form-label">Ville</label>
                <input type="text" class="form-control" id="city" name="city" value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>" required>
            </div>
            <div class="col-md-12">
                <label for="address" class="form-label">Adresse</label>
                <input type="text" class="form-control" id="address" name="address" value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>" required>
            </div>
            <div class="col-md-12">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="price_per_night" class="form-label">Prix par nuit (€)</label>
                <input type="number" step="0.01" class="form-control" id="price_per_night" name="price_per_night" value="<?php echo isset($_POST['price_per_night']) ? htmlspecialchars($_POST['price_per_night']) : ''; ?>" required>
            </div>
            <div class="col-md-12">
                <label for="images" class="form-label">Images (JPG, PNG, max 5 Mo)</label>
                <input type="file" class="form-control" id="images" name="images[]" accept="image/jpeg,image/png" multiple>
            </div>
            <div class="col-md-12">
                <label class="form-label">Commodités</label>
                <div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="amenities[]" value="Wi-Fi" id="wifi" <?php echo isset($_POST['amenities']) && in_array('Wi-Fi', $_POST['amenities']) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="wifi">Wi-Fi</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="amenities[]" value="Piscine" id="pool" <?php echo isset($_POST['amenities']) && in_array('Piscine', $_POST['amenities']) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="pool">Piscine</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="amenities[]" value="Parking" id="parking" <?php echo isset($_POST['amenities']) && in_array('Parking', $_POST['amenities']) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="parking">Parking</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="amenities[]" value="Climatisation" id="ac" <?php echo isset($_POST['amenities']) && in_array('Climatisation', $_POST['amenities']) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="ac">Climatisation</label>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Ajouter l’établissement</button>
                <a href="profile.php" class="btn btn-secondary">Retour au profil</a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>