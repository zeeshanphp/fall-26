<?php
include 'connection.php';
session_start();
$mediaId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($mediaId < 1) {
	header('location:gallery.php');
	exit;
}

$accessResult = mysqli_query($conn, "SELECT user_id, status FROM media WHERE id=$mediaId");
if (!$accessResult || mysqli_num_rows($accessResult) == 0) {
	http_response_code(404);
	exit("Media not found.");
}
$accessMedia = mysqli_fetch_assoc($accessResult);
$canViewMedia = $accessMedia['status'] == "approved";
if (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] == (int)$accessMedia['user_id']) {
	$canViewMedia = true;
}
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
	$canViewMedia = true;
}
if (!$canViewMedia) {
	http_response_code(404);
	exit("Media not found.");
}

if (isset($_POST['like_media']) && $accessMedia['status'] == "approved") {
	if (!isset($_SESSION['user_id'])) {
		header('location:login.php');
		exit;
	}
	$userId = (int)$_SESSION['user_id'];
	$likeCheck = mysqli_query($conn, "SELECT * FROM likes WHERE media_id=$mediaId AND user_id=$userId");
	if (mysqli_num_rows($likeCheck) > 0) {
		$deleteLike = mysqli_query($conn, "DELETE FROM likes WHERE media_id=$mediaId AND user_id=$userId");
		if ($deleteLike && mysqli_affected_rows($conn) > 0) {
			mysqli_query($conn, "UPDATE media SET likes_count=GREATEST(likes_count-1, 0) WHERE id=$mediaId");
		}
	} else {
		$addLike = mysqli_query($conn, "INSERT INTO likes (media_id, user_id) VALUES ($mediaId, $userId)");
		if ($addLike) {
			mysqli_query($conn, "UPDATE media SET likes_count=likes_count+1 WHERE id=$mediaId");
		}
	}
	header("location:media-details.php?id=$mediaId");
	exit;
}

if (isset($_POST['favorite_media']) && $accessMedia['status'] == "approved") {
	if (!isset($_SESSION['user_id'])) {
		header('location:login.php');
		exit;
	}
	$userId = (int)$_SESSION['user_id'];
	$favoriteCheck = mysqli_query($conn, "SELECT fav_id FROM favorites WHERE media_id=$mediaId AND user_id=$userId");
	if (mysqli_num_rows($favoriteCheck) > 0) {
		mysqli_query($conn, "DELETE FROM favorites WHERE media_id=$mediaId AND user_id=$userId");
	} else {
		mysqli_query($conn, "INSERT INTO favorites (user_id, media_id) VALUES ($userId, $mediaId)");
	}
	header("location:media-details.php?id=$mediaId");
	exit;
}

$reportMessage = isset($_GET['reported']) ? "Report sent to the administrator for review." : "";
$reportMessageType = "success";
$reportReason = "";
if (isset($_POST['report_media']) && $accessMedia['status'] == "approved") {
	if (!isset($_SESSION['user_id'])) {
		header('location:login.php');
		exit;
	}
	$reportReason = trim($_POST['reason']);
	if ($reportReason == "" || strlen($reportReason) > 1000) {
		$reportMessage = "Please enter a reason (up to 1000 characters).";
		$reportMessageType = "danger";
	} else {
		$reporterId = (int)$_SESSION['user_id'];
		$reportQuery = "INSERT INTO reports (media_id, reporter_id, reason) VALUES ($mediaId, $reporterId, '$reportReason')";
		if (mysqli_query($conn, $reportQuery)) {
			header("location:media-details.php?id=$mediaId&reported=1");
			exit;
		} else {
			$reportMessage = "Could not send your report. Please try again.";
			$reportMessageType = "danger";
		}
	}
}

if ($accessMedia['status'] == "approved") {
	mysqli_query($conn, "UPDATE media SET views_count=views_count+1 WHERE id=$mediaId");
}

$query = "SELECT media.*, categories.name AS category_name, users.username, users.full_name
	FROM media
	LEFT JOIN categories ON categories.category_id=media.category_id
	LEFT JOIN users ON users.user_id=media.user_id
	WHERE media.id=$mediaId";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
	http_response_code(404);
	$page_title = "Media not found | PixelStock";
	include 'header.php';
?><main class="container py-5">
		<h1>Media not found</h1><a href="gallery.php">Back to gallery</a>
	</main><?php
			include 'footer.php';
			exit;
		}

		$media = mysqli_fetch_assoc($result);
		$uploadedDate = !empty($media['created_at']) ? date("M d, Y", strtotime($media['created_at'])) : "Date unavailable";
		$likesCount = (int)$media['likes_count'];
		$isLiked = false;
		$isFavorite = false;
		if (isset($_SESSION['user_id'])) {
			$userId = (int)$_SESSION['user_id'];
			$likeCheck = mysqli_query($conn, "SELECT * FROM likes WHERE media_id=$mediaId AND user_id=$userId");
			$isLiked = mysqli_num_rows($likeCheck) > 0;
			$favoriteCheck = mysqli_query($conn, "SELECT fav_id FROM favorites WHERE media_id=$mediaId AND user_id=$userId");
			$isFavorite = mysqli_num_rows($favoriteCheck) > 0;
		}
		$tagsResult = mysqli_query($conn, "SELECT tags.name FROM tags JOIN media_tags ON tags.tag_id=media_tags.tag_id WHERE media_tags.media_id=$mediaId ORDER BY tags.name");
		$page_title = $media['title'] . " | PixelStock";
		$fileFormat = strtoupper(pathinfo($media['file_path'], PATHINFO_EXTENSION));

		include 'header.php';
			?>

<main class="container py-5">
	<div class="row g-4">
		<div class="col-lg-8">
			<div class="card">
				<?php if ($media['media_type'] == "image") { ?>
					<img src="<?php echo htmlspecialchars($media['file_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($media['title']); ?>">
				<?php } else { ?>
					<video class="w-100" controls preload="metadata">
						<source src="<?php echo htmlspecialchars($media['file_path']); ?>">
					</video>
				<?php } ?>
				<div class="card-body">
					<h1 class="h3"><?php echo htmlspecialchars($media['title']); ?></h1>
					<?php if ($media['status'] != "approved") { ?><div class="alert alert-warning">This upload is <?php echo htmlspecialchars($media['status']); ?> and is not publicly available.</div><?php } ?>
					<p><?php echo nl2br(htmlspecialchars($media['description'])); ?></p>
					<p class="text-secondary mb-1">Category: <?php echo htmlspecialchars($media['category_name'] ?? "Uncategorized"); ?></p>
					<p class="text-secondary">Uploaded by <?php echo htmlspecialchars($media['full_name'] ?? $media['username'] ?? "Creator"); ?> · <?php echo htmlspecialchars($uploadedDate); ?></p>
					<?php if ($tagsResult && mysqli_num_rows($tagsResult) > 0) { ?>
						<div class="mb-3"><strong>Tags:</strong>
							<?php while ($tag = mysqli_fetch_assoc($tagsResult)) { ?><span class="badge text-bg-light border"><?php echo htmlspecialchars($tag['name']); ?></span><?php } ?>
						</div>
					<?php } ?>
					<p class="small text-secondary mb-0">Format: <?php echo htmlspecialchars($fileFormat); ?> · <?php echo number_format((int)$media['views_count']); ?> views · <?php echo number_format((int)$media['downloads_count']); ?> downloads</p>
				</div>
			</div>
		</div>
		<div class="col-lg-4">
			<div class="card">
				<div class="card-body">
					<h2 class="h5">Actions</h2>
					<?php if ($reportMessage != "") { ?><div class="alert alert-<?php echo $reportMessageType; ?>"><?php echo htmlspecialchars($reportMessage); ?></div><?php } ?>
					<?php if ($media['status'] == "approved") { ?><a href="download.php?id=<?php echo $mediaId; ?>" class="btn btn-success w-100 mb-2">Download</a><?php } ?>
					<?php if ($media['status'] != "approved") { ?>
						<div class="alert alert-warning">Likes, favorites, and reports are available after approval.</div>
					<?php } elseif (isset($_SESSION['user_id'])) { ?>
						<form method="post"><button type="submit" name="like_media" class="btn btn-outline-danger w-100"><?php echo $isLiked ? "Unlike" : "Like"; ?> · <?php echo number_format($likesCount); ?></button></form>
						<form method="post" class="mt-2"><button type="submit" name="favorite_media" class="btn btn-outline-warning w-100"><?php echo $isFavorite ? "Remove from favorites" : "Add to favorites"; ?></button></form>
					<?php } else { ?>
						<a href="login.php" class="btn btn-outline-danger w-100">Log in to like · <?php echo number_format($likesCount); ?></a>
						<a href="login.php" class="btn btn-outline-warning w-100 mt-2">Log in to add to favorites</a>
					<?php } ?>
					<hr>
					<?php if ($media['status'] == "approved" && isset($_SESSION['user_id'])) { ?>
						<details>
							<summary class="text-danger">Report this media</summary>
							<form method="post" class="mt-3">
								<label for="report-reason" class="form-label">Why are you reporting this?</label>
								<textarea id="report-reason" name="reason" class="form-control mb-2" rows="3" maxlength="1000" required><?php echo htmlspecialchars($reportReason); ?></textarea>
								<button type="submit" name="report_media" class="btn btn-danger">Send report</button>
							</form>
						</details>
					<?php } elseif ($media['status'] == "approved") { ?>
						<a href="login.php" class="link-danger">Log in to report this media</a>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
</main>

<?php include 'footer.php'; ?>
