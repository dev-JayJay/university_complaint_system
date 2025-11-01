<?php
session_start();
include_once('../../includes/header.php'); 
include_once(__DIR__ . '/../../config/db.php');
include_once(__DIR__ . '/../../config/constants.php');
include_once('../../controllers/complaintController.php'); 
include_once('../../controllers/notificationController.php'); 

$controller = new ComplaintController($conn);
$notificationController = new NotificationController($conn);
$staff_id = $_SESSION['staff_id'];
$complaints_from_student = $controller->getAllStaffComplaints($staff_id);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update-status'])) {
  $complaint_id = $_POST['complaint_id'] ?? null;
  $status = $_POST['status'] ?? null;
  $student_id = $_POST['student_id'] ?? null;

  // notification payload
    $title = $notification_status_title;
    $notification = 'Your complain has be attented too and it is now ' . ' "' . $status . '"';
  if($complaint_id && $status) {
    $controller->updateComplaintStatus($complaint_id, $status);
    $notificationController->createNotification("student", $student_id, $title, $notification);

    $_SESSION['success'] = "Status updated successfully!";
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;

  } else {
    $_SESSION['error'] = "Please select a valid status.";
  }
}

?>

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
              <?php if(!empty($complaints_from_student)) : ?>
                <?php foreach($complaints_from_student as $index => $complaints) :?>
                  <li class="list-group-item d-flex justify-content-between align-items-start">
                    <div>
                      <h6><?= htmlspecialchars($complaints['student_first_name']) ?> <?= htmlspecialchars($complaints['student_last_name']) ?></h6>
                      <p><?= htmlspecialchars($complaints['subject']); ?></p>
                      <div class="d-flex justify-content-between">
                        <small>Date: <?= htmlspecialchars($complaints['created_at'])?></small>
                        <button class="btn btn-primary border get-complaint-btn" data-id="<?= htmlspecialchars($complaints['complaint_id']) ?>">view details</button>
                      </div>
                    </div>
                    <p>
                      <?php 
                        $status = $complaints['status'];
                        $badge_class = match($status) {
                            'Pending' => 'bg-warning text-dark',
                            'Resolved' => 'bg-success',
                            'Rejected' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                      ?>
                      <span class="badge <?= $badge_class ?>"><?= $status ?></span>
                    </p>
                  </li>
                <?php endforeach; ?>
              <?php else : ?>
                <h5 class="text-center">No complaints found.</h5>
              <?php endif; ?>
            </ul>
          </div>
        </div>

        <!-- Complaint Details -->
        <div class="col-md-7">
          <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
              Complaint Details
            </div>
            <?php if(isset($_SESSION['success'])): ?>
              <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            <?php if(isset($_SESSION['error'])): ?>
              <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <div class="card-body">
              <div class="d-flex gap-1">
                <h6 id="student_first_name"></h6> <h6 id="student_last_name"></h6>
              </div>
              <h5 id="complaint-title">Select a complaint</h5>
              <p id="complaint-description">Click on a complaint from the list to see full details.</p>

              <div class="mt-3 d-flex justify-content-end">
                <button id="reply-btn" class="btn btn-primary">Reply</button>
              </div>
              <form method="POST" class="col-12 my-4 d-flex justify-content-between align-items-center">
                <div class="col-md-9">
                  <select class="form-select" id="status" name="status" required>
                    <option>Update complaint status</option>
                    <option value="Pending">Pending</option>
                    <option value="Rejected">Rejected</option>
                    <option value="Resolved">Resolved</option>
                  </select>
                </div>
                <input type="hidden" name="complaint_id" id="complaint-id">
                <input type="hidden" name="student_id" id="student-id">
                <button id="resolve-btn" name="update-status" class="btn btn-success">Update</button>
              </form>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('click', async (e) => {
    if(e.target.classList.contains('get-complaint-btn')) {
      const complaint_id = e.target.dataset.id;
        try {
           const response = await fetch(`../../ajax/complaint.php?complaint_id=${complaint_id}`);
            const data = await response.json();
            
              if (!data.error) {
                const complaint = data[0];
                document.getElementById('student_first_name').textContent = complaint.student_first_name;
                document.getElementById('student_last_name').textContent = complaint.student_last_name;
                document.getElementById('complaint-title').textContent = complaint.subject;
                document.getElementById('complaint-description').textContent = complaint.description;
                document.getElementById('complaint-id').value = complaint.complaint_id;
                document.getElementById('student-id').value = complaint.student_id;
                document.getElementById('resolve-btn').disabled = false;
                document.getElementById('reply-btn').disabled = false;

              } else {

                document.getElementById('student_first_name').textContent = null;
                document.getElementById('student_last_name').textContent = null;
                document.getElementById('complaint-title').textContent = "Select a complaint";
                document.getElementById('complaint-description').textContent = "Click on a complaint from the list to see full details.";
                document.getElementById('complaint-id').value = null;
                document.getElementById('student-id').value = null;
                document.getElementById('resolve-btn').disabled = true;
                document.getElementById('reply-btn').disabled = true;
              }
        } catch (error) {
          console.error('Error fetching complaint:', error);
        }
    }
  });
</script>
<?php include_once('../../includes/footer.php'); ?>
