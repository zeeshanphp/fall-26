<?php
include 'connection.php';
$message = "";
$message_type = "success";

if (isset($_POST['register'])) {
	$fullname = $_POST['fullname'];
	$username = $_POST['username'];
	$email = $_POST['email'];
	$phone = $_POST['phone'];
	$city = $_POST['city'];
	$country = $_POST['country'];
	$date_of_birth = $_POST['date_of_birth'];
	$password = $_POST['password'];

	$query = "INSERT INTO users (full_name, username, email, phone, city, country, date_of_birth, password)
		VALUES ('$fullname', '$username', '$email', '$phone', '$city', '$country', '$date_of_birth', '$password')";
	if (mysqli_query($conn, $query)) {
		$user_id = mysqli_insert_id($conn);
		$profile_query = "INSERT INTO profiles (user_id) VALUES ($user_id)";
		mysqli_query($conn, $profile_query);
		$message = "Account registered successfully. You can now log in.";
	} else {
		$message = "Registration failed. Please try again.";
		$message_type = "danger";
	}
}

include 'header.php';
?>

<div class="container">
	<div class="row mt-4 justify-content-center">
		<div class="col-md-8 col-lg-6">
			<div class="card">
				<?php if ($message != "") { ?><div class="alert alert-<?php echo $message_type; ?> mb-0"><?php echo htmlspecialchars($message); ?></div><?php } ?>
				<div class="card-header text-center">
					<h4>REGISTER</h4>
				</div>
				<div class="card-body">
					<form method="post">
						<table class="table table-borderless">
							<tr>
								<td>FULL NAME</td>
								<td><input type="text" name="fullname" class="form-control" maxlength="120" required></td>
							</tr>
							<tr>
								<td>USERNAME</td>
								<td><input type="text" name="username" class="form-control" maxlength="50" required></td>
							</tr>
							<tr>
								<td>EMAIL</td>
								<td><input type="email" name="email" class="form-control" maxlength="190" required></td>
							</tr>
							<tr>
								<td>PHONE</td>
								<td><input type="tel" name="phone" class="form-control" maxlength="30" required></td>
							</tr>
							<tr>
								<td>CITY</td>
								<td><input type="text" name="city" class="form-control" maxlength="100" required></td>
							</tr>
							<tr>
								<td>COUNTRY</td>
								<td><input type="text" name="country" class="form-control" maxlength="100" required></td>
							</tr>
							<tr>
								<td>DATE OF BIRTH</td>
								<td><input type="date" name="date_of_birth" class="form-control" required></td>
							</tr>
							<tr>
								<td>PASSWORD</td>
								<td><input type="password" name="password" class="form-control" required></td>
							</tr>
							<tr>
								<td colspan="2"><input type="submit" name="register" value="REGISTER" class="btn btn-success w-100"></td>
							</tr>
						</table>
					</form>
					<p class="text-center mb-0">Already registered? <a href="login.php">Login here</a></p>
				</div>
			</div>
		</div>
	</div>
</div>

<?php include 'footer.php'; ?>