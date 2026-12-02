<?php

//include("connect_database.php");

session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Store</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <?php include "header.php";
    if(isset($_SESSION["logged_in"]) && $_SESSION["logged_in"]) {
        echo "Welcome ".$_SESSION["username"];
    }
    
    ?>
</body>
</html>