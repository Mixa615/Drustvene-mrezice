<?php

    require_once "connection.php";
    require_once "validation.php";

    $name_err = $surname_err = $dob_err = $user_err = $password_err = $re_password_err = "*";
    $validation = true;

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $surname = $_POST["surname"];
        $gender = $_POST["gender"];
        $dob = $_POST["dob"];
        $username = $_POST["username"];
        $password = $_POST["password"];
        $re_password = $_POST["re_password"];

        echo "<p> Ime: $name <br>
         Prezime: $surname <br>
          Pol: $gender <br>
           Datum rodjenja: $dob <br>
            Korisnicko ime: $username <br>
             Lozinka: $password <br>
              Ponovljena lozinka: $re_password </p>";

        //validacija za name
        if(text_validation($name)) {
            $name_err = text_validation($name);
            $validation = false;
        }

        //Validacija za surname
        if(text_validation($surname)) {
            $surname_err = text_validation($surname);
            $validation = false;
        }

        //Validacija za date
        if(date_validation($dob)) {
            $dob_err = date_validation($dob);
            $validation = false;
        }

        //Validacija za username
        if(username_validation($con, $username)) {
            $user_err = username_validation($con, $username);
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

        //Ukoliko je sve okej onda treba izvrsiti unos u bazi podataka
        if($validation) {
            // 1. Unosimo u tabelu `users`
            $sh_password = md5($password);
            $q = "INSERT INTO `users` (`username`, `pass`) 
                    VALUES ('$username', '$sh_password');";
            $res = $con->query($q);
            //var_dump($res);

            // 2. Unosimo u tabelu `profiles`
            $q1 = "SELECT `id` FROM `users` WHERE `username` LIKE '$username' AND `pass` LIKE '$sh_password';";
            $res = $con->query($q1); // selektuje redove SELECT upitom (jer je username jedinstven i bice jedan red)
            $row = $res->fetch_assoc(); // pokupimo podatke selektovanog reda
            $id = $row["id"]; // pristupimo id podatku
            $q = "INSERT INTO `profiles` (`name`, `surname`, `gender`, `dob`, `user_id`)
                    VALUES ('$name', '$surname', '$gender', '$dob', '$id');";
            $con->query($q);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="stajl/izgled.css">
</head>

<body>
    <div class="nosac">
        <form action="#" method="post">
            <p>
                <label for="name">Ime: </label>
                <input type="text" name="name" id="name">
                <span>
                    <?php echo $name_err; ?>
                </span>
            </p>
            <p>
                <label for="surname">Prezime: </label>
                <input type="text" name="surname" id="surname">
                <span>
                    <?php echo $surname_err; ?>
                </span>
            </p>
            <p>
                <label for="gender">Pol: </label>
                <input type="radio" name="gender" id="gender" value="m">Muski
                <input type="radio" name="gender" id="gender" value="f">Zenski
                <input type="radio" name="gender" id="gender" value="o" checked>Nepoznat
            </p>
            <p>
                <label for="date">Datum rodjenja: </label>
                <input type="date" name="dob" id="date">
                <span>
                    <?php echo $dob_err; ?>
                </span>
            </p>
            <p>
                <label for="username">Username: </label>
                <input type="text" name="username" id="username">
                <span>
                    <?php echo $user_err; ?>
                </span>
            </p>
            <p>
                <label for="pass">Lozinka: </label>
                <input type="password" name="password" id="pass">
                <span>
                    <?php echo $password_err; ?>
                </span>
            </p>
            <p>
                <label for="re_pass">Ponovite Lozinku: </label>
                <input type="password" name="re_password" id="re_pass">
                <span>
                    <?php echo $re_password_err; ?>
                </span>
            </p>
            <p>
                <input type="submit" value="Sacuvaj" id="sacuvaj">
                <input type="reset" value="Resetuj">
            </p>
        </form>
    </div>

    <div class="nosac">
        <div class="kutija">
            <h1><a href="header.php">Header</a></h1>
        </div>
        <div class="kutija">
            <h1><a href="database.php">Unesi tabele</a></h1>
        </div>
    </div>

</body>

</html>