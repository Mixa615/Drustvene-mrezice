<?php
    require_once "header.php";
    require_once "connection.php";
    
    if(!isset($_SESSION["id"])) {
        header("Location:login.php");
    }

    $id_ulogovanog = $_SESSION["id"];

    if(!isset($_GET["id_domacina"])) {
        $id_domacina = $id_ulogovanog;
    }
    else {
        $id_domacina = $_GET["id_domacina"];
    }
    

    $ime = $prezime = $korisnicko_ime = $datum_rodjenja = $pol = "";

    $q = "SELECT u.`id`, `name`, `surname`, `gender`, `dob`, u.username 
    FROM `profiles` AS `p` 
    INNER JOIN `users` AS `u` ON u.id = p.user_id 
    WHERE u.`id` = '$id_domacina';";
    $res = $con->query($q);
    $row = $res->fetch_assoc();

    $da_li_se_prate=false;
    $boja="";
    if($row["gender"] == 'm') {
        $boja = "blue";
    }
    else if($row["gender"] == 'f') {
        $boja = "pink";
    }
    else {
        $boja = "purple";
    }
    
    if($id_domacina == $id_ulogovanog) {
        $boja = "black";
        $da_li_se_prate =true;
    }
    else {
        $q1 = "SELECT COUNT(*) 
        FROM `followers` AS `f`
        WHERE (f.sender_id = $id_domacina AND f.receiver_id = $id_ulogovanog)
        OR (f.sender_id = $id_ulogovanog AND f.receiver_id = $id_domacina);";
        $res1 = $con->query($q1);
        $row1 = $res1->fetch_assoc();
        if($row1["COUNT(*)"] > 1) {
            $da_li_se_prate = true;
        }
    }
    echo "<table border=1>
                <tr>
                    <td>Ime:</td>
                    <td style='color:$boja'>$row[name]</td>
                </tr>
                <tr>
                    <td>Prezime:</td>
                    <td style='color:$boja'>$row[surname]</td>
                </tr>
                <tr>
                    <td>Korisnicko ime:</td>
                    <td style='color:$boja'>$row[username]</td>
                </tr>";
    if($da_li_se_prate) {
        echo "<tr>
                    <td>Datum rodjenja:</td>
                    <td style='color:$boja'>$row[dob]</td>
                </tr>
                <tr>
                    <td>Pol:</td>
                    <td style='color:$boja'>$row[gender]</td>
                </tr>
                </table>";
    }
    else {
        echo "</table>";
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="stajl/izgled.css">
</head>
<body>
    
</body>
</html>