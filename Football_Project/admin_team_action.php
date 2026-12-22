<?php
// ============================================================
// Admin action: TEAM
// Receives the forms of admin_tabs/team.php (action="admin_team_action.php", method="post"),
// does INSERT / UPDATE / DELETE on the Team table, then goes back to the Admin page with a message code:
//     admin.php?tab=team&msg=added | updated | deleted | invalid | duplicate | used | error
// It shows nothing itself (like our lab's insert.php). Same pattern as admin_stadium_action.php.
// ============================================================
require 'includes/admin_check.php';   // only admins
require 'config/db.php';

$back = "admin.php?tab=team&msg=";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php?tab=team");
    exit;
}

$action = $_POST["action"];
$id = (int) $_POST["id"];

try {
    // ---------- DELETE ----------
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM Team WHERE Team_ID = ?");
        $stmt->execute([$id]);
        header("Location: " . $back . "deleted");
        exit;
    }

    // ---------- read and check the form (add / edit) ----------
    $name = test_input($_POST["name"]);
    $city = test_input($_POST["city"]);
    $founded = (int) $_POST["founded"];
    $logo = test_input($_POST["logo"]);
    $stadiumId = (int) $_POST["stadium"];
    $managerId = (int) $_POST["manager"];

    if ($id <= 0 || $name == "" || $city == "" || $founded < 1850 || $founded > 2026 || $stadiumId <= 0) {
        header("Location: " . $back . "invalid");
        exit;
    }

    // optional columns: an empty box is saved as NULL (no logo / no current manager)
    if ($logo == "") {
        $logo = null;
    }
    if ($managerId <= 0) {
        $managerId = null;
    }

    // ---------- INSERT or UPDATE ----------
    if ($action == "add") {
        $stmt = $conn->prepare("INSERT INTO Team (Team_ID, Team_Name, City, Founded_Year, Club_Logo_URL, Stadium_ID, Current_Manager_ID)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $name, $city, $founded, $logo, $stadiumId, $managerId]);
        header("Location: " . $back . "added");
    } else {
        $stmt = $conn->prepare("UPDATE Team
                                SET Team_Name = ?, City = ?, Founded_Year = ?, Club_Logo_URL = ?, Stadium_ID = ?, Current_Manager_ID = ?
                                WHERE Team_ID = ?");
        $stmt->execute([$name, $city, $founded, $logo, $stadiumId, $managerId, $id]);
        header("Location: " . $back . "updated");
    }
    exit;
} catch (PDOException $e) {
    // 1062 = the ID, the name or the stadium is already used by another team (all UNIQUE)
    // 1451 = players, users, trophies or managers' history point to this team, so it cannot be deleted
    $text = $e->getMessage();
    if (strpos($text, "1062") !== false) {
        header("Location: " . $back . "duplicate");
    } elseif (strpos($text, "1451") !== false) {
        header("Location: " . $back . "used");
    } else {
        header("Location: " . $back . "error");
    }
    exit;
}
