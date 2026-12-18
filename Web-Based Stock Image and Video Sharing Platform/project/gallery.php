<?php
include 'connection.php';
$page_title = "Media Gallery | PixelStock";

$search = isset($_GET['q']) ? $_GET['q'] : "";
$media_type = isset($_GET['type']) ? $_GET['type'] : "";
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$where = " WHERE media.status='approved'";

if ($search != "") {
	$where .= " AND (
		media.title LIKE '%$search%'
		OR media.description LIKE '%$search%'
		OR EXISTS (
			SELECT 1 FROM media_tags
			JOIN tags ON tags.tag_id=media_tags.tag_id
			WHERE media_tags.media_id=media.id AND tags.name LIKE '%$search%'
		)
	)";
}
if ($category_id > 0) {
	$where .= " AND media.category_id=$category_id";
}

$category_result = mysqli_query($conn, "SELECT category_id, name FROM categories ORDER BY name");
$media_query = "SELECT media.id, media.title, media.media_type, media.file_path, media.views_count, media.likes_count,
	media.downloads_count, media.is_featured, categories.name AS category_name, users.username
	FROM media
	LEFT JOIN categories ON categories.category_id=media.category_id
	LEFT JOIN users ON users.user_id=media.user_id";

$image_result = false;
$video_result = false;
if ($media_type != "video") {
	$image_result = mysqli_query($conn, $media_query . $where . " AND media.media_type='image' ORDER BY media.is_featured DESC, media.id DESC");
}
if ($media_type != "image") {
	$video_result = mysqli_query($conn, $media_query . $where . " AND media.media_type='video' ORDER BY media.is_featured DESC, media.id DESC");
}

include 'header.php';
?>

<main class="container py-5">
	<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
		<div>
			<h1 class="h2">Media Gallery</h1>
			<p class="text-secondary mb-0"><?php if ($search != "") { ?>Search results for “<?php echo htmlspecialchars($search); ?>”<?php } else { ?>Browse images and videos shared by creators.<?php } ?></p>
		</div>
		<form method="get" class="row g-2">
			<div class="col-12"><input type="search" name="q" value="<?php echo htmlspecialchars($search); ?>" class="form-control" placeholder="Search titles, descriptions, or tags"></div>
			<div class="col-auto">
				<select name="type" class="form-select" aria-label="Media type">
					<option value="">All media</option>
					<option value="image" <?php if ($media_type == "image") echo "selected"; ?>>Images</option>
					<option value="video" <?php if ($media_type == "video") echo "selected"; ?>>Videos</option>
				</select>
			</div>
			<div class="col-auto">
				<select name="category" class="form-select" aria-label="Category">
					<option value="">All categories</option>
					<?php if ($category_result) {
						while ($category = mysqli_fetch_assoc($category_result)) { ?>
							<option value="<?php echo (int)$category['category_id']; ?>" <?php if ($category_id == $category['category_id']) echo "selected"; ?>><?php echo htmlspecialchars($category['name']); ?></option>
					<?php }
					} ?>
				</select>
			</div>
			<div class="col-auto"><button class="btn btn-success" type="submit">Search / Filter</button></div>
		</form>
	</div>

	<?php
	$mediaSections = array();
	if ($media_type != "video") $mediaSections[] = array("Images", $image_result);
	if ($media_type != "image") $mediaSections[] = array("Videos", $video_result);
	foreach ($mediaSections as $section) {
		$sectionTitle = $section[0];
		$sectionResult = $section[1];
	?>
		<section class="mb-5">
			<h2 class="h3 mb-3"><?php echo $sectionTitle; ?></h2>
			<div class="row g-4">
				<?php if ($sectionResult && mysqli_num_rows($sectionResult) > 0) { ?>
					<?php while ($media = mysqli_fetch_assoc($sectionResult)) { ?>
						<div class="col-sm-6 col-lg-4">
							<div class="card h-100">
								<?php if ($media['media_type'] == "image") { ?>
									<a href="media-details.php?id=<?php echo (int)$media['id']; ?>"><img src="<?php echo htmlspecialchars($media['file_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($media['title']); ?>"></a>
								<?php } else { ?>
									<div class="ratio ratio-16x9 bg-dark">
										<video controls preload="metadata">
											<source src="<?php echo htmlspecialchars($media['file_path']); ?>">
										</video>
									</div>
								<?php } ?>
								<div class="card-body">
									<div class="d-flex justify-content-between"><span class="badge text-bg-success"><?php echo htmlspecialchars(ucfirst($media['media_type'])); ?></span><?php if ($media['is_featured']) { ?><span class="badge text-bg-warning">Featured</span><?php } ?></div>
									<h3 class="h5 mt-2"><a href="media-details.php?id=<?php echo (int)$media['id']; ?>" class="text-decoration-none text-dark"><?php echo htmlspecialchars($media['title']); ?></a></h3>
									<p class="small text-secondary"><?php echo htmlspecialchars($media['category_name'] ?? "Uncategorized"); ?> · by <?php echo htmlspecialchars($media['username'] ?? "Creator"); ?></p>
									<p class="small mb-0"><?php echo (int)$media['views_count']; ?> views · <?php echo (int)$media['likes_count']; ?> likes · <?php echo (int)$media['downloads_count']; ?> downloads</p>
								</div>
							</div>
						</div>
					<?php } ?>
				<?php } else { ?>
					<div class="col-12">
						<div class="alert alert-light">No <?php echo strtolower($sectionTitle); ?> match this search.</div>
					</div>
				<?php } ?>
			</div>
		</section>
	<?php } ?>
</main>

<?php include 'footer.php'; ?>