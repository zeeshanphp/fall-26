<?php
include 'db.php';
session_start();
$query = mysqli_query($conn, "SELECT * FROM users");

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE user_id=$id");
    header('location:manage-users.php');
}

?>
<?php include 'header.php' ?>


<div class="col-md-10 mt-4" style="background: #fff;">
    <span class="text-color">
        <center> <b> MANAGE USER </b></center>
    </span>
    <table class="table">
        <tr>
            <td colspan="8"></td>
            <td colspan="2"><a href="adduser.php" class="btn btn-dark purple lighten-1 waves-effect waves-light"><span style="vertical-align: middle;"><i class="material-icons">add</i></span>Add User</a></td>
        </tr>
        <tr>
            <th>FullName</th>
            <th>Username</th>
            <th>Email</th>
            <th>Phone</th>
            <th>City</th>
            <th>Member Since</th>
            <th>Status</th>
            <th>Role</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
        <?php while ($result = mysqli_fetch_array($query)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($result['full_name']); ?></td>
                <td><?php echo htmlspecialchars($result['username']); ?></td>
                <td><?php echo htmlspecialchars($result['email']); ?></td>
                <td><?php echo htmlspecialchars($result['phone']); ?></td>
                <td><?php echo htmlspecialchars($result['city']); ?></td>
                <td><?php echo htmlspecialchars($result['created_at']); ?></td>
                <td><?php echo htmlspecialchars($result['account_status']); ?></td>
                <td><?php echo (int)$result['is_admin'] ? 'Admin' : 'User'; ?></td>
                <td><a href="edit_user.php?user_id=<?php echo (int)$result['user_id']; ?>" class="btn btn-dark blue darken-3 waves-effect"> <i class="material-icons">edit</i> </a></td>
                <td><a href="?delete=<?php echo (int)$result['user_id']; ?>" class="btn btn-danger deep-orange darken-4"><i class="material-icons">delete</i></a></td>
            </tr>
        <?php } ?>
    </table>
</div>
<?php include 'footer.php' ?>
