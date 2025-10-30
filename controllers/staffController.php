<?php
// controllers/StaffController.php
include_once(__DIR__ . '/../models/staff.php');
include_once(__DIR__ . '/../config/constants.php');

class StaffController {
    private $staffModel;

    public function __construct($db) {
        $this->staffModel = new Staff($db);
    }

    // Handle login
    public function login($email, $password) {
        $user = $this->staffModel->login($email, $password);
        if ($user) {
            session_start();
            $_SESSION['staff_id'] = $user['staff_id'];
            $_SESSION['staff_name'] = $user['first_name'] . ' ' . $user['last_name'];
            print_r($user);
            
            header('Location: ' . BASE_URL . 'views/staff/dashboard.php');
            exit;
        }
        return false;
    }

    // Handle registration
    public function register($first_name, $last_name, $email, $password) {
        return $this->staffModel->register($first_name, $last_name, $email, $password);
    }

}

