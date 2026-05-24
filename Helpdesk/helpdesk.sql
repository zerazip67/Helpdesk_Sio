-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 24 mai 2026 à 16:02
-- Version du serveur : 9.1.0
-- Version de PHP : 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


CREATE DATABASE IF NOT EXISTS helpdesk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE helpdesk;

CREATE USER IF NOT EXISTS 'admin'@'localhost' IDENTIFIED BY 'admin';
GRANT ALL PRIVILEGES ON helpdesk.* TO 'admin'@'localhost';
FLUSH PRIVILEGES;

DROP TABLE IF EXISTS `commentaires`;
CREATE TABLE IF NOT EXISTS `commentaires` (
  `id` int NOT NULL AUTO_INCREMENT,
  `libelleCommentaire` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_commentaire` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `id_ticket` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_ticket` (`id_ticket`),
  KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `commentaires`
--

INSERT INTO `commentaires` (`id`, `libelleCommentaire`, `date_commentaire`, `id_ticket`, `id_utilisateur`) VALUES
(1, 'Bonjour, compte débloqué !', '2026-05-24 15:18:51', 5, 1),
(2, 'Merci !', '2026-05-24 15:19:20', 5, 2);

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `libelle` (`libelle`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `roles`
--

INSERT INTO `roles` (`id`, `libelle`) VALUES
(1, 'client'),
(2, 'technicien');

-- --------------------------------------------------------

--
-- Structure de la table `tickets`
--

DROP TABLE IF EXISTS `tickets`;
CREATE TABLE IF NOT EXISTS `tickets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_statut` int DEFAULT '1',
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `id_client` int DEFAULT NULL,
  `id_technicien` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_statut` (`id_statut`),
  KEY `id_client` (`id_client`),
  KEY `id_technicien` (`id_technicien`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `tickets`
--

INSERT INTO `tickets` (`id`, `titre`, `description`, `id_statut`, `date_creation`, `id_client`, `id_technicien`) VALUES
(1, 'Problème d\'accès VPN', 'Impossible de me connecter au réseau de l\'entreprise depuis mon domicile, erreur 806.', 2, '2026-05-24 13:19:46', 2, 1),
(2, 'Dysfonctionnement imprimante RH', 'L\'imprimante du service RH affiche un bourrage papier constant alors qu\'aucun papier n\'est coincé.', 2, '2026-05-24 13:19:46', 2, 1),
(3, 'Demande d\'installation de logiciel', 'Besoin de l\'installation du logiciel Notepad++ sur mon poste de travail.', 1, '2026-05-24 13:19:46', 2, NULL),
(4, 'Écran noir au démarrage', 'Le PC s\'allume, les ventilateurs tournent, mais l\'écran reste désespérément noir.', 2, '2026-05-24 13:19:46', 2, 1),
(5, 'Oubli de mot de passe Windows', 'Session bloquée suite à 3 tentatives infructueuses ce matin.', 2, '2026-05-24 13:19:46', 2, 1),
(6, 'Lenteur réseau sur le poste 104', 'Les transferts de fichiers vers le serveur de stockage prennent un temps anormal.', 3, '2026-05-24 13:19:46', 2, 1),
(9, 'test', 'test', 1, '2026-05-24 13:43:43', 2, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `ticketstatus`
--

DROP TABLE IF EXISTS `ticketstatus`;
CREATE TABLE IF NOT EXISTS `ticketstatus` (
  `id` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `libelle` (`libelle`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `ticketstatus`
--

INSERT INTO `ticketstatus` (`id`, `libelle`) VALUES
(1, 'Ouvert'),
(2, 'En cours'),
(3, 'Clôturé');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `login` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_role` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `login` (`login`),
  KEY `id_role` (`id_role`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `login`, `email`, `mot_de_passe`, `id_role`) VALUES
(1, 'Pierre Technique', 'admin', 'pierre@test.com', '$2y$10$QXZtcTXtExDp/OKgcGEl9.UP1Jpv6D3LPXCejcsl7SuyKI5Splzei', 2),
(2, 'Jean dupont', 'jdupont', 'jdupont@test.com', '$2y$10$rbwM3CujVKmb2pwEwOz6bekqPAscDrGPogixM5XHg5l47sBpjovi6', 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
