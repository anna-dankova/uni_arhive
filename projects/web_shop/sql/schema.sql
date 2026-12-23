-- shop database schema and seed data.
-- Loaded on first startup (Docker init). Edit this file to change
-- the initial data; changes made only in phpMyAdmin do not
-- survive a rebuild.

CREATE DATABASE IF NOT EXISTS shop;
USE shop;

-- Drop in child-first order so the file can be re-run safely.
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `categories`;

CREATE TABLE `categories` (
    `id` int NOT NULL AUTO_INCREMENT,
    `name` varchar(50) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci AUTO_INCREMENT=5;

CREATE TABLE `users` (
    `id` int NOT NULL AUTO_INCREMENT,
    `name` varchar(100) NOT NULL,
    `email` varchar(150) NOT NULL,
    `password_hash` varchar(255) NOT NULL,
    `role` enum('user','admin') NOT NULL DEFAULT 'user',
    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci AUTO_INCREMENT=2;

CREATE TABLE `products` (
    `id` int NOT NULL AUTO_INCREMENT,
    `name` varchar(100) NOT NULL,
    `description` text NOT NULL,
    `price` decimal(10,2) NOT NULL,
    `stock` int NOT NULL DEFAULT 0,
    `category_id` int NOT NULL,
    PRIMARY KEY (`id`),
    KEY `category_id` (`category_id`),
    CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci AUTO_INCREMENT=51;

CREATE TABLE `orders` (
    `id` int NOT NULL AUTO_INCREMENT,
    `user_id` int NOT NULL,
    `total_price` decimal(10,2) NOT NULL,
    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),
    CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `order_items` (
    `id` int NOT NULL AUTO_INCREMENT,
    `order_id` int NOT NULL,
    `product_id` int NOT NULL,
    `quantity` int NOT NULL,
    `price_at_order` decimal(10,2) NOT NULL,
    PRIMARY KEY (`id`),
    KEY `order_id` (`order_id`),
    KEY `product_id` (`product_id`),
    CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
    CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `categories` (`id`, `name`) VALUES
    ('1', 'Processors'),
    ('2', 'Graphics Cards'),
    ('3', 'Memory and Storage'),
    ('4', 'Power Supplies');

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `category_id`) VALUES
    ('1', 'AMD Ryzen 5 7600X', '6-core, 12-thread AM5 desktop processor with up to 5.3 GHz boost clock.', '149.00', '10', '1'),
    ('2', 'Intel Core i5-14600K', '14-core LGA1700 processor suitable for gaming and productivity workloads.', '234.99', '7', '1'),
    ('3', 'AMD Ryzen 7 9700X', '8-core, 16-thread Zen 5 AM5 processor with 65W TDP and up to 5.5 GHz boost.', '244.99', '6', '1'),
    ('4', 'AMD Ryzen 7 9800X3D', '8-core AM5 gaming processor with 3D V-Cache technology.', '363.00', '4', '1'),
    ('5', 'NVIDIA GeForce RTX 4060 8GB', 'Mid-range graphics card with DLSS 3 support and low power draw.', '379.07', '6', '2'),
    ('6', 'AMD Radeon RX 7700 XT 12GB', '1440p gaming graphics card with 12 GB GDDR6 memory.', '794.99', '4', '2'),
    ('7', 'NVIDIA GeForce RTX 5060 8GB', 'Blackwell architecture GPU with 8 GB GDDR7 memory and DLSS 4 support.', '486.90', '5', '2'),
    ('8', 'NVIDIA GeForce RTX 5070 12GB', 'High-performance 1440p graphics card with 12 GB GDDR7 memory.', '888.88', '3', '2'),
    ('9', 'Corsair Vengeance 32GB DDR5-6000', 'Dual-channel 2x16 GB DDR5 memory kit optimized for modern platforms.', '559.99', '15', '3'),
    ('10', 'Samsung 990 PRO 1TB NVMe SSD', 'PCIe 4.0 M.2 solid-state drive with sequential reads up to 7450 MB/s.', '210.80', '12', '3'),
    ('11', 'Kingston NV2 2TB NVMe SSD', 'Affordable PCIe 4.0 M.2 SSD for game libraries and general storage.', '309.90', '0', '3'),
    ('12', 'Kingston Fury Beast 32GB DDR5-6000', '2x16 GB DDR5-6000 memory kit with EXPO and XMP 3.0 profiles.', '613.40', '9', '3'),
    ('13', 'Samsung 990 EVO Plus 1TB NVMe SSD', 'PCIe 4.0/5.0 M.2 SSD balancing speed and power efficiency.', '189.00', '11', '3'),
    ('14', 'Seasonic Focus GX-750', '750W 80 PLUS Gold fully modular ATX 3.1 power supply.', '99.90', '8', '4'),
    ('15', 'be quiet! Pure Power 12 M 850W', '850W 80 PLUS Gold modular PSU with ATX 3.0 and PCIe 5.0 support.', '144.09', '5', '4'),
    ('16', 'Corsair RM850x 850W ATX 3.1', '850W fully modular low-noise power supply with native 12V-2x6 cable.', '119.00', '7', '4'),
    ('17', 'MSI MAG A750GL PCIE5 750W', '750W 80 PLUS Gold compact modular PSU ready for PCIe 5.0 GPUs.', '98.99', '10', '4'),
    ('18', 'AMD Ryzen 5 9600X', '6-core, 12-thread Zen 5 AM5 desktop processor with up to 5.4 GHz boost clock', '179.00', '14', '1'),
    ('19', 'Intel Core Ultra 7 265K', '20-core (8P+12E) LGA1851 desktop processor built for gaming and heavy multitasking', '284.99', '6', '1'),
    ('20', 'AMD Ryzen 9 9900X', '12-core, 24-thread Zen 5 AM5 processor engineered for content creation and gaming', '399.00', '3', '1'),
    ('21', 'AMD Ryzen 9 9950X3D', 'Flagship 16-core AM5 processor with 3D V-Cache for top gaming and workstation workloads', '649.00', '2', '1'),
    ('22', 'Intel Core Ultra 5 245K', '14-core (6P+8E) LGA1851 processor offering balanced efficiency and gaming performance', '219.50', '9', '1'),
    ('23', 'AMD Ryzen 5 7500F', 'Budget 6-core, 12-thread AM5 gaming processor without integrated graphics', '135.00', '18', '1'),
    ('24', 'Intel Core i7-14700K', '20-core, 28-thread LGA1700 unlocked desktop processor for high-refresh gaming', '329.90', '5', '1'),
    ('25', 'Intel Core Ultra 9 285K', '24-core flagship LGA1851 processor with high single-thread and rendering speeds', '549.00', '1', '1'),
    ('26', 'NVIDIA GeForce RTX 5070 Ti 16GB', 'High-end Blackwell GPU with 16 GB GDDR7 memory for 1440p ultra and 4K gaming', '1349.00', '2', '2'),
    ('27', 'AMD Radeon RX 9070 XT 16GB', 'RDNA 4 enthusiast graphics card with 16 GB GDDR6 and FSR 4 upscaling support', '940.00', '4', '2'),
    ('28', 'AMD Radeon RX 9070 16GB', 'Upper mid-range RDNA 4 GPU delivering high 1440p frame rates with 16 GB VRAM', '868.00', '7', '2'),
    ('29', 'NVIDIA GeForce RTX 5060 Ti 16GB', 'Mid-range Blackwell graphics card featuring 16 GB GDDR7 for modern ray tracing', '649.99', '8', '2'),
    ('30', 'NVIDIA GeForce RTX 5080 16GB', 'Enthusiast 4K Blackwell graphics card with 16 GB GDDR7 and DLSS 4 Multi Frame Gen', '1589.00', '0', '2'),
    ('31', 'AMD Radeon RX 9060 XT 16GB', '1080p and 1440p RDNA 4 graphics card with 16 GB GDDR6 memory and low power draw', '479.00', '11', '2'),
    ('32', 'Intel Arc B580 12GB', 'Value-focused Battlemage graphics card with 12 GB GDDR6 and XeSS 2 support', '279.90', '13', '2'),
    ('33', 'NVIDIA GeForce RTX 4070 Super 12GB', 'Efficient 1440p Ada Lovelace GPU with 12 GB GDDR6X memory and DLSS 3.5', '699.00', '3', '2'),
    ('34', 'G.Skill Flare X5 32GB DDR5-6000', '2x16 GB DDR5-6000 CL36 low-profile memory kit tuned for AMD EXPO platforms', '539.99', '6', '3'),
    ('35', 'Crucial Pro 32GB DDR5-6000', '2x16 GB DDR5-6000 CL36 plug-and-play desktop RAM kit supporting XMP 3.0 and EXPO', '515.55', '10', '3'),
    ('36', 'WD Black SN850X 2TB NVMe SSD', 'High-speed PCIe 4.0 M.2 2280 gaming SSD with up to 7300 MB/s sequential read', '399.00', '9', '3'),
    ('37', 'Samsung 990 EVO Plus 2TB NVMe SSD', 'PCIe 4.0/5.0 M.2 NVMe drive offering up to 7250 MB/s read speeds and high efficiency', '379.99', '14', '3'),
    ('38', 'Kingston KC3000 1TB NVMe SSD', 'PCIe 4.0 M.2 NVMe solid-state drive with graphene aluminum heat spreader', '195.00', '16', '3'),
    ('39', 'Crucial P3 Plus 2TB NVMe SSD', 'Budget-friendly PCIe 4.0 M.2 2280 NVMe SSD for game libraries and media storage', '289.50', '21', '3'),
    ('40', 'Corsair Vengeance RGB 64GB DDR5-6000', '2x32 GB DDR5-6000 dual-channel memory kit with dynamic ten-zone RGB lighting', '1049.00', '2', '3'),
    ('41', 'Samsung 990 PRO 2TB NVMe SSD', 'Flagship PCIe 4.0 M.2 SSD engineered for heavy 4K video editing and gaming', '429.00', '5', '3'),
    ('42', 'TeamGroup T-Force Delta 32GB DDR5-6400', '2x16 GB DDR5-6400 CL32 RGB gaming RAM kit compatible with Intel XMP 3.0', '589.00', '4', '3'),
    ('43', 'MSI MAG A850GL PCIE5 850W', '850W 80 PLUS Gold fully modular ATX 3.1 PSU with native 12V-2x6 GPU cable', '109.99', '12', '4'),
    ('44', 'Corsair RM750e ATX 3.1 750W', '750W Cybenetics Gold low-noise fully modular power supply with Zero RPM mode', '84.90', '19', '4'),
    ('45', 'Corsair RM1000x ATX 3.1 1000W', '1000W 80 PLUS Gold fully modular power supply built for flagship graphics cards', '169.99', '4', '4'),
    ('46', 'be quiet! Pure Power 12 M 1000W', '1000W 80 PLUS Gold ATX 3.1 dual-rail silent modular PSU with PCIe 5.1 support', '154.90', '6', '4'),
    ('47', 'Seasonic Vertex GX-850 850W', '850W 80 PLUS Gold ATX 3.0 fully modular PSU with hybrid silent fan control', '149.00', '8', '4'),
    ('48', 'ASUS TUF Gaming 850W Gold', '850W 80 PLUS Gold ATX 3.0 military-grade modular PSU with dual ball fan bearings', '134.50', '7', '4'),
    ('49', 'Thermaltake Toughpower GF A3 750W', '750W 80 PLUS Gold compact fully modular ATX 3.0 power supply with 12VHPWR cable', '89.99', '15', '4'),
    ('50', 'Cooler Master MWE Gold 850 V2 ATX 3.1', '850W 80 PLUS Gold fully modular power supply with flat black cables and quiet fan', '104.90', '0', '4');

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
    ('1', 'Admin User', 'admin@pcshop.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-12-17 17:30:10');
