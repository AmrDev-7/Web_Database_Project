<?php
// Receives the Register form (register.php -> action="register_action.php", method="post"), like our lab's insert.php.
// It checks the data again on the server, makes sure the username and email are new, then INSERTs the new user.
// It shows nothing: it always goes back to a page with header("Location: ...").
require 'config/db.php';

// 1) opened directly from the address bar (not from the form)? -> back to the form
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: register.php");
    exit;
}

// 2) read the form: $_POST["..."] = the name="..." of each input in register.php
$username = test_input($_POST["username"]);
$email = test_input($_POST["email"]);
$password = $_POST["password"];
$confirmPassword = $_POST["confirm_password"];
$teamId = (int) $_POST["favorite_team"];

// 3) the same rules as JS/login_register.js - JavaScript can be switched off, so PHP checks again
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

// 4) the username and the email must not belong to another user (both are UNIQUE in Users)
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM Users WHERE Username = ? OR Email = ?");
$stmt->execute([$username, $email]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row["total"] > 0) {
    header("Location: register.php?error=taken");
    exit;
}

// 5) INSERT the new user. Role (= 'Fan') and Registration_Date (= today) take their DEFAULT values.
try {
    $stmt = $conn->prepare("INSERT INTO Users (Username, Email, Password, Favorite_Team_ID) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $password, $teamId]);
} catch (PDOException $e) {
    header("Location: register.php?error=failed");
    exit;
}

// 6) done -> go to the login page with a success message
header("Location: Login.php?registered=1");
exit;