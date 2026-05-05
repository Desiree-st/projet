-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3307
-- Généré le : mar. 14 avr. 2026 à 17:04
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `dk_boutik`
--

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id_commande` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `date_commande` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_ttc` decimal(10,2) NOT NULL,
  `statut` enum('en attente','payée','expédiée') DEFAULT 'en attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id_commande`, `id_utilisateur`, `date_commande`, `total_ttc`, `statut`) VALUES
(7, 1, '2026-04-12 22:18:42', 62.90, 'en attente'),
(8, 1, '2026-04-12 22:51:24', 156.00, 'en attente'),
(9, 1, '2026-04-12 22:54:39', 19.00, 'en attente'),
(10, 1, '2026-04-13 00:24:31', 56.40, 'en attente'),
(11, 1, '2026-04-13 08:59:22', 56.40, 'en attente'),
(12, 1, '2026-04-13 09:16:50', 24.90, 'en attente'),
(13, 1, '2026-04-14 12:49:29', 104.00, 'en attente');

-- --------------------------------------------------------

--
-- Structure de la table `commentaires`
--

CREATE TABLE `commentaires` (
  `id` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `message` text NOT NULL,
  `date_commentaire` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commentaires`
--

INSERT INTO `commentaires` (`id`, `id_utilisateur`, `message`, `date_commentaire`) VALUES
(1, 2, 'moi', '2026-04-12 22:34:47'),
(2, 2, 'mp', '2026-04-12 22:51:56'),
(3, 5, ',olkplp', '2026-04-12 22:55:35'),
(4, 2, 'jkokp', '2026-04-12 23:02:29'),
(5, 2, 'hjk', '2026-04-12 23:30:10'),
(6, 2, 'n j', '2026-04-13 00:47:16'),
(7, 2, 'sdfghjk', '2026-04-13 09:13:17'),
(8, 2, 'NJ', '2026-04-14 12:18:36'),
(9, 6, 'trop bon', '2026-04-14 14:35:46');

-- --------------------------------------------------------

--
-- Structure de la table `details_commandes`
--

CREATE TABLE `details_commandes` (
  `id_detail` int(11) NOT NULL,
  `id_commande` int(11) NOT NULL,
  `id_produit` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `details_commandes`
--

INSERT INTO `details_commandes` (`id_detail`, `id_commande`, `id_produit`, `quantite`, `prix_unitaire`) VALUES
(1, 7, 1, 1, 24.90),
(2, 7, 2, 2, 19.00),
(3, 8, 1, 5, 24.90),
(4, 8, 2, 1, 19.00),
(5, 8, 3, 1, 12.50),
(6, 9, 2, 1, 19.00),
(7, 10, 1, 1, 24.90),
(8, 10, 3, 1, 12.50),
(9, 10, 2, 1, 19.00),
(10, 11, 1, 1, 24.90),
(11, 11, 3, 1, 12.50),
(12, 11, 2, 1, 19.00),
(13, 12, 1, 1, 24.90),
(14, 13, 9, 1, 79.00),
(15, 13, 8, 1, 25.00);

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id_message` int(11) NOT NULL,
  `nom_visiteur` varchar(100) NOT NULL,
  `email_visiteur` varchar(100) NOT NULL,
  `sujet` varchar(255) DEFAULT NULL,
  `contenu` text NOT NULL,
  `date_envoi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

CREATE TABLE `produits` (
  `id_produit` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `prix` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 10,
  `categorie` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id_produit`, `nom`, `description`, `prix`, `stock`, `categorie`) VALUES
(1, 'Sérum Éclat 20%', 'Concentré pur à la vitamine C pour une peau lumineuse.', 24.90, 50, 'Soin'),
(2, 'Crème Illuminatrice', 'Hydratation longue durée et effet glow immédiat.', 19.00, 30, 'Soin'),
(3, 'Nettoyant Doux', 'Élimine les impuretés et booste l’éclat au quotidien.', 12.50, 100, 'Nettoyant'),
(4, 'Masque Éclat Minute', 'Un boost d\'énergie immédiat pour les peaux ternes.', 15.00, 25, 'Soin'),
(5, 'Contour des Yeux', 'Réduit les cernes et illumine le regard instantanément.', 17.50, 20, 'Soin'),
(6, 'Lotion Tonique', 'Parfait pour préparer la peau à recevoir son sérum.', 11.00, 30, 'Nettoyant'),
(7, 'Duo Nuit Intense', 'Kit 2 produits : 1 Crème Riche Régénérante + 1 Huile de Nuit Précieuse.', 45.00, 15, 'Coffret'),
(8, 'Kit Voyage Essentiel', 'Kit 3 produits : Gel Nettoyant (30ml), Crème de Jour (15ml), Eau Micellaire (50ml).', 25.00, 40, 'Coffret'),
(9, 'Kit Éclat Rubis', 'Kit 5 produits : Gelée Nettoyante, Sérum Élixir, Crème Velours, Masque Éclat + Trousse.', 79.00, 10, 'Coffret'),
(10, 'Coffret Vitamine Power', 'Kit 4 produits : Mousse Nettoyante, Sérum 20%, Crème Illuminatrice, Soin Contour des yeux.', 55.00, 12, 'Coffret'),
(11, 'Crème Riche Régénérante', 'Nourrit intensément les peaux sèches pendant le sommeil.', 22.00, 50, 'Soin'),
(12, 'Soin Nuit Détox', 'Élimine les toxines pour un teint frais au réveil.', 19.50, 50, 'Soin'),
(13, 'Masque Nuit Anti-Âge', 'Lisse les ridules et raffermit les traits du visage.', 26.00, 50, 'Soin'),
(14, 'Baume Apaisant Lavande', 'Aide à la relaxation grâce aux huiles essentielles.', 18.00, 50, 'Soin'),
(15, 'Gel-Crème Hydratant', 'Texture légère pour une hydratation sans effet gras.', 21.00, 50, 'Soin'),
(16, 'Huile de Nuit Précieuse', 'Mélange d\'huiles rares pour un éclat velouté.', 35.00, 50, 'Huile'),
(17, 'Gel Purifiant Intense', 'Élimine l\'excès de sébum et les impuretés quotidiennes.', 12.50, 100, 'Nettoyant'),
(18, 'Mousse Nettoyante Nuage', 'Une texture aérienne pour les peaux les plus sensibles.', 14.00, 100, 'Nettoyant'),
(19, 'Gel Gommant Éclat', 'Aux micro-perles de jojoba pour un grain de peau affiné.', 16.00, 100, 'Nettoyant'),
(20, 'Nettoyant au Charbon', 'Action détoxifiante contre les points noirs et la pollution.', 13.50, 100, 'Nettoyant'),
(21, 'Huile Lavante Relipidante', 'Nettoie et hydrate pour éviter les tiraillements.', 18.00, 100, 'Nettoyant'),
(22, 'Eau Micellaire Fraîche', 'Démaquille et nettoie en un seul geste sans rinçage.', 10.00, 100, 'Nettoyant'),
(23, 'Palette Smoky Eyes', '12 teintes haute pigmentation pour un regard intense et sophistiqué.', 32.00, 50, 'Maquillage'),
(24, 'Rouge à Lèvres Mat', 'Tenue longue durée avec un fini velouté. Enrichi en huiles naturelles.', 24.90, 50, 'Maquillage'),
(25, 'Fond de Teint Longue Tenue', 'Couvrance modulable pour un teint parfait toute la journée.', 29.00, 50, 'Maquillage'),
(26, 'Mascara Volume Extrême', 'Allonge et volumise les cils pour un regard spectaculaire.', 18.00, 50, 'Maquillage'),
(27, 'Blush Bonne Mine', 'Teinte rosée naturelle pour illuminer le visage en un geste.', 16.00, 50, 'Maquillage'),
(28, 'Coffret Maquillage Complet', 'Tout l\'essentiel pour un maquillage parfait : yeux, lèvres et teint.', 75.00, 20, 'Maquillage'),
(29, 'Floral Élégance', 'Fragrance florale délicate avec des notes de jasmin et de rose.', 49.00, 30, 'Parfum'),
(30, 'Oud Mystérieux', 'Parfum oriental envoûtant aux notes de bois de santal et d\'oud.', 65.00, 30, 'Parfum'),
(31, 'Fraîcheur d\'Été', 'Une explosion de fraîcheur avec des notes d\'agrumes et de menthe.', 38.00, 40, 'Parfum'),
(32, 'Rose Noire', 'Un parfum sensuel et profond autour de la rose noire et du musc.', 58.00, 30, 'Parfum'),
(33, 'Vanille Dorée', 'Douceur gourmande à la vanille bourbon et au caramel chaud.', 44.00, 30, 'Parfum'),
(34, 'Coffret Prestige 3 Parfums', 'Coffret découverte avec 3 fragrances emblématiques en format voyage.', 89.00, 15, 'Parfum');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id_utilisateur` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('client','admin') DEFAULT 'client',
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_utilisateur`, `nom`, `prenom`, `email`, `mot_de_passe`, `role`, `date_inscription`) VALUES
(1, 'Kehasse', 'Ange', 'contact@dkboutik.fr', '123456', 'client', '2026-04-12 22:00:08'),
(2, 'OULAI', 'Kehasse', 'Jijitiebi@gmail.com', '$2y$10$hw/5.AGgSrLz826SllG2wetlCHnjMhNk6d6PX11iqha/VCty.MG3S', 'client', '2026-04-12 22:28:37'),
(5, 'OULA', 'Kehass', 'Jijitieb@gmail.com', '$2y$10$PbwvpxI/Ce0OiCFNffQo5OAlKUqffsurs25QSnTjgb/ClrBzFZ1J.', 'client', '2026-04-12 22:55:30'),
(6, 'Safer', 'Dellel', 'dellel@gmail.com', '$2y$10$rLGByKEx4ejLXK1U.LcnK.XzHzzjk6PGTJMkzvSCn5no8b1PULUCW', 'client', '2026-04-14 14:35:33');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id_commande`),
  ADD KEY `fk_commande_user` (`id_utilisateur`);

--
-- Index pour la table `commentaires`
--
ALTER TABLE `commentaires`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `details_commandes`
--
ALTER TABLE `details_commandes`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `fk_detail_commande` (`id_commande`),
  ADD KEY `fk_detail_produit` (`id_produit`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id_message`);

--
-- Index pour la table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id_produit`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id_commande` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `commentaires`
--
ALTER TABLE `commentaires`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `details_commandes`
--
ALTER TABLE `details_commandes`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id_message` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `produits`
--
ALTER TABLE `produits`
  MODIFY `id_produit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `fk_commande_user` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `commentaires`
--
ALTER TABLE `commentaires`
  ADD CONSTRAINT `commentaires_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `details_commandes`
--
ALTER TABLE `details_commandes`
  ADD CONSTRAINT `fk_detail_commande` FOREIGN KEY (`id_commande`) REFERENCES `commandes` (`id_commande`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detail_produit` FOREIGN KEY (`id_produit`) REFERENCES `produits` (`id_produit`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
