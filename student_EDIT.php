<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include "db.php";
$ID_NUMBER = mysqli_real_escape_string($conn, $_GET['ID_NUMBER']);
$res = mysqli_query($conn, "SELECT * FROM students WHERE ID_NUMBER='$ID_NUMBER'");
$user = mysqli_fetch_assoc($res);
if (isset($_POST['submit'])) {
    $NAME = mysqli_real_escape_string($conn, $_POST['NAME']);
    $EMAIL = mysqli_real_escape_string($conn, $_POST['EMAIL']);
    $COURSE = mysqli_real_escape_string($conn, $_POST['COURSE']);
    mysqli_query($conn, "UPDATE students SET name='$NAME', email='$EMAIL', course='$COURSE' WHERE ID_NUMBER='$ID_NUMBER'");
    header("Location: index.php"); exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Student</title><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="card card-form">
        <h2>Edit Student</h2>
        <form method="POST">
            <label class="form-label">Student ID (Read Only)</label>
            <input type="text" class="form-control" value="<?php echo $user['ID_NUMBER']; ?>" readonly>
            <input type="text" name="NAME" class="form-control" value="<?php echo $user['NAME']; ?>" required>
            <input type="email" name="EMAIL" class="form-control" value="<?php echo $user['EMAIL']; ?>" required>
            <input type="text" name="COURSE" class="form-control" value="<?php echo $user['COURSE']; ?>" required>
            <div class="d-flex mt-3">
                <button type="submit" name="submit" class="btn btn-primary">Update</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
