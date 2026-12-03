<?php
require_once 'db_connect.php';

if (isset($_GET['action']) && $_GET['action'] === 'check_submission') {
    header('Content-Type: application/json');
    $student_name = isset($_GET['student_name']) ? trim(htmlspecialchars($_GET['student_name'])) : '';
    $class = isset($_GET['class']) ? trim(htmlspecialchars($_GET['class'])) : '';
    $section = isset($_GET['section']) ? trim(htmlspecialchars($_GET['section'])) : '';
    $roll_number = isset($_GET['roll_number']) ? trim(htmlspecialchars($_GET['roll_number'])) : '';
    $device_token = isset($_GET['device_token']) ? trim(htmlspecialchars($_GET['device_token'])) : '';

    $already_exists = false;
    $message = '';
    
    if (!empty($device_token)) {
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM `feedback_responses` WHERE device_token = ?");
        $stmt->bind_param("s", $device_token);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        if ($res['count'] > 0) {
            $already_exists = true;
            $message = 'Multiple submissions from the same device are not allowed.';
        }
        $stmt->close();
    }

    if (!$already_exists && !empty($class) && !empty($section)) {
        if (!empty($roll_number)) {
            // Check by Class + Section + Roll Number
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM `feedback_responses` WHERE class = ? AND section = ? AND roll_number = ?");
            $stmt->bind_param("sss", $class, $section, $roll_number);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_assoc();
            if ($res['count'] > 0) {
                $already_exists = true;
                $message = 'Feedback has already been submitted for this Roll Number in this class.';
            }
            $stmt->close();
        } else {
            // Check by Name + Class + Section
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM `feedback_responses` WHERE student_name = ? AND class = ? AND section = ?");
            $stmt->bind_param("sss", $student_name, $class, $section);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_assoc();
            if ($res['count'] > 0) {
                $already_exists = true;
                $message = 'Feedback has already been submitted under this Student Name in this section. If you are a different student with the same name, please fill in your Roll Number to submit.';
            }
            $stmt->close();
        }
    }

    echo json_encode(['status' => 'success', 'exists' => $already_exists, 'message' => $message]);
    exit;
}

$device_token = isset($_COOKIE['device_token']) ? $_COOKIE['device_token'] : '';
$already_submitted = false;
if (!empty($device_token)) {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM `feedback_responses` WHERE device_token = ?");
    $stmt->bind_param("s", $device_token);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if ($res['count'] > 0) {
        $already_submitted = true;
    }
    $stmt->close();
}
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
    <title>Faculty Feedback Portal</title>
    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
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
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(124, 58, 237, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(217, 70, 239, 0.06) 0%, transparent 40%);
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3, h4, .font-outfit {
            font-family: 'Outfit', sans-serif;
        }

        /* Navbar style */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.25rem 2rem;
            background: rgba(11, 15, 25, 0.8);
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
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            letter-spacing: -0.5px;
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

        .nav-links a.admin-btn {
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.1), rgba(217, 70, 239, 0.1));
            border: 1px solid rgba(124, 58, 237, 0.3);
            color: #d8b4fe;
        }

        .nav-links a.admin-btn:hover {
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(217, 70, 239, 0.2));
            color: #fff;
            box-shadow: 0 0 15px rgba(124, 58, 237, 0.2);
        }

        .container {
            max-width: 900px;
            width: 90%;
            margin: 2.5rem auto;
            flex-grow: 1;
        }

        /* Glassmorphism Card Container */
        .glass-card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            position: relative;
            overflow: hidden;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-purple), var(--accent-pink));
        }

        /* Multi-step progress bar */
        .progress-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2.5rem;
            position: relative;
        }

        .progress-line {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-50%);
            z-index: 1;
        }

        .progress-line-active {
            position: absolute;
            top: 50%;
            left: 0;
            width: 0%;
            height: 2px;
            background: linear-gradient(90deg, var(--accent-purple), var(--accent-pink));
            transform: translateY(-50%);
            z-index: 2;
            transition: width 0.4s ease;
        }

        .step-node {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--bg-color);
            border: 2px solid rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-secondary);
            position: relative;
            z-index: 3;
            transition: all 0.3s ease;
        }

        .step-node.active {
            border-color: var(--accent-purple);
            color: #fff;
            box-shadow: 0 0 15px var(--accent-purple-glow);
            background: var(--accent-purple);
        }

        .step-node.completed {
            border-color: var(--success);
            background: var(--success);
            color: #fff;
        }

        .step-label {
            position: absolute;
            bottom: -24px;
            font-size: 0.75rem;
            white-space: nowrap;
            color: var(--text-muted);
            font-weight: 500;
            transition: color 0.3s;
        }

        .step-node.active .step-label {
            color: #fff;
        }

        .step-node.completed .step-label {
            color: var(--success);
        }

        /* Form Steps styling */
        .form-step {
            display: none;
            animation: fadeIn 0.4s ease forwards;
        }

        .form-step.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .step-title {
            font-size: 1.75rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #fff 60%, var(--text-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .step-desc {
            font-size: 0.95rem;
            color: var(--text-secondary);
            margin-bottom: 2rem;
        }

        /* Inputs and Fields */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 648px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .nav-links a.admin-btn {
                padding: 0.4rem 0.75rem;
                font-size: 0.85rem;
            }
            .logo {
                font-size: 1.25rem;
            }
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .input-group label {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .input-group label span.required {
            color: var(--error);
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
            box-shadow: 0 0 8px rgba(139, 92, 246, 0.25);
            background: rgba(255, 255, 255, 0.05);
        }

        select.input-control {
            appearance: none;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'></polyline></svg>");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 2.5rem;
        }

        select.input-control option {
            background-color: var(--bg-color);
            color: #fff;
        }

        /* Rating Rows */
        .rating-card {
            background: rgba(255, 255, 255, 0.01);
            border: 1px solid rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .rating-card:hover {
            background: rgba(255, 255, 255, 0.02);
            border-color: rgba(124, 58, 237, 0.15);
        }

        .rating-question {
            font-size: 0.95rem;
            font-weight: 500;
            margin-bottom: 1rem;
            display: flex;
            gap: 0.5rem;
        }

        .q-num {
            color: var(--accent-purple);
            font-weight: 700;
            min-width: 20px;
        }

        .rating-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
        }

        .rating-pill-container {
            display: flex;
            gap: 0.5rem;
            flex-grow: 1;
            max-width: 400px;
            justify-content: space-between;
        }

        .rating-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .rating-pill {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .rating-pill input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .rating-pill label {
            display: block;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: var(--text-secondary);
            border-radius: 8px;
            padding: 0.5rem 0.25rem;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .rating-pill label:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
            color: #fff;
        }

        .rating-pill input[type="radio"]:checked + label {
            background: linear-gradient(135deg, var(--accent-purple), var(--accent-pink));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 0 10px rgba(124, 58, 237, 0.3);
        }

        /* 1-10 Scale Grid */
        .scale-10-grid {
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            gap: 0.35rem;
            margin: 1.5rem 0;
        }

        @media (max-width: 500px) {
            .scale-10-grid {
                grid-template-columns: repeat(5, 1fr);
                gap: 0.5rem;
            }
        }

        .scale-10-pill {
            position: relative;
        }

        .scale-10-pill input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .scale-10-pill label {
            display: block;
            text-align: center;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: var(--text-secondary);
            border-radius: 6px;
            padding: 0.75rem 0;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.95rem;
        }

        .scale-10-pill label:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        .scale-10-pill input[type="radio"]:checked + label {
            background: linear-gradient(135deg, var(--accent-purple), var(--accent-pink));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 0 10px rgba(124, 58, 237, 0.3);
        }

        /* Choice options (Yes/No/Maybe) */
        .choice-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin: 1rem 0;
        }

        .choice-pill {
            position: relative;
        }

        .choice-pill input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .choice-pill label {
            display: block;
            text-align: center;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: var(--text-secondary);
            border-radius: 8px;
            padding: 0.75rem 0;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .choice-pill label:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        .choice-pill input[type="radio"]:checked + label {
            border-color: transparent;
            color: #fff;
        }

        .choice-pill input[type="radio"][value="Yes"]:checked + label {
            background: var(--success);
            box-shadow: 0 0 10px rgba(16, 185, 129, 0.3);
        }

        .choice-pill input[type="radio"][value="No"]:checked + label {
            background: var(--error);
            box-shadow: 0 0 10px rgba(239, 68, 68, 0.3);
        }

        .choice-pill input[type="radio"][value="Maybe"]:checked + label {
            background: var(--star-color);
            box-shadow: 0 0 10px rgba(245, 158, 11, 0.3);
        }

        /* Textareas */
        textarea.input-control {
            resize: vertical;
            min-height: 100px;
            font-family: inherit;
        }

        /* Button group */
        .btn-group {
            display: flex;
            justify-content: space-between;
            margin-top: 2.5rem;
            gap: 1rem;
        }

        .btn {
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            padding: 0.85rem 2rem;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-secondary);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.2);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-purple), var(--accent-pink));
            color: #fff;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.3);
            margin-left: auto;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(124, 58, 237, 0.45);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        /* Dynamic subject info section */
        #subject-questions-section {
            display: none;
            margin-bottom: 2rem;
            background: rgba(124, 58, 237, 0.03);
            border: 1px dashed rgba(124, 58, 237, 0.2);
            border-radius: 16px;
            padding: 1.5rem;
            animation: fadeIn 0.4s ease;
        }

        .subject-badge {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: rgba(124, 58, 237, 0.15);
            color: #c084fc;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            margin-bottom: 1rem;
            border: 1px solid rgba(124, 58, 237, 0.25);
        }

        /* Success & Loading views */
        .status-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 3rem 1.5rem;
        }

        .status-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }

        .status-icon.success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border: 2px solid rgba(16, 185, 129, 0.2);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.15);
            animation: bounceIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .status-icon.loading {
            border: 4px solid rgba(255, 255, 255, 0.05);
            border-top-color: var(--accent-purple);
            animation: spin 1s infinite linear;
        }

        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 2rem;
            font-size: 0.85rem;
            color: var(--text-muted);
            border-top: 1px solid var(--card-border);
            margin-top: auto;
            background: rgba(11, 15, 25, 0.5);
        }

        /* Toast notifications */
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
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            z-index: 1000;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast i {
            font-size: 1.25rem;
        }

        .toast.error i {
            color: var(--error);
        }

        .toast.success i {
            color: var(--success);
        }

        .toast-msg {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-primary);
        }

        /* Helper styles */
        .rating-labels-legend {
            display: flex;
            justify-content: space-between;
            padding: 0 0.5rem;
            margin-bottom: 0.5rem;
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .rating-labels-legend span {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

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

        body.light-theme .step-title {
            background: linear-gradient(135deg, #1f2937 60%, var(--text-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        body.light-theme select.input-control option {
            background-color: #ffffff;
            color: #1f2937;
        }

        body.light-theme .rating-card {
            background: rgba(0, 0, 0, 0.015);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        body.light-theme .rating-card:hover {
            background: rgba(0, 0, 0, 0.025);
            border-color: rgba(124, 58, 237, 0.25);
        }

        body.light-theme .rating-pill label {
            border: 1px solid rgba(0, 0, 0, 0.1);
            background: #ffffff;
            color: #4b5563;
        }

        body.light-theme .rating-pill input[type="radio"]:checked + label {
            background: var(--accent-purple);
            color: #ffffff;
            border-color: var(--accent-purple);
        }

        body.light-theme .rating-pill label:hover {
            background: rgba(0, 0, 0, 0.03);
        }

        body.light-theme .step-node {
            background: #ffffff;
            border-color: rgba(0, 0, 0, 0.1);
            color: #4b5563;
        }

        body.light-theme .step-node.active {
            border-color: var(--accent-purple);
            color: #ffffff;
            background: var(--accent-purple);
        }

        body.light-theme .step-node.completed {
            border-color: var(--success);
            background: var(--success);
            color: #ffffff;
        }

        body.light-theme .step-node.active .step-label {
            color: #1f2937;
        }

        body.light-theme .progress-line {
            background: rgba(0, 0, 0, 0.06);
        }

        body.light-theme .choice-pill label {
            border: 1px solid rgba(0, 0, 0, 0.12);
            background: #ffffff;
            color: #4b5563;
        }

        body.light-theme .choice-pill input[type="radio"]:checked + label,
        body.light-theme .choice-pill input[type="checkbox"]:checked + label {
            background: var(--accent-purple);
            color: #ffffff;
            border-color: var(--accent-purple);
        }

        body.light-theme .choice-pill label:hover {
            background: rgba(0, 0, 0, 0.03);
        }

        body.light-theme .scale-10-pill label {
            border: 1px solid rgba(0, 0, 0, 0.12);
            background: #ffffff;
            color: #4b5563;
        }

        body.light-theme .scale-10-pill label:hover {
            background: rgba(0, 0, 0, 0.03);
            color: #111827;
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

    <nav>
        <a href="index.php" class="logo" style="gap: 0.75rem;">
            <img src="logo.png" alt="Macro Vision Academy Logo" style="height: 45px; width: auto; object-fit: contain;">
            <span>FacultyFeedback</span>
        </a>
        <div class="nav-links">
            <div class="theme-selector-container" style="display: flex; align-items: center; gap: 0.5rem; margin-right: 0.5rem;">
                <i class="fa-solid fa-circle-half-stroke" style="color: var(--text-secondary); font-size: 0.9rem;"></i>
                <select id="theme-select" onchange="toggleTheme(this.value)" class="input-control" style="padding: 0.25rem 0.5rem; font-size: 0.85rem; height: auto; width: auto; background: var(--card-bg); border-color: var(--card-border); color: var(--text-primary); cursor: pointer; border-radius: 6px;">
                    <option value="dark">Dark Theme</option>
                    <option value="light">Light Theme</option>
                </select>
            </div>
            <a href="dashboard.php" class="admin-btn">
                <i class="fa-solid fa-lock"></i>
                Admin Dashboard
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="glass-card" id="feedback-card">
            <?php if ($already_submitted): ?>
                <div class="status-container" style="padding: 3rem 1rem;">
                    <div class="status-icon success" style="background: rgba(16, 185, 129, 0.1); color: var(--success); border: 2px solid rgba(16, 185, 129, 0.2); box-shadow: 0 0 20px rgba(16, 185, 129, 0.15);">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <h2 class="font-outfit" style="font-size: 1.75rem; margin-bottom: 0.75rem; color: var(--text-primary);">Feedback Already Submitted</h2>
                    <p style="color: var(--text-secondary); max-width: 500px; margin-bottom: 2rem;">
                        You have already submitted your feedback from this device. Multiple submissions are not allowed to ensure data integrity.
                    </p>
                </div>
            <?php else: ?>
                <!-- Progress Tracker -->
                <div class="progress-container" id="progress-container">
                    <div class="progress-line"></div>
                    <div class="progress-line-active" id="progress-line-active"></div>
                    <!-- Nodes dynamically injected by JS -->
                </div>

                <!-- Form -->
                <form id="feedback-form" action="submit.php" method="POST">
                
                <!-- STEP 1: Student & Class Details -->
                <div class="form-step active" data-step="1">
                    <h2 class="step-title">Student & Class Details</h2>
                    <p class="step-desc">Please fill out your class details and choose the subjects you are studying.</p>
                    
                    <div class="form-grid">
                        <div class="input-group">
                            <label for="student_name">Student Name <span class="required">*</span></label>
                            <input type="text" id="student_name" name="student_name" class="input-control" placeholder="e.g. John Doe" required>
                        </div>
                        <div class="input-group">
                            <label for="roll_number">Roll Number <span class="text-muted">(Optional)</span></label>
                            <input type="text" id="roll_number" name="roll_number" class="input-control" placeholder="e.g. 101/A">
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="input-group">
                            <label for="class">Class <span class="required">*</span></label>
                            <select id="class" name="class" class="input-control" required onchange="handleClassChange()">
                                <option value="" disabled selected>Select your Class</option>
                                <option value="Class 11">Class 11</option>
                                <option value="Class 12">Class 12</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label for="section">Section <span class="required">*</span></label>
                            <select id="section" name="section" class="input-control" required disabled>
                                <option value="" disabled selected>Select Class First</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid" style="grid-template-columns: 1fr; margin-bottom: 1.5rem;">
                        <div class="input-group">
                            <label for="feedback_date">Date <span class="required">*</span></label>
                            <input type="date" id="feedback_date" name="feedback_date" class="input-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>

                    <!-- Stream Selection -->
                    <div class="input-group" style="margin-bottom: 1rem;">
                        <label style="font-size: 1rem; margin-bottom: 0.5rem; display: block;">Select Stream <span class="required">*</span></label>
                        <p class="step-desc" style="margin-bottom: 1rem;">Select your preparation stream. Feedback forms for relevant subjects will load dynamically.</p>
                        <div class="choice-container" id="stream-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; max-width: 550px; margin: 0 auto;">
                            <div class="choice-pill">
                                <input type="radio" name="student_stream" class="stream-radio" id="stream_jee" value="JEE">
                                <label for="stream_jee" style="padding: 0.75rem 1rem; text-align: center;"><i class="fa-solid fa-calculator"></i> JEE (PCM)</label>
                            </div>
                            <div class="choice-pill">
                                <input type="radio" name="student_stream" class="stream-radio" id="stream_neet" value="NEET">
                                <label for="stream_neet" style="padding: 0.75rem 1rem; text-align: center;"><i class="fa-solid fa-stethoscope"></i> NEET (PCB)</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DYNAMIC SUBJECT STEPS CONTAINER -->
                <div id="dynamic-steps-container"></div>

                <!-- STEP FINAL: Review & Submit -->
                <div class="form-step" id="submit-step" data-step="final">
                    <h2 class="step-title">Submit Your Feedback</h2>
                    <p class="step-desc">Please review your selections below before finalizing your submission.</p>
                    
                    <div id="review-summary-container" style="background: rgba(255,255,255,0.01); border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem;">
                        <!-- Summary dynamically loaded by JS -->
                    </div>
                    
                    <p style="color: var(--text-secondary); font-size: 0.9rem; text-align: center;">
                        <i class="fa-solid fa-circle-info" style="color: var(--theme-color); margin-right: 0.25rem;"></i> Once submitted, your ratings will be saved anonymously in the portal.
                    </p>
                </div>

                <!-- NAVIGATION BUTTONS -->
                <div class="btn-group">
                    <button type="button" id="prev-btn" class="btn btn-secondary" style="display: none;">
                        <i class="fa-solid fa-arrow-left"></i> Back
                    </button>
                    <button type="button" id="next-btn" class="btn btn-primary">
                        Next <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </form>
            <!-- Status View -->
            <div id="status-view" style="display: none;"></div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; flex-wrap: wrap;">
            &copy; <?php echo date('Y'); ?> FacultyFeedback System: Developed by Chronosphere Robogen Ltd
            <img src="chronosphere_logo.png" alt="Chronosphere Logo" style="height: 22px; width: auto; background: #ffffff; padding: 2px 6px; border-radius: 4px; object-fit: contain; vertical-align: middle;">
        </p>
    </footer>

    <!-- Toast Notification -->
    <div id="toast" class="toast">
        <i id="toast-icon" class="fa-solid"></i>
        <div id="toast-msg" class="toast-msg"></div>
    </div>

    <script>
        function getDeviceToken() {
            let token = localStorage.getItem('device_token');
            if (!token) {
                const match = document.cookie.match(/(^|;)\s*device_token\s*=\s*([^;]+)/);
                if (match) {
                    token = match[2];
                } else {
                    token = 'dev_' + Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15) + Date.now().toString(36);
                    const date = new Date();
                    date.setTime(date.getTime() + (10 * 365 * 24 * 60 * 60 * 1000));
                    document.cookie = "device_token=" + token + "; expires=" + date.toUTCString() + "; path=/; SameSite=Lax";
                }
                localStorage.setItem('device_token', token);
            }
            return token;
        }
        getDeviceToken();

        function toggleTheme(theme) {
            if (theme === 'light') {
                document.documentElement.classList.add('light-theme');
                document.body.classList.add('light-theme');
            } else {
                document.documentElement.classList.remove('light-theme');
                document.body.classList.remove('light-theme');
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

        // Subject Specific Questions Mapping
        const subjectQuestions = {
            'Physics': {
                badge: 'Physics Specific Questions',
                q1: 'Numerical problem-solving is explained effectively.',
                q2: 'Concepts are connected with real-life applications.'
            },
            'Chemistry': {
                badge: 'Chemistry Specific Questions',
                q1: 'Chemical reactions and mechanisms are explained clearly.',
                q2: 'Numericals and conceptual questions receive equal emphasis.'
            },
            'Mathematics': {
                badge: 'Mathematics Specific Questions',
                q1: 'Different methods to solve problems are taught.',
                q2: 'Sufficient practice questions are provided and discussed.'
            },
            'Biology': {
                badge: 'Biology Specific Questions',
                q1: 'Diagrams and illustrations improve understanding.',
                q2: 'Important NCERT concepts are highlighted effectively.'
            }
        };

        let currentStep = 1;
        let selectedSubjects = [];
        let totalSteps = 2; // Details + Submit (gets updated dynamically)

        // Elements
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        const form = document.getElementById('feedback-form');
        const feedbackCard = document.getElementById('feedback-card');

        // Dynamic subject handling
        const subjectFaculties = {
            'Physics': [
                'Mr. Rahul Rai',
                'Mr. Sachin Ghosh',
                'Mr. Prashant Shekhar',
                'Mr. Ankit Jain',
                'Mr. Jwala Singh'
            ],
            'Chemistry': [
                'Mr. Abhishek Pandey',
                'Mr. Vipin Malik',
                'Mr. Shubhanjay Kumar',
                'Mr. Anuj Kumar',
                'Mr. Surendra Kumar'
            ],
            'Mathematics': [
                'Mr. Ashish Jethwani',
                'Mr. Yogesh Prajapati',
                'Mr. Amit Kumar',
                'Mr. Vijay Sethia'
            ],
            'Biology': [
                'Mr. Santosh Siloriya',
                'Mr. Jai Kumar Singh'
            ]
        };

        // Dynamic class sections mapping
        const classSections = {
            'Class 11': [
                '11TH BIO - API',
                '11TH BIO - INFOSYS',
                '11TH BIO - LLM',
                '11TH BIO - TCS',
                '11TH BIO - TESLA',
                '11TH BIOLOGY - BIOME',
                '11TH BIOLOGY - FAUNA',
                '11TH BIOLOGY - FLORA',
                '11TH BIOLOGY - GENOME',
                '11TH COMM - GROW',
                '11TH COMM - NASDAQ',
                '11TH COMM - NIFTY',
                '11TH COMM - ZERODHA',
                '11TH COMMERCE',
                '11TH MATH - ACCENTURE',
                '11TH MATH - ADOBE',
                '11TH MATH - AMAZON',
                '11TH MATH - CISCO',
                '11TH MATH - GROK',
                '11TH MATH - META',
                '11TH MATH - NLP',
                '11TH MATH - NVIDIA',
                '11TH MATH - RPA',
                '11TH MATH - STAR',
                '11TH MATH - TESLA'
            ],
            'Class 12': [
                '12TH BIO - AR',
                '12TH BIO - AWS',
                '12TH BIO - DREAMERS',
                '12TH BIO - ORACLE',
                '12TH BIO - STAR',
                '12TH BIO - TESLA',
                '12TH BIO - TITAN',
                '12TH BIO - TWITTER',
                '12TH BIO - VR',
                '12TH COMM - CAPITA',
                '12TH COMM - FINIX',
                '12th COMMERCE',
                '12TH COMMERCE - GROW',
                '12TH COMMERCE - INVESTA',
                '12TH MATH - AI',
                '12TH MATH - APPLE',
                '12TH MATH - CATALYST',
                '12TH MATH - CHAMPION',
                '12TH MATH - GOOGLE',
                '12TH MATH - IBM',
                '12TH MATH - INCREDIBLES',
                '12TH MATH - MICROSOFT',
                '12TH MATH - ML',
                '12TH MATH - ORACLE',
                '12TH MATH - STAR',
                '12TH MATH - TESLA'
            ]
        };

        const params = {
            1: "Teacher comes to class on time.",
            2: "Concepts are explained clearly.",
            3: "Teaching pace is appropriate.",
            4: "Doubts are resolved effectively.",
            5: "Teacher encourages students to ask questions.",
            6: "Classroom interaction is engaging.",
            7: "Examples and illustrations help in understanding.",
            8: "Problem-solving methods are explained step by step.",
            9: "Homework/Assignments are discussed properly.",
            10: "Tests are reviewed with proper explanations.",
            11: "Teacher motivates students to improve.",
            12: "Syllabus is progressing as per schedule.",
            13: "Notes/Study material provided are useful.",
            14: "Teacher is approachable outside class for doubts.",
            15: "Overall teaching effectiveness."
        };

        function handleClassChange() {
            const classSelect = document.getElementById('class');
            const selectedClass = classSelect.value;
            const sectionSelect = document.getElementById('section');

            sectionSelect.innerHTML = '<option value="" disabled selected>Select Section</option>';

            if (selectedClass && classSections[selectedClass]) {
                sectionSelect.removeAttribute('disabled');
                classSections[selectedClass].forEach(sec => {
                    const opt = document.createElement('option');
                    opt.value = sec;
                    opt.innerText = sec;
                    sectionSelect.appendChild(opt);
                });
            } else {
                sectionSelect.setAttribute('disabled', 'disabled');
                sectionSelect.innerHTML = '<option value="" disabled selected>Select Class First</option>';
            }
        }

        // Initialize progress tracker nodes dynamically on load
        function renderProgressTracker() {
            const container = document.getElementById('progress-container');
            const activeLine = document.getElementById('progress-line-active');
            
            // Re-render nodes
            let html = `
                <div class="progress-line"></div>
                <div class="progress-line-active" id="progress-line-active"></div>
                <div class="step-node active" data-step="1">
                    1
                    <span class="step-label">Details</span>
                </div>
            `;
            
            selectedSubjects.forEach((sub, idx) => {
                const stepNum = idx + 2;
                html += `
                    <div class="step-node" data-step="${stepNum}">
                        ${stepNum}
                        <span class="step-label">${sub}</span>
                    </div>
                `;
            });
            
            const finalStepNum = selectedSubjects.length + 2;
            html += `
                <div class="step-node" data-step="final">
                    ${finalStepNum}
                    <span class="step-label">Submit</span>
                </div>
            `;
            
            container.innerHTML = html;
        }

        // Generate the dynamic pages for each selected subject
        function generateSubjectSteps() {
            const container = document.getElementById('dynamic-steps-container');
            container.innerHTML = ''; // Reset

            selectedSubjects.forEach((sub, idx) => {
                const stepNum = idx + 2;
                const subLower = sub.toLowerCase();
                const specificQs = subjectQuestions[sub] || { badge: 'Questions', q1: 'Q1', q2: 'Q2' };
                
                let stepHtml = `
                    <div class="form-step" data-step="${stepNum}">
                        <h2 class="step-title">${sub} Faculty Feedback</h2>
                        <p class="step-desc">Rate the performance and provide qualitative feedback for your ${sub} teacher.</p>
                        
                        <!-- Faculty Selection -->
                        <div class="input-group" style="margin-bottom: 2rem;">
                            <label for="${subLower}_faculty_name">${sub} Faculty Name <span class="required">*</span></label>
                            <select id="${subLower}_faculty_name" name="${subLower}_faculty_name" class="input-control" required>
                                <option value="" disabled selected>Select ${sub} Teacher</option>
                `;
                
                if (subjectFaculties[sub]) {
                    subjectFaculties[sub].forEach(fac => {
                        stepHtml += `<option value="${fac}">${fac}</option>`;
                    });
                }
                
                stepHtml += `
                            </select>
                        </div>

                        <!-- 15 Core Parameters -->
                        <h3 class="font-outfit" style="color: var(--text-primary); margin-bottom: 0.5rem; font-size: 1.1rem; border-bottom: 1px solid var(--card-border); padding-bottom: 0.5rem;">Performance Ratings</h3>
                        <p class="step-desc" style="margin-bottom: 1rem;">Rate the teacher on these core parameters. (1 = Strongly Disagree, 5 = Strongly Agree)</p>
                        
                        <div class="rating-labels-legend">
                            <span><i class="fa-solid fa-face-frown"></i> Strongly Disagree (1)</span>
                            <span>Strongly Agree (5) <i class="fa-solid fa-face-smile"></i></span>
                        </div>
                `;

                // Loop through 15 parameters
                for (let num = 1; num <= 15; num++) {
                    const questionText = params[num];
                    stepHtml += `
                        <div class="rating-card">
                            <div class="rating-question">
                                <span class="q-num">${num}</span>
                                <span>${questionText}</span>
                            </div>
                            <div class="rating-options">
                                <div class="rating-pill-container">
                    `;
                    for (let score = 1; score <= 5; score++) {
                        const id = `${subLower}_p${num}_${score}`;
                        stepHtml += `
                            <div class='rating-pill'>
                                <input type='radio' name='${subLower}_p${num}' id='${id}' value='${score}' required>
                                <label for='${id}'>${score}</label>
                            </div>
                        `;
                    }
                    stepHtml += `
                                </div>
                            </div>
                        </div>
                    `;
                }

                // 2 Subject Specific Parameters
                stepHtml += `
                    <h3 class="font-outfit" style="color: var(--text-primary); margin-top: 2rem; margin-bottom: 0.5rem; font-size: 1.1rem; border-bottom: 1px solid var(--card-border); padding-bottom: 0.5rem;">Subject-Specific Insights</h3>
                    <span class="subject-badge" style="margin-bottom: 1rem; display: inline-block;">${specificQs.badge}</span>
                    
                    <div class="rating-card">
                        <div class="rating-question">${specificQs.q1}</div>
                        <div class="rating-options">
                            <div class="rating-pill-container">
                `;
                for (let score = 1; score <= 5; score++) {
                    const id = `${subLower}_q1_${score}`;
                    stepHtml += `
                        <div class='rating-pill'>
                            <input type='radio' name='${subLower}_subject_q1' id='${id}' value='${score}' required>
                            <label for='${id}'>${score}</label>
                        </div>
                    `;
                }
                stepHtml += `
                            </div>
                        </div>
                    </div>

                    <div class="rating-card">
                        <div class="rating-question">${specificQs.q2}</div>
                        <div class="rating-options">
                            <div class="rating-pill-container">
                `;
                for (let score = 1; score <= 5; score++) {
                    const id = `${subLower}_q2_${score}`;
                    stepHtml += `
                        <div class='rating-pill'>
                            <input type='radio' name='${subLower}_subject_q2' id='${id}' value='${score}' required>
                            <label for='${id}'>${score}</label>
                        </div>
                    `;
                }
                stepHtml += `
                            </div>
                        </div>
                    </div>
                `;

                // Qualitative Comments
                stepHtml += `
                    <h3 class="font-outfit" style="color: var(--text-primary); margin-top: 2rem; margin-bottom: 0.5rem; font-size: 1.1rem; border-bottom: 1px solid var(--card-border); padding-bottom: 0.5rem;">Qualitative Feedback</h3>
                    
                    <div class="input-group style-group" style="margin-bottom: 1.5rem;">
                        <label for="${subLower}_like_most">1. What do you like most about this faculty’s teaching? <span class="required">*</span></label>
                        <textarea id="${subLower}_like_most" class="input-control" placeholder="Describe the strengths or best teaching methods..." required></textarea>
                    </div>

                    <div class="input-group style-group" style="margin-bottom: 1.5rem;">
                        <label for="${subLower}_needs_improvement">2. Which area needs improvement? <span class="required">*</span></label>
                        <textarea id="${subLower}_needs_improvement" class="input-control" placeholder="Mention any area that could be improved..." required></textarea>
                    </div>

                    <div class="input-group style-group" style="margin-bottom: 1.5rem;">
                        <label for="${subLower}_difficult_topic">3. Which topic did you find most difficult and why? <span class="required">*</span></label>
                        <textarea id="${subLower}_difficult_topic" class="input-control" placeholder="Specify topic name and what was hard to grasp..." required></textarea>
                    </div>

                    <div class="input-group style-group" style="margin-bottom: 1.5rem;">
                        <label for="${subLower}_suggestions">4. Any suggestions to improve classroom learning? <span class="required">*</span></label>
                        <textarea id="${subLower}_suggestions" class="input-control" placeholder="Ideas for classroom activities, schedules, etc..." required></textarea>
                    </div>

                    <div class="input-group style-group" style="margin-bottom: 1.5rem;">
                        <label for="${subLower}_methodology_changes">5. Would you recommend any changes in teaching methodology? <span class="required">*</span></label>
                        <textarea id="${subLower}_methodology_changes" class="input-control" placeholder="e.g., more visuals, slower pace, more numerical practices..." required></textarea>
                    </div>
                `;

                // Overall Rating (1-10)
                stepHtml += `
                    <h3 class="font-outfit" style="color: var(--text-primary); margin-top: 2.5rem; margin-bottom: 0.5rem; font-size: 1.1rem; border-bottom: 1px solid var(--card-border); padding-bottom: 0.5rem;">Overall Teacher Satisfaction</h3>
                    
                    <div class="input-group" style="margin-bottom: 2rem;">
                        <label style="font-size: 1rem; color: var(--text-primary);"><i class="fa-solid fa-star" style="color: var(--star-color); margin-right: 0.25rem;"></i> Overall Rating (1–10) <span class="required">*</span></label>
                        <p class="step-desc" style="margin-bottom: 0.5rem;">Select a rating from 1 (Extremely Unsatisfied) to 10 (Extremely Satisfied).</p>
                        
                        <div class="scale-10-grid">
                `;
                for (let score = 1; score <= 10; score++) {
                    stepHtml += `
                        <div class='scale-10-pill'>
                            <input type='radio' name='${subLower}_overall_rating_10' id='${subLower}_overall_${score}' value='${score}' required>
                            <label for='${subLower}_overall_${score}'>${score}</label>
                        </div>
                    `;
                }
                stepHtml += `
                        </div>
                    </div>
                `;

                // Continue Learning choice
                stepHtml += `
                    <div class="input-group" style="margin-bottom: 2rem;">
                        <label style="font-size: 1rem; color: var(--text-primary);">Would you like to continue learning from this faculty? <span class="required">*</span></label>
                        
                        <div class="choice-container">
                            <div class="choice-pill">
                                <input type="radio" name="${subLower}_continue_learning" id="${subLower}_continue_yes" value="Yes" required>
                                <label for="${subLower}_continue_yes"><i class="fa-solid fa-circle-check"></i> Yes</label>
                            </div>
                            <div class="choice-pill">
                                <input type="radio" name="${subLower}_continue_learning" id="${subLower}_continue_no" value="No">
                                <label for="${subLower}_continue_no"><i class="fa-solid fa-circle-xmark"></i> No</label>
                            </div>
                            <div class="choice-pill">
                                <input type="radio" name="${subLower}_continue_learning" id="${subLower}_continue_maybe" value="Maybe">
                                <label for="${subLower}_continue_maybe"><i class="fa-solid fa-circle-question"></i> Maybe</label>
                            </div>
                        </div>
                    </div>
                </div>
                `;
                
                container.innerHTML += stepHtml;
            });
        }

        // Build summary for the final submit screen
        function renderReviewSummary() {
            const container = document.getElementById('review-summary-container');
            let html = '<h3 class="font-outfit" style="margin-bottom: 1rem; color: var(--text-primary); font-size: 1.15rem;">Selected Reviews:</h3><ul style="list-style-type: none; padding: 0; margin: 0;">';
            
            selectedSubjects.forEach(sub => {
                const subLower = sub.toLowerCase();
                const selectElement = document.getElementById(`${subLower}_faculty_name`);
                const val = selectElement ? selectElement.value : 'Not Selected';
                
                html += `
                    <li style="margin-bottom: 0.75rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--card-border); display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 0.95rem; color: var(--text-secondary);">
                            <strong style="color: var(--text-primary);">${sub}</strong>: ${val}
                        </span>
                        <span style="color: var(--success); font-size: 0.85rem; font-weight: 500; display: inline-flex; align-items: center; gap: 0.25rem;">
                            <i class="fa-solid fa-circle-check"></i> Ready
                        </span>
                    </li>
                `;
            });
            
            html += '</ul>';
            container.innerHTML = html;
        }

        // Navigation controls
        nextBtn.addEventListener('click', () => {
            if (validateStep(currentStep)) {
                if (currentStep === 1) {
                    nextBtn.disabled = true;
                    
                    const name = document.getElementById('student_name').value;
                    const cls = document.getElementById('class').value;
                    const sec = document.getElementById('section').value;
                    const roll = document.getElementById('roll_number').value;
                    const token = getDeviceToken();

                    // AJAX check if already submitted
                    fetch(`index.php?action=check_submission&student_name=${encodeURIComponent(name)}&class=${encodeURIComponent(cls)}&section=${encodeURIComponent(sec)}&roll_number=${encodeURIComponent(roll)}&device_token=${encodeURIComponent(token)}`)
                    .then(res => res.json())
                    .then(data => {
                        nextBtn.disabled = false;
                        if (data.status === 'success' && data.exists) {
                            showToast(data.message, 'error');
                        } else {
                            // 1. Process Selected Stream
                            const selectedStreamEl = document.querySelector('input[name="student_stream"]:checked');
                            const stream = selectedStreamEl ? selectedStreamEl.value : '';
                            
                            if (stream === 'JEE') {
                                selectedSubjects = ['Physics', 'Chemistry', 'Mathematics'];
                            } else if (stream === 'NEET') {
                                selectedSubjects = ['Physics', 'Chemistry', 'Biology'];
                            } else {
                                selectedSubjects = [];
                            }
                            
                            // 2. Generate steps & progress line
                            generateSubjectSteps();
                            renderProgressTracker();
                            
                            totalSteps = selectedSubjects.length + 2; // Step 1 + N subject steps + Final step
                            
                            if (currentStep < totalSteps) {
                                currentStep++;
                                updateFormStep();
                            }
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        nextBtn.disabled = false;
                        showToast('Error validating details. Please try again.', 'error');
                    });
                } else {
                    if (currentStep < totalSteps) {
                        currentStep++;
                        updateFormStep();
                        
                        // If moving into final step, render the summary
                        if (currentStep === totalSteps) {
                            renderReviewSummary();
                        }
                    } else {
                        submitFeedback();
                    }
                }
            }
        });

        prevBtn.addEventListener('click', () => {
            if (currentStep > 1) {
                currentStep--;
                updateFormStep();
            }
        });

        function updateFormStep() {
            // Update Step views
            const allSteps = document.querySelectorAll('.form-step');
            allSteps.forEach(step => step.classList.remove('active'));
            
            let activeStepEl;
            if (currentStep === totalSteps) {
                activeStepEl = document.getElementById('submit-step');
            } else {
                activeStepEl = document.querySelector(`.form-step[data-step="${currentStep}"]`);
            }
            
            if (activeStepEl) {
                activeStepEl.classList.add('active');
            }

            // Update Progress nodes
            const stepNodes = document.querySelectorAll('.step-node');
            stepNodes.forEach(node => {
                const nodeStep = node.getAttribute('data-step');
                node.classList.remove('active', 'completed');
                
                if (nodeStep === 'final') {
                    if (currentStep === totalSteps) {
                        node.classList.add('active');
                    }
                } else {
                    const stepNum = parseInt(nodeStep);
                    if (stepNum < currentStep) {
                        node.classList.add('completed');
                    } else if (stepNum === currentStep) {
                        node.classList.add('active');
                    }
                }
            });

            // Update progress line width
            const progressLineActive = document.getElementById('progress-line-active');
            if (progressLineActive) {
                const progressPct = ((currentStep - 1) / (totalSteps - 1)) * 100;
                progressLineActive.style.width = `${progressPct}%`;
            }

            // Update Button text & display
            if (currentStep === 1) {
                prevBtn.style.display = 'none';
            } else {
                prevBtn.style.display = 'inline-flex';
            }

            if (currentStep === totalSteps) {
                nextBtn.innerHTML = 'Submit Feedback <i class="fa-solid fa-paper-plane"></i>';
                nextBtn.style.background = 'linear-gradient(135deg, var(--success), #059669)';
                nextBtn.style.boxShadow = '0 4px 15px rgba(16, 185, 129, 0.3)';
            } else {
                nextBtn.innerHTML = 'Next <i class="fa-solid fa-arrow-right"></i>';
                nextBtn.style.background = '';
                nextBtn.style.boxShadow = '';
            }

            // Scroll to card top smoothly
            window.scrollTo({
                top: feedbackCard.offsetTop - 100,
                behavior: 'smooth'
            });
        }

        // Validation for each step
        function validateStep(step) {
            let isValid = true;
            let firstInvalid = null;

            if (step === 1) {
                const requiredFields = ['student_name', 'class', 'section', 'feedback_date'];
                requiredFields.forEach(fieldId => {
                    const field = document.getElementById(fieldId);
                    if (!field.value || !field.value.trim()) {
                        isValid = false;
                        field.style.borderColor = 'var(--error)';
                        if (!firstInvalid) firstInvalid = field;
                    } else {
                        field.style.borderColor = '';
                    }
                });

                // Validate stream is selected
                const selectedStreamEl = document.querySelector('input[name="student_stream"]:checked');
                const streamContainer = document.getElementById('stream-container');
                
                if (!selectedStreamEl) {
                    isValid = false;
                    if (streamContainer) {
                        streamContainer.style.outline = '1px solid var(--error)';
                        streamContainer.style.borderRadius = '8px';
                        if (!firstInvalid) firstInvalid = streamContainer;
                    }
                    showToast('Please select either JEE or NEET stream.', 'error');
                    return false;
                } else {
                    if (streamContainer) {
                        streamContainer.style.outline = '';
                    }
                }

                if (!isValid) {
                    showToast('Please fill in all mandatory details.', 'error');
                }
            } else if (step > 1 && step < totalSteps) {
                // Validate dynamic subject steps
                const subjectIndex = step - 2;
                const sub = selectedSubjects[subjectIndex];
                const subLower = sub.toLowerCase();

                // Validate Faculty selection
                const facultySelect = document.getElementById(`${subLower}_faculty_name`);
                if (facultySelect && !facultySelect.value) {
                    isValid = false;
                    facultySelect.style.borderColor = 'var(--error)';
                    if (!firstInvalid) firstInvalid = facultySelect;
                } else if (facultySelect) {
                    facultySelect.style.borderColor = '';
                }

                // Check all 15 parameters
                for (let i = 1; i <= 15; i++) {
                    const radios = document.getElementsByName(`${subLower}_p${i}`);
                    let checked = false;
                    for (let r = 0; r < radios.length; r++) {
                        if (radios[r].checked) {
                            checked = true;
                            break;
                        }
                    }
                    if (!checked && radios.length > 0) {
                        isValid = false;
                        const card = radios[0].closest('.rating-card');
                        card.style.borderColor = 'rgba(239, 68, 68, 0.3)';
                        card.style.background = 'rgba(239, 68, 68, 0.02)';
                        if (!firstInvalid) firstInvalid = card;
                    } else if (radios.length > 0) {
                        const card = radios[0].closest('.rating-card');
                        card.style.borderColor = '';
                        card.style.background = '';
                    }
                }

                // Validate subject-specific questions
                ['subject_q1', 'subject_q2'].forEach(name => {
                    const radios = document.getElementsByName(`${subLower}_${name}`);
                    let checked = false;
                    for (let r = 0; r < radios.length; r++) {
                        if (radios[r].checked) {
                            checked = true;
                            break;
                        }
                    }
                    if (!checked && radios.length > 0) {
                        isValid = false;
                        const card = radios[0].closest('.rating-card');
                        card.style.borderColor = 'rgba(239, 68, 68, 0.3)';
                        card.style.background = 'rgba(239, 68, 68, 0.02)';
                        if (!firstInvalid) firstInvalid = card;
                    } else if (radios.length > 0) {
                        const card = radios[0].closest('.rating-card');
                        card.style.borderColor = '';
                        card.style.background = '';
                    }
                });

                // Validate overall 10 rating
                const overallRadios = document.getElementsByName(`${subLower}_overall_rating_10`);
                let overallChecked = false;
                for (let r = 0; r < overallRadios.length; r++) {
                    if (overallRadios[r].checked) {
                        overallChecked = true;
                        break;
                    }
                }

                // Validate continue learning
                const continueRadios = document.getElementsByName(`${subLower}_continue_learning`);
                let continueChecked = false;
                for (let r = 0; r < continueRadios.length; r++) {
                    if (continueRadios[r].checked) {
                        continueChecked = true;
                        break;
                    }
                }

                // Validate qualitative comments (textarea)
                const textareas = [
                    'like_most',
                    'needs_improvement',
                    'difficult_topic',
                    'suggestions',
                    'methodology_changes'
                ];
                textareas.forEach(taName => {
                    const ta = document.getElementById(`${subLower}_${taName}`);
                    if (ta && (!ta.value || !ta.value.trim())) {
                        isValid = false;
                        ta.style.borderColor = 'var(--error)';
                        if (!firstInvalid) firstInvalid = ta;
                    } else if (ta) {
                        ta.style.borderColor = '';
                    }
                });

                if (!overallChecked || !continueChecked) {
                    isValid = false;
                }

                if (!isValid) {
                    showToast(`Please complete all ratings and qualitative feedback for ${sub}.`, 'error');
                }
            }

            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            return isValid;
        }

        // Show Toast Notifications
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const icon = document.getElementById('toast-icon');
            const msg = document.getElementById('toast-msg');

            toast.className = 'toast'; // Reset
            toast.classList.add(type);
            
            if (type === 'success') {
                icon.className = 'fa-solid fa-circle-check';
            } else {
                icon.className = 'fa-solid fa-circle-exclamation';
            }

            msg.innerText = message;
            toast.classList.add('show');

            setTimeout(() => {
                toast.classList.remove('show');
            }, 4000);
        }

        // Submit feedback using Fetch API (AJAX) as JSON payload
        function submitFeedback() {
            const progressContainer = document.getElementById('progress-container');
            const statusView = document.getElementById('status-view');

            // Hide form and progress
            form.style.display = 'none';
            progressContainer.style.display = 'none';

            // Show loading view inside statusView
            statusView.innerHTML = `
                <div class="status-container">
                    <div class="status-icon loading"></div>
                    <h2 class="font-outfit" style="font-size: 1.5rem; margin-bottom: 0.5rem;">Submitting Feedback</h2>
                    <p style="color: var(--text-secondary);">Please wait while we record your feedback safely in the portal...</p>
                </div>
            `;
            statusView.style.display = 'block';

            // Construct feedbacks array
            const feedbacks = [];
            selectedSubjects.forEach(sub => {
                const subLower = sub.toLowerCase();
                
                // Read text areas securely
                const like_most_el = document.getElementById(`${subLower}_like_most`);
                const needs_improvement_el = document.getElementById(`${subLower}_needs_improvement`);
                const difficult_topic_el = document.getElementById(`${subLower}_difficult_topic`);
                const suggestions_el = document.getElementById(`${subLower}_suggestions`);
                const methodology_changes_el = document.getElementById(`${subLower}_methodology_changes`);

                const fb = {
                    subject: sub,
                    faculty_name: document.getElementById(`${subLower}_faculty_name`).value,
                    overall_rating_10: parseInt(document.querySelector(`input[name="${subLower}_overall_rating_10"]:checked`).value),
                    continue_learning: document.querySelector(`input[name="${subLower}_continue_learning"]:checked`).value,
                    like_most: like_most_el ? like_most_el.value : '',
                    needs_improvement: needs_improvement_el ? needs_improvement_el.value : '',
                    difficult_topic: difficult_topic_el ? difficult_topic_el.value : '',
                    suggestions: suggestions_el ? suggestions_el.value : '',
                    methodology_changes: methodology_changes_el ? methodology_changes_el.value : ''
                };
                
                // Read 15 parameters
                for (let i = 1; i <= 15; i++) {
                    fb[`p${i}`] = parseInt(document.querySelector(`input[name="${subLower}_p${i}"]:checked`).value);
                }
                
                // Read 2 subject specific questions
                fb['subject_q1'] = parseInt(document.querySelector(`input[name="${subLower}_subject_q1"]:checked`).value);
                fb['subject_q2'] = parseInt(document.querySelector(`input[name="${subLower}_subject_q2"]:checked`).value);
                
                feedbacks.push(fb);
            });

            // Compile entire JSON payload
            const payload = {
                student_name: document.getElementById('student_name').value,
                class: document.getElementById('class').value,
                section: document.getElementById('section').value,
                roll_number: document.getElementById('roll_number').value,
                feedback_date: document.getElementById('feedback_date').value,
                device_token: getDeviceToken(),
                feedbacks: feedbacks
            };

            fetch('submit.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            })
            .then(response => {
                return response.text().then(text => {
                    try {
                        return { isJson: true, data: JSON.parse(text) };
                    } catch (e) {
                        return { isJson: false, data: text };
                    }
                });
            })
            .then(res => {
                if (res.isJson) {
                    const data = res.data;
                    if (data.status === 'success') {
                        // Mark device as submitted
                        const date = new Date();
                        date.setTime(date.getTime() + (10 * 365 * 24 * 60 * 60 * 1000));
                        document.cookie = "feedback_submitted=true; expires=" + date.toUTCString() + "; path=/; SameSite=Lax";
                        localStorage.setItem('feedback_submitted', 'true');

                        statusView.innerHTML = `
                            <div class="status-container">
                                <div class="status-icon success" style="background: rgba(16, 185, 129, 0.1); color: var(--success); border: 2px solid rgba(16, 185, 129, 0.2); box-shadow: 0 0 20px rgba(16, 185, 129, 0.15);">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <h2 class="font-outfit" style="font-size: 1.75rem; margin-bottom: 0.75rem; color: var(--text-primary);">Submission Successful!</h2>
                                <p style="color: var(--text-secondary); max-width: 500px; margin-bottom: 2rem;">
                                    ${data.message}
                                </p>
                            </div>
                        `;
                    } else {
                        showFormError(`Submission Error: ${data.message}`);
                    }
                } else {
                    showFormError(`Server Output Error (Non-JSON response): <br><pre style="background: rgba(0,0,0,0.3); padding: 1rem; border-radius: 8px; font-size: 0.8rem; text-align: left; max-height: 200px; overflow: auto; margin-top: 1rem; color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.2); white-space: pre-wrap; font-family: monospace;">${res.data}</pre>`);
                }
            })
            .catch(error => {
                console.error('Fetch Error:', error);
                showFormError(`Network Error: Failed to communicate with the server. Details: ${error.message}`);
            });
        }


        function showFormError(errorHtml) {
            const progressContainer = document.getElementById('progress-container');
            const statusView = document.getElementById('status-view');
            
            statusView.innerHTML = `
                <div class="status-container" style="padding: 2rem 1rem;">
                    <div class="status-icon" style="background: rgba(239, 68, 68, 0.1); color: var(--error); border: 2px solid rgba(239, 68, 68, 0.2); box-shadow: 0 0 20px rgba(239, 68, 68, 0.15);">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <h2 class="font-outfit" style="font-size: 1.5rem; margin-bottom: 0.75rem; color: var(--text-primary);">Submission Failed</h2>
                    <div style="color: var(--text-secondary); max-width: 550px; margin-bottom: 2rem; font-size: 0.95rem;">
                        ${errorHtml}
                    </div>
                    <button type="button" class="btn btn-secondary" style="margin-left: 0; display: inline-flex;" onclick="restoreForm()">
                        <i class="fa-solid fa-arrow-left"></i> Go Back & Fix Form
                    </button>
                </div>
            `;
        }

        function restoreForm() {
            const progressContainer = document.getElementById('progress-container');
            const statusView = document.getElementById('status-view');
            
            statusView.style.display = 'none';
            form.style.display = 'block';
            progressContainer.style.display = 'flex';
        }

        // Check device token on load to prevent entry if already submitted
        document.addEventListener('DOMContentLoaded', () => {
            const token = getDeviceToken();
            fetch(`index.php?action=check_submission&device_token=${encodeURIComponent(token)}`)
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success' && data.exists) {
                    const card = document.getElementById('feedback-card');
                    if (card) {
                        card.innerHTML = `
                            <div class="status-container" style="padding: 3rem 1rem;">
                                <div class="status-icon success" style="background: rgba(16, 185, 129, 0.1); color: var(--success); border: 2px solid rgba(16, 185, 129, 0.2); box-shadow: 0 0 20px rgba(16, 185, 129, 0.15);">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                                <h2 class="font-outfit" style="font-size: 1.75rem; margin-bottom: 0.75rem; color: var(--text-primary);">Feedback Already Submitted</h2>
                                <p style="color: var(--text-secondary); max-width: 500px; margin-bottom: 2rem;">
                                    ${data.message || 'You have already submitted your feedback from this device. Multiple submissions are not allowed to ensure data integrity.'}
                                </p>
                            </div>
                        `;
                    }
                }
            })
            .catch(err => console.error('Error verifying device:', err));
        });
    </script>
</body>
</html>
