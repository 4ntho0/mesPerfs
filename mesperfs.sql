-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 28 août 2026 à 11:12
-- Version du serveur : 9.1.0
-- Version de PHP : 8.1.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `mesperfs`
--

-- --------------------------------------------------------

--
-- Structure de la table `badge`
--

DROP TABLE IF EXISTS `badge`;
CREATE TABLE IF NOT EXISTS `badge` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `doctrine_migration_versions`
--

DROP TABLE IF EXISTS `doctrine_migration_versions`;
CREATE TABLE IF NOT EXISTS `doctrine_migration_versions` (
  `version` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `doctrine_migration_versions`
--

INSERT INTO `doctrine_migration_versions` (`version`, `executed_at`, `execution_time`) VALUES
('DoctrineMigrations\\Version20260817174336', '2026-08-17 17:43:45', 195),
('DoctrineMigrations\\Version20260817185252', '2026-08-17 18:53:07', 268),
('DoctrineMigrations\\Version20260817185417', '2026-08-17 18:54:27', 195),
('DoctrineMigrations\\Version20260817193312', '2026-08-17 19:33:16', 203),
('DoctrineMigrations\\Version20260817193650', '2026-08-17 19:36:55', 211),
('DoctrineMigrations\\Version20260817195002', '2026-08-17 19:50:06', 225),
('DoctrineMigrations\\Version20260818160319', '2026-08-18 16:03:28', 229),
('DoctrineMigrations\\Version20260818192501', '2026-08-18 19:25:05', 261),
('DoctrineMigrations\\Version20260819094259', '2026-08-19 09:43:20', 284),
('DoctrineMigrations\\Version20260819094433', '2026-08-19 09:44:36', 198),
('DoctrineMigrations\\Version20260819094504', '2026-08-19 09:45:07', 224),
('DoctrineMigrations\\Version20260819183331', '2026-08-19 18:33:37', 240),
('DoctrineMigrations\\Version20260819191602', '2026-08-19 19:16:06', 308),
('DoctrineMigrations\\Version20260819191856', '2026-08-19 19:18:59', 258),
('DoctrineMigrations\\Version20260819192704', '2026-08-19 19:27:09', 250),
('DoctrineMigrations\\Version20260819193816', '2026-08-19 19:38:20', 256),
('DoctrineMigrations\\Version20260819194137', '2026-08-19 19:41:41', 291);

-- --------------------------------------------------------

--
-- Structure de la table `exercice_reference`
--

DROP TABLE IF EXISTS `exercice_reference`;
CREATE TABLE IF NOT EXISTS `exercice_reference` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pr_champion` int DEFAULT NULL,
  `id_muscle_reference_id` int NOT NULL,
  `id_champion_id` int DEFAULT NULL,
  `xp_par_serie` int NOT NULL,
  `xp_par_exercice` int NOT NULL,
  `xp_par_pr` int NOT NULL,
  `xp_par_champion` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_C6CA20586AFF14B` (`id_muscle_reference_id`),
  KEY `IDX_C6CA205E26D1A1C` (`id_champion_id`)
) ENGINE=MyISAM AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `exercice_reference`
--

INSERT INTO `exercice_reference` (`id`, `nom`, `pr_champion`, `id_muscle_reference_id`, `id_champion_id`, `xp_par_serie`, `xp_par_exercice`, `xp_par_pr`, `xp_par_champion`) VALUES
(1, 'Développé couché', NULL, 1, NULL, 5, 10, 25, 50),
(2, 'Développé incliné', NULL, 1, NULL, 5, 10, 25, 50),
(3, 'Développé décliné', NULL, 1, NULL, 5, 10, 25, 50),
(4, 'Écarté haltères', NULL, 1, NULL, 5, 10, 25, 50),
(5, 'Pompes', NULL, 1, NULL, 5, 10, 25, 50),
(6, 'Tractions pronation', NULL, 2, NULL, 5, 10, 25, 50),
(7, 'Tractions supination', NULL, 2, NULL, 5, 10, 25, 50),
(8, 'Rowing barre', NULL, 2, NULL, 5, 10, 25, 50),
(9, 'Rowing haltère', NULL, 2, NULL, 5, 10, 25, 50),
(10, 'Tirage vertical', NULL, 2, NULL, 5, 10, 25, 50),
(11, 'Tirage horizontal', NULL, 2, NULL, 5, 10, 25, 50),
(12, 'Développé militaire', NULL, 3, NULL, 5, 10, 25, 50),
(13, 'Développé haltères', NULL, 3, NULL, 5, 10, 25, 50),
(14, 'Élévations latérales', NULL, 3, NULL, 5, 10, 25, 50),
(15, 'Élévations frontales', NULL, 3, NULL, 5, 10, 25, 50),
(16, 'Oiseau', NULL, 3, NULL, 5, 10, 25, 50),
(17, 'Curl barre', NULL, 4, NULL, 5, 10, 25, 50),
(18, 'Curl haltères', NULL, 4, NULL, 5, 10, 25, 50),
(19, 'Curl incliné', NULL, 4, NULL, 5, 10, 25, 50),
(20, 'Curl marteau', NULL, 4, NULL, 5, 10, 25, 50),
(21, 'Développé couché prise serrée', NULL, 5, NULL, 5, 10, 25, 50),
(22, 'Dips', NULL, 5, NULL, 5, 10, 25, 50),
(23, 'Extension triceps poulie', NULL, 5, NULL, 5, 10, 25, 50),
(24, 'Barre au front', NULL, 5, NULL, 5, 10, 25, 50),
(25, 'Curl poignets', NULL, 6, NULL, 5, 10, 25, 50),
(26, 'Extension poignets', NULL, 6, NULL, 5, 10, 25, 50),
(27, 'Crunch', NULL, 7, NULL, 5, 10, 25, 50),
(28, 'Crunch lesté', NULL, 7, NULL, 5, 10, 25, 50),
(29, 'Relevé de jambes', NULL, 7, NULL, 5, 10, 25, 50),
(30, 'Gainage', NULL, 7, NULL, 5, 10, 25, 50),
(31, 'Squat', NULL, 8, NULL, 5, 10, 25, 50),
(32, 'Presse à cuisses', NULL, 8, NULL, 5, 10, 25, 50),
(33, 'Leg extension', NULL, 8, NULL, 5, 10, 25, 50),
(34, 'Fentes', NULL, 8, NULL, 5, 10, 25, 50),
(35, 'Leg curl', NULL, 9, NULL, 5, 10, 25, 50),
(36, 'Soulevé de terre jambes tendues', NULL, 9, NULL, 5, 10, 25, 50),
(37, 'Good morning', NULL, 9, NULL, 5, 10, 25, 50),
(38, 'Hip thrust', NULL, 10, NULL, 5, 10, 25, 50),
(39, 'Abduction machine', NULL, 10, NULL, 5, 10, 25, 50),
(40, 'Fentes bulgares', NULL, 10, NULL, 5, 10, 25, 50),
(41, 'Mollets debout', NULL, 11, NULL, 5, 10, 25, 50),
(42, 'Mollets assis', NULL, 11, NULL, 5, 10, 25, 50),
(43, 'Shrugs barre', 25, 12, 2, 5, 10, 25, 50),
(44, 'Shrugs haltères', NULL, 12, NULL, 5, 10, 25, 50);

-- --------------------------------------------------------

--
-- Structure de la table `exercice_seance`
--

DROP TABLE IF EXISTS `exercice_seance`;
CREATE TABLE IF NOT EXISTS `exercice_seance` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ordre` int NOT NULL,
  `xp_gagnee` int NOT NULL,
  `id_exercice_reference_id` int NOT NULL,
  `id_muscle_seance_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_6F22A14690863CF` (`id_exercice_reference_id`),
  KEY `IDX_6F22A146E623D7F` (`id_muscle_seance_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `exercice_seance`
--

INSERT INTO `exercice_seance` (`id`, `ordre`, `xp_gagnee`, `id_exercice_reference_id`, `id_muscle_seance_id`) VALUES
(12, 1, 25, 1, 11),
(13, 1, 25, 1, 12),
(14, 1, 75, 9, 13),
(15, 1, 90, 43, 14);

-- --------------------------------------------------------

--
-- Structure de la table `messenger_messages`
--

DROP TABLE IF EXISTS `messenger_messages`;
CREATE TABLE IF NOT EXISTS `messenger_messages` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `body` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `headers` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue_name` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `available_at` datetime NOT NULL,
  `delivered_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750` (`queue_name`,`available_at`,`delivered_at`,`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `muscle_reference`
--

DROP TABLE IF EXISTS `muscle_reference`;
CREATE TABLE IF NOT EXISTS `muscle_reference` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `muscle_reference`
--

INSERT INTO `muscle_reference` (`id`, `nom`) VALUES
(1, 'Pectoraux'),
(2, 'Dos'),
(3, 'Épaules'),
(4, 'Biceps'),
(5, 'Triceps'),
(6, 'Avant-bras'),
(7, 'Abdominaux'),
(8, 'Quadriceps'),
(9, 'Ischio-jambiers'),
(10, 'Fessiers'),
(11, 'Mollets'),
(12, 'Trapèzes');

-- --------------------------------------------------------

--
-- Structure de la table `muscle_seance`
--

DROP TABLE IF EXISTS `muscle_seance`;
CREATE TABLE IF NOT EXISTS `muscle_seance` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ordre` int NOT NULL,
  `id_seance_id` int NOT NULL,
  `id_muscle_reference_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_3E2C985B634CC6B3` (`id_seance_id`),
  KEY `IDX_3E2C985B86AFF14B` (`id_muscle_reference_id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `muscle_seance`
--

INSERT INTO `muscle_seance` (`id`, `ordre`, `id_seance_id`, `id_muscle_reference_id`) VALUES
(14, 1, 12, 12),
(13, 1, 11, 2),
(12, 1, 10, 1);

-- --------------------------------------------------------

--
-- Structure de la table `pr`
--

DROP TABLE IF EXISTS `pr`;
CREATE TABLE IF NOT EXISTS `pr` (
  `id` int NOT NULL AUTO_INCREMENT,
  `poids` double NOT NULL,
  `date` datetime NOT NULL,
  `id_user_id` int DEFAULT NULL,
  `id_exercice_reference_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_D0ED7B1979F37AE5` (`id_user_id`),
  KEY `IDX_D0ED7B19690863CF` (`id_exercice_reference_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `pr`
--

INSERT INTO `pr` (`id`, `poids`, `date`, `id_user_id`, `id_exercice_reference_id`) VALUES
(5, 25, '2026-08-19 20:09:13', 2, 1),
(6, 25, '2026-08-19 20:10:01', 2, 9),
(7, 25, '2026-08-20 13:46:34', 2, 43);

-- --------------------------------------------------------

--
-- Structure de la table `rang`
--

DROP TABLE IF EXISTS `rang`;
CREATE TABLE IF NOT EXISTS `rang` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `xp_min` int NOT NULL,
  `ordre` int NOT NULL,
  `icone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `couleur` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `rang`
--

INSERT INTO `rang` (`id`, `nom`, `xp_min`, `ordre`, `icone`, `couleur`) VALUES
(2, 'Bronze I', 1, 2, 'bronze1.png', '#D17D00'),
(3, 'Bronze II', 2000, 3, 'bronze2.png', '#B86F00'),
(4, 'Bronze III', 5000, 4, 'bronze3.png', '#9E5F00'),
(5, 'Argent I', 9000, 5, 'argent1.png', '#E0E0E0'),
(6, 'Argent II', 14000, 6, 'argent2.png', '#BDBDBD'),
(7, 'Argent III', 20000, 7, 'argent3.png', '#9E9E9E'),
(8, 'Or I', 27000, 8, 'or1.png', '#FFD700'),
(9, 'Or II', 35000, 9, 'or2.png', '#E5B800'),
(10, 'Or III', 44000, 10, 'or3.png', '#C99F00'),
(11, 'Platine I', 54000, 11, 'platine1.png', '#E5E4E2'),
(12, 'Platine II', 65000, 12, 'platine2.png', '#BFC1C2'),
(13, 'Platine III', 77000, 13, 'platine3.png', '#9FA3A5'),
(14, 'Diamant I', 90000, 14, 'diamant1.png', '#00D9FF'),
(15, 'Diamant II', 105000, 15, 'diamant2.png', '#00A8CC'),
(16, 'Diamant III', 120000, 16, 'diamant3.png', '#007A99'),
(17, 'Titan', 140000, 17, 'titan.png', '#A855F7'),
(18, 'Colosse', 165000, 18, 'colosse.png', '#E63946'),
(19, 'Légende', 200000, 19, 'legende.png', '#FFD700'),
(1, 'Non Classé', 0, 1, 'nonClasse.png', '#3B3B3B');

-- --------------------------------------------------------

--
-- Structure de la table `seance`
--

DROP TABLE IF EXISTS `seance`;
CREATE TABLE IF NOT EXISTS `seance` (
  `id` int NOT NULL AUTO_INCREMENT,
  `date` datetime NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time DEFAULT NULL,
  `xp_gagnee` int DEFAULT NULL,
  `id_user_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_DF7DFD0E79F37AE5` (`id_user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `seance`
--

INSERT INTO `seance` (`id`, `date`, `heure_debut`, `heure_fin`, `xp_gagnee`, `id_user_id`) VALUES
(10, '2026-08-19 20:09:01', '20:09:01', '20:09:19', 35, 2),
(11, '2026-08-19 20:09:49', '20:09:49', '20:10:05', 85, 2),
(12, '2026-08-20 13:45:41', '13:45:41', '13:46:36', 100, 2);

-- --------------------------------------------------------

--
-- Structure de la table `serie`
--

DROP TABLE IF EXISTS `serie`;
CREATE TABLE IF NOT EXISTS `serie` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ordre` int NOT NULL,
  `repetition` int NOT NULL,
  `poids` double NOT NULL,
  `id_exercice_id` int NOT NULL,
  `xp_gagnee` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_AA3A933491C6CF6F` (`id_exercice_id`)
) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `serie`
--

INSERT INTO `serie` (`id`, `ordre`, `repetition`, `poids`, `id_exercice_id`, `xp_gagnee`) VALUES
(29, 3, 20, 20, 14, 5),
(28, 2, 20, 25, 14, 30),
(27, 1, 20, 20, 14, 30),
(26, 3, 20, 20, 13, 5),
(25, 2, 20, 25, 13, 30),
(24, 1, 20, 20, 13, 30),
(30, 1, 10, 25, 15, 80);

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `roles` json NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_naissance` date NOT NULL,
  `xp` int NOT NULL,
  `date_inscription` datetime NOT NULL,
  `poids` double DEFAULT NULL,
  `taille` int DEFAULT NULL,
  `visible` tinyint(1) NOT NULL,
  `banni` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_IDENTIFIER_USERNAME` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `username`, `roles`, `password`, `nom`, `prenom`, `date_naissance`, `xp`, `date_inscription`, `poids`, `taille`, `visible`, `banni`) VALUES
(2, '4ntho', '[\"ROLE_USER\"]', '$2y$13$nhEjdRIIkM996fWEv1Dx8.3zlxsdnxACcWp9yII/ANPBIZaW.7lIq', 'Marandon', 'Anthony', '2001-05-27', 100, '2026-08-17 19:50:12', 74.55, 184, 1, 0);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
