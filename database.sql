CREATE DATABASE IF NOT EXISTS sims CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sims;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','faculty','registrar','admin') NOT NULL,
  active BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNIQUE,
  student_number VARCHAR(30) NOT NULL UNIQUE,
  course VARCHAR(100) NOT NULL,
  year_level VARCHAR(30) NOT NULL,
  section VARCHAR(30) DEFAULT '',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS subjects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) NOT NULL UNIQUE,
  title VARCHAR(120) NOT NULL,
  units INT NOT NULL DEFAULT 3
);

CREATE TABLE IF NOT EXISTS schedules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  subject_id INT NOT NULL,
  faculty_id INT,
  section VARCHAR(30) NOT NULL,
  day VARCHAR(30) NOT NULL,
  time_start VARCHAR(10) NOT NULL,
  time_end VARCHAR(10) NOT NULL,
  room VARCHAR(30) NOT NULL,
  FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
  FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS enrollments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  subject_id INT NOT NULL,
  school_year VARCHAR(20) NOT NULL,
  semester VARCHAR(30) NOT NULL,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS grades (
  id INT AUTO_INCREMENT PRIMARY KEY,
  enrollment_id INT NOT NULL UNIQUE,
  grade DECIMAL(5,2) NOT NULL,
  remarks VARCHAR(30) NOT NULL,
  FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS document_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  document_type VARCHAR(100) NOT NULL,
  purpose VARCHAR(255) NOT NULL,
  status ENUM('Pending','Processing','Ready','Released','Rejected') NOT NULL DEFAULT 'Pending',
  requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS academic_calendar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  event_date DATE NOT NULL,
  description VARCHAR(255) DEFAULT ''
);

CREATE TABLE IF NOT EXISTS activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  action VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT IGNORE INTO users (id, name, email, password, role) VALUES
(1,'Maria Santos','student@sims.local','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','student'),
(2,'John Rivera','faculty@sims.local','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','faculty'),
(3,'Ana Reyes','registrar@sims.local','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','registrar'),
(4,'Admin User','admin@sims.local','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin');

INSERT IGNORE INTO students (id, user_id, student_number, course, year_level, section) VALUES
(1,1,'2024-0001','Bachelor of Science in Information Technology','2nd Year','BSIT-2A');

INSERT IGNORE INTO subjects (id, code, title, units) VALUES
(1,'IT 201','Database Systems',3),
(2,'IT 202','Web Systems and Technologies',3),
(3,'IT 203','Data Structures and Algorithms',3),
(4,'GE 101','Understanding the Self',3);

INSERT IGNORE INTO schedules (id, subject_id, faculty_id, section, day, time_start, time_end, room) VALUES
(1,1,2,'BSIT-2A','Monday','09:00','10:30','Room 301'),
(2,2,2,'BSIT-2A','Tuesday','13:00','14:30','Computer Lab 2'),
(3,3,2,'BSIT-2A','Wednesday','10:30','12:00','Room 302');

INSERT IGNORE INTO enrollments (id, student_id, subject_id, school_year, semester) VALUES
(1,1,1,'2025-2026','1st Semester'),
(2,1,2,'2025-2026','1st Semester'),
(3,1,3,'2025-2026','1st Semester');

INSERT IGNORE INTO grades (id, enrollment_id, grade, remarks) VALUES
(1,1,1.75,'Passed'),(2,2,1.50,'Passed'),(3,3,2.00,'Passed');

INSERT IGNORE INTO academic_calendar (id, title, event_date, description) VALUES
(1,'Start of Classes','2025-08-18','Regular classes begin'),
(2,'Midterm Examinations','2025-10-06','Midterm examination week'),
(3,'Final Examinations','2025-12-08','Final examination week');
