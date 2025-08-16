<?php
header('Content-Type: application/json');
include '../../includes/db.php';
include '../auth.php';
checkAdminAuth();

checkAdminAuth(); // Now call checkAdminAuth after both includes

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $user_type = $conn->real_escape_string($_POST['user_type']);
    $trust_score = 50; // Default trust score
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
    $checkStmt = $conn->prepare("SELECT * FROM Users WHERE username = ?");
    $checkStmt->bind_param("s", $username);
    $checkStmt->execute();
    if ($checkStmt->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Username already exists.']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO Users (username, password, trust_score, user_type, category) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $username, $password, $trust_score, $user_type, $category);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'User added successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding user: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

$conn->close();
?>