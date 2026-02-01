-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema mydb
-- -----------------------------------------------------
-- -----------------------------------------------------
-- Schema jx5lkx19j5ly39me
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema jx5lkx19j5ly39me
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `jx5lkx19j5ly39me` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci ;
-- -----------------------------------------------------
-- Schema khz2t8w7500d3kvr
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema khz2t8w7500d3kvr
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `khz2t8w7500d3kvr` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci ;
USE `jx5lkx19j5ly39me` ;

-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`activity_logs`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`activity_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `log_name` VARCHAR(255) NULL DEFAULT NULL,
  `action` VARCHAR(255) NULL DEFAULT NULL,
  `description` TEXT NOT NULL,
  `subject_type` VARCHAR(255) NULL DEFAULT NULL,
  `subject_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `causer_type` VARCHAR(255) NULL DEFAULT NULL,
  `causer_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `properties` JSON NULL DEFAULT NULL,
  `ip_address` TEXT NULL DEFAULT NULL,
  `user_agent` TEXT NULL DEFAULT NULL,
  `status` VARCHAR(50) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_subject` (`subject_type` ASC, `subject_id` ASC) VISIBLE,
  INDEX `idx_causer` (`causer_type` ASC, `causer_id` ASC) VISIBLE,
  INDEX `idx_log_name` (`log_name` ASC) VISIBLE)
ENGINE = InnoDB
AUTO_INCREMENT = 387
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`users`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`users` (
  `id_user` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(255) NULL DEFAULT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Date de vérification de l\'email',
  `phone_number` VARCHAR(20) NULL DEFAULT NULL,
  `phone_verified_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Date de vérification du téléphone',
  `password_hash` VARCHAR(255) NOT NULL,
  `password_changed_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Date du dernier changement de mot de passe',
  `primary_role` ENUM('client', 'barber', 'salon_owner', 'admin') NOT NULL DEFAULT 'client',
  `name` VARCHAR(100) NOT NULL,
  `profile_picture_url` VARCHAR(512) NULL DEFAULT NULL,
  `active_roles` JSON NULL DEFAULT NULL,
  `roles_data` JSON NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `is_deleted` TINYINT(1) NOT NULL DEFAULT '0',
  `language` VARCHAR(5) NOT NULL DEFAULT 'FR',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `last_login` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE INDEX `email_UNIQUE` (`email` ASC) VISIBLE,
  UNIQUE INDEX `phone_number_UNIQUE` (`phone_number` ASC) VISIBLE,
  UNIQUE INDEX `phone_number` (`phone_number` ASC) VISIBLE,
  INDEX `idx_is_active` (`is_active` ASC) VISIBLE,
  INDEX `idx_primary_role` (`primary_role` ASC) VISIBLE,
  INDEX `users_email_verified_at_index` (`email_verified_at` ASC) VISIBLE,
  INDEX `users_phone_verified_at_index` (`phone_verified_at` ASC) VISIBLE)
ENGINE = InnoDB
AUTO_INCREMENT = 9
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`analytics_events`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`analytics_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `event_name` VARCHAR(255) NOT NULL,
  `event_data` JSON NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_event_name` (`event_name` ASC) VISIBLE,
  INDEX `idx_user_event` (`user_id` ASC, `event_name` ASC) VISIBLE,
  INDEX `idx_created` (`created_at` ASC) VISIBLE,
  CONSTRAINT `fk_analytics_events_users`
    FOREIGN KEY (`user_id`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE SET NULL
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`app_versions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`app_versions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `version` VARCHAR(20) NOT NULL,
  `platform` ENUM('ios', 'android', 'web') NOT NULL,
  `build_number` INT NOT NULL,
  `min_supported_version` VARCHAR(20) NULL DEFAULT NULL,
  `force_update` TINYINT(1) NULL DEFAULT '0',
  `release_notes` TEXT NULL DEFAULT NULL,
  `download_url` VARCHAR(255) NULL DEFAULT NULL,
  `is_active` TINYINT(1) NULL DEFAULT '1',
  `released_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `unique_platform_version` (`platform` ASC, `version` ASC) VISIBLE,
  INDEX `idx_platform_active` (`platform` ASC, `is_active` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`audit_logs`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'User who performed the action',
  `table_name` VARCHAR(255) NOT NULL COMMENT 'Table where action occurred',
  `record_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'ID of the affected record',
  `action` ENUM('create', 'update', 'delete', 'restore', 'export', 'import') NOT NULL COMMENT 'Type of action performed',
  `old_values` JSON NULL DEFAULT NULL COMMENT 'Previous values of the record',
  `new_values` JSON NULL DEFAULT NULL COMMENT 'New values of the record',
  `description` TEXT NULL DEFAULT NULL COMMENT 'Human-readable description of changes',
  `ip_address` VARCHAR(255) NULL DEFAULT NULL COMMENT 'IP address of the user',
  `user_agent` TEXT NULL DEFAULT NULL COMMENT 'User agent string',
  `change_reason` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Reason for the change (if provided)',
  `additional_metadata` JSON NULL DEFAULT NULL COMMENT 'Additional context data',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'When the action occurred',
  PRIMARY KEY (`id`),
  INDEX `audit_logs_table_name_record_id_index` (`table_name` ASC, `record_id` ASC) VISIBLE,
  INDEX `audit_logs_table_name_action_index` (`table_name` ASC, `action` ASC) VISIBLE,
  INDEX `audit_logs_id_user_created_at_index` (`id_user` ASC, `created_at` ASC) VISIBLE,
  INDEX `audit_logs_table_name_index` (`table_name` ASC) VISIBLE,
  INDEX `audit_logs_action_index` (`action` ASC) VISIBLE,
  INDEX `audit_logs_ip_address_index` (`ip_address` ASC) VISIBLE,
  INDEX `audit_logs_created_at_index` (`created_at` ASC) VISIBLE,
  CONSTRAINT `audit_logs_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE SET NULL)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`salon_owners`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`salon_owners` (
  `id_owner` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `business_name` VARCHAR(255) NOT NULL,
  `verified` TINYINT(1) NOT NULL DEFAULT '0',
  `verification_date` TIMESTAMP NULL DEFAULT NULL,
  `tax_id` VARCHAR(100) NULL DEFAULT NULL,
  `bank_account_info` JSON NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_owner`),
  UNIQUE INDEX `id_owner_UNIQUE` (`id_owner` ASC) VISIBLE,
  UNIQUE INDEX `id_user_UNIQUE` (`id_user` ASC) VISIBLE,
  INDEX `fk_salon_owners_users_idx` (`id_user` ASC) VISIBLE,
  INDEX `idx_verified` (`verified` ASC) VISIBLE,
  CONSTRAINT `fk_salon_owners_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 4
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`salons`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`salons` (
  `id_salon` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_owner` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `logo_url` TEXT NULL DEFAULT NULL,
  `address` TEXT NOT NULL,
  `city` VARCHAR(100) NOT NULL,
  `postal_code` VARCHAR(20) NULL DEFAULT NULL,
  `latitude` DECIMAL(10,8) NULL DEFAULT NULL,
  `longitude` DECIMAL(11,8) NULL DEFAULT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `timezone` VARCHAR(255) NOT NULL DEFAULT 'Europe/Paris' COMMENT 'Fuseau horaire du salon (ex: Europe/Paris)',
  `booking_lead_time_hours` INT NOT NULL DEFAULT '24' COMMENT 'Délai minimum (heures) avant une réservation',
  `auto_confirm_bookings` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Confirmer automatiquement les réservations',
  `website` VARCHAR(255) NULL DEFAULT NULL,
  `currency` VARCHAR(3) NOT NULL DEFAULT 'EUR',
  `cancellation_window_hours` INT NOT NULL DEFAULT '24',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `status` ENUM('PENDING', 'APPROVED', 'REJECTED', 'SUSPENDED') NOT NULL DEFAULT 'PENDING',
  `rating` DECIMAL(3,2) NOT NULL DEFAULT '0.00',
  `total_reviews` INT NOT NULL DEFAULT '0',
  `price_range` ENUM('budget', 'mid', 'premium', 'luxury') NULL DEFAULT 'mid',
  `capacity` INT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_salon`),
  UNIQUE INDEX `id_salon_UNIQUE` (`id_salon` ASC) VISIBLE,
  INDEX `fk_salons_salon_owners_idx` (`id_owner` ASC) VISIBLE,
  INDEX `idx_status` (`status` ASC) VISIBLE,
  INDEX `idx_city` (`city` ASC) VISIBLE,
  INDEX `idx_location` (`latitude` ASC, `longitude` ASC) VISIBLE,
  INDEX `idx_rating` (`rating` DESC) VISIBLE,
  INDEX `salons_timezone_index` (`timezone` ASC) VISIBLE,
  INDEX `salons_auto_confirm_bookings_index` (`auto_confirm_bookings` ASC) VISIBLE,
  CONSTRAINT `fk_salons_salon_owners`
    FOREIGN KEY (`id_owner`)
    REFERENCES `jx5lkx19j5ly39me`.`salon_owners` (`id_owner`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 8
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`barbers`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`barbers` (
  `id_barber` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `years_of_experience` INT NULL DEFAULT NULL,
  `biography` TEXT NULL DEFAULT NULL,
  `specialization` VARCHAR(255) NULL DEFAULT NULL,
  `average_rating` DECIMAL(3,2) NOT NULL DEFAULT '0.00',
  `number_of_reviews` INT NOT NULL DEFAULT '0',
  `status` ENUM('active', 'inactive', 'on_leave') NOT NULL DEFAULT 'active',
  `is_owner` TINYINT(1) NOT NULL DEFAULT '0',
  `qr_code_url` TEXT NULL DEFAULT NULL,
  `commission_rate` DECIMAL(5,2) NOT NULL DEFAULT '70.00',
  `max_daily_appointments` INT NOT NULL DEFAULT '10',
  `min_booking_delay_hours` INT NOT NULL DEFAULT '24',
  `walk_in_enabled` TINYINT(1) NOT NULL DEFAULT '0',
  `daily_objective_amount` DECIMAL(10,2) NOT NULL DEFAULT '2000.00' COMMENT 'Daily revenue objective for the barber',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_barber`),
  UNIQUE INDEX `id_barber_UNIQUE` (`id_barber` ASC) VISIBLE,
  UNIQUE INDEX `id_user_UNIQUE` (`id_user` ASC) VISIBLE,
  INDEX `fk_barbers_users_idx` (`id_user` ASC) VISIBLE,
  INDEX `fk_barbers_salons_idx` (`id_salon` ASC) VISIBLE,
  INDEX `idx_status` (`status` ASC) VISIBLE,
  INDEX `idx_salon_status` (`id_salon` ASC, `status` ASC) VISIBLE,
  CONSTRAINT `fk_barbers_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_barbers_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 5
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`barber_availabilities`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`barber_availabilities` (
  `id_barber_availability` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `day_of_week` TINYINT UNSIGNED NOT NULL COMMENT '0=Sunday, 1=Monday, ..., 6=Saturday',
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_barber_availability`),
  UNIQUE INDEX `uq_barber_day` (`id_barber` ASC, `day_of_week` ASC) VISIBLE,
  INDEX `fk_barber_availabilities_barbers_idx` (`id_barber` ASC) VISIBLE,
  CONSTRAINT `fk_barber_availabilities_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 8
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`barber_bank_accounts`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`barber_bank_accounts` (
  `id_account` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `barber_id` BIGINT UNSIGNED NOT NULL,
  `account_holder_name` VARCHAR(255) NOT NULL,
  `bank_name` VARCHAR(255) NOT NULL,
  `account_number` VARCHAR(255) NOT NULL COMMENT 'Numéro de compte chiffré',
  `iban` VARCHAR(255) NULL DEFAULT NULL COMMENT 'IBAN si applicable',
  `swift_code` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Code SWIFT',
  `account_type` ENUM('checking', 'savings', 'business') NOT NULL DEFAULT 'checking',
  `is_primary` TINYINT(1) NOT NULL DEFAULT '1' COMMENT 'Compte principal pour les virements',
  `is_verified` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Compte vérifié',
  `verified_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_account`),
  INDEX `barber_bank_accounts_barber_id_index` (`barber_id` ASC) VISIBLE,
  INDEX `barber_bank_accounts_is_primary_index` (`is_primary` ASC) VISIBLE,
  CONSTRAINT `barber_bank_accounts_barber_id_foreign`
    FOREIGN KEY (`barber_id`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`payment_methods`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`payment_methods` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL COMMENT 'Nom du moyen de paiement (Carte, Espèces, etc.)',
  `code` VARCHAR(255) NOT NULL COMMENT 'Code unique (card, cash, check, transfer, etc.)',
  `description` TEXT NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `display_order` INT NOT NULL DEFAULT '0' COMMENT 'Ordre d\'affichage',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `payment_methods_code_unique` (`code` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`clients`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`clients` (
  `id_clients` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NULL DEFAULT NULL,
  `is_guest` TINYINT(1) NOT NULL DEFAULT '0',
  `guest_phone` VARCHAR(20) NULL DEFAULT NULL,
  `guest_created_at` TIMESTAMP NULL DEFAULT NULL,
  `hair_type` ENUM('straight', 'wavy', 'curly', 'coily', 'kinky') NULL DEFAULT NULL,
  `beard_type` ENUM('none', 'stubble', 'short', 'medium', 'long') NULL DEFAULT NULL,
  `preferences` JSON NULL DEFAULT NULL,
  `date_of_birth` DATE NULL DEFAULT NULL,
  `address` TEXT NULL DEFAULT NULL,
  `city` VARCHAR(100) NULL DEFAULT NULL,
  `country` VARCHAR(100) NULL DEFAULT NULL,
  `latitude` DECIMAL(10,8) NULL DEFAULT NULL,
  `longitude` DECIMAL(11,8) NULL DEFAULT NULL,
  `total_spent` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
  `is_vip` TINYINT(1) NOT NULL DEFAULT '0',
  `number_of_visits` INT NOT NULL DEFAULT '0',
  `last_visit_date` DATE NULL DEFAULT NULL,
  `referral_code` VARCHAR(50) NULL DEFAULT NULL,
  `referrals_count` INT NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_clients`),
  UNIQUE INDEX `id_clients_UNIQUE` (`id_clients` ASC) VISIBLE,
  INDEX `fk_clients_users_idx` (`id_user` ASC) VISIBLE,
  INDEX `idx_is_vip` (`is_vip` ASC) VISIBLE,
  INDEX `idx_city` (`city` ASC) VISIBLE,
  INDEX `clients_is_guest_index` (`is_guest` ASC) VISIBLE,
  INDEX `clients_guest_phone_index` (`guest_phone` ASC) VISIBLE,
  CONSTRAINT `fk_clients_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 10
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`reason_codes`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`reason_codes` (
  `id_reason` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `label` VARCHAR(100) NOT NULL,
  `category` ENUM('CLIENT', 'SALON', 'BARBER', 'SYSTEM') NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_reason`),
  UNIQUE INDEX `label_category_UNIQUE` (`label` ASC, `category` ASC) VISIBLE,
  INDEX `idx_category` (`category` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`reservations`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`reservations` (
  `id_reservation` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_client` BIGINT UNSIGNED NOT NULL,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `reservation_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `total_price` DECIMAL(10,2) NOT NULL,
  `deposit_amount` DECIMAL(10,2) NULL DEFAULT '0.00' COMMENT 'Acompte versé',
  `payment_status` ENUM('pending', 'partial', 'paid') NOT NULL DEFAULT 'pending' COMMENT 'Statut de paiement (en attente, partiel, payé)',
  `status` ENUM('PENDING', 'CONFIRMED', 'CANCELLED', 'REJECTED', 'COMPLETED', 'NO_SHOW', 'RESCHEDULED') NOT NULL DEFAULT 'PENDING',
  `id_reason` INT UNSIGNED NULL DEFAULT NULL,
  `status_notes` TEXT NULL DEFAULT NULL,
  `cancellation_reason` TEXT NULL DEFAULT NULL COMMENT 'Raison de l\'annulation',
  `no_show` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Client absent',
  `is_walk_in` TINYINT(1) NOT NULL DEFAULT '0',
  `source` ENUM('mobile_app', 'web', 'phone', 'walk_in') NOT NULL DEFAULT 'mobile_app',
  `google_event_id` VARCHAR(255) NULL DEFAULT NULL,
  `outlook_event_id` VARCHAR(255) NULL DEFAULT NULL,
  `apple_event_id` VARCHAR(255) NULL DEFAULT NULL,
  `external_sync_last_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_reservation`),
  UNIQUE INDEX `id_reservation_UNIQUE` (`id_reservation` ASC) VISIBLE,
  INDEX `fk_reservations_clients_idx` (`id_client` ASC) VISIBLE,
  INDEX `fk_reservations_salons_idx` (`id_salon` ASC) VISIBLE,
  INDEX `fk_reservations_reason_codes_idx` (`id_reason` ASC) VISIBLE,
  INDEX `idx_reservation_datetime` (`reservation_date` ASC, `start_time` ASC) VISIBLE,
  INDEX `idx_status` (`status` ASC) VISIBLE,
  INDEX `reservations_payment_status_index` (`payment_status` ASC) VISIBLE,
  INDEX `reservations_no_show_index` (`no_show` ASC) VISIBLE,
  CONSTRAINT `fk_reservations_clients`
    FOREIGN KEY (`id_client`)
    REFERENCES `jx5lkx19j5ly39me`.`clients` (`id_clients`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reservations_reason_codes`
    FOREIGN KEY (`id_reason`)
    REFERENCES `jx5lkx19j5ly39me`.`reason_codes` (`id_reason`)
    ON DELETE SET NULL
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reservations_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 23
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`payments`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`payments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reservation_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `salon_id` BIGINT UNSIGNED NOT NULL,
  `payment_method_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL COMMENT 'Montant du paiement',
  `currency` VARCHAR(3) NOT NULL DEFAULT 'EUR',
  `status` ENUM('pending', 'completed', 'failed', 'refunded', 'cancelled') NOT NULL DEFAULT 'pending',
  `transaction_id` VARCHAR(255) NULL DEFAULT NULL COMMENT 'ID de transaction du prestataire',
  `response_data` TEXT NULL DEFAULT NULL COMMENT 'Réponse brute du prestataire',
  `notes` TEXT NULL DEFAULT NULL,
  `paid_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `payments_transaction_id_unique` (`transaction_id` ASC) VISIBLE,
  INDEX `payments_payment_method_id_foreign` (`payment_method_id` ASC) VISIBLE,
  INDEX `payments_reservation_id_index` (`reservation_id` ASC) VISIBLE,
  INDEX `payments_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `payments_salon_id_index` (`salon_id` ASC) VISIBLE,
  INDEX `payments_status_index` (`status` ASC) VISIBLE,
  INDEX `payments_created_at_index` (`created_at` ASC) VISIBLE,
  CONSTRAINT `payments_payment_method_id_foreign`
    FOREIGN KEY (`payment_method_id`)
    REFERENCES `jx5lkx19j5ly39me`.`payment_methods` (`id`)
    ON DELETE RESTRICT,
  CONSTRAINT `payments_reservation_id_foreign`
    FOREIGN KEY (`reservation_id`)
    REFERENCES `jx5lkx19j5ly39me`.`reservations` (`id_reservation`)
    ON DELETE SET NULL,
  CONSTRAINT `payments_salon_id_foreign`
    FOREIGN KEY (`salon_id`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `payments_user_id_foreign`
    FOREIGN KEY (`user_id`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`promotions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`promotions` (
  `id_promotion` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `code` VARCHAR(20) NOT NULL,
  `discount_type` ENUM('percentage', 'fixed_amount') NOT NULL,
  `discount_value` DECIMAL(10,2) NOT NULL,
  `min_purchase_amount` DECIMAL(10,2) NULL DEFAULT NULL,
  `start_date` DATETIME NOT NULL,
  `end_date` DATETIME NOT NULL,
  `usage_limit` INT NULL DEFAULT NULL,
  `used_count` INT NOT NULL DEFAULT '0',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `applicable_services` JSON NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_promotion`),
  UNIQUE INDEX `code_UNIQUE` (`code` ASC) VISIBLE,
  INDEX `idx_is_active` (`is_active` ASC) VISIBLE,
  INDEX `idx_dates` (`start_date` ASC, `end_date` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`service_categories`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`service_categories` (
  `id_category` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `icon_url` VARCHAR(255) NULL DEFAULT NULL,
  `display_order` INT NOT NULL DEFAULT '0',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_category`),
  UNIQUE INDEX `name_UNIQUE` (`name` ASC) VISIBLE,
  INDEX `idx_display_order` (`display_order` ASC) VISIBLE)
ENGINE = InnoDB
AUTO_INCREMENT = 4
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`services`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`services` (
  `id_service` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `duration` INT NOT NULL COMMENT 'Duration in minutes',
  `price` DECIMAL(10,2) NOT NULL,
  `id_category` INT UNSIGNED NOT NULL,
  `gender_target` ENUM('male', 'female', 'unisex') NOT NULL DEFAULT 'male',
  `skill_level_required` ENUM('junior', 'regular', 'senior', 'expert') NOT NULL DEFAULT 'regular',
  `buffer_before_minutes` INT NOT NULL DEFAULT '0',
  `buffer_after_minutes` INT NOT NULL DEFAULT '0',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `popularity_score` INT NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_service`),
  UNIQUE INDEX `id_service_UNIQUE` (`id_service` ASC) VISIBLE,
  INDEX `fk_services_salons_idx` (`id_salon` ASC) VISIBLE,
  INDEX `fk_services_service_categories_idx` (`id_category` ASC) VISIBLE,
  INDEX `idx_salon_active` (`id_salon` ASC, `is_active` ASC) VISIBLE,
  INDEX `idx_popularity` (`popularity_score` DESC) VISIBLE,
  CONSTRAINT `fk_services_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_services_service_categories`
    FOREIGN KEY (`id_category`)
    REFERENCES `jx5lkx19j5ly39me`.`service_categories` (`id_category`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 20
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`reservation_service_items`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`reservation_service_items` (
  `id_res_service` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_reservation` BIGINT UNSIGNED NOT NULL,
  `id_service` BIGINT UNSIGNED NOT NULL,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `id_promotion` BIGINT UNSIGNED NULL DEFAULT NULL,
  `price_at_booking` DECIMAL(8,2) NOT NULL,
  `discounted_price` DECIMAL(8,2) NULL DEFAULT NULL,
  `duration_at_booking` INT NOT NULL,
  `order_index` TINYINT NOT NULL DEFAULT '0',
  `status` ENUM('pending', 'in_progress', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  `start_time` TIME NULL DEFAULT NULL,
  `end_time` TIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_res_service`),
  UNIQUE INDEX `id_res_service_UNIQUE` (`id_res_service` ASC) VISIBLE,
  INDEX `fk_reservation_services_reservations_idx` (`id_reservation` ASC) VISIBLE,
  INDEX `fk_reservation_services_services_idx` (`id_service` ASC) VISIBLE,
  INDEX `fk_reservation_services_barbers_idx` (`id_barber` ASC) VISIBLE,
  INDEX `fk_reservation_services_promotions_idx` (`id_promotion` ASC) VISIBLE,
  INDEX `idx_order` (`id_reservation` ASC, `order_index` ASC) VISIBLE,
  CONSTRAINT `fk_reservation_services_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reservation_services_promotions`
    FOREIGN KEY (`id_promotion`)
    REFERENCES `jx5lkx19j5ly39me`.`promotions` (`id_promotion`)
    ON DELETE SET NULL
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reservation_services_reservations`
    FOREIGN KEY (`id_reservation`)
    REFERENCES `jx5lkx19j5ly39me`.`reservations` (`id_reservation`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reservation_services_services`
    FOREIGN KEY (`id_service`)
    REFERENCES `jx5lkx19j5ly39me`.`services` (`id_service`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 24
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`barber_earnings`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`barber_earnings` (
  `id_earnings` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `id_res_service` BIGINT UNSIGNED NOT NULL,
  `payment_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Lien vers le paiement effectué',
  `commission_rate` DECIMAL(5,2) NOT NULL,
  `amount_earned` DECIMAL(10,2) NOT NULL,
  `status` ENUM('pending', 'paid', 'cancelled') NOT NULL DEFAULT 'pending',
  `payment_date` DATE NULL DEFAULT NULL,
  `processed_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Date du traitement du paiement',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_earnings`),
  UNIQUE INDEX `id_earnings_UNIQUE` (`id_earnings` ASC) VISIBLE,
  INDEX `fk_barber_earnings_barbers_idx` (`id_barber` ASC) VISIBLE,
  INDEX `fk_barber_earnings_reservation_services_idx` (`id_res_service` ASC) VISIBLE,
  INDEX `idx_status` (`status` ASC) VISIBLE,
  INDEX `idx_payment_date` (`payment_date` ASC) VISIBLE,
  INDEX `barber_earnings_payment_id_index` (`payment_id` ASC) VISIBLE,
  INDEX `barber_earnings_processed_at_index` (`processed_at` ASC) VISIBLE,
  CONSTRAINT `barber_earnings_payment_id_foreign`
    FOREIGN KEY (`payment_id`)
    REFERENCES `jx5lkx19j5ly39me`.`payments` (`id`)
    ON DELETE SET NULL,
  CONSTRAINT `fk_barber_earnings_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_barber_earnings_reservation_services`
    FOREIGN KEY (`id_res_service`)
    REFERENCES `jx5lkx19j5ly39me`.`reservation_service_items` (`id_res_service`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`barber_holidays`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`barber_holidays` (
  `id_barber_holiday` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `start_date` DATE NOT NULL,
  `end_date` DATE NOT NULL,
  `reason` VARCHAR(100) NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_barber_holiday`),
  INDEX `barber_holidays_id_barber_index` (`id_barber` ASC) VISIBLE,
  INDEX `barber_holidays_start_date_index` (`start_date` ASC) VISIBLE,
  INDEX `barber_holidays_end_date_index` (`end_date` ASC) VISIBLE,
  CONSTRAINT `barber_holidays_id_barber_foreign`
    FOREIGN KEY (`id_barber`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 3
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`barber_services`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`barber_services` (
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `id_service` BIGINT UNSIGNED NOT NULL,
  `rating` DECIMAL(3,2) NULL DEFAULT NULL,
  `review_count` INT UNSIGNED NOT NULL DEFAULT '0',
  `is_preferred` TINYINT(1) NOT NULL DEFAULT '0',
  `proficiency_level` ENUM('junior', 'regular', 'senior', 'expert') NOT NULL DEFAULT 'regular',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_barber`, `id_service`),
  INDEX `fk_barber_services_services_idx` (`id_service` ASC) VISIBLE,
  INDEX `fk_barber_services_barbers_idx` (`id_barber` ASC) VISIBLE,
  INDEX `idx_is_preferred` (`is_preferred` ASC) VISIBLE,
  CONSTRAINT `fk_barber_services_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_barber_services_services`
    FOREIGN KEY (`id_service`)
    REFERENCES `jx5lkx19j5ly39me`.`services` (`id_service`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`barber_specializations`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`barber_specializations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `barber_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(255) NOT NULL COMMENT 'Nom de la spécialité',
  `description` TEXT NULL DEFAULT NULL,
  `experience_years` INT NULL DEFAULT NULL COMMENT 'Années d\'expérience dans cette spécialité',
  `is_certified` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Certification ou formation suivie',
  `certification_number` VARCHAR(255) NULL DEFAULT NULL,
  `certification_date` DATE NULL DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'À afficher en évidence',
  `display_order` INT NOT NULL DEFAULT '0',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `barber_specializations_barber_id_index` (`barber_id` ASC) VISIBLE,
  INDEX `barber_specializations_is_featured_index` (`is_featured` ASC) VISIBLE,
  INDEX `barber_specializations_is_active_index` (`is_active` ASC) VISIBLE,
  CONSTRAINT `barber_specializations_barber_id_foreign`
    FOREIGN KEY (`barber_id`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`blocked_times`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`blocked_times` (
  `id_block` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `block_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `reason` ENUM('vacation', 'sick', 'training', 'personal', 'other') NOT NULL,
  `description` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_block`),
  UNIQUE INDEX `uq_barber_datetime` (`id_barber` ASC, `block_date` ASC, `start_time` ASC) VISIBLE,
  INDEX `fk_blocked_times_barbers_idx` (`id_barber` ASC) VISIBLE,
  INDEX `idx_block_date` (`block_date` ASC) VISIBLE,
  CONSTRAINT `fk_blocked_times_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`business_metrics`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`business_metrics` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to salon',
  `metric_type` VARCHAR(255) NOT NULL COMMENT 'Type of metric: revenue, bookings, clients, services, ratings, etc.',
  `period` VARCHAR(255) NOT NULL COMMENT 'Period: daily, weekly, monthly, yearly',
  `period_start` DATE NOT NULL COMMENT 'Start date of the period',
  `period_end` DATE NOT NULL COMMENT 'End date of the period',
  `metric_value` DECIMAL(15,2) NOT NULL COMMENT 'The metric value',
  `previous_period_value` DECIMAL(15,2) NULL DEFAULT NULL COMMENT 'Value from previous period for comparison',
  `percentage_change` DECIMAL(8,2) NULL DEFAULT NULL COMMENT 'Percentage change from previous period',
  `booking_count` INT NULL DEFAULT NULL COMMENT 'Number of bookings',
  `completed_count` INT NULL DEFAULT NULL COMMENT 'Number of completed bookings',
  `cancelled_count` INT NULL DEFAULT NULL COMMENT 'Number of cancelled bookings',
  `no_show_count` INT NULL DEFAULT NULL COMMENT 'Number of no-shows',
  `unique_clients` INT NULL DEFAULT NULL COMMENT 'Number of unique clients',
  `average_booking_value` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Average booking value',
  `average_rating` DECIMAL(3,2) NULL DEFAULT NULL COMMENT 'Average rating',
  `total_reviews` INT NULL DEFAULT NULL COMMENT 'Total reviews count',
  `top_services` JSON NULL DEFAULT NULL COMMENT 'Top 5 most booked services',
  `top_barbers` JSON NULL DEFAULT NULL COMMENT 'Top 5 barbers by bookings',
  `additional_metrics` JSON NULL DEFAULT NULL COMMENT 'Additional custom metrics in JSON format',
  `notes` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `business_metrics_id_salon_metric_type_index` (`id_salon` ASC, `metric_type` ASC) VISIBLE,
  INDEX `business_metrics_id_salon_period_period_start_index` (`id_salon` ASC, `period` ASC, `period_start` ASC) VISIBLE,
  INDEX `business_metrics_metric_type_index` (`metric_type` ASC) VISIBLE,
  INDEX `business_metrics_period_start_index` (`period_start` ASC) VISIBLE,
  INDEX `business_metrics_created_at_index` (`created_at` ASC) VISIBLE,
  CONSTRAINT `business_metrics_id_salon_foreign`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`cache`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` MEDIUMTEXT NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`),
  INDEX `cache_expiration_index` (`expiration` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`cache_locks`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`),
  INDEX `cache_locks_expiration_index` (`expiration` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`client_gallery`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`client_gallery` (
  `id_gallery` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_client` BIGINT UNSIGNED NOT NULL,
  `id_reservation` BIGINT UNSIGNED NULL DEFAULT NULL,
  `id_barber` BIGINT UNSIGNED NULL DEFAULT NULL,
  `image_url` VARCHAR(512) NOT NULL,
  `thumbnail_url` VARCHAR(512) NULL DEFAULT NULL,
  `title` VARCHAR(100) NULL DEFAULT NULL,
  `notes` TEXT NULL DEFAULT NULL,
  `hair_length` VARCHAR(50) NULL DEFAULT NULL,
  `hair_style` VARCHAR(50) NULL DEFAULT NULL,
  `beard_style` VARCHAR(50) NULL DEFAULT NULL,
  `clipper_settings` JSON NULL DEFAULT NULL,
  `is_shared_with_barbers` TINYINT(1) NOT NULL DEFAULT '0',
  `is_favorite` TINYINT(1) NOT NULL DEFAULT '0',
  `view_count` INT NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_gallery`),
  INDEX `fk_client_gallery_clients_idx` (`id_client` ASC) VISIBLE,
  INDEX `fk_client_gallery_reservations_idx` (`id_reservation` ASC) VISIBLE,
  INDEX `fk_client_gallery_barbers_idx` (`id_barber` ASC) VISIBLE,
  INDEX `idx_is_shared` (`is_shared_with_barbers` ASC) VISIBLE,
  INDEX `idx_is_favorite` (`is_favorite` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  CONSTRAINT `fk_client_gallery_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE SET NULL
    ON UPDATE CASCADE,
  CONSTRAINT `fk_client_gallery_clients`
    FOREIGN KEY (`id_client`)
    REFERENCES `jx5lkx19j5ly39me`.`clients` (`id_clients`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_client_gallery_reservations`
    FOREIGN KEY (`id_reservation`)
    REFERENCES `jx5lkx19j5ly39me`.`reservations` (`id_reservation`)
    ON DELETE SET NULL
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`client_subscriptions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`client_subscriptions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to user/client',
  `id_salon` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to salon',
  `subscription_type` VARCHAR(255) NOT NULL COMMENT 'Type of subscription: basic, premium, vip, unlimited',
  `status` ENUM('active', 'paused', 'cancelled', 'expired', 'pending') NOT NULL DEFAULT 'active',
  `price_per_month` DECIMAL(10,2) NOT NULL COMMENT 'Monthly subscription price',
  `included_services` INT NOT NULL DEFAULT '0' COMMENT 'Number of included services per month',
  `used_services` INT NOT NULL DEFAULT '0' COMMENT 'Number of services used so far',
  `discount_percentage` DECIMAL(5,2) NOT NULL DEFAULT '0.00' COMMENT 'Discount percentage applied',
  `start_date` DATE NOT NULL COMMENT 'Subscription start date',
  `end_date` DATE NULL DEFAULT NULL COMMENT 'Subscription end date',
  `next_billing_date` DATE NULL DEFAULT NULL COMMENT 'Next billing date',
  `auto_renew` TINYINT(1) NOT NULL DEFAULT '1' COMMENT 'Auto-renew subscription',
  `notes` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `client_subscriptions_id_user_status_index` (`id_user` ASC, `status` ASC) VISIBLE,
  INDEX `client_subscriptions_id_salon_status_index` (`id_salon` ASC, `status` ASC) VISIBLE,
  INDEX `client_subscriptions_next_billing_date_index` (`next_billing_date` ASC) VISIBLE,
  INDEX `client_subscriptions_created_at_index` (`created_at` ASC) VISIBLE,
  INDEX `client_subscriptions_subscription_type_index` (`subscription_type` ASC) VISIBLE,
  INDEX `client_subscriptions_status_index` (`status` ASC) VISIBLE,
  CONSTRAINT `client_subscriptions_id_salon_foreign`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `client_subscriptions_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`conversations`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`conversations` (
  `id_conversation` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `participant_one` BIGINT UNSIGNED NOT NULL,
  `participant_two` BIGINT UNSIGNED NOT NULL,
  `last_message_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `unread_count_one` INT NOT NULL DEFAULT '0',
  `unread_count_two` INT NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_conversation`),
  UNIQUE INDEX `uq_participants` (`participant_one` ASC, `participant_two` ASC) VISIBLE,
  INDEX `fk_conversations_user_one_idx` (`participant_one` ASC) VISIBLE,
  INDEX `fk_conversations_user_two_idx` (`participant_two` ASC) VISIBLE,
  INDEX `idx_last_message` (`last_message_at` DESC) VISIBLE,
  CONSTRAINT `fk_conversations_user_one`
    FOREIGN KEY (`participant_one`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_conversations_user_two`
    FOREIGN KEY (`participant_two`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`data_retention_policies`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`data_retention_policies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Salon this policy applies to (null = global)',
  `entity_type` VARCHAR(255) NOT NULL COMMENT 'Type of entity: users, clients, reservations, payments, reviews, logs, etc.',
  `retention_period_days` VARCHAR(255) NOT NULL COMMENT 'Number of days to retain data (null = indefinite)',
  `deletion_method` ENUM('soft_delete', 'hard_delete', 'anonymize', 'archive') NOT NULL DEFAULT 'soft_delete' COMMENT 'How to handle expired data',
  `trigger_event` ENUM('last_activity', 'created_date', 'end_date', 'manual') NOT NULL DEFAULT 'last_activity' COMMENT 'When to start counting retention period',
  `exception_criteria` JSON NULL DEFAULT NULL COMMENT 'Conditions where retention does not apply (e.g., legal hold)',
  `anonymization_rules` TEXT NULL DEFAULT NULL COMMENT 'SQL-like rules for anonymization if deletion_method is anonymize',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_by` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'User who created this policy',
  `notes` TEXT NULL DEFAULT NULL COMMENT 'Notes about compliance rationale',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `data_retention_policies_id_salon_entity_type_unique` (`id_salon` ASC, `entity_type` ASC) VISIBLE,
  INDEX `data_retention_policies_created_by_foreign` (`created_by` ASC) VISIBLE,
  INDEX `data_retention_policies_id_salon_entity_type_index` (`id_salon` ASC, `entity_type` ASC) VISIBLE,
  INDEX `data_retention_policies_is_active_entity_type_index` (`is_active` ASC, `entity_type` ASC) VISIBLE,
  INDEX `data_retention_policies_entity_type_index` (`entity_type` ASC) VISIBLE,
  INDEX `data_retention_policies_is_active_index` (`is_active` ASC) VISIBLE,
  CONSTRAINT `data_retention_policies_created_by_foreign`
    FOREIGN KEY (`created_by`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE SET NULL,
  CONSTRAINT `data_retention_policies_id_salon_foreign`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`flash_promos`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`flash_promos` (
  `id_flash_promo` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `discount_percentage` INT NOT NULL,
  `services` JSON NULL DEFAULT NULL,
  `client_ids` JSON NULL DEFAULT NULL,
  `is_bulk_promo` TINYINT(1) NOT NULL DEFAULT '0',
  `valid_until` DATE NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `status` ENUM('active', 'inactive', 'expired') NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_flash_promo`),
  INDEX `flash_promos_id_barber_index` (`id_barber` ASC) VISIBLE,
  CONSTRAINT `flash_promos_id_barber_foreign`
    FOREIGN KEY (`id_barber`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`products`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`products` (
  `id_product` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `brand` VARCHAR(50) NULL DEFAULT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `sku` VARCHAR(50) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `cost_price` DECIMAL(10,2) NULL DEFAULT NULL,
  `category` VARCHAR(50) NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_product`),
  UNIQUE INDEX `sku_UNIQUE` (`sku` ASC) VISIBLE,
  INDEX `idx_category` (`category` ASC) VISIBLE,
  INDEX `idx_is_active` (`is_active` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`inventory`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`inventory` (
  `id_inventory` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_product` BIGINT UNSIGNED NOT NULL,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `quantity` INT NOT NULL DEFAULT '0',
  `low_stock_threshold` INT NOT NULL DEFAULT '5',
  `reorder_quantity` INT NOT NULL DEFAULT '10',
  `last_restocked` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_inventory`),
  UNIQUE INDEX `uq_product_salon` (`id_product` ASC, `id_salon` ASC) VISIBLE,
  INDEX `fk_inventory_products_idx` (`id_product` ASC) VISIBLE,
  INDEX `fk_inventory_salons_idx` (`id_salon` ASC) VISIBLE,
  INDEX `idx_low_stock` (`quantity` ASC) VISIBLE,
  CONSTRAINT `fk_inventory_products`
    FOREIGN KEY (`id_product`)
    REFERENCES `jx5lkx19j5ly39me`.`products` (`id_product`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_inventory_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`suppliers`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`suppliers` (
  `id_supplier` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `contact_person` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(255) NOT NULL,
  `address` VARCHAR(255) NULL DEFAULT NULL,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_supplier`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`inventory_orders`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`inventory_orders` (
  `id_order` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_supplier` BIGINT UNSIGNED NOT NULL,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `order_date` DATETIME NOT NULL,
  `status` ENUM('pending', 'received', 'cancelled') NOT NULL DEFAULT 'pending',
  `total_amount` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `notes` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_order`),
  INDEX `inventory_orders_id_supplier_foreign` (`id_supplier` ASC) VISIBLE,
  CONSTRAINT `inventory_orders_id_supplier_foreign`
    FOREIGN KEY (`id_supplier`)
    REFERENCES `jx5lkx19j5ly39me`.`suppliers` (`id_supplier`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`invoices`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`invoices` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_number` VARCHAR(255) NOT NULL COMMENT 'Numéro de facture',
  `reservation_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `salon_id` BIGINT UNSIGNED NOT NULL,
  `barber_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL COMMENT 'Sous-total avant taxes',
  `tax_amount` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `discount_amount` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `total_amount` DECIMAL(10,2) NOT NULL COMMENT 'Montant total',
  `currency` VARCHAR(3) NOT NULL DEFAULT 'EUR',
  `status` ENUM('draft', 'issued', 'paid', 'partial', 'overdue', 'cancelled') NOT NULL DEFAULT 'draft',
  `description` TEXT NULL DEFAULT NULL,
  `notes` TEXT NULL DEFAULT NULL,
  `issue_date` DATE NOT NULL,
  `due_date` DATE NULL DEFAULT NULL,
  `paid_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `invoices_invoice_number_unique` (`invoice_number` ASC) VISIBLE,
  INDEX `invoices_reservation_id_foreign` (`reservation_id` ASC) VISIBLE,
  INDEX `invoices_barber_id_foreign` (`barber_id` ASC) VISIBLE,
  INDEX `invoices_salon_id_index` (`salon_id` ASC) VISIBLE,
  INDEX `invoices_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `invoices_status_index` (`status` ASC) VISIBLE,
  INDEX `invoices_issue_date_index` (`issue_date` ASC) VISIBLE,
  CONSTRAINT `invoices_barber_id_foreign`
    FOREIGN KEY (`barber_id`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE SET NULL,
  CONSTRAINT `invoices_reservation_id_foreign`
    FOREIGN KEY (`reservation_id`)
    REFERENCES `jx5lkx19j5ly39me`.`reservations` (`id_reservation`)
    ON DELETE SET NULL,
  CONSTRAINT `invoices_salon_id_foreign`
    FOREIGN KEY (`salon_id`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `invoices_user_id_foreign`
    FOREIGN KEY (`user_id`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`lookbook_posts`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`lookbook_posts` (
  `id_post` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `id_service` BIGINT UNSIGNED NOT NULL,
  `image_url` VARCHAR(255) NOT NULL,
  `title` VARCHAR(100) NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `likes_count` INT NOT NULL DEFAULT '0',
  `is_visible` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_post`),
  INDEX `fk_lookbook_posts_barbers_idx` (`id_barber` ASC) VISIBLE,
  INDEX `fk_lookbook_posts_services_idx` (`id_service` ASC) VISIBLE,
  INDEX `idx_is_visible` (`is_visible` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  CONSTRAINT `fk_lookbook_posts_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_lookbook_posts_services`
    FOREIGN KEY (`id_service`)
    REFERENCES `jx5lkx19j5ly39me`.`services` (`id_service`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`loyalty_points`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`loyalty_points` (
  `id_loyalty` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_client` BIGINT UNSIGNED NOT NULL,
  `id_reservation` BIGINT UNSIGNED NULL DEFAULT NULL,
  `transaction_type` ENUM('earned', 'redeemed', 'expired', 'adjusted') NOT NULL,
  `source_type` ENUM('PURCHASE', 'REFERRAL', 'BIRTHDAY', 'REGISTRATION', 'REVIEW', 'SOCIAL_MEDIA', 'MANUAL_ADJUST', 'LOYALTY_TIER', 'PROMOTION', 'OTHER') NOT NULL,
  `points` INT NOT NULL,
  `current_balance` INT NOT NULL,
  `expires_at` DATE NULL DEFAULT NULL,
  `status` ENUM('active', 'used', 'expired', 'cancelled', 'pending') NOT NULL DEFAULT 'active',
  `notes` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_loyalty`),
  INDEX `fk_loyalty_points_clients_idx` (`id_client` ASC) VISIBLE,
  INDEX `fk_loyalty_points_reservations_idx` (`id_reservation` ASC) VISIBLE,
  INDEX `idx_client_balance` (`id_client` ASC, `current_balance` DESC) VISIBLE,
  INDEX `idx_expires_at` (`expires_at` ASC) VISIBLE,
  CONSTRAINT `fk_loyalty_points_clients`
    FOREIGN KEY (`id_client`)
    REFERENCES `jx5lkx19j5ly39me`.`clients` (`id_clients`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_loyalty_points_reservations`
    FOREIGN KEY (`id_reservation`)
    REFERENCES `jx5lkx19j5ly39me`.`reservations` (`id_reservation`)
    ON DELETE SET NULL
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 3
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`messages`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`messages` (
  `id_message` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_conversation` BIGINT UNSIGNED NOT NULL,
  `sender_id` BIGINT UNSIGNED NOT NULL,
  `content` TEXT NOT NULL,
  `message_type` ENUM('text', 'image', 'document', 'system') NOT NULL DEFAULT 'text',
  `media_url` VARCHAR(512) NULL DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT '0',
  `read_at` TIMESTAMP NULL DEFAULT NULL,
  `delivered_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_message`),
  INDEX `fk_messages_conversations_idx` (`id_conversation` ASC) VISIBLE,
  INDEX `fk_messages_sender_idx` (`sender_id` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  INDEX `idx_is_read` (`is_read` ASC) VISIBLE,
  CONSTRAINT `fk_messages_conversations`
    FOREIGN KEY (`id_conversation`)
    REFERENCES `jx5lkx19j5ly39me`.`conversations` (`id_conversation`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_messages_sender`
    FOREIGN KEY (`sender_id`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`migrations`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`migrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch` INT NOT NULL,
  PRIMARY KEY (`id`))
ENGINE = InnoDB
AUTO_INCREMENT = 48
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`notification_preferences`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`notification_preferences` (
  `id_notification_preference` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `email_enabled` TINYINT(1) NOT NULL DEFAULT '1',
  `email_new_booking` TINYINT(1) NOT NULL DEFAULT '1',
  `email_booking_cancelled` TINYINT(1) NOT NULL DEFAULT '1',
  `email_booking_rescheduled` TINYINT(1) NOT NULL DEFAULT '1',
  `email_reminder_before` TINYINT(1) NOT NULL DEFAULT '1',
  `email_client_message` TINYINT(1) NOT NULL DEFAULT '1',
  `email_promotions` TINYINT(1) NOT NULL DEFAULT '0',
  `sms_enabled` TINYINT(1) NOT NULL DEFAULT '1',
  `sms_new_booking` TINYINT(1) NOT NULL DEFAULT '1',
  `sms_booking_cancelled` TINYINT(1) NOT NULL DEFAULT '1',
  `sms_booking_rescheduled` TINYINT(1) NOT NULL DEFAULT '1',
  `sms_reminder_before` TINYINT(1) NOT NULL DEFAULT '1',
  `sms_client_message` TINYINT(1) NOT NULL DEFAULT '0',
  `sms_promotions` TINYINT(1) NOT NULL DEFAULT '0',
  `push_enabled` TINYINT(1) NOT NULL DEFAULT '1',
  `push_new_booking` TINYINT(1) NOT NULL DEFAULT '1',
  `push_booking_cancelled` TINYINT(1) NOT NULL DEFAULT '1',
  `push_booking_rescheduled` TINYINT(1) NOT NULL DEFAULT '1',
  `push_reminder_before` TINYINT(1) NOT NULL DEFAULT '1',
  `push_client_message` TINYINT(1) NOT NULL DEFAULT '1',
  `push_promotions` TINYINT(1) NOT NULL DEFAULT '1',
  `in_app_enabled` TINYINT(1) NOT NULL DEFAULT '1',
  `in_app_sound_enabled` TINYINT(1) NOT NULL DEFAULT '1',
  `in_app_vibration_enabled` TINYINT(1) NOT NULL DEFAULT '1',
  `quiet_hours_enabled` TINYINT(1) NOT NULL DEFAULT '0',
  `quiet_hours_start_time` TIME NULL DEFAULT NULL,
  `quiet_hours_end_time` TIME NULL DEFAULT NULL,
  `reminder_time_hours` INT NOT NULL DEFAULT '24',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_notification_preference`),
  UNIQUE INDEX `notification_preferences_id_user_unique` (`id_user` ASC) VISIBLE,
  INDEX `notification_preferences_id_user_index` (`id_user` ASC) VISIBLE,
  CONSTRAINT `notification_preferences_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 4
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`notifications`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`notifications` (
  `id_notification` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `body` TEXT NOT NULL,
  `type` ENUM('APPOINTMENT', 'MARKETING', 'SYSTEM', 'MESSAGE', 'REVIEW', 'LOYALTY') NOT NULL,
  `data` JSON NULL DEFAULT NULL,
  `read_at` TIMESTAMP NULL DEFAULT NULL,
  `sent_at` TIMESTAMP NULL DEFAULT NULL,
  `delivered_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_notification`),
  INDEX `fk_notifications_users_idx` (`id_user` ASC) VISIBLE,
  INDEX `idx_is_read` (`read_at` ASC) VISIBLE,
  INDEX `idx_notification_type` (`type` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  CONSTRAINT `fk_notifications_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`opening_hours_exceptions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`opening_hours_exceptions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `salon_id` BIGINT UNSIGNED NOT NULL,
  `date` DATE NOT NULL COMMENT 'Date de l\'exception',
  `type` ENUM('closed', 'holiday', 'special_hours', 'reduced_hours') NOT NULL COMMENT 'Type d\'exception',
  `opening_time` TIME NULL DEFAULT NULL COMMENT 'Heure d\'ouverture (si spéciale)',
  `closing_time` TIME NULL DEFAULT NULL COMMENT 'Heure de fermeture (si spéciale)',
  `reason` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Raison de l\'exception (ex: Vacances, Événement)',
  `description` TEXT NULL DEFAULT NULL,
  `affects_all_staff` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `opening_hours_exceptions_salon_id_date_unique` (`salon_id` ASC, `date` ASC) VISIBLE,
  INDEX `opening_hours_exceptions_salon_id_index` (`salon_id` ASC) VISIBLE,
  INDEX `opening_hours_exceptions_date_index` (`date` ASC) VISIBLE,
  INDEX `opening_hours_exceptions_type_index` (`type` ASC) VISIBLE,
  CONSTRAINT `opening_hours_exceptions_salon_id_foreign`
    FOREIGN KEY (`salon_id`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`order_items`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`order_items` (
  `id_order_item` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_order` BIGINT UNSIGNED NOT NULL,
  `id_product` BIGINT UNSIGNED NOT NULL,
  `quantity` INT NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `total_price` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_order_item`),
  INDEX `id_order` (`id_order` ASC) VISIBLE,
  INDEX `id_product` (`id_product` ASC) VISIBLE,
  CONSTRAINT `order_items_ibfk_1`
    FOREIGN KEY (`id_order`)
    REFERENCES `jx5lkx19j5ly39me`.`inventory_orders` (`id_order`)
    ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2`
    FOREIGN KEY (`id_product`)
    REFERENCES `jx5lkx19j5ly39me`.`products` (`id_product`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`personal_access_tokens`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`personal_access_tokens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` VARCHAR(255) NOT NULL,
  `tokenable_id` BIGINT UNSIGNED NOT NULL,
  `name` TEXT NOT NULL,
  `token` VARCHAR(64) NOT NULL,
  `abilities` TEXT NULL DEFAULT NULL,
  `last_used_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `token` (`token` ASC) VISIBLE,
  INDEX `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type` ASC, `tokenable_id` ASC) VISIBLE,
  INDEX `personal_access_tokens_expires_at_index` (`expires_at` ASC) VISIBLE)
ENGINE = InnoDB
AUTO_INCREMENT = 55
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`portfolios`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`portfolios` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `short_description` TEXT NULL DEFAULT NULL,
  `main_image` VARCHAR(255) NOT NULL,
  `category` VARCHAR(255) NULL DEFAULT NULL,
  `style` VARCHAR(255) NULL DEFAULT NULL,
  `hair_type` VARCHAR(255) NULL DEFAULT NULL,
  `service_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `client_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `duration_minutes` INT NULL DEFAULT NULL,
  `is_public` TINYINT(1) NOT NULL DEFAULT '1',
  `in_lookbook` TINYINT(1) NOT NULL DEFAULT '0',
  `views_count` INT NOT NULL DEFAULT '0',
  `likes_count` INT NOT NULL DEFAULT '0',
  `saves_count` INT NOT NULL DEFAULT '0',
  `shares_count` INT NOT NULL DEFAULT '0',
  `average_rating` DOUBLE NOT NULL DEFAULT '0',
  `published_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `portfolios_service_id_foreign` (`service_id` ASC) VISIBLE,
  INDEX `portfolios_client_id_foreign` (`client_id` ASC) VISIBLE,
  INDEX `portfolios_id_barber_index` (`id_barber` ASC) VISIBLE,
  INDEX `portfolios_category_index` (`category` ASC) VISIBLE,
  INDEX `portfolios_is_public_index` (`is_public` ASC) VISIBLE,
  INDEX `portfolios_published_at_index` (`published_at` ASC) VISIBLE,
  CONSTRAINT `portfolios_client_id_foreign`
    FOREIGN KEY (`client_id`)
    REFERENCES `jx5lkx19j5ly39me`.`clients` (`id_clients`)
    ON DELETE SET NULL,
  CONSTRAINT `portfolios_id_barber_foreign`
    FOREIGN KEY (`id_barber`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE CASCADE,
  CONSTRAINT `portfolios_service_id_foreign`
    FOREIGN KEY (`service_id`)
    REFERENCES `jx5lkx19j5ly39me`.`services` (`id_service`)
    ON DELETE SET NULL)
ENGINE = InnoDB
AUTO_INCREMENT = 12
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`portfolio_images`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`portfolio_images` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` BIGINT UNSIGNED NOT NULL,
  `image_url` VARCHAR(255) NOT NULL,
  `public_id` VARCHAR(255) NULL DEFAULT NULL,
  `thumbnail_url` VARCHAR(255) NULL DEFAULT NULL,
  `medium_url` VARCHAR(255) NULL DEFAULT NULL,
  `width` INT NULL DEFAULT NULL,
  `height` INT NULL DEFAULT NULL,
  `size` INT NULL DEFAULT NULL,
  `format` VARCHAR(10) NULL DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `portfolio_images_portfolio_id_foreign` (`portfolio_id` ASC) VISIBLE,
  CONSTRAINT `portfolio_images_portfolio_id_foreign`
    FOREIGN KEY (`portfolio_id`)
    REFERENCES `jx5lkx19j5ly39me`.`portfolios` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 10
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`portfolio_likes`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`portfolio_likes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` BIGINT UNSIGNED NOT NULL,
  `id_user` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `portfolio_likes_portfolio_id_id_user_unique` (`portfolio_id` ASC, `id_user` ASC) VISIBLE,
  INDEX `portfolio_likes_portfolio_id_index` (`portfolio_id` ASC) VISIBLE,
  INDEX `portfolio_likes_id_user_index` (`id_user` ASC) VISIBLE,
  CONSTRAINT `portfolio_likes_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE,
  CONSTRAINT `portfolio_likes_portfolio_id_foreign`
    FOREIGN KEY (`portfolio_id`)
    REFERENCES `jx5lkx19j5ly39me`.`portfolios` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`portfolio_products`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`portfolio_products` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` BIGINT UNSIGNED NOT NULL,
  `product_name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `portfolio_products_portfolio_id_foreign` (`portfolio_id` ASC) VISIBLE,
  CONSTRAINT `portfolio_products_portfolio_id_foreign`
    FOREIGN KEY (`portfolio_id`)
    REFERENCES `jx5lkx19j5ly39me`.`portfolios` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 12
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`portfolio_saves`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`portfolio_saves` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` BIGINT UNSIGNED NOT NULL,
  `id_user` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `portfolio_saves_portfolio_id_id_user_unique` (`portfolio_id` ASC, `id_user` ASC) VISIBLE,
  INDEX `portfolio_saves_portfolio_id_index` (`portfolio_id` ASC) VISIBLE,
  INDEX `portfolio_saves_id_user_index` (`id_user` ASC) VISIBLE,
  CONSTRAINT `portfolio_saves_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE,
  CONSTRAINT `portfolio_saves_portfolio_id_foreign`
    FOREIGN KEY (`portfolio_id`)
    REFERENCES `jx5lkx19j5ly39me`.`portfolios` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`portfolio_style_categories`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`portfolio_style_categories` (
  `id` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `icon` VARCHAR(255) NOT NULL,
  `color` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`portfolio_tags`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`portfolio_tags` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` BIGINT UNSIGNED NOT NULL,
  `tag_name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `portfolio_tags_portfolio_id_foreign` (`portfolio_id` ASC) VISIBLE,
  CONSTRAINT `portfolio_tags_portfolio_id_foreign`
    FOREIGN KEY (`portfolio_id`)
    REFERENCES `jx5lkx19j5ly39me`.`portfolios` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 23
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`portfolio_techniques`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`portfolio_techniques` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` BIGINT UNSIGNED NOT NULL,
  `technique_name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `portfolio_techniques_portfolio_id_foreign` (`portfolio_id` ASC) VISIBLE,
  CONSTRAINT `portfolio_techniques_portfolio_id_foreign`
    FOREIGN KEY (`portfolio_id`)
    REFERENCES `jx5lkx19j5ly39me`.`portfolios` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 12
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`portfolio_tools`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`portfolio_tools` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` BIGINT UNSIGNED NOT NULL,
  `tool_name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `portfolio_tools_portfolio_id_foreign` (`portfolio_id` ASC) VISIBLE,
  CONSTRAINT `portfolio_tools_portfolio_id_foreign`
    FOREIGN KEY (`portfolio_id`)
    REFERENCES `jx5lkx19j5ly39me`.`portfolios` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`pre_registrations`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`pre_registrations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `pre_registrations_email_unique` (`email` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`referrals`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`referrals` (
  `id_referral` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `referrer_id` BIGINT UNSIGNED NOT NULL COMMENT 'Client qui parraine',
  `referred_id` BIGINT UNSIGNED NOT NULL COMMENT 'Client parrainé',
  `referral_code_used` VARCHAR(50) NOT NULL,
  `status` ENUM('PENDING', 'COMPLETED', 'EXPIRED', 'CANCELLED') NOT NULL DEFAULT 'PENDING',
  `reward_type` ENUM('POINTS', 'DISCOUNT', 'CREDIT') NOT NULL DEFAULT 'POINTS',
  `referrer_reward` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Récompense pour le parrain',
  `referred_reward` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Récompense pour le parrainé',
  `referrer_points_awarded` INT NULL DEFAULT '0',
  `referred_points_awarded` INT NULL DEFAULT '0',
  `conditions_met` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Conditions requises remplies (ex: première visite)',
  `completed_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_referral`),
  UNIQUE INDEX `uq_referred_client` (`referred_id` ASC) VISIBLE,
  INDEX `fk_referrals_referrer_idx` (`referrer_id` ASC) VISIBLE,
  INDEX `fk_referrals_referred_idx` (`referred_id` ASC) VISIBLE,
  INDEX `idx_status` (`status` ASC) VISIBLE,
  INDEX `idx_referral_code` (`referral_code_used` ASC) VISIBLE,
  CONSTRAINT `fk_referrals_referred`
    FOREIGN KEY (`referred_id`)
    REFERENCES `jx5lkx19j5ly39me`.`clients` (`id_clients`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_referrals_referrer`
    FOREIGN KEY (`referrer_id`)
    REFERENCES `jx5lkx19j5ly39me`.`clients` (`id_clients`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`reservation_products`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`reservation_products` (
  `id_reservation_product` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_product` BIGINT UNSIGNED NOT NULL,
  `id_res_service` BIGINT UNSIGNED NOT NULL,
  `quantity` INT NOT NULL DEFAULT '1',
  `unit_price` DECIMAL(8,2) NOT NULL,
  `total_price` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_reservation_product`),
  INDEX `fk_reservation_products_products_idx` (`id_product` ASC) VISIBLE,
  INDEX `fk_reservation_products_reservation_services_idx` (`id_res_service` ASC) VISIBLE,
  CONSTRAINT `fk_reservation_products_products`
    FOREIGN KEY (`id_product`)
    REFERENCES `jx5lkx19j5ly39me`.`products` (`id_product`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reservation_products_reservation_services`
    FOREIGN KEY (`id_res_service`)
    REFERENCES `jx5lkx19j5ly39me`.`reservation_service_items` (`id_res_service`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`reviews`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`reviews` (
  `id_review` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_reservation` BIGINT UNSIGNED NOT NULL,
  `id_client` BIGINT UNSIGNED NOT NULL,
  `id_barber` BIGINT UNSIGNED NULL DEFAULT NULL,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL,
  `service_rating` TINYINT UNSIGNED NULL DEFAULT NULL,
  `cleanliness_rating` TINYINT UNSIGNED NULL DEFAULT NULL,
  `ambiance_rating` TINYINT UNSIGNED NULL DEFAULT NULL,
  `staff_rating` TINYINT UNSIGNED NULL DEFAULT NULL,
  `comment` TEXT NULL DEFAULT NULL,
  `staff_reply` TEXT NULL DEFAULT NULL,
  `reply_at` TIMESTAMP NULL DEFAULT NULL,
  `is_verified` TINYINT(1) NOT NULL DEFAULT '1',
  `helpful_count` INT NOT NULL DEFAULT '0',
  `report_count` INT NOT NULL DEFAULT '0',
  `is_visible` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_review`),
  UNIQUE INDEX `uq_reservation_review` (`id_reservation` ASC) VISIBLE,
  INDEX `fk_reviews_reservations_idx` (`id_reservation` ASC) VISIBLE,
  INDEX `fk_reviews_clients_idx` (`id_client` ASC) VISIBLE,
  INDEX `fk_reviews_salons_idx` (`id_salon` ASC) VISIBLE,
  INDEX `fk_reviews_barbers_idx` (`id_barber` ASC) VISIBLE,
  INDEX `idx_rating` (`rating` DESC) VISIBLE,
  INDEX `idx_is_visible` (`is_visible` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  CONSTRAINT `fk_reviews_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE SET NULL
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_clients`
    FOREIGN KEY (`id_client`)
    REFERENCES `jx5lkx19j5ly39me`.`clients` (`id_clients`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_reservations`
    FOREIGN KEY (`id_reservation`)
    REFERENCES `jx5lkx19j5ly39me`.`reservations` (`id_reservation`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`review_photos`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`review_photos` (
  `id_photo` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_review` BIGINT UNSIGNED NOT NULL,
  `photo_url` VARCHAR(512) NOT NULL,
  `display_order` INT NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_photo`),
  INDEX `fk_review_photos_reviews_idx` (`id_review` ASC) VISIBLE,
  INDEX `idx_display_order` (`id_review` ASC, `display_order` ASC) VISIBLE,
  CONSTRAINT `fk_review_photos_reviews`
    FOREIGN KEY (`id_review`)
    REFERENCES `jx5lkx19j5ly39me`.`reviews` (`id_review`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`roles`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`roles` (
  `id_role` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL COMMENT 'Nom du rôle (admin, salon_owner, barber, client)',
  `slug` VARCHAR(255) NOT NULL COMMENT 'Slug pour identification en code',
  `description` TEXT NULL DEFAULT NULL COMMENT 'Description du rôle',
  `permissions` JSON NULL DEFAULT NULL COMMENT 'Permissions associées en JSON',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_role`),
  UNIQUE INDEX `roles_name_unique` (`name` ASC) VISIBLE,
  UNIQUE INDEX `roles_slug_unique` (`slug` ASC) VISIBLE,
  INDEX `roles_name_index` (`name` ASC) VISIBLE,
  INDEX `roles_slug_index` (`slug` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`role_user`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`role_user` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `role_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `role_user_user_id_role_id_unique` (`user_id` ASC, `role_id` ASC) VISIBLE,
  INDEX `role_user_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `role_user_role_id_index` (`role_id` ASC) VISIBLE,
  CONSTRAINT `role_user_role_id_foreign`
    FOREIGN KEY (`role_id`)
    REFERENCES `jx5lkx19j5ly39me`.`roles` (`id_role`)
    ON DELETE CASCADE,
  CONSTRAINT `role_user_user_id_foreign`
    FOREIGN KEY (`user_id`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`salon_availabilities`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`salon_availabilities` (
  `id_salon_availability` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `day_of_week` TINYINT UNSIGNED NOT NULL COMMENT '0=Sunday, 1=Monday, ..., 6=Saturday',
  `opening_time` TIME NOT NULL,
  `closing_time` TIME NOT NULL,
  `is_closed` TINYINT(1) NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_salon_availability`),
  UNIQUE INDEX `uq_salon_day` (`id_salon` ASC, `day_of_week` ASC) VISIBLE,
  INDEX `fk_salon_availabilities_salons_idx` (`id_salon` ASC) VISIBLE,
  CONSTRAINT `fk_salon_availabilities_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 43
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`salon_closures`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`salon_closures` (
  `id_closure` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `closure_date` DATE NOT NULL,
  `start_time` TIME NULL DEFAULT NULL,
  `end_time` TIME NULL DEFAULT NULL,
  `reason` ENUM('holiday', 'maintenance', 'private_event', 'emergency', 'other') NOT NULL,
  `description` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_closure`),
  UNIQUE INDEX `uq_salon_date` (`id_salon` ASC, `closure_date` ASC) VISIBLE,
  INDEX `fk_salon_closures_salons_idx` (`id_salon` ASC) VISIBLE,
  CONSTRAINT `fk_salon_closures_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 36
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`salon_images`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`salon_images` (
  `id_salon_image` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `image_url` VARCHAR(500) NOT NULL,
  `public_id` VARCHAR(255) NOT NULL,
  `alt_text` VARCHAR(255) NULL DEFAULT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `display_order` INT NOT NULL DEFAULT '0',
  `is_logo` TINYINT(1) NOT NULL DEFAULT '0',
  `is_cover` TINYINT(1) NOT NULL DEFAULT '0',
  `view_count` INT NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_salon_image`),
  UNIQUE INDEX `salon_images_public_id_unique` (`public_id` ASC) VISIBLE,
  INDEX `salon_images_id_salon_index` (`id_salon` ASC) VISIBLE,
  INDEX `salon_images_display_order_index` (`display_order` ASC) VISIBLE,
  CONSTRAINT `salon_images_id_salon_foreign`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 16
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`salon_staff`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`salon_staff` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `salon_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `role` ENUM('manager', 'barber', 'receptionist', 'accountant', 'admin') NOT NULL COMMENT 'Rôle du personnel dans le salon',
  `status` ENUM('active', 'inactive', 'on_leave', 'terminated') NOT NULL DEFAULT 'active',
  `start_date` DATE NOT NULL COMMENT 'Date d\'embauche',
  `end_date` DATE NULL DEFAULT NULL COMMENT 'Date de fin (si applicable)',
  `commission_percentage` DECIMAL(5,2) NULL DEFAULT NULL COMMENT 'Pourcentage de commission',
  `fixed_salary` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Salaire fixe',
  `notes` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `salon_staff_salon_id_user_id_unique` (`salon_id` ASC, `user_id` ASC) VISIBLE,
  INDEX `salon_staff_salon_id_index` (`salon_id` ASC) VISIBLE,
  INDEX `salon_staff_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `salon_staff_role_index` (`role` ASC) VISIBLE,
  INDEX `salon_staff_status_index` (`status` ASC) VISIBLE,
  CONSTRAINT `salon_staff_salon_id_foreign`
    FOREIGN KEY (`salon_id`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `salon_staff_user_id_foreign`
    FOREIGN KEY (`user_id`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`salon_status_history`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`salon_status_history` (
  `id_status_history` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `old_status` ENUM('PENDING', 'APPROVED', 'REJECTED', 'SUSPENDED') NULL DEFAULT NULL,
  `new_status` ENUM('PENDING', 'APPROVED', 'REJECTED', 'SUSPENDED') NOT NULL,
  `reason` TEXT NULL DEFAULT NULL,
  `changed_by_id_user` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_status_history`),
  UNIQUE INDEX `id_status_history_UNIQUE` (`id_status_history` ASC) VISIBLE,
  INDEX `fk_salon_status_history_salons_idx` (`id_salon` ASC) VISIBLE,
  INDEX `fk_salon_status_history_users_idx` (`changed_by_id_user` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  CONSTRAINT `fk_salon_status_history_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_salon_status_history_users`
    FOREIGN KEY (`changed_by_id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`scheduled_reminders`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`scheduled_reminders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_reservation` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to reservation',
  `id_user` BIGINT UNSIGNED NOT NULL COMMENT 'User to receive reminder',
  `reminder_type` ENUM('sms', 'email', 'push_notification', 'in_app') NOT NULL COMMENT 'Type of reminder',
  `trigger_type` ENUM('fixed_time', 'before_appointment', 'custom') NOT NULL DEFAULT 'before_appointment' COMMENT 'When reminder is triggered',
  `minutes_before` INT NULL DEFAULT NULL COMMENT 'Minutes before appointment',
  `scheduled_at` TIMESTAMP NOT NULL COMMENT 'When reminder should be sent',
  `sent_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'When reminder was actually sent',
  `status` ENUM('pending', 'sent', 'failed', 'skipped', 'cancelled') NOT NULL DEFAULT 'pending',
  `subject` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Reminder subject',
  `message` TEXT NULL DEFAULT NULL COMMENT 'Reminder message content',
  `metadata` JSON NULL DEFAULT NULL COMMENT 'Additional metadata about reminder',
  `retry_count` INT NOT NULL DEFAULT '0' COMMENT 'Number of retry attempts',
  `error_message` TEXT NULL DEFAULT NULL COMMENT 'Error message if failed',
  `notes` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `scheduled_reminders_id_user_foreign` (`id_user` ASC) VISIBLE,
  INDEX `scheduled_reminders_id_reservation_reminder_type_index` (`id_reservation` ASC, `reminder_type` ASC) VISIBLE,
  INDEX `scheduled_reminders_status_scheduled_at_index` (`status` ASC, `scheduled_at` ASC) VISIBLE,
  INDEX `scheduled_reminders_created_at_index` (`created_at` ASC) VISIBLE,
  INDEX `scheduled_reminders_reminder_type_index` (`reminder_type` ASC) VISIBLE,
  INDEX `scheduled_reminders_scheduled_at_index` (`scheduled_at` ASC) VISIBLE,
  INDEX `scheduled_reminders_status_index` (`status` ASC) VISIBLE,
  CONSTRAINT `scheduled_reminders_id_reservation_foreign`
    FOREIGN KEY (`id_reservation`)
    REFERENCES `jx5lkx19j5ly39me`.`reservations` (`id_reservation`)
    ON DELETE CASCADE,
  CONSTRAINT `scheduled_reminders_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`security_settings`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`security_settings` (
  `id_security_setting` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `two_factor_enabled` TINYINT(1) NOT NULL DEFAULT '0',
  `two_factor_method` ENUM('sms', 'email', 'app') NOT NULL DEFAULT 'email',
  `two_factor_secret` VARCHAR(255) NULL DEFAULT NULL,
  `login_notifications` TINYINT(1) NOT NULL DEFAULT '1',
  `profile_public` TINYINT(1) NOT NULL DEFAULT '0',
  `show_phone` TINYINT(1) NOT NULL DEFAULT '0',
  `show_email` TINYINT(1) NOT NULL DEFAULT '0',
  `last_2fa_verification` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_security_setting`),
  UNIQUE INDEX `security_settings_id_user_unique` (`id_user` ASC) VISIBLE,
  CONSTRAINT `security_settings_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 4
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`service_features`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`service_features` (
  `id_feature` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` BIGINT UNSIGNED NOT NULL,
  `feature_name` VARCHAR(255) NOT NULL COMMENT 'Nom de la fonctionnalité (ex: includes_styling, hot_towel, etc)',
  `feature_value` TEXT NULL DEFAULT NULL COMMENT 'Valeur de la fonctionnalité',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_feature`),
  INDEX `service_features_service_id_index` (`service_id` ASC) VISIBLE,
  INDEX `service_features_feature_name_index` (`feature_name` ASC) VISIBLE,
  CONSTRAINT `service_features_service_id_foreign`
    FOREIGN KEY (`service_id`)
    REFERENCES `jx5lkx19j5ly39me`.`services` (`id_service`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`service_packages`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`service_packages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to salon',
  `name` VARCHAR(255) NOT NULL COMMENT 'Package name',
  `description` TEXT NULL DEFAULT NULL COMMENT 'Package description',
  `price` DECIMAL(10,2) NOT NULL COMMENT 'Package price',
  `regular_price` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Regular price without discount',
  `discount_percentage` DECIMAL(5,2) NOT NULL DEFAULT '0.00' COMMENT 'Discount percentage',
  `total_duration_minutes` INT NOT NULL DEFAULT '0' COMMENT 'Total duration of all services in minutes',
  `service_count` INT NOT NULL DEFAULT '0' COMMENT 'Number of services in package',
  `service_ids` JSON NULL DEFAULT NULL COMMENT 'Array of included service IDs',
  `service_variants` JSON NULL DEFAULT NULL COMMENT 'Service variant specifications',
  `validity_days` INT NULL DEFAULT NULL COMMENT 'How many days the package is valid for',
  `max_bookings_per_month` INT NULL DEFAULT NULL COMMENT 'Maximum bookings per month',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `is_seasonal` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Is this a seasonal package',
  `season_start` DATE NULL DEFAULT NULL COMMENT 'Season start date',
  `season_end` DATE NULL DEFAULT NULL COMMENT 'Season end date',
  `popularity_score` INT NOT NULL DEFAULT '0' COMMENT 'Popularity ranking',
  `notes` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `service_packages_id_salon_is_active_index` (`id_salon` ASC, `is_active` ASC) VISIBLE,
  INDEX `service_packages_is_seasonal_season_start_season_end_index` (`is_seasonal` ASC, `season_start` ASC, `season_end` ASC) VISIBLE,
  INDEX `service_packages_popularity_score_index` (`popularity_score` ASC) VISIBLE,
  INDEX `service_packages_created_at_index` (`created_at` ASC) VISIBLE,
  INDEX `service_packages_name_index` (`name` ASC) VISIBLE,
  INDEX `service_packages_is_active_index` (`is_active` ASC) VISIBLE,
  CONSTRAINT `service_packages_id_salon_foreign`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`service_price_history`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`service_price_history` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_service` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to service',
  `id_salon` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to salon',
  `old_price` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Previous price',
  `new_price` DECIMAL(10,2) NOT NULL COMMENT 'New price',
  `percentage_change` DECIMAL(5,2) NULL DEFAULT NULL COMMENT 'Percentage change from old to new price',
  `changed_by` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'User who made the change',
  `change_reason` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Reason for price change',
  `notes` TEXT NULL DEFAULT NULL COMMENT 'Additional notes about the change',
  `effective_date` TIMESTAMP NOT NULL COMMENT 'When the price change is/was effective',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'When the record was created',
  PRIMARY KEY (`id`),
  INDEX `service_price_history_changed_by_foreign` (`changed_by` ASC) VISIBLE,
  INDEX `service_price_history_id_service_effective_date_index` (`id_service` ASC, `effective_date` ASC) VISIBLE,
  INDEX `service_price_history_id_salon_effective_date_index` (`id_salon` ASC, `effective_date` ASC) VISIBLE,
  INDEX `service_price_history_created_at_index` (`created_at` ASC) VISIBLE,
  INDEX `service_price_history_effective_date_index` (`effective_date` ASC) VISIBLE,
  CONSTRAINT `service_price_history_changed_by_foreign`
    FOREIGN KEY (`changed_by`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE SET NULL,
  CONSTRAINT `service_price_history_id_salon_foreign`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `service_price_history_id_service_foreign`
    FOREIGN KEY (`id_service`)
    REFERENCES `jx5lkx19j5ly39me`.`services` (`id_service`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`service_variants`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`service_variants` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(255) NOT NULL COMMENT 'Nom de la variante (ex: Coupe seule, Coupe + Barbe)',
  `description` TEXT NULL DEFAULT NULL,
  `price` DECIMAL(10,2) NOT NULL COMMENT 'Prix de la variante',
  `duration_minutes` INT NOT NULL COMMENT 'Durée en minutes',
  `display_order` INT NOT NULL DEFAULT '0',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `service_variants_service_id_index` (`service_id` ASC) VISIBLE,
  INDEX `service_variants_is_active_index` (`is_active` ASC) VISIBLE,
  CONSTRAINT `service_variants_service_id_foreign`
    FOREIGN KEY (`service_id`)
    REFERENCES `jx5lkx19j5ly39me`.`services` (`id_service`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`sessions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` TEXT NULL DEFAULT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `sessions_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `sessions_last_activity_index` (`last_activity` ASC) VISIBLE,
  CONSTRAINT `sessions_user_id_foreign`
    FOREIGN KEY (`user_id`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE SET NULL)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`stock_movements`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`stock_movements` (
  `id_movement` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_inventory` BIGINT UNSIGNED NOT NULL,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `quantity_change` INT NOT NULL,
  `movement_type` ENUM('SALE', 'RESTOCK', 'EXPIRED', 'DAMAGED', 'INTERNAL_USE', 'ADJUSTMENT') NOT NULL,
  `reference_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `reference_type` VARCHAR(50) NULL DEFAULT NULL,
  `notes` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_movement`),
  UNIQUE INDEX `id_movement_UNIQUE` (`id_movement` ASC) VISIBLE,
  INDEX `fk_stock_movements_inventory_idx` (`id_inventory` ASC) VISIBLE,
  INDEX `fk_stock_movements_users_idx` (`id_user` ASC) VISIBLE,
  INDEX `idx_movement_type` (`movement_type` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  CONSTRAINT `fk_stock_movements_inventory`
    FOREIGN KEY (`id_inventory`)
    REFERENCES `jx5lkx19j5ly39me`.`inventory` (`id_inventory`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_stock_movements_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`stock_reports`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`stock_reports` (
  `id_report` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_product` BIGINT UNSIGNED NOT NULL,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `id_reported_by` BIGINT UNSIGNED NOT NULL,
  `reason` VARCHAR(255) NOT NULL,
  `status` ENUM('active', 'resolved') NOT NULL DEFAULT 'active',
  `reported_at` DATETIME NOT NULL,
  `resolved_at` DATETIME NULL DEFAULT NULL,
  `notes` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_report`),
  INDEX `id_product` (`id_product` ASC) VISIBLE,
  INDEX `id_salon` (`id_salon` ASC) VISIBLE,
  INDEX `id_reported_by` (`id_reported_by` ASC) VISIBLE,
  CONSTRAINT `stock_reports_ibfk_1`
    FOREIGN KEY (`id_product`)
    REFERENCES `jx5lkx19j5ly39me`.`products` (`id_product`)
    ON DELETE CASCADE,
  CONSTRAINT `stock_reports_ibfk_2`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `stock_reports_ibfk_3`
    FOREIGN KEY (`id_reported_by`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`subscriptions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`subscriptions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `salon_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `plan_name` VARCHAR(255) NOT NULL COMMENT 'Nom du plan (Basic, Pro, Premium, etc.)',
  `billing_cycle` ENUM('monthly', 'quarterly', 'yearly') NOT NULL DEFAULT 'monthly',
  `amount` DECIMAL(10,2) NOT NULL COMMENT 'Montant par cycle',
  `currency` VARCHAR(3) NOT NULL DEFAULT 'EUR',
  `status` ENUM('active', 'inactive', 'paused', 'cancelled', 'expired') NOT NULL DEFAULT 'active',
  `start_date` DATE NOT NULL,
  `end_date` DATE NULL DEFAULT NULL,
  `next_billing_date` TIMESTAMP NULL DEFAULT NULL,
  `cancelled_at` TIMESTAMP NULL DEFAULT NULL,
  `features` TEXT NULL DEFAULT NULL COMMENT 'Features JSON',
  `notes` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `subscriptions_salon_id_index` (`salon_id` ASC) VISIBLE,
  INDEX `subscriptions_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `subscriptions_status_index` (`status` ASC) VISIBLE,
  INDEX `subscriptions_next_billing_date_index` (`next_billing_date` ASC) VISIBLE,
  CONSTRAINT `subscriptions_salon_id_foreign`
    FOREIGN KEY (`salon_id`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `subscriptions_user_id_foreign`
    FOREIGN KEY (`user_id`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`system_logs`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`system_logs` (
  `id_log` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NULL DEFAULT NULL,
  `action_type` VARCHAR(255) NULL DEFAULT NULL,
  `table_name` VARCHAR(50) NULL DEFAULT NULL,
  `record_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `old_value` JSON NULL DEFAULT NULL,
  `new_value` JSON NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_log`),
  INDEX `fk_system_logs_users_idx` (`id_user` ASC) VISIBLE,
  INDEX `idx_action_type` (`action_type` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  INDEX `idx_table_record` (`table_name` ASC, `record_id` ASC) VISIBLE,
  CONSTRAINT `fk_system_logs_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE SET NULL
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 166
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`user_consents`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`user_consents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL COMMENT 'User who gave/revoked consent',
  `id_salon` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Salon context (if applicable)',
  `consent_type` VARCHAR(255) NOT NULL COMMENT 'Type: marketing, analytics, cookies, data_processing, third_party, sms, email, push_notifications',
  `consent_description` TEXT NULL DEFAULT NULL COMMENT 'Description of what consent covers',
  `status` ENUM('accepted', 'declined', 'revoked', 'pending') NOT NULL DEFAULT 'pending',
  `consent_date` TIMESTAMP NULL DEFAULT NULL COMMENT 'When consent was given/declined',
  `revoked_date` TIMESTAMP NULL DEFAULT NULL COMMENT 'When consent was revoked (if applicable)',
  `version` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Version of terms/policy consented to (for audit trail)',
  `ip_address` VARCHAR(255) NULL DEFAULT NULL COMMENT 'IP address when consent was given',
  `user_agent` TEXT NULL DEFAULT NULL COMMENT 'User agent when consent was given',
  `channel` VARCHAR(255) NOT NULL DEFAULT 'mobile_app' COMMENT 'Channel: mobile_app, web, email, in_person, sms',
  `revocation_reason` TEXT NULL DEFAULT NULL COMMENT 'Reason for revocation if applicable',
  `is_explicit` TINYINT(1) NOT NULL DEFAULT '1' COMMENT 'Whether this was explicit consent or inferred',
  `metadata` JSON NULL DEFAULT NULL COMMENT 'Additional metadata (e.g., campaign source, device info)',
  `notes` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `unique_user_salon_consent` (`id_user` ASC, `id_salon` ASC, `consent_type` ASC) VISIBLE,
  INDEX `user_consents_id_salon_foreign` (`id_salon` ASC) VISIBLE,
  INDEX `user_consents_id_user_consent_type_index` (`id_user` ASC, `consent_type` ASC) VISIBLE,
  INDEX `user_consents_id_user_status_index` (`id_user` ASC, `status` ASC) VISIBLE,
  INDEX `user_consents_consent_type_status_index` (`consent_type` ASC, `status` ASC) VISIBLE,
  INDEX `user_consents_consent_date_index` (`consent_date` ASC) VISIBLE,
  INDEX `user_consents_revoked_date_index` (`revoked_date` ASC) VISIBLE,
  INDEX `user_consents_consent_type_index` (`consent_type` ASC) VISIBLE,
  INDEX `user_consents_status_index` (`status` ASC) VISIBLE,
  CONSTRAINT `user_consents_id_salon_foreign`
    FOREIGN KEY (`id_salon`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE SET NULL,
  CONSTRAINT `user_consents_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`user_devices`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`user_devices` (
  `id_device` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `expo_push_token` VARCHAR(255) NULL DEFAULT NULL,
  `device_type` ENUM('ios', 'android', 'web') NULL DEFAULT NULL,
  `device_id` VARCHAR(255) NULL DEFAULT NULL,
  `last_active` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_device`),
  UNIQUE INDEX `id_device_UNIQUE` (`id_device` ASC) VISIBLE,
  UNIQUE INDEX `uq_user_device` (`id_user` ASC, `device_id` ASC) VISIBLE,
  INDEX `fk_user_devices_users_idx` (`id_user` ASC) VISIBLE,
  CONSTRAINT `fk_user_devices_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 9
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`user_external_accounts`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`user_external_accounts` (
  `id_account` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `provider` ENUM('google', 'outlook', 'apple') NOT NULL,
  `external_email` VARCHAR(255) NOT NULL,
  `access_token` TEXT NOT NULL,
  `refresh_token` TEXT NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `scope` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_account`),
  UNIQUE INDEX `uq_user_provider` (`id_user` ASC, `provider` ASC) VISIBLE,
  INDEX `fk_external_accounts_users_idx` (`id_user` ASC) VISIBLE,
  INDEX `idx_provider` (`provider` ASC) VISIBLE,
  CONSTRAINT `fk_external_accounts_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`user_favorites`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`user_favorites` (
  `id_favorite` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `salon_id` BIGINT UNSIGNED NOT NULL,
  `category` VARCHAR(255) NULL DEFAULT 'FAVORITE' COMMENT 'FAVORITE, RECENT, RECOMMENDED',
  `notes` TEXT NULL DEFAULT NULL,
  `rating_personal` INT NULL DEFAULT NULL COMMENT '1-5 stars',
  `visit_count` INT NULL DEFAULT '0',
  `last_visited` TIMESTAMP NULL DEFAULT NULL,
  `is_notified` TINYINT(1) NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_favorite`),
  INDEX `user_favorites_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `user_favorites_salon_id_index` (`salon_id` ASC) VISIBLE,
  INDEX `user_favorites_user_id_salon_id_index` (`user_id` ASC, `salon_id` ASC) VISIBLE,
  INDEX `user_favorites_category_index` (`category` ASC) VISIBLE,
  CONSTRAINT `user_favorites_ibfk_1`
    FOREIGN KEY (`user_id`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE,
  CONSTRAINT `user_favorites_ibfk_2`
    FOREIGN KEY (`salon_id`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 3
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_0900_ai_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`user_preferences`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`user_preferences` (
  `id_preference` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `notifications` TINYINT NOT NULL DEFAULT '1',
  `email_updates` TINYINT NOT NULL DEFAULT '1',
  `sms_reminders` TINYINT NOT NULL DEFAULT '1',
  `promotional_offers` TINYINT NOT NULL DEFAULT '0',
  `theme_mode` ENUM('light', 'dark') NOT NULL DEFAULT 'light',
  `timezone` VARCHAR(255) NOT NULL DEFAULT 'Africa/Casablanca',
  `color_scheme` VARCHAR(50) NOT NULL DEFAULT 'blue',
  `date_format` VARCHAR(20) NOT NULL DEFAULT 'DD/MM/YYYY',
  `time_format` ENUM('12h', '24h') NOT NULL DEFAULT '24h',
  `auto_booking_confirmation` TINYINT NOT NULL DEFAULT '0',
  `profile_visibility` ENUM('public', 'private', 'friends') NOT NULL DEFAULT 'public',
  `show_online_status` TINYINT NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_preference`),
  UNIQUE INDEX `user_preferences_id_user_unique` (`id_user` ASC) VISIBLE,
  INDEX `user_preferences_id_user_foreign` (`id_user` ASC) VISIBLE,
  CONSTRAINT `user_preferences_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 4
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`user_recommendations`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`user_recommendations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to user',
  `id_service` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Recommended service',
  `id_barber` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Recommended barber',
  `recommendation_type` VARCHAR(255) NOT NULL COMMENT 'Type: based_on_history, popular, trending, personalized',
  `reason` TEXT NULL DEFAULT NULL COMMENT 'Why this recommendation was made',
  `score` DECIMAL(5,2) NOT NULL DEFAULT '0.00' COMMENT 'Recommendation confidence score 0-100',
  `click_count` INT NOT NULL DEFAULT '0' COMMENT 'Number of times user clicked',
  `impression_count` INT NOT NULL DEFAULT '0' COMMENT 'Number of times shown to user',
  `clicked_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'When user clicked',
  `expires_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'When recommendation expires',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `user_recommendations_id_service_foreign` (`id_service` ASC) VISIBLE,
  INDEX `user_recommendations_id_barber_foreign` (`id_barber` ASC) VISIBLE,
  INDEX `user_recommendations_id_user_recommendation_type_index` (`id_user` ASC, `recommendation_type` ASC) VISIBLE,
  INDEX `user_recommendations_score_index` (`score` ASC) VISIBLE,
  INDEX `user_recommendations_created_at_index` (`created_at` ASC) VISIBLE,
  INDEX `user_recommendations_recommendation_type_index` (`recommendation_type` ASC) VISIBLE,
  CONSTRAINT `user_recommendations_id_barber_foreign`
    FOREIGN KEY (`id_barber`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE SET NULL,
  CONSTRAINT `user_recommendations_id_service_foreign`
    FOREIGN KEY (`id_service`)
    REFERENCES `jx5lkx19j5ly39me`.`services` (`id_service`)
    ON DELETE SET NULL,
  CONSTRAINT `user_recommendations_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`user_sessions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`user_sessions` (
  `id_session` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `token_hash` VARCHAR(255) NOT NULL,
  `device_name` VARCHAR(255) NULL DEFAULT NULL,
  `browser` VARCHAR(255) NULL DEFAULT NULL,
  `os` VARCHAR(255) NULL DEFAULT NULL,
  `ip_address` VARCHAR(255) NULL DEFAULT NULL,
  `last_activity` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_session`),
  UNIQUE INDEX `user_sessions_token_hash_unique` (`token_hash` ASC) VISIBLE,
  INDEX `user_sessions_id_user_index` (`id_user` ASC) VISIBLE,
  INDEX `user_sessions_token_hash_index` (`token_hash` ASC) VISIBLE,
  CONSTRAINT `user_sessions_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 44
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `jx5lkx19j5ly39me`.`waitlist`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`waitlist` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `salon_id` BIGINT UNSIGNED NOT NULL,
  `barber_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `service_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `preferred_datetime` DATETIME NOT NULL COMMENT 'Horaire préféré souhaité',
  `position` INT NOT NULL COMMENT 'Position dans la liste d\'attente',
  `status` ENUM('waiting', 'notified', 'confirmed', 'cancelled', 'expired') NOT NULL DEFAULT 'waiting',
  `notified_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Expiration de la notification',
  `notes` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `waitlist_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `waitlist_salon_id_index` (`salon_id` ASC) VISIBLE,
  INDEX `waitlist_barber_id_index` (`barber_id` ASC) VISIBLE,
  INDEX `waitlist_service_id_index` (`service_id` ASC) VISIBLE,
  INDEX `waitlist_status_index` (`status` ASC) VISIBLE,
  INDEX `waitlist_preferred_datetime_index` (`preferred_datetime` ASC) VISIBLE,
  CONSTRAINT `waitlist_barber_id_foreign`
    FOREIGN KEY (`barber_id`)
    REFERENCES `jx5lkx19j5ly39me`.`barbers` (`id_barber`)
    ON DELETE SET NULL,
  CONSTRAINT `waitlist_salon_id_foreign`
    FOREIGN KEY (`salon_id`)
    REFERENCES `jx5lkx19j5ly39me`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `waitlist_service_id_foreign`
    FOREIGN KEY (`service_id`)
    REFERENCES `jx5lkx19j5ly39me`.`services` (`id_service`)
    ON DELETE SET NULL,
  CONSTRAINT `waitlist_user_id_foreign`
    FOREIGN KEY (`user_id`)
    REFERENCES `jx5lkx19j5ly39me`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;

USE `khz2t8w7500d3kvr` ;

-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`activity_logs`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`activity_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `log_name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `action` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `subject_type` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `subject_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `causer_type` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `causer_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `properties` JSON NULL DEFAULT NULL,
  `ip_address` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `user_agent` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `status` VARCHAR(50) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_subject` (`subject_type` ASC, `subject_id` ASC) VISIBLE,
  INDEX `idx_causer` (`causer_type` ASC, `causer_id` ASC) VISIBLE,
  INDEX `idx_log_name` (`log_name` ASC) VISIBLE)
ENGINE = InnoDB
AUTO_INCREMENT = 387
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`users`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`users` (
  `id_user` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Date de vérification de l\'email',
  `phone_number` VARCHAR(20) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `phone_verified_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Date de vérification du téléphone',
  `password_hash` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `password_changed_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Date du dernier changement de mot de passe',
  `primary_role` ENUM('client', 'barber', 'salon_owner', 'admin') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'client',
  `name` VARCHAR(100) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `profile_picture_url` VARCHAR(512) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `active_roles` JSON NULL DEFAULT NULL,
  `roles_data` JSON NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `is_deleted` TINYINT(1) NOT NULL DEFAULT '0',
  `language` VARCHAR(5) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'FR',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `last_login` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE INDEX `email_UNIQUE` (`email` ASC) VISIBLE,
  UNIQUE INDEX `phone_number_UNIQUE` (`phone_number` ASC) VISIBLE,
  UNIQUE INDEX `phone_number` (`phone_number` ASC) VISIBLE,
  INDEX `idx_is_active` (`is_active` ASC) VISIBLE,
  INDEX `idx_primary_role` (`primary_role` ASC) VISIBLE,
  INDEX `users_email_verified_at_index` (`email_verified_at` ASC) VISIBLE,
  INDEX `users_phone_verified_at_index` (`phone_verified_at` ASC) VISIBLE)
ENGINE = InnoDB
AUTO_INCREMENT = 9
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`analytics_events`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`analytics_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `event_name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `event_data` JSON NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `user_agent` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_event_name` (`event_name` ASC) VISIBLE,
  INDEX `idx_user_event` (`user_id` ASC, `event_name` ASC) VISIBLE,
  INDEX `idx_created` (`created_at` ASC) VISIBLE,
  CONSTRAINT `fk_analytics_events_users`
    FOREIGN KEY (`user_id`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE SET NULL
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`app_versions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`app_versions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `version` VARCHAR(20) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `platform` ENUM('ios', 'android', 'web') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `build_number` INT NOT NULL,
  `min_supported_version` VARCHAR(20) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `force_update` TINYINT(1) NULL DEFAULT '0',
  `release_notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `download_url` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `is_active` TINYINT(1) NULL DEFAULT '1',
  `released_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `unique_platform_version` (`platform` ASC, `version` ASC) VISIBLE,
  INDEX `idx_platform_active` (`platform` ASC, `is_active` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`audit_logs`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'User who performed the action',
  `table_name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Table where action occurred',
  `record_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'ID of the affected record',
  `action` ENUM('create', 'update', 'delete', 'restore', 'export', 'import') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Type of action performed',
  `old_values` JSON NULL DEFAULT NULL COMMENT 'Previous values of the record',
  `new_values` JSON NULL DEFAULT NULL COMMENT 'New values of the record',
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Human-readable description of changes',
  `ip_address` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'IP address of the user',
  `user_agent` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'User agent string',
  `change_reason` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Reason for the change (if provided)',
  `additional_metadata` JSON NULL DEFAULT NULL COMMENT 'Additional context data',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'When the action occurred',
  PRIMARY KEY (`id`),
  INDEX `audit_logs_table_name_record_id_index` (`table_name` ASC, `record_id` ASC) VISIBLE,
  INDEX `audit_logs_table_name_action_index` (`table_name` ASC, `action` ASC) VISIBLE,
  INDEX `audit_logs_id_user_created_at_index` (`id_user` ASC, `created_at` ASC) VISIBLE,
  INDEX `audit_logs_table_name_index` (`table_name` ASC) VISIBLE,
  INDEX `audit_logs_action_index` (`action` ASC) VISIBLE,
  INDEX `audit_logs_ip_address_index` (`ip_address` ASC) VISIBLE,
  INDEX `audit_logs_created_at_index` (`created_at` ASC) VISIBLE,
  CONSTRAINT `audit_logs_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE SET NULL)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`salon_owners`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`salon_owners` (
  `id_owner` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `business_name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `verified` TINYINT(1) NOT NULL DEFAULT '0',
  `verification_date` TIMESTAMP NULL DEFAULT NULL,
  `tax_id` VARCHAR(100) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `bank_account_info` JSON NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_owner`),
  UNIQUE INDEX `id_owner_UNIQUE` (`id_owner` ASC) VISIBLE,
  UNIQUE INDEX `id_user_UNIQUE` (`id_user` ASC) VISIBLE,
  INDEX `fk_salon_owners_users_idx` (`id_user` ASC) VISIBLE,
  INDEX `idx_verified` (`verified` ASC) VISIBLE,
  CONSTRAINT `fk_salon_owners_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 4
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`salons`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`salons` (
  `id_salon` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_owner` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `logo_url` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `address` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `city` VARCHAR(100) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `postal_code` VARCHAR(20) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `latitude` DECIMAL(10,8) NULL DEFAULT NULL,
  `longitude` DECIMAL(11,8) NULL DEFAULT NULL,
  `phone` VARCHAR(20) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `email` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `timezone` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'Europe/Paris' COMMENT 'Fuseau horaire du salon (ex: Europe/Paris)',
  `booking_lead_time_hours` INT NOT NULL DEFAULT '24' COMMENT 'Délai minimum (heures) avant une réservation',
  `auto_confirm_bookings` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Confirmer automatiquement les réservations',
  `website` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `currency` VARCHAR(3) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'EUR',
  `cancellation_window_hours` INT NOT NULL DEFAULT '24',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `status` ENUM('PENDING', 'APPROVED', 'REJECTED', 'SUSPENDED') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'PENDING',
  `rating` DECIMAL(3,2) NOT NULL DEFAULT '0.00',
  `total_reviews` INT NOT NULL DEFAULT '0',
  `price_range` ENUM('budget', 'mid', 'premium', 'luxury') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT 'mid',
  `capacity` INT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_salon`),
  UNIQUE INDEX `id_salon_UNIQUE` (`id_salon` ASC) VISIBLE,
  INDEX `fk_salons_salon_owners_idx` (`id_owner` ASC) VISIBLE,
  INDEX `idx_status` (`status` ASC) VISIBLE,
  INDEX `idx_city` (`city` ASC) VISIBLE,
  INDEX `idx_location` (`latitude` ASC, `longitude` ASC) VISIBLE,
  INDEX `idx_rating` (`rating` DESC) VISIBLE,
  INDEX `salons_timezone_index` (`timezone` ASC) VISIBLE,
  INDEX `salons_auto_confirm_bookings_index` (`auto_confirm_bookings` ASC) VISIBLE,
  CONSTRAINT `fk_salons_salon_owners`
    FOREIGN KEY (`id_owner`)
    REFERENCES `khz2t8w7500d3kvr`.`salon_owners` (`id_owner`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 8
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`barbers`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`barbers` (
  `id_barber` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `years_of_experience` INT NULL DEFAULT NULL,
  `biography` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `specialization` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `average_rating` DECIMAL(3,2) NOT NULL DEFAULT '0.00',
  `number_of_reviews` INT NOT NULL DEFAULT '0',
  `status` ENUM('active', 'inactive', 'on_leave') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'active',
  `is_owner` TINYINT(1) NOT NULL DEFAULT '0',
  `qr_code_url` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `commission_rate` DECIMAL(5,2) NOT NULL DEFAULT '70.00',
  `max_daily_appointments` INT NOT NULL DEFAULT '10',
  `min_booking_delay_hours` INT NOT NULL DEFAULT '24',
  `walk_in_enabled` TINYINT(1) NOT NULL DEFAULT '0',
  `daily_objective_amount` DECIMAL(10,2) NOT NULL DEFAULT '2000.00' COMMENT 'Daily revenue objective for the barber',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_barber`),
  UNIQUE INDEX `id_barber_UNIQUE` (`id_barber` ASC) VISIBLE,
  UNIQUE INDEX `id_user_UNIQUE` (`id_user` ASC) VISIBLE,
  INDEX `fk_barbers_users_idx` (`id_user` ASC) VISIBLE,
  INDEX `fk_barbers_salons_idx` (`id_salon` ASC) VISIBLE,
  INDEX `idx_status` (`status` ASC) VISIBLE,
  INDEX `idx_salon_status` (`id_salon` ASC, `status` ASC) VISIBLE,
  CONSTRAINT `fk_barbers_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_barbers_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 5
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`barber_availabilities`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`barber_availabilities` (
  `id_barber_availability` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `day_of_week` TINYINT UNSIGNED NOT NULL COMMENT '0=Sunday, 1=Monday, ..., 6=Saturday',
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_barber_availability`),
  UNIQUE INDEX `uq_barber_day` (`id_barber` ASC, `day_of_week` ASC) VISIBLE,
  INDEX `fk_barber_availabilities_barbers_idx` (`id_barber` ASC) VISIBLE,
  CONSTRAINT `fk_barber_availabilities_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 8
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`barber_bank_accounts`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`barber_bank_accounts` (
  `id_account` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `barber_id` BIGINT UNSIGNED NOT NULL,
  `account_holder_name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `bank_name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `account_number` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Numéro de compte chiffré',
  `iban` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'IBAN si applicable',
  `swift_code` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Code SWIFT',
  `account_type` ENUM('checking', 'savings', 'business') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'checking',
  `is_primary` TINYINT(1) NOT NULL DEFAULT '1' COMMENT 'Compte principal pour les virements',
  `is_verified` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Compte vérifié',
  `verified_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_account`),
  INDEX `barber_bank_accounts_barber_id_index` (`barber_id` ASC) VISIBLE,
  INDEX `barber_bank_accounts_is_primary_index` (`is_primary` ASC) VISIBLE,
  CONSTRAINT `barber_bank_accounts_barber_id_foreign`
    FOREIGN KEY (`barber_id`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`payment_methods`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`payment_methods` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Nom du moyen de paiement (Carte, Espèces, etc.)',
  `code` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Code unique (card, cash, check, transfer, etc.)',
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `display_order` INT NOT NULL DEFAULT '0' COMMENT 'Ordre d\'affichage',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `payment_methods_code_unique` (`code` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`clients`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`clients` (
  `id_clients` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NULL DEFAULT NULL,
  `is_guest` TINYINT(1) NOT NULL DEFAULT '0',
  `guest_phone` VARCHAR(20) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `guest_created_at` TIMESTAMP NULL DEFAULT NULL,
  `hair_type` ENUM('straight', 'wavy', 'curly', 'coily', 'kinky') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `beard_type` ENUM('none', 'stubble', 'short', 'medium', 'long') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `preferences` JSON NULL DEFAULT NULL,
  `date_of_birth` DATE NULL DEFAULT NULL,
  `address` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `city` VARCHAR(100) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `country` VARCHAR(100) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `latitude` DECIMAL(10,8) NULL DEFAULT NULL,
  `longitude` DECIMAL(11,8) NULL DEFAULT NULL,
  `total_spent` DECIMAL(12,2) NOT NULL DEFAULT '0.00',
  `is_vip` TINYINT(1) NOT NULL DEFAULT '0',
  `number_of_visits` INT NOT NULL DEFAULT '0',
  `last_visit_date` DATE NULL DEFAULT NULL,
  `referral_code` VARCHAR(50) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `referrals_count` INT NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_clients`),
  UNIQUE INDEX `id_clients_UNIQUE` (`id_clients` ASC) VISIBLE,
  INDEX `fk_clients_users_idx` (`id_user` ASC) VISIBLE,
  INDEX `idx_is_vip` (`is_vip` ASC) VISIBLE,
  INDEX `idx_city` (`city` ASC) VISIBLE,
  INDEX `clients_is_guest_index` (`is_guest` ASC) VISIBLE,
  INDEX `clients_guest_phone_index` (`guest_phone` ASC) VISIBLE,
  CONSTRAINT `fk_clients_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 10
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`reason_codes`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`reason_codes` (
  `id_reason` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `label` VARCHAR(100) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `category` ENUM('CLIENT', 'SALON', 'BARBER', 'SYSTEM') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_reason`),
  UNIQUE INDEX `label_category_UNIQUE` (`label` ASC, `category` ASC) VISIBLE,
  INDEX `idx_category` (`category` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`reservations`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`reservations` (
  `id_reservation` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_client` BIGINT UNSIGNED NOT NULL,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `reservation_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `total_price` DECIMAL(10,2) NOT NULL,
  `deposit_amount` DECIMAL(10,2) NULL DEFAULT '0.00' COMMENT 'Acompte versé',
  `payment_status` ENUM('pending', 'partial', 'paid') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'pending' COMMENT 'Statut de paiement (en attente, partiel, payé)',
  `status` ENUM('PENDING', 'CONFIRMED', 'CANCELLED', 'REJECTED', 'COMPLETED', 'NO_SHOW', 'RESCHEDULED') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'PENDING',
  `id_reason` INT UNSIGNED NULL DEFAULT NULL,
  `status_notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `cancellation_reason` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Raison de l\'annulation',
  `no_show` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Client absent',
  `is_walk_in` TINYINT(1) NOT NULL DEFAULT '0',
  `source` ENUM('mobile_app', 'web', 'phone', 'walk_in') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'mobile_app',
  `google_event_id` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `outlook_event_id` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `apple_event_id` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `external_sync_last_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_reservation`),
  UNIQUE INDEX `id_reservation_UNIQUE` (`id_reservation` ASC) VISIBLE,
  INDEX `fk_reservations_clients_idx` (`id_client` ASC) VISIBLE,
  INDEX `fk_reservations_salons_idx` (`id_salon` ASC) VISIBLE,
  INDEX `fk_reservations_reason_codes_idx` (`id_reason` ASC) VISIBLE,
  INDEX `idx_reservation_datetime` (`reservation_date` ASC, `start_time` ASC) VISIBLE,
  INDEX `idx_status` (`status` ASC) VISIBLE,
  INDEX `reservations_payment_status_index` (`payment_status` ASC) VISIBLE,
  INDEX `reservations_no_show_index` (`no_show` ASC) VISIBLE,
  CONSTRAINT `fk_reservations_clients`
    FOREIGN KEY (`id_client`)
    REFERENCES `khz2t8w7500d3kvr`.`clients` (`id_clients`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reservations_reason_codes`
    FOREIGN KEY (`id_reason`)
    REFERENCES `khz2t8w7500d3kvr`.`reason_codes` (`id_reason`)
    ON DELETE SET NULL
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reservations_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 23
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`payments`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`payments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reservation_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `salon_id` BIGINT UNSIGNED NOT NULL,
  `payment_method_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL COMMENT 'Montant du paiement',
  `currency` VARCHAR(3) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'EUR',
  `status` ENUM('pending', 'completed', 'failed', 'refunded', 'cancelled') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'pending',
  `transaction_id` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'ID de transaction du prestataire',
  `response_data` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Réponse brute du prestataire',
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `paid_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `payments_transaction_id_unique` (`transaction_id` ASC) VISIBLE,
  INDEX `payments_payment_method_id_foreign` (`payment_method_id` ASC) VISIBLE,
  INDEX `payments_reservation_id_index` (`reservation_id` ASC) VISIBLE,
  INDEX `payments_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `payments_salon_id_index` (`salon_id` ASC) VISIBLE,
  INDEX `payments_status_index` (`status` ASC) VISIBLE,
  INDEX `payments_created_at_index` (`created_at` ASC) VISIBLE,
  CONSTRAINT `payments_payment_method_id_foreign`
    FOREIGN KEY (`payment_method_id`)
    REFERENCES `khz2t8w7500d3kvr`.`payment_methods` (`id`)
    ON DELETE RESTRICT,
  CONSTRAINT `payments_reservation_id_foreign`
    FOREIGN KEY (`reservation_id`)
    REFERENCES `khz2t8w7500d3kvr`.`reservations` (`id_reservation`)
    ON DELETE SET NULL,
  CONSTRAINT `payments_salon_id_foreign`
    FOREIGN KEY (`salon_id`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `payments_user_id_foreign`
    FOREIGN KEY (`user_id`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`promotions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`promotions` (
  `id_promotion` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `code` VARCHAR(20) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `discount_type` ENUM('percentage', 'fixed_amount') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `discount_value` DECIMAL(10,2) NOT NULL,
  `min_purchase_amount` DECIMAL(10,2) NULL DEFAULT NULL,
  `start_date` DATETIME NOT NULL,
  `end_date` DATETIME NOT NULL,
  `usage_limit` INT NULL DEFAULT NULL,
  `used_count` INT NOT NULL DEFAULT '0',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `applicable_services` JSON NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_promotion`),
  UNIQUE INDEX `code_UNIQUE` (`code` ASC) VISIBLE,
  INDEX `idx_is_active` (`is_active` ASC) VISIBLE,
  INDEX `idx_dates` (`start_date` ASC, `end_date` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`service_categories`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`service_categories` (
  `id_category` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `icon_url` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `display_order` INT NOT NULL DEFAULT '0',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_category`),
  UNIQUE INDEX `name_UNIQUE` (`name` ASC) VISIBLE,
  INDEX `idx_display_order` (`display_order` ASC) VISIBLE)
ENGINE = InnoDB
AUTO_INCREMENT = 4
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`services`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`services` (
  `id_service` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(100) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `duration` INT NOT NULL COMMENT 'Duration in minutes',
  `price` DECIMAL(10,2) NOT NULL,
  `id_category` INT UNSIGNED NOT NULL,
  `gender_target` ENUM('male', 'female', 'unisex') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'male',
  `skill_level_required` ENUM('junior', 'regular', 'senior', 'expert') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'regular',
  `buffer_before_minutes` INT NOT NULL DEFAULT '0',
  `buffer_after_minutes` INT NOT NULL DEFAULT '0',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `popularity_score` INT NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_service`),
  UNIQUE INDEX `id_service_UNIQUE` (`id_service` ASC) VISIBLE,
  INDEX `fk_services_salons_idx` (`id_salon` ASC) VISIBLE,
  INDEX `fk_services_service_categories_idx` (`id_category` ASC) VISIBLE,
  INDEX `idx_salon_active` (`id_salon` ASC, `is_active` ASC) VISIBLE,
  INDEX `idx_popularity` (`popularity_score` DESC) VISIBLE,
  CONSTRAINT `fk_services_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_services_service_categories`
    FOREIGN KEY (`id_category`)
    REFERENCES `khz2t8w7500d3kvr`.`service_categories` (`id_category`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 20
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`reservation_service_items`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`reservation_service_items` (
  `id_res_service` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_reservation` BIGINT UNSIGNED NOT NULL,
  `id_service` BIGINT UNSIGNED NOT NULL,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `id_promotion` BIGINT UNSIGNED NULL DEFAULT NULL,
  `price_at_booking` DECIMAL(8,2) NOT NULL,
  `discounted_price` DECIMAL(8,2) NULL DEFAULT NULL,
  `duration_at_booking` INT NOT NULL,
  `order_index` TINYINT NOT NULL DEFAULT '0',
  `status` ENUM('pending', 'in_progress', 'completed', 'cancelled') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'pending',
  `start_time` TIME NULL DEFAULT NULL,
  `end_time` TIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_res_service`),
  UNIQUE INDEX `id_res_service_UNIQUE` (`id_res_service` ASC) VISIBLE,
  INDEX `fk_reservation_services_reservations_idx` (`id_reservation` ASC) VISIBLE,
  INDEX `fk_reservation_services_services_idx` (`id_service` ASC) VISIBLE,
  INDEX `fk_reservation_services_barbers_idx` (`id_barber` ASC) VISIBLE,
  INDEX `fk_reservation_services_promotions_idx` (`id_promotion` ASC) VISIBLE,
  INDEX `idx_order` (`id_reservation` ASC, `order_index` ASC) VISIBLE,
  CONSTRAINT `fk_reservation_services_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reservation_services_promotions`
    FOREIGN KEY (`id_promotion`)
    REFERENCES `khz2t8w7500d3kvr`.`promotions` (`id_promotion`)
    ON DELETE SET NULL
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reservation_services_reservations`
    FOREIGN KEY (`id_reservation`)
    REFERENCES `khz2t8w7500d3kvr`.`reservations` (`id_reservation`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reservation_services_services`
    FOREIGN KEY (`id_service`)
    REFERENCES `khz2t8w7500d3kvr`.`services` (`id_service`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 24
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`barber_earnings`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`barber_earnings` (
  `id_earnings` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `id_res_service` BIGINT UNSIGNED NOT NULL,
  `payment_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Lien vers le paiement effectué',
  `commission_rate` DECIMAL(5,2) NOT NULL,
  `amount_earned` DECIMAL(10,2) NOT NULL,
  `status` ENUM('pending', 'paid', 'cancelled') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'pending',
  `payment_date` DATE NULL DEFAULT NULL,
  `processed_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Date du traitement du paiement',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_earnings`),
  UNIQUE INDEX `id_earnings_UNIQUE` (`id_earnings` ASC) VISIBLE,
  INDEX `fk_barber_earnings_barbers_idx` (`id_barber` ASC) VISIBLE,
  INDEX `fk_barber_earnings_reservation_services_idx` (`id_res_service` ASC) VISIBLE,
  INDEX `idx_status` (`status` ASC) VISIBLE,
  INDEX `idx_payment_date` (`payment_date` ASC) VISIBLE,
  INDEX `barber_earnings_payment_id_index` (`payment_id` ASC) VISIBLE,
  INDEX `barber_earnings_processed_at_index` (`processed_at` ASC) VISIBLE,
  CONSTRAINT `barber_earnings_payment_id_foreign`
    FOREIGN KEY (`payment_id`)
    REFERENCES `khz2t8w7500d3kvr`.`payments` (`id`)
    ON DELETE SET NULL,
  CONSTRAINT `fk_barber_earnings_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_barber_earnings_reservation_services`
    FOREIGN KEY (`id_res_service`)
    REFERENCES `khz2t8w7500d3kvr`.`reservation_service_items` (`id_res_service`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`barber_holidays`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`barber_holidays` (
  `id_barber_holiday` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `start_date` DATE NOT NULL,
  `end_date` DATE NOT NULL,
  `reason` VARCHAR(100) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `status` ENUM('pending', 'approved', 'rejected') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'pending',
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_barber_holiday`),
  INDEX `barber_holidays_id_barber_index` (`id_barber` ASC) VISIBLE,
  INDEX `barber_holidays_start_date_index` (`start_date` ASC) VISIBLE,
  INDEX `barber_holidays_end_date_index` (`end_date` ASC) VISIBLE,
  CONSTRAINT `barber_holidays_id_barber_foreign`
    FOREIGN KEY (`id_barber`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 3
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`barber_services`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`barber_services` (
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `id_service` BIGINT UNSIGNED NOT NULL,
  `rating` DECIMAL(3,2) NULL DEFAULT NULL,
  `review_count` INT UNSIGNED NOT NULL DEFAULT '0',
  `is_preferred` TINYINT(1) NOT NULL DEFAULT '0',
  `proficiency_level` ENUM('junior', 'regular', 'senior', 'expert') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'regular',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_barber`, `id_service`),
  INDEX `fk_barber_services_services_idx` (`id_service` ASC) VISIBLE,
  INDEX `fk_barber_services_barbers_idx` (`id_barber` ASC) VISIBLE,
  INDEX `idx_is_preferred` (`is_preferred` ASC) VISIBLE,
  CONSTRAINT `fk_barber_services_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_barber_services_services`
    FOREIGN KEY (`id_service`)
    REFERENCES `khz2t8w7500d3kvr`.`services` (`id_service`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`barber_specializations`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`barber_specializations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `barber_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Nom de la spécialité',
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `experience_years` INT NULL DEFAULT NULL COMMENT 'Années d\'expérience dans cette spécialité',
  `is_certified` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Certification ou formation suivie',
  `certification_number` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `certification_date` DATE NULL DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'À afficher en évidence',
  `display_order` INT NOT NULL DEFAULT '0',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `barber_specializations_barber_id_index` (`barber_id` ASC) VISIBLE,
  INDEX `barber_specializations_is_featured_index` (`is_featured` ASC) VISIBLE,
  INDEX `barber_specializations_is_active_index` (`is_active` ASC) VISIBLE,
  CONSTRAINT `barber_specializations_barber_id_foreign`
    FOREIGN KEY (`barber_id`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`blocked_times`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`blocked_times` (
  `id_block` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `block_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `reason` ENUM('vacation', 'sick', 'training', 'personal', 'other') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `description` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_block`),
  UNIQUE INDEX `uq_barber_datetime` (`id_barber` ASC, `block_date` ASC, `start_time` ASC) VISIBLE,
  INDEX `fk_blocked_times_barbers_idx` (`id_barber` ASC) VISIBLE,
  INDEX `idx_block_date` (`block_date` ASC) VISIBLE,
  CONSTRAINT `fk_blocked_times_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`business_metrics`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`business_metrics` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to salon',
  `metric_type` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Type of metric: revenue, bookings, clients, services, ratings, etc.',
  `period` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Period: daily, weekly, monthly, yearly',
  `period_start` DATE NOT NULL COMMENT 'Start date of the period',
  `period_end` DATE NOT NULL COMMENT 'End date of the period',
  `metric_value` DECIMAL(15,2) NOT NULL COMMENT 'The metric value',
  `previous_period_value` DECIMAL(15,2) NULL DEFAULT NULL COMMENT 'Value from previous period for comparison',
  `percentage_change` DECIMAL(8,2) NULL DEFAULT NULL COMMENT 'Percentage change from previous period',
  `booking_count` INT NULL DEFAULT NULL COMMENT 'Number of bookings',
  `completed_count` INT NULL DEFAULT NULL COMMENT 'Number of completed bookings',
  `cancelled_count` INT NULL DEFAULT NULL COMMENT 'Number of cancelled bookings',
  `no_show_count` INT NULL DEFAULT NULL COMMENT 'Number of no-shows',
  `unique_clients` INT NULL DEFAULT NULL COMMENT 'Number of unique clients',
  `average_booking_value` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Average booking value',
  `average_rating` DECIMAL(3,2) NULL DEFAULT NULL COMMENT 'Average rating',
  `total_reviews` INT NULL DEFAULT NULL COMMENT 'Total reviews count',
  `top_services` JSON NULL DEFAULT NULL COMMENT 'Top 5 most booked services',
  `top_barbers` JSON NULL DEFAULT NULL COMMENT 'Top 5 barbers by bookings',
  `additional_metrics` JSON NULL DEFAULT NULL COMMENT 'Additional custom metrics in JSON format',
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `business_metrics_id_salon_metric_type_index` (`id_salon` ASC, `metric_type` ASC) VISIBLE,
  INDEX `business_metrics_id_salon_period_period_start_index` (`id_salon` ASC, `period` ASC, `period_start` ASC) VISIBLE,
  INDEX `business_metrics_metric_type_index` (`metric_type` ASC) VISIBLE,
  INDEX `business_metrics_period_start_index` (`period_start` ASC) VISIBLE,
  INDEX `business_metrics_created_at_index` (`created_at` ASC) VISIBLE,
  CONSTRAINT `business_metrics_id_salon_foreign`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`cache`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`cache` (
  `key` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `value` MEDIUMTEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`),
  INDEX `cache_expiration_index` (`expiration` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`cache_locks`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`cache_locks` (
  `key` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `owner` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`),
  INDEX `cache_locks_expiration_index` (`expiration` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`client_gallery`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`client_gallery` (
  `id_gallery` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_client` BIGINT UNSIGNED NOT NULL,
  `id_reservation` BIGINT UNSIGNED NULL DEFAULT NULL,
  `id_barber` BIGINT UNSIGNED NULL DEFAULT NULL,
  `image_url` VARCHAR(512) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `thumbnail_url` VARCHAR(512) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `title` VARCHAR(100) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `hair_length` VARCHAR(50) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `hair_style` VARCHAR(50) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `beard_style` VARCHAR(50) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `clipper_settings` JSON NULL DEFAULT NULL,
  `is_shared_with_barbers` TINYINT(1) NOT NULL DEFAULT '0',
  `is_favorite` TINYINT(1) NOT NULL DEFAULT '0',
  `view_count` INT NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_gallery`),
  INDEX `fk_client_gallery_clients_idx` (`id_client` ASC) VISIBLE,
  INDEX `fk_client_gallery_reservations_idx` (`id_reservation` ASC) VISIBLE,
  INDEX `fk_client_gallery_barbers_idx` (`id_barber` ASC) VISIBLE,
  INDEX `idx_is_shared` (`is_shared_with_barbers` ASC) VISIBLE,
  INDEX `idx_is_favorite` (`is_favorite` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  CONSTRAINT `fk_client_gallery_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE SET NULL
    ON UPDATE CASCADE,
  CONSTRAINT `fk_client_gallery_clients`
    FOREIGN KEY (`id_client`)
    REFERENCES `khz2t8w7500d3kvr`.`clients` (`id_clients`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_client_gallery_reservations`
    FOREIGN KEY (`id_reservation`)
    REFERENCES `khz2t8w7500d3kvr`.`reservations` (`id_reservation`)
    ON DELETE SET NULL
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`client_subscriptions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`client_subscriptions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to user/client',
  `id_salon` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to salon',
  `subscription_type` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Type of subscription: basic, premium, vip, unlimited',
  `status` ENUM('active', 'paused', 'cancelled', 'expired', 'pending') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'active',
  `price_per_month` DECIMAL(10,2) NOT NULL COMMENT 'Monthly subscription price',
  `included_services` INT NOT NULL DEFAULT '0' COMMENT 'Number of included services per month',
  `used_services` INT NOT NULL DEFAULT '0' COMMENT 'Number of services used so far',
  `discount_percentage` DECIMAL(5,2) NOT NULL DEFAULT '0.00' COMMENT 'Discount percentage applied',
  `start_date` DATE NOT NULL COMMENT 'Subscription start date',
  `end_date` DATE NULL DEFAULT NULL COMMENT 'Subscription end date',
  `next_billing_date` DATE NULL DEFAULT NULL COMMENT 'Next billing date',
  `auto_renew` TINYINT(1) NOT NULL DEFAULT '1' COMMENT 'Auto-renew subscription',
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `client_subscriptions_id_user_status_index` (`id_user` ASC, `status` ASC) VISIBLE,
  INDEX `client_subscriptions_id_salon_status_index` (`id_salon` ASC, `status` ASC) VISIBLE,
  INDEX `client_subscriptions_next_billing_date_index` (`next_billing_date` ASC) VISIBLE,
  INDEX `client_subscriptions_created_at_index` (`created_at` ASC) VISIBLE,
  INDEX `client_subscriptions_subscription_type_index` (`subscription_type` ASC) VISIBLE,
  INDEX `client_subscriptions_status_index` (`status` ASC) VISIBLE,
  CONSTRAINT `client_subscriptions_id_salon_foreign`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `client_subscriptions_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`conversations`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`conversations` (
  `id_conversation` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `participant_one` BIGINT UNSIGNED NOT NULL,
  `participant_two` BIGINT UNSIGNED NOT NULL,
  `last_message_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `unread_count_one` INT NOT NULL DEFAULT '0',
  `unread_count_two` INT NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_conversation`),
  UNIQUE INDEX `uq_participants` (`participant_one` ASC, `participant_two` ASC) VISIBLE,
  INDEX `fk_conversations_user_one_idx` (`participant_one` ASC) VISIBLE,
  INDEX `fk_conversations_user_two_idx` (`participant_two` ASC) VISIBLE,
  INDEX `idx_last_message` (`last_message_at` DESC) VISIBLE,
  CONSTRAINT `fk_conversations_user_one`
    FOREIGN KEY (`participant_one`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_conversations_user_two`
    FOREIGN KEY (`participant_two`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`data_retention_policies`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`data_retention_policies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Salon this policy applies to (null = global)',
  `entity_type` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Type of entity: users, clients, reservations, payments, reviews, logs, etc.',
  `retention_period_days` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Number of days to retain data (null = indefinite)',
  `deletion_method` ENUM('soft_delete', 'hard_delete', 'anonymize', 'archive') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'soft_delete' COMMENT 'How to handle expired data',
  `trigger_event` ENUM('last_activity', 'created_date', 'end_date', 'manual') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'last_activity' COMMENT 'When to start counting retention period',
  `exception_criteria` JSON NULL DEFAULT NULL COMMENT 'Conditions where retention does not apply (e.g., legal hold)',
  `anonymization_rules` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'SQL-like rules for anonymization if deletion_method is anonymize',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_by` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'User who created this policy',
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Notes about compliance rationale',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `data_retention_policies_id_salon_entity_type_unique` (`id_salon` ASC, `entity_type` ASC) VISIBLE,
  INDEX `data_retention_policies_created_by_foreign` (`created_by` ASC) VISIBLE,
  INDEX `data_retention_policies_id_salon_entity_type_index` (`id_salon` ASC, `entity_type` ASC) VISIBLE,
  INDEX `data_retention_policies_is_active_entity_type_index` (`is_active` ASC, `entity_type` ASC) VISIBLE,
  INDEX `data_retention_policies_entity_type_index` (`entity_type` ASC) VISIBLE,
  INDEX `data_retention_policies_is_active_index` (`is_active` ASC) VISIBLE,
  CONSTRAINT `data_retention_policies_created_by_foreign`
    FOREIGN KEY (`created_by`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE SET NULL,
  CONSTRAINT `data_retention_policies_id_salon_foreign`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`flash_promos`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`flash_promos` (
  `id_flash_promo` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `discount_percentage` INT NOT NULL,
  `services` JSON NULL DEFAULT NULL,
  `client_ids` JSON NULL DEFAULT NULL,
  `is_bulk_promo` TINYINT(1) NOT NULL DEFAULT '0',
  `valid_until` DATE NOT NULL,
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `status` ENUM('active', 'inactive', 'expired') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_flash_promo`),
  INDEX `flash_promos_id_barber_index` (`id_barber` ASC) VISIBLE,
  CONSTRAINT `flash_promos_id_barber_foreign`
    FOREIGN KEY (`id_barber`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`products`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`products` (
  `id_product` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `brand` VARCHAR(50) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `sku` VARCHAR(50) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `cost_price` DECIMAL(10,2) NULL DEFAULT NULL,
  `category` VARCHAR(50) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_product`),
  UNIQUE INDEX `sku_UNIQUE` (`sku` ASC) VISIBLE,
  INDEX `idx_category` (`category` ASC) VISIBLE,
  INDEX `idx_is_active` (`is_active` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`inventory`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`inventory` (
  `id_inventory` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_product` BIGINT UNSIGNED NOT NULL,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `quantity` INT NOT NULL DEFAULT '0',
  `low_stock_threshold` INT NOT NULL DEFAULT '5',
  `reorder_quantity` INT NOT NULL DEFAULT '10',
  `last_restocked` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_inventory`),
  UNIQUE INDEX `uq_product_salon` (`id_product` ASC, `id_salon` ASC) VISIBLE,
  INDEX `fk_inventory_products_idx` (`id_product` ASC) VISIBLE,
  INDEX `fk_inventory_salons_idx` (`id_salon` ASC) VISIBLE,
  INDEX `idx_low_stock` (`quantity` ASC) VISIBLE,
  CONSTRAINT `fk_inventory_products`
    FOREIGN KEY (`id_product`)
    REFERENCES `khz2t8w7500d3kvr`.`products` (`id_product`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_inventory_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`suppliers`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`suppliers` (
  `id_supplier` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `contact_person` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `email` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `phone` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `address` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `status` ENUM('active', 'inactive') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_supplier`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`inventory_orders`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`inventory_orders` (
  `id_order` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_supplier` BIGINT UNSIGNED NOT NULL,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `order_date` DATETIME NOT NULL,
  `status` ENUM('pending', 'received', 'cancelled') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'pending',
  `total_amount` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_order`),
  INDEX `inventory_orders_id_supplier_foreign` (`id_supplier` ASC) VISIBLE,
  CONSTRAINT `inventory_orders_id_supplier_foreign`
    FOREIGN KEY (`id_supplier`)
    REFERENCES `khz2t8w7500d3kvr`.`suppliers` (`id_supplier`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`invoices`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`invoices` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_number` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Numéro de facture',
  `reservation_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `salon_id` BIGINT UNSIGNED NOT NULL,
  `barber_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL COMMENT 'Sous-total avant taxes',
  `tax_amount` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `discount_amount` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
  `total_amount` DECIMAL(10,2) NOT NULL COMMENT 'Montant total',
  `currency` VARCHAR(3) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'EUR',
  `status` ENUM('draft', 'issued', 'paid', 'partial', 'overdue', 'cancelled') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'draft',
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `issue_date` DATE NOT NULL,
  `due_date` DATE NULL DEFAULT NULL,
  `paid_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `invoices_invoice_number_unique` (`invoice_number` ASC) VISIBLE,
  INDEX `invoices_reservation_id_foreign` (`reservation_id` ASC) VISIBLE,
  INDEX `invoices_barber_id_foreign` (`barber_id` ASC) VISIBLE,
  INDEX `invoices_salon_id_index` (`salon_id` ASC) VISIBLE,
  INDEX `invoices_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `invoices_status_index` (`status` ASC) VISIBLE,
  INDEX `invoices_issue_date_index` (`issue_date` ASC) VISIBLE,
  CONSTRAINT `invoices_barber_id_foreign`
    FOREIGN KEY (`barber_id`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE SET NULL,
  CONSTRAINT `invoices_reservation_id_foreign`
    FOREIGN KEY (`reservation_id`)
    REFERENCES `khz2t8w7500d3kvr`.`reservations` (`id_reservation`)
    ON DELETE SET NULL,
  CONSTRAINT `invoices_salon_id_foreign`
    FOREIGN KEY (`salon_id`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `invoices_user_id_foreign`
    FOREIGN KEY (`user_id`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`lookbook_posts`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`lookbook_posts` (
  `id_post` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `id_service` BIGINT UNSIGNED NOT NULL,
  `image_url` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `title` VARCHAR(100) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `likes_count` INT NOT NULL DEFAULT '0',
  `is_visible` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_post`),
  INDEX `fk_lookbook_posts_barbers_idx` (`id_barber` ASC) VISIBLE,
  INDEX `fk_lookbook_posts_services_idx` (`id_service` ASC) VISIBLE,
  INDEX `idx_is_visible` (`is_visible` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  CONSTRAINT `fk_lookbook_posts_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_lookbook_posts_services`
    FOREIGN KEY (`id_service`)
    REFERENCES `khz2t8w7500d3kvr`.`services` (`id_service`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`loyalty_points`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`loyalty_points` (
  `id_loyalty` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_client` BIGINT UNSIGNED NOT NULL,
  `id_reservation` BIGINT UNSIGNED NULL DEFAULT NULL,
  `transaction_type` ENUM('earned', 'redeemed', 'expired', 'adjusted') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `source_type` ENUM('PURCHASE', 'REFERRAL', 'BIRTHDAY', 'REGISTRATION', 'REVIEW', 'SOCIAL_MEDIA', 'MANUAL_ADJUST', 'LOYALTY_TIER', 'PROMOTION', 'OTHER') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `points` INT NOT NULL,
  `current_balance` INT NOT NULL,
  `expires_at` DATE NULL DEFAULT NULL,
  `status` ENUM('active', 'used', 'expired', 'cancelled', 'pending') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'active',
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_loyalty`),
  INDEX `fk_loyalty_points_clients_idx` (`id_client` ASC) VISIBLE,
  INDEX `fk_loyalty_points_reservations_idx` (`id_reservation` ASC) VISIBLE,
  INDEX `idx_client_balance` (`id_client` ASC, `current_balance` DESC) VISIBLE,
  INDEX `idx_expires_at` (`expires_at` ASC) VISIBLE,
  CONSTRAINT `fk_loyalty_points_clients`
    FOREIGN KEY (`id_client`)
    REFERENCES `khz2t8w7500d3kvr`.`clients` (`id_clients`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_loyalty_points_reservations`
    FOREIGN KEY (`id_reservation`)
    REFERENCES `khz2t8w7500d3kvr`.`reservations` (`id_reservation`)
    ON DELETE SET NULL
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 3
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`messages`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`messages` (
  `id_message` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_conversation` BIGINT UNSIGNED NOT NULL,
  `sender_id` BIGINT UNSIGNED NOT NULL,
  `content` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `message_type` ENUM('text', 'image', 'document', 'system') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'text',
  `media_url` VARCHAR(512) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT '0',
  `read_at` TIMESTAMP NULL DEFAULT NULL,
  `delivered_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_message`),
  INDEX `fk_messages_conversations_idx` (`id_conversation` ASC) VISIBLE,
  INDEX `fk_messages_sender_idx` (`sender_id` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  INDEX `idx_is_read` (`is_read` ASC) VISIBLE,
  CONSTRAINT `fk_messages_conversations`
    FOREIGN KEY (`id_conversation`)
    REFERENCES `khz2t8w7500d3kvr`.`conversations` (`id_conversation`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_messages_sender`
    FOREIGN KEY (`sender_id`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`migrations`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`migrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `batch` INT NOT NULL,
  PRIMARY KEY (`id`))
ENGINE = InnoDB
AUTO_INCREMENT = 48
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`notification_preferences`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`notification_preferences` (
  `id_notification_preference` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `email_enabled` TINYINT(1) NOT NULL DEFAULT '1',
  `email_new_booking` TINYINT(1) NOT NULL DEFAULT '1',
  `email_booking_cancelled` TINYINT(1) NOT NULL DEFAULT '1',
  `email_booking_rescheduled` TINYINT(1) NOT NULL DEFAULT '1',
  `email_reminder_before` TINYINT(1) NOT NULL DEFAULT '1',
  `email_client_message` TINYINT(1) NOT NULL DEFAULT '1',
  `email_promotions` TINYINT(1) NOT NULL DEFAULT '0',
  `sms_enabled` TINYINT(1) NOT NULL DEFAULT '1',
  `sms_new_booking` TINYINT(1) NOT NULL DEFAULT '1',
  `sms_booking_cancelled` TINYINT(1) NOT NULL DEFAULT '1',
  `sms_booking_rescheduled` TINYINT(1) NOT NULL DEFAULT '1',
  `sms_reminder_before` TINYINT(1) NOT NULL DEFAULT '1',
  `sms_client_message` TINYINT(1) NOT NULL DEFAULT '0',
  `sms_promotions` TINYINT(1) NOT NULL DEFAULT '0',
  `push_enabled` TINYINT(1) NOT NULL DEFAULT '1',
  `push_new_booking` TINYINT(1) NOT NULL DEFAULT '1',
  `push_booking_cancelled` TINYINT(1) NOT NULL DEFAULT '1',
  `push_booking_rescheduled` TINYINT(1) NOT NULL DEFAULT '1',
  `push_reminder_before` TINYINT(1) NOT NULL DEFAULT '1',
  `push_client_message` TINYINT(1) NOT NULL DEFAULT '1',
  `push_promotions` TINYINT(1) NOT NULL DEFAULT '1',
  `in_app_enabled` TINYINT(1) NOT NULL DEFAULT '1',
  `in_app_sound_enabled` TINYINT(1) NOT NULL DEFAULT '1',
  `in_app_vibration_enabled` TINYINT(1) NOT NULL DEFAULT '1',
  `quiet_hours_enabled` TINYINT(1) NOT NULL DEFAULT '0',
  `quiet_hours_start_time` TIME NULL DEFAULT NULL,
  `quiet_hours_end_time` TIME NULL DEFAULT NULL,
  `reminder_time_hours` INT NOT NULL DEFAULT '24',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_notification_preference`),
  UNIQUE INDEX `notification_preferences_id_user_unique` (`id_user` ASC) VISIBLE,
  INDEX `notification_preferences_id_user_index` (`id_user` ASC) VISIBLE,
  CONSTRAINT `notification_preferences_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 4
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`notifications`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`notifications` (
  `id_notification` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `body` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `type` ENUM('APPOINTMENT', 'MARKETING', 'SYSTEM', 'MESSAGE', 'REVIEW', 'LOYALTY') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `data` JSON NULL DEFAULT NULL,
  `read_at` TIMESTAMP NULL DEFAULT NULL,
  `sent_at` TIMESTAMP NULL DEFAULT NULL,
  `delivered_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_notification`),
  INDEX `fk_notifications_users_idx` (`id_user` ASC) VISIBLE,
  INDEX `idx_is_read` (`read_at` ASC) VISIBLE,
  INDEX `idx_notification_type` (`type` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  CONSTRAINT `fk_notifications_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`opening_hours_exceptions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`opening_hours_exceptions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `salon_id` BIGINT UNSIGNED NOT NULL,
  `date` DATE NOT NULL COMMENT 'Date de l\'exception',
  `type` ENUM('closed', 'holiday', 'special_hours', 'reduced_hours') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Type d\'exception',
  `opening_time` TIME NULL DEFAULT NULL COMMENT 'Heure d\'ouverture (si spéciale)',
  `closing_time` TIME NULL DEFAULT NULL COMMENT 'Heure de fermeture (si spéciale)',
  `reason` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Raison de l\'exception (ex: Vacances, Événement)',
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `affects_all_staff` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `opening_hours_exceptions_salon_id_date_unique` (`salon_id` ASC, `date` ASC) VISIBLE,
  INDEX `opening_hours_exceptions_salon_id_index` (`salon_id` ASC) VISIBLE,
  INDEX `opening_hours_exceptions_date_index` (`date` ASC) VISIBLE,
  INDEX `opening_hours_exceptions_type_index` (`type` ASC) VISIBLE,
  CONSTRAINT `opening_hours_exceptions_salon_id_foreign`
    FOREIGN KEY (`salon_id`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`order_items`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`order_items` (
  `id_order_item` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_order` BIGINT UNSIGNED NOT NULL,
  `id_product` BIGINT UNSIGNED NOT NULL,
  `quantity` INT NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `total_price` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_order_item`),
  INDEX `id_order` (`id_order` ASC) VISIBLE,
  INDEX `id_product` (`id_product` ASC) VISIBLE,
  CONSTRAINT `order_items_ibfk_1`
    FOREIGN KEY (`id_order`)
    REFERENCES `khz2t8w7500d3kvr`.`inventory_orders` (`id_order`)
    ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2`
    FOREIGN KEY (`id_product`)
    REFERENCES `khz2t8w7500d3kvr`.`products` (`id_product`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`personal_access_tokens`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`personal_access_tokens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `tokenable_id` BIGINT UNSIGNED NOT NULL,
  `name` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `token` VARCHAR(64) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `abilities` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `last_used_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `token` (`token` ASC) VISIBLE,
  INDEX `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type` ASC, `tokenable_id` ASC) VISIBLE,
  INDEX `personal_access_tokens_expires_at_index` (`expires_at` ASC) VISIBLE)
ENGINE = InnoDB
AUTO_INCREMENT = 55
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`portfolios`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`portfolios` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_barber` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `short_description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `main_image` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `category` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `style` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `hair_type` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `service_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `client_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `duration_minutes` INT NULL DEFAULT NULL,
  `is_public` TINYINT(1) NOT NULL DEFAULT '1',
  `in_lookbook` TINYINT(1) NOT NULL DEFAULT '0',
  `views_count` INT NOT NULL DEFAULT '0',
  `likes_count` INT NOT NULL DEFAULT '0',
  `saves_count` INT NOT NULL DEFAULT '0',
  `shares_count` INT NOT NULL DEFAULT '0',
  `average_rating` DOUBLE NOT NULL DEFAULT '0',
  `published_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `portfolios_service_id_foreign` (`service_id` ASC) VISIBLE,
  INDEX `portfolios_client_id_foreign` (`client_id` ASC) VISIBLE,
  INDEX `portfolios_id_barber_index` (`id_barber` ASC) VISIBLE,
  INDEX `portfolios_category_index` (`category` ASC) VISIBLE,
  INDEX `portfolios_is_public_index` (`is_public` ASC) VISIBLE,
  INDEX `portfolios_published_at_index` (`published_at` ASC) VISIBLE,
  CONSTRAINT `portfolios_client_id_foreign`
    FOREIGN KEY (`client_id`)
    REFERENCES `khz2t8w7500d3kvr`.`clients` (`id_clients`)
    ON DELETE SET NULL,
  CONSTRAINT `portfolios_id_barber_foreign`
    FOREIGN KEY (`id_barber`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE CASCADE,
  CONSTRAINT `portfolios_service_id_foreign`
    FOREIGN KEY (`service_id`)
    REFERENCES `khz2t8w7500d3kvr`.`services` (`id_service`)
    ON DELETE SET NULL)
ENGINE = InnoDB
AUTO_INCREMENT = 12
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`portfolio_images`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`portfolio_images` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` BIGINT UNSIGNED NOT NULL,
  `image_url` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `public_id` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `thumbnail_url` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `medium_url` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `width` INT NULL DEFAULT NULL,
  `height` INT NULL DEFAULT NULL,
  `size` INT NULL DEFAULT NULL,
  `format` VARCHAR(10) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `portfolio_images_portfolio_id_foreign` (`portfolio_id` ASC) VISIBLE,
  CONSTRAINT `portfolio_images_portfolio_id_foreign`
    FOREIGN KEY (`portfolio_id`)
    REFERENCES `khz2t8w7500d3kvr`.`portfolios` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 10
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`portfolio_likes`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`portfolio_likes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` BIGINT UNSIGNED NOT NULL,
  `id_user` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `portfolio_likes_portfolio_id_id_user_unique` (`portfolio_id` ASC, `id_user` ASC) VISIBLE,
  INDEX `portfolio_likes_portfolio_id_index` (`portfolio_id` ASC) VISIBLE,
  INDEX `portfolio_likes_id_user_index` (`id_user` ASC) VISIBLE,
  CONSTRAINT `portfolio_likes_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE,
  CONSTRAINT `portfolio_likes_portfolio_id_foreign`
    FOREIGN KEY (`portfolio_id`)
    REFERENCES `khz2t8w7500d3kvr`.`portfolios` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`portfolio_products`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`portfolio_products` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` BIGINT UNSIGNED NOT NULL,
  `product_name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `portfolio_products_portfolio_id_foreign` (`portfolio_id` ASC) VISIBLE,
  CONSTRAINT `portfolio_products_portfolio_id_foreign`
    FOREIGN KEY (`portfolio_id`)
    REFERENCES `khz2t8w7500d3kvr`.`portfolios` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 12
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`portfolio_saves`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`portfolio_saves` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` BIGINT UNSIGNED NOT NULL,
  `id_user` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `portfolio_saves_portfolio_id_id_user_unique` (`portfolio_id` ASC, `id_user` ASC) VISIBLE,
  INDEX `portfolio_saves_portfolio_id_index` (`portfolio_id` ASC) VISIBLE,
  INDEX `portfolio_saves_id_user_index` (`id_user` ASC) VISIBLE,
  CONSTRAINT `portfolio_saves_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE,
  CONSTRAINT `portfolio_saves_portfolio_id_foreign`
    FOREIGN KEY (`portfolio_id`)
    REFERENCES `khz2t8w7500d3kvr`.`portfolios` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`portfolio_style_categories`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`portfolio_style_categories` (
  `id` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `icon` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `color` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  PRIMARY KEY (`id`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`portfolio_tags`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`portfolio_tags` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` BIGINT UNSIGNED NOT NULL,
  `tag_name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `portfolio_tags_portfolio_id_foreign` (`portfolio_id` ASC) VISIBLE,
  CONSTRAINT `portfolio_tags_portfolio_id_foreign`
    FOREIGN KEY (`portfolio_id`)
    REFERENCES `khz2t8w7500d3kvr`.`portfolios` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 23
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`portfolio_techniques`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`portfolio_techniques` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` BIGINT UNSIGNED NOT NULL,
  `technique_name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `portfolio_techniques_portfolio_id_foreign` (`portfolio_id` ASC) VISIBLE,
  CONSTRAINT `portfolio_techniques_portfolio_id_foreign`
    FOREIGN KEY (`portfolio_id`)
    REFERENCES `khz2t8w7500d3kvr`.`portfolios` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 12
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`portfolio_tools`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`portfolio_tools` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `portfolio_id` BIGINT UNSIGNED NOT NULL,
  `tool_name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `portfolio_tools_portfolio_id_foreign` (`portfolio_id` ASC) VISIBLE,
  CONSTRAINT `portfolio_tools_portfolio_id_foreign`
    FOREIGN KEY (`portfolio_id`)
    REFERENCES `khz2t8w7500d3kvr`.`portfolios` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`pre_registrations`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`pre_registrations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `pre_registrations_email_unique` (`email` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`referrals`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`referrals` (
  `id_referral` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `referrer_id` BIGINT UNSIGNED NOT NULL COMMENT 'Client qui parraine',
  `referred_id` BIGINT UNSIGNED NOT NULL COMMENT 'Client parrainé',
  `referral_code_used` VARCHAR(50) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `status` ENUM('PENDING', 'COMPLETED', 'EXPIRED', 'CANCELLED') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'PENDING',
  `reward_type` ENUM('POINTS', 'DISCOUNT', 'CREDIT') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'POINTS',
  `referrer_reward` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Récompense pour le parrain',
  `referred_reward` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Récompense pour le parrainé',
  `referrer_points_awarded` INT NULL DEFAULT '0',
  `referred_points_awarded` INT NULL DEFAULT '0',
  `conditions_met` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Conditions requises remplies (ex: première visite)',
  `completed_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_referral`),
  UNIQUE INDEX `uq_referred_client` (`referred_id` ASC) VISIBLE,
  INDEX `fk_referrals_referrer_idx` (`referrer_id` ASC) VISIBLE,
  INDEX `fk_referrals_referred_idx` (`referred_id` ASC) VISIBLE,
  INDEX `idx_status` (`status` ASC) VISIBLE,
  INDEX `idx_referral_code` (`referral_code_used` ASC) VISIBLE,
  CONSTRAINT `fk_referrals_referred`
    FOREIGN KEY (`referred_id`)
    REFERENCES `khz2t8w7500d3kvr`.`clients` (`id_clients`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_referrals_referrer`
    FOREIGN KEY (`referrer_id`)
    REFERENCES `khz2t8w7500d3kvr`.`clients` (`id_clients`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`reservation_products`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`reservation_products` (
  `id_reservation_product` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_product` BIGINT UNSIGNED NOT NULL,
  `id_res_service` BIGINT UNSIGNED NOT NULL,
  `quantity` INT NOT NULL DEFAULT '1',
  `unit_price` DECIMAL(8,2) NOT NULL,
  `total_price` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_reservation_product`),
  INDEX `fk_reservation_products_products_idx` (`id_product` ASC) VISIBLE,
  INDEX `fk_reservation_products_reservation_services_idx` (`id_res_service` ASC) VISIBLE,
  CONSTRAINT `fk_reservation_products_products`
    FOREIGN KEY (`id_product`)
    REFERENCES `khz2t8w7500d3kvr`.`products` (`id_product`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reservation_products_reservation_services`
    FOREIGN KEY (`id_res_service`)
    REFERENCES `khz2t8w7500d3kvr`.`reservation_service_items` (`id_res_service`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`reviews`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`reviews` (
  `id_review` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_reservation` BIGINT UNSIGNED NOT NULL,
  `id_client` BIGINT UNSIGNED NOT NULL,
  `id_barber` BIGINT UNSIGNED NULL DEFAULT NULL,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL,
  `service_rating` TINYINT UNSIGNED NULL DEFAULT NULL,
  `cleanliness_rating` TINYINT UNSIGNED NULL DEFAULT NULL,
  `ambiance_rating` TINYINT UNSIGNED NULL DEFAULT NULL,
  `staff_rating` TINYINT UNSIGNED NULL DEFAULT NULL,
  `comment` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `staff_reply` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `reply_at` TIMESTAMP NULL DEFAULT NULL,
  `is_verified` TINYINT(1) NOT NULL DEFAULT '1',
  `helpful_count` INT NOT NULL DEFAULT '0',
  `report_count` INT NOT NULL DEFAULT '0',
  `is_visible` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_review`),
  UNIQUE INDEX `uq_reservation_review` (`id_reservation` ASC) VISIBLE,
  INDEX `fk_reviews_reservations_idx` (`id_reservation` ASC) VISIBLE,
  INDEX `fk_reviews_clients_idx` (`id_client` ASC) VISIBLE,
  INDEX `fk_reviews_salons_idx` (`id_salon` ASC) VISIBLE,
  INDEX `fk_reviews_barbers_idx` (`id_barber` ASC) VISIBLE,
  INDEX `idx_rating` (`rating` DESC) VISIBLE,
  INDEX `idx_is_visible` (`is_visible` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  CONSTRAINT `fk_reviews_barbers`
    FOREIGN KEY (`id_barber`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE SET NULL
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_clients`
    FOREIGN KEY (`id_client`)
    REFERENCES `khz2t8w7500d3kvr`.`clients` (`id_clients`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_reservations`
    FOREIGN KEY (`id_reservation`)
    REFERENCES `khz2t8w7500d3kvr`.`reservations` (`id_reservation`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`review_photos`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`review_photos` (
  `id_photo` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_review` BIGINT UNSIGNED NOT NULL,
  `photo_url` VARCHAR(512) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `display_order` INT NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_photo`),
  INDEX `fk_review_photos_reviews_idx` (`id_review` ASC) VISIBLE,
  INDEX `idx_display_order` (`id_review` ASC, `display_order` ASC) VISIBLE,
  CONSTRAINT `fk_review_photos_reviews`
    FOREIGN KEY (`id_review`)
    REFERENCES `khz2t8w7500d3kvr`.`reviews` (`id_review`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`roles`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`roles` (
  `id_role` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Nom du rôle (admin, salon_owner, barber, client)',
  `slug` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Slug pour identification en code',
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Description du rôle',
  `permissions` JSON NULL DEFAULT NULL COMMENT 'Permissions associées en JSON',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_role`),
  UNIQUE INDEX `roles_name_unique` (`name` ASC) VISIBLE,
  UNIQUE INDEX `roles_slug_unique` (`slug` ASC) VISIBLE,
  INDEX `roles_name_index` (`name` ASC) VISIBLE,
  INDEX `roles_slug_index` (`slug` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`role_user`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`role_user` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `role_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `role_user_user_id_role_id_unique` (`user_id` ASC, `role_id` ASC) VISIBLE,
  INDEX `role_user_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `role_user_role_id_index` (`role_id` ASC) VISIBLE,
  CONSTRAINT `role_user_role_id_foreign`
    FOREIGN KEY (`role_id`)
    REFERENCES `khz2t8w7500d3kvr`.`roles` (`id_role`)
    ON DELETE CASCADE,
  CONSTRAINT `role_user_user_id_foreign`
    FOREIGN KEY (`user_id`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`salon_availabilities`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`salon_availabilities` (
  `id_salon_availability` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `day_of_week` TINYINT UNSIGNED NOT NULL COMMENT '0=Sunday, 1=Monday, ..., 6=Saturday',
  `opening_time` TIME NOT NULL,
  `closing_time` TIME NOT NULL,
  `is_closed` TINYINT(1) NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_salon_availability`),
  UNIQUE INDEX `uq_salon_day` (`id_salon` ASC, `day_of_week` ASC) VISIBLE,
  INDEX `fk_salon_availabilities_salons_idx` (`id_salon` ASC) VISIBLE,
  CONSTRAINT `fk_salon_availabilities_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 43
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`salon_closures`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`salon_closures` (
  `id_closure` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `closure_date` DATE NOT NULL,
  `start_time` TIME NULL DEFAULT NULL,
  `end_time` TIME NULL DEFAULT NULL,
  `reason` ENUM('holiday', 'maintenance', 'private_event', 'emergency', 'other') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `description` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_closure`),
  UNIQUE INDEX `uq_salon_date` (`id_salon` ASC, `closure_date` ASC) VISIBLE,
  INDEX `fk_salon_closures_salons_idx` (`id_salon` ASC) VISIBLE,
  CONSTRAINT `fk_salon_closures_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 36
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`salon_images`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`salon_images` (
  `id_salon_image` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `image_url` VARCHAR(500) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `public_id` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `alt_text` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `display_order` INT NOT NULL DEFAULT '0',
  `is_logo` TINYINT(1) NOT NULL DEFAULT '0',
  `is_cover` TINYINT(1) NOT NULL DEFAULT '0',
  `view_count` INT NOT NULL DEFAULT '0',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_salon_image`),
  UNIQUE INDEX `salon_images_public_id_unique` (`public_id` ASC) VISIBLE,
  INDEX `salon_images_id_salon_index` (`id_salon` ASC) VISIBLE,
  INDEX `salon_images_display_order_index` (`display_order` ASC) VISIBLE,
  CONSTRAINT `salon_images_id_salon_foreign`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 16
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`salon_staff`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`salon_staff` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `salon_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `role` ENUM('manager', 'barber', 'receptionist', 'accountant', 'admin') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Rôle du personnel dans le salon',
  `status` ENUM('active', 'inactive', 'on_leave', 'terminated') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'active',
  `start_date` DATE NOT NULL COMMENT 'Date d\'embauche',
  `end_date` DATE NULL DEFAULT NULL COMMENT 'Date de fin (si applicable)',
  `commission_percentage` DECIMAL(5,2) NULL DEFAULT NULL COMMENT 'Pourcentage de commission',
  `fixed_salary` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Salaire fixe',
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `salon_staff_salon_id_user_id_unique` (`salon_id` ASC, `user_id` ASC) VISIBLE,
  INDEX `salon_staff_salon_id_index` (`salon_id` ASC) VISIBLE,
  INDEX `salon_staff_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `salon_staff_role_index` (`role` ASC) VISIBLE,
  INDEX `salon_staff_status_index` (`status` ASC) VISIBLE,
  CONSTRAINT `salon_staff_salon_id_foreign`
    FOREIGN KEY (`salon_id`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `salon_staff_user_id_foreign`
    FOREIGN KEY (`user_id`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`salon_status_history`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`salon_status_history` (
  `id_status_history` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `old_status` ENUM('PENDING', 'APPROVED', 'REJECTED', 'SUSPENDED') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `new_status` ENUM('PENDING', 'APPROVED', 'REJECTED', 'SUSPENDED') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `reason` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `changed_by_id_user` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_status_history`),
  UNIQUE INDEX `id_status_history_UNIQUE` (`id_status_history` ASC) VISIBLE,
  INDEX `fk_salon_status_history_salons_idx` (`id_salon` ASC) VISIBLE,
  INDEX `fk_salon_status_history_users_idx` (`changed_by_id_user` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  CONSTRAINT `fk_salon_status_history_salons`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_salon_status_history_users`
    FOREIGN KEY (`changed_by_id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`scheduled_reminders`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`scheduled_reminders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_reservation` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to reservation',
  `id_user` BIGINT UNSIGNED NOT NULL COMMENT 'User to receive reminder',
  `reminder_type` ENUM('sms', 'email', 'push_notification', 'in_app') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Type of reminder',
  `trigger_type` ENUM('fixed_time', 'before_appointment', 'custom') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'before_appointment' COMMENT 'When reminder is triggered',
  `minutes_before` INT NULL DEFAULT NULL COMMENT 'Minutes before appointment',
  `scheduled_at` TIMESTAMP NOT NULL COMMENT 'When reminder should be sent',
  `sent_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'When reminder was actually sent',
  `status` ENUM('pending', 'sent', 'failed', 'skipped', 'cancelled') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'pending',
  `subject` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Reminder subject',
  `message` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Reminder message content',
  `metadata` JSON NULL DEFAULT NULL COMMENT 'Additional metadata about reminder',
  `retry_count` INT NOT NULL DEFAULT '0' COMMENT 'Number of retry attempts',
  `error_message` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Error message if failed',
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `scheduled_reminders_id_user_foreign` (`id_user` ASC) VISIBLE,
  INDEX `scheduled_reminders_id_reservation_reminder_type_index` (`id_reservation` ASC, `reminder_type` ASC) VISIBLE,
  INDEX `scheduled_reminders_status_scheduled_at_index` (`status` ASC, `scheduled_at` ASC) VISIBLE,
  INDEX `scheduled_reminders_created_at_index` (`created_at` ASC) VISIBLE,
  INDEX `scheduled_reminders_reminder_type_index` (`reminder_type` ASC) VISIBLE,
  INDEX `scheduled_reminders_scheduled_at_index` (`scheduled_at` ASC) VISIBLE,
  INDEX `scheduled_reminders_status_index` (`status` ASC) VISIBLE,
  CONSTRAINT `scheduled_reminders_id_reservation_foreign`
    FOREIGN KEY (`id_reservation`)
    REFERENCES `khz2t8w7500d3kvr`.`reservations` (`id_reservation`)
    ON DELETE CASCADE,
  CONSTRAINT `scheduled_reminders_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`security_settings`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`security_settings` (
  `id_security_setting` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `two_factor_enabled` TINYINT(1) NOT NULL DEFAULT '0',
  `two_factor_method` ENUM('sms', 'email', 'app') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'email',
  `two_factor_secret` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `login_notifications` TINYINT(1) NOT NULL DEFAULT '1',
  `profile_public` TINYINT(1) NOT NULL DEFAULT '0',
  `show_phone` TINYINT(1) NOT NULL DEFAULT '0',
  `show_email` TINYINT(1) NOT NULL DEFAULT '0',
  `last_2fa_verification` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_security_setting`),
  UNIQUE INDEX `security_settings_id_user_unique` (`id_user` ASC) VISIBLE,
  CONSTRAINT `security_settings_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 4
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`service_features`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`service_features` (
  `id_feature` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` BIGINT UNSIGNED NOT NULL,
  `feature_name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Nom de la fonctionnalité (ex: includes_styling, hot_towel, etc)',
  `feature_value` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Valeur de la fonctionnalité',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_feature`),
  INDEX `service_features_service_id_index` (`service_id` ASC) VISIBLE,
  INDEX `service_features_feature_name_index` (`feature_name` ASC) VISIBLE,
  CONSTRAINT `service_features_service_id_foreign`
    FOREIGN KEY (`service_id`)
    REFERENCES `khz2t8w7500d3kvr`.`services` (`id_service`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`service_packages`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`service_packages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_salon` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to salon',
  `name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Package name',
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Package description',
  `price` DECIMAL(10,2) NOT NULL COMMENT 'Package price',
  `regular_price` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Regular price without discount',
  `discount_percentage` DECIMAL(5,2) NOT NULL DEFAULT '0.00' COMMENT 'Discount percentage',
  `total_duration_minutes` INT NOT NULL DEFAULT '0' COMMENT 'Total duration of all services in minutes',
  `service_count` INT NOT NULL DEFAULT '0' COMMENT 'Number of services in package',
  `service_ids` JSON NULL DEFAULT NULL COMMENT 'Array of included service IDs',
  `service_variants` JSON NULL DEFAULT NULL COMMENT 'Service variant specifications',
  `validity_days` INT NULL DEFAULT NULL COMMENT 'How many days the package is valid for',
  `max_bookings_per_month` INT NULL DEFAULT NULL COMMENT 'Maximum bookings per month',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `is_seasonal` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Is this a seasonal package',
  `season_start` DATE NULL DEFAULT NULL COMMENT 'Season start date',
  `season_end` DATE NULL DEFAULT NULL COMMENT 'Season end date',
  `popularity_score` INT NOT NULL DEFAULT '0' COMMENT 'Popularity ranking',
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `service_packages_id_salon_is_active_index` (`id_salon` ASC, `is_active` ASC) VISIBLE,
  INDEX `service_packages_is_seasonal_season_start_season_end_index` (`is_seasonal` ASC, `season_start` ASC, `season_end` ASC) VISIBLE,
  INDEX `service_packages_popularity_score_index` (`popularity_score` ASC) VISIBLE,
  INDEX `service_packages_created_at_index` (`created_at` ASC) VISIBLE,
  INDEX `service_packages_name_index` (`name` ASC) VISIBLE,
  INDEX `service_packages_is_active_index` (`is_active` ASC) VISIBLE,
  CONSTRAINT `service_packages_id_salon_foreign`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`service_price_history`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`service_price_history` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_service` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to service',
  `id_salon` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to salon',
  `old_price` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Previous price',
  `new_price` DECIMAL(10,2) NOT NULL COMMENT 'New price',
  `percentage_change` DECIMAL(5,2) NULL DEFAULT NULL COMMENT 'Percentage change from old to new price',
  `changed_by` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'User who made the change',
  `change_reason` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Reason for price change',
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Additional notes about the change',
  `effective_date` TIMESTAMP NOT NULL COMMENT 'When the price change is/was effective',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'When the record was created',
  PRIMARY KEY (`id`),
  INDEX `service_price_history_changed_by_foreign` (`changed_by` ASC) VISIBLE,
  INDEX `service_price_history_id_service_effective_date_index` (`id_service` ASC, `effective_date` ASC) VISIBLE,
  INDEX `service_price_history_id_salon_effective_date_index` (`id_salon` ASC, `effective_date` ASC) VISIBLE,
  INDEX `service_price_history_created_at_index` (`created_at` ASC) VISIBLE,
  INDEX `service_price_history_effective_date_index` (`effective_date` ASC) VISIBLE,
  CONSTRAINT `service_price_history_changed_by_foreign`
    FOREIGN KEY (`changed_by`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE SET NULL,
  CONSTRAINT `service_price_history_id_salon_foreign`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `service_price_history_id_service_foreign`
    FOREIGN KEY (`id_service`)
    REFERENCES `khz2t8w7500d3kvr`.`services` (`id_service`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`service_variants`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`service_variants` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Nom de la variante (ex: Coupe seule, Coupe + Barbe)',
  `description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `price` DECIMAL(10,2) NOT NULL COMMENT 'Prix de la variante',
  `duration_minutes` INT NOT NULL COMMENT 'Durée en minutes',
  `display_order` INT NOT NULL DEFAULT '0',
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `service_variants_service_id_index` (`service_id` ASC) VISIBLE,
  INDEX `service_variants_is_active_index` (`is_active` ASC) VISIBLE,
  CONSTRAINT `service_variants_service_id_foreign`
    FOREIGN KEY (`service_id`)
    REFERENCES `khz2t8w7500d3kvr`.`services` (`id_service`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`sessions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`sessions` (
  `id` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `user_agent` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `payload` LONGTEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `sessions_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `sessions_last_activity_index` (`last_activity` ASC) VISIBLE,
  CONSTRAINT `sessions_user_id_foreign`
    FOREIGN KEY (`user_id`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE SET NULL)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`stock_movements`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`stock_movements` (
  `id_movement` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_inventory` BIGINT UNSIGNED NOT NULL,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `quantity_change` INT NOT NULL,
  `movement_type` ENUM('SALE', 'RESTOCK', 'EXPIRED', 'DAMAGED', 'INTERNAL_USE', 'ADJUSTMENT') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `reference_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `reference_type` VARCHAR(50) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_movement`),
  UNIQUE INDEX `id_movement_UNIQUE` (`id_movement` ASC) VISIBLE,
  INDEX `fk_stock_movements_inventory_idx` (`id_inventory` ASC) VISIBLE,
  INDEX `fk_stock_movements_users_idx` (`id_user` ASC) VISIBLE,
  INDEX `idx_movement_type` (`movement_type` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  CONSTRAINT `fk_stock_movements_inventory`
    FOREIGN KEY (`id_inventory`)
    REFERENCES `khz2t8w7500d3kvr`.`inventory` (`id_inventory`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_stock_movements_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`stock_reports`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`stock_reports` (
  `id_report` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_product` BIGINT UNSIGNED NOT NULL,
  `id_salon` BIGINT UNSIGNED NOT NULL,
  `id_reported_by` BIGINT UNSIGNED NOT NULL,
  `reason` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `status` ENUM('active', 'resolved') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'active',
  `reported_at` DATETIME NOT NULL,
  `resolved_at` DATETIME NULL DEFAULT NULL,
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_report`),
  INDEX `id_product` (`id_product` ASC) VISIBLE,
  INDEX `id_salon` (`id_salon` ASC) VISIBLE,
  INDEX `id_reported_by` (`id_reported_by` ASC) VISIBLE,
  CONSTRAINT `stock_reports_ibfk_1`
    FOREIGN KEY (`id_product`)
    REFERENCES `khz2t8w7500d3kvr`.`products` (`id_product`)
    ON DELETE CASCADE,
  CONSTRAINT `stock_reports_ibfk_2`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `stock_reports_ibfk_3`
    FOREIGN KEY (`id_reported_by`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`subscriptions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`subscriptions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `salon_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `plan_name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Nom du plan (Basic, Pro, Premium, etc.)',
  `billing_cycle` ENUM('monthly', 'quarterly', 'yearly') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'monthly',
  `amount` DECIMAL(10,2) NOT NULL COMMENT 'Montant par cycle',
  `currency` VARCHAR(3) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'EUR',
  `status` ENUM('active', 'inactive', 'paused', 'cancelled', 'expired') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'active',
  `start_date` DATE NOT NULL,
  `end_date` DATE NULL DEFAULT NULL,
  `next_billing_date` TIMESTAMP NULL DEFAULT NULL,
  `cancelled_at` TIMESTAMP NULL DEFAULT NULL,
  `features` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Features JSON',
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `subscriptions_salon_id_index` (`salon_id` ASC) VISIBLE,
  INDEX `subscriptions_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `subscriptions_status_index` (`status` ASC) VISIBLE,
  INDEX `subscriptions_next_billing_date_index` (`next_billing_date` ASC) VISIBLE,
  CONSTRAINT `subscriptions_salon_id_foreign`
    FOREIGN KEY (`salon_id`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `subscriptions_user_id_foreign`
    FOREIGN KEY (`user_id`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`system_logs`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`system_logs` (
  `id_log` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NULL DEFAULT NULL,
  `action_type` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `table_name` VARCHAR(50) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `record_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `old_value` JSON NULL DEFAULT NULL,
  `new_value` JSON NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `user_agent` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_log`),
  INDEX `fk_system_logs_users_idx` (`id_user` ASC) VISIBLE,
  INDEX `idx_action_type` (`action_type` ASC) VISIBLE,
  INDEX `idx_created_at` (`created_at` DESC) VISIBLE,
  INDEX `idx_table_record` (`table_name` ASC, `record_id` ASC) VISIBLE,
  CONSTRAINT `fk_system_logs_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE SET NULL
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 166
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`user_consents`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`user_consents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL COMMENT 'User who gave/revoked consent',
  `id_salon` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Salon context (if applicable)',
  `consent_type` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Type: marketing, analytics, cookies, data_processing, third_party, sms, email, push_notifications',
  `consent_description` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Description of what consent covers',
  `status` ENUM('accepted', 'declined', 'revoked', 'pending') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'pending',
  `consent_date` TIMESTAMP NULL DEFAULT NULL COMMENT 'When consent was given/declined',
  `revoked_date` TIMESTAMP NULL DEFAULT NULL COMMENT 'When consent was revoked (if applicable)',
  `version` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Version of terms/policy consented to (for audit trail)',
  `ip_address` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'IP address when consent was given',
  `user_agent` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'User agent when consent was given',
  `channel` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'mobile_app' COMMENT 'Channel: mobile_app, web, email, in_person, sms',
  `revocation_reason` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Reason for revocation if applicable',
  `is_explicit` TINYINT(1) NOT NULL DEFAULT '1' COMMENT 'Whether this was explicit consent or inferred',
  `metadata` JSON NULL DEFAULT NULL COMMENT 'Additional metadata (e.g., campaign source, device info)',
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `unique_user_salon_consent` (`id_user` ASC, `id_salon` ASC, `consent_type` ASC) VISIBLE,
  INDEX `user_consents_id_salon_foreign` (`id_salon` ASC) VISIBLE,
  INDEX `user_consents_id_user_consent_type_index` (`id_user` ASC, `consent_type` ASC) VISIBLE,
  INDEX `user_consents_id_user_status_index` (`id_user` ASC, `status` ASC) VISIBLE,
  INDEX `user_consents_consent_type_status_index` (`consent_type` ASC, `status` ASC) VISIBLE,
  INDEX `user_consents_consent_date_index` (`consent_date` ASC) VISIBLE,
  INDEX `user_consents_revoked_date_index` (`revoked_date` ASC) VISIBLE,
  INDEX `user_consents_consent_type_index` (`consent_type` ASC) VISIBLE,
  INDEX `user_consents_status_index` (`status` ASC) VISIBLE,
  CONSTRAINT `user_consents_id_salon_foreign`
    FOREIGN KEY (`id_salon`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE SET NULL,
  CONSTRAINT `user_consents_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`user_devices`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`user_devices` (
  `id_device` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `expo_push_token` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `device_type` ENUM('ios', 'android', 'web') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `device_id` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `last_active` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_device`),
  UNIQUE INDEX `id_device_UNIQUE` (`id_device` ASC) VISIBLE,
  UNIQUE INDEX `uq_user_device` (`id_user` ASC, `device_id` ASC) VISIBLE,
  INDEX `fk_user_devices_users_idx` (`id_user` ASC) VISIBLE,
  CONSTRAINT `fk_user_devices_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 9
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`user_external_accounts`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`user_external_accounts` (
  `id_account` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `provider` ENUM('google', 'outlook', 'apple') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `external_email` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `access_token` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `refresh_token` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `scope` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_account`),
  UNIQUE INDEX `uq_user_provider` (`id_user` ASC, `provider` ASC) VISIBLE,
  INDEX `fk_external_accounts_users_idx` (`id_user` ASC) VISIBLE,
  INDEX `idx_provider` (`provider` ASC) VISIBLE,
  CONSTRAINT `fk_external_accounts_users`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`user_favorites`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`user_favorites` (
  `id_favorite` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `salon_id` BIGINT UNSIGNED NOT NULL,
  `category` VARCHAR(255) NULL DEFAULT 'FAVORITE' COMMENT 'FAVORITE, RECENT, RECOMMENDED',
  `notes` TEXT NULL DEFAULT NULL,
  `rating_personal` INT NULL DEFAULT NULL COMMENT '1-5 stars',
  `visit_count` INT NULL DEFAULT '0',
  `last_visited` TIMESTAMP NULL DEFAULT NULL,
  `is_notified` TINYINT(1) NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_favorite`),
  INDEX `user_favorites_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `user_favorites_salon_id_index` (`salon_id` ASC) VISIBLE,
  INDEX `user_favorites_user_id_salon_id_index` (`user_id` ASC, `salon_id` ASC) VISIBLE,
  INDEX `user_favorites_category_index` (`category` ASC) VISIBLE,
  CONSTRAINT `user_favorites_ibfk_1`
    FOREIGN KEY (`user_id`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE,
  CONSTRAINT `user_favorites_ibfk_2`
    FOREIGN KEY (`salon_id`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 3
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_0900_ai_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`user_preferences`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`user_preferences` (
  `id_preference` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `notifications` TINYINT NOT NULL DEFAULT '1',
  `email_updates` TINYINT NOT NULL DEFAULT '1',
  `sms_reminders` TINYINT NOT NULL DEFAULT '1',
  `promotional_offers` TINYINT NOT NULL DEFAULT '0',
  `theme_mode` ENUM('light', 'dark') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'light',
  `timezone` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'Africa/Casablanca',
  `color_scheme` VARCHAR(50) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'blue',
  `date_format` VARCHAR(20) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'DD/MM/YYYY',
  `time_format` ENUM('12h', '24h') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT '24h',
  `auto_booking_confirmation` TINYINT NOT NULL DEFAULT '0',
  `profile_visibility` ENUM('public', 'private', 'friends') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'public',
  `show_online_status` TINYINT NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_preference`),
  UNIQUE INDEX `user_preferences_id_user_unique` (`id_user` ASC) VISIBLE,
  INDEX `user_preferences_id_user_foreign` (`id_user` ASC) VISIBLE,
  CONSTRAINT `user_preferences_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 4
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`user_recommendations`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`user_recommendations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL COMMENT 'Reference to user',
  `id_service` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Recommended service',
  `id_barber` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Recommended barber',
  `recommendation_type` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL COMMENT 'Type: based_on_history, popular, trending, personalized',
  `reason` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL COMMENT 'Why this recommendation was made',
  `score` DECIMAL(5,2) NOT NULL DEFAULT '0.00' COMMENT 'Recommendation confidence score 0-100',
  `click_count` INT NOT NULL DEFAULT '0' COMMENT 'Number of times user clicked',
  `impression_count` INT NOT NULL DEFAULT '0' COMMENT 'Number of times shown to user',
  `clicked_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'When user clicked',
  `expires_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'When recommendation expires',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `user_recommendations_id_service_foreign` (`id_service` ASC) VISIBLE,
  INDEX `user_recommendations_id_barber_foreign` (`id_barber` ASC) VISIBLE,
  INDEX `user_recommendations_id_user_recommendation_type_index` (`id_user` ASC, `recommendation_type` ASC) VISIBLE,
  INDEX `user_recommendations_score_index` (`score` ASC) VISIBLE,
  INDEX `user_recommendations_created_at_index` (`created_at` ASC) VISIBLE,
  INDEX `user_recommendations_recommendation_type_index` (`recommendation_type` ASC) VISIBLE,
  CONSTRAINT `user_recommendations_id_barber_foreign`
    FOREIGN KEY (`id_barber`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE SET NULL,
  CONSTRAINT `user_recommendations_id_service_foreign`
    FOREIGN KEY (`id_service`)
    REFERENCES `khz2t8w7500d3kvr`.`services` (`id_service`)
    ON DELETE SET NULL,
  CONSTRAINT `user_recommendations_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`user_sessions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`user_sessions` (
  `id_session` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user` BIGINT UNSIGNED NOT NULL,
  `token_hash` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL,
  `device_name` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `browser` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `os` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `ip_address` VARCHAR(255) CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `last_activity` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT '1',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_session`),
  UNIQUE INDEX `user_sessions_token_hash_unique` (`token_hash` ASC) VISIBLE,
  INDEX `user_sessions_id_user_index` (`id_user` ASC) VISIBLE,
  INDEX `user_sessions_token_hash_index` (`token_hash` ASC) VISIBLE,
  CONSTRAINT `user_sessions_id_user_foreign`
    FOREIGN KEY (`id_user`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
AUTO_INCREMENT = 44
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;


-- -----------------------------------------------------
-- Table `khz2t8w7500d3kvr`.`waitlist`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`waitlist` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `salon_id` BIGINT UNSIGNED NOT NULL,
  `barber_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `service_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `preferred_datetime` DATETIME NOT NULL COMMENT 'Horaire préféré souhaité',
  `position` INT NOT NULL COMMENT 'Position dans la liste d\'attente',
  `status` ENUM('waiting', 'notified', 'confirmed', 'cancelled', 'expired') CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NOT NULL DEFAULT 'waiting',
  `notified_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Expiration de la notification',
  `notes` TEXT CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci' NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `waitlist_user_id_index` (`user_id` ASC) VISIBLE,
  INDEX `waitlist_salon_id_index` (`salon_id` ASC) VISIBLE,
  INDEX `waitlist_barber_id_index` (`barber_id` ASC) VISIBLE,
  INDEX `waitlist_service_id_index` (`service_id` ASC) VISIBLE,
  INDEX `waitlist_status_index` (`status` ASC) VISIBLE,
  INDEX `waitlist_preferred_datetime_index` (`preferred_datetime` ASC) VISIBLE,
  CONSTRAINT `waitlist_barber_id_foreign`
    FOREIGN KEY (`barber_id`)
    REFERENCES `khz2t8w7500d3kvr`.`barbers` (`id_barber`)
    ON DELETE SET NULL,
  CONSTRAINT `waitlist_salon_id_foreign`
    FOREIGN KEY (`salon_id`)
    REFERENCES `khz2t8w7500d3kvr`.`salons` (`id_salon`)
    ON DELETE CASCADE,
  CONSTRAINT `waitlist_service_id_foreign`
    FOREIGN KEY (`service_id`)
    REFERENCES `khz2t8w7500d3kvr`.`services` (`id_service`)
    ON DELETE SET NULL,
  CONSTRAINT `waitlist_user_id_foreign`
    FOREIGN KEY (`user_id`)
    REFERENCES `khz2t8w7500d3kvr`.`users` (`id_user`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;

USE `jx5lkx19j5ly39me` ;

-- -----------------------------------------------------
-- Placeholder table for view `jx5lkx19j5ly39me`.`salon_dashboard_stats`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`salon_dashboard_stats` (`id_salon` INT, `name` INT, `rating` INT, `total_reviews` INT, `total_reservations` INT, `unique_clients` INT, `total_revenue` INT, `avg_reservation_value` INT, `total_barbers` INT, `first_reservation_date` INT, `last_reservation_date` INT);

-- -----------------------------------------------------
-- Placeholder table for view `jx5lkx19j5ly39me`.`todays_reservations`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `jx5lkx19j5ly39me`.`todays_reservations` (`id_reservation` INT, `id_client` INT, `id_salon` INT, `reservation_date` INT, `start_time` INT, `end_time` INT, `total_price` INT, `status` INT, `client_user_id` INT, `client_name` INT, `client_phone` INT, `salon_name` INT, `barber_name` INT, `service_name` INT, `service_start_time` INT, `service_end_time` INT, `service_status` INT);

-- -----------------------------------------------------
-- View `jx5lkx19j5ly39me`.`salon_dashboard_stats`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `jx5lkx19j5ly39me`.`salon_dashboard_stats`;
USE `jx5lkx19j5ly39me`;
CREATE  OR REPLACE ALGORITHM=UNDEFINED DEFINER=`yabnhl29nfl1d5xs`@`%` SQL SECURITY DEFINER VIEW `jx5lkx19j5ly39me`.`salon_dashboard_stats` AS select `s`.`id_salon` AS `id_salon`,`s`.`name` AS `name`,`s`.`rating` AS `rating`,`s`.`total_reviews` AS `total_reviews`,count(distinct `r`.`id_reservation`) AS `total_reservations`,count(distinct `r`.`id_client`) AS `unique_clients`,coalesce(sum((case when (`r`.`status` = 'COMPLETED') then `r`.`total_price` else 0 end)),0) AS `total_revenue`,avg((case when (`r`.`status` = 'COMPLETED') then `r`.`total_price` else NULL end)) AS `avg_reservation_value`,count(distinct `b`.`id_barber`) AS `total_barbers`,min(`r`.`reservation_date`) AS `first_reservation_date`,max(`r`.`reservation_date`) AS `last_reservation_date` from ((`jx5lkx19j5ly39me`.`salons` `s` left join `jx5lkx19j5ly39me`.`reservations` `r` on((`s`.`id_salon` = `r`.`id_salon`))) left join `jx5lkx19j5ly39me`.`barbers` `b` on((`s`.`id_salon` = `b`.`id_salon`))) where (`s`.`is_active` = true) group by `s`.`id_salon`,`s`.`name`,`s`.`rating`,`s`.`total_reviews`;

-- -----------------------------------------------------
-- View `jx5lkx19j5ly39me`.`todays_reservations`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `jx5lkx19j5ly39me`.`todays_reservations`;
USE `jx5lkx19j5ly39me`;
CREATE  OR REPLACE ALGORITHM=UNDEFINED DEFINER=`yabnhl29nfl1d5xs`@`%` SQL SECURITY DEFINER VIEW `jx5lkx19j5ly39me`.`todays_reservations` AS select `r`.`id_reservation` AS `id_reservation`,`r`.`id_client` AS `id_client`,`r`.`id_salon` AS `id_salon`,`r`.`reservation_date` AS `reservation_date`,`r`.`start_time` AS `start_time`,`r`.`end_time` AS `end_time`,`r`.`total_price` AS `total_price`,`r`.`status` AS `status`,`c`.`id_user` AS `client_user_id`,`u`.`name` AS `client_name`,`u`.`phone_number` AS `client_phone`,`s`.`name` AS `salon_name`,`ub`.`name` AS `barber_name`,`sv`.`name` AS `service_name`,`rs`.`start_time` AS `service_start_time`,`rs`.`end_time` AS `service_end_time`,`rs`.`status` AS `service_status` from (((((((`jx5lkx19j5ly39me`.`reservations` `r` join `jx5lkx19j5ly39me`.`clients` `c` on((`r`.`id_client` = `c`.`id_clients`))) join `jx5lkx19j5ly39me`.`users` `u` on((`c`.`id_user` = `u`.`id_user`))) join `jx5lkx19j5ly39me`.`salons` `s` on((`r`.`id_salon` = `s`.`id_salon`))) join `jx5lkx19j5ly39me`.`reservation_services` `rs` on((`r`.`id_reservation` = `rs`.`id_reservation`))) join `jx5lkx19j5ly39me`.`services` `sv` on((`rs`.`id_service` = `sv`.`id_service`))) join `jx5lkx19j5ly39me`.`barbers` `b` on((`rs`.`id_barber` = `b`.`id_barber`))) join `jx5lkx19j5ly39me`.`users` `ub` on((`b`.`id_user` = `ub`.`id_user`))) where (`r`.`reservation_date` = curdate()) order by `r`.`start_time`,`rs`.`order_index`;
USE `khz2t8w7500d3kvr` ;

-- -----------------------------------------------------
-- Placeholder table for view `khz2t8w7500d3kvr`.`todays_reservations`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `khz2t8w7500d3kvr`.`todays_reservations` (`id_reservation` INT, `id_client` INT, `id_salon` INT, `reservation_date` INT, `start_time` INT, `end_time` INT, `total_price` INT, `status` INT, `client_user_id` INT, `client_name` INT, `client_phone` INT, `salon_name` INT, `barber_name` INT, `service_name` INT, `service_start_time` INT, `service_end_time` INT, `service_status` INT);

-- -----------------------------------------------------
-- View `khz2t8w7500d3kvr`.`todays_reservations`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `khz2t8w7500d3kvr`.`todays_reservations`;
USE `khz2t8w7500d3kvr`;
CREATE  OR REPLACE ALGORITHM=UNDEFINED DEFINER=`xu2iezts3ucvtwdc`@`%` SQL SECURITY DEFINER VIEW `khz2t8w7500d3kvr`.`todays_reservations` AS select 1 AS `id_reservation`,1 AS `id_client`,1 AS `id_salon`,1 AS `reservation_date`,1 AS `start_time`,1 AS `end_time`,1 AS `total_price`,1 AS `status`,1 AS `client_user_id`,1 AS `client_name`,1 AS `client_phone`,1 AS `salon_name`,1 AS `barber_name`,1 AS `service_name`,1 AS `service_start_time`,1 AS `service_end_time`,1 AS `service_status`;
USE `jx5lkx19j5ly39me`;

DELIMITER $$
USE `jx5lkx19j5ly39me`$$
CREATE
DEFINER=`yabnhl29nfl1d5xs`@`%`
TRIGGER `jx5lkx19j5ly39me`.`update_client_stats_after_reservation`
AFTER UPDATE ON `jx5lkx19j5ly39me`.`reservations`
FOR EACH ROW
BEGIN
    IF NEW.status = 'COMPLETED' AND OLD.status != 'COMPLETED' THEN
        UPDATE clients 
        SET 
            number_of_visits = number_of_visits + 1,
            total_spent = total_spent + NEW.total_price,
            last_visit_date = NEW.reservation_date
        WHERE id_clients = NEW.id_client;
    END IF;
END$$

USE `jx5lkx19j5ly39me`$$
CREATE
DEFINER=`yabnhl29nfl1d5xs`@`%`
TRIGGER `jx5lkx19j5ly39me`.`update_conversation_last_message`
AFTER INSERT ON `jx5lkx19j5ly39me`.`messages`
FOR EACH ROW
BEGIN
    UPDATE conversations 
    SET last_message_at = NEW.created_at,
        updated_at = NOW(),
        unread_count_one = CASE 
            WHEN participant_one = NEW.sender_id THEN unread_count_one 
            ELSE unread_count_one + 1 
        END,
        unread_count_two = CASE 
            WHEN participant_two = NEW.sender_id THEN unread_count_two 
            ELSE unread_count_two + 1 
        END
    WHERE id_conversation = NEW.id_conversation;
END$$

USE `jx5lkx19j5ly39me`$$
CREATE
DEFINER=`yabnhl29nfl1d5xs`@`%`
TRIGGER `jx5lkx19j5ly39me`.`update_inventory_after_product_sale`
AFTER INSERT ON `jx5lkx19j5ly39me`.`reservation_products`
FOR EACH ROW
BEGIN
    DECLARE salon_id_val BIGINT UNSIGNED;
    DECLARE client_id_val BIGINT UNSIGNED;
    DECLARE inventory_id_val BIGINT UNSIGNED;
    
    -- Récupérer l'ID du salon, du client et de l'inventaire
    SELECT r.id_salon, r.id_client, i.id_inventory 
    INTO salon_id_val, client_id_val, inventory_id_val
    FROM reservation_services rs
    JOIN reservations r ON rs.id_reservation = r.id_reservation
    JOIN inventory i ON i.id_salon = r.id_salon AND i.id_product = NEW.id_product
    WHERE rs.id_res_service = NEW.id_res_service;
    
    IF inventory_id_val IS NOT NULL THEN
        -- Mettre à jour l'inventaire
        UPDATE inventory i
        SET i.quantity = i.quantity - NEW.quantity,
            i.updated_at = NOW()
        WHERE i.id_inventory = inventory_id_val;
        
        -- Enregistrer le mouvement de stock
        INSERT INTO stock_movements (
            id_inventory, 
            id_user, 
            quantity_change, 
            movement_type, 
            reference_id, 
            reference_type,
            notes
        ) VALUES (
            inventory_id_val,
            client_id_val,
            -NEW.quantity,
            'SALE',
            NEW.id_reservation_product,
            'reservation_products',
            CONCAT('Sale for reservation product #', NEW.id_reservation_product)
        );
    END IF;
END$$

USE `jx5lkx19j5ly39me`$$
CREATE
DEFINER=`yabnhl29nfl1d5xs`@`%`
TRIGGER `jx5lkx19j5ly39me`.`update_barber_rating_after_review`
AFTER INSERT ON `jx5lkx19j5ly39me`.`reviews`
FOR EACH ROW
BEGIN
    DECLARE avg_rating DECIMAL(3,2);
    DECLARE total_count INT;
    
    IF NEW.id_barber IS NOT NULL THEN
        SELECT AVG(rating), COUNT(*) 
        INTO avg_rating, total_count
        FROM reviews 
        WHERE id_barber = NEW.id_barber 
        AND is_visible = TRUE;
        
        UPDATE barbers 
        SET average_rating = COALESCE(avg_rating, 0.00),
            number_of_reviews = total_count
        WHERE id_barber = NEW.id_barber;
    END IF;
END$$

USE `jx5lkx19j5ly39me`$$
CREATE
DEFINER=`yabnhl29nfl1d5xs`@`%`
TRIGGER `jx5lkx19j5ly39me`.`update_salon_rating_after_review`
AFTER INSERT ON `jx5lkx19j5ly39me`.`reviews`
FOR EACH ROW
BEGIN
    DECLARE avg_rating DECIMAL(3,2);
    DECLARE total_count INT;
    
    SELECT AVG(rating), COUNT(*) 
    INTO avg_rating, total_count
    FROM reviews 
    WHERE id_salon = NEW.id_salon 
    AND is_visible = TRUE;
    
    UPDATE salons 
    SET rating = COALESCE(avg_rating, 0.00),
        total_reviews = total_count
    WHERE id_salon = NEW.id_salon;
END$$


DELIMITER ;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
