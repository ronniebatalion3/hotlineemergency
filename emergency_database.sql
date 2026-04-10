-- Emergency Hotline System Database
-- Import this into XAMPP's phpMyAdmin

CREATE DATABASE IF NOT EXISTS `emergency_hotline` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `emergency_hotline`;

-- Admins table (for login/signup) - UPDATED with role field
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `emergency_type` varchar(50) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `username` (`username`),
  KEY `emergency_type` (`emergency_type`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Emergencies table (for storing emergency reports)
CREATE TABLE IF NOT EXISTS `emergencies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `location` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `emergency_types` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,6) DEFAULT NULL,
  `longitude` decimal(10,6) DEFAULT NULL,
  `reported_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `resolved` tinyint(1) DEFAULT 0,
  `resolved_at` datetime DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `resolved` (`resolved`),
  KEY `reported_at` (`reported_at`),
  KEY `emergency_types` (`emergency_types`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Sample admin account (username: admin, password: admin123)
INSERT INTO `admins` (`username`, `password`, `emergency_type`, `full_name`, `email`, `phone`) VALUES 
('admin', '$2y$10$Z.zYMJ.b9SvIGk/nW3f3yOqKDW5FQf7LQlvVgXMCKMVwqJk7BKkCe', 'police', 'System Administrator', 'admin@emergency.com', '555-0100');

-- Sample emergencies for testing
INSERT INTO `emergencies` (`name`, `location`, `message`, `emergency_types`, `latitude`, `longitude`, `reported_at`, `resolved`) VALUES
('John Smith', '123 Main St, New York, NY', 'Car accident with injuries', 'police,hospital', 40.712800, -74.006000, NOW(), 0),
('Sarah Johnson', '456 Oak Ave, Los Angeles, CA', 'Building fire reported', 'firestation', 34.052235, -118.243683, NOW(), 0),
('Mike Brown', '789 Pine Rd, Chicago, IL', 'Medical emergency - heart attack', 'hospital', 41.878113, -87.629799, NOW(), 0);