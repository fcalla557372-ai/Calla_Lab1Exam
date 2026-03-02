<?php
include "../db.php";
$result = mysqli_query($conn, "SELECT * FROM students ORDER BY ID_NUMBER DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Clients</title>
  
</head>
<body>
<div class="wrapper">
  <?php include "../nav.php"; ?>

  <div class="page-bar">
    <h2>Clients</h2>
    <a href="student_add.php" class="btn btn-primary">+ Add Students</a>
  </div>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>ID_NUMBER</th>
        <th>NAME</th>
        <th>EMAIL</th>
        <th>COURSE</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['ID_NUMBER']; ?></td>
          <td><?php echo htmlspecialchars($row['NAME']); ?></td>
          <td><?php echo htmlspecialchars($row['EMAIL']); ?></td>
          <td><?php echo htmlspecialchars($row['COURSE']); ?></td>
          <td>
            <a href="student_edit.php?id=<?php echo $row['ID_NUMBER']; ?>" class="btn btn-sm btn-warning">Edit</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>