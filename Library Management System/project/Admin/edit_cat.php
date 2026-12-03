<?php
include 'db.php';
$id = $_GET['catId'];
$result = mysqli_query($conn, "SELECT * FROM categories WHERE catId = '$id'");
$row = mysqli_fetch_array($result);
if (isset($_POST['add_cat'])) {
    $catname = $_POST['cname'];
    $query = "UPDATE categories SET catname = '$catname' WHERE catId='$id'";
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

<body>
    <nav class="container-fluid py-3 nav-back">
        <div class="row">
            <div class="col-md-8">
                <h4>Admin Pannel</h4>
            </div>
            <div class="col-md-4">

            </div>
        </div>

    </nav>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 top-bg px-0">
                <?php include 'nav.php' ?>
            </div>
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
                            <td><input type="text" class="form-control" name="cname" value="<?php echo $row['catname'] ?>" required></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td colspan=""><input type="submit" name="add_cat" class="btn w-100 cust-btn" value="UPDATE CATEGORY" /></td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>

    </div>
</body>

</html>