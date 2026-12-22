<?php
require 'includes/admin_check.php';
require 'config/db.php';

$back = "admin.php?tab=played_for&msg=";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php?tab=played_for");
    exit;
}

$action = $_POST["action"];

$playerID = (int) $_POST["player_id"];
$teamID = (int) $_POST["team_id"];
$startDate = test_input($_POST["start_date"]);

try {
    // DELETE
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM Played_For WHERE Player_ID = ? AND Team_ID = ? AND Start_Date = ?");
        $stmt->execute([$playerID, $teamID, $startDate]);
        header("Location: " . $back . "deleted");
        exit;
    }

    $endDate = test_input($_POST["end_date"]);
    $matches = (int) $_POST["matches_played_with_team"];
    $goals = (int) $_POST["goals_with_team"];
    $assists = (int) $_POST["assists_with_team"];

    if ($playerID <= 0 || $teamID <= 0 || $startDate == "" || $matches < 0 || $goals < 0 || $assists < 0) {
        header("Location: " . $back . "invalid");
        exit;
    }

    if ($endDate == "") {
        $endDate = null;
    } elseif ($endDate <= $startDate) {
        header("Location: " . $back . "dates");
        exit;
    }

    // UPDATE
    if ($action == "edit") {
        $stmt = $conn->prepare("UPDATE Played_For
                                SET End_Date = ?, Matches_Played_With_Team = ?, Goals_With_Team = ?, Assists_With_Team = ?
                                WHERE Player_ID = ? AND Team_ID = ? AND Start_Date = ?");
        $stmt->execute([$endDate, $matches, $goals, $assists, $playerID, $teamID, $startDate]);
        header("Location: " . $back . "updated");
        exit;
    }

    // INSERT
    $stmt = $conn->prepare("INSERT INTO Played_For
                            (Player_ID, Team_ID, Start_Date, End_Date, Matches_Played_With_Team, Goals_With_Team, Assists_With_Team)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$playerID, $teamID, $startDate, $endDate, $matches, $goals, $assists]);
    header("Location: " . $back . "added");
    exit;
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "1062") !== false) {
        header("Location: " . $back . "duplicate");
    } else {
        header("Location: " . $back . "error");
    }
    exit;
}
