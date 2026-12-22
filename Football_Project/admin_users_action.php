<?php
require 'includes/admin_check.php';
require 'config/db.php';

$back = "admin.php?tab=users&msg=";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin.php?tab=users");
    exit;
}

$action = $_POST["action"];
$id = (int) $_POST["id"];

if ($id == $user_id && ($action == "delete" || $_POST["role"] != "Admin")) {
    header("Location: " . $back . "self");
    exit;
}

try {
    // DELETE
    if ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM Users WHERE User_ID = ?");
        $stmt->execute([$id]);
        header("Location: " . $back . "deleted");
        exit;
    }

    $username = test_input($_POST["username"]);
    $email = test_input($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"];
    $teamId = (int) $_POST["favorite_team"];

    $ok = true;
    if (!preg_match("/^[A-Za-z0-9_]{3,20}$/", $username)) {
        $ok = false;
    }
    if (!preg_match("/^[^\s@]+@[^\s@]+\.[^\s@]+$/", $email)) {
        $ok = false;
    }
    if ($role != "Admin" && $role != "Fan") {
        $ok = false;
    }
    if ($teamId <= 0) {
        $ok = false;
    }
    if ($action == "add" && strlen($password) < 6) {
        $ok = false;
    }
    if ($action == "edit" && $password != "" && strlen($password) < 6) {
        $ok = false;
    }
    if ($ok == false) {
        header("Location: " . $back . "invalid");
        exit;
    }

    // INSERT
    if ($action == "add") {
        $stmt = $conn->prepare("INSERT INTO Users (Username, Email, Password, Role, Favorite_Team_ID) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, $role, $teamId]);
        header("Location: " . $back . "added");
        exit;
    }

    // UPDATE
    if ($password == "") {
        $stmt = $conn->prepare("UPDATE Users SET Username = ?, Email = ?, Role = ?, Favorite_Team_ID = ? WHERE User_ID = ?");
        $stmt->execute([$username, $email, $role, $teamId, $id]);
    } else {
        $stmt = $conn->prepare("UPDATE Users SET Username = ?, Email = ?, Password = ?, Role = ?, Favorite_Team_ID = ? WHERE User_ID = ?");
        $stmt->execute([$username, $email, $password, $role, $teamId, $id]);
    }
    header("Location: " . $back . "updated");
    exit;
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "1062") !== false) {
        header("Location: " . $back . "duplicate");
    } else {
        header("Location: " . $back . "error");
    }
    exit;
}
