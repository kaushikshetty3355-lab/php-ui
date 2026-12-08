CREATE DATABASE IF NOT EXISTS real_estate_portal
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE real_estate_portal;

CREATE TABLE IF NOT EXISTS users (
  id INT NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS properties (
  id INT NOT NULL AUTO_INCREMENT,
  user_id INT NOT NULL,
  property_name VARCHAR(200) NOT NULL,
  location VARCHAR(200) NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  property_type VARCHAR(100) NOT NULL,
  image VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_properties_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
