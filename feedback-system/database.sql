-- Anonymous Feedback System Database
-- Import this file in phpMyAdmin or run: mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS feedback_system;
USE feedback_system;

-- Feedback Table
CREATE TABLE IF NOT EXISTS feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    category ENUM('Faculty', 'Course', 'Infrastructure', 'Other') NOT NULL,
    subject VARCHAR(255) NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comments TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin Table
CREATE TABLE IF NOT EXISTS admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Token Table (prevents duplicate submissions per session)
CREATE TABLE IF NOT EXISTS tokens (
    token_id INT AUTO_INCREMENT PRIMARY KEY,
    token_hash VARCHAR(64) NOT NULL UNIQUE,
    status ENUM('used', 'unused') DEFAULT 'unused',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin user: username = admin, password = admin123
INSERT INTO admin (username, password)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE admin_id = admin_id;

-- Sample feedback data
INSERT INTO feedback (category, subject, rating, comments) VALUES
('Faculty', 'Mathematics', 5, 'Very clear explanations and helpful during doubt sessions.'),
('Faculty', 'Physics', 3, 'Lectures could be more interactive.'),
('Course', 'BCA Syllabus', 4, 'Curriculum is well-structured but needs more practical sessions.'),
('Infrastructure', 'Computer Lab', 4, 'Good systems but internet speed could be improved.'),
('Faculty', 'Database Management', 5, 'Best professor, makes complex topics easy.'),
('Course', 'Web Development', 4, 'Very relevant to industry needs.'),
('Infrastructure', 'Library', 3, 'Needs more updated books and resources.'),
('Other', 'Canteen', 2, 'Food quality and hygiene need improvement.');
