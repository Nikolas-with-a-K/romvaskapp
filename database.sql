
-- --------------------------------------------------
-- Sengevask app - Complete database
-- --------------------------------------------------

CREATE DATABASE IF NOT EXISTS renholdsapp
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE renholdsapp;


-- --------------------------------------------------
-- Users table
-- Stores employee names
-- --------------------------------------------------

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    task VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- --------------------------------------------------
-- Beds table
-- Stores registered beds and their washing dates
-- --------------------------------------------------

CREATE TABLE IF NOT EXISTS room (
    id INT AUTO_INCREMENT PRIMARY KEY,

    -- Five-digit bed ID, including leading zeros
    room_id CHAR(4) NOT NULL UNIQUE,

    -- Date and time of the most recent wash
    -- New beds automatically start with the current date
    last_washed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Date the bed was registered
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
