<?php
// Player action file: receives add, edit and delete forms from admin_tabs/player.php.
require 'includes/admin_check.php';
require 'config/db.php';

$playerBack = "admin.php?tab=player&msg=";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php?tab=player");
    exit;
}

$playerAction = "";
if (isset($_POST["action"])) {
    $playerAction = $_POST["action"];
}

$playerId = 0;
if (isset($_POST["id"])) {
    $playerId = (int) $_POST["id"];
}

if ($playerId <= 0) {
    header("Location: " . $playerBack . "invalid");
    exit;
}

try {
    if ($playerAction == "delete") {
        $playerDeleteStmt = $conn->prepare("DELETE FROM Player WHERE Player_ID = ?");
        $playerDeleteStmt->execute([$playerId]);

        header("Location: " . $playerBack . "deleted");
        exit;
    }

    if ($playerAction != "add" && $playerAction != "edit") {
        header("Location: " . $playerBack . "invalid");
        exit;
    }

    $playerFirstName = "";
    $playerLastName = "";
    $playerNationality = "";
    $playerPosition = "";
    $playerDetailedPosition = "";
    $playerBirthDate = "";
    $playerMarketText = "";
    $playerMatchesText = "";
    $playerGoalsText = "";
    $playerAssistsText = "";
    $playerImageUrl = "";
    $playerTeamText = "";
    $playerRatingText = "";

    if (isset($_POST["first_name"])) { $playerFirstName = test_input($_POST["first_name"]); }
    if (isset($_POST["last_name"])) { $playerLastName = test_input($_POST["last_name"]); }
    if (isset($_POST["nationality"])) { $playerNationality = test_input($_POST["nationality"]); }
    if (isset($_POST["position"])) { $playerPosition = test_input($_POST["position"]); }
    if (isset($_POST["detailed_position"])) { $playerDetailedPosition = test_input($_POST["detailed_position"]); }
    if (isset($_POST["birth_date"])) { $playerBirthDate = test_input($_POST["birth_date"]); }
    if (isset($_POST["market_value"])) { $playerMarketText = test_input($_POST["market_value"]); }
    if (isset($_POST["matches"])) { $playerMatchesText = test_input($_POST["matches"]); }
    if (isset($_POST["goals"])) { $playerGoalsText = test_input($_POST["goals"]); }
    if (isset($_POST["assists"])) { $playerAssistsText = test_input($_POST["assists"]); }
    if (isset($_POST["image_url"])) { $playerImageUrl = test_input($_POST["image_url"]); }
    if (isset($_POST["team_id"])) { $playerTeamText = test_input($_POST["team_id"]); }
    if (isset($_POST["overall_rating"])) { $playerRatingText = test_input($_POST["overall_rating"]); }

    $playerPositionMatch = false;
    if ($playerPosition == "Goalkeeper" && $playerDetailedPosition == "GK") { $playerPositionMatch = true; }
    if ($playerPosition == "Defender" && ($playerDetailedPosition == "LB" || $playerDetailedPosition == "CB" || $playerDetailedPosition == "RB")) { $playerPositionMatch = true; }
    if ($playerPosition == "Midfielder" && ($playerDetailedPosition == "CM" || $playerDetailedPosition == "CAM")) { $playerPositionMatch = true; }
    if ($playerPosition == "Forward" && ($playerDetailedPosition == "LW" || $playerDetailedPosition == "ST" || $playerDetailedPosition == "RW")) { $playerPositionMatch = true; }

    $playerIntegersValid = preg_match('/^[0-9]+$/', $playerMatchesText)
        && preg_match('/^[0-9]+$/', $playerGoalsText)
        && preg_match('/^[0-9]+$/', $playerAssistsText)
        && preg_match('/^[0-9]+$/', $playerRatingText);

    $playerMarketValid = true;
    if ($playerMarketText != "") {
        $playerMarketValid = preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $playerMarketText)
            && (float) $playerMarketText <= 9999.99;
    }

    $playerTeamValid = true;
    if ($playerTeamText != "") {
        $playerTeamValid = preg_match('/^[0-9]+$/', $playerTeamText) && (int) $playerTeamText > 0;
    }

    if ($playerFirstName == "" || $playerLastName == "" || $playerNationality == ""
        || !$playerPositionMatch
        || !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $playerBirthDate)
        || !$playerIntegersValid
        || (int) $playerRatingText < 1 || (int) $playerRatingText > 99
        || !$playerMarketValid
        || !$playerTeamValid) {
        header("Location: " . $playerBack . "invalid");
        exit;
    }

    $playerMarketValue = null;
    if ($playerMarketText != "") { $playerMarketValue = $playerMarketText; }

    $playerCurrentTeam = null;
    if ($playerTeamText != "") { $playerCurrentTeam = (int) $playerTeamText; }

    $playerImageValue = null;
    if ($playerImageUrl != "") { $playerImageValue = $playerImageUrl; }

    $playerMatches = (int) $playerMatchesText;
    $playerGoals = (int) $playerGoalsText;
    $playerAssists = (int) $playerAssistsText;
    $playerRating = (int) $playerRatingText;

    if ($playerAction == "add") {
        $playerInsertStmt = $conn->prepare(
            "INSERT INTO Player
            (Player_ID, First_Name, Last_Name, Nationality, Position, Birth_Date, Market_Value,
             Total_Matches_Played, Total_Career_Goals, Total_Career_Assists, Image_URL,
             Current_Team_ID, Overall_Rating, Detailed_Position)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $playerInsertStmt->execute([
            $playerId, $playerFirstName, $playerLastName, $playerNationality,
            $playerPosition, $playerBirthDate, $playerMarketValue, $playerMatches,
            $playerGoals, $playerAssists, $playerImageValue, $playerCurrentTeam,
            $playerRating, $playerDetailedPosition
        ]);
        header("Location: " . $playerBack . "added");
        exit;
    }

    $playerUpdateStmt = $conn->prepare(
        "UPDATE Player SET First_Name = ?, Last_Name = ?, Nationality = ?, Position = ?,
         Birth_Date = ?, Market_Value = ?, Total_Matches_Played = ?, Total_Career_Goals = ?,
         Total_Career_Assists = ?, Image_URL = ?, Current_Team_ID = ?, Overall_Rating = ?,
         Detailed_Position = ? WHERE Player_ID = ?"
    );
    $playerUpdateStmt->execute([
        $playerFirstName, $playerLastName, $playerNationality, $playerPosition,
        $playerBirthDate, $playerMarketValue, $playerMatches, $playerGoals,
        $playerAssists, $playerImageValue, $playerCurrentTeam, $playerRating,
        $playerDetailedPosition, $playerId
    ]);
    header("Location: " . $playerBack . "updated");
    exit;

} catch (PDOException $e) {
    $playerErrorText = $e->getMessage();
    if (strpos($playerErrorText, "1062") !== false) {
        header("Location: " . $playerBack . "duplicate");
    } elseif (strpos($playerErrorText, "1451") !== false) {
        header("Location: " . $playerBack . "used");
    } elseif (strpos($playerErrorText, "1452") !== false) {
        header("Location: " . $playerBack . "invalid");
    } else {
        header("Location: " . $playerBack . "error");
    }
    exit;
}
