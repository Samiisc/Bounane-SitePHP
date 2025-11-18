<?php
session_start();

// Connexion à la base de données
try {
    $pdo = new PDO('mysql:host=localhost;dbname=hotel_booking', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getCurrentUser() {
    if (isLoggedIn()) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    return null;
}

function isPartner() {
    $user = getCurrentUser();
    return $user && $user['role'] === 'partner';
}

function loginUser($email, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        return true;
    }
    return false;
}

function registerUser($name, $email, $password, $role = 'customer') {
    global $pdo;
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $hashed_password, $role]);
        return true;
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            return false;
        }
        throw $e;
    }
}

function saveBooking($user_email, $hotel_id, $hotel_name, $check_in, $check_out, $guests, $total_price, $special_requests, $status = 'pending') {
    global $pdo;
    $stmt = $pdo->prepare("
        INSERT INTO bookings (
            user_email, hotel_id, hotel_name, check_in, check_out, 
            guests, total_price, special_requests, status, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([
        $user_email,
        $hotel_id,
        $hotel_name,
        $check_in,
        $check_out,
        $guests,
        $total_price,
        $special_requests,
        $status
    ]);

    // Plus de notification par email (PHPMailer supprimé)
    return $pdo->lastInsertId();
}

function confirmBooking($booking_id) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'confirmed' WHERE id = ? AND status = 'pending'");
    $stmt->execute([$booking_id]);

    // Plus de notification par email (PHPMailer supprimé)
    return $stmt->rowCount() > 0;
}

function cancelBooking($booking_id, $reason = "Paiement non reçu") {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND status = 'pending'");
    $stmt->execute([$booking_id]);

    // Plus de notification par email (PHPMailer supprimé)
    return $stmt->rowCount() > 0;
}

function addRating($booking_id, $hotel_id, $user_email, $rating, $comment = null) {
    global $pdo;

    // Vérifier que la réservation appartient à l'utilisateur et que le séjour est terminé
    $stmt = $pdo->prepare("
        SELECT * FROM bookings 
        WHERE id = ? AND user_email = ? AND hotel_id = ? AND check_out < NOW() AND status = 'confirmed'
    ");
    $stmt->execute([$booking_id, $user_email, $hotel_id]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {
        return false;
    }

    // Vérifier si une notation existe déjà pour cette réservation
    $stmt = $pdo->prepare("SELECT * FROM ratings WHERE booking_id = ?");
    $stmt->execute([$booking_id]);
    if ($stmt->fetch()) {
        return false;
    }

    // Ajouter la notation
    $stmt = $pdo->prepare("
        INSERT INTO ratings (booking_id, hotel_id, user_email, rating, comment) 
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$booking_id, $hotel_id, $user_email, $rating, $comment]);

    // Recalculer la note moyenne de l'hôtel
    updateHotelAverageRating($hotel_id);

    // Plus de notification par email au partenaire (PHPMailer supprimé)
    return true;
}

function updateHotelAverageRating($hotel_id) {
    global $pdo;

    // Calculer la note moyenne et le nombre de notations
    $stmt = $pdo->prepare("
        SELECT AVG(rating) as average, COUNT(*) as count 
        FROM ratings 
        WHERE hotel_id = ?
    ");
    $stmt->execute([$hotel_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    $average = $result['average'] ? round($result['average'], 1) : 0.0;
    $count = $result['count'];

    // Mettre à jour la table hotels
    $stmt = $pdo->prepare("
        UPDATE hotels 
        SET average_rating = ?, rating_count = ? 
        WHERE id = ?
    ");
    $stmt->execute([$average, $count, $hotel_id]);
}

function getUserBookings($user_email) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT * FROM bookings 
        WHERE user_email = ? 
        ORDER BY created_at DESC
    ");
    $stmt->execute([$user_email]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function checkPaymentTimeouts() {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT * FROM bookings 
        WHERE status = 'pending' 
        AND check_in <= DATE_ADD(NOW(), INTERVAL 24 HOUR)
        AND check_in > NOW()
    ");
    $stmt->execute();
    $expired_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($expired_bookings as $booking) {
        cancelBooking($booking['id'], "Paiement non vérifié 24 heures avant la date d'arrivée");
    }
}

function uploadHotelImages($files) {
    $upload_dir = 'uploads/hotels/';
    $allowed_types = ['image/jpeg', 'image/png'];
    $max_size = 5 * 1024 * 1024; // 5 Mo
    $uploaded_files = [];

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    foreach ($files['name'] as $key => $name) {
        if ($files['error'][$key] === UPLOAD_ERR_OK) {
            $tmp_name = $files['tmp_name'][$key];
            $type = $files['type'][$key];
            $size = $files['size'][$key];

            if (!in_array($type, $allowed_types)) {
                throw new Exception("Type de fichier non autorisé pour $name. Seuls JPG et PNG sont acceptés.");
            }
            if ($size > $max_size) {
                throw new Exception("Le fichier $name dépasse la taille maximale de 5 Mo.");
            }

            $extension = pathinfo($name, PATHINFO_EXTENSION);
            $filename = uniqid('hotel_') . '.' . $extension;
            $destination = $upload_dir . $filename;

            if (move_uploaded_file($tmp_name, $destination)) {
                $uploaded_files[] = $destination;
            } else {
                throw new Exception("Échec du téléchargement du fichier $name.");
            }
        }
    }

    return $uploaded_files;
}

function addHotel($partner_email, $name, $city, $address, $description, $price_per_night, $images, $amenities) {
    global $pdo;
    $images_json = json_encode($images);
    $stmt = $pdo->prepare("
        INSERT INTO hotels (
            partner_email, name, city, address, description, 
            price_per_night, images, amenities, status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->execute([
        $partner_email,
        $name,
        $city,
        $address,
        $description,
        $price_per_night,
        $images_json,
        implode(',', $amenities)
    ]);
    return $pdo->lastInsertId();
}

function updateHotel($hotel_id, $partner_email, $name, $city, $address, $description, $price_per_night, $images, $amenities) {
    global $pdo;
    $images_json = json_encode($images);
    $stmt = $pdo->prepare("
        UPDATE hotels 
        SET name = ?, city = ?, address = ?, description = ?, 
            price_per_night = ?, images = ?, amenities = ?, status = 'pending'
        WHERE id = ? AND partner_email = ?
    ");
    $stmt->execute([
        $name,
        $city,
        $address,
        $description,
        $price_per_night,
        $images_json,
        implode(',', $amenities),
        $hotel_id,
        $partner_email
    ]);
    return $stmt->rowCount() > 0;
}

function deleteHotel($hotel_id, $partner_email) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT images FROM hotels WHERE id = ? AND partner_email = ?");
    $stmt->execute([$hotel_id, $partner_email]);
    $hotel = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($hotel) {
        $images = json_decode($hotel['images'], true) ?: [];
        deleteHotelImages($images);
        
        $stmt = $pdo->prepare("DELETE FROM bookings WHERE hotel_id = ?");
        $stmt->execute([$hotel_id]);
        
        $stmt = $pdo->prepare("DELETE FROM hotels WHERE id = ? AND partner_email = ?");
        $stmt->execute([$hotel_id, $partner_email]);
        return $stmt->rowCount() > 0;
    }
    return false;
}

function deleteHotelImages($images) {
    foreach ($images as $image) {
        if (file_exists($image)) {
            unlink($image);
        }
    }
}

function getPartnerHotels($partner_email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM hotels WHERE partner_email = ?");
    $stmt->execute([$partner_email]);
    $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($hotels as &$hotel) {
        $hotel['images'] = json_decode($hotel['images'], true) ?: [];
    }
    return $hotels;
}

function getHotelById($hotel_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM hotels WHERE id = ? AND status = 'approved'");
    $stmt->execute([$hotel_id]);
    $hotel = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($hotel) {
        $hotel['images'] = json_decode($hotel['images'], true) ?: [];
    }
    return $hotel;
}

function getAllHotels($city = '') {
    global $pdo;
    $sql = "SELECT * FROM hotels WHERE status = 'approved'";
    $params = [];
    if ($city) {
        $sql .= " AND city LIKE ?";
        $params[] = "%$city%";
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($hotels as &$hotel) {
        $hotel['images'] = json_decode($hotel['images'], true) ?: [];
    }
    return $hotels;
}

function getHotelBookings($partner_email, $hotel_id = null, $start_date = null, $end_date = null, $status = null) {
    global $pdo;
    $sql = "
        SELECT b.*, h.name AS hotel_name, u.name AS customer_name
        FROM bookings b
        JOIN hotels h ON b.hotel_id = h.id
        JOIN users u ON b.user_email = u.email
        WHERE h.partner_email = ?
    ";
    $params = [$partner_email];

    if ($hotel_id) {
        $sql .= " AND h.id = ?";
        $params[] = $hotel_id;
    }
    if ($start_date) {
        $sql .= " AND b.check_in >= ?";
        $params[] = $start_date;
    }
    if ($end_date) {
        $sql .= " AND b.check_in <= ?";
        $params[] = $end_date;
    }
    if ($status) {
        $sql .= " AND b.status = ?";
        $params[] = $status;
    }

    $sql .= " ORDER BY b.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Appeler la vérification des échecs de paiement à chaque chargement de page
checkPaymentTimeouts();
?>