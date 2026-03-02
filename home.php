<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS s FROM students"))['s'];

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <!--<link rel="stylesheet" href="style.css">-->
  <title>Student Records</title>
</head>
<body>
<div class="wrapper">
  <?php include "nav.php"; ?>

  <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>

  <div class="cards">
    <div class="card">
      <div class="card-label">Student Records</div>
      <div class="card-value"><?php echo $students; ?></div>
    </div>
    
  </div>
<!--
  <div class="quick-links">
    <span>Quick Links:</span>
    <a href="/assessment_db/pages/clients_add.php" class="btn btn-primary">+ Add Stud</a>
    <a href="/assessment_db/pages/bookings_create.php" class="btn btn-success">+ Create Booking</a>
  </div>
</div>
-->
</body>
</html>