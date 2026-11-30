<?php

session_start();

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
            <input type="text" placeholder="Name">
            <textarea placeholder="Description"></textarea>
            <button type="submit">CREATE GAME</button>
        </form>
    </div>
    
</body>
</html>