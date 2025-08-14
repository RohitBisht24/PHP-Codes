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

$sql = "UPDATE `student` SET `Gmail` = 'bishtsingh@gmail.com' WHERE  `Password` = 'Agra@1234'";
$result = mysqli_query($Conn, $sql);

if ($result)
{
    echo "We Updated the record Successfully.";
}else{
    echo "We could not Update the record Successfully.";
}

$aff = mysqli_affected_rows($Conn);
echo "<br> Number of affected rows : ". $aff;
?>
