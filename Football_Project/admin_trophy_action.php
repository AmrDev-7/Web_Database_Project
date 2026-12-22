<?php
// ============================================================
// Admin action: TROPHY  (Martinous)
// Receives the forms of admin_tabs/trophy.php, does INSERT / UPDATE / DELETE on Trophy,
// then goes back:  admin.php?tab=trophy&msg=added | updated | deleted | invalid | duplicate | used | error
// ============================================================
require 'includes/admin_check.php';   // only admins
require 'config/db.php';

$back = "admin.php?tab=trophy&msg=";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php?tab=trophy");
    exit;
}

$action = $_POST["action"];
$id = (int) $_POST["id"];

try {
    // ---------- DELETE ----------
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM Trophy WHERE Trophy_ID = ?");
        $stmt->execute([$id]);
        header("Location: " . $back . "deleted");
        exit;
    }

    // ---------- read and check the form ----------
    $name = test_input($_POST["name"]);
    $category = test_input($_POST["category"]);
    $categories = array("League", "Domestic Cup", "Super Cup", "European");

    if ($id <= 0 || $name == "" || !in_array($category, $categories)) {
        header("Location: " . $back . "invalid");
        exit;
    }

    // ---------- UPDATE (the ID only finds the row) ----------
    if ($action == "edit") {
        $stmt = $conn->prepare("UPDATE Trophy SET Trophy_Name = ?, Category = ? WHERE Trophy_ID = ?");
        $stmt->execute([$name, $category, $id]);
        header("Location: " . $back . "updated");
        exit;
    }

    // ---------- INSERT ----------
    $stmt = $conn->prepare("INSERT INTO Trophy (Trophy_ID, Trophy_Name, Category) VALUES (?, ?, ?)");
    $stmt->execute([$id, $name, $category]);
    header("Location: " . $back . "added");
    exit;
} catch (PDOException $e) {
    // 1062 = ID or name already used (PRIMARY KEY / UNIQUE)
    // 1451 = the trophy is used in Wins_Trophy (FOREIGN KEY), so it cannot be deleted
    if (strpos($e->getMessage(), "1062") !== false) {
        header("Location: " . $back . "duplicate");
    } elseif (strpos($e->getMessage(), "1451") !== false) {
        header("Location: " . $back . "used");
    } else {
        header("Location: " . $back . "error");
    }
    exit;
}
