<?php

$cookie_name = "gmail";
$cookie_value = "abc@gmail.com";

setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/" ) ;

?>

<html>
    <body>
    <?php
        if(!isset($_COOKIE[$cookie_name]))
        {
            echo "Cookie". $cookie_name ."is not set.<br>";
        }
        else{
            echo "cookie " . $cookie_name . "is set.<br>";
            echo "value is : ". $_COOKIE[$cookie_name];
        }
    ?>
    </body>
</html>
?>