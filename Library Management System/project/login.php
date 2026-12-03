<?php
include 'includes/header.php';
if (isset($_POST['login_user'])) {
    $username = $_POST['uname'];
    $password = $_POST['upass'];
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);
    $count = mysqli_num_rows($result);
    if ($count > 0) {
        $row = mysqli_fetch_array($result);
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        if ($row['role'] == "admin") {
            header('location:Admin/manage-books.php');
        } elseif ($row['role'] == "staff") {
            header('location:Staff/manage-requests.php');
        } else {
            header('location:books.php');
        }
    } else {
        echo "<script>alert('Invalid Username Or Password');</script>";
    }
}



?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6 my-4">
            <center>
                <h4> <b>Users Login Form </b> </h4>
            </center>
            <form method="POST" enctype="multipart/form-data">
                <table class="table table-borderless">

                    <tr>
                        <td><b>Enter Username</b></td>
                        <td><input type="text" class="form-control" name="uname" placeholder="Enter User Username " required /></td>
                    </tr>
                    <tr>
                        <td><b>Enter Password</b></td>
                        <td><input type="password" class="form-control" name="upass" placeholder="Enter Password For User" required /></td>
                    </tr>

                    <tr>
                        <td></td>
                        <td><input type="submit" name="login_user" class="btn btn-primary btn-block" value="Login As Buyer" /></td>
                    </tr>
                </table>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php' ?>