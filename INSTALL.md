# تعليمات التثبيت السريع - منصة SmartStep

## الخطوات الأساسية للتثبيت

### 1. متطلبات الخادم
تأكد من توفر المتطلبات التالية على خادمك:
- Apache 2.4+ أو Nginx 1.18+
- PHP 7.4+ مع الإضافات التالية:
  - mysqli
  - pdo_mysql
  - json
  - session
  - filter
- MySQL 5.7+ أو MariaDB 10.3+

### 2. رفع الملفات
```bash
# رفع جميع ملفات المشروع إلى مجلد الموقع
# استبدل /path/to/your/website بالمسار الصحيح
cp -r smartstep_project/* /path/to/your/website/
```

### 3. إعداد قاعدة البيانات

#### أ. إنشاء قاعدة البيانات
```sql
-- تسجيل الدخول إلى MySQL
mysql -u root -p

-- إنشاء قاعدة البيانات
CREATE DATABASE smartstep_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- إنشاء مستخدم مخصص (اختياري ولكن مُوصى به)
CREATE USER 'smartstep_user'@'localhost' IDENTIFIED BY 'كلمة_مرور_قوية';
GRANT ALL PRIVILEGES ON smartstep_db.* TO 'smartstep_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### ب. استيراد هيكل قاعدة البيانات
```bash
# استيراد هيكل الجداول
mysql -u smartstep_user -p smartstep_db < database.sql

# استيراد البيانات التجريبية (اختياري)
mysql -u smartstep_user -p smartstep_db < sample_data.sql
```

### 4. تكوين الاتصال بقاعدة البيانات
قم بتحرير ملف `config/database.php`:
```php
<?php
// إعدادات قاعدة البيانات
define('DB_HOST', 'localhost');           // عنوان خادم قاعدة البيانات
define('DB_NAME', 'smartstep_db');        // اسم قاعدة البيانات
define('DB_USER', 'smartstep_user');      // اسم المستخدم
define('DB_PASS', 'كلمة_مرور_قوية');      // كلمة المرور
define('DB_CHARSET', 'utf8mb4');          // ترميز قاعدة البيانات
?>
```

### 5. ضبط صلاحيات المجلدات
```bash
# ضبط صلاحيات مجلدات الرفع
chmod 755 uploads/
chmod 755 uploads/assignments/
chmod 755 uploads/profiles/

# ضبط صلاحيات ملفات التكوين (للحماية)
chmod 644 config/database.php

# ضبط صلاحيات ملفات PHP
find . -name "*.php" -exec chmod 644 {} \;

# ضبط صلاحيات المجلدات
find . -type d -exec chmod 755 {} \;
```

### 6. إعداد Apache (إذا كنت تستخدم Apache)
أنشئ ملف `.htaccess` في المجلد الجذر:
```apache
# حماية ملفات التكوين
<Files "*.sql">
    Order allow,deny
    Deny from all
</Files>

<Files "config/*.php">
    Order allow,deny
    Deny from all
</Files>

# إعادة كتابة الروابط (اختياري)
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]

# ضغط الملفات
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>

# تخزين مؤقت للملفات الثابتة
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 month"
    ExpiresByType image/jpeg "access plus 1 month"
    ExpiresByType image/gif "access plus 1 month"
    ExpiresByType image/png "access plus 1 month"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/pdf "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType application/x-javascript "access plus 1 month"
    ExpiresByType application/x-shockwave-flash "access plus 1 month"
    ExpiresByType image/x-icon "access plus 1 year"
    ExpiresDefault "access plus 2 days"
</IfModule>
```

### 7. اختبار التثبيت
1. افتح المتصفح وانتقل إلى عنوان موقعك
2. يجب أن تظهر الصفحة الرئيسية لمنصة SmartStep
3. جرب إنشاء حساب جديد للتأكد من عمل قاعدة البيانات
4. جرب تسجيل الدخول بالحسابات التجريبية (إذا قمت بتحميل البيانات التجريبية)

## الحسابات التجريبية (إذا تم تحميل البيانات التجريبية)

### حساب إداري
- البريد الإلكتروني: admin@smartstep.edu
- كلمة المرور: admin123

### حساب معلم
- البريد الإلكتروني: teacher@smartstep.edu
- كلمة المرور: teacher123

### حساب طالب
- البريد الإلكتروني: student@smartstep.edu
- كلمة المرور: student123

## استكشاف الأخطاء وإصلاحها

### خطأ في الاتصال بقاعدة البيانات
- تأكد من صحة بيانات الاتصال في `config/database.php`
- تأكد من تشغيل خدمة MySQL
- تأكد من وجود قاعدة البيانات والمستخدم

### خطأ 500 Internal Server Error
- تحقق من سجلات الأخطاء في Apache/Nginx
- تأكد من صحة صلاحيات الملفات والمجلدات
- تأكد من تفعيل إضافات PHP المطلوبة

### مشاكل في رفع الملفات
- تأكد من صلاحيات مجلد `uploads/`
- تحقق من إعدادات PHP:
  ```ini
  upload_max_filesize = 10M
  post_max_size = 10M
  max_execution_time = 300
  ```

### مشاكل في عرض الخطوط العربية
- تأكد من ضبط ترميز قاعدة البيانات على `utf8mb4`
- تأكد من وجود `<meta charset="UTF-8">` في ملفات HTML

## الأمان والحماية

### تأمين قاعدة البيانات
```sql
-- تغيير كلمة مرور المستخدم
ALTER USER 'smartstep_user'@'localhost' IDENTIFIED BY 'كلمة_مرور_جديدة_قوية';

-- إزالة الصلاحيات غير الضرورية
REVOKE ALL PRIVILEGES ON *.* FROM 'smartstep_user'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON smartstep_db.* TO 'smartstep_user'@'localhost';
FLUSH PRIVILEGES;
```

### حماية الملفات الحساسة
```bash
# منع الوصول المباشر لملفات التكوين
echo "deny from all" > config/.htaccess

# حماية ملفات SQL
chmod 600 *.sql
```

### تفعيل HTTPS (مُوصى به بشدة)
- احصل على شهادة SSL (مجانية من Let's Encrypt)
- قم بتكوين Apache/Nginx لاستخدام HTTPS
- أضف إعادة توجيه من HTTP إلى HTTPS

## النسخ الاحتياطية

### نسخة احتياطية لقاعدة البيانات
```bash
# إنشاء نسخة احتياطية يومية
mysqldump -u smartstep_user -p smartstep_db > backup_$(date +%Y%m%d).sql

# أتمتة النسخ الاحتياطية باستخدام cron
# أضف هذا السطر إلى crontab
0 2 * * * mysqldump -u smartstep_user -p'كلمة_المرور' smartstep_db > /path/to/backups/backup_$(date +\%Y\%m\%d).sql
```

### نسخة احتياطية للملفات
```bash
# ضغط وأرشفة ملفات الموقع
tar -czf smartstep_backup_$(date +%Y%m%d).tar.gz /path/to/your/website/
```

## الدعم الفني
إذا واجهت أي مشاكل في التثبيت:
1. راجع ملف README.md للمزيد من التفاصيل
2. تحقق من سجلات الأخطاء في الخادم
3. تواصل معنا على: support@smartstep.edu

---
**آخر تحديث: يناير 2025**

