<?php

$Server = "localhost";
$Username = "root";
$Password = "";
$Database = "college";

$Conn = mysqli_connect($Server, $Username, $Password, $Database);

if(!$Conn)
{
    die("Connection was not Successfully.". mysqli_connect_error());
}else{
    echo "<center>Connection was Successfullly.</center>";
}

echo "<br>";
echo "<br>";

$sql = "DELETE FROM `student` WHERE `Gmail` = 'aajana@gmail.com'";
$result = mysqli_query($Conn, $sql);

$aff = mysqli_affected_rows($Conn);
echo "<br> Number of affected rows : ". $aff;
echo "<br>";

if ($result) 
{
    echo "Deleting Successfully.";
}else{
    echo "not Deleted Successfully due to this error --> " . mysqli_error();
}
?>
