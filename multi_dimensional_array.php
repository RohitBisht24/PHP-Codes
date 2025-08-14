<?php
echo "The multi Dimensional array in php. <br>";

$multidim = array(array(6,3,7,2),
                  array(8,6,9,5),
                  array(3,7,2,8));
                
for ($i=0; $i < count($multidim); $i++) {
    for ($j=0; $j < count($multidim[$i]); $j++) { 
        echo $multidim[$i][$j];
        echo " ";
    }
    echo "<br>";
}
?>