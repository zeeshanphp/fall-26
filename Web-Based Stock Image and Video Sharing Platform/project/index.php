<?php
include 'connection.php';
$page_title = "PixelStock | Home";

$category_result = mysqli_query($conn, "SELECT category_id, name FROM categories ORDER BY name LIMIT 8");
$media_fields = "SELECT media.id, media.title, media.media_type, media.file_path, media.views_count, media.likes_count,
	media.is_featured, categories.name AS category_name, users.username
	FROM media
	LEFT JOIN categories ON categories.category_id = media.category_id
	LEFT JOIN users ON users.user_id = media.user_id";
$popular_result = mysqli_query($conn, $media_fields . " WHERE media.status='approved' ORDER BY media.likes_count DESC, media.views_count DESC, media.id DESC LIMIT 4");
$featured_result = mysqli_query($conn, $media_fields . " WHERE media.status='approved' AND media.is_featured=1 ORDER BY media.id DESC LIMIT 4");
$media_result = mysqli_query($conn, $media_fields . " WHERE media.status='approved' ORDER BY media.id DESC LIMIT 8");

include 'header.php';
?>

<main>
	<section class="bg-success text-white py-5">
		<div class="container py-4">
			<h1 class="display-4 fw-bold">Discover photos and videos</h1>
			<p class="lead">Explore media shared by the PixelStock community.</p>
			<form action="gallery.php" method="get" class="row g-2 mb-3">
				<div class="col-md-8"><input type="search" name="q" class="form-control form-control-lg" placeholder="Search titles, descriptions, or tags"></div>
				<div class="col-auto"><button type="submit" class="btn btn-light btn-lg">Search</button></div>
			</form>
			<a href="gallery.php" class="btn btn-light">Browse the gallery</a>
		</div>
	</section>

	<div class="container py-5">
		<h2 class="mb-3">Categories</h2>
		<div class="mb-5">
			<?php if ($category_result && mysqli_num_rows($category_result) > 0) { ?>
				<?php while ($category = mysqli_fetch_assoc($category_result)) { ?>
					<a href="gallery.php?category=<?php echo (int)$category['category_id']; ?>" class="btn btn-outline-success rounded-pill m-1"><?php echo htmlspecialchars($category['name']); ?></a>
				<?php } ?>
			<?php } else { ?><p class="text-secondary">Categories will appear here.</p><?php } ?>
		</div>

		<h2 class="mb-3">Popular Media</h2>
		<div class="row g-4 mb-5">
			<?php if ($popular_result && mysqli_num_rows($popular_result) > 0) { ?>
				<?php while ($media = mysqli_fetch_assoc($popular_result)) { ?>
					<div class="col-sm-6 col-lg-3"><a href="media-details.php?id=<?php echo (int)$media['id']; ?>" class="text-decoration-none text-dark">
							<div class="card h-100">
								<?php if ($media['media_type'] == "image") { ?><img src="<?php echo htmlspecialchars($media['file_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($media['title']); ?>"><?php } else { ?><div class="ratio ratio-4x3 bg-secondary-subtle d-flex align-items-center justify-content-center"><span class="fs-1">▶</span></div><?php } ?>
								<div class="card-body"><span class="badge text-bg-success"><?php echo htmlspecialchars(ucfirst($media['media_type'])); ?></span>
									<h3 class="h6 mt-2"><?php echo htmlspecialchars($media['title']); ?></h3>
									<p class="small text-secondary mb-0"><?php echo htmlspecialchars($media['category_name'] ?? "Uncategorized"); ?> · by <?php echo htmlspecialchars($media['username'] ?? "Creator"); ?></p>
									<p class="small mt-2 mb-0"><?php echo (int)$media['likes_count']; ?> likes · <?php echo (int)$media['views_count']; ?> views</p>
								</div>
							</div>
						</a></div>
				<?php } ?>
			<?php } else { ?><div class="col-12">
					<p class="text-secondary">No popular media yet.</p>
				</div><?php } ?>
		</div>

		<h2 class="mb-3">Featured Media</h2>
		<div class="row g-4 mb-5">
			<?php if ($featured_result && mysqli_num_rows($featured_result) > 0) { ?>
				<?php while ($media = mysqli_fetch_assoc($featured_result)) { ?>
					<div class="col-sm-6 col-lg-3"><a href="media-details.php?id=<?php echo (int)$media['id']; ?>" class="text-decoration-none text-dark">
							<div class="card h-100">
								<?php if ($media['media_type'] == "image") { ?>
									<img src="<?php echo htmlspecialchars($media['file_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($media['title']); ?>">
								<?php } else { ?>
									<div class="ratio ratio-16x9 bg-dark">
										<video controls preload="metadata">
											<source src="<?php echo htmlspecialchars($media['file_path']); ?>">
										</video>
									</div>
								<?php } ?>
								<div class="card-body"><span class="badge text-bg-warning">Featured</span>
									<h3 class="h6 mt-2"><?php echo htmlspecialchars($media['title']); ?></h3>
									<p class="small text-secondary mb-0"><?php echo htmlspecialchars($media['category_name'] ?? "Uncategorized"); ?> · by <?php echo htmlspecialchars($media['username'] ?? "Creator"); ?></p>
								</div>
							</div>
						</a></div>
				<?php } ?>
			<?php } else { ?><div class="col-12">
					<p class="text-secondary">No featured media selected yet.</p>
				</div><?php } ?>
		</div>

		<div class="d-flex justify-content-between align-items-center mb-3">
			<h2 class="mb-0">Recently uploaded</h2>
			<a href="gallery.php">View all media</a>
		</div>
		<div class="row g-4">
			<?php if ($media_result && mysqli_num_rows($media_result) > 0) { ?>
				<?php while ($media = mysqli_fetch_assoc($media_result)) { ?>
					<div class="col-sm-6 col-lg-3">
						<a href="media-details.php?id=<?php echo (int)$media['id']; ?>" class="text-decoration-none text-dark">
							<div class="card h-100">
								<?php if ($media['media_type'] == "image") { ?>
									<img src="<?php echo htmlspecialchars($media['file_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($media['title']); ?>">
								<?php } else { ?>
									<div class="ratio ratio-16x9 bg-dark">
										<video controls preload="metadata">
											<source src="<?php echo htmlspecialchars($media['file_path']); ?>">
										</video>
									</div>
								<?php } ?>
								<div class="card-body">
									<span class="badge text-bg-success"><?php echo htmlspecialchars(ucfirst($media['media_type'])); ?></span>
									<?php if ($media['is_featured']) { ?><span class="badge text-bg-warning">Featured</span><?php } ?>
									<h3 class="h6 mt-2"><?php echo htmlspecialchars($media['title']); ?></h3>
									<p class="small text-secondary mb-0"><?php echo htmlspecialchars($media['category_name'] ?? "Uncategorized"); ?> · by <?php echo htmlspecialchars($media['username'] ?? "Creator"); ?></p>
									<p class="small text-secondary mt-2 mb-0"><?php echo (int)$media['views_count']; ?> views · <?php echo (int)$media['likes_count']; ?> likes</p>
								</div>
							</div>
						</a>
					</div>
				<?php } ?>
			<?php } else { ?><div class="col-12">
					<p class="text-secondary">No media has been uploaded yet.</p>
				</div><?php } ?>
		</div>
	</div>
</main>

<?php include 'footer.php'; ?>