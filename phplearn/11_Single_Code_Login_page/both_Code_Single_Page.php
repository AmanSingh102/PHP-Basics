<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Application</title>
</head>
<body>
    <center>
        <form method=post action='both_Code_Single_Page.php'>
            <table border = 4>
                <tr>
                    <th>User Name</th>
                    <td><input type=text name=txtuser></td>
                </tr>
                <tr>
                    <th>Password</th>
                    <td><input type=password name=txtpass></td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" value="Submit" name=submitbtn>
                        <input type="reset" value="Reset">
                    </td>
                </tr>
            </table>
        </form>

        <?php

            if( isset($_POST['submitbtn']))
                {
                    $user = $_POST['txtuser'];
                    $pass = $_POST['txtpass'];

                    // echo $user;
                    // echo $pass;

                    if( strcmp($user,"aman") == 0 and strcasecmp($pass,"asdf")==0)  
                        // echo "<font color=lightgreen size=5>You are valid user</font>";
                        header("Location:04_Swap_Program.php");
                    else
                        echo "<font color=red size=5>You are not valid user</font>";
                }
        ?>
    </center>
</body>
</html>