CREATE DATABASE IF NOT EXISTS `news_portal` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `news_portal`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `comments`;
DROP TABLE IF EXISTS `posts`;
DROP TABLE IF EXISTS `ads`;
DROP TABLE IF EXISTS `media`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `bookmarks`;
DROP TABLE IF EXISTS `subscribers`;
DROP TABLE IF EXISTS `contact_messages`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','editor','author') NOT NULL DEFAULT 'author',
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_status_idx` (`role`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(160) NOT NULL,
  `parent_id` INT UNSIGNED NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_parent_idx` (`parent_id`),
  CONSTRAINT `categories_parent_fk` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `subtitle` VARCHAR(255) DEFAULT NULL,
  `excerpt` TEXT DEFAULT NULL,
  `content` MEDIUMTEXT NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `author_id` INT UNSIGNED NOT NULL,
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `status` ENUM('draft','published') NOT NULL DEFAULT 'draft',
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `published_at` DATETIME DEFAULT NULL,
  `meta_title` VARCHAR(255) DEFAULT NULL,
  `meta_description` TEXT DEFAULT NULL,
  `keywords` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_slug_unique` (`slug`),
  KEY `posts_status_published_idx` (`status`, `published_at`),
  KEY `posts_category_idx` (`category_id`),
  KEY `posts_author_idx` (`author_id`),
  CONSTRAINT `posts_category_fk` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `posts_author_fk` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `comments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `post_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `comment` TEXT NOT NULL,
  `status` ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `comments_post_status_idx` (`post_id`, `status`),
  KEY `comments_user_idx` (`user_id`),
  CONSTRAINT `comments_post_fk` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `comments_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `media` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `file_path` VARCHAR(255) NOT NULL,
  `type` VARCHAR(80) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `media_type_idx` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ads` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `position` VARCHAR(60) NOT NULL,
  `code` TEXT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ads_position_idx` (`position`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` VARCHAR(120) NOT NULL,
  `value` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `bookmarks` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `post_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookmarks_user_post_unique` (`user_id`, `post_id`),
  KEY `bookmarks_user_idx` (`user_id`),
  CONSTRAINT `bookmarks_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookmarks_post_fk` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `subscribers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(190) NOT NULL,
  `status` ENUM('active','unsubscribed') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subscribers_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `contact_messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('unread','read') NOT NULL DEFAULT 'unread',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `status`) VALUES
(1, 'Admin User', 'admin@example.com', '$2y$10$oa2PFJFQoTs.IRreRR0yb.3kNrQ3Tq83SkBzgJqe00T00b9skwVXW', 'admin', 'active'),
(2, 'Maya Thompson', 'maya@example.com', '$2y$10$xQqmqJBE50oR9jmkNxzFa.A0mvT8MpoEdUhU5RfkzlvXurxKI7gFS', 'editor', 'active'),
(3, 'Rafiq Hasan', 'rafiq@example.com', '$2y$10$xQqmqJBE50oR9jmkNxzFa.A0mvT8MpoEdUhU5RfkzlvXurxKI7gFS', 'author', 'active');

INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`) VALUES
(1, 'Politics', 'politics', NULL),
(2, 'Technology', 'technology', NULL),
(3, 'Sports', 'sports', NULL),
(4, 'Business', 'business', NULL);

INSERT INTO `posts` (`id`, `title`, `slug`, `subtitle`, `excerpt`, `content`, `image`, `category_id`, `author_id`, `views`, `status`, `is_featured`, `published_at`, `meta_title`, `meta_description`, `keywords`) VALUES
(1, 'National policy forum sets out five-year reform roadmap', 'national-policy-forum-reform-roadmap', 'Analysts say the package will reshape infrastructure, education, and digital governance.', 'The forum’s agenda puts institutional reform and public service digitization at the center of the next five years.', '<p>Policy leaders announced a five-year roadmap focused on transparent spending, digital identity modernization, and regional investment incentives. Officials said the measures are designed to improve delivery across healthcare, transport, and education.</p><p>Independent analysts welcomed the long-term framing but said implementation speed and local capacity will determine outcomes. The roadmap also introduces a quarterly public dashboard for tracking milestones.</p>', 'assets/images/feature-1.svg', 1, 2, 1240, 'published', 1, '2026-04-05 08:00:00', 'National policy forum reform roadmap', 'A closer look at the reform roadmap announced at the national policy forum.', 'policy, reform, governance'),
(2, 'AI chip startup wins funding to scale energy-efficient compute', 'ai-chip-startup-energy-efficient-compute', 'The funding round highlights investor appetite for hardware that lowers operating costs.', 'New capital will be used for fabrication partnerships and pilot deployments in enterprise workloads.', '<p>A fast-growing semiconductor startup has raised a new round to accelerate deployment of AI accelerators built for lower power consumption. The company says its architecture reduces inference costs for media, retail, and automation use cases.</p><p>Industry observers view efficient compute as a competitive differentiator as model usage expands and energy prices remain volatile.</p>', 'assets/images/feature-2.svg', 2, 3, 2145, 'published', 1, '2026-04-04 11:20:00', 'AI chip startup scales efficient compute', 'Funding round signals strong demand for efficient AI hardware.', 'ai, chips, startup, technology'),
(3, 'Championship contenders prepare for the season-defining weekend', 'championship-contenders-season-defining-weekend', 'Coaches emphasize discipline and recovery as competition tightens.', 'The title race heads into a decisive stretch with top teams separated by a narrow margin.', '<p>With only a few fixtures left, contenders are balancing tactical adjustments with squad rotation. Fans are expected to drive a surge in attendance and digital engagement.</p><p>League officials say new broadcast packages and venue upgrades have also improved the overall matchday experience.</p>', 'assets/images/feature-3.svg', 3, 2, 1875, 'published', 0, '2026-04-03 17:45:00', 'Championship contenders enter decisive weekend', 'A look at the teams entering a critical weekend in the title race.', 'sports, championship, fixtures'),
(4, 'Retail earnings reveal stronger online conversion and leaner logistics', 'retail-earnings-online-conversion-leaner-logistics', 'Executives cite pricing discipline and supply-chain planning as key margin drivers.', 'Quarterly results indicate retailers are protecting margins while expanding omnichannel services.', '<p>Major retail groups reported improved digital conversion, faster inventory turnover, and lower last-mile delivery costs. Analysts said performance was strongest among businesses that paired loyalty programs with same-day pickup.</p><p>Several companies signaled additional investments in warehouse automation and customer data platforms.</p>', 'assets/images/feature-4.svg', 4, 3, 980, 'published', 0, '2026-04-02 09:15:00', 'Retail earnings show stronger conversion', 'Retail earnings demonstrate better margins and logistics optimization.', 'business, retail, earnings'),
(5, 'City mobility project expands electric bus lanes and smart ticketing', 'city-mobility-project-electric-bus-lanes-smart-ticketing', 'The next phase combines commuter convenience with lower urban emissions.', 'Transit officials aim to cut congestion and improve rider experience with integrated fare systems.', '<p>Transport authorities have started the next phase of an urban mobility program with electric bus corridors, smart validators, and live route alerts. Commuters will receive more accurate arrival data through an upgraded app.</p><p>The project is being funded through a mix of municipal bonds and development finance support.</p>', 'assets/images/feature-5.svg', 1, 2, 760, 'published', 1, '2026-04-01 07:00:00', 'Electric bus lanes and smart ticketing rollout', 'City mobility program expands electric buses and integrated ticketing.', 'transport, city, mobility');

INSERT INTO `comments` (`id`, `post_id`, `user_id`, `comment`, `status`) VALUES
(1, 1, 1, 'A useful long-term vision, but delivery will matter most.', 'approved'),
(2, 2, 1, 'Energy-efficient compute is becoming a real market differentiator.', 'approved'),
(3, 3, 1, 'The title race has been unpredictable all season.', 'approved'),
(4, 5, 1, 'Looking forward to seeing how the smart ticketing rollout improves commute times.', 'pending');

INSERT INTO `ads` (`id`, `position`, `code`) VALUES
(1, 'header', 'Sponsored: Enterprise cloud solutions for digital publishers'),
(2, 'sidebar', 'Ad space: Reach engaged readers with premium placements'),
(3, 'inline', 'Advertorial slot ready for AdSense or direct campaigns');

INSERT INTO `settings` (`id`, `key`, `value`) VALUES
(1, 'site_name', 'DailyScope News'),
(2, 'tagline', 'Breaking stories, deep analysis, and fast updates.'),
(3, 'meta_description', 'A modern news portal starter built with PHP and MySQL-ready architecture.'),
(4, 'breaking_news', '["Election commission unveils a new nationwide ballot security initiative.","Tech firms accelerate green data-center investments across Asia and Europe.","Local sports league announces record attendance and streaming growth."]'),
(5, 'social_links', '{"facebook":"#","twitter":"#","instagram":"#"}');

INSERT INTO `media` (`id`, `file_path`, `type`) VALUES
(1, 'assets/images/feature-1.svg', 'image/svg+xml'),
(2, 'assets/images/feature-2.svg', 'image/svg+xml'),
(3, 'assets/images/feature-3.svg', 'image/svg+xml'),
(4, 'assets/images/feature-4.svg', 'image/svg+xml'),
(5, 'assets/images/feature-5.svg', 'image/svg+xml');
