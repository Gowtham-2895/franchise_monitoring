-- Franchise Monitor Database Schema
CREATE DATABASE IF NOT EXISTS franchise_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE franchise_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS health_scores;
DROP TABLE IF EXISTS monthly_targets;
DROP TABLE IF EXISTS complaints;
DROP TABLE IF EXISTS compliance_items;
DROP TABLE IF EXISTS sales;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS outlets;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE outlets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  owner_name VARCHAR(150) NOT NULL,
  city VARCHAR(80) NOT NULL,
  state VARCHAR(80) NOT NULL,
  lat DECIMAL(9,6) NOT NULL,
  lng DECIMAL(9,6) NOT NULL,
  phone VARCHAR(20),
  joined_date DATE,
  status ENUM('active','inactive','suspended') DEFAULT 'active',
  INDEX idx_status (status)
) ENGINE=InnoDB;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('franchisor','outlet_owner') NOT NULL,
  outlet_id INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (outlet_id) REFERENCES outlets(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE sales (
  id INT AUTO_INCREMENT PRIMARY KEY,
  outlet_id INT NOT NULL,
  sale_date DATE NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  transaction_count INT NOT NULL DEFAULT 0,
  hour_of_day TINYINT NOT NULL DEFAULT 12,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (outlet_id) REFERENCES outlets(id) ON DELETE CASCADE,
  INDEX idx_outlet_date (outlet_id, sale_date)
) ENGINE=InnoDB;

CREATE TABLE compliance_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  outlet_id INT NOT NULL,
  item_name VARCHAR(100) NOT NULL,
  category ENUM('license','inspection','certification','hygiene') NOT NULL,
  expiry_date DATE NOT NULL,
  status ENUM('valid','expiring','expired') DEFAULT 'valid',
  notes TEXT,
  FOREIGN KEY (outlet_id) REFERENCES outlets(id) ON DELETE CASCADE,
  INDEX idx_outlet (outlet_id)
) ENGINE=InnoDB;

CREATE TABLE complaints (
  id INT AUTO_INCREMENT PRIMARY KEY,
  outlet_id INT NOT NULL,
  complaint_date DATE NOT NULL,
  category ENUM('service','quality','hygiene','staff','other') NOT NULL,
  description TEXT,
  status ENUM('open','resolved','escalated') DEFAULT 'open',
  resolved_at TIMESTAMP NULL,
  FOREIGN KEY (outlet_id) REFERENCES outlets(id) ON DELETE CASCADE,
  INDEX idx_outlet_date (outlet_id, complaint_date)
) ENGINE=InnoDB;

CREATE TABLE health_scores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  outlet_id INT NOT NULL,
  score_date DATE NOT NULL,
  sales_score DECIMAL(5,2) DEFAULT 0,
  compliance_score DECIMAL(5,2) DEFAULT 0,
  complaint_score DECIMAL(5,2) DEFAULT 0,
  composite_score DECIMAL(5,2) DEFAULT 0,
  computed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (outlet_id) REFERENCES outlets(id) ON DELETE CASCADE,
  UNIQUE KEY uniq_outlet_date (outlet_id, score_date)
) ENGINE=InnoDB;

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  outlet_id INT NULL,
  type VARCHAR(50) NOT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (outlet_id) REFERENCES outlets(id) ON DELETE SET NULL,
  INDEX idx_user_read (user_id, is_read)
) ENGINE=InnoDB;

CREATE TABLE monthly_targets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  outlet_id INT NOT NULL,
  month TINYINT NOT NULL,
  year YEAR NOT NULL,
  target_sales DECIMAL(10,2) NOT NULL,
  actual_sales DECIMAL(10,2) DEFAULT 0,
  FOREIGN KEY (outlet_id) REFERENCES outlets(id) ON DELETE CASCADE,
  UNIQUE KEY uniq_outlet_month (outlet_id, month, year)
) ENGINE=InnoDB;

-- Sample Data
INSERT INTO outlets (name, owner_name, city, state, lat, lng, phone, joined_date, status) VALUES
('Spice Junction Chennai', 'Ramesh Kumar', 'Chennai', 'Tamil Nadu', 13.0827, 80.2707, '9842012345', '2022-03-15', 'active'),
('Spice Junction Coimbatore', 'Priya Sundaram', 'Coimbatore', 'Tamil Nadu', 11.0168, 76.9558, '9843023456', '2021-08-20', 'active'),
('Spice Junction Tiruppur', 'Karthik Raja', 'Tiruppur', 'Tamil Nadu', 11.1085, 77.3411, '9844034567', '2023-01-10', 'active'),
('Spice Junction Madurai', 'Lakshmi Narayanan', 'Madurai', 'Tamil Nadu', 9.9252, 78.1198, '9845045678', '2020-11-05', 'active'),
('Spice Junction Salem', 'Anand Krishnan', 'Salem', 'Tamil Nadu', 11.6643, 78.1460, '9846056789', '2022-06-25', 'active'),
('Spice Junction Erode', 'Meena Devi', 'Erode', 'Tamil Nadu', 11.3410, 77.7172, '9847067890', '2021-12-18', 'active'),
('Spice Junction Trichy', 'Suresh Babu', 'Tiruchirappalli', 'Tamil Nadu', 10.7905, 78.7047, '9848078901', '2022-09-12', 'active'),
('Spice Junction Vellore', 'Divya Bharathi', 'Vellore', 'Tamil Nadu', 12.9165, 79.1325, '9849089012', '2023-04-08', 'active');

-- Franchisor + outlet owners (password = "password123" for all)
INSERT INTO users (name, email, password_hash, role, outlet_id) VALUES
('Admin Franchisor', 'admin@franchise.com', '$2y$10$csiTEvdKeZ420mBVRDbfWurm03PfuTQ5TToMWWBXgxGJ/Tn5Fngqa', 'franchisor', NULL),
('Ramesh Kumar', 'ramesh@franchise.com', '$2y$10$csiTEvdKeZ420mBVRDbfWurm03PfuTQ5TToMWWBXgxGJ/Tn5Fngqa', 'outlet_owner', 1),
('Priya Sundaram', 'priya@franchise.com', '$2y$10$csiTEvdKeZ420mBVRDbfWurm03PfuTQ5TToMWWBXgxGJ/Tn5Fngqa', 'outlet_owner', 2),
('Karthik Raja', 'karthik@franchise.com', '$2y$10$csiTEvdKeZ420mBVRDbfWurm03PfuTQ5TToMWWBXgxGJ/Tn5Fngqa', 'outlet_owner', 3),
('Lakshmi Narayanan', 'lakshmi@franchise.com', '$2y$10$csiTEvdKeZ420mBVRDbfWurm03PfuTQ5TToMWWBXgxGJ/Tn5Fngqa', 'outlet_owner', 4);

-- Compliance items
INSERT INTO compliance_items (outlet_id, item_name, category, expiry_date, status, notes) VALUES
(1, 'FSSAI License', 'license', DATE_ADD(CURDATE(), INTERVAL 120 DAY), 'valid', 'Annual food license'),
(1, 'GST Certificate', 'certification', DATE_ADD(CURDATE(), INTERVAL 200 DAY), 'valid', ''),
(1, 'Fire NOC', 'inspection', DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'expiring', 'Renew urgently'),
(1, 'Trade License', 'license', DATE_ADD(CURDATE(), INTERVAL 60 DAY), 'valid', ''),
(2, 'FSSAI License', 'license', DATE_ADD(CURDATE(), INTERVAL 25 DAY), 'expiring', ''),
(2, 'GST Certificate', 'certification', DATE_ADD(CURDATE(), INTERVAL 180 DAY), 'valid', ''),
(2, 'Fire NOC', 'inspection', DATE_ADD(CURDATE(), INTERVAL 90 DAY), 'valid', ''),
(3, 'FSSAI License', 'license', DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'expired', 'Expired - renew now'),
(3, 'GST Certificate', 'certification', DATE_ADD(CURDATE(), INTERVAL 150 DAY), 'valid', ''),
(4, 'FSSAI License', 'license', DATE_ADD(CURDATE(), INTERVAL 100 DAY), 'valid', ''),
(4, 'Trade License', 'license', DATE_ADD(CURDATE(), INTERVAL 80 DAY), 'valid', ''),
(5, 'FSSAI License', 'license', DATE_ADD(CURDATE(), INTERVAL 45 DAY), 'valid', ''),
(5, 'Hygiene Certificate', 'hygiene', DATE_ADD(CURDATE(), INTERVAL 15 DAY), 'expiring', ''),
(6, 'FSSAI License', 'license', DATE_ADD(CURDATE(), INTERVAL 200 DAY), 'valid', ''),
(7, 'FSSAI License', 'license', DATE_ADD(CURDATE(), INTERVAL 90 DAY), 'valid', ''),
(8, 'FSSAI License', 'license', DATE_ADD(CURDATE(), INTERVAL 130 DAY), 'valid', '');

-- Generate 30 days of sales for each outlet
INSERT INTO sales (outlet_id, sale_date, amount, transaction_count, hour_of_day)
SELECT o.id,
       DATE_SUB(CURDATE(), INTERVAL n.n DAY),
       ROUND(25000 + RAND()*200000, 2),
       FLOOR(50 + RAND()*200),
       FLOOR(8 + RAND()*14)
FROM outlets o
CROSS JOIN (SELECT 0 AS n UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5
            UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION SELECT 10 UNION SELECT 11
            UNION SELECT 12 UNION SELECT 13 UNION SELECT 14 UNION SELECT 15 UNION SELECT 16 UNION SELECT 17
            UNION SELECT 18 UNION SELECT 19 UNION SELECT 20 UNION SELECT 21 UNION SELECT 22 UNION SELECT 23
            UNION SELECT 24 UNION SELECT 25 UNION SELECT 26 UNION SELECT 27 UNION SELECT 28 UNION SELECT 29) n;

-- Sample complaints
INSERT INTO complaints (outlet_id, complaint_date, category, description, status) VALUES
(1, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'service', 'Slow service during lunch hour', 'open'),
(1, DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'quality', 'Food was cold', 'resolved'),
(2, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'hygiene', 'Tables not cleaned properly', 'open'),
(2, DATE_SUB(CURDATE(), INTERVAL 7 DAY), 'staff', 'Rude behavior from waiter', 'escalated'),
(3, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'quality', 'Spice level too high', 'resolved'),
(3, DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'service', 'Wrong order delivered', 'open'),
(4, DATE_SUB(CURDATE(), INTERVAL 6 DAY), 'other', 'Parking issue', 'resolved'),
(5, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'hygiene', 'Restroom dirty', 'open'),
(6, DATE_SUB(CURDATE(), INTERVAL 8 DAY), 'service', 'Long waiting time', 'resolved'),
(7, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'quality', 'Dessert was stale', 'open');

-- Monthly targets
INSERT INTO monthly_targets (outlet_id, month, year, target_sales, actual_sales)
SELECT id, MONTH(CURDATE()), YEAR(CURDATE()), 1500000, 0 FROM outlets;

-- Initial health scores (will be recomputed by cron)
INSERT INTO health_scores (outlet_id, score_date, sales_score, compliance_score, complaint_score, composite_score)
SELECT id, CURDATE(), 30, 25, 18, 83 FROM outlets;
