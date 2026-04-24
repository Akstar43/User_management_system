-- Create Database
CREATE DATABASE IF NOT EXISTS afritech_db;
USE afritech_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    status ENUM('active', 'inactive') DEFAULT 'active',
    two_factor_code VARCHAR(6) DEFAULT NULL,
    two_factor_expires DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Activity Logs Table
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255) NOT NULL,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Initial Admin User (Password: admin123)
-- In a real app, the user would change this password immediately.
INSERT INTO users (full_name, email, username, password, role) 
VALUES ('System Admin', 'admin@afritech.com', 'admin', '$2y$10$OaqUsv9E4pqWhcE9K3vyO.u/wbzGDTQgviHHmTkumjNWVrhohBrb2', 'admin')
ON DUPLICATE KEY UPDATE username=username;
