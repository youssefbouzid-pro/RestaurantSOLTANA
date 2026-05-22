<?php
class User {
    private $conn;
    public function __construct($db) { $this->conn = $db; }
    
    public function create($data) {
        $query = "INSERT INTO users (email,password,first_name,last_name,phone,address,role_id) 
                  VALUES (:email,:password,:first_name,:last_name,:phone,:address,:role_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute($data);
        return $this->conn->lastInsertId();
    }
    
    public function getByEmail($email) {
        $stmt = $this->conn->prepare("SELECT u.*,r.name as role_name FROM users u LEFT JOIN roles r ON u.role_id=r.id WHERE u.email=:email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }
    
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id=:id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    public function update($id, $data) {
        $query = "UPDATE users SET first_name=:first_name,last_name=:last_name,phone=:phone,address=:address";
        if (!empty($data['password'])) $query .= ",password=:password";
        $query .= " WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(array_merge($data, ['id' => $id]));
        return true;
    }
    
    public function getAll() {
        $stmt = $this->conn->prepare("SELECT u.*,r.name as role_name FROM users u LEFT JOIN roles r ON u.role_id=r.id ORDER BY u.created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>