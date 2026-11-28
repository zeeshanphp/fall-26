<?php
session_start();

include "../connection.php";
$id = $_SESSION['user_id'];
$query = "SELECT * FROM hiering JOIN users on hiering.studentId= users.userId WHERE hiering.tutorId='$id' ";
$result = mysqli_query($conn, $query);
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    mysqli_query($conn, "UPDATE hiering SET status='Approved' WHERE hId='$id'");
    header('location: requests.php');
}
if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    mysqli_query($conn, "UPDATE hiering SET status='Rejected' WHERE hId='$id'");
    header('location: requests.php');
}
?>
<html>

<head>
    <title>TUTOR FINDER</title>
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 bg-success bg-gradient">
                <center>
                    <h1>TUTOR PANNEL</h1>
                </center>
            </div>
        </div>
        <div class="row">
            <div id="" class="col-md-2 bg-success bg-gradient">

                <?php include 'nav.php' ?>

            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <center> <b> ALL REQUESTS MADE BY STUDENTS </b></center>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">Student Name</th>
                                    <th>Request Date</th>
                                    <th>Status</th>
                                    <th colspan="2">Update Status</th>
                                </tr>
                                <?php
                                while ($row = mysqli_fetch_array($result)) {

                                ?>
                                    <tr>
                                        <td><?php echo $row['fullname'] ?></td>
                                        <td><?php echo $row['book_date'] ?></td>
                                        <td><?php echo $row['status'] ?></td>
                                        <?php
                                        if ($row['status'] == "Pending") {
                                        ?>
                                            <td><a href="?approve=<?php echo $row['hId'] ?>" class="btn btn-primary">Approve</a></td>
                                            <td><a href="?reject=<?php echo $row['hId'] ?>" class="btn btn-danger">Rejected</a></td>
                                        <?php } else {
                                        ?>
                                            <td><span class="badge bg-info w-100"><?php echo $row['status'] ?></span></td>
                                        <?php
                                        } ?>
                                    </tr>
                                <?php } ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>