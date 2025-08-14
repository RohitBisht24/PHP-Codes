<?php

$num = 0;

try
{
    if($num == 0)
    {
        throw new Exception('enter  valid number');
    }
        echo 2/$num;
}
catch(Excaption $e){
    echo $e->getline();
}
?>




