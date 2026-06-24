-- =====================================================================
--  Bodhira.ai — CMS production update
--  Generated from the local `bodhira` database.
--  Import via phpMyAdmin or:  mysql -u USER -p DBNAME < prod-update.sql
--
--  • Tables: CREATE TABLE IF NOT EXISTS  (won't drop or touch existing tables)
--  • Rows:   REPLACE INTO                (idempotent — safe to re-run)
--  • Lead tables (contact_messages, newsletter_subscribers, demo_requests,
--    student_enquiries): structure only — prod submissions are preserved.
-- =====================================================================

SET FOREIGN_KEY_CHECKS = 0;
SET NAMES utf8mb4;

-- ---------- structure: site_settings ----------
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` json DEFAULT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `label` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_group_key_unique` (`group`,`key`),
  KEY `site_settings_group_index` (`group`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: pages ----------
CREATE TABLE IF NOT EXISTS `pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `template` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `is_system` tinyint(1) NOT NULL DEFAULT '0',
  `meta_title` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(320) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_keywords` varchar(320) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `schema` json DEFAULT NULL,
  `noindex` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: page_sections ----------
CREATE TABLE IF NOT EXISTS `page_sections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `page_id` bigint unsigned NOT NULL,
  `type` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `eyebrow` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subheading` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci,
  `media_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data` json DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `page_sections_page_id_sort_order_index` (`page_id`,`sort_order`),
  CONSTRAINT `page_sections_page_id_foreign` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: services ----------
CREATE TABLE IF NOT EXISTS `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `icon` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` varchar(400) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` longtext COLLATE utf8mb4_unicode_ci,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: features ----------
CREATE TABLE IF NOT EXISTS `features` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `icon` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: testimonials ----------
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quote` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint unsigned NOT NULL DEFAULT '5',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: faqs ----------
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `question` varchar(320) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: team_members ----------
CREATE TABLE IF NOT EXISTS `team_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `socials` json DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: social_links ----------
CREATE TABLE IF NOT EXISTS `social_links` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `platform` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: navigation_menus ----------
CREATE TABLE IF NOT EXISTS `navigation_menus` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `navigation_menus_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: menu_items ----------
CREATE TABLE IF NOT EXISTS `menu_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `navigation_menu_id` bigint unsigned NOT NULL,
  `parent_id` bigint unsigned DEFAULT NULL,
  `label` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '_self',
  `icon` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menu_items_parent_id_foreign` (`parent_id`),
  KEY `menu_items_navigation_menu_id_parent_id_sort_order_index` (`navigation_menu_id`,`parent_id`,`sort_order`),
  CONSTRAINT `menu_items_navigation_menu_id_foreign` FOREIGN KEY (`navigation_menu_id`) REFERENCES `navigation_menus` (`id`) ON DELETE CASCADE,
  CONSTRAINT `menu_items_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: blog_categories ----------
CREATE TABLE IF NOT EXISTS `blog_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(320) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: tags ----------
CREATE TABLE IF NOT EXISTS `tags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tags_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: blog_posts ----------
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `blog_category_id` bigint unsigned DEFAULT NULL,
  `author_id` bigint unsigned DEFAULT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(220) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` longtext COLLATE utf8mb4_unicode_ci,
  `cover_image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `views` int unsigned NOT NULL DEFAULT '0',
  `reading_minutes` smallint unsigned NOT NULL DEFAULT '0',
  `meta_title` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(320) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_posts_slug_unique` (`slug`),
  KEY `blog_posts_blog_category_id_foreign` (`blog_category_id`),
  KEY `blog_posts_author_id_foreign` (`author_id`),
  KEY `blog_posts_status_published_at_index` (`status`,`published_at`),
  CONSTRAINT `blog_posts_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `blog_posts_blog_category_id_foreign` FOREIGN KEY (`blog_category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: blog_post_tag ----------
CREATE TABLE IF NOT EXISTS `blog_post_tag` (
  `blog_post_id` bigint unsigned NOT NULL,
  `tag_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`blog_post_id`,`tag_id`),
  KEY `blog_post_tag_tag_id_foreign` (`tag_id`),
  CONSTRAINT `blog_post_tag_blog_post_id_foreign` FOREIGN KEY (`blog_post_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `blog_post_tag_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: media_folders ----------
CREATE TABLE IF NOT EXISTS `media_folders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint unsigned DEFAULT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `media_folders_parent_id_foreign` (`parent_id`),
  CONSTRAINT `media_folders_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `media_folders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: media ----------
CREATE TABLE IF NOT EXISTS `media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `media_folder_id` bigint unsigned DEFAULT NULL,
  `disk` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cloud',
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` bigint unsigned NOT NULL DEFAULT '0',
  `width` int unsigned DEFAULT NULL,
  `height` int unsigned DEFAULT NULL,
  `alt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `media_media_folder_id_index` (`media_folder_id`),
  CONSTRAINT `media_media_folder_id_foreign` FOREIGN KEY (`media_folder_id`) REFERENCES `media_folders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: contact_messages ----------
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `source` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(320) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_messages_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: newsletter_subscribers ----------
CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'subscribed',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `newsletter_subscribers_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: demo_requests ----------
CREATE TABLE IF NOT EXISTS `demo_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `board` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organization` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `designation` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `student_count` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grade` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `demo_requests_type_status_index` (`type`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- structure: student_enquiries ----------
CREATE TABLE IF NOT EXISTS `student_enquiries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `grade` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `board` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `school_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `student_enquiries_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- data: site_settings (27 rows) ----------
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('1','general','site_name','{\"_\": \"Bodhira.ai\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-17 16:04:37');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('2','general','tagline','{\"_\": \"Modern Digital Learning for Schools\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('3','general','logo_light','{\"_\": \"/assets/img/logo.png\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('4','general','logo_dark','{\"_\": \"/assets/img/logo-white.png\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('5','general','favicon','{\"_\": \"/assets/img/favicon.png\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('6','general','default_og','{\"_\": \"/assets/img/og-default.png\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('7','brand','primary_color','{\"_\": \"#C49560\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('8','brand','secondary_color','{\"_\": \"#2A0E13\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('9','brand','accent_color','{\"_\": \"#EF4444\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('10','brand','font_display','{\"_\": \"Poppins\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('11','brand','font_body','{\"_\": \"Inter\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('12','contact','email','{\"_\": \"hello@bodhira.com\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('13','contact','phone','{\"_\": \"+91 90000 00000\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('14','contact','whatsapp','{\"_\": \"+91 90000 00000\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('15','contact','address','{\"_\": \"Hyderabad, Telangana, India\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('16','contact','map_embed','{\"_\": \"\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('17','seo','title_suffix','{\"_\": \" — Bodhira.ai\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-17 16:04:37');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('18','seo','meta_description','{\"_\": \"One smart platform for every subject, every class, every student.\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('19','seo','robots','{\"_\": \"index, follow\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('20','seo','ga_id','{\"_\": \"\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('21','seo','gtm_id','{\"_\": \"\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('22','seo','fb_pixel','{\"_\": \"\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('23','seo','sitemap_enabled','{\"_\": true}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('24','footer','about','{\"_\": \"Bodhira.ai is a modern learning platform built around the way your school already teaches.\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-17 16:04:37');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('25','footer','copyright','{\"_\": \"© 2026 Bodhira.ai. All rights reserved.\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-17 16:04:37');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('26','theme','mode','{\"_\": \"light\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `site_settings` (`id`,`group`,`key`,`value`,`type`,`label`,`sort_order`,`created_at`,`updated_at`) VALUES ('27','theme','radius','{\"_\": \"16\"}','text',NULL,'0','2026-06-14 06:10:36','2026-06-14 06:10:36');

-- ---------- data: pages (9 rows) ----------
REPLACE INTO `pages` (`id`,`slug`,`name`,`template`,`status`,`is_system`,`meta_title`,`meta_description`,`meta_keywords`,`og_image`,`schema`,`noindex`,`sort_order`,`created_at`,`updated_at`,`deleted_at`) VALUES ('1','home','Home','home','published','1','Bodhira.ai — Visual Learning & AI-Powered Education Platform for Schools','Bodhira.ai is a complete digital learning ecosystem with visual lessons, an AI learning assistant, smart assessments, attendance and parent engagement — helping every child Learn, Visualize, Understand and Excel.','Bodhira.ai, visual learning platform, AI learning assistant, school LMS, CBSE learning app, online education India, smart assessments, student performance analytics, school management software',NULL,NULL,'0','0','2026-06-14 06:10:36','2026-06-17 15:56:20',NULL);
REPLACE INTO `pages` (`id`,`slug`,`name`,`template`,`status`,`is_system`,`meta_title`,`meta_description`,`meta_keywords`,`og_image`,`schema`,`noindex`,`sort_order`,`created_at`,`updated_at`,`deleted_at`) VALUES ('2','about','About','default','published','1','About Bodhira.ai — Our Vision & Mission for Modern Education','Discover how Bodhira.ai empowers schools, teachers, students and parents with a unified platform built for understanding, not memorisation. Every child can see, experience and excel.','about Bodhira.ai, education vision, edtech mission, visual learning, unified school platform, modern education India',NULL,NULL,'0','0','2026-06-14 06:10:36','2026-06-17 15:56:20',NULL);
REPLACE INTO `pages` (`id`,`slug`,`name`,`template`,`status`,`is_system`,`meta_title`,`meta_description`,`meta_keywords`,`og_image`,`schema`,`noindex`,`sort_order`,`created_at`,`updated_at`,`deleted_at`) VALUES ('3','features','Features','default','published','1','Features — Visual Learning, AI Assistant & School Management | Bodhira.ai','Explore Bodhira.ai features: visual learning experiences, AI learning assistant, smart assessments, attendance management, assignments, parent engagement portal, teacher tools, analytics and mobile learning.','Bodhira.ai features, AI learning assistant, visual learning, smart assessments, attendance management, school management software, student performance analytics, parent portal',NULL,NULL,'0','0','2026-06-14 06:10:36','2026-06-17 15:56:20',NULL);
REPLACE INTO `pages` (`id`,`slug`,`name`,`template`,`status`,`is_system`,`meta_title`,`meta_description`,`meta_keywords`,`og_image`,`schema`,`noindex`,`sort_order`,`created_at`,`updated_at`,`deleted_at`) VALUES ('4','contact','Contact','default','published','1','Contact Bodhira.ai — Book a Free Demo for Your School','Get in touch with the Bodhira.ai team. Book a free demo and see how our visual, AI-powered learning platform transforms teaching and learning in your school.','contact Bodhira.ai, book a demo, school demo, edtech contact, Bodhira.ai support, learning platform demo',NULL,NULL,'0','0','2026-06-14 06:10:36','2026-06-17 15:56:20',NULL);
REPLACE INTO `pages` (`id`,`slug`,`name`,`template`,`status`,`is_system`,`meta_title`,`meta_description`,`meta_keywords`,`og_image`,`schema`,`noindex`,`sort_order`,`created_at`,`updated_at`,`deleted_at`) VALUES ('5','blog','Blog','default','published','1','Blog — Insights on Visual Learning, AI & EdTech | Bodhira.ai','Ideas, tips and insights on teaching, visual learning, AI in education and modern classroom technology from the Bodhira.ai team.','Bodhira.ai blog, edtech blog, visual learning, AI in education, teaching tips, classroom technology',NULL,NULL,'0','0','2026-06-14 06:10:36','2026-06-17 15:56:20',NULL);
REPLACE INTO `pages` (`id`,`slug`,`name`,`template`,`status`,`is_system`,`meta_title`,`meta_description`,`meta_keywords`,`og_image`,`schema`,`noindex`,`sort_order`,`created_at`,`updated_at`,`deleted_at`) VALUES ('6','pricing','Pricing','default','published','1','Pricing & Plans — Bodhira.ai Learning Platform for Schools','Flexible plans for schools of every size. Bring visual learning, an AI learning assistant and complete school management to your classrooms with Bodhira.ai.','Bodhira.ai pricing, school LMS pricing, edtech plans, learning platform cost, school software pricing India',NULL,NULL,'0','0','2026-06-17 15:56:20','2026-06-17 15:56:20',NULL);
REPLACE INTO `pages` (`id`,`slug`,`name`,`template`,`status`,`is_system`,`meta_title`,`meta_description`,`meta_keywords`,`og_image`,`schema`,`noindex`,`sort_order`,`created_at`,`updated_at`,`deleted_at`) VALUES ('7','courses','Courses','default','published','1','Courses — Every Subject, Every Class | Bodhira.ai','Explore Bodhira.ai courses: visual video lessons, notes, quizzes and an AI assistant across Maths, Science, English, Social Studies and more — Class 1 to 12.','Bodhira.ai courses, online courses for schools, CBSE video lessons, class 10 courses, visual learning subjects',NULL,NULL,'0','0','2026-06-18 16:05:36','2026-06-18 16:05:36',NULL);
REPLACE INTO `pages` (`id`,`slug`,`name`,`template`,`status`,`is_system`,`meta_title`,`meta_description`,`meta_keywords`,`og_image`,`schema`,`noindex`,`sort_order`,`created_at`,`updated_at`,`deleted_at`) VALUES ('8','faq','FAQ','default','published','1','FAQ — Frequently Asked Questions | Bodhira.ai','Answers to common questions about Bodhira.ai — features, AI learning assistant, parent access, school onboarding, pricing and data security.','Bodhira.ai FAQ, frequently asked questions, school LMS questions, AI learning assistant FAQ',NULL,NULL,'0','0','2026-06-18 16:05:36','2026-06-18 16:05:36',NULL);
REPLACE INTO `pages` (`id`,`slug`,`name`,`template`,`status`,`is_system`,`meta_title`,`meta_description`,`meta_keywords`,`og_image`,`schema`,`noindex`,`sort_order`,`created_at`,`updated_at`,`deleted_at`) VALUES ('9','success-stories','Success Stories','default','published','1','Success Stories — Schools Growing with Bodhira.ai','Real stories from schools, teachers and parents who transformed learning with Bodhira.ai — visual lessons, AI support and measurable results.','Bodhira.ai success stories, school case studies, edtech results, visual learning outcomes',NULL,NULL,'0','0','2026-06-18 16:05:36','2026-06-18 16:05:36',NULL);

-- ---------- data: page_sections (13 rows) ----------
REPLACE INTO `page_sections` (`id`,`page_id`,`type`,`key`,`eyebrow`,`heading`,`subheading`,`body`,`media_url`,`data`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('14','1','hero',NULL,'BODHIRA LMS','One Smart Platform for Every Subject, Every Class, Every Student','Live classes, full syllabus, AI doubt-solving and progress tracking — built around the way your school already teaches.',NULL,NULL,'{\"primary_cta\": {\"url\": \"/register/student\", \"label\": \"Get Started\"}, \"secondary_cta\": {\"url\": \"#demo\", \"label\": \"Watch demo\"}}','0','1','2026-06-16 19:27:58','2026-06-16 19:27:58');
REPLACE INTO `page_sections` (`id`,`page_id`,`type`,`key`,`eyebrow`,`heading`,`subheading`,`body`,`media_url`,`data`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('15','1','stats',NULL,NULL,'Trusted by schools',NULL,NULL,NULL,'{\"items\": [{\"label\": \"Schools\", \"value\": \"7+\"}, {\"label\": \"Lessons delivered\", \"value\": \"50k+\"}, {\"label\": \"Modules\", \"value\": \"12\"}, {\"label\": \"Uptime\", \"value\": \"99.9%\"}]}','1','1','2026-06-16 19:27:58','2026-06-16 19:27:58');
REPLACE INTO `page_sections` (`id`,`page_id`,`type`,`key`,`eyebrow`,`heading`,`subheading`,`body`,`media_url`,`data`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('16','1','about',NULL,'How it works','How BODHIRA Works for Your School, Students & Parents',NULL,'A single connected workspace where teachers teach, students learn, and parents stay informed.',NULL,NULL,'2','1','2026-06-16 19:27:58','2026-06-16 19:27:58');
REPLACE INTO `page_sections` (`id`,`page_id`,`type`,`key`,`eyebrow`,`heading`,`subheading`,`body`,`media_url`,`data`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('17','1','services',NULL,'What you get','Every Major Subject. Every Class. One Platform.',NULL,NULL,NULL,NULL,'3','1','2026-06-16 19:27:58','2026-06-16 19:27:58');
REPLACE INTO `page_sections` (`id`,`page_id`,`type`,`key`,`eyebrow`,`heading`,`subheading`,`body`,`media_url`,`data`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('18','1','features',NULL,'Why Bodhira.ai','Built Around the Way Your School Already Teaches',NULL,NULL,NULL,NULL,'4','1','2026-06-16 19:27:58','2026-06-16 19:27:58');
REPLACE INTO `page_sections` (`id`,`page_id`,`type`,`key`,`eyebrow`,`heading`,`subheading`,`body`,`media_url`,`data`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('19','1','testimonials',NULL,'Loved by educators','See Every Student. Help Every Student.',NULL,NULL,NULL,NULL,'5','1','2026-06-16 19:27:58','2026-06-16 19:27:58');
REPLACE INTO `page_sections` (`id`,`page_id`,`type`,`key`,`eyebrow`,`heading`,`subheading`,`body`,`media_url`,`data`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('20','1','faq',NULL,'Questions','Frequently Asked Questions',NULL,NULL,NULL,NULL,'6','1','2026-06-16 19:27:58','2026-06-16 19:27:58');
REPLACE INTO `page_sections` (`id`,`page_id`,`type`,`key`,`eyebrow`,`heading`,`subheading`,`body`,`media_url`,`data`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('21','1','cta',NULL,NULL,'Ready to bring your school online?','Start in minutes — no credit card required.',NULL,NULL,'{\"primary_cta\": {\"url\": \"/register/student\", \"label\": \"Get Started\"}}','7','1','2026-06-16 19:27:58','2026-06-16 19:27:58');
REPLACE INTO `page_sections` (`id`,`page_id`,`type`,`key`,`eyebrow`,`heading`,`subheading`,`body`,`media_url`,`data`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('22','2','hero',NULL,NULL,'About Bodhira.ai','Modern learning, built for Indian classrooms.',NULL,NULL,NULL,'0','1','2026-06-16 19:27:58','2026-06-16 19:27:58');
REPLACE INTO `page_sections` (`id`,`page_id`,`type`,`key`,`eyebrow`,`heading`,`subheading`,`body`,`media_url`,`data`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('23','3','hero',NULL,NULL,'Everything your school needs','A complete toolkit for teaching, learning and reporting.',NULL,NULL,NULL,'0','1','2026-06-16 19:27:58','2026-06-16 19:27:58');
REPLACE INTO `page_sections` (`id`,`page_id`,`type`,`key`,`eyebrow`,`heading`,`subheading`,`body`,`media_url`,`data`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('24','4','hero',NULL,NULL,'Talk to us','We usually reply within one business day.',NULL,NULL,NULL,'0','1','2026-06-16 19:27:58','2026-06-16 19:27:58');
REPLACE INTO `page_sections` (`id`,`page_id`,`type`,`key`,`eyebrow`,`heading`,`subheading`,`body`,`media_url`,`data`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('25','4','contact_form',NULL,NULL,'Send us a message',NULL,NULL,NULL,NULL,'1','1','2026-06-16 19:27:58','2026-06-16 19:27:58');
REPLACE INTO `page_sections` (`id`,`page_id`,`type`,`key`,`eyebrow`,`heading`,`subheading`,`body`,`media_url`,`data`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('26','5','hero',NULL,NULL,'Bodhira.ai Blog','Ideas on teaching, learning and EdTech.',NULL,NULL,NULL,'0','1','2026-06-16 19:27:58','2026-06-16 19:27:58');

-- ---------- data: services (4 rows) ----------
REPLACE INTO `services` (`id`,`icon`,`title`,`slug`,`excerpt`,`body`,`image_url`,`sort_order`,`is_featured`,`is_active`,`created_at`,`updated_at`,`deleted_at`) VALUES ('1','fa-book-open','Full Syllabus Library','full-syllabus-library','CBSE, ICSE & State boards — chapters, lessons and notes for every class.',NULL,NULL,'0','1','1','2026-06-14 06:10:36','2026-06-14 06:10:36',NULL);
REPLACE INTO `services` (`id`,`icon`,`title`,`slug`,`excerpt`,`body`,`image_url`,`sort_order`,`is_featured`,`is_active`,`created_at`,`updated_at`,`deleted_at`) VALUES ('2','fa-video','Live & Recorded Classes','live-recorded-classes','Teachers run live sessions; students rewatch anytime.',NULL,NULL,'1','1','1','2026-06-14 06:10:36','2026-06-14 06:10:36',NULL);
REPLACE INTO `services` (`id`,`icon`,`title`,`slug`,`excerpt`,`body`,`image_url`,`sort_order`,`is_featured`,`is_active`,`created_at`,`updated_at`,`deleted_at`) VALUES ('3','fa-robot','AI Doubt Solver','ai-doubt-solver','Instant, syllabus-aware answers to student questions, 24/7.',NULL,NULL,'2','1','1','2026-06-14 06:10:36','2026-06-14 06:10:36',NULL);
REPLACE INTO `services` (`id`,`icon`,`title`,`slug`,`excerpt`,`body`,`image_url`,`sort_order`,`is_featured`,`is_active`,`created_at`,`updated_at`,`deleted_at`) VALUES ('4','fa-chart-line','Progress Analytics','progress-analytics','See every student. Help every student. Real-time insight for teachers & parents.',NULL,NULL,'3','0','1','2026-06-14 06:10:36','2026-06-14 06:10:36',NULL);

-- ---------- data: features (4 rows) ----------
REPLACE INTO `features` (`id`,`icon`,`title`,`description`,`color`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('1','fa-layer-group','Built around your syllabus','Everything maps to the board and grade you already teach.',NULL,'0','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `features` (`id`,`icon`,`title`,`description`,`color`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('2','fa-users','One platform for everyone','Students, teachers and parents in a single connected workspace.',NULL,'1','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `features` (`id`,`icon`,`title`,`description`,`color`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('3','fa-shield-halved','Safe & private','DPDP-compliant, role-based access and audited admin actions.',NULL,'2','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `features` (`id`,`icon`,`title`,`description`,`color`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('4','fa-mobile-screen','Works on any device','Mobile-first web plus native apps — learning anywhere.',NULL,'3','1','2026-06-14 06:10:36','2026-06-14 06:10:36');

-- ---------- data: testimonials (3 rows) ----------
REPLACE INTO `testimonials` (`id`,`name`,`role`,`company`,`avatar_url`,`quote`,`rating`,`sort_order`,`is_featured`,`is_active`,`created_at`,`updated_at`,`deleted_at`) VALUES ('1','Anjali Rao','Principal','Sunrise Public School',NULL,'Bodhira.ai fit into how we already teach — adoption was effortless and parents love the visibility.','5','0','1','1','2026-06-14 06:10:36','2026-06-16 17:10:50',NULL);
REPLACE INTO `testimonials` (`id`,`name`,`role`,`company`,`avatar_url`,`quote`,`rating`,`sort_order`,`is_featured`,`is_active`,`created_at`,`updated_at`,`deleted_at`) VALUES ('2','Vikram Mehta','Parent','',NULL,'I finally see how my daughter is doing every week, not just at exam time.','5','1','1','1','2026-06-14 06:10:36','2026-06-14 06:10:36',NULL);
REPLACE INTO `testimonials` (`id`,`name`,`role`,`company`,`avatar_url`,`quote`,`rating`,`sort_order`,`is_featured`,`is_active`,`created_at`,`updated_at`,`deleted_at`) VALUES ('3','Sara Iqbal','Teacher','Greenwood High',NULL,'Live classes, quizzes and the AI doubt-solver in one place saves me hours every week.','5','2','1','1','2026-06-14 06:10:36','2026-06-14 06:10:36',NULL);

-- ---------- data: faqs (12 rows) ----------
REPLACE INTO `faqs` (`id`,`category`,`question`,`answer`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('1','General','Which boards do you support?','CBSE, ICSE and major State boards, with more added regularly.','0','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `faqs` (`id`,`category`,`question`,`answer`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('2','General','Can parents track progress?','Yes — parents get a dedicated dashboard with attendance, marks and activity.','1','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `faqs` (`id`,`category`,`question`,`answer`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('3','General','Is there a free trial?','Most plans include a trial. See the Pricing page for current offers.','2','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `faqs` (`id`,`category`,`question`,`answer`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('4','General','Do teachers need training?','No — the platform mirrors how schools already teach, so onboarding is quick.','3','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `faqs` (`id`,`category`,`question`,`answer`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('5','General','What is Bodhira.ai?','Bodhira.ai is a complete digital learning platform for schools — combining visual video lessons, an AI learning assistant, smart assessments, attendance, assignments and parent engagement in one place.','0','1','2026-06-18 16:05:36','2026-06-18 16:05:36');
REPLACE INTO `faqs` (`id`,`category`,`question`,`answer`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('6','General','Which classes and boards do you support?','Bodhira.ai covers Class 1 to Class 12 across major subjects, aligned to CBSE and state curricula.','1','1','2026-06-18 16:05:36','2026-06-18 16:05:36');
REPLACE INTO `faqs` (`id`,`category`,`question`,`answer`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('7','General','Does Bodhira.ai work on a mobile phone?','Yes. Bodhira.ai is mobile-first. Students can watch lessons, take quizzes and ask the AI on a phone, tablet or laptop — videos resume where they paused, even on another device.','2','1','2026-06-18 16:05:36','2026-06-18 16:05:36');
REPLACE INTO `faqs` (`id`,`category`,`question`,`answer`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('8','For Students','How does the “Ask AI” feature work?','While watching a lesson, a student can click “Ask AI”, type a question and get a clear explanation in simple words. The AI uses that lesson\'s content, so the answer always matches what the student is studying.','3','1','2026-06-18 16:05:36','2026-06-18 16:05:36');
REPLACE INTO `faqs` (`id`,`category`,`question`,`answer`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('9','For Students','What happens after each lesson?','Each topic ends with an auto-graded quiz. Scores appear instantly and weak areas are flagged so students know exactly what to revise.','4','1','2026-06-18 16:05:36','2026-06-18 16:05:36');
REPLACE INTO `faqs` (`id`,`category`,`question`,`answer`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('10','For Parents','Do parents get their own login?','Yes. Each parent gets a separate login linked to their child and can see lessons watched, quiz scores, weak subjects, attendance and teacher notes in real time.','5','1','2026-06-18 16:05:36','2026-06-18 16:05:36');
REPLACE INTO `faqs` (`id`,`category`,`question`,`answer`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('11','For Schools','How do schools get started?','Book a demo and our team sets up your classes, sections and a school-admin login, then helps you add students and map teachers to subjects — usually within a week.','6','1','2026-06-18 16:05:36','2026-06-18 16:05:36');
REPLACE INTO `faqs` (`id`,`category`,`question`,`answer`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('12','For Schools','Is our data secure?','Yes. Data is encrypted in transit and at rest, access is role-based, and we comply with India\'s Digital Personal Data Protection Act, 2023.','7','1','2026-06-18 16:05:36','2026-06-18 16:05:36');

-- ---------- data: team_members (3 rows) ----------
REPLACE INTO `team_members` (`id`,`name`,`role`,`photo_url`,`bio`,`socials`,`sort_order`,`is_active`,`created_at`,`updated_at`,`deleted_at`) VALUES ('1','Founder Name','Founder & CEO',NULL,NULL,NULL,'0','1','2026-06-14 06:10:36','2026-06-21 13:56:12',NULL);
REPLACE INTO `team_members` (`id`,`name`,`role`,`photo_url`,`bio`,`socials`,`sort_order`,`is_active`,`created_at`,`updated_at`,`deleted_at`) VALUES ('2','CTO Name','Chief Technology Officer',NULL,NULL,NULL,'1','1','2026-06-14 06:10:36','2026-06-14 06:10:36',NULL);
REPLACE INTO `team_members` (`id`,`name`,`role`,`photo_url`,`bio`,`socials`,`sort_order`,`is_active`,`created_at`,`updated_at`,`deleted_at`) VALUES ('3','Head of Curriculum','Academics',NULL,NULL,NULL,'2','1','2026-06-14 06:10:36','2026-06-14 06:10:36',NULL);

-- ---------- data: social_links (5 rows) ----------
REPLACE INTO `social_links` (`id`,`platform`,`label`,`url`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('1','facebook',NULL,'https://facebook.com/bodhira','fab fa-facebook-f','0','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `social_links` (`id`,`platform`,`label`,`url`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('2','x',NULL,'https://x.com/bodhira','fab fa-x-twitter','1','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `social_links` (`id`,`platform`,`label`,`url`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('3','instagram',NULL,'https://instagram.com/bodhira','fab fa-instagram','2','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `social_links` (`id`,`platform`,`label`,`url`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('4','linkedin',NULL,'https://linkedin.com/company/bodhira','fab fa-linkedin-in','3','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `social_links` (`id`,`platform`,`label`,`url`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('5','youtube',NULL,'https://youtube.com/@bodhira','fab fa-youtube','4','1','2026-06-14 06:10:36','2026-06-14 06:10:36');

-- ---------- data: navigation_menus (2 rows) ----------
REPLACE INTO `navigation_menus` (`id`,`key`,`name`,`created_at`,`updated_at`) VALUES ('1','header','Header Menu','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `navigation_menus` (`id`,`key`,`name`,`created_at`,`updated_at`) VALUES ('2','footer_primary','Footer — Company','2026-06-14 06:10:36','2026-06-14 06:10:36');

-- ---------- data: menu_items (14 rows) ----------
REPLACE INTO `menu_items` (`id`,`navigation_menu_id`,`parent_id`,`label`,`url`,`target`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('7','2',NULL,'About Us','/about','_self',NULL,'0','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `menu_items` (`id`,`navigation_menu_id`,`parent_id`,`label`,`url`,`target`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('8','2',NULL,'Features','/features','_self',NULL,'1','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `menu_items` (`id`,`navigation_menu_id`,`parent_id`,`label`,`url`,`target`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('9','2',NULL,'Pricing','/pricing','_self',NULL,'2','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `menu_items` (`id`,`navigation_menu_id`,`parent_id`,`label`,`url`,`target`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('10','2',NULL,'Privacy Policy','/privacy','_self',NULL,'3','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `menu_items` (`id`,`navigation_menu_id`,`parent_id`,`label`,`url`,`target`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('11','2',NULL,'Terms','/terms','_self',NULL,'4','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `menu_items` (`id`,`navigation_menu_id`,`parent_id`,`label`,`url`,`target`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('12','1',NULL,'Home','/','_self',NULL,'0','1','2026-06-18 16:05:35','2026-06-18 16:05:35');
REPLACE INTO `menu_items` (`id`,`navigation_menu_id`,`parent_id`,`label`,`url`,`target`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('13','1',NULL,'About Us','/about','_self',NULL,'1','1','2026-06-18 16:05:35','2026-06-18 16:05:35');
REPLACE INTO `menu_items` (`id`,`navigation_menu_id`,`parent_id`,`label`,`url`,`target`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('14','1',NULL,'Courses','/courses','_self',NULL,'2','1','2026-06-18 16:05:35','2026-06-18 16:05:35');
REPLACE INTO `menu_items` (`id`,`navigation_menu_id`,`parent_id`,`label`,`url`,`target`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('15','1',NULL,'LMS Platform','/features','_self',NULL,'3','1','2026-06-18 16:05:35','2026-06-18 16:05:35');
REPLACE INTO `menu_items` (`id`,`navigation_menu_id`,`parent_id`,`label`,`url`,`target`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('16','1',NULL,'Success Stories','/success-stories','_self',NULL,'4','1','2026-06-18 16:05:35','2026-06-18 16:05:35');
REPLACE INTO `menu_items` (`id`,`navigation_menu_id`,`parent_id`,`label`,`url`,`target`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('17','1',NULL,'Blogs & Articles','/blog','_self',NULL,'5','1','2026-06-18 16:05:35','2026-06-18 16:05:35');
REPLACE INTO `menu_items` (`id`,`navigation_menu_id`,`parent_id`,`label`,`url`,`target`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('18','1',NULL,'Pricing','/pricing','_self',NULL,'6','1','2026-06-18 16:05:36','2026-06-18 16:05:36');
REPLACE INTO `menu_items` (`id`,`navigation_menu_id`,`parent_id`,`label`,`url`,`target`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('19','1',NULL,'FAQ','/faq','_self',NULL,'7','1','2026-06-18 16:05:36','2026-06-18 16:05:36');
REPLACE INTO `menu_items` (`id`,`navigation_menu_id`,`parent_id`,`label`,`url`,`target`,`icon`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('20','1',NULL,'Contact Us','/contact','_self',NULL,'8','1','2026-06-18 16:05:36','2026-06-18 16:05:36');

-- ---------- data: blog_categories (2 rows) ----------
REPLACE INTO `blog_categories` (`id`,`name`,`slug`,`description`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('1','Announcements','announcements','Product news and updates','0','1','2026-06-14 06:10:36','2026-06-14 06:10:36');
REPLACE INTO `blog_categories` (`id`,`name`,`slug`,`description`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('2','Success Stories','success-stories','Real results from schools using Bodhira.ai.','1','1','2026-06-18 16:05:36','2026-06-18 16:05:36');

-- ---------- data: blog_posts (6 rows) ----------
REPLACE INTO `blog_posts` (`id`,`blog_category_id`,`author_id`,`title`,`slug`,`excerpt`,`body`,`cover_image_url`,`status`,`published_at`,`is_featured`,`views`,`reading_minutes`,`meta_title`,`meta_description`,`og_image`,`created_at`,`updated_at`,`deleted_at`) VALUES ('1','1','1','Welcome to the new Bodhira.ai','welcome-to-the-new-bodhira','A faster, fully dynamic platform for schools.','<p>A faster, fully dynamic platform for schools.</p><p>Full article content is managed from the CMS.</p>',NULL,'published','2026-06-16 19:27:58','1','0','3',NULL,NULL,NULL,'2026-06-14 06:10:36','2026-06-16 19:27:58',NULL);
REPLACE INTO `blog_posts` (`id`,`blog_category_id`,`author_id`,`title`,`slug`,`excerpt`,`body`,`cover_image_url`,`status`,`published_at`,`is_featured`,`views`,`reading_minutes`,`meta_title`,`meta_description`,`og_image`,`created_at`,`updated_at`,`deleted_at`) VALUES ('2','1','1','Live classes, reimagined','live-classes-reimagined','How our new live class engine helps teachers.','<p>How our new live class engine helps teachers.</p><p>Full article content is managed from the CMS.</p>',NULL,'published','2026-06-15 19:27:58','0','0','3',NULL,NULL,NULL,'2026-06-14 06:10:36','2026-06-16 19:27:58',NULL);
REPLACE INTO `blog_posts` (`id`,`blog_category_id`,`author_id`,`title`,`slug`,`excerpt`,`body`,`cover_image_url`,`status`,`published_at`,`is_featured`,`views`,`reading_minutes`,`meta_title`,`meta_description`,`og_image`,`created_at`,`updated_at`,`deleted_at`) VALUES ('3','1','1','Helping parents stay involved','helping-parents-stay-involved','The parent dashboard explained.','<p>The parent dashboard explained.</p><p>Full article content is managed from the CMS.</p>',NULL,'published','2026-06-14 19:27:58','0','0','3',NULL,NULL,NULL,'2026-06-14 06:10:36','2026-06-16 19:27:58',NULL);
REPLACE INTO `blog_posts` (`id`,`blog_category_id`,`author_id`,`title`,`slug`,`excerpt`,`body`,`cover_image_url`,`status`,`published_at`,`is_featured`,`views`,`reading_minutes`,`meta_title`,`meta_description`,`og_image`,`created_at`,`updated_at`,`deleted_at`) VALUES ('4','2',NULL,'How a CBSE School Cut Doubt-Clearing Time in Half','how-a-cbse-school-cut-doubt-clearing-time-in-half','A 1,200-student school used visual lessons and the AI assistant to help students resolve doubts instantly — freeing teachers for deeper teaching.','<p>A 1,200-student school used visual lessons and the AI assistant to help students resolve doubts instantly — freeing teachers for deeper teaching.</p><p>This is a sample success story. Replace it from the CMS → Blog manager with your real case study, photos and outcomes.</p>',NULL,'published','2026-06-01 00:00:00','0','0','3',NULL,NULL,NULL,'2026-06-18 16:05:36','2026-06-18 16:05:36',NULL);
REPLACE INTO `blog_posts` (`id`,`blog_category_id`,`author_id`,`title`,`slug`,`excerpt`,`body`,`cover_image_url`,`status`,`published_at`,`is_featured`,`views`,`reading_minutes`,`meta_title`,`meta_description`,`og_image`,`created_at`,`updated_at`,`deleted_at`) VALUES ('5','2',NULL,'Parents Finally See Their Child\'s Progress in Real Time','parents-finally-see-their-childs-progress-in-real-time','With the parent dashboard, families track lessons watched, quiz scores and weak areas — and attendance — without calling the school.','<p>With the parent dashboard, families track lessons watched, quiz scores and weak areas — and attendance — without calling the school.</p><p>This is a sample success story. Replace it from the CMS → Blog manager with your real case study, photos and outcomes.</p>',NULL,'published','2026-05-27 00:00:00','0','0','3',NULL,NULL,NULL,'2026-06-18 16:05:36','2026-06-18 16:05:36',NULL);
REPLACE INTO `blog_posts` (`id`,`blog_category_id`,`author_id`,`title`,`slug`,`excerpt`,`body`,`cover_image_url`,`status`,`published_at`,`is_featured`,`views`,`reading_minutes`,`meta_title`,`meta_description`,`og_image`,`created_at`,`updated_at`,`deleted_at`) VALUES ('6','2',NULL,'From Chalkboard to Visual Learning in One Term','from-chalkboard-to-visual-learning-in-one-term','A government-aided school adopted Bodhira.ai and saw measurable gains in engagement and test scores within a single academic term.','<p>A government-aided school adopted Bodhira.ai and saw measurable gains in engagement and test scores within a single academic term.</p><p>This is a sample success story. Replace it from the CMS → Blog manager with your real case study, photos and outcomes.</p>',NULL,'published','2026-05-22 00:00:00','0','0','3',NULL,NULL,NULL,'2026-06-18 16:05:36','2026-06-18 16:05:36',NULL);

SET FOREIGN_KEY_CHECKS = 1;
