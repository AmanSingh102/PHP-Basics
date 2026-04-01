<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Understanding the Parameter and Argument understanding and other related things</title>
</head>
<body style="background-color: black; color: white;">
        <?php
            function sum($num1, $num2)
            {
                $result = $num1 + $num2;
                echo "Addition of $num1 and $num2 is $result."."<br>";
            }

            sum(2,3);
            sum(8,80);
            sum(20,30);
            sum(200,3000);

            // if our number of argument increases then we varargs ( call by value )
            function sum_varargs( ...$num)
            {
                $sum = 0;
                foreach( $num as $number )
                    {
                        $sum = $sum + $number;
                    }
                    echo "Sum is : $sum"."<br>";
            }

            echo "<br>"."----------------------------------"."<br>"."<br>";
            sum_varargs(50); 
            sum_varargs(50,20); 
            sum_varargs(50,100,200); 
            sum_varargs(50,500,65,98,74); 
            
            // Function that return something.... ( return by value )
            function factorial( $num )
            {
                $fact = 1;
                while( $num != 0 )
                    {
                        $fact = $fact * $num;
                        $num--;
                    }
                    return $fact;
            }

            echo "<br>"."----------------------------------"."<br>"."<br>";
            $result = factorial(5);
            echo "Factorial of 5 is $result";
        ?>
</body>
</html>