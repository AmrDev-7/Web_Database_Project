<?php
require 'includes/auth.php';
require 'config/db.php';

$pages = [
    "HL_Goals" => "Higher_Lower.php",
    "HL_Assists" => "Higher_Lower.php",
    "HL_Value" => "Higher_Lower.php",
    "Guess" => "GuessThePlayer.php",
    "1v1" => "1v1-cards.php"
];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["game_name"]) && isset($pages[$_POST["game_name"]])) {
    $game = $_POST["game_name"];
    $score = (int) $_POST["score"];

    if ($score >= 0) {
        $stmt = $conn->prepare("INSERT INTO Game_Score (User_ID, Game_Name, Score) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $game, $score]);
    }
    header("Location: " . $pages[$game] . "?saved=1");
    exit;
}

header("Location: home.php");
exit;
