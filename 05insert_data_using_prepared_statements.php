<?php
// sql code -> prepare -> bind param -> execute
include("01db.php");

$name      = "Ajith pathmasiri";
$class     = "13-c";
$avg_marks = 98;

$sql  = "INSERT INTO student (student_name, student_class, student_average_marks) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssi", $name, $class, $avg_marks);

    if (mysqli_stmt_execute($stmt)) {
        echo("data insert successfully");
    } else {
        echo("data insert unsuccessfully");
    }

    mysqli_stmt_close($stmt);
} else {
    echo("prepare failed");
}
?>