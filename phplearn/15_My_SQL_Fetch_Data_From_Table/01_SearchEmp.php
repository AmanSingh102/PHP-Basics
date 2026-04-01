<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Employee data from the table --- My Sql database</title>
</head>
<body>
    <center>
        <?php

            function display_all_records()
            {
                $mycon = mysqli_connect("localhost", "root", "1234", "mynewdata");
                echo "Connection Success";

                $sql = "Select * from emp";
                $record = $mycon -> query($sql);
                $no_of_rows = mysqli_num_rows($record);
                echo "<br>Totat Records : ".$no_of_rows;

                echo "<br><br>";
                if( $no_of_rows > 0 )
                    {
                        while( $row = mysqli_fetch_row($record) )
                            {
                            echo $row[0]." ".$row[1]." ".$row[2]." ".$row[3]." ".$row[4];
                            echo "<br>";
                            }
                    }
                else 
                    {
                        echo "<font color=red size=5>Record not found</font>";
                    }
                }

                // this fucntion display all the records from the emp table
                display_all_records();


            echo("-------------------------------------------------"."<br>");
            function display_specific_records()
            {
                $mycon = mysqli_connect("localhost", "root", "1234", "mynewdata");
                echo "Connection Success";

                $sql = "Select * from emp where empid = 502";    // <-- here u change the emp id 
                $record = $mycon -> query($sql);
                $no_of_rows = mysqli_num_rows($record);
                echo "<br>Totat Records : ".$no_of_rows;

                echo "<br><br>";
                if( $no_of_rows > 0 )
                    {
                        while( $row = mysqli_fetch_row($record) )
                            {
                            echo $row[0]." ".$row[1]." ".$row[2]." ".$row[3]." ".$row[4];
                            echo "<br>";
                            }
                    }
                else 
                    {
                        echo "<font color=red size=5>Record not found</font>";
                    }
                }

                // this fucntion display specific records from the emp table
                display_specific_records();


            echo("-------------------------------------------------"."<br>");
            function display_specific_records_using_fetch_assoc()
            {
                $mycon = mysqli_connect("localhost", "root", "1234", "mynewdata");
                echo "Connection Success";

                $sql = "Select * from emp where empid = 503";    // <-- here u change the emp id 
                $record = $mycon -> query($sql);
                $no_of_rows = mysqli_num_rows($record);
                echo "<br>Totat Records : ".$no_of_rows;

                echo "<br><br>";
                if( $no_of_rows > 0 )
                    {
                        while( $row = mysqli_fetch_assoc($record) )
                            {
                                echo $row['empid']." ".$row['empname']." ".$row['salary']." ".$row['department']." ".$row[4];
                                echo "<br>";
                            }
                    }
                else 
                    {
                        echo "<font color=red size=5>Record not found</font>";
                    }
                }

                // this fucntion display specific records from the emp table
                display_specific_records_using_fetch_assoc();
            

            echo("-------------------------------------------------"."<br>");
            function display_all_records_using_table()
            {
                $mycon = mysqli_connect("localhost", "root", "1234", "mynewdata");
                echo "Connection Success";

                $sql = "Select * from emp";    // <-- here u change the emp id 
                $record = $mycon -> query($sql);
                $no_of_rows = mysqli_num_rows($record);
                echo "<br>Totat Records : ".$no_of_rows;

                echo "<br><br>";
                if( $no_of_rows > 0 )
                    {
                        echo "<table border = 1>";
                        echo "<tr><th>Emp Id</th><th>Emp Name</th><th>Salary</th><th>Department</th></tr>";
                        while( $row = mysqli_fetch_assoc($record) )
                            {
                                echo "<tr>";
                                    echo "<td>".$row['empid']."</td>";
                                    echo "<td>".$row['empname']."</td>";
                                    echo "<td>".$row['salary']."</td>";
                                    echo "<td>".$row['department']."</td>";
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

                display_all_records_using_table();

            $mycon -> close();
        ?>
    </center>
</body>
</html>