-- ===================================
-- البيانات التجريبية الإضافية لمنصة SmartStep
-- جامعة بيشة - نظام إدارة التعلم
-- ===================================

USE smartstep_lms;

-- ===================================
-- إدراج المواد التعليمية (Course Materials)
-- ===================================
INSERT INTO course_materials (course_id, title, description, file_path, file_type, file_size, uploaded_by, is_public, download_count) VALUES
(1, 'مقدمة في Python', 'ملف PDF يحتوي على أساسيات لغة Python', '/uploads/courses/cs101/python_intro.pdf', 'pdf', 2048576, 2, TRUE, 45),
(1, 'فيديو: البرمجة الأساسية', 'فيديو تعليمي عن أساسيات البرمجة', '/uploads/courses/cs101/basic_programming.mp4', 'video', 52428800, 2, TRUE, 32),
(1, 'أمثلة عملية', 'مجموعة من الأمثلة العملية للبرمجة', '/uploads/courses/cs101/examples.zip', 'document', 1024000, 2, TRUE, 28),

(3, 'مقدمة في قواعد البيانات', 'كتاب إلكتروني عن قواعد البيانات', '/uploads/courses/cs201/database_intro.pdf', 'pdf', 5242880, 4, TRUE, 38),
(3, 'تصميم قواعد البيانات', 'شرح مفصل لتصميم قواعد البيانات', '/uploads/courses/cs201/db_design.pdf', 'pdf', 3145728, 4, TRUE, 29),
(3, 'أمثلة SQL', 'مجموعة من استعلامات SQL', '/uploads/courses/cs201/sql_examples.sql', 'document', 512000, 4, TRUE, 41),

(5, 'مقدمة في الذكاء الاصطناعي', 'محاضرات الذكاء الاصطناعي', '/uploads/courses/cs401/ai_intro.pdf', 'pdf', 4194304, 6, TRUE, 22),
(5, 'خوارزميات التعلم', 'شرح خوارزميات تعلم الآلة', '/uploads/courses/cs401/ml_algorithms.pdf', 'pdf', 6291456, 6, TRUE, 18);

-- ===================================
-- إدراج الواجبات (Assignments)
-- ===================================
INSERT INTO assignments (course_id, title, description, instructions, max_score, due_date, submission_type, max_file_size, allowed_extensions, late_submission, late_penalty, status, created_by) VALUES
(1, 'الواجب الأول: أساسيات Python', 'كتابة برنامج بسيط باستخدام Python', 'اكتب برنامجاً يقوم بحساب مساحة الدائرة ومحيطها. يجب أن يطلب البرنامج من المستخدم إدخال نصف القطر ثم يعرض النتيجة.', 20.00, '2024-09-15 23:59:59', 'file', 5, 'py,txt,pdf', TRUE, 10.00, 'published', 2),
(1, 'الواجب الثاني: الحلقات والشروط', 'استخدام الحلقات والشروط في Python', 'اكتب برنامجاً يطبع الأرقام الزوجية من 1 إلى 100 ويحسب مجموعها.', 25.00, '2024-10-01 23:59:59', 'file', 5, 'py,txt,pdf', TRUE, 10.00, 'published', 2),

(3, 'تصميم قاعدة بيانات', 'تصميم قاعدة بيانات لنظام إدارة المكتبة', 'صمم قاعدة بيانات كاملة لنظام إدارة مكتبة تتضمن الكتب والمؤلفين والمستعيرين. يجب تضمين المخططات والعلاقات.', 30.00, '2024-09-30 23:59:59', 'both', 10, 'pdf,doc,docx,sql', TRUE, 15.00, 'published', 4),
(3, 'استعلامات SQL متقدمة', 'كتابة استعلامات SQL معقدة', 'اكتب مجموعة من استعلامات SQL المتقدمة تتضمن الربط بين الجداول والدوال التجميعية.', 25.00, '2024-10-15 23:59:59', 'file', 5, 'sql,txt,pdf', TRUE, 10.00, 'published', 4),

(5, 'مشروع الذكاء الاصطناعي', 'تطبيق خوارزمية تعلم آلة', 'طبق إحدى خوارزميات التعلم الآلي على مجموعة بيانات حقيقية وقدم تقريراً مفصلاً عن النتائج.', 50.00, '2024-11-30 23:59:59', 'both', 20, 'py,pdf,doc,docx,zip', TRUE, 20.00, 'published', 6);

-- ===================================
-- إدراج تسليم الواجبات (Assignment Submissions)
-- ===================================
INSERT INTO assignment_submissions (assignment_id, student_id, submission_text, file_path, file_name, file_size, submission_date, is_late, score, feedback, graded_by, graded_at, status) VALUES
(1, 7, 'تم إنجاز الواجب وفقاً للمطلوب', '/uploads/submissions/assignment_1_student_7.py', 'circle_calculator.py', 1024, '2024-09-14 20:30:00', FALSE, 18.50, 'عمل ممتاز، الكود واضح ومنظم. يمكن تحسين التعليقات.', 2, '2024-09-16 10:15:00', 'graded'),
(1, 8, 'البرنامج يعمل بشكل صحيح', '/uploads/submissions/assignment_1_student_8.py', 'my_circle_program.py', 896, '2024-09-13 18:45:00', FALSE, 19.00, 'ممتاز! الكود مكتوب بشكل احترافي.', 2, '2024-09-16 10:20:00', 'graded'),
(1, 9, 'أرجو المراجعة', '/uploads/submissions/assignment_1_student_9.py', 'circle.py', 1152, '2024-09-16 02:15:00', TRUE, 16.00, 'تأخير في التسليم. الحل صحيح لكن يحتاج لتحسين في التنسيق.', 2, '2024-09-17 09:30:00', 'graded'),

(3, 7, 'تصميم قاعدة البيانات مع الشرح المفصل', '/uploads/submissions/assignment_3_student_7.pdf', 'library_database_design.pdf', 2048576, '2024-09-28 21:00:00', FALSE, 28.00, 'تصميم ممتاز وشامل. العلاقات واضحة والتوثيق جيد.', 4, '2024-10-02 14:20:00', 'graded'),
(3, 11, 'قاعدة بيانات المكتبة', '/uploads/submissions/assignment_3_student_11.pdf', 'library_db.pdf', 1536000, '2024-09-29 19:30:00', FALSE, 26.50, 'عمل جيد، لكن ينقص بعض التفاصيل في التوثيق.', 4, '2024-10-02 14:35:00', 'graded');

-- ===================================
-- إدراج الاختبارات (Exams)
-- ===================================
INSERT INTO exams (course_id, title, description, exam_type, total_marks, duration_minutes, start_time, end_time, instructions, randomize_questions, show_results, allow_review, max_attempts, status, created_by) VALUES
(1, 'اختبار منتصف الفصل - البرمجة', 'اختبار في أساسيات البرمجة', 'midterm', 50.00, 90, '2024-10-20 09:00:00', '2024-10-20 10:30:00', 'اقرأ جميع الأسئلة بعناية قبل البدء. يُسمح باستخدام الآلة الحاسبة.', FALSE, TRUE, TRUE, 1, 'published', 2),
(1, 'الاختبار النهائي - البرمجة', 'الاختبار النهائي الشامل', 'final', 100.00, 120, '2024-12-15 09:00:00', '2024-12-15 11:00:00', 'اختبار شامل لجميع مواضيع المقرر. لا يُسمح بأي مواد مساعدة.', TRUE, FALSE, FALSE, 1, 'published', 2),

(3, 'اختبار قواعد البيانات', 'اختبار في تصميم قواعد البيانات', 'midterm', 40.00, 75, '2024-10-25 10:00:00', '2024-10-25 11:15:00', 'ركز على المفاهيم النظرية والتطبيق العملي.', FALSE, TRUE, TRUE, 1, 'published', 4),

(5, 'مسابقة الذكاء الاصطناعي', 'مسابقة سريعة في مفاهيم الذكاء الاصطناعي', 'quiz', 15.00, 30, '2024-10-10 14:00:00', '2024-10-10 14:30:00', 'مسابقة قصيرة تغطي المفاهيم الأساسية.', TRUE, TRUE, TRUE, 2, 'completed', 6);

-- ===================================
-- إدراج الإعلانات (Announcements)
-- ===================================
INSERT INTO announcements (title, content, announcement_type, target_id, priority, is_pinned, publish_date, expire_date, created_by, status, view_count) VALUES
('بداية العام الدراسي الجديد', 'نرحب بجميع الطلاب في بداية العام الدراسي الجديد 2024-2025. نتمنى لكم عاماً دراسياً موفقاً مليئاً بالإنجازات.', 'general', NULL, 'high', TRUE, '2024-08-20 08:00:00', '2024-09-01 23:59:59', 1, 'published', 156),

('تحديث مواعيد المحاضرات', 'تم تحديث مواعيد محاضرات مقرر مقدمة في البرمجة. يرجى مراجعة الجدول الجديد في صفحة المقرر.', 'course', 1, 'medium', FALSE, '2024-09-05 10:00:00', '2024-09-15 23:59:59', 2, 'published', 42),

('موعد تسليم الواجب الأول', 'تذكير: آخر موعد لتسليم الواجب الأول هو يوم الأحد 15 سبتمبر الساعة 11:59 مساءً.', 'course', 1, 'urgent', TRUE, '2024-09-12 09:00:00', '2024-09-15 23:59:59', 2, 'published', 38),

('ورشة عمل في قواعد البيانات', 'سيتم عقد ورشة عمل إضافية في تصميم قواعد البيانات يوم الخميس القادم في قاعة 201.', 'course', 3, 'medium', FALSE, '2024-09-18 11:00:00', '2024-09-25 23:59:59', 4, 'published', 29),

('إجازة منتصف الفصل', 'إجازة منتصف الفصل الدراسي ستبدأ من يوم السبت 26 أكتوبر وتنتهي يوم الخميس 31 أكتوبر.', 'general', NULL, 'medium', TRUE, '2024-10-15 12:00:00', '2024-11-01 23:59:59', 1, 'published', 89);

-- ===================================
-- إدراج سجل الحضور (Attendance Records)
-- ===================================
INSERT INTO attendance_records (course_id, student_id, attendance_date, status, notes, marked_by) VALUES
(1, 7, '2024-09-01 09:00:00', 'present', 'حضر في الوقت المحدد', 2),
(1, 8, '2024-09-01 09:00:00', 'present', 'حضر في الوقت المحدد', 2),
(1, 9, '2024-09-01 09:00:00', 'late', 'تأخر 10 دقائق', 2),
(1, 10, '2024-09-01 09:00:00', 'present', 'حضر في الوقت المحدد', 2),
(1, 11, '2024-09-01 09:00:00', 'absent', 'غياب بعذر', 2),

(1, 7, '2024-09-03 09:00:00', 'present', 'حضر في الوقت المحدد', 2),
(1, 8, '2024-09-03 09:00:00', 'present', 'حضر في الوقت المحدد', 2),
(1, 9, '2024-09-03 09:00:00', 'present', 'حضر في الوقت المحدد', 2),
(1, 10, '2024-09-03 09:00:00', 'late', 'تأخر 5 دقائق', 2),
(1, 11, '2024-09-03 09:00:00', 'present', 'حضر في الوقت المحدد', 2);

-- ===================================
-- إدراج الرسائل (Messages)
-- ===================================
INSERT INTO messages (sender_id, recipient_id, subject, message_body, message_type, priority, is_read, parent_message_id) VALUES
(2, 7, 'تهنئة على الأداء المتميز', 'أهنئك على أدائك المتميز في الواجب الأول. استمر في هذا المستوى الممتاز.', 'personal', 'normal', TRUE, NULL),
(7, 2, 'شكر واستفسار', 'شكراً لك دكتور على التقييم الإيجابي. لدي استفسار حول الواجب القادم.', 'personal', 'normal', TRUE, 1),
(4, 7, 'دعوة لورشة العمل', 'أدعوك لحضور ورشة العمل الإضافية في قواعد البيانات يوم الخميس القادم.', 'course', 'high', FALSE, NULL),
(1, 2, 'تحديث في النظام', 'تم تحديث نظام إدارة التعلم. يرجى مراجعة التحديثات الجديدة.', 'system', 'high', TRUE, NULL);

-- ===================================
-- إدراج سجل النشاطات (Activity Logs)
-- ===================================
INSERT INTO activity_logs (user_id, activity_type, activity_description, ip_address, user_agent, additional_data) VALUES
(7, 'login', 'تسجيل دخول ناجح', '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '{"login_method": "email"}'),
(7, 'course_access', 'دخول إلى مقرر مقدمة في البرمجة', '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '{"course_id": 1}'),
(7, 'assignment_submit', 'تسليم الواجب الأول', '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '{"assignment_id": 1, "file_name": "circle_calculator.py"}'),
(2, 'login', 'تسجيل دخول ناجح', '192.168.1.50', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '{"login_method": "email"}'),
(2, 'grade_assignment', 'تقييم واجب الطالب', '192.168.1.50', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '{"assignment_id": 1, "student_id": 7, "score": 18.5}');
