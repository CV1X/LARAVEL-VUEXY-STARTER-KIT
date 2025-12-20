-- --------------------------------------------------------
-- Host:                         localhost
-- Server version:               10.4.32-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for ecom_wms
CREATE DATABASE IF NOT EXISTS `ecom_wms` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `ecom_wms`;

-- Dumping structure for table ecom_wms.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ecom_wms.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table ecom_wms.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ecom_wms.migrations: ~17 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2025_12_02_144630_update_users_table_structure', 2),
	(5, '2025_12_02_145904_drop_unused_queue_tables', 3),
	(6, '2025_12_02_195114_create_user_roles_table', 4),
	(7, '2025_12_02_195119_create_permissions_table', 4),
	(8, '2025_12_02_195123_create_role_permissions_table', 4),
	(9, '2025_12_02_195127_create_user_permission_overrides_table', 4),
	(10, '2014_10_12_000000_create_users_table', 5),
	(11, '2014_10_12_100000_create_password_reset_tokens_table', 5),
	(12, '2014_10_12_100000_create_password_resets_table', 5),
	(13, '2019_08_19_000000_create_failed_jobs_table', 5),
	(14, '2019_12_14_000001_create_personal_access_tokens_table', 5),
	(15, '2025_01_01_000000_create_rbac_tables', 6),
	(16, '2025_01_01_000001_create_warehouses_table', 7),
	(17, '2025_01_01_000002_add_dev_role', 7);

-- Dumping structure for table ecom_wms.permissions
CREATE TABLE IF NOT EXISTS `permissions` (
  `id_permission` int(11) NOT NULL AUTO_INCREMENT,
  `permission_id_warehouse` int(11) DEFAULT NULL,
  `permission_module` varchar(50) DEFAULT NULL,
  `permission_action` varchar(50) DEFAULT NULL,
  `permission_description` varchar(255) DEFAULT NULL,
  `permission_category` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_permission`),
  UNIQUE KEY `unique_permission` (`permission_module`,`permission_action`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table ecom_wms.permissions: ~29 rows (approximately)
INSERT INTO `permissions` (`id_permission`, `permission_id_warehouse`, `permission_module`, `permission_action`, `permission_description`, `permission_category`) VALUES
	(1, 1, 'Utilizatori', 'Vizualizare', 'Permite Vizualizare pentru modulul Utilizatori', 'General'),
	(2, 1, 'Utilizatori', 'Creare', 'Permite Creare pentru modulul Utilizatori', 'General'),
	(3, 1, 'Utilizatori', 'Editare', 'Permite Editare pentru modulul Utilizatori', 'General'),
	(4, 1, 'Utilizatori', 'Stergere', 'Permite Stergere pentru modulul Utilizatori', 'General'),
	(5, 1, 'Produse', 'Vizualizare', 'Permite Vizualizare pentru modulul Produse', 'General'),
	(6, 1, 'Produse', 'Creare', 'Permite Creare pentru modulul Produse', 'General'),
	(7, 1, 'Produse', 'Editare', 'Permite Editare pentru modulul Produse', 'General'),
	(8, 1, 'Produse', 'Stergere', 'Permite Stergere pentru modulul Produse', 'General'),
	(9, 1, 'Comenzi', 'Vizualizare', 'Permite Vizualizare pentru modulul Comenzi', 'General'),
	(10, 1, 'Comenzi', 'Creare', 'Permite Creare pentru modulul Comenzi', 'General'),
	(11, 1, 'Comenzi', 'Editare', 'Permite Editare pentru modulul Comenzi', 'General'),
	(12, 1, 'Comenzi', 'Stergere', 'Permite Stergere pentru modulul Comenzi', 'General'),
	(13, 1, 'Integrari', 'Vizualizare', 'Permite Vizualizare pentru modulul Integrari', 'General'),
	(14, 1, 'Integrari', 'Creare', 'Permite Creare pentru modulul Integrari', 'General'),
	(15, 1, 'Integrari', 'Editare', 'Permite Editare pentru modulul Integrari', 'General'),
	(16, 1, 'Integrari', 'Stergere', 'Permite Stergere pentru modulul Integrari', 'General'),
	(17, 1, 'Coduri postale', 'Vizualizare', 'Permite Vizualizare pentru modulul Coduri postale', 'General'),
	(18, 1, 'Coduri postale', 'Creare', 'Permite Creare pentru modulul Coduri postale', 'General'),
	(19, 1, 'Coduri postale', 'Editare', 'Permite Editare pentru modulul Coduri postale', 'General'),
	(20, 1, 'Coduri postale', 'Stergere', 'Permite Stergere pentru modulul Coduri postale', 'General'),
	(21, 1, 'Inbound', 'Vizualizare', 'Permite Vizualizare pentru modulul Inbound', 'General'),
	(22, 1, 'Inbound', 'Creare', 'Permite Creare pentru modulul Inbound', 'General'),
	(23, 1, 'Inbound', 'Editare', 'Permite Editare pentru modulul Inbound', 'General'),
	(24, 1, 'Inbound', 'Stergere', 'Permite Stergere pentru modulul Inbound', 'General'),
	(25, 1, 'Dashboard', 'Vizualizare', 'Vizualizare dashboard', NULL),
	(26, 1, 'Roluri', 'Vizualizare', NULL, NULL),
	(27, 1, 'Roluri', 'Creare', NULL, NULL),
	(28, 1, 'Roluri', 'Editare', NULL, NULL),
	(29, 1, 'Roluri', 'Stergere', NULL, NULL),
	(30, 1, 'Permisiuni', 'Editare', NULL, NULL);

-- Dumping structure for table ecom_wms.role_permissions
CREATE TABLE IF NOT EXISTS `role_permissions` (
  `id_rp` int(11) NOT NULL AUTO_INCREMENT,
  `rp_id_role` int(11) NOT NULL,
  `rp_id_permission` int(11) NOT NULL,
  PRIMARY KEY (`id_rp`),
  UNIQUE KEY `unique_role_permission` (`rp_id_role`,`rp_id_permission`)
) ENGINE=InnoDB AUTO_INCREMENT=86 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table ecom_wms.role_permissions: ~74 rows (approximately)
INSERT INTO `role_permissions` (`id_rp`, `rp_id_role`, `rp_id_permission`) VALUES
	(1, 7, 1),
	(2, 7, 5),
	(3, 7, 9),
	(4, 7, 13),
	(5, 7, 17),
	(6, 7, 21),
	(7, 7, 2),
	(8, 7, 3),
	(9, 7, 4),
	(10, 7, 6),
	(11, 7, 7),
	(12, 7, 8),
	(13, 7, 10),
	(14, 7, 11),
	(15, 7, 12),
	(16, 7, 14),
	(17, 7, 15),
	(18, 7, 16),
	(19, 7, 18),
	(20, 7, 19),
	(21, 7, 20),
	(22, 7, 22),
	(23, 7, 23),
	(24, 7, 24),
	(25, 8, 1),
	(26, 8, 2),
	(27, 8, 5),
	(28, 8, 6),
	(29, 8, 13),
	(30, 8, 16),
	(31, 8, 21),
	(32, 8, 24),
	(33, 2, 1),
	(34, 2, 2),
	(35, 2, 3),
	(36, 2, 4),
	(37, 2, 5),
	(38, 2, 6),
	(39, 2, 7),
	(40, 2, 8),
	(41, 2, 9),
	(42, 2, 10),
	(43, 2, 11),
	(44, 2, 12),
	(45, 2, 13),
	(46, 2, 14),
	(47, 2, 15),
	(48, 2, 16),
	(49, 2, 17),
	(50, 2, 18),
	(51, 2, 19),
	(52, 2, 20),
	(53, 2, 21),
	(54, 2, 22),
	(55, 2, 23),
	(56, 2, 24),
	(59, 3, 5),
	(60, 3, 6),
	(61, 3, 9),
	(62, 3, 10),
	(66, 3, 17),
	(67, 3, 19),
	(68, 3, 21),
	(69, 3, 23),
	(71, 3, 7),
	(72, 3, 11),
	(73, 3, 18),
	(74, 3, 22),
	(75, 2, 25),
	(76, 2, 26),
	(77, 2, 27),
	(78, 2, 28),
	(79, 2, 29),
	(80, 2, 30);

-- Dumping structure for table ecom_wms.users
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_name` varchar(55) DEFAULT NULL,
  `user_email` varchar(55) DEFAULT NULL,
  `user_password` varchar(255) DEFAULT NULL,
  `user_role` int(11) DEFAULT NULL,
  `user_id_warehouse` int(11) DEFAULT NULL,
  `user_status` enum('active','inactive') DEFAULT 'active',
  `user_created_by` int(11) DEFAULT NULL,
  `user_created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_user`) USING BTREE,
  UNIQUE KEY `users_email_unique` (`user_email`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ecom_wms.users: ~2 rows (approximately)
INSERT INTO `users` (`id_user`, `user_name`, `user_email`, `user_password`, `user_role`, `user_id_warehouse`, `user_status`, `user_created_by`, `user_created_at`) VALUES
	(1, 'Admin', 'admin@ecom-wms.ro', '$2y$12$zfTwq7Mhjvn0u81csDC/V..nfuuH4CeZI35v8bffwOBfig4.Ri24W', 3, 1, 'active', 4, '2025-12-03 15:45:46'),
	(4, 'Raul Covaci', 'raul.cvx@gmail.com', '$2y$10$CigsUE/poJfuv49o/DBkze5uF03f1ViaGX/l8RoMYgwT7bpy9iptq', 1, 1, 'active', 4, '2025-12-03 11:52:55');

-- Dumping structure for table ecom_wms.user_permission_overrides
CREATE TABLE IF NOT EXISTS `user_permission_overrides` (
  `id_upo` int(11) NOT NULL AUTO_INCREMENT,
  `upo_id_user` int(11) NOT NULL,
  `upo_id_permission` int(11) NOT NULL,
  `upo_granted` tinyint(1) NOT NULL,
  PRIMARY KEY (`id_upo`),
  UNIQUE KEY `unique_user_permission` (`upo_id_user`,`upo_id_permission`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table ecom_wms.user_permission_overrides: ~0 rows (approximately)
INSERT INTO `user_permission_overrides` (`id_upo`, `upo_id_user`, `upo_id_permission`, `upo_granted`) VALUES
	(1, 1, 25, 1);

-- Dumping structure for table ecom_wms.user_roles
CREATE TABLE IF NOT EXISTS `user_roles` (
  `id_role` int(11) NOT NULL AUTO_INCREMENT,
  `role_id_warehouse` int(11) DEFAULT NULL,
  `role_name` varchar(50) DEFAULT NULL,
  `role_is_default` tinyint(1) DEFAULT 0,
  `role_created_by` int(11) DEFAULT NULL,
  `role_created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_role`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table ecom_wms.user_roles: ~5 rows (approximately)
INSERT INTO `user_roles` (`id_role`, `role_id_warehouse`, `role_name`, `role_is_default`, `role_created_by`, `role_created_at`) VALUES
	(1, NULL, 'Dev', 0, NULL, '2025-12-03 13:44:47'),
	(2, NULL, 'Admin', 1, NULL, '2025-12-03 13:25:24'),
	(3, NULL, 'Operator', 1, NULL, '2025-12-03 13:25:24'),
	(7, NULL, 'test', 0, 4, '2025-12-04 09:13:21');

-- Dumping structure for table ecom_wms.warehouses
CREATE TABLE IF NOT EXISTS `warehouses` (
  `id_warehouse` int(11) NOT NULL AUTO_INCREMENT,
  `warehouse_name` varchar(50) DEFAULT NULL,
  `warehouse_nume_firma` varchar(50) DEFAULT NULL,
  `warehouse_cui_firma` varchar(50) DEFAULT NULL,
  `warehouse_status` enum('active','inactive') DEFAULT 'active',
  `warehouse_user_responsabil` int(11) DEFAULT NULL,
  `warehouse_created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_warehouse`),
  KEY `id_warehouse` (`id_warehouse`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table ecom_wms.warehouses: ~1 rows (approximately)
INSERT INTO `warehouses` (`id_warehouse`, `warehouse_name`, `warehouse_nume_firma`, `warehouse_cui_firma`, `warehouse_status`, `warehouse_user_responsabil`, `warehouse_created_at`) VALUES
	(1, 'Depozit Seri', 'SEAL AUTO SRL', '35082151', 'active', NULL, '2025-12-03 15:09:29');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
