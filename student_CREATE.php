<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include "db.php";
if(isset($_POST['submit'])) {
    $ID_NUMBER = mysqli_real_escape_string($conn, $_POST['ID_NUMBER']);
    $NAME = mysqli_real_escape_string($conn, $_POST['NAME']);
    $EMAIL = mysqli_real_escape_string($conn, $_POST['EMAIL']);
    $COURSE = mysqli_real_escape_string($conn, $_POST['COURSE']);
    $sql = "INSERT INTO students (ID_NUMBER, NAME, EMAIL, COURSE) VALUES ('$ID_NUMBER', '$NAME', '$EMAIL', '$COURSE')";
    if (mysqli_query($conn, $sql)) { header("Location: index.php"); exit(); }
    else { $error = "Error: " . mysqli_error($conn); }
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Student</title><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="card card-form">
        <h2>Add Student</h2>
        <?php if(isset($error)): ?><p class="text-danger"><?php echo $error; ?></p><?php endif; ?>
        <form method="POST">
            <input type="text" name="ID_NUMBER" placeholder="Student ID" class="form-control" required>
            <input type="text" name="NAME" placeholder="Full Name" class="form-control" required>
            <input type="email" name="EMAIL" placeholder="Email" class="form-control" required>
            <input type="text" name="COURSE" placeholder="Course" class="form-control" required>
            <div class="d-flex mt-3">
                <button type="submit" name="submit" class="btn btn-primary">Save</button>
                <a href="index.php" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</body>
</html>