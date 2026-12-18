<?php
include '../connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
	header('location:../login.php');
	exit;
}

$users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"));
$uploads = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM media"));
$downloads = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(downloads_count), 0) AS total FROM media"));
$reports = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM reports WHERE status='open'"));
$pendingMedia = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM media WHERE status='pending'"));
$page_title = "Admin Dashboard | PixelStock";
include 'header.php';
?>
	<div class="col-md-10 px-4 py-4">
	<div class="d-flex justify-content-between align-items-center mb-4">
		<div><p class="text-uppercase small text-secondary mb-1">Administration</p><h1 class="h2 mb-0">Dashboard</h1></div>
		<a href="platform_reports.php" class="btn btn-outline-primary">Review reports</a>
	</div>
	<div class="row g-3">
		<div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body"><p class="text-secondary mb-1">Registered users</p><p class="display-6 mb-0"><?php echo number_format((int)$users['total']); ?></p></div></div></div>
		<div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body"><p class="text-secondary mb-1">Media uploads</p><p class="display-6 mb-0"><?php echo number_format((int)$uploads['total']); ?></p></div></div></div>
		<div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body"><p class="text-secondary mb-1">Downloads</p><p class="display-6 mb-0"><?php echo number_format((int)$downloads['total']); ?></p></div></div></div>
		<div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body"><p class="text-secondary mb-1">Open reports</p><p class="display-6 mb-0"><?php echo number_format((int)$reports['total']); ?></p></div></div></div>
		<div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body"><p class="text-secondary mb-1">Pending media</p><p class="display-6 mb-0"><?php echo number_format((int)$pendingMedia['total']); ?></p></div></div></div>
	</div>
	<div class="card mt-4"><div class="card-body"><h2 class="h5">Admin tools</h2><p class="mb-0"><a href="manage_media.php">Review media and manage featured uploads</a> · <a href="platform_reports.php">Review content reports</a></p></div></div>
	</div>
<?php include 'footer.php'; ?>
