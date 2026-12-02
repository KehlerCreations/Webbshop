<?php

$conn = mysqli_connect("127.0.0.1", "elliot", "skola1234*", "game_store");

session_start();

if(!isset($_SESSION["is_admin"]) || !$_SESSION["is_admin"]) {
    header("Location: /index.php");
    exit;
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $desc = $_POST["description"];
    $price = $_POST["price"];

    if($name === "") exit;
    $conn->query("INSERT INTO games (name, description, price) VALUES ('$name', '$desc', '$price')");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/style.css">
    <link rel="stylesheet" href="/Admin/admin.css">
    <script src="admin.js" defer></script>
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT']."/header.php"; ?>

    <div class="split-view">
        <div>
            <ul>
                <?php
                $result = $conn->query("SELECT * FROM games");
                while($row = $result->fetch_assoc()) {
                    $id = $row["id"];
                    $name = $row["name"];
                    echo
                    "<li>
                        <p>$id. $name</p>
                        <form action='remove_game.php' method='POST'>
                            <input value='$id'>
                            <button type='submit' class='remove-game' index='$id'>X</button>
                        </form>
                    </li>";
                }
                ?>
            </ul>
        </div>
        <div>
            <form method="POST">
                <input type="text" placeholder="Name" name="name">
                <input type="text" placeholder="Description" name="description">
                <input type="number" placeholder="Price" name="price" value="0.99">
                <button type="submit">CREATE GAME</button>
            </form>
        </div>
        
    </div>
    
</body>
</html>