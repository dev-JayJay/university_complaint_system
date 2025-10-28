<?php include_once('../../includes/header.php'); ?>

<div class="wrapper">
  <?php include_once('../../includes/sidebar_student.php'); ?>

  <div id="content">
    <div class="content-header d-flex justify-content-between align-items-center">
      <h4><i class="bi bi-bell me-2 text-info"></i> Notifications</h4>
      <span class="badge bg-info text-dark">Latest Updates</span>
    </div>

    <div class="content-body">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title mb-4 text-info">Recent Notifications</h5>

          <div class="list-group">
            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-start">
              <div class="ms-2 me-auto">
                <div class="fw-bold">Complaint Resolved</div>
                Your complaint on "Course Registration Error" has been successfully resolved.
              </div>
              <span class="badge bg-success rounded-pill">New</span>
            </a>

            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-start">
              <div class="ms-2 me-auto">
                <div class="fw-bold">Response Received</div>
                Staff replied to your complaint about "Hostel Maintenance Issue".
              </div>
              <small class="text-muted">2 hours ago</small>
            </a>

            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-start">
              <div class="ms-2 me-auto">
                <div class="fw-bold">New Announcement</div>
                "Student Portal Maintenance" will take place on October 31.
              </div>
              <small class="text-muted">Yesterday</small>
            </a>

            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-start">
              <div class="ms-2 me-auto">
                <div class="fw-bold">Complaint Status Updated</div>
                Your "Fee Refund Request" has been marked as Success ✅
              </div>
              <small class="text-muted">3 days ago</small>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('../../includes/footer.php'); ?>
