<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
include '../../includes/db.php';

function sendResponse($success, $message, $data = null)
{
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Somali names arrays
$somaliFirstNames = [
    'Anynmous'
];

$somaliLastNames = [
    'Abdi',
    'Abdullahi',
    'Abukar',
    'Adan',
    'Ahmed',
    'Ali',
    'Amin',
    'Bashir',
    'Bilal',
    'Dahir',
    'Egal',
    'Farah',
    'Guled',
    'Hassan',
    'Hussein',
    'Ibrahim',
    'Ismail',
    'Jama',
    'Khalid',
    'Mahamed',
    'Maxamed',
    'Mohamed',
    'Muse',
    'Mustafa',
    'Omar',
    'Osman',
    'Said',
    'Suleiman',
    'Warsame',
    'Yusuf'
];

function generateSomaliName()
{
    global $somaliFirstNames, $somaliLastNames;

    $firstName = $somaliFirstNames[array_rand($somaliFirstNames)];
    $lastName = $somaliLastNames[array_rand($somaliLastNames)];

    // Generate a random number between 100-999
    $randomNumber = rand(100, 999);

    return $firstName . $randomNumber;
}

function isUsernameAvailable($conn, $username)
{
    $stmt = $conn->prepare("SELECT user_id FROM Users WHERE username = ?");
    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("s", $username);
    if (!$stmt->execute()) {
        return false;
    }

    $result = $stmt->get_result();
    $isAvailable = $result->num_rows === 0;
    $stmt->close();

    return $isAvailable;
}

try {
    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
        sendResponse(true, 'OK');
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? '';

        if ($action === 'generate_username') {
            $maxAttempts = 20; // Increased attempts to ensure we find a unique name
            $generatedUsername = '';

            for ($i = 0; $i < $maxAttempts; $i++) {
                $generatedUsername = generateSomaliName();
                if (isUsernameAvailable($conn, $generatedUsername)) {
                    break;
                }
            }

            if (empty($generatedUsername)) {
                sendResponse(false, 'Could not generate a unique username. Please try again.');
            }

            sendResponse(true, 'Username generated successfully', [
                'username' => $generatedUsername
            ]);

        } else {
            sendResponse(false, 'Invalid action');
        }
    } else {
        sendResponse(false, 'Invalid request method');
    }

} catch (Exception $e) {
    sendResponse(false, 'An unexpected error occurred');
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>