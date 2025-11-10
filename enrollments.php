<?php
include 'db_connect.php';

$sql = "SELECT e.enrollment_id,
               u.full_name AS student_name,
               c.title AS class_title,
               e.payment_status,
               e.enrolled_at
        FROM enrollments e
        JOIN users u ON e.user_id = u.user_id
        JOIN classes c ON e.class_id = c.class_id
        ORDER BY e.enrollment_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Enrollments - Cooking Class Platform</title>
</head>
<body>
    <p>
        <a href='index.php'>Classes</a> |
        <a href='instructors.php'>Instructors</a> |
        <a href='enrollments.php'>Enrollments</a>
    </p>
    <hr>

    <h1>Enrollments</h1>
    <table border='1' cellpadding='8'>
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Class</th>
            <th>Payment Status</th>
            <th>Enrolled At</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["enrollment_id"] . "</td>";
                echo "<td>" . $row["student_name"] . "</td>";
                echo "<td>" . $row["class_title"] . "</td>";
                echo "<td>" . $row["payment_status"] . "</td>";
                echo "<td>" . $row["enrolled_at"] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No enrollments found</td></tr>";
        }
        ?>
    </table>
</body>
</html>
