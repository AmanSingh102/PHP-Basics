<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array 2 Understanding</title>
</head>

<body style="background-color: black; color: white;">
    <?php

        $arr1 = array("Mon", "Tue", "Wed", "Sat");
        $arr2 = array("Mon", "Wed", "Thus", "Fri", "Tue");
        $arr3 = array("Mon", "Wed", "Fri", "Jan", "Sat");

        // array_intersect
        $newarr = array_intersect($arr1, $arr2, $arr3);  // this give common element from both the array
        print_r($newarr);
        echo "<br>";

        // array_diff
        $newarr = array_diff($arr1, $arr2);  // this give different element from both the array
        print_r($newarr);
        echo "<br>";
        
        // array_unique --> gives unique element
        $arr_course = array("BTech", "MCA", "BTech", "MTech", "MCA", "BCA");
        $newarr = array_unique($arr_course);
        print_r($newarr);
        echo "<br>";
        
        // array_map ---> perform operation on each element of an array
        function multi( $arr_element )
        {
            return $arr_element * 5;
        }
            
        $arr_num = array(5, 10, 20, 30, 40, 50);
        $newarr = array_map("multi", $arr_num);
        print_r($newarr); 
        echo "<br>";

        // range --> range of numbers
        $newarr = range(1, 20);
        for( $i = 0; $i < count($newarr); $i++ )
            {
                printf("%d, ",$newarr[$i]);
            }

        echo "<br>";
        $newarr = range(1, 20, 2);
        for( $i = 0; $i < count($newarr); $i++ )
            {
                printf("%d, ",$newarr[$i]);
            }
            
    ?>
</body>

</html>