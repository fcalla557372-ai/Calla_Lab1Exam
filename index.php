<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include "db.php";
$result = mysqli_query($conn, "SELECT * FROM students");
?>  
<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="d-flex">
            <h2>Student Records</h2>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
        
        <a href="student_CREATE.php" class="btn btn-primary" style="margin-bottom: 20px;">+ Add Student</a>
        
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="card">
            <h3><?php echo $row['NAME'];?></h3>
            <p><strong>ID:</strong> <?php echo $row['ID_NUMBER'];?></p>
            <p><strong>Email:</strong> <?php echo $row['EMAIL'];?></p>
            <p><strong>Course:</strong> <?php echo $row['COURSE'];?></p>
            <div class="text-end mt-3">
                <a href="student_EDIT.php?ID_NUMBER=<?php echo $row['ID_NUMBER'];?>" class="btn btn-secondary">Edit</a>
                <a href="student_DELETE.php?ID_NUMBER=<?php echo $row['ID_NUMBER'];?>" class="btn btn-danger" onclick="return confirm('Delete this record?')">Delete</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</body>
</html>