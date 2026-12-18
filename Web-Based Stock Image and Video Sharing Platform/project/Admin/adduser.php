<?php
include 'db.php';
if (isset($_POST['add_user'])) {
    $fullname = $_POST['fname'];
    $phone = $_POST['uphone'];
    $email = $_POST['uemail'];
    $pass = $_POST['upass'];
    $username = $_POST['uname'];
    $city = $_POST['ucity'];
    $country = $_POST['country'];
    $date_of_birth = $_POST['date_of_birth'];
    $is_admin = (int)$_POST['is_admin'];
    $query = "INSERT INTO users (username, full_name, password, email, phone, city, country, date_of_birth, is_admin)
        VALUES ('$username', '$fullname', '$pass', '$email', '$phone', '$city', '$country', '$date_of_birth', $is_admin)";
    if (mysqli_query($conn, $query)) {
        $user_id = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO profiles (user_id) VALUES ($user_id)");
        header('location: manage-users.php');
    }
}

?>
<?php include 'header.php' ?>
<div class="col-md-8 mx-4 mt-4" style="background: #fff;">
    <center><span class="text-color">ADD USER</span></center>
    <form method="POST" enctype="multipart/form-data">
        <table class="table table-borderless">
            <tr>
                <td><b>Enter FullName</b></td>
                <td><input type="text" class="form-control" name="fname" placeholder="Enter User FullName" required /></td>
            </tr>
            <tr>
                <td><b>Enter Email Adress</b></td>
                <td><input type="text" class="form-control" name="uemail" placeholder="Enter User Email Adress" required /></td>
            </tr>
            <tr>
                <td><b>Enter Username</b></td>
                <td><input type="text" class="form-control" name="uname" placeholder="Enter User Username " required /></td>
            </tr>
            <tr>
                <td><b>Enter Password</b></td>
                <td><input type="password" class="form-control" name="upass" placeholder="Enter Password For User" required /></td>
            </tr>
            <tr>
                <td><b>Enter Phone</b></td>
                <td><input type="text" class="form-control" name="uphone" placeholder="Enter User Phone Number" required /></td>
            </tr>
            <tr>
                <td><b>Enter City</b></td>
                <td><input type="text" class="form-control" name="ucity" placeholder="Enter User City" required /></td>
            </tr>
            <tr>
                <td><b>Enter Country</b></td>
                <td><input type="text" class="form-control" name="country" placeholder="Enter User Country" required /></td>
            </tr>
            <tr>
                <td><b>Date of Birth</b></td>
                <td><input type="date" class="form-control" name="date_of_birth" required /></td>
            </tr>
            <tr>
                <td><b>Select Role</b></td>
                <td>
                    <select name="is_admin" class="form-control">
                        <option value="0">User</option>
                        <option value="1">Admin</option>
                    </select>
                </td>

            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="add_user" class="btn w-100 purple lighten-1 waves-effect waves-light" value="Register As Buyer" /></td>
            </tr>
        </table>
    </form>
</div>
<?php include 'footer.php' ?>
