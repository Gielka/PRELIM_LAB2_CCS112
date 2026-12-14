-- Laboratory 2: Student Record Management System (CREATE, READ, UPDATE, DELETE)

CREATE DATABASE IF NOT EXISTS student_management
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE student_management;

DROP TABLE IF EXISTS students;

CREATE TABLE students (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_number VARCHAR(10)  NOT NULL,
  first_name     VARCHAR(50)  NOT NULL,
  last_name      VARCHAR(50)  NOT NULL,
  email          VARCHAR(100) NOT NULL,
  birthdate      DATE         NOT NULL,
  course         VARCHAR(100) NOT NULL,
  year_level     TINYINT UNSIGNED NOT NULL,
  address        VARCHAR(255) NULL,
  status         ENUM('Enrolled','Inactive','Graduated') NOT NULL DEFAULT 'Enrolled',
  created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_students_number (student_number),
  UNIQUE KEY uq_students_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO students (student_number, first_name, last_name, email, birthdate, course, year_level, address, status) VALUES
('2025-00123', 'John Michael',  'Atchico',    'jumong_atchico@gmail.com',  '2004-03-15', 'BS Information Technology', 3, 'bay, Laguna', 'Enrolled'),
('2024-00215', 'Shan kelvin louise',   'Dinulos', 'shanklvndnls@gmail.com', '2005-07-22', 'BS Computer Science',        2, 'Liliw, Laguna', 'Enrolled'),
('2022-00342', 'Angela', 'Regalado',     'angela.regalado@gmail.com',  '2003-11-02', 'BS Business Administration', 4, NULL, 'Enrolled'),
('2021-00078', 'Gielkadea May',   'Villarosa-Santos','gielkadeamay@gmail.com','2002-01-30', 'BS Education',              4, 'Luisiana, Laguna', 'Graduated'),
('2025-00410', 'Cristina Cyreen','Sison',    'CCSison@example.com','2006-09-09', 'BS Information Technology', 1, 'Lumban, Laguna', 'Inactive');
