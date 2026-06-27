-- ============================================================
--  WHOLESALER — Database Setup
--  Import this file in phpMyAdmin → SQL tab → Go
-- ============================================================

CREATE DATABASE IF NOT EXISTS `project`
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `project`;

-- ------------------------------------------------------------
--  Table: admins
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
    `id`       INT          NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50)  NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin  (username: admin | password: admin123)
INSERT INTO `admins` (`username`, `password`)
VALUES ('admin', 'admin123')
ON DUPLICATE KEY UPDATE `username` = `username`;

-- ------------------------------------------------------------
--  Table: products
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `products` (
    `id`          INT           NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(100)  NOT NULL,
    `price`       DECIMAL(10,2) NOT NULL,
    `expiry_date` DATE          NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample products
INSERT INTO `products` (`name`, `price`, `expiry_date`) VALUES
('Premium Rice (50kg)',    45.99, '2026-12-31'),
('Wheat Flour (25kg)',     22.50, '2026-11-30'),
('Cooking Oil (20L)',      38.75, '2026-10-15'),
('Sugar (50kg)',           35.00, '2027-01-31'),
('Salt (10kg)',             8.99, '2027-06-30'),
('Basmati Rice (25kg)',    55.00, '2026-12-15'),
('Corn Flour (20kg)',      18.50, '2026-09-30'),
('Brown Sugar (25kg)',     28.00, '2026-11-15'),
('Sunflower Oil (10L)',    24.99, '2026-10-31'),
('Chickpeas (20kg)',       32.00, '2027-02-28'),
('Lentils (20kg)',         29.50, '2027-03-31'),
('Black Beans (15kg)',     26.75, '2027-04-30');

-- ------------------------------------------------------------
--  Table: orders
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `orders` (
    `id`            INT           NOT NULL AUTO_INCREMENT,
    `product_id`    INT,
    `product_name`  VARCHAR(100),
    `quantity`      INT           NOT NULL DEFAULT 1,
    `total_price`   DECIMAL(10,2) NOT NULL,
    `customer_name` VARCHAR(100)  NOT NULL,
    `email`         VARCHAR(100)  NOT NULL,
    `phone`         VARCHAR(20),
    `address`       TEXT,
    `order_date`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
--  View: customer_orders
-- ------------------------------------------------------------
CREATE OR REPLACE VIEW `customer_orders` AS
SELECT
    o.id              AS order_id,
    o.customer_name   AS name,
    o.email,
    o.order_date,
    o.total_price     AS total_amount
FROM `orders` o;
