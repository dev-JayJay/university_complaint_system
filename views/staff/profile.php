<?php include_once('../../includes/header.php'); ?>
<div class="wrapper">
  <?php include_once('../../includes/sidebar_staff.php'); ?>

  <div id="content">
    <div class="content-header">
      <h4><i class="bi bi-person-circle me-2 text-primary"></i>My Profile</h4>
    </div>

    <div class="content-body">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="card profile-card shadow-sm">
            <div class="card-body text-center">
              <img src="../../assets/images/staff_avatar.png" alt="Profile Picture" class="rounded-circle mb-3" width="120">
              <h5 class="mb-1">Staff Name</h5>
              <p class="text-muted mb-3">staff.email@university.edu</p>

              <hr>

              <form>
                <div class="mb-3 text-start">
                  <label for="fullName" class="form-label">Full Name</label>
                  <input type="text" class="form-control" id="fullName" value="Staff Name">
                </div>

                <div class="mb-3 text-start">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" value="staff.email@university.edu" readonly>
                </div>

                <div class="mb-3 text-start">
                  <label for="phone" class="form-label">Phone</label>
                  <input type="text" class="form-control" id="phone" value="+1234567890">
                </div>

                <button type="submit" class="btn btn-primary w-100">Update Profile</button>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include_once('../../includes/footer.php'); ?>
