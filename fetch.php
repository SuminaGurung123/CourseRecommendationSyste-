<?php
exec("python ./dataanalysis.py",$output,$resultcode);
$a=var_dump($output);
print($a);



// $words = explode(" ", $a);  // Split the string by space
// echo $a[1];  // Output: Hello
?>

?>