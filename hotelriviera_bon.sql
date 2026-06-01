-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 01, 2026 at 01:18 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotelriviera`
--

-- --------------------------------------------------------

--
-- Table structure for table `chambre`
--

CREATE TABLE `chambre` (
  `id_chambre` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `etage` int(11) DEFAULT NULL,
  `statut` enum('disponible','occupee','maintenance') NOT NULL DEFAULT 'disponible',
  `description` text DEFAULT NULL,
  `id_type` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chambre`
--

INSERT INTO `chambre` (`id_chambre`, `numero`, `etage`, `statut`, `description`, `id_type`) VALUES
(1, 101, 1, 'disponible', NULL, 1),
(2, 102, 1, 'disponible', NULL, 1),
(3, 103, 1, 'disponible', NULL, 1),
(4, 104, 1, 'disponible', NULL, 1),
(5, 105, 1, 'disponible', NULL, 1),
(6, 106, 1, 'disponible', NULL, 1),
(7, 107, 1, 'disponible', NULL, 1),
(8, 108, 1, 'disponible', NULL, 1),
(9, 109, 1, 'disponible', NULL, 1),
(10, 110, 1, 'disponible', NULL, 1),
(11, 201, 2, 'disponible', NULL, 2),
(12, 202, 2, 'disponible', NULL, 2),
(13, 203, 2, 'disponible', NULL, 2),
(14, 204, 2, 'disponible', NULL, 2),
(15, 205, 2, 'disponible', NULL, 2),
(16, 206, 2, 'disponible', NULL, 2),
(17, 207, 2, 'disponible', NULL, 2),
(18, 208, 2, 'disponible', NULL, 2),
(19, 209, 2, 'disponible', NULL, 2),
(20, 210, 2, 'disponible', NULL, 2),
(21, 301, 3, 'disponible', NULL, 3),
(22, 302, 3, 'disponible', NULL, 3),
(23, 303, 3, 'disponible', NULL, 3),
(24, 304, 3, 'disponible', NULL, 3),
(25, 401, 4, 'disponible', NULL, 4),
(26, 402, 4, 'disponible', NULL, 4),
(27, 501, 5, 'disponible', NULL, 5),
(28, 502, 5, 'disponible', NULL, 5),
(29, 601, 6, 'disponible', NULL, 6),
(30, 602, 6, 'disponible', NULL, 6);

-- --------------------------------------------------------

--
-- Table structure for table `chambre_equipement`
--

CREATE TABLE `chambre_equipement` (
  `id_chambre` int(11) NOT NULL,
  `id_equipement` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chambre_equipement`
--

INSERT INTO `chambre_equipement` (`id_chambre`, `id_equipement`) VALUES
(1, 1),
(1, 2),
(1, 3),
(2, 1),
(2, 2),
(2, 3),
(3, 1),
(3, 2),
(3, 3),
(4, 1),
(4, 2),
(4, 3),
(5, 1),
(5, 2),
(5, 3),
(6, 1),
(6, 2),
(6, 3),
(7, 1),
(7, 2),
(7, 3),
(8, 1),
(8, 2),
(8, 3),
(9, 1),
(9, 2),
(9, 3),
(10, 1),
(10, 2),
(10, 3),
(11, 1),
(11, 2),
(11, 3),
(11, 4),
(12, 1),
(12, 2),
(12, 3),
(12, 4),
(13, 1),
(13, 2),
(13, 3),
(13, 4),
(14, 1),
(14, 2),
(14, 3),
(14, 4),
(15, 1),
(15, 2),
(15, 3),
(15, 4),
(16, 1),
(16, 2),
(16, 3),
(16, 4),
(17, 1),
(17, 2),
(17, 3),
(17, 4),
(18, 1),
(18, 2),
(18, 3),
(18, 4),
(19, 1),
(19, 2),
(19, 3),
(19, 4),
(20, 1),
(20, 2),
(20, 3),
(20, 4),
(21, 1),
(21, 2),
(21, 3),
(21, 4),
(21, 5),
(22, 1),
(22, 2),
(22, 3),
(22, 4),
(22, 5),
(23, 1),
(23, 2),
(23, 3),
(23, 4),
(23, 5),
(24, 1),
(24, 2),
(24, 3),
(24, 4),
(24, 5),
(25, 1),
(25, 2),
(25, 3),
(25, 4),
(25, 5),
(25, 6),
(26, 1),
(26, 2),
(26, 3),
(26, 4),
(26, 5),
(26, 6),
(27, 1),
(27, 2),
(27, 3),
(27, 4),
(27, 5),
(27, 6),
(27, 7),
(27, 9),
(27, 10),
(27, 11),
(28, 1),
(28, 2),
(28, 3),
(28, 4),
(28, 5),
(28, 6),
(28, 7),
(28, 9),
(28, 10),
(28, 11),
(29, 1),
(29, 2),
(29, 3),
(29, 4),
(29, 5),
(29, 6),
(29, 7),
(29, 8),
(29, 9),
(29, 10),
(29, 11),
(29, 12),
(29, 13),
(30, 1),
(30, 2),
(30, 3),
(30, 4),
(30, 5),
(30, 6),
(30, 7),
(30, 8),
(30, 9),
(30, 10),
(30, 11),
(30, 12),
(30, 13);

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `id_client` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telephone` varchar(30) DEFAULT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`id_client`, `nom`, `prenom`, `email`, `telephone`, `adresse`, `date_creation`) VALUES
(1, 'Martin', 'Lucas', 'lucas.martin@gmail.com', '0612345678', NULL, '2026-05-14 12:47:17'),
(2, 'Amdi', 'Ana', 'anamdi@gmail.com', '07 11 11 11 11', NULL, '2026-05-14 13:54:56'),
(3, 'test', 'tester', 'tester@gmail.com', '07 22 22 22 22', NULL, '2026-05-14 13:57:51'),
(4, 'Thony', 'Toner', 'thony.toner@gmail.com', '06 51 26 45 89', NULL, '2026-05-30 01:02:38');

-- --------------------------------------------------------

--
-- Table structure for table `equipement`
--

CREATE TABLE `equipement` (
  `id_equipement` int(11) NOT NULL,
  `nom_equipement` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `equipement`
--

INSERT INTO `equipement` (`id_equipement`, `nom_equipement`) VALUES
(7, 'Baignoire'),
(6, 'Balcon/Terrasse'),
(3, 'Climatisation'),
(5, 'Coffre-fort'),
(10, 'Jacuzzi'),
(8, 'Kitchenette'),
(4, 'Mini-bar'),
(13, 'Piscine privée'),
(12, 'Salle à manger'),
(9, 'Salon séparé'),
(2, 'Télévision'),
(11, 'Vue panoramique'),
(1, 'Wi-Fi');

-- --------------------------------------------------------

--
-- Table structure for table `reservation`
--

CREATE TABLE `reservation` (
  `id_reservation` int(11) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `nb_nuits` int(11) GENERATED ALWAYS AS (to_days(`date_fin`) - to_days(`date_debut`)) STORED,
  `etat` enum('en_attente','confirmee','annulee','terminee') NOT NULL DEFAULT 'en_attente',
  `prix_total` decimal(10,2) DEFAULT NULL,
  `commentaire` text DEFAULT NULL,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `id_client` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `id_chambre` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservation`
--

INSERT INTO `reservation` (`id_reservation`, `date_debut`, `date_fin`, `etat`, `prix_total`, `commentaire`, `date_creation`, `id_client`, `id_utilisateur`, `id_chambre`) VALUES
(1, '2026-05-20', '2026-05-23', 'terminee', 210.00, NULL, '2026-05-14 12:48:04', 1, 1, 1),
(2, '2026-05-15', '2026-05-18', 'annulee', 900.00, 'Merci.', '2026-05-14 13:54:56', 2, 1, 30),
(3, '2026-05-14', '2026-05-15', 'confirmee', 70.00, 'test', '2026-05-14 14:01:04', 3, 1, 5),
(4, '2026-06-03', '2026-06-12', 'confirmee', 900.00, '', '2026-05-30 01:03:33', 4, 1, 14);

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id_role` int(11) NOT NULL,
  `libelle_role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id_role`, `libelle_role`) VALUES
(1, 'Administrateur'),
(2, 'Personnel');

-- --------------------------------------------------------

--
-- Table structure for table `type_chambre`
--

CREATE TABLE `type_chambre` (
  `id_type` int(11) NOT NULL,
  `nom_type` varchar(50) NOT NULL,
  `capacite` int(11) NOT NULL DEFAULT 1,
  `prix_base` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `type_chambre`
--

INSERT INTO `type_chambre` (`id_type`, `nom_type`, `capacite`, `prix_base`, `description`) VALUES
(1, 'Chambre Simple', 1, 70.00, 'Chambre individuelle confortable'),
(2, 'Chambre Double', 2, 100.00, 'Chambre pour deux personnes'),
(3, 'Chambre Triple', 3, 130.00, 'Chambre pour trois personnes'),
(4, 'Chambre pour quatre', 4, 150.00, 'Chambre familiale'),
(5, 'Chambre Luxe', 2, 250.00, 'Chambre haut de gamme avec équipements premium'),
(6, 'Suite', 4, 300.00, 'Suite spacieuse avec salon séparé');

-- --------------------------------------------------------

--
-- Table structure for table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id_utilisateur` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `login` varchar(100) NOT NULL,
  `mdp` varchar(255) NOT NULL,
  `id_role` int(11) NOT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utilisateur`
--

INSERT INTO `utilisateur` (`id_utilisateur`, `nom`, `prenom`, `login`, `mdp`, `id_role`, `actif`, `date_creation`) VALUES
(1, 'Admin', 'Hotel', 'admin', '$2y$10$HaasUyCmEBqs9Z64ZGu09..P7GhQNP71ikudKdAEsLmOvJZ2qxSlu', 1, 1, '2026-05-13 18:45:24'),
(2, 'Dupont', 'Marie', 'marie.dupont', '$2y$10$Zjq1w/Lwsz6r035L1VmjUeF9X9xrw0sc9RUPFcicfLJrEwAVu4/Je', 2, 1, '2026-05-13 18:45:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chambre`
--
ALTER TABLE `chambre`
  ADD PRIMARY KEY (`id_chambre`),
  ADD UNIQUE KEY `numero` (`numero`),
  ADD KEY `id_type` (`id_type`);

--
-- Indexes for table `chambre_equipement`
--
ALTER TABLE `chambre_equipement`
  ADD PRIMARY KEY (`id_chambre`,`id_equipement`),
  ADD KEY `id_equipement` (`id_equipement`);

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id_client`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `equipement`
--
ALTER TABLE `equipement`
  ADD PRIMARY KEY (`id_equipement`),
  ADD UNIQUE KEY `nom_equipement` (`nom_equipement`);

--
-- Indexes for table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id_reservation`),
  ADD KEY `id_client` (`id_client`),
  ADD KEY `id_utilisateur` (`id_utilisateur`),
  ADD KEY `id_chambre` (`id_chambre`),
  ADD KEY `idx_dates` (`id_chambre`,`date_debut`,`date_fin`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id_role`),
  ADD UNIQUE KEY `libelle_role` (`libelle_role`);

--
-- Indexes for table `type_chambre`
--
ALTER TABLE `type_chambre`
  ADD PRIMARY KEY (`id_type`),
  ADD UNIQUE KEY `nom_type` (`nom_type`);

--
-- Indexes for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `login` (`login`),
  ADD KEY `id_role` (`id_role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chambre`
--
ALTER TABLE `chambre`
  MODIFY `id_chambre` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `id_client` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `equipement`
--
ALTER TABLE `equipement`
  MODIFY `id_equipement` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `id_reservation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id_role` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `type_chambre`
--
ALTER TABLE `type_chambre`
  MODIFY `id_type` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chambre`
--
ALTER TABLE `chambre`
  ADD CONSTRAINT `chambre_ibfk_1` FOREIGN KEY (`id_type`) REFERENCES `type_chambre` (`id_type`);

--
-- Constraints for table `chambre_equipement`
--
ALTER TABLE `chambre_equipement`
  ADD CONSTRAINT `chambre_equipement_ibfk_1` FOREIGN KEY (`id_chambre`) REFERENCES `chambre` (`id_chambre`) ON DELETE CASCADE,
  ADD CONSTRAINT `chambre_equipement_ibfk_2` FOREIGN KEY (`id_equipement`) REFERENCES `equipement` (`id_equipement`) ON DELETE CASCADE;

--
-- Constraints for table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`),
  ADD CONSTRAINT `reservation_ibfk_2` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`),
  ADD CONSTRAINT `reservation_ibfk_3` FOREIGN KEY (`id_chambre`) REFERENCES `chambre` (`id_chambre`);

--
-- Constraints for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD CONSTRAINT `utilisateur_ibfk_1` FOREIGN KEY (`id_role`) REFERENCES `role` (`id_role`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
