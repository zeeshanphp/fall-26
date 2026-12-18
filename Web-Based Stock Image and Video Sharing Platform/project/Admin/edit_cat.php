<?php
include 'db.php';
$id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$result = mysqli_query($conn, "SELECT * FROM categories WHERE category_id=$id");
$row = mysqli_fetch_array($result);
if (isset($_POST['add_cat'])) {
    $catname = $_POST['cname'];
    $query = "UPDATE categories SET name = '$catname' WHERE category_id=$id";
    mysqli_query($conn, $query);
    header('location:manage_categories.php');
}
?>
<?php include 'header.php' ?>
            <div class="col-md-8 mx-4 mt-4" style="background: #fff;">
                <form method="POST" enctype="multipart/form-data">

                    <table class="table">
                        <tr>
                            <td colspan="2" class="text-color">
                                <center>
                                    <h5><b> ADD CATEGORIES</b></h5>
                                </center>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align:right"><b>Category Name</b></td>
                            <td><input type="text" class="form-control" name="cname" value="<?php echo htmlspecialchars($row['name'] ?? ''); ?>" maxlength="80" required></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td colspan=""><input type="submit" name="add_cat" class="btn w-100 cust-btn" value="UPDATE CATEGORY" /></td>
                        </tr>
                    </table>
                </form>
            </div>
<?php include 'footer.php' ?>
