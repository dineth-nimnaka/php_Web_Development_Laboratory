<?php
// connection create
try {
    $conn = mysqli_connect("localhost", "root", "");
} catch (mysqli_sql_exception $e) {
    echo("error : " . $e->getMessage());
}

if ($conn) {
    echo("db connection successful<br>");

    // create database
    $db_create_sql = "CREATE DATABASE IF NOT EXISTS practise01";

    if (mysqli_query($conn, $db_create_sql)) {
        echo("database created successfully");
    } else {
        echo("database creation error");
    }
}
?>