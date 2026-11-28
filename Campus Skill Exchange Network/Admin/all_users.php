<?php
session_start();

include "../connection.php";
$query_tutor = "SELECT * FROM  users";
$rs_tutor = mysqli_query($conn, $query_tutor);
if (isset($_GET['del_tutor'])) {
	$id = $_GET['del_tutor'];
	$delete = "delete from users where userId='$id'";
	mysqli_query($conn, $delete);
	header('location:all_users.php');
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
			<div class="col-md-9">

				<table class="table table-striped" id="example">
					<thead>
						<tr>
							<th>FULLNAME</th>
							<th>USERNAME</th>
							<th>EMAIL</th>
							<th>PHONE</th>
							<th>CITY</th>
							<th>ROLE</th>
							<th>EDIT</th>
							<th>DELETE</th>
						</tr>
					</thead>
					<tbody>
						<?php while ($fetch_tutor_info = mysqli_fetch_assoc($rs_tutor)) { ?>
							<tr>
								<td><?php echo $fetch_tutor_info['fullname'];  ?></td>

								<td><?php echo $fetch_tutor_info['username'];  ?></td>
								<td><?php echo $fetch_tutor_info['email'];  ?></td>
								<td><?php echo $fetch_tutor_info['phone'];  ?></td>
								<td><?php echo $fetch_tutor_info['city'];  ?></td>
								<td><?php echo $fetch_tutor_info['role'];  ?></td>
								<td><a href="edit_tutor.php?edit=<?php echo $fetch_tutor_info['userId'];  ?>" class="btn btn-block btn-warning">EDIT</a></td>
								<td><a href="?del_tutor=<?php echo $fetch_tutor_info['userId'];  ?>" class="btn btn-block btn-danger">DELETE</a></td>
							</tr>
						<?php } ?>
					</tbody>
				</table>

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