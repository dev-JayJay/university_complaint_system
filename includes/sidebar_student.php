<nav id="sidebar">
  <div class="sidebar-header">
    🎓 Student Panel
  </div>
  <ul class="list-unstyled">
    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
      <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    </li>
    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'new_complaint.php' ? 'active' : ''; ?>">
      <a href="new_complaint.php"><i class="bi bi-pencil-square me-2"></i> New Complaint</a>
    </li>
    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'complaints.php' ? 'active' : ''; ?>">
      <a href="complaints.php"><i class="bi bi-list-check me-2"></i> My Complaints</a>
    </li>
    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'chat.php' ? 'active' : ''; ?>">
      <a href="chat.php"><i class="bi bi-chat-dots me-2"></i> Chat</a>
    </li>
    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'notifications.php' ? 'active' : ''; ?>">
      <a href="notifications.php"><i class="bi bi-bell me-2"></i> Notifications</a>
    </li>

    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
      <a href="profile.php"><i class="bi bi-person-circle me-2"></i> Profile</a>
    </li>

    <li><a href="../../logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
  </ul>
</nav>
