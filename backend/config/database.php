<?php
// Show errors for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

class Database {
    private $host = "localhost";
    private $db_name = "sultana_restaurant";
    private $username = "root";
    private $password = ""; // XAMPP default is empty
    public $conn;

    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch(PDOException $e) {
            // Return JSON error instead of plain text
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode([
                "success" => false, 
                "message" => "Database connection failed: " . $e->getMessage()
            ]);
            exit;
        }
        
        return $this->conn;
    }
}
?>