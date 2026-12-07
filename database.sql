-- HOW TO IMPORT: in phpMyAdmin, click your database (scholarship_db) first,
-- then open the Import tab and choose this file. Works on XAMPP and InfinityFree.
-- WARNING: this replaces the old tables and their data.

DROP TABLE IF EXISTS applications;
DROP TABLE IF EXISTS scholarships;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE scholarships (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  sponsor VARCHAR(120) NOT NULL,
  amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  slots INT NOT NULL DEFAULT 1,
  max_gpa DECIMAL(3,2) NOT NULL DEFAULT 3.00,
  deadline DATE NOT NULL,
  status ENUM('Open','Closed') NOT NULL DEFAULT 'Open',
  description TEXT
) ENGINE=InnoDB;

CREATE TABLE applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(20) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  contact VARCHAR(20) NOT NULL,
  course VARCHAR(100) NOT NULL,
  year_level VARCHAR(20) NOT NULL,
  gpa DECIMAL(3,2) NOT NULL,
  scholarship_id INT NOT NULL,
  reason TEXT,
  status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  remarks VARCHAR(255) DEFAULT NULL,
  date_applied TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  date_reviewed DATETIME DEFAULT NULL,
  FOREIGN KEY (scholarship_id) REFERENCES scholarships(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Login: admin / admin123
INSERT INTO users (username, password, full_name) VALUES
('admin', '$2y$10$LrTGLiFolejVZY5Jf10eXeD1uEabBFzKXIU6yFMSIXOJeRa7yfx96', 'Scholarship Administrator');

INSERT INTO scholarships (name, sponsor, amount, slots, max_gpa, deadline, status, description) VALUES
('Academic Excellence Scholarship','University Scholarship Office',25000,5,1.50,'2027-01-15','Open','For students with outstanding academic records.'),
('Financial Assistance Grant','Office of Student Affairs',15000,10,2.50,'2026-12-15','Open','Support for students with financial need.'),
('Athletic Scholarship','Sports Development Office',20000,3,2.00,'2027-02-28','Open','For varsity athletes who maintain good grades.');

INSERT INTO applications (student_id, full_name, email, contact, course, year_level, gpa, scholarship_id, reason, status, remarks, date_reviewed) VALUES
('2024-0001','Maria Santos','maria@example.com','09171234567','BS Information Technology','2nd Year',1.25,1,'I want to keep my grades high while helping my family.','Approved','Meets all requirements.',NOW()),
('2024-0002','Juan Dela Cruz','juan@example.com','09181234567','BS Computer Science','3rd Year',1.75,2,'My parents cannot cover the full tuition.','Pending',NULL,NULL),
('2024-0003','Ana Reyes','ana@example.com','09191234567','BS Education','1st Year',2.00,3,'I play for the university volleyball team.','Rejected','Did not pass the athletic tryout.',NOW()),
('2024-0004','Carlo Mendoza','carlo@example.com','09201234567','BS Civil Engineering','4th Year',1.40,1,'Graduating with honors is my goal.','Pending',NULL,NULL),
('2024-0005','Liza Gomez','liza@example.com','09211234567','BS Nursing','2nd Year',2.25,2,'I am a working student.','Approved','Verified financial need.',NOW()),
('2024-0006','Mark Villanueva','mark@example.com','09221234567','BS Business Administration','3rd Year',1.90,3,'Member of the basketball varsity.','Pending',NULL,NULL);
