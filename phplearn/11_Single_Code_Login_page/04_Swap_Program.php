<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swap Program</title>
</head>
<body style="background-color: black; color: white;">
        <?php
            function swap( &$num1, &$num2 )
            {
                $temp = $num1;
                $num1 = $num2;
                $num2 = $temp;
            }

            $num1 = 10; $num2 = 20;
            echo "num1 = $num1 and num2 = $num2"."<br>";
            swap($num1, $num2);
            echo "num1 = $num1 and num2 = $num2";
        ?>
</body>
</html>