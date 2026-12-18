-- Online Train Reservation - database schema for XAMPP (MySQL / MariaDB)
-- Import this file in phpMyAdmin (http://localhost/phpmyadmin) to create the database.

CREATE DATABASE IF NOT EXISTS `train` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `train`;

-- Admin users
CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL
);

-- Registered users
CREATE TABLE IF NOT EXISTS `register` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `address` VARCHAR(255) DEFAULT NULL,
  `mobileno` VARCHAR(15) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL
);

-- Some old pages read the user table as "ragister"
CREATE OR REPLACE VIEW `ragister` AS SELECT * FROM `register`;

-- Trains
CREATE TABLE IF NOT EXISTS `trains` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `train_number` VARCHAR(20) NOT NULL,
  `train_name` VARCHAR(100) NOT NULL,
  `source` VARCHAR(100) DEFAULT NULL,
  `destination` VARCHAR(100) DEFAULT NULL,
  `departure_time` VARCHAR(50) DEFAULT NULL,
  `arrival_time` VARCHAR(50) DEFAULT NULL,
  `duration` VARCHAR(50) DEFAULT NULL,
  `price` DECIMAL(10,2) DEFAULT NULL
);

-- Station / journey search details
CREATE TABLE IF NOT EXISTS `station` (
  `station_id` INT AUTO_INCREMENT PRIMARY KEY,
  `source` VARCHAR(100) DEFAULT NULL,
  `destination` VARCHAR(100) DEFAULT NULL,
  `date` DATE DEFAULT NULL,
  `class` VARCHAR(20) DEFAULT NULL,
  `station_no` VARCHAR(20) DEFAULT NULL,
  `arrival_time` VARCHAR(50) DEFAULT NULL,
  `depart_time` VARCHAR(50) DEFAULT NULL,
  `duration` VARCHAR(50) DEFAULT NULL,
  `fare` DECIMAL(10,2) DEFAULT NULL,
  `latitude` DECIMAL(10,7) DEFAULT NULL,
  `longitude` DECIMAL(10,7) DEFAULT NULL
);

-- Last selected ticket (train details)
CREATE TABLE IF NOT EXISTS `ticket` (
  `ticket_id` INT AUTO_INCREMENT PRIMARY KEY,
  `ticket_no` INT DEFAULT NULL,
  `train_number` VARCHAR(20) DEFAULT NULL,
  `train_name` VARCHAR(100) DEFAULT NULL,
  `source` VARCHAR(100) DEFAULT NULL,
  `destination` VARCHAR(100) DEFAULT NULL,
  `departure_time` VARCHAR(50) DEFAULT NULL,
  `arrival_time` VARCHAR(50) DEFAULT NULL,
  `duration` VARCHAR(50) DEFAULT NULL,
  `price` DECIMAL(10,2) DEFAULT NULL,
  `status` VARCHAR(20) DEFAULT 'booked'
);

-- Passengers
CREATE TABLE IF NOT EXISTS `passenger` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `no` VARCHAR(20) DEFAULT NULL,
  `name` VARCHAR(100) DEFAULT NULL,
  `age` INT DEFAULT NULL,
  `gender` VARCHAR(20) DEFAULT NULL,
  `contact` VARCHAR(20) DEFAULT NULL,
  `status` VARCHAR(20) DEFAULT 'booked'
);

-- Booked passenger tickets
CREATE TABLE IF NOT EXISTS `ticket1` (
  `ticket_no` INT AUTO_INCREMENT PRIMARY KEY,
  `passenger_id` VARCHAR(20) DEFAULT NULL,
  `name` VARCHAR(100) DEFAULT NULL,
  `age` INT DEFAULT NULL,
  `gender` VARCHAR(20) DEFAULT NULL
);

-- PNR status
CREATE TABLE IF NOT EXISTS `pnr` (
  `pnr_id` INT AUTO_INCREMENT PRIMARY KEY,
  `train_number` VARCHAR(20) DEFAULT NULL,
  `train_name` VARCHAR(100) DEFAULT NULL,
  `status` VARCHAR(20) DEFAULT 'booked',
  `date` DATE DEFAULT NULL,
  `source` VARCHAR(100) DEFAULT NULL,
  `destination` VARCHAR(100) DEFAULT NULL,
  `ticket_no` INT DEFAULT NULL
);

-- Booking summary
CREATE TABLE IF NOT EXISTS `booking` (
  `booking_id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `total_price` DECIMAL(10,2) DEFAULT NULL
);

-- Payments
CREATE TABLE IF NOT EXISTS `payments` (
  `payment_id` INT AUTO_INCREMENT PRIMARY KEY,
  `id` INT DEFAULT NULL,
  `booking_id` INT DEFAULT NULL,
  `customerid` VARCHAR(50) DEFAULT NULL,
  `username` VARCHAR(100) DEFAULT NULL,
  `name` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `amount` DECIMAL(10,2) DEFAULT NULL,
  `pay_method` VARCHAR(50) DEFAULT NULL,
  `card_number` VARCHAR(30) DEFAULT NULL,
  `exp_date` VARCHAR(10) DEFAULT NULL,
  `cvv` VARCHAR(5) DEFAULT NULL,
  `upi_id` VARCHAR(100) DEFAULT NULL,
  `bank_name` VARCHAR(100) DEFAULT NULL,
  `transaction_id` VARCHAR(100) DEFAULT NULL,
  `status` VARCHAR(20) DEFAULT 'pending'
);

-- Contact us messages
CREATE TABLE IF NOT EXISTS `contact` (
  `id` INT NOT NULL PRIMARY KEY,
  `name` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `message` TEXT DEFAULT NULL
);

-- Feedback
CREATE TABLE IF NOT EXISTS `feedback` (
  `feedback_id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `rating` INT DEFAULT NULL,
  `comment` TEXT DEFAULT NULL
);

-- Cancelled tickets
CREATE TABLE IF NOT EXISTS `cancel` (
  `cancel_id` INT AUTO_INCREMENT PRIMARY KEY,
  `ticket_no` INT DEFAULT NULL,
  `passenger_id` VARCHAR(20) DEFAULT NULL,
  `status` VARCHAR(20) DEFAULT NULL
);

-- Legacy cancellation table (cancel1.pjp.php)
CREATE TABLE IF NOT EXISTS `cancellation` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `passenger_id` INT DEFAULT NULL,
  `ticket_id` INT DEFAULT NULL,
  `cancellation_date` DATE DEFAULT NULL
);

-- Sample trains
INSERT INTO `trains` (`train_number`, `train_name`, `source`, `destination`, `departure_time`, `arrival_time`, `duration`, `price`) VALUES
('12002', 'Bhopal Shatabdi', 'Delhi', 'Agra', '06:00', '08:30', '2h 30m', 750.00),
('12015', 'Ajmer Shatabdi', 'Delhi', 'Jaipur', '06:05', '10:30', '4h 25m', 890.00),
('12951', 'Mumbai Rajdhani', 'Mumbai', 'Delhi', '17:00', '08:35', '15h 35m', 2450.00),
('12301', 'Howrah Rajdhani', 'Kolkata', 'Delhi', '16:55', '10:00', '17h 05m', 2600.00),
('12627', 'Karnataka Express', 'Bangalore', 'Delhi', '19:20', '14:00', '18h 40m', 2200.00);

-- Sample stations (with map coordinates)
INSERT INTO `station` (`source`, `destination`, `date`, `class`, `latitude`, `longitude`) VALUES
('Delhi', 'Agra', CURDATE(), 'AC', 28.6139000, 77.2090000),
('Delhi', 'Jaipur', CURDATE(), 'AC', 26.9124000, 75.7873000),
('Mumbai', 'Delhi', CURDATE(), 'Sleeper', 19.0760000, 72.8777000),
('Kolkata', 'Delhi', CURDATE(), '3A', 22.5726000, 88.3639000),
('Bangalore', 'Delhi', CURDATE(), '2A', 12.9716000, 77.5946000);

-- Default admin login: username "admin", password "admin123"
INSERT INTO `admin` (`username`, `password`) VALUES ('admin', 'admin123');
