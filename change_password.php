<?php
     require_once "connection.php";
     require_once "header.php";
     require_once "validation.php";

     if(empty($_SESSION["id"])) {
          header("Location: login.php");
     }
     $id = $_SESSION["id"];
     $q = "SELECT * FROM `users` WHERE `id` = $id;";
     $res = $con->query($q);
     $row = $res->fetch_assoc();
     $password = $row["pass"];

     $password_err = $re_password_err = $old_password_err = "*";

     if($_SERVER["REQUEST_METHOD"] == "POST") {
          $validation = true;
          $old_password = $_POST["old_password"];
          $password = $_POST["password"];
          $re_password = $_POST["re_password"];
          $old_password = md5($old_password);
          $q = "SELECT * FROM `users` WHERE `pass` LIKE '$old_password' AND `id` = $id;";
          $res = $con->query($q);
          if($res->num_rows == 0)
          {
               $old_password_err = "Neispravna stara lozinka";
               $validation = false;
          }
          //Validacija za password
          if(password_validation($password)) {
               $password_err = password_validation($password);
               $validation = false;
          }

          //Validacija za retype password
          if(retype_password_validation($re_password, $password)) {
               $re_password_err = retype_password_validation($re_password, $password);
               $validation = false;
          }

          //Ukoliko je sve okej onda treba izvrsiti izmenu u bazi podataka
          if($validation) {
               $password = md5($password);
               $q = "UPDATE `users` SET `pass`='$password' WHERE `id`=$id;";
               $res = $con->query($q);
          }
     }

?>

<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Change profile</title>
     <link rel="stylesheet" href="stajl/izgled.css">
</head>
<body>
     <div class="nosac">
        <form action="#" method="post">
          <p>
               <label for="old_pass">Stara lozinka: </label>
               <input type="password" name="old_password" id="old_pass">
               <span>
                    <?php echo $old_password_err?>
                </span>
          </p>
          <p>
               <label for="pass">Nova lozinka: </label>
               <input type="password" name="password" id="pass">
               <span>
                    <?php echo $password_err?>
                </span>
          </p>
          <p>
               <label for="re_pass">Ponovite novu lozinku: </label>
               <input type="password" name="re_password" id="re_pass">
               <span>
                    <?php echo $re_password_err?>
                </span>
          </p>
          <p>
               <input type="submit" value="Sacuvaj" id="sacuvaj">
               <input type="reset" value="Resetuj">
          </p>
        </form>
    </div>
</body>
</html>