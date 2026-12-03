<?php
include 'includes/db.php';
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$sql = "SELECT b.id, b.category_id, b.title, b.book_cover, b.author, b.isbn,
               b.publication_year, b.total_copies, b.available_copies,
               c.catname AS category_name
        FROM books b
        LEFT JOIN categories c ON b.category_id = c.catId
        WHERE 1=1";

if ($search !== '') {
    $searchEsc = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (b.title LIKE '%$searchEsc%' OR b.author LIKE '%$searchEsc%')";
}

if ($categoryId > 0) {
    $sql .= " AND b.category_id = $categoryId";
}

$sql .= " ORDER BY b.id DESC";

$booksResult = mysqli_query($conn, $sql);
$categoriesResult = mysqli_query($conn, "SELECT catId, catname FROM categories ORDER BY catname ASC");

include 'includes/header.php' ?>
<div class="container-fluid mx-0 px-0 mt-3">
    <form method="GET" class="row mb-4">
        <div class="col-md-6">
            <input type="text" name="q" class="form-control"
                placeholder="Search by book title or author..."
                value="<?php echo htmlspecialchars($search); ?>" />
        </div>
        <div class="col-md-4">
            <select name="category" class="form-control">
                <option value="0">All Categories</option>
                <?php while ($cat = mysqli_fetch_assoc($categoriesResult)) {
                    $selected = ($categoryId === (int)$cat['catId']) ? 'selected' : '';
                ?>
                    <option value="<?php echo (int)$cat['catId']; ?>" <?php echo $selected; ?>>
                        <?php echo htmlspecialchars($cat['catname']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>
    </form>

    <div class="row">
        <?php if ($booksResult && mysqli_num_rows($booksResult) > 0) { ?>
            <?php while ($book = mysqli_fetch_assoc($booksResult)) {
                $cover = !empty($book['book_cover']) ? htmlspecialchars($book['book_cover']) : 'avtar.jpg';
                $catName = !empty($book['category_name']) ? htmlspecialchars($book['category_name']) : 'General';
                $isAvailable = ((int)$book['available_copies'] > 0);
            ?>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-header">
                            <img src="Admin/Covers/<?php echo $cover; ?>" class="card-img-top"
                                alt="<?php echo htmlspecialchars($book['title']); ?>"
                                style="height: 200px;" />
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($book['title']); ?></h5>
                            <p class=""><strong>Author:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
                            <p class=""><strong>Category:</strong> <?php echo $catName; ?></p>
                            <p class="">
                                <strong>Status:</strong>
                                <?php if ($isAvailable) { ?>
                                    <span class="badge bg-success">Available (<?php echo (int)$book['available_copies']; ?>)</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger">Out of Stock</span>
                                <?php } ?>
                            </p>
                            <div class="mt-auto">
                                <?php if ($isAvailable) { ?>
                                    <a href="borrow_book.php?book_id=<?php echo (int)$book['id']; ?>" class="btn btn-primary w-100">
                                        Request / Borrow
                                    </a>
                                <?php } else { ?>
                                    <button class="btn btn-secondary w-100" disabled>Unavailable</button>
                                <?php } ?>
                            </div>
                        </div>
                    </div>

                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-12">
                <div class="alert alert-info">No Book Found.</div>
            </div>
        <?php } ?>
    </div>
</div>

<?php include 'includes/footer.php' ?>