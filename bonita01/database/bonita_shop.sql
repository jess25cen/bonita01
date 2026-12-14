-- =========================================================================
-- Bonita Shop - Base de Datos MySQL (Opcional / Lista para phpMyAdmin)
-- Base de datos: bonita_shop
-- =========================================================================

CREATE DATABASE IF NOT EXISTS `bonita_shop`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `bonita_shop`;

-- Tabla de Categorías
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(80) NOT NULL UNIQUE,
  `name` VARCHAR(120) NOT NULL,
  `short_name` VARCHAR(80) NOT NULL,
  `icon` VARCHAR(80) NOT NULL,
  `description` TEXT NULL,
  `image` VARCHAR(255) NULL,
  `sort_order` INT UNSIGNED DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de Productos
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(160) NOT NULL,
  `slug` VARCHAR(160) NOT NULL UNIQUE,
  `brand` VARCHAR(100) DEFAULT 'Bonita Beauty',
  `price` INT UNSIGNED NOT NULL,
  `old_price` INT UNSIGNED NULL,
  `stock` INT UNSIGNED DEFAULT 15,
  `presentation` VARCHAR(140) NULL,
  `description` TEXT NULL,
  `image` VARCHAR(255) NOT NULL,
  `is_featured` TINYINT(1) DEFAULT 0,
  `is_offer` TINYINT(1) DEFAULT 0,
  `is_new` TINYINT(1) DEFAULT 0,
  `active` TINYINT(1) DEFAULT 1,
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de Cursos de Belleza
CREATE TABLE IF NOT EXISTS `courses` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(120) NOT NULL UNIQUE,
  `name` VARCHAR(160) NOT NULL,
  `short_name` VARCHAR(100) NOT NULL,
  `icon` VARCHAR(80) NOT NULL,
  `modality` VARCHAR(120) NOT NULL,
  `duration` VARCHAR(120) NOT NULL,
  `schedule` VARCHAR(140) NOT NULL,
  `price` INT UNSIGNED NOT NULL,
  `includes_kit` VARCHAR(220) NULL,
  `certificate` VARCHAR(180) NULL,
  `description` TEXT NOT NULL,
  `topics` JSON NULL,
  `image` VARCHAR(255) NOT NULL,
  `sort_order` INT UNSIGNED DEFAULT 0,
  `active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de Consultas / Contacto / Preinscripciones
CREATE TABLE IF NOT EXISTS `inquiries` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(140) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `email` VARCHAR(140) NULL,
  `subject` VARCHAR(180) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
