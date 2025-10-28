<?php include_once('includes/header.php'); ?>
<?php include_once('includes/navbar.php'); ?>

<!-- Hero Section -->
<header class="py-5 bg-primary text-white text-center">
  <div class="container">
    <h1 class="display-4 fw-bold">University Complaint Management System</h1>
    <p class="lead">Submit, track, and resolve complaints easily between students and staff.</p>
    <div class="mt-4">
      <a href="<?php echo BASE_URL; ?>views/student/login.php" class="btn btn-lg btn-light me-2">Student Portal</a>
      <a href="<?php echo BASE_URL; ?>views/staff/login.php" class="btn btn-lg btn-outline-light">Staff Portal</a>
    </div>
  </div>
</header>

<!-- Features Section -->
<section class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="mb-5 fw-bold">Why Use Our System?</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body p-4">
            <i class="bi bi-send-check fs-1 text-primary mb-3"></i>
            <h5 class="card-title fw-bold">Fast Submission</h5>
            <p class="card-text">Students can submit complaints quickly and efficiently, without unnecessary delays.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body p-4">
            <i class="bi bi-people fs-1 text-success mb-3"></i>
            <h5 class="card-title fw-bold">Seamless Communication</h5>
            <p class="card-text">Staff can interact directly with students via chat to resolve complaints promptly.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body p-4">
            <i class="bi bi-bar-chart fs-1 text-warning mb-3"></i>
            <h5 class="card-title fw-bold">Track & Monitor</h5>
            <p class="card-text">Keep track of all complaints, monitor progress, and ensure accountability.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Call-to-Action Section -->
<section class="py-5 text-white" style="background: url('assets/images/university-bg.jpg') center/cover no-repeat;">
  <div class="container text-center py-5" style="background-color: rgba(0,0,0,0.6); border-radius: 15px;">
    <h2 class="fw-bold mb-4">Ready to Get Started?</h2>
    <p class="lead mb-4">Join the platform today and streamline complaints management for your university.</p>
    <a href="<?php echo BASE_URL; ?>views/student/register.php" class="btn btn-lg btn-success me-2">Student Sign Up</a>
    <a href="<?php echo BASE_URL; ?>views/staff/register.php" class="btn btn-lg btn-outline-light">Staff Sign Up</a>
  </div>
</section>

<!-- Footer -->
<?php include_once('includes/footer.php'); ?>
