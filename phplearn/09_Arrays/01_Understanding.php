<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array Understanding</title>
</head>

<body style="background-color: black; color: white;">
    <?php
    // Simple array and Associative array

    $arrCity = array("Delhi", "Raipur", "Itanagar", "Azwal", true, "98.6");  // Both homogenous and heterogenous bro
    print_r($arrCity); // if we want print the whole arrray so we use this 

    echo "<br><br>";
    // another way by using for loop
    for ($i = 0; $i < count($arrCity); $i++) {
        echo $arrCity[$i];
        echo "<br>";
    }

    echo "<br>";
    $i = 0;
    while ($i < count($arrCity)) {
        echo $arrCity[$i];
        echo "<br>";
        $i++;
    }

    echo "<br>";


    // Associative array hum khud indexing krte hai bro
    $arrName = ["a" => "Aman", "b" => "Raju", "c" => "Sneha"];
    print_r($arrName);

    echo "<br><br>";
    // Array sliceing
    $arrCity = array("Delhi", "Raipur", "Itanagar", "Azwal", true, "98.6");  // Both homogenous and heterogenous bro
    $newArray = array_slice($arrCity, 2, 4);
    print_r($newArray);
    echo "<br><br>";
    $newArray = array_slice($arrCity, -5, 2);
    print_r($newArray);

    ?>
</body>

</html>