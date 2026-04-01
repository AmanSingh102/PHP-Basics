<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Employee data in table --- My Sql database</title>
</head>
<body>
    <center>

        <!-- User ke through input lene ke liye -->
        <form method=post action=01_InsertEmp.php>
            Id : <input type=text name=txtid>
            <br>
            Name : <input type=text name=txtname>
            <br>
            Salary : <input type=text name=txtsal>
            <br>
            Department : <input type=text name=txtdept>
            <br>
            <input type=submit value=Submit name=btnsubmit>
        </form>
            
        <?php

            // these are steps to set database
            // 1. Connection  -- use mysqli_connect()
            // 2. Query
            // 3. Close

            // $ename = "Rajesh Sharam";
            // $esal = 70000;
            // $eid = 501;
            // $edpet = 'IT';

            if( isset( $_POST['btnsubmit']))
                {

                    $eid = $_POST['txtid'];
                    $ename = $_POST['txtname'];
                    $esal = $_POST['txtsal'];
                    $edpet = $_POST['txtdept'];

                    $mycon = mysqli_connect("localhost", "root", "1234", "mynewdata");
                    echo "Connection Success";

                    $sql = "insert into emp values(?,?,?,?)";
                    $prepareStatement = $mycon -> prepare($sql);
                    $prepareStatement -> bind_param("isis", $eid, $ename, $esal, $edpet);
                    $prepareStatement -> execute();
                    echo "<br>";
                    echo "Record Inserted Successfully";
                }
        ?>
    </center>
</body>
</html>