-- Database: my_export_db

CREATE DATABASE IF NOT EXISTS `my_export_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `my_export_db`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

TRUNCATE TABLE `users`;

INSERT INTO `users` VALUES 
(1,'John Doe','john@example.com'),
(2,'Jane Smith','jane@example.com'),
(3,'Bob Johnson','bob@example.com');
