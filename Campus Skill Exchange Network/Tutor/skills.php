<?php
session_start();

include "../connection.php";
$tutorId  = $_SESSION['user_id'];

if (isset($_POST['delete_skill'])) {
    $skill_id = (int) $_POST['skill_id'];
    $sql = "DELETE FROM tutor_skills WHERE skill_id = '$skill_id' AND tutorId = '$tutorId'";
    mysqli_query($conn, $sql);
}

$skills_result = mysqli_query($conn, "SELECT * FROM tutor_skills WHERE tutorId = '$tutorId' ORDER BY skill_id DESC");
?>

<?php
include 'header.php';
?>

<h5 class="fw-bold mb-3" style="color: #1f1d18;">My Skill Posts</h5>
<div class="row g-3">
    <?php if (mysqli_num_rows($skills_result) > 0) {
        while ($skill = mysqli_fetch_assoc($skills_result)) { ?>
            <div class="col-12">
                <div class="card shadow-sm border-0" style="border-left: 4px solid #ffc107 !important;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h6 class="fw-bold mb-1" style="color: #1f1d18;">
                                <?php echo htmlspecialchars($skill['skill_title']); ?>
                            </h6>
                            <form action="" method="post" onsubmit="return confirm('Are you sure you want to delete this skill post?');">
                                <input type="hidden" name="skill_id" value="<?php echo (int) $skill['skill_id']; ?>">
                                <button type="submit" name="delete_skill" class="btn btn-dark btn-sm text-warning fw-semibold">
                                    Delete
                                </button>
                            </form>
                        </div>
                        <p class="text-muted small mt-2 mb-0">
                            <?php echo nl2br(htmlspecialchars($skill['description'])); ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php }
    } else { ?>
        <div class="col-12">
            <div class="alert alert-light border text-muted small">No skill posts added yet.</div>
        </div>
    <?php } ?>
</div>
</div>
<?php
include 'footer.php';
?>