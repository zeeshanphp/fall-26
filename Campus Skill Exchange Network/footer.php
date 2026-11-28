</body>
<footer class="text-white" style="background-color: #1f1d18; border-top: 3px solid #ffc107;">
	<div class="container">
		<div class="row g-4">
			<!-- Brand / About -->
			<div class="col-md-5">
				<h4 class="fw-bold mb-3">Tutors <span class="text-warning">Hut</span></h4>
				<p class="small" style="color: #e0dccf;">
					Connecting students with qualified and experienced tutors for personalized learning and academic success.
				</p>
			</div>

			<!-- Quick Links -->
			<div class="col-md-3">
				<h6 class="text-warning fw-bold text-uppercase mb-3">Quick Links</h6>
				<ul class="list-unstyled small">
					<li class="mb-2"><a href="home.php" class="text-decoration-none text-light">Home</a></li>
					<li class="mb-2"><a href="tutors.php" class="text-decoration-none text-light">Tutors</a></li>
					<li class="mb-2"><a href="search-tutor.php" class="text-decoration-none text-light">Search Tutors</a></li>
				</ul>
			</div>

			<!-- Account / Portals -->
			<div class="col-md-4">
				<h6 class="text-warning fw-bold text-uppercase mb-3">Portals & Account</h6>
				<ul class="list-unstyled small">
					<?php if (empty($_SESSION['studentId'])) { ?>
						<li class="mb-2"><a href="signin.php" class="text-decoration-none text-light">Student Login</a></li>
						<li class="mb-2"><a href="signup.php" class="text-decoration-none text-light">Student Register</a></li>
						<li class="mb-2"><a href="Tutor/" class="text-decoration-none text-light">Tutor Portal</a></li>
						<li class="mb-2"><a href="Admin/" class="text-decoration-none text-light">Admin Panel</a></li>
					<?php } else { ?>
						<li class="mb-2"><a href="my_profile.php" class="text-decoration-none text-light">My Profile</a></li>
						<li class="mb-2"><a href="my_hiering.php" class="text-decoration-none text-light">My Hiering</a></li>
						<li class="mb-2"><a href="logout.php" class="text-decoration-none text-warning">Logout</a></li>
					<?php } ?>
				</ul>
			</div>
		</div>

		<hr class="my-4" style="border-color: rgba(255, 193, 7, 0.3);">

		<!-- Copyright -->
		<div class="text-center small" style="color: #bdb8a8;">
			&copy; <?php echo date('Y'); ?> <span class="text-warning fw-semibold">Tutors Hut</span>. All Rights Reserved.
		</div>
	</div>
</footer>