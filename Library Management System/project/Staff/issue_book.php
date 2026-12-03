<?php
include 'db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check login & staff/admin role
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$staff_id = $_SESSION['user_id'];
$request_id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['request_id'] ?? 0);
$style = "";
$message = "";

if ($request_id <= 0) {
    die("Invalid request ID.");
}

// Fetch borrow request + user + book details
$reqSql = "SELECT br.id, br.book_id, br.user_id, br.request_date, br.status, br.remarks,
                  b.title AS book_title, b.author AS book_author, b.available_copies, b.total_copies,
                  u.full_name AS user_name, u.email AS user_email
           FROM borrow_records br
           INNER JOIN books b ON br.book_id = b.id
           INNER JOIN users u ON br.user_id = u.id
           WHERE br.id = $request_id
           LIMIT 1";
$reqRes = mysqli_query($conn, $reqSql);
$req = mysqli_fetch_assoc($reqRes);

if (!$req) {
    die("Borrow request nahi mili.");
}

$defaultDueDate = date('Y-m-d', strtotime('+14 days'));

// Handle Issue form submission
if (isset($_POST['confirm_issue'])) {
    $due_date = trim($_POST['due_date'] ?? '');
    $issue_date = date('Y-m-d');

    if (empty($due_date) || $due_date < $issue_date) {
        $style = "text-danger";
        $message = "Due date should be greater than today";
    } elseif ($req['status'] !== 'pending') {
        $style = "text-warning";
        $message = "Ypur request status is  (Current: " . $req['status'] . ").";
    } elseif ((int)$req['available_copies'] <= 0) {
        $style = "text-danger";
        $message = "No Copy Available right now";
    } else {
        $book_id = (int)$req['book_id'];
        $dueEsc = mysqli_real_escape_string($conn, $due_date);

        mysqli_begin_transaction($conn);

        try {
            // 1. Update borrow_records to issued
            $updBorrow = "UPDATE borrow_records
                          SET status = 'issued',
                              issue_date = '$issue_date',
                              due_date = '$dueEsc',
                              issued_by = $staff_id
                          WHERE id = $request_id AND status = 'pending'";

            if (!mysqli_query($conn, $updBorrow) || mysqli_affected_rows($conn) === 0) {
                throw new Exception("Fail to update borrow record");
            }

            // 2. Decrease available_copies by 1 (only if > 0)
            $updBook = "UPDATE books
                        SET available_copies = available_copies - 1
                        WHERE id = $book_id AND available_copies > 0";

            if (!mysqli_query($conn, $updBook) || mysqli_affected_rows($conn) === 0) {
                throw new Exception("Fail to update book stock.");
            }

            mysqli_commit($conn);

            $style = "text-success";
            $message = "Book successfully issueed successfully Due Date: " . date('d-M-Y', strtotime($due_date));
            $req['status'] = 'issued';
            $req['available_copies'] = (int)$req['available_copies'] - 1;
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $style = "text-danger";
            $message = "Issue failed: " . $e->getMessage();
        }
    }
}
?>
<?php include 'header.php' ?>


<div class="col-md-9 mx-4 mt-4" style="background: #fff;">
    <span class="text-color">
        <center> <b> MANAGE BOOKS </b></center>
    </span>
    <div class="card" style="max-width: 650px;">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Issue Book — Request #<?php echo (int)$req['id']; ?></h5>
        </div>
        <div class="card-body">
            <p class="mb-1"><strong>User:</strong> <?php echo htmlspecialchars($req['user_name']); ?> (<?php echo htmlspecialchars($req['user_email']); ?>)</p>
            <p class="mb-1"><strong>Book:</strong> <?php echo htmlspecialchars($req['book_title']); ?> — <?php echo htmlspecialchars($req['book_author']); ?></p>
            <p class="mb-1"><strong>Available Copies:</strong> <?php echo (int)$req['available_copies']; ?> / <?php echo (int)$req['total_copies']; ?></p>
            <p class="mb-1"><strong>Current Status:</strong> <span class="badge bg-warning"><?php echo ucfirst(htmlspecialchars($req['status'])); ?></span></p>
            <?php if (!empty($req['remarks'])): ?>
                <p class="mb-3"><strong>User Remarks:</strong> <?php echo htmlspecialchars($req['remarks']); ?></p>
            <?php else: ?>
                <div class="mb-3"></div>
            <?php endif; ?>

            <?php if (!empty($message)): ?>
                <div class="<?php echo htmlspecialchars($style); ?> mb-3">
                    <b><?php echo htmlspecialchars($message); ?></b>
                </div>
            <?php endif; ?>

            <?php if ($req['status'] === 'pending' && (int)$req['available_copies'] > 0): ?>
                <form method="POST">
                    <input type="hidden" name="request_id" value="<?php echo (int)$req['id']; ?>" />
                    <div class="mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="due_date" class="form-control"
                            min="<?php echo date('Y-m-d'); ?>"
                            value="<?php echo htmlspecialchars($defaultDueDate); ?>" required />
                    </div>
                    <button type="submit" name="confirm_issue" class="btn btn-success">
                        Confirm & Issue Book
                    </button>
                    <a href="manage-requests.php" class="btn btn-secondary">Back to Requests</a>
                </form>
            <?php else: ?>
                <a href="manage-requests.php" class="btn btn-primary">Back to Requests</a>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>

</div>
</body>

</html>