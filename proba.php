<?php

    require_once "connection.php";

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $surname = $_POST["surname"];
        $gender = $_POST["gender"];
        $dob = $_POST["dob"];
        $username = $_POST["username"];
        $password = $_POST["password"];
        $re_password = $_POST["re_password"];

        echo "<p> Ime: $name <br> Prezime: $surname <br> Pol: $gender <br> Datum rodjenja: $dob <br> Korisnicko ime: $username <br> Lozinka: $password <br> Ponovljena lozinka: $re_password </p>";
    }
?>