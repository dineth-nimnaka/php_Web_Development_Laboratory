<?php
// Database connection settings
$db_server='localhost';
$db_user='root';
$db_pass='';
$db_name='testdb';
$conn = " " ;

try{
$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
}
catch(mysqli_sql_exception $e){
     echo('connection failed');
}

//check connection
if($conn){
    echo('you are connected<br>');
}
else{
    echo('connection failed<br>');
}


?>