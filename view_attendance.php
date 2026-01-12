<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "config.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Attendance</title>
    <!-- Link the main style.css -->
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="container">
    <h2>Attendance Records</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Status</th>
            <th>Date</th>
            <th>Actions</th> <!-- Added Actions column for Edit -->
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM attendance ORDER BY date DESC");

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".$row['status']."</td>";
            echo "<td>".$row['date']."</td>";
            // Only Edit button
            echo "<td>
                    <a class='btn btn-edit' href='edit_attendance.php?id=".$row['id']."'>Edit</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>

    <br>
    <a href="attendance.php">Add Attendance</a> |
    <a href="logout.php">Logout</a>
</div>

</body>
</html>
