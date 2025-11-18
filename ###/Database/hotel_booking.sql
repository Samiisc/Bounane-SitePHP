-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 29 avr. 2025 à 17:58
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `hotel_booking`
--

-- --------------------------------------------------------

--
-- Structure de la table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `hotel_name` varchar(255) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `guests` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `special_requests` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `bookings`
--

INSERT INTO `bookings` (`id`, `user_email`, `hotel_id`, `hotel_name`, `check_in`, `check_out`, `guests`, `total_price`, `special_requests`, `created_at`, `status`) VALUES
(1, 'mrfalliloudiouf@gmail.com', 1, 'Hôtel Parisien', '2025-04-25', '2025-04-26', 1, 120.00, '', '2025-04-25 13:23:10', 'cancelled'),
(2, 'mrfalliloudiouf@gmail.com', 1, 'Hôtel Parisien', '2025-04-25', '2025-04-26', 1, 120.00, '', '2025-04-25 13:24:37', 'cancelled'),
(3, 'mrfalliloudiouf@gmail.com', 1, 'Hôtel Parisien', '2025-04-25', '2025-04-26', 1, 120.00, '', '2025-04-25 13:28:31', 'cancelled'),
(4, 'mrfalliloudiouf@gmail.com', 1, 'Hôtel Parisien', '2025-04-25', '2025-04-26', 5, 120.00, '', '2025-04-25 13:36:27', 'cancelled'),
(5, 'mrfalliloudiouf@gmail.com', 1, 'Hôtel Parisien', '2025-04-25', '2025-04-27', 2, 240.00, '', '2025-04-25 13:50:30', 'cancelled'),
(6, 'mrfalliloudiouf@gmail.com', 1, 'Hôtel Parisien', '2025-04-25', '2025-04-26', 1, 120.00, '', '2025-04-25 13:59:35', 'cancelled'),
(7, 'mrfalliloudiouf@gmail.com', 1, 'Hôtel Parisien', '2025-04-25', '2025-04-30', 1, 600.00, '', '2025-04-25 14:07:50', 'cancelled'),
(8, 'mrfalliloudiouf@gmail.com', 1, 'Hôtel Parisien', '2025-04-25', '2025-04-30', 5, 600.00, '', '2025-04-25 14:10:39', 'cancelled'),
(9, 'mrfalliloudiouf@gmail.com', 2, '', '2025-04-25', '2025-04-30', 1, 750.00, '', '2025-04-25 16:53:05', 'cancelled'),
(10, 'mrfalliloudiouf@gmail.com', 3, '', '2025-04-26', '2025-04-30', 1, 4000.00, '', '2025-04-25 17:57:48', 'cancelled'),
(11, 'mrfalliloudiouf@gmail.com', 3, '', '2025-04-25', '2025-04-30', 10, 50000.00, '', '2025-04-25 19:46:22', 'cancelled'),
(12, 'testeur@gmail.com', 3, '', '2025-04-25', '2025-04-28', 1, 3000.00, '', '2025-04-25 20:18:11', 'cancelled'),
(13, 'test@gmail.com', 2, '', '2025-04-25', '2025-04-27', 1, 300.00, '', '2025-04-25 21:29:38', 'cancelled'),
(14, 'mrfalliloudiouf@gmail.com', 2, '', '2025-04-25', '2025-05-11', 1, 2400.00, '', '2025-04-25 21:40:10', 'cancelled'),
(15, 'mrfalliloudiouf@gmail.com', 2, '', '2025-05-10', '2025-05-30', 1, 3000.00, '', '2025-04-29 13:54:43', 'pending'),
(16, 'mrfalliloudiouf@gmail.com', 2, '', '2025-04-29', '2025-05-01', 1, 300.00, '', '2025-04-29 14:03:52', 'pending'),
(17, 'mrfalliloudiouf@gmail.com', 3, '', '2025-04-29', '2025-05-09', 1, 10000.00, '', '2025-04-29 14:04:48', 'confirmed'),
(18, 'mrfalliloudiouf@gmail.com', 2, 'Hôtel Luxe', '2025-04-29', '2025-04-30', 1, 150.00, '', '2025-04-29 14:20:22', 'pending'),
(19, 'mrfalliloudiouf@gmail.com', 3, 'Dakar', '2025-05-08', '2025-05-23', 1, 15000.00, '', '2025-04-29 14:53:32', 'confirmed'),
(20, 'mrfalliloudiouf@gmail.com', 2, 'Hôtel Luxe', '2025-04-29', '2025-05-07', 1, 1200.00, '', '2025-04-29 15:06:30', 'pending'),
(21, 'mrfalliloudiouf@gmail.com', 3, 'Dakar', '2025-04-29', '2025-04-30', 1, 1000.00, '', '2025-04-29 15:07:38', 'confirmed'),
(22, 'mrfalliloudiouf@gmail.com', 3, 'Dakar', '2025-04-29', '2025-04-28', 1, 1000.00, '', '2025-04-29 15:46:49', 'confirmed');

-- --------------------------------------------------------

--
-- Structure de la table `hotels`
--

CREATE TABLE `hotels` (
  `id` int(11) NOT NULL,
  `partner_email` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `rating` decimal(3,1) DEFAULT 0.0,
  `images` text DEFAULT NULL,
  `amenities` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `average_rating` decimal(3,1) DEFAULT 0.0,
  `rating_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `hotels`
--

INSERT INTO `hotels` (`id`, `partner_email`, `name`, `city`, `address`, `description`, `price_per_night`, `rating`, `images`, `amenities`, `status`, `created_at`, `average_rating`, `rating_count`) VALUES
(2, 'admin@example.com', 'Hôtel Luxe', 'Paris', '123 Avenue des Champs-Élysées', 'Un hôtel de luxe au cœur de Paris.', 150.00, 4.5, 'https://via.placeholder.com/600x400', 'Wi-Fi,Piscine,Parking,Climatisation', 'approved', '2025-04-25 16:51:04', 0.0, 0),
(3, 'test@gmail.com', 'Dakar', 'Dakar', 'Sacre Coeur 3 Extension', 'le luxe total', 1000.00, 0.0, '[]', 'Wi-Fi,Piscine,Parking,Climatisation', 'approved', '2025-04-25 16:58:21', 0.0, 0);

-- --------------------------------------------------------

--
-- Structure de la table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('customer','partner') NOT NULL DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `role`) VALUES
(1, 'Elhadji Fallilou Mbacke diouf', 'mrfalliloudiouf@gmail.com', '$2y$10$Fp9SByxFllW59AQuiy1C0u08I17H42HlOS0BK3U2e88RiHo9ZHq4u', '2025-04-25 13:22:38', 'customer'),
(2, 'Admin', 'admin@example.com', '$2y$10$...', '2025-04-25 16:50:23', 'partner'),
(4, 'test', 'test@gmail.com', '$2y$10$bTeQpy8rwRY/RXpV130CH.rukwyEv4TQFCv2VZrW8Osh2k/ToBMKu', '2025-04-25 16:57:23', 'partner'),
(5, 'testeur', 'testeur@gmail.com', '$2y$10$JwHtANll4hM92qN12qt8oeiE36qzJ8cW3JJgl.2CANh8cks7g5nK2', '2025-04-25 20:17:40', 'customer');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_email` (`user_email`);

--
-- Index pour la table `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `partner_email` (`partner_email`);

--
-- Index pour la table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`),
  ADD KEY `hotel_id` (`hotel_id`),
  ADD KEY `user_email` (`user_email`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT pour la table `hotels`
--
ALTER TABLE `hotels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_email`) REFERENCES `users` (`email`);

--
-- Contraintes pour la table `hotels`
--
ALTER TABLE `hotels`
  ADD CONSTRAINT `hotels_ibfk_1` FOREIGN KEY (`partner_email`) REFERENCES `users` (`email`);

--
-- Contraintes pour la table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`),
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`),
  ADD CONSTRAINT `ratings_ibfk_3` FOREIGN KEY (`user_email`) REFERENCES `users` (`email`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
