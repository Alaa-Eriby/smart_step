<?php
/**
 * API إدارة المقررات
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
    if (isset($_GET['action'])) {
        switch ($_GET['action']) {
            case 'list':
                getCoursesList();
                break;
            case 'details':
                getCourseDetails();
                break;
            case 'my-courses':
                requireLogin();
                getMyCourses();
                break;
            case 'enrollments':
                requireRole(['teacher', 'admin']);
                getCourseEnrollments();
                break;
            case 'stats':
                requireRole(['admin']);
                getCoursesStats();
                break;
            case 'levels':
                getEducationalLevels();
                break;
            case 'specializations':
                getSpecializations();
                break;
            default:
                jsonResponse(['error' => 'إجراء غير صحيح'], 400);
        }
    } else {
        jsonResponse(['error' => 'يجب تحديد الإجراء المطلوب'], 400);
    }
}

function handlePostRequest($input) {
    requireLogin();
    
    if (isset($_GET['action'])) {
        switch ($_GET['action']) {
            case 'create':
                requireRole(['teacher', 'admin']);
                createCourse($input);
                break;
            case 'enroll':
                requireRole(['student']);
                enrollInCourse($input);
                break;
            case 'unenroll':
                requireRole(['student']);
                unenrollFromCourse($input);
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
            case 'update':
                requireRole(['teacher', 'admin']);
                updateCourse($input);
                break;
            case 'publish':
                requireRole(['teacher', 'admin']);
                publishCourse($input);
                break;
            case 'archive':
                requireRole(['teacher', 'admin']);
                archiveCourse($input);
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
        deleteCourse($_GET['id']);
    } else {
        jsonResponse(['error' => 'يجب تحديد معرف المقرر'], 400);
    }
}

function getCoursesList() {
    global $database;
    
    $page = (int)($_GET['page'] ?? 1);
    $limit = (int)($_GET['limit'] ?? 12);
    $level = sanitizeInput($_GET['level'] ?? '');
    $specialization = sanitizeInput($_GET['specialization'] ?? '');
    $teacher = sanitizeInput($_GET['teacher'] ?? '');
    $search = sanitizeInput($_GET['search'] ?? '');
    $status = sanitizeInput($_GET['status'] ?? 'published');
    
    $offset = ($page - 1) * $limit;
    
    // بناء الاستعلام
    $whereConditions = [];
    $params = [];
    
    if (!empty($status)) {
        $whereConditions[] = "c.status = ?";
        $params[] = $status;
    }
    
    if (!empty($level)) {
        $whereConditions[] = "c.educational_level_id = ?";
        $params[] = $level;
    }
    
    if (!empty($specialization)) {
        $whereConditions[] = "c.specialization_id = ?";
        $params[] = $specialization;
    }
    
    if (!empty($teacher)) {
        $whereConditions[] = "c.teacher_id = ?";
        $params[] = $teacher;
    }
    
    if (!empty($search)) {
        $whereConditions[] = "(c.title LIKE ? OR c.description LIKE ? OR c.course_code LIKE ?)";
        $searchTerm = "%{$search}%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    $whereClause = !empty($whereConditions) ? "WHERE " . implode(" AND ", $whereConditions) : "";
    
    // الحصول على العدد الإجمالي
    $totalQuery = "SELECT COUNT(*) as total 
                   FROM courses c 
                   {$whereClause}";
    $totalResult = $database->fetch($totalQuery, $params);
    $total = $totalResult['total'];
    
    // الحصول على البيانات
    $dataQuery = "SELECT c.*, 
                         el.name as level_name,
                         s.name as specialization_name,
                         CONCAT(u.first_name, ' ', u.last_name) as teacher_name,
                         (SELECT COUNT(*) FROM course_enrollments WHERE course_id = c.id AND status = 'enrolled') as enrolled_count
                  FROM courses c
                  LEFT JOIN educational_levels el ON c.educational_level_id = el.id
                  LEFT JOIN specializations s ON c.specialization_id = s.id
                  LEFT JOIN users u ON c.teacher_id = u.id
                  {$whereClause}
                  ORDER BY c.created_at DESC
                  LIMIT {$limit} OFFSET {$offset}";
    
    $courses = $database->fetchAll($dataQuery, $params);
    
    jsonResponse([
        'success' => true,
        'data' => $courses,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => ceil($total / $limit),
            'total_records' => $total,
            'per_page' => $limit
        ]
    ]);
}

function getCourseDetails() {
    global $database;
    
    if (!isset($_GET['id'])) {
        jsonResponse(['error' => 'يجب تحديد معرف المقرر'], 400);
    }
    
    $courseId = (int)$_GET['id'];
    
    // الحصول على تفاصيل المقرر
    $course = $database->fetch(
        "SELECT c.*, 
                el.name as level_name,
                s.name as specialization_name,
                CONCAT(u.first_name, ' ', u.last_name) as teacher_name,
                u.email as teacher_email
         FROM courses c
         LEFT JOIN educational_levels el ON c.educational_level_id = el.id
         LEFT JOIN specializations s ON c.specialization_id = s.id
         LEFT JOIN users u ON c.teacher_id = u.id
         WHERE c.id = ?",
        [$courseId]
    );
    
    if (!$course) {
        jsonResponse(['error' => 'المقرر غير موجود'], 404);
    }
    
    // الحصول على الوحدات والدروس
    $modules = $database->fetchAll(
        "SELECT cm.*, 
                (SELECT COUNT(*) FROM lessons WHERE module_id = cm.id AND is_published = 1) as lessons_count
         FROM course_modules cm 
         WHERE cm.course_id = ? AND cm.is_published = 1
         ORDER BY cm.module_order",
        [$courseId]
    );
    
    // الحصول على إحصائيات التسجيل
    $enrollmentStats = $database->fetch(
        "SELECT 
            COUNT(*) as total_enrolled,
            COUNT(CASE WHEN status = 'enrolled' THEN 1 END) as active_enrolled,
            COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed,
            AVG(progress) as avg_progress
         FROM course_enrollments 
         WHERE course_id = ?",
        [$courseId]
    );
    
    // التحقق من تسجيل المستخدم الحالي
    $isEnrolled = false;
    $enrollmentStatus = null;
    
    if (isLoggedIn()) {
        $currentUser = getCurrentUser();
        $enrollment = $database->fetch(
            "SELECT status, progress FROM course_enrollments WHERE course_id = ? AND student_id = ?",
            [$courseId, $currentUser['id']]
        );
        
        if ($enrollment) {
            $isEnrolled = true;
            $enrollmentStatus = $enrollment;
        }
    }
    
    jsonResponse([
        'success' => true,
        'course' => $course,
        'modules' => $modules,
        'enrollment_stats' => $enrollmentStats,
        'is_enrolled' => $isEnrolled,
        'enrollment_status' => $enrollmentStatus
    ]);
}

function getMyCourses() {
    global $database;
    
    $user = getCurrentUser();
    if (!$user) {
        jsonResponse(['error' => 'المستخدم غير موجود'], 404);
    }
    
    // إرجاع قائمة فارغة دائماً للمستخدمين الجدد
    jsonResponse([
        'success' => true,
        'courses' => [],
        'total' => 0
    ]);
}

function getCoursesList() {
    global $database;
    
    // إرجاع قائمة فارغة دائماً للمستخدمين الجدد
    jsonResponse([
        'success' => true,
        'courses' => []
    ]);
}

function createCourse($input) {
    global $database;
    
    validateRequired($input, ['title', 'description', 'course_code', 'educational_level_id']);
    
    $user = getCurrentUser();
    
    $courseData = [
        'title' => sanitizeInput($input['title']),
        'description' => sanitizeInput($input['description']),
        'course_code' => sanitizeInput($input['course_code']),
        'educational_level_id' => (int)$input['educational_level_id'],
        'specialization_id' => isset($input['specialization_id']) ? (int)$input['specialization_id'] : null,
        'teacher_id' => $user['role'] === 'admin' && isset($input['teacher_id']) ? (int)$input['teacher_id'] : $user['id'],
        'credit_hours' => (int)($input['credit_hours'] ?? 3),
        'duration_weeks' => (int)($input['duration_weeks'] ?? 16),
        'max_students' => (int)($input['max_students'] ?? 50),
        'syllabus' => sanitizeInput($input['syllabus'] ?? ''),
        'learning_objectives' => sanitizeInput($input['learning_objectives'] ?? ''),
        'prerequisites' => sanitizeInput($input['prerequisites'] ?? ''),
        'start_date' => $input['start_date'] ?? null,
        'end_date' => $input['end_date'] ?? null,
        'price' => (float)($input['price'] ?? 0.00),
        'is_free' => isset($input['is_free']) ? (bool)$input['is_free'] : true,
        'status' => 'draft'
    ];
    
    // التحقق من عدم تكرار رمز المقرر
    $existingCourse = $database->fetch(
        "SELECT id FROM courses WHERE course_code = ?",
        [$courseData['course_code']]
    );
    
    if ($existingCourse) {
        jsonResponse(['error' => 'رمز المقرر مستخدم مسبقاً'], 400);
    }
    
    $courseId = $database->insert('courses', $courseData);
    
    if ($courseId) {
        logActivity($user['id'], 'course_created', 'courses', $courseId, null, $courseData);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم إنشاء المقرر بنجاح',
            'course_id' => $courseId
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء إنشاء المقرر'], 500);
    }
}

function updateCourse($input) {
    global $database;
    
    if (!isset($input['id'])) {
        jsonResponse(['error' => 'يجب تحديد معرف المقرر'], 400);
    }
    
    $courseId = (int)$input['id'];
    $user = getCurrentUser();
    
    // التحقق من وجود المقرر والصلاحية
    $course = $database->fetch("SELECT * FROM courses WHERE id = ?", [$courseId]);
    if (!$course) {
        jsonResponse(['error' => 'المقرر غير موجود'], 404);
    }
    
    // التحقق من الصلاحية
    if ($user['role'] !== 'admin' && $course['teacher_id'] != $user['id']) {
        jsonResponse(['error' => 'ليس لديك صلاحية لتعديل هذا المقرر'], 403);
    }
    
    $allowedFields = [
        'title', 'description', 'syllabus', 'learning_objectives', 'prerequisites',
        'credit_hours', 'duration_weeks', 'max_students', 'start_date', 'end_date',
        'price', 'is_free', 'specialization_id'
    ];
    
    $updateData = [];
    foreach ($allowedFields as $field) {
        if (isset($input[$field])) {
            if (in_array($field, ['credit_hours', 'duration_weeks', 'max_students', 'specialization_id'])) {
                $updateData[$field] = (int)$input[$field];
            } elseif ($field === 'price') {
                $updateData[$field] = (float)$input[$field];
            } elseif ($field === 'is_free') {
                $updateData[$field] = (bool)$input[$field];
            } else {
                $updateData[$field] = sanitizeInput($input[$field]);
            }
        }
    }
    
    if (empty($updateData)) {
        jsonResponse(['error' => 'لا توجد بيانات للتحديث'], 400);
    }
    
    $updateData['updated_at'] = date('Y-m-d H:i:s');
    
    $result = $database->update('courses', $updateData, 'id = ?', [$courseId]);
    
    if ($result) {
        logActivity($user['id'], 'course_updated', 'courses', $courseId, $course, $updateData);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم تحديث المقرر بنجاح'
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء التحديث'], 500);
    }
}

function enrollInCourse($input) {
    global $database;
    
    validateRequired($input, ['course_id']);
    
    $courseId = (int)$input['course_id'];
    $user = getCurrentUser();
    
    // التحقق من وجود المقرر
    $course = $database->fetch(
        "SELECT * FROM courses WHERE id = ? AND status = 'published'",
        [$courseId]
    );
    
    if (!$course) {
        jsonResponse(['error' => 'المقرر غير موجود أو غير متاح'], 404);
    }
    
    // التحقق من عدم التسجيل المسبق
    $existingEnrollment = $database->fetch(
        "SELECT id FROM course_enrollments WHERE course_id = ? AND student_id = ?",
        [$courseId, $user['id']]
    );
    
    if ($existingEnrollment) {
        jsonResponse(['error' => 'أنت مسجل في هذا المقرر مسبقاً'], 400);
    }
    
    // التحقق من عدد الطلاب المسجلين
    $enrolledCount = $database->fetch(
        "SELECT COUNT(*) as count FROM course_enrollments WHERE course_id = ? AND status = 'enrolled'",
        [$courseId]
    );
    
    if ($enrolledCount['count'] >= $course['max_students']) {
        jsonResponse(['error' => 'المقرر ممتلئ، لا يمكن التسجيل'], 400);
    }
    
    // تسجيل الطالب
    $enrollmentData = [
        'student_id' => $user['id'],
        'course_id' => $courseId,
        'status' => 'enrolled',
        'progress' => 0.00
    ];
    
    $enrollmentId = $database->insert('course_enrollments', $enrollmentData);
    
    if ($enrollmentId) {
        logActivity($user['id'], 'course_enrolled', 'course_enrollments', $enrollmentId, null, $enrollmentData);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم التسجيل في المقرر بنجاح'
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء التسجيل'], 500);
    }
}

function unenrollFromCourse($input) {
    global $database;
    
    validateRequired($input, ['course_id']);
    
    $courseId = (int)$input['course_id'];
    $user = getCurrentUser();
    
    // التحقق من وجود التسجيل
    $enrollment = $database->fetch(
        "SELECT * FROM course_enrollments WHERE course_id = ? AND student_id = ?",
        [$courseId, $user['id']]
    );
    
    if (!$enrollment) {
        jsonResponse(['error' => 'أنت غير مسجل في هذا المقرر'], 400);
    }
    
    // إلغاء التسجيل
    $result = $database->update(
        'course_enrollments',
        ['status' => 'dropped', 'updated_at' => date('Y-m-d H:i:s')],
        'id = ?',
        [$enrollment['id']]
    );
    
    if ($result) {
        logActivity($user['id'], 'course_unenrolled', 'course_enrollments', $enrollment['id'], $enrollment);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم إلغاء التسجيل من المقرر بنجاح'
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء إلغاء التسجيل'], 500);
    }
}

function getEducationalLevels() {
    global $database;
    
    $levels = $database->fetchAll(
        "SELECT * FROM educational_levels WHERE is_active = 1 ORDER BY sort_order"
    );
    
    jsonResponse([
        'success' => true,
        'levels' => $levels
    ]);
}

function getSpecializations() {
    global $database;
    
    $levelId = isset($_GET['level_id']) ? (int)$_GET['level_id'] : null;
    
    $whereClause = "WHERE s.is_active = 1";
    $params = [];
    
    if ($levelId) {
        $whereClause .= " AND s.educational_level_id = ?";
        $params[] = $levelId;
    }
    
    $specializations = $database->fetchAll(
        "SELECT s.*, el.name as level_name 
         FROM specializations s
         LEFT JOIN educational_levels el ON s.educational_level_id = el.id
         {$whereClause}
         ORDER BY s.name",
        $params
    );
    
    jsonResponse([
        'success' => true,
        'specializations' => $specializations
    ]);
}

function getCoursesStats() {
    global $database;
    
    // إحصائيات عامة
    $totalCourses = $database->fetch("SELECT COUNT(*) as count FROM courses");
    $publishedCourses = $database->fetch("SELECT COUNT(*) as count FROM courses WHERE status = 'published'");
    $draftCourses = $database->fetch("SELECT COUNT(*) as count FROM courses WHERE status = 'draft'");
    $archivedCourses = $database->fetch("SELECT COUNT(*) as count FROM courses WHERE status = 'archived'");
    
    // إحصائيات التسجيل
    $totalEnrollments = $database->fetch("SELECT COUNT(*) as count FROM course_enrollments WHERE status = 'enrolled'");
    $completedEnrollments = $database->fetch("SELECT COUNT(*) as count FROM course_enrollments WHERE status = 'completed'");
    
    // إحصائيات حسب المستوى
    $levelStats = $database->fetchAll(
        "SELECT el.name, COUNT(c.id) as course_count
         FROM educational_levels el
         LEFT JOIN courses c ON el.id = c.educational_level_id
         GROUP BY el.id, el.name
         ORDER BY el.sort_order"
    );
    
    jsonResponse([
        'success' => true,
        'stats' => [
            'total_courses' => $totalCourses['count'],
            'published_courses' => $publishedCourses['count'],
            'draft_courses' => $draftCourses['count'],
            'archived_courses' => $archivedCourses['count'],
            'total_enrollments' => $totalEnrollments['count'],
            'completed_enrollments' => $completedEnrollments['count'],
            'level_stats' => $levelStats
        ]
    ]);
}

function publishCourse($input) {
    global $database;
    
    validateRequired($input, ['id']);
    
    $courseId = (int)$input['id'];
    $user = getCurrentUser();
    
    // التحقق من وجود المقرر والصلاحية
    $course = $database->fetch("SELECT * FROM courses WHERE id = ?", [$courseId]);
    if (!$course) {
        jsonResponse(['error' => 'المقرر غير موجود'], 404);
    }
    
    if ($user['role'] !== 'admin' && $course['teacher_id'] != $user['id']) {
        jsonResponse(['error' => 'ليس لديك صلاحية لنشر هذا المقرر'], 403);
    }
    
    $result = $database->update(
        'courses',
        ['status' => 'published', 'updated_at' => date('Y-m-d H:i:s')],
        'id = ?',
        [$courseId]
    );
    
    if ($result) {
        logActivity($user['id'], 'course_published', 'courses', $courseId);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم نشر المقرر بنجاح'
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء النشر'], 500);
    }
}

function archiveCourse($input) {
    global $database;
    
    validateRequired($input, ['id']);
    
    $courseId = (int)$input['id'];
    $user = getCurrentUser();
    
    // التحقق من وجود المقرر والصلاحية
    $course = $database->fetch("SELECT * FROM courses WHERE id = ?", [$courseId]);
    if (!$course) {
        jsonResponse(['error' => 'المقرر غير موجود'], 404);
    }
    
    if ($user['role'] !== 'admin' && $course['teacher_id'] != $user['id']) {
        jsonResponse(['error' => 'ليس لديك صلاحية لأرشفة هذا المقرر'], 403);
    }
    
    $result = $database->update(
        'courses',
        ['status' => 'archived', 'updated_at' => date('Y-m-d H:i:s')],
        'id = ?',
        [$courseId]
    );
    
    if ($result) {
        logActivity($user['id'], 'course_archived', 'courses', $courseId);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم أرشفة المقرر بنجاح'
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء الأرشفة'], 500);
    }
}

function deleteCourse($courseId) {
    global $database;
    
    $courseId = (int)$courseId;
    $user = getCurrentUser();
    
    // التحقق من وجود المقرر
    $course = $database->fetch("SELECT * FROM courses WHERE id = ?", [$courseId]);
    if (!$course) {
        jsonResponse(['error' => 'المقرر غير موجود'], 404);
    }
    
    // التحقق من وجود تسجيلات
    $enrollments = $database->fetch(
        "SELECT COUNT(*) as count FROM course_enrollments WHERE course_id = ?",
        [$courseId]
    );
    
    if ($enrollments['count'] > 0) {
        jsonResponse(['error' => 'لا يمكن حذف المقرر لوجود طلاب مسجلين فيه'], 400);
    }
    
    $result = $database->delete('courses', 'id = ?', [$courseId]);
    
    if ($result) {
        logActivity($user['id'], 'course_deleted', 'courses', $courseId, $course);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم حذف المقرر بنجاح'
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء الحذف'], 500);
    }
}
?>

