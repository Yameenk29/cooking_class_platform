<?php
include 'db_connect.php';

$sql = "SELECT c.class_id, c.title, i.full_name AS instructor_name, c.class_date, c.price
        FROM classes c
        JOIN instructors i ON c.instructor_id = i.instructor_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cooking Class Platform</title>
</head>
<body>
    <h1>Available Cooking Classes</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Instructor</th>
            <th>Date</th>
            <th>Price ($)</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["class_id"] . "</td>";
                echo "<td>" . $row["title"] . "</td>";
                echo "<td>" . $row["instructor_name"] . "</td>";
                echo "<td>" . $row["class_date"] . "</td>";
                echo "<td>" . $row["price"] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No classes available</td></tr>";
        }
        ?>
    </table>
</body>
<p>
    <a href="index.php">Classes</a> |
    <a href="instructors.php">Instructors</a> |
    <a href="enrollments.php">Enrollments</a>
</p>
<hr>

</html>
