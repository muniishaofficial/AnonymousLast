<?php
session_start();
header('Content-Type: application/json');

// Validate required fields
$required_fields = ['user_id', 'username', 'avatar', 'trust_score', 'is_moderator'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field])) {
        echo json_encode(['success' => false, 'message' => "Missing required field: $field"]);
        exit;
    }
}

// Set session variables
$_SESSION['user_id'] = intval($_POST['user_id']);
$_SESSION['username'] = $_POST['username'];
$_SESSION['avatar'] = intval($_POST['avatar']);
$_SESSION['trust_score'] = intval($_POST['trust_score']);
$_SESSION['is_moderator'] = filter_var($_POST['is_moderator'], FILTER_VALIDATE_BOOLEAN);
$_SESSION['isLoggedIn'] = true;

// Set role for routing
$_SESSION['role'] = $_SESSION['is_moderator'] ? 'moderator' : 'user';

// Get user category from database if available
if (isset($_POST['category'])) {
    $_SESSION['category'] = $_POST['category'];
} else {
    // Fetch category from database
    include '../includes/db.php';
    $stmt = $conn->prepare("SELECT category FROM Users WHERE user_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $_SESSION['category'] = $row['category'];
        }
        $stmt->close();
    }
    if (isset($conn))
        $conn->close();
}

echo json_encode(['success' => true, 'message' => 'Session set successfully']);
?>