<?php
/**
 * واجهة إدارة قاعدة البيانات البسيطة
 * SmartStep Database Manager
 */

// تضمين ملف الاتصال بقاعدة البيانات
require_once '../config/database.php';

// التحقق من وجود قاعدة البيانات
$dbExists = false;
try {
    $checkDb = $database->query("SELECT SCHEMA_NAME FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = 'smartstep_lms'");
    $dbExists = $checkDb && $checkDb->rowCount() > 0;
} catch (Exception $e) {
    $dbExists = false;
}

// معالجة طلبات الاستيراد
$message = '';
$messageType = '';

if ($_POST['action'] ?? '' === 'import') {
    $importType = $_POST['import_type'] ?? '';
    
    try {
        switch ($importType) {
            case 'structure':
                $sql = file_get_contents('../database/smartstep_database.sql');
                $database->getConnection()->exec($sql);
                $message = 'تم استيراد هيكل قاعدة البيانات بنجاح!';
                $messageType = 'success';
                break;
                
            case 'sample_data':
                $sql = file_get_contents('../database/sample_data.sql');
                $database->getConnection()->exec($sql);
                $message = 'تم استيراد البيانات التجريبية الأساسية بنجاح!';
                $messageType = 'success';
                break;
                
            case 'additional_data':
                $sql = file_get_contents('../database/additional_sample_data.sql');
                $database->getConnection()->exec($sql);
                $message = 'تم استيراد البيانات التجريبية الإضافية بنجاح!';
                $messageType = 'success';
                break;
                
            case 'all':
                // استيراد جميع الملفات
                $files = [
                    '../database/smartstep_database.sql',
                    '../database/sample_data.sql',
                    '../database/additional_sample_data.sql'
                ];
                
                foreach ($files as $file) {
                    if (file_exists($file)) {
                        $sql = file_get_contents($file);
                        $database->getConnection()->exec($sql);
                    }
                }
                
                $message = 'تم استيراد جميع ملفات قاعدة البيانات بنجاح!';
                $messageType = 'success';
                break;
        }
    } catch (Exception $e) {
        $message = 'خطأ في الاستيراد: ' . $e->getMessage();
        $messageType = 'error';
    }
}

// الحصول على إحصائيات قاعدة البيانات
$stats = [];
if ($dbExists) {
    try {
        $tables = $database->fetchAll("SHOW TABLES");
        $stats['tables_count'] = count($tables);
        
        $stats['users_count'] = $database->fetch("SELECT COUNT(*) as count FROM users")['count'] ?? 0;
        $stats['courses_count'] = $database->fetch("SELECT COUNT(*) as count FROM courses")['count'] ?? 0;
        $stats['enrollments_count'] = $database->fetch("SELECT COUNT(*) as count FROM enrollments")['count'] ?? 0;
    } catch (Exception $e) {
        $stats = ['error' => $e->getMessage()];
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة قاعدة البيانات - SmartStep</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: none;
            margin-bottom: 20px;
        }
        .card-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
        }
        .btn-custom {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 25px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.4);
            color: white;
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .stats-card {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            margin-bottom: 15px;
        }
        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .stats-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h1><i class="fas fa-database me-3"></i>إدارة قاعدة البيانات SmartStep</h1>
                        <p class="mb-0">جامعة بيشة - نظام إدارة التعلم الإلكتروني</p>
                    </div>
                    <div class="card-body">
                        
                        <?php if ($message): ?>
                        <div class="alert alert-<?= $messageType === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show">
                            <i class="fas fa-<?= $messageType === 'success' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
                            <?= htmlspecialchars($message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <!-- حالة قاعدة البيانات -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4><i class="fas fa-info-circle me-2"></i>حالة قاعدة البيانات</h4>
                                <div class="alert alert-<?= $dbExists ? 'success' : 'warning' ?>">
                                    <i class="fas fa-<?= $dbExists ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
                                    <?= $dbExists ? 'قاعدة البيانات موجودة ومتصلة' : 'قاعدة البيانات غير موجودة أو غير متصلة' ?>
                                </div>
                            </div>
                        </div>

                        <!-- الإحصائيات -->
                        <?php if ($dbExists && !isset($stats['error'])): ?>
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="stats-card">
                                    <div class="stats-number"><?= $stats['tables_count'] ?? 0 ?></div>
                                    <div class="stats-label">الجداول</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stats-card">
                                    <div class="stats-number"><?= $stats['users_count'] ?? 0 ?></div>
                                    <div class="stats-label">المستخدمين</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stats-card">
                                    <div class="stats-number"><?= $stats['courses_count'] ?? 0 ?></div>
                                    <div class="stats-label">المقررات</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stats-card">
                                    <div class="stats-number"><?= $stats['enrollments_count'] ?? 0 ?></div>
                                    <div class="stats-label">التسجيلات</div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- أدوات الاستيراد -->
                        <div class="row">
                            <div class="col-12">
                                <h4><i class="fas fa-upload me-2"></i>استيراد قاعدة البيانات</h4>
                                <form method="POST" class="row g-3">
                                    <input type="hidden" name="action" value="import">
                                    
                                    <div class="col-md-6">
                                        <label class="form-label">نوع الاستيراد:</label>
                                        <select name="import_type" class="form-select" required>
                                            <option value="">اختر نوع الاستيراد</option>
                                            <option value="all">استيراد كامل (الهيكل + البيانات)</option>
                                            <option value="structure">هيكل قاعدة البيانات فقط</option>
                                            <option value="sample_data">البيانات التجريبية الأساسية</option>
                                            <option value="additional_data">البيانات التجريبية الإضافية</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6 d-flex align-items-end">
                                        <button type="submit" class="btn btn-custom w-100">
                                            <i class="fas fa-download me-2"></i>بدء الاستيراد
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- روابط مفيدة -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h4><i class="fas fa-link me-2"></i>روابط مفيدة</h4>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="http://localhost/phpmyadmin" target="_blank" class="btn btn-outline-primary">
                                        <i class="fas fa-database me-2"></i>phpMyAdmin
                                    </a>
                                    <a href="../index.html" class="btn btn-outline-success">
                                        <i class="fas fa-home me-2"></i>الصفحة الرئيسية
                                    </a>
                                    <a href="../database/README.md" target="_blank" class="btn btn-outline-info">
                                        <i class="fas fa-book me-2"></i>دليل قاعدة البيانات
                                    </a>
                                    <a href="../database/INSTALLATION.md" target="_blank" class="btn btn-outline-warning">
                                        <i class="fas fa-cog me-2"></i>تعليمات التثبيت
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
