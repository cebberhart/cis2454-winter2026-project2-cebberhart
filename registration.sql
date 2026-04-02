-- Registration Database Setup
-- Import this in phpMyAdmin to create the database and tables

CREATE DATABASE IF NOT EXISTS registration;
USE registration;

CREATE TABLE IF NOT EXISTS courses (
    code VARCHAR(10) NOT NULL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    credits INT NOT NULL
);

CREATE TABLE IF NOT EXISTS faculty (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS students (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    major VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS sections (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    course_code VARCHAR(10) NOT NULL,
    faculty_id INT NOT NULL,
    semester VARCHAR(20) NOT NULL,
    FOREIGN KEY (course_code) REFERENCES courses(code),
    FOREIGN KEY (faculty_id) REFERENCES faculty(id)
);

CREATE TABLE IF NOT EXISTS enrollments (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    section_id INT NOT NULL,
    grade VARCHAR(2) DEFAULT '',
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (section_id) REFERENCES sections(id)
);

-- Sample Data
INSERT INTO courses (code, name, description, credits) VALUES
('CIS1000', 'Intro to Computers', 'Basic computer concepts', 3),
('CIS2454', 'Full Stack Web Development', 'PHP, Node, and databases', 3);

INSERT INTO faculty (name, email) VALUES
('John Smith', 'jsmith@college.edu'),
('Jane Doe', 'jdoe@college.edu');

INSERT INTO students (name, major) VALUES
('Alice Johnson', 'CIS'),
('Bob Williams', 'CIS');

INSERT INTO sections (course_code, faculty_id, semester) VALUES
('CIS1000', 1, 'Winter 2026'),
('CIS2454', 2, 'Winter 2026');

INSERT INTO enrollments (student_id, section_id, grade) VALUES
(1, 1, 'A'),
(2, 2, 'B');