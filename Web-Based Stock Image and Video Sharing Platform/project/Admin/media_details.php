<?php
include '../connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
	header('location:../login.php');
	exit;
}

$mediaId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = "SELECT media.*, categories.name AS category_name, users.full_name, users.username, users.email
	FROM media
	LEFT JOIN categories ON categories.category_id=media.category_id
	LEFT JOIN users ON users.user_id=media.user_id
	WHERE media.id=$mediaId";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
	$page_title = "Media Not Found | PixelStock Admin";
	include 'header.php';
?>
	<div class="col-md-10 px-4 py-4">
		<h1 class="h3">Media not found</h1>
		<a href="manage_media.php" class="btn btn-outline-secondary">Back to media moderation</a>
	</div>
<?php
	include 'footer.php';
	exit;
}

$media = mysqli_fetch_assoc($result);
$tagsResult = mysqli_query($conn, "SELECT tags.name FROM tags JOIN media_tags ON tags.tag_id=media_tags.tag_id WHERE media_tags.media_id=$mediaId ORDER BY tags.name");
$reportsResult = mysqli_query($conn, "SELECT reports.*, users.username, users.email FROM reports LEFT JOIN users ON users.user_id=reports.reporter_id WHERE reports.media_id=$mediaId ORDER BY reports.created_at DESC");
$mediaRoot = realpath(__DIR__ . "/../media");
$filePath = realpath(__DIR__ . "/../" . $media['file_path']);
$previewUrl = "";
if ($mediaRoot && $filePath && strpos($filePath, $mediaRoot . DIRECTORY_SEPARATOR) === 0) {
	$previewUrl = "../" . str_replace("\\", "/", $media['file_path']);
}
$page_title = $media['title'] . " | Media Review";
include 'header.php';
?>

<div class="col-md-10 px-4 py-4">
	<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
		<div><h1 class="h2 mb-1">Media Review</h1><span class="badge <?php echo $media['status'] == 'approved' ? 'text-bg-success' : ($media['status'] == 'pending' ? 'text-bg-warning' : 'text-bg-secondary'); ?>"><?php echo htmlspecialchars(ucfirst($media['status'])); ?></span></div>
		<a href="manage_media.php" class="btn btn-outline-secondary">Back to media moderation</a>
	</div>

	<div class="row g-4">
		<div class="col-lg-7">
			<div class="card">
				<?php if ($previewUrl != "" && $media['media_type'] == "image") { ?>
					<img src="<?php echo htmlspecialchars($previewUrl); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($media['title']); ?>">
				<?php } elseif ($previewUrl != "") { ?>
					<video class="w-100" controls preload="metadata"><source src="<?php echo htmlspecialchars($previewUrl); ?>"></video>
				<?php } else { ?>
					<div class="card-body text-secondary">Media file is missing or outside the media folder.</div>
				<?php } ?>
				<div class="card-body">
					<h2 class="h4"><?php echo htmlspecialchars($media['title']); ?></h2>
					<p class="mb-2"><?php echo nl2br(htmlspecialchars($media['description'] ?? "")); ?></p>
					<p class="text-secondary mb-1">Category: <?php echo htmlspecialchars($media['category_name'] ?? "Uncategorized"); ?></p>
					<p class="text-secondary mb-0">Type: <?php echo htmlspecialchars(ucfirst($media['media_type'])); ?> · Uploaded: <?php echo htmlspecialchars($media['created_at'] ?? ""); ?></p>
					<?php if ($tagsResult && mysqli_num_rows($tagsResult) > 0) { ?>
						<hr><strong>Tags:</strong>
						<?php while ($tag = mysqli_fetch_assoc($tagsResult)) { ?><span class="badge text-bg-light border"><?php echo htmlspecialchars($tag['name']); ?></span><?php } ?>
					<?php } ?>
				</div>
			</div>
		</div>
		<div class="col-lg-5">
			<div class="card mb-4"><div class="card-body">
				<h2 class="h5">Uploader and statistics</h2>
				<p class="mb-1"><?php echo htmlspecialchars($media['full_name'] ?? "Unknown"); ?> (@<?php echo htmlspecialchars($media['username'] ?? "unknown"); ?>)</p>
				<p class="small text-secondary"><?php echo htmlspecialchars($media['email'] ?? ""); ?></p>
				<p class="mb-1">Views: <?php echo number_format((int)$media['views_count']); ?></p>
				<p class="mb-1">Likes: <?php echo number_format((int)$media['likes_count']); ?></p>
				<p class="mb-1">Downloads: <?php echo number_format((int)$media['downloads_count']); ?></p>
				<p class="mb-0">Featured: <?php echo (int)$media['is_featured'] ? "Yes" : "No"; ?></p>
			</div></div>
			<div class="card"><div class="card-body">
				<h2 class="h5">Reports about this media</h2>
				<?php if ($reportsResult && mysqli_num_rows($reportsResult) > 0) { ?>
					<?php while ($report = mysqli_fetch_assoc($reportsResult)) { ?>
						<div class="border-bottom pb-2 mb-2">
							<strong><?php echo htmlspecialchars(ucfirst($report['status'])); ?></strong>
							<p class="small mb-1">By <?php echo htmlspecialchars($report['username'] ?? "Unknown user"); ?> · <?php echo htmlspecialchars($report['created_at']); ?></p>
							<p class="mb-0"><?php echo nl2br(htmlspecialchars($report['reason'])); ?></p>
							<?php if (!empty($report['admin_notes'])) { ?><p class="small text-secondary mb-0">Admin notes: <?php echo nl2br(htmlspecialchars($report['admin_notes'])); ?></p><?php } ?>
						</div>
					<?php } ?>
				<?php } else { ?><p class="text-secondary mb-0">No reports have been submitted for this media.</p><?php } ?>
			</div></div>
		</div>
	</div>
</div>
<?php include 'footer.php'; ?>
