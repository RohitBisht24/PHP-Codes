<?php
echo "<center>Welcome to Function in php. <br></center>";

echo "<br>";
echo "<br>";

function processmarks($arrmarks)
{
    $sum = 0;
    foreach($arrmarks as $value)
    {
        $sum += $value ;
    }
    return $sum ;
}

$Rohit = [67, 60, 65, 72, 55];
$sumMarks = processmarks($Rohit);

$vaishnavi = [76, 70, 65, 76, 34, 34];
$sumMark = processmarks( $vaishnavi);

echo " Total Marks secored by Rohit out of 500 is : $sumMarks";

echo "<br>";
echo "<br>";

echo " Total Marks secored by vaishnavi of 600 is : $sumMark";
?>

