CREATE DATABASE IF NOT EXISTS campuspulse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campuspulse;

DROP TABLE IF EXISTS placements;
DROP TABLE IF EXISTS students;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(120) NOT NULL,
    roll_number VARCHAR(30) NOT NULL UNIQUE,
    department VARCHAR(80) NOT NULL,
    graduation_year INT NOT NULL
);

CREATE TABLE placements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    company_name VARCHAR(120) NOT NULL,
    role_title VARCHAR(120) NOT NULL,
    package_lpa DECIMAL(8,2) NOT NULL DEFAULT 0,
    status ENUM('Placed','In Progress','Not Placed') NOT NULL DEFAULT 'Placed',
    academic_year VARCHAR(7) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_placement_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

INSERT INTO students (student_name, roll_number, department, graduation_year) VALUES
('Aarav Mehta','CSE001','Computer Science',2026),
('Ananya Rao','CSE002','Computer Science',2026),
('Riya Sharma','CSE003','Computer Science',2026),
('Kabir Joshi','CSE004','Computer Science',2026),
('Ishita Kulkarni','IT001','Information Technology',2026),
('Dev Patel','IT002','Information Technology',2026),
('Meera Nair','IT003','Information Technology',2026),
('Arjun Deshmukh','IT004','Information Technology',2026),
('Sara Khan','ENTC001','Electronics',2026),
('Neil Shah','ENTC002','Electronics',2026),
('Pooja Verma','ENTC003','Electronics',2026),
('Aditya Rao','ENTC004','Electronics',2026),
('Kavya Iyer','MECH001','Mechanical',2026),
('Rohan Gupta','MECH002','Mechanical',2026),
('Aditi Sen','MECH003','Mechanical',2026),
('Om Kulkarni','MECH004','Mechanical',2026),
('Simran Kaur','CSE005','Computer Science',2026),
('Yash Patil','IT005','Information Technology',2026),
('Nisha Das','ENTC005','Electronics',2026),
('Rahul Jain','MECH005','Mechanical',2026);

INSERT INTO placements (student_id, company_name, role_title, package_lpa, status, academic_year) VALUES
(1,'Infosys','Systems Engineer',3.60,'Placed','2025-26'),
(2,'TCS','Assistant System Engineer',3.80,'Placed','2025-26'),
(3,'Accenture','Associate Software Engineer',4.50,'Placed','2025-26'),
(4,'Capgemini','Analyst',4.00,'Placed','2025-26'),
(5,'Infosys','Systems Engineer',3.60,'Placed','2025-26'),
(6,'Wipro','Project Engineer',3.50,'Placed','2025-26'),
(7,'TCS','Assistant System Engineer',3.80,'Placed','2025-26'),
(8,'Cognizant','Programmer Analyst',4.20,'Placed','2025-26'),
(9,'L&T Technology Services','Graduate Engineer Trainee',4.00,'Placed','2025-26'),
(10,'Capgemini','Analyst',4.00,'Placed','2025-26'),
(11,'Infosys','Systems Engineer',3.60,'Placed','2025-26'),
(12,'Accenture','Associate Software Engineer',4.50,'Placed','2025-26'),
(13,'TCS','Assistant System Engineer',3.80,'Placed','2025-26'),
(14,'Wipro','Project Engineer',3.50,'Placed','2025-26'),
(15,'Cognizant','Programmer Analyst',4.20,'Placed','2025-26'),
(16,'Capgemini','Analyst',4.00,'Placed','2025-26'),
(17,'Deloitte','Analyst Trainee',5.50,'Placed','2025-26'),
(18,'Accenture','Associate Software Engineer',4.50,'Placed','2025-26'),
(19,'L&T Technology Services','Graduate Engineer Trainee',4.00,'Placed','2025-26'),
(20,'Campus Recruitment','Seeking Opportunity',0.00,'In Progress','2025-26');
