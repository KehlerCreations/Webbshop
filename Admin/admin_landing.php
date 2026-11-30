<?php

$conn = mysqli_connect("127.0.0.1", "elliot", "skola1234*", "game_store");

session_start();

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $desc = $_POST["description"];
    $sql = "INSERT INTO games (name, description) VALUES ('$name', '$desc')";
    $conn->query($sql);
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
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT']."/header.php"; ?>

    <div class="split-view">
        <ul>
            <?php
            $result = $conn->query("SELECT * FROM games");
            while($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $id = $row["id"];
                $name = $row["name"];
                echo "<li>$id. $name</li>";
            }
            ?>
        </ul>
        <form method = "POST">
            <input type="text" placeholder="Name" name="name">
            <textarea placeholder="Description" name="description"></textarea>
            <button type="submit">CREATE GAME</button>
        </form>
    </div>
    
</body>
</html>