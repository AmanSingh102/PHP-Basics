<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Application</title>
</head>
<body>
    <center>
        <form method=post action='checklogin.php'>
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
                        <input type="submit" value="Submit">
                        <input type="reset" value="Reset">
                    </td>
                </tr>
            </table>
        </form>
    </center>
</body>
</html>