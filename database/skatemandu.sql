-- Skatemandu base schema (initial draft)
CREATE DATABASE IF NOT EXISTS `skatemandu` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `skatemandu`;

DELETE FROM admins;

INSERT INTO admins (name, email, password_hash)
VALUES (
  'Super Admin',
  'admin@skatemandu.local',
  '$2y$10$CwTycUXWue0Thq9StjUM0uJ8G2VqQnRek7r5CqS8jP9wIi.Ya5a2.'
);


CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(160) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `products` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT UNSIGNED DEFAULT NULL,
  `name` VARCHAR(180) NOT NULL,
  `slug` VARCHAR(220) NOT NULL UNIQUE,
  `description` TEXT,
  `price_npr` INT UNSIGNED NOT NULL,
  `regular_price_npr` INT UNSIGNED DEFAULT NULL,
  `discount_price_npr` INT UNSIGNED DEFAULT NULL,
  `stock_qty` INT DEFAULT 0,
  `image` VARCHAR(255) DEFAULT NULL,
  `main_image` VARCHAR(255) DEFAULT NULL,
  `brand` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `total_amount_npr` INT UNSIGNED NOT NULL,
  `payment_method` ENUM('esewa','khalti','cod') NOT NULL,
  `status` ENUM('pending','processing','shipped','completed','cancelled') DEFAULT 'pending',
  `province` VARCHAR(80) NOT NULL,
  `district` VARCHAR(80) NOT NULL,
  `municipality` VARCHAR(120) NOT NULL,
  `ward` VARCHAR(10) NOT NULL,
  `street_address` VARCHAR(190) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `quantity` INT UNSIGNED NOT NULL,
  `unit_price_npr` INT UNSIGNED NOT NULL,
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `cart_items` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `qty` INT UNSIGNED NOT NULL DEFAULT 1,
  `size` VARCHAR(20) DEFAULT NULL,
  `added_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_user_product_size` (`user_id`, `product_id`, `size`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_wishlist_user_product` (`user_id`,`product_id`),
  CONSTRAINT `fk_wishlist_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_wishlist_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `reviews` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL,
  `review_text` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `payments` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT UNSIGNED NOT NULL,
  `provider` ENUM('esewa','khalti','cod') NOT NULL,
  `provider_ref` VARCHAR(190) DEFAULT NULL,
  `amount_npr` INT UNSIGNED NOT NULL,
  `status` ENUM('pending','success','failed') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `shipping_zones` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `province` VARCHAR(80) NOT NULL,
  `district` VARCHAR(80) NOT NULL,
  `base_fee_npr` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `coupons` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(40) NOT NULL UNIQUE,
  `description` VARCHAR(190) DEFAULT NULL,
  `discount_percent` TINYINT UNSIGNED DEFAULT NULL,
  `discount_flat_npr` INT UNSIGNED DEFAULT NULL,
  `min_order_npr` INT UNSIGNED DEFAULT NULL,
  `active` TINYINT(1) DEFAULT 1,
  `valid_from` DATE DEFAULT NULL,
  `valid_to` DATE DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `admins` (`name`, `email`, `password_hash`) VALUES
('Super Admin', 'admin@skatemandu.local', '$2y$10$CwTycUXWue0Thq9StjUM0uJ8G2VqQnRek7r5CqS8jP9wIi.Ya5a2.'); -- password: admin123

INSERT INTO `categories` (`name`, `slug`) VALUES
('Decks', 'decks'),
('Completes', 'completes'),
('Cruisers', 'cruisers');

INSERT INTO `products` (`category_id`,`name`,`slug`,`description`,`price_npr`,`regular_price_npr`,`discount_price_npr`,`stock_qty`,`image`,`brand`) VALUES
(1,'Thamel Street Deck','thamel-street-deck','8.0" maple deck built for Kathmandu streets with premium Canadian maple.',5200,6500,5200,10,'sample-deck-1.jpg','Thamel Skate Co.'),
(2,'Beginner Complete','beginner-complete','All-in-one setup, ideal for new riders. Includes deck, trucks, wheels, bearings.',7800,9500,7800,8,'sample-deck-2.jpg','Skatemandu'),
(3,'Patan Cruiser','patan-cruiser','Soft wheels and mellow concave for city cruising through Patan streets.',6400,7800,6400,5,'sample-deck-3.jpg','Patan Boards'),
(1,'Boudha Longboard','boudha-longboard','40" drop-through longboard perfect for downhill riding around Boudha.',8500,10500,8500,6,'sample-deck-4.jpg','Himalaya Longboards'),
(2,'Kids Mini Skate','kids-mini-skate','28" mini skateboard perfect for children and beginners.',4500,5500,4500,12,'sample-deck-5.jpg','Skatemandu'),
(3,'Electric Skateboard','electric-skateboard','Battery-powered skateboard with remote control. Top speed 25 km/h.',25000,30000,25000,3,'sample-deck-6.jpg','E-Skate Nepal'),
(1,'Pro Deck - Limited','pro-deck-limited','Professional grade deck with custom graphics. Limited edition.',12000,15000,12000,4,'sample-deck-7.jpg','Thamel Skate Co.'),
(2,'Street Complete','street-complete','Street-ready setup with high-quality components.',9200,11500,9200,7,'sample-deck-8.jpg','Urban Skate'),
(3,'Freestyle Cruiser','freestyle-cruiser','Versatile cruiser for tricks and commuting.',7200,8800,7200,9,'sample-deck-9.jpg','Patan Boards'),
(1,'Vintage Deck','vintage-deck','Retro-style deck with classic 80s graphics.',6800,8500,6800,5,'sample-deck-10.jpg','Vintage Skate Co.');
