<?php
// controllers/StudentController.php
include_once(__DIR__ . '/../models/student.php');
include_once(__DIR__ . '/../config/constants.php');

class StudentController {
    private $studentModel;

    public function __construct($db) {
        $this->studentModel = new Student($db);
    }

    // Handle login
    public function login($email, $password) {
        $user = $this->studentModel->login($email, $password);
        if ($user) {
            session_start();
            $_SESSION['student_id'] = $user['student_id'];
            $_SESSION['student_name'] = $user['first_name'] . ' ' . $user['last_name'];
            
            header('Location: ' . BASE_URL . 'views/student/dashboard.php');
            exit;
            // return $user;
        }
        return false;
    }

    // Handle registration
    public function register($first_name, $last_name, $email, $password) {
        return $this->studentModel->register($first_name, $last_name, $email, $password);
    }

}

