<?php
echo "<center> The Associative Array in php.<br></center";

echo "<br>";
echo "<br>";

$favcol = [ 'Rohit' => 'skyblue' , 'Ayush' => 'Black', 'Vaishnavi' => 'blue'];

foreach ($favcol as $key => $value) {
    
    echo "<br>favorite Color $key is : $value "; 
}
?>