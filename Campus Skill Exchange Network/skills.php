<?php
include "connection.php";
$skills_query = "
    SELECT
        ts.skill_id,
        ts.tutorId,
        ts.skill_title,
        ts.description,
        sc.category_name,
        u.fullname
    FROM tutor_skills ts
    INNER JOIN users u ON ts.tutorId = u.userId
    LEFT JOIN skill_categories sc ON ts.category_id = sc.category_id
    ORDER BY ts.skill_id DESC
";
$result = mysqli_query($conn, $skills_query);

?>

<?php
include 'header.php'
?>

<div class="container-fluid">
	<div class="row mt-3">
		<?php while ($row = mysqli_fetch_assoc($result)) {
			$skillId = (int) $row['skill_id'];
			$tutorId = (int) $row['tutorId'];
		?>
			<div class="col-md-3 mb-4">
				<div class="card h-100 shadow-sm border-0" style="border-top: 3px solid #ffc107 !important;">
					<div class="card-body d-flex flex-column text-center">
						<span class="badge bg-warning text-dark align-self-center mb-2">
							<?php echo htmlspecialchars($row['category_name'] ?? 'General'); ?>
						</span>

						<h5 class="card-title fw-bold mb-1" style="color: #1f1d18;">
							<?php echo htmlspecialchars($row['skill_title']); ?>
						</h5>

						<p class="text-muted small fw-semibold mb-2">
							Tutor: <?php echo htmlspecialchars($row['fullname']); ?>
						</p>

						<p class="card-text text-muted small mb-3">
							<?php echo htmlspecialchars(mb_strimwidth($row['description'] ?? '', 0, 85, '...')); ?>
						</p>

						<div class="mt-auto">
							<a
								href="skill_details.php?skill_id=<?php echo $skillId; ?>&tutor_id=<?php echo $tutorId; ?>"
								class="btn btn-dark text-warning btn-sm fw-semibold px-3">
								View Details
							</a>
						</div>
					</div>
				</div>
			</div>
		<?php } ?>
	</div>
</div>

<?php
include 'footer.php'
?>