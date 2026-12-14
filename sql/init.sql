-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : lun. 05 jan. 2026 à 14:30
-- Version du serveur : 11.8.3-MariaDB-0+deb13u1 from Debian
-- Version de PHP : 8.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `reseausocial`
--

-- --------------------------------------------------------

--
-- Structure de la table `admins`
--

CREATE TABLE `admins` (
  `id_admin` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admins`
--

INSERT INTO `admins` (`id_admin`, `email`, `password`) VALUES
(1, 'admin@reseau.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- --------------------------------------------------------

--
-- Structure de la table `blocked_tweets`
--

CREATE TABLE `blocked_tweets` (
  `id_block` int(11) NOT NULL,
  `id_tweet` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `date_block` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `comments`
--

CREATE TABLE `comments` (
  `id_comment` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_tweet` int(11) NOT NULL,
  `contenu` text NOT NULL,
  `date_commentaire` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `comments`
--

INSERT INTO `comments` (`id_comment`, `id_user`, `id_tweet`, `contenu`, `date_commentaire`) VALUES
(1, 2, 1, 'Bravo pour ton premier tweet !', '2025-11-17 16:07:54'),
(2, 3, 1, 'Bienvenue 😁', '2025-11-17 16:07:54'),
(3, 1, 2, 'Courage pour la nuit de code !', '2025-11-17 16:07:54'),
(4, 4, 4, 'Superbe photo !', '2025-11-17 16:07:54'),
(5, 6, 5, 'Je valide complètement ☕🔥', '2025-11-17 16:07:54'),
(6, 5, 6, 'Force pour la SAÉ !', '2025-11-17 16:07:54');

-- --------------------------------------------------------

--
-- Structure de la table `follows`
--

CREATE TABLE `follows` (
  `follower_id` int(11) NOT NULL,
  `followed_id` int(11) NOT NULL,
  `date_follow` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `follows`
--

INSERT INTO `follows` (`follower_id`, `followed_id`, `date_follow`) VALUES
(1, 2, '2025-11-17 16:07:54'),
(1, 3, '2025-11-17 16:07:54'),
(2, 1, '2025-11-17 16:07:54'),
(3, 4, '2025-11-17 16:07:54'),
(4, 5, '2025-11-17 16:07:54'),
(5, 6, '2025-11-17 16:07:54'),
(6, 1, '2025-11-17 16:07:54'),
(6, 2, '2025-11-17 16:07:54'),
(6, 3, '2025-11-17 16:07:54');

-- --------------------------------------------------------

--
-- Structure de la table `likes`
--

CREATE TABLE `likes` (
  `id_like` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_tweet` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `likes`
--

INSERT INTO `likes` (`id_like`, `id_user`, `id_tweet`, `created_at`) VALUES
(1, 1, 2, '2025-11-17 16:07:54'),
(2, 2, 1, '2025-11-17 16:07:54'),
(3, 3, 4, '2025-11-17 16:07:54'),
(4, 4, 5, '2025-11-17 16:07:54'),
(5, 5, 6, '2025-11-17 16:07:54'),
(6, 6, 1, '2025-11-17 16:07:54'),
(7, 1, 6, '2025-11-17 16:07:54'),
(8, 3, 2, '2025-11-17 16:07:54'),
(9, 7, 13, '2025-11-21 09:59:56');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id_message` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `contenu` text NOT NULL,
  `date_envoi` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id_message`, `sender_id`, `receiver_id`, `contenu`, `date_envoi`) VALUES
(1, 7, 2, 'salut', '2025-11-21 12:13:11');

-- --------------------------------------------------------

--
-- Structure de la table `tweets`
--

CREATE TABLE `tweets` (
  `id_tweet` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `contenu` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `date_publication` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `tweets`
--

INSERT INTO `tweets` (`id_tweet`, `id_user`, `contenu`, `image_url`, `date_publication`) VALUES
(1, 1, 'Premier tweet ! Trop cool ce réseau 😄', NULL, '2025-11-17 16:07:54'),
(2, 2, 'Je code du PHP toute la nuit… j’adore 🤓', NULL, '2025-11-17 16:07:54'),
(3, 3, 'Qui veut jouer à Smash ce soir ?', NULL, '2025-11-17 16:07:54'),
(4, 4, 'Photo du jour !', 'photo1.jpg', '2025-11-17 16:07:54'),
(5, 5, 'Le café du matin, c’est sacré.', 'cafe.jpg', '2025-11-17 16:07:54'),
(6, 6, 'On avance fort sur la SAÉ S3.01 💪', NULL, '2025-11-17 16:07:54'),
(7, 1, 'Quelqu’un a une astuce pour MySQL ? 🤔', NULL, '2025-11-17 16:07:54'),
(8, 3, 'Le soleil tape trop aujourd’hui 🥵', NULL, '2025-11-17 16:07:54'),
(9, 2, 'Work in progress: mon site MVC', 'wip.png', '2025-11-17 16:07:54'),
(10, 4, 'Nouveau projet photo, bientôt du lourd…', NULL, '2025-11-17 16:07:54'),
(11, 1, 'Ma première publication sur SocialFlow ! Trop cool ce projet 🎉', NULL, '2025-11-17 16:39:24'),
(12, 1, 'On avance sur la SAÉ 301… courage à tous 😂🔥', NULL, '2025-11-18 16:39:24'),
(13, 1, 'Il fait trop froid aujourd’hui ❄️ quelqu’un d’autre ressent ça ?', 'post1.jpg', '2025-11-19 11:39:24'),
(14, 2, 'Petit café avant de coder toute la nuit ☕💻', NULL, '2025-11-16 16:39:24'),
(15, 2, 'Vue incroyable depuis le campus aujourd’hui 😍', 'campus.jpg', '2025-11-17 16:39:24'),
(16, 2, 'Je viens de terminer l’authentification MVC, ça marche 🔒💪', NULL, '2025-11-19 15:39:24'),
(17, 3, 'Quelqu’un pour réviser R305 ce week-end ? 😭', NULL, '2025-11-15 16:39:24'),
(18, 3, 'Pause bien méritée 🍔😌', 'burger.png', '2025-11-19 14:39:24'),
(19, 3, 'Les partiels arrivent trop vite…', NULL, '2025-11-18 20:39:24'),
(20, 4, 'Nouveau setup de bureau ✨', 'setup.jpg', '2025-11-16 16:39:24'),
(21, 4, 'Je teste SocialFlow, c’est lourd !', NULL, '2025-11-19 06:39:24'),
(22, 4, 'Jour 1 : refaire tout mon code proprement. Jour 2 : casser tout. Jour 3 : recommencer. 😭', NULL, '2025-11-19 10:39:24'),
(23, 5, 'Quelqu’un veut jouer ce soir ? 🎮🔥', 'gaming.png', '2025-11-17 16:39:24'),
(24, 5, 'J’ai enfin compris PDO prepare() 😭', NULL, '2025-11-18 16:39:24'),
(25, 5, 'Le MVC c’est dur mais stylé quand ça marche.', NULL, '2025-11-19 15:54:24'),
(26, 6, 'Ciel magnifique ce matin 🌅', 'sunrise.png', '2025-11-16 16:39:24'),
(27, 6, 'Petit test de publication depuis mon téléphone 📱', NULL, '2025-11-17 16:39:24'),
(28, 6, 'J’avance sur le front HTML/CSS 💙', NULL, '2025-11-19 08:39:24'),
(29, 7, 'Team PHP ou Team Python ? 😏', NULL, '2025-11-14 16:39:24'),
(30, 7, 'Break sushi 🍣👌', 'sushi.jpg', '2025-11-19 13:39:24');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `bio` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT 'default.png',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id_user`, `email`, `password`, `username`, `bio`, `photo`, `created_at`) VALUES
(1, 'alice@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'alice', 'Étudiante passionnée par le web.', 'alice.png', '2025-11-17 16:07:54'),
(2, 'bob@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'bob', 'Développeur backend.', 'bob.png', '2025-11-17 16:07:54'),
(3, 'charlie@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'charlie', 'Je tweete du lourd 💥', 'charlie.png', '2025-11-17 16:07:54'),
(4, 'diane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'diane', 'Photographe amateur 📸', 'diane.png', '2025-11-17 16:07:54'),
(5, 'eva@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'eva', 'J’aime le café ☕', 'eva.png', '2025-11-17 16:07:54'),
(6, 'hamza@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'hamza', 'Créateur du projet Twitter-like 😎', 'hamza.png', '2025-11-17 16:07:54'),
(7, 'demo@example.com', '$2y$12$QR0OwhxXKgrvItd09uhTkuPHbMMtS5zmxIVu2lLrxdzrnOF3yJJUa', 'test', NULL, 'default.png', '2025-11-17 17:19:47');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `blocked_tweets`
--
ALTER TABLE `blocked_tweets`
  ADD PRIMARY KEY (`id_block`),
  ADD KEY `id_tweet` (`id_tweet`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Index pour la table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id_comment`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_tweet` (`id_tweet`),
  ADD KEY `idx_comments_date` (`date_commentaire`);

--
-- Index pour la table `follows`
--
ALTER TABLE `follows`
  ADD PRIMARY KEY (`follower_id`,`followed_id`),
  ADD KEY `followed_id` (`followed_id`),
  ADD KEY `idx_follows_user` (`follower_id`,`followed_id`);

--
-- Index pour la table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id_like`),
  ADD UNIQUE KEY `id_user` (`id_user`,`id_tweet`),
  ADD KEY `id_tweet` (`id_tweet`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id_message`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Index pour la table `tweets`
--
ALTER TABLE `tweets`
  ADD PRIMARY KEY (`id_tweet`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `idx_tweets_date` (`date_publication`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admins`
--
ALTER TABLE `admins`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `blocked_tweets`
--
ALTER TABLE `blocked_tweets`
  MODIFY `id_block` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `comments`
--
ALTER TABLE `comments`
  MODIFY `id_comment` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `likes`
--
ALTER TABLE `likes`
  MODIFY `id_like` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id_message` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `tweets`
--
ALTER TABLE `tweets`
  MODIFY `id_tweet` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `blocked_tweets`
--
ALTER TABLE `blocked_tweets`
  ADD CONSTRAINT `blocked_tweets_ibfk_1` FOREIGN KEY (`id_tweet`) REFERENCES `tweets` (`id_tweet`) ON DELETE CASCADE,
  ADD CONSTRAINT `blocked_tweets_ibfk_2` FOREIGN KEY (`id_admin`) REFERENCES `admins` (`id_admin`) ON DELETE CASCADE;

--
-- Contraintes pour la table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`id_tweet`) REFERENCES `tweets` (`id_tweet`) ON DELETE CASCADE;

--
-- Contraintes pour la table `follows`
--
ALTER TABLE `follows`
  ADD CONSTRAINT `follows_ibfk_1` FOREIGN KEY (`follower_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `follows_ibfk_2` FOREIGN KEY (`followed_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Contraintes pour la table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`id_tweet`) REFERENCES `tweets` (`id_tweet`) ON DELETE CASCADE;

--
-- Contraintes pour la table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id_user`);

--
-- Contraintes pour la table `tweets`
--
ALTER TABLE `tweets`
  ADD CONSTRAINT `tweets_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

CREATE TABLE IF NOT EXISTS `friend_requests` (
  `id_request` int(11) NOT NULL AUTO_INCREMENT,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `status` enum('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_request`),
  UNIQUE KEY `uniq_friend_req` (`sender_id`,`receiver_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
