<?php
include("01db.php");

//data insert quary
$sql_data_insert="INSERT INTO student (student_id,student_name,student_class,student_average_marks)
                  VALUES (NULL, 'nethmina dulakshana', '11-b', 76)" ;

try{
    if(mysqli_query($conn,$sql_data_insert)){
        echo "data insert sussesfully";
    }else{
        echo "data insert unsussesfully";
    }
}catch(mysqli_sql_exception $e){
    echo "(error .$e->getMessage()) ";
}
    mysqli_prepare
    
?>