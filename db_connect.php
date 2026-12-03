<?php
// XAMPP Default MySQL Database Configurations
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "faculty_feedback_db";

// 1. Establish connection to MySQL server (handling PHP 8.1+ exceptions)
try {
    @mysqli_report(MYSQLI_REPORT_OFF);
    $conn = new mysqli($servername, $username, $password);
    if ($conn->connect_error) {
        die(json_encode([
            "status" => "error",
            "message" => "Database Server Connection Failed: " . $conn->connect_error
        ]));
    }
} catch (Throwable $e) {
    die(json_encode([
        "status" => "error",
        "message" => "Database Connection Exception: " . $e->getMessage()
    ]));
}



// 2. Create database if it does not exist
$sql_create_db = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!$conn->query($sql_create_db)) {
    die(json_encode([
        "status" => "error",
        "message" => "Error creating database: " . $conn->error
    ]));
}

// 3. Select the database
if (!$conn->select_db($dbname)) {
    die(json_encode([
        "status" => "error",
        "message" => "Database selection failed: " . $conn->error
    ]));
}

// 4. Create feedback_responses table if it does not exist
$sql_create_responses = "CREATE TABLE IF NOT EXISTS `feedback_responses` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `student_name` VARCHAR(100) NULL,
    `class` VARCHAR(50) NOT NULL,
    `section` VARCHAR(100) NOT NULL,
    `roll_number` VARCHAR(50) NULL,
    `subject` VARCHAR(50) NOT NULL,
    `faculty_name` VARCHAR(100) NOT NULL,
    `feedback_date` DATE NOT NULL,
    
    -- Parameters P1 to P15 (Ratings 1-5)
    `p1` TINYINT NOT NULL,
    `p2` TINYINT NOT NULL,
    `p3` TINYINT NOT NULL,
    `p4` TINYINT NOT NULL,
    `p5` TINYINT NOT NULL,
    `p6` TINYINT NOT NULL,
    `p7` TINYINT NOT NULL,
    `p8` TINYINT NOT NULL,
    `p9` TINYINT NOT NULL,
    `p10` TINYINT NOT NULL,
    `p11` TINYINT NOT NULL,
    `p12` TINYINT NOT NULL,
    `p13` TINYINT NOT NULL,
    `p14` TINYINT NOT NULL,
    `p15` TINYINT NOT NULL,
    
    -- Subject Specific (Ratings 1-5)
    `subject_q1` TINYINT NOT NULL,
    `subject_q2` TINYINT NOT NULL,
    
    -- Open-Ended
    `like_most` TEXT NULL,
    `needs_improvement` TEXT NULL,
    `difficult_topic` TEXT NULL,
    `suggestions` TEXT NULL,
    `methodology_changes` TEXT NULL,
    
    -- Overall Satisfaction
    `overall_rating_10` TINYINT NOT NULL,
    `continue_learning` VARCHAR(10) NOT NULL,
    
    `device_token` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

if (!$conn->query($sql_create_responses)) {
    die(json_encode([
        "status" => "error",
        "message" => "Error creating feedback_responses table: " . $conn->error
    ]));
}

// Auto-migrate: check and alter column 'device_token' if it doesn't exist in existing table
$check_col = $conn->query("SHOW COLUMNS FROM `feedback_responses` LIKE 'device_token'");
if ($check_col && $check_col->num_rows === 0) {
    $conn->query("ALTER TABLE `feedback_responses` ADD COLUMN `device_token` VARCHAR(255) NULL");
}

// 5. Create faculty_reviews table if it does not exist
$sql_create_reviews = "CREATE TABLE IF NOT EXISTS `faculty_reviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `faculty_name` VARCHAR(100) NOT NULL,
    `subject` VARCHAR(50) NOT NULL,
    `strengths_identified` TEXT NULL,
    `areas_for_improvement` TEXT NULL,
    `action_taken` TEXT NULL,
    `review_date` DATE NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `fac_sub` (`faculty_name`, `subject`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

if (!$conn->query($sql_create_reviews)) {
    die(json_encode([
        "status" => "error",
        "message" => "Error creating faculty_reviews table: " . $conn->error
    ]));
}

return $conn;
?>
