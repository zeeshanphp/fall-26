<?php
session_start();

include "../connection.php";

$cat_message = "";
$id = $_GET['edit_id'];
$result = mysqli_query($conn, "SELECT * FROM skill_categories WHERE category_id ='$id'");
$row = mysqli_fetch_array($result);

if (isset($_POST['update_category'])) {
    $category_name = $_POST['category_name'];
    $description   = $_POST['description'];
    if (!empty($category_name)) {

        $update_sql = "UPDATE skill_categories SET category_name='$category_name', description = '$description' WHERE category_id='$id'";
        if (mysqli_query($conn, $update_sql)) {
            $cat_message = '<div class="alert alert-warning text-dark fw-semibold py-2 small">Category Updated successfully.</div>';
        } else {
            $cat_message = '<div class="alert alert-danger py-2 small">Failed to Update category.</div>';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>TUTOR FINDER</title>
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
</head>

<body>
    <div class="container-fluid">
        <div class="row bg-primary bg-gradient py-3 text-white">
            <div class="col-md-12">
                <center>
                    <h4>ADMIN PANNEL TUTOR FINDER</h4>
                </center>
            </div>
        </div>
        <div class="row">
            <div id="" class="col-md-2 bg-primary">
                <?php include 'nav.php' ?>
            </div>
            <div class="col-md-8">
                <div class="card shadow-sm border-0" style="border-top: 3px solid #ffc107 !important;">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3" style="color: #1f1d18;">Add Skill Category</h5>

                        <?php echo $cat_message; ?>

                        <form action="" method="post">
                            <div class="mb-3">
                                <label for="category_name" class="form-label fw-semibold">Category Name</label>
                                <input type="text" id="category_name" name="category_name" class="form-control" value="<?php echo $row['category_name']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">Description</label>
                                <textarea id="description" name="description" rows="3" class="form-control" placeholder="Brief description of skills included in this category..."><?php echo $row['description'] ?></textarea>
                            </div>

                            <button type="submit" name="update_category" class="btn btn-warning text-dark fw-semibold w-100">
                                Update Category
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>

</body>

</html>