-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 14 juil. 2026 à 10:25
-- Version du serveur : 8.4.7
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `les_artisans`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `idad` int NOT NULL AUTO_INCREMENT,
  `user` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mdpad` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`idad`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`idad`, `user`, `mdpad`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Structure de la table `artisans`
--

DROP TABLE IF EXISTS `artisans`;
CREATE TABLE IF NOT EXISTS `artisans` (
  `ida` int NOT NULL AUTO_INCREMENT,
  `idm` int NOT NULL,
  `idvi` int NOT NULL,
  `nom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tele` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mdpa` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `blocka` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'non',
  PRIMARY KEY (`ida`),
  KEY `idm` (`idm`),
  KEY `idv` (`idvi`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `avis`
--

DROP TABLE IF EXISTS `avis`;
CREATE TABLE IF NOT EXISTS `avis` (
  `idv` int NOT NULL AUTO_INCREMENT,
  `idc` int NOT NULL,
  `ids` int NOT NULL,
  `cmt` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `not` int NOT NULL,
  `datev` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idv`),
  KEY `idc` (`idc`),
  KEY `ids` (`ids`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `idcat` int NOT NULL AUTO_INCREMENT,
  `nom_cat` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`idcat`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`idcat`, `nom_cat`) VALUES
(1, 'Bâtiment'),
(2, 'Réparation & Maintenance'),
(3, 'Artisanat traditionnel'),
(4, 'Décoration & Design'),
(5, 'Automobile'),
(6, 'Beauté & Services personnels'),
(7, 'Services à domicile');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

DROP TABLE IF EXISTS `client`;
CREATE TABLE IF NOT EXISTS `client` (
  `idc` int NOT NULL AUTO_INCREMENT,
  `nomc` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `emailc` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mdpc` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `blockc` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'non',
  PRIMARY KEY (`idc`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `demandes`
--

DROP TABLE IF EXISTS `demandes`;
CREATE TABLE IF NOT EXISTS `demandes` (
  `idd` int NOT NULL AUTO_INCREMENT,
  `ids` int NOT NULL,
  `idc` int NOT NULL,
  `datd` int NOT NULL,
  PRIMARY KEY (`idd`),
  KEY `ids` (`ids`),
  KEY `idc` (`idc`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `metires`
--

DROP TABLE IF EXISTS `metires`;
CREATE TABLE IF NOT EXISTS `metires` (
  `idm` int NOT NULL AUTO_INCREMENT,
  `idcat` int NOT NULL,
  `nom_met` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`idm`),
  KEY `idc` (`idcat`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `metires`
--

INSERT INTO `metires` (`idm`, `idcat`, `nom_met`) VALUES
(1, 1, 'Maçon'),
(2, 1, 'Plombier'),
(3, 1, 'Électricien'),
(4, 1, 'Peintre'),
(5, 1, 'Carreleur'),
(6, 1, 'Menuisier aluminium'),
(7, 1, 'Menuisier bois'),
(8, 2, 'Réparateur électroménager'),
(9, 2, 'Réparateur climatisation'),
(10, 2, 'Technicien informatique'),
(11, 2, 'Réparateur téléphone'),
(12, 2, 'Mécanicien auto'),
(13, 2, 'Serrurier'),
(14, 3, 'Ferronnier'),
(15, 3, 'Tapis traditionnel'),
(16, 3, 'Zellige'),
(17, 3, 'Potier'),
(18, 3, 'Céramiste'),
(19, 3, 'Tailleur traditionnel'),
(20, 4, 'Décorateur intérieur'),
(21, 4, 'Designer meuble'),
(22, 4, 'Plâtrier décoratif'),
(23, 4, 'Installateur papier peint'),
(24, 5, 'Électricien auto'),
(25, 5, 'Tôlier'),
(26, 5, 'Peintre auto'),
(27, 5, 'Laveur voiture'),
(28, 6, 'Coiffeur'),
(29, 6, 'Esthéticienne'),
(30, 6, 'Maquilleuse'),
(31, 6, 'Couturière'),
(32, 7, 'Femme de ménage'),
(33, 7, 'Jardinier'),
(34, 7, 'Gardien'),
(35, 7, 'Agent de nettoyage');

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

DROP TABLE IF EXISTS `services`;
CREATE TABLE IF NOT EXISTS `services` (
  `ids` int NOT NULL AUTO_INCREMENT,
  `ida` int NOT NULL,
  `titre` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descp` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `prix` decimal(3,2) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `d_envoi` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ids`),
  KEY `ida` (`ida`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `villes`
--

DROP TABLE IF EXISTS `villes`;
CREATE TABLE IF NOT EXISTS `villes` (
  `idvi` int NOT NULL AUTO_INCREMENT,
  `nomv` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`idvi`)
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `villes`
--

INSERT INTO `villes` (`idvi`, `nomv`) VALUES
(1, 'Casablanca'),
(2, 'Rabat'),
(3, 'Fès'),
(4, 'Tanger'),
(5, 'Marrakech'),
(6, 'Salé'),
(7, 'Meknès'),
(8, 'Agadir'),
(9, 'Oujda'),
(10, 'Kénitra'),
(11, 'Tétouan'),
(12, 'Témara'),
(13, 'Safi'),
(14, 'Mohammédia'),
(15, 'Khouribga'),
(16, 'El Jadida'),
(17, 'Béni Mellal'),
(18, 'Nador'),
(19, 'Taza'),
(20, 'Khémisset'),
(21, 'Larache'),
(22, 'Ksar El Kébir'),
(23, 'Guelmim'),
(24, 'Berrechid'),
(25, 'Fquih Ben Salah'),
(26, 'Taourirt'),
(27, 'Errachidia'),
(28, 'Sidi Slimane'),
(29, 'Oued Zem'),
(30, 'Sidi Kacem'),
(31, 'Khénifra'),
(32, 'Tiznit'),
(33, 'Essaouira'),
(34, 'Taroudant'),
(35, 'Ouarzazate'),
(36, 'Al Hoceïma'),
(37, 'Laâyoune'),
(38, 'Dakhla'),
(39, 'Smara'),
(40, 'Berkane'),
(41, 'Benslimane'),
(42, 'Skhirate'),
(43, 'Bouznika'),
(44, 'Youssoufia'),
(45, 'Sidi Bennour'),
(46, 'Midelt'),
(47, 'Tinghir'),
(48, 'Zagora'),
(49, 'Tan-Tan'),
(50, 'Sidi Ifni'),
(51, 'Tarfaya'),
(52, 'Boujdour'),
(53, 'Aousserd'),
(54, 'Chefchaouen'),
(55, 'Fnideq'),
(56, 'M\'diq'),
(57, 'Asilah'),
(58, 'Martil'),
(59, 'Ksar Sghir'),
(60, 'Guercif'),
(61, 'Jerada'),
(62, 'Ahfir'),
(63, 'Saïdia'),
(64, 'Figuig'),
(65, 'Bouarfa'),
(66, 'Taounate'),
(67, 'Sefrou'),
(68, 'Imouzzer Kandar'),
(69, 'Bhalil'),
(70, 'Missour'),
(71, 'Outat El Haj'),
(72, 'El Hajeb'),
(73, 'Azrou'),
(74, 'Ifrane'),
(75, 'Moulay Idriss Zerhou'),
(76, 'Ain Taoujdate'),
(77, 'Khenichet'),
(78, 'Sidi Yahya El Gharb'),
(79, 'Mehdia'),
(80, 'Had Kourt'),
(81, 'Rommani'),
(82, 'Boujniba'),
(83, 'Oulaâd Teïma'),
(84, 'Aït Melloul'),
(85, 'Inezgane'),
(86, 'Dcheira El Jihadia'),
(87, 'Anza'),
(88, 'Tafraout'),
(89, 'Biougra'),
(90, 'Aït Baha'),
(91, 'Tata'),
(92, 'Akka'),
(93, 'Foum Zguid'),
(94, 'Assa'),
(95, 'Zag'),
(96, 'Mechra Bel Ksiri'),
(97, 'Dar Bouazza'),
(98, 'Bouskoura'),
(99, 'Tit Mellil'),
(100, 'Lahraouiyine');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `artisans`
--
ALTER TABLE `artisans`
  ADD CONSTRAINT `artisans_ibfk_3` FOREIGN KEY (`idm`) REFERENCES `metires` (`idm`) ON DELETE CASCADE,
  ADD CONSTRAINT `artisans_ibfk_4` FOREIGN KEY (`idvi`) REFERENCES `villes` (`idvi`) ON DELETE CASCADE;

--
-- Contraintes pour la table `avis`
--
ALTER TABLE `avis`
  ADD CONSTRAINT `avis_ibfk_3` FOREIGN KEY (`idc`) REFERENCES `client` (`idc`) ON DELETE CASCADE,
  ADD CONSTRAINT `avis_ibfk_4` FOREIGN KEY (`ids`) REFERENCES `services` (`ids`) ON DELETE CASCADE;

--
-- Contraintes pour la table `demandes`
--
ALTER TABLE `demandes`
  ADD CONSTRAINT `demandes_ibfk_3` FOREIGN KEY (`idc`) REFERENCES `client` (`idc`) ON DELETE CASCADE,
  ADD CONSTRAINT `demandes_ibfk_4` FOREIGN KEY (`ids`) REFERENCES `services` (`ids`) ON DELETE CASCADE;

--
-- Contraintes pour la table `metires`
--
ALTER TABLE `metires`
  ADD CONSTRAINT `metires_ibfk_1` FOREIGN KEY (`idcat`) REFERENCES `categories` (`idcat`) ON DELETE CASCADE;

--
-- Contraintes pour la table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`ida`) REFERENCES `artisans` (`ida`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
