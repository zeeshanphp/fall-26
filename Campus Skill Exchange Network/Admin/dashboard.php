<?php
session_start();

include "../connection.php";
// Total Users Count
$users_query = mysqli_query($conn, "SELECT COUNT(*) AS total_users FROM users");
$users_data  = mysqli_fetch_assoc($users_query);
$total_users = (int) ($users_data['total_users'] ?? 0);

$tutors_query = mysqli_query($conn, "SELECT COUNT(*) AS total_tutors FROM users WHERE role = 'tutor'");
$total_tutors = (int) (mysqli_fetch_assoc($tutors_query)['total_tutors'] ?? 0);

$students_query = mysqli_query($conn, "SELECT COUNT(*) AS total_students FROM users WHERE role = 'student'");
$total_students = (int) (mysqli_fetch_assoc($students_query)['total_students'] ?? 0);

$bookings_table = "hiering";
$bookings_query = mysqli_query($conn, "SELECT COUNT(*) AS total_bookings FROM `$bookings_table`");
$bookings_data  = $bookings_query ? mysqli_fetch_assoc($bookings_query) : ['total_bookings' => 0];
$total_bookings = (int) ($bookings_data['total_bookings'] ?? 0);

?>


<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>TUTOR FINDER</title>
	<link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
</head>

<body>
	<div class="container-fluid">
		<div class="row bg-primary bg-gradient py-3 text-white">
			<div class="col-md-12">
				<center>
					<h4>ADMIN PANNEL TUTOR FINDER</h4>
				</center>
			</div>
		</div>
		<div class="row">
			<div id="" class="col-md-2 bg-primary">
				<?php include 'nav.php' ?>
			</div>
			<div class="col-md-9">

				<div class="row g-4 mb-4">
					<!-- Total Users Card -->
					<div class="col-md-6">
						<div class="card shadow-sm border-0 h-100" style="border-top: 4px solid #ffc107 !important; background-color: #1f1d18; color: #ffffff;">
							<div class="card-body d-flex justify-content-between align-items-center">
								<div>
									<span class="text-uppercase small fw-semibold text-warning">Total Users</span>
									<h2 class="fw-bold mt-1 mb-1"><?php echo $total_users; ?></h2>
									<small style="color: #d8d3c3;">
										Tutors: <strong><?php echo $total_tutors; ?></strong> | Students: <strong><?php echo $total_students; ?></strong>
									</small>
								</div>
								<span class="badge bg-warning text-dark fs-6 px-3 py-2 fw-bold">USERS</span>
							</div>
						</div>
					</div>

					<!-- Total Bookings Card -->
					<div class="col-md-6">
						<div class="card shadow-sm border-0 h-100" style="border-top: 4px solid #ffc107 !important; background-color: #1f1d18; color: #ffffff;">
							<div class="card-body d-flex justify-content-between align-items-center">
								<div>
									<span class="text-uppercase small fw-semibold text-warning">Total Bookings</span>
									<h2 class="fw-bold mt-1 mb-1"><?php echo $total_bookings; ?></h2>
									<small style="color: #d8d3c3;">All tutor hiring / booking records</small>
								</div>
								<span class="badge bg-warning text-dark fs-6 px-3 py-2 fw-bold">BOOKINGS</span>
							</div>
						</div>
					</div>
				</div>


			</div>

		</div>


</body>

</html>