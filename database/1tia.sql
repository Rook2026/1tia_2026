-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 23 mai 2025 à 20:52
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.3.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `1tia`
--

-- --------------------------------------------------------

--
-- Structure de la table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `phone` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `lang` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `email_code` varchar(255) DEFAULT NULL,
  `resend_time` timestamp NULL DEFAULT NULL,
  `email_code_expires_at` timestamp NULL DEFAULT NULL,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `password_reset_expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admins`
--

INSERT INTO `admins` (`id`, `lastname`, `firstname`, `username`, `email`, `email_verified_at`, `password`, `status`, `phone`, `image`, `last_login_at`, `remember_token`, `address`, `city`, `state`, `country`, `lang`, `postal_code`, `email_code`, `resend_time`, `email_code_expires_at`, `password_reset_token`, `password_reset_expires_at`, `created_at`, `updated_at`) VALUES
(1, 'Main', 'Admin', 'Main Admin', 'admin@first-tia.com', NULL, '$2y$12$FwMo32CLGGX3eEUIGI6CHe3jzUsuaQ79KiZvoNIduIEE20.QrOMda', 1, NULL, NULL, '2025-03-21 23:53:40', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-13 11:46:43', '2025-03-21 23:53:40'),
(2, 'Main', 'Dev', 'Mr. Dev', 'ever21321@gmail.com', NULL, '$2y$12$pFfL5hIn/KZ6U.u/dqSI9.os8AHWnQCqu906rb42sPXEqogs7LAmC', 1, NULL, NULL, '2025-05-23 17:51:37', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-13 11:46:43', '2025-05-23 17:51:37');

-- --------------------------------------------------------

--
-- Structure de la table `articles`
--

CREATE TABLE `articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `expert_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `slug` varchar(255) NOT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=Pending, 1=Published, 2=Rejected, 3=Active, 4=Inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `article_images`
--

CREATE TABLE `article_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `article_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `article_tags`
--

CREATE TABLE `article_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `article_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `company` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `article_id` bigint(20) UNSIGNED NOT NULL,
  `author_id` bigint(20) UNSIGNED NOT NULL,
  `author_type` varchar(255) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `image` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `value`, `url`, `status`, `image`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'phone', '+2290167617769', 'tel:+2290167617769', 1, NULL, NULL, '2025-05-23 12:57:26', '2025-05-23 12:57:26'),
(2, 'email', 'support@first-tia.com', 'mailto:support@first-tia.com', 1, NULL, NULL, '2025-05-23 12:57:35', '2025-05-23 12:57:35'),
(3, 'address', 'https://github.com/hallame', NULL, 1, NULL, NULL, '2025-05-23 12:57:50', '2025-05-23 12:57:50');

-- --------------------------------------------------------

--
-- Structure de la table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `countries`
--

CREATE TABLE `countries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `iso_code` varchar(3) NOT NULL,
  `country_code` varchar(5) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `countries`
--

INSERT INTO `countries` (`id`, `name`, `iso_code`, `country_code`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Algérie', 'DZ', '+213', 1, NULL, '2025-03-24 10:58:47'),
(2, 'Bénin', 'BJ', '+229', 1, NULL, '2025-03-24 10:58:47'),
(3, 'Burkina Faso', 'BF', '+226', 1, NULL, '2025-03-24 10:58:47'),
(4, 'Burundi', 'BI', '+257', 1, NULL, '2025-03-24 10:58:47'),
(5, 'Cameroun', 'CM', '+237', 1, NULL, '2025-03-24 10:58:47'),
(6, 'République Centrafricaine', 'CF', '+236', 1, NULL, '2025-03-24 10:58:47'),
(7, 'Tchad', 'TD', '+235', 1, NULL, '2025-03-24 10:58:47'),
(8, 'Comores', 'KM', '+269', 1, NULL, '2025-03-24 10:58:47'),
(9, 'Congo-Brazzaville', 'CG', '+242', 1, NULL, '2025-03-24 10:58:47'),
(10, 'Congo-Kinshasa (RDC)', 'CD', '+243', 0, NULL, '2025-03-24 10:58:47'),
(11, 'Côte d\'Ivoire', 'CI', '+225', 1, NULL, '2025-03-24 10:58:47'),
(12, 'Djibouti', 'DJ', '+253', 1, NULL, '2025-03-24 10:58:47'),
(13, 'Égypte', 'EG', '+20', 1, NULL, '2025-03-24 10:58:47'),
(14, 'Guinée Équatoriale', 'GQ', '+240', 1, NULL, '2025-03-24 10:58:47'),
(15, 'Gabon', 'GA', '+241', 1, NULL, '2025-03-24 10:58:47'),
(16, 'Guinée', 'GN', '+224', 1, NULL, '2025-03-24 10:58:47'),
(17, 'Madagascar', 'MG', '+261', 1, NULL, '2025-03-24 10:58:47'),
(18, 'Mali', 'ML', '+223', 1, NULL, '2025-03-24 10:58:47'),
(19, 'Maroc', 'MA', '+212', 1, NULL, '2025-03-24 10:58:47'),
(20, 'Mauritanie', 'MR', '+222', 1, NULL, '2025-03-24 10:58:47'),
(21, 'Maurice', 'MU', '+230', 1, NULL, '2025-03-24 10:58:47'),
(22, 'Niger', 'NE', '+227', 1, NULL, '2025-03-24 10:58:47'),
(23, 'Rwanda', 'RW', '+250', 1, NULL, '2025-03-24 10:58:47'),
(24, 'Sénégal', 'SN', '+221', 1, NULL, '2025-03-24 10:58:47'),
(25, 'Seychelles', 'SC', '+248', 1, NULL, '2025-03-24 10:58:47'),
(26, 'Togo', 'TG', '+228', 1, NULL, '2025-03-24 10:58:47'),
(27, 'Tunisie', 'TN', '+216', 1, NULL, '2025-03-24 10:58:47');

-- --------------------------------------------------------

--
-- Structure de la table `documents`
--

CREATE TABLE `documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_type` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `path` varchar(255) NOT NULL,
  `size` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `domains`
--

CREATE TABLE `domains` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `domains`
--

INSERT INTO `domains` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Infrastructures et Construction', 'Secteur en pleine expansion', 1, '2025-03-24 10:44:43', '2025-03-24 10:44:43'),
(2, 'Énergies Renouvelables et Transition Énergétique', 'Projets soutenus par des bailleurs', 1, '2025-03-24 10:44:43', '2025-03-24 10:44:43'),
(3, 'Agriculture et Agro-industrie', 'Modernisation des chaînes de valeur', 0, '2025-03-24 10:44:43', '2025-04-05 20:04:20'),
(4, 'Digitalisation et IT', 'Explosion des start-ups et gouvernance digitale', 1, '2025-03-24 10:44:43', '2025-03-24 10:44:43'),
(5, 'Santé et Biotechnologies', 'Développement des infrastructures de santé', 1, '2025-03-24 10:44:43', '2025-03-24 10:44:43'),
(6, 'Éducation et Formation', 'Programmes éducatifs adaptés', 1, '2025-03-24 10:44:43', '2025-03-24 10:44:43'),
(7, 'Environnement et Développement Durable', 'Projets liés au climat et biodiversité', 1, '2025-03-24 10:44:43', '2025-03-24 10:44:43'),
(8, 'Finance et Investissements', 'Financements innovants et levées de fonds', 0, '2025-03-24 10:44:43', '2025-04-05 20:04:13'),
(9, 'Logistique et Commerce', 'Optimisation des chaînes d’approvisionnement', 1, '2025-03-24 10:44:43', '2025-03-24 10:44:43'),
(10, 'Tourisme et Culture', 'Valorisation du potentiel touristique', 1, '2025-03-24 10:44:43', '2025-03-24 10:44:43');

-- --------------------------------------------------------

--
-- Structure de la table `domain_experts`
--

CREATE TABLE `domain_experts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `domain_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `domain_experts`
--

INSERT INTO `domain_experts` (`id`, `domain_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 1, 'Ingénieurs', NULL, NULL),
(2, 1, 'Urbanistes', NULL, NULL),
(3, 1, 'Architectes', NULL, NULL),
(4, 1, 'Spécialistes en gestion de chantiers', NULL, NULL),
(5, 2, 'Ingénieurs en énergie', NULL, NULL),
(6, 2, 'Financiers spécialisés', NULL, NULL),
(7, 2, 'Experts en politiques énergétiques', NULL, NULL),
(8, 3, 'Agronomes', NULL, NULL),
(9, 3, 'Logisticiens', NULL, NULL),
(10, 3, 'Spécialistes en agro-industrie', NULL, NULL),
(11, 3, 'Experts en finance agricole', NULL, NULL),
(12, 4, 'Développeurs', NULL, NULL),
(13, 4, 'Consultants en digitalisation', NULL, NULL),
(14, 4, 'Spécialistes en cybersécurité', NULL, NULL),
(15, 5, 'Médecins spécialisés', NULL, NULL),
(16, 5, 'Biologistes', NULL, NULL),
(17, 5, 'Experts en santé publique', NULL, NULL),
(18, 5, 'Gestionnaires hospitaliers', NULL, NULL),
(19, 6, 'Pédagogues', NULL, NULL),
(20, 6, 'Experts en e-learning', NULL, NULL),
(21, 6, 'Concepteurs de programmes éducatifs', NULL, NULL),
(22, 7, 'Spécialistes en environnement', NULL, NULL),
(23, 7, 'Consultants en ESG', NULL, NULL),
(24, 7, 'Experts en biodiversité', NULL, NULL),
(25, 8, 'Consultants financiers', NULL, NULL),
(26, 8, 'Spécialistes en levée de fonds', NULL, NULL),
(27, 8, 'Experts en fintech', NULL, NULL),
(28, 9, 'Logisticiens', NULL, NULL),
(29, 9, 'Spécialistes en commerce international', NULL, NULL),
(30, 9, 'Analystes en supply chain', NULL, NULL),
(31, 10, 'Spécialistes en marketing touristique', NULL, NULL),
(32, 10, 'Gestionnaires de projets culturels', NULL, NULL),
(33, 10, 'Consultants en écotourisme', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `domain_opportunities`
--

CREATE TABLE `domain_opportunities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `domain_id` bigint(20) UNSIGNED DEFAULT NULL,
  `opportunity` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `domain_opportunities`
--

INSERT INTO `domain_opportunities` (`id`, `domain_id`, `opportunity`, `created_at`, `updated_at`) VALUES
(1, 1, 'Investissements massifs dans routes, ports, aéroports et bâtiments.', '2025-03-24 10:59:42', '2025-03-24 10:59:42'),
(2, 2, 'Projets solaires, éoliens, hydroélectriques, soutenus par des bailleurs.', '2025-03-24 10:59:42', '2025-03-24 10:59:42'),
(3, 3, 'Modernisation des chaînes de valeur, sécurité alimentaire, exportations.', '2025-03-24 10:59:42', '2025-03-24 10:59:42'),
(4, 4, 'Explosion des start-ups, e-gouvernance, fintech, cybersécurité.', '2025-03-24 10:59:42', '2025-03-24 10:59:42'),
(5, 5, 'Développement des infrastructures de santé, biotechnologies pour la recherche.', '2025-03-24 10:59:42', '2025-03-24 10:59:42'),
(6, 6, 'Besoin de programmes éducatifs et innovants adaptés aux réalités locales.', '2025-03-24 10:59:42', '2025-03-24 10:59:42'),
(7, 7, 'Projets liés au climat, recyclage, biodiversité, gestion des ressources.', '2025-03-24 10:59:42', '2025-03-24 10:59:42'),
(8, 8, 'Financements innovants, levées de fonds, croissance des fintechs.', '2025-03-24 10:59:42', '2025-03-24 10:59:42'),
(9, 9, 'Optimisation des chaînes d’approvisionnement, fluidification des échanges.', '2025-03-24 10:59:42', '2025-03-24 10:59:42'),
(10, 10, 'Valorisation du potentiel touristique et préservation du patrimoine.', '2025-03-24 10:59:42', '2025-03-24 10:59:42');

-- --------------------------------------------------------

--
-- Structure de la table `domain_services`
--

CREATE TABLE `domain_services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `domain_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `experts`
--

CREATE TABLE `experts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `identifier` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `bio` text DEFAULT NULL,
  `profession` varchar(255) DEFAULT NULL,
  `level` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `religion` varchar(255) DEFAULT NULL,
  `email_code` varchar(255) DEFAULT NULL,
  `resend_time` timestamp NULL DEFAULT NULL,
  `email_code_expires_at` timestamp NULL DEFAULT NULL,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `password_reset_expires_at` timestamp NULL DEFAULT NULL,
  `emergency_contact` varchar(255) DEFAULT NULL,
  `experience_years` int(11) NOT NULL DEFAULT 0,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `experts`
--

INSERT INTO `experts` (`id`, `lastname`, `firstname`, `username`, `email`, `identifier`, `password`, `phone`, `status`, `bio`, `profession`, `level`, `image`, `address`, `country`, `gender`, `religion`, `email_code`, `resend_time`, `email_code_expires_at`, `password_reset_token`, `password_reset_expires_at`, `emergency_contact`, `experience_years`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 'HORMISE', 'ALLAME', 'hormiseallame5@gmail.com', 'hormiseallame5@gmail.com', 'hormisea-2323', '$2y$12$XcdOzfZh8WlB9nRRBUWjbOq/Kk5/K1yW6QEXiSqtuvZXEg7UN8yCa', '+79776115901', 1, 'Pour moi, créer des applications web & mobiles performantes, sécurisées et évolutives n’est pas simplement un métier, c’est une obsession.....', 'Full Stack Dev', 'senior', 'profiles/experts/T1KMbckuPcwS6DVqbzE74YrglbFfopoFwndwP2Bg.jpg', NULL, 'Russie (+7)', 'male', NULL, NULL, '2025-03-13 15:28:09', NULL, NULL, NULL, NULL, 120, '2025-05-22 17:05:28', '2025-03-13 15:28:09', '2025-05-22 18:58:05'),
(2, 'KPENDE', 'Alain', NULL, 'kpendealain@yahoo.fr', 'alain-1234', '$2y$12$zZQ6Kdv8EVOvYh/HRuYfo.LGlmyp6GEl6M9FkW6X9j..xbNMg7YkK', '+22966507720', 1, NULL, 'Comptable', 'senior', NULL, NULL, 'Bénin (+229)', 'male', NULL, NULL, '2025-03-13 15:41:52', NULL, NULL, NULL, NULL, 0, '2025-03-13 15:44:08', '2025-03-13 15:41:52', '2025-03-13 15:44:08');

-- --------------------------------------------------------

--
-- Structure de la table `expert_interests`
--

CREATE TABLE `expert_interests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `expert_id` bigint(20) UNSIGNED NOT NULL,
  `interest_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `expert_interests`
--

INSERT INTO `expert_interests` (`id`, `expert_id`, `interest_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 1, 2, NULL, NULL),
(3, 1, 3, NULL, NULL),
(4, 1, 4, NULL, NULL),
(5, 1, 17, NULL, NULL),
(6, 1, 18, NULL, NULL),
(7, 1, 9, NULL, NULL),
(8, 1, 10, NULL, NULL),
(9, 1, 11, NULL, NULL),
(10, 1, 12, NULL, NULL),
(11, 1, 13, NULL, NULL),
(12, 1, 14, NULL, NULL),
(13, 1, 15, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `expert_skills`
--

CREATE TABLE `expert_skills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `expert_id` bigint(20) UNSIGNED NOT NULL,
  `skill_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `expert_skills`
--

INSERT INTO `expert_skills` (`id`, `expert_id`, `skill_id`, `created_at`, `updated_at`) VALUES
(1, 1, 23, NULL, NULL),
(2, 1, 24, NULL, NULL),
(3, 1, 25, NULL, NULL),
(4, 1, 18, NULL, NULL),
(5, 1, 19, NULL, NULL),
(6, 1, 20, NULL, NULL),
(7, 1, 21, NULL, NULL),
(8, 1, 22, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `feedback`
--

CREATE TABLE `feedback` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reviewer_type` varchar(255) DEFAULT NULL,
  `reviewer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `content` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'public',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `galleryable_type` varchar(255) NOT NULL,
  `galleryable_id` bigint(20) UNSIGNED NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `interests`
--

CREATE TABLE `interests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `interests`
--

INSERT INTO `interests` (`id`, `name`, `icon`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Musique', 'music', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(2, 'Lecture', 'book', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(3, 'Voyages', 'world', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(4, 'Photographie', 'camera', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(5, 'Peinture', 'brush', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(6, 'Technologie', 'cpu', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(7, 'Cinéma', 'movie', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(8, 'Cuisine', 'chef-hat', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(9, 'Sport', 'trophy', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(10, 'Nature', 'leaf', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(11, 'Écriture', 'pencil', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(12, 'Mode', 'shirt', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(13, 'Science', 'atom', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(14, 'Jeux vidéo', 'device-gamepad', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(15, 'Développement personnel', 'brain', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(16, 'Artisanat', 'scissors', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(17, 'Finance', 'currency-dollar', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(18, 'Danse', 'shoe', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(19, 'Politique', 'scale', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(20, 'Animaux', 'paw', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(21, 'Environnement', 'recycle', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(22, 'Astronomie', 'planet', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(24, 'Histoire', 'timeline', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09'),
(25, 'Langues étrangères', 'language', 1, '2025-05-22 19:45:09', '2025-05-22 19:45:09');

-- --------------------------------------------------------

--
-- Structure de la table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `likes`
--

CREATE TABLE `likes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `likeable_type` varchar(255) NOT NULL,
  `likeable_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `user_type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `locations`
--

CREATE TABLE `locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `map_link` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_02_05_171742_create_clients_table', 1),
(5, '2025_02_06_005413_create_categories_table', 1),
(6, '2025_02_09_123935_create_experts_table', 1),
(7, '2025_02_09_123948_create_admins_table', 1),
(8, '2025_02_09_123957_create_projects_table', 1),
(9, '2025_02_09_124427_create_transactions_table', 1),
(10, '2025_02_13_012228_create_settings_table', 1),
(11, '2025_02_15_142610_create_articles_table', 1),
(12, '2025_02_15_143007_create_teams_table', 1),
(13, '2025_02_15_143752_create_project_assignments_table', 1),
(14, '2025_02_15_144035_create_team_experts_table', 1),
(15, '2025_02_15_145009_create_project_statuses_table', 1),
(16, '2025_02_24_005321_create_documents_table', 1),
(17, '2025_02_25_092117_create_comments_table', 1),
(18, '2025_02_25_202612_create_likes_table', 1),
(19, '2025_02_25_222122_create_views_table', 1),
(20, '2025_02_26_005119_create_domains_table', 1),
(21, '2025_02_26_005120_create_services_table', 1),
(22, '2025_02_26_013150_create_feedback_table', 1),
(23, '2025_02_26_091643_create_locations_table', 1),
(24, '2025_03_22_161840_create_countries_table', 1),
(25, '2025_03_23_112435_create_domain_opportunities_table', 1),
(26, '2025_03_23_112506_create_domain_experts_table', 1),
(27, '2025_03_23_125750_create_domain_services_table', 1),
(28, '2025_03_24_111456_create_tags_table', 1),
(29, '2025_03_24_111653_create_article_tags_table', 1),
(30, '2025_03_24_111941_create_article_images_table', 1),
(31, '2025_05_20_153238_create_socials_table', 1),
(32, '2025_05_20_153247_create_contacts_table', 1),
(33, '2025_05_20_153354_create_galleries_table', 1),
(34, '2025_05_22_204105_create_skills_table', 1),
(35, '2025_05_22_204154_create_interests_table', 1),
(36, '2025_05_22_213826_create_expert_interests_table', 1),
(37, '2025_05_22_213910_create_expert_skills_table', 1),
(38, '2025_05_22_222555_create_reviews_table', 1),
(39, '2025_05_23_194706_create_contact_messages_table', 1);

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `priority` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `budget` decimal(8,2) DEFAULT NULL,
  `deadline` timestamp NULL DEFAULT NULL,
  `expert_id` bigint(20) UNSIGNED DEFAULT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `project_assignments`
--

CREATE TABLE `project_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `expert_id` bigint(20) UNSIGNED DEFAULT NULL,
  `team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `deadline` timestamp NULL DEFAULT NULL,
  `leader_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `project_statuses`
--

CREATE TABLE `project_statuses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=Pending, 1=In Progress, 2=Completed, 3=Rejected, 4=Overdue',
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reviewable_type` varchar(255) NOT NULL,
  `reviewable_id` bigint(20) UNSIGNED NOT NULL,
  `reviewer_type` varchar(255) NOT NULL,
  `reviewer_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `type`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Accès aux Opportunités', 'Identification et mise en relation avec des projets à forte valeur ajoutée.', 'Experts', 1, '2025-03-24 10:44:25', '2025-03-24 10:44:25'),
(2, 'Développement de Carrière', 'Formation continue et accès à des certifications reconnues pour rester compétitif.', 'Experts', 1, '2025-03-24 10:44:25', '2025-03-24 10:44:25'),
(3, 'Communauté Professionnelle', 'Réseautage avec d’autres experts et leaders d’opinion.', 'Experts', 1, '2025-03-24 10:44:25', '2025-03-24 10:44:25'),
(4, 'Services de Représentation', 'Gestion administrative des contrats et des paiements.', 'Experts', 1, '2025-03-24 10:44:25', '2025-03-24 10:44:25'),
(5, 'Sourcing d’Experts', 'Mise à disposition rapide d’experts spécialisés pour répondre à des besoins spécifiques.', 'Commanditaires de projet', 1, '2025-03-24 10:44:25', '2025-03-24 10:44:25'),
(6, 'Gestion de Projets', 'Assistance dans la planification, l’exécution et le suivi-évaluation.', 'Commanditaires de projet', 1, '2025-03-24 10:44:25', '2025-03-24 10:44:25'),
(7, 'Accompagnement Stratégique', 'Conseil en stratégie, montage financier et renforcement institutionnel.', 'Commanditaires de projet', 1, '2025-03-24 10:44:25', '2025-03-24 10:44:25'),
(8, 'Accès au Réseau', 'Connexion avec des partenaires financiers, institutionnels ou techniques.', 'Commanditaires de projet', 0, '2025-03-24 10:44:25', '2025-03-24 10:59:12');

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('OndfKI2a14xSp3dPjHAXVt0JnRi02j0D2cvUSP9O', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/133.0.0.0 Safari/537.36 OPR/118.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRlNLYndSYlhRb3RPZkhtYXVJcHo2STBPUjZUMk9jMVI1b054aW1oRSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9mcGFuZWwiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjU6ImFkbWluIjtPOjE2OiJBcHBcTW9kZWxzXEFkbWluIjozMDp7czoxMzoiACoAY29ubmVjdGlvbiI7czo1OiJteXNxbCI7czo4OiIAKgB0YWJsZSI7czo2OiJhZG1pbnMiO3M6MTM6IgAqAHByaW1hcnlLZXkiO3M6MjoiaWQiO3M6MTA6IgAqAGtleVR5cGUiO3M6MzoiaW50IjtzOjEyOiJpbmNyZW1lbnRpbmciO2I6MTtzOjc6IgAqAHdpdGgiO2E6MDp7fXM6MTI6IgAqAHdpdGhDb3VudCI7YTowOnt9czoxOToicHJldmVudHNMYXp5TG9hZGluZyI7YjowO3M6MTA6IgAqAHBlclBhZ2UiO2k6MTU7czo2OiJleGlzdHMiO2I6MTtzOjE4OiJ3YXNSZWNlbnRseUNyZWF0ZWQiO2I6MDtzOjI4OiIAKgBlc2NhcGVXaGVuQ2FzdGluZ1RvU3RyaW5nIjtiOjA7czoxMzoiACoAYXR0cmlidXRlcyI7YToyNTp7czoyOiJpZCI7aToyO3M6ODoibGFzdG5hbWUiO3M6NDoiTWFpbiI7czo5OiJmaXJzdG5hbWUiO3M6MzoiRGV2IjtzOjg6InVzZXJuYW1lIjtzOjc6Ik1yLiBEZXYiO3M6NToiZW1haWwiO3M6MTk6ImV2ZXIyMTMyMUBnbWFpbC5jb20iO3M6MTc6ImVtYWlsX3ZlcmlmaWVkX2F0IjtOO3M6ODoicGFzc3dvcmQiO3M6NjA6IiQyeSQxMiRwRmZMNWhJbi9LWjZVLnUvZHFTSTkub3M4QUhXblFDcXU5MDZyYjQyc1BYRXFvZ3M3TEFtQyI7czo2OiJzdGF0dXMiO2k6MTtzOjU6InBob25lIjtOO3M6NToiaW1hZ2UiO047czoxMzoibGFzdF9sb2dpbl9hdCI7TzoxMzoiQ2FyYm9uXENhcmJvbiI6Mzp7czo0OiJkYXRlIjtzOjI2OiIyMDI1LTA1LTIzIDIwOjUxOjM3Ljc2NzU0NSI7czoxMzoidGltZXpvbmVfdHlwZSI7aTozO3M6ODoidGltZXpvbmUiO3M6MzoiVVRDIjt9czoxNDoicmVtZW1iZXJfdG9rZW4iO047czo3OiJhZGRyZXNzIjtOO3M6NDoiY2l0eSI7TjtzOjU6InN0YXRlIjtOO3M6NzoiY291bnRyeSI7TjtzOjQ6ImxhbmciO047czoxMToicG9zdGFsX2NvZGUiO047czoxMDoiZW1haWxfY29kZSI7TjtzOjExOiJyZXNlbmRfdGltZSI7TjtzOjIxOiJlbWFpbF9jb2RlX2V4cGlyZXNfYXQiO047czoyMDoicGFzc3dvcmRfcmVzZXRfdG9rZW4iO047czoyNToicGFzc3dvcmRfcmVzZXRfZXhwaXJlc19hdCI7TjtzOjEwOiJjcmVhdGVkX2F0IjtzOjE5OiIyMDI1LTAzLTEzIDE0OjQ2OjQzIjtzOjEwOiJ1cGRhdGVkX2F0IjtzOjE5OiIyMDI1LTA1LTIzIDIwOjUxOjM3Ijt9czoxMToiACoAb3JpZ2luYWwiO2E6MjU6e3M6MjoiaWQiO2k6MjtzOjg6Imxhc3RuYW1lIjtzOjQ6Ik1haW4iO3M6OToiZmlyc3RuYW1lIjtzOjM6IkRldiI7czo4OiJ1c2VybmFtZSI7czo3OiJNci4gRGV2IjtzOjU6ImVtYWlsIjtzOjE5OiJldmVyMjEzMjFAZ21haWwuY29tIjtzOjE3OiJlbWFpbF92ZXJpZmllZF9hdCI7TjtzOjg6InBhc3N3b3JkIjtzOjYwOiIkMnkkMTIkcEZmTDVoSW4vS1o2VS51L2RxU0k5Lm9zOEFIV25RQ3F1OTA2cmI0MnNQWEVxb2dzN0xBbUMiO3M6Njoic3RhdHVzIjtpOjE7czo1OiJwaG9uZSI7TjtzOjU6ImltYWdlIjtOO3M6MTM6Imxhc3RfbG9naW5fYXQiO3I6MzI7czoxNDoicmVtZW1iZXJfdG9rZW4iO047czo3OiJhZGRyZXNzIjtOO3M6NDoiY2l0eSI7TjtzOjU6InN0YXRlIjtOO3M6NzoiY291bnRyeSI7TjtzOjQ6ImxhbmciO047czoxMToicG9zdGFsX2NvZGUiO047czoxMDoiZW1haWxfY29kZSI7TjtzOjExOiJyZXNlbmRfdGltZSI7TjtzOjIxOiJlbWFpbF9jb2RlX2V4cGlyZXNfYXQiO047czoyMDoicGFzc3dvcmRfcmVzZXRfdG9rZW4iO047czoyNToicGFzc3dvcmRfcmVzZXRfZXhwaXJlc19hdCI7TjtzOjEwOiJjcmVhdGVkX2F0IjtzOjE5OiIyMDI1LTAzLTEzIDE0OjQ2OjQzIjtzOjEwOiJ1cGRhdGVkX2F0IjtzOjE5OiIyMDI1LTA1LTIzIDIwOjUxOjM3Ijt9czoxMDoiACoAY2hhbmdlcyI7YToyOntzOjEzOiJsYXN0X2xvZ2luX2F0IjtyOjMyO3M6MTA6InVwZGF0ZWRfYXQiO3M6MTk6IjIwMjUtMDUtMjMgMjA6NTE6MzciO31zOjg6IgAqAGNhc3RzIjthOjA6e31zOjE3OiIAKgBjbGFzc0Nhc3RDYWNoZSI7YTowOnt9czoyMToiACoAYXR0cmlidXRlQ2FzdENhY2hlIjthOjA6e31zOjEzOiIAKgBkYXRlRm9ybWF0IjtOO3M6MTA6IgAqAGFwcGVuZHMiO2E6MDp7fXM6MTk6IgAqAGRpc3BhdGNoZXNFdmVudHMiO2E6MDp7fXM6MTQ6IgAqAG9ic2VydmFibGVzIjthOjA6e31zOjEyOiIAKgByZWxhdGlvbnMiO2E6MDp7fXM6MTA6IgAqAHRvdWNoZXMiO2E6MDp7fXM6MTA6InRpbWVzdGFtcHMiO2I6MTtzOjEzOiJ1c2VzVW5pcXVlSWRzIjtiOjA7czo5OiIAKgBoaWRkZW4iO2E6MDp7fXM6MTA6IgAqAHZpc2libGUiO2E6MDp7fXM6MTE6IgAqAGZpbGxhYmxlIjthOjE4OntpOjA7czo5OiJmaXJzdG5hbWUiO2k6MTtzOjg6Imxhc3RuYW1lIjtpOjI7czo4OiJ1c2VybmFtZSI7aTozO3M6NToiZW1haWwiO2k6NDtzOjU6InBob25lIjtpOjU7czo2OiJhdmF0YXIiO2k6NjtzOjc6ImFkZHJlc3MiO2k6NztzOjQ6ImNpdHkiO2k6ODtzOjU6InN0YXRlIjtpOjk7czo3OiJjb3VudHJ5IjtpOjEwO3M6MTE6InBvc3RhbF9jb2RlIjtpOjExO3M6NDoibGFuZyI7aToxMjtzOjE1OiJwcm9maWxlX3BpY3R1cmUiO2k6MTM7czoxMDoiZW1haWxfY29kZSI7aToxNDtzOjExOiJyZXNlbmRfdGltZSI7aToxNTtzOjIxOiJlbWFpbF9jb2RlX2V4cGlyZXNfYXQiO2k6MTY7czoyMDoicGFzc3dvcmRfcmVzZXRfdG9rZW4iO2k6MTc7czoyNToicGFzc3dvcmRfcmVzZXRfZXhwaXJlc19hdCI7fXM6MTA6IgAqAGd1YXJkZWQiO2E6MTp7aTowO3M6MToiKiI7fX19', 1748033498);

-- --------------------------------------------------------

--
-- Structure de la table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `skills`
--

CREATE TABLE `skills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `skills`
--

INSERT INTO `skills` (`id`, `name`, `icon`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Développement web', 'code', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(2, 'Design graphique', 'palette', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(3, 'Rédaction', 'file-text', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(4, 'Marketing digital', 'search', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(6, 'Gestion de projet', 'clipboard-check', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(9, 'UI/UX Design', 'layout', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(10, 'Réseaux sociaux', 'share', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(11, 'Programmation', 'terminal', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(12, 'Sécurité informatique', 'shield-lock', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(14, 'Photographie', 'camera', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(17, 'Illustration', 'brush', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(18, 'Traduction', 'globe', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(19, 'Réseaux informatiques', 'wifi', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(20, 'Finance', 'currency-dollar', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(21, 'Comptabilité', 'file-text', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(22, 'Consulting', 'briefcase', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(23, 'Service client', 'headset', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(24, 'Cloud computing', 'cloud', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49'),
(25, 'DevOps', 'server', 1, '2025-05-22 19:32:49', '2025-05-22 19:32:49');

-- --------------------------------------------------------

--
-- Structure de la table `socials`
--

CREATE TABLE `socials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `image` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `socials`
--

INSERT INTO `socials` (`id`, `name`, `url`, `status`, `image`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'text', 'Votre projet, notre expertise. Une plateforme sécurisée qui garantit des prestations d\'excellence, un suivi rigoureux et une livraison en toute sérénité.', 1, NULL, NULL, '2025-05-22 00:59:18', '2025-05-22 00:59:18');

-- --------------------------------------------------------

--
-- Structure de la table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `teams`
--

CREATE TABLE `teams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `leader_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `team_experts`
--

CREATE TABLE `team_experts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `team_id` bigint(20) UNSIGNED NOT NULL,
  `expert_id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'member',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `expert_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(8,2) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `views`
--

CREATE TABLE `views` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `viewable_type` varchar(255) NOT NULL,
  `viewable_id` bigint(20) UNSIGNED NOT NULL,
  `viewer_type` varchar(255) DEFAULT NULL,
  `viewer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Index pour la table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `articles_slug_unique` (`slug`),
  ADD KEY `articles_expert_id_foreign` (`expert_id`),
  ADD KEY `articles_category_id_foreign` (`category_id`);

--
-- Index pour la table `article_images`
--
ALTER TABLE `article_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_images_article_id_foreign` (`article_id`);

--
-- Index pour la table `article_tags`
--
ALTER TABLE `article_tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_tags_article_id_foreign` (`article_id`),
  ADD KEY `article_tags_tag_id_foreign` (`tag_id`);

--
-- Index pour la table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Index pour la table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`);

--
-- Index pour la table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clients_email_unique` (`email`);

--
-- Index pour la table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_article_id_foreign` (`article_id`),
  ADD KEY `comments_author_id_author_type_index` (`author_id`,`author_type`);

--
-- Index pour la table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `countries_name_unique` (`name`),
  ADD UNIQUE KEY `countries_iso_code_unique` (`iso_code`);

--
-- Index pour la table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `documents_user_id_user_type_index` (`user_id`,`user_type`);

--
-- Index pour la table `domains`
--
ALTER TABLE `domains`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `domains_name_unique` (`name`);

--
-- Index pour la table `domain_experts`
--
ALTER TABLE `domain_experts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `domain_experts_domain_id_foreign` (`domain_id`);

--
-- Index pour la table `domain_opportunities`
--
ALTER TABLE `domain_opportunities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `domain_opportunities_domain_id_foreign` (`domain_id`);

--
-- Index pour la table `domain_services`
--
ALTER TABLE `domain_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `domain_services_domain_id_foreign` (`domain_id`),
  ADD KEY `domain_services_service_id_foreign` (`service_id`);

--
-- Index pour la table `experts`
--
ALTER TABLE `experts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `experts_email_unique` (`email`),
  ADD UNIQUE KEY `experts_identifier_unique` (`identifier`),
  ADD UNIQUE KEY `experts_username_unique` (`username`);

--
-- Index pour la table `expert_interests`
--
ALTER TABLE `expert_interests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expert_interests_expert_id_foreign` (`expert_id`),
  ADD KEY `expert_interests_interest_id_foreign` (`interest_id`);

--
-- Index pour la table `expert_skills`
--
ALTER TABLE `expert_skills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expert_skills_expert_id_foreign` (`expert_id`),
  ADD KEY `expert_skills_skill_id_foreign` (`skill_id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `feedback_reviewer_type_reviewer_id_index` (`reviewer_type`,`reviewer_id`);

--
-- Index pour la table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `galleries_galleryable_type_galleryable_id_index` (`galleryable_type`,`galleryable_id`);

--
-- Index pour la table `interests`
--
ALTER TABLE `interests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `interests_name_unique` (`name`);

--
-- Index pour la table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Index pour la table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `likes_likeable_type_likeable_id_index` (`likeable_type`,`likeable_id`),
  ADD KEY `likes_user_id_user_type_index` (`user_id`,`user_type`);

--
-- Index pour la table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `projects_client_id_foreign` (`client_id`),
  ADD KEY `projects_category_id_foreign` (`category_id`),
  ADD KEY `projects_expert_id_foreign` (`expert_id`),
  ADD KEY `projects_admin_id_foreign` (`admin_id`);

--
-- Index pour la table `project_assignments`
--
ALTER TABLE `project_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_assignments_project_id_foreign` (`project_id`),
  ADD KEY `project_assignments_expert_id_foreign` (`expert_id`),
  ADD KEY `project_assignments_team_id_foreign` (`team_id`),
  ADD KEY `project_assignments_leader_id_foreign` (`leader_id`);

--
-- Index pour la table `project_statuses`
--
ALTER TABLE `project_statuses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_statuses_project_id_foreign` (`project_id`);

--
-- Index pour la table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_reviewable_type_reviewable_id_index` (`reviewable_type`,`reviewable_id`),
  ADD KEY `reviews_reviewer_type_reviewer_id_index` (`reviewer_type`,`reviewer_id`);

--
-- Index pour la table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Index pour la table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Index pour la table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `skills_name_unique` (`name`);

--
-- Index pour la table `socials`
--
ALTER TABLE `socials`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tags_name_unique` (`name`),
  ADD UNIQUE KEY `tags_slug_unique` (`slug`);

--
-- Index pour la table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teams_leader_id_foreign` (`leader_id`),
  ADD KEY `teams_category_id_foreign` (`category_id`);

--
-- Index pour la table `team_experts`
--
ALTER TABLE `team_experts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `team_experts_team_id_foreign` (`team_id`),
  ADD KEY `team_experts_expert_id_foreign` (`expert_id`);

--
-- Index pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transactions_client_id_foreign` (`client_id`),
  ADD KEY `transactions_expert_id_foreign` (`expert_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Index pour la table `views`
--
ALTER TABLE `views`
  ADD PRIMARY KEY (`id`),
  ADD KEY `views_viewable_type_viewable_id_index` (`viewable_type`,`viewable_id`),
  ADD KEY `views_viewer_type_viewer_id_index` (`viewer_type`,`viewer_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `article_images`
--
ALTER TABLE `article_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `article_tags`
--
ALTER TABLE `article_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT pour la table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `domains`
--
ALTER TABLE `domains`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `domain_experts`
--
ALTER TABLE `domain_experts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT pour la table `domain_opportunities`
--
ALTER TABLE `domain_opportunities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `domain_services`
--
ALTER TABLE `domain_services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `experts`
--
ALTER TABLE `experts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `expert_interests`
--
ALTER TABLE `expert_interests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `expert_skills`
--
ALTER TABLE `expert_skills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `interests`
--
ALTER TABLE `interests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT pour la table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT pour la table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `project_assignments`
--
ALTER TABLE `project_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `project_statuses`
--
ALTER TABLE `project_statuses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT pour la table `socials`
--
ALTER TABLE `socials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `team_experts`
--
ALTER TABLE `team_experts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `views`
--
ALTER TABLE `views`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `articles_expert_id_foreign` FOREIGN KEY (`expert_id`) REFERENCES `experts` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `article_images`
--
ALTER TABLE `article_images`
  ADD CONSTRAINT `article_images_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `article_tags`
--
ALTER TABLE `article_tags`
  ADD CONSTRAINT `article_tags_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `article_tags_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `domain_experts`
--
ALTER TABLE `domain_experts`
  ADD CONSTRAINT `domain_experts_domain_id_foreign` FOREIGN KEY (`domain_id`) REFERENCES `domains` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `domain_opportunities`
--
ALTER TABLE `domain_opportunities`
  ADD CONSTRAINT `domain_opportunities_domain_id_foreign` FOREIGN KEY (`domain_id`) REFERENCES `domains` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `domain_services`
--
ALTER TABLE `domain_services`
  ADD CONSTRAINT `domain_services_domain_id_foreign` FOREIGN KEY (`domain_id`) REFERENCES `domains` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `domain_services_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `expert_interests`
--
ALTER TABLE `expert_interests`
  ADD CONSTRAINT `expert_interests_expert_id_foreign` FOREIGN KEY (`expert_id`) REFERENCES `experts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `expert_interests_interest_id_foreign` FOREIGN KEY (`interest_id`) REFERENCES `interests` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `expert_skills`
--
ALTER TABLE `expert_skills`
  ADD CONSTRAINT `expert_skills_expert_id_foreign` FOREIGN KEY (`expert_id`) REFERENCES `experts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `expert_skills_skill_id_foreign` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `projects_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `projects_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `projects_expert_id_foreign` FOREIGN KEY (`expert_id`) REFERENCES `experts` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `project_assignments`
--
ALTER TABLE `project_assignments`
  ADD CONSTRAINT `project_assignments_expert_id_foreign` FOREIGN KEY (`expert_id`) REFERENCES `experts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_assignments_leader_id_foreign` FOREIGN KEY (`leader_id`) REFERENCES `experts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `project_assignments_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_assignments_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `project_statuses`
--
ALTER TABLE `project_statuses`
  ADD CONSTRAINT `project_statuses_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `teams`
--
ALTER TABLE `teams`
  ADD CONSTRAINT `teams_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `teams_leader_id_foreign` FOREIGN KEY (`leader_id`) REFERENCES `experts` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `team_experts`
--
ALTER TABLE `team_experts`
  ADD CONSTRAINT `team_experts_expert_id_foreign` FOREIGN KEY (`expert_id`) REFERENCES `experts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `team_experts_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_expert_id_foreign` FOREIGN KEY (`expert_id`) REFERENCES `experts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
