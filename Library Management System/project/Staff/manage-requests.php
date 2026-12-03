<?php
include 'db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$statusFilter = isset($_GET['status']) ? trim($_GET['status']) : 'pending';
$allowedStatuses = ['all', 'pending', 'issued', 'returned', 'overdue', 'rejected'];
if (!in_array($statusFilter, $allowedStatuses)) {
    $statusFilter = 'pending';
}

$sql = "SELECT br.id, br.book_id, br.user_id, br.request_date, br.issue_date,
               br.due_date, br.return_date, br.status, br.remarks,
               b.title AS book_title, b.author AS book_author, b.available_copies,
               u.full_name AS user_name, u.email AS user_email, u.phone AS user_phone
        FROM borrow_records br
        INNER JOIN books b ON br.book_id = b.id
        INNER JOIN users u ON br.user_id = u.id";

if ($statusFilter === 'overdue') {
    $sql .= " WHERE (br.status = 'overdue' OR (br.status = 'issued' AND br.due_date < CURDATE()))";
} elseif ($statusFilter !== 'all') {
    $statusEsc = mysqli_real_escape_string($conn, $statusFilter);
    $sql .= " WHERE br.status = '$statusEsc'";
}

$sql .= " ORDER BY br.id DESC";

$requestsResult = mysqli_query($conn, $sql);

if (isset($_POST['reject_request'])) {
    $req_id = (int)($_POST['request_id'] ?? 0);
    $reason = trim($_POST['reject_reason'] ?? '');
    $staff_id = (int)($_SESSION['user_id'] ?? 0);

    if ($req_id > 0) {
        $reasonEsc = mysqli_real_escape_string($conn, $reason);
        $remarksPart = "";

        if ($reason !== "") {
            $remarksPart = ", remarks = CONCAT(IFNULL(remarks, ''), IF(IFNULL(remarks, '') = '', '', ' | Rejected: '), '$reasonEsc')";
        }

        $rejectSql = "UPDATE borrow_records
                      SET status = 'rejected',
                          returned_to = $staff_id
                          $remarksPart
                      WHERE id = $req_id AND status = 'pending'";

        if (mysqli_query($conn, $rejectSql) && mysqli_affected_rows($conn) > 0) {
            $style = "text-success";
            $message = "Request #$req_id reject kar di gayi hai.";
        } else {
            $style = "text-danger";
            $message = "Request reject nahi ho saki.";
        }
    }
}


?>
<?php include 'header.php' ?>


<div class="col-md-9 mx-4 mt-4" style="background: #fff;">
    <span class="text-color">
        <center> <b> MANAGE BOOKS </b></center>
    </span>
    <!-- Status Filter Links -->
    <div class="mb-3 d-flex flex-wrap gap-2">
        <?php
        $tabs = [
            'pending'  => 'Pending',
            'issued'   => 'Issued',
            'overdue'  => 'Overdue',
            'returned' => 'Returned',
            'rejected' => 'Rejected',
            'all'      => 'All'
        ];
        foreach ($tabs as $key => $label):
            $activeClass = ($statusFilter === $key) ? 'btn-primary' : 'btn-outline-primary';
        ?>
            <a href="?status=<?php echo $key; ?>" class="btn btn-sm <?php echo $activeClass; ?>">
                <?php echo $label; ?>
            </a>
        <?php endforeach; ?>
    </div>

    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Book</th>
                <th>Available</th>
                <th>Request Date</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($requestsResult && mysqli_num_rows($requestsResult) > 0): ?>
                <?php while ($req = mysqli_fetch_assoc($requestsResult)):
                    $status = $req['status'];
                    if ($status === 'issued' && !empty($req['due_date']) && $req['due_date'] < date('Y-m-d')) {
                        $status = 'overdue';
                    }

                    $badgeClass = 'bg-secondary';
                    if ($status === 'pending') $badgeClass = 'bg-warning';
                    elseif ($status === 'issued') $badgeClass = 'bg-primary';
                    elseif ($status === 'returned') $badgeClass = 'bg-success';
                    elseif ($status === 'overdue' || $status === 'rejected') $badgeClass = 'bg-danger';
                ?>
                    <tr>
                        <td><?php echo (int)$req['id']; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($req['user_name']); ?></strong><br />
                            <small class="text-muted"><?php echo htmlspecialchars($req['user_email']); ?></small>
                        </td>
                        <td>
                            <strong><?php echo htmlspecialchars($req['book_title']); ?></strong><br />
                            <small class="text-muted"><?php echo htmlspecialchars($req['book_author']); ?></small>
                        </td>
                        <td><?php echo (int)$req['available_copies']; ?></td>
                        <td><?php echo !empty($req['request_date']) ? date('d-M-Y', strtotime($req['request_date'])) : '-'; ?></td>
                        <td><?php echo !empty($req['due_date']) ? date('d-M-Y', strtotime($req['due_date'])) : '-'; ?></td>
                        <td>
                            <span class="badge <?php echo $badgeClass; ?>">
                                <?php echo ucfirst(htmlspecialchars($status)); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($req['status'] === 'pending'): ?>
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="issue_book.php?id=<?php echo (int)$req['id']; ?>" class="btn btn-sm btn-success">
                                        Issue
                                    </a>

                                    <form method="POST" class="d-inline-flex gap-1">
                                        <input type="hidden" name="request_id" value="<?php echo (int)$req['id']; ?>" />
                                        <input type="text" name="reject_reason" class="form-control form-control-sm"
                                            placeholder="Reason (optional)" style="width: 130px;" />
                                        <button type="submit" name="reject_request" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Kya aap is request ko reject karna chahte hain?');">
                                            Reject
                                        </button>
                                    </form>
                                </div>
                            <?php elseif (in_array($req['status'], ['issued', 'overdue']) || $status === 'overdue'): ?>
                                <a href="return_book.php?id=<?php echo (int)$req['id']; ?>" class="btn btn-sm btn-primary">
                                    Return
                                </a>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center">No Pending request</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</div>

</div>
</body>

</html>