<?php
// Start Session to manage Admin Auth
session_start();

// Enable error reporting for debugging, but return JSON if it's an AJAX request
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database Connection
$conn = require_once 'db_connect.php';

// Passcode Configuration
$admin_passcode = "ChronoNP@123";

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION['admin_auth'] = false;
    session_destroy();
    header("Location: dashboard.php");
    exit;
}

// Handle Passcode Login
$auth_error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_passcode'])) {
    if ($_POST['login_passcode'] === $admin_passcode) {
        $_SESSION['admin_auth'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $auth_error = "Invalid passcode. Please try again.";
    }
}

// ----------------------------------------------------
// DUMMY DATA SEEDING (If table is empty, seed 20 reviews for testing)
// ----------------------------------------------------
$check_empty = $conn->query("SELECT COUNT(*) as count FROM `feedback_responses`");
$row = $check_empty->fetch_assoc();
if (false && $row['count'] == 0) {
    // Let's seed some realistic dummy data to populate charts immediately.
    $dummy_feedbacks = [
        [
            'student_name' => 'Amit Kumar', 'class' => 'Class 11', 'section' => '11TH MATH - META', 'roll_number' => '12',
            'subject' => 'Physics', 'faculty_name' => 'Mr. Rahul Rai', 'feedback_date' => '2026-06-28',
            'p1'=>5, 'p2'=>4, 'p3'=>4, 'p4'=>5, 'p5'=>4, 'p6'=>5, 'p7'=>4, 'p8'=>5, 'p9'=>4, 'p10'=>5, 'p11'=>4, 'p12'=>5, 'p13'=>4, 'p14'=>5, 'p15'=>5,
            'subject_q1' => 5, 'subject_q2' => 4,
            'like_most' => 'He explains numerical problems step-by-step. His lectures are very interactive.',
            'needs_improvement' => 'Syllabus speed is slightly fast.',
            'difficult_topic' => 'Rotational Dynamics is difficult.',
            'suggestions' => 'Provide more solved assignments.',
            'methodology_changes' => 'Please use more animation/videos for conceptual physics.',
            'overall_rating_10' => 9, 'continue_learning' => 'Yes'
        ],
        [
            'student_name' => 'Sneha Roy', 'class' => 'Class 12', 'section' => '12TH BIO - STAR', 'roll_number' => '45',
            'subject' => 'Physics', 'faculty_name' => 'Mr. Sachin Ghosh', 'feedback_date' => '2026-06-29',
            'p1'=>4, 'p2'=>5, 'p3'=>5, 'p4'=>4, 'p5'=>5, 'p6'=>4, 'p7'=>5, 'p8'=>4, 'p9'=>5, 'p10'=>4, 'p11'=>5, 'p12'=>4, 'p13'=>5, 'p14'=>4, 'p15'=>5,
            'subject_q1' => 4, 'subject_q2' => 5,
            'like_most' => 'Concepts are very clear, and he links everything with real life.',
            'needs_improvement' => 'Can write cleaner on the blackboard.',
            'difficult_topic' => 'Electromagnetism derivations.',
            'suggestions' => 'Weekly tests are good but need detailed discussion.',
            'methodology_changes' => 'No major changes needed.',
            'overall_rating_10' => 9, 'continue_learning' => 'Yes'
        ],
        [
            'student_name' => 'Rohan Das', 'class' => 'Class 11', 'section' => '11TH MATH - TESLA', 'roll_number' => '28',
            'subject' => 'Physics', 'faculty_name' => 'Mr. Rahul Rai', 'feedback_date' => '2026-06-27',
            'p1'=>3, 'p2'=>3, 'p3'=>2, 'p4'=>3, 'p5'=>4, 'p6'=>3, 'p7'=>3, 'p8'=>2, 'p9'=>3, 'p10'=>3, 'p11'=>3, 'p12'=>3, 'p13'=>3, 'p14'=>4, 'p15'=>3,
            'subject_q1' => 2, 'subject_q2' => 3,
            'like_most' => 'Very friendly behavior and always ready to help.',
            'needs_improvement' => 'Pace is very fast, difficult to cope up with numericals.',
            'difficult_topic' => 'Laws of Motion.',
            'suggestions' => 'Slow down the lecture pace.',
            'methodology_changes' => 'Solve more numerical problems in class.',
            'overall_rating_10' => 6, 'continue_learning' => 'Maybe'
        ],
        [
            'student_name' => 'Priya Sen', 'class' => 'Class 12', 'section' => '12TH COMMERCE - GROW', 'roll_number' => '07',
            'subject' => 'Chemistry', 'faculty_name' => 'Mr. Abhishek Pandey', 'feedback_date' => '2026-06-28',
            'p1'=>5, 'p2'=>5, 'p3'=>4, 'p4'=>5, 'p5'=>5, 'p6'=>5, 'p7'=>5, 'p8'=>4, 'p9'=>5, 'p10'=>5, 'p11'=>5, 'p12'=>5, 'p13'=>5, 'p14'=>5, 'p15'=>5,
            'subject_q1' => 5, 'subject_q2' => 5,
            'like_most' => 'Organic chemistry mechanisms are made extremely simple. Explains every reaction in detail.',
            'needs_improvement' => 'Nothing, he is an excellent teacher.',
            'difficult_topic' => 'Coordination compounds notation.',
            'suggestions' => 'Keep teaching in this style!',
            'methodology_changes' => 'None, methodology is perfect.',
            'overall_rating_10' => 10, 'continue_learning' => 'Yes'
        ],
        [
            'student_name' => 'Vikram Seth', 'class' => 'Class 12', 'section' => '12TH COMMERCE - INVESTA', 'roll_number' => '32',
            'subject' => 'Chemistry', 'faculty_name' => 'Mr. Vipin Malik', 'feedback_date' => '2026-06-29',
            'p1'=>4, 'p2'=>4, 'p3'=>4, 'p4'=>4, 'p5'=>5, 'p6'=>4, 'p7'=>5, 'p8'=>5, 'p9'=>4, 'p10'=>4, 'p11'=>4, 'p12'=>5, 'p13'=>4, 'p14'=>5, 'p15'=>4,
            'subject_q1' => 5, 'subject_q2' => 4,
            'like_most' => 'Very approachable for doubts outside class.',
            'needs_improvement' => 'Could provide short notes for quick revision.',
            'difficult_topic' => 'Chemical Kinetics formulas.',
            'suggestions' => 'Short notes/formula sheets.',
            'methodology_changes' => 'Give summaries at the end of each topic.',
            'overall_rating_10' => 9, 'continue_learning' => 'Yes'
        ],
        [
            'student_name' => 'Meera Nair', 'class' => 'Class 12', 'section' => '12TH MATH - TESLA', 'roll_number' => '19',
            'subject' => 'Mathematics', 'faculty_name' => 'Mr. Ashish Jethwani', 'feedback_date' => '2026-06-30',
            'p1'=>5, 'p2'=>4, 'p3'=>5, 'p4'=>5, 'p5'=>5, 'p6'=>4, 'p7'=>5, 'p8'=>5, 'p9'=>5, 'p10'=>5, 'p11'=>5, 'p12'=>5, 'p13'=>4, 'p14'=>4, 'p15'=>5,
            'subject_q1' => 5, 'subject_q2' => 5,
            'like_most' => 'He shows 2-3 different ways to solve a single mathematical problem. Explains logics.',
            'needs_improvement' => 'Homework loads are massive.',
            'difficult_topic' => 'Integration and Differential equations.',
            'suggestions' => 'Reduce the homework load slightly.',
            'methodology_changes' => 'Discuss more textbook examples.',
            'overall_rating_10' => 9, 'continue_learning' => 'Yes'
        ],
        [
            'student_name' => 'Kunal Kapoor', 'class' => 'Class 11', 'section' => '11TH MATH - NVIDIA', 'roll_number' => '22',
            'subject' => 'Mathematics', 'faculty_name' => 'Mr. Yogesh Prajapati', 'feedback_date' => '2026-06-29',
            'p1'=>4, 'p2'=>5, 'p3'=>4, 'p4'=>4, 'p5'=>5, 'p6'=>4, 'p7'=>4, 'p8'=>5, 'p9'=>4, 'p10'=>4, 'p11'=>4, 'p12'=>4, 'p13'=>5, 'p14'=>4, 'p15'=>4,
            'subject_q1' => 4, 'subject_q2' => 5,
            'like_most' => 'Sufficient practice questions are discussed in class.',
            'needs_improvement' => 'Sometimes pace is high when solving algebra.',
            'difficult_topic' => 'Permutation and Combination.',
            'suggestions' => 'Conduct extra classes for difficult topics.',
            'methodology_changes' => 'Pace down slightly.',
            'overall_rating_10' => 8, 'continue_learning' => 'Yes'
        ],
        [
            'student_name' => 'Aditi Sharma', 'class' => 'Class 12', 'section' => '12TH BIO - TWITTER', 'roll_number' => '03',
            'subject' => 'Biology', 'faculty_name' => 'Mr. Santosh Siloriya', 'feedback_date' => '2026-06-30',
            'p1'=>5, 'p2'=>5, 'p3'=>5, 'p4'=>5, 'p5'=>5, 'p6'=>5, 'p7'=>5, 'p8'=>4, 'p9'=>4, 'p10'=>5, 'p11'=>5, 'p12'=>5, 'p13'=>5, 'p14'=>5, 'p15'=>5,
            'subject_q1' => 5, 'subject_q2' => 5,
            'like_most' => 'Draws beautiful diagrams on the board that make biological structures very easy to understand.',
            'needs_improvement' => 'Review of test papers is delayed occasionally.',
            'difficult_topic' => 'Genetics and DNA replication pathways.',
            'suggestions' => 'Use color-coded drawings.',
            'methodology_changes' => 'Provide more quizzes.',
            'overall_rating_10' => 10, 'continue_learning' => 'Yes'
        ],
        [
            'student_name' => 'Rajiv Verma', 'class' => 'Class 11', 'section' => '11TH BIOLOGY - BIOME', 'roll_number' => '15',
            'subject' => 'Biology', 'faculty_name' => 'Mr. Jai Kumar Singh', 'feedback_date' => '2026-06-29',
            'p1'=>4, 'p2'=>4, 'p3'=>5, 'p4'=>4, 'p5'=>4, 'p6'=>5, 'p7'=>4, 'p8'=>4, 'p9'=>4, 'p10'=>4, 'p11'=>4, 'p12'=>4, 'p13'=>4, 'p14'=>4, 'p15'=>4,
            'subject_q1' => 4, 'subject_q2' => 4,
            'like_most' => 'Highlights NCERT lines which are important for examinations.',
            'needs_improvement' => 'Should discuss previous years exam questions.',
            'difficult_topic' => 'Plant Physiology reactions.',
            'suggestions' => 'Add some MCQ practices.',
            'methodology_changes' => 'Interactive quiz sessions.',
            'overall_rating_10' => 8, 'continue_learning' => 'Yes'
        ],
        [
            'student_name' => 'Anjali Gupta', 'class' => 'Class 11', 'section' => '11TH BIO - TESLA', 'roll_number' => '04',
            'subject' => 'Physics', 'faculty_name' => 'Mr. Rahul Rai', 'feedback_date' => '2026-06-30',
            'p1'=>4, 'p2'=>3, 'p3'=>3, 'p4'=>4, 'p5'=>4, 'p6'=>3, 'p7'=>4, 'p8'=>3, 'p9'=>3, 'p10'=>3, 'p11'=>4, 'p12'=>4, 'p13'=>3, 'p14'=>4, 'p15'=>3,
            'subject_q1' => 3, 'subject_q2' => 4,
            'like_most' => 'Encourages student participation in the class.',
            'needs_improvement' => 'Sometimes explains derivations too fast.',
            'difficult_topic' => 'Gravitation math derivations.',
            'suggestions' => 'Give step-by-step printouts.',
            'methodology_changes' => 'Write down all derivation steps.',
            'overall_rating_10' => 7, 'continue_learning' => 'Maybe'
        ],
        [
            'student_name' => 'Deepak Jha', 'class' => 'Class 12', 'section' => '12TH BIO - VR', 'roll_number' => '17',
            'subject' => 'Physics', 'faculty_name' => 'Mr. Sachin Ghosh', 'feedback_date' => '2026-06-30',
            'p1'=>5, 'p2'=>5, 'p3'=>4, 'p4'=>5, 'p5'=>5, 'p6'=>5, 'p7'=>5, 'p8'=>5, 'p9'=>4, 'p10'=>4, 'p11'=>5, 'p12'=>5, 'p13'=>5, 'p14'=>5, 'p15'=>5,
            'subject_q1' => 5, 'subject_q2' => 5,
            'like_most' => 'Fabulous teaching style. Best physics professor.',
            'needs_improvement' => 'All good.',
            'difficult_topic' => 'Optics ray diagrams.',
            'suggestions' => 'Conduct extra practice classes.',
            'methodology_changes' => 'Perfect as it is.',
            'overall_rating_10' => 10, 'continue_learning' => 'Yes'
        ],
        [
            'student_name' => 'Rahul Jha', 'class' => 'Class 12', 'section' => '12TH COMM - FINIX', 'roll_number' => '8',
            'subject' => 'Chemistry', 'faculty_name' => 'Mr. Abhishek Pandey', 'feedback_date' => '2026-06-29',
            'p1'=>4, 'p2'=>4, 'p3'=>4, 'p4'=>5, 'p5'=>4, 'p6'=>4, 'p7'=>4, 'p8'=>4, 'p9'=>4, 'p10'=>4, 'p11'=>5, 'p12'=>4, 'p13'=>5, 'p14'=>4, 'p15'=>4,
            'subject_q1' => 4, 'subject_q2' => 4,
            'like_most' => 'Doubt clearance sessions are super helpful.',
            'needs_improvement' => 'Can show models of organic compounds.',
            'difficult_topic' => 'Isomerism structures.',
            'suggestions' => 'Bring molecular model kits.',
            'methodology_changes' => 'Use 3D structures on board.',
            'overall_rating_10' => 8, 'continue_learning' => 'Yes'
        ],
        [
            'student_name' => 'Suman Rao', 'class' => 'Class 12', 'section' => '12TH BIO - DREAMERS', 'roll_number' => '39',
            'subject' => 'Biology', 'faculty_name' => 'Mr. Santosh Siloriya', 'feedback_date' => '2026-06-28',
            'p1'=>5, 'p2'=>5, 'p3'=>4, 'p4'=>5, 'p5'=>5, 'p6'=>5, 'p7'=>5, 'p8'=>4, 'p9'=>4, 'p10'=>4, 'p11'=>5, 'p12'=>5, 'p13'=>5, 'p14'=>5, 'p15'=>5,
            'subject_q1' => 5, 'subject_q2' => 5,
            'like_most' => 'Diagrams are neat and easy to duplicate in exams.',
            'needs_improvement' => 'Discuss more NEET level questions.',
            'difficult_topic' => 'Photosynthesis cycle.',
            'suggestions' => 'NEET specific multiple-choice questions.',
            'methodology_changes' => 'Introduce brief quizzes at start of class.',
            'overall_rating_10' => 9, 'continue_learning' => 'Yes'
        ],
        [
            'student_name' => 'Sahil Dev', 'class' => 'Class 12', 'section' => '12TH MATH - GOOGLE', 'roll_number' => '11',
            'subject' => 'Mathematics', 'faculty_name' => 'Mr. Ashish Jethwani', 'feedback_date' => '2026-06-28',
            'p1'=>3, 'p2'=>2, 'p3'=>3, 'p4'=>2, 'p5'=>3, 'p6'=>2, 'p7'=>3, 'p8'=>3, 'p9'=>3, 'p10'=>2, 'p11'=>3, 'p12'=>4, 'p13'=>3, 'p14'=>2, 'p15'=>2,
            'subject_q1' => 2, 'subject_q2' => 3,
            'like_most' => 'Clear voice and blackboard writing.',
            'needs_improvement' => 'Doesn\'t solve student questions patiently. Easily frustrated.',
            'difficult_topic' => 'Probability theorems.',
            'suggestions' => 'Be more encouraging and patient with slow learners.',
            'methodology_changes' => 'Explain concepts again before moving to next topic.',
            'overall_rating_10' => 5, 'continue_learning' => 'No'
        ],
        [
            'student_name' => 'Rohan Dev', 'class' => 'Class 11', 'section' => '11TH MATH - ADOBE', 'roll_number' => '25',
            'subject' => 'Mathematics', 'faculty_name' => 'Mr. Yogesh Prajapati', 'feedback_date' => '2026-06-30',
            'p1'=>4, 'p2'=>4, 'p3'=>4, 'p4'=>4, 'p5'=>4, 'p6'=>4, 'p7'=>4, 'p8'=>4, 'p9'=>4, 'p10'=>4, 'p11'=>4, 'p12'=>4, 'p13'=>4, 'p14'=>4, 'p15'=>4,
            'subject_q1' => 4, 'subject_q2' => 4,
            'like_most' => 'Good study material and notes are provided.',
            'needs_improvement' => 'Can talk slightly slower.',
            'difficult_topic' => 'Trigonometry transformations.',
            'suggestions' => 'Take small breaks during double lectures.',
            'methodology_changes' => 'Slow down while speaking.',
            'overall_rating_10' => 8, 'continue_learning' => 'Yes'
        ]
    ];

    $sql = "INSERT INTO `feedback_responses` (
        `student_name`, `class`, `section`, `roll_number`, `subject`, `faculty_name`, `feedback_date`,
        `p1`, `p2`, `p3`, `p4`, `p5`, `p6`, `p7`, `p8`, `p9`, `p10`, `p11`, `p12`, `p13`, `p14`, `p15`,
        `subject_q1`, `subject_q2`,
        `like_most`, `needs_improvement`, `difficult_topic`, `suggestions`, `methodology_changes`,
        `overall_rating_10`, `continue_learning`
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        foreach ($dummy_feedbacks as $dbb) {
            $stmt->bind_param(
                "sssssssiiiiiiiiiiiiiiiiisssssis",
                $dbb['student_name'], $dbb['class'], $dbb['section'], $dbb['roll_number'], $dbb['subject'], $dbb['faculty_name'], $dbb['feedback_date'],
                $dbb['p1'], $dbb['p2'], $dbb['p3'], $dbb['p4'], $dbb['p5'], $dbb['p6'], $dbb['p7'], $dbb['p8'], $dbb['p9'], $dbb['p10'],
                $dbb['p11'], $dbb['p12'], $dbb['p13'], $dbb['p14'], $dbb['p15'],
                $dbb['subject_q1'], $dbb['subject_q2'],
                $dbb['like_most'], $dbb['needs_improvement'], $dbb['difficult_topic'], $dbb['suggestions'], $dbb['methodology_changes'],
                $dbb['overall_rating_10'], $dbb['continue_learning']
            );
            $stmt->execute();
        }
        $stmt->close();
    }
}

// ----------------------------------------------------
// AJAX HANDLER: Fetch details & comments of a specific faculty
// ----------------------------------------------------
if (isset($_GET['action']) && $_GET['action'] === 'get_faculty_details' && isset($_SESSION['admin_auth']) && $_SESSION['admin_auth'] === true) {
    $fac_name = isset($_GET['faculty_name']) ? $_GET['faculty_name'] : '';
    $sub_name = isset($_GET['subject']) ? $_GET['subject'] : '';

    if (empty($fac_name) || empty($sub_name)) {
        echo json_encode(['status' => 'error', 'message' => 'Parameters missing.']);
        exit;
    }

    // 1. Fetch academic reviews notes if exist
    $review_stmt = $conn->prepare("SELECT strengths_identified, areas_for_improvement, action_taken, review_date FROM `faculty_reviews` WHERE faculty_name = ? AND subject = ?");
    $review_stmt->bind_param("ss", $fac_name, $sub_name);
    $review_stmt->execute();
    $review_res = $review_stmt->get_result();
    $review_data = $review_res->fetch_assoc();
    $review_stmt->close();

    if (!$review_data) {
        $review_data = [
            'strengths_identified' => '',
            'areas_for_improvement' => '',
            'action_taken' => '',
            'review_date' => ''
        ];
    }

    // Read class/section filters if passed
    $cf = isset($_GET['class_filter']) ? $_GET['class_filter'] : '';
    $sf = isset($_GET['section_filter']) ? $_GET['section_filter'] : '';

    // 2. Fetch parameter averages
    $avg_query = "SELECT 
        AVG(p1) as p1, AVG(p2) as p2, AVG(p3) as p3, AVG(p4) as p4, AVG(p5) as p5,
        AVG(p6) as p6, AVG(p7) as p7, AVG(p8) as p8, AVG(p9) as p9, AVG(p10) as p10,
        AVG(p11) as p11, AVG(p12) as p12, AVG(p13) as p13, AVG(p14) as p14, AVG(p15) as p15,
        AVG(subject_q1) as sq1, AVG(subject_q2) as sq2, AVG(overall_rating_10) as overall,
        COUNT(*) as total_reviews
        FROM `feedback_responses` WHERE faculty_name = ? AND subject = ?";
    
    $avg_params = [$fac_name, $sub_name];
    $avg_types = "ss";
    if (!empty($cf)) {
        $avg_query .= " AND class = ?";
        $avg_params[] = $cf;
        $avg_types .= "s";
    }
    if (!empty($sf)) {
        $avg_query .= " AND section = ?";
        $avg_params[] = $sf;
        $avg_types .= "s";
    }

    $avg_stmt = $conn->prepare($avg_query);
    $avg_stmt->bind_param($avg_types, ...$avg_params);
    $avg_stmt->execute();
    $avg_res = $avg_stmt->get_result();
    $avg_data = $avg_res->fetch_assoc();
    $avg_stmt->close();

    // 3. Fetch list of open-ended student comments
    $comment_query = "SELECT class, section, feedback_date, like_most, needs_improvement, difficult_topic, suggestions, methodology_changes, overall_rating_10, continue_learning FROM `feedback_responses` WHERE faculty_name = ? AND subject = ?";
    $comment_params = [$fac_name, $sub_name];
    $comment_types = "ss";
    if (!empty($cf)) {
        $comment_query .= " AND class = ?";
        $comment_params[] = $cf;
        $comment_types .= "s";
    }
    if (!empty($sf)) {
        $comment_query .= " AND section = ?";
        $comment_params[] = $sf;
        $comment_types .= "s";
    }
    $comment_query .= " ORDER BY created_at DESC";

    $comment_stmt = $conn->prepare($comment_query);
    $comment_stmt->bind_param($comment_types, ...$comment_params);
    $comment_stmt->execute();
    $comment_res = $comment_stmt->get_result();
    $comments = [];
    while ($crow = $comment_res->fetch_assoc()) {
        $comments[] = $crow;
    }
    $comment_stmt->close();

    // 4. Fetch Section-Wise breakdown for this specific faculty
    $sec_query = "SELECT class, section, COUNT(*) as total_reviews, 
        AVG((p1+p2+p3+p4+p5+p6+p7+p8+p9+p10+p11+p12+p13+p14+p15)/15) as avg_rating,
        AVG(overall_rating_10) as overall_avg,
        SUM(CASE WHEN continue_learning = 'Yes' THEN 1 ELSE 0 END)/COUNT(*)*100 as retention_pct
        FROM `feedback_responses` WHERE faculty_name = ? AND subject = ?";
    
    $sec_params = [$fac_name, $sub_name];
    $sec_types = "ss";
    if (!empty($cf)) {
        $sec_query .= " AND class = ?";
        $sec_params[] = $cf;
        $sec_types .= "s";
    }
    if (!empty($sf)) {
        $sec_query .= " AND section = ?";
        $sec_params[] = $sf;
        $sec_types .= "s";
    }
    $sec_query .= " GROUP BY class, section ORDER BY class ASC, section ASC";

    $sec_stmt = $conn->prepare($sec_query);
    $sec_stmt->bind_param($sec_types, ...$sec_params);
    $sec_stmt->execute();
    $sec_res = $sec_stmt->get_result();
    $sections_breakdown = [];
    while ($srow = $sec_res->fetch_assoc()) {
        $sections_breakdown[] = [
            'class' => $srow['class'],
            'section' => $srow['section'],
            'total_reviews' => (int)$srow['total_reviews'],
            'avg_rating' => round($srow['avg_rating'], 2),
            'overall_avg' => round($srow['overall_avg'], 1),
            'retention_pct' => round($srow['retention_pct'], 1)
        ];
    }
    $sec_stmt->close();

    echo json_encode([
        'status' => 'success',
        'review' => $review_data,
        'averages' => $avg_data,
        'comments' => $comments,
        'sections_breakdown' => $sections_breakdown
    ]);
    exit;
}

// ----------------------------------------------------
// AJAX HANDLER: Fetch Subject Comparison (Same Subject Faculty side-by-side comparison)
// ----------------------------------------------------
if (isset($_GET['action']) && $_GET['action'] === 'get_subject_comparison' && isset($_SESSION['admin_auth']) && $_SESSION['admin_auth'] === true) {
    $sub_name = isset($_GET['subject']) ? $_GET['subject'] : '';

    if (empty($sub_name)) {
        echo json_encode(['status' => 'error', 'message' => 'Subject parameter is missing.']);
        exit;
    }

    // Read class/section/faculty filters if passed
    $cf = isset($_GET['class_filter']) ? $_GET['class_filter'] : '';
    $sf = isset($_GET['section_filter']) ? $_GET['section_filter'] : '';
    $ff = isset($_GET['faculty_filter']) ? $_GET['faculty_filter'] : '';

    // 1. Get unique faculty members for this subject
    $fac_query = "SELECT DISTINCT faculty_name FROM `feedback_responses` WHERE subject = ?";
    $fac_params = [$sub_name];
    $fac_types = "s";
    if (!empty($cf)) {
        $fac_query .= " AND class = ?";
        $fac_params[] = $cf;
        $fac_types .= "s";
    }
    if (!empty($sf)) {
        $fac_query .= " AND section = ?";
        $fac_params[] = $sf;
        $fac_types .= "s";
    }
    if (!empty($ff)) {
        $fac_query .= " AND faculty_name = ?";
        $fac_params[] = $ff;
        $fac_types .= "s";
    }
    $fac_stmt = $conn->prepare($fac_query);
    $fac_stmt->bind_param($fac_types, ...$fac_params);
    $fac_stmt->execute();
    $fac_res = $fac_stmt->get_result();
    $faculties = [];
    while ($frow = $fac_res->fetch_assoc()) {
        $faculties[] = $frow['faculty_name'];
    }
    $fac_stmt->close();

    if (count($faculties) === 0) {
        echo json_encode(['status' => 'success', 'faculties' => [], 'scores_by_faculty' => [], 'params_list' => []]);
        exit;
    }

    // 2. Fetch parameter averages (P1 to P15) for each faculty member of this subject
    $params_list = [
        1 => "Teacher comes to class on time.",
        2 => "Concepts are explained clearly.",
        3 => "Teaching pace is appropriate.",
        4 => "Doubts are resolved effectively.",
        5 => "Teacher encourages students to ask questions.",
        6 => "Classroom interaction is engaging.",
        7 => "Examples and illustrations help in understanding.",
        8 => "Problem-solving methods are explained step by step.",
        9 => "Homework/Assignments are discussed properly.",
        10 => "Tests are reviewed with proper explanations.",
        11 => "Teacher motivates students to improve.",
        12 => "Syllabus is progressing as per schedule.",
        13 => "Notes/Study material provided are useful.",
        14 => "Teacher is approachable outside class for doubts.",
        15 => "Overall teaching effectiveness."
    ];

    $scores_by_faculty = [];
    $scores_query = "SELECT faculty_name, 
        AVG(p1) as p1, AVG(p2) as p2, AVG(p3) as p3, AVG(p4) as p4, AVG(p5) as p5,
        AVG(p6) as p6, AVG(p7) as p7, AVG(p8) as p8, AVG(p9) as p9, AVG(p10) as p10,
        AVG(p11) as p11, AVG(p12) as p12, AVG(p13) as p13, AVG(p14) as p14, AVG(p15) as p15,
        AVG(subject_q1) as sq1, AVG(subject_q2) as sq2, AVG(overall_rating_10) as overall,
        COUNT(*) as total_reviews
        FROM `feedback_responses` WHERE subject = ?";
    $scores_params = [$sub_name];
    $scores_types = "s";
    if (!empty($cf)) {
        $scores_query .= " AND class = ?";
        $scores_params[] = $cf;
        $scores_types .= "s";
    }
    if (!empty($sf)) {
        $scores_query .= " AND section = ?";
        $scores_params[] = $sf;
        $scores_types .= "s";
    }
    if (!empty($ff)) {
        $scores_query .= " AND faculty_name = ?";
        $scores_params[] = $ff;
        $scores_types .= "s";
    }
    $scores_query .= " GROUP BY faculty_name";

    $scores_stmt = $conn->prepare($scores_query);
    $scores_stmt->bind_param($scores_types, ...$scores_params);
    $scores_stmt->execute();
    $scores_res = $scores_stmt->get_result();
    while ($srow = $scores_res->fetch_assoc()) {
        $fac = $srow['faculty_name'];
        $scores_by_faculty[$fac] = [
            'overall_avg' => round(array_sum([
                $srow['p1'], $srow['p2'], $srow['p3'], $srow['p4'], $srow['p5'],
                $srow['p6'], $srow['p7'], $srow['p8'], $srow['p9'], $srow['p10'],
                $srow['p11'], $srow['p12'], $srow['p13'], $srow['p14'], $srow['p15']
            ]) / 15, 2),
            'total_reviews' => (int)$srow['total_reviews'],
            'ratings' => [
                1 => round($srow['p1'], 2),
                2 => round($srow['p2'], 2),
                3 => round($srow['p3'], 2),
                4 => round($srow['p4'], 2),
                5 => round($srow['p5'], 2),
                6 => round($srow['p6'], 2),
                7 => round($srow['p7'], 2),
                8 => round($srow['p8'], 2),
                9 => round($srow['p9'], 2),
                10 => round($srow['p10'], 2),
                11 => round($srow['p11'], 2),
                12 => round($srow['p12'], 2),
                13 => round($srow['p13'], 2),
                14 => round($srow['p14'], 2),
                15 => round($srow['p15'], 2),
                16 => round($srow['sq1'], 2), 
                17 => round($srow['sq2'], 2), 
                18 => round($srow['overall'], 2)
            ]
        ];
    }
    $scores_stmt->close();

    echo json_encode([
        'status' => 'success',
        'faculties' => $faculties,
        'scores_by_faculty' => $scores_by_faculty,
        'params_list' => $params_list
    ]);
    exit;
}

// ----------------------------------------------------
// AJAX HANDLER: Save / Update Academic Review
// ----------------------------------------------------
if (isset($_GET['action']) && $_GET['action'] === 'save_review' && isset($_SESSION['admin_auth']) && $_SESSION['admin_auth'] === true) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
        exit;
    }

    $fac_name = isset($_POST['faculty_name']) ? trim(htmlspecialchars($_POST['faculty_name'])) : '';
    $sub_name = isset($_POST['subject']) ? trim(htmlspecialchars($_POST['subject'])) : '';
    $strengths = isset($_POST['strengths_identified']) ? trim(htmlspecialchars($_POST['strengths_identified'])) : '';
    $areas = isset($_POST['areas_for_improvement']) ? trim(htmlspecialchars($_POST['areas_for_improvement'])) : '';
    $action_taken = isset($_POST['action_taken']) ? trim(htmlspecialchars($_POST['action_taken'])) : '';
    $review_date = isset($_POST['review_date']) ? trim(htmlspecialchars($_POST['review_date'])) : NULL;

    if (empty($fac_name) || empty($sub_name)) {
        echo json_encode(['status' => 'error', 'message' => 'Faculty details are missing.']);
        exit;
    }

    // Insert or update on duplicate key
    $sql = "INSERT INTO `faculty_reviews` (faculty_name, subject, strengths_identified, areas_for_improvement, action_taken, review_date) 
            VALUES (?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
            strengths_identified = VALUES(strengths_identified),
            areas_for_improvement = VALUES(areas_for_improvement),
            action_taken = VALUES(action_taken),
            review_date = VALUES(review_date)";
    
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssssss", $fac_name, $sub_name, $strengths, $areas, $action_taken, $review_date);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Academic Analysis saved successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Statement preparation failed.']);
    }
    exit;
}

// ----------------------------------------------------
// HANDLER: Excel Export (Multi-Sheet)
// ----------------------------------------------------
if (isset($_GET['action']) && $_GET['action'] === 'export' && isset($_SESSION['admin_auth']) && $_SESSION['admin_auth'] === true) {
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename=faculty_feedback_export_' . date('Ymd_His') . '.xls');
    header('Cache-Control: max-age=0');
    
    // Read filters for export
    $class_filter = isset($_GET['class_filter']) ? $_GET['class_filter'] : '';
    $section_filter = isset($_GET['section_filter']) ? $_GET['section_filter'] : '';
    $faculty_filter = isset($_GET['faculty_filter']) ? $_GET['faculty_filter'] : '';
    $subject_filter = isset($_GET['subject_filter']) ? $_GET['subject_filter'] : '';

    $clauses = [];
    if (!empty($class_filter)) {
        $clauses[] = "class = '" . $conn->real_escape_string($class_filter) . "'";
    }
    if (!empty($section_filter)) {
        $clauses[] = "section = '" . $conn->real_escape_string($section_filter) . "'";
    }
    if (!empty($faculty_filter)) {
        $clauses[] = "faculty_name = '" . $conn->real_escape_string($faculty_filter) . "'";
    }
    if (!empty($subject_filter)) {
        $clauses[] = "subject = '" . $conn->real_escape_string($subject_filter) . "'";
    }

    if (!empty($subject_filter)) {
        $subjects = [$subject_filter];
    } else {
        $subjects = ['Physics', 'Chemistry', 'Mathematics', 'Biology'];
    }

    // Output XML spreadsheet header
    echo '<?xml version="1.0" encoding="utf-8"?>' . "\n";
    echo '<?mso-application progid="Excel.Sheet"?>' . "\n";
    ?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:html="http://www.w3.org/TR/REC-html40">
 <DocumentProperties xmlns="urn:schemas-microsoft-com:office:office">
  <Author>Faculty Feedback System</Author>
  <Created><?php echo date('Y-m-d\TH:i:s\Z'); ?></Created>
 </DocumentProperties>
 <Styles>
  <Style ss:ID="Default" ss:Name="Normal">
   <Alignment ss:Vertical="Bottom"/>
   <Borders/>
   <Font ss:FontName="Calibri" x:Family="Swiss" ss:Size="11" ss:Color="#000000"/>
   <Interior/>
   <NumberFormat/>
   <Protection/>
  </Style>
  <Style ss:ID="Header">
   <Font ss:FontName="Calibri" x:Family="Swiss" ss:Size="11" ss:Color="#FFFFFF" ss:Bold="1"/>
   <Interior ss:Color="#4F81BD" ss:Pattern="Solid"/>
  </Style>
 </Styles>
    <?php
    foreach ($subjects as $sub) {
        $sub_escaped = $conn->real_escape_string($sub);
        $sub_clauses = $clauses;
        $sub_clauses[] = "subject = '$sub_escaped'";
        $sub_where = " WHERE " . implode(" AND ", $sub_clauses);
        
        echo '<Worksheet ss:Name="' . $sub . '">' . "\n";
        echo '<Table>' . "\n";
        
        // Header row
        echo '<Row ss:StyleID="Header">' . "\n";
        echo '<Cell><Data ss:Type="String">ID</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Student Name</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Class</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Section</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Roll Number</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Faculty Name</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Feedback Date</Data></Cell>' . "\n";
        for ($i = 1; $i <= 15; $i++) {
            echo '<Cell><Data ss:Type="String">P' . $i . '</Data></Cell>' . "\n";
        }
        echo '<Cell><Data ss:Type="String">Subject Q1</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Subject Q2</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">What you like most</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Needs improvement</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Difficult topics</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Classroom suggestions</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Methodology changes</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Overall Rating (1-10)</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Continue Learning</Data></Cell>' . "\n";
        echo '<Cell><Data ss:Type="String">Timestamp</Data></Cell>' . "\n";
        echo '</Row>' . "\n";

        $query = $conn->query("SELECT * FROM `feedback_responses`" . $sub_where . " ORDER BY created_at DESC");
        if ($query) {
            while ($row = $query->fetch_assoc()) {
                echo '<Row>' . "\n";
                echo '<Cell><Data ss:Type="Number">' . (int)$row['id'] . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['student_name'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['class'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['section'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['roll_number'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['faculty_name'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['feedback_date'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                for ($i = 1; $i <= 15; $i++) {
                    echo '<Cell><Data ss:Type="Number">' . (int)$row['p' . $i] . '</Data></Cell>' . "\n";
                }
                echo '<Cell><Data ss:Type="Number">' . (int)$row['subject_q1'] . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="Number">' . (int)$row['subject_q2'] . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['like_most'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['needs_improvement'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['difficult_topic'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['suggestions'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['methodology_changes'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="Number">' . (int)$row['overall_rating_10'] . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['continue_learning'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '<Cell><Data ss:Type="String">' . htmlspecialchars((string)$row['created_at'], ENT_QUOTES | ENT_XML1, 'UTF-8') . '</Data></Cell>' . "\n";
                echo '</Row>' . "\n";
            }
        }
        echo '</Table>' . "\n";
        echo '</Worksheet>' . "\n";
    }
    echo '</Workbook>' . "\n";
    exit;
}

// ----------------------------------------------------
// RENDER VIEWS
// ----------------------------------------------------

// If user is not logged in, render the login view
$is_authenticated = isset($_SESSION['admin_auth']) && $_SESSION['admin_auth'] === true;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>
        // Apply theme immediately before rendering to avoid flash
        const savedTheme = localStorage.getItem('theme') || 'dark';
        if (savedTheme === 'light') {
            document.documentElement.classList.add('light-theme');
        }
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Feedback Dashboard</title>
    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --bg-color: #0b0f19;
            --accent-purple: #7c3aed;
            --accent-purple-glow: rgba(124, 58, 237, 0.15);
            --accent-pink: #d946ef;
            --card-bg: rgba(17, 24, 39, 0.7);
            --card-border: rgba(255, 255, 255, 0.08);
            --text-primary: #f3f4f6;
            --text-secondary: #9ca3af;
            --text-muted: #6b7280;
            --input-bg: rgba(255, 255, 255, 0.03);
            --input-border: rgba(255, 255, 255, 0.1);
            --input-focus: #8b5cf6;
            --success: #10b981;
            --error: #ef4444;
            --star-color: #f59e0b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(124, 58, 237, 0.06) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(217, 70, 239, 0.05) 0%, transparent 40%);
            background-attachment: fixed;
        }

        h1, h2, h3, h4, .font-outfit {
            font-family: 'Outfit', sans-serif;
        }

        /* Navbar */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            background: rgba(11, 15, 25, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--card-border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.4rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
        }

        .logo i {
            background: linear-gradient(135deg, var(--accent-purple), var(--accent-pink));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .nav-links a {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid transparent;
        }

        .nav-links a:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.03);
            border-color: rgba(255, 255, 255, 0.05);
        }

        .logout-btn {
            background: rgba(239, 68, 68, 0.1);
            color: #fca5a5 !important;
            border: 1px solid rgba(239, 68, 68, 0.2) !important;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.2) !important;
            color: #fff !important;
        }

        /* Login Layout */
        .login-container {
            max-width: 420px;
            width: 90%;
            margin: auto;
            padding: 3rem 0;
        }

        .glass-card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.4);
            position: relative;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-purple), var(--accent-pink));
            border-radius: 20px 20px 0 0;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .input-group label {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-secondary);
        }

        .input-control {
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            color: var(--text-primary);
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .input-control:focus {
            outline: none;
            border-color: var(--input-focus);
            box-shadow: 0 0 8px rgba(139, 92, 246, 0.2);
        }

        .btn {
            width: 100%;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            padding: 0.85rem;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, var(--accent-purple), var(--accent-pink));
            color: #fff;
            border: none;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(124, 58, 237, 0.45);
        }

        .error-message {
            color: var(--error);
            font-size: 0.85rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        /* Dashboard Main Layout */
        .dashboard-container {
            width: 95%;
            max-width: 1400px;
            margin: 2rem auto;
            flex-grow: 1;
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: 2rem;
        }

        @media (max-width: 1024px) {
            .dashboard-container {
                grid-template-columns: 1fr;
            }
        }

        /* Sidebar Tabs */
        .sidebar {
            background: rgba(17, 24, 39, 0.5);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 1.5rem;
            height: fit-content;
        }

        .sidebar-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .tab-btn {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
            background: transparent;
            border: none;
            color: var(--text-secondary);
            padding: 0.85rem 1rem;
            border-radius: 10px;
            text-align: left;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 0.5rem;
        }

        .tab-btn:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.03);
        }

        .tab-btn.active {
            color: #fff;
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.15), rgba(217, 70, 239, 0.15));
            border-left: 3px solid var(--accent-purple);
        }

        /* Metrics cards */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 768px) {
            .metrics-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .metrics-grid {
                grid-template-columns: 1fr;
            }
        }

        .metric-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .metric-card i {
            position: absolute;
            right: 1.5rem;
            top: 1.5rem;
            font-size: 1.5rem;
            color: var(--text-muted);
            opacity: 0.5;
        }

        .metric-label {
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .metric-value {
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
        }

        .metric-change {
            font-size: 0.75rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        /* Charts grid */
        .charts-grid {
            display: grid;
            grid-template-columns: 3fr 2fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .charts-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 900px) {
            .charts-grid, .charts-row-2 {
                grid-template-columns: 1fr;
            }
        }

        .chart-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .chart-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #fff;
        }

        .chart-wrapper {
            position: relative;
            flex-grow: 1;
            min-height: 260px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Table & Data Styles */
        .content-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .table-search-row {
            display: flex;
            gap: 1rem;
            flex-grow: 1;
            max-width: 500px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.9rem;
        }

        th {
            background: rgba(255, 255, 255, 0.02);
            color: var(--text-secondary);
            font-weight: 600;
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            font-family: 'Outfit', sans-serif;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            color: var(--text-primary);
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.01);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
        }

        .badge-success { background: rgba(16, 185, 129, 0.1); color: #34d399; }
        .badge-warning { background: rgba(245, 158, 11, 0.1); color: #fbbf24; }
        .badge-error { background: rgba(239, 68, 68, 0.1); color: #f87171; }
        .badge-info { background: rgba(59, 130, 246, 0.1); color: #60a5fa; }

        .score-pill {
            display: inline-block;
            font-weight: 700;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            text-align: center;
        }
        .score-high { background: rgba(16, 185, 129, 0.15); color: #10b981; }
        .score-mid { background: rgba(245, 158, 11, 0.15); color: #fbbf24; }
        .score-low { background: rgba(239, 68, 68, 0.15); color: #ef4444; }

        /* Action Buttons */
        .btn-sm {
            padding: 0.4rem 0.75rem;
            font-size: 0.8rem;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            text-decoration: none;
        }

        .btn-sm-primary {
            background: linear-gradient(135deg, var(--accent-purple), var(--accent-pink));
            color: #fff;
        }

        .btn-sm-primary:hover {
            opacity: 0.9;
        }

        .btn-sm-secondary {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.1);
            color: var(--text-secondary);
        }

        .btn-sm-secondary:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
        }

        /* Sliding Detail Panel */
        .detail-panel {
            position: fixed;
            top: 0;
            right: -600px;
            width: 550px;
            max-width: 100%;
            height: 100vh;
            background: rgba(11, 15, 25, 0.95);
            backdrop-filter: blur(20px);
            border-left: 1px solid var(--card-border);
            box-shadow: -10px 0 30px rgba(0,0,0,0.5);
            z-index: 1000;
            transition: right 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
        }

        .detail-panel.open {
            right: 0;
        }

        .panel-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--card-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .panel-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #fff;
        }

        .panel-subtitle {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-top: 0.25rem;
        }

        .panel-close {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            font-size: 1.2rem;
            cursor: pointer;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .panel-close:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
        }

        .panel-body {
            padding: 1.5rem;
            overflow-y: auto;
            flex-grow: 1;
        }

        /* Detail section styles */
        .panel-section-title {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--accent-pink);
            font-weight: 700;
            margin: 1.5rem 0 0.75rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding-bottom: 0.25rem;
        }

        .panel-section-title:first-of-type {
            margin-top: 0;
        }

        .stat-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .stat-box {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            padding: 0.75rem;
            text-align: center;
        }

        .stat-lbl {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-bottom: 0.25rem;
        }

        .stat-val {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
        }

        /* Comments List */
        .comment-card {
            background: rgba(255, 255, 255, 0.01);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 0.75rem;
        }

        .comment-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
        }

        .comment-part {
            margin-bottom: 0.5rem;
        }

        .comment-part:last-child {
            margin-bottom: 0;
        }

        .comment-lbl {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .comment-txt {
            font-size: 0.85rem;
            color: var(--text-primary);
            margin-top: 0.15rem;
        }

        /* Toast notification styling */
        .toast {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: rgba(17, 24, 39, 0.95);
            border: 1px solid var(--card-border);
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 1100;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast.success i { color: var(--success); }
        .toast.error i { color: var(--error); }

        /* LIGHT THEME OVERRIDES */
        html.light-theme body, body.light-theme {
            --bg-color: #f3f4f6;
            --card-bg: rgba(255, 255, 255, 0.85);
            --card-border: rgba(0, 0, 0, 0.08);
            --text-primary: #1f2937;
            --text-secondary: #4b5563;
            --text-muted: #9ca3af;
            --input-bg: rgba(255, 255, 255, 0.95);
            --input-border: rgba(0, 0, 0, 0.12);
            --input-focus: #7c3aed;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(124, 58, 237, 0.05) 0%, transparent 45%),
                radial-gradient(circle at 90% 80%, rgba(217, 70, 239, 0.04) 0%, transparent 45%);
        }

        body.light-theme nav {
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
        }

        body.light-theme .logo {
            color: #1f2937;
        }

        body.light-theme .nav-links a {
            color: #4b5563;
        }

        body.light-theme .nav-links a:hover {
            color: #111827;
            background: rgba(0, 0, 0, 0.03);
            border-color: rgba(0, 0, 0, 0.05);
        }

        body.light-theme .glass-card {
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.06);
        }

        body.light-theme .sidebar {
            background: rgba(255, 255, 255, 0.6);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }

        body.light-theme .tab-btn {
            color: #4b5563;
        }

        body.light-theme .tab-btn:hover {
            color: #111827;
            background: rgba(0, 0, 0, 0.03);
        }

        body.light-theme .tab-btn.active {
            color: #7c3aed;
            background: rgba(124, 58, 237, 0.08);
            border-left: 3px solid #7c3aed;
        }

        body.light-theme .metric-value,
        body.light-theme .chart-title,
        body.light-theme .panel-title {
            color: #1f2937;
        }

        body.light-theme .table-wrapper {
            border: 1px solid rgba(0, 0, 0, 0.06);
        }

        body.light-theme th {
            background: rgba(0, 0, 0, 0.02);
            color: #374151;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }

        body.light-theme td {
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        body.light-theme tr:hover td {
            background: rgba(0, 0, 0, 0.015);
        }

        body.light-theme .detail-panel {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: -10px 0 30px rgba(0, 0, 0, 0.08);
            border-left: 1px solid rgba(0, 0, 0, 0.08);
        }

        body.light-theme .panel-section-title {
            color: #1f2937;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }

        body.light-theme .stat-box {
            background: rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        body.light-theme .stat-val {
            color: #111827;
        }

        body.light-theme .tab-container {
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }

        body.light-theme .drawer-tab-btn {
            color: #4b5563;
        }

        body.light-theme .drawer-tab-btn.active {
            color: #7c3aed;
            border-bottom-color: #7c3aed;
        }

        body.light-theme .comment-card {
            background: rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        body.light-theme .score-high {
            background-color: #d1fae5 !important;
            color: #065f46 !important;
        }

        body.light-theme .score-mid {
            background-color: #fef3c7 !important;
            color: #92400e !important;
        }

        body.light-theme .score-low {
            background-color: #fee2e2 !important;
            color: #991b1b !important;
        }

        body.light-theme .badge-success {
            background-color: #d1fae5 !important;
            color: #065f46 !important;
        }

        body.light-theme .badge-error {
            background-color: #fee2e2 !important;
            color: #991b1b !important;
        }

        body.light-theme .badge-info {
            background-color: #dbeafe !important;
            color: #1e40af !important;
        }

        body.light-theme .badge-warning {
            background-color: #fef3c7 !important;
            color: #92400e !important;
        }

        body.light-theme .logout-btn {
            background: #fef2f2 !important;
            color: #dc2626 !important;
            border: 1px solid rgba(220, 38, 38, 0.15) !important;
        }

        body.light-theme .logout-btn:hover {
            background: #fee2e2 !important;
            color: #b91c1c !important;
        }

        body.light-theme .toast {
            background: #ffffff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            border-color: rgba(0, 0, 0, 0.1);
        }

        body.light-theme .toast-msg {
            color: #1f2937;
        }
    </style>
</head>
<body>

    <!-- NAV BAR -->
    <nav>
        <a href="index.php" class="logo" style="gap: 0.75rem;">
            <img src="logo.png" alt="Macro Vision Academy Logo" style="height: 45px; width: auto; object-fit: contain;">
            <span>FacultyFeedback Portal</span>
        </a>
        <div class="nav-links">
            <div class="theme-selector-container" style="display: flex; align-items: center; gap: 0.5rem; margin-right: 0.5rem;">
                <i class="fa-solid fa-circle-half-stroke" style="color: var(--text-secondary); font-size: 0.9rem;"></i>
                <select id="theme-select" onchange="toggleTheme(this.value)" class="input-control" style="padding: 0.25rem 0.5rem; font-size: 0.85rem; height: auto; width: auto; background: var(--card-bg); border-color: var(--card-border); color: var(--text-primary); cursor: pointer; border-radius: 6px;">
                    <option value="dark">Dark Theme</option>
                    <option value="light">Light Theme</option>
                </select>
            </div>
            <a href="index.php">
                <i class="fa-solid fa-file-signature"></i> Student Form
            </a>
            <?php if ($is_authenticated): ?>
                <a href="dashboard.php?action=logout" class="logout-btn">
                    <i class="fa-solid fa-sign-out-alt"></i> Logout
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- UN-AUTHENTICATED: Passcode Screen -->
    <?php if (!$is_authenticated): ?>
        <div class="login-container">
            <div class="glass-card">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <i class="fa-solid fa-shield-halved" style="font-size: 3rem; color: var(--accent-purple); margin-bottom: 1rem;"></i>
                    <h2 class="font-outfit">Admin Panel Access</h2>
                    <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 0.25rem;">Please enter the system passcode to access dashboards.</p>
                </div>

                <form method="POST" action="dashboard.php">
                    <?php if (!empty($auth_error)): ?>
                        <div class="error-message">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span><?php echo $auth_error; ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="input-group">
                        <label for="login_passcode">Passcode</label>
                        <input type="password" id="login_passcode" name="login_passcode" class="input-control" placeholder="Enter Admin Passcode" required autofocus>
                    </div>

                    <button type="submit" class="btn">
                        Unlock Dashboard <i class="fa-solid fa-key"></i>
                    </button>
                </form>
            </div>
        </div>

    <!-- AUTHENTICATED: Full Admin Dashboard -->
    <?php else: 
        // Read filters from GET
        $class_filter = isset($_GET['class_filter']) ? $_GET['class_filter'] : '';
        $section_filter = isset($_GET['section_filter']) ? $_GET['section_filter'] : '';
        $faculty_filter = isset($_GET['faculty_filter']) ? $_GET['faculty_filter'] : '';
        $subject_filter = isset($_GET['subject_filter']) ? $_GET['subject_filter'] : '';

        // Helper to construct WHERE SQL dynamically
        if (!function_exists('getWhereSql')) {
            // Updated signature to take 4 main filters
            function getWhereSql($cf, $sf, $ff, $subf, $extras = []) {
                global $conn;
                $clauses = $extras;
                if (!empty($cf)) {
                    $clauses[] = "class = '" . $conn->real_escape_string($cf) . "'";
                }
                if (!empty($sf)) {
                    $clauses[] = "section = '" . $conn->real_escape_string($sf) . "'";
                }
                if (!empty($ff)) {
                    $clauses[] = "faculty_name = '" . $conn->real_escape_string($ff) . "'";
                }
                if (!empty($subf)) {
                    $clauses[] = "subject = '" . $conn->real_escape_string($subf) . "'";
                }
                if (count($clauses) > 0) {
                    return " WHERE " . implode(" AND ", $clauses);
                }
                return "";
            }
        }

        // Fetch dynamic lists of classes, sections and faculty for filters
        $classes_list_res = $conn->query("SELECT DISTINCT class FROM `feedback_responses` ORDER BY class ASC");
        $sections_list_res = $conn->query("SELECT DISTINCT section FROM `feedback_responses` ORDER BY section ASC");
        $faculty_list_res = $conn->query("SELECT DISTINCT faculty_name FROM `feedback_responses` ORDER BY faculty_name ASC");
        $subject_list_res = $conn->query("SELECT DISTINCT subject FROM `feedback_responses` ORDER BY subject ASC");

        // ----------------------------------------------------
        // FETCH GLOBAL METRICS
        // ----------------------------------------------------
        
        // Total Submissions
        $res = $conn->query("SELECT COUNT(*) as total FROM `feedback_responses`" . getWhereSql($class_filter, $section_filter, $faculty_filter, $subject_filter))->fetch_assoc();
        $total_responses = $res['total'];

        // Global Averages (P1-P15)
        $avg_query = "SELECT 
            AVG(p1) as p1, AVG(p2) as p2, AVG(p3) as p3, AVG(p4) as p4, AVG(p5) as p5,
            AVG(p6) as p6, AVG(p7) as p7, AVG(p8) as p8, AVG(p9) as p9, AVG(p10) as p10,
            AVG(p11) as p11, AVG(p12) as p12, AVG(p13) as p13, AVG(p14) as p14, AVG(p15) as p15
            FROM `feedback_responses`" . getWhereSql($class_filter, $section_filter, $faculty_filter, $subject_filter);
        $global_avg = $conn->query($avg_query)->fetch_assoc();
        
        $global_p_avg = 0;
        if ($total_responses > 0) {
            $sum_p = 0;
            for ($i = 1; $i <= 15; $i++) {
                $sum_p += $global_avg['p' . $i];
            }
            $global_p_avg = round($sum_p / 15, 2);
        }
        
        // Overall Rating 10 Average
        $overall_avg_10 = 0;
        if ($total_responses > 0) {
            $res_ovr = $conn->query("SELECT AVG(overall_rating_10) as avg_10 FROM `feedback_responses`" . getWhereSql($class_filter, $section_filter, $faculty_filter, $subject_filter))->fetch_assoc();
            $overall_avg_10 = round($res_ovr['avg_10'], 1);
        }

        // Percentage satisfaction score
        $percentage_score = round(($global_p_avg / 5) * 100, 1);

        // Continue Learning rates
        $yes_rates = 0;
        if ($total_responses > 0) {
            $res_yes = $conn->query("SELECT COUNT(*) as count FROM `feedback_responses`" . getWhereSql($class_filter, $section_filter, $faculty_filter, $subject_filter, ["continue_learning = 'Yes'"]))->fetch_assoc();
            $yes_rates = round(($res_yes['count'] / $total_responses) * 100, 1);
        }

        // ----------------------------------------------------
        // FETCH DATA FOR CHARTS
        // ----------------------------------------------------
        
        // Chart 1: Average Rating per Faculty (15 parameters average)
        $faculty_chart_data = [];
        if ($total_responses > 0) {
            $f_query = "SELECT faculty_name, subject, 
                        AVG((p1+p2+p3+p4+p5+p6+p7+p8+p9+p10+p11+p12+p13+p14+p15)/15) as score
                        FROM `feedback_responses` " . getWhereSql($class_filter, $section_filter, $faculty_filter, $subject_filter) . "
                        GROUP BY faculty_name, subject
                        ORDER BY score DESC";
            $f_res = $conn->query($f_query);
            while ($frow = $f_res->fetch_assoc()) {
                $faculty_chart_data[] = [
                    'label' => $frow['faculty_name'] . ' (' . $frow['subject'] . ')',
                    'value' => round($frow['score'], 2)
                ];
            }
        }

        // Chart 2: Subject-Wise Performance
        $subject_chart_data = [];
        if ($total_responses > 0) {
            $s_query = "SELECT subject, AVG((p1+p2+p3+p4+p5+p6+p7+p8+p9+p10+p11+p12+p13+p14+p15)/15) as score
                        FROM `feedback_responses` " . getWhereSql($class_filter, $section_filter, $faculty_filter, $subject_filter) . " GROUP BY subject";
            $s_res = $conn->query($s_query);
            while ($srow = $s_res->fetch_assoc()) {
                $subject_chart_data[] = [
                    'label' => $srow['subject'],
                    'value' => round($srow['score'], 2)
                ];
            }
        }

        // Chart 3: Continue Learning Choice Distribution
        $continue_distribution = ['Yes' => 0, 'No' => 0, 'Maybe' => 0];
        if ($total_responses > 0) {
            $c_query = "SELECT continue_learning, COUNT(*) as count FROM `feedback_responses` " . getWhereSql($class_filter, $section_filter, $faculty_filter, $subject_filter) . " GROUP BY continue_learning";
            $c_res = $conn->query($c_query);
            while ($crow = $c_res->fetch_assoc()) {
                $continue_distribution[$crow['continue_learning']] = (int)$crow['count'];
            }
        }

        // Comparative Class Averages
        $class_averages_data = [];
        if ($total_responses > 0) {
            $cla_query = "SELECT class, AVG((p1+p2+p3+p4+p5+p6+p7+p8+p9+p10+p11+p12+p13+p14+p15)/15) as score, COUNT(*) as count 
                          FROM `feedback_responses` " . getWhereSql($class_filter, $section_filter, $faculty_filter, $subject_filter) . " GROUP BY class";
            $cla_res = $conn->query($cla_query);
            while ($clarow = $cla_res->fetch_assoc()) {
                $class_averages_data[] = [
                    'class' => $clarow['class'],
                    'score' => round($clarow['score'], 2),
                    'count' => $clarow['count']
                ];
            }
        }

        // Comparative Class-Section Breakdown
        $section_averages_data = [];
        if ($total_responses > 0) {
            $sec_avg_query = "SELECT CONCAT(class, ' - ', section) as group_name, AVG((p1+p2+p3+p4+p5+p6+p7+p8+p9+p10+p11+p12+p13+p14+p15)/15) as score 
                              FROM `feedback_responses` " . getWhereSql($class_filter, $section_filter, $faculty_filter, $subject_filter) . " GROUP BY class, section ORDER BY group_name ASC";
            $sec_avg_res = $conn->query($sec_avg_query);
            while ($secrow = $sec_avg_res->fetch_assoc()) {
                $section_averages_data[] = [
                    'group' => $secrow['group_name'],
                    'score' => round($secrow['score'], 2)
                ];
            }
        }

        // Chart 4: Breakdown of parameters (P1 to P15 averages)
        $param_labels = [
            "Punctuality", "Clarity", "Pace", "Doubt Resolution", "Encourages Qs", 
            "Engagement", "Illustrations", "Step-by-Step", "HW Discussion", "Tests Review",
            "Motivation", "Syllabus Progression", "Study Material", "Approachability", "Overall Effectiveness"
        ];
        $param_averages = [];
        if ($total_responses > 0) {
            for ($i = 1; $i <= 15; $i++) {
                $param_averages[] = round($global_avg['p' . $i], 2);
            }
        }

    ?>
        <div class="dashboard-container">
            
            <!-- Sidebar -->
            <aside class="sidebar">
                <div class="sidebar-title">Dashboard Sections</div>
                <button class="tab-btn active" onclick="switchTab('tab-overview', this)">
                    <i class="fa-solid fa-chart-line"></i> Overview & Charts
                </button>
                <button class="tab-btn" onclick="switchTab('tab-comparative', this)">
                    <i class="fa-solid fa-chart-bar"></i> Comparative Analytics
                </button>
                <button class="tab-btn" onclick="switchTab('tab-faculty', this)">
                    <i class="fa-solid fa-user-tie"></i> Faculty Performance
                </button>
                <button class="tab-btn" onclick="switchTab('tab-responses', this)">
                    <i class="fa-solid fa-list-ol"></i> Student Submissions
                </button>
                
                <div class="sidebar-title" style="margin-top: 2rem;">Export & Tools</div>
                <a href="dashboard.php?action=export&class_filter=<?php echo urlencode($class_filter); ?>&section_filter=<?php echo urlencode($section_filter); ?>&faculty_filter=<?php echo urlencode($faculty_filter); ?>&subject_filter=<?php echo urlencode($subject_filter); ?>" class="tab-btn" style="text-decoration: none; color: #a78bfa; border: 1px dashed rgba(167, 139, 250, 0.3);">
                    <i class="fa-solid fa-file-excel"></i> Export Excel (4 Sheets)
                </a>
            </aside>

            <!-- Main Panel -->
            <main>
                <!-- Global Filters Panel -->
                <div class="content-card" style="margin-bottom: 1.5rem; padding: 1.25rem;">
                    <form method="GET" action="dashboard.php" style="display: flex; gap: 1rem; align-items: flex-end; flex-wrap: wrap;">
                        <div class="input-group" style="margin-bottom: 0; flex: 1; min-width: 180px;">
                            <label for="class_filter" style="color: var(--text-secondary); font-size: 0.8rem;"><i class="fa-solid fa-graduation-cap"></i> Filter by Class</label>
                            <select name="class_filter" id="class_filter" class="input-control" style="padding: 0.5rem 1rem; font-size: 0.9rem;" onchange="this.form.submit()">
                                <option value="">All Classes</option>
                                <?php
                                $classes_list_res->data_seek(0);
                                while ($c_opt = $classes_list_res->fetch_assoc()) {
                                    $sel = ($class_filter === $c_opt['class']) ? 'selected' : '';
                                    echo "<option value='" . htmlspecialchars($c_opt['class']) . "' $sel>" . htmlspecialchars($c_opt['class']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="input-group" style="margin-bottom: 0; flex: 1; min-width: 180px;">
                            <label for="section_filter" style="color: var(--text-secondary); font-size: 0.8rem;"><i class="fa-solid fa-layer-group"></i> Filter by Section</label>
                            <select name="section_filter" id="section_filter" class="input-control" style="padding: 0.5rem 1rem; font-size: 0.9rem;" onchange="this.form.submit()">
                                <option value="">All Sections</option>
                                <?php
                                $sections_list_res->data_seek(0);
                                while ($s_opt = $sections_list_res->fetch_assoc()) {
                                    $sel = ($section_filter === $s_opt['section']) ? 'selected' : '';
                                    echo "<option value='" . htmlspecialchars($s_opt['section']) . "' $sel>" . htmlspecialchars($s_opt['section']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="input-group" style="margin-bottom: 0; flex: 1; min-width: 180px;">
                            <label for="subject_filter" style="color: var(--text-secondary); font-size: 0.8rem;"><i class="fa-solid fa-book-open"></i> Filter by Subject</label>
                            <select name="subject_filter" id="subject_filter" class="input-control" style="padding: 0.5rem 1rem; font-size: 0.9rem;" onchange="this.form.submit()">
                                <option value="">All Subjects</option>
                                <?php
                                $subject_list_res->data_seek(0);
                                while ($sub_opt = $subject_list_res->fetch_assoc()) {
                                    $sel = ($subject_filter === $sub_opt['subject']) ? 'selected' : '';
                                    echo "<option value='" . htmlspecialchars($sub_opt['subject']) . "' $sel>" . htmlspecialchars($sub_opt['subject']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="input-group" style="margin-bottom: 0; flex: 1; min-width: 180px;">
                            <label for="faculty_filter" style="color: var(--text-secondary); font-size: 0.8rem;"><i class="fa-solid fa-user-tie"></i> Filter by Faculty</label>
                            <select name="faculty_filter" id="faculty_filter" class="input-control" style="padding: 0.5rem 1rem; font-size: 0.9rem;" onchange="this.form.submit()">
                                <option value="">All Faculty</option>
                                <?php
                                $faculty_list_res->data_seek(0);
                                while ($f_opt = $faculty_list_res->fetch_assoc()) {
                                    $sel = ($faculty_filter === $f_opt['faculty_name']) ? 'selected' : '';
                                    echo "<option value='" . htmlspecialchars($f_opt['faculty_name']) . "' $sel>" . htmlspecialchars($f_opt['faculty_name']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div style="display: flex; gap: 0.5rem;">
                            <?php if (!empty($class_filter) || !empty($section_filter) || !empty($faculty_filter) || !empty($subject_filter)): ?>
                                <a href="dashboard.php" class="btn-sm btn-sm-secondary" style="padding: 0.65rem 1rem; display: inline-flex; align-items: center; justify-content: center; height: 38px; text-decoration: none;">
                                    <i class="fa-solid fa-filter-circle-xmark"></i> Clear
                                </a>
                            <?php endif; ?>
                            <button type="submit" class="btn-sm btn-sm-primary" style="padding: 0.65rem 1.25rem; display: inline-flex; align-items: center; justify-content: center; height: 38px; border: none; border-radius: 6px;">
                                <i class="fa-solid fa-filter"></i> Apply
                            </button>
                        </div>
                    </form>
                </div>

                <!-- METRICS GRID -->
                <div class="metrics-grid">
                    <div class="metric-card">
                        <i class="fa-solid fa-users"></i>
                        <div>
                            <div class="metric-label">Total Submissions</div>
                            <div class="metric-value"><?php echo $total_responses; ?></div>
                        </div>
                        <div class="metric-change" style="color: var(--success);">
                            <i class="fa-solid fa-circle-check"></i> Live submissions
                        </div>
                    </div>

                    <div class="metric-card">
                        <i class="fa-solid fa-star"></i>
                        <div>
                            <div class="metric-label">Global Averages</div>
                            <div class="metric-value"><?php echo $global_p_avg; ?> <span style="font-size: 1rem; color: var(--text-secondary);">/5</span></div>
                        </div>
                        <div class="metric-change" style="color: var(--accent-pink);">
                            <i class="fa-solid fa-gauge-high"></i> Overall delivery
                        </div>
                    </div>

                    <div class="metric-card">
                        <i class="fa-solid fa-percent"></i>
                        <div>
                            <div class="metric-label">Percentage Score</div>
                            <div class="metric-value"><?php echo $percentage_score; ?><span style="font-size: 1rem; color: var(--text-secondary);">%</span></div>
                        </div>
                        <div class="metric-change" style="color: var(--success);">
                            <i class="fa-solid fa-arrow-trend-up"></i> Calculated score
                        </div>
                    </div>

                    <div class="metric-card">
                        <i class="fa-solid fa-face-smile"></i>
                        <div>
                            <div class="metric-label">Retention Index</div>
                            <div class="metric-value"><?php echo $yes_rates; ?><span style="font-size: 1rem; color: var(--text-secondary);">%</span></div>
                        </div>
                        <div class="metric-change" style="color: var(--star-color);">
                            <i class="fa-solid fa-heart"></i> Continue rate
                        </div>
                    </div>
                </div>

                <!-- TAB 1: OVERVIEW & CHARTS -->
                <div id="tab-overview" class="tab-content">
                    <div class="charts-grid">
                        <div class="chart-card">
                            <div class="chart-header">
                                <h3 class="chart-title">Faculty Overall Ratings Comparison</h3>
                                <span class="badge badge-info">1-5 Rating</span>
                            </div>
                            <div class="chart-wrapper">
                                <canvas id="chartFacultyRatings"></canvas>
                            </div>
                        </div>

                        <div class="chart-card">
                            <div class="chart-header">
                                <h3 class="chart-title">Continue Learning Distribution</h3>
                                <span class="badge badge-success">Retention</span>
                            </div>
                            <div class="chart-wrapper">
                                <canvas id="chartContinueLearning"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="charts-row-2">
                        <div class="chart-card">
                            <div class="chart-header">
                                <h3 class="chart-title">Subject-Wise Performance Averages</h3>
                                <span class="badge badge-warning">Aggregate Score</span>
                            </div>
                            <div class="chart-wrapper">
                                <canvas id="chartSubjectPerformance"></canvas>
                            </div>
                        </div>

                        <div class="chart-card">
                            <div class="chart-header">
                                <h3 class="chart-title">Curriculum Dimension Performance (P1-P15)</h3>
                                <span class="badge badge-info">Parameter Radar</span>
                            </div>
                            <div class="chart-wrapper">
                                <canvas id="chartParameterRadar"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 4: COMPARATIVE ANALYTICS -->
                <div id="tab-comparative" class="tab-content" style="display: none;">
                    
                    <!-- Class & Section Performance Visualizer -->
                    <div class="charts-row-2" style="margin-bottom: 2rem;">
                        <div class="chart-card">
                            <div class="chart-header">
                                <h3 class="chart-title">Class-Wise Average Satisfaction</h3>
                                <span class="badge badge-info">Comparison</span>
                            </div>
                            <div class="chart-wrapper">
                                <canvas id="chartClassAverages"></canvas>
                            </div>
                        </div>

                        <div class="chart-card">
                            <div class="chart-header">
                                <h3 class="chart-title">Class-Section Breakdown</h3>
                                <span class="badge badge-warning">Granular view</span>
                            </div>
                            <div class="chart-wrapper">
                                <canvas id="chartSectionBreakdowns"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Same Subject Faculty Comparison Tool -->
                    <div class="content-card">
                        <div class="content-header">
                            <div>
                                <h2 class="font-outfit" style="font-size: 1.3rem;"><i class="fa-solid fa-arrows-left-right-to-line"></i> Same-Subject Faculty Comparison Matrix</h2>
                                <p style="font-size: 0.85rem; color: var(--text-secondary);">Select a subject to compare ratings, parameter by parameter, across all teaching faculty.</p>
                            </div>
                            <div class="table-search-row" style="max-width: 250px; margin-left: auto;">
                                <select id="compare-subject-select" class="input-control" style="padding: 0.5rem 1rem; font-size: 0.9rem;" onchange="loadSubjectComparison(this.value)">
                                    <option value="" disabled selected>Select a Subject</option>
                                    <option value="Physics">Physics</option>
                                    <option value="Chemistry">Chemistry</option>
                                    <option value="Mathematics">Mathematics</option>
                                    <option value="Biology">Biology</option>
                                </select>
                            </div>
                        </div>

                        <!-- Comparative visual chart -->
                        <div id="subject-compare-chart-card" class="chart-card" style="display: none; margin-bottom: 1.5rem; border-color: rgba(255,255,255,0.03); background: rgba(255,255,255,0.01);">
                            <div class="chart-wrapper" style="min-height: 250px;">
                                <canvas id="chartSubjectFacultyCompare"></canvas>
                            </div>
                        </div>

                        <!-- Comparative Matrix Table -->
                        <div id="subject-compare-matrix-view" style="display: none;">
                            <div class="table-wrapper">
                                <table id="comparison-matrix-table">
                                    <thead>
                                        <tr id="comparison-matrix-headers">
                                            <!-- Columns will be populated dynamically -->
                                        </tr>
                                    </thead>
                                    <tbody id="comparison-matrix-rows">
                                        <!-- Rows will be populated dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="subject-compare-placeholder" style="text-align: center; color: var(--text-muted); padding: 3rem 1rem;">
                            <i class="fa-solid fa-arrow-right-arrow-left" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                            <p>Choose a subject from the dropdown above to display side-by-side comparative diagnostics.</p>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: FACULTY LIST & ANALYSIS -->
                <div id="tab-faculty" class="tab-content" style="display: none;">
                    <div class="content-card">
                        <div class="content-header">
                            <div>
                                <h2 class="font-outfit" style="font-size: 1.3rem;">Faculty Performance Scorecard</h2>
                                <p style="font-size: 0.85rem; color: var(--text-secondary);">Click "Analyze" to edit administrative notes and view student suggestions.</p>
                            </div>
                        </div>

                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Faculty Name</th>
                                        <th>Subject</th>
                                        <th>Total Reviews</th>
                                        <th>Average Rating</th>
                                        <th>Percentage Score</th>
                                        <th>Academic Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Query average score per faculty along with review completion status
                                    $where_clauses = [];
                                    if (!empty($class_filter)) {
                                        $where_clauses[] = "f.class = '" . $conn->real_escape_string($class_filter) . "'";
                                    }
                                    if (!empty($section_filter)) {
                                        $where_clauses[] = "f.section = '" . $conn->real_escape_string($section_filter) . "'";
                                    }
                                    if (!empty($faculty_filter)) {
                                        $where_clauses[] = "f.faculty_name = '" . $conn->real_escape_string($faculty_filter) . "'";
                                    }
                                    if (!empty($subject_filter)) {
                                        $where_clauses[] = "f.subject = '" . $conn->real_escape_string($subject_filter) . "'";
                                    }
                                    $where_sql = "";
                                    if (count($where_clauses) > 0) {
                                        $where_sql = " WHERE " . implode(" AND ", $where_clauses);
                                    }

                                    $fac_q = "SELECT f.faculty_name, f.subject, COUNT(f.id) as total_reviews, 
                                              AVG((f.p1+f.p2+f.p3+f.p4+f.p5+f.p6+f.p7+f.p8+f.p9+f.p10+f.p11+f.p12+f.p13+f.p14+f.p15)/15) as avg_rating,
                                              r.review_date
                                              FROM `feedback_responses` f
                                              LEFT JOIN `faculty_reviews` r ON f.faculty_name = r.faculty_name AND f.subject = r.subject
                                              $where_sql
                                              GROUP BY f.faculty_name, f.subject
                                              ORDER BY avg_rating DESC";
                                    $fac_res = $conn->query($fac_q);
                                    if ($fac_res && $fac_res->num_rows > 0) {
                                        while ($frow = $fac_res->fetch_assoc()) {
                                            $score_raw = round($frow['avg_rating'], 2);
                                            $pct = round(($score_raw / 5) * 100, 1);
                                            
                                            $score_class = 'score-mid';
                                            if ($score_raw >= 4.0) $score_class = 'score-high';
                                            else if ($score_raw < 3.0) $score_class = 'score-low';

                                            $status_badge = '<span class="badge badge-warning"><i class="fa-solid fa-clock"></i> Pending Review</span>';
                                            if (!empty($frow['review_date'])) {
                                                $status_badge = '<span class="badge badge-success"><i class="fa-solid fa-circle-check"></i> Reviewed on ' . date('d-M-y', strtotime($frow['review_date'])) . '</span>';
                                            }

                                            echo '
                                            <tr>
                                                <td><strong>' . htmlspecialchars($frow['faculty_name']) . '</strong></td>
                                                <td><span class="badge badge-info">' . htmlspecialchars($frow['subject']) . '</span></td>
                                                <td>' . $frow['total_reviews'] . ' reviews</td>
                                                <td>
                                                    <span class="score-pill ' . $score_class . '">' . $score_raw . ' / 5</span>
                                                </td>
                                                <td>' . $pct . '%</td>
                                                <td>' . $status_badge . '</td>
                                                <td>
                                                    <button class="btn-sm btn-sm-primary" onclick="openFacultyPanel(\'' . urlencode($frow['faculty_name']) . '\', \'' . urlencode($frow['subject']) . '\')">
                                                        <i class="fa-solid fa-chart-pie"></i> Analyze
                                                    </button>
                                                </td>
                                            </tr>';
                                        }
                                    } else {
                                        echo '<tr><td colspan="7" style="text-align: center; color: var(--text-secondary);">No responses recorded yet.</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: STUDENT SUBMISSIONS TABLE -->
                <div id="tab-responses" class="tab-content" style="display: none;">
                    <div class="content-card">
                        <div class="content-header">
                            <div>
                                <h2 class="font-outfit" style="font-size: 1.3rem;">Raw Student Responses</h2>
                                <p style="font-size: 0.85rem; color: var(--text-secondary);">Full database scroll containing student ratings, open-ended answers, and dates.</p>
                            </div>
                            <div style="display:flex; gap:0.5rem;">
                                <input type="text" id="raw-search" class="input-control" placeholder="Search by name, class..." onkeyup="filterRawTable()" style="padding: 0.5rem 1rem; font-size:0.85rem;">
                            </div>
                        </div>

                        <div class="table-wrapper">
                            <table id="raw-feedback-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Student</th>
                                        <th>Class/Sec</th>
                                        <th>Subject</th>
                                        <th>Faculty</th>
                                        <th>Avg Rating</th>
                                        <th>Overall Rating</th>
                                        <th>Continue?</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $raw_q = "SELECT *, (p1+p2+p3+p4+p5+p6+p7+p8+p9+p10+p11+p12+p13+p14+p15)/15 as avg_rating FROM `feedback_responses`" . getWhereSql($class_filter, $section_filter, $faculty_filter, $subject_filter) . " ORDER BY created_at DESC";
                                    $raw_res = $conn->query($raw_q);
                                    if ($raw_res && $raw_res->num_rows > 0) {
                                        while ($rrow = $raw_res->fetch_assoc()) {
                                            $st_name = !empty($rrow['student_name']) ? htmlspecialchars($rrow['student_name']) : 'Anonymous';
                                            $score_raw = round($rrow['avg_rating'], 2);
                                            
                                            $score_class = 'score-mid';
                                            if ($score_raw >= 4.0) $score_class = 'score-high';
                                            else if ($score_raw < 3.0) $score_class = 'score-low';

                                            $c_learning = htmlspecialchars($rrow['continue_learning']);
                                            $c_class = 'badge-warning';
                                            if ($c_learning === 'Yes') $c_class = 'badge-success';
                                            else if ($c_learning === 'No') $c_class = 'badge-error';

                                            echo '
                                            <tr>
                                                <td>' . date('d-M-Y', strtotime($rrow['feedback_date'])) . '</td>
                                                <td>' . $st_name . ' <span style="font-size:0.75rem; color:var(--text-muted); block">' . htmlspecialchars($rrow['roll_number']) . '</span></td>
                                                <td>' . htmlspecialchars($rrow['class']) . ' (' . htmlspecialchars($rrow['section']) . ')</td>
                                                <td>' . htmlspecialchars($rrow['subject']) . '</td>
                                                <td><strong>' . htmlspecialchars($rrow['faculty_name']) . '</strong></td>
                                                <td><span class="score-pill ' . $score_class . '">' . $score_raw . ' / 5</span></td>
                                                <td><strong>' . $rrow['overall_rating_10'] . ' / 10</strong></td>
                                                <td><span class="badge ' . $c_class . '">' . $c_learning . '</span></td>
                                            </tr>';
                                        }
                                    } else {
                                        echo '<tr><td colspan="8" style="text-align: center; color: var(--text-secondary);">No feedback responses found.</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </main>
        </div>

        <!-- DETAILED SLIDE-IN ACADEMIC PANEL -->
        <div id="faculty-panel" class="detail-panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title" id="panel-faculty-name">Faculty Name</h3>
                    <div class="panel-subtitle" id="panel-faculty-subject">Subject</div>
                </div>
                <button class="panel-close" onclick="closeFacultyPanel()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <div class="panel-body">
                
                <!-- Performance Statistics -->
                <div class="panel-section-title">Quantitative Summary</div>
                <div class="stat-grid-3">
                    <div class="stat-box">
                        <div class="stat-lbl">Total Reviews</div>
                        <div class="stat-val" id="panel-total-reviews">0</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-lbl">Average Score</div>
                        <div class="stat-val" id="panel-average-rating">0.0 / 5</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-lbl">Percentage Score</div>
                        <div class="stat-val" id="panel-percentage-score">0%</div>
                    </div>
                </div>

                <!-- Performance by Section -->
                <div class="panel-section-title">Performance by Class & Section</div>
                <div id="panel-sections-table-container"></div>

                <!-- Parameter breakdowns list -->
                <div class="panel-section-title">Feedback Parameter Breakdown</div>
                <div style="background: rgba(255,255,255,0.01); border: 1px solid rgba(255,255,255,0.04); border-radius:10px; padding: 1rem; margin-bottom:1.5rem; font-size:0.85rem;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:0.5rem;">
                        <span style="color:var(--text-secondary);">Subject Q1: <span id="panel-q1-desc" style="font-size:0.8rem; color:var(--text-muted);"></span></span>
                        <strong id="panel-avg-sq1">0.0 / 5</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:0.5rem;">
                        <span style="color:var(--text-secondary);">Subject Q2: <span id="panel-q2-desc" style="font-size:0.8rem; color:var(--text-muted);"></span></span>
                        <strong id="panel-avg-sq2">0.0 / 5</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; border-top:1px solid rgba(255,255,255,0.05); padding-top:0.5rem;">
                        <span style="color:var(--text-secondary);">Overall Student Satisfaction (1-10):</span>
                        <strong id="panel-avg-overall">0.0 / 10</strong>
                    </div>
                </div>

                <!-- EDITABLE ACADEMIC REVIEW (INTERNAL USE) -->
                <div class="panel-section-title" style="color:var(--accent-purple);"><i class="fa-solid fa-graduation-cap"></i> For Academic Analysis (Internal Use)</div>
                <form id="academic-review-form" onsubmit="saveAcademicReview(event)">
                    <input type="hidden" name="faculty_name" id="review-form-faculty-name">
                    <input type="hidden" name="subject" id="review-form-subject">

                    <div class="input-group">
                        <label for="review-strengths">Strengths Identified</label>
                        <textarea id="review-strengths" name="strengths_identified" class="input-control" style="min-height:80px; font-size:0.85rem;" placeholder="Mention primary positive highlights from students..."></textarea>
                    </div>

                    <div class="input-group">
                        <label for="review-areas">Areas for Improvement</label>
                        <textarea id="review-areas" name="areas_for_improvement" class="input-control" style="min-height:80px; font-size:0.85rem;" placeholder="Mention fields that require teaching revisions..."></textarea>
                    </div>

                    <div class="input-group">
                        <label for="review-action">Action Taken / Notes</label>
                        <textarea id="review-action" name="action_taken" class="input-control" style="min-height:80px; font-size:0.85rem;" placeholder="Remediation steps, counseling dates or scheduled faculty improvements..."></textarea>
                    </div>

                    <div class="input-group">
                        <label for="review-date">Review Date</label>
                        <input type="date" id="review-date" name="review_date" class="input-control" style="font-size:0.85rem;">
                    </div>

                    <button type="submit" class="btn btn-sm btn-sm-primary" style="width:100%; padding:0.75rem; font-size:0.9rem;">
                        Save Academic Analysis <i class="fa-solid fa-save"></i>
                    </button>
                </form>

                <!-- Student Comments/Suggestions list -->
                <div class="panel-section-title">Student Open-Ended Feedback</div>
                <div id="student-comments-container">
                    <!-- Comments will load dynamically here -->
                </div>

            </div>
        </div>

    <?php endif; ?>

    <footer>
        <p style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; flex-wrap: wrap;">
            &copy; <?php echo date('Y'); ?> FacultyFeedback System: Developed by Chronosphere Robogen Ltd
            <img src="chronosphere_logo.png" alt="Chronosphere Logo" style="height: 22px; width: auto; background: #ffffff; padding: 2px 6px; border-radius: 4px; object-fit: contain; vertical-align: middle;">
        </p>
    </footer>

    <!-- Toast message -->
    <div id="toast" class="toast">
        <i id="toast-icon" class="fa-solid"></i>
        <span id="toast-msg"></span>
    </div>

    <!-- SCRIPT FOR CHARTS AND PANEL CONTROLS -->
    <script>
        // Global Filter State from PHP
        const classFilter = <?php echo json_encode($class_filter); ?>;
        const sectionFilter = <?php echo json_encode($section_filter); ?>;
        const facultyFilter = <?php echo json_encode($faculty_filter); ?>;
        const subjectFilter = <?php echo json_encode($subject_filter); ?>;

        // Intercept Chart creation to store all chart instances globally
        const originalChart = Chart;
        window.charts = [];
        window.Chart = function(ctx, config) {
            const chartInstance = new originalChart(ctx, config);
            window.charts.push(chartInstance);
            return chartInstance;
        };
        // Copy static methods/properties from Chart to the wrapper
        Object.assign(window.Chart, originalChart);
        window.Chart.prototype = originalChart.prototype;

        function applyThemeToCharts(isLight) {
            const gridColor = isLight ? 'rgba(0, 0, 0, 0.05)' : 'rgba(255, 255, 255, 0.05)';
            const textColor = isLight ? '#4b5563' : '#9ca3af';
            
            if (window.charts && window.charts.length > 0) {
                window.charts.forEach(chart => {
                    if (chart.options.scales) {
                        if (chart.options.scales.x) {
                            if (chart.options.scales.x.grid) chart.options.scales.x.grid.color = gridColor;
                            if (chart.options.scales.x.ticks) chart.options.scales.x.ticks.color = textColor;
                        }
                        if (chart.options.scales.y) {
                            if (chart.options.scales.y.grid) chart.options.scales.y.grid.color = gridColor;
                            if (chart.options.scales.y.ticks) chart.options.scales.y.ticks.color = textColor;
                        }
                        if (chart.options.scales.r) { // for radar chart
                            if (chart.options.scales.r.grid) chart.options.scales.r.grid.color = gridColor;
                            if (chart.options.scales.r.angleLines) chart.options.scales.r.angleLines.color = gridColor;
                            if (chart.options.scales.r.pointLabels) chart.options.scales.r.pointLabels.color = textColor;
                            if (chart.options.scales.r.ticks) chart.options.scales.r.ticks.color = textColor;
                        }
                    }
                    chart.update();
                });
            }
        }

        function toggleTheme(theme) {
            if (theme === 'light') {
                document.documentElement.classList.add('light-theme');
                document.body.classList.add('light-theme');
                applyThemeToCharts(true);
            } else {
                document.documentElement.classList.remove('light-theme');
                document.body.classList.remove('light-theme');
                applyThemeToCharts(false);
            }
            localStorage.setItem('theme', theme);
            const selectEl = document.getElementById('theme-select');
            if (selectEl) selectEl.value = theme;
        }

        // Apply theme on load
        const savedThemeOnLoad = localStorage.getItem('theme') || 'dark';
        setTimeout(() => {
            toggleTheme(savedThemeOnLoad);
        }, 100);

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const icon = document.getElementById('toast-icon');
            const msg = document.getElementById('toast-msg');

            toast.className = 'toast';
            toast.classList.add(type);
            
            if (type === 'success') icon.className = 'fa-solid fa-circle-check';
            else icon.className = 'fa-solid fa-triangle-exclamation';

            msg.innerText = message;
            toast.classList.add('show');

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Tab Switcher
        function switchTab(tabId, btn) {
            document.querySelectorAll('.tab-content').forEach(c => c.style.display = 'none');
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            
            document.getElementById(tabId).style.display = 'block';
            btn.classList.add('active');
        }

        // Filter Raw Data Table
        function filterRawTable() {
            const input = document.getElementById('raw-search');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('raw-feedback-table');
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                let show = false;
                const td = tr[i].getElementsByTagName('td');
                for (let j = 0; j < td.length; j++) {
                    if (td[j] && td[j].innerText.toLowerCase().indexOf(filter) > -1) {
                        show = true;
                        break;
                    }
                }
                tr[i].style.display = show ? "" : "none";
            }
        }

        // Open detailed faculty panel
        function openFacultyPanel(facultyNameEncoded, subjectEncoded) {
            const facultyName = decodeURIComponent(facultyNameEncoded);
            const subject = decodeURIComponent(subjectEncoded);

            // Fetch data via AJAX
            fetch(`dashboard.php?action=get_faculty_details&faculty_name=${facultyNameEncoded}&subject=${subjectEncoded}&class_filter=${encodeURIComponent(classFilter)}&section_filter=${encodeURIComponent(sectionFilter)}`)
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    // Populate Faculty Header
                    document.getElementById('panel-faculty-name').innerText = facultyName;
                    document.getElementById('panel-faculty-subject').innerText = subject;
                    
                    // Set hidden inputs
                    document.getElementById('review-form-faculty-name').value = facultyName;
                    document.getElementById('review-form-subject').value = subject;

                    // Populate Statistics
                    const score = parseFloat(data.averages.p1 ? Object.values(data.averages).slice(0, 15).reduce((a,b)=>parseFloat(a)+parseFloat(b), 0)/15 : 0).toFixed(2);
                    const pct = parseFloat((score / 5) * 100).toFixed(1);
                    document.getElementById('panel-total-reviews').innerText = data.averages.total_reviews;
                    document.getElementById('panel-average-rating').innerText = `${score} / 5`;
                    document.getElementById('panel-percentage-score').innerText = `${pct}%`;

                    // Populate Subject Specifics
                    let q1Desc = "", q2Desc = "";
                    if (subject === 'Physics') {
                        q1Desc = "Numerical Problem Solving";
                        q2Desc = "Real-life applications Connection";
                    } else if (subject === 'Chemistry') {
                        q1Desc = "Mechanisms clarity";
                        q2Desc = "Numerical/Conceptual Balance";
                    } else if (subject === 'Mathematics') {
                        q1Desc = "Multiple methods taught";
                        q2Desc = "Practice questions discussed";
                    } else if (subject === 'Biology') {
                        q1Desc = "Diagrammatic explanations";
                        q2Desc = "NCERT concepts highlights";
                    }

                    document.getElementById('panel-q1-desc').innerText = `(${q1Desc})`;
                    document.getElementById('panel-q2-desc').innerText = `(${q2Desc})`;
                    document.getElementById('panel-avg-sq1').innerText = parseFloat(data.averages.sq1 || 0).toFixed(1) + " / 5";
                    document.getElementById('panel-avg-sq2').innerText = parseFloat(data.averages.sq2 || 0).toFixed(1) + " / 5";
                    document.getElementById('panel-avg-overall').innerText = parseFloat(data.averages.overall || 0).toFixed(1) + " / 10";

                    // Populate Section-Wise Breakdown Table
                    const sectionsTableContainer = document.getElementById('panel-sections-table-container');
                    let sectionsHtml = `
                        <div class="table-wrapper" style="margin-bottom: 1.5rem;">
                            <table style="font-size:0.8rem; margin: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Class/Sec</th>
                                        <th style="text-align:center;">Reviews</th>
                                        <th style="text-align:center;">Avg (/5)</th>
                                        <th style="text-align:center;">Ovr (/10)</th>
                                        <th style="text-align:center;">Ret %</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;
                    
                    if (data.sections_breakdown && data.sections_breakdown.length > 0) {
                        data.sections_breakdown.forEach(sec => {
                            const avgVal = parseFloat(sec.avg_rating);
                            const pillClass = avgVal >= 4.0 ? "score-high" : (avgVal < 3.0 ? "score-low" : "score-mid");
                            
                            sectionsHtml += `
                                <tr>
                                    <td><strong>${sec.class} - ${sec.section}</strong></td>
                                    <td style="text-align:center;">${sec.total_reviews}</td>
                                    <td style="text-align:center;"><span class="score-pill ${pillClass}" style="padding: 0.15rem 0.35rem; font-size: 0.75rem;">${avgVal.toFixed(2)}</span></td>
                                    <td style="text-align:center;"><strong>${sec.overall_avg}/10</strong></td>
                                    <td style="text-align:center;">${sec.retention_pct}%</td>
                                </tr>
                            `;
                        });
                    } else {
                        sectionsHtml += `<tr><td colspan="5" style="text-align:center; color:var(--text-muted); padding:0.75rem;">No records.</td></tr>`;
                    }
                    
                    sectionsHtml += `
                                </tbody>
                            </table>
                        </div>
                    `;
                    sectionsTableContainer.innerHTML = sectionsHtml;

                    // Populate Admin Reviews Form
                    document.getElementById('review-strengths').value = data.review.strengths_identified || "";
                    document.getElementById('review-areas').value = data.review.areas_for_improvement || "";
                    document.getElementById('review-action').value = data.review.action_taken || "";
                    document.getElementById('review-date').value = data.review.review_date || "";

                    // Populate Comments
                    const commentsContainer = document.getElementById('student-comments-container');
                    commentsContainer.innerHTML = "";
                    if (data.comments.length > 0) {
                        data.comments.forEach(comment => {
                            const dateStr = new Date(comment.feedback_date).toLocaleDateString('en-US', {day:'numeric', month:'short', year:'numeric'});
                            let commentHtml = `
                                <div class="comment-card">
                                    <div class="comment-meta">
                                        <span>${comment.class} (${comment.section}) | Date: ${dateStr}</span>
                                        <strong style="color:var(--star-color);"><i class="fa-solid fa-star"></i> ${comment.overall_rating_10}/10</strong>
                                    </div>
                            `;

                            if (comment.like_most) {
                                commentHtml += `
                                    <div class="comment-part">
                                        <div class="comment-lbl">What is liked:</div>
                                        <div class="comment-txt">${comment.like_most}</div>
                                    </div>
                                `;
                            }
                            if (comment.needs_improvement) {
                                commentHtml += `
                                    <div class="comment-part">
                                        <div class="comment-lbl" style="color:#fca5a5;">Area for improvement:</div>
                                        <div class="comment-txt">${comment.needs_improvement}</div>
                                    </div>
                                `;
                            }
                            if (comment.difficult_topic) {
                                commentHtml += `
                                    <div class="comment-part">
                                        <div class="comment-lbl">Difficult Topic:</div>
                                        <div class="comment-txt">${comment.difficult_topic}</div>
                                    </div>
                                `;
                            }
                            if (comment.suggestions) {
                                commentHtml += `
                                    <div class="comment-part">
                                        <div class="comment-lbl">Suggestion:</div>
                                        <div class="comment-txt">${comment.suggestions}</div>
                                    </div>
                                `;
                            }
                            if (comment.methodology_changes) {
                                commentHtml += `
                                    <div class="comment-part">
                                        <div class="comment-lbl">Methodology changes:</div>
                                        <div class="comment-txt">${comment.methodology_changes}</div>
                                    </div>
                                `;
                            }

                            commentHtml += `</div>`;
                            commentsContainer.innerHTML += commentHtml;
                        });
                    } else {
                        commentsContainer.innerHTML = "<div style='text-align:center; font-size:0.85rem; color:var(--text-muted); padding:1rem;'>No text comments logged.</div>";
                    }

                    // Open Panel
                    document.getElementById('faculty-panel').classList.add('open');
                } else {
                    showToast('Failed to load faculty details: ' + data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                showToast('Error communication with backend server.', 'error');
            });
        }

        function closeFacultyPanel() {
            document.getElementById('faculty-panel').classList.remove('open');
        }

        // Save Academic Review AJAX submission
        function saveAcademicReview(event) {
            event.preventDefault();
            const form = document.getElementById('academic-review-form');
            const formData = new FormData(form);

            fetch('dashboard.php?action=save_review', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast(data.message, 'success');
                    closeFacultyPanel();
                    // Reload window in 1 second to update reviews complete badge status
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showToast('Error saving: ' + data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                showToast('Network error, please try again.', 'error');
            });
        }

        // ----------------------------------------------------
        // CHARTS DEFINITION (Runs only if logged in and data exists)
        // ----------------------------------------------------
        <?php if ($is_authenticated && $total_responses > 0): ?>
            
            // Faculty Comparison Chart
            const ctxFaculty = document.getElementById('chartFacultyRatings').getContext('2d');
            new Chart(ctxFaculty, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode(array_column($faculty_chart_data, 'label')); ?>,
                    datasets: [{
                        label: 'Average Score',
                        data: <?php echo json_encode(array_column($faculty_chart_data, 'value')); ?>,
                        backgroundColor: 'rgba(124, 58, 237, 0.65)',
                        borderColor: 'rgba(124, 58, 237, 1)',
                        borderWidth: 1,
                        borderRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 5,
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#9ca3af' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#9ca3af', font: { size: 10 } }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });

            // Retention (Continue learning) Chart
            const ctxContinue = document.getElementById('chartContinueLearning').getContext('2d');
            new Chart(ctxContinue, {
                type: 'doughnut',
                data: {
                    labels: ['Yes', 'No', 'Maybe'],
                    datasets: [{
                        data: [
                            <?php echo $continue_distribution['Yes']; ?>,
                            <?php echo $continue_distribution['No']; ?>,
                            <?php echo $continue_distribution['Maybe']; ?>
                        ],
                        backgroundColor: [
                            '#10b981', // green
                            '#ef4444', // red
                            '#f59e0b'  // amber
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: '#9ca3af', padding: 15 }
                        }
                    },
                    cutout: '70%'
                }
            });

            // Subject Performance Chart
            const ctxSubject = document.getElementById('chartSubjectPerformance').getContext('2d');
            new Chart(ctxSubject, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode(array_column($subject_chart_data, 'label')); ?>,
                    datasets: [{
                        data: <?php echo json_encode(array_column($subject_chart_data, 'value')); ?>,
                        backgroundColor: [
                            'rgba(239, 68, 68, 0.6)',   // Physics
                            'rgba(16, 185, 129, 0.6)',  // Chemistry
                            'rgba(59, 130, 246, 0.6)',  // Math
                            'rgba(245, 158, 11, 0.6)'   // Biology
                        ],
                        borderColor: [
                            '#ef4444', '#10b981', '#3b82f6', '#f59e0b'
                        ],
                        borderWidth: 1,
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 5,
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#9ca3af' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#9ca3af' }
                        }
                    },
                    plugins: { legend: { display: false } }
                }
            });

            // Radar Chart for Core Parameters (P1-P15)
            const ctxRadar = document.getElementById('chartParameterRadar').getContext('2d');
            new Chart(ctxRadar, {
                type: 'radar',
                data: {
                    labels: <?php echo json_encode($param_labels); ?>,
                    datasets: [{
                        label: 'Average Score',
                        data: <?php echo json_encode($param_averages); ?>,
                        backgroundColor: 'rgba(217, 70, 239, 0.15)',
                        borderColor: 'rgba(217, 70, 239, 0.8)',
                        pointBackgroundColor: 'rgba(217, 70, 239, 1)',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        r: {
                            grid: { color: 'rgba(255, 255, 255, 0.08)' },
                            angleLines: { color: 'rgba(255, 255, 255, 0.08)' },
                            pointLabels: { color: '#9ca3af', font: { size: 9 } },
                            ticks: { display: false },
                            suggestedMin: 0,
                            suggestedMax: 5
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });

            // Class Averages Chart
            const ctxClass = document.getElementById('chartClassAverages').getContext('2d');
            new Chart(ctxClass, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode(array_column($class_averages_data, 'class')); ?>,
                    datasets: [{
                        label: 'Average Score',
                        data: <?php echo json_encode(array_column($class_averages_data, 'score')); ?>,
                        backgroundColor: 'rgba(59, 130, 246, 0.65)',
                        borderColor: '#3b82f6',
                        borderWidth: 1,
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 5,
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#9ca3af' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#9ca3af' }
                        }
                    },
                    plugins: { legend: { display: false } }
                }
            });

            // Section Averages Chart
            const ctxSection = document.getElementById('chartSectionBreakdowns').getContext('2d');
            new Chart(ctxSection, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode(array_column($section_averages_data, 'group')); ?>,
                    datasets: [{
                        label: 'Average Score',
                        data: <?php echo json_encode(array_column($section_averages_data, 'score')); ?>,
                        backgroundColor: 'rgba(217, 70, 239, 0.65)',
                        borderColor: '#d946ef',
                        borderWidth: 1,
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 5,
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#9ca3af' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#9ca3af', font: { size: 9 } }
                        }
                    },
                    plugins: { legend: { display: false } }
                }
            });

            // --- Comparative Subject Comparison Script ---
            let compareChartInstance = null;

            window.loadSubjectComparison = function(subject) {
                const placeholder = document.getElementById('subject-compare-placeholder');
                const chartCard = document.getElementById('subject-compare-chart-card');
                const matrixView = document.getElementById('subject-compare-matrix-view');
                const headersRow = document.getElementById('comparison-matrix-headers');
                const rowsContainer = document.getElementById('comparison-matrix-rows');

                placeholder.style.display = 'block';
                placeholder.innerHTML = `<div class="status-container"><div class="status-icon loading" style="margin: auto;"></div><p style="margin-top:1rem; color:var(--text-secondary);">Loading comparison data...</p></div>`;
                chartCard.style.display = 'none';
                matrixView.style.display = 'none';

                fetch(`dashboard.php?action=get_subject_comparison&subject=${encodeURIComponent(subject)}&class_filter=${encodeURIComponent(classFilter)}&section_filter=${encodeURIComponent(sectionFilter)}&faculty_filter=${encodeURIComponent(facultyFilter)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        if (data.faculties.length === 0) {
                            placeholder.innerHTML = `<div class="status-container"><i class="fa-solid fa-circle-exclamation" style="font-size:3rem; opacity:0.3; margin-bottom:1rem; color:var(--error);"></i><p>No feedback records found for ${subject}.</p></div>`;
                            return;
                        }

                        placeholder.style.display = 'none';
                        chartCard.style.display = 'block';
                        matrixView.style.display = 'block';

                        // 1. Build Headers
                        let headerHtml = `<th style="width: 40px;">S.No</th><th>Feedback Parameter</th>`;
                        data.faculties.forEach(fac => {
                            headerHtml += `<th style="text-align:center;">${fac}</th>`;
                        });
                        headersRow.innerHTML = headerHtml;

                        // 2. Build Matrix Table Rows
                        let rowsHtml = "";
                        
                        const fullParamsList = {...data.params_list};
                        if (subject === 'Physics') {
                            fullParamsList[16] = "Numerical problem-solving is explained effectively.";
                            fullParamsList[17] = "Concepts are connected with real-life applications.";
                        } else if (subject === 'Chemistry') {
                            fullParamsList[16] = "Chemical reactions and mechanisms are explained clearly.";
                            fullParamsList[17] = "Numericals and conceptual questions receive equal emphasis.";
                        } else if (subject === 'Mathematics') {
                            fullParamsList[16] = "Different methods to solve problems are taught.";
                            fullParamsList[17] = "Sufficient practice questions are provided and discussed.";
                        } else if (subject === 'Biology') {
                            fullParamsList[16] = "Diagrams and illustrations improve understanding.";
                            fullParamsList[17] = "Important NCERT concepts are highlighted effectively.";
                        }
                        fullParamsList[18] = "Overall Student Satisfaction Rating (1-10)";

                        Object.keys(fullParamsList).forEach(num => {
                            const isOverall = parseInt(num) === 18;
                            const isSubSpecific = parseInt(num) === 16 || parseInt(num) === 17;
                            
                            let paramLabel = fullParamsList[num];
                            let prefix = "";
                            let rowStyle = "";
                            if (isOverall) {
                                prefix = `<span class="badge badge-success"><i class="fa-solid fa-star"></i> OVERALL</span> `;
                                rowStyle = `style="background: rgba(16, 185, 129, 0.05); font-weight: 600;"`;
                            } else if (isSubSpecific) {
                                prefix = `<span class="badge badge-info">DEPT</span> `;
                                rowStyle = `style="background: rgba(59, 130, 246, 0.02);"`;
                            }

                            rowsHtml += `<tr ${rowStyle}>
                                <td>${num}</td>
                                <td>${prefix}${paramLabel}</td>
                            `;

                            // Find max score to highlight
                            let maxVal = -1;
                            data.faculties.forEach(fac => {
                                const val = data.scores_by_faculty[fac]?.ratings[num] || 0;
                                if (val > maxVal) maxVal = val;
                            });

                            // Render cells
                            data.faculties.forEach(fac => {
                                const val = data.scores_by_faculty[fac]?.ratings[num] || 0;
                                const isMax = val > 0 && val === maxVal;
                                
                                let pillClass = "score-mid";
                                if (isOverall) {
                                    pillClass = val >= 8.0 ? "score-high" : (val < 6.0 ? "score-low" : "score-mid");
                                } else {
                                    pillClass = val >= 4.0 ? "score-high" : (val < 3.0 ? "score-low" : "score-mid");
                                }

                                const highlightStyle = isMax ? 'style="background: rgba(16, 185, 129, 0.18); border: 1px solid rgba(16, 185, 129, 0.4); font-weight:700;"' : '';
                                
                                rowsHtml += `
                                    <td style="text-align:center;">
                                        <span class="score-pill ${pillClass}" ${highlightStyle}>${parseFloat(val).toFixed(2)}</span>
                                    </td>
                                `;
                            });

                            rowsHtml += `</tr>`;
                        });
                        rowsContainer.innerHTML = rowsHtml;

                        // 3. Render Chart
                        renderSubjectComparisonChart(subject, data.faculties, data.scores_by_faculty);
                    } else {
                        showToast('Failed to load comparison: ' + data.message, 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    showToast('Error communicating with server.', 'error');
                });
            }

            function renderSubjectComparisonChart(subject, faculties, scores_by_faculty) {
                const ctxCompare = document.getElementById('chartSubjectFacultyCompare').getContext('2d');
                
                if (compareChartInstance) {
                    compareChartInstance.destroy();
                }

                const chartData = faculties.map(fac => scores_by_faculty[fac]?.overall_avg || 0);

                compareChartInstance = new Chart(ctxCompare, {
                    type: 'bar',
                    data: {
                        labels: faculties,
                        datasets: [{
                            label: `Overall average ratings for ${subject}`,
                            data: chartData,
                            backgroundColor: [
                                'rgba(124, 58, 237, 0.65)',
                                'rgba(217, 70, 239, 0.65)',
                                'rgba(59, 130, 246, 0.65)',
                                'rgba(16, 185, 129, 0.65)'
                            ],
                            borderColor: [
                                '#7c3aed', '#d946ef', '#3b82f6', '#10b981'
                            ],
                            borderWidth: 1,
                            borderRadius: 8,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 5,
                                grid: { color: 'rgba(255, 255, 255, 0.05)' },
                                ticks: { color: '#9ca3af' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: '#9ca3af' }
                            }
                        },
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });
            }

        <?php endif; ?>
    </script>
</body>
</html>
