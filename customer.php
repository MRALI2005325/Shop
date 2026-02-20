<?php include "sidebar.php"; ?>
<?php include "db_connect.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="customer.css">
</head>
<body>
    <br><br><br>
    <div id="dd">
        <h2>Customer Form</h2>
        <form method="POST">
    <input type="text"  name="name" placeholder="Name" required> <br>
    <input type="text"  name="gender" placeholder="Gender" required> <br>
    <input type="number"  name="phone" placeholder="Phone" required> <br>
    <input type="text"  name="address" placeholder="Adress" required> <br>
    <input type="submit"  name="submit" value="Save"> <br> <br>
    </form>
    </div>
 
    <?php
    
    if(isset($_POST['submit'])) {
        

        // get data from form inputs
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];

        // sql qury
        $sql = " INSERT INTO customer(Name, Gender, Phone, Address) VALUES ('$name','$gender','$phone','$address') ";

        // run query
        if(mysqli_query($conn, $sql)){
            echo "<p style= 'background-color: green; text-align: center; margin-left: 750px; width: 200px;'> data inserted successfully </p>";
        }
        else{
            echo "<p style= background-color: red>Error: ".mysqli_error($conn)."</p>";
        };

        echo "<h1 style='text-align: center; margin-left:165px;'>INFORMATION</h1>";
        echo "<div style='margin-top:25px; margin-left:740px; border: 2px solid black; border-radius: 10px; background: linear-gradient(135deg, #924C78, #C77DB0); width: 200px;'> <br>";
        echo "NAME: ".$name."<br> <br>";
        echo "GENDER: ".$gender."<br> <br>";
        echo "PHONE: ".$phone."<br> <br>";
        echo "ADDRESS: ".$address."<br> <br>";
        echo "</div>";
    }
    
    ?>
    
</body>
</html>