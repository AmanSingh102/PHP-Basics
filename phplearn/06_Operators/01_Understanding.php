<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Understanding the Operators understanding and other related things</title>
</head>
<body style="background-color: black; color: white;">
        <?php

            // unary operator : ++a, --b, ~a(not a)
            // Binart operator : +, -, *, / ... ( a + b )
            // Ternary operator : ?: ( Conditional Operator )

            // -- Arithmetical Operator
            echo "<font color=red size=4 >Arithmetical Operator ------ </font>"."<br>";
            $num1 = 2;
            $num2 = 3;
            echo $num1." + ".$num2." = ".($num1 + $num2)."<br>";
            echo $num1." - ".$num2." = ".($num1 - $num2)."<br>";
            echo $num1." * ".$num2." = ".($num1 * $num2)."<br>";
            echo $num1." / ".$num2." = ".($num1 / $num2)."<br>";
            echo $num1." ** ".$num2." = ".($num1 ** $num2)."<br>";
            echo $num1." % ".$num2." = ".($num1 % $num2)."<br>";

            // Relational Operator
            echo "<br>"."<font color=lightgreen size=4 >Relational Operator ------ </font>"."<br>";
            $num1 = 2;
            $num2 = 3;
            echo $num1." < ".$num2." = ".($num1 < $num2)."<br>";
            echo $num1." > ".$num2." = ".($num1 > $num2)."<br>";
            echo $num1." <= ".$num2." = ".($num1 <= $num2)."<br>";
            echo $num1." >= ".$num2." = ".($num1 >= $num2)."<br>";
            echo $num1." == ".$num2." = ".($num1 == $num2)."<br>";
            echo $num1." != ".$num2." = ".($num1 != $num2)."<br>";
            echo $num1." === ".$num2." = ".($num1 === $num2)."<br>";
            echo $num1." !== ".$num2." = ".($num1 !== $num2)."<br>";
            echo $num1." <> ".$num2." = ".($num1 <> $num2)."<br>";
            echo "50 == '50' reture true bz its compare the value not datatype = ".(50 == '50')."<br>";
            echo "50 === '50' reture false bz its compare value and datatype both = ".(50 === '50')."<br>";
            echo "50 != '50' reture false bz its compare the value not datatype = ".(50 != '50')."<br>";
            echo "50 !== '50' reture ture bz its compare value and datatype both = ".(50 !== '50')."<br>";
            echo "Spaceship Operation <=> return 1 or 0 or -1 to check first number is greater than or less than or equal to second number e.g 1 and 2 gives -1 : ".(1 <=> 2)."<br>";

            // Increament Operator
            echo "<br>"."<font color=blue size=4 >Increament Operator ------ </font>"."<br>";
            $value = 50;
            echo "Increament : ".($value)."<br>";
            ++$value;
            echo "Increament : ".($value)."<br>";
            $value++;
            echo "Decreament : ".($value)."<br>";
            --$value;
            echo "Decreament : ".($value)."<br>";
            $value--;

            echo "<br>"."---------------------------------------"."<br>";
            $a = 50;
            $b = ++$a;
            echo "a = ".$a."<br>";
            echo "b = ".$b."<br>";

            $c = 50;
            $d = $c++;
            echo "c = ".$c."<br>";
            echo "d = ".$d."<br>";

            // Logical Operator
            echo "<br>"."<font color=yellow size=4 >Logical Operator ------ </font>"."<br>";
            $num1 = 50;
            $num2 = 20;

            // and / && Operator
            if( $num1 > 25 and $num2 > 10 )
                {
                    echo "True"."<br>";
                }
            else
                {
                    echo "False"."<br>";
                }

            // or / || Operator
            if( $num1 > 25 or $num2 > 10 )
                {
                    echo "True"."<br>";
                }
            else
                {
                    echo "False"."<br>";
                }

            // not / ! Operator
            if (!( $num1 > 25 or $num2 > 10 ))
                {
                    echo "True"."<br>";
                }
            else
                {
                    echo "False"."<br>";
                }

            // String Operator or Concat Operator
            echo "<br>"."<font color=yellow size=4 >Logical Operator ------ </font>"."<br>";

            // 1. .(dot) Operator i am saying dot ----> .
            echo "Dot Operator : "." Concatinate this string bro";

            // .= ------> Dot Assign Operator 
            $a = 100;
            $b = 100;
            $str = "Values = ";
            $str .= $a;
            $b .= $a;
            echo "<br>".$str;
            echo "<br>".$b;
            echo "<br>";

            // Conditional Operator ----------> ?:
            echo "<br>"."<font color=yellow size=4 >Conditional Operator ------ </font>"."<br>";
            $num1 = 50;
            $num2 = 10;
            $result = $num1 > $num2 ? "$num1 is Greater" : "$num2 is Greater";
            echo $result;
            
        ?>
</body>
</html>