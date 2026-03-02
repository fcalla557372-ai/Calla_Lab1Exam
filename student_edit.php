<?php
include "../db.php";

$id  = $_GET['id'];
$get = mysqli_query($conn, "SELECT * FROM clients WHERE client_id = $id");
$client = mysqli_fetch_assoc($get);

$message = "";

if (isset($_POST['update'])) {
    $ID_NUMBER = $_POST['ID_NUMBER'];
    $NAME = $_POST['NAME'];
  $EMAIL     = $_POST['EMAIL'];
  $COURSE     = $_POST['COURSE'];

  if ($full_name == "" || $email == "") {
    $message = "Name and Email are required!";
  } else {
    $sql = "UPDATE students
            SET ID_NUMBER='$ID_NUMBER', NAME='$NAME', EMAIL='$EMAIL', COURSE='$COURSE'
            WHERE ID_NUMBER=$ID_NUMBER";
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
  <title>Edit Client</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="wrapper">
  <?php include "../nav.php"; ?>

  <div class="page-bar">
    <h2>Edit Client</h2>
    <a href="students_list.php" class="btn btn-sm" style="background:#f0f2f5;color:#555;">← Back to Clients</a>
  </div>

  <?php if ($message) { ?>
    <div class="alert alert-error"><?php echo $message; ?></div>
  <?php } ?>

  <form method="post">
    <label>ID_NUMBER <span style="color:#e74c3c;">*</span></label>
    <input type="number" name="ID_NUMBER" value="<?php echo htmlspecialchars($students['ID_NUMBER']); ?>">

    <label>NAME <span style="color:#e74c3c;">*</span></label>
    <<input type="text" name="full_name" value="<?php echo htmlspecialchars($students['NAME']); ?>">

    <label>EMAIL</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($students['EMAIL']); ?>">

    <label>COURSE</label>
    <nput type="text" name="course" value="<?php echo htmlspecialchars($students['COURSE']); ?>">

    <button type="submit" name="update">UPDATE STUDENT</button>
  </form>
</div>
</body>
</html>