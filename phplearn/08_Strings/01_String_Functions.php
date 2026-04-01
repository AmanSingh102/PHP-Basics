<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swap Program</title>
</head>
<body style="background-color: black; color: white;">
        <?php
            $mystr = "Tum se na ho payega !!!";
            
            $count_length = strlen($mystr);
            echo "Length of '$mystr' -----> is $count_length"."<br>";

            $count_word = str_word_count($mystr);
            echo "Total Word of '$mystr' -----> is $count_word"."<br>";

            $newstr = chunk_split($mystr, 2, ".");
            echo "Adding new string in '$mystr' -----> is $newstr"."<br>";
            
            $newarray = str_split($mystr, 4);
            print_r($newarray);

            $newUpperStr = strtoupper($mystr);
            echo "<br>"."Upper case of '$mystr' -----> $newUpperStr"."<br>";

            $samplestr = "chu chu chi chi chap chap";
            $countTimeOfWords = substr_count($samplestr, "chi")     ;
            echo "Number of 'chi' in $samplestr is $countTimeOfWords"."<br>";

            $samplestr = "chu chu chi chi chap chap";
            $samplestrr = ucwords($samplestr)     ;
            echo "$samplestr ---> $samplestrr"."<br>";

            $samplestr = "Chu Chu Chi Chi Chap Chap";
            $samplestrr = lcfirst($samplestr)     ;
            echo "$samplestr ---> $samplestrr"."<br>";

            $samplestr = "chu chu chi chi chap chap";
            $samplestrr = ucfirst($samplestr)     ;
            echo "$samplestr ---> $samplestrr";

            $samplestr1 = "chu chu chi chi chap chap";
            $samplestr2 = "chu chu chi chi chap chap";
            if( strcmp($samplestr1, $samplestr2) == 0 )
                {
                    echo "<br>"."Both strings are same";
                }
            else
                {
                    echo "Both strings are not same";
                }

            $samplestr1 = "chu Chu chi chi chap chap";
            $samplestr2 = "chu chu Chi chi chap chap";
            if( strcasecmp($samplestr1, $samplestr2) == 0 )
                {
                    echo "<br>"."Both strings are same";
                }
            else
                {
                    echo "Both strings are not same";
                }
        ?>
</body>
</html>