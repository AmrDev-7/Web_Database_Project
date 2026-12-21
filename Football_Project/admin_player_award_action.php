<?php
// Player Award action file: receives add, edit and delete forms from admin_tabs/player_award.php.
require 'includes/admin_check.php';
require 'config/db.php';

$playerAwardBack = "admin.php?tab=player_award&msg=";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php?tab=player_award");
    exit;
}

$playerAwardAction = "";
if (isset($_POST["action"])) {
    $playerAwardAction = $_POST["action"];
}

$playerAwardId = 0;
if (isset($_POST["id"])) {
    $playerAwardId = (int) $_POST["id"];
}

if ($playerAwardId <= 0) {
    header("Location: " . $playerAwardBack . "invalid");
    exit;
}

try {
    if ($playerAwardAction == "delete") {
        $playerAwardDeleteStmt = $conn->prepare("DELETE FROM Player_Award WHERE Award_ID = ?");
        $playerAwardDeleteStmt->execute([$playerAwardId]);

        header("Location: " . $playerAwardBack . "deleted");
        exit;
    }

    if ($playerAwardAction != "add" && $playerAwardAction != "edit") {
        header("Location: " . $playerAwardBack . "invalid");
        exit;
    }

    $playerAwardName = "";
    $playerAwardType = "";
    if (isset($_POST["name"])) {
        $playerAwardName = test_input($_POST["name"]);
    }
    if (isset($_POST["type"])) {
        $playerAwardType = test_input($_POST["type"]);
    }

    $playerAwardTypeValid = false;
    if ($playerAwardType == "Scoring" || $playerAwardType == "Overall"
        || $playerAwardType == "Playmaking" || $playerAwardType == "Goalkeeping"
        || $playerAwardType == "Young Player") {
        $playerAwardTypeValid = true;
    }

    if ($playerAwardName == "" || !$playerAwardTypeValid) {
        header("Location: " . $playerAwardBack . "invalid");
        exit;
    }

    if ($playerAwardAction == "add") {
        $playerAwardInsertStmt = $conn->prepare(
            "INSERT INTO Player_Award (Award_ID, Award_Name, Award_Type) VALUES (?, ?, ?)"
        );
        $playerAwardInsertStmt->execute([$playerAwardId, $playerAwardName, $playerAwardType]);
        header("Location: " . $playerAwardBack . "added");
        exit;
    }

    $playerAwardUpdateStmt = $conn->prepare(
        "UPDATE Player_Award SET Award_Name = ?, Award_Type = ? WHERE Award_ID = ?"
    );
    $playerAwardUpdateStmt->execute([$playerAwardName, $playerAwardType, $playerAwardId]);
    header("Location: " . $playerAwardBack . "updated");
    exit;

} catch (PDOException $e) {
    $playerAwardErrorText = $e->getMessage();
    if (strpos($playerAwardErrorText, "1062") !== false) {
        header("Location: " . $playerAwardBack . "duplicate");
    } elseif (strpos($playerAwardErrorText, "1451") !== false) {
        header("Location: " . $playerAwardBack . "used");
    } else {
        header("Location: " . $playerAwardBack . "error");
    }
    exit;
}
