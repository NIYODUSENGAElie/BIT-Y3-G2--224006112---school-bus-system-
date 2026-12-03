-- School Bus Tracking & Booking System
-- MySQL 8+ / MariaDB 10.4+
-- WARNING: Importing this file drops and recreates the six application tables.

CREATE DATABASE IF NOT EXISTS school_bus_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE school_bus_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS bus_locations;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS trips;
DROP TABLE IF EXISTS buses;
DROP TABLE IF EXISTS routes;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student','driver','admin') NOT NULL DEFAULT 'student',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_users_role (role)
) ENGINE=InnoDB;

CREATE TABLE routes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    route_name VARCHAR(120) NOT NULL,
    origin VARCHAR(120) NOT NULL,
    destination VARCHAR(120) NOT NULL,
    distance_km DECIMAL(6,2) NOT NULL DEFAULT 0,
    fare DECIMAL(10,2) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_routes_active (is_active)
) ENGINE=InnoDB;

CREATE TABLE buses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plate_number VARCHAR(20) NOT NULL UNIQUE,
    model VARCHAR(80) NULL,
    capacity INT NOT NULL DEFAULT 30,
    driver_id INT NULL,
    route_id INT NULL,
    status ENUM('active','maintenance','inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_bus_driver FOREIGN KEY (driver_id) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_bus_route FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE SET NULL,
    CONSTRAINT chk_bus_capacity CHECK (capacity > 0),
    UNIQUE KEY uq_bus_driver (driver_id)
) ENGINE=InnoDB;

CREATE TABLE trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bus_id INT NOT NULL,
    route_id INT NOT NULL,
    trip_date DATE NOT NULL,
    departure_time TIME NOT NULL,
    arrival_time TIME NOT NULL,
    status ENUM('scheduled','ongoing','completed','cancelled') NOT NULL DEFAULT 'scheduled',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_trip_bus FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE,
    CONSTRAINT fk_trip_route FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE CASCADE,
    UNIQUE KEY uq_trip_bus_datetime (bus_id, trip_date, departure_time),
    INDEX idx_trip_search (route_id, trip_date, status)
) ENGINE=InnoDB;

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_ref VARCHAR(30) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    trip_id INT NOT NULL,
    seat_number INT NOT NULL,
    status ENUM('confirmed','cancelled','completed') NOT NULL DEFAULT 'confirmed',
    booked_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    active_seat INT AS (CASE WHEN status='confirmed' THEN seat_number ELSE NULL END) STORED,
    active_user_trip INT AS (CASE WHEN status='confirmed' THEN user_id ELSE NULL END) STORED,
    CONSTRAINT fk_booking_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_booking_trip FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    UNIQUE KEY uq_trip_seat_active (trip_id, active_seat),
    UNIQUE KEY uq_user_trip_active (trip_id, active_user_trip),
    INDEX idx_booking_user (user_id, status)
) ENGINE=InnoDB;

CREATE TABLE bus_locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bus_id INT NOT NULL,
    latitude DECIMAL(10,7) NOT NULL,
    longitude DECIMAL(10,7) NOT NULL,
    speed_kmh DECIMAL(5,2) NOT NULL DEFAULT 0,
    recorded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_loc_bus FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE,
    INDEX idx_loc_bus_time (bus_id, recorded_at)
) ENGINE=InnoDB;
