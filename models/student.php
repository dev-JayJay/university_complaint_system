<?php 

class Student {
    private $conn;
    private $table_name = 'students';

    public function  __construct($db) {
        $this->conn = $db;
    }

    public function findByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table_name} WHERE email = ?");
        $stmt->execute([$email]);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

       return $result ? true : false;
    }

    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table_name} WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        } else {
            return false;
        }
    } 

    public function register($first_name, $last_name, $email, $password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT into {$this->table_name} (first_name, last_name, email, password) VALUES ( ?, ?, ?, ? )" );
        return $stmt->execute([$first_name, $last_name, $email, $hashed_password]);
    }
    
}