<?php
include 'db.php';
session_start();
$query = mysqli_query($conn, "SELECT * FROM categories");

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM categories WHERE category_id=$id");
    header('location:manage_categories.php');
}

?>
<?php include 'header.php' ?>


<div class="col-md-9 mx-4 mt-4" style="background: #fff;">
    <span class="text-color">
        <center> <b> MANAGE CATEGORIES </b></center>
    </span>
    <table class="table">
        <tr>
            <td colspan="2"></td>
            <td style="vertical-align:middle;"><a href="addcat.php" class="btn btn-dark purple lighten-1 waves-effect waves-light right"><span style="vertical-align: middle;"><i class="material-icons">add</i> &nbsp;</span>Add Categories</a></td>
        </tr>
        <tr>
            <th>CATEGORY NAME</th>
            <th>EDIT</th>
            <th>DELETE</th>
        </tr>
        <?php while ($result = mysqli_fetch_array($query)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($result['name']); ?></td>
                <td><a href="edit_cat.php?category_id=<?php echo (int)$result['category_id']; ?>" class="btn btn-dark blue darken-3 waves-effect"> <i class="material-icons">edit</i> </a></td>
                <td><a href="?delete=<?php echo (int)$result['category_id']; ?>" class="btn btn-danger deep-orange darken-4"><i class="material-icons">delete</i></a></td>
            </tr>
        <?php } ?>
    </table>
</div>
<?php include 'footer.php' ?>
