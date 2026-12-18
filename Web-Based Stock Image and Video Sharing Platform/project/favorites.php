<?php
include 'connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
	header('location:login.php');
	exit;
}

$userId = (int)$_SESSION['user_id'];
$message = "";

if (isset($_POST['remove_favorite'])) {
	$favoriteId = (int)$_POST['favorite_id'];
	if (mysqli_query($conn, "DELETE FROM favorites WHERE fav_id=$favoriteId AND user_id=$userId")) {
		$message = "Media removed from your favorites.";
	}
}

$query = "SELECT favorites.fav_id, favorites.created_at AS saved_at,
	media.id, media.title, media.description, media.media_type, media.file_path,
	media.status, media.views_count, media.likes_count, media.downloads_count,
	categories.name AS category_name, users.username
	FROM favorites
	JOIN media ON media.id=favorites.media_id
	LEFT JOIN categories ON categories.category_id=media.category_id
	LEFT JOIN users ON users.user_id=media.user_id
	WHERE favorites.user_id=$userId
	ORDER BY favorites.created_at DESC";
$favoriteResult = mysqli_query($conn, $query);
$page_title = "My Favorites | PixelStock";
include 'header.php';
?>

<main class="container py-5">
	<div class="mb-4">
		<h1 class="h2">My Favorites</h1>
		<p class="text-secondary mb-0">Media you have saved to your favorites.</p>
	</div>
	<?php if ($message != "") { ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php } ?>
	<div class="row g-4">
		<?php if ($favoriteResult && mysqli_num_rows($favoriteResult) > 0) { ?>
			<?php while ($media = mysqli_fetch_assoc($favoriteResult)) { ?>
				<div class="col-sm-6 col-lg-4">
					<div class="card h-100">
						<?php if ($media['status'] == "approved" && $media['media_type'] == "image") { ?>
							<a href="media-details.php?id=<?php echo (int)$media['id']; ?>"><img src="<?php echo htmlspecialchars($media['file_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($media['title']); ?>"></a>
						<?php } elseif ($media['status'] == "approved") { ?>
							<div class="ratio ratio-16x9 bg-dark"><video controls preload="metadata"><source src="<?php echo htmlspecialchars($media['file_path']); ?>"></video></div>
						<?php } else { ?>
							<div class="ratio ratio-16x9 bg-light d-flex align-items-center justify-content-center text-secondary">This media is currently unavailable.</div>
						<?php } ?>
						<div class="card-body">
							<h2 class="h5"><?php echo htmlspecialchars($media['title']); ?></h2>
							<p class="small text-secondary"><?php echo htmlspecialchars($media['category_name'] ?? "Uncategorized"); ?> · by <?php echo htmlspecialchars($media['username'] ?? "Creator"); ?></p>
							<p class="small text-secondary">Saved <?php echo htmlspecialchars($media['saved_at']); ?></p>
							<?php if ($media['status'] == "approved") { ?><a href="media-details.php?id=<?php echo (int)$media['id']; ?>" class="btn btn-outline-success btn-sm">View media</a><?php } else { ?><span class="badge text-bg-secondary"><?php echo htmlspecialchars(ucfirst($media['status'])); ?></span><?php } ?>
							<form method="post" class="d-inline">
								<input type="hidden" name="favorite_id" value="<?php echo (int)$media['fav_id']; ?>">
								<button type="submit" name="remove_favorite" class="btn btn-outline-danger btn-sm">Remove</button>
							</form>
						</div>
					</div>
				</div>
			<?php } ?>
		<?php } else { ?>
			<div class="col-12"><div class="alert alert-light">You have not saved any favorites yet. <a href="gallery.php">Browse the gallery</a>.</div></div>
		<?php } ?>
	</div>
</main>

<?php include 'footer.php'; ?>
