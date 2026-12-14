CREATE DATABASE IF NOT EXISTS csamz_portal_db;
USE csamz_portal_db;
DROP TABLE IF EXISTS modules;
DROP TABLE IF EXISTS teachers;
DROP TABLE IF EXISTS students;
-- 1. STUDENTS TABLE (With Sector, Trade, and Level L3/L4/L5)
CREATE TABLE students (
id INT AUTO_INCREMENT PRIMARY KEY,
reg_number VARCHAR(50) NOT NULL UNIQUE,
full_name VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL UNIQUE,
sector VARCHAR(100) NOT NULL,
trade VARCHAR(100) NOT NULL,
level ENUM('L3', 'L4', 'L5') NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- 2. TEACHERS TABLE
CREATE TABLE teachers (
id INT AUTO_INCREMENT PRIMARY KEY,
staff_code VARCHAR(50) NOT NULL UNIQUE,
full_name VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL UNIQUE,
phone VARCHAR(30) DEFAULT '',
qualification VARCHAR(100) DEFAULT '',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. MODULES TABLE (Categorized & Assigned to Teacher per Trade & Level)
CREATE TABLE modules (
id INT AUTO_INCREMENT PRIMARY KEY,
module_code VARCHAR(50) NOT NULL UNIQUE,
module_name VARCHAR(150) NOT NULL,
category ENUM('Specific Module', 'General Module', 'Complementary Module') NOT NULL,
sector VARCHAR(100) NOT NULL,
trade VARCHAR(100) NOT NULL,
level ENUM('L3', 'L4', 'L5') NOT NULL,
teacher_id INT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
CONSTRAINT fk_module_teacher FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
);
-- SAMPLE TEACHERS
INSERT INTO teachers (staff_code, full_name, email, phone, qualification) VALUES
('TCH-001', 'Eng. Jean Paul Ndayisaba', 'jp.ndayisaba@csamz.edu.rw', '0788100201', 'BSc. Software Engineering'),
('TCH-002', 'Eng. Claudine Mukeshimana', 'c.mukeshimana@csamz.edu.rw', '0788100202', 'BSc. Civil Engineering'),
('TCH-003', 'Mr. Emmanuel Twagirayezu', 'e.twagirayezu@csamz.edu.rw', '0788100203', 'BEd. Languages & General
Studies'),
('TCH-004', 'Mrs. Diane Uwimana', 'd.uwimana@csamz.edu.rw', '0788100204', 'BSc. Wood Science & Entrepreneurship');
-- SAMPLE MODULES (Covering Specific, General & Complementary Categories)
INSERT INTO modules (module_code, module_name, category, sector, trade, level, teacher_id) VALUES
('SWD-L4-01', 'Web Application Development (PHP & MySQL)', 'Specific Module', 'ICT and Multimedia', 'Software
Development', 'L4', 1),
('SWD-L4-02', 'Technical English & Communication', 'General Module', 'ICT and Multimedia', 'Software Development',
'L4', 3),
('SWD-L4-03', 'Entrepreneurship & Business Plan', 'Complementary Module', 'ICT and Multimedia', 'Software
Development', 'L4', 4),
('CSA-L3-01', 'Computer Hardware Maintenance & Assembly', 'Specific Module', 'ICT and Multimedia', 'Computer System
and Architecture', 'L3', 1),
('BCO-L5-01', 'Reinforced Concrete & Structural Design', 'Specific Module', 'Construction and Building Services',
'Building Construction', 'L5', 2),
('PLU-L4-01', 'Domestic Water Supply & Sanitary Systems', 'Specific Module', 'Construction and Building Services',
'Plumbing Technology', 'L4', 2),
('WOT-L3-01', 'Timber Seasoning & Joinery Techniques', 'Specific Module', 'Agriculture and Food Processing', 'Wood
Technology', 'L3', 4);
-- SAMPLE STUDENTS
INSERT INTO students (reg_number, full_name, email, sector, trade, level) VALUES
('CSAMZ-2026-01', 'Jean Bosco Mugisha', 'jb.mugisha@csamz.edu.rw', 'ICT and Multimedia', 'Software Development',
'L4'),
('CSAMZ-2026-02', 'Aline Uwase', 'a.uwase@csamz.edu.rw', 'ICT and Multimedia', 'Computer System and Architecture',
'L3'),
('CSAMZ-2026-03', 'Eric Niyonzima', 'e.niyonzima@csamz.edu.rw', 'Construction and Building Services', 'Building
Construction', 'L5'),
('CSAMZ-2026-04', 'Marie Claire Mukamana', 'mc.mukamana@csamz.edu.rw', 'Construction and Building Services',
'Plumbing Technology', 'L4'),
('CSAMZ-2026-05', 'Patrick Habimana', 'p.habimana@csamz.edu.rw', 'Agriculture and Food Processing', 'Wood
Technology', 'L3');