<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';
// 1. Summary Counts (Issued, Returned, Overdue)
$countSql = "SELECT
    SUM(CASE WHEN status = 'issued' AND (due_date IS NULL OR due_date >= CURDATE()) THEN 1 ELSE 0 END) AS total_issued,
    SUM(CASE WHEN status = 'returned' THEN 1 ELSE 0 END) AS total_returned,
    SUM(CASE WHEN status = 'overdue' OR (status = 'issued' AND due_date < CURDATE()) THEN 1 ELSE 0 END) AS total_overdue
FROM borrow_records";

$countRes = mysqli_query($conn, $countSql);
$counts = mysqli_fetch_assoc($countRes);

$totalIssued   = (int)($counts['total_issued'] ?? 0);
$totalReturned = (int)($counts['total_returned'] ?? 0);
$totalOverdue  = (int)($counts['total_overdue'] ?? 0);

// 2. Filter Parameters
$reportType = isset($_GET['type']) ? trim($_GET['type']) : 'all';
$allowedTypes = ['all', 'issued', 'returned', 'overdue'];
if (!in_array($reportType, $allowedTypes)) {
    $reportType = 'all';
}

$fromDate = trim($_GET['from_date'] ?? '');
$toDate   = trim($_GET['to_date'] ?? '');

// 3. Main Report Query
$sql = "SELECT br.id, br.request_date, br.issue_date, br.due_date, br.return_date, br.status, br.remarks,
               b.title AS book_title, b.author AS book_author,
               c.catname AS category_name,
               u.full_name AS user_name, u.email AS user_email,
               st_issue.full_name AS issued_by_name,
               st_ret.full_name AS returned_to_name
        FROM borrow_records br
        INNER JOIN books b ON br.book_id = b.id
        LEFT JOIN categories c ON b.category_id = c.catId
        INNER JOIN users u ON br.user_id = u.id
        LEFT JOIN users st_issue ON br.issued_by = st_issue.id
        LEFT JOIN users st_ret ON br.returned_to = st_ret.id
        WHERE br.status IN ('issued', 'returned', 'overdue')";

if ($reportType === 'issued') {
    $sql .= " AND br.status = 'issued' AND (br.due_date IS NULL OR br.due_date >= CURDATE())";
} elseif ($reportType === 'returned') {
    $sql .= " AND br.status = 'returned'";
} elseif ($reportType === 'overdue') {
    $sql .= " AND (br.status = 'overdue' OR (br.status = 'issued' AND br.due_date < CURDATE()))";
}

// Optional Date Range Filter (based on issue_date)
if ($fromDate !== '') {
    $fromEsc = mysqli_real_escape_string($conn, $fromDate);
    $sql .= " AND br.issue_date >= '$fromEsc'";
}
if ($toDate !== '') {
    $toEsc = mysqli_real_escape_string($conn, $toDate);
    $sql .= " AND br.issue_date <= '$toEsc'";
}

$sql .= " ORDER BY br.id DESC";

$reportResult = mysqli_query($conn, $sql);
?>
<?php include 'header.php' ?>


<div class="col-md-10 mt-4" style="background: #fff;">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="text-primary mb-0">Library Borrowing Reports</h3>
            <button onclick="window.print()" class="btn btn-sm btn-outline-dark">Print Report</button>
        </div>

        <!-- Summary Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-primary">
                    <div class="card-body">
                        <h6 class="text-secondary mb-1">Currently Issued</h6>
                        <h2 class="text-primary fw-bold mb-0"><?php echo $totalIssued; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-success">
                    <div class="card-body">
                        <h6 class="text-secondary mb-1">Returned Books</h6>
                        <h2 class="text-success fw-bold mb-0"><?php echo $totalReturned; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-danger">
                    <div class="card-body">
                        <h6 class="text-secondary mb-1">Overdue Books</h6>
                        <h2 class="text-danger fw-bold mb-0"><?php echo $totalOverdue; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Form -->
        <form method="GET" class="card p-3 mb-4">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Report Type</label>
                    <select name="type" class="form-control">
                        <option value="all" <?php if ($reportType === 'all') echo 'selected'; ?>>All (Issued, Returned, Overdue)</option>
                        <option value="issued" <?php if ($reportType === 'issued') echo 'selected'; ?>>Issued Only</option>
                        <option value="returned" <?php if ($reportType === 'returned') echo 'selected'; ?>>Returned Only</option>
                        <option value="overdue" <?php if ($reportType === 'overdue') echo 'selected'; ?>>Overdue Only</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Issue Date From</label>
                    <input type="date" name="from_date" class="form-control" value="<?php echo htmlspecialchars($fromDate); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Issue Date To</label>
                    <input type="date" name="to_date" class="form-control" value="<?php echo htmlspecialchars($toDate); ?>">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                    <a href="admin_reports.php" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </form>

        <!-- Report Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Book &amp; Category</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th>Handled By</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($reportResult && mysqli_num_rows($reportResult) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($reportResult)):
                            $status = $row['status'];
                            if ($status === 'issued' && !empty($row['due_date']) && $row['due_date'] < date('Y-m-d')) {
                                $status = 'overdue';
                            }

                            $badgeClass = 'bg-secondary';
                            if ($status === 'issued') $badgeClass = 'bg-primary';
                            elseif ($status === 'returned') $badgeClass = 'bg-success';
                            elseif ($status === 'overdue') $badgeClass = 'bg-danger';
                        ?>
                            <tr>
                                <td><?php echo (int)$row['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['user_name']); ?></strong><br />
                                    <small class="text-muted"><?php echo htmlspecialchars($row['user_email']); ?></small>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['book_title']); ?></strong><br />
                                    <small class="text-muted">
                                        <?php echo htmlspecialchars($row['book_author']); ?>
                                        <?php if (!empty($row['category_name'])): ?>
                                            • <?php echo htmlspecialchars($row['category_name']); ?>
                                        <?php endif; ?>
                                    </small>
                                </td>
                                <td><?php echo !empty($row['issue_date']) ? date('d-M-Y', strtotime($row['issue_date'])) : '-'; ?></td>
                                <td><?php echo !empty($row['due_date']) ? date('d-M-Y', strtotime($row['due_date'])) : '-'; ?></td>
                                <td><?php echo !empty($row['return_date']) ? date('d-M-Y', strtotime($row['return_date'])) : '-'; ?></td>
                                <td>
                                    <small>
                                        <strong>Issued:</strong> <?php echo htmlspecialchars($row['issued_by_name'] ?? '-'); ?><br />
                                        <strong>Returned:</strong> <?php echo htmlspecialchars($row['returned_to_name'] ?? '-'); ?>
                                    </small>
                                </td>
                                <td>
                                    <span class="badge <?php echo $badgeClass; ?>">
                                        <?php echo ucfirst(htmlspecialchars($status)); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">Is filter ke mutabiq koi record nahi mila.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

</div>
</body>

</html>