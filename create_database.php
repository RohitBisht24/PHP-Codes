<?php
 
 $servername = "localhost";
 $username = "root";
 $password = "";

 $conn = mysqli_connect($servername, $username, $password);

 if(!$conn)
 {
    die("Connection was faild.". mysqli_connect_error());
 }else{
 echo "<center>Connection was Successfully.<?center>";
 }

 $sql = "CREATE DATABASE College";
 $result = mysqli_query($conn, $sql);

if($result)     
{
    echo "<br>The Database was create successfully. ";
}
else
{
    echo "<br>The Database was not create successfully because of this error --> " . mysqli_error($conn);
}

?>