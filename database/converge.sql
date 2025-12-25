-- =========================================
-- CONVERGE : University Club Management
-- Database Schema
-- =========================================

CREATE DATABASE IF NOT EXISTS converge_db;
USE converge_db;

-- -----------------------------------------
-- USERS TABLE
-- -----------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin','member_manager','event_manager','member')
         NOT NULL DEFAULT 'member',
    student_id VARCHAR(50) DEFAULT NULL,
    profile_image VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------
-- EVENTS TABLE
-- -----------------------------------------
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    location VARCHAR(150) NOT NULL,
    event_time DATETIME NOT NULL,
    room_number VARCHAR(50),
    image VARCHAR(255),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by)
        REFERENCES users(id)
        ON DELETE SET NULL
);

-- -----------------------------------------
-- EVENT REGISTRATIONS TABLE
-- -----------------------------------------
CREATE TABLE event_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    event_role ENUM('anchor','volunteer','crafting') DEFAULT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,
    FOREIGN KEY (event_id)
        REFERENCES events(id)
        ON DELETE CASCADE,
    UNIQUE KEY unique_registration (user_id, event_id)
);

-- -----------------------------------------
-- MESSAGES TABLE
-- -----------------------------------------
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id)
        REFERENCES users(id)
        ON DELETE CASCADE,
    FOREIGN KEY (receiver_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);

-- -----------------------------------------
-- DEFAULT SUPER ADMIN (OPTIONAL)
-- -----------------------------------------
INSERT INTO users (name, email, password, role)
VALUES (
    'Super Admin',
    'admin@converge.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'super_admin'
);
