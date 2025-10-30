<?php include_once('../../includes/header.php'); ?>
<?php include_once('../../includes/navbar.php'); ?>

<?php 
include_once(__DIR__ . '/../../config/db.php');
include_once('../../controllers/staffController.php'); 

$controller = new StaffController($conn);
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
          <h3 class="text-center mb-4 text-primary fw-bold">Staff Registration</h3>

          <!-- Register Form -->
          <form action="" method="POST">

            <div class="mb-3">
              <label class="form-label">First Name</label>
              <input 
                type="text" 
                class="form-control" 
                name="first_name" 
                placeholder="Enter your first name" 
                required>
            </div>

            <div class="mb-3">
              <label class="form-label">Last Name</label>
              <input 
                type="text"
                class="form-control" 
                name="last_name" 
                placeholder="Enter your last name" 
                required>
            </div>

            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <input 
                type="email" 
                class="form-control" 
                name="email" 
                placeholder="Enter your university email" 
                required>
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input 
                type="password" 
                class="form-control" 
                name="password" 
                placeholder="Create a strong password" 
                required>
            </div>

            <!-- <div class="mb-3">
              <label class="form-label">Department</label>
              <input 
                type="text" 
                class="form-control" 
                name="department" 
                placeholder="e.g. Computer Science" 
                required>
            </div> -->

            <!-- <div class="mb-3">
              <label class="form-label">Role</label>
              <select class="form-select" name="role" required>
                <option value="">Select your role</option>
                <option value="Lecturer">Lecturer</option>
                <option value="Head of Department">Head of Department</option>
                <option value="Administrator">Administrator</option>
              </select>
            </div> -->

            <button type="submit" class="btn btn-primary w-100">Register</button>

            <p class="mt-3 text-center">
              Already have an account? 
              <a href="<?php echo BASE_URL; ?>views/staff/login.php" class="text-decoration-none text-primary fw-semibold">
                Login
              </a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('../../includes/footer.php'); ?>
