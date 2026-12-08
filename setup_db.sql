-- Run once in phpMyAdmin (Import tab) or: mysql -u root < setup_db.sql
CREATE DATABASE IF NOT EXISTS nail_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nail_site;

CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(30)  NOT NULL UNIQUE,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- is_upload = 1: file the user uploaded (lives in uploads/); 0: a site picture from Images/
CREATE TABLE IF NOT EXISTS saved_pictures (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id    INT UNSIGNED NOT NULL,
    path       VARCHAR(255) NOT NULL,
    is_upload  TINYINT(1)   NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY user_path (user_id, path),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- One row per placed order; total is stored as it was when the order was placed.
CREATE TABLE IF NOT EXISTS orders (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id    INT UNSIGNED NOT NULL,
    total      DECIMAL(8,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- The polishes in each order (price is a snapshot, so later price changes don't alter old orders).
CREATE TABLE IF NOT EXISTS order_items (
    id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    color    VARCHAR(60)  NOT NULL,
    price    DECIMAL(6,2) NOT NULL,
    qty      SMALLINT UNSIGNED NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);
