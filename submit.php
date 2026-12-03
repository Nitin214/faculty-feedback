<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

// Ensure database connection
$conn = require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method.'
    ]);
    exit;
}

// Read raw JSON body
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid or empty JSON payload received.'
    ]);
    exit;
}

// 1. Capture and sanitize student details
$student_name = isset($data['student_name']) ? trim(htmlspecialchars($data['student_name'])) : '';
$class = isset($data['class']) ? trim(htmlspecialchars($data['class'])) : '';
$section = isset($data['section']) ? trim(htmlspecialchars($data['section'])) : '';
$roll_number = isset($data['roll_number']) ? trim(htmlspecialchars($data['roll_number'])) : '';
$feedback_date = isset($data['feedback_date']) ? trim(htmlspecialchars($data['feedback_date'])) : '';
$device_token = isset($data['device_token']) ? trim(htmlspecialchars($data['device_token'])) : '';

// 2. Validate device uniqueness
if (!empty($device_token)) {
    $check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM `feedback_responses` WHERE device_token = ?");
    $check_stmt->bind_param("s", $device_token);
    $check_stmt->execute();
    $res = $check_stmt->get_result()->fetch_assoc();
    $check_stmt->close();
    if ($res['count'] > 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Multiple submissions from the same device are not allowed.'
        ]);
        exit;
    }
}

// Validation of required student fields
if (empty($student_name) || empty($class) || empty($section) || empty($feedback_date)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Student name, class, section, and date details are required.'
    ]);
    exit;
}


// Check if feedbacks array is populated
if (!isset($data['feedbacks']) || !is_array($data['feedbacks']) || count($data['feedbacks']) === 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'No subject feedback details were provided.'
    ]);
    exit;
}

$valid_subjects = ['Physics', 'Chemistry', 'Mathematics', 'Biology'];

// Prepare SQL statement for inserting responses
$sql = "INSERT INTO `feedback_responses` (
    `student_name`, `class`, `section`, `roll_number`, `subject`, `faculty_name`, `feedback_date`,
    `p1`, `p2`, `p3`, `p4`, `p5`, `p6`, `p7`, `p8`, `p9`, `p10`, `p11`, `p12`, `p13`, `p14`, `p15`,
    `subject_q1`, `subject_q2`,
    `like_most`, `needs_improvement`, `difficult_topic`, `suggestions`, `methodology_changes`,
    `overall_rating_10`, `continue_learning`, `device_token`
) VALUES (
    ?, ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
    ?, ?,
    ?, ?, ?, ?, ?,
    ?, ?, ?
)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database statement preparation failed: ' . $conn->error
    ]);
    exit;
}

// Start transaction to insert all subject ratings atomically
$conn->begin_transaction();

try {
    foreach ($data['feedbacks'] as $idx => $fb) {
        $subject = isset($fb['subject']) ? trim(htmlspecialchars($fb['subject'])) : '';
        $faculty_name = isset($fb['faculty_name']) ? trim(htmlspecialchars($fb['faculty_name'])) : '';

        // Validate basic faculty fields
        if (empty($subject) || empty($faculty_name)) {
            throw new Exception("Subject and Faculty Name are required for entry #" . ($idx + 1));
        }

        if (!in_array($subject, $valid_subjects)) {
            throw new Exception("Invalid subject '$subject' selected for entry #" . ($idx + 1));
        }

        // Validate ratings P1 to P15
        $p_ratings = [];
        for ($i = 1; $i <= 15; $i++) {
            $param_name = 'p' . $i;
            if (!isset($fb[$param_name])) {
                throw new Exception("$subject: Feedback parameter $i rating is missing.");
            }
            $val = intval($fb[$param_name]);
            if ($val < 1 || $val > 5) {
                throw new Exception("$subject: Feedback parameter $i rating must be between 1 and 5.");
            }
            $p_ratings[$param_name] = $val;
        }

        // Validate subject-specific questions
        if (!isset($fb['subject_q1']) || !isset($fb['subject_q2'])) {
            throw new Exception("$subject: Subject-specific ratings are missing.");
        }
        $subject_q1 = intval($fb['subject_q1']);
        $subject_q2 = intval($fb['subject_q2']);
        if ($subject_q1 < 1 || $subject_q1 > 5 || $subject_q2 < 1 || $subject_q2 > 5) {
            throw new Exception("$subject: Subject-specific ratings must be between 1 and 5.");
        }

        // Open-ended questions
        $like_most = isset($fb['like_most']) ? trim(htmlspecialchars($fb['like_most'])) : '';
        $needs_improvement = isset($fb['needs_improvement']) ? trim(htmlspecialchars($fb['needs_improvement'])) : '';
        $difficult_topic = isset($fb['difficult_topic']) ? trim(htmlspecialchars($fb['difficult_topic'])) : '';
        $suggestions = isset($fb['suggestions']) ? trim(htmlspecialchars($fb['suggestions'])) : '';
        $methodology_changes = isset($fb['methodology_changes']) ? trim(htmlspecialchars($fb['methodology_changes'])) : '';

        if (empty($like_most) || empty($needs_improvement) || empty($difficult_topic) || empty($suggestions) || empty($methodology_changes)) {
            throw new Exception("$subject: All qualitative feedback comments are required.");
        }

        // Validate overall satisfaction
        if (!isset($fb['overall_rating_10'])) {
            throw new Exception("$subject: Overall rating is missing.");
        }
        $overall_rating_10 = intval($fb['overall_rating_10']);
        if ($overall_rating_10 < 1 || $overall_rating_10 > 10) {
            throw new Exception("$subject: Overall rating must be between 1 and 10.");
        }

        // Validate continue learning
        if (!isset($fb['continue_learning'])) {
            throw new Exception("$subject: Choice for continuing learning is missing.");
        }
        $continue_learning = trim(htmlspecialchars($fb['continue_learning']));
        if (!in_array($continue_learning, ['Yes', 'No', 'Maybe'])) {
            throw new Exception("$subject: Invalid choice for continuing learning.");
        }

        // Bind and execute
        $stmt->bind_param(
            "sssssssiiiiiiiiiiiiiiiiisssssiss",
            $student_name, $class, $section, $roll_number, $subject, $faculty_name, $feedback_date,
            $p_ratings['p1'], $p_ratings['p2'], $p_ratings['p3'], $p_ratings['p4'], $p_ratings['p5'],
            $p_ratings['p6'], $p_ratings['p7'], $p_ratings['p8'], $p_ratings['p9'], $p_ratings['p10'],
            $p_ratings['p11'], $p_ratings['p12'], $p_ratings['p13'], $p_ratings['p14'], $p_ratings['p15'],
            $subject_q1, $subject_q2,
            $like_most, $needs_improvement, $difficult_topic, $suggestions, $methodology_changes,
            $overall_rating_10, $continue_learning, $device_token
        );

        if (!$stmt->execute()) {
            throw new Exception("Error executing save query for $subject: " . $stmt->error);
        }
    }

    // If we reach here, commit transaction
    $conn->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Your feedback for all selected subjects has been submitted successfully. Thank you!'
    ]);

} catch (Exception $e) {
    // If any error occurs, rollback all insertions
    $conn->rollback();
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
} finally {
    $stmt->close();
    $conn->close();
}
?>
