<?php
include 'db.php';
$id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
$result = mysqli_query($conn, "SELECT * FROM users WHERE user_id=$id");
$row = mysqli_fetch_array($result);
if (isset($_POST['add_user'])) {
    $fullname = $_POST['fname'];
    $phone = $_POST['uphone'];
    $email = $_POST['uemail'];
    $pass = $_POST['upass'];
    $username = $_POST['uname'];
    $city = $_POST['ucity'];
    $country = $_POST['country'];
    $date_of_birth = $_POST['date_of_birth'];
    $status = $_POST['account_status'];
    $is_admin = (int)$_POST['is_admin'];
    $query = "UPDATE users SET username='$username', full_name='$fullname', password='$pass', email='$email', phone='$phone', city='$city', country='$country', date_of_birth='$date_of_birth', account_status='$status', is_admin=$is_admin WHERE user_id=$id";
    if (mysqli_query($conn, $query)) {
        header('location: manage-users.php');
    }
}

?>
<?php include 'header.php' ?>
<div class="col-md-8 mx-4 mt-4" style="background: #fff;">
    <center><span class="text-color"><b>EDIT USER</b></span></center>
    <form method="POST" enctype="multipart/form-data">
        <table class="table table-borderless">
            <tr>
                <td><b>Enter FullName</b></td>
                <td><input type="text" class="form-control" name="fname" value="<?php echo htmlspecialchars($row['full_name'] ?? ''); ?>" required /></td>
            </tr>
            <tr>
                <td><b>Enter Email Adress</b></td>
                <td><input type="text" class="form-control" name="uemail" value="<?php echo htmlspecialchars($row['email'] ?? ''); ?>" required /></td>
            </tr>
            <tr>
                <td><b>Enter Username</b></td>
                <td><input type="text" class="form-control" name="uname" value="<?php echo htmlspecialchars($row['username'] ?? ''); ?>" required /></td>
            </tr>
            <tr>
                <td><b>Enter Password</b></td>
                <td><input type="password" class="form-control" name="upass" value="<?php echo htmlspecialchars($row['password'] ?? ''); ?>" required /></td>
            </tr>
            <tr>
                <td><b>Enter Phone</b></td>
                <td><input type="text" class="form-control" name="uphone" value="<?php echo htmlspecialchars($row['phone'] ?? ''); ?>" required /></td>
            </tr>
            <tr>
                <td><b>Enter City</b></td>
                <td><input type="text" class="form-control" name="ucity" value="<?php echo htmlspecialchars($row['city'] ?? ''); ?>" required /></td>
            </tr>
            <tr>
                <td><b>Enter Country</b></td>
                <td><input type="text" class="form-control" name="country" value="<?php echo htmlspecialchars($row['country'] ?? ''); ?>" required /></td>
            </tr>
            <tr>
                <td><b>Date of Birth</b></td>
                <td><input type="date" class="form-control" name="date_of_birth" value="<?php echo htmlspecialchars($row['date_of_birth'] ?? ''); ?>" required /></td>
            </tr>
            <tr>
                <td><b>Account Status</b></td>
                <td><select name="account_status" class="form-control">
                        <option value="active" <?php if ($row['account_status'] == 'active') echo 'selected'; ?>>Active</option>
                        <option value="suspended" <?php if ($row['account_status'] == 'suspended') echo 'selected'; ?>>Suspended</option>
                    </select></td>
            </tr>
            <tr>
                <td><b>Role</b></td>
                <td><select name="is_admin" class="form-control">
                        <option value="0" <?php if (!(int)$row['is_admin']) echo 'selected'; ?>>User</option>
                        <option value="1" <?php if ((int)$row['is_admin']) echo 'selected'; ?>>Admin</option>
                    </select></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="add_user" class="btn btn-primary w-100" value="Edit User" /></td>
            </tr>
        </table>
    </form>
</div>
<?php include 'footer.php' ?>