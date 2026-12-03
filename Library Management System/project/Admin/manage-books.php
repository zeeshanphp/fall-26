<?php
include 'db.php';
session_start();
$sql = "SELECT b.id, b.title, b.author, b.isbn, b.book_cover, b.publication_year,
               b.total_copies, b.available_copies, c.catname AS category_name
        FROM books b
        LEFT JOIN categories c ON b.category_id = c.catId
        ORDER BY b.id DESC";

$query = mysqli_query($conn, $sql);

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM books WHERE id='$id'");
    header('location:manage-books.php');
}

?>
<?php include 'header.php' ?>


<div class="col-md-9 mx-4 mt-4" style="background: #fff;">
    <span class="text-color">
        <center> <b> MANAGE BOOKS </b></center>
    </span>
    <table class="table">
        <tr>
            <td colspan="6"></td>
            <td>
                <a href="addbooks.php" class="btn btn-dark purple lighten-1 waves-effect waves-light">
                    <span style="vertical-align: middle;"><i class="material-icons">add</i></span>Add Books
                </a>
            </td>
        </tr>
        <tr>
            <th>Cover</th>
            <th>Book Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>ISBN</th>
            <th>Copies (Avail / Total)</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
        <?php while ($result = mysqli_fetch_assoc($query)) {
            $cover = !empty($result['book_cover']) ? htmlspecialchars($result['book_cover']) : 'uploads/covers/default-book.png';
            $categoryName = !empty($result['category_name']) ? htmlspecialchars($result['category_name']) : 'Uncategorized';
            $isbnText = !empty($result['isbn']) ? htmlspecialchars($result['isbn']) : '-';
        ?>
            <tr>
                <td>
                    <img src="Covers/<?php echo $cover; ?>" alt="Cover" style="width: 45px; height: 60px; object-fit: cover; border-radius: 4px;" />
                </td>
                <td><?php echo htmlspecialchars($result['title']); ?></td>
                <td><?php echo htmlspecialchars($result['author']); ?></td>
                <td><?php echo $categoryName; ?></td>
                <td><?php echo $isbnText; ?></td>
                <td><?php echo (int)$result['available_copies'] . " / " . (int)$result['total_copies']; ?></td>
                <td>
                    <a href="edit_book.php?edit=<?php echo (int)$result['id']; ?>"
                        class="btn btn-warning">
                        Edit Book
                    </a>

                <td>
                    <a href="?delete=<?php echo (int)$result['id']; ?>"
                        class="btn btn-danger deep-orange darken-4">
                        <i class="material-icons">delete</i>
                    </a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
</div>

</div>
</body>

</html>