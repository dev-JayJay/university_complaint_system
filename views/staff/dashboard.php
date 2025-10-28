<?php include_once('../../includes/header.php'); ?>

<div class="wrapper">
  <?php include_once('../../includes/sidebar_staff.php'); ?>

  <div id="content">
    <div class="content-header d-flex justify-content-between align-items-center">
      <h4>Welcome, <strong>Staff Member</strong></h4>
      <span class="badge bg-success">Online</span>
    </div>

    <div class="content-body">

      <!-- Top Stats Cards -->
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle text-warning fs-2 me-3"></i>
                <div>
                  <h5 class="card-title mb-0">Pending Complaints</h5>
                  <h3 class="fw-bold text-warning">12</h3>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <i class="bi bi-chat-dots text-primary fs-2 me-3"></i>
                <div>
                  <h5 class="card-title mb-0">Active Chats</h5>
                  <h3 class="fw-bold text-primary">8</h3>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <i class="bi bi-person-check text-success fs-2 me-3"></i>
                <div>
                  <h5 class="card-title mb-0">Profile Updates</h5>
                  <h3 class="fw-bold text-success">3</h3>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Complaints Table -->
      <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom">
          <h5 class="mb-0">Recent Complaints</h5>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table mb-0">
              <thead class="table-light">
                <tr>
                  <th>Complaint ID</th>
                  <th>Student</th>
                  <th>Subject</th>
                  <th>Status</th>
                  <th>Submitted</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>#C0012</td>
                  <td>John Doe</td>
                  <td>Course Registration Issue</td>
                  <td><span class="badge bg-warning">Pending</span></td>
                  <td>Oct 25, 2025</td>
                  <td><a href="complaints.php" class="btn btn-sm btn-primary">View</a></td>
                </tr>
                <tr>
                  <td>#C0011</td>
                  <td>Jane Smith</td>
                  <td>Library Access</td>
                  <td><span class="badge bg-success">Resolved</span></td>
                  <td>Oct 24, 2025</td>
                  <td><a href="complaints.php" class="btn btn-sm btn-primary">View</a></td>
                </tr>
                <tr>
                  <td>#C0010</td>
                  <td>Paul Adeyemi</td>
                  <td>Exam Schedule Conflict</td>
                  <td><span class="badge bg-danger">Rejected</span></td>
                  <td>Oct 23, 2025</td>
                  <td><a href="complaints.php" class="btn btn-sm btn-primary">View</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="row g-3">
        <div class="col-md-4">
          <a href="complaints.php" class="text-decoration-none">
            <div class="card shadow-sm border-0 text-center p-3">
              <i class="bi bi-exclamation-triangle fs-1 text-warning mb-2"></i>
              <h6 class="mb-0 fw-bold">Manage Complaints</h6>
            </div>
          </a>
        </div>
        <div class="col-md-4">
          <a href="chat.php" class="text-decoration-none">
            <div class="card shadow-sm border-0 text-center p-3">
              <i class="bi bi-chat-dots fs-1 text-primary mb-2"></i>
              <h6 class="mb-0 fw-bold">Go to Chat</h6>
            </div>
          </a>
        </div>
        <div class="col-md-4">
          <a href="profile.php" class="text-decoration-none">
            <div class="card shadow-sm border-0 text-center p-3">
              <i class="bi bi-person-circle fs-1 text-success mb-2"></i>
              <h6 class="mb-0 fw-bold">Update Profile</h6>
            </div>
          </a>
        </div>
      </div>

    </div>
  </div>
</div>

<?php include_once('../../includes/footer.php'); ?>
