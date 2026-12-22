<?php
// ============================================================
// Admin action: WINS_TROPHY  (Martinous)
// Receives the forms of admin_tabs/wins_trophy.php, does INSERT / UPDATE / DELETE on Wins_Trophy,
// then goes back:  admin.php?tab=wins_trophy&msg=added | updated | deleted | invalid | duplicate | error
// PRIMARY KEY = (Team_ID, Trophy_ID): every row is found with both.
// Deleting a win also deletes its years in Wins_Trophy_Years (ON DELETE CASCADE in the database).
// ============================================================
require 'includes/admin_check.php';   // only admins
require 'config/db.php';

$back = "admin.php?tab=wins_trophy&msg=";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php?tab=wins_trophy");
    exit;
}

$action = $_POST["action"];
$teamId = (int) $_POST["team_id"];
$trophyId = (int) $_POST["trophy_id"];

try {
    // ---------- DELETE ----------
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM Wins_Trophy WHERE Team_ID = ? AND Trophy_ID = ?");
        $stmt->execute([$teamId, $trophyId]);
        header("Location: " . $back . "deleted");
        exit;
    }

    // ---------- read and check the form ----------
    $titles = test_input($_POST["titles"]);
    if ($teamId <= 0 || $trophyId <= 0 || !preg_match('/^[0-9]+$/', $titles) || (int) $titles < 1) {
        header("Location: " . $back . "invalid");
        exit;
    }

    // ---------- UPDATE (club and trophy only find the row) ----------
    if ($action == "edit") {
        $stmt = $conn->prepare("UPDATE Wins_Trophy SET Number_Of_Titles = ? WHERE Team_ID = ? AND Trophy_ID = ?");
        $stmt->execute([(int) $titles, $teamId, $trophyId]);
        header("Location: " . $back . "updated");
        exit;
    }

    // ---------- INSERT ----------
    $stmt = $conn->prepare("INSERT INTO Wins_Trophy (Team_ID, Trophy_ID, Number_Of_Titles) VALUES (?, ?, ?)");
    $stmt->execute([$teamId, $trophyId, (int) $titles]);
    header("Location: " . $back . "added");
    exit;
} catch (PDOException $e) {
    // 1062 = this club already has a row for this trophy (the 2-column key)
    // 1452 = the club or the trophy does not exist (FOREIGN KEY)
    if (strpos($e->getMessage(), "1062") !== false) {
        header("Location: " . $back . "duplicate");
    } elseif (strpos($e->getMessage(), "1452") !== false) {
        header("Location: " . $back . "invalid");
    } else {
        header("Location: " . $back . "error");
    }
    exit;
}
