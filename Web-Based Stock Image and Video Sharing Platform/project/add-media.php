<?php
include 'connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit;
}

$message = "";
$style = "text-success";
$userId = (int)$_SESSION['user_id'];

if (isset($_POST['upload_media'])) {
    $mediaType = $_POST['media_type'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $categoryId = (int)$_POST['category_id'];
    $tags = explode(',', $_POST['tags']);
    $uploadDir = "media/";

    if ($mediaType == "image") {
        $uploadDir .= "images/";
        $allowedExt = array("jpg", "jpeg", "png", "webp");
    } else {
        $uploadDir .= "videos/";
        $allowedExt = array("mp4", "webm", "mov");
    }

    $ext = strtolower(pathinfo($_FILES['media_file']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt)) {
        $message = "This file type is not allowed.";
        $style = "text-danger";
    } else {
        $uploadDir = $uploadDir . basename($_FILES['media_file']['name']);
        if (move_uploaded_file($_FILES['media_file']['tmp_name'], $uploadDir)) {
            $filePath = $uploadDir;
            $query = "INSERT INTO media
				(user_id, category_id, title, description, media_type, file_path, status, views_count, downloads_count, likes_count, is_featured)
				VALUES ($userId, $categoryId, '$title', '$description', '$mediaType', '$filePath', 'pending', 0, 0, 0, 0)";

            if (mysqli_query($conn, $query)) {
                $mediaId = mysqli_insert_id($conn);
                foreach ($tags as $tagName) {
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
				$message = "Media uploaded successfully and sent for administrator review.";
            } else {
                unlink($filePath);
                $message = "Could not save media information.";
                $style = "text-danger";
            }
        } else {
            $message = "Could not upload the file.";
            $style = "text-danger";
        }
    }
}

$catResult = mysqli_query($conn, "SELECT * FROM categories");
include 'header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4>ADD MEDIA</h4>
                </div>
                <div class="card-body">
                    <?php if ($message != "") { ?><div class="alert alert-light <?php echo $style; ?>"><b><?php echo htmlspecialchars($message); ?></b></div><?php } ?>
                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3"><label class="form-label">Media Type</label><select name="media_type" class="form-select" required>
                                <option value="image">Image</option>
                                <option value="video">Video</option>
                            </select></div>
                        <div class="mb-3"><label class="form-label">Title</label><input type="text" name="title" class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                        <div class="mb-3"><label class="form-label">Tags</label><input type="text" name="tags" class="form-control" placeholder="nature, landscape, sunset">
                            <div class="form-text">Separate tags with commas.</div>
                        </div>
                        <div class="mb-3"><label class="form-label">Category</label><select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                <?php while ($row_cat = mysqli_fetch_assoc($catResult)) { ?><option value="<?php echo (int)$row_cat['category_id']; ?>"><?php echo htmlspecialchars($row_cat['name']); ?></option><?php } ?>
                            </select></div>
                        <div class="mb-3"><label class="form-label">Media File</label><input type="file" name="media_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.mp4,.webm,.mov" required></div>
                        <input type="submit" name="upload_media" value="UPLOAD MEDIA" class="btn btn-success">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
