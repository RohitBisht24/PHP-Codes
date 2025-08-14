<?php

$number = 45;

if( $number >= 0)
{
    echo "This is a Positive number. <br>";
    if ($number %2 == 0)
    {
        echo " It is a even number. <br>";
    }
    else 
    {
        echo " It is a Odd number. <br>";
    }
}
else
{
    echo "This is a Negative number. <br>";
}
?>