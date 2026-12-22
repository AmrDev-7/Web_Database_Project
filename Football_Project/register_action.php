<?php
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: register.php");
    exit;
}

$username = test_input($_POST["username"]);
$email = test_input($_POST["email"]);
$password = $_POST["password"];
$confirmPassword = $_POST["confirm_password"];
$teamId = (int) $_POST["favorite_team"];

$error = "";
if ($username == "" || $email == "" || $password == "" || $confirmPassword == "") {
    $error = "empty";
} elseif (!preg_match("/^[A-Za-z0-9_]{3,20}$/", $username)) {
    $error = "username";
} elseif (!preg_match("/^[^\s@]+@[^\s@]+\.[^\s@]+$/", $email)) {
    $error = "email";
} elseif (strlen($password) < 6) {
    $error = "short";
} elseif ($password != $confirmPassword) {
    $error = "match";
} elseif ($teamId <= 0) {
    $error = "team";
}

if ($error != "") {
    header("Location: register.php?error=" . $error);
    exit;
}

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM Users WHERE Username = ? OR Email = ?");
$stmt->execute([$username, $email]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row["total"] > 0) {
    header("Location: register.php?error=taken");
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO Users (Username, Email, Password, Favorite_Team_ID) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $password, $teamId]);
} catch (PDOException $e) {
    header("Location: register.php?error=failed");
    exit;
}

header("Location: Login.php?registered=1");
exit;