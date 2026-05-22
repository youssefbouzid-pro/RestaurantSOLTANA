<?php
require_once __DIR__ . '/../utils/JWT.php';
class AuthMiddleware {
    public function verifyToken() {
        $headers = getallheaders();
        $auth = isset($headers['Authorization']) ? $headers['Authorization'] : '';
        if (empty($auth)) {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Unauthorized"]);
            exit;
        }
        $jwt = str_replace('Bearer ', '', $auth);
        $jwtUtil = new JWT();
        $token = $jwtUtil->decodeToken($jwt);
        if (!$token) {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Invalid token"]);
            exit;
        }
        return $token;
    }
    
    public function verifyAdmin() {
        $user = $this->verifyToken();
        if ($user['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(["success" => false, "message" => "Admin only"]);
            exit;
        }
        return $user;
    }
}
?>