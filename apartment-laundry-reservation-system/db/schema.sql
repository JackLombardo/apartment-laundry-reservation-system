-- Create DB first (example):
-- CREATE DATABASE laundry_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE laundry_system;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  aptNumber VARCHAR(20) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(30) NOT NULL,
  passwordHash VARCHAR(255) NOT NULL,
  role ENUM('tenant','manager') NOT NULL DEFAULT 'tenant',
  createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS machines (
  id INT AUTO_INCREMENT PRIMARY KEY,
  machineName VARCHAR(120) NOT NULL,
  type ENUM('washer','dryer') NOT NULL,
  location VARCHAR(120) NOT NULL,
  isOutOfOrder TINYINT(1) NOT NULL DEFAULT 0,
  createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS maintenanceBlocks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  machineId INT NOT NULL,
  startTime DATETIME NOT NULL,
  endTime DATETIME NOT NULL,
  note VARCHAR(255) NULL,
  createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_maint_machine FOREIGN KEY (machineId) REFERENCES machines(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  userId INT NOT NULL,
  machineId INT NOT NULL,
  startTime DATETIME NOT NULL,
  endTime DATETIME NOT NULL,
  status ENUM('active','cancelled','completed') NOT NULL DEFAULT 'active',
  createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_res_user FOREIGN KEY (userId) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_res_machine FOREIGN KEY (machineId) REFERENCES machines(id) ON DELETE CASCADE,
  INDEX idx_res_machine_time (machineId, startTime, endTime),
  INDEX idx_res_user_time (userId, startTime, endTime)
) ENGINE=InnoDB;

-- Sample machines (feel free to edit)
INSERT INTO machines (machineName, type, location, isOutOfOrder) VALUES
('Washer 1', 'washer', 'Laundry Room - Left Wall', 0),
('Washer 2', 'washer', 'Laundry Room - Left Wall', 0),
('Dryer 1',  'dryer',  'Laundry Room - Right Wall', 0),
('Dryer 2',  'dryer',  'Laundry Room - Right Wall', 0);
