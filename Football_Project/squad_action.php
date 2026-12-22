<?php
require 'includes/auth.php';
require 'config/db.php';

// Check the request
if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST["action"])) {
    header("Location: CHOOSEMODBUILD.php");
    exit;
}

$action = $_POST["action"];

// ================= OPEN SQUAD =================
if ($action == "open") {

    if (!isset($_POST["squad_id"]) ||
        !is_string($_POST["squad_id"]) ||
        !preg_match("/^[0-9]+$/", $_POST["squad_id"]) ||
        (int)$_POST["squad_id"] <= 0) {

        header("Location: CHOOSEMODBUILD.php?msg=invalid");
        exit;
    }

    $squad_id = (int)$_POST["squad_id"];

    try {
        $checkSquad = $conn->prepare("
            SELECT Squad_ID
            FROM Saved_Squad
            WHERE Squad_ID = ? AND User_ID = ?
        ");

        $checkSquad->execute(array($squad_id, $user_id));
        $squad = $checkSquad->fetch(PDO::FETCH_ASSOC);

        if ($squad) {
            header("Location: CHOOSEMODBUILD.php?open=" . $squad_id);
            exit;
        }

        header("Location: CHOOSEMODBUILD.php?msg=invalid");
        exit;

    } catch (PDOException $e) {
        header("Location: CHOOSEMODBUILD.php?msg=save_error");
        exit;
    }
}


// ================= RENAME SQUAD =================
if ($action == "rename") {

    if (!isset($_POST["squad_id"], $_POST["squad_name"]) ||
        !is_string($_POST["squad_id"]) ||
        !is_string($_POST["squad_name"]) ||
        !preg_match("/^[0-9]+$/", $_POST["squad_id"]) ||
        (int)$_POST["squad_id"] <= 0) {

        header("Location: CHOOSEMODBUILD.php?msg=invalid");
        exit;
    }

    $squad_id = (int)$_POST["squad_id"];
    $squad_name = test_input($_POST["squad_name"]);

    if ($squad_name == "" || strlen($squad_name) > 30) {
        header("Location: CHOOSEMODBUILD.php?msg=invalid");
        exit;
    }

    try {
        $renameSquad = $conn->prepare("
            UPDATE Saved_Squad
            SET Squad_Name = ?
            WHERE Squad_ID = ? AND User_ID = ?
        ");

        $renameSquad->execute(array(
            $squad_name,
            $squad_id,
            $user_id
        ));

        // Check if the squad belongs to this user
        $checkSquad = $conn->prepare("
            SELECT Squad_ID
            FROM Saved_Squad
            WHERE Squad_ID = ? AND User_ID = ?
        ");

        $checkSquad->execute(array($squad_id, $user_id));
        $squad = $checkSquad->fetch(PDO::FETCH_ASSOC);

        if ($squad) {
            header("Location: CHOOSEMODBUILD.php?msg=renamed");
            exit;
        }

        header("Location: CHOOSEMODBUILD.php?msg=invalid");
        exit;

    } catch (PDOException $e) {
        header("Location: CHOOSEMODBUILD.php?msg=save_error");
        exit;
    }
}


// ================= DELETE SQUAD =================
if ($action == "delete") {

    if (!isset($_POST["squad_id"]) ||
        !is_string($_POST["squad_id"]) ||
        !preg_match("/^[0-9]+$/", $_POST["squad_id"]) ||
        (int)$_POST["squad_id"] <= 0) {

        header("Location: CHOOSEMODBUILD.php?msg=invalid");
        exit;
    }

    $squad_id = (int)$_POST["squad_id"];

    try {
        $deleteSquad = $conn->prepare("
            DELETE FROM Saved_Squad
            WHERE Squad_ID = ? AND User_ID = ?
        ");

        $deleteSquad->execute(array($squad_id, $user_id));

        if ($deleteSquad->rowCount() > 0) {
            header("Location: CHOOSEMODBUILD.php?msg=deleted");
            exit;
        }

        header("Location: CHOOSEMODBUILD.php?msg=invalid");
        exit;

    } catch (PDOException $e) {
        header("Location: CHOOSEMODBUILD.php?msg=save_error");
        exit;
    }
}


// ================= SAVE SQUAD =================
if ($action != "save") {
    header("Location: CHOOSEMODBUILD.php?msg=invalid");
    exit;
}


// Check the submitted data
if (!isset($_POST["squad_name"], $_POST["mode"], $_POST["difficulty"],
            $_POST["team_rating"], $_POST["players"], $_POST["slots"]) ||
    !is_string($_POST["squad_name"]) ||
    !is_string($_POST["mode"]) ||
    !is_string($_POST["difficulty"]) ||
    !is_string($_POST["team_rating"]) ||
    !is_array($_POST["players"]) ||
    !is_array($_POST["slots"])) {

    header("Location: CHOOSEMODBUILD.php?msg=invalid");
    exit;
}

$squad_name = test_input($_POST["squad_name"]);
$mode = $_POST["mode"];
$diff = $_POST["difficulty"];

if ($squad_name == "" || strlen($squad_name) > 30 ||
    ($mode != "normal" && $mode != "mystery") ||
    ($diff != "easy" && $diff != "normal" && $diff != "hard")) {

    header("Location: CHOOSEMODBUILD.php?msg=invalid");
    exit;
}

$players = $_POST["players"];
$slots = $_POST["slots"];

$expected_slots = array(
    "LW", "ST", "RW", "CM", "CAM", "CM",
    "LB", "CB", "CB", "RB", "GK"
);

if (count($players) != 11 || count($slots) != 11) {
    header("Location: CHOOSEMODBUILD.php?msg=invalid");
    exit;
}

$total = 0;
$player_ids = array();

// Initialize the squad ID before the try block
$created_squad_id = 0;

try {

    // Check all 11 players
    for ($i = 0; $i < 11; $i++) {

        if (!isset($players[$i], $slots[$i]) ||
            !is_string($players[$i]) ||
            !is_string($slots[$i]) ||
            !preg_match("/^[0-9]+$/", $players[$i]) ||
            (int)$players[$i] <= 0 ||
            $slots[$i] != $expected_slots[$i]) {

            header("Location: CHOOSEMODBUILD.php?msg=invalid");
            exit;
        }

        $player_ids[$i] = (int)$players[$i];

        // Check that the same player is not repeated
        for ($j = 0; $j < $i; $j++) {
            if ($player_ids[$i] == $player_ids[$j]) {
                header("Location: CHOOSEMODBUILD.php?msg=invalid");
                exit;
            }
        }

        // Check the player's position and rating
        $playerQuery = $conn->prepare("
            SELECT Overall_Rating
            FROM Player
            WHERE Player_ID = ?
            AND Detailed_Position = ?
            AND Overall_Rating IS NOT NULL
        ");

        $playerQuery->execute(array(
            $player_ids[$i],
            $slots[$i]
        ));

        $player = $playerQuery->fetch(PDO::FETCH_ASSOC);

        if (!$player) {
            header("Location: CHOOSEMODBUILD.php?msg=invalid");
            exit;
        }

        $total = $total + (int)$player["Overall_Rating"];
    }


    // Calculate the team rating
    $team_rating = (int)(($total + 5) / 11);

    if (!preg_match("/^[0-9]+$/", $_POST["team_rating"]) ||
        (int)$_POST["team_rating"] != $team_rating) {

        header("Location: CHOOSEMODBUILD.php?msg=invalid");
        exit;
    }


    // Save the squad
    $saveSquad = $conn->prepare("
        INSERT INTO Saved_Squad
        (User_ID, Squad_Name, Mode, Difficulty, Team_Rating)
        VALUES (?, ?, ?, ?, ?)
    ");

    $saveSquad->execute(array(
        $user_id,
        $squad_name,
        $mode,
        $diff,
        $team_rating
    ));

    $created_squad_id = (int)$conn->lastInsertId();


    // Insert the 11 players
    $savePlayer = $conn->prepare("
        INSERT INTO Squad_Player
        (Squad_ID, Player_ID, Slot_Position)
        VALUES (?, ?, ?)
    ");

    for ($i = 0; $i < 11; $i++) {

        $savePlayer->execute(array(
            $created_squad_id,
            $player_ids[$i],
            $slots[$i]
        ));
    }


    // Save the game score
    $saveScore = $conn->prepare("
        INSERT INTO Game_Score
        (User_ID, Game_Name, Score)
        VALUES (?, ?, ?)
    ");

    $saveScore->execute(array(
        $user_id,
        "BuildSquad",
        $team_rating
    ));

    header("Location: CHOOSEMODBUILD.php?msg=saved");
    exit;


} catch (PDOException $e) {

    // Remove the incomplete squad if saving fails
    if ($created_squad_id > 0) {

        try {
            $deleteIncompleteSquad = $conn->prepare("
                DELETE FROM Saved_Squad
                WHERE Squad_ID = ? AND User_ID = ?
            ");

            $deleteIncompleteSquad->execute(array(
                $created_squad_id,
                $user_id
            ));

        } catch (PDOException $cleanupError) {
            // Cleanup failed
        }
    }

    header("Location: CHOOSEMODBUILD.php?msg=save_error");
    exit;
}

?>