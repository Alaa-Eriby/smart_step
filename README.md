# SmartStep LMS — Smart Learning Management Platform 🎓🤖

**University of Bisha — Smart Education Platform | جامعة بيشة — منصة التعليم الذكية**

[English](#-english) | [العربية](#-العربية)

---

## 🇬🇧 English

### Overview
**SmartStep** is a full-featured Learning Management System (LMS) built with **PHP**, **MySQL**, and modern **HTML5/CSS3/JavaScript**. It provides dedicated portals and workflows for **Students**, **Teachers**, and **Administrators** to manage courses, lessons, assignments, assessments, grades, discussions, attendance, and certificates.

### Key Features
- **Students (`pages/students/`):** Browse and enroll in courses, view lessons & modules, submit assignments, take assessments, track grades & academic progress, and earn certificates.
- **Teachers (`pages/teachers/`):** Create and manage courses (`pages/courses/`), build assessments and question banks, grade assignment submissions, monitor attendance, and review student performance.
- **Administrators (`pages/admin/`):** Manage users & roles, courses, assessments, system settings, and audit logs (`system_logs`), plus a built-in database manager (`admin/database_manager.php`).
- **RESTful PHP API (`api/`):** Modular backend endpoints (`users.php`, `courses.php`, `assessments.php`) connected to a normalized **23-table MySQL database**.

### Tech Stack
- **Frontend:** HTML5, CSS3 (Grid, Flexbox, custom design tokens & animations), Vanilla JavaScript (`assets/js/main.js`, `unified-navigation.js`).
- **Backend:** PHP 7.4+ (`api/`, `admin/database_manager.php`, `config/database.php`).
- **Database:** MySQL 5.7+ / MariaDB (`database.sql`, `sample_data.sql`, `setup_database.sql`).

### Project Structure
```text
smart_step/
├── admin/                  # Database management utilities
├── api/                    # Backend JSON/REST endpoints (users, courses, assessments)
├── assets/                 # CSS themes, JS modules, and images
├── config/
│   └── database.php        # MySQL connection configuration
├── database/               # SQL schemas, sample data, and import scripts
├── pages/
│   ├── admin/              # Admin portal views
│   ├── auth/               # Login & registration
│   ├── courses/            # Course browsing, details, and editing
│   ├── students/           # Student dashboard, assignments, grades, profile
│   └── teachers/           # Teacher dashboard, assignments, grades, profile
├── uploads/                # Uploaded course materials & submissions
├── database.sql            # Core 23-table schema
├── sample_data.sql         # Sample dataset for testing
├── run_smartstep.bat       # Quick local launch script (Windows)
└── index.html              # Landing page
```

### Database Schema (`database.sql`)
Includes **23 relational tables**:
`users`, `educational_levels`, `specializations`, `courses`, `course_enrollments`, `course_modules`, `lessons`, `assessments`, `assessment_questions`, `question_options`, `assessment_attempts`, `student_answers`, `assignments`, `assignment_submissions`, `announcements`, `discussions`, `discussion_replies`, `grades`, `attendance`, `student_progress`, `certificates`, `system_logs`, `settings`.

### Local Setup
1. **Environment:** Install **XAMPP** or **Laragon** (Apache + PHP 7.4+ + MySQL 5.7+).
2. **Database:**
   - Create a database named `smartstep_db` (`utf8mb4_unicode_ci`).
   - Import `database.sql` (and optionally `sample_data.sql`), or run `database/import_database.bat`.
3. **Configuration:** Update your MySQL credentials in `config/database.php`.
4. **Run:** Place the folder in `htdocs/` (or `www/`), or use `run_smartstep.bat`, then open `http://localhost/smart_step/index.html`.

---

### 🚀 Future Development & AI Integration Roadmap

The roadmap below outlines how to evolve **SmartStep** into an **AI-Powered Intelligent Tutoring & LMS Platform** using LLMs (e.g., **Gemini API** / **OpenAI API**) and vector search while building cleanly on the existing `api/` and database structure:

1. **Phase 1 — AI Study Tutor & Course Assistant (RAG):**
   - Embed an AI Tutor inside `pages/courses/details.html` and `pages/students/dashboard.html`.
   - Connect via **RAG (Retrieval-Augmented Generation)** to `course_modules`, `lessons`, and `discussions` so students get instant, course-grounded explanations and Q&A in Arabic and English.
2. **Phase 2 — AI Quiz & Assignment Generator for Teachers:**
   - Add an AI generator in `pages/teachers/dashboard.html` and `api/assessments.php` that reads lesson content (`lessons`) and automatically creates MCQs, true/false, and essay questions directly into `assessment_questions` and `question_options`.
3. **Phase 3 — AI Automated Grading & Personalized Feedback:**
   - Assist teachers in `pages/teachers/assignments.html` and `grades.html` by analyzing `assignment_submissions` and `student_answers` against a rubric, suggesting scores, and drafting constructive feedback.
4. **Phase 4 — Predictive Analytics & Adaptive Learning Paths:**
   - Analyze `student_progress`, `attendance`, and `assessment_attempts` to detect at-risk students early and recommend personalized revision plans and supplementary lessons.
5. **Phase 5 — Architecture, Security & Production Readiness:**
   - Create an `api/ai/` layer in PHP (or a Python FastAPI microservice for embeddings/RAG).
   - Move API keys and DB credentials into `.env` (excluded via `.gitignore`).
   - Add response caching for repeated student queries, enforce `PDO` prepared statements, CSRF tokens, and role-based session validation across all `api/` endpoints.

---

## 🇸🇦 العربية

### نظرة عامة
منصة **SmartStep** هي نظام إدارة تعليمي متكامل (**LMS**) مصمم لدعم العملية التعليمية بأحدث التقنيات، مبني باستخدام **PHP** و**MySQL** وواجهات ويب حديثة. توفر المنصة بوابات مخصصة للطلاب والمعلمين والإداريين لإدارة المقررات، الدروس، الواجبات، الاختبارات، الدرجات، المناقشات، الحضور، والشهادات.

### المميزات الحالية
- **بوابة الطلاب (`pages/students/`):** تصفح المقررات والتسجيل فيها، متابعة الدروس والوحدات، تسليم الواجبات، أداء الاختبارات، متابعة الدرجات والتقدم الأكاديمي، والحصول على الشهادات.
- **بوابة المعلمين (`pages/teachers/`):** إنشاء وإدارة المقررات (`pages/courses/`)، بناء الاختبارات وبنوك الأسئلة، تصحيح الواجبات، رصد الحضور، ومتابعة أداء الطلاب.
- **بوابة الإدارة (`pages/admin/`):** إدارة المستخدمين والأدوار، المقررات، الاختبارات، إعدادات النظام، وسجلات النشاط (`system_logs`)، بالإضافة إلى أداة إدارة قاعدة البيانات (`admin/database_manager.php`).
- **واجهات برمجية (`api/`):** نقاط اتصال خلفية (`users.php`, `courses.php`, `assessments.php`) مرتبطة بقاعدة بيانات مترابطة تضم **23 جدولاً**.

### طريقة التشغيل محلياً
1. **بيئة التشغيل:** تثبيت **XAMPP** أو **Laragon** (Apache + PHP 7.4+ + MySQL 5.7+).
2. **قاعدة البيانات:** أنشئ قاعدة بيانات باسم `smartstep_db` بترميز `utf8mb4_unicode_ci` ثم استورد `database.sql` (و`sample_data.sql` اختيارياً)، أو شغّل `database/import_database.bat`.
3. **إعداد الاتصال:** عدّل بيانات الاتصال في `config/database.php`.
4. **التشغيل:** ضع المجلد داخل `htdocs` (أو استخدم `run_smartstep.bat`) وافتح `http://localhost/smart_step/index.html`.

---

### 🤖 خطة التطوير المستقبلية ودمج الذكاء الاصطناعي

تهدف هذه الخطة إلى ترقية منصة **SmartStep** إلى **بيئة تعليمية ذكية مدعومة بالذكاء الاصطناعي** عبر ربطها بنماذج اللغة الكبيرة (**Gemini API** أو **OpenAI API**) والبحث الدلالي دون الحاجة لإعادة بناء النظام من الصفر:

1. **المرحلة 1 — المعلم الذكي المساعد للطالب (AI Study Tutor):**
   - إضافة مساعد ذكي داخل صفحات المقررات (`pages/courses/details.html`) ولوحة الطالب (`pages/students/dashboard.html`).
   - يعتمد على تقنية **RAG** للقراءة المباشرة من جدولي `course_modules` و`lessons` للإجابة عن أسئلة الطلاب وشرح المفاهيم الصعبة باللغتين العربية والإنجليزية.
2. **المرحلة 2 — مولّد الاختبارات والأسئلة بالذكاء الاصطناعي:**
   - تزويد المعلم بأداة داخل `api/assessments.php` تولّد أسئلة (اختيار من متعدد، صح/خطأ، مقالية) تلقائياً من محتوى الدرس وحفظها مباشرة في `assessment_questions` و`question_options`.
3. **المرحلة 3 — التصحيح الذكي والتغذية الراجعة الفورية:**
   - مساعدة المعلم في `pages/teachers/assignments.html` عبر تحليل إجابات الطلاب في `assignment_submissions` و`student_answers` واقتراح الدرجة وملاحظات التحسين.
4. **المرحلة 4 — التحليلات التنبؤية ومسارات التعلم التكيفية:**
   - تحليل بيانات `student_progress` و`attendance` و`assessment_attempts` لاكتشاف الطلاب المتعثرين مبكراً واقتراح خطط مراجعة مخصصة لكل طالب.
5. **المرحلة 5 — البنية التقنية والأمان للإنتاج:**
   - إنشاء طبقة `api/ai/` منظمة في PHP (أو خدمة مصغرة بـ Python FastAPI لمعالجة الـ Embeddings).
   - نقل مفاتيح الـ API وبيانات قاعدة البيانات إلى ملف `.env` (مستبعد في `.gitignore`).
   - تفعيل التخزين المؤقت (Caching) لتقليل تكلفة الـ API، ومراجعة جميع نقاط `api/` لضمان استخدام `PDO` Prepared Statements وحماية الجلسات وCSRF.

---

## 📄 License
This project is open for educational and development purposes.
