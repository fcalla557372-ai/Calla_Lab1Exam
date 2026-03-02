<?php
include "../db.php";

$message = "";

if (isset($_POST['save'])) {
    $ID_NUMBER = $_POST['ID_NUMBER'];
    $NAME = $_POST['NAME'];
  $EMAIL     = $_POST['EMAIL'];
  $COURSE     = $_POST['COURSE'];


  if ($full_name == "" || $email == "") {
    $message = "Name and Email are required!";
  } else {
    $sql = "INSERT INTO students ( ID_NUMBER, NAME, EMAIL, COURSE)
            VALUES ('$ID_NUMBER', ' $NAME', ' $EMAIL', ' $COURSE ')";
    mysqli_query($conn, $sql);
    header("Location: students_list.php");
    exit;
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Client</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="wrapper">
  <?php include "../nav.php"; ?>

  <div class="page-bar">
    <h2>Add Client</h2>
    <a href="students_list.php" class="btn btn-sm" style="background:#f0f2f5;color:#555;">← Back to Students</a>
  </div>

  <?php if ($message) { ?>
    <div class="alert alert-error"><?php echo $message; ?></div>
  <?php } ?>

  <form method="post">
    <label>ID_NUMBER</label>
    <input type="number" name="ID_NUMBER" placeholder="557372">

    <label>NAME<span style="color:#e74c3c;">*</span></label>
    <input type="text" name="full_name" placeholder="e.g. Juan Dela Cruz">

    <label>EMAIL <span style="color:#e74c3c;">*</span></label>
    <input type="email" name="email" placeholder="email@example.com">

    <label>COURSE</label>
    <input type="text" name="course" placeholder="e.g. BSIT">

   

    <button type="submit" name="save">Save Student</button>
  </form>
</div>
</body>
</html>