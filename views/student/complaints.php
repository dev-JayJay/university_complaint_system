<?php
session_start();
include_once('../../includes/header.php');
include_once(__DIR__ . '/../../config/db.php');
include_once('../../controllers/complaintController.php'); 

$controller = new ComplaintController($conn);
$student_id = $_SESSION['student_id'];
$complaints = $controller->getAllComplaintsByStudent($student_id);


?>
<div class="wrapper">
  <?php include_once('../../includes/sidebar_student.php'); ?>

  <div id="content">
    <div class="content-header d-flex justify-content-between align-items-center">
      <h4><i class="bi bi-list-check me-2 text-warning"></i> My Complaints</h4>
      <span class="badge bg-warning text-dark">Tracking</span>
    </div>

    <div class="content-body">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title mb-4 text-warning">Complaint History</h5>

          <div class="table-responsive">
            <table class="table align-middle table-hover">
              <thead class="table-dark">
                <tr>
                  <th>#</th>
                  <th>Title</th>
                  <th>Category</th>
                  <th>Status</th>
                  <th>Date Submitted</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($complaints)) : ?>
                    <?php foreach ($complaints as $index => $complaint) : ?>
                        <tr>
                            <td><?= (int)$index + 1 ?></td>
                            <td><?= htmlspecialchars($complaint['subject']) ?></td>
                            <td>
                                <?php 
                                    // Assuming you store categories in department/faculty
                                    echo htmlspecialchars($complaint['department_id']); 
                                ?>
                            </td>
                            <td>
                                <?php 
                                    $status = $complaint['status'];
                                    $badge_class = match($status) {
                                        'Pending' => 'bg-warning text-dark',
                                        'Resolved' => 'bg-success',
                                        'Rejected' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                ?>
                                <span class="badge <?= $badge_class ?>"><?= $status ?></span>
                            </td>
                            <td><?= date('Y-m-d', strtotime($complaint['created_at'])) ?></td>
                            <td>
                                <a href="chat.php?complaint_id=<?= $complaint['complaint_id'] ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-chat-dots me-1"></i> Chat
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="6" class="text-center">No complaints found.</td>
                    </tr>
                <?php endif; ?>
              </tbody>
              <!-- <tbody>
                <tr>
                  <td>1</td>
                  <td>Library Wi-Fi not working</td>
                  <td>Facility</td>
                  <td><span class="badge bg-warning text-dark">Pending</span></td>
                  <td>2025-10-27</td>
                  <td><a href="chat.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-chat-dots me-1"></i> Chat</a></td>
                </tr>
                <tr>
                  <td>2</td>
                  <td>Course registration error</td>
                  <td>Academic</td>
                  <td><span class="badge bg-success">Resolved</span></td>
                  <td>2025-10-20</td>
                  <td><a href="chat.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye me-1"></i> View</a></td>
                </tr>
                <tr>
                  <td>3</td>
                  <td>Hostel maintenance issue</td>
                  <td>Facility</td>
                  <td><span class="badge bg-danger">Rejected</span></td>
                  <td>2025-10-10</td>
                  <td><a href="chat.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-chat-left-text me-1"></i> Follow-up</a></td>
                </tr>
              </tbody> -->
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('../../includes/footer.php'); ?>
