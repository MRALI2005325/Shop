<?php
// connect to database
        $conn = mysqli_connect("localhost","root","","dukaan-db");
// check connection
        if(!$conn){
            die("<p>connection failed: ".mysqli_connect_error()."</p>");
        };

?>