-- --------------------------------------------------
-- Classroom Washing App - Database
-- --------------------------------------------------

CREATE DATABASE IF NOT EXISTS renholdsapp
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE renholdsapp;

-- Users (leaders and washers)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    role ENUM('leader', 'washer') NOT NULL DEFAULT 'washer',
    task VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Rooms (classrooms)
CREATE TABLE IF NOT EXISTS room (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_id CHAR(4) NOT NULL UNIQUE,  -- e.g., "1001"
    last_washed_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Wash assignments: links a washer to a room
CREATE TABLE IF NOT EXISTS wash_assignment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_id CHAR(4) NOT NULL,
    washer_id INT NOT NULL,
    status ENUM('assigned', 'in_progress', 'completed') NOT NULL DEFAULT 'assigned',
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME NULL,
    FOREIGN KEY (room_id) REFERENCES room(room_id),
    FOREIGN KEY (washer_id) REFERENCES users(id)
);