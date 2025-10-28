<?php include_once('../../includes/header.php'); ?>

<div class="wrapper">
  <?php include_once('../../includes/sidebar_student.php'); ?>

  <div id="content">
    <div class="content-header d-flex justify-content-between align-items-center">
      <h4><i class="bi bi-pencil-square me-2 text-primary"></i> Submit a New Complaint</h4>
      <span class="badge bg-primary">Complaint Form</span>
    </div>

    <div class="content-body">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title mb-4 text-primary">Complaint Details</h5>

          <form action="../../controllers/ComplaintController.php" method="POST">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="title" class="form-label">Complaint Title</label>
                <input type="text" class="form-control" id="title" name="title" placeholder="Enter a short title" required>
              </div>

              <div class="col-md-6">
                <label for="category" class="form-label">Category</label>
                <select class="form-select" id="category" name="category" required>
                  <option value="">Select category</option>
                  <option value="academic">Academic</option>
                  <option value="facility">Facility</option>
                  <option value="finance">Finance</option>
                  <option value="other">Other</option>
                </select>
              </div>

              <div class="col-12">
                <label for="description" class="form-label">Complaint Description</label>
                <textarea class="form-control" id="description" name="description" rows="5" placeholder="Describe your issue in detail" required></textarea>
              </div>

              <div class="col-12 d-flex justify-content-end">
                <button type="submit" name="submit_complaint" class="btn btn-primary px-4">
                  <i class="bi bi-send me-1"></i> Submit
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('../../includes/footer.php'); ?>
