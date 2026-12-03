# 🚀 تعليمات تثبيت قاعدة بيانات SmartStep

## 📋 المتطلبات الأساسية

### البرامج المطلوبة:
- **XAMPP 8.0+** أو أي خادم محلي يدعم:
  - **Apache 2.4+**
  - **MySQL 8.0+** أو **MariaDB 10.4+**
  - **PHP 8.0+**
- **phpMyAdmin** (مضمن مع XAMPP)

### متطلبات النظام:
- **نظام التشغيل**: Windows 10/11, macOS, أو Linux
- **الذاكرة**: 4 GB RAM كحد أدنى
- **مساحة القرص**: 2 GB مساحة فارغة
- **المتصفح**: Chrome, Firefox, Safari, أو Edge

## 🔧 خطوات التثبيت التفصيلية

### الخطوة 1: تحضير البيئة

#### 1.1 تشغيل XAMPP
```bash
# تشغيل XAMPP Control Panel
# أو من سطر الأوامر:
cd C:\xampp
xampp_start.exe
```

#### 1.2 تفعيل الخدمات
- ✅ **Apache**: تشغيل
- ✅ **MySQL**: تشغيل
- ⚠️ **FileZilla**: اختياري
- ⚠️ **Mercury**: اختياري

#### 1.3 التحقق من التشغيل
- افتح المتصفح واذهب إلى: `http://localhost`
- يجب أن تظهر صفحة XAMPP الرئيسية
- اختبر phpMyAdmin: `http://localhost/phpmyadmin`

### الخطوة 2: إنشاء قاعدة البيانات

#### 2.1 الطريقة الأولى: باستخدام phpMyAdmin

1. **افتح phpMyAdmin**:
   ```
   http://localhost/phpmyadmin
   ```

2. **إنشاء قاعدة البيانات**:
   - انقر على "New" في الشريط الجانبي
   - اسم قاعدة البيانات: `smartstep_lms`
   - ترميز: `utf8mb4_unicode_ci`
   - انقر "Create"

3. **استيراد الهيكل**:
   - اختر قاعدة البيانات `smartstep_lms`
   - انقر على تبويب "Import"
   - اختر ملف: `smartstep_database.sql`
   - انقر "Go"

4. **استيراد البيانات التجريبية**:
   - كرر العملية لملف: `sample_data.sql`
   - ثم لملف: `additional_sample_data.sql`

#### 2.2 الطريقة الثانية: باستخدام سطر الأوامر

```bash
# الدخول إلى MySQL
cd C:\xampp\mysql\bin
mysql -u root -p

# إنشاء قاعدة البيانات
CREATE DATABASE smartstep_lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smartstep_lms;

# استيراد الملفات
SOURCE C:/xampp/htdocs/smart step/database/smartstep_database.sql;
SOURCE C:/xampp/htdocs/smart step/database/sample_data.sql;
SOURCE C:/xampp/htdocs/smart step/database/additional_sample_data.sql;

# الخروج
EXIT;
```

### الخطوة 3: التحقق من التثبيت

#### 3.1 فحص الجداول
```sql
-- في phpMyAdmin أو MySQL Command Line
USE smartstep_lms;
SHOW TABLES;

-- يجب أن تظهر 14 جدول:
-- announcements, assignments, assignment_submissions, attendance_records
-- colleges, courses, course_materials, departments, enrollments
-- exams, messages, system_settings, users, activity_logs
```

#### 3.2 فحص البيانات
```sql
-- فحص المستخدمين
SELECT COUNT(*) as total_users FROM users;
-- النتيجة المتوقعة: 11

-- فحص المقررات
SELECT COUNT(*) as total_courses FROM courses;
-- النتيجة المتوقعة: 5

-- فحص التسجيلات
SELECT COUNT(*) as total_enrollments FROM enrollments;
-- النتيجة المتوقعة: 8
```

### الخطوة 4: اختبار الاتصال

#### 4.1 اختبار ملف PHP
```php
<?php
// إنشاء ملف اختبار: test_connection.php
include_once 'config/database.php';

try {
    $stmt = $db->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "✅ الاتصال ناجح! عدد المستخدمين: " . $result['count'];
} catch (Exception $e) {
    echo "❌ فشل الاتصال: " . $e->getMessage();
}
?>
```

#### 4.2 تشغيل الاختبار
```bash
# في المتصفح
http://localhost/smart step/test_connection.php
```

## 🔐 إعدادات الأمان

### تغيير كلمات المرور الافتراضية

#### 4.1 كلمة مرور MySQL
```sql
-- تغيير كلمة مرور root
ALTER USER 'root'@'localhost' IDENTIFIED BY 'كلمة_مرور_قوية';
FLUSH PRIVILEGES;
```

#### 4.2 تحديث ملف الإعدادات
```php
// في config/database.php
private $password = 'كلمة_المرور_الجديدة';
```

### إنشاء مستخدم قاعدة بيانات مخصص
```sql
-- إنشاء مستخدم جديد
CREATE USER 'smartstep_user'@'localhost' IDENTIFIED BY 'كلمة_مرور_قوية';

-- منح الصلاحيات
GRANT ALL PRIVILEGES ON smartstep_lms.* TO 'smartstep_user'@'localhost';
FLUSH PRIVILEGES;
```

## 🛠️ استكشاف الأخطاء وإصلاحها

### المشاكل الشائعة والحلول:

#### خطأ: "Access denied for user 'root'"
**الحل**:
```bash
# إعادة تعيين كلمة مرور MySQL
cd C:\xampp\mysql\bin
mysqld --skip-grant-tables --skip-networking
mysql -u root
UPDATE mysql.user SET authentication_string=PASSWORD('') WHERE User='root';
FLUSH PRIVILEGES;
```

#### خطأ: "Database 'smartstep_lms' doesn't exist"
**الحل**:
```sql
CREATE DATABASE smartstep_lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### خطأ: "Table doesn't exist"
**الحل**:
- تأكد من تنفيذ ملف `smartstep_database.sql` أولاً
- تحقق من وجود الجداول: `SHOW TABLES;`

#### خطأ: "Incorrect string value"
**الحل**:
```sql
-- تحديث ترميز قاعدة البيانات
ALTER DATABASE smartstep_lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- تحديث ترميز الجداول
ALTER TABLE users CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### خطأ: "Connection refused"
**الحل**:
- تأكد من تشغيل Apache و MySQL في XAMPP
- تحقق من المنافذ (Port 80 للـ Apache، Port 3306 للـ MySQL)
- أغلق برامج أخرى قد تستخدم نفس المنافذ

## 📊 التحقق من الأداء

### فحص حالة قاعدة البيانات
```sql
-- معلومات قاعدة البيانات
SELECT 
    SCHEMA_NAME as 'Database',
    DEFAULT_CHARACTER_SET_NAME as 'Charset',
    DEFAULT_COLLATION_NAME as 'Collation'
FROM information_schema.SCHEMATA 
WHERE SCHEMA_NAME = 'smartstep_lms';

-- حجم قاعدة البيانات
SELECT 
    table_schema as 'Database',
    ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as 'Size (MB)'
FROM information_schema.tables 
WHERE table_schema = 'smartstep_lms'
GROUP BY table_schema;
```

### اختبار الأداء
```sql
-- اختبار سرعة الاستعلامات
SELECT SQL_NO_CACHE COUNT(*) FROM users;
SELECT SQL_NO_CACHE * FROM courses WHERE status = 'active';
SELECT SQL_NO_CACHE u.first_name, c.name_ar 
FROM users u 
JOIN enrollments e ON u.id = e.student_id 
JOIN courses c ON e.course_id = c.id;
```

## 🔄 النسخ الاحتياطي والاستعادة

### إنشاء نسخة احتياطية
```bash
# نسخ احتياطي كامل
mysqldump -u root -p smartstep_lms > backup_smartstep_$(date +%Y%m%d).sql

# نسخ احتياطي للبيانات فقط
mysqldump -u root -p --no-create-info smartstep_lms > data_backup_$(date +%Y%m%d).sql

# نسخ احتياطي للهيكل فقط
mysqldump -u root -p --no-data smartstep_lms > structure_backup_$(date +%Y%m%d).sql
```

### استعادة النسخة الاحتياطية
```bash
# استعادة كاملة
mysql -u root -p smartstep_lms < backup_smartstep_20241201.sql

# استعادة البيانات فقط
mysql -u root -p smartstep_lms < data_backup_20241201.sql
```

## 📞 الدعم الفني

### للحصول على المساعدة:

1. **راجع ملف README.md** للمعلومات التفصيلية
2. **تحقق من سجلات الأخطاء**:
   - Apache: `C:\xampp\apache\logs\error.log`
   - MySQL: `C:\xampp\mysql\data\*.err`
   - PHP: `C:\xampp\php\logs\php_error_log`

3. **اختبر الاتصالات**:
   - قاعدة البيانات: `http://localhost/phpmyadmin`
   - الخادم: `http://localhost`
   - التطبيق: `http://localhost/smart step`

### معلومات الاتصال:
- **الموقع**: منصة SmartStep - جامعة بيشة
- **البريد الإلكتروني**: support@smartstep.bisha.edu.sa
- **الهاتف**: +966-7-123-4567

---

**تم التثبيت بنجاح! 🎉**

منصة SmartStep جاهزة للاستخدام مع قاعدة بيانات كاملة وبيانات تجريبية شاملة.
