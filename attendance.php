<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Attendance</title>
    <!-- Link your main style.css -->
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="container">
    <h2>Welcome, <?php echo $_SESSION['username']; ?></h2>

    <form action="save_attendance.php" method="POST">
        <label>Student Name</label>
        <input type="text" name="name" placeholder="Enter student name" required>

        <label>Status</label>
        <select name="status" required>
            <option value="">Select Status</option>
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
        </select>

        <button type="submit">Save Attendance</button>
    </form>

    <br>
    <a href="view_attendance.php">View Attendance</a> |
    <a href="logout.php">Logout</a>
</div>

</body>
</html>
