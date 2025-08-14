<?php
 
 $servername = "localhost";
 $username = "root";
 $password = "";
 $database = "College";

 $conn = mysqli_connect($servername, $username, $password, $database);

 if(!$conn)
 {
    die("Connection was faild.". mysqli_connect_error());
 }else{
 echo "<center>Connection Successfully.<?center>";
 }

$sql = "INSERT INTO `Student`(`Roll_No` , `Name`) values ('68' , 'Rohit' )";
$result = mysqli_query($conn, $sql);

if($result) 
{
    echo "<br>The record has been inserted Successfully. ";
}
else
{
    echo "<br>The record was not inserted successfully because of this error --> " . mysqli_error($conn);
}

?>

