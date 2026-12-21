<?php

ini_set('display_errors', '1');
error_reporting(E_ALL);

$conn = mysqli_connect("127.0.0.1", "elliot", "skola1234*", "game_store");

session_start();

if(!isset($_SESSION["is_admin"]) || !$_SESSION["is_admin"]) {
    header("Location: /index.php");
    exit;
}

SaveGameInDatabase();

function SaveGameInDatabase() {
    global $conn;

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $desc = $_POST["description"];
        $price = $_POST["price"];
    
        $thumbnailURL = SaveThumbnail();
        if($thumbnailURL === "") return;
        if($name === "") return;
        $conn->query("INSERT INTO games (name, description, price, thumbnail_url) VALUES ('$name', '$desc', '$price', '$thumbnailURL')");
    }
}

function SaveThumbnail() : string {

    $image = $_FILES["thumbnail"];
    
    $name = $image["name"];
    $tmpName = $image["tmp_name"];
    $size = $image["size"];
    $error = $image["error"];

    echo $name."\n";
    echo $tmpName."\n";
    echo $size."\n";
    echo $error;

    $rootDir = $_SERVER['DOCUMENT_ROOT'];
    $targetDir = "$rootDir/uploads/"; // = "/var/www/html/uploads/"
    if($error !== UPLOAD_ERR_OK) {
        echo "File upload failed.";
        return "";
        }
        
        $check = getimagesize($tmpName);
        if(!$check) {
            echo "Only images are allowed.";
            return "";
        }
            
        if($size > 1024 * 1024) {
            echo "File is too large.";
            return "";
        }
                
    $targetFile = $targetDir . basename($name); // = "/var/www/html/uploads/image.jpg"
    $successfulMove = move_uploaded_file($tmpName, $targetFile);
    if(!$successfulMove) {
        echo "Failed to save image.";
        return "";
    }

    return "/uploads/" . basename($name);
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
            <ul class="game-list">
                <?php
                $result = $conn->query("SELECT * FROM games");
                while($row = $result->fetch_assoc()) {
                    $id = $row["id"];
                    $name = $row["name"];
                    echo
                    "<li>
                        <p>$name</p>
                        <button class='remove-game' index='$id'>×</button>
                    </li>";
                }
                ?>
            </ul>
        </div>
        <div>
            <form method="POST" enctype="multipart/form-data" class="new-game-form">
                <input type="text" placeholder="Name" name="name" required>
                <input type="text" placeholder="Description" name="description">
                <input type="number" placeholder="Price" name="price" value="0.99" required>
                <input type="file" name="thumbnail" required>
                <button type="submit">CREATE GAME</button>
            </form>
        </div>
        
    </div>
    
</body>
</html>