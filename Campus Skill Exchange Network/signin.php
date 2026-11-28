<?php
include 'connection.php';
include 'header.php';
if (isset($_POST['login'])) {
	$username = $_POST['username'];
	$password = $_POST['password'];
	$query = "select * from  users where username='$username' AND password='$password'";
	$result = mysqli_query($conn, $query);
	if (mysqli_num_rows($result) > 0) {
		$row = mysqli_fetch_assoc($result);
		$_SESSION['user_id'] = $row['userId'];
		$_SESSION['role'] = $row['role'];
		if ($row['role'] == "admin") {
			header('location:Admin/dashboard.php');
		} elseif ($row['role'] == "tutor") {
			header('location:Tutor/add-skill.php');
		} else {
			header('location:skills.php');
		}
	} else {
		echo "<script> alert('INCORRECT PASSWORD');</script>";
	}
}
?>
<div class="row mt-5">
	<div class="col-md-4"></div>
	<div class="col-lg-4">
		<div class="card">
			<div class="card-header">
				<center>
					<h4>LOGIN</h4>
				</center>
			</div>
			<div class="card-body">
				<form action="" method="post">
					<table class="table table-borderless">

						<tr>
							<td>USERNAME</td>
							<td>
								<input type="text" name="username" placeholder="Enter Username" class="form-control">
							</td>
						</tr>
						<tr>
							<td>PASSWORD</td>
							<td>
								<input type="password" name="password" placeholder="Enter Password" class="form-control">
							</td>
						</tr>

						<tr>
							<td colspan="2" class="form-group"><input type="submit" name="login" value="LOGIN" class="btn btn-info" style="height: 40px; width:400px;">
							</td>
						</tr>
						<tr>
							<td colspan="2" class="form-group"><a href="register.php" class="btn btn-warning" style="height: 40px; width:400px;">REGISTER</a>
							</td>
						</tr>
					</table>
				</form>
			</div>
		</div>

	</div>
</div>
<?php
include 'footer.php';
?>