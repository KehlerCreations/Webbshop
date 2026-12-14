<?php

$conn = mysqli_connect("127.0.0.1", "elliot", "skola1234*", "game_store");

session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/style.css">
    <link rel="stylesheet" href="/Public/store.css">
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT']."/header.php"; ?>
    
    <ul class="game-list">
        <?php
        $result = $conn->query("SELECT * FROM games");
        while($row = $result->fetch_assoc()) {
            $gameId = $row["id"];
            $name = $row["name"];
            $desc = $row["description"];
            $price = $row["price"];
            $thumbnailURL = $row["thumbnail_url"];
            echo
            "<li class='game-item'>
                <a class='game-link' href='/Public/game_page.php?game_id=$gameId'>
                    <img src='$thumbnailURL' class='game-thumbnail'>
                    <div class='game-text-container'>
                        <h3 class='game-name'>$name</h3>
                        <p class='game-price'>$$price</p>
                    </div>
                </a>
            </li>";
        }
        ?>
    </ul>
</body>
</html>