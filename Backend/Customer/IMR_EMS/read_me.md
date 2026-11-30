-- Create DB
CREATE DATABASE ElectricityDB CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE ElectricityDB;

-- Table: electricity_readings
-- Each row: timestamp, meter_units (kWh), instantaneous_power (W)

CREATE TABLE electricity_readings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  recorded_at DATETIME NOT NULL,
  meter_kwh DECIMAL(10,4) NOT NULL,
  power_w DECIMAL(10,2) NOT NULL,
  INDEX(recorded_at)
);

table for alerts/logs
CREATE TABLE IF NOT EXISTS alert_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  alert_at DATETIME NOT NULL,
  level VARCHAR(10),
  message TEXT
);
