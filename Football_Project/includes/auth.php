<?php
// Put this as the FIRST line of every page that needs a logged-in user:
//     require 'includes/auth.php';
// If the login cookie does not exist, the visitor is sent to the login page.
// After it you can use: $user_id, $username, $role

if (!isset($_COOKIE["user_id"])) {
    header("Location: Login.php");
    exit;
}

$user_id = (int) $_COOKIE["user_id"];
$username = $_COOKIE["username"];
$role = $_COOKIE["role"];

// No closing PHP tag on purpose (see config/db.php).
