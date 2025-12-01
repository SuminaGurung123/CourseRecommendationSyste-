<?php
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $o1=$_POST['category'];
    $o2=$_POST['level'];
    $o3=$_POST['duration'];
    $o4=$_POST['language'];
    $ls=$_POST['learning_style'];
    $e=$_POST['expectation'];
    $excitement=$_POST['excitement'];
    $problem=$_POST['problems'];
    $project=$_POST['project'];
    $goal=$_POST['goal'];
    
    

    $conn=new mysqli('localhost','root','','project');

    if($conn){
        echo "Connection Successfull";
    }
    else{
        die(mysqli_error($conn));
    }


    $query="INSERT INTO courses(`category`,`level`,`duration`,`programming_language`,`learning_style`,`expection`,`excitement`,`problem`,`project`,`goal`)  VALUES('$o1','$o2','$o3','$o4','$ls','$e','$excitement','$problem','$project','$goal')";

    $result=mysqli_query($conn,$query);

    
if($result){
    echo"Record created";
}
else{
    echo"Record not created";
}
}

}


?>