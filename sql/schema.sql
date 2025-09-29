CREATE DATABASE IF NOT EXISTS fluxport CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fluxport;

CREATE TABLE docks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  occupied TINYINT(1) DEFAULT 0
);

CREATE TABLE vessels (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  status VARCHAR(50) DEFAULT 'docked', -- ex: 'docked','at_sea'
  dock_id INT NULL,
  FOREIGN KEY (dock_id) REFERENCES docks(id) ON DELETE SET NULL
);

CREATE TABLE cargos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  description VARCHAR(255),
  status VARCHAR(50) DEFAULT 'waiting', -- ex: 'waiting','loaded','shipped'
  vessel_id INT NULL,
  FOREIGN KEY (vessel_id) REFERENCES vessels(id) ON DELETE SET NULL
);

CREATE TABLE resources (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  available TINYINT(1) DEFAULT 1
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  email VARCHAR(150) UNIQUE,
  password_hash VARCHAR(255),
  role VARCHAR(50) DEFAULT 'operator',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- dados de exemplo
INSERT INTO docks (name, occupied) VALUES ('Doc 1',1),('Doc 2',0),('Doc 3',1);
INSERT INTO vessels (name,status,dock_id) VALUES ('MV Atlantic','docked',1),('SS Voyager','at_sea',NULL);
INSERT INTO cargos (description,status,vessel_id) VALUES ('Container A','waiting',NULL),('Bulk grain','waiting',1);
INSERT INTO resources (name,available) VALUES ('Guindaste 1',1),('Guindaste 2',0),('Trator 1',1);

