<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page 2</title>
</head>
<body>
    <center>
        <?php

            session_start();
            $uname = $_SESSION['username'];
            $upass = $_SESSION['userpass'];

            echo "next page user : ".$uname;
            echo "<br>next page pass : ".$upass;
            session_unset();
            session_destroy();
            
        ?>
        
    </center>
</body>
</html>