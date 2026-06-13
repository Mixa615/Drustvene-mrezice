<?php
    require_once "connection.php";
    require_once "header.php";
    require_once "validation.php";

    if(empty($_SESSION["id"])) {
        header("Location: login.php");
    }
    $id = $_SESSION["id"];
    $q = "SELECT * FROM `profiles` WHERE `user_id` = $id;";
    $res = $con->query($q);
    $row = $res->fetch_assoc();

    $name = $row["name"];
    $surname = $row["surname"];
    $gender = $row["gender"];
    $dob = $row["dob"];

    $name_err = $surname_err = $dob_err = "*";

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $validation = true;
        $name = $_POST["name"];
        $surname = $_POST["surname"];
        $gender = $_POST["gender"];
        $dob = $_POST["dob"];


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

        //Ukoliko je sve okej onda treba izvrsiti unos u bazi podataka
        if($validation) {
            $q = "UPDATE `profiles` SET `name`='$name',`surname`='$surname',`gender`='$gender',`dob`='$dob' WHERE `user_id`='$id';";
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
                <label for="name">Ime: </label>
                <input type="text" name="name" id="name" value="<?php echo $name ?>">
                <span>
                    <?php echo $name_err?>
                </span>
            </p>
            <p>
                <label for="surname">Prezime: </label>
                <input type="text" name="surname" id="surname" value="<?php echo $surname ?>">
                <span>
                    <?php echo $surname_err?>
                </span>
            </p>
            <p>
                <label for="gender">Pol: </label>
                <input type="radio" name="gender" id="gender" value="m" <?php if($gender == "m") {echo "checked";}?> >Muski
                <input type="radio" name="gender" id="gender" value="f" <?php if($gender == "f") {echo "checked";}?> >Zenski
                <input type="radio" name="gender" id="gender" value="o" <?php if($gender == "o") {echo "checked";}?> >Nepoznat
            </p>
            <p>
                <label for="date">Datum rodjenja: </label>
                <input type="date" name="dob" id="date" value="<?php echo $dob ?>">
                <span>
                    <?php echo $dob_err?>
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