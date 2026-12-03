<?php
include 'db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$staff_id = (int)$_SESSION['user_id'];

$request_id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['request_id'] ?? 0);
$style = "";
$message = "";

$reqSql = "SELECT br.id, br.book_id, br.user_id, br.request_date, br.issue_date,
                  br.due_date, br.return_date, br.status, br.remarks,
                  b.title AS book_title, b.author AS book_author,
                  b.available_copies, b.total_copies,
                  u.full_name AS user_name, u.email AS user_email
           FROM borrow_records br
           INNER JOIN books b ON br.book_id = b.id
           INNER JOIN users u ON br.user_id = u.id
           WHERE br.id = $request_id
           LIMIT 1";
$reqRes = mysqli_query($conn, $reqSql);
$req = mysqli_fetch_assoc($reqRes);

if (!$req) {
    die("No Record Found");
}

$isOverdue = ($req['status'] === 'issued' && !empty($req['due_date']) && $req['due_date'] < date('Y-m-d'));
$displayStatus = $isOverdue ? 'overdue' : $req['status'];
$canReturn = in_array($req['status'], ['issued', 'overdue']);

if (isset($_POST['confirm_return'])) {
    $return_date = date('Y-m-d');
    $notes = trim($_POST['return_notes'] ?? '');

    if (!$canReturn) {
        $style = "text-warning";
        $message = "This book is not eligible for return action.";
    } else {
        $book_id = (int)$req['book_id'];
        $notesEsc = mysqli_real_escape_string($conn, $notes);

        $remarksSql = "";
        if ($notes !== "") {
            $remarksSql = ", remarks = CONCAT(IFNULL(remarks, ''), IF(IFNULL(remarks, '') = '', '', ' | Return Note: '), '$notesEsc')";
        }

        $updBorrow = "UPDATE borrow_records
                      SET status = 'returned',
                          return_date = '$return_date',
                          returned_to = $staff_id
                          $remarksSql
                      WHERE id = $request_id AND status IN ('issued', 'overdue')";

        if (mysqli_query($conn, $updBorrow) && mysqli_affected_rows($conn) > 0) {
            $updBook = "UPDATE books
                        SET available_copies = LEAST(total_copies, available_copies + 1)
                        WHERE id = $book_id";
            mysqli_query($conn, $updBook);

            $style = "text-success";
            $message = "Book returned Successfully (" . date('d-M-Y', strtotime($return_date)) . ").";
            $req['status'] = 'returned';
            $req['return_date'] = $return_date;
            $req['available_copies'] = min((int)$req['total_copies'], (int)$req['available_copies'] + 1);
            $displayStatus = 'returned';
            $canReturn = false;
        } else {
            $style = "text-danger";
            $message = "Fail to update return book: " . mysqli_error($conn);
        }
    }
}
?>
<?php include 'header.php' ?>


<div class="col-md-9 mx-4 mt-4" style="background: #fff;">
    <span class="text-color">
        <center> <b> MANAGE BOOKS </b></center>
    </span>
    <?php
    $badgeClass = 'bg-secondary';
    if ($displayStatus === 'issued') $badgeClass = 'bg-primary';
    elseif ($displayStatus === 'overdue') $badgeClass = 'bg-danger';
    elseif ($displayStatus === 'returned') $badgeClass = 'bg-success';
    elseif ($displayStatus === 'pending') $badgeClass = 'bg-warning';
    ?>

    <div class="card" style="max-width: 650px;">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Return Book — Record #<?php echo (int)$req['id']; ?></h5>
        </div>
        <div class="card-body">
            <p class="mb-1"><strong>User:</strong> <?php echo htmlspecialchars($req['user_name']); ?> (<?php echo htmlspecialchars($req['user_email']); ?>)</p>
            <p class="mb-1"><strong>Book:</strong> <?php echo htmlspecialchars($req['book_title']); ?> — <?php echo htmlspecialchars($req['book_author']); ?></p>
            <p class="mb-1"><strong>Issue Date:</strong> <?php echo !empty($req['issue_date']) ? date('d-M-Y', strtotime($req['issue_date'])) : '-'; ?></p>
            <p class="mb-1"><strong>Due Date:</strong> <?php echo !empty($req['due_date']) ? date('d-M-Y', strtotime($req['due_date'])) : '-'; ?></p>
            <p class="mb-1"><strong>Return Date:</strong> <?php echo !empty($req['return_date']) ? date('d-M-Y', strtotime($req['return_date'])) : '-'; ?></p>
            <p class="mb-1"><strong>Available Copies:</strong> <?php echo (int)$req['available_copies']; ?> / <?php echo (int)$req['total_copies']; ?></p>
            <p class="mb-3">
                <strong>Status:</strong>
                <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst(htmlspecialchars($displayStatus)); ?></span>
            </p>

            <?php if ($isOverdue): ?>
                <div class="alert alert-danger">
                    Yeh book due date se late return ho rahi hai (Overdue).
                </div>
            <?php endif; ?>

            <?php if (!empty($message)): ?>
                <div class="<?php echo htmlspecialchars($style); ?> mb-3">
                    <b><?php echo htmlspecialchars($message); ?></b>
                </div>
            <?php endif; ?>

            <?php if ($canReturn): ?>
                <form method="POST">
                    <input type="hidden" name="request_id" value="<?php echo (int)$req['id']; ?>" />
                    <div class="mb-3">
                        <label class="form-label">Return Notes (Optional)</label>
                        <input type="text" name="return_notes" class="form-control"
                            placeholder="e.g., Good condition / late return note" />
                    </div>
                    <button type="submit" name="confirm_return" class="btn btn-success">
                        Confirm Return Book
                    </button>
                    <a href="manage-requests.php?status=issued" class="btn btn-secondary">Back to Issued</a>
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