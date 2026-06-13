<?php

    require_once "connection.php";

    $q = "CREATE TABLE IF NOT EXISTS users (
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            pass VARCHAR(255) NOT NULL
            )ENGINE=InnoDB;";
    
    $con->query($q);

    $q2 = "CREATE TABLE IF NOT EXISTS profiles (
            `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(50) NOT NULL,
            `surname` VARCHAR(50) NOT NULL,
            `gender` CHAR(1),
            `dob` DATE,
            `user_id` INT NOT NULL,
            CONSTRAINT fk_user_id
            FOREIGN KEY(user_id)
            REFERENCES users(id)
            ON UPDATE CASCADE ON DELETE RESTRICT
            )ENGINE=InnoDB;";
    
    $con->query($q2);

    $q3 = "CREATE TABLE IF NOT EXISTS followers (
            `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `sender_id` INT NOT NULL,
            `receiver_id` INT NOT NULL,
            CONSTRAINT fk_sender_id
            FOREIGN KEY(sender_id)
            REFERENCES users(id)
            ON UPDATE CASCADE ON DELETE RESTRICT,
            CONSTRAINT fk_receiver_id
            FOREIGN KEY(receiver_id)
            REFERENCES users(id)
            ON UPDATE CASCADE ON DELETE RESTRICT
            )ENGINE=InnoDB;";

    $con->query($q3);


?>