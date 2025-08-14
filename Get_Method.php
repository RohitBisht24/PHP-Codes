<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a get form.</title>
</head>
<body>
    <form action = "Get.php" method = "Get">
        Roll_No. : <input type = "text" name = "roll_number"><br>
        Nane : <input type = "text" name = "name"><br>
        Age : <input type = "text" name = "Age"><br>

        <input type = "submit" > 


</form>

<h1>Roll No.</h1>
<?php
echo $_GET["roll_number"];
?>

<h1>Name</h1>
<?php
echo $_GET["name"];
?>

<h1>Age</h1>
<?php
echo $_GET["Age"];
?>


</body>
</html>