<?php include "sidebar.php"; ?>
<?php include "db_connect.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="product.css">
</head>
<body>
    <br><br><br>
    <div id="dd">
        <h2>Product Form</h2>
        <form method="POST">
    <input type="text" name="name" placeholder="Name" required> <br>
    <input type="number" name="store" placeholder="Store" required> <br>
    <input type="text" name="price" placeholder="Price" required> <br>
    <input type="submit" name="submit" value="Save"> <br> <br>
    </form>
    </div>

    <?php
    
    if(isset($_POST['submit'])) {
        
        
        // get data from form inputs
        $name = $_POST['name'];
        $store = $_POST['store'];
        $price = $_POST['price'];

        // Sql query
        $sql = "INSERT INTO product(name, Stored_Product, Price) VALUES ('$name','$store', '$price')";

        // Run the query
        if (mysqli_query($conn, $sql)){
            echo "<p style='background-color: green; text-align: center; margin-left: 750px; width: 200px;'> Data Inserted Successfully</p>";
        }
        else{
            echo "<p style='color: red;'> Error: " .mysli_error($conn)."</p>";
        }
        mysqli_close($conn);

        echo "<h1 style='text-align: center; margin-left:165px;'>INFORMATION</h1>";
        echo "<div style='margin-top:25px; margin-left:740px; border: 2px solid black; border-radius: 10px; background: linear-gradient(90deg, #4c4cff, #6e6eb5); width: 200px;'> <br>";
        echo "NAME: ".$name."<br> <br>";
        echo "Stored Product: ".$store."<br> <br>";
        echo "PRICE: ".$price."<br> <br>";
        echo "</div>";
    }
    
    ?>
</body>
</html>