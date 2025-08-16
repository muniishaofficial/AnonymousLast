<?php
include '../includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Username and password are required.']);
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin['password_hash'])) {
            // Clear any existing user session
            unset($_SESSION['user_id']);
            unset($_SESSION['username']);
            unset($_SESSION['avatar']);
            unset($_SESSION['trust_score']);
            unset($_SESSION['is_moderator']);
            unset($_SESSION['isLoggedIn']);
            unset($_SESSION['role']);
            unset($_SESSION['category']);
            
            // Store admin info in session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['username'] = $admin['username'];
            $_SESSION['is_admin'] = true;
            $_SESSION['user_id'] = $admin['id']; // Add this line so admin session has user_id

            echo json_encode([
                'success' => true, 
                'message' => 'Admin login successful',
                'data' => [
                    'id' => intval($admin['id']),
                    'username' => $admin['username'],
                    'is_admin' => true
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid username or password.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid username or password.']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

$conn->close();
?>