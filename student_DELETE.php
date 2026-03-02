<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include "db.php";

if (!isset($_GET['ID_NUMBER']) || empty($_GET['ID_NUMBER'])) {
    header("Location: index.php");
    exit();
}

$ID_NUMBER = mysqli_real_escape_string($conn, $_GET['ID_NUMBER']);
$sql = "DELETE FROM students WHERE ID_NUMBER='$ID_NUMBER'";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
    exit();
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>