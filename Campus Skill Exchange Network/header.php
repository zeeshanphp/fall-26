<?php
session_start();
?>
<!doctype html>
<html lang="">

<head>
	<title>TUTOR FINDER</title>
	<link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body class="bg-light">
	<nav class="navbar navbar-expand navbar-dark shadow-sm" style="background-color: #1f1d18; border-bottom: 3px solid #ffc107;">
		<div class="container">
			<a class="navbar-brand fw-bold fs-4 text-white" href="index.php">
				Tutors <span class="text-warning">Hut</span>
			</a>
			<div class="ms-auto">
				<nav class="navbar navbar-expand navbar-dark">
					<div class="container">
						<ul class="navbar-nav primary-nav">
							<li class="nav-item">
								<a class="nav-link text-white" href="home.php">HOME</a>
							</li>
							<li class="nav-item">
								<a class="nav-link text-white" href="skills.php">SKILLS</a>
							</li>
							<li class="nav-item">
								<a class="nav-link text-white" href="search-skills.php">SEARCH SKILLS</a>
							</li>

							<?php if (empty($_SESSION['user_id'])) { ?>
								
								<li class="nav-item">
									<a class="nav-link text-white" href="signin.php">LOGIN</a>
								</li>
								<li class="nav-item">
									<a class="nav-link text-white" href="signup.php">REGISTER</a>
								</li>
							<?php } else { ?>
								<li class="nav-item">
									<a class="nav-link text-white" href="my_profile.php">MY PROFILE</a>
								</li>
								<li class="nav-item">
									<a class="nav-link text-white" href="my_hiering.php">MY HIERING</a>
								</li>
								<li class="nav-item">
									<a class="nav-link text-white" href="logout.php">LOGOUT</a>
								</li>
							<?php } ?>
						</ul>
					</div>
				</nav>
			</div>
		</div>
	</nav>