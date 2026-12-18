<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

$page_title = isset($page_title) ? $page_title : "PixelStock | Free Stock Media";
$base_path = isset($base_path) ? $base_path : "";
$admin_panel = !empty($admin_panel);
?>
<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo htmlspecialchars($page_title, ENT_QUOTES, "UTF-8"); ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
	<nav class="navbar navbar-expand-lg navbar-dark bg-success">
		<div class="container">
			<a class="navbar-brand fw-bold" href="<?php echo $base_path; ?>index.php">PixelStock</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="mainNavigation">
				<ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
					<li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>index.php">Home</a></li>
					<li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>gallery.php">Gallery</a></li>
					<?php if (!empty($_SESSION['user_id'])) { ?>
						<?php if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") { ?>
						<li class="nav-item"><a class="nav-link" href="<?php echo $admin_panel ? 'platform_dashboard.php' : 'Admin/platform_dashboard.php'; ?>">Admin dashboard</a></li>
						<li class="nav-item"><a class="nav-link" href="<?php echo $admin_panel ? 'platform_reports.php' : 'Admin/platform_reports.php'; ?>">Reports</a></li>
						<?php } else { ?>
							<li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>add-media.php">Add Media</a></li>
							<li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>dashboard.php">Dashboard</a></li>
							<li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>favorites.php">Favorites</a></li>
							<li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>profile.php">My Profile</a></li>
						<?php } ?>
						<li class="nav-item"><a class="btn btn-outline-light" href="<?php echo $base_path; ?>logout.php">Log out</a></li>
					<?php } else { ?>
						<li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>login.php">Log in</a></li>
						<li class="nav-item"><a class="btn btn-light rounded-pill px-4" href="<?php echo $base_path; ?>register.php">Join free</a></li>
					<?php } ?>
				</ul>
			</div>
		</div>
	</nav>
