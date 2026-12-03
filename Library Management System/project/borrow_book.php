<?php
include 'includes/header.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$book_id = isset($_GET['book_id']) ? (int)$_GET['book_id'] : (int)($_POST['book_id'] ?? 0);

$style = "";
$message = "";

if ($book_id <= 0) {
    die("Invalid book ID.");
}

// Fetch book details
$bookSql = "SELECT b.id, b.title, b.author, b.isbn, b.book_cover, b.available_copies, b.total_copies,
                   c.catname AS category_name
            FROM books b
            LEFT JOIN categories c ON b.category_id = c.catId
            WHERE b.id = $book_id
            ";
$bookRes = mysqli_query($conn, $bookSql);
$book = mysqli_fetch_assoc($bookRes);

if (!$book) {
    die("Book not found.");
}

// Handle borrow request submission
if (isset($_POST['request_borrow'])) {
    $remarks = trim($_POST['remarks'] ?? '');
    $remarksEsc = mysqli_real_escape_string($conn, $remarks);
    // Check if book has available copies
    if ((int)$book['available_copies'] <= 0) {
        $style = "text-danger";
        $message = "Yeh book abhi available nahi hai.";
    } else {
        // Check if user already has a pending or issued request for this same book
        $dupSql = "SELECT id FROM borrow_records
                   WHERE book_id = $book_id
                     AND user_id = $user_id
                     AND status IN ('pending', 'issued', 'overdue')
                   LIMIT 1";
        $dupRes = mysqli_query($conn, $dupSql);

        if (mysqli_num_rows($dupRes) > 0) {
            $style = "text-warning";
            $message = "Your have already submitted request for this book ";
        } else {
            $remarksVal = $remarks !== "" ? "'$remarksEsc'" : "NULL";

            $insertSql = "INSERT INTO borrow_records (book_id, user_id, request_date, status, remarks)
                          VALUES ($book_id, $user_id, NOW(), 'pending', $remarksVal)";

            if (mysqli_query($conn, $insertSql)) {
                $style = "text-success";
                $message = "Borrow request has been submitted! Wait for Staff approval";
            } else {
                $style = "text-danger";
                $message = "Error in handling request: " . mysqli_error($conn);
            }
        }
    }
} ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <center>
                <h4>BORROW BOOKS</h4>
            </center>
            <?php if (!empty($message)): ?>
                <div class="<?php echo htmlspecialchars($style); ?> mb-3">
                    <center> <b><?php echo htmlspecialchars($message); ?></b></center>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-md-3"></div>
        <?php $cover = !empty($book['book_cover']) ? htmlspecialchars($book['book_cover']) : 'avtar.jpg'; ?>

        <div class="card mb-4" style="max-width: 700px;">

            <div class="row g-0">
                <div class="col-md-4">
                    <img src="Admin/Covers/<?php echo $cover; ?>"
                        alt="<?php echo htmlspecialchars($book['title']); ?>"
                        class="img-fluid rounded-start"
                        style="height: 100%; object-fit: cover;" />
                </div>
                <div class="col-md-8">

                    <div class="card-body">
                        <h4 class="card-title"><?php echo htmlspecialchars($book['title']); ?></h4>
                        <p class="card-text my-2"><strong>Author:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
                        <p class="card-text my-2"><strong>Category:</strong> <?php echo htmlspecialchars($book['category_name'] ?? 'General'); ?></p>
                        <p class="card-text my-2">
                            <strong>Available Copies:</strong> <?php echo (int)$book['available_copies']; ?> / <?php echo (int)$book['total_copies']; ?>
                        </p>
                        <?php if ((int)$book['available_copies'] > 0): ?>
                            <form method="POST">
                                <input type="hidden" name="book_id" value="<?php echo (int)$book['id']; ?>" />
                                <div class="mb-3">
                                    <label class="form-label">Note / Remarks (Optional)</label>
                                    <input type="text" name="remarks" class="form-control"
                                        placeholder="e.g., Needed for assignment" />
                                </div>
                                <button type="submit" name="request_borrow" class="btn btn-primary">
                                    Confirm Borrow Request
                                </button>
                                <a href="books.php" class="btn btn-secondary">Back</a>
                            </form>
                        <?php else: ?>
                            <a href="books.php" class="btn btn-secondary">Back to Books</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php' ?>