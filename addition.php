<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result of Addition</title>
</head>
<body>
<?php 
    if ($_SERVER["REQUEST_METHOD"] == "POST") 
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];

        if (is_numeric($num1) && is_numeric($num2)) {
            $sum = $num1 + $num2;
            echo "Addition Sum is: " . $sum;
        } else {
            echo "Please enter valid numbers.";
        }
?>
</body>
</html>
