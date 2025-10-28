<?php include_once('../../includes/header.php'); ?>
<?php include_once('../../includes/navbar.php'); ?>

<?php
include_once(__DIR__ . '/../../config/db.php');
include_once('../../controllers/studentController.php'); 

$controller = new StudentController($conn);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!$controller->login($email, $password)) {
        $error = "Invalid email or password";
    }
}
?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card shadow-sm border-0">
        <div class="card-body p-4">
          <h3 class="text-center mb-4 text-primary">Student Login</h3>
          <p class="text-danger text-center"><?php echo $error ?></p>
          <form action="" method="POST">
            <div class="mb-3">
              <label for="email" class="form-label">Email address</label>
              <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>

            <p class="mt-3 text-center">
              Don’t have an account? <a href="<?php echo BASE_URL; ?>views/student/register.php" class="text-decoration-none">Register</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('../../includes/footer.php'); ?>
