<?php
    session_start();  
    if(isset($_SESSION["id"])) {
        session_unset(); // Sesija je kao array (asocijativni niz), pa brisem podatke iz nje
        session_destroy(); // Prekine sesiju
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drustvena mrezica</title>
    <link rel="stylesheet" href="stajl/izgled.css">
</head>
<body>
    <div class="nosac">
        <h3 style="font-size: 80px;">
            Drustvena mrezica
        </h3>
    </div>
    <div class="nosac">
        <div class="kutija">
            <h1><a href="register.php">Register</a></h1>
        </div>
        <div class="kutija">
            <h1><a href="login.php">Login</a></h1>
        </div>
    </div>
</body>
</html>