<?php
    function text_validation($text) {
        if(empty($text)) {
            return "Niste uneli tekst";
        }
        else if(!ctype_alpha($text)) {
            return "Tekst mora sadrzati samo slova i praznine";
        }
        else if(strlen($text) > 50) {
            return "Tekst ne sme biti duzi od 50 karaktera";
        }
        else {
            return false;
        }
    }

    function date_validation($date) {
        $year = (int)substr($date, 0, 4); // indeks karaktera u stringu [0, 4)
        $date_now = date("Y-m-d");
        $year_now = (int)substr($date_now, 0, 4);
        if(empty($date)) {
            return "Unesite datum!";
        }
        else if($year < 1900) {
            return "Godina mora biti veca od 1900";
        }
        else if($year > $year_now) {
            return "Unesite validnu godinu!";
        }
        else {
            return false;
        }
    }

    function username_validation($con, $user) {
        $q = "SELECT * FROM `users` WHERE `username` LIKE '$user';";
        $res = $con->query($q);
        //var_dump($res);
        if($res->num_rows > 0) {
            return "Vec postoji uneti username";
        }
        else if(empty($user)) {
            return "Niste uneli korisnicko ime";
        }
        else if(str_replace(" ", "", $user) != $user) {
            // Sve praznine, zameniti praznim stringom u varijabli $user
            return "Username ne sme sadrzati praznine";
        }
        else if(strlen($user) < 5 || strlen($user) > 50) {
            return "Username mora biti izmedju 5 i 50 karaktera";
        }
        return false;
    }

    function password_validation($pass) {
        if(empty($pass)) {
            return "Lozinka ne sme biti prazna!";
        }
        else if(str_replace(" ", "",$pass) != $pass) {
            return "Lozinka ne sme sadrzati praznine!";
        }
        else if(strlen($pass) < 5 || strlen($pass) > 25) {
            return "Lozinka mora biti izmedju 5 i 25 karaktera!";
        }
        return false;
    }

    function retype_password_validation($re_pass, $pass) {
        if($re_pass != $pass) {
            return "Ponovljena lozinka se razlikuje od originalne!";
        }
        return false;
    }
?>