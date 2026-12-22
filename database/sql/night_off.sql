-- Manual Night Off. phpMyAdmin e ekbar run korte hobe.
-- is_off = 1: Night Off dewa, 0: auto Night Off batil. Row na thakle auto.
CREATE TABLE IF NOT EXISTS `night_offs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint unsigned NOT NULL,
  `date` date NOT NULL,
  `is_off` tinyint(1) NOT NULL,
  `created_by` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `night_offs_employee_date` (`employee_id`,`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
