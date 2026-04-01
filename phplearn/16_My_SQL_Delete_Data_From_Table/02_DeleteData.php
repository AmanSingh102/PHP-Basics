<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete record from table</title>
</head>
<body>
    <center>
        <?php
            $mycon = mysqli_connect("localhost", "root", "1234", "mynewdata");
            session_start();
            $eid = $_SESSION['$empid'];
            $sql = "delete from emp where empid=?";
            $prepareStatement = $mycon -> prepare($sql);
            $prepareStatement -> bind_param("i", $eid);
            $prepareStatement -> execute();
            echo "<br>";
            echo "Record Deleted Successfully";
        ?>
    </center>
</body>
</html>