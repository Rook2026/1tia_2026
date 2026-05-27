INSERT INTO `admins` (`id`, `lastname`, `firstname`, `username`, `email`, `email_verified_at`, `password`, `status`, `phone`, `image`, `last_login_at`, `remember_token`, `address`, `city`, `state`, `country`, `lang`, `postal_code`, `email_code`, `resend_time`, `email_code_expires_at`, `password_reset_token`, `password_reset_expires_at`, `created_at`, `updated_at`) VALUES
(1, 'Main', 'Admin', 'Main Admin', 'admin@first-tia.com', NULL, '$2y$12$FwMo32CLGGX3eEUIGI6CHe3jzUsuaQ79KiZvoNIduIEE20.QrOMda', 1, NULL, NULL, '2025-03-22 02:53:40', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-13 14:46:43', '2025-03-22 02:53:40'),
(2, 'Main', 'Dev', 'Mr. Dev', 'ever21321@gmail.com', NULL, '$2y$12$pFfL5hIn/KZ6U.u/dqSI9.os8AHWnQCqu906rb42sPXEqogs7LAmC', 1, NULL, NULL, '2025-05-23 15:08:19', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-13 14:46:43', '2025-05-23 15:08:19');
INSERT INTO `contacts` (`id`, `name`, `value`, `url`, `status`, `image`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'phone', '+2290167617769', 'tel:+2290167617769', 1, NULL, NULL, '2025-05-23 15:57:26', '2025-05-23 15:57:26'),
(2, 'email', 'support@first-tia.com', 'mailto:support@first-tia.com', 1, NULL, NULL, '2025-05-23 15:57:35', '2025-05-23 15:57:35');
INSERT INTO `countries` (`id`, `name`, `iso_code`, `country_code`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Algérie', 'DZ', '+213', 1, NULL, '2025-03-24 13:58:47'),
(2, 'Bénin', 'BJ', '+229', 1, NULL, '2025-03-24 13:58:47'),
(3, 'Burkina Faso', 'BF', '+226', 1, NULL, '2025-03-24 13:58:47'),
(4, 'Burundi', 'BI', '+257', 1, NULL, '2025-03-24 13:58:47'),
(5, 'Cameroun', 'CM', '+237', 1, NULL, '2025-03-24 13:58:47'),
(6, 'République Centrafricaine', 'CF', '+236', 1, NULL, '2025-03-24 13:58:47'),
(7, 'Tchad', 'TD', '+235', 1, NULL, '2025-03-24 13:58:47'),
(8, 'Comores', 'KM', '+269', 1, NULL, '2025-03-24 13:58:47'),
(9, 'Congo-Brazzaville', 'CG', '+242', 1, NULL, '2025-03-24 13:58:47'),
(10, 'Congo-Kinshasa (RDC)', 'CD', '+243', 0, NULL, '2025-03-24 13:58:47'),
(11, 'Côte d\'Ivoire', 'CI', '+225', 1, NULL, '2025-03-24 13:58:47'),
(12, 'Djibouti', 'DJ', '+253', 1, NULL, '2025-03-24 13:58:47'),
(13, 'Égypte', 'EG', '+20', 1, NULL, '2025-03-24 13:58:47'),
(14, 'Guinée Équatoriale', 'GQ', '+240', 1, NULL, '2025-03-24 13:58:47'),
(15, 'Gabon', 'GA', '+241', 1, NULL, '2025-03-24 13:58:47'),
(16, 'Guinée', 'GN', '+224', 1, NULL, '2025-03-24 13:58:47'),
(17, 'Madagascar', 'MG', '+261', 1, NULL, '2025-03-24 13:58:47'),
(18, 'Mali', 'ML', '+223', 1, NULL, '2025-03-24 13:58:47'),
(19, 'Maroc', 'MA', '+212', 1, NULL, '2025-03-24 13:58:47'),
(20, 'Mauritanie', 'MR', '+222', 1, NULL, '2025-03-24 13:58:47'),
(21, 'Maurice', 'MU', '+230', 1, NULL, '2025-03-24 13:58:47'),
(22, 'Niger', 'NE', '+227', 1, NULL, '2025-03-24 13:58:47'),
(23, 'Rwanda', 'RW', '+250', 1, NULL, '2025-03-24 13:58:47'),
(24, 'Sénégal', 'SN', '+221', 1, NULL, '2025-03-24 13:58:47'),
(25, 'Seychelles', 'SC', '+248', 1, NULL, '2025-03-24 13:58:47'),
(26, 'Togo', 'TG', '+228', 1, NULL, '2025-03-24 13:58:47'),
(27, 'Tunisie', 'TN', '+216', 1, NULL, '2025-03-24 13:58:47');
INSERT INTO `domains` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Infrastructures et Construction', 'Secteur en pleine expansion', 1, '2025-03-24 13:44:43', '2025-03-24 13:44:43'),
(2, 'Énergies Renouvelables et Transition Énergétique', 'Projets soutenus par des bailleurs', 1, '2025-03-24 13:44:43', '2025-03-24 13:44:43'),
(3, 'Agriculture et Agro-industrie', 'Modernisation des chaînes de valeur', 0, '2025-03-24 13:44:43', '2025-04-05 23:04:20'),
(4, 'Digitalisation et IT', 'Explosion des start-ups et gouvernance digitale', 1, '2025-03-24 13:44:43', '2025-03-24 13:44:43'),
(5, 'Santé et Biotechnologies', 'Développement des infrastructures de santé', 1, '2025-03-24 13:44:43', '2025-03-24 13:44:43'),
(6, 'Éducation et Formation', 'Programmes éducatifs adaptés', 1, '2025-03-24 13:44:43', '2025-03-24 13:44:43'),
(7, 'Environnement et Développement Durable', 'Projets liés au climat et biodiversité', 1, '2025-03-24 13:44:43', '2025-03-24 13:44:43'),
(8, 'Finance et Investissements', 'Financements innovants et levées de fonds', 0, '2025-03-24 13:44:43', '2025-04-05 23:04:13'),
(9, 'Logistique et Commerce', 'Optimisation des chaînes d’approvisionnement', 1, '2025-03-24 13:44:43', '2025-03-24 13:44:43'),
(10, 'Tourisme et Culture', 'Valorisation du potentiel touristique', 1, '2025-03-24 13:44:43', '2025-03-24 13:44:43');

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

INSERT INTO `domain_opportunities` (`id`, `domain_id`, `opportunity`, `created_at`, `updated_at`) VALUES
(1, 1, 'Investissements massifs dans routes, ports, aéroports et bâtiments.', '2025-03-24 13:59:42', '2025-03-24 13:59:42'),
(2, 2, 'Projets solaires, éoliens, hydroélectriques, soutenus par des bailleurs.', '2025-03-24 13:59:42', '2025-03-24 13:59:42'),
(3, 3, 'Modernisation des chaînes de valeur, sécurité alimentaire, exportations.', '2025-03-24 13:59:42', '2025-03-24 13:59:42'),
(4, 4, 'Explosion des start-ups, e-gouvernance, fintech, cybersécurité.', '2025-03-24 13:59:42', '2025-03-24 13:59:42'),
(5, 5, 'Développement des infrastructures de santé, biotechnologies pour la recherche.', '2025-03-24 13:59:42', '2025-03-24 13:59:42'),
(6, 6, 'Besoin de programmes éducatifs et innovants adaptés aux réalités locales.', '2025-03-24 13:59:42', '2025-03-24 13:59:42'),
(7, 7, 'Projets liés au climat, recyclage, biodiversité, gestion des ressources.', '2025-03-24 13:59:42', '2025-03-24 13:59:42'),
(8, 8, 'Financements innovants, levées de fonds, croissance des fintechs.', '2025-03-24 13:59:42', '2025-03-24 13:59:42'),
(9, 9, 'Optimisation des chaînes d’approvisionnement, fluidification des échanges.', '2025-03-24 13:59:42', '2025-03-24 13:59:42'),
(10, 10, 'Valorisation du potentiel touristique et préservation du patrimoine.', '2025-03-24 13:59:42', '2025-03-24 13:59:42');

INSERT INTO `experts` (`id`, `lastname`, `firstname`, `username`, `email`, `password`, `phone`, `status`, `bio`, `profession`, `level`, `image`, `address`, `country`, `gender`, `religion`, `email_code`, `resend_time`, `email_code_expires_at`, `password_reset_token`, `password_reset_expires_at`, `emergency_contact`, `experience_years`, `last_login_at`, `created_at`, `updated_at`, `identifier`) VALUES
(1, 'HORMISE', 'ALLAME', 'hormiseallame5@gmail.com', 'hormiseallame5@gmail.com', '$2y$12$XcdOzfZh8WlB9nRRBUWjbOq/Kk5/K1yW6QEXiSqtuvZXEg7UN8yCa', '+79776115901', 1, 'Pour moi, créer des applications web & mobiles performantes, sécurisées et évolutives n’est pas simplement un métier, c’est une obsession.....', 'Full Stack Dev', 'senior', 'profiles/experts/T1KMbckuPcwS6DVqbzE74YrglbFfopoFwndwP2Bg.jpg', NULL, 'Russie (+7)', 'male', NULL, NULL, '2025-03-13 18:28:09', NULL, NULL, NULL, NULL, 120, '2025-05-22 20:05:28', '2025-03-13 18:28:09', '2025-05-22 21:58:05', 'hormisea-2323'),
(2, 'KPENDE', 'Alain', 'alain', 'kpendealain@yahoo.fr', '$2y$12$zZQ6Kdv8EVOvYh/HRuYfo.LGlmyp6GEl6M9FkW6X9j..xbNMg7YkK', '+22966507720', 1, NULL, 'Comptable', 'senior', NULL, NULL, 'Bénin (+229)', 'male', NULL, NULL, '2025-03-13 18:41:52', NULL, NULL, NULL, NULL, 0, '2025-03-13 18:44:08', '2025-03-13 18:41:52', '2025-03-13 18:44:08', 'alain-1234');



INSERT INTO `interests` (`id`, `name`, `icon`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Musique', 'music', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(2, 'Lecture', 'book', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(3, 'Voyages', 'world', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(4, 'Photographie', 'camera', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(5, 'Peinture', 'brush', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(6, 'Technologie', 'cpu', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(7, 'Cinéma', 'movie', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(8, 'Cuisine', 'chef-hat', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(9, 'Sport', 'trophy', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(10, 'Nature', 'leaf', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(11, 'Écriture', 'pencil', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(12, 'Mode', 'shirt', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(13, 'Science', 'atom', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(14, 'Jeux vidéo', 'device-gamepad', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(15, 'Développement personnel', 'brain', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(16, 'Artisanat', 'scissors', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(17, 'Finance', 'currency-dollar', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(18, 'Danse', 'shoe', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(19, 'Politique', 'scale', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(20, 'Animaux', 'paw', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(21, 'Environnement', 'recycle', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(22, 'Astronomie', 'planet', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(24, 'Histoire', 'timeline', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09'),
(25, 'Langues étrangères', 'language', 1, '2025-05-22 22:45:09', '2025-05-22 22:45:09');

INSERT INTO `skills` (`id`, `name`, `icon`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Développement web', 'code', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(2, 'Design graphique', 'palette', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(3, 'Rédaction', 'file-text', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(4, 'Marketing digital', 'search', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(6, 'Gestion de projet', 'clipboard-check', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(9, 'UI/UX Design', 'layout', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(10, 'Réseaux sociaux', 'share', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(11, 'Programmation', 'terminal', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(12, 'Sécurité informatique', 'shield-lock', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(14, 'Photographie', 'camera', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(17, 'Illustration', 'brush', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(18, 'Traduction', 'globe', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(19, 'Réseaux informatiques', 'wifi', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(20, 'Finance', 'currency-dollar', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(21, 'Comptabilité', 'file-text', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(22, 'Consulting', 'briefcase', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(23, 'Service client', 'headset', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(24, 'Cloud computing', 'cloud', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49'),
(25, 'DevOps', 'server', 1, '2025-05-22 22:32:49', '2025-05-22 22:32:49');

INSERT INTO `expert_interests` (`id`, `expert_id`, `interest_id`, `created_at`, `updated_at`) VALUES
(2, 1, 2, NULL, NULL),
(4, 1, 4, NULL, NULL),
(5, 1, 17, NULL, NULL),
(7, 1, 9, NULL, NULL),
(9, 1, 11, NULL, NULL);

INSERT INTO `expert_skills` (`id`, `expert_id`, `skill_id`, `created_at`, `updated_at`) VALUES
(2, 1, 24, NULL, NULL),
(3, 1, 25, NULL, NULL),
(5, 1, 19, NULL, NULL),
(9, 1, 1, NULL, NULL),
(10, 1, 11, NULL, NULL),
(11, 1, 12, NULL, NULL);


INSERT INTO `services` (`id`, `name`, `description`, `type`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Accès aux Opportunités', 'Identification et mise en relation avec des projets à forte valeur ajoutée.', 'Experts', 1, '2025-03-24 13:44:25', '2025-03-24 13:44:25'),
(2, 'Développement de Carrière', 'Formation continue et accès à des certifications reconnues pour rester compétitif.', 'Experts', 1, '2025-03-24 13:44:25', '2025-03-24 13:44:25'),
(3, 'Communauté Professionnelle', 'Réseautage avec d’autres experts et leaders d’opinion.', 'Experts', 1, '2025-03-24 13:44:25', '2025-03-24 13:44:25'),
(4, 'Services de Représentation', 'Gestion administrative des contrats et des paiements.', 'Experts', 1, '2025-03-24 13:44:25', '2025-03-24 13:44:25'),
(5, 'Sourcing d’Experts', 'Mise à disposition rapide d’experts spécialisés pour répondre à des besoins spécifiques.', 'Commanditaires de projet', 1, '2025-03-24 13:44:25', '2025-03-24 13:44:25'),
(6, 'Gestion de Projets', 'Assistance dans la planification, l’exécution et le suivi-évaluation.', 'Commanditaires de projet', 1, '2025-03-24 13:44:25', '2025-03-24 13:44:25'),
(7, 'Accompagnement Stratégique', 'Conseil en stratégie, montage financier et renforcement institutionnel.', 'Commanditaires de projet', 1, '2025-03-24 13:44:25', '2025-03-24 13:44:25'),
(8, 'Accès au Réseau', 'Connexion avec des partenaires financiers, institutionnels ou techniques.', 'Commanditaires de projet', 0, '2025-03-24 13:44:25', '2025-03-24 13:59:12');


INSERT INTO `socials` (`id`, `name`, `url`, `status`, `image`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'text', 'Votre projet, notre expertise. Une plateforme sécurisée qui garantit des prestations d\'excellence, un suivi rigoureux et une livraison en toute sérénité.', 1, NULL, NULL, '2025-05-22 03:59:18', '2025-05-22 03:59:18');
