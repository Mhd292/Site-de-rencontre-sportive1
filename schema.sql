-- Schema for Sports Meeting site (procedural PHP)
CREATE DATABASE IF NOT EXISTS sportsmeet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sportsmeet;

-- Sports
CREATE TABLE IF NOT EXISTS sport (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Users (visitors)
CREATE TABLE IF NOT EXISTS personne (
  id INT AUTO_INCREMENT PRIMARY KEY,
  prenom VARCHAR(100) NOT NULL,
  nom VARCHAR(100) NOT NULL,
  date_naissance DATE NOT NULL,
  region VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- User chosen sports + level
CREATE TABLE IF NOT EXISTS personne_sport (
  id INT AUTO_INCREMENT PRIMARY KEY,
  personne_id INT NOT NULL,
  sport_id INT NOT NULL,
  niveau ENUM('débutant','confirmé','professionnelle','supporter') NOT NULL,
  CONSTRAINT fk_ps_personne FOREIGN KEY (personne_id) REFERENCES personne(id) ON DELETE CASCADE,
  CONSTRAINT fk_ps_sport FOREIGN KEY (sport_id) REFERENCES sport(id) ON DELETE CASCADE,
  UNIQUE KEY uk_personne_sport (personne_id, sport_id)
) ENGINE=InnoDB;

-- Products for shop
CREATE TABLE IF NOT EXISTS produit (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(150) NOT NULL,
  description TEXT,
  prix DECIMAL(10,2) NOT NULL,
  image_url VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

-- Minimal seed data
INSERT IGNORE INTO sport (nom) VALUES ('Football'),('Basketball'),('Tennis'),('Running');
INSERT IGNORE INTO produit (nom, description, prix, image_url) VALUES
 ('Ballon de football','Ballon taille 5',19.99,'https://via.placeholder.com/200x150?text=Ballon'),
 ('Chaussures de running','Confortables pour longue distance',59.90,'https://via.placeholder.com/200x150?text=Running'),
 ('Raquette de tennis','Raquette graphite',89.00,'https://via.placeholder.com/200x150?text=Raquette');
