<?php
 
 $servername = "localhost";
 $username = "root";
 $password = "";
 $Databse = "college";

 $conn = mysqli_connect($servername, $username, $password);

 if(!$conn)
 {
    die("Connection was faild.". mysqli_connect_error());
 }else{
 echo "<center>Connection wasSuccessfully.<?center>";
 }

//  $sql = "CREATE TABLE `student` (`Roll_No` INT NOT NULL , `Name` VARCHAR(50) NOT NULL );";
//  $result = mysqli_query($conn, $sql);
$sql = "CREATE TABLE `college`.`Student` (`ID` INT NOT NULL AUTO_INCREMENT , `Gmail` VARCHAR(50) NOT NULL , `Password` VARCHAR(20) NOT NULL )";
 $result = mysqli_query($conn, $sql);

if($result) 
{
    echo "<br>The Table was create successfully. ";
}       
else
{
    echo "<br>The Table was not create successfully because of this error --> " . mysqli_error($conn);
}

?>
