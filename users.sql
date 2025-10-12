-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 12 oct. 2025 à 06:53
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `php_oops_crud`
--

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `dateAjout` int NOT NULL DEFAULT '0',
  `dateModify` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `phone`, `image`, `dateAjout`, `dateModify`) VALUES
(2, 'Williams', 'nokewi', 'nokewi@gmail.com', '678415289', 'Williams12_12_10_2025_nokewi_inviter_1760247777.jpg', 1760247777, 1760247777),
(3, 'Babel', 'Londrey', 'Babel@yahoo.fr', '+96857414', 'photoDefaut.jpg', 1760247818, 1760247818),
(4, 'Diane', 'Metogang', 'diane@yahoo.fr', '+336985741', 'Diane12_12_10_2025_Metogang_inviter_1760247869.jpg', 1760247870, 1760247870),
(5, 'Brice', 'koutikong', 'brice@gmail.com', '698748514', 'Brice12_12_10_2025_koutikong_inviter_1760247966.jpg', 1760247966, 1760247966),
(6, 'Lamber', 'wondji', 'nono@gmail.com', '674 85 21 37', 'Lamber12_12_10_2025_wondji_inviter_1760251717.jpg', 1760248035, 1760251717),
(7, 'Poala', 'anderson', 'paola@yahoo.fr', '+857 48 54 12 52', 'Poala12_12_10_2025_anderson_inviter_1760248120.jpg', 1760248120, 1760248120),
(8, 'Davido', 'foyep', 'foyep@yahoo.fr', '769 85 74 74', 'Davido12_12_10_2025_foyep_inviter_1760248184.jpg', 1760248184, 1760248184),
(9, 'Héléna', 'Mentang', 'helena@yahoo.fr', '69 85 74 21', 'photoDefaut.jpg', 1760248648, 1760248648);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
