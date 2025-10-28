<?php include_once('../../includes/header.php'); ?>
<div class="wrapper">
  <?php include_once('../../includes/sidebar_staff.php'); ?>

  <div id="content">
    <div class="content-header d-flex justify-content-between align-items-center">
      <h4>Student Complaints</h4>
      <span class="badge bg-warning">Pending</span>
    </div>

    <div class="content-body">
      <div class="row">
        <!-- Complaints List -->
        <div class="col-md-5">
          <div class="card shadow-sm mb-3">
            <div class="card-header bg-primary text-white">
              Complaints Inbox
            </div>
            <ul class="list-group list-group-flush complaint-list">
              <li class="list-group-item d-flex justify-content-between align-items-start">
                <div>
                  <h6>John Doe</h6>
                  <small>Issue with exam schedule</small>
                </div>
                <span class="badge bg-danger rounded-pill">New</span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-start">
                <div>
                  <h6>Jane Smith</h6>
                  <small>Library access problem</small>
                </div>
                <span class="badge bg-warning rounded-pill">Pending</span>
              </li>
              <!-- More complaints -->
            </ul>
          </div>
        </div>

        <!-- Complaint Details -->
        <div class="col-md-7">
          <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
              Complaint Details
            </div>
            <div class="card-body">
              <h5 id="complaint-title">Select a complaint</h5>
              <p id="complaint-description">Click on a complaint from the list to see full details.</p>

              <div class="mt-3 d-flex justify-content-between">
                <button class="btn btn-success">Mark as Resolved</button>
                <button class="btn btn-primary">Reply</button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
<?php include_once('../../includes/footer.php'); ?>
