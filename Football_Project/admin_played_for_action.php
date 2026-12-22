<?php
// ============================================================
// Admin action: PLAYED FOR  (Kareem)
// Receives the forms of admin_tabs/played_for.php (action="admin_played_for_action.php", method="post"),
// does INSERT / UPDATE / DELETE on Played_For, then goes back with a message code:
//     admin.php?tab=played_for&msg=added | updated | deleted | invalid | dates | duplicate | error
// The PRIMARY KEY has 3 columns (Player_ID, Team_ID, Start_Date): every row is found with all 3.
// ============================================================
require 'includes/admin_check.php';   // only admins
require 'config/db.php';

$back = "admin.php?tab=played_for&msg=";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php?tab=played_for");
    exit;
}

$action = $_POST["action"];

// the 3 columns of the primary key
$playerID = (int) $_POST["player_id"];
$teamID = (int) $_POST["team_id"];
$startDate = test_input($_POST["start_date"]);

try {
    // ---------- DELETE ----------
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM Played_For WHERE Player_ID = ? AND Team_ID = ? AND Start_Date = ?");
        $stmt->execute([$playerID, $teamID, $startDate]);
        header("Location: " . $back . "deleted");
        exit;
    }

    // ---------- read and check the form (add / edit) ----------
    $endDate = test_input($_POST["end_date"]);
    $matches = (int) $_POST["matches_played_with_team"];
    $goals = (int) $_POST["goals_with_team"];
    $assists = (int) $_POST["assists_with_team"];

    if ($playerID <= 0 || $teamID <= 0 || $startDate == "" || $matches < 0 || $goals < 0 || $assists < 0) {
        header("Location: " . $back . "invalid");
        exit;
    }

    // End Date is optional: empty = the player is still at the club -> NULL
    if ($endDate == "") {
        $endDate = null;
    } elseif ($endDate <= $startDate) {
        // same rule as the CHECK in the database: End_Date must be after Start_Date
        header("Location: " . $back . "dates");
        exit;
    }

    // ---------- UPDATE ----------
    // the key (player, team, start date) is not changed; it only finds the row
    if ($action == "edit") {
        $stmt = $conn->prepare("UPDATE Played_For
                                SET End_Date = ?, Matches_Played_With_Team = ?, Goals_With_Team = ?, Assists_With_Team = ?
                                WHERE Player_ID = ? AND Team_ID = ? AND Start_Date = ?");
        $stmt->execute([$endDate, $matches, $goals, $assists, $playerID, $teamID, $startDate]);
        header("Location: " . $back . "updated");
        exit;
    }

    // ---------- INSERT ----------
    $stmt = $conn->prepare("INSERT INTO Played_For
                            (Player_ID, Team_ID, Start_Date, End_Date, Matches_Played_With_Team, Goals_With_Team, Assists_With_Team)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$playerID, $teamID, $startDate, $endDate, $matches, $goals, $assists]);
    header("Location: " . $back . "added");
    exit;
} catch (PDOException $e) {
    // 1062 = this player already has a row for this team with this start date (the 3-column key)
    if (strpos($e->getMessage(), "1062") !== false) {
        header("Location: " . $back . "duplicate");
    } else {
        header("Location: " . $back . "error");
    }
    exit;
}
