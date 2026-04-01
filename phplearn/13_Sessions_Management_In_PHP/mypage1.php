<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page 1</title>
</head>
<body>
    <center>
        <?php

            $user = $_POST['txtuser'];
            $pass = $_POST['txtpass'];

            echo "User Name : ".$user;
            echo "<br>User pass : ".$pass;
            
            session_start();
            $_SESSION['username'] = $user;
            $_SESSION['userpass'] = $pass;

        ?>

        <form method=post action=mypage2.php>
            <input type=submit value=Submit>
        </form>
        
    </center>
</body>
</html>