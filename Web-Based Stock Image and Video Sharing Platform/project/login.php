<?php
include 'connection.php';
session_start();
$message = "";

if (isset($_POST['login'])) {
	$username = $_POST['username'];
	$password = $_POST['password'];

	$query = "SELECT * FROM users WHERE (username='$username' OR email='$username') AND password='$password' LIMIT 1";
	$result = mysqli_query($conn, $query);

	if (mysqli_num_rows($result) > 0) {
		$row = mysqli_fetch_assoc($result);
		if ($row['account_status'] != "active") {
			$message = "Your account is suspended. Please contact the administrator.";
		} else {
			$_SESSION['user_id'] = $row['user_id'];
			$_SESSION['username'] = $row['username'];
			$_SESSION['role'] = $row['is_admin'] == 1 ? "admin" : "user";
			if ($_SESSION['role'] == "admin") {
				header('location:Admin/platform_dashboard.php');
			} else {
				header('location:dashboard.php');
			}
			exit;
		}
	} else {
		$message = "Incorrect username or password.";
	}
}

include 'header.php';
?>

<div class="container">
	<div class="row mt-5 justify-content-center">
		<div class="col-md-6 col-lg-5">
			<div class="card">
				<div class="card-header text-center"><h4>LOGIN</h4></div>
				<div class="card-body">
					<?php if ($message != "") { ?><div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div><?php } ?>
					<form method="post">
						<div class="mb-3"><label class="form-label">USERNAME OR EMAIL</label><input type="text" name="username" class="form-control" required></div>
						<div class="mb-3"><label class="form-label">PASSWORD</label><input type="password" name="password" class="form-control" required></div>
						<input type="submit" name="login" value="LOGIN" class="btn btn-success w-100">
						<a href="register.php" class="btn btn-warning w-100 mt-2">REGISTER</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<?php include 'footer.php'; ?>
