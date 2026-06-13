<?php

     // Header koristimo za otvaranje sesije (session_start();) da ne bisto otvarali svaki put
     require_once "header.php";
     require_once "connection.php";

     if(empty($_SESSION["id"])) {
          header("Location: login.php");
     }
     
     $id_ulogovanog = $_SESSION["id"]; // id iz `users` tabelice

     // Da li u GET postoji nesto - da li je nesto prosledjeno kroz URL
     if(!empty($_GET["zaprati"])) {
          // Uglavnom korisnik treba da zaprati id korisnika koji je dobio kroz URL tj. GET
          // Dakle treba izvrsiti upis u tabelicu followers
          
          $id_korisnika = $_GET["zaprati"]; // Ovo je id korisnika koji smo prosledili kroz URL

          $q = "SELECT * FROM `followers` WHERE `sender_id` = $id_ulogovanog AND `receiver_id` = $id_korisnika;";
          $res = $con->query($q);
          if($res->num_rows == 0) {
               $q = "INSERT INTO `followers`(`sender_id`, `receiver_id`) VALUES ('$id_ulogovanog','$id_korisnika')";
               $con->query($q);
               echo "<h1> $_GET[zaprati] </h1>";
          }
          
     } else if (!empty($_GET["otprati"])) {
          // Ulogovani korisnik treba da optrati id korisnika koj je dobio kroz URL tj. GET
          // Dakle treba izvrsiti delete u tabelicu followers 
          
          $id_korisnika = $_GET["otprati"];
          $q = "DELETE FROM `followers` WHERE sender_id = $id_ulogovanog AND receiver_id = $id_korisnika;";
          $res = $con->query($q);
          echo "<h1> $_GET[otprati] </h1>";
     }

     $q2 = "SELECT CONCAT(p.name, ' ', p.surname) AS `fullname`,`u`.`username` AS `username`, u.id AS `id_drugog`
          FROM `profiles` AS `p`
          INNER JOIN `users` AS `u`
          ON u.id = p.user_id
          WHERE u.id != $id_ulogovanog;";
     $res = $con->query($q2);
     // ime i prezime, username, treca kolona neka pise tekst "Zaprati korisnika"

     $q = "SELECT * FROM `users` AS `u` WHERE `u`.`id` = $id_ulogovanog;";
     $res2 = $con->query($q);
     $row2 = $res2->fetch_assoc();
     echo "<div style='margin:0 20px'>";
     $q = "SELECT * FROM `followers` AS `f` WHERE f.sender_id = $id_ulogovanog;";
     $res3 = $con->query($q);
     $q = "SELECT * FROM `followers` AS `f` WHERE f.receiver_id = $id_ulogovanog;";
     $res4 = $con->query($q);
     
     echo "<h1 style='font-size: 40px; text-align: left; margin: 20px'>Zdravo $row2[username] <h1>";
     echo "<p style='text-align:left;'> Followers: $res4->num_rows Following: $res3->num_rows </p>";
     if($res->num_rows == 0) {
          echo "<h3> Nema korisnika u bazi podataka </h3>";
     } else {
          echo "<table> 
               <tr> 
                    <th> Ime i prezime </th>
                    <th> Korisnicko ime </th>
                    <th> Akcija </th> 
               </tr>";
               
          foreach($res as $row) {
               $id_drugog = $row["id_drugog"];
               $q = "SELECT * FROM `followers` AS `f` WHERE f.sender_id = $id_drugog AND f.receiver_id = $id_ulogovanog;";
               $res3 = $con->query($q);
               if($res3->num_rows > 0) {
                    echo "<tr>
                         <td> 
                              <span style='text-decoration: underline;'>
                                   <a href='profile.php?id_domacina=$row[id_drugog]'> 
                                        $row[fullname] 
                                   </a>
                              </span> 
                         </td>
                         <td> $row[username] </td>";
               }
               else {
                    echo "<tr>
                         <td><a href='profile.php?id_domacina=$row[id_drugog]'> $row[fullname] </a></td>
                         <td> $row[username] </td>";
               }

               $q = "SELECT * FROM `followers` AS `f`
               WHERE $id_drugog = f.receiver_id AND $id_ulogovanog = f.sender_id;";
               $natpis = "";
               $res2 = $con->query($q);

               if($res2->num_rows > 0) {
                    $natpis = "Otprati";
                    echo "<td><a href='followers.php?otprati=$id_drugog'>$natpis</a></td>";
               } else {
                    $q2 = "SELECT * FROM `followers` AS `f`
                    WHERE $id_ulogovanog = f.receiver_id AND $id_drugog = f.sender_id;";
                    $res2 = $con->query($q2);

                    if($res2->num_rows > 0) {
                         $natpis = "Uzvrati pracenje";
                    } else {
                         $natpis = "Zaprati";
                    }
                    echo "<td><a href='followers.php?zaprati=$id_drugog'>$natpis</a></td>";
               }
               echo "<tr>";
          }
          echo "</table> <br> </div>";
     }
?>


<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Followers</title>
     <link rel="stylesheet" href="stajl/izgled.css">
</head>
<body>
     <div class="nosac">
        <div class="kutija">
            <h1><a href="header.php">Header</a></h1>
        </div>
        <div class="kutija">
            <h1><a href="register.php">Register</a></h1>
        </div>
        <div class="kutija">
            <h1><a href="database.php">Unesi tabele</a></h1>
        </div>
    </div>
</body>
</html>