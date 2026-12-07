<?php
include("01db.php");

if(isset($_GET['sumbit'])){
    
//form data save into variable 
$name=$_GET['name'];
$class =$_GET['class'];
$avg_marks=$_GET['avg_marks'];

$sql = "INSERT INTO student (student_name,student_class,student_average_marks) 
        VALUES ('$name','$class','$avg_marks')";

$result = mysqli_query($conn, $sql);
    if ($result) {
        echo("data insert done");
    } else {
        echo("data insert error");
    }}

?>

<html>
<body>
    <form action="07insert_data_using_from_quearymethord.php" method="get">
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