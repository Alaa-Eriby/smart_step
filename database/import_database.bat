@echo off
echo ========================================
echo    SmartStep Database Import Script
echo    جامعة بيشة - نظام إدارة التعلم
echo ========================================
echo.

REM التحقق من وجود MySQL
if not exist "C:\xampp\mysql\bin\mysql.exe" (
    echo خطأ: لم يتم العثور على MySQL في XAMPP
    echo تأكد من تثبيت XAMPP بشكل صحيح
    pause
    exit /b 1
)

echo الخطوة 1: إنشاء قاعدة البيانات...
C:\xampp\mysql\bin\mysql.exe -u root -p -e "CREATE DATABASE IF NOT EXISTS smartstep_lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

if %errorlevel% neq 0 (
    echo فشل في إنشاء قاعدة البيانات
    pause
    exit /b 1
)

echo تم إنشاء قاعدة البيانات بنجاح!
echo.

echo الخطوة 2: استيراد الهيكل الأساسي...
C:\xampp\mysql\bin\mysql.exe -u root -p smartstep_lms < "C:\xampp\htdocs\smart step\database\smartstep_database.sql"

if %errorlevel% neq 0 (
    echo فشل في استيراد الهيكل الأساسي
    pause
    exit /b 1
)

echo تم استيراد الهيكل الأساسي بنجاح!
echo.

echo الخطوة 3: استيراد البيانات التجريبية الأساسية...
C:\xampp\mysql\bin\mysql.exe -u root -p smartstep_lms < "C:\xampp\htdocs\smart step\database\sample_data.sql"

if %errorlevel% neq 0 (
    echo فشل في استيراد البيانات التجريبية الأساسية
    pause
    exit /b 1
)

echo تم استيراد البيانات التجريبية الأساسية بنجاح!
echo.

echo الخطوة 4: استيراد البيانات التجريبية الإضافية...
C:\xampp\mysql\bin\mysql.exe -u root -p smartstep_lms < "C:\xampp\htdocs\smart step\database\additional_sample_data.sql"

if %errorlevel% neq 0 (
    echo فشل في استيراد البيانات التجريبية الإضافية
    pause
    exit /b 1
)

echo تم استيراد البيانات التجريبية الإضافية بنجاح!
echo.

echo الخطوة 5: التحقق من التثبيت...
C:\xampp\mysql\bin\mysql.exe -u root -p -e "USE smartstep_lms; SHOW TABLES; SELECT COUNT(*) as total_users FROM users; SELECT COUNT(*) as total_courses FROM courses;"

echo.
echo ========================================
echo تم إكمال استيراد قاعدة البيانات بنجاح!
echo ========================================
echo.
echo معلومات تسجيل الدخول التجريبية:
echo المدير: admin@bisha.edu.sa / password
echo الأساتذة: [name]@bisha.edu.sa / password  
echo الطلاب: [name]@student.bisha.edu.sa / password
echo.
echo يمكنك الآن الوصول إلى:
echo - phpMyAdmin: http://localhost/phpmyadmin
echo - SmartStep: http://localhost/smart step
echo.
pause
