-- Active: 1798054494235@@localhost@3306@admin_db
CREATE DATABASE admin_db;
USE admin_db;
CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  class_name VARCHAR(50) NOT NULL
);
CREATE TABLE teachers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  teacher_id VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  subject VARCHAR(100) NOT NULL
);
CREATE TABLE notices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  details TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE admissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  applicant_name VARCHAR(100) NOT NULL,
  applicant_email VARCHAR(120) NOT NULL,
  class_name VARCHAR(50) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  status VARCHAR(20) DEFAULT 'Pending'
);
INSERT INTO admissions (
  applicant_name,
  applicant_email,
  class_name,
  phone
)
VALUES
  ('NRN King','nrn@example.com','Class 6','01700000001'),
  ('SM Queen','sm@example.com','Class 7','01700000002');