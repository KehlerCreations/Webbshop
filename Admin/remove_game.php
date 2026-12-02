<?php

$conn = mysqli_connect("127.0.0.1", "elliot", "skola1234*", "game_store");
session_start();

header("Content-Type: application/json");

$rawData = file_get_contents("php://input");
$data = json_decode($rawData, true);
$id = $data["id"];

$sql = "DELETE FROM games WHERE id='$id'";
$conn->query($sql);

?>