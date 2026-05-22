<?php
// Enable error display for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../utils/JWT.php';

// ALWAYS return JSON headers
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    echo json_encode(["success" => true]);
    exit;
}

$database = new Database();
$db = $database->getConnection();

// Check if connection failed
if (!$db) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

$userModel = new User($db);
$jwt = new JWT();

$action = $_GET['action'] ?? '';
$rawInput = file_get_contents("php://input");
$data = json_decode($rawInput, true);

// Debug: Log received data
error_log("AuthController - Action: $action, Data: " . print_r($data, true));

try {
    if ($action === 'register') {
        // Validation
        if (empty($data['email']) || empty($data['password']) || 
            empty($data['first_name']) || empty($data['last_name'])) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "All required fields must be filled"]);
            exit;
        }

        // Check if email exists
        if ($userModel->getByEmail($data['email'])) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Email already registered"]);
            exit;
        }

        // Hash password
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['role_id'] = 2; // Customer
        $data['phone'] = $data['phone'] ?? '';
        $data['address'] = $data['address'] ?? '';

        $userId = $userModel->create($data);

        if ($userId) {
            $token = $jwt->generateToken($userId, $data['email'], 'customer');
            echo json_encode([
                "success" => true,
                "message" => "Registration successful",
                "token" => $token,
                "user" => [
                    "id" => $userId,
                    "email" => $data['email'],
                    "first_name" => $data['first_name'],
                    "role" => "customer"
                ]
            ]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Registration failed - could not create user"]);
        }

    } elseif ($action === 'login') {
        if (empty($data['email']) || empty($data['password'])) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Email and password required"]);
            exit;
        }

        $user = $userModel->getByEmail($data['email']);

        if ($user && password_verify($data['password'], $user['password'])) {
            if (!$user['is_active']) {
                http_response_code(403);
                echo json_encode(["success" => false, "message" => "Account is deactivated"]);
                exit;
            }

            $token = $jwt->generateToken($user['id'], $user['email'], $user['role_name']);
            
            echo json_encode([
                "success" => true,
                "message" => "Login successful",
                "token" => $token,
                "user" => [
                    "id" => $user['id'],
                    "email" => $user['email'],
                    "role" => $user['role_name']
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Invalid email or password"]);
        }

    } else {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid action: $action"]);
    }

} catch (Exception $e) {
    // Catch ALL errors and return JSON
    error_log("AuthController Exception: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false, 
        "message" => "Server error: " . $e->getMessage()
    ]);
}
?>