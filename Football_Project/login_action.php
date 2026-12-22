<?php
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: Login.php");
    exit;
}

$typedName = test_input($_POST["username"]);
$typedPassword = $_POST["password"];

if (empty($typedName) || empty($typedPassword)) {
    header("Location: Login.php?error=empty");
    exit;
}

$stmt = $conn->prepare("SELECT User_ID, Username, Role FROM Users WHERE Username = ? AND Password = ?");
$stmt->execute([$typedName, $typedPassword]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    $oneDay = time() + 86400;
    setcookie("user_id", $user["User_ID"], $oneDay, "/");
    setcookie("username", $user["Username"], $oneDay, "/");
    setcookie("role", $user["Role"], $oneDay, "/");
    header("Location: home.php");
} else {
    header("Location: Login.php?error=wrong");
}
exit;
