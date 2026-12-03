<?php
/**
 * API إدارة المستخدمين
 * SmartStep Educational Platform
 */

require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        handleGetRequest();
        break;
    case 'POST':
        handlePostRequest($input);
        break;
    case 'PUT':
        handlePutRequest($input);
        break;
    case 'DELETE':
        handleDeleteRequest();
        break;
    default:
        jsonResponse(['error' => 'طريقة غير مدعومة'], 405);
}

function handleGetRequest() {
    global $database;
    
    if (isset($_GET['action'])) {
        switch ($_GET['action']) {
            case 'profile':
                requireLogin();
                getUserProfile();
                break;
            case 'list':
                requireRole(['admin']);
                getUsersList();
                break;
            case 'stats':
                requireRole(['admin']);
                getUsersStats();
                break;
            default:
                jsonResponse(['error' => 'إجراء غير صحيح'], 400);
        }
    } else {
        jsonResponse(['error' => 'يجب تحديد الإجراء المطلوب'], 400);
    }
}

function handlePostRequest($input) {
    global $database;
    
    if (isset($_GET['action'])) {
        switch ($_GET['action']) {
            case 'register':
                registerUser($input);
                break;
            case 'login':
                loginUser($input);
                break;
            case 'logout':
                logoutUser();
                break;
            case 'create':
                requireRole(['admin']);
                createUser($input);
                break;
            default:
                jsonResponse(['error' => 'إجراء غير صحيح'], 400);
        }
    } else {
        jsonResponse(['error' => 'يجب تحديد الإجراء المطلوب'], 400);
    }
}

function handlePutRequest($input) {
    requireLogin();
    
    if (isset($_GET['action'])) {
        switch ($_GET['action']) {
            case 'profile':
                updateProfile($input);
                break;
            case 'password':
                changePassword($input);
                break;
            case 'update':
                requireRole(['admin']);
                updateUser($input);
                break;
            default:
                jsonResponse(['error' => 'إجراء غير صحيح'], 400);
        }
    } else {
        jsonResponse(['error' => 'يجب تحديد الإجراء المطلوب'], 400);
    }
}

function handleDeleteRequest() {
    requireRole(['admin']);
    
    if (isset($_GET['id'])) {
        deleteUser($_GET['id']);
    } else {
        jsonResponse(['error' => 'يجب تحديد معرف المستخدم'], 400);
    }
}

function registerUser($input) {
    global $database;
    
    validateRequired($input, ['first_name', 'last_name', 'email', 'password', 'role']);
    
    $firstName = sanitizeInput($input['first_name']);
    $lastName = sanitizeInput($input['last_name']);
    $email = sanitizeInput($input['email']);
    $phone = sanitizeInput($input['phone'] ?? '');
    $password = $input['password'];
    $role = sanitizeInput($input['role']);
    
    // التحقق من صحة البريد الإلكتروني
    if (!validateEmail($email)) {
        jsonResponse(['error' => 'البريد الإلكتروني غير صحيح'], 400);
    }
    
    // التحقق من عدم وجود المستخدم مسبقاً
    $existingUser = $database->fetch(
        "SELECT id FROM users WHERE email = ?",
        [$email]
    );
    
    if ($existingUser) {
        jsonResponse(['error' => 'البريد الإلكتروني مستخدم مسبقاً'], 400);
    }
    
    // التحقق من صحة كلمة المرور
    if (strlen($password) < 8) {
        jsonResponse(['error' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل'], 400);
    }
    
    // التحقق من صحة الدور
    $allowedRoles = ['student', 'teacher', 'admin'];
    if (!in_array($role, $allowedRoles)) {
        jsonResponse(['error' => 'نوع الحساب غير صحيح'], 400);
    }
    
    // إنشاء المستخدم
    $userData = [
        'first_name' => $firstName,
        'last_name' => $lastName,
        'email' => $email,
        'phone' => $phone,
        'password_hash' => hashPassword($password),
        'role' => $role,
        'status' => 'active',
        'email_verified' => false
    ];
    
    $userId = $database->insert('users', $userData);
    
    if ($userId) {
        logActivity($userId, 'user_registered', 'users', $userId);
        
        // تسجيل دخول تلقائي
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_role'] = $role;
        
        jsonResponse([
            'success' => true,
            'message' => 'تم إنشاء الحساب بنجاح',
            'user_id' => $userId,
            'redirect' => getDashboardUrl($role)
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء إنشاء الحساب'], 500);
    }
}

function loginUser($input) {
    global $database;
    
    validateRequired($input, ['email', 'password']);
    
    $email = sanitizeInput($input['email']);
    $password = $input['password'];
    $role = sanitizeInput($input['role'] ?? '');
    
    // البحث عن المستخدم
    $whereClause = "email = ?";
    $params = [$email];
    
    if (!empty($role)) {
        $whereClause .= " AND role = ?";
        $params[] = $role;
    }
    
    $user = $database->fetch(
        "SELECT id, first_name, last_name, email, password_hash, role, status FROM users WHERE {$whereClause}",
        $params
    );
    
    if (!$user) {
        jsonResponse(['error' => 'بيانات الدخول غير صحيحة'], 401);
    }
    
    // التحقق من كلمة المرور
    if (!verifyPassword($password, $user['password_hash'])) {
        jsonResponse(['error' => 'بيانات الدخول غير صحيحة'], 401);
    }
    
    // التحقق من حالة الحساب
    if ($user['status'] !== 'active') {
        jsonResponse(['error' => 'الحساب غير مفعل'], 403);
    }
    
    // تسجيل الدخول
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_role'] = $user['role'];
    
    // تحديث وقت آخر دخول
    $database->update(
        'users',
        ['last_login' => date('Y-m-d H:i:s')],
        'id = ?',
        [$user['id']]
    );
    
    logActivity($user['id'], 'user_login', 'users', $user['id']);
    
    jsonResponse([
        'success' => true,
        'message' => 'تم تسجيل الدخول بنجاح',
        'user' => [
            'id' => $user['id'],
            'name' => $user['first_name'] . ' ' . $user['last_name'],
            'email' => $user['email'],
            'role' => $user['role']
        ],
        'redirect' => getDashboardUrl($user['role'])
    ]);
}

function logoutUser() {
    if (isLoggedIn()) {
        logActivity($_SESSION['user_id'], 'user_logout');
    }
    
    session_destroy();
    
    jsonResponse([
        'success' => true,
        'message' => 'تم تسجيل الخروج بنجاح'
    ]);
}

function getUserProfile() {
    global $database;
    
    $user = getCurrentUser();
    if (!$user) {
        jsonResponse(['error' => 'المستخدم غير موجود'], 404);
    }
    
    // الحصول على معلومات إضافية حسب نوع المستخدم
    $additionalInfo = [];
    
    if ($user['role'] === 'student') {
        // عدد المقررات المسجل فيها - دائماً 0 للمستخدمين الجدد
        $additionalInfo['enrolled_courses'] = 0;
        
        // المعدل العام - دائماً 0 للمستخدمين الجدد
        $additionalInfo['average_grade'] = 0;
        
    } elseif ($user['role'] === 'teacher') {
        // عدد المقررات التي يدرسها - دائماً 0 للمستخدمين الجدد
        $additionalInfo['teaching_courses'] = 0;
        
        // عدد الطلاب - دائماً 0 للمستخدمين الجدد
        $additionalInfo['total_students'] = 0;
    }
    
    jsonResponse([
        'success' => true,
        'user' => array_merge($user, $additionalInfo)
    ]);
}

function updateProfile($input) {
    global $database;
    
    $user = getCurrentUser();
    if (!$user) {
        jsonResponse(['error' => 'المستخدم غير موجود'], 404);
    }
    
    $allowedFields = ['first_name', 'last_name', 'phone', 'address', 'date_of_birth', 'gender'];
    $updateData = [];
    
    foreach ($allowedFields as $field) {
        if (isset($input[$field])) {
            $updateData[$field] = sanitizeInput($input[$field]);
        }
    }
    
    if (empty($updateData)) {
        jsonResponse(['error' => 'لا توجد بيانات للتحديث'], 400);
    }
    
    $updateData['updated_at'] = date('Y-m-d H:i:s');
    
    $result = $database->update('users', $updateData, 'id = ?', [$user['id']]);
    
    if ($result) {
        logActivity($user['id'], 'profile_updated', 'users', $user['id'], null, $updateData);
        jsonResponse([
            'success' => true,
            'message' => 'تم تحديث الملف الشخصي بنجاح'
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء التحديث'], 500);
    }
}

function changePassword($input) {
    global $database;
    
    validateRequired($input, ['current_password', 'new_password']);
    
    $user = getCurrentUser();
    if (!$user) {
        jsonResponse(['error' => 'المستخدم غير موجود'], 404);
    }
    
    $currentPassword = $input['current_password'];
    $newPassword = $input['new_password'];
    
    // الحصول على كلمة المرور الحالية
    $userData = $database->fetch(
        "SELECT password_hash FROM users WHERE id = ?",
        [$user['id']]
    );
    
    // التحقق من كلمة المرور الحالية
    if (!verifyPassword($currentPassword, $userData['password_hash'])) {
        jsonResponse(['error' => 'كلمة المرور الحالية غير صحيحة'], 400);
    }
    
    // التحقق من قوة كلمة المرور الجديدة
    if (strlen($newPassword) < 8) {
        jsonResponse(['error' => 'كلمة المرور الجديدة يجب أن تكون 8 أحرف على الأقل'], 400);
    }
    
    // تحديث كلمة المرور
    $result = $database->update(
        'users',
        ['password_hash' => hashPassword($newPassword), 'updated_at' => date('Y-m-d H:i:s')],
        'id = ?',
        [$user['id']]
    );
    
    if ($result) {
        logActivity($user['id'], 'password_changed', 'users', $user['id']);
        jsonResponse([
            'success' => true,
            'message' => 'تم تغيير كلمة المرور بنجاح'
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء تغيير كلمة المرور'], 500);
    }
}

function getUsersList() {
    global $database;
    
    $page = (int)($_GET['page'] ?? 1);
    $limit = (int)($_GET['limit'] ?? 20);
    $role = sanitizeInput($_GET['role'] ?? '');
    $search = sanitizeInput($_GET['search'] ?? '');
    $status = sanitizeInput($_GET['status'] ?? '');
    
    $offset = ($page - 1) * $limit;
    
    // بناء الاستعلام
    $whereConditions = [];
    $params = [];
    
    if (!empty($role)) {
        $whereConditions[] = "role = ?";
        $params[] = $role;
    }
    
    if (!empty($status)) {
        $whereConditions[] = "status = ?";
        $params[] = $status;
    }
    
    if (!empty($search)) {
        $whereConditions[] = "(first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
        $searchTerm = "%{$search}%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    $whereClause = !empty($whereConditions) ? "WHERE " . implode(" AND ", $whereConditions) : "";
    
    // الحصول على العدد الإجمالي
    $totalQuery = "SELECT COUNT(*) as total FROM users {$whereClause}";
    $totalResult = $database->fetch($totalQuery, $params);
    $total = $totalResult['total'];
    
    // الحصول على البيانات
    $dataQuery = "SELECT id, first_name, last_name, email, phone, role, status, created_at, last_login 
                  FROM users {$whereClause} 
                  ORDER BY created_at DESC 
                  LIMIT {$limit} OFFSET {$offset}";
    
    $users = $database->fetchAll($dataQuery, $params);
    
    jsonResponse([
        'success' => true,
        'data' => $users,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => ceil($total / $limit),
            'total_records' => $total,
            'per_page' => $limit
        ]
    ]);
}

function getUsersStats() {
    global $database;
    
    // إحصائيات عامة
    $totalUsers = $database->fetch("SELECT COUNT(*) as count FROM users");
    $activeUsers = $database->fetch("SELECT COUNT(*) as count FROM users WHERE status = 'active'");
    $students = $database->fetch("SELECT COUNT(*) as count FROM users WHERE role = 'student'");
    $teachers = $database->fetch("SELECT COUNT(*) as count FROM users WHERE role = 'teacher'");
    $admins = $database->fetch("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
    
    // المستخدمون الجدد هذا الشهر
    $newThisMonth = $database->fetch(
        "SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)"
    );
    
    // آخر تسجيل دخول
    $recentLogins = $database->fetch(
        "SELECT COUNT(*) as count FROM users WHERE last_login >= DATE_SUB(NOW(), INTERVAL 1 DAY)"
    );
    
    jsonResponse([
        'success' => true,
        'stats' => [
            'total_users' => $totalUsers['count'],
            'active_users' => $activeUsers['count'],
            'students' => $students['count'],
            'teachers' => $teachers['count'],
            'admins' => $admins['count'],
            'new_this_month' => $newThisMonth['count'],
            'recent_logins' => $recentLogins['count']
        ]
    ]);
}

function createUser($input) {
    global $database;
    
    validateRequired($input, ['first_name', 'last_name', 'email', 'password', 'role']);
    
    $firstName = sanitizeInput($input['first_name']);
    $lastName = sanitizeInput($input['last_name']);
    $email = sanitizeInput($input['email']);
    $phone = sanitizeInput($input['phone'] ?? '');
    $password = $input['password'];
    $role = sanitizeInput($input['role']);
    $status = sanitizeInput($input['status'] ?? 'active');
    
    // التحقق من صحة البريد الإلكتروني
    if (!validateEmail($email)) {
        jsonResponse(['error' => 'البريد الإلكتروني غير صحيح'], 400);
    }
    
    // التحقق من عدم وجود المستخدم مسبقاً
    $existingUser = $database->fetch(
        "SELECT id FROM users WHERE email = ?",
        [$email]
    );
    
    if ($existingUser) {
        jsonResponse(['error' => 'البريد الإلكتروني مستخدم مسبقاً'], 400);
    }
    
    // إنشاء المستخدم
    $userData = [
        'first_name' => $firstName,
        'last_name' => $lastName,
        'email' => $email,
        'phone' => $phone,
        'password_hash' => hashPassword($password),
        'role' => $role,
        'status' => $status,
        'email_verified' => true
    ];
    
    $userId = $database->insert('users', $userData);
    
    if ($userId) {
        $currentUser = getCurrentUser();
        logActivity($currentUser['id'], 'user_created', 'users', $userId, null, $userData);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم إنشاء المستخدم بنجاح',
            'user_id' => $userId
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء إنشاء المستخدم'], 500);
    }
}

function updateUser($input) {
    global $database;
    
    if (!isset($input['id'])) {
        jsonResponse(['error' => 'يجب تحديد معرف المستخدم'], 400);
    }
    
    $userId = (int)$input['id'];
    
    // التحقق من وجود المستخدم
    $user = $database->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
    if (!$user) {
        jsonResponse(['error' => 'المستخدم غير موجود'], 404);
    }
    
    $allowedFields = ['first_name', 'last_name', 'phone', 'role', 'status'];
    $updateData = [];
    
    foreach ($allowedFields as $field) {
        if (isset($input[$field])) {
            $updateData[$field] = sanitizeInput($input[$field]);
        }
    }
    
    if (empty($updateData)) {
        jsonResponse(['error' => 'لا توجد بيانات للتحديث'], 400);
    }
    
    $updateData['updated_at'] = date('Y-m-d H:i:s');
    
    $result = $database->update('users', $updateData, 'id = ?', [$userId]);
    
    if ($result) {
        $currentUser = getCurrentUser();
        logActivity($currentUser['id'], 'user_updated', 'users', $userId, $user, $updateData);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم تحديث المستخدم بنجاح'
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء التحديث'], 500);
    }
}

function deleteUser($userId) {
    global $database;
    
    $userId = (int)$userId;
    
    // التحقق من وجود المستخدم
    $user = $database->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
    if (!$user) {
        jsonResponse(['error' => 'المستخدم غير موجود'], 404);
    }
    
    // منع حذف الحساب الحالي
    $currentUser = getCurrentUser();
    if ($currentUser['id'] == $userId) {
        jsonResponse(['error' => 'لا يمكن حذف حسابك الحالي'], 400);
    }
    
    $result = $database->delete('users', 'id = ?', [$userId]);
    
    if ($result) {
        logActivity($currentUser['id'], 'user_deleted', 'users', $userId, $user);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم حذف المستخدم بنجاح'
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء الحذف'], 500);
    }
}

function getDashboardUrl($role) {
    $dashboards = [
        'student' => '../students/dashboard.html',
        'teacher' => '../teachers/dashboard.html',
        'admin' => '../admin/dashboard.html'
    ];
    
    return $dashboards[$role] ?? '../index.html';
}
?>

