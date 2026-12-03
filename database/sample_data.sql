-- ===================================
-- البيانات التجريبية لمنصة SmartStep
-- جامعة بيشة - نظام إدارة التعلم
-- ===================================

USE smartstep_lms;

-- ===================================
-- إدراج المستخدمين (Users)
-- ===================================

-- المدير العام
INSERT INTO users (user_id, email, password_hash, first_name, last_name, phone, date_of_birth, gender, user_type, status, email_verified) VALUES
('ADM001', 'admin@bisha.edu.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'محمد', 'الأحمد', '+966501234567', '1980-05-15', 'male', 'admin', 'active', TRUE);

-- أعضاء هيئة التدريس
INSERT INTO users (user_id, email, password_hash, first_name, last_name, phone, date_of_birth, gender, user_type, status, email_verified) VALUES
('TCH001', 'ahmed.salem@bisha.edu.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'أحمد', 'سالم', '+966502345678', '1975-03-20', 'male', 'teacher', 'active', TRUE),
('TCH002', 'fatima.ali@bisha.edu.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'فاطمة', 'علي', '+966503456789', '1982-08-12', 'female', 'teacher', 'active', TRUE),
('TCH003', 'khalid.harbi@bisha.edu.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'خالد', 'الحربي', '+966504567890', '1978-11-05', 'male', 'teacher', 'active', TRUE),
('TCH004', 'sara.mohammed@bisha.edu.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'سارة', 'محمد', '+966505678901', '1985-02-28', 'female', 'teacher', 'active', TRUE),
('TCH005', 'omar.abdullah@bisha.edu.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'عمر', 'عبدالله', '+966506789012', '1980-07-18', 'male', 'teacher', 'active', TRUE);

-- الطلاب
INSERT INTO users (user_id, email, password_hash, first_name, last_name, phone, date_of_birth, gender, user_type, status, email_verified) VALUES
('STD001', 'ali.hassan@student.bisha.edu.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'علي', 'حسن', '+966507890123', '2002-01-15', 'male', 'student', 'active', TRUE),
('STD002', 'nora.ahmed@student.bisha.edu.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'نورا', 'أحمد', '+966508901234', '2001-09-22', 'female', 'student', 'active', TRUE),
('STD003', 'mohammed.salem@student.bisha.edu.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'محمد', 'سالم', '+966509012345', '2002-05-08', 'male', 'student', 'active', TRUE),
('STD004', 'aisha.omar@student.bisha.edu.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'عائشة', 'عمر', '+966510123456', '2001-12-03', 'female', 'student', 'active', TRUE),
('STD005', 'youssef.ali@student.bisha.edu.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'يوسف', 'علي', '+966511234567', '2002-03-17', 'male', 'student', 'active', TRUE);

-- ===================================
-- إدراج الكليات (Colleges)
-- ===================================
INSERT INTO colleges (college_code, name_ar, name_en, description, dean_id, established_year, status) VALUES
('ENG', 'كلية الهندسة', 'College of Engineering', 'كلية الهندسة تقدم برامج متنوعة في مختلف التخصصات الهندسية', 2, 2010, 'active'),
('CS', 'كلية علوم الحاسب', 'College of Computer Science', 'كلية علوم الحاسب والمعلومات تركز على التقنيات الحديثة', 3, 2012, 'active'),
('BUS', 'كلية إدارة الأعمال', 'College of Business Administration', 'كلية إدارة الأعمال تقدم برامج في الإدارة والاقتصاد', 4, 2008, 'active');

-- ===================================
-- إدراج الأقسام (Departments)
-- ===================================
INSERT INTO departments (department_code, name_ar, name_en, description, college_id, head_id, status) VALUES
('CSE', 'هندسة الحاسب', 'Computer Engineering', 'قسم هندسة الحاسب والشبكات', 1, 2, 'active'),
('CS', 'علوم الحاسب', 'Computer Science', 'قسم علوم الحاسب والبرمجة', 2, 4, 'active'),
('IS', 'نظم المعلومات', 'Information Systems', 'قسم نظم المعلومات وقواعد البيانات', 2, 5, 'active');

-- ===================================
-- إدراج المقررات (Courses)
-- ===================================
INSERT INTO courses (course_code, name_ar, name_en, description, credit_hours, level, semester, academic_year, department_id, instructor_id, max_students, enrolled_students, course_type, status, start_date, end_date) VALUES
('CS101', 'مقدمة في البرمجة', 'Introduction to Programming', 'مقرر تمهيدي في أساسيات البرمجة باستخدام لغة Python', 3, 'undergraduate', 'fall', '2024-2025', 2, 2, 35, 5, 'mixed', 'active', '2024-09-01', '2024-12-20'),
('CS102', 'هياكل البيانات', 'Data Structures', 'دراسة هياكل البيانات الأساسية والخوارزميات', 4, 'undergraduate', 'spring', '2024-2025', 2, 3, 30, 0, 'theoretical', 'active', '2025-02-01', '2025-05-20'),
('CS201', 'قواعد البيانات', 'Database Systems', 'تصميم وإدارة قواعد البيانات العلائقية', 3, 'undergraduate', 'fall', '2024-2025', 3, 4, 25, 3, 'mixed', 'active', '2024-09-01', '2024-12-20'),
('CS301', 'تطوير تطبيقات الويب', 'Web Development', 'تطوير تطبيقات الويب باستخدام التقنيات الحديثة', 4, 'undergraduate', 'spring', '2024-2025', 2, 5, 20, 0, 'practical', 'active', '2025-02-01', '2025-05-20'),
('CS401', 'الذكاء الاصطناعي', 'Artificial Intelligence', 'مقدمة في الذكاء الاصطناعي وتعلم الآلة', 3, 'undergraduate', 'fall', '2024-2025', 2, 6, 25, 4, 'theoretical', 'active', '2024-09-01', '2024-12-20');

-- ===================================
-- إدراج تسجيل الطلاب (Enrollments)
-- ===================================
INSERT INTO enrollments (student_id, course_id, enrollment_date, status, attendance_percentage) VALUES
(7, 1, '2024-08-25 10:00:00', 'enrolled', 85.5),
(8, 1, '2024-08-25 10:15:00', 'enrolled', 92.3),
(9, 1, '2024-08-25 10:30:00', 'enrolled', 78.9),
(10, 1, '2024-08-25 10:45:00', 'enrolled', 88.7),
(11, 1, '2024-08-25 11:00:00', 'enrolled', 95.2),
(7, 3, '2024-08-25 11:15:00', 'enrolled', 90.1),
(9, 3, '2024-08-25 11:30:00', 'enrolled', 82.4),
(11, 3, '2024-08-25 11:45:00', 'enrolled', 87.6);

-- ===================================
-- إدراج إعدادات النظام (System Settings)
-- ===================================
INSERT INTO system_settings (setting_key, setting_value, setting_type, description, is_public, updated_by) VALUES
('site_name', 'منصة SmartStep - جامعة بيشة', 'string', 'اسم الموقع', TRUE, 1),
('site_description', 'نظام إدارة التعلم الإلكتروني لجامعة بيشة', 'string', 'وصف الموقع', TRUE, 1),
('academic_year', '2024-2025', 'string', 'العام الدراسي الحالي', TRUE, 1),
('current_semester', 'fall', 'string', 'الفصل الدراسي الحالي', TRUE, 1),
('max_file_upload_size', '10', 'integer', 'الحد الأقصى لحجم رفع الملفات بالميجابايت', FALSE, 1),
('enable_notifications', 'true', 'boolean', 'تفعيل الإشعارات', FALSE, 1);
