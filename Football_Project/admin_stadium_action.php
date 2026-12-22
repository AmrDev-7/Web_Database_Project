<?php
require 'includes/admin_check.php';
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
