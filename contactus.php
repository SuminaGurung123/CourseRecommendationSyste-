<?php


{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $message=$_POST['message'];

    $conn=new mysqli('localhost','root','','project');

    if($conn){
        echo "Connection Successfull";
    }
    else{
        die(mysqli_error($conn));
    }

    // include("dbconnect.php");

    $query="INSERT INTO contact(`id`,`name`,`email`,`message`)  VALUES(null,'$name','$email','$message')";

    $result=mysqli_query($conn,$query);

    
if($result){
    echo"Record created";
}
else{
    echo"Record not created";
}
}

}

header("location:response.html");
exit();




?>
