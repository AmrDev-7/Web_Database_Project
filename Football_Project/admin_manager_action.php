<?php
require 'includes/admin_check.php';
require 'config/db.php';

$back = "admin.php?tab=manager&msg=";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php?tab=manager");
    exit;
}

$action = $_POST["action"];
$id = (int) $_POST["id"];

try {
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM Manager WHERE Manager_ID = ?");
        $stmt->execute([$id]);
        header("Location: " . $back . "deleted");
        exit;
    }

    $first = test_input($_POST["first"]);
    $last = test_input($_POST["last"]);
    $nationality = test_input($_POST["nationality"]);
    $birth = test_input($_POST["birth"]);
    $matches = (int) $_POST["matches"];
    $wins = (int) $_POST["wins"];
    $image = test_input($_POST["image"]);
    // no photo -> NULL in the database (not an empty text)
    if ($image == "") {
        $image = null;
    }

    if ($id <= 0 || $first == "" || $last == "" || $nationality == "" || $birth == ""
        || $matches < 0 || $wins < 0 || $wins > $matches) {
        header("Location: " . $back . "invalid");
        exit;
    }

    if ($action == "add") {
        $stmt = $conn->prepare("INSERT INTO Manager (Manager_ID, First_Name, Last_Name, Nationality, Birth_Date, Total_Matches_Managed, Total_Wins, Image_URL) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $first, $last, $nationality, $birth, $matches, $wins, $image]);
        header("Location: " . $back . "added");
    } else {
        $stmt = $conn->prepare("UPDATE Manager SET First_Name = ?, Last_Name = ?, Nationality = ?, Birth_Date = ?, Total_Matches_Managed = ?, Total_Wins = ?, Image_URL = ? WHERE Manager_ID = ?");
        $stmt->execute([$first, $last, $nationality, $birth, $matches, $wins, $image, $id]);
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