<?php
include 'db.php';
$id = $_GET['userId'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id ='$id'");
$row = mysqli_fetch_array($result);
if (isset($_POST['add_user'])) {
    $fullname = $_POST['fname'];
    $phone = $_POST['uphone'];
    $email = $_POST['uemail'];
    $pass = $_POST['upass'];
    $username = $_POST['uname'];
    $city = $_POST['ucity'];
    if (empty($_POST['status'])) {
        $status = "active";
    } else {
        $status = $_POST['status'];
    }
    $query = "update users set  username='$username',full_name='$fullname',password='$pass',email='$email',phone='$phone',city='$city', status='$status' WHERE id='$id'";
    if (mysqli_query($conn, $query)) {
        header('location: manage-users.php');
    }
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Pannel</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
    </style>
</head>
<?php include 'header.php' ?>
<div class="col-md-8 mx-4 mt-4" style="background: #fff;">
    <center><span class="text-color"><b>EDIT USER</b></span></center>
    <form method="POST" enctype="multipart/form-data">
        <table class="table table-borderless">
            <tr>
                <td><b>Enter FullName</b></td>
                <td><input type="text" class="form-control" name="fname" value=<?php echo $row['full_name']; ?> required /></td>
            </tr>
            <tr>
                <td><b>Enter Email Adress</b></td>
                <td><input type="text" class="form-control" name="uemail" value=<?php echo $row['email']; ?> required /></td>
            </tr>
            <tr>
                <td><b>Enter Username</b></td>
                <td><input type="text" class="form-control" name="uname" value=<?php echo $row['username']; ?> required /></td>
            </tr>
            <tr>
                <td><b>Enter Password</b></td>
                <td><input type="password" class="form-control" name="upass" value=<?php echo $row['password']; ?> required /></td>
            </tr>
            <tr>
                <td><b>Enter Phone</b></td>
                <td><input type="text" class="form-control" name="uphone" value=<?php echo $row['phone']; ?> required /></td>
            </tr>
            <tr>
                <td><b>Enter City</b></td>
                <td><input type="text" class="form-control" name="ucity" value=<?php echo $row['city']; ?> required /></td>
            </tr>
            <tr>
                <td><b>Status</b></td>
                <td><select name="status" class="form-control" id="">
                        <option value="active">Activate</option>
                        <option value="inactive">Decactivate</option>
                    </select></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="add_user" class="btn btn-primary w-100" value="Update Buyer" /></td>
            </tr>
        </table>
    </form>
</div>
</div>

</div>
</body>

</html>