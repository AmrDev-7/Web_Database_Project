<?php
require 'includes/admin_check.php';
require 'config/db.php';

$back = "admin.php?tab=trophy&msg=";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php?tab=trophy");
    exit;
}

$action = $_POST["action"];
$id = (int) $_POST["id"];

try {
    // DELETE
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM Trophy WHERE Trophy_ID = ?");
        $stmt->execute([$id]);
        header("Location: " . $back . "deleted");
        exit;
    }

    // read and check the form
    $name = test_input($_POST["name"]);
    $category = test_input($_POST["category"]);
    $categories = array("League", "Domestic Cup", "Super Cup", "European");

    if ($id <= 0 || $name == "" || !in_array($category, $categories)) {
        header("Location: " . $back . "invalid");
        exit;
    }

    if ($action == "edit") {
        $stmt = $conn->prepare("UPDATE Trophy SET Trophy_Name = ?, Category = ? WHERE Trophy_ID = ?");
        $stmt->execute([$name, $category, $id]);
        header("Location: " . $back . "updated");
        exit;
    }

    // INSERT
    $stmt = $conn->prepare("INSERT INTO Trophy (Trophy_ID, Trophy_Name, Category) VALUES (?, ?, ?)");
    $stmt->execute([$id, $name, $category]);
    header("Location: " . $back . "added");
    exit;
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "1062") !== false) {
        header("Location: " . $back . "duplicate");
    } elseif (strpos($e->getMessage(), "1451") !== false) {
        header("Location: " . $back . "used");
    } else {
        header("Location: " . $back . "error");
    }
    exit;
}
