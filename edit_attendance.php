<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "config.php";

// Get the record to edit
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM attendance WHERE id=$id");
    if(mysqli_num_rows($result) == 0){
        echo "Record not found!";
        exit();
    }
    $row = mysqli_fetch_assoc($result);
}

// Handle update form submission
if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $status = $_POST['status'];
    $date = $_POST['date'];

    mysqli_query($conn, "UPDATE attendance SET name='$name', status='$status', date='$date' WHERE id=$id");
    header("Location: view_attendance.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Attendance</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="container">
    <h2>Edit Attendance</h2>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <label for="name">Name:</label>
        <input type="text" name="name" id="name" value="<?= htmlspecialchars($row['name']) ?>" required>

        <label for="status">Status:</label>
        <input type="text" name="status" id="status" value="<?= htmlspecialchars($row['status']) ?>" required>

        <label for="date">Date:</label>
        <input type="date" name="date" id="date" value="<?= $row['date'] ?>" required>

        <button type="submit" name="update">Update</button>
        <a href="view_attendance.php" class="btn">Cancel</a>
    </form>
</div>

</body>
</html>
