-- =====================================================
-- Student Result Management System - Database Schema
-- =====================================================

CREATE DATABASE IF NOT EXISTS student_result_system;
USE student_result_system;

-- =====================================================
-- Students Table
-- =====================================================
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    register_number VARCHAR(20) UNIQUE NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    dob DATE NOT NULL,
    department VARCHAR(100) NOT NULL,
    course_type ENUM('UG', 'PG') NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    current_year INT NOT NULL,
    current_semester INT NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(15),
    photo_url VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- Subjects Table
-- =====================================================
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_code VARCHAR(20) NOT NULL,
    subject_name VARCHAR(150) NOT NULL,
    department VARCHAR(100) NOT NULL,
    semester INT NOT NULL,
    course_type ENUM('UG', 'PG') NOT NULL,
    max_marks INT DEFAULT 100,
    credits INT DEFAULT 3
);

-- =====================================================
-- Results Table
-- =====================================================
CREATE TABLE results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    semester INT NOT NULL,
    marks_obtained INT NOT NULL,
    grade VARCHAR(5) NOT NULL,
    result_status ENUM('Pass', 'Fail', 'Arrear') NOT NULL,
    exam_date DATE,
    academic_year VARCHAR(20),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

-- =====================================================
-- Semester Summary Table
-- =====================================================
CREATE TABLE semester_summary (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    semester INT NOT NULL,
    total_marks INT,
    max_total_marks INT,
    percentage DECIMAL(5,2),
    sgpa DECIMAL(4,2),
    cgpa DECIMAL(4,2),
    total_credits INT,
    earned_credits INT,
    result_status ENUM('Pass', 'Fail') NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- =====================================================
-- Support Tickets Table
-- =====================================================
CREATE TABLE support_tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    subject_text VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('Open', 'In Progress', 'Resolved', 'Closed') DEFAULT 'Open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE SET NULL
);

-- =====================================================
-- Login Attempts Table (Security)
-- =====================================================
CREATE TABLE login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    register_number VARCHAR(20),
    ip_address VARCHAR(45),
    attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    success BOOLEAN DEFAULT FALSE
);

-- =====================================================
-- Sample Data - Students
-- =====================================================
INSERT INTO students (register_number, student_name, dob, department, course_type, course_name, current_year, current_semester, email, phone) VALUES
('UG2024001', 'Arun Kumar', '2003-05-15', 'Computer Science', 'UG', 'B.Sc Computer Science', 2, 4, 'arun.kumar@college.edu', '9876543210'),
('UG2024002', 'Priya Sharma', '2003-08-22', 'Computer Science', 'UG', 'B.Sc Computer Science', 2, 4, 'priya.sharma@college.edu', '9876543211'),
('UG2024003', 'Rahul Verma', '2003-02-10', 'Electronics', 'UG', 'B.Sc Electronics', 2, 4, 'rahul.verma@college.edu', '9876543212'),
('PG2024001', 'Deepika Nair', '2000-11-30', 'Computer Science', 'PG', 'M.Sc Computer Science', 1, 2, 'deepika.nair@college.edu', '9876543213'),
('PG2024002', 'Vikram Singh', '2001-01-18', 'Computer Science', 'PG', 'M.Sc Computer Science', 1, 2, 'vikram.singh@college.edu', '9876543214'),
('UG2024004', 'Sneha Patel', '2003-07-25', 'Mathematics', 'UG', 'B.Sc Mathematics', 2, 4, 'sneha.patel@college.edu', '9876543215');

-- =====================================================
-- Sample Data - Subjects (UG Computer Science)
-- =====================================================
INSERT INTO subjects (subject_code, subject_name, department, semester, course_type, max_marks, credits) VALUES
-- Semester 1
('CS101', 'Programming in C', 'Computer Science', 1, 'UG', 100, 4),
('CS102', 'Digital Electronics', 'Computer Science', 1, 'UG', 100, 3),
('CS103', 'Mathematics I', 'Computer Science', 1, 'UG', 100, 4),
('CS104', 'English Communication', 'Computer Science', 1, 'UG', 100, 2),
('CS105', 'Environmental Science', 'Computer Science', 1, 'UG', 100, 2),
('CS106', 'C Programming Lab', 'Computer Science', 1, 'UG', 100, 3),

-- Semester 2
('CS201', 'Data Structures', 'Computer Science', 2, 'UG', 100, 4),
('CS202', 'Object Oriented Programming', 'Computer Science', 2, 'UG', 100, 4),
('CS203', 'Mathematics II', 'Computer Science', 2, 'UG', 100, 4),
('CS204', 'Computer Organization', 'Computer Science', 2, 'UG', 100, 3),
('CS205', 'Communication Skills', 'Computer Science', 2, 'UG', 100, 2),
('CS206', 'Data Structures Lab', 'Computer Science', 2, 'UG', 100, 3),

-- Semester 3
('CS301', 'Database Management Systems', 'Computer Science', 3, 'UG', 100, 4),
('CS302', 'Operating Systems', 'Computer Science', 3, 'UG', 100, 4),
('CS303', 'Computer Networks', 'Computer Science', 3, 'UG', 100, 3),
('CS304', 'Software Engineering', 'Computer Science', 3, 'UG', 100, 3),
('CS305', 'Statistics', 'Computer Science', 3, 'UG', 100, 3),
('CS306', 'DBMS Lab', 'Computer Science', 3, 'UG', 100, 3),

-- Semester 4
('CS401', 'Web Technologies', 'Computer Science', 4, 'UG', 100, 4),
('CS402', 'Java Programming', 'Computer Science', 4, 'UG', 100, 4),
('CS403', 'Artificial Intelligence', 'Computer Science', 4, 'UG', 100, 3),
('CS404', 'Cloud Computing', 'Computer Science', 4, 'UG', 100, 3),
('CS405', 'Numerical Methods', 'Computer Science', 4, 'UG', 100, 3),
('CS406', 'Web Technologies Lab', 'Computer Science', 4, 'UG', 100, 3);

-- =====================================================
-- Sample Data - Subjects (PG Computer Science)
-- =====================================================
INSERT INTO subjects (subject_code, subject_name, department, semester, course_type, max_marks, credits) VALUES
-- PG Semester 1
('PCS101', 'Advanced Data Structures', 'Computer Science', 1, 'PG', 100, 4),
('PCS102', 'Machine Learning', 'Computer Science', 1, 'PG', 100, 4),
('PCS103', 'Advanced Database Systems', 'Computer Science', 1, 'PG', 100, 4),
('PCS104', 'Research Methodology', 'Computer Science', 1, 'PG', 100, 3),
('PCS105', 'Advanced Algorithms', 'Computer Science', 1, 'PG', 100, 4),
('PCS106', 'ML Lab', 'Computer Science', 1, 'PG', 100, 3),

-- PG Semester 2
('PCS201', 'Deep Learning', 'Computer Science', 2, 'PG', 100, 4),
('PCS202', 'Big Data Analytics', 'Computer Science', 2, 'PG', 100, 4),
('PCS203', 'Cyber Security', 'Computer Science', 2, 'PG', 100, 3),
('PCS204', 'Natural Language Processing', 'Computer Science', 2, 'PG', 100, 4),
('PCS205', 'Cloud Architecture', 'Computer Science', 2, 'PG', 100, 3),
('PCS206', 'Deep Learning Lab', 'Computer Science', 2, 'PG', 100, 3);

-- =====================================================
-- Sample Data - Results for Arun Kumar (UG2024001)
-- =====================================================
-- Semester 1 Results
INSERT INTO results (student_id, subject_id, semester, marks_obtained, grade, result_status, exam_date, academic_year) VALUES
(1, 1, 1, 85, 'A', 'Pass', '2024-04-15', '2023-2024'),
(1, 2, 1, 78, 'B+', 'Pass', '2024-04-16', '2023-2024'),
(1, 3, 1, 92, 'O', 'Pass', '2024-04-17', '2023-2024'),
(1, 4, 1, 88, 'A', 'Pass', '2024-04-18', '2023-2024'),
(1, 5, 1, 75, 'B+', 'Pass', '2024-04-19', '2023-2024'),
(1, 6, 1, 90, 'A+', 'Pass', '2024-04-20', '2023-2024');

-- Semester 2 Results
INSERT INTO results (student_id, subject_id, semester, marks_obtained, grade, result_status, exam_date, academic_year) VALUES
(1, 7, 2, 88, 'A', 'Pass', '2024-10-15', '2024-2025'),
(1, 8, 2, 82, 'A', 'Pass', '2024-10-16', '2024-2025'),
(1, 9, 2, 79, 'B+', 'Pass', '2024-10-17', '2024-2025'),
(1, 10, 2, 91, 'O', 'Pass', '2024-10-18', '2024-2025'),
(1, 11, 2, 85, 'A', 'Pass', '2024-10-19', '2024-2025'),
(1, 12, 2, 87, 'A', 'Pass', '2024-10-20', '2024-2025');

-- Semester 3 Results
INSERT INTO results (student_id, subject_id, semester, marks_obtained, grade, result_status, exam_date, academic_year) VALUES
(1, 13, 3, 94, 'O', 'Pass', '2025-04-15', '2024-2025'),
(1, 14, 3, 76, 'B+', 'Pass', '2025-04-16', '2024-2025'),
(1, 15, 3, 83, 'A', 'Pass', '2025-04-17', '2024-2025'),
(1, 16, 3, 89, 'A+', 'Pass', '2025-04-18', '2024-2025'),
(1, 17, 3, 71, 'B', 'Pass', '2025-04-19', '2024-2025'),
(1, 18, 3, 92, 'O', 'Pass', '2025-04-20', '2024-2025');

-- Semester 4 Results
INSERT INTO results (student_id, subject_id, semester, marks_obtained, grade, result_status, exam_date, academic_year) VALUES
(1, 19, 4, 96, 'O', 'Pass', '2025-10-15', '2025-2026'),
(1, 20, 4, 88, 'A', 'Pass', '2025-10-16', '2025-2026'),
(1, 21, 4, 84, 'A', 'Pass', '2025-10-17', '2025-2026'),
(1, 22, 4, 90, 'A+', 'Pass', '2025-10-18', '2025-2026'),
(1, 23, 4, 77, 'B+', 'Pass', '2025-10-19', '2025-2026'),
(1, 24, 4, 93, 'O', 'Pass', '2025-10-20', '2025-2026');

-- =====================================================
-- Sample Data - Results for Priya Sharma (UG2024002)
-- =====================================================
-- Semester 1
INSERT INTO results (student_id, subject_id, semester, marks_obtained, grade, result_status, exam_date, academic_year) VALUES
(2, 1, 1, 92, 'O', 'Pass', '2024-04-15', '2023-2024'),
(2, 2, 1, 85, 'A', 'Pass', '2024-04-16', '2023-2024'),
(2, 3, 1, 78, 'B+', 'Pass', '2024-04-17', '2023-2024'),
(2, 4, 1, 95, 'O', 'Pass', '2024-04-18', '2023-2024'),
(2, 5, 1, 88, 'A', 'Pass', '2024-04-19', '2023-2024'),
(2, 6, 1, 91, 'O', 'Pass', '2024-04-20', '2023-2024');

-- Semester 2
INSERT INTO results (student_id, subject_id, semester, marks_obtained, grade, result_status, exam_date, academic_year) VALUES
(2, 7, 2, 90, 'A+', 'Pass', '2024-10-15', '2024-2025'),
(2, 8, 2, 87, 'A', 'Pass', '2024-10-16', '2024-2025'),
(2, 9, 2, 82, 'A', 'Pass', '2024-10-17', '2024-2025'),
(2, 10, 2, 93, 'O', 'Pass', '2024-10-18', '2024-2025'),
(2, 11, 2, 89, 'A+', 'Pass', '2024-10-19', '2024-2025'),
(2, 12, 2, 85, 'A', 'Pass', '2024-10-20', '2024-2025');

-- =====================================================
-- Sample Data - Results for Deepika Nair (PG2024001)
-- =====================================================
-- PG Semester 1
INSERT INTO results (student_id, subject_id, semester, marks_obtained, grade, result_status, exam_date, academic_year) VALUES
(4, 25, 1, 89, 'A+', 'Pass', '2024-04-15', '2023-2024'),
(4, 26, 1, 94, 'O', 'Pass', '2024-04-16', '2023-2024'),
(4, 27, 1, 86, 'A', 'Pass', '2024-04-17', '2023-2024'),
(4, 28, 1, 91, 'O', 'Pass', '2024-04-18', '2023-2024'),
(4, 29, 1, 83, 'A', 'Pass', '2024-04-19', '2023-2024'),
(4, 30, 1, 95, 'O', 'Pass', '2024-04-20', '2023-2024');

-- PG Semester 2
INSERT INTO results (student_id, subject_id, semester, marks_obtained, grade, result_status, exam_date, academic_year) VALUES
(4, 31, 2, 92, 'O', 'Pass', '2024-10-15', '2024-2025'),
(4, 32, 2, 88, 'A', 'Pass', '2024-10-16', '2024-2025'),
(4, 33, 2, 85, 'A', 'Pass', '2024-10-17', '2024-2025'),
(4, 34, 2, 90, 'A+', 'Pass', '2024-10-18', '2024-2025'),
(4, 35, 2, 87, 'A', 'Pass', '2024-10-19', '2024-2025'),
(4, 36, 2, 93, 'O', 'Pass', '2024-10-20', '2024-2025');

-- =====================================================
-- Semester Summary Data
-- =====================================================
INSERT INTO semester_summary (student_id, semester, total_marks, max_total_marks, percentage, sgpa, cgpa, total_credits, earned_credits, result_status) VALUES
(1, 1, 508, 600, 84.67, 8.47, 8.47, 18, 18, 'Pass'),
(1, 2, 512, 600, 85.33, 8.53, 8.50, 20, 20, 'Pass'),
(1, 3, 505, 600, 84.17, 8.42, 8.47, 20, 20, 'Pass'),
(1, 4, 528, 600, 88.00, 8.80, 8.55, 20, 20, 'Pass'),
(2, 1, 529, 600, 88.17, 8.82, 8.82, 18, 18, 'Pass'),
(2, 2, 526, 600, 87.67, 8.77, 8.79, 20, 20, 'Pass'),
(4, 1, 538, 600, 89.67, 8.97, 8.97, 22, 22, 'Pass'),
(4, 2, 535, 600, 89.17, 8.92, 8.94, 21, 21, 'Pass');

