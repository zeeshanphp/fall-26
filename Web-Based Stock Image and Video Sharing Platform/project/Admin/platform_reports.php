<?php
include '../connection.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
	header('location:../login.php');
	exit;
}

$message = "";
if (isset($_POST['update_report'])) {
	$reportId = (int)$_POST['report_id'];
	$status = $_POST['status'];
	$adminNotes = $_POST['admin_notes'];
	$allowedStatus = array("open", "reviewed", "resolved", "dismissed");
	if (in_array($status, $allowedStatus)) {
		$query = "UPDATE reports SET status='$status', admin_notes='$adminNotes' WHERE report_id=$reportId";
		if (mysqli_query($conn, $query)) { $message = "Report updated."; }
	}
}

$query = "SELECT reports.*, media.title, users.username, users.email
	FROM reports
	LEFT JOIN media ON media.id=reports.media_id
	LEFT JOIN users ON users.user_id=reports.reporter_id
	ORDER BY reports.created_at DESC";
$reportResult = mysqli_query($conn, $query);
$page_title = "Content Reports | PixelStock Admin";
include 'header.php';
?>
	<div class="col-md-10 px-4 py-4">
	<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h2 mb-0">Content Reports</h1><a href="platform_dashboard.php">Back to dashboard</a></div>
	<?php if ($message != "") { ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php } ?>
	<div class="table-responsive bg-white rounded shadow-sm">
		<table class="table table-striped align-middle mb-0">
			<thead><tr><th>Media</th><th>Reported by</th><th>Reason</th><th>Date</th><th>Review</th></tr></thead>
			<tbody>
				<?php if ($reportResult && mysqli_num_rows($reportResult) > 0) { ?>
					<?php while ($report = mysqli_fetch_assoc($reportResult)) { ?>
						<tr>
							<td><a href="media_details.php?id=<?php echo (int)$report['media_id']; ?>"><?php echo htmlspecialchars($report['title'] ?? "Deleted media"); ?></a></td>
							<td><?php echo htmlspecialchars($report['username'] ?? "Unknown"); ?><br><small><?php echo htmlspecialchars($report['email'] ?? ""); ?></small></td>
							<td><?php echo nl2br(htmlspecialchars($report['reason'])); ?></td>
							<td><?php echo htmlspecialchars($report['created_at']); ?></td>
							<td><form method="post">
								<input type="hidden" name="report_id" value="<?php echo (int)$report['report_id']; ?>">
								<select name="status" class="form-select form-select-sm mb-2">
									<?php foreach (array("open", "reviewed", "resolved", "dismissed") as $status) { ?><option value="<?php echo $status; ?>" <?php if ($report['status'] == $status) { echo "selected"; } ?>><?php echo ucfirst($status); ?></option><?php } ?>
								</select>
								<textarea name="admin_notes" class="form-control form-control-sm mb-2" placeholder="Admin notes"><?php echo htmlspecialchars($report['admin_notes'] ?? ""); ?></textarea>
								<button type="submit" name="update_report" class="btn btn-sm btn-success">Save</button>
							</form></td>
						</tr>
					<?php } ?>
				<?php } else { ?><tr><td colspan="5" class="text-center py-4">No reports have been submitted.</td></tr><?php } ?>
			</tbody>
		</table>
	</div>
	</div>
<?php include 'footer.php'; ?>
