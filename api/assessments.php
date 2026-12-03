<?php
/**
 * API إدارة الاختبارات والواجبات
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
    requireLogin();
    
    if (isset($_GET['action'])) {
        switch ($_GET['action']) {
            case 'assessments':
                getAssessments();
                break;
            case 'assessment-details':
                getAssessmentDetails();
                break;
            case 'assignments':
                getAssignments();
                break;
            case 'assignment-details':
                getAssignmentDetails();
                break;
            case 'my-assessments':
                getMyAssessments();
                break;
            case 'my-assignments':
                getMyAssignments();
                break;
            case 'attempts':
                getAssessmentAttempts();
                break;
            case 'submissions':
                getAssignmentSubmissions();
                break;
            case 'grades':
                getGrades();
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
            case 'create-assessment':
                requireRole(['teacher', 'admin']);
                createAssessment($input);
                break;
            case 'create-assignment':
                requireRole(['teacher', 'admin']);
                createAssignment($input);
                break;
            case 'start-assessment':
                requireRole(['student']);
                startAssessment($input);
                break;
            case 'submit-assessment':
                requireRole(['student']);
                submitAssessment($input);
                break;
            case 'submit-assignment':
                requireRole(['student']);
                submitAssignment($input);
                break;
            case 'grade-submission':
                requireRole(['teacher', 'admin']);
                gradeSubmission($input);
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
            case 'update-assessment':
                requireRole(['teacher', 'admin']);
                updateAssessment($input);
                break;
            case 'update-assignment':
                requireRole(['teacher', 'admin']);
                updateAssignment($input);
                break;
            case 'publish-assessment':
                requireRole(['teacher', 'admin']);
                publishAssessment($input);
                break;
            case 'publish-assignment':
                requireRole(['teacher', 'admin']);
                publishAssignment($input);
                break;
            default:
                jsonResponse(['error' => 'إجراء غير صحيح'], 400);
        }
    } else {
        jsonResponse(['error' => 'يجب تحديد الإجراء المطلوب'], 400);
    }
}

function handleDeleteRequest() {
    requireRole(['teacher', 'admin']);
    
    if (isset($_GET['type']) && isset($_GET['id'])) {
        $type = $_GET['type'];
        $id = $_GET['id'];
        
        if ($type === 'assessment') {
            deleteAssessment($id);
        } elseif ($type === 'assignment') {
            deleteAssignment($id);
        } else {
            jsonResponse(['error' => 'نوع غير صحيح'], 400);
        }
    } else {
        jsonResponse(['error' => 'يجب تحديد النوع والمعرف'], 400);
    }
}

function getAssessments() {
    global $database;
    
    $user = getCurrentUser();
    $courseId = isset($_GET['course_id']) ? (int)$_GET['course_id'] : null;
    $page = (int)($_GET['page'] ?? 1);
    $limit = (int)($_GET['limit'] ?? 10);
    $offset = ($page - 1) * $limit;
    
    $whereConditions = [];
    $params = [];
    
    if ($courseId) {
        $whereConditions[] = "a.course_id = ?";
        $params[] = $courseId;
    }
    
    // تصفية حسب دور المستخدم
    if ($user['role'] === 'teacher') {
        $whereConditions[] = "c.teacher_id = ?";
        $params[] = $user['id'];
    } elseif ($user['role'] === 'student') {
        $whereConditions[] = "a.is_published = 1";
        $whereConditions[] = "EXISTS (SELECT 1 FROM course_enrollments WHERE course_id = a.course_id AND student_id = ? AND status = 'enrolled')";
        $params[] = $user['id'];
    }
    
    $whereClause = !empty($whereConditions) ? "WHERE " . implode(" AND ", $whereConditions) : "";
    
    $assessments = $database->fetchAll(
        "SELECT a.*, 
                c.title as course_title,
                CONCAT(u.first_name, ' ', u.last_name) as created_by_name
         FROM assessments a
         JOIN courses c ON a.course_id = c.id
         JOIN users u ON a.created_by = u.id
         {$whereClause}
         ORDER BY a.created_at DESC
         LIMIT {$limit} OFFSET {$offset}",
        $params
    );
    
    // إضافة معلومات المحاولات للطلاب
    if ($user['role'] === 'student') {
        foreach ($assessments as &$assessment) {
            $attempts = $database->fetchAll(
                "SELECT * FROM assessment_attempts 
                 WHERE assessment_id = ? AND student_id = ?
                 ORDER BY attempt_number DESC",
                [$assessment['id'], $user['id']]
            );
            $assessment['my_attempts'] = $attempts;
            $assessment['attempts_count'] = count($attempts);
            $assessment['can_attempt'] = count($attempts) < $assessment['max_attempts'];
        }
    }
    
    jsonResponse([
        'success' => true,
        'assessments' => $assessments
    ]);
}

function getAssessmentDetails() {
    global $database;
    
    if (!isset($_GET['id'])) {
        jsonResponse(['error' => 'يجب تحديد معرف الاختبار'], 400);
    }
    
    $assessmentId = (int)$_GET['id'];
    $user = getCurrentUser();
    
    // الحصول على تفاصيل الاختبار
    $assessment = $database->fetch(
        "SELECT a.*, 
                c.title as course_title,
                CONCAT(u.first_name, ' ', u.last_name) as created_by_name
         FROM assessments a
         JOIN courses c ON a.course_id = c.id
         JOIN users u ON a.created_by = u.id
         WHERE a.id = ?",
        [$assessmentId]
    );
    
    if (!$assessment) {
        jsonResponse(['error' => 'الاختبار غير موجود'], 404);
    }
    
    // التحقق من الصلاحية
    if ($user['role'] === 'student') {
        // التحقق من التسجيل في المقرر
        $enrollment = $database->fetch(
            "SELECT 1 FROM course_enrollments 
             WHERE course_id = ? AND student_id = ? AND status = 'enrolled'",
            [$assessment['course_id'], $user['id']]
        );
        
        if (!$enrollment) {
            jsonResponse(['error' => 'غير مسجل في هذا المقرر'], 403);
        }
        
        if (!$assessment['is_published']) {
            jsonResponse(['error' => 'الاختبار غير متاح حالياً'], 403);
        }
    }
    
    // الحصول على الأسئلة (للمعلمين والإداريين فقط)
    $questions = [];
    if ($user['role'] !== 'student') {
        $questions = $database->fetchAll(
            "SELECT aq.*, 
                    (SELECT COUNT(*) FROM question_options WHERE question_id = aq.id) as options_count
             FROM assessment_questions aq
             WHERE aq.assessment_id = ?
             ORDER BY aq.question_order",
            [$assessmentId]
        );
        
        // الحصول على خيارات الأسئلة متعددة الخيارات
        foreach ($questions as &$question) {
            if ($question['question_type'] === 'multiple_choice') {
                $question['options'] = $database->fetchAll(
                    "SELECT * FROM question_options 
                     WHERE question_id = ? 
                     ORDER BY option_order",
                    [$question['id']]
                );
            }
        }
    }
    
    // الحصول على إحصائيات المحاولات
    $attemptStats = $database->fetch(
        "SELECT 
            COUNT(*) as total_attempts,
            COUNT(DISTINCT student_id) as unique_students,
            AVG(total_score) as avg_score,
            MAX(total_score) as max_score,
            MIN(total_score) as min_score
         FROM assessment_attempts 
         WHERE assessment_id = ? AND status = 'completed'",
        [$assessmentId]
    );
    
    jsonResponse([
        'success' => true,
        'assessment' => $assessment,
        'questions' => $questions,
        'attempt_stats' => $attemptStats
    ]);
}

function createAssessment($input) {
    global $database;
    
    validateRequired($input, ['course_id', 'title', 'assessment_type', 'total_marks']);
    
    $user = getCurrentUser();
    
    // التحقق من الصلاحية للمقرر
    if ($user['role'] === 'teacher') {
        $course = $database->fetch(
            "SELECT id FROM courses WHERE id = ? AND teacher_id = ?",
            [$input['course_id'], $user['id']]
        );
        if (!$course) {
            jsonResponse(['error' => 'ليس لديك صلاحية لإنشاء اختبار في هذا المقرر'], 403);
        }
    }
    
    $assessmentData = [
        'course_id' => (int)$input['course_id'],
        'title' => sanitizeInput($input['title']),
        'description' => sanitizeInput($input['description'] ?? ''),
        'assessment_type' => sanitizeInput($input['assessment_type']),
        'total_marks' => (float)$input['total_marks'],
        'passing_marks' => (float)($input['passing_marks'] ?? ($input['total_marks'] * 0.5)),
        'duration_minutes' => (int)($input['duration_minutes'] ?? 60),
        'max_attempts' => (int)($input['max_attempts'] ?? 1),
        'start_date' => $input['start_date'] ?? null,
        'end_date' => $input['end_date'] ?? null,
        'instructions' => sanitizeInput($input['instructions'] ?? ''),
        'created_by' => $user['id'],
        'is_published' => false
    ];
    
    $database->beginTransaction();
    
    try {
        $assessmentId = $database->insert('assessments', $assessmentData);
        
        // إضافة الأسئلة إذا كانت موجودة
        if (isset($input['questions']) && is_array($input['questions'])) {
            foreach ($input['questions'] as $questionData) {
                $questionId = $database->insert('assessment_questions', [
                    'assessment_id' => $assessmentId,
                    'question_text' => sanitizeInput($questionData['question_text']),
                    'question_type' => sanitizeInput($questionData['question_type']),
                    'marks' => (float)($questionData['marks'] ?? 1.0),
                    'question_order' => (int)($questionData['question_order'] ?? 1),
                    'correct_answer' => sanitizeInput($questionData['correct_answer'] ?? ''),
                    'explanation' => sanitizeInput($questionData['explanation'] ?? '')
                ]);
                
                // إضافة خيارات الأسئلة متعددة الخيارات
                if ($questionData['question_type'] === 'multiple_choice' && isset($questionData['options'])) {
                    foreach ($questionData['options'] as $optionData) {
                        $database->insert('question_options', [
                            'question_id' => $questionId,
                            'option_text' => sanitizeInput($optionData['option_text']),
                            'is_correct' => (bool)($optionData['is_correct'] ?? false),
                            'option_order' => (int)($optionData['option_order'] ?? 1)
                        ]);
                    }
                }
            }
        }
        
        $database->commit();
        
        logActivity($user['id'], 'assessment_created', 'assessments', $assessmentId, null, $assessmentData);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم إنشاء الاختبار بنجاح',
            'assessment_id' => $assessmentId
        ]);
        
    } catch (Exception $e) {
        $database->rollback();
        jsonResponse(['error' => 'حدث خطأ أثناء إنشاء الاختبار'], 500);
    }
}

function startAssessment($input) {
    global $database;
    
    validateRequired($input, ['assessment_id']);
    
    $assessmentId = (int)$input['assessment_id'];
    $user = getCurrentUser();
    
    // التحقق من الاختبار
    $assessment = $database->fetch(
        "SELECT * FROM assessments WHERE id = ? AND is_published = 1",
        [$assessmentId]
    );
    
    if (!$assessment) {
        jsonResponse(['error' => 'الاختبار غير موجود أو غير متاح'], 404);
    }
    
    // التحقق من التسجيل في المقرر
    $enrollment = $database->fetch(
        "SELECT 1 FROM course_enrollments 
         WHERE course_id = ? AND student_id = ? AND status = 'enrolled'",
        [$assessment['course_id'], $user['id']]
    );
    
    if (!$enrollment) {
        jsonResponse(['error' => 'غير مسجل في هذا المقرر'], 403);
    }
    
    // التحقق من عدد المحاولات
    $attemptsCount = $database->fetch(
        "SELECT COUNT(*) as count FROM assessment_attempts 
         WHERE assessment_id = ? AND student_id = ?",
        [$assessmentId, $user['id']]
    );
    
    if ($attemptsCount['count'] >= $assessment['max_attempts']) {
        jsonResponse(['error' => 'لقد استنفدت عدد المحاولات المسموحة'], 400);
    }
    
    // التحقق من وجود محاولة قيد التنفيذ
    $activeAttempt = $database->fetch(
        "SELECT id FROM assessment_attempts 
         WHERE assessment_id = ? AND student_id = ? AND status = 'in_progress'",
        [$assessmentId, $user['id']]
    );
    
    if ($activeAttempt) {
        jsonResponse(['error' => 'لديك محاولة قيد التنفيذ بالفعل'], 400);
    }
    
    // إنشاء محاولة جديدة
    $attemptData = [
        'assessment_id' => $assessmentId,
        'student_id' => $user['id'],
        'attempt_number' => $attemptsCount['count'] + 1,
        'status' => 'in_progress'
    ];
    
    $attemptId = $database->insert('assessment_attempts', $attemptData);
    
    if ($attemptId) {
        // الحصول على أسئلة الاختبار
        $questions = $database->fetchAll(
            "SELECT aq.id, aq.question_text, aq.question_type, aq.marks, aq.question_order
             FROM assessment_questions aq
             WHERE aq.assessment_id = ?
             ORDER BY aq.question_order",
            [$assessmentId]
        );
        
        // إضافة خيارات الأسئلة متعددة الخيارات
        foreach ($questions as &$question) {
            if ($question['question_type'] === 'multiple_choice') {
                $question['options'] = $database->fetchAll(
                    "SELECT id, option_text, option_order 
                     FROM question_options 
                     WHERE question_id = ? 
                     ORDER BY option_order",
                    [$question['id']]
                );
            }
        }
        
        logActivity($user['id'], 'assessment_started', 'assessment_attempts', $attemptId);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم بدء الاختبار بنجاح',
            'attempt_id' => $attemptId,
            'questions' => $questions,
            'duration_minutes' => $assessment['duration_minutes']
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء بدء الاختبار'], 500);
    }
}

function submitAssessment($input) {
    global $database;
    
    validateRequired($input, ['attempt_id', 'answers']);
    
    $attemptId = (int)$input['attempt_id'];
    $answers = $input['answers'];
    $user = getCurrentUser();
    
    // التحقق من المحاولة
    $attempt = $database->fetch(
        "SELECT * FROM assessment_attempts 
         WHERE id = ? AND student_id = ? AND status = 'in_progress'",
        [$attemptId, $user['id']]
    );
    
    if (!$attempt) {
        jsonResponse(['error' => 'المحاولة غير موجودة أو منتهية'], 404);
    }
    
    $database->beginTransaction();
    
    try {
        $totalScore = 0;
        $totalMarks = 0;
        
        // حفظ الإجابات وحساب الدرجة
        foreach ($answers as $answer) {
            $questionId = (int)$answer['question_id'];
            $answerText = sanitizeInput($answer['answer_text'] ?? '');
            $selectedOptionId = isset($answer['selected_option_id']) ? (int)$answer['selected_option_id'] : null;
            
            // الحصول على تفاصيل السؤال
            $question = $database->fetch(
                "SELECT * FROM assessment_questions WHERE id = ?",
                [$questionId]
            );
            
            if (!$question) continue;
            
            $totalMarks += $question['marks'];
            $marksAwarded = 0;
            $isCorrect = false;
            
            // تقييم الإجابة حسب نوع السؤال
            if ($question['question_type'] === 'multiple_choice' && $selectedOptionId) {
                $option = $database->fetch(
                    "SELECT is_correct FROM question_options WHERE id = ?",
                    [$selectedOptionId]
                );
                
                if ($option && $option['is_correct']) {
                    $marksAwarded = $question['marks'];
                    $isCorrect = true;
                }
            } elseif ($question['question_type'] === 'true_false') {
                if (strtolower(trim($answerText)) === strtolower(trim($question['correct_answer']))) {
                    $marksAwarded = $question['marks'];
                    $isCorrect = true;
                }
            } elseif ($question['question_type'] === 'short_answer') {
                // مقارنة بسيطة للإجابات القصيرة
                if (strtolower(trim($answerText)) === strtolower(trim($question['correct_answer']))) {
                    $marksAwarded = $question['marks'];
                    $isCorrect = true;
                }
            }
            // الأسئلة المقالية تحتاج تصحيح يدوي
            
            $totalScore += $marksAwarded;
            
            // حفظ الإجابة
            $database->insert('student_answers', [
                'attempt_id' => $attemptId,
                'question_id' => $questionId,
                'answer_text' => $answerText,
                'selected_option_id' => $selectedOptionId,
                'marks_awarded' => $marksAwarded,
                'is_correct' => $isCorrect
            ]);
        }
        
        // حساب النسبة المئوية
        $percentage = $totalMarks > 0 ? ($totalScore / $totalMarks) * 100 : 0;
        
        // الحصول على الحد الأدنى للنجاح
        $assessment = $database->fetch(
            "SELECT passing_marks FROM assessments WHERE id = ?",
            [$attempt['assessment_id']]
        );
        
        $isPassed = $totalScore >= $assessment['passing_marks'];
        
        // تحديث المحاولة
        $database->update('assessment_attempts', [
            'end_time' => date('Y-m-d H:i:s'),
            'status' => 'completed',
            'total_score' => $totalScore,
            'percentage' => $percentage,
            'is_passed' => $isPassed,
            'submitted_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$attemptId]);
        
        // إضافة الدرجة إلى جدول الدرجات
        $database->insert('grades', [
            'student_id' => $user['id'],
            'course_id' => $attempt['course_id'] ?? null,
            'assessment_id' => $attempt['assessment_id'],
            'grade_type' => 'assessment',
            'points_earned' => $totalScore,
            'points_possible' => $totalMarks,
            'percentage' => $percentage,
            'letter_grade' => calculateLetterGrade($percentage),
            'graded_by' => $user['id']
        ]);
        
        $database->commit();
        
        logActivity($user['id'], 'assessment_submitted', 'assessment_attempts', $attemptId);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم تسليم الاختبار بنجاح',
            'result' => [
                'total_score' => $totalScore,
                'total_marks' => $totalMarks,
                'percentage' => round($percentage, 2),
                'is_passed' => $isPassed,
                'letter_grade' => calculateLetterGrade($percentage)
            ]
        ]);
        
    } catch (Exception $e) {
        $database->rollback();
        jsonResponse(['error' => 'حدث خطأ أثناء تسليم الاختبار'], 500);
    }
}

function getAssignments() {
    global $database;
    
    $user = getCurrentUser();
    $courseId = isset($_GET['course_id']) ? (int)$_GET['course_id'] : null;
    
    $whereConditions = [];
    $params = [];
    
    if ($courseId) {
        $whereConditions[] = "a.course_id = ?";
        $params[] = $courseId;
    }
    
    // تصفية حسب دور المستخدم
    if ($user['role'] === 'teacher') {
        $whereConditions[] = "c.teacher_id = ?";
        $params[] = $user['id'];
    } elseif ($user['role'] === 'student') {
        $whereConditions[] = "a.is_published = 1";
        $whereConditions[] = "EXISTS (SELECT 1 FROM course_enrollments WHERE course_id = a.course_id AND student_id = ? AND status = 'enrolled')";
        $params[] = $user['id'];
    }
    
    $whereClause = !empty($whereConditions) ? "WHERE " . implode(" AND ", $whereConditions) : "";
    
    $assignments = $database->fetchAll(
        "SELECT a.*, 
                c.title as course_title,
                CONCAT(u.first_name, ' ', u.last_name) as created_by_name
         FROM assignments a
         JOIN courses c ON a.course_id = c.id
         JOIN users u ON a.created_by = u.id
         {$whereClause}
         ORDER BY a.due_date ASC",
        $params
    );
    
    // إضافة معلومات التسليم للطلاب
    if ($user['role'] === 'student') {
        foreach ($assignments as &$assignment) {
            $submission = $database->fetch(
                "SELECT * FROM assignment_submissions 
                 WHERE assignment_id = ? AND student_id = ?",
                [$assignment['id'], $user['id']]
            );
            $assignment['my_submission'] = $submission;
            $assignment['is_submitted'] = !empty($submission);
            $assignment['is_overdue'] = strtotime($assignment['due_date']) < time();
        }
    }
    
    jsonResponse([
        'success' => true,
        'assignments' => $assignments
    ]);
}

function createAssignment($input) {
    global $database;
    
    validateRequired($input, ['course_id', 'title', 'due_date', 'total_marks']);
    
    $user = getCurrentUser();
    
    // التحقق من الصلاحية للمقرر
    if ($user['role'] === 'teacher') {
        $course = $database->fetch(
            "SELECT id FROM courses WHERE id = ? AND teacher_id = ?",
            [$input['course_id'], $user['id']]
        );
        if (!$course) {
            jsonResponse(['error' => 'ليس لديك صلاحية لإنشاء واجب في هذا المقرر'], 403);
        }
    }
    
    $assignmentData = [
        'course_id' => (int)$input['course_id'],
        'title' => sanitizeInput($input['title']),
        'description' => sanitizeInput($input['description'] ?? ''),
        'instructions' => sanitizeInput($input['instructions'] ?? ''),
        'total_marks' => (float)$input['total_marks'],
        'due_date' => $input['due_date'],
        'submission_type' => sanitizeInput($input['submission_type'] ?? 'both'),
        'max_file_size' => (int)($input['max_file_size'] ?? 10485760),
        'allowed_file_types' => sanitizeInput($input['allowed_file_types'] ?? 'pdf,doc,docx,txt'),
        'late_submission_allowed' => (bool)($input['late_submission_allowed'] ?? true),
        'late_penalty_percentage' => (float)($input['late_penalty_percentage'] ?? 10.0),
        'created_by' => $user['id'],
        'is_published' => false
    ];
    
    $assignmentId = $database->insert('assignments', $assignmentData);
    
    if ($assignmentId) {
        logActivity($user['id'], 'assignment_created', 'assignments', $assignmentId, null, $assignmentData);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم إنشاء الواجب بنجاح',
            'assignment_id' => $assignmentId
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء إنشاء الواجب'], 500);
    }
}

function submitAssignment($input) {
    global $database;
    
    validateRequired($input, ['assignment_id']);
    
    $assignmentId = (int)$input['assignment_id'];
    $submissionText = sanitizeInput($input['submission_text'] ?? '');
    $user = getCurrentUser();
    
    // التحقق من الواجب
    $assignment = $database->fetch(
        "SELECT * FROM assignments WHERE id = ? AND is_published = 1",
        [$assignmentId]
    );
    
    if (!$assignment) {
        jsonResponse(['error' => 'الواجب غير موجود أو غير متاح'], 404);
    }
    
    // التحقق من التسجيل في المقرر
    $enrollment = $database->fetch(
        "SELECT 1 FROM course_enrollments 
         WHERE course_id = ? AND student_id = ? AND status = 'enrolled'",
        [$assignment['course_id'], $user['id']]
    );
    
    if (!$enrollment) {
        jsonResponse(['error' => 'غير مسجل في هذا المقرر'], 403);
    }
    
    // التحقق من عدم التسليم المسبق
    $existingSubmission = $database->fetch(
        "SELECT id FROM assignment_submissions 
         WHERE assignment_id = ? AND student_id = ?",
        [$assignmentId, $user['id']]
    );
    
    if ($existingSubmission) {
        jsonResponse(['error' => 'لقد قمت بتسليم هذا الواجب مسبقاً'], 400);
    }
    
    // التحقق من الموعد النهائي
    $isLate = strtotime($assignment['due_date']) < time();
    
    if ($isLate && !$assignment['late_submission_allowed']) {
        jsonResponse(['error' => 'انتهى الموعد النهائي للتسليم'], 400);
    }
    
    $submissionData = [
        'assignment_id' => $assignmentId,
        'student_id' => $user['id'],
        'submission_text' => $submissionText,
        'is_late' => $isLate,
        'status' => 'submitted'
    ];
    
    // معالجة رفع الملف (إذا كان مطلوباً)
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/assignments/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = time() . '_' . $user['id'] . '_' . basename($_FILES['file']['name']);
        $filePath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['file']['tmp_name'], $filePath)) {
            $submissionData['file_path'] = $filePath;
            $submissionData['original_filename'] = $_FILES['file']['name'];
            $submissionData['file_size'] = $_FILES['file']['size'];
        }
    }
    
    $submissionId = $database->insert('assignment_submissions', $submissionData);
    
    if ($submissionId) {
        logActivity($user['id'], 'assignment_submitted', 'assignment_submissions', $submissionId);
        
        jsonResponse([
            'success' => true,
            'message' => 'تم تسليم الواجب بنجاح',
            'submission_id' => $submissionId,
            'is_late' => $isLate
        ]);
    } else {
        jsonResponse(['error' => 'حدث خطأ أثناء تسليم الواجب'], 500);
    }
}

function calculateLetterGrade($percentage) {
    if ($percentage >= 95) return 'A+';
    if ($percentage >= 90) return 'A';
    if ($percentage >= 85) return 'A-';
    if ($percentage >= 80) return 'B+';
    if ($percentage >= 75) return 'B';
    if ($percentage >= 70) return 'B-';
    if ($percentage >= 65) return 'C+';
    if ($percentage >= 60) return 'C';
    if ($percentage >= 55) return 'C-';
    if ($percentage >= 50) return 'D';
    return 'F';
}

function getMyAssessments() {
    global $database;
    
    $user = getCurrentUser();
    
    if ($user['role'] !== 'student') {
        jsonResponse(['error' => 'هذه الوظيفة للطلاب فقط'], 403);
    }
    
    $assessments = $database->fetchAll(
        "SELECT a.*, 
                c.title as course_title,
                aa.total_score,
                aa.percentage,
                aa.is_passed,
                aa.submitted_at
         FROM assessments a
         JOIN courses c ON a.course_id = c.id
         JOIN course_enrollments ce ON c.id = ce.course_id
         LEFT JOIN assessment_attempts aa ON a.id = aa.assessment_id AND aa.student_id = ?
         WHERE ce.student_id = ? AND ce.status = 'enrolled' AND a.is_published = 1
         ORDER BY a.created_at DESC",
        [$user['id'], $user['id']]
    );
    
    jsonResponse([
        'success' => true,
        'assessments' => $assessments
    ]);
}

function getMyAssignments() {
    global $database;
    
    $user = getCurrentUser();
    
    if ($user['role'] !== 'student') {
        jsonResponse(['error' => 'هذه الوظيفة للطلاب فقط'], 403);
    }
    
    $assignments = $database->fetchAll(
        "SELECT a.*, 
                c.title as course_title,
                asub.grade,
                asub.feedback,
                asub.submitted_at,
                asub.status as submission_status
         FROM assignments a
         JOIN courses c ON a.course_id = c.id
         JOIN course_enrollments ce ON c.id = ce.course_id
         LEFT JOIN assignment_submissions asub ON a.id = asub.assignment_id AND asub.student_id = ?
         WHERE ce.student_id = ? AND ce.status = 'enrolled' AND a.is_published = 1
         ORDER BY a.due_date ASC",
        [$user['id'], $user['id']]
    );
    
    jsonResponse([
        'success' => true,
        'assignments' => $assignments
    ]);
}

function getGrades() {
    global $database;
    
    $user = getCurrentUser();
    $studentId = $user['role'] === 'student' ? $user['id'] : (int)($_GET['student_id'] ?? 0);
    $courseId = isset($_GET['course_id']) ? (int)$_GET['course_id'] : null;
    
    if ($user['role'] === 'student' && $studentId !== $user['id']) {
        jsonResponse(['error' => 'يمكنك عرض درجاتك فقط'], 403);
    }
    
    $whereConditions = ["g.student_id = ?"];
    $params = [$studentId];
    
    if ($courseId) {
        $whereConditions[] = "g.course_id = ?";
        $params[] = $courseId;
    }
    
    $whereClause = "WHERE " . implode(" AND ", $whereConditions);
    
    $grades = $database->fetchAll(
        "SELECT g.*, 
                c.title as course_title,
                a.title as assessment_title,
                asn.title as assignment_title,
                CONCAT(u.first_name, ' ', u.last_name) as graded_by_name
         FROM grades g
         LEFT JOIN courses c ON g.course_id = c.id
         LEFT JOIN assessments a ON g.assessment_id = a.id
         LEFT JOIN assignments asn ON g.assignment_id = asn.id
         LEFT JOIN users u ON g.graded_by = u.id
         {$whereClause}
         ORDER BY g.graded_at DESC",
        $params
    );
    
    // حساب المعدل العام
    $avgGrade = $database->fetch(
        "SELECT AVG(percentage) as avg_percentage FROM grades WHERE student_id = ?",
        [$studentId]
    );
    
    jsonResponse([
        'success' => true,
        'grades' => $grades,
        'average_grade' => round($avgGrade['avg_percentage'] ?? 0, 2)
    ]);
}
?>

