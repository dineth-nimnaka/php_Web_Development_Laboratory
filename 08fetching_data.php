<?php
include("01db.php");

$sql    = "SELECT * FROM student";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<body>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Class</th>
        <th>Average Marks</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo("<tr>");
            echo("<td>" . $row['student_id'] . "</td>");
            echo("<td>" . $row['student_name'] . "</td>");
            echo("<td>" . $row['student_class'] . "</td>");
            echo("<td>" . $row['student_average_marks'] . "</td>");
            echo("</tr>");
        }
    } else {
        echo("<tr><td colspan='4'>No records found</td></tr>");
    }
    ?>
</table>

</body>
</html>