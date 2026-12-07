<?php
include('01db.php');

$sql = "CREATE TABLE IF NOT EXISTS student (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    student_class TEXT NOT NULL,
    student_average_marks INT NOT NULL
)";

try {
    if (mysqli_query($conn, $sql)) {
        echo "table created successfully";
    } else {
        echo "table creation failed: " . mysqli_error($conn);
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}