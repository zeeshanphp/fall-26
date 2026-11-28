<?php
session_start();

include "../connection.php";
$cat_query = "SELECT category_id, category_name, description, created_at FROM skill_categories ORDER BY category_id ASC";
$cat_result = mysqli_query($conn, $cat_query);

if (isset($_POST['delete_category'])) {
	$delete_id = (int) $_POST['category_id'];
	// echo "<pre>";
	// print_r($_POST);
	// die();
	 
	if ($delete_id > 0) {
		mysqli_query($conn, "DELETE FROM skill_categories WHERE category_id = '$delete_id'");
	}
}

?>
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css">
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script
	script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
	integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
	crossorigin="anonymous">
</script>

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
			<div class="col-md-10">
				<a href="add_category.php" class="btn btn-primary mt-3">Add Category</a>
				<div class="table-responsive">
					<table id="example" class="table table-bordered table-hover align-middle mb-0">
						<thead style="background-color: #1f1d18; color: #ffc107;">
							<tr>
								<th>#</th>
								<th>Category Name</th>
								<th>Description</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<?php if ($cat_result && mysqli_num_rows($cat_result) > 0) {
								$sr = 1;
								while ($cat = mysqli_fetch_assoc($cat_result)) { ?>
									<tr>
										<td><?php echo $sr++; ?></td>
										<td class="fw-semibold">
											<span class="badge bg-warning text-dark">
												<?php echo htmlspecialchars($cat['category_name']); ?>
											</span>
										</td>
										<td><?php echo htmlspecialchars($cat['description'] ?? ''); ?></td>
										<td>
											<div class="d-flex gap-2">
												<a href="edit_category.php?edit_id=<?php echo (int) $cat['category_id']; ?>" class="btn btn-sm btn-outline-dark fw-semibold">
													Edit
												</a>
												<form action="" method="post" onsubmit="return confirm('Delete this category?');">
													<input type="hidden" name="category_id" value="<?php echo (int) $cat['category_id']; ?>">
													<button type="submit" name="delete_category" class="btn btn-sm btn-dark text-warning fw-semibold">
														Delete
													</button>
												</form>
											</div>
										</td>
									</tr>
							<?php }
							} ?>
						</tbody>
					</table>
				</div>

			</div>

		</div>


		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
		<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js">
		</script>



		<script>
			$(document).ready(function() {
				$('#example').DataTable();
			});
		</script>
</body>

</html>