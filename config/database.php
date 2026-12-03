<?php
/**
 * ملف الاتصال بقاعدة البيانات
 * SmartStep Educational Platform
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'smartstep_lms';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    private $pdo;
    
    public function __construct() {
        $this->connect();
    }
    
    private function connect() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            ];
            
            $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            die('خطأ في الاتصال بقاعدة البيانات: ' . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    public function query($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log('Database Error: ' . $e->getMessage());
            return false;
        }
    }
    
    public function fetch($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt ? $stmt->fetch() : false;
    }
    
    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt ? $stmt->fetchAll() : false;
    }
    
    public function insert($table, $data) {
        $columns = implode(',', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->query($sql, $data);
        
        return $stmt ? $this->pdo->lastInsertId() : false;
    }
    
    public function update($table, $data, $where, $whereParams = []) {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "{$key} = :{$key}";
        }
        $setClause = implode(', ', $set);
        
        $sql = "UPDATE {$table} SET {$setClause} WHERE {$where}";
        $params = array_merge($data, $whereParams);
        
        return $this->query($sql, $params);
    }
    
    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM {$table} WHERE {$where}";
        return $this->query($sql, $params);
    }
    
    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }
    
    public function commit() {
        return $this->pdo->commit();
    }
    
    public function rollback() {
        return $this->pdo->rollback();
    }
}

// إنشاء مثيل عام من قاعدة البيانات
$database = new Database();
$db = $database->getConnection();

// اختبار الاتصال بقاعدة البيانات
try {
    $testConnection = $db->query("SELECT 1");
    if ($testConnection) {
        echo "تم الاتصال بقاعدة البيانات بنجاح.";
    }
} catch (Exception $e) {
    echo "فشل الاتصال بقاعدة البيانات: " . $e->getMessage();
}

// دوال مساعدة
function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        exit(0);
    }
    
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function logActivity($userId, $action, $tableName = null, $recordId = null, $oldValues = null, $newValues = null) {
    global $database;
    
    $data = [
        'user_id' => $userId,
        'action' => $action,
        'table_name' => $tableName,
        'record_id' => $recordId,
        'old_values' => $oldValues ? json_encode($oldValues, JSON_UNESCAPED_UNICODE) : null,
        'new_values' => $newValues ? json_encode($newValues, JSON_UNESCAPED_UNICODE) : null,
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
    ];
    
    $database->insert('system_logs', $data);
}

// إعدادات الجلسة
session_start();

// التحقق من تسجيل الدخول
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function getCurrentUser() {
    if (isLoggedIn()) {
        global $database;
        return $database->fetch(
            "SELECT id, first_name, last_name, email, role, status FROM users WHERE id = ?",
            [$_SESSION['user_id']]
        );
    }
    return false;
}

function requireLogin() {
    if (!isLoggedIn()) {
        jsonResponse(['error' => 'يجب تسجيل الدخول أولاً'], 401);
    }
}

function requireRole($allowedRoles) {
    requireLogin();
    $user = getCurrentUser();
    
    if (!in_array($user['role'], $allowedRoles)) {
        jsonResponse(['error' => 'ليس لديك صلاحية للوصول إلى هذه الصفحة'], 403);
    }
}

// إعدادات التطبيق
function getSetting($key, $default = null) {
    global $database;
    $setting = $database->fetch(
        "SELECT setting_value, setting_type FROM settings WHERE setting_key = ?",
        [$key]
    );
    
    if (!$setting) {
        return $default;
    }
    
    $value = $setting['setting_value'];
    
    switch ($setting['setting_type']) {
        case 'boolean':
            return filter_var($value, FILTER_VALIDATE_BOOLEAN);
        case 'number':
            return is_numeric($value) ? (float)$value : $default;
        case 'json':
            return json_decode($value, true) ?? $default;
        default:
            return $value;
    }
}

function setSetting($key, $value, $type = 'string', $description = null) {
    global $database;
    
    $data = [
        'setting_key' => $key,
        'setting_value' => $value,
        'setting_type' => $type,
        'description' => $description,
        'updated_by' => $_SESSION['user_id'] ?? null
    ];
    
    $existing = $database->fetch("SELECT id FROM settings WHERE setting_key = ?", [$key]);
    
    if ($existing) {
        unset($data['setting_key']);
        return $database->update('settings', $data, 'setting_key = ?', [$key]);
    } else {
        return $database->insert('settings', $data);
    }
}

// معالجة الأخطاء
function handleError($message, $code = 500) {
    error_log("SmartStep Error: " . $message);
    jsonResponse(['error' => $message], $code);
}

// التحقق من صحة البيانات
function validateRequired($data, $requiredFields) {
    $missing = [];
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty(trim($data[$field]))) {
            $missing[] = $field;
        }
    }
    
    if (!empty($missing)) {
        jsonResponse([
            'error' => 'الحقول التالية مطلوبة: ' . implode(', ', $missing)
        ], 400);
    }
}

// تحويل التاريخ إلى التنسيق العربي
function formatArabicDate($date) {
    if (!$date) return '';
    
    $timestamp = strtotime($date);
    $arabicMonths = [
        1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
        5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
        9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'
    ];
    
    $day = date('j', $timestamp);
    $month = $arabicMonths[(int)date('n', $timestamp)];
    $year = date('Y', $timestamp);
    
    return "{$day} {$month} {$year}";
}

// تحويل الأرقام إلى العربية
function toArabicNumbers($string) {
    $western = ['0','1','2','3','4','5','6','7','8','9'];
    $arabic = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
    
    return str_replace($western, $arabic, $string);
}

// إعداد المنطقة الزمنية
date_default_timezone_set('Asia/Riyadh');

// إعداد ترميز UTF-8
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');
?>

