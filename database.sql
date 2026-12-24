
CREATE DATABASE IF NOT EXISTS school_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE school_portal;

DROP TABLE IF EXISTS results, attendance, notices, routine, students, users;

CREATE TABLE users (
  user_id VARCHAR(20) PRIMARY KEY,
  role ENUM('admin','teacher','student') NOT NULL
);

CREATE TABLE students (
  student_id VARCHAR(20) PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  class_name VARCHAR(20) NOT NULL,
  section VARCHAR(5) NOT NULL,
  roll INT NOT NULL,
  guardian VARCHAR(100),
  phone VARCHAR(11),
  email VARCHAR(100),
  address VARCHAR(200),
  FOREIGN KEY (student_id) REFERENCES users(user_id)
);

CREATE TABLE routine (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class_name VARCHAR(20) NOT NULL,
  section VARCHAR(5) NOT NULL,
  day_name VARCHAR(15) NOT NULL,
  time_slot VARCHAR(20) NOT NULL,
  subject VARCHAR(60) NOT NULL,
  teacher VARCHAR(60) NOT NULL
);

CREATE TABLE attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(20) NOT NULL,
  att_date DATE NOT NULL,
  status ENUM('Present','Absent') NOT NULL,
  FOREIGN KEY (student_id) REFERENCES students(student_id)
);

CREATE TABLE results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(20) NOT NULL,
  subject VARCHAR(60) NOT NULL,
  marks INT NOT NULL,
  FOREIGN KEY (student_id) REFERENCES students(student_id)
);

CREATE TABLE notices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  notice_date DATE NOT NULL,
  title VARCHAR(100) NOT NULL,
  body TEXT NOT NULL
);

INSERT INTO users (user_id, role) VALUES
('admin', 'admin'),
('1234-5678-9', 'teacher'),
('24-59867-3', 'student'),
('22-12345-1', 'student'),
('22-12345-2', 'student');

INSERT INTO students (student_id, name, class_name, section, roll, guardian, phone, email, address) VALUES
('24-59867-3', 'Ramisa Anjum Ara Islam', 'Ten', 'A', 1, 'Mr. Anjum', '01700000000', 'ramisa@example.com', 'Dhaka, Bangladesh'),
('22-12345-1', 'Demo Student One', 'Nine', 'B', 5, 'Mr. Guardian', '01711111111', 'one@example.com', 'Dhaka, Bangladesh'),
('22-12345-2', 'Demo Student Two', 'Nine', 'B', 6, 'Mr. Guardian', '01722222222', 'two@example.com', 'Dhaka, Bangladesh');

INSERT INTO routine (class_name, section, day_name, time_slot, subject, teacher) VALUES
('Ten','A','Sunday','9:00 - 10:00','BANGLA','Ms. Nasrin'),
('Ten','A','Monday','10:00 - 11:00','ENGLISH','Ms. Salma'),
('Ten','A','Tuesday','11:00 - 12:00','MATH','Mr. Rahim'),
('Ten','A','Wednesday','12:00 - 1:00','CHEMISTRY','Mr. Hasan'),
('Ten','A','Thursday','2:00 - 3:00','PHYSICS','Mr. Karim'),
('Nine','B','Sunday','9:00 - 10:00','BANGLA','Ms. Lubna'),
('Nine','B','Monday','10:00 - 11:00','ENGLISH','Mr. Jamal'),
('Nine','B','Tuesday','11:00 - 12:00','HIGHER MATH','Mr. Anwar'),
('Nine','B','Wednesday','12:00 - 1:00','BIOLOGY','Ms. Farzana'),
('Nine','B','Thursday','2:00 - 3:00','ICT','Mr. Tanvir');

INSERT INTO attendance (student_id, att_date, status) VALUES
('24-59867-3','2026-11-08','Present'),
('24-59867-3','2026-11-09','Present'),
('24-59867-3','2026-11-10','Absent'),
('24-59867-3','2026-11-11','Present'),
('24-59867-3','2026-11-12','Present'),
('22-12345-1','2026-11-08','Present'),
('22-12345-1','2026-11-09','Absent'),
('22-12345-1','2026-11-10','Present'),
('22-12345-2','2026-11-08','Present'),
('22-12345-2','2026-11-09','Present');

INSERT INTO results (student_id, subject, marks) VALUES
('24-59867-3','BANGLA',85),('24-59867-3','ENGLISH',78),
('24-59867-3','MATH',91),('24-59867-3','CHEMISTRY',72),
('24-59867-3','PHYSICS',66),
('22-12345-1','BANGLA',80),('22-12345-1','ENGLISH',76),
('22-12345-1','HIGHER MATH',69),('22-12345-1','BIOLOGY',74),
('22-12345-1','ICT',83),
('22-12345-2','BANGLA',72),('22-12345-2','ENGLISH',81),
('22-12345-2','HIGHER MATH',77),('22-12345-2','BIOLOGY',68),
('22-12345-2','ICT',90);

INSERT INTO notices (notice_date, title, body) VALUES
('2026-11-15','Annual Exam Routine','Annual exam starts from 1 December.'),
('2026-11-12','Sports Day','Sports day will be held on 20 November.'),
('2026-11-05','Fee Submission','Last date for fee submission is 25 November.');
