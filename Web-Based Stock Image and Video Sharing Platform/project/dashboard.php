<?php
include 'connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
	header('location:login.php');
	exit;
}

$userId = (int)$_SESSION['user_id'];
$message = "";
$messageType = "success";

if (isset($_POST['delete_media'])) {
	$mediaId = (int)$_POST['media_id'];
	$fileResult = mysqli_query($conn, "SELECT file_path FROM media WHERE id=$mediaId AND user_id=$userId");
	if ($fileResult && mysqli_num_rows($fileResult) > 0) {
		$media = mysqli_fetch_assoc($fileResult);
		mysqli_query($conn, "DELETE FROM likes WHERE media_id=$mediaId");
		mysqli_query($conn, "DELETE FROM favorites WHERE media_id=$mediaId");
		mysqli_query($conn, "DELETE FROM media_tags WHERE media_id=$mediaId");
		mysqli_query($conn, "DELETE FROM reports WHERE media_id=$mediaId");

		if (mysqli_query($conn, "DELETE FROM media WHERE id=$mediaId AND user_id=$userId")) {
			$mediaRoot = realpath(__DIR__ . "/media");
			$filePath = realpath(__DIR__ . "/" . $media['file_path']);
			if ($mediaRoot && $filePath && strpos($filePath, $mediaRoot . DIRECTORY_SEPARATOR) === 0 && is_file($filePath)) {
				unlink($filePath);
			}
			$message = "Media deleted successfully.";
		} else {
			$message = "Could not delete the media.";
			$messageType = "danger";
		}
	} else {
		$message = "Media not found in your uploads.";
		$messageType = "danger";
	}
}

$statsQuery = "SELECT COUNT(*) AS uploads,
	COALESCE(SUM(views_count), 0) AS views,
	COALESCE(SUM(downloads_count), 0) AS downloads,
	COALESCE(SUM(likes_count), 0) AS likes
	FROM media WHERE user_id=$userId";
$stats = mysqli_fetch_assoc(mysqli_query($conn, $statsQuery));
$favorites = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM favorites WHERE user_id=$userId"));
$mediaQuery = "SELECT media.*, categories.name AS category_name FROM media
	LEFT JOIN categories ON categories.category_id=media.category_id
	WHERE media.user_id=$userId ORDER BY media.id DESC";
$mediaResult = mysqli_query($conn, $mediaQuery);
$page_title = "My Dashboard | PixelStock";

include 'header.php';
?>

<main class="container py-5">
	<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
		<div>
			<h1 class="h2">My Dashboard</h1>
			<p class="text-secondary mb-0">Manage your uploads and see how they are doing.</p>
		</div>
		<a href="add-media.php" class="btn btn-success">Upload media</a>
		<a href="favorites.php" class="btn btn-outline-warning">My favorites</a>
	</div>
	<?php if ($message != "") { ?><div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div><?php } ?>

	<div class="row row-cols-2 row-cols-lg-5 g-3 mb-5">
		<?php foreach (array("uploads" => "Uploads", "views" => "Views", "downloads" => "Downloads", "likes" => "Likes") as $key => $label) { ?>
			<div class="col">
				<div class="card h-100">
					<div class="card-body">
						<p class="text-secondary mb-1"><?php echo $label; ?></p>
						<h2 class="h3 mb-0"><?php echo number_format((int)$stats[$key]); ?></h2>
					</div>
				</div>
			</div>
		<?php } ?>
		<div class="col">
			<div class="card h-100">
				<div class="card-body">
					<p class="text-secondary mb-1">Favorites saved</p>
					<h2 class="h3 mb-0"><?php echo number_format((int)$favorites['total']); ?></h2>
				</div>
			</div>
		</div>
	</div>

	<h2 class="h4 mb-3">My uploads</h2>
	<div class="row g-4">
		<?php if ($mediaResult && mysqli_num_rows($mediaResult) > 0) { ?>
			<?php while ($media = mysqli_fetch_assoc($mediaResult)) { ?>
				<div class="col-md-6 col-xl-4">
					<div class="card h-100">
						<?php if ($media['media_type'] == "image") { ?>
							<a href="media-details.php?id=<?php echo (int)$media['id']; ?>"><img src="<?php echo htmlspecialchars($media['file_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($media['title']); ?>"></a>
						<?php } else { ?>
							<div class="ratio ratio-16x9 bg-dark"><video controls preload="metadata">
									<source src="<?php echo htmlspecialchars($media['file_path']); ?>">
								</video></div>
						<?php } ?>
						<div class="card-body">
							<h3 class="h5"><a href="media-details.php?id=<?php echo (int)$media['id']; ?>" class="text-decoration-none text-dark"><?php echo htmlspecialchars($media['title']); ?></a></h3>
							<p class="small text-secondary"><?php echo htmlspecialchars($media['category_name'] ?? "Uncategorized"); ?> · <?php echo htmlspecialchars(ucfirst($media['status'] ?? "uploaded")); ?></p>
							<p class="small"><?php echo (int)$media['views_count']; ?> views · <?php echo (int)$media['likes_count']; ?> likes · <?php echo (int)$media['downloads_count']; ?> downloads</p>
							<a href="edit-media.php?id=<?php echo (int)$media['id']; ?>" class="btn btn-outline-success btn-sm">Edit</a>
							<form method="post" class="d-inline" onsubmit="return confirm('Delete this media?');">
								<input type="hidden" name="media_id" value="<?php echo (int)$media['id']; ?>">
								<button type="submit" name="delete_media" class="btn btn-outline-danger btn-sm">Delete</button>
							</form>
						</div>
					</div>
				</div>
			<?php } ?>
		<?php } else { ?>
			<div class="col-12">
				<div class="alert alert-light">You have not uploaded any media yet.</div>
			</div>
		<?php } ?>
	</div>
</main>

<?php include 'footer.php'; ?>
