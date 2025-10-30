<?php include_once('../../includes/header.php'); ?>
<?php include_once('../../includes/navbar.php'); ?>

<?php 
include_once(__DIR__ . '/../../config/db.php');
include_once('../../controllers/studentController.php'); 

$controller = new StudentController($conn);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($controller->register($first_name, $last_name, $email, $password)) {
        $success = "Registration successfull";
      } else {
      $error = "Registration failed please try again";
    }
}

?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-sm border-0">
        <div class="card-body p-4">
          <h3 class="text-center mb-4 text-primary">Student Registration</h3>

          <form action="" method="POST">
            <div class="mb-3">
              <label class="form-label">First Name</label>
              <input type="text" name="first_name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Last Name</label>
              <input type="text" name="last_name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>

            <!-- <div class="mb-3">
              <label class="form-label">Department</label>
              <input type="text" name="department" class="form-control" placeholder="e.g. Computer Science" required>
            </div> -->

            <button type="submit" class="btn btn-primary w-100">Register</button>

            <p class="mt-3 text-center">
              Already have an account? <a href="<?php echo BASE_URL; ?>views/student/login.php" class="text-decoration-none">Login</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('../../includes/footer.php'); ?>
