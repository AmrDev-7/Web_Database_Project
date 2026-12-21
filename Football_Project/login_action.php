<?php
// Receives the Login form (Login.php -> action="login_action.php", method="post"), like our lab's insert.php.
// It checks the username and password in the Users table, saves the user in 3 cookies (lecture 11)
// and goes back to a page. It shows nothing itself.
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
    // the cookies stay for one day; "/" = they work in the whole site
    $oneDay = time() + 86400;
    setcookie("user_id", $user["User_ID"], $oneDay, "/");
    setcookie("username", $user["Username"], $oneDay, "/");
    setcookie("role", $user["Role"], $oneDay, "/");
    header("Location: home.php");
} else {
    header("Location: Login.php?error=wrong");
}
exit;
