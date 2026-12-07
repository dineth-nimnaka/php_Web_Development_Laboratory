<?php
include("01db.php");

$id=NULL;
$name  = "sumedi ruvindya";
$class = "12-b";
$marks = 75;

//data insert quary
$sql_data_insert="INSERT INTO student (student_id,student_name,student_class,student_average_marks)
                  VALUES ('$id', '$name', '$class', '$marks')" ;

try{
    if(mysqli_query($conn,$sql_data_insert)){
        echo "data insert sussesfully";
    }else{
        echo "data insert unsussesfully";
    }
}catch(mysqli_sql_exception $e){
    echo "(error .$e->getMessage()) ";
}
    
    
?>