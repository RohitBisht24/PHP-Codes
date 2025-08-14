<?php

session_start();

if(!isset($_SESSION['Username']))
{
    echo " welcome " .  $_SESSION['Username'];
}
else 
{
    echo "Please login is first";
}
?>