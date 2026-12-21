<?php
// ============================================================
// Admin action: STADIUM  (model action file - copy it for your own table)
// Receives the forms of admin_tabs/stadium.php (action="admin_stadium_action.php", method="post"),
// does INSERT / UPDATE / DELETE, then goes back to the Admin page with a short message code:
//     admin.php?tab=stadium&msg=added | updated | deleted | invalid | duplicate | used | error
// It shows nothing itself (like our lab's insert.php).
// ============================================================
require 'includes/admin_check.php';   // only admins
require 'config/db.php';

$back = "admin.php?tab=stadium&msg=";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php?tab=stadium");
    exit;
}

$action = $_POST["action"];
$id = (int) $_POST["id"];

try {
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM Stadium WHERE Stadium_ID = ?");
        $stmt->execute([$id]);
        header("Location: " . $back . "deleted");
        exit;
    }

    // add / edit: check the inputs on the server too (the user can switch JavaScript off)
    $name = test_input($_POST["name"]);
    $city = test_input($_POST["city"]);
    $capacity = (int) $_POST["capacity"];

    if ($id <= 0 || $name == "" || $city == "" || $capacity <= 0) {
        header("Location: " . $back . "invalid");
        exit;
    }

    if ($action == "add") {
        $stmt = $conn->prepare("INSERT INTO Stadium (Stadium_ID, Stadium_Name, City, Capacity) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id, $name, $city, $capacity]);
        header("Location: " . $back . "added");
    } else {
        $stmt = $conn->prepare("UPDATE Stadium SET Stadium_Name = ?, City = ?, Capacity = ? WHERE Stadium_ID = ?");
        $stmt->execute([$name, $city, $capacity, $id]);
        header("Location: " . $back . "updated");
    }
    exit;
} catch (PDOException $e) {
    // MySQL error 1062 = the ID or the name already exists, 1451 = a team uses this stadium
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
