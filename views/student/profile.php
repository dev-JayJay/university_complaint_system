<?php include_once('../../includes/header.php'); ?>

<div class="wrapper">
  <?php include_once('../../includes/sidebar_student.php'); ?>

  <div id="content">
    <div class="content-header d-flex justify-content-between align-items-center">
      <h4><i class="bi bi-person-circle me-2 text-primary"></i> My Profile</h4>
      <span class="badge bg-primary">Account Info</span>
    </div>

    <div class="content-body">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <div class="text-center mb-4">
                <img src="../../assets/images/profile_default.png" alt="Profile Photo" class="rounded-circle shadow-sm" width="120" height="120">
                <h5 class="mt-3 mb-0 text-primary">John Doe</h5>
                <p class="text-muted mb-0">Matric No: <strong>UCS/2021/0123</strong></p>
              </div>

              <hr>

              <form action="../../controllers/StudentController.php" method="POST">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="fullName" class="form-label">Full Name</label>
                    <input type="text" id="fullName" name="full_name" class="form-control" value="John Doe" required>
                  </div>

                  <div class="col-md-6">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" value="johndoe@email.com" required>
                  </div>

                  <div class="col-md-6">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" id="phone" name="phone" class="form-control" value="+234 801 234 5678">
                  </div>

                  <div class="col-md-6">
                    <label for="department" class="form-label">Department</label>
                    <input type="text" id="department" name="department" class="form-control" value="Computer Science">
                  </div>

                  <div class="col-md-6">
                    <label for="faculty" class="form-label">Faculty</label>
                    <input type="text" id="faculty" name="faculty" class="form-control" value="Science">
                  </div>

                  <div class="col-md-6">
                    <label for="password" class="form-label">Change Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter new password (optional)">
                  </div>

                  <div class="col-12 text-end">
                    <button type="submit" name="update_profile" class="btn btn-primary px-4">
                      <i class="bi bi-save me-1"></i> Save Changes
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('../../includes/footer.php'); ?>
