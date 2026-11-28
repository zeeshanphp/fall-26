<?php
include "connection.php";

$search_result = null;
$search_keyword = "";

if (isset($_POST['find'])) {
	$search_keyword = trim($_POST['search'] ?? '');
	$safe_search = mysqli_real_escape_string($conn, $search_keyword);

	$query = "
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
		WHERE ts.skill_title LIKE '%$safe_search%'
		ORDER BY ts.skill_id DESC
	";
	$search_result = mysqli_query($conn, $query);
}

?>

<?php
include 'header.php'
?>

<div class="container-fluid">
	<div class="row mt-3">
		<form method="post">
			<table class="table" style="width:700px; margin-left:300px;">
				<tr>
					<td>SEARCH</td>
					<td><input type="text" name="search" class="form-control" /></td>
					<td><input type="submit" name="find" class="btn btn-block btn-success" value="SEARCH TUTOR" /></td>
				</tr>
			</table>
		</form>
		<?php if ($search_result) {
			if (mysqli_num_rows($search_result) > 0) {
				while ($row = mysqli_fetch_assoc($search_result)) {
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
									<?php echo htmlspecialchars(mb_strimwidth($row['description'] ?? '', 0, 80, '...')); ?>
								</p>

								<div class="mt-auto">
									<a
										href="skill_details.php?skill_id=<?php echo $skillId; ?>&tutor_id=<?php echo $tutorId; ?>"
										class="btn btn-dark text-warning btn-sm fw-semibold w-100">
										View Details
									</a>
								</div>
							</div>
						</div>
					</div>
				<?php }
			} else { ?>
				<div class="col-12">
					<div class="alert alert-warning text-dark small mb-0">
						No skills found matching "<strong><?php echo htmlspecialchars($search_keyword); ?></strong>".
					</div>
				</div>
		<?php }
		} ?>

	</div>
</div>

<?php
include 'footer.php'
?>