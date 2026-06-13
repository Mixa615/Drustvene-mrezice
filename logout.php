<?php
     session_start();
     // Ako sesija nije prazna, treba je obrisati
     if(isset($_SESSION["id"])) {
          session_unset(); // Sesija je kao array (asocijativni niz), pa brisem podatke iz nje
          session_destroy(); // Prekine sesiju
     }
     header("Location: login.php");

?>