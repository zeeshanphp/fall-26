<?php
include 'connection.php';
include 'header.php';

$studentId = $_SESSION['user_id'];
$query = "
    SELECT
        h.book_date,
        h.time,
        h.status,
        h.description AS hire_description,
        u.fullname,
        ts.skill_title
    FROM hiering h
    INNER JOIN users u ON h.tutorId = u.userId
    LEFT JOIN tutor_skills ts
        ON ts.tutorId = h.tutorId
        AND h.description LIKE CONCAT('Skill: ', ts.skill_title, '%')
    WHERE h.studentId = $studentId
    ORDER BY h.book_date DESC
";
$rs = mysqli_query($conn, $query);

?>
<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
			<div class="card shadow-sm border-0" style="border-top: 4px solid #ffc107 !important;">
				<div class="card-header text-warning fw-bold" style="background-color: #1f1d18;">
					<h4 class="mb-0 text-center">MY HIRINGS</h4>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-hover align-middle mb-0">
							<thead style="background-color: #1f1d18; color: #ffc107;">
								<tr>
									<th>TUTOR NAME</th>
									<th>HIRED SKILL</th>
									<th>APPOINTMENT DATE</th>
									<th>APPOINTMENT TIME</th>
									<th>STATUS</th>
								</tr>
							</thead>
							<tbody>
								<?php if ($rs && mysqli_num_rows($rs) > 0) {
									while ($row = mysqli_fetch_assoc($rs)) {
										
										// Agar join se skill_title mil jaye to wo dikhayein, warna description se "Skill: ..." nikal lein
										$hiredSkill = $row['skill_title'] ?? '';
										if (empty($hiredSkill) && !empty($row['hire_description'])) {
											if (preg_match('/^Skill:\s*([^|]+)/', $row['hire_description'], $m)) {
												$hiredSkill = trim($m[1]);
											} else {
												$hiredSkill = $row['hire_description'];
											}
										}
										if (empty($hiredSkill)) {
											$hiredSkill = 'General Tutoring';
										}

										$status = strtolower(trim($row['status'] ?? 'pending'));
										$badgeClass = match ($status) {
											'approved', 'completed' => 'bg-warning text-dark',
											'cancelled', 'rejected' => 'bg-dark text-warning',
											default => 'bg-secondary text-white',
										};
								?>
										<tr>
											
											<td class="fw-semibold"><?php echo htmlspecialchars($row['fullname']); ?></td>
											<td>
													<?php echo htmlspecialchars($hiredSkill); ?>
											</td>
											<td><?php echo htmlspecialchars($row['book_date']); ?></td>
											<td><?php echo htmlspecialchars($row['time']); ?></td>
											<td>
												<span class="badge <?php echo $badgeClass; ?> text-uppercase">
													<?php echo htmlspecialchars($row['status']); ?>
												</span>
											</td>
										</tr>
									<?php }
								} else { ?>
									<tr>
										<td colspan="6" class="text-center text-muted py-4">
											No hiring records found.
										</td>
									</tr>
								<?php } ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
include 'footer.php'
?>