<?php
session_start();

include "../connection.php";
$id = $_GET['edit'];
$query_tutor = "select * from users where userId='$id'";
$rs_tutor = mysqli_query($conn, $query_tutor);
$fetch_tutor_info = mysqli_fetch_assoc($rs_tutor);
if (isset($_POST['update'])) {
	$fullname = $_POST['fname'];
	$username = $_POST['uname'];
	$contact = $_POST['phone'];
	$email = $_POST['email'];
	$password = $_POST['pass'];
	$update = "UPDATE users set username='$username', email='$email', phone='$contact', fullname='$fullname' WHERE userId='$id'";
	mysqli_query($conn, $update);
	header('location:all_tutors.php');
}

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
			<div class="col-md-6">
				<form method="post">
					<table class="table table-striped" style="height:500px;">
						<tr>
							<td>USERNAME</td>
							<td>
								<input type="text" name="uname" value="<?php echo $fetch_tutor_info['username'];  ?>" class="form-control">
							</td>

						</tr>
						<tr>
							<td>PASSWORD</td>
							<td>
								<input type="text" name="pass" value="<?php echo $fetch_tutor_info['password'];  ?> " class="form-control">
							</td>
						</tr>
						<tr>
							<td>FULL NAME</td>
							<td>
								<input type="text" name="fname" value="<?php echo $fetch_tutor_info['fullname'];  ?>" class="form-control">
							</td>
						</tr>
						<tr>
							<td>EMAIL</td>
							<td>
								<input type="text" name="email" value="<?php echo $fetch_tutor_info['email'];  ?>" class="form-control">
							</td>
						</tr>
						<tr>
							<td>PHONE NO</td>
							<td>
								<input type="text" name="phone" value="<?php echo $fetch_tutor_info['phone'];  ?>" class="form-control">
							</td>
						</tr>

						<tr>
							<td colspan="2"><input type="submit" name="update" value="UPDATE" class="btn btn-block btn-success" /></td>
						</tr>

					</table>
				</form>
			</div>

		</div>

</body>

</html>