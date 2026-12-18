<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$body_type = null;

// 1. Grab the body type from POST data first, or fallback to temporary session
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST['body_type'])) {
    $body_type = trim($_POST['body_type']);
} elseif (isset($_SESSION['temp_body_shape_result'])) {
    $body_type = trim($_SESSION['temp_body_shape_result']);
}

if (!empty($body_type)) {
    // Save permanently to session
    $_SESSION['body_type'] = $body_type;

    // 2. Update the database using the correct primary key column (`user_id`)
    $stmt = $conn->prepare("UPDATE users SET body_type = ? WHERE user_id = ?");
    if ($stmt) {
        $stmt->bind_param("si", $body_type, $user_id);
        $stmt->execute();
        $stmt->close();
    } else {
        error_log("Database prepare error (users update): " . $conn->error);
    }

    // 3. Commit temporary measurements to database if they exist
    if (isset($_SESSION['temp_measurements'])) {
        $m = $_SESSION['temp_measurements'];
        $m_stmt = $conn->prepare("INSERT INTO user_measurements (user_id, shoulder, bust, waist, hip, height) VALUES (?, ?, ?, ?, ?, ?)");
        if ($m_stmt) {
            $m_stmt->bind_param("iddddd", $user_id, $m['shoulder'], $m['bust'], $m['waist'], $m['hip'], $m['height']);
            $m_stmt->execute();
            $m_stmt->close();
        } else {
            error_log("Database prepare error (measurements insert): " . $conn->error);
        }
        
        // Save to permanent session and clear temp
        $_SESSION['user_measurements'] = $m;
        unset($_SESSION['temp_measurements']);
    }

    // Clear temporary preview state
    unset($_SESSION['temp_body_shape_result']);
}

// Redirect to recommendation page
header("Location: recommendation.php");
exit();
?>