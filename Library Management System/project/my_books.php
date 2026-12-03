<?php
include 'includes/header.php';
include 'includes/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user_id = (int)$_SESSION['user_id'];

$sql = "SELECT br.id, br.request_date, br.issue_date, br.due_date, br.return_date,
               br.status, br.remarks,
               b.title, b.author, b.book_cover
        FROM borrow_records br
        INNER JOIN books b ON br.book_id = b.id
        WHERE br.user_id = $user_id
        ORDER BY br.id DESC";

$result = mysqli_query($conn, $sql);
?>
<center>
    <h4> MY BOOKS </h4>
</center>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Cover</th>
            <th>Book Title</th>
            <th>Author</th>
            <th>Request Date</th>
            <th>Issue Date</th>
            <th>Due Date</th>
            <th>Return Date</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)):
                $cover = !empty($row['book_cover']) ? htmlspecialchars($row['book_cover']) : 'avtar.jpg';

                // Check if issued book is past due date
                $status = $row['status'];
                if ($status === 'issued' && !empty($row['due_date']) && $row['due_date'] < date('Y-m-d')) {
                    $status = 'overdue';
                }

                // Badge color by status
                $badgeClass = 'bg-secondary';
                if ($status === 'pending') $badgeClass = 'bg-warning text-dark';
                elseif ($status === 'issued') $badgeClass = 'bg-primary';
                elseif ($status === 'returned') $badgeClass = 'bg-success';
                elseif ($status === 'overdue' || $status === 'rejected') $badgeClass = 'bg-danger';
            ?>
                <tr>
                    <td>
                        <img src="Admin/Covers/<?php echo $cover; ?>" alt="Cover"
                            style="width: 40px; height: 55px; object-fit: cover; border-radius: 4px;" />
                    </td>
                    <td style="vertical-align: middle;"><?php echo htmlspecialchars($row['title']); ?></td>
                    <td style="vertical-align: middle;"><?php echo htmlspecialchars($row['author']); ?></td>
                    <td style="vertical-align: middle;"><?php echo !empty($row['request_date']) ? date('d-M-Y', strtotime($row['request_date'])) : '-'; ?></td>
                    <td style="vertical-align: middle;"><?php echo !empty($row['issue_date']) ? date('d-M-Y', strtotime($row['issue_date'])) : '-'; ?></td>
                    <td style="vertical-align: middle;"><?php echo !empty($row['due_date']) ? date('d-M-Y', strtotime($row['due_date'])) : '-'; ?></td>
                    <td style="vertical-align: middle;"><?php echo !empty($row['return_date']) ? date('d-M-Y', strtotime($row['return_date'])) : '-'; ?></td>
                    <td style="vertical-align: middle;">
                        <span class="badge <?php echo $badgeClass; ?>">
                            <?php echo ucfirst(htmlspecialchars($status)); ?>
                        </span>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="text-center">Abhi tak aapne koi book borrow ya request nahi ki.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>