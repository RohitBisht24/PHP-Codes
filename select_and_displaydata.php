<?php

$Server = "localhost";
$Username = "root";
$Password = "";
$Database = "College";

$Conn = mysqli_connect($Server, $Username, $Password);

if(!$Conn)
{
    die ("Connection was faild -->". mysqli_connect_error());
}else{
    echo "<center>Connection was Successfully.</center>";
}

$sql = "SELECT * FROM `College` . `Student`";
$result = mysqli_query($Conn , $sql);

//find the number of records returned.
$num =  "Total table Rows is : " . mysqli_num_rows($result);
echo $num."<br><br>";

// display the table rows.
if($num>0)
{
// $row = mysqli_fetch_assoc($result);
// echo var_dump($row)."<br>";

// $row = mysqli_fetch_assoc($result);
// echo var_dump($row)."<br>";

// $row = mysqli_fetch_assoc($result);
// echo var_dump($row)."<br>";
// 

while($row = mysqli_fetch_assoc($result))
{
    echo var_dump($row);
    echo "<br>";
}
}

?>