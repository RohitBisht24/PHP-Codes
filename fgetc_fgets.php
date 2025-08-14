<?php

$fptr = fopen("My_File.txt", "r");
// echo fgets($fptr);   
// echo fgets($fptr);   
// echo fgets($fptr);   

/*
//reading a file line by line
while ($a = fgets($fptr)) 
{
    echo $a; 
    echo "<br>";   
}
echo "end of file has been reached";
*/

/*
//reading a file character by character.
while ($a = fgetc($fptr)) 
{
    echo $a;    
}
echo "end of file has been reached";
*/

while ($a = fgetc($fptr)) 
{
    echo $a; 
    if ($a == ".") 
    {
        break;
    }      
}
fclose($fptr);
?>