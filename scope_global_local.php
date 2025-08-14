<?php
echo "<center>The scope and local/global variable in php<br></center>";

$a = 30 ; //Global variable
$b = 35 ;
function local_variable()
{
    //$a = 40;  //Local variable
    global $a, $b;
    $a = 100;
    $b = 1000;
}
echo $a; 
echo "<br>";
local_variable();
echo "<br>The value of your variable a is $a and b is $b. ";
    


?>