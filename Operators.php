<?php
/*Operator in php
1. Arithmetic Operators
2. Assignment Operators
3. Comparison Operators
4. Logincal Operators
*/

$a =  45 ;
$b = 8;

// 1. Arithmetic Operators.

echo "1. Arithmetic Operators. <br>";
echo " for a + b the result is : " . ($a + $b) . "<br>";
echo " for a - b the result is : " . ($a - $b) . "<br>";
echo " for a * b the result is : " . ($a * $b) . "<br>";
echo " for a / b the result is : " . ($a / $b) . "<br>";
echo " for a % b the result is : " . ($a % $b) . "<br>";
echo " for a ** b the result is : " . ($a ** $b) . "<br>";

echo "<br>";
echo "<br>";
echo "<br>";

//2. Assignment Operators.

echo "2. Assignment Operators. <br>";
$x = $a;
echo " The value x is : " . $x . "<br>";

$a += 6 ; //$a = $a + 6 ;
echo "The value a is : " . $a . "<br>";

$a -= 6 ; //$a = $a - 6 ;
echo "The value a is : " . $a . "<br>";

$a *= 6 ; //$a = $a * 6 ;
echo "The value a is : " . $a . "<br>";

$a /= 6 ; //$a = $a / 6 ;
echo "The value a is : " . $a . "<br>";

$a %= 5 ; //$a = $a % 6 ;
echo "The value a is : " . $a . "<br>";

echo "<br>";
echo "<br>";
echo "<br>";

// 3. Comparison Operators.

echo "3. Comparison Operators. <br>";
$x1 = 15;
$y1 = 15;
echo "for x==y, the result is : "; 
echo var_dump($x1 == $y1);

echo "<br>";

$x = 15;
$y = 23;
echo "for x==y, the result is : "; 
echo var_dump($x == $y);
echo "<br>";

echo "for x < y, the result is : "; 
echo var_dump($x < $y);
echo "<br>";

echo "for x > y, the result is : "; 
echo var_dump($x > $y);
echo "<br>";

echo "for x <> y, the result is : "; 
echo var_dump($x <> $y);
echo "<br>";

echo "for x <= y, the result is : "; 
echo var_dump($x <= $y);
echo "<br>";

echo "for x >= y, the result is : "; 
echo var_dump($x >= $y);
echo "<br>";

echo "<br>";
echo "<br>";
echo "<br>";

// 4. Logincal Operators

echo "4. Logincal Operators. <br>";
$n = true;
$m = false;

echo "For n and m , the result is  : "; // "and" Operator ko && is tarah bhi likha ja sakta hai.
echo var_dump($n && $m);
echo "<br>";

echo "For n or m , the result is  : "; // "or" Operator ko || is tarah bhi likha ja sakta hai.
echo var_dump($n || $m);
echo "<br>";

echo "For !n , the result is  : "; 
echo var_dump(!$n);
echo "<br>";

echo "For !m , the result is  : "; 
echo var_dump(!$m);
echo "<br>";
?>
