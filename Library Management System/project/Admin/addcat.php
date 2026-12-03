<?php
include 'db.php';
if (isset($_POST['add_cat'])) {
    $catname = $_POST['cname'];
    $query = "insert into categories(catname) values('$catname')";
    mysqli_query($conn, $query);
    header('location:manage_categories.php');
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
    <form method="POST" enctype="multipart/form-data">

        <table class="table-borderless">
            <tr>
                <td colspan="2" class="text-color">
                    <center>
                        <h5><b> ADD CATEGORIES</b></h5>
                    </center>
                </td>
            </tr>
            <tr>
                <td style="text-align:right; vertical-align:middle;"><b>Category Name</b></td>
                <td><input type="text" class="form-control" name="cname" placeholder="Enter Category Name" required id="input_text" data-length="10"></td>
            </tr>
            <tr>
                <td></td>
                <td colspan=""><input type="submit" name="add_cat" class="btn w-100 purple lighten-1 waves-effect waves-light" value="ADD CATEGORY" /></td>
            </tr>
        </table>
    </form>
</div>
</div>

</div>
</body>

</html>