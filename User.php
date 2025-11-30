<?php
require_once 'Database.php';

class User {
    private $conn;
    private $table_name = "users";

    public $matric;
    public $name;
    public $password;
    public $role;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Create user
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                 SET matric=?, name=?, password=?, role=?";
        
        $stmt = $this->conn->prepare($query);
        
        // Hash password
        $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
        
        $stmt->bind_param("ssss", $this->matric, $this->name, $hashed_password, $this->role);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Check if matric exists
    public function matricExists() {
        $query = "SELECT matric FROM " . $this->table_name . " WHERE matric = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $this->matric);
        $stmt->execute();
        $stmt->store_result();
        
        return $stmt->num_rows > 0;
    }

    // Login user
    public function login() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE matric = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $this->matric);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if(password_verify($this->password, $user['password'])) {
                $this->name = $user['name'];
                $this->role = $user['role'];
                return $user;
            }
        }
        return false;
    }

    // Read all users
    public function readAll() {
        $query = "SELECT matric, name, role FROM " . $this->table_name . " ORDER BY name";
        $result = $this->conn->query($query);
        return $result;
    }

    // Get single user
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE matric = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $this->matric);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Update user
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                 SET name=?, role=? 
                 WHERE matric=?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sss", $this->name, $this->role, $this->matric);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete user
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE matric = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $this->matric);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>