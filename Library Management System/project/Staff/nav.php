<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
?>
<ul class="nav nav-pills flex-column mb-auto">
  <li class="nav-item py-1">
    <a href="manage-requests.php" class="nav-link" style="color: white;">
      Manage  Requests
    </a>
  </li>
  <li class="nav-item py-1">
    <a href="logout.php" class="nav-link" style="color: white;">
      Logout
    </a>
  </li>
</ul>