<?php


{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $num=$_POST['number'];
    $password=$_POST['password'];
    $cpassword=$_POST['cpassword'];
    $gender=$_POST['gender'];
    
    
    

    $conn=new mysqli('localhost','root','','project');

    if($conn){
        echo "Connection Successfull";
    }
    else{
        die(mysqli_error($conn));
    }

    // include("dbconnect.php");

    $query="INSERT INTO register(`id`,`name`,`email`,`phone`,`password`,`confirmpassword`,`gender`)  VALUES(null,'$name','$email','$num','$password','$cpassword','$gender')";

    $result=mysqli_query($conn,$query);

    
if($result){
    echo"Record created";
}
else{
    echo"Record not created";
}
}

}

header("Location: question.html");
exit();




?>
