<?php
include '../connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
	header('location:../login.php');
	exit;
}

$message = "";
$messageType = "success";

if (isset($_POST['media_action'])) {
	$mediaId = (int)$_POST['media_id'];
	$action = $_POST['media_action'];

	if ($action == "status") {
		$status = $_POST['status'];
		$allowedStatuses = array("pending", "approved", "rejected", "hidden");
		if (in_array($status, $allowedStatuses, true)) {
			$query = "UPDATE media SET status='$status' WHERE id=$mediaId";
			if (mysqli_query($conn, $query)) {
				$message = "Media status updated.";
			} else {
				$message = "Could not update media status. Check that the media status migration has been run.";
				$messageType = "danger";
			}
		}
	} elseif ($action == "feature") {
		$featureValue = (isset($_POST['feature_value']) && (int)$_POST['feature_value'] == 1) ? 1 : 0;
		$mediaCheck = mysqli_query($conn, "SELECT status FROM media WHERE id=$mediaId");
		if ($mediaCheck && mysqli_num_rows($mediaCheck) > 0 && mysqli_fetch_assoc($mediaCheck)['status'] == "approved" && mysqli_query($conn, "UPDATE media SET is_featured=$featureValue WHERE id=$mediaId")) {
			$message = $featureValue ? "Media marked as featured." : "Media removed from featured.";
		} else {
			$message = "Only approved media can be featured.";
			$messageType = "warning";
		}
	} elseif ($action == "delete") {
		$fileResult = mysqli_query($conn, "SELECT file_path FROM media WHERE id=$mediaId");
		if ($fileResult && mysqli_num_rows($fileResult) > 0) {
			$media = mysqli_fetch_assoc($fileResult);
			mysqli_query($conn, "DELETE FROM likes WHERE media_id=$mediaId");
			mysqli_query($conn, "DELETE FROM favorites WHERE media_id=$mediaId");
			mysqli_query($conn, "DELETE FROM media_tags WHERE media_id=$mediaId");
			mysqli_query($conn, "DELETE FROM reports WHERE media_id=$mediaId");
			mysqli_query($conn, "DELETE FROM media_views WHERE media_id=$mediaId");
			mysqli_query($conn, "DELETE FROM media_downloads WHERE media_id=$mediaId");

			if (mysqli_query($conn, "DELETE FROM media WHERE id=$mediaId")) {
				$mediaRoot = realpath(__DIR__ . "/../media");
				$filePath = realpath(__DIR__ . "/../" . $media['file_path']);
				if ($mediaRoot && $filePath && strpos($filePath, $mediaRoot . DIRECTORY_SEPARATOR) === 0 && is_file($filePath)) {
					unlink($filePath);
				}
				$message = "Media and its stored file were removed.";
			} else {
				$message = "Could not remove this media record.";
				$messageType = "danger";
			}
		} else {
			$message = "Media was not found.";
			$messageType = "danger";
		}
	}
}

$query = "SELECT media.id, media.title, media.description, media.media_type, media.file_path,
	media.status, media.is_featured, media.views_count, media.downloads_count, media.likes_count, media.created_at,
	categories.name AS category_name, users.username, users.full_name
	FROM media
	LEFT JOIN categories ON categories.category_id=media.category_id
	LEFT JOIN users ON users.user_id=media.user_id ORDER BY media.id DESC";
$mediaResult = mysqli_query($conn, $query);
$page_title = "Media Moderation | PixelStock Admin";
include 'header.php';
?>

<div class="col-md-10 px-4 py-4">
	<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
		<div>
			<h1 class="h2 mb-1">Media Moderation</h1>
			<p class="text-secondary mb-0">Review uploads, update their visibility, and manage featured media.</p>
		</div>
		<a href="platform_dashboard.php" class="btn btn-outline-secondary">Admin dashboard</a>
	</div>
	<?php if ($message != "") { ?><div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div><?php } ?>

	<div class="table-responsive bg-white rounded shadow-sm">
		<table class="table table-striped align-middle mb-0">
			<thead>
				<tr>
					<th>Preview</th>
					<th>Media</th>
					<th>Uploader</th>
					<th>Statistics</th>
					<th>Moderation</th>
				</tr>
			</thead>
			<tbody>
				<?php if ($mediaResult && mysqli_num_rows($mediaResult) > 0) { ?>
					<?php while ($media = mysqli_fetch_assoc($mediaResult)) {
						$storedPath = str_replace("\\", "/", $media['file_path']);
						$mediaRoot = realpath(__DIR__ . "/../media");
						$filePath = realpath(__DIR__ . "/../" . $storedPath);
						$previewUrl = ($mediaRoot && $filePath && strpos($filePath, $mediaRoot . DIRECTORY_SEPARATOR) === 0) ? "../" . $storedPath : "";
					?>
						<tr>
							<td style="min-width:130px">
								<?php if ($previewUrl != "" && $media['media_type'] == "image") { ?><img src="<?php echo htmlspecialchars($previewUrl); ?>" alt="" class="img-fluid rounded" style="max-height:90px">
								<?php } elseif ($previewUrl != "") { ?><video controls preload="metadata" style="max-width:150px;max-height:90px">
										<source src="<?php echo htmlspecialchars($previewUrl); ?>">
									</video>
								<?php } else { ?><span class="text-secondary">Preview unavailable</span><?php } ?>
							</td>
							<td style="min-width:190px"><strong><?php echo htmlspecialchars($media['title']); ?></strong><br>
								<span class="badge text-bg-light"><?php echo htmlspecialchars(ucfirst($media['media_type'])); ?></span>
								<span class="badge text-bg-secondary"><?php echo htmlspecialchars($media['category_name'] ?? "Uncategorized"); ?></span><br>
								<small class="text-secondary"><?php echo htmlspecialchars($media['created_at'] ?? ""); ?></small>
							</td>
							<td><?php echo htmlspecialchars($media['full_name'] ?? $media['username'] ?? "Unknown"); ?><br><small>@<?php echo htmlspecialchars($media['username'] ?? ""); ?></small></td>
							<td><small><?php echo number_format((int)$media['views_count']); ?> views<br><?php echo number_format((int)$media['likes_count']); ?> likes<br><?php echo number_format((int)$media['downloads_count']); ?> downloads</small></td>
							<td style="min-width:230px">
								<span class="badge <?php echo $media['status'] == 'approved' ? 'text-bg-success' : ($media['status'] == 'pending' ? 'text-bg-warning' : 'text-bg-secondary'); ?> mb-2"><?php echo htmlspecialchars(ucfirst($media['status'])); ?></span>
								<form method="post" class="mb-2">
									<input type="hidden" name="media_id" value="<?php echo (int)$media['id']; ?>">
									<input type="hidden" name="media_action" value="status">
									<div class="input-group input-group-sm"><select name="status" class="form-select">
											<?php foreach (array("pending", "approved", "rejected", "hidden") as $status) { ?><option value="<?php echo $status; ?>" <?php if ($media['status'] == $status) echo "selected"; ?>><?php echo ucfirst($status); ?></option><?php } ?>
										</select><button class="btn btn-outline-success" type="submit">Save</button></div>
								</form>
								<div class="d-flex flex-wrap gap-1">
									<?php if ($media['status'] == "approved") { ?>
										<form method="post"><input type="hidden" name="media_id" value="<?php echo (int)$media['id']; ?>"><input type="hidden" name="media_action" value="feature"><input type="hidden" name="feature_value" value="<?php echo $media['is_featured'] ? 0 : 1; ?>"><button class="btn btn-sm btn-outline-warning" type="submit"><?php echo $media['is_featured'] ? "Unfeature" : "Feature"; ?></button></form>
									<?php } ?>
								<a class="btn btn-sm btn-outline-primary" href="media_details.php?id=<?php echo (int)$media['id']; ?>">Open</a>
									<form method="post" onsubmit="return confirm('Permanently remove this media and its file?');"><input type="hidden" name="media_id" value="<?php echo (int)$media['id']; ?>"><input type="hidden" name="media_action" value="delete"><button class="btn btn-sm btn-outline-danger" type="submit">Remove</button></form>
								</div>
							</td>
						</tr>
					<?php } ?>
				<?php } else { ?><tr>
						<td colspan="5" class="text-center py-4">No media matches these filters.</td>
					</tr><?php } ?>
			</tbody>
		</table>
	</div>
</div>
<?php include 'footer.php'; ?>
