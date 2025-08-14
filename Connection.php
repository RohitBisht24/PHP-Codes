<?php

$Servername = "localhost";
$Username = "root";
$Password = "";
   
$Conn = mysqli_connect($Servername, $Username, $Password);

if(!$Conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "<h2><center>Connection was successful.</center></h2>";
}
mysqli_close($Conn);

?>

