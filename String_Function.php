<?php
$name = "Rohit";
$vari = "Hello My Name is Rohit Bisht.";
echo $name;
echo"<br>";
echo "The langth of my string is : ".strlen($name);
echo"<br>";
echo "The number of words in tha srting is : ".str_word_count($vari);
echo"<br>";
echo "Reverse String : " . strrev($vari);
echo"<br>"; 
echo "Search my srting word is 'Rohit' : " . strpos($vari, "Rohit");
echo"<br>"; 
echo "replaceing my string words : " . str_replace("Bisht" , "Singh" , $vari);
echo"<br>"; 
echo " Repeating String : " . str_repeat($vari, 20);
echo"<br>"; 
echo"<br>"; 
echo"<br>"; 
echo "hello";
?>