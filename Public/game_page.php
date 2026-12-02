<?php

$conn = mysqli_connect("127.0.0.1", "elliot", "skola1234*", "game_store");
session_start();

$gameName = "";
$gameDesc = "";
$gamePrice = "";
$gameIsOwned = false;

$gameId = $_GET["game_id"];
$sql = "SELECT name, description, price FROM games WHERE id='$gameId'";
$result = $conn->query($sql);
if($result->num_rows > 0) {
    $data = $result->fetch_assoc();
    $gameName = $data["name"];
    $gameDesc = $data["description"];
    $gamePrice = $data["price"];
} else {
    $gameName = "Game not found";
}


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

    <section>
        <main>
            <h1><?php echo $gameName?></h1>
            <img src="" alt="">

            <div id="purchase-box">
                <form method="POST">
                    <button type="submit">PURCHASE</button>
                </form>
                <p><?php echo $gamePrice?></p>
            </div>
        </main>
        <aside>
            <p><?php echo $gameDesc?></p>
        </aside>
    </section>
</body>
</html>