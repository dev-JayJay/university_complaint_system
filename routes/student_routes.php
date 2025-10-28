
<?php
include_once(__DIR__ . '/../controllers/studentController.php');
$controller = new StudentController($conn);

$action = $_GET['action'] ?? 'login';

switch ($action) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login($_POST['email'], $_POST['password']);
        }
        include('../views/student/login.php');
        break;

    case 'dashboard':
        include('views/student/dashboard.php');
        break;

    // etc...
}
