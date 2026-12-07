<?php

include("01db.php");
//get data from form 
    
if(isset($_GET['sumbit'])){
$name=$_GET['name'];
$class=$_GET['class'];
$marks=$_GET['avg_marks'];

// sql code for insert data 
    
$sql = "INSERT INTO student (student_name,student_class,student_average_marks) VALUES (?,?,?)";
$stmt = mysqli_prepare($conn, $sql);
    
if($stmt){
        mysqli_stmt_bind_param($stmt,"ssi",$name,$class,$marks);
        if(mysqli_execute($stmt)){
            echo"data insert sussesfully";}
        else{
            echo " data insert unssesfull";}
        
        }


}
?>


<html>
<body>
    <form action="06insert_data_using_form.php" method="get">
        <lable id="name">
        Name: <input type ="text" name="name" id="name"></lable>
        <lable id="class">
        class :<input type ="text" name="class" id="class"></lable>
        <lable id="marks">
        Avarage marks :<input type ="number" name="avg_marks" id="marks"></lable>
        <button type="submit" name="sumbit">submit values</button>
        
    </form>
</body>
</html>