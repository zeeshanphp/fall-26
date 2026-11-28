<?php
include "connection.php";
include "header.php";

if (empty($_SESSION['studentId'])) {
	header('location:tutors.php');
}
$message = "";

if (isset($_POST['sendreq'])) {
	$studentId = $_SESSION['studentId'];
	$tutor = $_GET['tutor'];
	$date = $_POST['date_book'];
	$time = $_POST['time_book'];
	$desc = $_POST['desc'];
	$query_hiering = "insert into hiering (tutorId, studentId,book_date, time , description) values('$tutor','$studentId','$date','$time','$desc')";
	mysqli_query($conn, $query_hiering);
	$message = "Hiering Request Sent To Tutor";
}
?>

	<div class="row mt-4">
		<div class="col-md-3"></div>
		<div class="col-md-6">
			<div class="card">
				<?php if ($message != "") { ?>
					<div class="alert alert-success"><?php echo $message ?></div>
				<?php } ?>
				<div class="card-header">
					<center>
						<h3>HIER TUTOR</h3>
					</center>
				</div>
				<div class="card-body">
					<form action="" method="post">
						<table class="table table-borderless">

							<tr>
								<td>HIER DATE</td>
								<td>
									<input type="date" name="date_book" class="form-control" required>
								</td>
							</tr>
							<tr>
								<td>HIER TIME</td>
								<td>
									<input type="time" name="time_book" class="form-control" required>
								</td>
							</tr>
							<tr>
								<td>DESCRIPTION</td>
								<td>
									<textarea rows='3' class="form-control" name='desc' placeholder="Enter Description And Requirments"></textarea>
								</td>
							</tr>
							<tr>
								<td></td>
								<td colspan="" class="form-group"><input type="submit" name="sendreq" value="SEND REQUEST" class="btn btn-primary w-100 bg-gradient">
								</td>
							</tr>

						</table>
					</form>
				</div>
			</div>
		</div>


		<div class="col-lg-4">

		</div>
	</div>

<?php 
include 'footer.php';
?>