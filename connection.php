<?php
    $servername="localhost";
    $username="root";
    $password="";
    $db="mreze";
    
    $con = new mysqli($servername, $username, $password, $db);
    if($con->connect_error) {
        die("Doslo je do greske pri konekciji ka bazi! " . $con->connect_error);
    }

?>