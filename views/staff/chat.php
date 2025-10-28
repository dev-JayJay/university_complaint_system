<?php include_once('../../includes/header.php'); ?>

<div class="wrapper">
  <?php include_once('../../includes/sidebar_staff.php'); ?>

  <div id="content">
    <div class="content-header d-flex justify-content-between align-items-center">
      <h4><i class="bi bi-chat-dots me-2 text-primary"></i> Student Chats</h4>
      <span class="badge bg-success">Live Support</span>
    </div>

    <div class="content-body">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <div class="row g-3">

            <!-- LEFT: Chat History -->
            <div class="col-md-4 col-lg-3 border-end">
              <h6 class="fw-bold mb-3 text-secondary">Student Chat History</h6>
              
              <div class="list-group chat-history-list">
                <a href="#" class="list-group-item list-group-item-action active">
                  <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1 text-dark">John Doe</h6>
                    <small class="text-muted">10m ago</small>
                  </div>
                  <p class="mb-1 text-muted small">I need help with course registration.</p>
                </a>

                <a href="#" class="list-group-item list-group-item-action">
                  <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1 text-dark">Jane Smith</h6>
                    <small class="text-muted">1h ago</small>
                  </div>
                  <p class="mb-1 text-muted small">Library access issue resolved?</p>
                </a>

                <a href="#" class="list-group-item list-group-item-action">
                  <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1 text-dark">Paul Adeyemi</h6>
                    <small class="text-muted">Yesterday</small>
                  </div>
                  <p class="mb-1 text-muted small">Thanks for your assistance earlier.</p>
                </a>
              </div>
            </div>

            <!-- RIGHT: Active Chat Window -->
            <div class="col-md-8 col-lg-9">
              <div class="chat-box p-3 rounded border" style="height: 450px; overflow-y: auto;">
                
                <!-- Example messages -->
                <div class="mb-3">
                  <div class="p-2 bg-light border rounded w-75">
                    Hello John, how can I assist you today?
                  </div>
                  <small class="text-muted d-block mt-1">You • 2:30 PM</small>
                </div>

                <div class="mb-3 text-end">
                  <div class="p-2 bg-primary text-white rounded w-75 ms-auto">
                    I need help with my course registration.
                  </div>
                  <small class="text-muted d-block mt-1">John Doe • 2:32 PM</small>
                </div>

              </div>

              <form class="mt-3 d-flex align-items-center" method="POST" action="#">
                <input type="text" name="message" class="form-control me-2" placeholder="Type your message..." required>
                <button class="btn btn-primary px-3" type="submit"><i class="bi bi-send"></i></button>
              </form>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('../../includes/footer.php'); ?>
