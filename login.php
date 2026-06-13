<?php
     require_once "header.php";
     require_once "connection.php";

     $korisnik_err = "*";
     $lozinka_err = "*";

     if($_SERVER["REQUEST_METHOD"] == "POST") {
          $korisnicko_ime = $_POST["korisnicko_ime"];
          $lozinka = $_POST["lozinka"];
          $validation = true;
          if(empty($korisnicko_ime)) {
               $korisnik_err = "Niste uneli korisnicko ime";
               $validation = false;
          }
          if(empty($lozinka)) {
               $lozinka_err = "Niste uneli lozinku";
               $validation = false;
          }
          if($validation) {
               $lozinka = md5($lozinka);
               $q = "SELECT * FROM `users` WHERE `username` LIKE '$korisnicko_ime';";
               $res = $con->query($q);

               if($res->num_rows > 0) {
                    $q2 = "SELECT * FROM `users` WHERE `username` LIKE '$korisnicko_ime' AND `pass` LIKE '$lozinka';";
                    $res = $con->query($q2);
                    if($res->num_rows > 0) {
                         $row = $res->fetch_assoc();
                         $_SESSION["id"] = $row["id"];
                         header('Location:followers.php');
                    }
                    else {
                         $lozinka_err = "Uneli ste netacnu lozinku";
                    }
               }
               else {
                    $korisnik_err = "Uneseno korisnicko ime ne postoji u bazi";
               }
          }
     }
?>


<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Login</title>
     <link rel="stylesheet" href="stajl/izgled.css">
</head>
<body>
     <form action="#" method="post">
          <p>
               <label for="ime">Korisnicko ime: </label>
               <input type="text" name="korisnicko_ime" id="ime">
               <span>
                    <?php echo $korisnik_err ?>
               </span>
          </p>
          <p>
               <label for="loz">Lozinka: </label>
               <input type="password" name="lozinka" id="loz">
               <span>
                    <?php echo $lozinka_err?>
               </span>
          </p>
          <p>
               <input type="submit" value="Logovanje">
          </p>
          
     </form>
</body>
</html>