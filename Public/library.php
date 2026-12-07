<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$conn = mysqli_connect("127.0.0.1", "elliot", "skola1234*", "game_store");

session_start();
$userId = $_SESSION["user_id"];
//$sql = "SELECT game_id FROM owned_games WHERE user_id = $userId";
//$ownedGameIds = $conn->query($sql);

$sql = "SELECT * FROM games WHERE id IN (SELECT game_id FROM owned_games WHERE user_id = $userId)";
$ownedGames = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT']."/header.php"; ?>

    <ul>
        <?php while($row = $ownedGames->fetch_assoc()): ?>
            <li><?php echo $row["name"]; ?></li>
        <?php endwhile; ?>
    </ul>
    
</body>
</html>

