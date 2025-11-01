<?php
session_start();
include_once('../../includes/header.php');
?>

<?php
include_once(__DIR__ . '/../../config/db.php');
include_once(__DIR__ . '/../../config/constants.php');
include_once('../../controllers/complaintController.php'); 
include_once('../../controllers/notificationController.php'); 

$student_id = $_SESSION['student_id'];
$controller = new ComplaintController($conn);
$notificationController = new NotificationController($conn);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $staff_id = $_POST['staff_id'] ?? '';
    $department_id = $_POST['department_id'] ?? '';
    $faculty_id = $_POST['faculty_id'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $description = $_POST['description'] ?? '';
    $status = 'Pending';

    // notification payload
    $title = $complaint_notification_title;
    $notification = 'You have a new complain from ' . $_SESSION['student_name'] . ' "' . $subject . '"';
    $notificationRepsonse = $notificationController->createNotification("staff", $staff_id, $title, $notification);

    if (!$controller->createComplaint($student_id, $staff_id, $department_id, $faculty_id, $subject, $description, $status) || !$notificationRepsonse) {
      $error = "An error occurd trying to create a complain please try again";
    }
}
?>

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
          <h5 class="card-title mb-4 text-primary">New Complaint Details</h5>

          <form action="" method="POST">
            <div class="row g-3">
              <div class="col-md-6">
                <!-- <label for="category" class="form-label">Staff Faculty</label> -->
                <select class="form-select" id="faculty_id" name="faculty_id" required>
                  <option>Select Staff Faculty</option>
                  <option value="1">Science</option>
                  <option value="2">Social Science</option>
                  <option value="3">Commerce</option>
                </select>
              </div>

              <div class="col-md-6">
                <!-- <label for="category" class="form-label">Staff Department</label> -->
                <select class="form-select" id="department_id" name="department_id" required>
                  <option >Select Staff Department</option>
                  <option value="1">Computer Science</option>
                  <option value="2">Physics</option>
                  <option value="3">Mathematics</option>
                </select>
              </div>
            
              <div class="col-md-6">
                <label for="category" class="form-label">Staff</label>
                <select class="form-select" id="staff_id" name="staff_id" required>
                  <option>Select Staff</option>
                  <option value="1">John Jonathan</option>
                  <option value="2">Moses Bulus</option>
                  <option value="3">Kindness</option>
                </select>
              </div>

              <div class="col-md-6">
                <label for="category" class="form-label">Category</label>
                <select class="form-select" id="category" name="category" required>
                  <option >Select category</option>
                  <option value="1">Academic</option>
                  <option value="2">Facility</option>
                  <option value="3">Finance</option>
                  <option value="4">Other</option>
                </select>
              </div>

              <div class="col-12">
                <label for="subject" class="form-label">Complaint Title</label>
                <input type="text" class="form-control" id="subject" name="subject" placeholder="Enter a short title" required>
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
