<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Parse JSON input for type toggle
    $input = json_decode(file_get_contents('php://input'), true);

    // Handle type toggle
    if (isset($input['type_toggle'])) {
        $userId = $input['user_id'];
        $newType = $input['user_type'];

        $stmt = $conn->prepare("UPDATE Users SET user_type = ? WHERE user_id = ?");
        $stmt->bind_param("si", $newType, $userId);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'User type updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error updating user type']);
        }
        $stmt->close();
        exit;
    }

    // Handle full user update
    $userId = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

    if ($userId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
        exit;
    }

    $username = $conn->real_escape_string($_POST['username']);
    $trust_score = isset($_POST['trust_score']) ? intval($_POST['trust_score']) : 50;
    $user_type = $conn->real_escape_string($_POST['user_type']);
    $category = isset($_POST['category']) ? $conn->real_escape_string($_POST['category']) : null;

    // Validate category if provided
    if ($category !== null) {
        $validCategories = [
            'MENTAL_HEALTH',
            'GENDER_BASED_VIOLENCE',
            'FGM_AND_REPRODUCTIVE_HEALTH',
            'EARLY_MARRIAGE_AND_MOTHERHOOD',
            'FAMILY_AND_PARENTING',
            'SELF_CONFIDENCE_AND_EMPOWERMENT',
            'SPIRITUAL_AND_COMMUNITY_SUPPORT'
        ];
        if (!in_array($category, $validCategories)) {
            echo json_encode(['success' => false, 'message' => 'Invalid category']);
            exit;
        }
    }

    // Check for duplicate username
    $checkStmt = $conn->prepare("SELECT user_id FROM Users WHERE username = ? AND user_id != ?");
    $checkStmt->bind_param("si", $username, $userId);
    $checkStmt->execute();
    if ($checkStmt->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
        exit;
    }

    // Prepare update query based on whether password is provided
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE Users SET username = ?, password = ?, trust_score = ?, user_type = ?, category = ? WHERE user_id = ?");
        $stmt->bind_param("ssisss", $username, $password, $trust_score, $user_type, $category, $userId);
    } else {
        $stmt = $conn->prepare("UPDATE Users SET username = ?, trust_score = ?, user_type = ?, category = ? WHERE user_id = ?");
        $stmt->bind_param("sissi", $username, $trust_score, $user_type, $category, $userId);
    }

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'User updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating user']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

$conn->close();
?>