<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete record from table</title>
</head>
<body>
    <center>

        <form method = post action="01_DeleteEmp.php">
                <table border=1>
                    <tr>
                        <th>Employee ID For Delete</th>
                        <td><input type=text name="txtid"></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><input type=submit value=Seach name=btnSubmit></td>
                    </tr>
                </table>
        </form>

        <?php
            if( isset( $_POST['btnSubmit']))
                {
                    $eid = $_POST['txtid'];
                    $mycon = mysqli_connect("localhost", "root", "1234", "mynewdata");
                    $sql = "select * from emp where empid = ".$eid;
                    $record = $mycon -> query($sql);
                    $no_of_rows = mysqli_num_rows($record);

                    echo "<br>Totat Records : ".$no_of_rows;

                    echo "<br><br>";
                    if( $no_of_rows > 0 )
                        {
                            session_start();
                            $_SESSION['$empid'] = $eid;
                            echo "<table border = 1>";
                            echo "<tr><th>Emp Id</th><th>Emp Name</th><th>Salary</th><th>Department</th></tr>";
                                while( $row = mysqli_fetch_assoc($record) )
                                    {
                                        echo "<tr>";
                                        echo "<td>".$row['empid']."</td>";
                                        echo "<td>".$row['empname']."</td>";
                                        echo "<td>".$row['salary']."</td>";
                                        echo "<td>".$row['department']."</td>";
                                        echo "<form method=post action=02_DeleteData.php>";
                                            echo "<td><input type=submit value=Delete></td>";
                                        echo "</form>";
                                        echo "</tr>";
                                    }
                            echo "<br>";
                            echo "</table>";
                        }
                    else 
                        {
                            echo "<font color=red size=5>Record not found</font>";
                        }
                }
                
        ?>
    </center>
</body>
</html>