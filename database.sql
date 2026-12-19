CREATE DATABASE IF NOT EXISTS campus_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_db;

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  course VARCHAR(100) NOT NULL,
  semester TINYINT UNSIGNED NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_name VARCHAR(120) NOT NULL,
  course_code VARCHAR(30) NOT NULL UNIQUE,
  duration VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS announcements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  message TEXT NOT NULL,
  published_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO courses (id, course_name, course_code, duration) VALUES
(1, 'Master of Computer Applications', 'MCA', '2 Years'),
(2, 'Bachelor of Business Administration', 'BBA', '3 Years');

INSERT INTO announcements (title, message)
SELECT 'Welcome to Campus Management', 'The campus portal is ready to use.'
WHERE NOT EXISTS (SELECT 1 FROM announcements);
