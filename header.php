<?php
session_start(); // Otvaranje sesije

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="stajl/izgled.css">
    <style>
        body {
            background-color: rgb(130, 203, 212);
        }
    </style>
</head>

<body>
    <ul>
        <div class="nosac" style="flex-direction: column; justify-content: center;">
            <div class="meni">
                <li><a href="followers.php">Friends</a></li>
            </div>
            <!-- <div class="meni">
                <button type="button" style="border:0; background-color:transparent">
                    <a href="followers.php">Friends</a>
                </button>
            </div> -->
            <div class="meni">
                <li><a href="change_profile.php">Change Profile</a></li>
            </div>
            <div class="meni">
                <li><a href="change_password.php">Change Password</a></li>
            </div>
            <div class="meni">
                <li><a href="logout.php">Log Out</a></li>
            </div>
            <div class="meni">
                <li><a href="profile.php">Profile</a></li>
            </div>
        </div>

    </ul>
    <div class="nosac">
        <div class="kutija">
            <h1><a href="register.php">Register</a></h1>
        </div>
        <div class="kutija">
            <h1><a href="index.php">Pocetna strana</a></h1>
        </div>
        <div class="kutija">
            <h1><a href="database.php">Unesi tabele</a></h1>
        </div>
    </div>
    <div style="display:flex; justify-content: center;">
        <hr style="height:3px; width:70%; text-align:center; margin:1em 0px; background-color:black; border:0;">
    </div>
    <br>
</body>

</html>