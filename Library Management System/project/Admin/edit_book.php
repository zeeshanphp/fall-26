<?php
include 'db.php';

$style = "";
$message = "";
$id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;

if ($id <= 0) {
    die("Invalid book ID.");
}

// Fetch existing book details
$fetchSql = "SELECT b.*,
                    c.catname AS category_name
             FROM books b
             LEFT JOIN categories c ON b.category_id = c.catId
             WHERE b.id = $id
             LIMIT 1";
$fetch = mysqli_query($conn, $fetchSql);
$row = mysqli_fetch_assoc($fetch);

if (!$row) {
    die("Book not found.");
}

if (isset($_POST['edit_book'])) {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $isbn = trim($_POST['isbn']);
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $publication_year = !empty($_POST['publication_year']) ? (int)$_POST['publication_year'] : null;
    $total_copies = max(1, (int)$_POST['total_copies']);
    $coverDir = 'Covers/';
    if (!is_dir($coverDir)) {
        mkdir($coverDir, 0775, true);
    }
    $coverPath = !empty($row['book_cover']) ? $row['book_cover'] : 'avtar.jpg';
    $uploadOk = true;

    if (!empty($_FILES['cover']['name']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowedExt)) {
            $style = "text-danger";
            $message = "Cover image sirf JPG, JPEG, PNG ya WEBP format mein honi chahiye.";
            $uploadOk = false;
        } else {
            $newFileName = uniqid('cover_', true) . '.' . $ext;
            $targetPath = $coverDir . $newFileName;

            if (move_uploaded_file($_FILES['cover']['tmp_name'], $targetPath)) {
                // Purani custom image delete karein (default avatar files ko delete na karein)
                if (
                    !empty($row['book_cover']) &&
                    !in_array(basename($row['book_cover']), ['avtar.jpg', 'avatar.jpeg', 'default-book.png']) &&
                    file_exists($row['book_cover'])
                ) {
                    unlink($row['book_cover']);
                }
                $coverPath = $targetPath;
            } else {
                $style = "text-danger";
                $message = "Cover image upload karne mein masla aaya.";
                $uploadOk = false;
            }
        }
    }

    if ($uploadOk) {
        $diff = $total_copies - (int)$row['total_copies'];
        $newAvailable = max(0, (int)$row['available_copies'] + $diff);
        if ($newAvailable > $total_copies) {
            $newAvailable = $total_copies;
        }

        $catVal = !is_null($category_id) ? $category_id : "NULL";
        $isbnVal = $isbn !== "" ? "'" . mysqli_real_escape_string($conn, $isbn) . "'" : "NULL";
        $coverVal = "'" . mysqli_real_escape_string($conn, $coverPath) . "'";
        $yearVal = !is_null($publication_year) ? $publication_year : "NULL";

        $titleEsc = mysqli_real_escape_string($conn, $title);
        $authorEsc = mysqli_real_escape_string($conn, $author);

        $query = "UPDATE books SET
                    category_id = $catVal,
                    title = '$titleEsc',
                    author = '$authorEsc',
                    isbn = $isbnVal,
                    book_cover = $coverVal,
                    publication_year = $yearVal,
                    total_copies = $total_copies,
                    available_copies = $newAvailable
                  WHERE id = $id";

        if (mysqli_query($conn, $query)) {
            $style = "text-success";
            $message = "Book Updated Successfully...";
            $fetch = mysqli_query($conn, $fetchSql);
            $row = mysqli_fetch_assoc($fetch);
        } else {
            $style = "text-danger";
            $message = "Database error: " . mysqli_error($conn);
        }
    }
}
?>
<?php include 'header.php' ?>
<div class="col-md-8 mx-4 mt-4" style="background: #fff;">
    <center><span class="text-color"> <b> EDIT BOOKS </b></span></center>
    <form method="POST" enctype="multipart/form-data">
        <table class="table table-borderless">
            <?php if (!empty($message)): ?>
                <tr>
                    <td colspan="2" class="<?php echo htmlspecialchars($style); ?>">
                        <center><b><?php echo htmlspecialchars($message); ?></b></center>
                    </td>
                </tr>
            <?php endif; ?>

            <tr>
                <td>Book Title</td>
                <td>
                    <input type="text" class="form-control" name="title"
                        value="<?php echo htmlspecialchars($row['title']); ?>" required />
                </td>
            </tr>

            <tr>
                <td>Author</td>
                <td>
                    <input type="text" class="form-control" name="author"
                        value="<?php echo htmlspecialchars($row['author']); ?>" required />
                </td>
            </tr>

            <tr>
                <td>ISBN</td>
                <td>
                    <input type="text" class="form-control" name="isbn"
                        value="<?php echo htmlspecialchars($row['isbn'] ?? ''); ?>" />
                </td>
            </tr>

            <tr>
                <td>Category</td>
                <td>
                    <select name="category_id" class="form-control">
                        <option value="">-- Select Category --</option>
                        <?php
                        $catResult = mysqli_query($conn, "SELECT * FROM categories");
                        while ($row_cat = mysqli_fetch_assoc($catResult)) {
                            $selected = ((int)$row['catId'] === (int)$row_cat['catId']) ? 'selected' : '';
                        ?>
                            <option value="<?php echo (int)$row_cat['catId']; ?>" <?php echo $selected; ?>>
                                <?php echo htmlspecialchars($row_cat['catname']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Publication Year</td>
                <td>
                    <input type="number" class="form-control" name="publication_year"
                        min="1901" max="2099"
                        value="<?php echo htmlspecialchars($row['publication_year'] ?? ''); ?>" />
                </td>
            </tr>

            <tr>
                <td>Total Copies</td>
                <td>
                    <input type="number" class="form-control" name="total_copies"
                        min="1" value="<?php echo (int)$row['total_copies']; ?>" required />
                </td>
            </tr>

            <tr>
                <td>Current Cover</td>
                <td>
                    <?php $currentCover = !empty($row['book_cover']) ? htmlspecialchars($row['book_cover']) : 'avtar.jpg'; ?>
                    <img src="Covers/<?php echo $currentCover; ?>" alt="Current Cover"
                        style="width: 55px; height: 75px; object-fit: cover; border-radius: 4px;" />
                </td>
            </tr>

            <tr>
                <td>New Book Cover</td>
                <td>
                    <input type="file" name="cover" class="form-control-file" accept=".jpg,.jpeg,.png,.webp" />
                </td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <input type="submit" name="edit_book" class="btn btn-primary" value="Update Book" />
                </td>
            </tr>
        </table>
    </form>
</div>
</div>

</div>
</body>

</html>