<?php
require 'includes/admin_check.php';
require 'config/db.php';

$back = "admin.php?tab=managed&msg=";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php?tab=managed");
    exit;
}

$action = $_POST["action"];
$oldManager = (int) $_POST["old_manager"];
$oldTeam = (int) $_POST["old_team"];
$oldStart = test_input($_POST["old_start"]);

try {
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM Managed WHERE Manager_ID = ? AND Team_ID = ? AND Start_Date = ?");
        $stmt->execute([$oldManager, $oldTeam, $oldStart]);
        header("Location: " . $back . "deleted");
        exit;
    }

    $manager = (int) $_POST["manager"];
    $team = (int) $_POST["team"];
    $start = test_input($_POST["start"]);
    $end = test_input($_POST["end"]);
    $matches = (int) $_POST["matches"];
    $wins = (int) $_POST["wins"];

    if ($manager <= 0 || $team <= 0 || $start == "" || $matches < 0 || $wins < 0 || $wins > $matches
        || ($end != "" && $end <= $start)) {
        header("Location: " . $back . "invalid");
        exit;
    }
    if ($end == "") {
        $end = null;
    }

    if ($action == "add") {
        $stmt = $conn->prepare("INSERT INTO Managed (Manager_ID, Team_ID, Start_Date, End_Date, Matches_Managed, Wins_With_Team) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$manager, $team, $start, $end, $matches, $wins]);
        header("Location: " . $back . "added");
    } else {
        $stmt = $conn->prepare("UPDATE Managed SET Manager_ID = ?, Team_ID = ?, Start_Date = ?, End_Date = ?, Matches_Managed = ?, Wins_With_Team = ? WHERE Manager_ID = ? AND Team_ID = ? AND Start_Date = ?");
        $stmt->execute([$manager, $team, $start, $end, $matches, $wins, $oldManager, $oldTeam, $oldStart]);
        header("Location: " . $back . "updated");
    }
    exit;
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "1062") !== false) {
        header("Location: " . $back . "duplicate");
    } else {
        header("Location: " . $back . "error");
    }
    exit;
}