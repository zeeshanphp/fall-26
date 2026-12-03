<?php
include 'db.php';
if (isset($_POST['add_user'])) {
    $fullname = $_POST['fname'];
    $phone = $_POST['uphone'];
    $email = $_POST['uemail'];
    $pass = $_POST['upass'];
    $username = $_POST['uname'];
    $city = $_POST['ucity'];
    $role = $_POST['role'];
    $query = "insert into  user(username,fullname,password,email,phone,city,role) values('$username','$fullname','$pass','$email','$phone','$city','$role')";
    if (mysqli_query($conn, $query)) {
        $buyerId =  mysqli_insert_id($conn);
        header('location: manage-buyers.php');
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
                <td><b>Select Role</b></td>
                <td>
                    <select name="urole" class="form-control" id="">
                        <option value="user">User</option>
                        <option value="staff">Staff</option>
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
</div>

</div>
</body>

</html>