<?php
include 'connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
	header('location:login.php');
	exit;
}

$userId = (int)$_SESSION['user_id'];
$mediaId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = "";
$messageType = "danger";
$mediaResult = mysqli_query($conn, "SELECT * FROM media WHERE id=$mediaId AND user_id=$userId");
if (!$mediaResult || mysqli_num_rows($mediaResult) == 0) {
	header('location:dashboard.php');
	exit;
}
$media = mysqli_fetch_assoc($mediaResult);

if (isset($_POST['update_media'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$categoryId = (int)$_POST['category_id'];
	$tagNames = explode(',', $_POST['tags']);
	$query = "UPDATE media SET title='$title', description='$description', category_id=$categoryId WHERE id=$mediaId AND user_id=$userId";

	if (mysqli_query($conn, $query)) {
		mysqli_query($conn, "DELETE FROM media_tags WHERE media_id=$mediaId");
		foreach ($tagNames as $tagName) {
			$tagName = trim($tagName);
			if ($tagName != "") {
				$tagResult = mysqli_query($conn, "SELECT tag_id FROM tags WHERE name='$tagName'");
				if (mysqli_num_rows($tagResult) > 0) {
					$tagRow = mysqli_fetch_assoc($tagResult);
					$tagId = (int)$tagRow['tag_id'];
				} else {
					mysqli_query($conn, "INSERT INTO tags (name) VALUES ('$tagName')");
					$tagId = mysqli_insert_id($conn);
				}
				mysqli_query($conn, "INSERT IGNORE INTO media_tags (media_id, tag_id) VALUES ($mediaId, $tagId)");
			}
		}
		header("location:dashboard.php");
		exit;
	} else {
		$message = "Could not update this media.";
	}
}

$tagResult = mysqli_query($conn, "SELECT GROUP_CONCAT(tags.name SEPARATOR ', ') AS tag_names FROM tags JOIN media_tags ON tags.tag_id=media_tags.tag_id WHERE media_tags.media_id=$mediaId");
$tagRow = $tagResult ? mysqli_fetch_assoc($tagResult) : array("tag_names" => "");
$categoryResult = mysqli_query($conn, "SELECT category_id, name FROM categories ORDER BY name");
$page_title = "Edit Media | PixelStock";

include 'header.php';
?>

<main class="container py-5">
	<div class="row justify-content-center"><div class="col-lg-8">
		<div class="card">
			<div class="card-header"><h1 class="h4 mb-0">Edit Media</h1></div>
			<div class="card-body">
				<?php if ($message != "") { ?><div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div><?php } ?>
				<form method="post">
					<div class="mb-3"><label class="form-label">Title</label><input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($media['title']); ?>" required></div>
					<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($media['description']); ?></textarea></div>
					<div class="mb-3"><label class="form-label">Category</label><select name="category_id" class="form-select" required>
						<?php if ($categoryResult) { while ($category = mysqli_fetch_assoc($categoryResult)) { ?>
							<option value="<?php echo (int)$category['category_id']; ?>" <?php if ($category['category_id'] == $media['category_id']) { echo "selected"; } ?>><?php echo htmlspecialchars($category['name']); ?></option>
						<?php } } ?>
					</select></div>
					<div class="mb-3"><label class="form-label">Tags</label><input type="text" name="tags" class="form-control" value="<?php echo htmlspecialchars($tagRow['tag_names'] ?? ""); ?>" placeholder="nature, landscape, sunset"><div class="form-text">Separate tags with commas.</div></div>
					<button type="submit" name="update_media" class="btn btn-success">Save changes</button>
					<a href="dashboard.php" class="btn btn-outline-secondary">Cancel</a>
				</form>
			</div>
		</div>
	</div></div>
</main>

<?php include 'footer.php'; ?>
