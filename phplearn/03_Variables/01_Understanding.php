<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Understanding the variable understanding and other related things</title>
</head>
<body style="background-color: black; color: white;" >
    <center>
        <?php
            // DYNAMIC DECLARATION OF VARIABLE
            $num1 = 100;        
            echo $num1."<br>";
            echo "Value is : ".$num1;
            
            echo "<br>";
            $num1 = 100;
            $num2 = 200;
            $sum = $num1 + $num2;
            echo "Addition of ".$num1." and ".$num2." is ".$sum."<br>";
            echo "Addition of ".$num1." and ".$num2." is ".$num1 + $num2."<br>";
            echo "Addition of ".$num1." and ".$num2." is ".($num1 + $num2)."<br>";
        ?>
    </center>
</body>
</html>