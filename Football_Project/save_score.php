<?php
// Receives a finished game's score from a normal HTML form (method="post") and saves it in Game_Score.
// The form sends: game_name (HL_Goals, HL_Assists, HL_Value, Guess, 1v1) and score.
require 'includes/auth.php';
require 'config/db.php';

// which page each game goes back to after saving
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

// anything else (opened directly, unknown game) -> home page
header("Location: home.php");
exit;
