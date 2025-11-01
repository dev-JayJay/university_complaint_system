<?php
session_start();
$student_id = $_SESSION['student_id'];
include_once('../../includes/header.php');
include_once(__DIR__ . '/../../config/db.php');
include_once('../../controllers/notificationController.php');


$controller = new NotificationController($conn);
$notifications = $controller->readNotifications($student_id);

?>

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
            <?php if(!empty($notifications)) : ?>
              <?php foreach($notifications as $index => $notification) :?>
                <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-start">
                  <div class="ms-2 me-auto">
                    <div class="fw-bold"><?= htmlspecialchars($notification['title']); ?></div>
                    <?= htmlspecialchars($notification['notification']); ?>
                  </div>
                  <div class="d-flex flex-column">
                    <span class="badge bg-success rounded-pill"><?= $notification['is_read'] ? "Mark as read" : "Read"; ?></span>
                    <span class="text-muted"><?= htmlspecialchars($notification['created_at'])?></span>
                  </div>
                </a>
              <?php endforeach; ?>
            <?php else :?>
              <h5 class="text-center">You currently have no Notification.</h5>
            <?php endif;?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('../../includes/footer.php'); ?>
