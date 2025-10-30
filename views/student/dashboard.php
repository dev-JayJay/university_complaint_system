<?php include_once('../../includes/header.php'); ?>

<?php ?>
<div class="wrapper">
  <?php include_once('../../includes/sidebar_student.php'); ?>

  <div id="content">
    <div class="content-header d-flex justify-content-between align-items-center">
      <h4>Welcome, <strong>Student Name</strong></h4>
      <span class="badge bg-success">Active</span>
    </div>

    <div class="content-body">
      <!-- Dashboard Cards -->
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card text-center shadow-sm border-0">
            <div class="card-body">
              <i class="bi bi-pencil-square text-primary fs-2 mb-2"></i>
              <h5 class="card-title">New Complaint</h5>
              <p class="text-muted">Submit a new complaint to staff.</p>
              <a href="new_complaint.php" class="btn btn-primary btn-sm">Create</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-center shadow-sm border-0">
            <div class="card-body">
              <i class="bi bi-list-check text-warning fs-2 mb-2"></i>
              <h5 class="card-title">Track Complaints</h5>
              <p class="text-muted">View and track all your complaints.</p>
              <a href="complaints.php" class="btn btn-warning btn-sm">View</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-center shadow-sm border-0">
            <div class="card-body">
              <i class="bi bi-chat-dots text-success fs-2 mb-2"></i>
              <h5 class="card-title">Chat with Staff</h5>
              <p class="text-muted">Communicate with staff about your complaints.</p>
              <a href="chat.php" class="btn btn-success btn-sm">Chat</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('../../includes/footer.php'); ?>
