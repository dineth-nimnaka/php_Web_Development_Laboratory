## PHP & MySQL (`mysqli`) Practice Notes

This repository contains hands-on PHP and MySQL (`mysqli`) scripts practiced with XAMPP for Web Development Laboratory work and exam preparation.

### Key Functions & Concepts Covered
* `mysqli_connect("localhost", "root", "")`: Connects to the MySQL server and returns the connection handle (`$conn`).
* `include("01db.php")`: Includes a shared database connection file into the current script.
* `CREATE DATABASE IF NOT EXISTS practise01`: Creates the `practise01` database if it does not already exist.
* `isset($_GET['submit'])` / `$_SERVER["REQUEST_METHOD"] == "POST"`: Checks whether a form has been submitted before processing request data.
* `$_GET['...']` / `$_POST['...']`: Reads submitted form input values into PHP variables.
* `print_r($_POST)`: Prints incoming form array data for quick debugging.
* `mysqli_query($conn, $sql)`: Executes a direct SQL query (`CREATE`, `INSERT`, `SELECT`) against the database.
* `mysqli_prepare($conn, $sql)`: Prepares a parameterized SQL statement using `?` placeholders.
* `mysqli_stmt_bind_param($stmt, "ssi", ...)`: Binds variables (`s` for string, `i` for integer) safely to prepared statement placeholders.
* `mysqli_stmt_execute($stmt)`: Executes a prepared statement with its bound parameters.
* `mysqli_stmt_close($stmt)`: Closes a prepared statement and frees resources.
* `mysqli_num_rows($result)`: Returns the number of rows returned by a `SELECT` query.
* `mysqli_fetch_assoc($result)`: Fetches one row at a time as an associative array keyed by column names.
* `LIMIT 1 OFFSET 1`: Skips the first row and fetches only the second row in SQL.
* `try { ... } catch (mysqli_sql_exception $e) { ... }`: Catches database exceptions gracefully instead of letting them crash execution.
