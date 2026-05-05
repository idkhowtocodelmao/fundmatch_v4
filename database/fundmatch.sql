-- ============================================================
-- FundMatch — Online Fundraising Platform
-- CSIT314 | BCE Architecture | MySQL
--
-- HOW TO IMPORT:
--   1. Open phpMyAdmin
--   2. Create database named: fundmatch  (utf8mb4_unicode_ci)
--   3. Select fundmatch → Import tab → Choose this file → Go
-- ============================================================

CREATE DATABASE IF NOT EXISTS `fundmatch`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `fundmatch`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `donations`;
DROP TABLE IF EXISTS `fundraising_activities`;
DROP TABLE IF EXISTS `fra_categories`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ── Users ─────────────────────────────────────────────────────────────────────
CREATE TABLE `users` (
    `id`         VARCHAR(16)  NOT NULL,
    `name`       VARCHAR(120) NOT NULL,
    `email`      VARCHAR(200) NOT NULL,
    `password`   VARCHAR(255) NOT NULL,
    `role`       ENUM('admin','platform','fundraiser','donee') NOT NULL,
    `active`     TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── FRA Categories ────────────────────────────────────────────────────────────
CREATE TABLE `fra_categories` (
    `id`          VARCHAR(16)  NOT NULL,
    `name`        VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) NOT NULL DEFAULT '',
    `active`      TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_cat_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Fundraising Activities ────────────────────────────────────────────────────
CREATE TABLE `fundraising_activities` (
    `id`             VARCHAR(16)   NOT NULL,
    `title`          VARCHAR(200)  NOT NULL,
    `description`    TEXT          NOT NULL,
    `category_id`    VARCHAR(16)   NOT NULL,
    `goal`           DECIMAL(12,2) NOT NULL,
    `raised`         DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `status`         ENUM('Active','Completed','Suspended') NOT NULL DEFAULT 'Active',
    `fr_id`          VARCHAR(16)   NOT NULL,
    `views`          INT           NOT NULL DEFAULT 0,
    `shortlists`     INT           NOT NULL DEFAULT 0,
    `donation_count` INT           NOT NULL DEFAULT 0,
    `created_at`     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `end_date`       DATE          DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_fr_id`    (`fr_id`),
    KEY `idx_status`   (`status`),
    KEY `idx_category` (`category_id`),
    CONSTRAINT `fk_fra_user` FOREIGN KEY (`fr_id`)       REFERENCES `users`          (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_fra_cat`  FOREIGN KEY (`category_id`) REFERENCES `fra_categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Donations ─────────────────────────────────────────────────────────────────
CREATE TABLE `donee_favourites` (
    `donee_id` VARCHAR(16)  NOT NULL,
    `fra_id`   VARCHAR(16)  NOT NULL,
    `saved_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`donee_id`, `fra_id`),
    KEY `idx_donee_id` (`donee_id`),
    CONSTRAINT `fk_fav_donee` FOREIGN KEY (`donee_id`) REFERENCES `users`(`id`),
    CONSTRAINT `fk_fav_fra`   FOREIGN KEY (`fra_id`)   REFERENCES `fundraising_activities`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `donations` (
    `id`         VARCHAR(16)   NOT NULL,
    `donee_id`   VARCHAR(16)   NOT NULL,
    `donee_name` VARCHAR(120)  NOT NULL,
    `fr_id`      VARCHAR(16)   NOT NULL,
    `fra_id`     VARCHAR(16)   NOT NULL,
    `fra_title`  VARCHAR(200)  NOT NULL,
    `category`   VARCHAR(100)  NOT NULL,
    `amount`     DECIMAL(12,2) NOT NULL,
    `status`     ENUM('Completed','Refunded') NOT NULL DEFAULT 'Completed',
    `created_at` DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_donee` (`donee_id`),
    KEY `idx_fra`   (`fra_id`),
    CONSTRAINT `fk_don_donee` FOREIGN KEY (`donee_id`) REFERENCES `users`                  (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_don_fra`   FOREIGN KEY (`fra_id`)   REFERENCES `fundraising_activities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- SEED: 4 Users — one per role
--
--  admin@fund.sg      password: admin123
--  pm@fund.sg         password: pm123
--  alice@fund.sg      password: fundraiser123
--  bob@fund.sg        password: donee123
-- ============================================================

INSERT INTO `users` (`id`,`name`,`email`,`password`,`role`,`active`) VALUES
('admin001','Admin User',       'admin@fund.sg', '$2y$10$5fO5J0N..ejGNi.3pVUMjuCsNe2T3eDHBllV/BlGswTbtm1iMOm.i', 'admin',      1),
('pm000001','Platform Manager', 'pm@fund.sg',    '$2y$10$Kb.WPIm41t1UTMJRSCIgAudrnXmUZsSiXjLSwYkiJ3cCKCaAGUAv2', 'platform',   1),
('fr000001','Alice Fundraiser', 'alice@fund.sg', '$2y$10$S7XYbHaYxn5Mr4fW70NRJeI0KqPwFdZmllNGHvKj2dkg5iHn0.zTy', 'fundraiser', 1),
('dn000001','Bob Donee',        'bob@fund.sg',   '$2y$10$hXulzcnJpfEvONN7G/WZEuB5HO0/uHfZLeDhVJdOMteK6gm6KH1Te', 'donee',      1);

-- ============================================================
-- SEED: 10 FRA Categories
-- ============================================================

INSERT INTO `fra_categories` (`id`,`name`,`description`,`active`) VALUES
('cat00001','Medical',         'Healthcare and medical treatment campaigns',        1),
('cat00002','Education',       'Scholarships, schools and learning initiatives',   1),
('cat00003','Community',       'Neighbourhood and community development projects', 1),
('cat00004','Disaster Relief', 'Emergency aid for natural disasters and crises',   1),
('cat00005','Animal Welfare',  'Animal rescue, shelters and conservation',         1),
('cat00006','Environment',     'Environmental protection and sustainability',      1),
('cat00007','Arts',            'Arts, culture and creative projects',              1),
('cat00008','Sports',          'Sports facilities, teams and events',              1),
('cat00009','Technology',      'Tech education and digital inclusion',             1),
('cat00010','Housing',         'Affordable housing and shelter projects',          1);

-- ============================================================
-- SEED: 10 Fundraising Activities
-- ============================================================

INSERT INTO `fundraising_activities`
  (`id`,`title`,`description`,`category_id`,`goal`,`raised`,`status`,`fr_id`,`views`,`shortlists`,`donation_count`,`created_at`,`end_date`)
VALUES
('fra00001','Save Our School Library',
 'Help rebuild a school library damaged in a flood. Funds replace books, furniture and equipment.',
 'cat00002',50000.00,32500.00,'Active','fr000001',142,18,12,
 NOW() - INTERVAL 30 DAY, DATE_ADD(NOW(), INTERVAL 60 DAY)),

('fra00002','Medical Fund for Dialysis Treatment',
 'Supporting a family with monthly dialysis costs not covered by insurance.',
 'cat00001',80000.00,80000.00,'Completed','fr000001',521,43,38,
 NOW() - INTERVAL 90 DAY, DATE_ADD(NOW() - INTERVAL 90 DAY, INTERVAL 85 DAY)),

('fra00003','Community Garden Project',
 'Building a shared garden where residents can grow fresh vegetables together.',
 'cat00003',15000.00,9200.00,'Active','fr000001',67,9,7,
 NOW() - INTERVAL 15 DAY, DATE_ADD(NOW(), INTERVAL 45 DAY)),

('fra00004','Flood Relief for East Village',
 'Emergency relief for 50 families displaced by flash floods — food, shelter and clothing.',
 'cat00004',100000.00,67500.00,'Active','fr000001',834,72,61,
 NOW() - INTERVAL 7 DAY, DATE_ADD(NOW(), INTERVAL 23 DAY)),

('fra00005','Rescue Shelter Expansion',
 'Expanding the animal rescue shelter to house 30 more animals including new kennels.',
 'cat00005',30000.00,18750.00,'Active','fr000001',98,11,9,
 NOW() - INTERVAL 20 DAY, DATE_ADD(NOW(), INTERVAL 40 DAY)),

('fra00006','Solar Panels for Rural School',
 'Installing solar panels to cut school electricity costs and fund more teaching resources.',
 'cat00006',60000.00,41000.00,'Active','fr000001',203,24,19,
 NOW() - INTERVAL 45 DAY, DATE_ADD(NOW(), INTERVAL 15 DAY)),

('fra00007','Arts Festival for Youth',
 'Sponsoring a week-long festival giving underprivileged youth a platform for their talents.',
 'cat00007',20000.00,20000.00,'Completed','fr000001',312,29,25,
 NOW() - INTERVAL 80 DAY, DATE_ADD(NOW() - INTERVAL 80 DAY, INTERVAL 70 DAY)),

('fra00008','Sports Equipment for Children',
 'Providing quality sports gear to children in low-income communities.',
 'cat00008',12000.00,0.00,'Active','fr000001',0,0,0,
 NOW() - INTERVAL 2 DAY, DATE_ADD(NOW(), INTERVAL 88 DAY)),

('fra00009','Tech Hub for Seniors',
 'Setting up a digital literacy centre with tablets so seniors can stay connected.',
 'cat00009',25000.00,16500.00,'Active','fr000001',178,15,13,
 NOW() - INTERVAL 35 DAY, DATE_ADD(NOW(), INTERVAL 55 DAY)),

('fra00010','Housing for Homeless Families',
 'Temporary housing and support services to help 10 homeless families get back on their feet.',
 'cat00010',200000.00,125000.00,'Active','fr000001',765,58,49,
 NOW() - INTERVAL 60 DAY, DATE_ADD(NOW(), INTERVAL 30 DAY));

-- ============================================================
-- SEED: 15 Donations (all by Bob Donee)
-- ============================================================

INSERT INTO `donations` (`id`,`donee_id`,`donee_name`,`fr_id`,`fra_id`,`fra_title`,`category`,`amount`,`status`,`created_at`) VALUES
('don00001','dn000001','Bob Donee','fr000001','fra00001','Save Our School Library',       'Education',      250.00,'Completed',NOW() - INTERVAL 25 DAY),
('don00002','dn000001','Bob Donee','fr000001','fra00002','Medical Fund for Dialysis',     'Medical',        500.00,'Completed',NOW() - INTERVAL 80 DAY),
('don00003','dn000001','Bob Donee','fr000001','fra00003','Community Garden Project',       'Community',      100.00,'Completed',NOW() - INTERVAL 10 DAY),
('don00004','dn000001','Bob Donee','fr000001','fra00004','Flood Relief for East Village', 'Disaster Relief',1000.00,'Completed',NOW() - INTERVAL  5 DAY),
('don00005','dn000001','Bob Donee','fr000001','fra00005','Rescue Shelter Expansion',       'Animal Welfare',  150.00,'Completed',NOW() - INTERVAL 18 DAY),
('don00006','dn000001','Bob Donee','fr000001','fra00006','Solar Panels for Rural School', 'Environment',     300.00,'Completed',NOW() - INTERVAL 40 DAY),
('don00007','dn000001','Bob Donee','fr000001','fra00007','Arts Festival for Youth',        'Arts',             75.00,'Completed',NOW() - INTERVAL 75 DAY),
('don00008','dn000001','Bob Donee','fr000001','fra00009','Tech Hub for Seniors',           'Technology',      200.00,'Completed',NOW() - INTERVAL 30 DAY),
('don00009','dn000001','Bob Donee','fr000001','fra00010','Housing for Homeless Families', 'Housing',         750.00,'Completed',NOW() - INTERVAL 55 DAY),
('don00010','dn000001','Bob Donee','fr000001','fra00001','Save Our School Library',       'Education',       100.00,'Completed',  NOW() - INTERVAL  3 DAY),
('don00011','dn000001','Bob Donee','fr000001','fra00004','Flood Relief for East Village', 'Disaster Relief', 500.00,'Completed',NOW() - INTERVAL  6 DAY),
('don00012','dn000001','Bob Donee','fr000001','fra00006','Solar Panels for Rural School', 'Environment',     200.00,'Refunded', NOW() - INTERVAL 42 DAY),
('don00013','dn000001','Bob Donee','fr000001','fra00009','Tech Hub for Seniors',           'Technology',      150.00,'Completed',NOW() - INTERVAL 32 DAY),
('don00014','dn000001','Bob Donee','fr000001','fra00010','Housing for Homeless Families', 'Housing',         500.00,'Completed',NOW() - INTERVAL 57 DAY),
('don00015','dn000001','Bob Donee','fr000001','fra00003','Community Garden Project',       'Community',        50.00,'Completed',NOW() - INTERVAL 12 DAY);
