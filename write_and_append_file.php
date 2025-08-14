<?php

//this is writting file ...
echo "Welcome to write file in php.<br>";

// $sptr = fopen("My_File2.txt", "w");
// fwrite($sptr, "Hello, only one line: money can't buy happiness.");


// this si appended to file.
$sptr = fopen("My_File2.txt", "a");
fwrite($sptr, "\nThis is being appeded to the file.");

fclose($sptr);
?>
