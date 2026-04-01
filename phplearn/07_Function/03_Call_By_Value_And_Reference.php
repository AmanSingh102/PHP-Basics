<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Understanding call by value and call by reference</title>
</head>
<body style="background-color: black; color: white;">
        <?php
            function call_by_Value( $num1, $num2 )
            {
                $num1 = $num1 + 100;
                $num2 = $num2 + 200;
            }

            $num1 = 10; $num2 = 20;
            call_by_Value($num1, $num2);
            echo "num1 = $num1 and num2 = $num2";

            echo "<br>"."<br>"."-------------------------------------------------------"."<br>"."<br>";
            
            function call_by_Reference( &$num1, &$num2 )
            {
                $num1 = $num1 + 100;
                $num2 = $num2 + 200;
            }

            $num1 = 10; $num2 = 20;
            call_by_Reference($num1, $num2);
            echo "num1 = $num1 and num2 = $num2";
        ?>
</body>
</html>