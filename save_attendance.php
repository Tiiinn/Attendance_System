<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "config.php";

$name = $_POST['name'];
$status = $_POST['status'];
$date = date("Y-m-d");

$query = "INSERT INTO attendance (name, status, date)
          VALUES ('$name', '$status', '$date')";

mysqli_query($conn, $query);

header("Location: attendance.php");
?>
