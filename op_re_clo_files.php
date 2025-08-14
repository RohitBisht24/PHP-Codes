<?php

$fptr = fopen("My_File.txt", "r");
// echo var_dump($fptr);

if(!$fptr)
{
    die("Unable opne this files. Please enter the valid filename.");
}

//$content = fread($fptr , 5);
$content = fread($fptr , filesize("My_File.txt"));
echo $content;
?>