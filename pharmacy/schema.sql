-- Ethiopharma Pharmacy Management System
-- Database & Table Schema

CREATE DATABASE IF NOT EXISTS ethiopharma
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE ethiopharma;

CREATE TABLE IF NOT EXISTS medicines (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(255)   NOT NULL,
  category    VARCHAR(100)   DEFAULT NULL,
  quantity    INT            NOT NULL DEFAULT 0,
  price       DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
  expiry_date DATE           DEFAULT NULL,
  created_at  TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
