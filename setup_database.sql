-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS smartstep_db;
USE smartstep_db;

-- إنشاء جدول المستخدمين
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'teacher', 'admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- إنشاء جدول الدورات
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    teacher_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES users(id)
);

-- إنشاء جدول التقييمات
CREATE TABLE IF NOT EXISTS assessments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT,
    title VARCHAR(255) NOT NULL,
    max_score INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id)
);

-- إدخال بيانات اختبارية في جدول المستخدمين
INSERT INTO users (name, email, password, role) VALUES
('أحمد علي', 'ahmed@example.com', 'password123', 'student'),
('سارة محمد', 'sara@example.com', 'password123', 'teacher'),
('مدير النظام', 'admin@example.com', 'adminpassword', 'admin');

-- إدخال بيانات اختبارية في جدول الدورات
INSERT INTO courses (title, description, teacher_id) VALUES
('الرياضيات المتقدمة', 'دورة متقدمة في الرياضيات', 2),
('البرمجة بلغة بايثون', 'تعلم أساسيات البرمجة باستخدام بايثون', 2);

-- إدخال بيانات اختبارية في جدول التقييمات
INSERT INTO assessments (course_id, title, max_score) VALUES
(1, 'اختبار منتصف الفصل', 100),
(2, 'مشروع نهاية الفصل', 100);
