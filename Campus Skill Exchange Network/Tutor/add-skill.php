<?php
session_start();

include "../connection.php";
$tutorId  = $_SESSION['user_id'];

if (isset($_POST['add_skill'])) {
    $skill_title = $_POST['skill_title'];
    $description = $_POST['description'];
    $category = $_POST['category'];


    if (!empty($skill_title) && !empty($description)) {
        $sql = "INSERT INTO tutor_skills (tutorId, skill_title, description,category_id) VALUES ('$tutorId', '$skill_title', '$description','$category')";
        mysqli_query($conn, $sql);
    }
}

include 'header.php';
?>
<div class="card shadow-sm border-0" style="border-top: 3px solid #ffc107 !important;">
    <div class="card-body">
        <h5 class="fw-bold mb-3" style="color: #1f1d18;">Add Skill Post</h5>
        <form action="" method="post">
            <div class="mb-3">
                <label class="form-label fw-semibold">Skill Title</label>
                <input type="text" name="skill_title" class="form-control" placeholder="e.g. PHP & MySQL, Mathematics" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Select Category</label>
                <select name="category" class="form-select">
                    <option disabled>----- Select Option -----</option>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM skill_categories");
                    while ($row = mysqli_fetch_array($result)) {  ?>
                        <option value="<?php echo $row['category_id'] ?>"><?php echo $row['category_name'] ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" rows="4" class="form-control" placeholder="Describe your skill, teaching method, and experience..." required></textarea>
            </div>
            <button type="submit" name="add_skill" class="btn btn-warning text-dark fw-semibold w-100">
                Add Skill Post
            </button>
        </form>
    </div>
</div>

</div>
<?php
include 'footer.php';
?>