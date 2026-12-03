<?php
include 'db.php';
$style = "";
$message = "";

if (isset($_POST['add_book'])) {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $isbn = trim($_POST['isbn']);
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $publication_year = !empty($_POST['publication_year']) ? (int)$_POST['publication_year'] : null;
    $total_copies = max(1, (int)$_POST['total_copies']);
    $created_by = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

    $coverPath = null;
    $uploadOk = true;

    if (!empty($_FILES['cover']['name']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
        $coverDir = 'uploads/covers/';
        if (!is_dir($coverDir)) {
            mkdir($coverDir, 0775, true);
        }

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
                $coverPath = $targetPath;
            } else {
                $style = "text-danger";
                $message = "Please upload cover image";
                $uploadOk = false;
            }
        }
    }
    if ($uploadOk) {
        $catVal = !is_null($category_id) ? $category_id : "NULL";
        $isbnVal = $isbn !== "" ? "'" . mysqli_real_escape_string($conn, $isbn) . "'" : "NULL";
        $coverVal = !is_null($coverPath) ? "'" . mysqli_real_escape_string($conn, $coverPath) . "'" : "NULL";
        $yearVal = !is_null($publication_year) ? $publication_year : "NULL";
        $creatorVal = !is_null($created_by) ? $created_by : "NULL";

        $titleEsc = mysqli_real_escape_string($conn, $title);
        $authorEsc = mysqli_real_escape_string($conn, $author);

        $query = "INSERT INTO books (category_id, title, author, isbn, book_cover, publication_year, total_copies, available_copies, created_by)
                  VALUES ($catVal, '$titleEsc', '$authorEsc', $isbnVal, $coverVal, $yearVal, $total_copies, $total_copies, $creatorVal)";

        if (mysqli_query($conn, $query)) {
            $style = "text-success";
            $message = "Book Added Successfully...";
        } else {
            $style = "text-danger";
            $message = "Database error: " . mysqli_error($conn);
        }
    }
}
?>
<?php include 'header.php' ?>
<div class="col-md-8 mx-4 mt-4" style="background: #fff;">
    <center><span class="text-color"> <b> ADD BOOKS </b></span></center>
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
                <td><input type="text" class="form-control" name="title" placeholder="Enter Book Title" required /></td>
            </tr>

            <tr>
                <td>Author</td>
                <td><input type="text" class="form-control" name="author" placeholder="Enter Author Name" required /></td>
            </tr>

            <tr>
                <td>ISBN</td>
                <td><input type="text" class="form-control" name="isbn" placeholder="Enter ISBN (e.g., 978-0134685991)" /></td>
            </tr>

            <tr>
                <td>Category</td>
                <td>
                    <select name="category_id" class="form-control">
                        <?php
                        $result = mysqli_query($conn, "SELECT * FROM categories");
                        while ($row = mysqli_fetch_array($result)) {  ?>
                            <option value="<?php echo $row['catId'] ?>"><?php echo $row['catname'] ?></option>
                        <?php } ?>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Publication Year</td>
                <td><input type="number" class="form-control" name="publication_year" min="1901" max="2099" placeholder="e.g., 2024" /></td>
            </tr>

            <tr>
                <td>Total Copies</td>
                <td><input type="number" class="form-control" name="total_copies" min="1" value="1" required /></td>
            </tr>

            <tr>
                <td>Book Cover</td>
                <td><input type="file" name="cover" class="form-control-file" accept=".jpg,.jpeg,.png,.webp" /></td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <input type="submit" name="add_book" class="btn w-100 purple lighten-1 waves-effect waves-light" value="Add Book" />
                </td>
            </tr>
        </table>
    </form>
</div>
</div>

</div>
</body>

</html>