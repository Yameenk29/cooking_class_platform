<?php
include 'db_connect.php';

$sql = "SELECT i.instructor_id,
               i.full_name,
               i.email,
               i.bio,
               c.title AS class_title
        FROM instructors i
        LEFT JOIN classes c ON i.instructor_id = c.instructor_id
        ORDER BY i.instructor_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Instructors - Cooking Class Platform</title>
</head>
<body>
    <p>
        <a href='index.php'>Classes</a> |
        <a href='instructors.php'>Instructors</a> |
        <a href='enrollments.php'>Enrollments</a>
    </p>
    <hr>

    <h1>Instructors</h1>
    <table border='1' cellpadding='8'>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Bio</th>
            <th>Class</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["instructor_id"] . "</td>";
                echo "<td>" . $row["full_name"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td>" . $row["bio"] . "</td>";
                echo "<td>" . ($row["class_title"] ?: "No class assigned") . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No instructors found</td></tr>";
        }
        ?>
    </table>
</body>
</html>
