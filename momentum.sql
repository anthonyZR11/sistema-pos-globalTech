-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.32-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for sistema_venta_chimbote
CREATE DATABASE IF NOT EXISTS `sistema_venta_chimbote` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `sistema_venta_chimbote`;

-- Dumping structure for table sistema_venta_chimbote.account_banks
CREATE TABLE IF NOT EXISTS `account_banks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.account_banks: ~0 rows (approximately)

-- Dumping structure for table sistema_venta_chimbote.brands
CREATE TABLE IF NOT EXISTS `brands` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.brands: ~0 rows (approximately)

-- Dumping structure for table sistema_venta_chimbote.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.categories: ~0 rows (approximately)

-- Dumping structure for table sistema_venta_chimbote.companies
CREATE TABLE IF NOT EXISTS `companies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `address` varchar(200) NOT NULL,
  `ruc` int(11) NOT NULL,
  `cellphone` int(11) NOT NULL,
  `phone` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.companies: ~0 rows (approximately)

-- Dumping structure for table sistema_venta_chimbote.currencies
CREATE TABLE IF NOT EXISTS `currencies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(20) NOT NULL,
  `fullName` varchar(50) NOT NULL,
  `symbol` varchar(10) NOT NULL,
  `country` varchar(50) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.currencies: ~0 rows (approximately)

-- Dumping structure for table sistema_venta_chimbote.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `cellphone` varchar(15) DEFAULT NULL,
  `currency_id` int(11) NOT NULL,
  `dni_or_ruc` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('pendiente','enviado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
  `account_bank_id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email` (`email`),
  KEY `dni_or_ruc` (`dni_or_ruc`),
  KEY `user_id` (`user_id`),
  KEY `account_bank_id` (`account_bank_id`),
  KEY `country_id` (`country_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.orders: ~0 rows (approximately)

-- Dumping structure for table sistema_venta_chimbote.order_detail
CREATE TABLE IF NOT EXISTS `order_detail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(11,2) NOT NULL,
  `total` decimal(11,2) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  KEY `service_id` (`service_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.order_detail: ~0 rows (approximately)

-- Dumping structure for table sistema_venta_chimbote.permissions
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` varchar(150) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `name` (`name`) USING BTREE,
  KEY `status` (`status`) USING BTREE,
  KEY `created_at` (`created_at`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.permissions: ~4 rows (approximately)
INSERT IGNORE INTO `permissions` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 'view', NULL, 1, '2025-04-26 00:14:33', NULL, NULL),
	(2, 'read', NULL, 1, '2025-04-26 00:14:43', NULL, NULL),
	(3, 'create', NULL, 1, '2025-04-26 00:14:54', NULL, NULL),
	(4, 'delete', NULL, 1, '2025-04-26 00:15:03', NULL, NULL);

-- Dumping structure for table sistema_venta_chimbote.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `slug` varchar(200) NOT NULL,
  `brand_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `model` varchar(200) NOT NULL DEFAULT '',
  `currency_id` int(11) NOT NULL,
  `price_base` decimal(11,2) NOT NULL,
  `price_discount` decimal(11,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.products: ~0 rows (approximately)

-- Dumping structure for table sistema_venta_chimbote.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` varchar(150) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.roles: ~2 rows (approximately)
INSERT IGNORE INTO `roles` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 'admin', 'admin', 1, '2025-04-26 00:13:05', NULL, NULL),
	(2, 'reader', 'reader', 1, '2025-05-01 22:11:07', '2025-05-01 22:11:09', NULL);

-- Dumping structure for table sistema_venta_chimbote.role_permission
CREATE TABLE IF NOT EXISTS `role_permission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_id_permission_id` (`role_id`,`permission_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.role_permission: ~4 rows (approximately)
INSERT IGNORE INTO `role_permission` (`id`, `role_id`, `permission_id`) VALUES
	(1, 1, 1),
	(2, 1, 2),
	(3, 1, 3),
	(4, 1, 4);

-- Dumping structure for table sistema_venta_chimbote.role_view
CREATE TABLE IF NOT EXISTS `role_view` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `view_id` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `role_id_view_id` (`role_id`,`view_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.role_view: ~7 rows (approximately)
INSERT IGNORE INTO `role_view` (`id`, `role_id`, `view_id`) VALUES
	(1, 1, 1),
	(2, 1, 2),
	(3, 1, 3),
	(4, 1, 4),
	(5, 1, 5),
	(6, 2, 1),
	(7, 2, 2);

-- Dumping structure for table sistema_venta_chimbote.services
CREATE TABLE IF NOT EXISTS `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `slug` varchar(200) NOT NULL,
  `category_id` int(11) NOT NULL,
  `currency_id` int(11) NOT NULL,
  `price_base` decimal(11,2) NOT NULL,
  `price_discount` decimal(11,2) NOT NULL,
  `image` text DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.services: ~0 rows (approximately)

-- Dumping structure for table sistema_venta_chimbote.transactions_all
CREATE TABLE IF NOT EXISTS `transactions_all` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `serverDate` varchar(50) DEFAULT NULL,
  `account_bank_id` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `orderId` int(11) NOT NULL,
  `transaction` varchar(50) DEFAULT NULL,
  `amount` decimal(11,2) DEFAULT NULL,
  `currency_id` char(3) DEFAULT NULL,
  `reference` varchar(50) DEFAULT NULL,
  `merchant` varchar(50) DEFAULT NULL,
  `transactionDate` datetime DEFAULT NULL,
  `verified` char(1) DEFAULT '0',
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `orderId` (`orderId`) USING BTREE,
  KEY `created_at` (`created_at`) USING BTREE,
  KEY `status` (`status`) USING BTREE,
  KEY `orderId_date` (`orderId`,`created_at`) USING BTREE,
  KEY `status_date` (`status`,`created_at`) USING BTREE,
  KEY `status_orderId_date` (`status`,`orderId`,`created_at`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.transactions_all: ~0 rows (approximately)

-- Dumping structure for table sistema_venta_chimbote.transactions_manual
CREATE TABLE IF NOT EXISTS `transactions_manual` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `serverDate` varchar(50) DEFAULT NULL,
  `account_bank_id` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `orderId` int(11) NOT NULL,
  `transaction` varchar(50) DEFAULT NULL,
  `amount` decimal(11,2) DEFAULT NULL,
  `currency_id` int(11) DEFAULT NULL,
  `reference` varchar(50) DEFAULT NULL,
  `transactionDate` datetime DEFAULT NULL,
  `voucherLink` varchar(400) DEFAULT NULL,
  `verified` char(1) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `orderId` (`orderId`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.transactions_manual: ~0 rows (approximately)

-- Dumping structure for table sistema_venta_chimbote.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `firstName` varchar(60) NOT NULL,
  `lastName` varchar(60) NOT NULL,
  `fullName` varchar(120) NOT NULL,
  `email` varchar(80) NOT NULL,
  `password` varchar(120) NOT NULL,
  `role_id` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `photo` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.users: ~2 rows (approximately)
INSERT IGNORE INTO `users` (`id`, `firstName`, `lastName`, `fullName`, `email`, `password`, `role_id`, `status`, `photo`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 'tony', 'zavaleta', 'anthony zavaleta', 'tony@gmail.com', '$argon2i$v=19$m=65536,t=4,p=1$ZXRVcGlKektwUjBGaWNUcw$hVnVN3xq/V8DfuhdIsBNSJXfQj0Cq5B70/XtzkdY8iI', 1, 1, 'user8', '2025-04-26 00:12:32', '2025-05-04 00:23:26', NULL),
	(2, 'aziel', 'zavaleta', 'aziel zavaleta', 'aziel@gmail.com', '$argon2i$v=19$m=65536,t=4,p=1$ZXRVcGlKektwUjBGaWNUcw$hVnVN3xq/V8DfuhdIsBNSJXfQj0Cq5B70/XtzkdY8iI', 2, 1, 'user6', '2025-04-26 00:12:32', '2025-05-04 00:23:28', NULL);

-- Dumping structure for table sistema_venta_chimbote.views
CREATE TABLE IF NOT EXISTS `views` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `file` varchar(100) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `class` varchar(50) DEFAULT NULL,
  `parent_id` tinyint(4) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `name` (`name`) USING BTREE,
  KEY `status` (`status`) USING BTREE,
  KEY `created_at` (`created_at`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table sistema_venta_chimbote.views: ~5 rows (approximately)
INSERT IGNORE INTO `views` (`id`, `name`, `file`, `icon`, `class`, `parent_id`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 'usuarios', NULL, 'bi bi-speedometer', 'nav-icon', NULL, 1, '2025-04-26 00:14:10', '2025-04-26 01:00:28', NULL),
	(2, 'gestor de usuarios', 'usuarios', 'bi bi-circle', 'nav-icon', 1, 1, '2025-04-26 00:14:10', '2025-05-04 16:58:43', NULL),
	(3, 'roles y permisos', 'roles', 'bi bi-circle', 'nav-icon', 1, 1, '2025-04-26 00:14:10', '2025-05-04 16:59:03', NULL),
	(4, 'empresa', NULL, 'bi bi-speedometer', 'nav-icon', NULL, 1, '2025-04-26 00:14:10', '2025-04-26 01:41:22', NULL),
	(5, 'datos de la empresa', 'companies', 'bi bi-circle', 'nav-icon', 4, 1, '2025-04-26 00:14:10', '2025-04-26 02:02:45', NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
