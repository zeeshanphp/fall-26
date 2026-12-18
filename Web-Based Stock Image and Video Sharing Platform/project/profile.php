<?php
include 'connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
	header('location:login.php');
	exit;
}

$user_id = (int)$_SESSION['user_id'];
$message = "";
$message_type = "success";

if (isset($_POST['update_profile'])) {
	$fullname = $_POST['fullname'];
	$biography = $_POST['biography'];
	$picture_path = "";

	if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['name'] != "") {
		$uploadDir = "media/profile-pictures/";
		$ext = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
		$allowedImageExt = array("jpg", "jpeg", "png", "webp");

		if (!in_array($ext, $allowedImageExt)) {
			$message = "Choose a JPG, PNG, or WEBP image.";
			$message_type = "danger";
		} else {
			if (!is_dir($uploadDir)) {
				mkdir($uploadDir, 0755, true);
			}
			$uploadDir = $uploadDir . basename($_FILES['profile_picture']['name']);
			if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $uploadDir)) {
				$picture_path = $uploadDir;
			} else {
				$message = "Could not upload the profile picture.";
				$message_type = "danger";
			}
		}
	}

	if ($message == "") {
		$query = "UPDATE users SET full_name='$fullname' WHERE user_id=$user_id";
		mysqli_query($conn, $query);

		if ($picture_path != "") {
			$profile_query = "UPDATE profiles SET biography='$biography', profile_picture='$picture_path' WHERE user_id=$user_id";
		} else {
			$profile_query = "UPDATE profiles SET biography='$biography' WHERE user_id=$user_id";
		}
		mysqli_query($conn, $profile_query);
		$message = "Profile updated successfully.";
	}
}

$query = "SELECT users.full_name, users.username, users.email, profiles.biography, profiles.profile_picture
	FROM users LEFT JOIN profiles ON users.user_id=profiles.user_id WHERE users.user_id=$user_id";
$result = mysqli_query($conn, $query);
$profile = mysqli_fetch_assoc($result);

$media_query = "SELECT * FROM media WHERE user_id=$user_id";
$media_result = mysqli_query($conn, $media_query);

include 'header.php';
?>

<div class="container py-4">
	<h2>MY PROFILE</h2>
	<?php if ($message != "") { ?><div class="alert alert-<?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div><?php } ?>

	<div class="row g-4">
		<div class="col-lg-4">
			<div class="card">
				<div class="card-body text-center">
					<?php if (!empty($profile['profile_picture'])) { ?><img src="<?php echo htmlspecialchars($profile['profile_picture']); ?>" width="100" height="100" class="rounded-circle object-fit-cover mb-3" alt="Profile picture"><?php } ?>
					<h4><?php echo htmlspecialchars($profile['full_name']); ?></h4>
					<p class="text-secondary">@<?php echo htmlspecialchars($profile['username']); ?></p>
					<p><?php echo htmlspecialchars($profile['biography']); ?></p>
				</div>
			</div>
		</div>

		<div class="col-lg-8">
			<div class="card">
				<div class="card-header">
					<h4>EDIT PROFILE</h4>
				</div>
				<div class="card-body">
					<form method="post" enctype="multipart/form-data">
						<div class="mb-3"><label class="form-label">Full name</label><input type="text" name="fullname" value="<?php echo htmlspecialchars($profile['full_name']); ?>" class="form-control" required></div>
						<div class="mb-3"><label class="form-label">Biography</label><textarea name="biography" class="form-control" maxlength="500" rows="3"><?php echo htmlspecialchars($profile['biography']); ?></textarea></div>
						<div class="mb-3"><label class="form-label">Profile picture</label><input type="file" name="profile_picture" class="form-control" accept=".jpg,.jpeg,.png,.webp"></div>
						<input type="submit" name="update_profile" value="SAVE PROFILE" class="btn btn-success">
					</form>
				</div>
			</div>
		</div>
	</div>

	<h3 class="mt-5">MY UPLOADS</h3>
	<div class="row g-3">
		<?php if (mysqli_num_rows($media_result) > 0) { ?>
			<?php while ($media = mysqli_fetch_assoc($media_result)) { ?>
				<div class="col-md-4">
					<div class="card h-100">
						<?php if ($media['media_type'] == "image") { ?><img src="<?php echo htmlspecialchars($media['file_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($media['title']); ?>"><?php } ?>
						<div class="card-body">
							<h5><?php echo htmlspecialchars($media['title']); ?></h5><span class="badge text-bg-secondary"><?php echo htmlspecialchars($media['status']); ?></span>
							<p class="mb-0 mt-2"><?php echo (int)$media['views_count']; ?> views · <?php echo (int)$media['downloads_count']; ?> downloads</p>
						</div>
					</div>
				</div>
			<?php } ?>
		<?php } else { ?>
			<p>You have not uploaded any media yet.</p>
		<?php } ?>
	</div>
</div>

<?php include 'footer.php'; ?>