<?php
include "connection.php";
$hire_msg = "";
$skill_id = isset($_GET['skill_id']) ? (int) $_GET['skill_id'] : 0;

$detail_query = "
    SELECT
        ts.skill_id,
        ts.tutorId,
        ts.skill_title,
        ts.description AS skill_description,
        sc.category_name,
		u.fullname AS tutor_name,
        u.email AS tutor_email,
        u.phone AS tutor_phone,
        u.city AS tutor_city
    FROM tutor_skills ts
    INNER JOIN users u ON ts.tutorId = u.userId
    LEFT JOIN skill_categories sc ON ts.category_id = sc.category_id
    WHERE ts.skill_id = $skill_id
    LIMIT 1
";

$detail_res = mysqli_query($conn, $detail_query);
$skill = $detail_res ? mysqli_fetch_assoc($detail_res) : null;

$tutorId = (int) ($skill['tutorId'] ?? 0);
$imgFile = !empty($skill['tutor_image']) ? htmlspecialchars($skill['tutor_image']) : 'default.png';

// Hire form submit (`hiering` table)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_hire'])) {
	$studentId = (int) ($_SESSION['userId'] ?? 0);
	$book_date = $_POST['book_date'];
	$time      = $_POST['time'];
	$notes     = $_POST['description'];

	$full_description = "Skill: " .  $skill['skill_title'];
	if (!empty($notes)) {
		$full_description .= " | Details: " . $notes;
	}

	if ($studentId > 0 && $tutorId > 0 && !empty($book_date) && !empty($time)) {
		$insert_hire = "
            INSERT INTO `hiering` (`book_date`, `description`, `status`, `tutorId`, `studentId`, `time`)
            VALUES ('$book_date', '$full_description', 'pending', $tutorId, $studentId, '$time')
        ";
		if (mysqli_query($conn, $insert_hire)) {
			$hire_msg = '<div class="alert alert-warning text-dark fw-semibold py-2 small">Hire request sent.</div>';
		}
	}
}

?>

<?php
include 'header.php'
?>

<div class="container-fluid">
	<div class="row g-4">
		<!-- Skill & Tutor Details -->
		<div class="col-lg-7">
			<div class="card shadow-sm border-0 h-100" style="border-top: 4px solid #ffc107 !important;">
				<div class="card-body p-4">
					<span class="badge bg-warning text-dark mb-2">
						<?php echo htmlspecialchars($skill['category_name'] ?? 'General'); ?>
					</span>
					<h3 class="fw-bold mb-3" style="color: #1f1d18;">
						<?php echo htmlspecialchars($skill['skill_title'] ?? ''); ?>
					</h3>
					<p class="text-secondary mb-4">
						<?php echo nl2br(htmlspecialchars($skill['skill_description'] ?? '')); ?>
					</p>

					<hr>

					<h6 class="fw-bold mb-3" style="color: #1f1d18;">Tutor Details</h6>
					<div class="d-flex align-items-start gap-3 p-3 rounded bg-light border">
						<div class="w-100">
							<h6 class="fw-bold mb-2" style="color: #1f1d18;">
								<?php echo htmlspecialchars($skill['tutor_name'] ?? ''); ?>
							</h6>
							<div class="row g-2 small text-muted">
								<div class="col-sm-6">
									<strong class="text-dark">Email:</strong>
									<?php echo htmlspecialchars($skill['tutor_email'] ?? 'N/A'); ?>
								</div>
								<div class="col-sm-6">
									<strong class="text-dark">Phone:</strong>
									<?php echo htmlspecialchars($skill['tutor_phone'] ?? 'N/A'); ?>
								</div>
								<div class="col-sm-6">
									<strong class="text-dark">City:</strong>
									<?php echo htmlspecialchars($skill['tutor_city'] ?? 'N/A'); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>


		<div class="col-lg-5">
			<?php if (isset($_SESSION['userId']) && $_SESSION['role'] == 'student') {
			?>
				<div class="card shadow-sm border-0" style="border-top: 4px solid #1f1d18 !important;">
					<div class="card-header fw-bold text-dark bg-warning">
						Hire Tutor
					</div>
					<div class="card-body p-4">
						<?php echo $hire_msg; ?>

						<form action="" method="post">
							<div class="mb-3">
								<label class="form-label fw-semibold">Date</label>
								<input type="date" name="book_date" class="form-control" required>
							</div>
							<div class="mb-3">
								<label class="form-label fw-semibold">Time</label>
								<input type="text" name="time" class="form-control" placeholder="e.g. 04:00 PM" required>
							</div>
							<div class="mb-3">
								<label class="form-label fw-semibold">Topic / Notes</label>
								<textarea name="description" rows="3" class="form-control" required></textarea>
							</div>
							<button type="submit" name="submit_hire" class="btn btn-dark text-warning fw-semibold w-100">
								Hire Now
							</button>
						</form>
					</div>
				</div>
			<?php } else { ?>
				<div class="alert alert-info">Please Login to Hier This Skill</div>
			<?php } ?>
		</div>

	</div>
</div>

<?php
include 'footer.php'
?>