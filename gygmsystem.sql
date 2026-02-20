/* =====================================
   GYM MANAGEMENT COMPLETE RESET SCRIPT
   ===================================== */

-- DROP OLD DATABASE
DROP DATABASE IF EXISTS gym_management;

-- CREATE DATABASE
CREATE DATABASE gym_management
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE gym_management;

-- =========================
-- 1. PLANS TABLE
-- =========================
CREATE TABLE plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plan_name VARCHAR(50) NOT NULL,
    duration_days INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT
) ENGINE=InnoDB;

-- =========================
-- 2. MEMBERS TABLE
-- =========================
CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_code VARCHAR(20) UNIQUE,
    name VARCHAR(100) NOT NULL,
    mobile VARCHAR(15),
    gender ENUM('Male','Female','Other'),
    join_date DATE NOT NULL,
    expiry_date DATE,
    plan_id INT,
    status ENUM('Active','Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_member_plan
    FOREIGN KEY (plan_id)
    REFERENCES plans(id)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB;

-- =========================
-- 3. PAYMENTS TABLE
-- =========================
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    plan_id INT,
    total_amount DECIMAL(10,2),
    paid_amount DECIMAL(10,2),
    due_amount DECIMAL(10,2),
    payment_mode ENUM('Cash','UPI','Card','Online'),
    payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_payment_member
    FOREIGN KEY (member_id)
    REFERENCES members(id)
    ON DELETE CASCADE,

    CONSTRAINT fk_payment_plan
    FOREIGN KEY (plan_id)
    REFERENCES plans(id)
    ON DELETE SET NULL
) ENGINE=InnoDB;

-- =========================
-- 4. ATTENDANCE TABLE
-- =========================
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    checkin_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    method ENUM('Manual','QR','Biometric') DEFAULT 'Manual',

    CONSTRAINT fk_attendance_member
    FOREIGN KEY (member_id)
    REFERENCES members(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================
-- 5. ALERTS TABLE
-- =========================
CREATE TABLE alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT,
    alert_type VARCHAR(50),
    message TEXT,
    status ENUM('Unread','Read') DEFAULT 'Unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_alert_member
    FOREIGN KEY (member_id)
    REFERENCES members(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================
-- 6. USERS TABLE (LOGIN)
-- =========================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    role ENUM('Admin','Staff','Trainer'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================
-- DEFAULT ADMIN USER
-- username: admin
-- password: admin123 (change later)
-- =========================
INSERT INTO users (username, password, role)
VALUES ('admin', '$2y$10$abcdefghijklmnopqrstuv', 'Admin');

-- =========================
-- 7. EMPLOYEES TABLE
-- =========================
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    mobile VARCHAR(15),
    role VARCHAR(50),
    salary DECIMAL(10,2),
    join_date DATE
) ENGINE=InnoDB;

-- =========================
-- 8. EXPENSES TABLE
-- =========================
CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    amount DECIMAL(10,2),
    expense_date DATE,
    note TEXT
) ENGINE=InnoDB;

-- =========================
-- SAMPLE PLANS DATA
-- =========================
INSERT INTO plans (plan_name, duration_days, price) VALUES
('Monthly',30,1000),
('Quarterly',90,2700),
('Half Year',180,5000),
('Yearly',365,9000);

-- ====================================
-- DATABASE READY ✅
-- ====================================
